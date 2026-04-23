<?php

// =============== RUTA DE SERVICIOS ==================

$entidad = "private/nodum/clientes";
// NDC-000006 Validaciones generales
// BDC-000017 Error de base de datos (Consulta)

// ******************************************************************************************
// ******************************* PERFIL CLIENTE *******************************************
// ******************************************************************************************

// ==================== GET CLIENTE BY ID ===================== 
$router->map('GET', "$entidad/cliente_by_id/", function () {
    global $database, $INSTANCIA;

    $id_cliente = $_REQUEST["id"];
    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    

    $respuesta = $database->action(function($database) use (&$cliente, $id_cliente, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA)
    {
        $cliente = $database->get("TBL_NODUM_COMERCIAL_CLIENTES", 
                                    "*", 
                                    [
                                        "ID" => $id_cliente,
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0
                                    ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDC-000001 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["title"] = "¡Cliente encontrado!";     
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
                                    "RUTA_SERVICIO" => "GET::/cliente_by_id/",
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

}, $entidad . "get_cliente_by_id");

// ========== INSERT USUARIOS BY ID_CLIENTE ========
$router->map( 'POST', "$entidad/usuario/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $usuario = file_get_contents('php://input');
    $usuario = json_decode($usuario, true);

    $id_usuario = 0;
    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use ($usuario, &$id_usuario, &$codigo_error, &$mensaje_error, &$tipo_error, &$archivado, $INSTANCIA, $USUARIO) 
    {

        /*  Validar si el usuario público existe
                Si existe
                    Verificar si ya está asignado en un cliente que esté activo o sin archivar
                        Si se cumple lo anterior, no debe permitir la inserción
                    Si no está asignado a un cliente activo o está asignado a uno archivado
                        Se debe insertar la relación
                Si no existe
                    Se inserta el usuario publico 
                    Se inserta la relación.
                
        */
        //traer usuario público
        $usuario_publico = $database->get("TBL_WEBSITE_USUARIOS_PUBLICOS",
                                                "*",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "EMAIL" => $usuario["EMAIL"], 
                                                ]
            );
            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = "BDC-000006 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

        
        // traer cliente
        $cliente = $database->get("TBL_NODUM_COMERCIAL_CLIENTES",
                                        "*",
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ID" => $usuario["ID_CLIENTE"]
                                        ]
            );

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = "BDC-000006 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

        if($usuario_publico)
        {
            // traer relación del usuario público con algún cliente activo
            $usuario_in_any_cliente = $database -> get(   "TBL_NODUM_COMERCIAL_CLIENTES_USUARIOS", "*",
                                    [
                                        "ID_USUARIO_PUBLICO" => $usuario_publico["ID"],
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0,
                                    ]
            );
            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = "BDC-000006 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if($usuario_in_any_cliente)
            {
                $codigo_error = "NDC-003002";
                $mensaje_error = "El usuario con email: " . $usuario_publico["EMAIL"] . " ya está asignado con un cliente, solo se permite un correo electrónico para un cliente activo.";
                $tipo_error = "VALIDACION DE PARÁMETROS";
                return false;
            }
            else
            {
                $database -> update(   "TBL_WEBSITE_USUARIOS_PUBLICOS",
                                                [
                                                    "NOMBRE" => $usuario["NOMBRE"],
                                                    "TELEFONO" => $usuario["TELEFONO_1"],
                                                    "ACTIVO" => "1",
                                                    "USUARIO_ACTUALIZACION" => $USUARIO,
                                                ],
                                                [
                                                    "EMAIL" => $usuario["EMAIL"],
                                                    "ID_INSTANCIA" => $INSTANCIA
                                                ]
                );
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = "BDC-000007 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                $database -> insert("TBL_NODUM_COMERCIAL_CLIENTES_USUARIOS",
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ID_CLIENTE" => $usuario["ID_CLIENTE"],
                                            "ID_USUARIO_PUBLICO" => $usuario_publico["ID"],
                                            "PUESTO" => $usuario["PUESTO"],
                                            "TELEFONO_1" => $usuario["TELEFONO_1"],
                                            "TELEFONO_2" => $usuario["TELEFONO_2"],
                                            "USUARIO_CREACION" => $USUARIO
                                        ]
                );

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = "BDC-000002 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
            }
        }
        else
        {
            // SI EL USUARIO NO EXISTE HAY QUE CREARLO
            $database -> insert(   "TBL_WEBSITE_USUARIOS_PUBLICOS",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "NOMBRE" => $usuario["NOMBRE"],
                                        "EMAIL" => $usuario["EMAIL"],
                                        "TELEFONO" => $usuario["TELEFONO_1"],
                                        "ACTIVO" => "1",
                                        "USUARIO_CREACION" => $USUARIO,
                                    ]
            );
            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = "BDC-003008 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            $id_usuario = $database->id();

            $database -> insert(   "TBL_NODUM_COMERCIAL_CLIENTES_USUARIOS",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID_CLIENTE" => $usuario["ID_CLIENTE"],
                                        "ID_USUARIO_PUBLICO" => $id_usuario,
                                        "PUESTO" => $usuario["PUESTO"],
                                        "TELEFONO_1" => $usuario["TELEFONO_1"],
                                        "TELEFONO_2" => $usuario["TELEFONO_2"],
                                        "USUARIO_CREACION" => $USUARIO,
                                    ]
            );

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = "BDC-003003 | ".$error_info[1];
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
                        "response"=>"success", 
                        "title" => "¡Usuario creado correctamente!", 
                        "message"=>"Tu usuario <strong>".$usuario["NOMBRE"]."</strong> ha sido creado correctamente." 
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
                                    "RUTA_SERVICIO" => "POST::/usuario/",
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
                            "title" => "Error al crear el usuario",
                            "message" => "No se pudo crear el usuario debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al crear el usuario",
                            "message" => "No se pudo crear el usuario debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    print_r(json_encode($response));

}, $entidad."_insert_usuario" );

// ========== UPDATE USUARIOS BY ID_CLIENTE ========
$router->map( 'PUT', "$entidad/usuario/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $usuario = file_get_contents('php://input');
    $usuario = json_decode($usuario, true);

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use ($usuario, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $USUARIO)
    {
        $cliente_usuario = $database->get("TBL_NODUM_COMERCIAL_CLIENTES_USUARIOS",
                                            [
                                                "[>]TBL_WEBSITE_USUARIOS_PUBLICOS" => ["ID_USUARIO_PUBLICO" => "ID"]
                                            ],
                                            [
                                                "TBL_NODUM_COMERCIAL_CLIENTES_USUARIOS.ID",
                                                "TBL_NODUM_COMERCIAL_CLIENTES_USUARIOS.ID_USUARIO_PUBLICO",
                                                "TBL_NODUM_COMERCIAL_CLIENTES_USUARIOS.ID_CLIENTE",
                                                "TBL_NODUM_COMERCIAL_CLIENTES_USUARIOS.ARCHIVADO",
                                                "TBL_WEBSITE_USUARIOS_PUBLICOS.NOMBRE",
                                                "TBL_WEBSITE_USUARIOS_PUBLICOS.EMAIL",
                                                "TBL_NODUM_COMERCIAL_CLIENTES_USUARIOS.PUESTO",
                                                "TBL_NODUM_COMERCIAL_CLIENTES_USUARIOS.TELEFONO_1",
                                                "TBL_NODUM_COMERCIAL_CLIENTES_USUARIOS.TELEFONO_2"
                                            ], 
                                            [
                                                "TBL_NODUM_COMERCIAL_CLIENTES_USUARIOS.ID" => $usuario["ID"], 
                                                "TBL_NODUM_COMERCIAL_CLIENTES_USUARIOS.ID_CLIENTE" => $usuario["ID_CLIENTE"], 
                                                "TBL_NODUM_COMERCIAL_CLIENTES_USUARIOS.ARCHIVADO" => "0"
                                            ]
        );
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDC-000009 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        if(!$cliente_usuario)
        {
            $codigo_error = "NDC-000001";
            $mensaje_error = "El usuario con ID: " . $usuario["ID"] . " no existe o ha sido eliminada anteriormente.";
            $tipo_error = "VALIDACION DE PARÁMETROS";
            return false;
        }

        $database -> update (   "TBL_WEBSITE_USUARIOS_PUBLICOS",
                                [
                                    "NOMBRE" => $usuario["NOMBRE"],
                                    "EMAIL" => $usuario["EMAIL"],                                    
                                    "USUARIO_ACTUALIZACION" => $USUARIO,
                                ],
                                [
                                    "ID" => $cliente_usuario["ID_USUARIO_PUBLICO"],
                                    "ID_INSTANCIA" => $INSTANCIA
                                ]
        );
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDC-000004 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        $resultado = $database -> update(   "TBL_NODUM_COMERCIAL_CLIENTES_USUARIOS",
                                                [
                                                    "PUESTO" => $usuario["PUESTO"],
                                                    "TELEFONO_1" => $usuario["TELEFONO_1"],
                                                    "TELEFONO_2" => $usuario["TELEFONO_2"],
                                                    "USUARIO_ACTUALIZACION" => $USUARIO,
                                                ],
                                                [
                                                    "ID" => $usuario["ID"],
                                                    "ID_CLIENTE" => $usuario["ID_CLIENTE"],
                                                    "ARCHIVADO" => 0
                                                ]
                                                
        );
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDC-000004 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response"=>"success", 
                        "title" => "¡Usuario actualizada correctamente!", 
                        "message"=>"El usuario se actualizo correctamente"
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
                                    "RUTA_SERVICIO" => "PUT::/usuario/",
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
                            "title" => "Error al actualizar el usuario",
                            "message" => "No se pudo actualizar el usuario debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al actualizar el usuario",
                            "message" => "No se pudo actualizar el usuario debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));

}, $entidad."_update_usuario" );


// ========= UPDATE PASSWORD DEFAULT USUARIO =========
$router->map('PUT', "$entidad/delete/usuario/password/", function() {
    global $INSTANCIA, $database;

    $json = file_get_contents("php://input");
    $usuario = json_decode($json);

    $respuesta = $database->action(function($database) use ($INSTANCIA, &$usuario, &$tipo_error, &$codigo_error, &$mensaje_error) {
        if (is_null($usuario) || $usuario == "") {
            $codigo_error = "1";
            $mensaje_error = "Campo vacío de usuario";
            return false;
        }

        $database->query("
            UPDATE TBL_WEBSITE_USUARIOS_PUBLICOS
            SET PASSWORD = DEFAULT
            WHERE ID_INSTANCIA = :instancia AND EMAIL = :email
        ", [
            ':instancia' => $INSTANCIA,
            ':email' => $usuario->EMAIL,
        ]);
                // Obtener el ID del usuario público
        $usuarioPublico = $database->get("TBL_WEBSITE_USUARIOS_PUBLICOS", "ID", [
            "ID_INSTANCIA" => $INSTANCIA,
            "EMAIL" => $usuario->EMAIL
        ]);

        //Actualiza campo CONTRASENIA_CAMBIADA = 0
        //Si es 0, debe cambiar contraseña en sitio
        //Si es 1, la contraseña ya está cambiada
        $database->update("TBL_NODUM_COMERCIAL_CLIENTES_USUARIOS", [
            "CONTRASENIA_CAMBIADA" => 0
        ], [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID_USUARIO_PUBLICO" => $usuarioPublico
        ]);
         
        if ($database->error()[1]) {
            $codigo_error = "2";
            $mensaje_error = $database->error()[2];
            return false;
        }
    
        return true;
    }, true);
    
    if ($respuesta) {
        $response = ["response" => "success", "message" => "Se ha restablecido la contraseña del usuario"];
    } else {
        $response = ["response" => "error", "message" => $mensaje_error];
    }
 
    print_r(json_encode($response));

}, $entidad."_update_password_default_usuario");


// ========= DELETE LÓGICO DEL USUARIO BY ID =========
$router->map('DELETE', "$entidad/usuario/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id_cliente_usuario = $_REQUEST['ID'];
    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $id_cliente_usuario, $USUARIO)
    {
        $cliente_usuario = $database -> get( "TBL_NODUM_COMERCIAL_CLIENTES_USUARIOS", "*",
                                                [
                                                    'ID' => $id_cliente_usuario,
                                                    'ID_INSTANCIA' => $INSTANCIA
                                                ]
        );
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDC-001005 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $database -> update("TBL_WEBSITE_USUARIOS_PUBLICOS",
                                [
                                    "ACTIVO" => "0",
                                    "USUARIO_ACTUALIZACION" => $USUARIO,
                                ],
                                [
                                    "EMAIL" => $usuario["EMAIL"],
                                    "ID_INSTANCIA" => $INSTANCIA
                                ]
        );
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDC-001007 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        $resultado = $database -> update( "TBL_NODUM_COMERCIAL_CLIENTES_USUARIOS",
                                            [
                                                "ARCHIVADO" => "1"
                                            ],
                                            [
                                                'ID' => $id_cliente_usuario,
                                                'ID_INSTANCIA' => $INSTANCIA
                                            ]
        );
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDC-000005 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        return true;
    }, true, $codigo_error, $mensaje_error, $INSTANCIA);
    

    if(!$mensaje_error)
    {
        $response = [
                        "response"=>"success", 
                        "title" => "Usuario eliminado correctamente!", 
                        "message"=>"Tu usuario fue actualizado con éxito.", 
                        "OE" => $_REQUEST['ID']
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
                                    "RUTA_SERVICIO" => "DELETE::/usuario/",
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
                            "title" => "Error al eliminar el usuario",
                            "message" => "No se pudo eliminar el usuario debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al eliminar el usuario",
                            "message" => "No se pudo eliminar el usuario debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    print_r(json_encode($response));
}, $entidad."_delete_usuario_by_id");

// ========= GET ALL USUARIOS BY ID_CLIENTE =======
$router->map( 'GET', "$entidad/usuarios/", function(){
    global $database, $INSTANCIA, $USUARIO;    
    
    //Lectura de parámetros de filtrado
    $id_cliente = $_REQUEST["id_cliente"];
    $busqueda = $_REQUEST["busqueda"];

    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use (&$lista_usuarios, &$num_usuarios, $id_cliente, $busqueda, $pagina, $registros_pagina, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA)
    {
        //Implementación dinámica de condiciones de la consulta
        $where = [
            "TBL_NODUM_COMERCIAL_CLIENTES_USUARIOS.ID_INSTANCIA" => $INSTANCIA,
            "TBL_NODUM_COMERCIAL_CLIENTES_USUARIOS.ID_CLIENTE" => $id_cliente,
            "TBL_NODUM_COMERCIAL_CLIENTES_USUARIOS.ARCHIVADO" => "0",
            "ORDER" => ["TBL_NODUM_COMERCIAL_CLIENTES_USUARIOS.ID" => "DESC"]
        ];

        if ($busqueda != 'null' && $busqueda != '') 
        {
            $where["OR"] = [
                "NOMBRE[~]" => $busqueda,
                "PUESTO[~]" => $busqueda,
                "EMAIL[~]" => $busqueda,
            ];
        }

        if ($pagina != 'null' && $registros_pagina != 'null' ) {
            $where["LIMIT"] = [ (($pagina - 1) * $registros_pagina), $registros_pagina];
        }

        $lista_usuarios = $database->select(  "TBL_NODUM_COMERCIAL_CLIENTES_USUARIOS",
                                                [
                                                    "[>]TBL_WEBSITE_USUARIOS_PUBLICOS" => ["ID_USUARIO_PUBLICO" => "ID"]
                                                ],
                                                [
                                                    "TBL_NODUM_COMERCIAL_CLIENTES_USUARIOS.ID",
                                                    "TBL_WEBSITE_USUARIOS_PUBLICOS.NOMBRE",
                                                    "TBL_WEBSITE_USUARIOS_PUBLICOS.EMAIL",
                                                    "TBL_NODUM_COMERCIAL_CLIENTES_USUARIOS.PUESTO",
                                                    "TBL_NODUM_COMERCIAL_CLIENTES_USUARIOS.TELEFONO_1",
                                                    "TBL_NODUM_COMERCIAL_CLIENTES_USUARIOS.TELEFONO_2"
                                                ],
                                                $where);

        $num_usuarios = count($lista_usuarios);
        
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDC-000010 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        return true;
    }, true);
    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] = $lista_usuarios;
        $response["NUM_USUARIOS"] = $num_usuarios;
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
                                    "RUTA_SERVICIO" => "GET::/usuarios/",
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
                            "title" => "Error al obtener los usuarios",
                            "message" => "No se pudo concretar la busqueda de los usuarios debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al obtener los usuarios",
                            "message" => "No se pudo concretar la busqueda de los usuarios debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    print_r(json_encode($response));

}, $entidad."_get_all_usuario" );

// ******************************************************************************************
// ************************************* CLIENTES *******************************************
// ******************************************************************************************

// =============== OBTENER CLIENTES =================
$router->map('GET', "$entidad/all_clientes/", function () {
    global $database, $INSTANCIA, $USUARIO, $USUARIO;
    $busqueda = $_REQUEST["busqueda"];

    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    $data = [];
    $es_agente = null;

    $respuesta = $database->action(function ($database) use (&$INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$data, &$busqueda, &$pagina, &$registros_pagina, &$es_agente, $USUARIO) 
    {
        $where = "TBL_NODUM_COMERCIAL_CLIENTES.ID_INSTANCIA = ".$database->quote($INSTANCIA)." AND TBL_NODUM_COMERCIAL_CLIENTES.ARCHIVADO = 0";
        $limit = "";

        // Obtener flag LIMITAR_VISUALIZACION_CLIENTES desde configuración de variable
        $setting = $database->get(
            "TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA",
            [
                "[>]TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
            ],
            "TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA.VALOR",
            [
                "TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "LIMITAR_VISUALIZACION_CLIENTES",
                "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => 0
            ]
        );

        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = 'BDC-000020 || ' . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        // Por default limitar visualización para los agentes
        $limitar_visualizacion = true;
        if (!is_null($setting)) {
            // Aceptar "true","false","1","0" y booleanos
            $parsed = filter_var($setting, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            if (is_null($parsed)) {
                // Para valores númericos o inesperados
                $limitar_visualizacion = ($setting === '1' || strtolower((string)$setting) === 'true');
            } else {
                $limitar_visualizacion = $parsed;
            }
        }

        // ========== FILTRO POR AGENTE DE VENTAS
        // Verificar si el usuario actual es un agente de ventas
        $es_agente = $database->get("TBL_NODUM_USUARIOS_ROL",
                                    [
                                        "[>]TBL_NODUM_ROLES" => ["ID_ROL" => "ID"]
                                    ],[
                                    "TBL_NODUM_ROLES.AGENTE_VENTAS",
                                    "TBL_NODUM_ROLES.PERMISO_VISUALIZACION"
                                    ],
                                    [
                                        "TBL_NODUM_USUARIOS_ROL.ID_USUARIO" => $USUARIO,
                                        "TBL_NODUM_ROLES.ID_INSTANCIA" => $INSTANCIA,
                                        "TBL_NODUM_USUARIOS_ROL.ARCHIVADO" => 0,
                                        "TBL_NODUM_ROLES.ARCHIVADO" => 0
                                    ]
        );
        
        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = 'BDC-000012 || ' . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        
        $es_agente_ventas = 0;
        $tiene_permiso_visualizacion = 0;
        
        if ($es_agente !== false && $es_agente !== null && is_array($es_agente))
        {
            $es_agente_ventas = isset($es_agente["AGENTE_VENTAS"]) ? intval($es_agente["AGENTE_VENTAS"]) : 0;
            $tiene_permiso_visualizacion = isset($es_agente["PERMISO_VISUALIZACION"]) ? intval($es_agente["PERMISO_VISUALIZACION"]) : 0;
        }
        
        if ($limitar_visualizacion == 0 && $es_agente_ventas == 0 && $tiene_permiso_visualizacion == 0)
        {
            $where .= " AND 1=0";
        }
        else if ($es_agente_ventas == 1 && $tiene_permiso_visualizacion != 1)
        {
            $where .= " AND TBL_NODUM_COMERCIAL_CLIENTES.ID_VENDEDOR_ASIGNADO = ".$database->quote($USUARIO);
        }
        // ===============================================

        if ($busqueda != 'null' && $busqueda != '') 
        {
            $where .= " AND (TBL_NODUM_COMERCIAL_CLIENTES.NOMBRE LIKE '%".$busqueda."%' 
                            OR TBL_NODUM_COMERCIAL_CLIENTES.RAZON_SOCIAL LIKE '%".$busqueda."%' 
                            OR TBL_NODUM_COMERCIAL_CLIENTES.TITULAR LIKE '%".$busqueda."%')";
        }

        //$where["ORDER"] = ["TBL_NODUM_COMERCIAL_CLIENTES.ID" => "DESC"];

        if ($pagina != 'null' && $registros_pagina != '') {
            $limit = " LIMIT ".(($pagina - 1) * $registros_pagina).", ".$registros_pagina;
        }

        $data = $database->query("SELECT * FROM TBL_NODUM_COMERCIAL_CLIENTES WHERE ".$where." ORDER BY ID DESC".$limit)->fetchAll(PDO::FETCH_ASSOC);

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDC-000011 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        
    }, true);

    if(!$mensaje_error){
        $response["response"] = "success";
        $response["title"] = "¡Clientes encontrados!";
        $response["data"] = $data;
        $response["total"] = count($data);
        //$response["es_agente"] = $es_agente;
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
                                    "RUTA_SERVICIO" => "GET::/all_clientes/",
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
                            "title" => "Error al obtener los clientes",
                            "message" => "No se pudo concretar la busqueda de los clientes debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al obtener los clientes",
                            "message" => "No se pudo concretar la busqueda de los clientes debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    print_r(json_encode($response));
}, $entidad . "_get_all_clientes");

// // =============== OBTENER BY ID ====================
// $router->map('GET', "$entidad/cliente_by_id/", function () {
//     global $database, $INSTANCIA;

//     $id_usuario = $_REQUEST["id"];

//     $codigo_error = "";
//     $mensaje_error = "";
//     $tipo_error = "";

//     $respuesta = $database->action(function ($database) use (&$INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$data, &$id_usuario) 
//     {
//         $data = $database->get("    TBL_NODUM_COMERCIAL_CLIENTES",
//                                     "*",
//                                     [
//                                         "ID" => $id_usuario,
//                                         "TBL_NODUM_COMERCIAL_CLIENTES.ID_INSTANCIA" => $INSTANCIA,
//                                         "TBL_NODUM_COMERCIAL_CLIENTES.ARCHIVADO" => 0
//                                     ]
//         );

//         $error_info = $database->error();
//         if ($error_info[2])
//         {
//             $codigo_error = "BDC-000012 | ".$error_info[1];
//             $mensaje_error = $error_info[2];
//             $tipo_error = "CONSULTA SQL";
//             return false;
//         }
//     }, true);

//     if(!$mensaje_error){
//         $response["response"] = "success";
//         $response["title"] = "¡Cliente encontrado!";
//         $response["data"] = $data;
//     }
//     else
//     {
//         $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
//         {
//             $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
//                                 [
//                                     "ID_INSTANCIA" => $INSTANCIA,
//                                     "TIPO" => $tipo_error,
//                                     "CODIGO" => $codigo_error,
//                                     "DESCRIPCION" => $mensaje_error,
//                                     "RUTA_SERVICIO" => "GET::/cliente_by_id/",
//                                     "UBICACION_ARCHIVO" => "nodum-clientes.php",
//                                     "USUARIO_INCIDENCIA" => $USUARIO,
//                                 ]
//             );
//             $error_info = $database->error();
//             if ($error_info[2])
//             {
//                 $codigo_error = $error_info[1];
//                 $mensaje_error = $error_info[2];
//                 return false;
//             }

//             $id_error = $database->id();
//             return true;
//         },true);

//         if($respuesta_log_errores)
//         {
//             $response = [
//                             "response" => "error",
//                             "title" => "Error al obtener el cliente",
//                             "message" => "No se pudo concretar la busqueda del cliente debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
//                         ];
//         }
//         else
//         {
//             $response = [
//                             "response" => "error",
//                             "title" => "Error al obtener el cliente",
//                             "message" => "No se pudo concretar la busqueda del cliente debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
//                         ];
//         }
//     }
//     print_r(json_encode($response));
// }, $entidad . "_get_by_cliente");

// =============== INSERTAR CLIENTE ======================
$router->map('POST', "$entidad/cliente/", function () {
    global $database, $INSTANCIA, $USUARIO;
    $json = file_get_contents("php://input");
    $cliente = json_decode($json, true);

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function ($database) use (&$INSTANCIA, &$USUARIO, &$cliente, &$codigo_error, &$mensaje_error, &$tipo_error, &$data) 
    {

        $cliente["TELEFONO_2"] = isset($cliente["TELEFONO_2"]) ? $cliente["TELEFONO_2"] : null;
        $cliente["DESCUENTO_CREDITO"] = floatval($cliente["DESCUENTO_CREDITO"]);
        $cliente["DESCUENTO_CONTADO"] = floatval($cliente["DESCUENTO_CONTADO"]);
        
        if(!is_numeric($cliente['DESCUENTO_CREDITO']) || $cliente['DESCUENTO_CREDITO'] < 0 || $cliente['DESCUENTO_CREDITO'] > 100)
        {
            $codigo_error = "NDC-000013";
            $mensaje_error = "Debe ingresar un número entre el 0 y el 100.";
            $tipo_error = "VALIDACIÓN DE DESCUENTO";
            return false;
        }
        
        if(!is_numeric($cliente['DESCUENTO_CONTADO']) || $cliente['DESCUENTO_CONTADO'] < 0 || $cliente['DESCUENTO_CONTADO'] > 100)
        {
            $codigo_error = "NDC-000014";
            $mensaje_error = "Debe ingresar un número entre el 0 y el 100.";
            $tipo_error = "VALIDACIÓN DE DESCUENTO";
            return false;
        }

        //VALIDAR EL LIMITE DE CREDITO
        if(!is_numeric($cliente['LIMITE_CREDITO']) || $cliente['LIMITE_CREDITO'] < 0) 
        {
            $codigo_error = "NDC-000018";
            $mensaje_error = "Debe ingresar un número mayor a 0";
            $tipo_error = "VALIDACIÓN DE LÍMITE DE CRÉDITO EN INSERTAR";
            return false;
        }
        

        $data = $database->insert("TBL_NODUM_COMERCIAL_CLIENTES",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "NOMBRE" => $cliente["NOMBRE"],
                                        "ID_EXTERNO" => $cliente["ID_EXTERNO"],
                                        "CLAVE" => $cliente["CLAVE"],
                                        "RFC" => $cliente["RFC"],
                                        "DIRECCION" => $cliente["DIRECCION"],
                                        "TELEFONO_1" => $cliente["TELEFONO_1"],
                                        "TELEFONO_2" => $cliente["TELEFONO_2"],
                                        "EMAIL" => $cliente["EMAIL"],
                                        "RAZON_SOCIAL" => $cliente["RAZON_SOCIAL"],
                                        "BANCO" => $cliente["BANCO"],
                                        "NO_CUENTA" => $cliente["NO_CUENTA"],
                                        "CLAVE_INTERBANCARIA" => $cliente["CLAVE_INTERBANCARIA"],
                                        "TITULAR" => $cliente["TITULAR"],
                                        "ID_ALMACEN_DEFAULT"  => $cliente["ALMACEN"],
                                        "ID_TIPO_INTENCION_PAGO_DEFAULT" => $cliente["TIPO_CUENTA"],
                                        "ID_VENDEDOR_ASIGNADO" => $cliente["VENDEDOR_ELEGIDO"],
                                        "ID_LISTA_PRECIOS" => $cliente["LISTA_PRECIOS"],
                                        "DESCUENTO_CREDITO" => $cliente["DESCUENTO_CREDITO"],
                                        "DESCUENTO_CONTADO" => $cliente["DESCUENTO_CONTADO"],
                                        "LIMITE_CREDITO" => $cliente["LIMITE_CREDITO"],
                                        "USUARIO_CREACION" => $USUARIO,
                                        "USUARIO_ACTUALIZACION" => $USUARIO,
                                                                                
                                    ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDC-000013 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $id_cliente = $database -> id();

        if ($cliente["LISTA_PRECIOS"])
        {
            $lista_productos_precios = $database->select(   "TBL_NODUM_INVENTARIO_LISTA_PRECIOS_PRODUCTOS",
                                                            [
                                                                "ID_PRODUCTO",
                                                                "PRECIO"
                                                            ],
                                                            [
                                                                "TBL_NODUM_INVENTARIO_LISTA_PRECIOS_PRODUCTOS.ID_INSTANCIA" => $INSTANCIA,
                                                                "TBL_NODUM_INVENTARIO_LISTA_PRECIOS_PRODUCTOS.ID_LISTA_PRECIOS" => $cliente["LISTA_PRECIOS"],
                                                                "TBL_NODUM_INVENTARIO_LISTA_PRECIOS_PRODUCTOS.ARCHIVADO" => 0
                                                            ]
            );


            foreach ($lista_productos_precios as $producto)
            {
                $database->insert(
                    "TBL_NODUM_PRODUCTOS_PRECIOS_POR_CLIENTE",     // Nombre de la tabla
                    [ 
                        "ID_INSTANCIA" => $INSTANCIA, 
                        "ID_CLIENTE" => $id_cliente,
                        "ID_PRODUCTO" => $producto['ID_PRODUCTO'],  
                        "PRECIO_PERSONALIZADO" => $producto['PRECIO'],  
                        "ARCHIVADO" => 0                               
                    ]
                );

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = "BDC-000313 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
            }
        }

        if($cliente["EMAIL"])
        {
            //validar si el usuario del cliente ya existe
            $usuario_publico = $database->get("TBL_WEBSITE_USUARIOS_PUBLICOS",
                                                "*",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "EMAIL" => $cliente["EMAIL"], 
                                                ]
            );
            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = "BDC-0000067 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if(!$usuario_publico)
            {
                $database -> insert("TBL_WEBSITE_USUARIOS_PUBLICOS",
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "NOMBRE" => $cliente["NOMBRE"],
                                            "EMAIL" => $cliente["EMAIL"],
                                            "TELEFONO" => $cliente["TELEFONO_1"],
                                            "USUARIO_CREACION" => $USUARIO
                                        ]
                );
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = "BDC-0000068 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
                $id_usuario_publico = $database->id();

                $database -> insert("TBL_NODUM_COMERCIAL_CLIENTES_USUARIOS",
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ID_CLIENTE" => $id_cliente,
                                            "ID_USUARIO_PUBLICO" => $id_usuario_publico,
                                            "PUESTO" => "Titular",
                                            "TELEFONO_1" => $cliente["TELEFONO_1"],
                                            "TELEFONO_2" => $cliente["TELEFONO_2"],
                                            "USUARIO_CREACION" => $USUARIO,
                                        ]
                );
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = "BDC-000002 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

            }
        }
    }, true);

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["title"] = "¡Cliente creado correctamente!";
        $response["message"] = "El cliente <strong>".$cliente["NOMBRE"]."</strong> ha sido creado correctamente.";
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
                                    "RUTA_SERVICIO" => "POST::/cliente/",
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
                            "title" => "Error al crear el cliente",
                            "message" => "No se pudo crear el cliente debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al crear el cliente",
                            "message" => "No se pudo crear el cliente debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad . "_post_cliente");

// =============== ACTUALIZAR CLIENTE ==================
$router->map('PUT', "$entidad/cliente/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $json = file_get_contents('php://input');
    $cliente = json_decode($json, true);

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function ($database) use (&$INSTANCIA, &$USUARIO, &$cliente, &$codigo_error, &$mensaje_error, &$tipo_error, &$data) 
    {
        if(!$cliente)
        {
            $codigo_error = "NDC-000003";
            $mensaje_error = "No se han recibido los datos del cliente.";
            $tipo_error = "VALIDACION DE PARÁMETROS";
            return false;
        }
        else
        {
            $existe_cliente = $database->has("TBL_NODUM_COMERCIAL_CLIENTES",
                                            [
                                                "ID" => $cliente["ID"],
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ARCHIVADO" => 0
                                            ]
            );

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = "BDC-000014 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            if(!$existe_cliente)
            {
                $codigo_error = "NDC-000004";
                $mensaje_error = "El cliente con ID: " . $cliente["ID"] . " no existe o ha sido eliminado anteriormente.";
                $tipo_error = "VALIDACION DE PARÁMETROS";
                return false;
            }
        } 

        if(!is_numeric($cliente['DESCUENTO_CREDITO']) || $cliente['DESCUENTO_CREDITO'] < 0 || $cliente['DESCUENTO_CREDITO'] > 100) 
        {
            $codigo_error = "NDC-000015";
            $mensaje_error = "Debe ingresar un número entre el 0 y el 100.";
            $tipo_error = "VALIDACIÓN DE DESCUENTO";
            return false;
        }
        
        if(!is_numeric($cliente['DESCUENTO_CONTADO']) || $cliente['DESCUENTO_CONTADO'] < 0 || $cliente['DESCUENTO_CONTADO'] > 100) 
        {
            $codigo_error = "NDC-000016";
            $mensaje_error = "Debe ingresar un número entre el 0 y el 100.";
            $tipo_error = "VALIDACIÓN DE DESCUENTO";
            return false;
        }

        //Validación para el LIMITE_CREDITO y CREDITO_DISPONIBLE
        if(!is_numeric($cliente['LIMITE_CREDITO']) || $cliente['LIMITE_CREDITO'] < 0) 
        {
            $codigo_error = "NDC-000017";
            $mensaje_error = "Debe ingresar un número mayor a 0";
            $tipo_error = "VALIDACIÓN DE LÍMITE DE CRÉDITO";
            return false;
        }
        if(!is_numeric($cliente['CREDITO_DISPONIBLE']) || $cliente['CREDITO_DISPONIBLE'] < 0) 
        {
            $codigo_error = "NDC-000018";
            $mensaje_error = "Debe ingresar un número mayor a 0";
            $tipo_error = "VALIDACIÓN DE CRÉDITO DISPONIBLE";
            return false;
        }

        $cliente["TELEFONO_2"] = isset($cliente["TELEFONO_2"]) ? $cliente["TELEFONO_2"] : null;

        $data = $database->update("TBL_NODUM_COMERCIAL_CLIENTES",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID_EXTERNO" => $cliente["ID_EXTERNO"],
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
                                        "CLAVE_INTERBANCARIA" => $cliente["CLAVE_INTERBANCARIA"],
                                        "TITULAR" => $cliente["TITULAR"],
                                        "ID_ALMACEN_DEFAULT"  => $cliente["ALMACEN"],
                                        "ID_TIPO_INTENCION_PAGO_DEFAULT" => $cliente["TIPO_CUENTA"],
                                        "ID_VENDEDOR_ASIGNADO" => $cliente["VENDEDOR_ELEGIDO"],
                                        "ID_LISTA_PRECIOS" => $cliente["LISTA_PRECIOS"],
                                        "DESCUENTO_CREDITO" => $cliente["DESCUENTO_CREDITO"],
                                        "DESCUENTO_CONTADO" => $cliente["DESCUENTO_CONTADO"],
                                        "LIMITE_CREDITO" => $cliente["LIMITE_CREDITO"],
                                        "CREDITO_DISPONIBLE" => $cliente["CREDITO_DISPONIBLE"],
                                        "FECHA_ACTUALIZACION" => Medoo\Medoo::raw("NOW()"),
                                        "USUARIO_ACTUALIZACION" => $USUARIO
                                    ],
                                    [
                                        "ID" => $cliente["ID"],
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0
                                    ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDC-000015 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $lista_productos_precios = $database->select("TBL_NODUM_INVENTARIO_LISTA_PRECIOS_PRODUCTOS",
                                                        [
                                                            "ID_PRODUCTO",
                                                            "PRECIO"
                                                        ],
                                                        [
                                                            "TBL_NODUM_INVENTARIO_LISTA_PRECIOS_PRODUCTOS.ID_INSTANCIA" => $INSTANCIA,
                                                            "TBL_NODUM_INVENTARIO_LISTA_PRECIOS_PRODUCTOS.ID_LISTA_PRECIOS" => $cliente["LISTA_PRECIOS"],
                                                            "ARCHIVADO" => 0
                                                        ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDC-100000 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $database->update("TBL_NODUM_PRODUCTOS_PRECIOS_POR_CLIENTE", 
                            [
                                "ARCHIVADO" => 1
                            ],
                            [
                                "TBL_NODUM_PRODUCTOS_PRECIOS_POR_CLIENTE.ID_CLIENTE" => $cliente["ID"],
                                "ID_INSTANCIA" => $INSTANCIA,
                            ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDC-100001 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        foreach ($lista_productos_precios as $producto_en_lista)
        {
            $precio_producto_cliente =  $cliente_registrado = $database->get("TBL_NODUM_PRODUCTOS_PRECIOS_POR_CLIENTE", "*",
                                                                                [
                                                                                    "ID_CLIENTE" => $cliente["ID"],
                                                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                                                    "ID_PRODUCTO" => $producto_en_lista["ID_PRODUCTO"]
                                                                                ]
            );

            if ($error_info[2])
            {
                $codigo_error = "BDC-100002 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if($existe_producto_cliente)
            {
                $database->update("TBL_NODUM_PRODUCTOS_PRECIOS_POR_CLIENTE",
                                    [
                                        "PRECIO_PERSONALIZADO" => $producto_en_lista['PRECIO'],
                                        "ARCHIVADO" => "0",
                                        "USUARIO_ACTUALIZACION" => $USUARIO,
                                    ], 
                                    [   
                                        "ID_PRODUCTO" => $producto['ID_PRODUCTO'],
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID_CLIENTE" => $cliente["ID"]
                                    ]       
                );
    
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = "BDC-100003 | ".$error_info[1];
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
                                        "ID_CLIENTE" => $cliente["ID"],
                                        "ID_PRODUCTO" => $producto_en_lista['ID_PRODUCTO'],
                                        "PRECIO_PERSONALIZADO" => $producto_en_lista['PRECIO'],
                                        "USUARIO_CREACION" => $USUARIO
                                    ]  
                );
    
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = "BDC-100003 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
            }
            
        }

    }, true);

    if (!$mensaje_error) {
        $response["response"] = "success";
        $response["title"] = "¡Cliente actualizado correctamente!";
        $response["message"] = "El cliente <strong>".$cliente["NOMBRE"]."</strong> ha sido actualizado correctamente.";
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
                                    "RUTA_SERVICIO" => "PUT::/cliente/",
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
                            "title" => "Error al actualizar el cliente",
                            "message" => "No se pudo actualizar el cliente debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al actualizar el cliente",
                            "message" => "No se pudo actualizar el cliente debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    print_r(json_encode($response));
}, $entidad . "_update_cliente");

// =============== ELIMINAR BY ID ====================
$router->map('PUT', "$entidad/eliminar/cliente/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $json = file_get_contents('php://input');
    $cliente = json_decode($json, true);

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $database->action(function ($database) use (&$INSTANCIA, &$USUARIO, &$cliente, &$codigo_error, &$mensaje_error, &$tipo_error, &$data, &$usuarios_archivados)
    {
        if(!$cliente)
        {
            $codigo_error = "NDC-000005";
            $mensaje_error = "No se han recibido los datos del cliente.";
            $tipo_error = "VALIDACION DE PARÁMETROS";
            return false;
        }
        else
        {
            $existe_cliente = $database->has("TBL_NODUM_COMERCIAL_CLIENTES",
                                            [
                                                "ID" => $cliente["ID"],
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ARCHIVADO" => 0
                                            ]
            );

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = "BDC-000016 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            if(!$existe_cliente)
            {
                $codigo_error = "NDC-000006";
                $mensaje_error = "El cliente con ID: " . $cliente["ID"] . " no existe o ha sido eliminado anteriormente.";
                $tipo_error = "VALIDACION DE PARÁMETROS";
                return false;
            }
        } 

        $cliente["TELEFONO_2"] = isset($cliente["TELEFONO_2"]) ? $cliente["TELEFONO_2"] : null;

        $data = $database->update(  "TBL_NODUM_COMERCIAL_CLIENTES",
                                    [
                                        "ARCHIVADO" => 1,
                                        "USUARIO_ACTUALIZACION" => $USUARIO
                                    ],
                                    [
                                        "ID" => $cliente["ID"],
                                        "ID_INSTANCIA" => $INSTANCIA,
                                    ]
        );

        // Borrado lógico en cascada de usuarios referidos a cliente
        $usuarios_archivados = $database->update("TBL_NODUM_COMERCIAL_CLIENTES_USUARIOS",
                                                    [
                                                        "ARCHIVADO" => 1,
                                                        "USUARIO_ACTUALIZACION" => $USUARIO
                                                    ],
                                                    [
                                                        "ID_CLIENTE" => $cliente["ID"],
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                    ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDC-000017 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
    }, true);

    if (!$mensaje_error) {
        $response["response"] = "success";
        $response["title"] = "¡Cliente eliminado correctamente!";
        $response["message"] = "El cliente ha sido eliminado correctamente.";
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
                                    "RUTA_SERVICIO" => "PUT::/eliminar/cliente/",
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
                            "title" => "Error al eliminar el cliente",
                            "message" => "No se pudo eliminar el cliente debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al eliminar el cliente",
                            "message" => "No se pudo eliminar el cliente debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    print_r(json_encode($response));
}, $entidad . "_delete_cliente");

// =============== INSERTAR CLIENTES MASIVAMENTE DE UN EXCEL ==================

$router->map( 'POST', "$entidad/carga_masiva/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $data = file_get_contents('php://input');
    $clientes_registro = json_decode($data, true);
    $response = array();

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use (&$INSTANCIA, $clientes_registro, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO)
    {   // comprobar que existen datos en clientes_registro
        if($clientes_registro)
        {
            foreach ($clientes_registro as $cliente)
            {

                /*if(isset($cliente["EMAIL"]) && $database->has("TBL_NODUM_COMERCIAL_CLIENTES", ['EMAIL' => trim($cliente["EMAIL"]), 'ID_INSTANCIA'=>$INSTANCIA, 'ARCHIVADO' => "0"]))
                {
                    $codigo_error = "SOP-000001";
                    $mensaje_error = "EL email del cliente <strong>".$cliente["EMAIL"]."</strong> existe, favor de asignar un email diferente a este cliente.";
                    $tipo_error = "REGLA NEGOCIO";	
                    return false;
                }*/

                if(isset($cliente["RFC"]) && !empty($cliente["RFC"]))
                {
                    $cliente_con_rfc = $database->get("TBL_NODUM_COMERCIAL_CLIENTES",
                        ["EMAIL"],
                        ['RFC' => trim($cliente["RFC"]), 'ID_INSTANCIA'=>$INSTANCIA, 'ARCHIVADO' => "0"]
                    );
                    // Si existe RFC Y no es el mismo cliente (diferente email)
                    if($cliente_con_rfc && $cliente_con_rfc["EMAIL"] !== $cliente["EMAIL"]) 
                        {
                            $codigo_error = "SOP-000002";
                            $mensaje_error = "EL RFC <strong>".$cliente["RFC"]."</strong> ya pertenece a otro cliente.";
                            $tipo_error = "REGLA NEGOCIO";
                            return false;
                        }
                }

                /*if(isset($cliente["TELEFONO_1"]) && $database->has("TBL_NODUM_COMERCIAL_CLIENTES", ['TELEFONO_1' => trim($cliente["TELEFONO_1"]), 'ID_INSTANCIA'=>$INSTANCIA, 'ARCHIVADO' => "0"]))
                {
                    $codigo_error = "SOP-000003";
                    $mensaje_error = "EL teléfono del cliente <strong>".$cliente["TELEFONO_1"]."</strong> existe, favor de asignar un télefono diferente a este cliente.";
                    $tipo_error = "REGLA NEGOCIO";	
                    return false;
                }*/
                
                if(isset($cliente["AGENTE_VENTAS"]) && !empty(trim($cliente["AGENTE_VENTAS"])))
                    {
                        if(!isset($cliente["ID_VENDEDOR_ASIGNADO"]) || empty($cliente["ID_VENDEDOR_ASIGNADO"]))
                            {
                                $codigo_error = "SOP-000004";
                                $mensaje_error = "El email del agente <strong>".$cliente["AGENTE_VENTAS"]."</strong> no corresponde a un agente de ventas válido en esta instancia.";
                                $tipo_error = "REGLA NEGOCIO";	
                                return false;
                            }

                        if(!$database->has("TBL_NODUM_USUARIOS_ROL", ['ID_USUARIO' => $cliente["ID_VENDEDOR_ASIGNADO"], 'ID_INSTANCIA' => $INSTANCIA,'ARCHIVADO' => "0"]))
                            {
                                $codigo_error = "SOP-000005";
                                $mensaje_error = "El agente de ventas seleccionado no pertenece a esta instancia.";
                                $tipo_error = "REGLA NEGOCIO";	
                                return false;
                            }
                        }
                        else
                            {
                                $cliente["ID_VENDEDOR_ASIGNADO"] = null;
                            }

                $cliente_existente = null;
                if(isset($cliente["EMAIL"]) && !empty($cliente["EMAIL"])) {
                    $cliente_existente = $database->get("TBL_NODUM_COMERCIAL_CLIENTES", 
                        ["ID"], 
                        ['EMAIL' => trim($cliente["EMAIL"]), 'ID_INSTANCIA'=>$INSTANCIA, 'ARCHIVADO' => "0"]
                    );
                }
                if($cliente_existente) {
                // ACTUALIZAR cliente existente
                $database->update("TBL_NODUM_COMERCIAL_CLIENTES",
                                    [
                                        "ID_EXTERNO" => $cliente["ID_EXTERNO"],
                                        "CLAVE" => trim($cliente["CLAVE"]),
                                        "NOMBRE" => $cliente["NOMBRE"],
                                        "RFC" => $cliente["RFC"],
                                        "DIRECCION" => $cliente["DIRECCION"],
                                        "TELEFONO_1" => $cliente["TELEFONO_1"],
                                        "TELEFONO_2" => $cliente["TELEFONO_2"],
                                        "RAZON_SOCIAL" => $cliente["RAZON_SOCIAL"],
                                        "BANCO" => $cliente["BANCO"],
                                        "NO_CUENTA" => $cliente["NO_CUENTA"],
                                        "CLAVE_INTERBANCARIA" => $cliente["CLABE_INTERBANCARIA"],
                                        "TITULAR" => $cliente["TITULAR"],
                                        "LIMITE_CREDITO" => $cliente["LIMITE_CREDITO"],
                                        "CREDITO_DISPONIBLE" => $cliente["CREDITO_DISPONIBLE"],
                                        "CREDITO_UTILIZADO" => $cliente["CREDITO_UTILIZADO"],
                                        "ID_VENDEDOR_ASIGNADO" => $cliente["ID_VENDEDOR_ASIGNADO"],
                                        "USUARIO_ACTUALIZACION" => $USUARIO
                                    ],
                                    ["ID" => $cliente_existente["ID"]]
                                );
                }
                else
                {
                $database->insert("TBL_NODUM_COMERCIAL_CLIENTES",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID_EXTERNO" => $cliente["ID_EXTERNO"],
                                        "CLAVE" => trim($cliente["CLAVE"]),
                                        "NOMBRE" => $cliente["NOMBRE"],
                                        "RFC" => $cliente["RFC"],
                                        "DIRECCION" => $cliente["DIRECCION"],
                                        "TELEFONO_1" => $cliente["TELEFONO_1"],
                                        "TELEFONO_2" => $cliente["TELEFONO_2"],
                                        "EMAIL" => $cliente["EMAIL"] ? trim($cliente["EMAIL"]) : null,
                                        "RAZON_SOCIAL" => $cliente["RAZON_SOCIAL"],
                                        "BANCO" => $cliente["BANCO"],
                                        "NO_CUENTA" => $cliente["NO_CUENTA"],
                                        "CLAVE_INTERBANCARIA" => $cliente["CLABE_INTERBANCARIA"],
                                        "TITULAR" => $cliente["TITULAR"],
                                        "LIMITE_CREDITO" => $cliente["LIMITE_CREDITO"],
                                        "CREDITO_DISPONIBLE" => $cliente["CREDITO_DISPONIBLE"],
                                        "CREDITO_UTILIZADO" => $cliente["CREDITO_UTILIZADO"],
                                        "ID_VENDEDOR_ASIGNADO" => $cliente["ID_VENDEDOR_ASIGNADO"],
                                        "USUARIO_CREACION" => $USUARIO,
                                        "USUARIO_ACTUALIZACION" => $USUARIO
                                    ]
                                );
                }

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = "BDS-000001 | $error_info[1]";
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
        $response = ["response"=>"success", "title" => "¡Operación exitosa!", 
                    "message"=>"Todos tus clientes fueron procesados y guardados exitosamente"];
        print_r(json_encode($response));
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
                                    "RUTA_SERVICIO" => "/nodum/clientes/carga_masiva",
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
                            "title" =>  "Error en el proceso de carga masiva de clientes",
                            "message" => "Hubo un problema interno al intentar crear guardar los clientes nuevos <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response"=>"error", 
                            "title" => "¡No logramos crear la carga masiva de clientes!", 
                            "message"=>"Hubo un problema interno al intentar crear guardar los clientes nuevos.<br> Código de error: <strong>".
                                        $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                        " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"
                        ];
        }
        print_r(json_encode($response));
    }
}, $entidad."insert_clientes_x_carga_masiva");

// =============== VERIFICAR CLIENTE ÚNICO ==================
$router->map( 'GET', "$entidad/validar-cliente-unico/", function(){
    global $database, $INSTANCIA;
    $response = array();

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    $validacion = "";
    $cliente_existente = null;

    $respuesta = $database->action(function($database) use (&$INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$validacion, &$cliente_existente) 
    {
        
        if(isset($_REQUEST["email"]) && $database->has("TBL_NODUM_COMERCIAL_CLIENTES", ['EMAIL' => trim($_REQUEST["email"]), 'ID_INSTANCIA'=>$INSTANCIA, 'ARCHIVADO' => "0"]))
        {
            // Cliente existe - devolver datos para actualizar
            $cliente_existente = $database->get("TBL_NODUM_COMERCIAL_CLIENTES", 
            ["ID", "CLAVE", "NOMBRE", "EMAIL"],
            ['EMAIL' => trim($_REQUEST["email"]), 'ID_INSTANCIA'=>$INSTANCIA, 'ARCHIVADO' => "0"]
        );
            $validacion = "UPDATE";
            $codigo_error = "UPDATE-001";
            $mensaje_error = "Cliente existente - se actualizará";
            return "update";
        }

        /*if(isset($_REQUEST["rfc"]) && $database->has("TBL_NODUM_COMERCIAL_CLIENTES", ['RFC' => trim($_REQUEST["rfc"]), 'ID_INSTANCIA'=>$INSTANCIA, 'ARCHIVADO' => "0"]))
        {
            $codigo_error = "SOP-000002";
            $mensaje_error = "EL email del rfc ya existe, favor de asignar un email diferente a este rfc.";
            $tipo_error = "REGLA NEGOCIO";
            $validacion = "RFC";
            return false;
        }

        if(isset($_REQUEST["telefono"]) && $database->has("TBL_NODUM_COMERCIAL_CLIENTES", ['TELEFONO_1' => trim($_REQUEST["telefono"]), 'ID_INSTANCIA'=>$INSTANCIA, 'ARCHIVADO' => "0"]))
        {
            $codigo_error = "SOP-000003";
            $mensaje_error = "EL email del telefono_1 ya existe, favor de asignar un email diferente a este telefono_1.";
            $tipo_error = "REGLA NEGOCIO";	
            $validacion = "TELEFONO";
            return false;
        }*/

        return true;
    }, true);


    if($respuesta === "update")
    {
        $response = ["response"=>"update", "title" => "Cliente Existente",
            "message"=>"El cliente existe y será actualizado",
            "data" => $cliente_existente];
        print_r(json_encode($response));
    }
    else if($respuesta)
    {
        $response = ["response"=>"success", "title" => "¡Operación exitosa!",
            "message"=>"El cliente es válido para insertar"];
        print_r(json_encode($response));
    }
    else
    {
        
        $response = ["response"=>"error", "title" => "Cliente Inválido", 
        "message" => "Algunos datos del cliente ya existen", "data" => $validacion];
        print_r(json_encode($response));
    }
    
}, $entidad."_validate_client_unique");


// ========= GET PERMISOS CLIENTE GENERALES =======
$router->map('GET', "$entidad/permisos/", function(){
    global $database, $INSTANCIA, $USUARIO;

    //parametros
    $id_cliente = $_REQUEST['cliente'];

    //variables
    $codigo_error = '';
    $mensaje_error = '';
    $tipo_error = '';
    $data = [];

    $respuesta = $database->action(function($database)use($id_cliente, &$codigo_error, &$mensaje_error, &$tipo_error, &$data, $INSTANCIA)
    {
        // Obtener permisos generales
            $permisos_generales = $database->select("TBL_NODUM_PERMISOS_GENERALES_CLIENTES", "*", 
                                                        [
                                                            "ARCHIVADO" => 0,
                                                            "AREA" => 'PRODUCTO',
                                                            "ID_INSTANCIA" => $INSTANCIA
                                                        ]
            );

            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = "BDC-000001 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

        // Obtener permisos específicos del cliente
            $permisos_cliente = $database->select("TBL_NODUM_PERMISOS_POR_CLIENTE", 
                                                    [
                                                        "[><]TBL_NODUM_PERMISOS_GENERALES_CLIENTES" => ["TBL_NODUM_PERMISOS_POR_CLIENTE.ID_PERMISO" => "ID"]
                                                    ], 
                                                    [
                                                        "TBL_NODUM_PERMISOS_POR_CLIENTE.TIENE_PERMISO",
                                                        "TBL_NODUM_PERMISOS_POR_CLIENTE.FECHA_CREACION",
                                                        "TBL_NODUM_PERMISOS_GENERALES_CLIENTES.NOMBRE",
                                                        "TBL_NODUM_PERMISOS_GENERALES_CLIENTES.ID"
                                                    ], 
                                                    [
                                                        "TBL_NODUM_PERMISOS_POR_CLIENTE.ID_CLIENTE" => $id_cliente,
                                                        "TBL_NODUM_PERMISOS_POR_CLIENTE.ARCHIVADO" => 0,
                                                        "TBL_NODUM_PERMISOS_POR_CLIENTE.ID_INSTANCIA" => $INSTANCIA
                                                    ]
            );

            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDC-000002 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

        // Combinacion de permisos
            $comparativo = [];

            foreach ($permisos_cliente as $permiso_cliente) 
            {
                $comparativo[$permiso_cliente['ID']] = $permiso_cliente;
            }

            foreach ($permisos_generales as $permiso_general) 
            {
                $id_permiso = $permiso_general['ID'];
                if (isset($comparativo[$id_permiso])) 
                {
                    $permiso_cliente = $comparativo[$id_permiso];
                    $data[] = [
                            'ID' => $id_permiso,
                            'NOMBRE' => $permiso_general['NOMBRE'],
                            'TIENE_PERMISO' => $permiso_cliente['TIENE_PERMISO']
                    ];
                } 
                else 
                {
                    $data[] = [
                            'ID' => $id_permiso,
                            'NOMBRE' => $permiso_general['NOMBRE'],
                            'TIENE_PERMISO' => 1
                    ];
                }
            }

        if(!$data)
        {
            $codigo_error = "NDC-000001";
            $mensaje_error = "Error al obtener los permisos";
            $tipo_error = "VALIDACION DATA OBTENIDA";
            return false;
        }

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => 'success',
                        "title" => 'Datos obtenidos con exito',
                        "message" => 'Datos de los permisos obtenidos con exito',
                        "data" => $data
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
                                "RUTA_SERVICIO" => "/permisos/",
                                "UBICACION_ARCHIVO" => "nodum-clientes.php",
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

        }, true);

        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "Error en la obtencion de datos de los permisos",
                            "message" => "No se pudo recuperar los permisos existentes <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error en la obtencion de datos de los permisos",
                            "message" => "No se pudo recuperar los permisos existentes <br> CODIGO: <b>". $codigo_error ."</b> <br>Mensaje: <b>". $mensaje_error ."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));

}, $entidad."_get_all_permisos");

// ========= GET PRECIO PERSONALIZADO DE PRODUCTO POR CLIENTE =======
$router->map('GET', "$entidad/precios_por_cliente/", function(){
    global $database, $INSTANCIA, $USUARIO;

    //parametros
    $id_cliente = $_REQUEST['cliente'];
    $id_producto = $_REQUEST['producto'];

    //variables
    $mensaje_error = '';
    $codigo_error = '';
    $tipo_error = '';
    $data = [];

    $respuesta = $database->action(function($database)use (&$tipo_error, &$mensaje_error, &$codigo_error, &$data, $id_cliente, $id_producto, $INSTANCIA)
    {

        $where = [
            "TBL_NODUM_PRODUCTOS_PRECIOS_POR_CLIENTE.ID_CLIENTE" => $id_cliente,
            "TBL_NODUM_PRODUCTOS_PRECIOS_POR_CLIENTE.ARCHIVADO" => 0,
            "TBL_NODUM_PRODUCTOS_PRECIOS_POR_CLIENTE.ID_INSTANCIA" => $INSTANCIA
        ];

        if($id_producto != 'null' && $id_producto != '')
        {
            $where["TBL_NODUM_PRODUCTOS_PRECIOS_POR_CLIENTE.ID_PRODUCTO"] = $id_producto;
        }

        $data = $database->select("TBL_NODUM_PRODUCTOS_PRECIOS_POR_CLIENTE",
                                [
                                    "[><]TBL_NODUM_INVENTARIO_PRODUCTOS" => ["TBL_NODUM_PRODUCTOS_PRECIOS_POR_CLIENTE.ID_PRODUCTO" => "ID"]
                                ],
                                [
                                    "TBL_NODUM_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO",
                                    "TBL_NODUM_INVENTARIO_PRODUCTOS.COSTO_REFERENCIA",
                                    "TBL_NODUM_PRODUCTOS_PRECIOS_POR_CLIENTE.ID_PRODUCTO",
                                    "TBL_NODUM_PRODUCTOS_PRECIOS_POR_CLIENTE.PRECIO_PERSONALIZADO",
                                    "TBL_NODUM_PRODUCTOS_PRECIOS_POR_CLIENTE.FECHA_CREACION",
                                    "TBL_NODUM_PRODUCTOS_PRECIOS_POR_CLIENTE.ARCHIVADO"
                                ],
                                $where
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDC-000003 | ".$error_info[1];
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
                        "title" => "Datos obtenidos correctamente!",
                        "message" => "Precio de productos obtenidos correctamente",
                        "data" => $data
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
                                "RUTA_SERVICIO" => "/precios_por_cliente/",
                                "UBICACION_ARCHIVO" => "nodum-clientes.php",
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

        }, true);

        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "Error en la obtencion de datos de los precios de los productos o producto",
                            "message" => "No se pudo recuperar los precios de los productos <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error en la obtencion de datos de los precios de los productos o producto",
                            "message" => "No se pudo recuperar los precios de los productos <br> CODIGO: <b>". $codigo_error ."</b> <br>Mensaje: <b>". $mensaje_error ."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));

}, $entidad."_get_precios_productos_");

// ======== INSERT PRECIOS PERSONALIZADO DE PRODUCTO POR CLIENTE ========
$router->map('POST', "$entidad/precio_personalizado_producto/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $datos = file_get_contents('php://input');
    $datos = json_decode($datos, true);

    //variables
    $codigo_error = '';
    $mensaje_error = '';
    $tipo_error = '';

    $respuesta = $database->action(function($database)use($datos, $USUARIO, $INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error){
        
        //validacion de datos
            $clave_requeridas = ["ID_CLIENTE", "ID_PRODUCTO", "PRECIO_PERSONALIZADO"];

            if(!$datos)
            {
                $codigo_error = "NDC-000002";
                $mensaje_error = "No se ha recibido parámetros";
                $tipo_error = "PARAMETROS FALTANTES";
                return false;
            }

            foreach($clave_requeridas as $clave)
            {
                if (!array_key_exists($clave, $datos) || $datos[$clave] === null || $datos[$clave] === '' || $datos[$clave] == 'undefined')
                {
                    $codigo_error = "NDC-000003";
                    $mensaje_error = "No se han recibido los parámetros necesarios para ejecutar esta acción, problema con datos en la clave: " . $clave;
                    $tipo_error = "PARAMETROS FALTANTES";
                    return false;
                }
            }

        //Insercion de datos
            $existe_registro = $database->get("TBL_NODUM_PRODUCTOS_PRECIOS_POR_CLIENTE", "*", 
                                                [
                                                    "ID_CLIENTE" => $datos["ID_CLIENTE"],
                                                    "ID_PRODUCTO" => $datos["ID_PRODUCTO"]
                                                ]
            );
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDC-000004 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if(!($existe_registro))
            {
                $database->insert("TBL_NODUM_PRODUCTOS_PRECIOS_POR_CLIENTE",
                            [
                                "ID_CLIENTE" => $datos['ID_CLIENTE'],
                                "ID_PRODUCTO" => $datos['ID_PRODUCTO'],
                                "ID_INSTANCIA" => $INSTANCIA,
                                "PRECIO_PERSONALIZADO" => $datos['PRECIO_PERSONALIZADO'],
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
                    $codigo_error = "BDC-000005 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                $movimiento_precio = $database->id();
            }
            else
            {
                $database->update("TBL_NODUM_PRODUCTOS_PRECIOS_POR_CLIENTE",
                            [
                                "PRECIO_PERSONALIZADO" => $datos['PRECIO_PERSONALIZADO'],
                                "FECHA_ACTUALIZACION" => Medoo\Medoo::raw("NOW()"),
                                "USUARIO_ACTUALIZACION" => $USUARIO,
                            ],
                            [
                                "ID_CLIENTE" => $datos['ID_CLIENTE'],
                                "ID_PRODUCTO" => $datos['ID_PRODUCTO'],
                                "ID_INSTANCIA" => $INSTANCIA,
                                "ARCHIVADO" => 0,
                                "ID" => $existe_registro['ID']
                            ]
                );
                $error_info = $database->error();
                if ($error_info[2]) 
                {
                    $codigo_error = "BDC-000006 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                $movimiento_precio = $existe_registro['ID'];
            }

            $database->insert("TBL_NODUM_PRODUCTOS_PRECIOS_BITACORA",
                            [
                                "ID_INSTANCIA" => $INSTANCIA,
                                "ID_PRECIO" => $movimiento_precio,
                                "PRECIO_ANTERIOR" =>  $existe_registro ? ($existe_registro['PRECIO_PERSONALIZADO'] ?? 0.00) : 0.00,
                                "PRECIO_NUEVO" => $datos['PRECIO_PERSONALIZADO'],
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
                $codigo_error = "BDC-000007 | ".$error_info[1];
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
                        "title" => "El proceso se culminó con éxito",
                        "message" => "Actualización realizada correctamente",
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
                                    "RUTA_SERVICIO" => "/precio_personalizado_producto/",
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
                            "title" => "Error en el proceso de actualización de precio",
                            "message" => "No se pudo actualizar el precio del producto <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error en el proceso de actualización de precio",
                            "message" => "No se pudo actualizar el precio del producto: <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));

}, $entidad."_insert_precio_personalizado_producto");

// ======== INSERT PERMISOS DEL CLIENTE ========
$router->map('POST', "$entidad/permisos_cliente/",function(){
    global $database, $INSTANCIA, $USUARIO;

    $datos = file_get_contents('php://input');
    $datos = json_decode($datos, true);

    //variables
    $codigo_error = '';
    $mensaje_error = '';
    $tipo_error = '';

    $respuesta = $database->action(function($database)use($datos, $USUARIO, $INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error){

        //validacion de datos
            $clave_requeridas = ["ID_CLIENTE", "ID_PERMISO", "TIENE_PERMISO"];

            if(!$datos)
            {
                $codigo_error = "NDC-000004";
                $mensaje_error = "No se ha recibido parámetros";
                $tipo_error = "PARAMETROS FALTANTES";
                return false;
            }

            foreach ($datos as $permiso) 
            {
                foreach($clave_requeridas as $clave)
                {
                    if (!array_key_exists($clave, $permiso) || $permiso[$clave] === '' || $permiso[$clave] === 'undefined' || ($clave === "TIENE_PERMISO" && !in_array($permiso[$clave], [0, 1], true)))
                    {
                        $codigo_error = "NDC-000005";
                        if ($clave === "TIENE_PERMISO" && !in_array($permiso[$permiso], [0, 1], true))
                        {
                            $mensaje_error = "El valor que se está enviando no es valido.";
                            $tipo_error = "VALOR INVALIDO";
                        } 
                        else 
                        {
                            $mensaje_error = "No se han recibido los parámetros necesarios para ejecutar esta acción, problema con datos en la clave: " . $clave;
                            $tipo_error = "PARAMETROS FALTANTES";
                        }
                        return false;
                    }
                }

                //Insercion de datos
                    $existe_permisos = $database->select(   "TBL_NODUM_PERMISOS_POR_CLIENTE","*",
                                                                [
                                                                    "ID_CLIENTE" => $permiso["ID_CLIENTE"],
                                                                    "ID_PERMISO" => $permiso["ID_PERMISO"],
                                                                ]
                    );
                    $error_info = $database->error();
                    if ($error_info[2]) 
                    {
                        $codigo_error = "BDC-000008 | ".$error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }


                    if(!($existe_permisos))
                    {
                        
                        $database->insert("TBL_NODUM_PERMISOS_POR_CLIENTE",
                                            [
                                                "ID_CLIENTE" => $permiso["ID_CLIENTE"],
                                                "ID_PERMISO" => $permiso["ID_PERMISO"],
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "TIENE_PERMISO" => $permiso["TIENE_PERMISO"],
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
                            $codigo_error = "BDC-000009 | ".$error_info[1];
                            $mensaje_error = $error_info[2];
                            $tipo_error = "CONSULTA SQL";
                            return false;
                        }
                    }
                    else
                    {
                        $database->update("TBL_NODUM_PERMISOS_POR_CLIENTE",
                                            [
                                                "TIENE_PERMISO" => $permiso["TIENE_PERMISO"],
                                                "FECHA_ACTUALIZACION" => Medoo\Medoo::raw("NOW()"),
                                                "USUARIO_ACTUALIZACION" => $USUARIO
                                            ],
                                            [
                                                "ID_CLIENTE" => $permiso["ID_CLIENTE"],
                                                "ID_PERMISO" => $permiso["ID_PERMISO"],
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ARCHIVADO" => 0
                                            ]
                        );
                        $error_info = $database->error();
                        if ($error_info[2]) 
                        {
                            $codigo_error = "BDC-000010 | ".$error_info[1];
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
        $response = [
                        "response" => "success",
                        "title" => "El proceso se culminó con éxito",
                        "message" => "Actualización de permisos realizadas correctamente",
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
                                    "RUTA_SERVICIO" => "/permisos_cliente/",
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
                            "title" => "Error en el proceso de asigancion de permisos",
                            "message" => "No se pudo asignar el permiso o permisos <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error en el proceso de asigancion de permisos",
                            "message" => "No se pudo asignar el permiso o permisos: <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));

}, $entidad."_post_permisos_cliente");

// ======== GET TODOS LOS PRODUCTOS ==============
$router->map('GET', "$entidad/all_productos/", function(){
    global $database, $INSTANCIA, $USUARIO;

    //parametros de paginacion y filtrado
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];
    $busqueda = $_REQUEST["busqueda"];
    $id_cliente = $_REQUEST["id_cliente"];

    //variables
    $mensaje_error = '';
    $codigo_error = '';
    $tipo_error = '';
    $data = [];
    $total_productos = 0;

    $respuesta = $database->action(function($database) use (&$mensaje_error, &$codigo_error, &$tipo_error, &$data, &$total_productos, $INSTANCIA, $pagina, $registros_pagina, $busqueda, $id_cliente)
    {
        
        $where = [
            "TBL_NODUM_INVENTARIO_PRODUCTOS.ARCHIVADO" => 0,
            "TBL_NODUM_INVENTARIO_PRODUCTOS.ID_INSTANCIA" => $INSTANCIA,
            "TBL_NODUM_PRODUCTOS_PRECIOS_POR_CLIENTE.ID_CLIENTE" => $id_cliente,
            "TBL_NODUM_PRODUCTOS_PRECIOS_POR_CLIENTE.ARCHIVADO" => 0,
            "ORDER" => ["TBL_NODUM_INVENTARIO_PRODUCTOS.ID" => "DESC"]
        ];

       if ($pagina != 'null' && $registros_pagina != 'null' ) 
       {
            $where["LIMIT"] = [ (($pagina - 1) * $registros_pagina), $registros_pagina];
       }
       if ($busqueda != 'null' && $busqueda != '')
       {
            $where["OR"] = [
                "NOMBRE_PRODUCTO[~]" => $busqueda,
                "SKU[~]" => $busqueda,
                "DESCRIPCION[~]" => $busqueda
            ];
        }

        $data = $database->select("TBL_NODUM_INVENTARIO_PRODUCTOS",
                                [
                                    "[><]TBL_SUPERADMIN_INSTANCIAS" => ["TBL_NODUM_INVENTARIO_PRODUCTOS.ID_INSTANCIA" => "ID"],
                                    "[>]TBL_NODUM_PRODUCTOS_PRECIOS_POR_CLIENTE" => ["TBL_NODUM_INVENTARIO_PRODUCTOS.ID" => "ID_PRODUCTO"]
                                ],
                                [
                                    "TBL_NODUM_INVENTARIO_PRODUCTOS.ID",
                                    "TBL_NODUM_INVENTARIO_PRODUCTOS.ID_EXTERNO",
                                    "TBL_SUPERADMIN_INSTANCIAS.NOMBRE(INSTANCIA)",
                                    "TBL_NODUM_INVENTARIO_PRODUCTOS.ID_PROVEEDOR",
                                    "TBL_NODUM_INVENTARIO_PRODUCTOS.SKU",
                                    "TBL_NODUM_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO",
                                    "TBL_NODUM_INVENTARIO_PRODUCTOS.IMAGEN",
                                    "TBL_NODUM_INVENTARIO_PRODUCTOS.UNIDAD_MEDIDA",
                                    "TBL_NODUM_INVENTARIO_PRODUCTOS.DESCRIPCION",
                                    "TBL_NODUM_INVENTARIO_PRODUCTOS.PRECIO_REFERENCIA",
                                    "TBL_NODUM_INVENTARIO_PRODUCTOS.COSTO_REFERENCIA",
                                    "TBL_NODUM_INVENTARIO_PRODUCTOS.TIPO",
                                    "TBL_NODUM_INVENTARIO_PRODUCTOS.FECHA_CREACION",
                                    "TBL_NODUM_INVENTARIO_PRODUCTOS.FECHA_ACTUALIZACION",
                                    "TBL_NODUM_INVENTARIO_PRODUCTOS.USUARIO_CREACION",
                                    "TBL_NODUM_PRODUCTOS_PRECIOS_POR_CLIENTE.PRECIO_PERSONALIZADO"

                                ],
                                $where
        );

        $total_productos = count($data);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDC-000011 | ".$error_info[1];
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
                        "title" => "Datos obtenidos correctamente!",
                        "message" => "Datos de productos obtenidos correctamente",
                        "data" => [
                                        "productos" => $data,
                                        "num_productos" => $total_productos
                                    ]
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
                                "RUTA_SERVICIO" => "/all_productos/",
                                "UBICACION_ARCHIVO" => "nodum-clientes.php",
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

        }, true);

        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "Error en la obtencion de datos de los productos",
                            "message" => "No se pudo recuperar los productos <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error en la obtencion de datos de los productos o producto",
                            "message" => "No se pudo recuperar los productos <br> CODIGO: <b>". $codigo_error ."</b> <br>Mensaje: <b>". $mensaje_error ."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));

}, $entidad."_get_all_productos");

// **********************************************************************************
// ********************************** COTIZACIONES **********************************
// **********************************************************************************

// ======== GET TODOS LAS COTIZACIONES ==============
$router->map('GET', "$entidad/cotizaciones/cotizacion_cliente/", function(){
    global $database, $INSTANCIA, $USUARIO;

    //parametros de paginacion y filtrado
    $id_cliente = $_REQUEST["id_cliente"];
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];
    $busqueda = $_REQUEST["busqueda"];

    //variables
    $mensaje_error = '';
    $codigo_error = '';
    $tipo_error = '';
    $data = [];
    $total_cotizaciones = 0;

    $respuesta = $database->action(function($database) use (&$mensaje_error, &$codigo_error, &$tipo_error, &$data, &$total_cotizaciones, $INSTANCIA, $pagina, $registros_pagina, $busqueda, $id_cliente){
        
        $where = [
            "TBL_NODUM_VENTAS_COTIZACIONES.ARCHIVADO" => 0,
            "TBL_NODUM_VENTAS_COTIZACIONES.ID_INSTANCIA" => $INSTANCIA,
            "TBL_NODUM_VENTAS_COTIZACIONES.ID_CLIENTE" => $id_cliente,
            "ORDER" => ["TBL_NODUM_VENTAS_COTIZACIONES.ID" => "DESC"]
        ];

       if ($pagina != 'null' && $registros_pagina != 'null' ) 
       {
            $where["LIMIT"] = [ (($pagina - 1) * $registros_pagina), $registros_pagina];
       }
       if ($busqueda != 'null' && $busqueda != '')
       {
            $where["OR"] = [
                "TBL_NODUM_VENTAS_COTIZACIONES.FOLIO_COTIZACION[~]" => $busqueda,
                "TBL_NODUM_VENTAS_COTIZACIONES.COMENTARIOS[~]" => $busqueda
            ];
        }

        $data = $database->select(  "TBL_NODUM_VENTAS_COTIZACIONES",
                                    [
                                        "[>]TBL_NODUM_COMERCIAL_CLIENTES" => ["ID_CLIENTE" => "ID"],
                                        "[>]TBL_NODUM_INVENTARIO_ALMACENES" => ["ID_ALMACEN" => "ID"]
                                    ],
                                    [
                                        "TBL_NODUM_VENTAS_COTIZACIONES.ID(ID)",
                                        "TBL_NODUM_VENTAS_COTIZACIONES.FOLIO_COTIZACION",
                                        "TBL_NODUM_VENTAS_COTIZACIONES.SUBTOTAL",
                                        "TBL_NODUM_VENTAS_COTIZACIONES.STATUS",
                                        "TBL_NODUM_VENTAS_COTIZACIONES.COMENTARIOS",
                                        "TBL_NODUM_VENTAS_COTIZACIONES.FECHA_CREACION",
                                        "TBL_NODUM_COMERCIAL_CLIENTES.ID(ID_CLIENTE)",
                                        "TBL_NODUM_COMERCIAL_CLIENTES.NOMBRE(CLIENTE)",
                                        "TBL_NODUM_INVENTARIO_ALMACENES.ID(ID_ALMACEN)",
                                        "TBL_NODUM_INVENTARIO_ALMACENES.NOMBRE_ALMACEN(ALMACEN)"  
                                    ],
                                    $where
        );

        $total_cotizaciones = count($data);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDC-000012 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(!$data)
        {
            $codigo_error = "NDC-000007";
            $mensaje_error = "Error al obtener las cotizaciones del cliente";
            $tipo_error = "VALIDACION DATA OBTENIDA";
            return false;
        }

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "Datos obtenidos correctamente!",
                        "message" => "Datos de cotizaciones obtenidos correctamente",
                        "data" => [
                                        "cotizaciones" => $data,
                                        "num_cotizaciones" => $total_cotizaciones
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
                                    "RUTA_SERVICIO" => "GET::/cotizaciones/cotizacion_cliente/",
                                    "UBICACION_ARCHIVO" => "nodum_clientes.php",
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
                            "message" => "No se pudo obtener la información de las cotizaciones del cliente <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error en la obtención de las cotizaciones",
                            "message" => "No se pudo obtener la información de las cotizaciones del cliente. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                        ];
        }
    }

    print_r(json_encode($response));

}, $entidad."_get_cotizaciones_cliente");


// ==================== GET DETALLES COTIZACION BY ID =====================
$router->map('GET', "$entidad/cotizaciones/cotizacion_detalle/", function () {
    global $database, $INSTANCIA;
    
    //parametros de paginacion y filtrado
    $id_cotizacion = $_REQUEST["id_cotizacion"];
    
    //variables
    $mensaje_error = '';
    $codigo_error = '';
    $tipo_error = '';
    $cotizacion = [];
    $cliente = [];
    $producto = [];

    $respuesta = $database->action(function($database) use (&$mensaje_error, &$codigo_error, &$tipo_error, &$cotizacion, &$cliente, &$producto, $INSTANCIA, $id_cotizacion)
    {
        $cotizacion = $database -> select("TBL_NODUM_VENTAS_COTIZACIONES", 
                                        [                                        
                                            "[>]TBL_NODUM_COMERCIAL_CLIENTES" => ["ID_CLIENTE" => "ID"],
                                            "[>]TBL_NODUM_INVENTARIO_ALMACENES" => ["ID_ALMACEN" => "ID"],
                                            "[><]TBL_SUPERADMIN_INSTANCIAS" => ["ID_INSTANCIA" => "ID"],
                                            "[>]TBL_SUPERADMIN_USUARIOS" => ["USUARIO_CREACION" => "ID"],                                        
                                        ],
                                        [
                                            "TBL_NODUM_VENTAS_COTIZACIONES.ID",
                                            "TBL_NODUM_VENTAS_COTIZACIONES.ID_CLIENTE",
                                            "TBL_NODUM_VENTAS_COTIZACIONES.ID_ALMACEN",
                                            "TBL_NODUM_VENTAS_COTIZACIONES.FOLIO_COTIZACION",
                                            "TBL_NODUM_VENTAS_COTIZACIONES.SUBTOTAL",
                                            "TBL_NODUM_VENTAS_COTIZACIONES.STATUS",
                                            "TBL_NODUM_VENTAS_COTIZACIONES.COMENTARIOS",
                                            "TBL_NODUM_VENTAS_COTIZACIONES.FECHA_CREACION",                                        
                                            "TBL_NODUM_INVENTARIO_ALMACENES.NOMBRE_ALMACEN (ALMACEN)",
                                            "TBL_NODUM_INVENTARIO_ALMACENES.DIRECCION_ALMACEN",
                                            "TBL_SUPERADMIN_USUARIOS.NOMBRE (AUTORIZO)",
                                            "TBL_SUPERADMIN_USUARIOS.EMAIL (EMAIL_AUTORIZO)",
                                            "TBL_SUPERADMIN_INSTANCIAS.TITULO(NEGOCIO)",
                                        ],
                                        [
                                            "TBL_NODUM_VENTAS_COTIZACIONES.ID" => $id_cotizacion
                                        ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDC-000013 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(!$cotizacion)
        {
            $codigo_error = "NDC-000008";
            $mensaje_error = "Error al obtener la cotizacion del cliente";
            $tipo_error = "VALIDACION DATA OBTENIDA";
            return false;
        }

        $cliente = $database->select("TBL_NODUM_COMERCIAL_CLIENTES", "*", ["ID" => $cotizacion[0]["ID_CLIENTE"]]);
        
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDC-000014 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(!$cliente)
        {
            $codigo_error = "NDC-000009";
            $mensaje_error = "Error al obtener la informacion del cliente";
            $tipo_error = "VALIDACION DATA OBTENIDA";
            return false;
        }

        $producto = $database -> select("TBL_NODUM_VENTAS_COTIZACIONES_DETALLES",
                                            [
                                                "[><]TBL_NODUM_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID"],                                            
                                                "[><]TBL_NODUM_VENTAS_COTIZACIONES" => ["ID_COTIZACION" => "ID"],
                                            ],
                                            [
                                                "TBL_NODUM_VENTAS_COTIZACIONES_DETALLES.ID",
                                                "TBL_NODUM_VENTAS_COTIZACIONES_DETALLES.ID_PRODUCTO",
                                                "TBL_NODUM_VENTAS_COTIZACIONES_DETALLES.ID_COTIZACION",
                                                "TBL_NODUM_VENTAS_COTIZACIONES_DETALLES.CANTIDAD",
                                                "TBL_NODUM_VENTAS_COTIZACIONES_DETALLES.PRECIO_VENTA",
                                                "TBL_NODUM_VENTAS_COTIZACIONES_DETALLES.DESCUENTO_EFECTIVO",
                                                "TBL_NODUM_VENTAS_COTIZACIONES_DETALLES.DESCUENTO_PORCENTUAL",
                                                "TBL_NODUM_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO",
                                                "TBL_NODUM_INVENTARIO_PRODUCTOS.SKU",
                                                "TBL_NODUM_INVENTARIO_PRODUCTOS.ID_PROVEEDOR(PROVEEDOR)",

                                            ],
                                            [
                                                "TBL_NODUM_VENTAS_COTIZACIONES_DETALLES.ID_COTIZACION" => $id_cotizacion,
                                                "TBL_NODUM_VENTAS_COTIZACIONES_DETALLES.ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_NODUM_VENTAS_COTIZACIONES_DETALLES.ARCHIVADO" => 0
                                            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDC-000015 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(!$producto)
        {
            $codigo_error = "NDC-000010";
            $mensaje_error = "Error al obtener la informacion del producto de la cotizacion";
            $tipo_error = "VALIDACION DATA OBTENIDA";
            return false;
        }
        
        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "Datos obtenidos correctamente!",
                        "message" => "Datos de la cotizacion obtenida correctamente",
                        "data" => [
                                        "cotizacion" => $cotizacion,
                                        "cliente" => $cliente,
                                        "producto" => $producto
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
                                    "RUTA_SERVICIO" => "GET::/cotizaciones/cotizacion_detalle/",
                                    "UBICACION_ARCHIVO" => "nodum_clientes.php",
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
                            "message" => "No se pudo obtener la información de la cotizacion seleccionada <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error en la obtención de la cotizacion",
                            "message" => "No se pudo obtener la información de la cotizacion seleccionada. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                        ];
        }
    }

    print_r(json_encode($response));

}, $entidad . "get_cotizacion_by_id");


// ==================== POST CREAR COTIZACION =====================
$router->map('POST', "$entidad/cotizaciones/crear_cotizacion/", function() {
    global $database, $INSTANCIA, $USUARIO;

    $data = file_get_contents('php://input');
    $data = json_decode($data, true);

    //variables
    $mensaje_error = '';
    $codigo_error = '';
    $tipo_error = '';
    $folio = '';

    $respuesta = $database->action(function($database) use ($data, $INSTANCIA, $USUARIO, &$codigo_error, &$mensaje_error, &$tipo_error, &$folio) 
    {    
        // Validación de parámetros
        $claves_requeridas = ["PRODUCTOS", "SUBTOTAL", "ID_CLIENTE"];
    
        if(!$data) 
        {
            $codigo_error = "SOP-000004";
            $mensaje_error = "No se han recibido datos";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }

        //Informacion del cliente
        $cliente = $database -> get( "TBL_NODUM_COMERCIAL_CLIENTES",
                                        [
                                            "TBL_NODUM_COMERCIAL_CLIENTES.ID",
                                            "TBL_NODUM_COMERCIAL_CLIENTES.CLAVE",
                                            "TBL_NODUM_COMERCIAL_CLIENTES.NOMBRE",
                                        ],
                                        [
                                            "TBL_NODUM_COMERCIAL_CLIENTES.ID" => $data["ID_CLIENTE"],
                                            "TBL_NODUM_COMERCIAL_CLIENTES.ID_INSTANCIA" => $INSTANCIA,
                                            "TBL_NODUM_COMERCIAL_CLIENTES.ARCHIVADO" => 0,
                                        ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDC-000016 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(!$cliente)
        {
            $codigo_error = "NDC-000011";
            $mensaje_error = "Error al obtener la informacion del cliente para la cotizacion";
            $tipo_error = "VALIDACION DATA OBTENIDA";
            return false;
        }

        //Control del folio de la cotización
        $existe_folio = $database->get("TBL_NODUM_COTIZACION_FOLIOS_CLIENTES", "CONSECUTIVO",         
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ID_CLIENTE" => $cliente["ID"],
                                        ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDC-000017 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        //Verificar si existe la combinación ID_CLIENTE - ID_INSTANCIA
        if (!$existe_folio)
        {
            //Si no existe: insertar un nuevo registro con CONSECUTIVO = 1
            $database->insert("TBL_NODUM_COTIZACION_FOLIOS_CLIENTES", 
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_CLIENTE" => $cliente["ID"],
                                ]
            );
            
            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = "BDC-000018 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
        }

        // Obtener el CONSECUTIVO
        $folio = $database->get("TBL_NODUM_COTIZACION_FOLIOS_CLIENTES", "CONSECUTIVO",         
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID_CLIENTE" => $cliente["ID"],
                                    ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDC-000019 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(!$folio)
        {
            $codigo_error = "NDC-000012";
            $mensaje_error = "Error al obtener el folio para la cotizacion";
            $tipo_error = "VALIDACION DATA OBTENIDA";
            return false;
        }

        // Rellenar de ceros a la izquierda el folio
        $folio = str_pad($folio, 9, "0", STR_PAD_LEFT);
        $folio = "COT-".$cliente["CLAVE"] . "-" .$folio;

        // Crear cotizacion
        $database -> insert("TBL_NODUM_VENTAS_COTIZACIONES",
                                [
                                    
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_CLIENTE" => $cliente["ID"],
                                    "FOLIO_COTIZACION" => $folio,
                                    "USUARIO_CREACION" =>  $USUARIO,
                                    "SUBTOTAL" =>  $data["SUBTOTAL"],
                                ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDC-000020 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $id_cotizacion = $database->id();

        // Actualizar el consecutivo
        $database->update("TBL_NODUM_COTIZACION_FOLIOS_CLIENTES",
                            [
                                "CONSECUTIVO[+]" => 1
                            ],
                            [
                                "ID_INSTANCIA" => $INSTANCIA,
                                "ID_CLIENTE" => $cliente["ID"],
                            ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDC-000022 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
    
        // Insertar productos a la cotizacion
        foreach ($data["PRODUCTOS"] as $producto) 
        {    
            if(!($database->has("TBL_NODUM_INVENTARIO_PRODUCTOS", ["ID" => $producto["ID"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0]))) 
            {
                $codigo_error = "SOP-000005";
                $mensaje_error = "El producto con ID: " . $producto["ID"] ." no existe en la instancia actual";
                $tipo_error = "VALIDACION DATA OBTENIDA";
                return false;
            }

            $database -> insert("TBL_NODUM_VENTAS_COTIZACIONES_DETALLES",
                                    [                                
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID_COTIZACION" => $id_cotizacion,
                                        "ID_PRODUCTO" => $producto["ID"],
                                        "CANTIDAD" => $producto["CANTIDAD"],
                                        "PRECIO_VENTA" => $producto["PRECIO_REFERENCIA"],
                                        "DESCUENTO_PORCENTUAL" =>  isset($producto["DESCUENTO_PORCENTUAL"]) ? $producto["DESCUENTO_PORCENTUAL"] : NULL,
                                        "DESCUENTO_EFECTIVO" =>  isset($producto["DESCUENTO_EFECTIVO"]) ? $producto["DESCUENTO_EFECTIVO"] : NULL,
                                        "MONTO_TOTAL" => $producto["MONTO_TOTAL"],
                                        "FECHA_CREACION" => Medoo\Medoo::raw("NOW()"),
                                        "USUARIO_CREACION" => $USUARIO,
                                        "USUARIO_ACTUALIZACION" => $USUARIO,
                                    ]
            );

            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDC-000023 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
        }
        
        return true;
    }, true);
    
    if(!$mensaje_error) 
    {
        $response = 
        [
            "response" => "success",
            "title" => "Detalles de producto ",
            "message" => "La cotización se ha solicitado exitosamente, dale seguimiento con el folio: " . $folio,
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
                                    "RUTA_SERVICIO" => "GET::/cotizaciones/crear_cotizacion/",
                                    "UBICACION_ARCHIVO" => "nodum_clientes.php",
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
                            "message" => "No se pudo crear la cotizacion para el cliente <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error en la creacion de la cotizacion",
                            "message" => "No se pudo crear la cotizacion para el cliente. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                        ];
        }
    }
    
    print_r(json_encode($response));

}, $entidad."post_crear_cotizacion_cliente");

// ==================== GET VENDEDORES =====================
$router->map('GET', "$entidad/clientes/vendedores/", function () {
    global $database, $INSTANCIA;
    
    //variables
    $mensaje_error = '';
    $codigo_error = '';
    $tipo_error = '';
    $data = [];

    $respuesta = $database->action(function($database) use (&$mensaje_error, &$codigo_error, &$tipo_error, &$data, $INSTANCIA){
        $data = $database->query("  SELECT DISTINCT TBL_NODUM_USUARIOS_ROL.ID_USUARIO, TBL_SUPERADMIN_USUARIOS.NOMBRE, TBL_SUPERADMIN_USUARIOS.EMAIL
                                        FROM TBL_NODUM_USUARIOS_ROL
                                        INNER JOIN TBL_SUPERADMIN_USUARIOS 
                                        ON TBL_NODUM_USUARIOS_ROL.ID_USUARIO = TBL_SUPERADMIN_USUARIOS.ID
                                        INNER JOIN TBL_NODUM_ROLES 
                                        ON TBL_NODUM_USUARIOS_ROL.ID_ROL = TBL_NODUM_ROLES.ID
                                        WHERE TBL_NODUM_ROLES.AGENTE_VENTAS = 1 
                                        AND TBL_NODUM_ROLES.ID_INSTANCIA = $INSTANCIA 
                                        AND TBL_NODUM_USUARIOS_ROL.ARCHIVADO = 0
                                        AND TBL_NODUM_ROLES.ARCHIVADO = 0"
                                )->fetchAll(PDO::FETCH_ASSOC);

        
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDC-000115 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }                
        
        
    }, true);

    $response = [
        "response" => "success",
        "title" => "Datos obtenidos correctamente!",
        "message" => "Agentes de Venta obtenidos correctamente",
        "data" =>   [
                        "Agentes de Venta" => $data
                    ]
    ];

    print_r(json_encode($response));

}, $entidad . "get_vendedores");

// ==================== GET DOCUMENTOS PERMISO PROSPECTO =====================
$router->map( 'GET', "$entidad/permiso_cofepris/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id_cliente = $_REQUEST["id_usuario"];

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use (&$id_cliente, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $USUARIO, &$documento)
    {
        if(!$id_cliente)
        {
            $codigo_error = "SOP-000007";
            $mensaje_error = "No se ha recibido el ID del cliente";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }

        $documento = $database->get("TBL_NODUM_COMERCIAL_CLIENTES_PROSPECTOS",
                                    "DOCUMENTO",
                                    [
                                        "ID" => $id_cliente,
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0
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

        if(!$documento)
        {
            $codigo_error = "NDC-000007";
            $mensaje_error = "El documento no existe en la base de datos";
            $tipo_error = "VALIDACION DATA OBTENIDA";
            return false;
        }

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Documento encontrado!",
                        "message" => "Documento encontrado correctamente",
                        "data" => $documento,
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
                                    "RUTA_SERVICIO" => "GET::/clientes/permiso_cofepris/",
                                    "UBICACION_ARCHIVO" => "nodum_clientes.php",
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
                            "message" => "No se pudo obtener el permiso del cliente <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error en la obtención del permiso",
                            "message" => "No se pudo obtener el permiso del cliente. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_get_permiso_prospecto");

// ==================== GET CLIENTES PROSPECTOS =====================
$router->map('GET', "$entidad/prospectos/", function ()
{
    global $database, $INSTANCIA, $USUARIO;

    $busqueda = $_REQUEST["busqueda"];
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    $data = [];

    $respuesta = $database->action(function ($database) use (&$INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$data, &$busqueda, &$pagina, &$registros_pagina)
    {
        $where = [
                    "TBL_NODUM_COMERCIAL_CLIENTES_PROSPECTOS.ID_INSTANCIA" => $INSTANCIA,
                    "TBL_NODUM_COMERCIAL_CLIENTES_PROSPECTOS.ARCHIVADO" => 0,
                    "ORDER" => [
                        "TBL_NODUM_COMERCIAL_CLIENTES_PROSPECTOS.ID" => "DESC"
                    ]
                ];

        if($busqueda != 'null' && $busqueda != '')
        {
            $where["OR"] = [
                                "NOMBRE[~]" => $busqueda,
                                "RAZON_SOCIAL[~]" => $busqueda
                            ];
        }

        if($pagina != 'null' && $registros_pagina != '')
        {
            $where["LIMIT"] = [(($pagina - 1) * $registros_pagina), $registros_pagina];
        }

        $data = $database->select("TBL_NODUM_COMERCIAL_CLIENTES_PROSPECTOS", "*", $where);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDC-000011 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Clientes encontrados!",
                        "data" => $data,
                        "total" => count($data)
                    ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/all_clientes/",
                                    "UBICACION_ARCHIVO" => "nodum-clientes.php",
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
            return true;
        }, true);

        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al obtener los clientes",
                            "message" => "No se pudo concretar la búsqueda de los clientes debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento</u>."
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al obtener los clientes",
                            "message" => "No se pudo concretar la búsqueda de los clientes debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envíe una captura del error </strong>"
                        ];
        }
    }
    print_r(json_encode($response));
}, $entidad . "_get_clientes_prospectos");

// ==================== RECHAZAR UN CLIENTE =====================
$router->map('PUT', "$entidad/rechazar_cliente/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $id_usuario = $_REQUEST["id_usuario"];

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function ($database) use (&$INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$id_usuario)
    {
        if(!$id_usuario)
        {
            $codigo_error = "SOP-000006";
            $mensaje_error = "No se ha recibido el ID del cliente";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }

        $update = $database->update("TBL_NODUM_COMERCIAL_CLIENTES_PROSPECTOS",
                                    [
                                        "ARCHIVADO" => 1
                                    ],
                                    [
                                        "ID" => $id_usuario,
                                        "ID_INSTANCIA" => $INSTANCIA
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
        $response = [
                        "response" => "success",
                        "title" => "Cliente rechazado",
                        "message" => "El cliente ha sido rechazado exitosamente."
                    ];
    } else {
        $response = [
                        "response" => "error",
                        "title" => "Error al rechazar cliente",
                        "message" => "No se pudo rechazar el cliente debido a un error interno.<br><b>CÓDIGO: " . $codigo_error . "</b><br><b>MENSAJE: " . $mensaje_error . "</b>"
                    ];
    }
    echo json_encode($response);
}, $entidad . "_rechazar_cliente");

// ========== APROBAR UN CLIENTE  ========
$router->map( 'POST', "$entidad/aprobar_cliente/", function(){
    global $database, $INSTANCIA, $USUARIO, $mailjet, $mailjet_resources;

    $id_usuario = $_REQUEST["id_usuario"];

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use (&$id_usuario, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $USUARIO, $mailjet, $mailjet_resources) 
    {
        if(!$id_usuario)
        {
            $codigo_error = "SOP-000010";
            $mensaje_error = "No se ha recibido el ID del cliente";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }

        $prospecto = $database->get("TBL_NODUM_COMERCIAL_CLIENTES_PROSPECTOS",
                                    "*",
                                    [
                                        "ID" => $id_usuario,
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0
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

        if(!$prospecto)
        {
            $codigo_error = "SOP-000011";
            $mensaje_error = "Prospecto no encontrado";
            $tipo_error = "NO SE ENCONTRO VALORES";
            return false;
        }

        $cliente_existente = $database->get("TBL_NODUM_COMERCIAL_CLIENTES", "*",
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "EMAIL" => $prospecto["EMAIL"],
                                                "ARCHIVADO" => 0
                                            ]
        );

        if($cliente_existente)
        {
            $codigo_error = "SOP-000012";
            $mensaje_error = "El cliente con el email " . $prospecto["EMAIL"] . " ya se encuentra registrado.";
            $tipo_error = "VALIDACION DE CLIENTE";
            return false;
        }

        $existing_user = $database->get("TBL_WEBSITE_USUARIOS_PUBLICOS",
                                    "*",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "EMAIL"        => $prospecto["EMAIL"]
                                    ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error  = "BDC-000006 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error    = "CONSULTA SQL";
            return false;
        }

       if($existing_user && $existing_user["ACTIVO"] == 1)
       {
            $codigo_error  = "NDC-000002";
            $mensaje_error = "El usuario con email: " . $prospecto["EMAIL"] . " ya está activo.";
            $tipo_error    = "VALIDACION DE PARÁMETROS";
            return false;
        }

        $id_usuario_publico = null;

        if($existing_user && $existing_user["ACTIVO"] == 0)
        {
            $database->update("TBL_WEBSITE_USUARIOS_PUBLICOS",
                                [
                                    "NOMBRE" => $prospecto["NOMBRE"],
                                    "TELEFONO" => $prospecto["TELEFONO_1"],
                                    "ACTIVO" => 1,
                                    "USUARIO_ACTUALIZACION" => $USUARIO
                                ],
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "EMAIL" => $prospecto["EMAIL"]
                                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error  = "BDC-000007 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error    = "CONSULTA SQL";
                return false;
            }
            $id_usuario_publico = $existing_user["ID"];
        }
        else
        {
            $database->insert("TBL_WEBSITE_USUARIOS_PUBLICOS",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "NOMBRE" => $prospecto["NOMBRE"],
                                    "EMAIL" => $prospecto["EMAIL"],
                                    "TELEFONO" => $prospecto["TELEFONO_1"],
                                    "ACTIVO" => 1,
                                    "USUARIO_CREACION" => $USUARIO
                                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error  = "BDC-000008 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error    = "CONSULTA SQL";
                return false;
            }

            $id_usuario_publico = $database->id();
        }

        $database -> insert("TBL_NODUM_COMERCIAL_CLIENTES",
                            [
                                "ID_INSTANCIA" => $INSTANCIA,
                                "NOMBRE" => $prospecto["NOMBRE"],
                                "RAZON_SOCIAL" => $prospecto["RAZON_SOCIAL"],
                                "RFC" => $prospecto["RFC"],
                                "DIRECCION" => $prospecto["DIRECCION"],
                                "TELEFONO_1" => $prospecto["TELEFONO"],
                                "EMAIL" => $prospecto["EMAIL"],
                                "USUARIO_CREACION" => $USUARIO
                            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error  = "BDC-000001 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error    = "CONSULTA SQL";
            return false;
        }

        $id_cliente_definitivo = $database->id();

        $database->insert("TBL_NODUM_COMERCIAL_CLIENTES_USUARIOS",
                            [
                                "ID_INSTANCIA" => $INSTANCIA,
                                "ID_CLIENTE" => $id_cliente_definitivo,
                                "ID_USUARIO_PUBLICO" => $id_usuario_publico,
                                "PUESTO" => "Cliente",
                                "TELEFONO_1" => $prospecto["TELEFONO_1"],
                                "TELEFONO_2" => null,
                                "USUARIO_CREACION" => $USUARIO
                            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error  = "BDC-000002 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error    = "CONSULTA SQL";
            return false;
        }

        $database->update("TBL_NODUM_COMERCIAL_CLIENTES_PROSPECTOS",
                            [
                                "ARCHIVADO" => 1,
                                "USUARIO_ACTUALIZACION" => $USUARIO
                            ],
                            [
                                "ID" => $prospecto["ID"],
                                "ID_INSTANCIA" => $INSTANCIA,
                            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error  = "BDC-000009 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error    = "CONSULTA SQL";
            return false;
        }

            $data_template = $database->get("TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA",
                                                [
                                                    "[>]TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES" =>  ["CLAVE" => "ID"]
                                                ],
                                                "*",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "CORREOS_CONTACTO_SOLICITUD",
                                                    "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => 0
                                                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDS-000006";
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $data_template['info'] = json_decode($data_template['VALOR'], true);

            if(!is_null($data_template['info']))
            {
                if(empty($data_template['info']['name']) || empty($data_template['info']['template_id']) || empty($data_template['info']['asunto']) || empty($prospecto["EMAIL"]))
                {
                    $codigo_error = "SOP-000008";
                    $mensaje_error = "Faltan datos para enviar el correo.";
                    $tipo_error = "DATOS INSUFICIENTES";
                    return false;
                }

                $enlace = !empty($data_template['info']['enlace']) ? $data_template['info']['enlace'] : "https://default-url.com";

                $body = [
                    'Messages' => [
                        [
                            'From' => [
                                'Email' => 'noreply@clevertechnology.com.mx',
                                'Name' => $data_template['info']['name']
                            ],
                            'To' => [
                                [
                                    'Email' => $prospecto["EMAIL"],
                                    'Name'  => $prospecto["NOMBRE"]
                                ]
                            ],
                            'TemplateID' => $data_template['info']['template_id'],
                            'TemplateLanguage' => true,
                            'Subject' => $data_template['info']['asunto'],
                            'Variables' => [
                                "enlace" => $enlace,
                                "descripcion" => $data_template['info']['descripcion'],
                            ]
                        ]
                    ]
                ];

                $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
                $envio_response = $email_result->getData()['Messages'][0] ?? null;

                if(!$envio_response || $envio_response['Status'] !== 'success')
                {
                    $codigo_error = "SOP-000007";
                    $mensaje_error = "No se logró enviar un correo a " . $prospecto["EMAIL"];
                    $tipo_error = "ENVIO DE CORREO";
                    return false;
                }
            }
            else
            {
                $codigo_error = "SOP-000009";
                $mensaje_error = "No se encontró la plantilla de correo para enviar.";
                $tipo_error = "PLANTILLA DE CORREO NO ENCONTRADA";
                return false;
            }

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response"=>"success",
                        "title" => "¡Cliente aprobado correctamente!",
                        "message"=> "El usuario ha sido aprobado satisfactoriamente."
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
                                    "RUTA_SERVICIO" => "POST::/aprobar_usuarios/",
                                    "UBICACION_ARCHIVO" => "nodum-clientes.php",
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
                            "title" => "Error al aprobar el cliente",
                            "message" => "No se pudo aprobar el cliente debido a un error interno.<br>" . "<b>CÓDIGO: </b>$codigo_error<br>" . "<b>MENSAJE: </b>$mensaje_error<br>" . "<strong>Contacte a su administrador o soporte y envíe una captura del .</strong>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al aprobar el cliente",
                            "message" => "No se pudo aprobar el cliente debido a un error interno.<br>" . "<b>CÓDIGO: </b>$codigo_error<br>" . "<b>MENSAJE: </b>$mensaje_error<br>" . "<strong>Contacte a su administrador o soporte y envíe una captura del .</strong>"
                        ];
        }
    }
    print_r(json_encode($response));

}, $entidad."_aprobar_nuevo_cliente" );

//==============OBTENER DATOS FISCALES CLIENTES=====================
$router->map('GET', "$entidad/obtener/datos_fiscales/clientes/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use (&$id_cliente, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $USUARIO, &$datos_fiscales)
    {
        $datos_fiscales = $database->select("TBL_NODUM_COMERCIAL_CLIENTES",
                                        [
                                            "[>]TBL_NODUM_FACTURACION_CLIENTE_REGIMEN_FISCAL" => ["ID" => "ID_CLIENTE"],
                                            "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL" => ["TBL_NODUM_FACTURACION_CLIENTE_REGIMEN_FISCAL.CLAVE_REGIMEN_FISCAL" => "CLAVE"],
                                            "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_USO_CFDI" => ["TBL_NODUM_FACTURACION_CLIENTE_REGIMEN_FISCAL.CLAVE_USO_CFDI" => "CLAVE"]
                                        ],
                                        [
                                            "TBL_NODUM_COMERCIAL_CLIENTES.ID",
                                            "TBL_NODUM_COMERCIAL_CLIENTES.RAZON_SOCIAL",
                                            "TBL_NODUM_COMERCIAL_CLIENTES.RFC",
                                            "TBL_NODUM_COMERCIAL_CLIENTES.EMAIL",
                                            "TBL_NODUM_COMERCIAL_CLIENTES.TELEFONO_1",
                                            "TBL_NODUM_COMERCIAL_CLIENTES.DIRECCION",
                                            "TBL_NODUM_FACTURACION_CLIENTE_REGIMEN_FISCAL.CLAVE_REGIMEN_FISCAL",
                                            "TBL_NODUM_FACTURACION_CLIENTE_REGIMEN_FISCAL.CLAVE_USO_CFDI",
                                            "TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL.DESCRIPCION(REGIMEN_FISCAL)",
                                            "TBL_KUBOTIX_FACTURACION_CATALOGO_USO_CFDI.DESCRIPCION(USO_CFDI)"
                                        ],
                                        [
                                            "TBL_NODUM_COMERCIAL_CLIENTES.ID_INSTANCIA" => $INSTANCIA,
                                            "TBL_NODUM_COMERCIAL_CLIENTES.ARCHIVADO" => 0
                                        ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDS-000020";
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
            "title" => "Datos fiscales obtenidos correctamente",
            "message" => "Datos fiscales obtenidos correctamente",
            "data" => $datos_fiscales
        ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $USUARIO)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "API" => "PRIVADA",
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/obtener/datos_fiscales/cliente/",
                                    "UBICACION_ARCHIVO" => "nodum-clientes.php"
                                ]
            );
            $error_info = $database->error();
            if($error_info[2])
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
                "title" => "Error al obtener los datos fiscales del cliente",
                "message" => "No se pudo obtener los datos fiscales del cliente debido a un error interno.<br>" . "<b>CÓDIGO: </b>$codigo_error<br>" . "<b>MENSAJE: </b>$mensaje_error<br>" . "<strong>Contacte a su administrador o soporte y envíe una captura del error</strong>"
            ];
        }
        else
        {
            $response = [
                "response" => "error",
                "title" => "Error al obtener los datos fiscales del cliente",
                "message" => "No se pudo obtener los datos fiscales del cliente debido a un error interno.<br>" . "<b>CÓDIGO: </b>$codigo_error<br>" . "<b>MENSAJE: </b>$mensaje_error<br>" . "<strong>Contacte a su administrador o soporte y envíe una captura del error</strong>"
            ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_obtener_datos_fiscales_cliente" );
?>