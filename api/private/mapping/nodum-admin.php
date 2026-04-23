<?php

// =============== RUTA DE SERVICIOS ==================

$entidad = "private/nodum/admin";

// ================ GET USUARIOS QUE ESTAN REGISTRADOS EN LA INSTANCIA ================= 
$router->map( 'GET', "$entidad/usuarios/in/instancia/", function()
{
    global $database, $INSTANCIA, $USUARIO;

    $busqueda = $_REQUEST["busqueda"];

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use (&$lista_usuarios, &$num_usuarios, $busqueda, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA)
    {

        $where = 
        [
            "TBL_SUPERADMIN_INSTANCIA_USUARIO.ID_INSTANCIA" => $INSTANCIA, 
        ];

        if ($busqueda != 'null' && $busqueda != '') 
        {
            $where["OR"] = [
                "NOMBRE[~]" => $busqueda,
                "PUESTO[~]" => $busqueda,
                "EMAIL[~]" => $busqueda,
            ];
        }

        $lista_usuarios = $database->select( "TBL_SUPERADMIN_INSTANCIA_USUARIO",
                                                    [
                                                        "[>]TBL_SUPERADMIN_USUARIOS" => ["ID_USUARIO" => "ID"], 
                                                        "[>]TBL_NODUM_USUARIOS_ROL" => ["ID_USUARIO" => "ID_USUARIO"], 
                                                    ],
                                                    [
                                                        "TBL_SUPERADMIN_USUARIOS.ID",
                                                        "TBL_SUPERADMIN_USUARIOS.NOMBRE",
                                                        "TBL_SUPERADMIN_USUARIOS.USUARIO",
                                                        "TBL_SUPERADMIN_USUARIOS.EMAIL",
                                                        "TBL_SUPERADMIN_USUARIOS.TELEFONO",
                                                    ],
                                                    [
                                                        "GROUP" => "TBL_SUPERADMIN_USUARIOS.EMAIL",  // Agrupar por el campo de correo electrónico del usuario

                                                        "TBL_SUPERADMIN_INSTANCIA_USUARIO.ID_INSTANCIA" => $INSTANCIA,                                                                                                                                                           
                                                    ]
        );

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

    if ($respuesta)
    {                             
        $response = [
                        "response" => "success", 
                        "title" => "Todos los clientes fueron obtenidos correctamente.", 
                        "message" => "La lista de clientes fue obtenida exitosamente.",
                        "data" => $lista_usuarios,
                        "numero_usuarios" => $num_usuarios                 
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
                                    "RUTA_SERVICIO" => "GET::/usuarios/in/instancia",
                                    "UBICACION_ARCHIVO" => "nodum-admin.php",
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

}, $entidad."_get_all_usuario_instancia" );

// ================ GET USUARIO CON ROL BY ID ================= 
$router->map( 'GET', "$entidad/usuarios/con/rol/id/", function()
{
    global $database, $INSTANCIA, $USUARIO;

    $id_usuario = $_REQUEST["id_usuario"];

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use (&$lista_usuarios, &$num_usuarios, &$id_usuario, &$usuario, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA)
    {

        $where = 
        [
            "TBL_NODUM_USUARIOS_ROL.ID_INSTANCIA" => $INSTANCIA,
            "TBL_NODUM_USUARIOS_ROL.ARCHIVADO" => 0, 
            "TBL_NODUM_USUARIOS_ROL.ID_USUARIO" => $id_usuario
        ];
        

        $usuario = $database->select("TBL_NODUM_USUARIOS_ROL",
                                        [
                                            "[>]TBL_SUPERADMIN_USUARIOS" => ["ID_USUARIO" => "ID"], 
                                            "[>]TBL_NODUM_ROLES" => ["ID_ROL" => "ID"], 
                                        ],
                                        [ 
                                            "TBL_NODUM_USUARIOS_ROL.ID",   
                                            "TBL_NODUM_USUARIOS_ROL.ID_USUARIO",   
                                            "TBL_SUPERADMIN_USUARIOS.NOMBRE",
                                            "TBL_SUPERADMIN_USUARIOS.USUARIO",
                                            "TBL_SUPERADMIN_USUARIOS.EMAIL",
                                            "ROLES" => Medoo\Medoo::raw("JSON_ARRAYAGG(JSON_OBJECT(
                                                'ID_ROL', TBL_NODUM_ROLES.ID, 
                                                'NOMBRE_ROL', TBL_NODUM_ROLES.NOMBRE_ROL, 
                                                'ID_USUARIO_ROL', TBL_NODUM_USUARIOS_ROL.ID
                                            ))")
                                        ],
                                        $where
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDC-000010 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }        

        $num_usuarios = count($usuario);
        
        foreach ($lista_usuarios as &$usuario) {
            $usuario['ROLES'] = json_decode($usuario['ROLES'], true);
        }

        return true;
    }, true);

    if ($respuesta)
    {                             
        $response = [
                        "response" => "success", 
                        "title" => "Todos los usuarios fueron obtenidos correctamente.", 
                        "message" => "La lista de usuarios fue obtenida exitosamente.",
                        "data" => $usuario,
                        "numero_usuarios" => $num_usuarios                 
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
                                    "RUTA_SERVICIO" => "GET::/usuarios/con/rol",
                                    "UBICACION_ARCHIVO" => "nodum-admin.php",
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

}, $entidad."_get_all_usuario_by_id" );

// ================ GET ALL USUARIO CON ROL ================= 
$router->map( 'GET', "$entidad/usuarios/con/rol/", function()
{
    global $database, $INSTANCIA, $USUARIO;


    $busqueda = $_REQUEST["busqueda"];
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use (&$lista_usuarios, &$num_usuarios, &$busqueda, &$pagina, &$registros_pagina, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA)
    {

        $where = 
        [
            "TBL_NODUM_USUARIOS_ROL.ID_INSTANCIA" => $INSTANCIA,
            "TBL_NODUM_USUARIOS_ROL.ARCHIVADO" => 0, 
        ];
        
        if ($busqueda != 'null' && $busqueda != '') 
        {
            $where["OR"] = 
                    [
                            "NOMBRE[~]" => $busqueda,
                            "EMAIL[~]" => $busqueda,
                            "NOMBRE_ROL[~]" => $busqueda,
                    ];
        }

        if ($pagina != 'null' && $registros_pagina != '')
        {
            $where["LIMIT"] = [(($pagina - 1) * $registros_pagina), $registros_pagina];
        }


        $lista_usuarios = $database->select("TBL_NODUM_USUARIOS_ROL",
                                                [
                                                    "[>]TBL_SUPERADMIN_USUARIOS" => ["ID_USUARIO" => "ID"], 
                                                    "[>]TBL_NODUM_ROLES" => ["ID_ROL" => "ID"], 
                                                ],
                                                [   
                                                    "TBL_NODUM_USUARIOS_ROL.ID_USUARIO",
                                                    "TBL_NODUM_USUARIOS_ROL.ID",  
                                                    "TBL_SUPERADMIN_USUARIOS.NOMBRE",
                                                    "TBL_SUPERADMIN_USUARIOS.EMAIL",
                                                    "ROLES" => Medoo\Medoo::raw("JSON_ARRAYAGG(TBL_NODUM_ROLES.NOMBRE_ROL)"),
                                                ],

                                                array_merge($where, [
                                                    "GROUP" => "TBL_SUPERADMIN_USUARIOS.EMAIL"  // Agrupar por el campo de correo electrónico del usuario
                                                ])
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDC-000010 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $num_usuarios = count($lista_usuarios);
        
        foreach ($lista_usuarios as &$usuario) {
            $usuario['ROLES'] = json_decode($usuario['ROLES'], true);
        }

        return true;
    }, true);

    if ($respuesta)
    {                             
        $response = [
                        "response" => "success", 
                        "title" => "Todos los usuarios fueron obtenidos correctamente.", 
                        "message" => "La lista de usuarios fue obtenida exitosamente.",
                        "data" => $lista_usuarios,
                        "numero_usuarios" => $num_usuarios                 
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
                                    "RUTA_SERVICIO" => "GET::/usuarios/con/rol",
                                    "UBICACION_ARCHIVO" => "nodum-admin.php",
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

}, $entidad."_get_all_usuario_rol" );

// ================ GET ALL ROLES ================= 
$router->map( 'GET', "$entidad/usuarios/all/rol/", function()
{
    global $database, $INSTANCIA, $USUARIO;


    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use (&$lista_roles, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA)
    {


        $lista_roles = $database->select("TBL_NODUM_ROLES", "*", ["TBL_NODUM_ROLES.ID_INSTANCIA" => $INSTANCIA, "TBL_NODUM_ROLES.ARCHIVADO" => 0]  );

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

    if ($respuesta)
    {                             
        $response = [
                        "response" => "success", 
                        "title" => "Todos los usuarios fueron obtenidos correctamente.", 
                        "message" => "La lista de usuarios fue obtenida exitosamente.",
                        "data" => $lista_roles,             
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
                                    "RUTA_SERVICIO" => "GET::/usuarios/con/rol",
                                    "UBICACION_ARCHIVO" => "nodum-admin.php",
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

}, $entidad."_get_all_roles" );

// ================ POST AGREGAR USUARIOS Y ROL ================= 
$router->map( 'POST', "$entidad/usuarios/agregar/usuario/rol/", function()
{
    global $database, $INSTANCIA, $USUARIO;

    $data = file_get_contents('php://input');
    $data = json_decode($data, true);

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use (&$id_usuario, &$data, &$usuario_rol, &$usuario_nuevo, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA)
    {

        $id_usuario = $data["ID_USUARIO"];
        $usuario_roles_sin_filtro = $data["USUARIO_ROLES"];

        $usuario_roles = [];
        $ids_vistos = [];
        foreach ($usuario_roles_sin_filtro as $rol) 
        {
            if (!in_array($rol["ID_ROL"], $ids_vistos)) 
            {
                $usuario_roles[] = $rol;
                $ids_vistos[] = $rol["ID_ROL"];
            }
        }

        $lista_usuarios = $database->select("TBL_SUPERADMIN_INSTANCIA_USUARIO",
                                                [
                                                    "[>]TBL_SUPERADMIN_USUARIOS" => ["ID_USUARIO" => "ID"], 
                                                    "[>]TBL_NODUM_USUARIOS_ROL" => ["ID_USUARIO" => "ID_USUARIO"], 
                                                ],
                                                [
                                                    "TBL_SUPERADMIN_USUARIOS.NOMBRE",
                                                    "TBL_SUPERADMIN_USUARIOS.USUARIO",
                                                ],
                                                [
                                                    "TBL_SUPERADMIN_INSTANCIA_USUARIO.ID_INSTANCIA" => $INSTANCIA,           
                                                    "TBL_SUPERADMIN_INSTANCIA_USUARIO.ID_USUARIO" => $id_usuario["selected"],  
                                                    "TBL_NODUM_USUARIOS_ROL.ID_INSTANCIA" => $INSTANCIA,  
                                                    "TBL_NODUM_USUARIOS_ROL.ID_USUARIO" => $id_usuario["selected"]       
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


        if(!empty($lista_usuarios))
        {

            $usuario_existe = $database->get("TBL_NODUM_USUARIOS_ROL","*",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID_USUARIO" => $id_usuario["selected"], 
                                                ]
            
            );

            $error_info = $database->error();
            if($error_info[2]) 
            {
                $codigo_error = "BDP-000007 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if($usuario_existe)
            {
                foreach($usuario_roles as $usuario_rol)
                {
                    if($usuario_rol["OPERACION"] == "INSERTAR") 
                    {
                        if($usuario_rol["ID_ROL"] == null || $usuario_rol["ID_ROL"] == '') 
                        {
                            $codigo_error = "NDP-000005";
                            $mensaje_error = "Hay un problema con el ID del rol, no se ha elegido una opción válida";
                            $tipo_error = "PARÁMETROS FALTANTES";
                            return false;
                        }

                        // 
                        $usuario_existe_rol = $database->has("TBL_NODUM_USUARIOS_ROL",
                                                                [
                                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                                    "ID_USUARIO" => $id_usuario["selected"],
                                                                    "ARCHIVADO" => 1,
                                                                    "ID_ROL" => $usuario_rol["ID_ROL"]
                                                                ]

                        );

                        $error_info = $database->error();
                        if($error_info[2]) 
                        {
                            $codigo_error = "BDP-000007 | " . $error_info[1];
                            $mensaje_error = $error_info[2];
                            $tipo_error = "CONSULTA SQL";
                            return false;
                        }

                        if($usuario_existe_rol)
                        {

                            $verificar_rol = $database->get("TBL_NODUM_ROLES",
                                                                    [
                                                                        "ID"
                                                                    ],
                                                                    [
                                                                        "NOMBRE_ROL" => "AGENTE DE VENTAS",
                                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                                        "AGENTE_VENTAS" => 1
                                                                    ]
                            );

                            $error_info = $database->error();
                            if($error_info[2]) 
                            {
                                $codigo_error = "BDP-000007 | " . $error_info[1];
                                $mensaje_error = $error_info[2];
                                $tipo_error = "CONSULTA SQL";
                                return false;
                            }

                            if(intval($verificar_rol["ID"]) == intval($usuario_rol["ID_ROL"]))
                            {      

                                $vistas = ['nodum_ventas-cotizaciones', 'nodum_ventas-tabla-ordenes-de-venta'];

                                $vistas_id = $database->select("TBL_SUPERADMIN_VISTAS",
                                                                    [
                                                                        "ID",
                                                                    ],
                                                                    [
                                                                        "SCRIPT" => $vistas
                                                                    ]
                                );

                                $error_info = $database->error();
                                if($error_info[2]) 
                                {
                                    $codigo_error = "BDP-000007 | " . $error_info[1];
                                    $mensaje_error = $error_info[2];
                                    $tipo_error = "CONSULTA SQL";
                                    return false;
                                }

                                foreach($vistas_id as $vista_id)
                                {
                                    //verificar si la vista ya existe
                                    $existe_vista = $database->has("TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA",
                                                                    [
                                                                        "ID_USUARIO" => $id_usuario["selected"],
                                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                                        "ID_VISTA" => $vista_id["ID"]
                                                                    ]
                                    );

                                    $error_info = $database->error();
                                    if($error_info[2]) 
                                    {
                                        $codigo_error = "BDP-000030 | " . $error_info[1];
                                        $mensaje_error = $error_info[2];
                                        $tipo_error = "CONSULTA SQL";
                                        return false;
                                    }

                                    if(!$existe_vista)
                                    {
                                        $database->insert("TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA",
                                                            [
                                                                "ID_USUARIO" => $id_usuario["selected"],
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ID_VISTA" => $vista_id["ID"]
                                                            ]
                                        ); 

                                        $error_info = $database->error();
                                        if($error_info[2]) 
                                        {
                                            $codigo_error = "BDP-000029 | " . $error_info[1];
                                            $mensaje_error = $error_info[2];
                                            $tipo_error = "CONSULTA SQL";
                                            return false;
                                        }
                                    }
                                    
                                }
                                $database->update( "TBL_NODUM_USUARIOS_ROL",
                                                        [
                                                            "ARCHIVADO" => 0
                                                        ],
                                                        [
                                                            "ID_USUARIO" => $id_usuario["selected"],
                                                            "ID_ROL" => $usuario_rol["ID_ROL"],
                                                            "ARCHIVADO" => 1,
                                                            "ID_INSTANCIA" => $INSTANCIA
                                                        ]
                                );
                                
                                $error_info = $database->error();
                                if($error_info[2]) 
                                {
                                    $codigo_error = "BDP-000007 | " . $error_info[1];
                                    $mensaje_error = $error_info[2];
                                    $tipo_error = "CONSULTA SQL";
                                    return false;
                                }
                                
                            }
                            else
                            {
                                $database->update( "TBL_NODUM_USUARIOS_ROL",
                                                        [
                                                            "ARCHIVADO" => 0
                                                        ],
                                                        [
                                                            "ID_USUARIO" => $id_usuario["selected"],
                                                            "ID_ROL" => $usuario_rol["ID_ROL"],
                                                            "ARCHIVADO" => 1,
                                                            "ID_INSTANCIA" => $INSTANCIA
                                                        ]
                                );  

                                $error_info = $database->error();
                                if($error_info[2]) 
                                {
                                    $codigo_error = "BDP-000007 | " . $error_info[1];
                                    $mensaje_error = $error_info[2];
                                    $tipo_error = "CONSULTA SQL";
                                    return false;
                                }
                            }
                        }
                        else
                        {

                            $usuario_existe_rol = $database->has("TBL_NODUM_USUARIOS_ROL",
                                                                        [
                                                                            "ID_USUARIO" => $id_usuario["selected"],
                                                                            "ID_ROL" => $usuario_rol["ID_ROL"],
                                                                            "ARCHIVADO" => 0,
                                                                            "ID_INSTANCIA" => $INSTANCIA
                                                                        ]
                            );

                            $error_info = $database->error();
                            if($error_info[2]) 
                            {
                                $codigo_error = "BDP-000007 | " . $error_info[1];
                                $mensaje_error = $error_info[2];
                                $tipo_error = "CONSULTA SQL";
                                return false;
                            }

                            if($usuario_existe_rol)
                            {
                                continue;
                            }
                            else
                            {
                                $verificar_rol = $database->select("TBL_NODUM_ROLES",
                                                                        [
                                                                            "ID"
                                                                        ],
                                                                        [
                                                                            "NOMBRE_ROL" => "AGENTE DE VENTAS",
                                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                                            "AGENTE_VENTAS" => 1
                                                                        ]
                                );

                                $error_info = $database->error();
                                if($error_info[2]) 
                                {
                                    $codigo_error = "BDP-000007 | " . $error_info[1];
                                    $mensaje_error = $error_info[2];
                                    $tipo_error = "CONSULTA SQL";
                                    return false;
                                }

                                if(intval($verificar_rol[0]["ID"]) == intval($usuario_rol["ID_ROL"]))
                                {      

                                    $vistas = ['nodum_ventas-cotizaciones', 'nodum_ventas-tabla-ordenes-de-venta'];

                                    $vistas_id = $database->select("TBL_SUPERADMIN_VISTAS",
                                                                        [
                                                                            "ID",
                                                                        ],
                                                                        [
                                                                            "SCRIPT" => $vistas
                                                                        ]
                                    );

                                    $error_info = $database->error();
                                    if($error_info[2]) 
                                    {
                                        $codigo_error = "BDP-000007 | " . $error_info[1];
                                        $mensaje_error = $error_info[2];
                                        $tipo_error = "CONSULTA SQL";
                                        return false;
                                    }

                                    foreach($vistas_id as $vista_id)
                                    {
                                        $existe_vista = $database->has("TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA",
                                                                        [
                                                                            "ID_USUARIO" => $id_usuario["selected"],
                                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                                            "ID_VISTA" => $vista_id["ID"]
                                                                        ]
                                        );

                                        $error_info = $database->error();
                                        if($error_info[2]) 
                                        {
                                            $codigo_error = "BDP-000030 | " . $error_info[1];
                                            $mensaje_error = $error_info[2];
                                            $tipo_error = "CONSULTA SQL";
                                            return false;
                                        }

                                        if(!$existe_vista)
                                        {
                                            $database->insert("TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA",
                                                                [
                                                                    "ID_USUARIO" => $id_usuario["selected"],
                                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                                    "ID_VISTA" => $vista_id["ID"]
                                                                ]
                                            ); 

                                            $error_info = $database->error();
                                            if($error_info[2]) 
                                            {
                                                $codigo_error = "BDP-000029 | " . $error_info[1];
                                                $mensaje_error = $error_info[2];
                                                $tipo_error = "CONSULTA SQL";
                                                return false;
                                            }
                                        }
                                    }

                                    $database->insert("TBL_NODUM_USUARIOS_ROL",
                                                            [
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ID_USUARIO" => $id_usuario["selected"],
                                                                "ID_ROL" => $usuario_rol["ID_ROL"]
                                                            ]
                                    );
                                    
                                    $error_info = $database->error();
                                    if($error_info[2]) 
                                    {
                                        $codigo_error = "BDP-000007 | " . $error_info[1];
                                        $mensaje_error = $error_info[2];
                                        $tipo_error = "CONSULTA SQL";
                                        return false;
                                    }
                                    
                                }
                                else
                                {
                                    $database->insert("TBL_NODUM_USUARIOS_ROL",
                                                        [
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ID_USUARIO" => $id_usuario["selected"],
                                                            "ID_ROL" => $usuario_rol["ID_ROL"]
                                                        ]
                                    );

                                    $error_info = $database->error();
                                    if($error_info[2]) 
                                    {
                                        $codigo_error = "BDP-000007 | " . $error_info[1];
                                        $mensaje_error = $error_info[2];
                                        $tipo_error = "CONSULTA SQL";
                                        return false;
                                    }
                                }
                            }  
                        }
                    }
                }
            }          
        } 
        else
        {
            foreach($usuario_roles as $usuario_rol)
            {
                if($usuario_rol["OPERACION"] == "INSERTAR") 
                {
                    if($usuario_rol["ID_ROL"] == null || $usuario_rol["ID_ROL"] == '') 
                    {
                        $codigo_error = "NDP-000005";
                        $mensaje_error = "Hay un problema con el ID del rol, no se ha elegido una opción válida";
                        $tipo_error = "PARÁMETROS FALTANTES";
                        return false;
                    }

                    $verificar_rol = $database->select("TBL_NODUM_ROLES",
                                                            [
                                                                "ID"
                                                            ],
                                                            [
                                                                "NOMBRE_ROL" => "AGENTE DE VENTAS",
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "AGENTE_VENTAS" => 1
                                                            ]
                    );

                    $error_info = $database->error();
                    if($error_info[2]) 
                    {
                        $codigo_error = "BDP-000007 | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }

                    if(intval($verificar_rol[0]["ID"]) == intval($usuario_rol["ID_ROL"]))
                    {

                        $vistas_id = $database->select("TBL_SUPERADMIN_VISTAS",
                                                            [
                                                                "ID",
                                                            ],
                                                            [
                                                                "SCRIPT" => ['nodum_ventas-cotizaciones', 'nodum_ventas-tabla-ordenes-de-venta']
                                                            ]
                        );

                        $error_info = $database->error();
                        if($error_info[2]) 
                        {
                            $codigo_error = "BDP-000007 | " . $error_info[1];
                            $mensaje_error = $error_info[2];
                            $tipo_error = "CONSULTA SQL";
                            return false;
                        }

                        foreach($vistas_id as $vista_id)
                        {
                            $existe_vista = $database->has("TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA",
                                                            [
                                                                "ID_USUARIO" => $id_usuario["selected"],
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ID_VISTA" => $vista_id["ID"]
                                                            ]
                            );

                            $error_info = $database->error();
                            if($error_info[2]) 
                            {
                                $codigo_error = "BDP-000011 | " . $error_info[1];
                                $mensaje_error = $error_info[2];
                                $tipo_error = "CONSULTA SQL";
                                return false;
                            }

                            if(!$existe_vista)
                            {
                                $database->insert("TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA",
                                                    [
                                                        "ID_USUARIO" => $id_usuario["selected"],
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ID_VISTA" => $vista_id["ID"]
                                                    ]
                                ); 

                                $error_info = $database->error();
                                if($error_info[2]) 
                                {
                                    $codigo_error = "BDP-000012 | " . $error_info[1];
                                    $mensaje_error = $error_info[2];
                                    $tipo_error = "CONSULTA SQL";
                                    return false;
                                }
                            }
                        }   

                        $database->insert("TBL_NODUM_USUARIOS_ROL",
                                                                [
                                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                                    "ID_USUARIO" => $id_usuario["selected"],
                                                                    "ID_ROL" => $usuario_rol["ID_ROL"]
                                                                ]
                        );

                        $error_info = $database->error();
                        if($error_info[2]) 
                        {
                            $codigo_error = "BDP-000007 | " . $error_info[1];
                            $mensaje_error = $error_info[2];
                            $tipo_error = "CONSULTA SQL";
                            return false;
                        }
                        
                    }
                    else
                    {
                        $database->insert("TBL_NODUM_USUARIOS_ROL",
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID_USUARIO" => $id_usuario["selected"],
                                                "ID_ROL" => $usuario_rol["ID_ROL"]
                                            ]
                        );

                        $error_info = $database->error();
                        if($error_info[2]) 
                        {
                            $codigo_error = "BDP-000007 | " . $error_info[1];
                            $mensaje_error = $error_info[2];
                            $tipo_error = "CONSULTA SQL";
                            return false;
                        }
                    }
                }
            }
        }
        return true;
    }, true);

    if ($respuesta)
    {                             
        $response = [
                        "response" => "success", 
                        "title" => "El usuario fue agregado correctamente.", 
                        "message" => "¡El usuario se agregó con éxito!"       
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
                                    "RUTA_SERVICIO" => "POST::/usuarios/agregar/usuario/rol/",
                                    "UBICACION_ARCHIVO" => "nodum-admin.php",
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
                            "title" => "Error al agregar el usuario",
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

}, $entidad."_post_usuario_rol" );

//================ PUT ACTUALIZAR ROL Y ELIMINAR ROL  ================= 
$router->map( 'PUT', "$entidad/usuarios/actualizar/usuario/", function()
{
    global $database, $INSTANCIA, $USUARIO, $global_apiserver, $TOKEN, $SESION_HASH;

    $data = file_get_contents('php://input');
    $data = json_decode($data, true);

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use (&$data, &$usuario_rol, $global_apiserver, &$usuario_nuevo, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $TOKEN, $SESION_HASH)
    {

        $id_usuario = $data["ID_USUARIO"];
        $usuario_roles = $data["USUARIO_ROLES"];


        $lista_usuarios = $database->select("TBL_NODUM_USUARIOS_ROL", "*", ["ID_INSTANCIA" => $INSTANCIA,"ID_USUARIO" => $id_usuario, "ARCHIVADO" => 0]);

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDC-000010 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }


       if(!empty($lista_usuarios))
        {
            foreach($usuario_roles as $usuario_rol)
            {
                if($usuario_rol["OPERACION"] == "ACTUALIZAR") 
                {
                    if (empty($usuario_rol["ID_ROL"])) {
                        $codigo_error = "NDP-000005";
                        $mensaje_error = "Hay un problema con el ID del rol, no se ha elegido una opción válida";
                        $tipo_error = "PARÁMETROS FALTANTES";
                        return false;
                    }

                    $verificar_rol = $database->select("TBL_NODUM_ROLES",
                                                        [
                                                            "ID"
                                                        ],
                                                        [
                                                            "NOMBRE_ROL" => "AGENTE DE VENTAS",
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "AGENTE_VENTAS" => 1
                                                        ]
                    );

                    $error_info = $database->error();
                    if($error_info[2]) 
                    {
                        $codigo_error = "BDP-000007 | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }

                    $usuario_agente_venta = $database->select("TBL_NODUM_USUARIOS_ROL",
                                                                [
                                                                    "ID",
                                                                    "ID_ROL"
                                                                ],
                                                                [
                                                                    "ID_ROL" => intval($verificar_rol[0]["ID"]),
                                                                    "ID_USUARIO" => $id_usuario,
                                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                                ]
                                                            
                    );

                    $error_info = $database->error();
                    if($error_info[2]) 
                    {
                        $codigo_error = "BDP-000007 | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }

                    $id_a_actualizar = $database->select("TBL_NODUM_USUARIOS_ROL",
                                                            [
                                                                "ID_ROL"
                                                            ],
                                                            [
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ID_USUARIO" => $id_usuario,
                                                                "ID" => $usuario_rol["ID_USUARIO_ROL"]
                                                            ]
                    );

                    $error_info = $database->error();
                    if($error_info[2]) 
                    {
                        $codigo_error = "BDP-000007 | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }

                   
                    if($usuario_rol["ID_ROL"] == $id_a_actualizar[0]["ID_ROL"])
                    {
                        continue;
                    }
                    elseif($usuario_rol["ID_ROL"] == intval($usuario_agente_venta[0]["ID_ROL"]) )
                    {
                                    // $vistas_id = $database->select("TBL_SUPERADMIN_VISTAS",
                                    //                                         [
                                    //                                             "ID",
                                    //                                         ],
                                    //                                         [
                                    //                                             "SCRIPT" =>  ['nodum_ventas-cotizaciones', 'nodum_ventas-tabla-ordenes-de-venta']
                                    //                                         ]
                                    // );

                                    // $error_info = $database->error();
                                    // if($error_info[2]) 
                                    // {
                                    //     $codigo_error = "BDP-000007 | " . $error_info[1];
                                    //     $mensaje_error = $error_info[2];
                                    //     $tipo_error = "CONSULTA SQL";
                                    //     return false;
                                    // }

                                    // foreach($vistas_id as $vista_id)
                                    // {
                                    //     $database->insert("TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA",
                                    //                         [
                                    //                             "ID_USUARIO" => $id_usuario,
                                    //                             "ID_INSTANCIA" => $INSTANCIA,
                                    //                             "ID_VISTA" => $vista_id["ID"]
                                    //                         ]
                                    //     ); 

                                    //     $error_info = $database->error();
                                    //     if($error_info[2]) 
                                    //     {
                                    //         $codigo_error = "BDP-000007 | " . $error_info[1];
                                    //         $mensaje_error = $error_info[2];
                                    //         $tipo_error = "CONSULTA SQL";
                                    //         return false;
                                    //     }
                                    // }

                                    $usuario_existe = $database->has("TBL_NODUM_USUARIOS_ROL",
                                                                        [
                                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                                            "ID_USUARIO" => $id_usuario,
                                                                            "ID_ROL" => $usuario_rol["ID_ROL"],
                                                                            "ARCHIVADO" => 1
                                                                        ]
                                    );

                                    if($usuario_existe)
                                    {
                                        $database->update( "TBL_NODUM_USUARIOS_ROL",
                                                                [
                                                                    "ARCHIVADO" => 1
                                                                ],
                                                                [
                                                                    "ID_USUARIO" => $id_usuario,
                                                                    "ID" => $usuario_rol["ID_USUARIO_ROL"],
                                                                    "ARCHIVADO" => 0,
                                                                    "ID_INSTANCIA" => $INSTANCIA
                                                                ]
                                        );  

                                        $error_info = $database->error();
                                        if($error_info[2]) 
                                        {
                                            $codigo_error = "BDP-000007 | " . $error_info[1];
                                            $mensaje_error = $error_info[2];
                                            $tipo_error = "CONSULTA SQL";
                                            return false;
                                        }

                                        $database->update( "TBL_NODUM_USUARIOS_ROL",
                                                                [
                                                                                "ARCHIVADO" => 0
                                                                ],
                                                                [
                                                                    "ID_USUARIO" => $id_usuario,
                                                                    "ID_ROL" => $usuario_rol["ID_ROL"],
                                                                    "ARCHIVADO" => 1,
                                                                    "ID_INSTANCIA" => $INSTANCIA
                                                                ]
                                        );
                                        
                                        $error_info = $database->error();
                                        if($error_info[2]) 
                                        {
                                            $codigo_error = "BDP-000007 | " . $error_info[1];
                                            $mensaje_error = $error_info[2];
                                            $tipo_error = "CONSULTA SQL";
                                            return false;
                                        }                                        
                                    }
                                    else
                                    { 
                                        $database->update( "TBL_NODUM_USUARIOS_ROL",
                                                                [
                                                                    "ARCHIVADO" => 1
                                                                ],
                                                                [
                                                                    "ID_USUARIO" => $id_usuario,
                                                                    "ID" => $usuario_rol["ID_USUARIO_ROL"],
                                                                    "ARCHIVADO" => 0,
                                                                    "ID_INSTANCIA" => $INSTANCIA
                                                                ]
                                        );  

                                        $error_info = $database->error();
                                        if($error_info[2]) 
                                        {
                                            $codigo_error = "BDP-000007 | " . $error_info[1];
                                            $mensaje_error = $error_info[2];
                                            $tipo_error = "CONSULTA SQL";
                                            return false;
                                        }
                                        
                                        $database->insert("TBL_NODUM_USUARIOS_ROL",
                                                                [
                                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                                    "ID_USUARIO" => $id_usuario,
                                                                    "ID_ROL" => $usuario_rol["ID_ROL"]
                                                                ]
                                        );
                                        $error_info = $database->error();
                                        if($error_info[2]) 
                                        {
                                            $codigo_error = "BDP-000007 | " . $error_info[1];
                                            $mensaje_error = $error_info[2];
                                            $tipo_error = "CONSULTA SQL";
                                            return false;
                                        }    
                                    }
                    }
                    elseif( $usuario_rol["ID_ROL"] != $usuario_agente_venta[0]["ID_ROL"] && $usuario_rol["NOMBRE_ROL"] == "AGENTE DE VENTAS")
                    {

                                    // $url = $global_apiserver.'/private/superadmin/intancia-usuario-vista/';

                                    // $vistas_id = $database->select("TBL_SUPERADMIN_VISTAS",
                                    //                                         [
                                    //                                             "ID",
                                    //                                         ],
                                    //                                         [
                                    //                                             "SCRIPT" => ['nodum_ventas-cotizaciones', 'nodum_ventas-tabla-ordenes-de-venta']
                                    //                                         ]
                                    // );

                                    // $error_info = $database->error();
                                    // if($error_info[2]) 
                                    // {
                                    //     $codigo_error = "BDP-000007 | " . $error_info[1];
                                    //     $mensaje_error = $error_info[2];
                                    //     $tipo_error = "CONSULTA SQL";
                                    //     return false;
                                    // }

                                    // foreach($vistas_id as $vista_id)
                                    // {
                                    
                                    //     $data =[
                                    //         "ID_INSTANCIA" => $INSTANCIA,
                                    //         "ID_USUARIO" => $id_usuario,
                                    //         "ID_VISTA" => $vista_id["ID"]
                                    //     ];  
                                        
                                    //     $options = [
                                    //         "http" => [
                                    //             "header" => 
                                    //                 "token: ".$TOKEN." \r\n".
                                    //                 "sesion: ".$SESION_HASH."\r\n",

                                    //             "method"  => "DELETE",
                                    //             "content" => json_encode($data),
                                    //         ]
                                    //     ];

                                    //     // Crear el contexto de la solicitud
                                    //     $context = stream_context_create($options);

                                    //     // Ejecutar la petición
                                    //     $response_fgc = file_get_contents($url, false, $context);

                                    //     if ($response_fgc === FALSE)
                                    //     {
                                    //         $mensaje_error = "Hubo un problema al eliminar los permisos.";
                                    //         $tipo_error = "CONSULTA SQL";
                                    //         return false;
                                    //     }                       
                                    // }

                                    $usuario_existe = $database->has("TBL_NODUM_USUARIOS_ROL",
                                                                        [
                                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                                            "ID_USUARIO" => $id_usuario,
                                                                            "ID_ROL" => $usuario_rol["ID_ROL"],
                                                                            "ARCHIVADO" => 1
                                                                        ]
                                    );

                                    if($usuario_existe)
                                    {
                                        $database->update( "TBL_NODUM_USUARIOS_ROL",
                                                                                    [
                                                                                        "ARCHIVADO" => 1
                                                                                    ],
                                                                                    [
                                                                                        "ID_USUARIO" => $id_usuario,
                                                                                        "ID" => $usuario_rol["ID_USUARIO_ROL"],
                                                                                        "ARCHIVADO" => 0,
                                                                                        "ID_INSTANCIA" => $INSTANCIA
                                                                                    ]
                                        );  

                                        $error_info = $database->error();
                                        if($error_info[2]) 
                                        {
                                            $codigo_error = "BDP-000007 | " . $error_info[1];
                                            $mensaje_error = $error_info[2];
                                            $tipo_error = "CONSULTA SQL";
                                            return false;
                                        }

                                        $database->update( "TBL_NODUM_USUARIOS_ROL",
                                                                [
                                                                                "ARCHIVADO" => 0
                                                                ],
                                                                [
                                                                    "ID_USUARIO" => $id_usuario,
                                                                    "ID_ROL" => $usuario_rol["ID_ROL"],
                                                                    "ARCHIVADO" => 1,
                                                                    "ID_INSTANCIA" => $INSTANCIA
                                                                ]
                                        );
                                        
                                        $error_info = $database->error();
                                        if($error_info[2]) 
                                        {
                                            $codigo_error = "BDP-000007 | " . $error_info[1];
                                            $mensaje_error = $error_info[2];
                                            $tipo_error = "CONSULTA SQL";
                                            return false;
                                        }                                        
                                    }
                                    else
                                    {                                    
                                        $database->update( "TBL_NODUM_USUARIOS_ROL",
                                                                                    [
                                                                                        "ARCHIVADO" => 1
                                                                                    ],
                                                                                    [
                                                                                        "ID_USUARIO" => $id_usuario,
                                                                                        "ID" => $usuario_rol["ID_USUARIO_ROL"],
                                                                                        "ARCHIVADO" => 0,
                                                                                        "ID_INSTANCIA" => $INSTANCIA
                                                                                    ]
                                        );  

                                        $error_info = $database->error();
                                        if($error_info[2]) 
                                        {
                                            $codigo_error = "BDP-000007 | " . $error_info[1];
                                            $mensaje_error = $error_info[2];
                                            $tipo_error = "CONSULTA SQL";
                                            return false;
                                        }                                        

                                        $database->insert("TBL_NODUM_USUARIOS_ROL",
                                                                [
                                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                                    "ID_USUARIO" => $id_usuario,
                                                                    "ID_ROL" => $usuario_rol["ID_ROL"]
                                                                ]
                                        );
                                        $error_info = $database->error();
                                        if($error_info[2]) 
                                        {
                                            $codigo_error = "BDP-000007 | " . $error_info[1];
                                            $mensaje_error = $error_info[2];
                                            $tipo_error = "CONSULTA SQL";
                                            return false;
                                        }    
                                    }           
                    }
                    else
                    {
                        $usuario_existe = $database->has("TBL_NODUM_USUARIOS_ROL",
                                                                [
                                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                                    "ID_USUARIO" => $id_usuario,
                                                                    "ID_ROL" => $usuario_rol["ID_ROL"],
                                                                    "ARCHIVADO" => 1
                                                                ]
                        );

                        if($usuario_existe)
                        {
                            $database->update( "TBL_NODUM_USUARIOS_ROL",
                                                    [
                                                        "ARCHIVADO" => 1
                                                    ],
                                                    [
                                                        "ID_USUARIO" => $id_usuario,
                                                        "ID" => $usuario_rol["ID_USUARIO_ROL"],
                                                        "ARCHIVADO" => 0,
                                                        "ID_INSTANCIA" => $INSTANCIA
                                                    ]
                            );  

                            $error_info = $database->error();
                            if($error_info[2]) 
                            {
                                $codigo_error = "BDP-000007 | " . $error_info[1];
                                $mensaje_error = $error_info[2];
                                $tipo_error = "CONSULTA SQL";
                                return false;
                            }

                            $database->update( "TBL_NODUM_USUARIOS_ROL",
                                                    [
                                                        "ARCHIVADO" => 0
                                                    ],
                                                    [
                                                        "ID_USUARIO" => $id_usuario,
                                                        "ID_ROL" => $usuario_rol["ID_ROL"],
                                                        "ARCHIVADO" => 1,
                                                        "ID_INSTANCIA" => $INSTANCIA
                                                    ]
                            );             
                            $error_info = $database->error();
                            if($error_info[2]) 
                            {
                                $codigo_error = "BDP-000007 | " . $error_info[1];
                                $mensaje_error = $error_info[2];
                                $tipo_error = "CONSULTA SQL";
                                return false;
                            }                                        
                        }
                        else
                        {
                            $database->update( "TBL_NODUM_USUARIOS_ROL",
                                                    [
                                                        "ARCHIVADO" => 1
                                                    ],
                                                    [
                                                        "ID_USUARIO" => $id_usuario,
                                                        "ID" => $usuario_rol["ID_USUARIO_ROL"],
                                                        "ARCHIVADO" => 0,
                                                        "ID_INSTANCIA" => $INSTANCIA
                                                    ]
                            );  

                            $error_info = $database->error();
                            if($error_info[2]) 
                            {
                                $codigo_error = "BDP-000007 | " . $error_info[1];
                                $mensaje_error = $error_info[2];
                                $tipo_error = "CONSULTA SQL";
                                return false;
                            }   

                            $database->insert("TBL_NODUM_USUARIOS_ROL",
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ID_USUARIO" => $id_usuario,
                                                        "ID_ROL" => $usuario_rol["ID_ROL"]
                                                    ]
                            );
                            $error_info = $database->error();
                            if($error_info[2]) 
                            {
                                $codigo_error = "BDP-000007 | " . $error_info[1];
                                $mensaje_error = $error_info[2];
                                $tipo_error = "CONSULTA SQL";
                                return false;
                            }    
                        }
                    }
                }
                elseif($usuario_rol["OPERACION"] == "ELIMINAR") 
                {

                        $verificar_rol = $database->select("TBL_NODUM_ROLES",
                                                            [
                                                                "ID"
                                                            ],
                                                            [
                                                                "NOMBRE_ROL" => "AGENTE DE VENTAS",
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "AGENTE_VENTAS" => 1
                                                            ]
                        );

                        $error_info = $database->error();
                        if($error_info[2]) 
                        {
                            $codigo_error = "BDP-000007 | " . $error_info[1];
                            $mensaje_error = $error_info[2];
                            $tipo_error = "CONSULTA SQL";
                            return false;
                        }

                        if(intval($verificar_rol[0]["ID"]) == intval($usuario_rol["ID_ROL"]))
                        {
                            $url = $global_apiserver.'/private/superadmin/intancia-usuario-vista/';

                            $vistas_id = $database->select("TBL_SUPERADMIN_VISTAS",
                                                                [
                                                                    "ID",
                                                                ],
                                                                [
                                                                    "SCRIPT" => ['nodum_ventas-cotizaciones', 'nodum_ventas-tabla-ordenes-de-venta']
                                                                ]
                            );

                            $error_info = $database->error();
                            if($error_info[2]) 
                            {
                                $codigo_error = "BDP-000007 | " . $error_info[1];
                                $mensaje_error = $error_info[2];
                                $tipo_error = "CONSULTA SQL";
                                return false;
                            }

                            foreach($vistas_id as $vista_id)
                            {
                            
                                $data =[
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_USUARIO" => $id_usuario,
                                    "ID_VISTA" => $vista_id["ID"]
                                ];  
                                
                                $options = [
                                    "http" => [
                                        "header" => 
                                            "token: ".$TOKEN." \r\n".
                                            "sesion: ".$SESION_HASH."\r\n",

                                        "method"  => "DELETE",
                                        "content" => json_encode($data),
                                    ]
                                ];

                                // Crear el contexto de la solicitud
                                $context = stream_context_create($options);

                                // Ejecutar la petición
                                $response_fgc = file_get_contents($url, false, $context);

                                if ($response_fgc === FALSE)
                                {
                                    $mensaje_error = "Hubo un problema al eliminar los permisos.";
                                    $tipo_error = "CONSULTA SQL";
                                    return false;
                                }                                                       
                            }    
            
                            $database->update("TBL_NODUM_USUARIOS_ROL",
                                                    [
                                                        "ARCHIVADO" => 1
                                                    ],
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ID_USUARIO" => $id_usuario,
                                                        "ID" => $usuario_rol["ID_USUARIO_ROL"]
                                                    ]
                            );
                            $error_info = $database->error();
                            if($error_info[2]) 
                            {
                                $codigo_error = "BDP-000007 | " . $error_info[1];
                                $mensaje_error = $error_info[2];
                                $tipo_error = "CONSULTA SQL";
                                return false;
                            }                                       
                        }
                        else
                        {               
                                $database->update("TBL_NODUM_USUARIOS_ROL",
                                                        [
                                                            "ARCHIVADO" => 1
                                                        ],
                                                        [
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ID_USUARIO" => $id_usuario,
                                                            "ID" => $usuario_rol["ID_USUARIO_ROL"]
                                                        ]
                                );

                                $error_info = $database->error();
                                if($error_info[2]) 
                                {
                                    $codigo_error = "BDP-000007 | " . $error_info[1];
                                    $mensaje_error = $error_info[2];
                                    $tipo_error = "CONSULTA SQL";
                                    return false;
                                }
                        }
                    }

                elseif($usuario_rol["OPERACION"] == "INSERTAR") 
                {
                        if($usuario_rol["ID_ROL"] == null || $usuario_rol["ID_ROL"] == '') 
                        {
                            $codigo_error = "NDP-000005";
                            $mensaje_error = "Hay un problema con el ID del rol, no se ha elegido una opción válida";
                            $tipo_error = "PARÁMETROS FALTANTES";
                            return false;
                        }


                        $usuario_existe = $database->has("TBL_NODUM_USUARIOS_ROL",
                                                        [
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ID_USUARIO" => $id_usuario,
                                                            "ID_ROL" => $usuario_rol["ID_ROL"],
                                                            "ARCHIVADO" => 1
                                                        ]
                        );

                        $error_info = $database->error();
                        if($error_info[2]) 
                        {
                            $codigo_error = "BDP-000007 | " . $error_info[1];
                            $mensaje_error = $error_info[2];
                            $tipo_error = "CONSULTA SQL";
                            return false;
                        }


                        if($usuario_existe)
                        {

                            $verificar_rol = $database->select("TBL_NODUM_ROLES",
                                [
                                    "ID"
                                ],
                                [
                                    "NOMBRE_ROL" => "AGENTE DE VENTAS",
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "AGENTE_VENTAS" => 1
                                ]
                            );

                            $error_info = $database->error();
                            if($error_info[2]) 
                            {
                                $codigo_error = "BDP-000007 | " . $error_info[1];
                                $mensaje_error = $error_info[2];
                                $tipo_error = "CONSULTA SQL";
                                return false;
                            }

                            if(intval($verificar_rol[0]["ID"]) == intval($usuario_rol["ID_ROL"]))
                            { 

                                $vistas = ['nodum_ventas-cotizaciones', 'nodum_ventas-tabla-ordenes-de-venta'];

                                $vistas_id = $database->select("TBL_SUPERADMIN_VISTAS",
                                                                    [
                                                                        "ID",
                                                                    ],
                                                                    [
                                                                        "SCRIPT" => $vistas
                                                                    ]
                                );
                                $error_info = $database->error();
                                if($error_info[2]) 
                                {
                                    $codigo_error = "BDP-000007 | " . $error_info[1];
                                    $mensaje_error = $error_info[2];
                                    $tipo_error = "CONSULTA SQL";
                                    return false;
                                }
                                foreach($vistas_id as $vista_id)
                                {
                                    $database->insert("TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA",
                                                        [
                                                            "ID_USUARIO" => $id_usuario,
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ID_VISTA" => $vista_id["ID"]
                                                        ]
                                    ); 
                                    $error_info = $database->error();
                                    if($error_info[2]) 
                                    {
                                        $codigo_error = "BDP-000007 | " . $error_info[1];
                                        $mensaje_error = $error_info[2];
                                        $tipo_error = "CONSULTA SQL";
                                        return false;
                                    }
                                }
                                $database->update( "TBL_NODUM_USUARIOS_ROL",
                                                        [
                                                            "ARCHIVADO" => 0
                                                        ],
                                                        [
                                                            "ID_USUARIO" => $id_usuario,
                                                            "ID_ROL" => $usuario_rol["ID_ROL"],
                                                            "ARCHIVADO" => 1,
                                                            "ID_INSTANCIA" => $INSTANCIA
                                                        ]
                                );
                                    
                                $error_info = $database->error();
                                if($error_info[2]) 
                                {
                                    $codigo_error = "BDP-000007 | " . $error_info[1];
                                    $mensaje_error = $error_info[2];
                                    $tipo_error = "CONSULTA SQL";
                                    return false;
                                }
                            }
                            else
                            {
                                $database->update( "TBL_NODUM_USUARIOS_ROL",
                                                        [
                                                            "ARCHIVADO" => 0
                                                        ],
                                                        [
                                                            "ID_USUARIO" => $id_usuario,
                                                            "ID_ROL" => $usuario_rol["ID_ROL"],
                                                            "ARCHIVADO" => 1,
                                                            "ID_INSTANCIA" => $INSTANCIA
                                                        ]
                                );  
                                $error_info = $database->error();
                                if($error_info[2]) 
                                {
                                    $codigo_error = "BDP-000007 | " . $error_info[1];
                                    $mensaje_error = $error_info[2];
                                    $tipo_error = "CONSULTA SQL";
                                    return false;
                                }
                            }                            
                        }
                        else
                        { 
                            $verificar_rol = $database->select("TBL_NODUM_ROLES",
                                                                    [
                                                                        "ID"
                                                                    ],
                                                                    [
                                                                        "NOMBRE_ROL" => "AGENTE DE VENTAS",
                                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                                        "AGENTE_VENTAS" => 1
                                                                    ]
                            );

                            $error_info = $database->error();
                            if($error_info[2]) 
                            {
                                $codigo_error = "BDP-000007 | " . $error_info[1];
                                $mensaje_error = $error_info[2];
                                $tipo_error = "CONSULTA SQL";
                                return false;
                            }

                            if(intval($verificar_rol[0]["ID"]) == intval($usuario_rol["ID_ROL"]))
                            { 

                                $vistas = ['nodum_ventas-cotizaciones', 'nodum_ventas-tabla-ordenes-de-venta'];

                                $vistas_id = $database->select("TBL_SUPERADMIN_VISTAS",
                                                                    [
                                                                        "ID",
                                                                    ],
                                                                    [
                                                                        "SCRIPT" => $vistas
                                                                    ]
                                );
                                $error_info = $database->error();
                                if($error_info[2]) 
                                {
                                    $codigo_error = "BDP-000007 | " . $error_info[1];
                                    $mensaje_error = $error_info[2];
                                    $tipo_error = "CONSULTA SQL";
                                    return false;
                                }
                                foreach($vistas_id as $vista_id)
                                {
                                    $database->insert("TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA",
                                                        [
                                                            "ID_USUARIO" => $id_usuario,
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ID_VISTA" => $vista_id["ID"]
                                                        ]
                                    ); 
                                    $error_info = $database->error();
                                    if($error_info[2]) 
                                    {
                                        $codigo_error = "BDP-000007 | " . $error_info[1];
                                        $mensaje_error = $error_info[2];
                                        $tipo_error = "CONSULTA SQL";
                                        return false;
                                    }
                                }

                                $usuario_nuevo = $database->insert("TBL_NODUM_USUARIOS_ROL",
                                                                    [
                                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                                        "ID_USUARIO" => $id_usuario,
                                                                        "ID_ROL" => $usuario_rol["ID_ROL"]
                                                                    ]
                                );
                                
                                    $error_info = $database->error();
                                    if($error_info[2]) 
                                    {
                                        $codigo_error = "BDP-000007 | " . $error_info[1];
                                        $mensaje_error = $error_info[2];
                                        $tipo_error = "CONSULTA SQL";
                                        return false;
                                    }
                            }
                            else
                            {

                                $usuario_nuevo = $database->insert("TBL_NODUM_USUARIOS_ROL",
                                                                    [
                                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                                        "ID_USUARIO" => $id_usuario,
                                                                        "ID_ROL" => $usuario_rol["ID_ROL"]
                                                                    ]
                                );

                                $error_info = $database->error();
                                if($error_info[2]) 
                                {
                                    $codigo_error = "BDP-000007 | " . $error_info[1];
                                    $mensaje_error = $error_info[2];
                                    $tipo_error = "CONSULTA SQL";
                                    return false;
                                }
                            }                                
                        }
                    
                }
            }
        }

        return true;
    }, true);

    if ($respuesta)
    {                             
        $response = [
                        "response" => "success", 
                        "title" => "El usuario fue actualizado correctamente.", 
                        "message" => "El usuario se actualizo con éxito",        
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
                                    "RUTA_SERVICIO" => "PUT::/usuarios/actualizar/usuario/",
                                    "UBICACION_ARCHIVO" => "nodum-admin.php",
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
                            "message" => "No se pudo concretar la actualización del usuario debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al actualizar el usuario",
                            "message" => "No se pudo concretar la actualización del usuario debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    print_r(json_encode($response));

}, $entidad."_put_actualizar_usuario" );

// ================ PUT ELIMINAR USUARIO  ================= 
$router->map('PUT', "$entidad/usuarios/eliminar/usuario/", function ()
{
    global $database, $global_apiserver, $TOKEN, $SESION_HASH, $INSTANCIA, $USUARIO;

    $id_usuario = $_REQUEST["id_usuario"];

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    
    $respuesta = $database->action(function($database) use ($INSTANCIA,  &$codigo_error, &$mensaje_error, &$tipo_error, $id_usuario, &$existe_usuario, &$usuario_nuevo, $global_apiserver, $TOKEN, $SESION_HASH)
    { 

        $existe_usuario = $database->has("TBL_NODUM_USUARIOS_ROL", 
                                            [ 
                                                "ID_USUARIO" => $id_usuario,
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ARCHIVADO" => 0
                                            ] 
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDS-000005";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if($existe_usuario)
        {
            $verificar_rol = $database->select("TBL_NODUM_USUARIOS_ROL",
                                                    [
                                                        "[>]TBL_NODUM_ROLES" => [ "ID_ROL" => "ID"] 
                                                    ],
                                                    [
                                                        "TBL_NODUM_ROLES.ID"
                                                    ],
                                                    [
                                                        "TBL_NODUM_USUARIOS_ROL.ID_USUARIO" => $id_usuario,
                                                        "TBL_NODUM_USUARIOS_ROL.ID_INSTANCIA" => $INSTANCIA,
                                                        "TBL_NODUM_USUARIOS_ROL.ARCHIVADO" => 0,
                                                        "TBL_NODUM_ROLES.AGENTE_VENTAS" => 1,
                                                        "TBL_NODUM_ROLES.NOMBRE_ROL" => "AGENTE DE VENTAS"
                                                    ]
            );

            if(!empty($verificar_rol))
            {
                $url = $global_apiserver.'/private/superadmin/intancia-usuario-vista/';

                $vistas_id = $database->select("TBL_SUPERADMIN_VISTAS",
                                                    [
                                                        "ID",
                                                    ],
                                                    [
                                                        "SCRIPT" => ['nodum_ventas-cotizaciones', 'nodum_ventas-tabla-ordenes-de-venta']
                                                    ]
                );

                $error_info = $database->error();
                if($error_info[2]) 
                {
                    $codigo_error = "BDP-000007 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                foreach($vistas_id as $vista_id)
                {
                
                    $data =[
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_USUARIO" => $id_usuario,
                        "ID_VISTA" => $vista_id["ID"]
                    ];  
                    
                    $options = [
                        "http" => [
                            "header" => 
                                "token: ".$TOKEN." \r\n".
                                "sesion: ".$SESION_HASH."\r\n",

                            "method"  => "DELETE",
                            "content" => json_encode($data),
                            "ignore_errors" => true 
                        ]
                    ];

                    // Crear el contexto de la solicitud
                    $context = stream_context_create($options);

                    // Ejecutar la petición
                    $response_fgc = file_get_contents($url, false, $context);

                    if ($response_fgc === FALSE)
                    {
                        $mensaje_error = "Hubo un problema al eliminar los permisos.";
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }                       
                }    

                $database->update("TBL_NODUM_USUARIOS_ROL",
                                    [
                                        "ARCHIVADO" => 1
                                    ],
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0,
                                        "ID_USUARIO" => $id_usuario
                                    ]
                );

                $error_info = $database->error();
                if($error_info[2]) 
                {
                    $codigo_error = "BDP-000007 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }          
            }
            else
            {
          
                $database->update( "TBL_NODUM_USUARIOS_ROL",
                                    [
                                        "ARCHIVADO" => 1
                                    ],
                                    [
                                        "ID_USUARIO" => $id_usuario,
                                        "ARCHIVADO" => 0,
                                        "ID_INSTANCIA" => $INSTANCIA
                                    ]
                ); 

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = "BDS-000005";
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
                        "title" => "¡El usuario se ha eliminado!",
                        "message" => "Se eliminó al usuario con éxito.",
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
                                        "RUTA_SERVICIO" => "PUT::/usuarios/eliminar/usuario/",
                                        "UBICACION_ARCHIVO" => "nodum-admin.php",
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
                            "title" => "Error al eliminar usuario",
                            "message" => "No se pudo acualizar el status debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al eliminar usuario",
                            "message" => "No se pudo acualizar el status debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    
    print_r(json_encode($response));
}, $entidad."_post_eliminar_usuario");

// ================ GET USUARIO CON ROL BY ID ================= 
$router->map( 'GET', "$entidad/usuario/permisos/roles_by_id/", function()
{
    global $database, $INSTANCIA, $USUARIO;


    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use (&$permisos_usuario, $USUARIO, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA)
    {
        $permisos_usuario = $database->get("TBL_NODUM_USUARIOS_ROL",
                                        [
                                            "[><]TBL_NODUM_ROLES" => ["ID_ROL" => "ID"], 
                                        ],
                                        [ 
                                            "AGENTE_VENTAS" => Medoo\Medoo::raw("SUM(TBL_NODUM_ROLES.AGENTE_VENTAS)"),
                                            "CONTROL_INVENTARIO" => Medoo\Medoo::raw("SUM(TBL_NODUM_ROLES.CONTROL_INVENTARIO)"),
                                        ],
                                        [
                                            "TBL_NODUM_USUARIOS_ROL.ID_INSTANCIA" => $INSTANCIA,
                                            "TBL_NODUM_USUARIOS_ROL.ID_USUARIO" => $USUARIO,
                                            "TBL_NODUM_USUARIOS_ROL.ARCHIVADO" => "0",
                                            "TBL_NODUM_ROLES.ARCHIVADO" => "0",

                                        ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDC-000110 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        return true;
    }, true);

    if ($respuesta)
    {                             
        $response = [
                        "response" => "success", 
                        "title" => "Todos los permisos fueron obtenidos correctamente.", 
                        "message" => "La lista de permisos fue obtenida exitosamente.",
                        "data" => $permisos_usuario,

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
                                    "RUTA_SERVICIO" => "GET::/usuario/permisos/roles_by_id/",
                                    "UBICACION_ARCHIVO" => "nodum-admin.php",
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
                            "title" => "Error al obtener los permisos de usuario",
                            "message" => "No se pudo obtener la matriz de permisos del usuario debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al obtener los permisos de usuario",
                            "message" => "No se pudo obtener la matriz de permisos del usuario debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    print_r(json_encode($response));

}, $entidad."_get_all_permisos_roles_usuario_by_id" );
?>