<?php
$entidad = "private/dhonor/ventas";

// =============== GET ALL CLIENTES ================== //
$router->map('GET', "$entidad/clientes/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $cantidad = isset($_REQUEST["cantidad"]) ? intval($_REQUEST["cantidad"]) : 10;
    $pagina = isset($_REQUEST["pagina"]) ? intval($_REQUEST["pagina"]) : 1;
    $busqueda = isset($_REQUEST["busqueda"]) ? trim($_REQUEST["busqueda"]) : "";

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$clientes, &$total_registros, &$total_paginas, $cantidad, $pagina, $busqueda)
    {
        $where_conditions = 
        [
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0
        ];

        if($busqueda !== "") 
        {
            $where_conditions["OR"] = 
            [
                "FOLIO_CLIENTA[~]" => $busqueda,
                "NOMBRE_CLIENTE[~]" => $busqueda,
                "NOMBRE_CONTACTO[~]" => $busqueda,
                "TELEFONO_PRINCIPAL[~]" => $busqueda,
                "EMAIL[~]" => $busqueda
            ];
        }

        $total_registros = $database->count("TBL_DHONOR_VENTAS_CLIENTES", $where_conditions);
        $total_paginas = ceil($total_registros / $cantidad);

        $where_conditions["ORDER"] = ["FOLIO_CLIENTA" => "ASC"];
        $where_conditions["LIMIT"] = [($pagina - 1) * $cantidad, $cantidad];

        $clientes = $database->select("TBL_DHONOR_VENTAS_CLIENTES", "*", $where_conditions);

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
                        "message" => "Se han obtenido los clientes correctamente",
                        "data" => $clientes,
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
                                    "RUTA_SERVICIO" => "GET::/clientes/",
                                    "UBICACION_ARCHIVO" => "dhonor_ventas.php",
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
}, $entidad."_ventas_clientes_get_clientes");

// =============== GET CLIENTE BY ID ================== //
$router->map('GET', "$entidad/clientes/get_cliente/", function()
{
    global $database, $INSTANCIA, $USUARIO;

    $id = $_REQUEST["id"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id, &$cliente)
    {
        $cliente = $database->get("TBL_DHONOR_VENTAS_CLIENTES", "*", 
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ARCHIVADO" => 0,
                                    "ID_CLIENTE" => $id
                                ]
        );

        if(!$cliente)
        {
            $codigo_error = "ERR-000000000 | Cliente no encontrado";
            $mensaje_error = "No existe un cliente con este ID o no está vinculado con la instancia";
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
                        "message" => "Se ha obtenido el cliente correctamente",
                        "data" => $cliente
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
                                    "RUTA_SERVICIO" => "GET::/clientes/get_cliente/",
                                    "UBICACION_ARCHIVO" => "dhonor_ventas.php",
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
}, $entidad."_ventas_clientes_get_cliente");

// =============== POST INSERT CLIENTE ================== //
$router->map('POST', "$entidad/clientes/insert_cliente/", function()
{
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_cliente = file_get_contents("php://input");
    $insert_cliente = json_decode($json_cliente, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$insert_cliente, &$other_returns)
    {
        // Validar folio único
        $folio_existe = $database->has("TBL_DHONOR_VENTAS_CLIENTES", 
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ARCHIVADO" => 0,
                                    "FOLIO_CLIENTA" => $insert_cliente["FOLIO_CLIENTE"]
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

        if($folio_existe)
        {
            $codigo_error = "ERR-000000000 | Folio duplicado";
            $mensaje_error = "Ya existe un cliente con este folio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // Preparar datos para inserción
        $data_insert =  [
                            "ID_INSTANCIA" => $INSTANCIA,
                            "FOLIO_CLIENTA" => $insert_cliente["FOLIO_CLIENTE"],
                            "NOMBRE_CLIENTE" => $insert_cliente["NOMBRE_CLIENTE"],
                            "NOMBRE_CONTACTO" => $insert_cliente["NOMBRE_CONTACTO"],
                            "TELEFONO_PRINCIPAL" => $insert_cliente["TELEFONO_PRINCIPAL"],
                            "TELEFONO_SECUNDARIO" => $insert_cliente["TELEFONO_SECUNDARIO"],
                            "EMAIL" => $insert_cliente["EMAIL"],
                            "DIRECCION" => $insert_cliente["DIRECCION"],
                            "FECHA_EVENTO" => $insert_cliente["FECHA_EVENTO"],
                            "TIPO_EVENTO" => $insert_cliente["TIPO_EVENTO"],
                            "OBSERVACIONES" => $insert_cliente["OBSERVACIONES"],
                            "USUARIO_CREACION" => $USUARIO,
                            "FECHA_CREACION" => date('Y-m-d H:i:s')
                        ];

        $data_insert_result = $database->insert("TBL_DHONOR_VENTAS_CLIENTES", $data_insert);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000000 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $other_returns["count"] = $data_insert_result->rowCount();
        $other_returns["inserted"] = $data_insert;
        $other_returns["id_cliente"] = $database->id();

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Cliente creado correctamente!",
                        "message" => "Se ha creado el cliente correctamente",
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
                                    "RUTA_SERVICIO" => "POST::/clientes/insert_cliente/",
                                    "UBICACION_ARCHIVO" => "dhonor_ventas.php",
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
                            "title" =>  "No se pudo crear el cliente",
                            "message" => "No se pudo crear el cliente <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudo crear el cliente",
                            "message" => "No se pudo crear el cliente. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_ventas_clientes_insert_cliente");

// =============== PUT UPDATE CLIENTE ================== //
$router->map('PUT', "$entidad/clientes/update_cliente/", function()
{
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_cliente = file_get_contents("php://input");
    $update_cliente = json_decode($json_cliente, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$update_cliente, &$other_returns)
    {
        // Validar que existe el ID
        if(!isset($update_cliente["ID_CLIENTE"]) || $update_cliente["ID_CLIENTE"] == null)
        {
            $codigo_error = "ERR-000000000 | Falta campo ID_CLIENTE";
            $mensaje_error = "El endpoint requiere el campo ID_CLIENTE para actualizar el registro";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // Verificar que el cliente existe
        $existe = $database->has("TBL_DHONOR_VENTAS_CLIENTES", 
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ARCHIVADO" => 0,
                                    "ID_CLIENTE" => $update_cliente["ID_CLIENTE"]
                                ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Cliente no encontrado";
            $mensaje_error = "No existe un cliente con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // Validar folio único (solo si cambió el folio)
        $cliente_actual = $database->get("TBL_DHONOR_VENTAS_CLIENTES", ["FOLIO_CLIENTA"], 
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ARCHIVADO" => 0,
                                    "ID_CLIENTE" => $update_cliente["ID_CLIENTE"]
                                ]
        );

        if($cliente_actual["FOLIO_CLIENTA"] != $update_cliente["FOLIO_CLIENTE"])
        {
            $folio_existe = $database->has("TBL_DHONOR_VENTAS_CLIENTES", 
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ARCHIVADO" => 0,
                                    "FOLIO_CLIENTA" => $update_cliente["FOLIO_CLIENTE"]
                                ]
            );

            if($folio_existe)
            {
                $codigo_error = "ERR-000000000 | Folio duplicado";
                $mensaje_error = "Ya existe otro cliente con este folio";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }
        }

        // Preparar datos para actualización
        $data_update = [
                            "FOLIO_CLIENTA" => $update_cliente["FOLIO_CLIENTE"],
                            "NOMBRE_CLIENTE" => $update_cliente["NOMBRE_CLIENTE"],
                            "NOMBRE_CONTACTO" => $update_cliente["NOMBRE_CONTACTO"],
                            "TELEFONO_PRINCIPAL" => $update_cliente["TELEFONO_PRINCIPAL"],
                            "TELEFONO_SECUNDARIO" => $update_cliente["TELEFONO_SECUNDARIO"],
                            "EMAIL" => $update_cliente["EMAIL"],
                            "DIRECCION" => $update_cliente["DIRECCION"],
                            "FECHA_EVENTO" => $update_cliente["FECHA_EVENTO"],
                            "TIPO_EVENTO" => $update_cliente["TIPO_EVENTO"],
                            "OBSERVACIONES" => $update_cliente["OBSERVACIONES"],
                            "USUARIO_ACTUALIZACION" => $USUARIO,
                            "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')
                        ];

        $data_update_result = $database->update("TBL_DHONOR_VENTAS_CLIENTES", $data_update,
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ARCHIVADO" => 0,
                                    "ID_CLIENTE" => $update_cliente["ID_CLIENTE"]
                                ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000000 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $other_returns["count"] = $data_update_result->rowCount();
        $other_returns["updated"] = $data_update;

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Cliente actualizado correctamente!",
                        "message" => "Se ha actualizado el cliente correctamente",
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
                                    "RUTA_SERVICIO" => "PUT::/clientes/update_cliente/",
                                    "UBICACION_ARCHIVO" => "dhonor_ventas.php",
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
                            "title" =>  "No se pudo actualizar el cliente",
                            "message" => "No se pudo actualizar el cliente <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudo actualizar el cliente",
                            "message" => "No se pudo actualizar el cliente. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_ventas_clientes_update_cliente");

// =============== DELETE CLIENTE (BORRADO LÓGICO) ================== //
$router->map('DELETE', "$entidad/clientes/delete_cliente/", function()
{
    global $database, $INSTANCIA, $USUARIO;

    $id = $_REQUEST["id"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id, &$other_returns)
    {
        // Verificar que el cliente existe
        $existe = $database->has("TBL_DHONOR_VENTAS_CLIENTES", 
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ARCHIVADO" => 0,
                                    "ID_CLIENTE" => $id
                                ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Cliente no encontrado";
            $mensaje_error = "No existe un cliente con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // Borrado lógico - cambiar ARCHIVADO a 1
        $data_update = $database->update("TBL_DHONOR_VENTAS_CLIENTES",
                                [
                                    "ARCHIVADO" => 1,
                                    "USUARIO_ACTUALIZACION" => $USUARIO,
                                    "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')
                                ],
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_CLIENTE" => $id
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
                        "title" => "¡Cliente eliminado correctamente!",
                        "message" => "Se ha eliminado el cliente correctamente",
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
                                    "RUTA_SERVICIO" => "DELETE::/clientes/delete_cliente/",
                                    "UBICACION_ARCHIVO" => "dhonor_ventas.php",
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
                            "title" =>  "No se pudo eliminar el cliente",
                            "message" => "No se pudo eliminar el cliente <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudo eliminar el cliente",
                            "message" => "No se pudo eliminar el cliente. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_ventas_clientes_delete_cliente");

// =============== GET ALL ORDENES VENTA ================== //
$router->map('GET', "$entidad/ordenes_venta/", function()
{
    global $database, $INSTANCIA, $USUARIO;

    $cantidad = isset($_REQUEST["cantidad"]) ? intval($_REQUEST["cantidad"]) : 10;
    $pagina = isset($_REQUEST["pagina"]) ? intval($_REQUEST["pagina"]) : 1;
    $busqueda = isset($_REQUEST["busqueda"]) ? trim($_REQUEST["busqueda"]) : "";
    $fecha_inicio = isset($_REQUEST["fecha_inicio"]) ? trim($_REQUEST["fecha_inicio"]) : "";
    $fecha_fin = isset($_REQUEST["fecha_fin"]) ? trim($_REQUEST["fecha_fin"]) : "";

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$ordenes_venta, &$total_registros, &$total_paginas, $cantidad, $pagina, $busqueda, $fecha_inicio, $fecha_fin)
    {
        $where_conditions = 
        [
            "AND" => [
            "TBL_DHONOR_VENTAS_ORDENES.ID_INSTANCIA" => $INSTANCIA,
            "TBL_DHONOR_VENTAS_ORDENES.ARCHIVADO" => 0,
            ]
        ];

        if($fecha_inicio !== "" && $fecha_fin !== "")
        {
            $where_conditions["AND"]["TBL_DHONOR_VENTAS_ORDENES.FECHA_ORDEN[<>]"] = [$fecha_inicio, $fecha_fin];
        }
        else if($fecha_inicio !== "")
        {
            $where_conditions["AND"]["TBL_DHONOR_VENTAS_ORDENES.FECHA_ORDEN[>=]"] = $fecha_inicio;
        }
        else if($fecha_fin !== "")
        {
            $where_conditions["AND"]["TBL_DHONOR_VENTAS_ORDENES.FECHA_ORDEN[<=]"] = $fecha_fin;
        }

        if($busqueda !== "") 
        {
            $where_conditions["AND"]["OR"] = 
            [
            "TBL_DHONOR_VENTAS_ORDENES.FOLIO_ORDEN[~]" => $busqueda,
            "TBL_DHONOR_VENTAS_CLIENTES.NOMBRE_CLIENTE[~]" => $busqueda,
            "TBL_DHONOR_VENTAS_CLIENTES.FOLIO_CLIENTA[~]" => $busqueda,
            "TBL_DHONOR_VENTAS_ORDENES.OBSERVACIONES[~]" => $busqueda,
            "TBL_DHONOR_INVENTARIO_ALMACENES.NOMBRE[~]" => $busqueda
            ];
        }

        $total_registros = $database->count("TBL_DHONOR_VENTAS_ORDENES", 
            [
                "[>]TBL_DHONOR_VENTAS_CLIENTES" => ["ID_CLIENTE" => "ID_CLIENTE"],
                "[>]TBL_DHONOR_INVENTARIO_ALMACENES" => ["ID_ALMACEN" => "ID_ALMACEN"]
            ],
            "*", 
            $where_conditions
        );
        
        $total_paginas = ceil($total_registros / $cantidad);

        $where_conditions["ORDER"] = ["TBL_DHONOR_VENTAS_ORDENES.ID_ORDEN_VENTA" => "DESC"];
        $where_conditions["LIMIT"] = [($pagina - 1) * $cantidad, $cantidad];

        $ordenes_venta = $database->select("TBL_DHONOR_VENTAS_ORDENES", 
            [
                "[>]TBL_DHONOR_VENTAS_CLIENTES" => ["ID_CLIENTE" => "ID_CLIENTE"],
                "[>]TBL_DHONOR_CATALOGOS_ESTADOS" => ["ID_ESTADO_ORDEN" => "ID_ESTADO"],
                "[>]TBL_DHONOR_INVENTARIO_ALMACENES" => ["ID_ALMACEN" => "ID_ALMACEN"]
            ],
            [
                "TBL_DHONOR_VENTAS_ORDENES.ID_ORDEN_VENTA",
                "TBL_DHONOR_VENTAS_ORDENES.FOLIO_ORDEN",
                "TBL_DHONOR_VENTAS_ORDENES.ID_ALMACEN",
                "TBL_DHONOR_VENTAS_ORDENES.FECHA_ORDEN",
                "TBL_DHONOR_VENTAS_ORDENES.FECHA_EVENTO",
                "TBL_DHONOR_VENTAS_ORDENES.FECHA_PROMESA",
                "TBL_DHONOR_VENTAS_ORDENES.FECHA_BRINDIS",
                "TBL_DHONOR_VENTAS_ORDENES.OBSERVACIONES",
                "TBL_DHONOR_VENTAS_CLIENTES.NOMBRE_CLIENTE",
                "TBL_DHONOR_VENTAS_CLIENTES.FOLIO_CLIENTA(FOLIO_CLIENTE)",
                "TBL_DHONOR_CATALOGOS_ESTADOS.NOMBRE_ESTADO(ESTADO_ORDEN)",
                "TBL_DHONOR_INVENTARIO_ALMACENES.NOMBRE(NOMBRE_ALMACEN)"
            ],
            $where_conditions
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
                        "message" => "Se han obtenido las órdenes de venta correctamente",
                        "data" => $ordenes_venta,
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
                                    "RUTA_SERVICIO" => "GET::/ordenes_venta/",
                                    "UBICACION_ARCHIVO" => "dhonor_ventas.php",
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
}, $entidad."_ventas_ordenes_venta_get_ordenes");

// =============== GET ORDEN VENTA BY ID ================== //
$router->map('GET', "$entidad/ordenes_venta/get_orden/", function()
{
    global $database, $INSTANCIA, $USUARIO;

    $id = $_REQUEST["id"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id, &$orden_venta)
    {
        $orden_venta = $database->get("TBL_DHONOR_VENTAS_ORDENES", 
            [
                "[>]TBL_DHONOR_VENTAS_CLIENTES" => ["ID_CLIENTE" => "ID_CLIENTE"],
                "[>]TBL_DHONOR_CATALOGOS_ESTADOS" => ["ID_ESTADO_ORDEN" => "ID_ESTADO"]
            ],
            [
                "TBL_DHONOR_VENTAS_ORDENES.ID_ORDEN_VENTA",
                "TBL_DHONOR_VENTAS_ORDENES.FOLIO_ORDEN",
                "TBL_DHONOR_VENTAS_ORDENES.ID_ALMACEN",
                "TBL_DHONOR_VENTAS_ORDENES.ID_CLIENTE",
                "TBL_DHONOR_VENTAS_ORDENES.FECHA_ORDEN",
                "TBL_DHONOR_VENTAS_ORDENES.FECHA_EVENTO",
                "TBL_DHONOR_VENTAS_ORDENES.FECHA_PROMESA",
                "TBL_DHONOR_VENTAS_ORDENES.FECHA_BRINDIS",
                "TBL_DHONOR_VENTAS_ORDENES.ID_ESTADO_ORDEN",
                "TBL_DHONOR_VENTAS_ORDENES.OBSERVACIONES",
                "TBL_DHONOR_VENTAS_ORDENES.USUARIO_CREACION",
                "TBL_DHONOR_VENTAS_ORDENES.FECHA_CREACION",
                "TBL_DHONOR_VENTAS_ORDENES.USUARIO_ACTUALIZACION",
                "TBL_DHONOR_VENTAS_ORDENES.FECHA_ACTUALIZACION",
                "TBL_DHONOR_VENTAS_CLIENTES.NOMBRE_CLIENTE",
                "TBL_DHONOR_VENTAS_CLIENTES.FOLIO_CLIENTA(FOLIO_CLIENTE)",
                "TBL_DHONOR_VENTAS_CLIENTES.NOMBRE_CONTACTO",
                "TBL_DHONOR_VENTAS_CLIENTES.TELEFONO_PRINCIPAL",
                "TBL_DHONOR_VENTAS_CLIENTES.TELEFONO_SECUNDARIO",
                "TBL_DHONOR_VENTAS_CLIENTES.EMAIL",
                "TBL_DHONOR_VENTAS_CLIENTES.DIRECCION",
                "TBL_DHONOR_VENTAS_CLIENTES.FECHA_EVENTO(FECHA_EVENTO_CLIENTE)",
                "TBL_DHONOR_VENTAS_CLIENTES.TIPO_EVENTO",
                "TBL_DHONOR_VENTAS_CLIENTES.OBSERVACIONES(OBSERVACIONES_CLIENTE)",
                "TBL_DHONOR_CATALOGOS_ESTADOS.NOMBRE_ESTADO(ESTADO_ORDEN)"
            ],
            [
                "TBL_DHONOR_VENTAS_ORDENES.ID_INSTANCIA" => $INSTANCIA,
                "TBL_DHONOR_VENTAS_ORDENES.ARCHIVADO" => 0,
                "TBL_DHONOR_VENTAS_ORDENES.ID_ORDEN_VENTA" => $id
            ]
        );

        if(!$orden_venta)
        {
            $codigo_error = "ERR-000000000 | Orden de venta no encontrada";
            $mensaje_error = "No existe una orden de venta con este ID o no está vinculada con la instancia";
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
                        "message" => "Se ha obtenido la orden de venta correctamente",
                        "data" => $orden_venta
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
                                    "RUTA_SERVICIO" => "GET::/ordenes_venta/get_orden/",
                                    "UBICACION_ARCHIVO" => "dhonor_ventas.php",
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
}, $entidad."_ventas_ordenes_venta_get_orden");

// =============== GET ORDEN VENTA CON DETALLES ================== //
$router->map('GET', "$entidad/ordenes_venta/get_orden_completa/", function()
{
    global $database, $INSTANCIA, $USUARIO;

    $id = $_REQUEST["id"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id, &$orden_completa)
    {
        // Obtener datos de la orden
        $orden = $database->get("TBL_DHONOR_VENTAS_ORDENES", 
            [
                "[>]TBL_DHONOR_VENTAS_CLIENTES" => ["ID_CLIENTE" => "ID_CLIENTE"],
                "[>]TBL_DHONOR_CATALOGOS_ESTADOS" => ["ID_ESTADO_ORDEN" => "ID_ESTADO"],
                "[>]TBL_DHONOR_INVENTARIO_ALMACENES" => ["ID_ALMACEN" => "ID_ALMACEN"]
            ],
            [
                "TBL_DHONOR_VENTAS_ORDENES.ID_ORDEN_VENTA",
                "TBL_DHONOR_VENTAS_ORDENES.FOLIO_ORDEN",
                "TBL_DHONOR_VENTAS_ORDENES.ID_ALMACEN",
                "TBL_DHONOR_VENTAS_ORDENES.ID_CLIENTE",
                "TBL_DHONOR_VENTAS_ORDENES.FECHA_ORDEN",
                "TBL_DHONOR_VENTAS_ORDENES.FECHA_EVENTO",
                "TBL_DHONOR_VENTAS_ORDENES.FECHA_PROMESA",
                "TBL_DHONOR_VENTAS_ORDENES.FECHA_BRINDIS",
                "TBL_DHONOR_VENTAS_ORDENES.ID_ESTADO_ORDEN",
                "TBL_DHONOR_VENTAS_ORDENES.OBSERVACIONES",
                "TBL_DHONOR_VENTAS_ORDENES.FECHA_CREACION",
                "TBL_DHONOR_VENTAS_ORDENES.FECHA_ACTUALIZACION",
                "TBL_DHONOR_VENTAS_CLIENTES.NOMBRE_CLIENTE",
                "TBL_DHONOR_VENTAS_CLIENTES.FOLIO_CLIENTA(FOLIO_CLIENTE)",
                "TBL_DHONOR_CATALOGOS_ESTADOS.NOMBRE_ESTADO(ESTADO_ORDEN)",
                "TBL_DHONOR_INVENTARIO_ALMACENES.NOMBRE(NOMBRE_ALMACEN)"
            ],
            [
                "TBL_DHONOR_VENTAS_ORDENES.ID_INSTANCIA" => $INSTANCIA,
                "TBL_DHONOR_VENTAS_ORDENES.ARCHIVADO" => 0,
                "TBL_DHONOR_VENTAS_ORDENES.ID_ORDEN_VENTA" => $id
            ]
        );

        if(!$orden)
        {
            $codigo_error = "ERR-000000000 | Orden de venta no encontrada";
            $mensaje_error = "No existe una orden de venta con este ID o no está vinculada con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // Obtener detalles de la orden (personas)
        $detalles = $database->select("TBL_DHONOR_VENTAS_DETALLE_ORDENES", 
            [
                "[>]TBL_DHONOR_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID_PRODUCTO"]
            ],
            [
                "TBL_DHONOR_VENTAS_DETALLE_ORDENES.ID_DETALLE_ORDEN",
                "TBL_DHONOR_VENTAS_DETALLE_ORDENES.ID_PRODUCTO",
                "TBL_DHONOR_VENTAS_DETALLE_ORDENES.FOLIO_PERSONA",
                "TBL_DHONOR_VENTAS_DETALLE_ORDENES.NOMBRE_COMPLETO",
                "TBL_DHONOR_VENTAS_DETALLE_ORDENES.TELEFONO_PERSONA",
                "TBL_DHONOR_VENTAS_DETALLE_ORDENES.RELACION_CLIENTE",
                "TBL_DHONOR_VENTAS_DETALLE_ORDENES.CANTIDAD",
                "TBL_DHONOR_VENTAS_DETALLE_ORDENES.CANTIDAD_FABRICADA",
                "TBL_DHONOR_VENTAS_DETALLE_ORDENES.CANTIDAD_ENTREGADA",
                "TBL_DHONOR_VENTAS_DETALLE_ORDENES.CANTIDAD_PENDIENTE_FABRICAR",
                "TBL_DHONOR_VENTAS_DETALLE_ORDENES.PRECIO_UNITARIO",
                "TBL_DHONOR_VENTAS_DETALLE_ORDENES.PRECIO_ADICIONAL",
                "TBL_DHONOR_VENTAS_DETALLE_ORDENES.SUBTOTAL",
                "TBL_DHONOR_VENTAS_DETALLE_ORDENES.TALLA",
                "TBL_DHONOR_VENTAS_DETALLE_ORDENES.COLOR",
                "TBL_DHONOR_VENTAS_DETALLE_ORDENES.MEDIDA_BUSTO",
                "TBL_DHONOR_VENTAS_DETALLE_ORDENES.MEDIDA_CINTURA",
                "TBL_DHONOR_VENTAS_DETALLE_ORDENES.MEDIDA_CADERA",
                "TBL_DHONOR_VENTAS_DETALLE_ORDENES.MEDIDA_ALTURA",
                "TBL_DHONOR_VENTAS_DETALLE_ORDENES.ESPECIFICACIONES",
                "TBL_DHONOR_VENTAS_DETALLE_ORDENES.DETALLES_ESPECIALES",
                "TBL_DHONOR_VENTAS_DETALLE_ORDENES.OBSERVACIONES",
                "TBL_DHONOR_VENTAS_DETALLE_ORDENES.FABRICADO",
                "TBL_DHONOR_VENTAS_DETALLE_ORDENES.FECHA_FABRICACION",
                "TBL_DHONOR_INVENTARIO_PRODUCTOS.SKU",
                "TBL_DHONOR_INVENTARIO_PRODUCTOS.NOMBRE(NOMBRE_PRODUCTO)"
            ],
            [
                "TBL_DHONOR_VENTAS_DETALLE_ORDENES.ID_INSTANCIA" => $INSTANCIA,
                "TBL_DHONOR_VENTAS_DETALLE_ORDENES.ARCHIVADO" => 0,
                "TBL_DHONOR_VENTAS_DETALLE_ORDENES.ID_ORDEN_VENTA" => $id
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

        $orden_completa = [
            "orden" => $orden,
            "detalles" => $detalles
        ];

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos obtenidos correctamente!",
                        "message" => "Se ha obtenido la orden completa correctamente",
                        "data" => $orden_completa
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
                                    "RUTA_SERVICIO" => "GET::/ordenes_venta/get_orden_completa/",
                                    "UBICACION_ARCHIVO" => "dhonor_ventas.php",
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
}, $entidad."_ventas_ordenes_venta_get_orden_completa");

// =============== POST INSERT ORDEN VENTA ================== //
$router->map('POST', "$entidad/ordenes_venta/insert_orden/", function()
{
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_orden = file_get_contents("php://input");
    $insert_orden = json_decode($json_orden, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$insert_orden, &$other_returns)
    {
        // Validar que el folio esté presente
        if(!isset($insert_orden["FOLIO_ORDEN"]) || empty(trim($insert_orden["FOLIO_ORDEN"])))
        {
            $codigo_error = "ERR-000000000 | Folio de orden requerido";
            $mensaje_error = "El folio de orden es obligatorio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // Obtener el folio sin validar formato
        $folio = trim($insert_orden["FOLIO_ORDEN"]);

        // Validar que el folio no esté duplicado
        $folio_existe = $database->has("TBL_DHONOR_VENTAS_ORDENES", 
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ARCHIVADO" => 0,
                                    "FOLIO_ORDEN" => $folio
                                ]
        );

        if($folio_existe)
        {
            $codigo_error = "ERR-000000000 | Folio duplicado";
            $mensaje_error = "Ya existe una orden de venta con este folio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }
        // Forzar estado inicial a PLANIFICADO
        $estado_planificado = $database->get("TBL_DHONOR_CATALOGOS_ESTADOS", 
            ["ID_ESTADO"], 
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "TIPO_PROCESO" => "ORDEN_VENTA",
                "NOMBRE_ESTADO" => "PLANIFICADO",
                "ARCHIVADO" => 0
            ]
        );
        
        if(!$estado_planificado)
        {
            $codigo_error = "ERR-000000000 | Estado PLANIFICADO no encontrado";
            $mensaje_error = "No existe el estado PLANIFICADO para órdenes de venta. Debe crear los estados básicos primero";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }
        // Validar que el cliente existe
        $cliente_existe = $database->has("TBL_DHONOR_VENTAS_CLIENTES", 
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ARCHIVADO" => 0,
                                    "ID_CLIENTE" => $insert_orden["ID_CLIENTE"]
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

        if(!$cliente_existe)
        {
            $codigo_error = "ERR-000000000 | Cliente no encontrado";
            $mensaje_error = "No existe un cliente con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // Preparar datos para inserción
        $data_insert =  [
                            "ID_INSTANCIA" => $INSTANCIA,
                            "FOLIO_ORDEN" => $folio,
                            "ID_ALMACEN" => $insert_orden["ID_ALMACEN"],
                            "ID_CLIENTE" => $insert_orden["ID_CLIENTE"],
                            "FECHA_ORDEN" => $insert_orden["FECHA_ORDEN"],
                            "FECHA_EVENTO" => $insert_orden["FECHA_EVENTO"],
                            "FECHA_PROMESA" => $insert_orden["FECHA_PROMESA"],
                            "FECHA_BRINDIS" => $insert_orden["FECHA_BRINDIS"],
                            "ID_ESTADO_ORDEN" => $estado_planificado["ID_ESTADO"],
                            "OBSERVACIONES" => $insert_orden["OBSERVACIONES"],
                            "USUARIO_CREACION" => $USUARIO,
                            "FECHA_CREACION" => date('Y-m-d H:i:s')
                        ];

        $data_insert_result = $database->insert("TBL_DHONOR_VENTAS_ORDENES", $data_insert);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000000 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $other_returns["count"] = $data_insert_result->rowCount();
        $other_returns["inserted"] = $data_insert;
        $other_returns["id_orden_venta"] = $database->id();

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Orden de venta creada correctamente!",
                        "message" => "Se ha creado la orden de venta correctamente",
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
                                    "RUTA_SERVICIO" => "POST::/ordenes_venta/insert_orden/",
                                    "UBICACION_ARCHIVO" => "dhonor_ventas.php",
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
                            "title" =>  "No se pudo crear la orden de venta",
                            "message" => "No se pudo crear la orden de venta <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudo crear la orden de venta",
                            "message" => "No se pudo crear la orden de venta. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_ventas_ordenes_venta_insert_orden");

// =============== PUT UPDATE ORDEN VENTA ================== //
$router->map('PUT', "$entidad/ordenes_venta/update_orden/", function()
{
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_orden = file_get_contents("php://input");
    $update_orden = json_decode($json_orden, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$update_orden, &$other_returns)
    {
        // Validar que existe el ID
        if(!isset($update_orden["ID_ORDEN_VENTA"]) || $update_orden["ID_ORDEN_VENTA"] == null)
        {
            $codigo_error = "ERR-000000000 | Falta campo ID_ORDEN_VENTA";
            $mensaje_error = "El endpoint requiere el campo ID_ORDEN_VENTA para actualizar el registro";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // Verificar que la orden existe
        $existe = $database->has("TBL_DHONOR_VENTAS_ORDENES", 
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ARCHIVADO" => 0,
                                    "ID_ORDEN_VENTA" => $update_orden["ID_ORDEN_VENTA"]
                                ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Orden de venta no encontrada";
            $mensaje_error = "No existe una orden de venta con este ID o no está vinculada con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // Validar folio único (solo si cambió el folio)
        $orden_actual = $database->get("TBL_DHONOR_VENTAS_ORDENES", ["FOLIO_ORDEN"], 
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ARCHIVADO" => 0,
                                    "ID_ORDEN_VENTA" => $update_orden["ID_ORDEN_VENTA"]
                                ]
        );

        if($orden_actual["FOLIO_ORDEN"] != $update_orden["FOLIO_ORDEN"])
        {
            $folio_existe = $database->has("TBL_DHONOR_VENTAS_ORDENES", 
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ARCHIVADO" => 0,
                                    "FOLIO_ORDEN" => $update_orden["FOLIO_ORDEN"]
                                ]
            );

            if($folio_existe)
            {
                $codigo_error = "ERR-000000000 | Folio duplicado";
                $mensaje_error = "Ya existe otra orden de venta con este folio";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }
        }

        // Validar que el cliente existe (solo si cambió el cliente)
        if(isset($update_orden["ID_CLIENTE"]))
        {
            $cliente_existe = $database->has("TBL_DHONOR_VENTAS_CLIENTES", 
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0,
                                        "ID_CLIENTE" => $update_orden["ID_CLIENTE"]
                                    ]
            );

            if(!$cliente_existe)
            {
                $codigo_error = "ERR-000000000 | Cliente no encontrado";
                $mensaje_error = "No existe un cliente con este ID o no está vinculado con la instancia";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }
        }
        // Validar que el estado existe (solo si cambió el estado)
        if(isset($update_orden["ID_ESTADO_ORDEN"]))
        {
            $estado_existe = $database->has("TBL_DHONOR_CATALOGOS_ESTADOS", 
                                    [
                                        "ID_ESTADO" => $update_orden["ID_ESTADO_ORDEN"]
                                    ]
            );

            if(!$estado_existe)
            {
                $codigo_error = "ERR-000000000 | Estado no encontrado";
                $mensaje_error = "No existe un estado con este ID";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }
        }
        // Preparar datos para actualización
        $data_update = [];
        
        if(isset($update_orden["FOLIO_ORDEN"]))
            $data_update["FOLIO_ORDEN"] = $update_orden["FOLIO_ORDEN"];

        if(isset($update_orden["ID_ALMACEN"]))
            $data_update["ID_ALMACEN"] = $update_orden["ID_ALMACEN"];
        
        if(isset($update_orden["ID_CLIENTE"]))
            $data_update["ID_CLIENTE"] = $update_orden["ID_CLIENTE"];
        
        if(isset($update_orden["FECHA_ORDEN"]))
            $data_update["FECHA_ORDEN"] = $update_orden["FECHA_ORDEN"];
        
        if(isset($update_orden["FECHA_EVENTO"]))
            $data_update["FECHA_EVENTO"] = $update_orden["FECHA_EVENTO"];
        
        if(isset($update_orden["FECHA_PROMESA"]))
            $data_update["FECHA_PROMESA"] = $update_orden["FECHA_PROMESA"];
        
        if(isset($update_orden["FECHA_BRINDIS"]))
            $data_update["FECHA_BRINDIS"] = $update_orden["FECHA_BRINDIS"];
        
        if(isset($update_orden["ID_ESTADO_ORDEN"]))
            $data_update["ID_ESTADO_ORDEN"] = $update_orden["ID_ESTADO_ORDEN"];
        
        if(isset($update_orden["OBSERVACIONES"]))
            $data_update["OBSERVACIONES"] = $update_orden["OBSERVACIONES"];

        $data_update["USUARIO_ACTUALIZACION"] = $USUARIO;
        $data_update["FECHA_ACTUALIZACION"] = date('Y-m-d H:i:s');

        $data_update_result = $database->update("TBL_DHONOR_VENTAS_ORDENES", $data_update,
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ARCHIVADO" => 0,
                                    "ID_ORDEN_VENTA" => $update_orden["ID_ORDEN_VENTA"]
                                ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000000 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $other_returns["count"] = $data_update_result->rowCount();
        $other_returns["updated"] = $data_update;

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Orden de venta actualizada correctamente!",
                        "message" => "Se ha actualizado la orden de venta correctamente",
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
                                    "RUTA_SERVICIO" => "PUT::/ordenes_venta/update_orden/",
                                    "UBICACION_ARCHIVO" => "dhonor_ventas.php",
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
                            "title" =>  "No se pudo actualizar la orden de venta",
                            "message" => "No se pudo actualizar la orden de venta <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudo actualizar la orden de venta",
                            "message" => "No se pudo actualizar la orden de venta. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_ventas_ordenes_venta_update_orden");

// =============== DELETE ORDEN VENTA (BORRADO LÓGICO) ================== //
$router->map('DELETE', "$entidad/ordenes_venta/delete_orden/", function()
{
    global $database, $INSTANCIA, $USUARIO;

    $id = $_REQUEST["id"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id, &$other_returns)
    {
        // Verificar que la orden existe y obtener información del almacén
        $orden_info = $database->get("TBL_DHONOR_VENTAS_ORDENES", 
            ["ID_ORDEN_VENTA", "ID_ALMACEN"], 
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "ID_ORDEN_VENTA" => $id
            ]
        );

        if(!$orden_info)
        {
            $codigo_error = "ERR-000000000 | Orden de venta no encontrada";
            $mensaje_error = "No existe una orden de venta con este ID o no está vinculada con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // 1. Obtener todos los detalles de la orden para liberar stock
        $detalles_orden = $database->select("TBL_DHONOR_VENTAS_DETALLE_ORDENES", 
            ["ID_DETALLE_ORDEN", "ID_PRODUCTO", "CANTIDAD"], 
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "ID_ORDEN_VENTA" => $id
            ]
        );

        // 2. Liberar stock reservado para cada detalle
        if($detalles_orden && count($detalles_orden) > 0)
        {
            foreach($detalles_orden as $detalle)
            {
                // Obtener stock actual del producto
                $stock_actual = $database->get("TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN", 
                    ["STOCK_ACTUAL", "STOCK_RESERVADO", "STOCK_DISPONIBLE"], 
                    [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_ALMACEN" => $orden_info["ID_ALMACEN"],
                        "ID_PRODUCTO" => $detalle["ID_PRODUCTO"],
                        "ARCHIVADO" => 0
                    ]
                );

                if($stock_actual)
                {
                    // Calcular nuevos valores liberando la reserva
                    $nuevo_stock_reservado = $stock_actual["STOCK_RESERVADO"] - $detalle["CANTIDAD"];
                    $nuevo_stock_disponible = $stock_actual["STOCK_ACTUAL"] - $nuevo_stock_reservado;

                    // Actualizar el stock liberando la reserva
                    $update_stock = $database->update("TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN", 
                        [
                            "STOCK_RESERVADO" => $nuevo_stock_reservado,
                            "STOCK_DISPONIBLE" => $nuevo_stock_disponible,
                            "USUARIO_ACTUALIZACION" => $USUARIO,
                            "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')
                        ],
                        [
                            "ID_INSTANCIA" => $INSTANCIA,
                            "ID_ALMACEN" => $orden_info["ID_ALMACEN"],
                            "ID_PRODUCTO" => $detalle["ID_PRODUCTO"],
                            "ARCHIVADO" => 0
                        ]
                    );

                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = "BD-000000000 | Error liberando stock del producto ID: " . $detalle["ID_PRODUCTO"];
                        $mensaje_error = "Error al liberar stock: " . $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        $other_returns["query"] = $database->last();
                        return false;
                    }
                }
                
                // Liberar stock de los insumos de este detalle (si existen)
                $insumos_detalle = $database->select("TBL_DHONOR_VENTAS_DETALLE_INSUMOS", 
                    ["ID_INSUMO", "CANTIDAD_NECESARIA"], 
                    [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ARCHIVADO" => 0,
                        "ID_DETALLE_ORDEN" => $detalle["ID_DETALLE_ORDEN"]
                    ]
                );
                
                if($insumos_detalle && count($insumos_detalle) > 0)
                {
                    foreach($insumos_detalle as $insumo)
                    {
                        // Obtener stock actual del insumo
                        $stock_insumo = $database->get("TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN", 
                            ["STOCK_ACTUAL", "STOCK_RESERVADO", "STOCK_DISPONIBLE"], 
                            [
                                "ID_INSTANCIA" => $INSTANCIA,
                                "ID_ALMACEN" => $orden_info["ID_ALMACEN"],
                                "ID_PRODUCTO" => $insumo["ID_INSUMO"],
                                "ARCHIVADO" => 0
                            ]
                        );
                        
                        if($stock_insumo)
                        {
                            // Calcular nuevos valores liberando la reserva del insumo
                            $nuevo_stock_reservado_insumo = $stock_insumo["STOCK_RESERVADO"] - $insumo["CANTIDAD_NECESARIA"];
                            $nuevo_stock_disponible_insumo = $stock_insumo["STOCK_ACTUAL"] - $nuevo_stock_reservado_insumo;
                            
                            // Actualizar el stock del insumo
                            $update_stock_insumo = $database->update("TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN", 
                                [
                                    "STOCK_RESERVADO" => $nuevo_stock_reservado_insumo,
                                    "STOCK_DISPONIBLE" => $nuevo_stock_disponible_insumo,
                                    "USUARIO_ACTUALIZACION" => $USUARIO,
                                    "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')
                                ],
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_ALMACEN" => $orden_info["ID_ALMACEN"],
                                    "ID_PRODUCTO" => $insumo["ID_INSUMO"],
                                    "ARCHIVADO" => 0
                                ]
                            );
                            
                            $error_info = $database->error();
                            if($error_info[2])
                            {
                                $codigo_error = "BD-000000000 | Error liberando stock del insumo ID: " . $insumo["ID_INSUMO"];
                                $mensaje_error = "Error al liberar stock del insumo: " . $error_info[2];
                                $tipo_error = "CONSULTA SQL";
                                $other_returns["query"] = $database->last();
                                return false;
                            }
                        }
                    }
                }
            }
        }

        // 3. Archivar insumos de los detalles (si existen)
        if($detalles_orden && count($detalles_orden) > 0)
        {
            foreach($detalles_orden as $detalle)
            {
                $update_insumos = $database->update("TBL_DHONOR_VENTAS_DETALLE_INSUMOS",
                    [
                        "ARCHIVADO" => 1
                    ],
                    [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ARCHIVADO" => 0,
                        "ID_DETALLE_ORDEN" => $detalle["ID_DETALLE_ORDEN"]
                    ]
                );

                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = "BD-000000000 | Error archivando insumos del detalle ID: " . $detalle["ID_DETALLE_ORDEN"];
                    $mensaje_error = "Error al archivar insumos: " . $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    $other_returns["query"] = $database->last();
                    return false;
                }
            }
        }

        // 4. Archivar todos los detalles de la orden
        $update_detalles = $database->update("TBL_DHONOR_VENTAS_DETALLE_ORDENES",
            [
                "ARCHIVADO" => 1,
                "USUARIO_ACTUALIZACION" => $USUARIO,
                "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')
            ],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "ID_ORDEN_VENTA" => $id
            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000000 | Error archivando detalles";
            $mensaje_error = "Error al archivar detalles de la orden: " . $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        // 5. Finalmente archivar la orden de venta
        $data_update = $database->update("TBL_DHONOR_VENTAS_ORDENES",
                                [
                                    "ARCHIVADO" => 1,
                                    "USUARIO_ACTUALIZACION" => $USUARIO,
                                    "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')
                                ],
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_ORDEN_VENTA" => $id
                                ]
        );

        // Cambiar estado de cuentas por cobrar a CANCELADA
        $id_estado_cancelada = $database->get("TBL_DHONOR_CATALOGOS_ESTADOS", "ID_ESTADO", 
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "NOMBRE_ESTADO" => "CANCELADA",
                                    "TIPO_PROCESO" => "PAGO",
                                    "ARCHIVADO" => 0
                                ]
        );
        if ($id_estado_cancelada) 
        {
            $update_cuenta = $database->update("TBL_DHONOR_CONTABILIDAD_CUENTAS_POR_COBRAR", 
                                [
                                    "ID_ESTADO_PAGO" => $id_estado_cancelada
                                ], 
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_ORDEN_VENTA" => $id,
                                    "ARCHIVADO" => 0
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

            // Obtener ID_CUENTA_COBRAR para los siguientes updates
            $id_cuenta_cobrar = $database->get("TBL_DHONOR_CONTABILIDAD_CUENTAS_POR_COBRAR", "ID_CUENTA_COBRAR", 
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_ORDEN_VENTA" => $id,
                                    "ARCHIVADO" => 0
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

            if ($id_cuenta_cobrar) 
            {
                // Actualizar movimientos de ingresos a CANCELADA
                $update_mov = $database->update("TBL_DHONOR_CONTABILIDAD_MOVIMIENTOS_INGRESOS", 
                                [
                                    "TIPO_MOVIMIENTO" => "CANCELADA"
                                ], 
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_CUENTA_COBRAR" => $id_cuenta_cobrar,
                                    "ARCHIVADO" => 0
                                ]
                );
                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = "BD-000000000 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    $other_returns["query"] = $database->last();
                    return false;
                }

                // Actualizar ingresos a CANCELADA en la descripción
                $update_ing = $database->update("TBL_DHONOR_CONTABILIDAD_INGRESOS", 
                                [
                                    "DESCRIPCION" => "CANCELADA"
                                ], 
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_CUENTA_COBRAR" => $id_cuenta_cobrar,
                                    "ARCHIVADO" => 0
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
            }
        }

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
                        "title" => "¡Orden de venta eliminada correctamente!",
                        "message" => "Se ha eliminado la orden de venta correctamente",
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
                                    "RUTA_SERVICIO" => "DELETE::/ordenes_venta/delete_orden/",
                                    "UBICACION_ARCHIVO" => "dhonor_ventas.php",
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
                            "title" =>  "No se pudo eliminar la orden de venta",
                            "message" => "No se pudo eliminar la orden de venta <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudo eliminar la orden de venta",
                            "message" => "No se pudo eliminar la orden de venta. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_ventas_ordenes_venta_delete_orden");

// =============== GET ESTADOS ORDEN (CON INICIALIZACIÓN AUTOMÁTICA) ================== //
$router->map('GET', "$entidad/estados_orden/", function()
{
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$estados_orden, &$estados_creados)
    {
        $estados_orden = $database->select("TBL_DHONOR_CATALOGOS_ESTADOS", 
            ["ID_ESTADO", "NOMBRE_ESTADO", "DESCRIPCION", "COLOR_ESTADO", "ORDEN_MOSTRAR"],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "TIPO_PROCESO" => "ORDEN_VENTA",
                "ARCHIVADO" => 0,
                "ORDER" => ["ORDEN_MOSTRAR" => "ASC"]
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

        if(!$estados_orden || count($estados_orden) == 0)
        {
            $estados_iniciales = [
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "NOMBRE_ESTADO" => "PLANIFICADO",
                    "DESCRIPCION" => "Orden creada, esperando producción",
                    "TIPO_PROCESO" => "ORDEN_VENTA",
                    "COLOR_ESTADO" => "#3699FF",
                    "ORDEN_MOSTRAR" => 1,
                    "USUARIO_CREACION" => $USUARIO,
                    "FECHA_CREACION" => date('Y-m-d H:i:s'),
                    "ARCHIVADO" => 0
                ],
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "NOMBRE_ESTADO" => "CONFIRMADO",
                    "DESCRIPCION" => "En proceso de fabricación",
                    "TIPO_PROCESO" => "ORDEN_VENTA",
                    "COLOR_ESTADO" => "#FFA800",
                    "ORDEN_MOSTRAR" => 2,
                    "USUARIO_CREACION" => $USUARIO,
                    "FECHA_CREACION" => date('Y-m-d H:i:s'),
                    "ARCHIVADO" => 0
                ],
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "NOMBRE_ESTADO" => "ENTREGADO",
                    "DESCRIPCION" => "Producto entregado al cliente",
                    "TIPO_PROCESO" => "ORDEN_VENTA",
                    "COLOR_ESTADO" => "#1BC5BD",
                    "ORDEN_MOSTRAR" => 3,
                    "USUARIO_CREACION" => $USUARIO,
                    "FECHA_CREACION" => date('Y-m-d H:i:s'),
                    "ARCHIVADO" => 0
                ],
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "NOMBRE_ESTADO" => "CANCELADO",
                    "DESCRIPCION" => "Orden cancelada",
                    "TIPO_PROCESO" => "ORDEN_VENTA",
                    "COLOR_ESTADO" => "#F64E60",
                    "ORDEN_MOSTRAR" => 4,
                    "USUARIO_CREACION" => $USUARIO,
                    "FECHA_CREACION" => date('Y-m-d H:i:s'),
                    "ARCHIVADO" => 0
                ]
            ];

            $estados_creados = 0;
            foreach($estados_iniciales as $estado)
            {
                $insert_result = $database->insert("TBL_DHONOR_CATALOGOS_ESTADOS", $estado);
                
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = "BD-000000000 | Error creando estado: " . $estado["NOMBRE_ESTADO"];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
                
                $estados_creados++;
            }

            $estados_orden = $database->select("TBL_DHONOR_CATALOGOS_ESTADOS", 
                ["ID_ESTADO", "NOMBRE_ESTADO", "DESCRIPCION", "COLOR_ESTADO", "ORDEN_MOSTRAR"],
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO_PROCESO" => "ORDEN_VENTA",
                    "ARCHIVADO" => 0,
                    "ORDER" => ["ORDEN_MOSTRAR" => "ASC"]
                ]
            );
        }

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $mensaje = isset($estados_creados) && $estados_creados > 0 
            ? "Se han creado {$estados_creados} estados iniciales automáticamente" 
            : "Se han obtenido los estados correctamente";

        $response = [
                        "response" => "success",
                        "title" => "¡Datos obtenidos correctamente!",
                        "message" => $mensaje,
                        "data" => $estados_orden,
                        "estados_creados" => $estados_creados ?? 0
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
                                    "RUTA_SERVICIO" => "GET::/estados_orden/",
                                    "UBICACION_ARCHIVO" => "dhonor_ventas.php",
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
}, $entidad."_ventas_estados_orden_get_estados");

// =============== GET ESTADOS DE PAGO (CON INICIALIZACIÓN AUTOMÁTICA) ================== //
$router->map('GET', "$entidad/estados_pago/", function()
{
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$estados_pago, &$estados_creados)
    {
        $estados_pago = $database->select("TBL_DHONOR_CATALOGOS_ESTADOS", 
            ["ID_ESTADO", "NOMBRE_ESTADO", "DESCRIPCION", "COLOR_ESTADO", "ORDEN_MOSTRAR"],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "TIPO_PROCESO" => "PAGO",
                "ARCHIVADO" => 0,
                "ORDER" => ["ORDEN_MOSTRAR" => "ASC"]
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

        if(!$estados_pago || count($estados_pago) == 0)
        {
            $estados_iniciales = [
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "NOMBRE_ESTADO" => "PENDIENTE",
                    "DESCRIPCION" => "Sin pagos realizados",
                    "TIPO_PROCESO" => "PAGO",
                    "COLOR_ESTADO" => "#F64E60",
                    "ORDEN_MOSTRAR" => 1,
                    "USUARIO_CREACION" => $USUARIO,
                    "FECHA_CREACION" => date('Y-m-d H:i:s'),
                    "ARCHIVADO" => 0
                ],
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "NOMBRE_ESTADO" => "PARCIAL",
                    "DESCRIPCION" => "Pagos parciales realizados",
                    "TIPO_PROCESO" => "PAGO",
                    "COLOR_ESTADO" => "#FFA800",
                    "ORDEN_MOSTRAR" => 2,
                    "USUARIO_CREACION" => $USUARIO,
                    "FECHA_CREACION" => date('Y-m-d H:i:s'),
                    "ARCHIVADO" => 0
                ],
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "NOMBRE_ESTADO" => "PAGADO",
                    "DESCRIPCION" => "Completamente pagado",
                    "TIPO_PROCESO" => "PAGO",
                    "COLOR_ESTADO" => "#1BC5BD",
                    "ORDEN_MOSTRAR" => 3,
                    "USUARIO_CREACION" => $USUARIO,
                    "FECHA_CREACION" => date('Y-m-d H:i:s'),
                    "ARCHIVADO" => 0
                ],
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "NOMBRE_ESTADO" => "CANCELADA",
                    "DESCRIPCION" => "Cuenta cancelada",
                    "TIPO_PROCESO" => "PAGO",
                    "COLOR_ESTADO" => "#8950FC",
                    "ORDEN_MOSTRAR" => 4,
                    "USUARIO_CREACION" => $USUARIO,
                    "FECHA_CREACION" => date('Y-m-d H:i:s'),
                    "ARCHIVADO" => 0
                ]
            ];

            $estados_creados = 0;
            foreach($estados_iniciales as $estado)
            {
                $insert_result = $database->insert("TBL_DHONOR_CATALOGOS_ESTADOS", $estado);
                
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = "BD-000000000 | Error creando estado: " . $estado["NOMBRE_ESTADO"];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
                
                $estados_creados++;
            }

            $estados_pago = $database->select("TBL_DHONOR_CATALOGOS_ESTADOS", 
                ["ID_ESTADO", "NOMBRE_ESTADO", "DESCRIPCION", "COLOR_ESTADO", "ORDEN_MOSTRAR"],
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO_PROCESO" => "PAGO",
                    "ARCHIVADO" => 0,
                    "ORDER" => ["ORDEN_MOSTRAR" => "ASC"]
                ]
            );
        }

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $mensaje = isset($estados_creados) && $estados_creados > 0 
            ? "Se han creado {$estados_creados} estados iniciales automáticamente" 
            : "Se han obtenido los estados correctamente";

        $response = [
                        "response" => "success",
                        "title" => "¡Datos obtenidos correctamente!",
                        "message" => $mensaje,
                        "data" => $estados_pago,
                        "estados_creados" => $estados_creados ?? 0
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
                                    "RUTA_SERVICIO" => "GET::/estados_pago/",
                                    "UBICACION_ARCHIVO" => "dhonor_ventas.php",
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
}, $entidad."_ventas_estados_pago_get_estados");

// =============== POST CREAR CUENTA POR COBRAR CON PAGO INICIAL ================== //
$router->map('POST', "$entidad/crear_cuenta_cobrar/", function()
{
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_data = file_get_contents("php://input");
    $data_cuenta = json_decode($json_data, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$data_cuenta, &$other_returns)
    {
        if(!isset($data_cuenta["ID_ORDEN_VENTA"]) || !$data_cuenta["ID_ORDEN_VENTA"])
        {
            $codigo_error = "ERR-000000000 | Falta ID_ORDEN_VENTA";
            $mensaje_error = "Se requiere el ID de la orden de venta";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if(!isset($data_cuenta["TOTAL_ORDEN"]) || $data_cuenta["TOTAL_ORDEN"] <= 0)
        {
            $codigo_error = "ERR-000000000 | Total de orden inválido";
            $mensaje_error = "El total de la orden debe ser mayor a 0";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if(!isset($data_cuenta["DETALLE_PERSONAS"]) || !is_array($data_cuenta["DETALLE_PERSONAS"]) || count($data_cuenta["DETALLE_PERSONAS"]) == 0)
        {
            $codigo_error = "ERR-000000000 | Falta detalle de personas";
            $mensaje_error = "Se requiere el detalle de personas con sus subtotales";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $suma_subtotales = 0;
        foreach($data_cuenta["DETALLE_PERSONAS"] as $persona)
        {
            if(!isset($persona["ID_DETALLE_ORDEN"]) || !$persona["ID_DETALLE_ORDEN"])
            {
                $codigo_error = "ERR-000000000 | Falta ID_DETALLE_ORDEN";
                $mensaje_error = "Todas las personas deben tener ID_DETALLE_ORDEN";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }
            $suma_subtotales += floatval($persona["SUBTOTAL"]);
        }

        $orden_existe = $database->has("TBL_DHONOR_VENTAS_ORDENES", 
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "ID_ORDEN_VENTA" => $data_cuenta["ID_ORDEN_VENTA"]
            ]
        );

        if(!$orden_existe)
        {
            $codigo_error = "ERR-000000000 | Orden no encontrada";
            $mensaje_error = "No existe una orden de venta con este ID";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $cuenta_existe = $database->has("TBL_DHONOR_CONTABILIDAD_CUENTAS_POR_COBRAR", 
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "ID_ORDEN_VENTA" => $data_cuenta["ID_ORDEN_VENTA"]
            ]
        );

        if($cuenta_existe)
        {
            $codigo_error = "ERR-000000000 | Cuenta ya existe";
            $mensaje_error = "Ya existe una cuenta por cobrar para esta orden de venta";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $monto_pago_inicial = floatval($data_cuenta["MONTO_PAGO_INICIAL"] ?? 0);
        $total_orden = floatval($data_cuenta["TOTAL_ORDEN"]);

        if($monto_pago_inicial < 0)
        {
            $codigo_error = "ERR-000000000 | Monto de pago inválido";
            $mensaje_error = "El monto del pago inicial no puede ser negativo";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if($monto_pago_inicial > $total_orden)
        {
            $codigo_error = "ERR-000000000 | Monto de pago excede el total";
            $mensaje_error = "El monto del pago inicial no puede ser mayor al total de la orden";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $estado_pago_pendiente = $database->get("TBL_DHONOR_CATALOGOS_ESTADOS", 
            ["ID_ESTADO"], 
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "TIPO_PROCESO" => "PAGO",
                "NOMBRE_ESTADO" => "PENDIENTE",
                "ARCHIVADO" => 0
            ]
        );

        $estado_pago_parcial = $database->get("TBL_DHONOR_CATALOGOS_ESTADOS", 
            ["ID_ESTADO"], 
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "TIPO_PROCESO" => "PAGO",
                "NOMBRE_ESTADO" => "PARCIAL",
                "ARCHIVADO" => 0
            ]
        );

        $estado_pago_pagado = $database->get("TBL_DHONOR_CATALOGOS_ESTADOS", 
            ["ID_ESTADO"], 
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "TIPO_PROCESO" => "PAGO",
                "NOMBRE_ESTADO" => "PAGADO",
                "ARCHIVADO" => 0
            ]
        );

        if(!$estado_pago_pendiente || !$estado_pago_parcial || !$estado_pago_pagado)
        {
            $codigo_error = "ERR-000000000 | Estados de pago no encontrados";
            $mensaje_error = "No existen los estados de pago necesarios. Debe crear los estados básicos primero";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $id_estado_pago = $estado_pago_pendiente["ID_ESTADO"];
        if($monto_pago_inicial > 0 && $monto_pago_inicial < $total_orden)
        {
            $id_estado_pago = $estado_pago_parcial["ID_ESTADO"];
        }
        else if($monto_pago_inicial >= $total_orden)
        {
            $id_estado_pago = $estado_pago_pagado["ID_ESTADO"];
        }

        $saldo_pendiente = $total_orden - $monto_pago_inicial;
        $fecha_actual = date('Y-m-d H:i:s');
        $detallable = $data_cuenta["DETALLABLE"];

        $data_insert_cuenta = [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID_ORDEN_VENTA" => $data_cuenta["ID_ORDEN_VENTA"],
            "TOTAL_ORDEN" => $total_orden,
            "TOTAL_PAGADO" => $monto_pago_inicial,
            "SALDO_PENDIENTE" => $saldo_pendiente,
            "ID_ESTADO_PAGO" => $id_estado_pago,
            "FECHA_PRIMER_PAGO" => $monto_pago_inicial > 0 ? date('Y-m-d') : null,
            "FECHA_ULTIMO_PAGO" => $monto_pago_inicial > 0 ? date('Y-m-d') : null,
            "USUARIO_CREACION" => $USUARIO,
            "FECHA_CREACION" => $fecha_actual
        ];

        $insert_cuenta_result = $database->insert("TBL_DHONOR_CONTABILIDAD_CUENTAS_POR_COBRAR", $data_insert_cuenta);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000000 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $id_cuenta_cobrar = $database->id();
        $other_returns["id_cuenta_cobrar"] = $id_cuenta_cobrar;
        $other_returns["cuenta_creada"] = $data_insert_cuenta;

        $detalle_personas_insertados = [];
        $other_returns["detalle_personas"] = $detalle_personas_insertados;

        if ($detallable == 0) {
            $contador = 1;
            $timestamp_base = date('YmdHis');
            $ingresos_distribuidos = [];
            
            foreach($data_cuenta["DETALLE_PERSONAS"] as $persona)
            {
                $subtotal_persona = floatval($persona["SUBTOTAL"]);
                
                // Calcular proporción del pago inicial para esta persona
                $proporcion = $total_orden > 0 ? ($subtotal_persona / $total_orden) : 0;
                $pago_persona = $monto_pago_inicial * $proporcion;
                $saldo_persona = $subtotal_persona - $pago_persona;

                // Determinar estado de pago individual
                $id_estado_pago_persona = $estado_pago_pendiente["ID_ESTADO"];
                if($pago_persona > 0 && $pago_persona < $subtotal_persona)
                {
                    $id_estado_pago_persona = $estado_pago_parcial["ID_ESTADO"];
                }
                else if($pago_persona >= $subtotal_persona)
                {
                    $id_estado_pago_persona = $estado_pago_pagado["ID_ESTADO"];
                }

                $data_insert_detalle = [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_CUENTA_COBRAR" => $id_cuenta_cobrar,
                    "ID_ORDEN_VENTA" => $data_cuenta["ID_ORDEN_VENTA"],
                    "ID_DETALLE_ORDEN" => $persona["ID_DETALLE_ORDEN"],
                    "SUBTOTAL_ORDEN" => $subtotal_persona,
                    "SUBTOTAL_PAGADO" => $pago_persona,
                    "SALDO_PENDIENTE" => $saldo_persona,
                    "ID_ESTADO_PAGO" => $id_estado_pago_persona,
                    "FECHA_PRIMER_PAGO" => $pago_persona > 0 ? date('Y-m-d') : null,
                    "FECHA_ULTIMO_PAGO" => $pago_persona > 0 ? date('Y-m-d') : null,
                    "USUARIO_CREACION" => $USUARIO,
                    "FECHA_CREACION" => $fecha_actual
                ];

                $database->insert("TBL_DHONOR_CONTABILIDAD_CUENTAS_X_COBRAR_DETALLE", $data_insert_detalle);

                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = "BD-000000000 | Error insertando detalle | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    $other_returns["query"] = $database->last();
                    return false;
                }

                $id_detalle_cuenta = $database->id();
                
                $detalle_personas_insertados[] = [
                    "id_detalle_cuenta" => $id_detalle_cuenta,
                    "id_detalle_orden" => $persona["ID_DETALLE_ORDEN"],
                    "subtotal" => $subtotal_persona,
                    "pagado" => $pago_persona,
                    "saldo" => $saldo_persona
                ];

                // CREAR INGRESO SOLO SI HAY PAGO
                if($pago_persona > 0) {
                    $folio_ingreso = isset($data_cuenta["FOLIO_INGRESO"])
                        ? $data_cuenta["FOLIO_INGRESO"] . "-" . $contador
                        : "ING-" . $timestamp_base . "-" . $contador;

                    $data_insert_ingreso = [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_CUENTA_COBRAR" => $id_cuenta_cobrar,
                        "ID_CUENTA_DETALLE" => $id_detalle_cuenta,
                        "FOLIO_INGRESO" => $folio_ingreso,
                        "FECHA_INGRESO" => date('Y-m-d'),
                        "MONTO_INGRESO" => $pago_persona,
                        "METODO_PAGO" => $data_cuenta["METODO_PAGO"] ?? "EFECTIVO",
                        "REFERENCIA" => $data_cuenta["REFERENCIA"] ?? null,
                        "DESCRIPCION" => "Pago inicial distribuido - ID_DETALLE_ORDEN: " . $persona["ID_DETALLE_ORDEN"],
                        "OBSERVACIONES" => $data_cuenta["OBSERVACIONES_PAGO"] ?? null,
                        "USUARIO_CREACION" => $USUARIO,
                        "FECHA_CREACION" => $fecha_actual
                    ];

                    $database->insert("TBL_DHONOR_CONTABILIDAD_INGRESOS", $data_insert_ingreso);

                    $error_info = $database->error();
                    if ($error_info[2]) {
                        $codigo_error = "BD-000000000 | Error insertando ingreso | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        $other_returns["query"] = $database->last();
                        return false;
                    }

                    $id_ingreso = $database->id();

                    // CREAR MOVIMIENTO
                    $folio_movimiento = "MOV-" . date('Y') . "-" . str_pad($id_ingreso, 6, "0", STR_PAD_LEFT);

                    $data_insert_movimiento = [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "FOLIO_MOVIMIENTO" => $folio_movimiento,
                        "ID_CUENTA_COBRAR" => $id_cuenta_cobrar,
                        "ID_INGRESO" => $id_ingreso,
                        "TIPO_MOVIMIENTO" => "PAGO",
                        "SALDO_ANTERIOR" => $subtotal_persona,
                        "MONTO_MOVIMIENTO" => $pago_persona,
                        "SALDO_POSTERIOR" => $saldo_persona,
                        "TOTAL_PAGADO_ANTERIOR" => 0,
                        "TOTAL_PAGADO_POSTERIOR" => $pago_persona,
                        "METODO_PAGO" => $data_cuenta["METODO_PAGO"] ?? "EFECTIVO",
                        "REFERENCIA_PAGO" => $data_cuenta["REFERENCIA"] ?? null,
                        "OBSERVACIONES" => "Pago inicial distribuido - ID_DETALLE_ORDEN: " . $persona["ID_DETALLE_ORDEN"],
                        "USUARIO_MOVIMIENTO" => $USUARIO,
                        "FECHA_HORA_MOVIMIENTO" => $fecha_actual,
                        "USUARIO_CREACION" => $USUARIO,
                        "FECHA_CREACION" => $fecha_actual
                    ];

                    $database->insert("TBL_DHONOR_CONTABILIDAD_MOVIMIENTOS_INGRESOS", $data_insert_movimiento);

                    $error_info = $database->error();
                    if ($error_info[2]) {
                        $codigo_error = "BD-000000000 | Error insertando movimiento | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        $other_returns["query"] = $database->last();
                        return false;
                    }

                    $ingresos_distribuidos[] = [
                        "id_detalle_cuenta" => $id_detalle_cuenta,
                        "id_ingreso" => $id_ingreso,
                        "id_movimiento" => $database->id(),
                        "id_detalle_orden" => $persona["ID_DETALLE_ORDEN"],
                        "monto" => $pago_persona
                    ];
                    
                    $contador++;
                }
            }
            
            $other_returns["ingresos_distribuidos"] = $ingresos_distribuidos;
            $other_returns["detalle_personas"] = $detalle_personas_insertados;
            
        } else {
            $ingresos_detallados = [];
            $contador = 1;
            $timestamp_base = date('YmdHis');
            
            foreach ($data_cuenta["DETALLE_PERSONAS"] as $persona) {
                $subtotal_persona = floatval($persona["SUBTOTAL"]);
                $monto_pago = floatval($persona["MONTO_PAGO"] ?? 0);

                $saldo_persona = $subtotal_persona - $monto_pago;

                $id_estado_pago_persona = $estado_pago_pendiente["ID_ESTADO"];
                if ($monto_pago > 0 && $monto_pago < $subtotal_persona) {
                    $id_estado_pago_persona = $estado_pago_parcial["ID_ESTADO"];
                } elseif ($monto_pago >= $subtotal_persona) {
                    $id_estado_pago_persona = $estado_pago_pagado["ID_ESTADO"];
                }

                $data_insert_detalle = [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_CUENTA_COBRAR" => $id_cuenta_cobrar,
                    "ID_ORDEN_VENTA" => $data_cuenta["ID_ORDEN_VENTA"],
                    "ID_DETALLE_ORDEN" => $persona["ID_DETALLE_ORDEN"],
                    "SUBTOTAL_ORDEN" => $subtotal_persona,
                    "SUBTOTAL_PAGADO" => $monto_pago,
                    "SALDO_PENDIENTE" => $saldo_persona,
                    "ID_ESTADO_PAGO" => $id_estado_pago_persona,
                    "FECHA_PRIMER_PAGO" => $monto_pago > 0 ? date('Y-m-d') : null,
                    "FECHA_ULTIMO_PAGO" => $monto_pago > 0 ? date('Y-m-d') : null,
                    "USUARIO_CREACION" => $USUARIO,
                    "FECHA_CREACION" => $fecha_actual
                ];

                $database->insert("TBL_DHONOR_CONTABILIDAD_CUENTAS_X_COBRAR_DETALLE", $data_insert_detalle);
                
                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = "BD-000000000 | Error insertando detalle persona | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    $other_returns["query"] = $database->last();
                    return false;
                }

                $id_detalle_cuenta = $database->id();
                
                $detalle_personas_insertados[] = [
                    "id_detalle_cuenta" => $id_detalle_cuenta,
                    "id_detalle_orden" => $persona["ID_DETALLE_ORDEN"],
                    "subtotal" => $subtotal_persona,
                    "pagado" => $monto_pago,
                    "saldo" => $saldo_persona
                ];

                if($monto_pago > 0) {
                    $folio_ingreso = "ING-" . $timestamp_base . "-" . $contador;

                    $data_insert_ingreso = [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_CUENTA_COBRAR" => $id_cuenta_cobrar,
                        "ID_CUENTA_DETALLE" => $id_detalle_cuenta,
                        "FOLIO_INGRESO" => $folio_ingreso,
                        "FECHA_INGRESO" => date('Y-m-d'),
                        "MONTO_INGRESO" => $monto_pago,
                        "METODO_PAGO" => $data_cuenta["METODO_PAGO"] ?? "EFECTIVO",
                        "REFERENCIA" => $data_cuenta["REFERENCIA"] ?? null,
                        "DESCRIPCION" => "Pago inicial persona ID_DETALLE_ORDEN: " . $persona["ID_DETALLE_ORDEN"],
                        "OBSERVACIONES" => $data_cuenta["OBSERVACIONES_PAGO"] ?? null,
                        "USUARIO_CREACION" => $USUARIO,
                        "FECHA_CREACION" => $fecha_actual   
                    ];

                    $database->insert("TBL_DHONOR_CONTABILIDAD_INGRESOS", $data_insert_ingreso);

                    $error_info = $database->error();
                    if ($error_info[2]) {
                        $codigo_error = "BD-000000000 | Error insertando ingreso detallado | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        $other_returns["query"] = $database->last();
                        return false;
                    }

                    $id_ingreso = $database->id();

                    $folio_movimiento = "MOV-" . date('Y') . "-" . str_pad($id_ingreso, 6, "0", STR_PAD_LEFT);

                    $data_insert_movimiento = [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "FOLIO_MOVIMIENTO" => $folio_movimiento,
                        "ID_CUENTA_COBRAR" => $id_cuenta_cobrar,
                        "ID_INGRESO" => $id_ingreso,
                        "TIPO_MOVIMIENTO" => "PAGO",
                        "SALDO_ANTERIOR" => $subtotal_persona,
                        "MONTO_MOVIMIENTO" => $monto_pago,
                        "SALDO_POSTERIOR" => $saldo_persona,
                        "TOTAL_PAGADO_ANTERIOR" => 0,
                        "TOTAL_PAGADO_POSTERIOR" => $monto_pago,
                        "METODO_PAGO" => $data_cuenta["METODO_PAGO"] ?? "EFECTIVO",
                        "REFERENCIA_PAGO" => $data_cuenta["REFERENCIA"] ?? null,
                        "OBSERVACIONES" => "Pago inicial persona ID_DETALLE_ORDEN: " . $persona["ID_DETALLE_ORDEN"],
                        "USUARIO_MOVIMIENTO" => $USUARIO,
                        "FECHA_HORA_MOVIMIENTO" => $fecha_actual,
                        "USUARIO_CREACION" => $USUARIO,
                        "FECHA_CREACION" => $fecha_actual
                    ];

                    $database->insert("TBL_DHONOR_CONTABILIDAD_MOVIMIENTOS_INGRESOS", $data_insert_movimiento);

                    $error_info = $database->error();
                    if ($error_info[2]) {
                        $codigo_error = "BD-000000000 | Error insertando movimiento detallado | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        $other_returns["query"] = $database->last();
                        return false;
                    }

                    $ingresos_detallados[] = [
                        "id_detalle_cuenta" => $id_detalle_cuenta,
                        "id_ingreso" => $id_ingreso,
                        "id_movimiento" => $database->id(),
                        "id_detalle_orden" => $persona["ID_DETALLE_ORDEN"],
                        "monto" => $monto_pago
                    ];
                    
                    $contador++;
                }
            }

            $other_returns["ingresos_detallados"] = $ingresos_detallados;
            $other_returns["detalle_personas"] = $detalle_personas_insertados;
        }

        // Si NO hubo pago inicial, crear movimiento de CREACION
        if($monto_pago_inicial == 0)
        {
            $folio_movimiento = "MOV-" . date('Y') . "-" . str_pad($id_cuenta_cobrar, 6, "0", STR_PAD_LEFT);

            $data_insert_movimiento = [
                "ID_INSTANCIA" => $INSTANCIA,
                "FOLIO_MOVIMIENTO" => $folio_movimiento,
                "ID_CUENTA_COBRAR" => $id_cuenta_cobrar,
                "ID_INGRESO" => null,
                "TIPO_MOVIMIENTO" => "CREACION",
                "SALDO_ANTERIOR" => 0,
                "MONTO_MOVIMIENTO" => $total_orden,
                "SALDO_POSTERIOR" => $total_orden,
                "TOTAL_PAGADO_ANTERIOR" => 0,
                "TOTAL_PAGADO_POSTERIOR" => 0,
                "METODO_PAGO" => null,
                "REFERENCIA_PAGO" => null,
                "OBSERVACIONES" => "Creación de cuenta por cobrar",
                "USUARIO_MOVIMIENTO" => $USUARIO,
                "FECHA_HORA_MOVIMIENTO" => $fecha_actual,
                "USUARIO_CREACION" => $USUARIO,
                "FECHA_CREACION" => $fecha_actual
            ];

            $insert_movimiento_result = $database->insert("TBL_DHONOR_CONTABILIDAD_MOVIMIENTOS_INGRESOS", $data_insert_movimiento);

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BD-000000000 | Error insertando movimiento de creación | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                $other_returns["query"] = $database->last();
                return false;
            }

            $other_returns["id_movimiento"] = $database->id();
            $other_returns["movimiento_creado"] = $data_insert_movimiento;
        }

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Cuenta por cobrar creada correctamente!",
                        "message" => "Se ha creado la cuenta por cobrar correctamente",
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
                                    "RUTA_SERVICIO" => "POST::/crear_cuenta_cobrar/",
                                    "UBICACION_ARCHIVO" => "dhonor_ventas.php",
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
                            "title" =>  "No se pudo crear la cuenta por cobrar",
                            "message" => "No se pudo crear la cuenta por cobrar <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudo crear la cuenta por cobrar",
                            "message" => "No se pudo crear la cuenta por cobrar. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_ventas_crear_cuenta_cobrar");

// =============== GET PRODUCTOS CON STOCK EN ALMACEN SELECCIONADO ================== //
$router->map('GET', "$entidad/productos/", function()
{
    global $database, $INSTANCIA, $USUARIO;

    $id_almacen = isset($_REQUEST["id_almacen"]) ? intval($_REQUEST["id_almacen"]) : null; // <-- AGREGA ESTA LÍNEA

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$productos_almacen, &$total_registros, $id_almacen)
    {
        $where_conditions = [
                                "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN.ID_INSTANCIA" => $INSTANCIA,
                                "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN.ARCHIVADO" => 0,
                                "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN.STOCK_DISPONIBLE[>]" => 0,
                                "TBL_DHONOR_INVENTARIO_PRODUCTOS.TIPO_PRODUCTO" => "Comercial"
                            ];

        if($id_almacen) {
            $where_conditions["TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN"] = $id_almacen;
        }

        $productos_almacen = $database->select("TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN", 
            [
                "[>]TBL_DHONOR_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID_PRODUCTO"],
                "[>]TBL_DHONOR_INVENTARIO_ALMACENES" => ["ID_ALMACEN" => "ID_ALMACEN"],
                "[>]TBL_DHONOR_CATALOGOS_CATEGORIAS" => ["TBL_DHONOR_INVENTARIO_PRODUCTOS.ID_CATEGORIA" => "ID_CATEGORIA"],
                "[>]TBL_DHONOR_COMPRAS_PROVEEDORES" => ["TBL_DHONOR_INVENTARIO_PRODUCTOS.ID_PROVEEDOR" => "ID_PROVEEDOR"]
            ],
            [
                "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN.ID_INVENTARIO",
                "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN",
                "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO",
                "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN.STOCK_ACTUAL",
                "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN.STOCK_DISPONIBLE",
                "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN.STOCK_MINIMO",
                "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN.PRECIO_VENTA_ALMACEN",
                "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN.UBICACION_FISICA",
                "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN.COSTO_PROMEDIO",
                "TBL_DHONOR_INVENTARIO_PRODUCTOS.SKU",
                "TBL_DHONOR_INVENTARIO_PRODUCTOS.NOMBRE(NOMBRE_PRODUCTO)",
                "TBL_DHONOR_INVENTARIO_PRODUCTOS.IMAGEN",
                "TBL_DHONOR_INVENTARIO_PRODUCTOS.TIPO_PRODUCTO",
                "TBL_DHONOR_INVENTARIO_PRODUCTOS.ID_CATEGORIA",
                "TBL_DHONOR_INVENTARIO_PRODUCTOS.ID_PROVEEDOR",
                "TBL_DHONOR_INVENTARIO_ALMACENES.CODIGO_ALMACEN",
                "TBL_DHONOR_INVENTARIO_ALMACENES.NOMBRE(NOMBRE_ALMACEN)",
                "TBL_DHONOR_CATALOGOS_CATEGORIAS.NOMBRE_CATEGORIA",
                "TBL_DHONOR_COMPRAS_PROVEEDORES.NOMBRE_COMERCIAL"
            ],
            $where_conditions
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
                        "message" => "Se han obtenido los productos en almacén correctamente",
                        "data" => $productos_almacen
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
                                    "RUTA_SERVICIO" => "GET::/productos/",
                                    "UBICACION_ARCHIVO" => "dhonor_ventas.php",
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
}, $entidad."_inventario_productos");

// =============== GET TALLAS POR PRODUCTO ================== //
$router->map('GET', "$entidad/productos/get_tallas/", function()
{
    global $database, $INSTANCIA, $USUARIO;

    $id_producto = $_REQUEST["id_producto"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id_producto, &$tallas)
    {
        $tallas = $database->select("TBL_DHONOR_INVENTARIO_PRODUCTO_TALLAS", 
            [
                "[>]TBL_DHONOR_CATALOGOS_TALLAS" => ["ID_TALLA" => "ID_TALLA"]
            ],
            [
                "TBL_DHONOR_INVENTARIO_PRODUCTO_TALLAS.ID_PRODUCTO_TALLA",
                "TBL_DHONOR_INVENTARIO_PRODUCTO_TALLAS.ID_PRODUCTO",
                "TBL_DHONOR_INVENTARIO_PRODUCTO_TALLAS.ID_TALLA",
                "TBL_DHONOR_INVENTARIO_PRODUCTO_TALLAS.PRECIO_ADICIONAL",
                "TBL_DHONOR_CATALOGOS_TALLAS.NOMBRE_TALLA",
                "TBL_DHONOR_CATALOGOS_TALLAS.DESCRIPCION"
            ],
            [
                "TBL_DHONOR_INVENTARIO_PRODUCTO_TALLAS.ID_INSTANCIA" => $INSTANCIA,
                "TBL_DHONOR_INVENTARIO_PRODUCTO_TALLAS.ID_PRODUCTO" => $id_producto,
                "TBL_DHONOR_INVENTARIO_PRODUCTO_TALLAS.ARCHIVADO" => 0,
                "ORDER" => ["TBL_DHONOR_CATALOGOS_TALLAS.ORDEN_MOSTRAR" => "ASC"]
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
                        "message" => "Se han obtenido las tallas del producto correctamente",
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
                                    "RUTA_SERVICIO" => "GET::/productos/get_tallas/",
                                    "UBICACION_ARCHIVO" => "dhonor_ventas.php",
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
}, $entidad."_ventas_productos_get_tallas");

// =============== POST INSERT DETALLE ORDEN VENTA ================== //
$router->map('POST', "$entidad/detalle_ordenes/insert_detalle/", function()
{
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_detalle = file_get_contents("php://input");
    $insert_detalle = json_decode($json_detalle, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$insert_detalle, &$other_returns)
    {
        // Validar que la orden de venta existe
        $orden_existe = $database->has("TBL_DHONOR_VENTAS_ORDENES", 
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ARCHIVADO" => 0,
                                    "ID_ORDEN_VENTA" => $insert_detalle["ID_ORDEN_VENTA"]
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

        if(!$orden_existe)
        {
            $codigo_error = "ERR-000000000 | Orden de venta no encontrada";
            $mensaje_error = "No existe una orden de venta con este ID o no está vinculada con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // Validar que el producto existe
        $producto_existe = $database->has("TBL_DHONOR_INVENTARIO_PRODUCTOS", 
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ARCHIVADO" => 0,
                                    "ID_PRODUCTO" => $insert_detalle["ID_PRODUCTO"]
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

        if(!$producto_existe)
        {
            $codigo_error = "ERR-000000000 | Producto no encontrado";
            $mensaje_error = "No existe un producto con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $medidas =  [
                        "MEDIDA_BUSTO" => floatval($insert_detalle["MEDIDA_BUSTO"] ?? 0),
                        "MEDIDA_CINTURA" => floatval($insert_detalle["MEDIDA_CINTURA"] ?? 0),
                        "MEDIDA_CADERA" => floatval($insert_detalle["MEDIDA_CADERA"] ?? 0),
                        "MEDIDA_ALTURA" => floatval($insert_detalle["MEDIDA_ALTURA"] ?? 0)
                    ];

        foreach($medidas as $nombre => $valor) 
        {
            if($valor < 0) 
            {
                $codigo_error = "VALIDACION_NEGATIVA";
                $mensaje_error = "La medida $nombre no puede ser negativa (valor: $valor)";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }
        }

        // Validad cantidad y precio para evitar negativos
        $cantidad = floatval($insert_detalle["CANTIDAD"] ?? 0);
        $precio_unitario = floatval($insert_detalle["PRECIO_UNITARIO"] ?? 0);
        $precio_adicional = floatval($insert_detalle["PRECIO_ADICIONAL"] ?? 0);

        if($cantidad < 0) 
        {
            $codigo_error = "VALIDACION_NEGATIVA";
            $mensaje_error = "La cantidad no puede ser negativa (valor: $cantidad)";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if($precio_unitario < 0) 
        {
            $codigo_error = "VALIDACION_NEGATIVA";
            $mensaje_error = "El precio unitario no puede ser negativo (valor: $precio_unitario)";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if($precio_adicional < 0) 
        {
            $codigo_error = "VALIDACION_NEGATIVA";
            $mensaje_error = "El precio adicional no puede ser negativo (valor: $precio_adicional)";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // Calcular subtotal automáticamente
        $cantidad = floatval($insert_detalle["CANTIDAD"]);
        $precio_unitario = floatval($insert_detalle["PRECIO_UNITARIO"]);
        $precio_adicional = floatval($insert_detalle["PRECIO_ADICIONAL"] ?? 0);
        $subtotal = ($cantidad * $precio_unitario) + $precio_adicional;

        // Inicializar cantidad pendiente de fabricar (se calculará después de verificar stock)
        $cantidad_pendiente_fabricar = 0;
        
        // Obtener almacén de la orden para validar stock ANTES del insert
        $orden_venta = $database->get("TBL_DHONOR_VENTAS_ORDENES", 
            ["ID_ALMACEN"], 
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "ID_ORDEN_VENTA" => $insert_detalle["ID_ORDEN_VENTA"]
            ]
        );

        if(!$orden_venta)
        {
            $codigo_error = "ERR-000000000 | Orden de venta no encontrada para actualizar stock";
            $mensaje_error = "No se pudo encontrar la orden de venta para actualizar el inventario";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // Verificar si existe el registro de inventario para este producto en este almacén
        $inventario_existe = $database->has("TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN", 
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_ALMACEN" => $orden_venta["ID_ALMACEN"],
                "ID_PRODUCTO" => $insert_detalle["ID_PRODUCTO"],
                "ARCHIVADO" => 0
            ]
        );

        if($inventario_existe)
        {
            // Obtener stock actual del producto
            $stock_actual = $database->get("TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN", 
                ["STOCK_ACTUAL", "STOCK_RESERVADO", "STOCK_DISPONIBLE"], 
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_ALMACEN" => $orden_venta["ID_ALMACEN"],
                    "ID_PRODUCTO" => $insert_detalle["ID_PRODUCTO"],
                    "ARCHIVADO" => 0
                ]
            );

            // Calcular cantidad pendiente de fabricar basándose en lo que realmente hay disponible
            if($stock_actual["STOCK_DISPONIBLE"] > 0)
            {
                // Hay algo de stock disponible
                if($cantidad > $stock_actual["STOCK_DISPONIBLE"])
                {
                    // Se necesita más de lo disponible
                    $cantidad_pendiente_fabricar = $cantidad - $stock_actual["STOCK_DISPONIBLE"];
                }
                else
                {
                    // Hay stock suficiente
                    $cantidad_pendiente_fabricar = 0;
                }
            }
            else
            {
                // No hay stock disponible, toda la cantidad necesita fabricarse
                $cantidad_pendiente_fabricar = $cantidad;
            }
            
            // Validar fabricación solo si es necesario
            if($cantidad_pendiente_fabricar > 0)
            {
                
                // Obtener recetas del producto con todos los datos necesarios
                $recetas = $database->select("TBL_DHONOR_INVENTARIO_PRODUCTO_INSUMOS", 
                    ["ID_INSUMO", "CANTIDAD_NECESARIA", "ID_UNIDAD_MEDIDA", "OBSERVACIONES"], 
                    [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_PRODUCTO_PRINCIPAL" => $insert_detalle["ID_PRODUCTO"],
                        "ARCHIVADO" => 0
                    ]
                );
                
                if($recetas && count($recetas) > 0)
                {
                    // Verificar si se puede fabricar la cantidad extra
                    $puede_fabricar = true;
                    $insumos_faltantes = [];
                    
                    foreach($recetas as $receta)
                    {
                        // Obtener stock del insumo
                        $stock_insumo = $database->get("TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN", 
                            ["STOCK_DISPONIBLE"], 
                            [
                                "ID_INSTANCIA" => $INSTANCIA,
                                "ID_ALMACEN" => $orden_venta["ID_ALMACEN"],
                                "ID_PRODUCTO" => $receta["ID_INSUMO"],
                                "ARCHIVADO" => 0
                            ]
                        );
                        
                        $stock_insumo_disponible = $stock_insumo ? $stock_insumo["STOCK_DISPONIBLE"] : 0;
                        $cantidad_necesaria = $cantidad_extra * $receta["CANTIDAD_NECESARIA"];
                        
                        if($stock_insumo_disponible < $cantidad_necesaria)
                        {
                            $puede_fabricar = false;
                            $insumos_faltantes[] = [
                                "id_insumo" => $receta["ID_INSUMO"],
                                "cantidad_necesaria" => $cantidad_necesaria,
                                "stock_disponible" => $stock_insumo_disponible,
                                "faltante" => $cantidad_necesaria - $stock_insumo_disponible
                            ];
                        }
                    }
                    
                    if(!$puede_fabricar)
                    {
                        $codigo_error = "ERR-000000000 | No se puede fabricar";
                        $mensaje_error = "No hay insumos suficientes para fabricar " . $cantidad_extra . " producto(s) extra. Stock disponible: " . $stock_actual["STOCK_DISPONIBLE"] . ", Requerido: " . $cantidad;
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
                    }
                }
                else
                {
                    $codigo_error = "ERR-000000000 | No se puede fabricar";
                    $mensaje_error = "No hay receta disponible para fabricar este producto. Stock disponible: " . $stock_actual["STOCK_DISPONIBLE"] . ", Requerido: " . $cantidad;
                    $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                    return false;
                }
            }
            
            // Preparar datos para inserción con la cantidad pendiente de fabricar calculada (SIEMPRE se ejecuta)
            $data_insert =  [
                                "ID_INSTANCIA" => $INSTANCIA,
                                "ID_ORDEN_VENTA" => $insert_detalle["ID_ORDEN_VENTA"],
                                "ID_PRODUCTO" => $insert_detalle["ID_PRODUCTO"],
                                "FOLIO_PERSONA" => $insert_detalle["FOLIO_PERSONA"] ?? null,
                                "NOMBRE_COMPLETO" => $insert_detalle["NOMBRE_COMPLETO"] ?? null,
                                "TELEFONO_PERSONA" => $insert_detalle["TELEFONO_PERSONA"] ?? null,
                                "RELACION_CLIENTE" => $insert_detalle["RELACION_CLIENTE"] ?? null,
                                "CANTIDAD" => $cantidad,
                                "CANTIDAD_PENDIENTE_FABRICAR" => $cantidad_pendiente_fabricar,
                                "PRECIO_UNITARIO" => $precio_unitario,
                                "PRECIO_ADICIONAL" => $precio_adicional,
                                "SUBTOTAL" => $subtotal,
                                "TALLA" => $insert_detalle["TALLA"] ?? null,
                                "COLOR" => $insert_detalle["COLOR"] ?? null,
                                "MEDIDA_BUSTO" => $insert_detalle["MEDIDA_BUSTO"] ?? null,
                                "MEDIDA_CINTURA" => $insert_detalle["MEDIDA_CINTURA"] ?? null,
                                "MEDIDA_CADERA" => $insert_detalle["MEDIDA_CADERA"] ?? null,
                                "MEDIDA_ALTURA" => $insert_detalle["MEDIDA_ALTURA"] ?? null,
                                "ESPECIFICACIONES" => $insert_detalle["ESPECIFICACIONES"] ?? null,
                                "DETALLES_ESPECIALES" => $insert_detalle["DETALLES_ESPECIALES"] ?? null,
                                "OBSERVACIONES" => $insert_detalle["OBSERVACIONES"] ?? null,
                                "FABRICADO" => 0,
                                "FECHA_FABRICACION" => null,
                                "USUARIO_CREACION" => $USUARIO,
                                "FECHA_CREACION" => date('Y-m-d H:i:s')
                            ];

            $data_insert_result = $database->insert("TBL_DHONOR_VENTAS_DETALLE_ORDENES", $data_insert);

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BD-000000000 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                $other_returns["query"] = $database->last();
                return false;
            }

            $id_detalle_orden = $database->id();
            
            // Insertar insumos necesarios para este detalle si hay recetas
            if(isset($recetas) && $recetas && count($recetas) > 0)
            {
                foreach($recetas as $receta)
                {
                    // Obtener stock y costo del insumo del almacén
                    $stock_insumo = $database->get("TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN", 
                        ["STOCK_ACTUAL", "STOCK_RESERVADO", "STOCK_DISPONIBLE", "COSTO_PROMEDIO"], 
                        [
                            "ID_INSTANCIA" => $INSTANCIA,
                            "ID_ALMACEN" => $orden_venta["ID_ALMACEN"],
                            "ID_PRODUCTO" => $receta["ID_INSUMO"],
                            "ARCHIVADO" => 0
                        ]
                    );
                    
                    $costo_unitario = $stock_insumo ? floatval($stock_insumo["COSTO_PROMEDIO"]) : 0;
                    $cantidad_necesaria_total = $cantidad_pendiente_fabricar * $receta["CANTIDAD_NECESARIA"];
                    $subtotal_costo = $cantidad_necesaria_total * $costo_unitario;
                    
                    // Insertar insumo en detalle de insumos
                    $data_insert_insumo = [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_DETALLE_ORDEN" => $id_detalle_orden,
                        "ID_INSUMO" => $receta["ID_INSUMO"],
                        "CANTIDAD_NECESARIA" => $cantidad_necesaria_total,
                        "ID_UNIDAD_MEDIDA" => $receta["ID_UNIDAD_MEDIDA"],
                        "COSTO_UNITARIO" => $costo_unitario,
                        "SUBTOTAL_COSTO" => $subtotal_costo,
                        "OBSERVACIONES" => $receta["OBSERVACIONES"],
                        "USUARIO_CREACION" => $USUARIO,
                        "FECHA_CREACION" => date('Y-m-d H:i:s')
                    ];
                    
                    $database->insert("TBL_DHONOR_VENTAS_DETALLE_INSUMOS", $data_insert_insumo);
                    
                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = "BD-000000000 | Error insertando insumo";
                        $mensaje_error = "Error al insertar insumo del detalle: " . $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        $other_returns["query"] = $database->last();
                        return false;
                    }
                }
            }
        }
        else
        {
            $codigo_error = "ERR-000000000 | Producto no encontrado en inventario";
            $mensaje_error = "El producto no existe en el inventario del almacén seleccionado";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $other_returns["count"] = $data_insert_result->rowCount();
        $other_returns["inserted"] = $data_insert;
        $other_returns["id_detalle_orden"] = $id_detalle_orden;

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Detalle de orden creado correctamente!",
                        "message" => "Se ha creado el detalle de orden correctamente",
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
                                    "RUTA_SERVICIO" => "POST::/detalle_ordenes/insert_detalle/",
                                    "UBICACION_ARCHIVO" => "dhonor_ventas.php",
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
                            "title" =>  "No se pudo crear el detalle de orden",
                            "message" => "No se pudo crear el detalle de orden <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudo crear el detalle de orden",
                            "message" => "No se pudo crear el detalle de orden. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_ventas_detalle_ordenes_insert_detalle");

// =============== POST VALIDAR STOCK Y CONSULTAR RECETAS (OPTIMIZADO) ================== //
$router->map('POST', "$entidad/validar_stock_recetas/", function()
{
    global $database, $INSTANCIA, $USUARIO;

    $json_data = file_get_contents("php://input");
    $data_validacion = json_decode($json_data, true);

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $data_validacion, &$resultado)
    {
        if(!isset($data_validacion["id_almacen"]) || !isset($data_validacion["personas"]))
        {
            $codigo_error = "ERR-000000000 | Parámetros inválidos";
            $mensaje_error = "Se requieren los parámetros id_almacen y personas";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $id_almacen = intval($data_validacion["id_almacen"]);
        $personas = $data_validacion["personas"];

        if(!is_array($personas) || count($personas) == 0)
        {
            $codigo_error = "ERR-000000000 | Array de personas vacío";
            $mensaje_error = "El array de personas debe contener al menos un elemento";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $almacen_existe = $database->has("TBL_DHONOR_INVENTARIO_ALMACENES",
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "ID_ALMACEN" => $id_almacen
            ]
        );

        if(!$almacen_existe)
        {
            $codigo_error = "ERR-000000000 | Almacén no encontrado";
            $mensaje_error = "No existe un almacén con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $personas_con_problemas = [];
        $hay_problemas = false;
        $puede_fabricar_todo = true;
        $total_extra = 0;
        $productos_almacenes = [];

        foreach($personas as $persona)
        {
            if(!isset($persona["ID_PRODUCTO"]) || !isset($persona["CANTIDAD"]))
            {
                continue;
            }

            $id_producto = $persona["ID_PRODUCTO"];
            $cantidad_solicitada = floatval($persona["CANTIDAD"]);
            
            if(!$id_producto || $cantidad_solicitada <= 0)
            {
                continue;
            }
            
            $key = $id_producto;
            if(!isset($productos_almacenes[$key]))
            {
                $productos_almacenes[$key] = [
                    "id_producto" => $id_producto,
                    "personas" => [],
                    "cantidad_total" => 0
                ];
            }
            
            $productos_almacenes[$key]["personas"][] = $persona;
            $productos_almacenes[$key]["cantidad_total"] += $cantidad_solicitada;
        }

        foreach($productos_almacenes as $key => $producto_almacen)
        {
            $id_producto = $producto_almacen["id_producto"];
            $cantidad_total = $producto_almacen["cantidad_total"];
            
            // Obtener stock disponible del producto en el almacén
            $stock_disponible = $database->get("TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN", 
                [
                    "STOCK_ACTUAL",
                    "STOCK_DISPONIBLE",
                    "STOCK_RESERVADO"
                ],
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_ALMACEN" => $id_almacen,
                    "ID_PRODUCTO" => $id_producto,
                    "ARCHIVADO" => 0
                ]
            );

            if(!$stock_disponible)
            {
                continue; // Saltar productos no encontrados
            }

            // Verificar si hay stock suficiente
            $stock_suficiente = $stock_disponible["STOCK_DISPONIBLE"] >= $cantidad_total;

            // Inicializar resultado para este producto
            $resultado_producto = [
                "producto_id" => $id_producto,
                "almacen_id" => $id_almacen,
                "cantidad_total_solicitada" => $cantidad_total,
                "stock_actual" => $stock_disponible["STOCK_ACTUAL"],
                "stock_disponible" => $stock_disponible["STOCK_DISPONIBLE"],
                "stock_reservado" => $stock_disponible["STOCK_RESERVADO"],
                "stock_suficiente" => $stock_suficiente,
                "personas" => [],
                "insumos_faltantes" => [],
                "puede_fabricar" => false,
                "cantidad_fabricable" => 0
            ];

            // Si hay stock suficiente, no necesitamos consultar recetas
            if($stock_suficiente)
            {
                $resultado_producto["mensaje"] = "Stock suficiente disponible";
                foreach($producto_almacen["personas"] as $persona)
                {
                    $resultado_producto["personas"][] = [
                        "id_temporal" => $persona["id_temporal"],
                        "cantidad_solicitada" => floatval($persona["cantidad"]),
                        "cantidad_extra" => 0,
                        "mensaje_personal" => "Stock suficiente disponible"
                    ];
                }
                $resultado[] = $resultado_producto;
                continue;
            }

            // Si no hay stock suficiente, consultar recetas para ver si se puede fabricar
            // Primero intentar con JOINs
            $recetas = $database->select("TBL_DHONOR_INVENTARIO_PRODUCTO_INSUMOS", 
                [
                    "[>]TBL_DHONOR_INVENTARIO_PRODUCTOS" => ["ID_INSUMO" => "ID_PRODUCTO"],
                    "[>]TBL_DHONOR_CATALOGOS_UNIDADES_MEDIDA" => ["ID_UNIDAD_MEDIDA" => "ID_UNIDAD_MEDIDA"]
                ],
                [
                    "TBL_DHONOR_INVENTARIO_PRODUCTO_INSUMOS.ID_INSUMO",
                    "TBL_DHONOR_INVENTARIO_PRODUCTO_INSUMOS.CANTIDAD_NECESARIA",
                    "TBL_DHONOR_INVENTARIO_PRODUCTO_INSUMOS.ES_OPCIONAL",
                    "TBL_DHONOR_INVENTARIO_PRODUCTO_INSUMOS.OBSERVACIONES",
                    "TBL_DHONOR_INVENTARIO_PRODUCTOS.SKU",
                    "TBL_DHONOR_INVENTARIO_PRODUCTOS.NOMBRE(NOMBRE_INSUMO)",
                    "TBL_DHONOR_CATALOGOS_UNIDADES_MEDIDA.NOMBRE(NOMBRE_UNIDAD)"
                ],
                [
                    "TBL_DHONOR_INVENTARIO_PRODUCTO_INSUMOS.ID_INSTANCIA" => $INSTANCIA,
                    "TBL_DHONOR_INVENTARIO_PRODUCTO_INSUMOS.ID_PRODUCTO_PRINCIPAL" => $id_producto,
                    "TBL_DHONOR_INVENTARIO_PRODUCTO_INSUMOS.ARCHIVADO" => 0
                ]
            );

            // Si falla el JOIN, intentar consulta simple y luego hacer JOINs manuales
            if(!$recetas || count($recetas) == 0)
            {
                error_log("JOIN falló, intentando consulta simple...");
                $recetas_simples = $database->select("TBL_DHONOR_INVENTARIO_PRODUCTO_INSUMOS", 
                    "*",
                    [
                        "TBL_DHONOR_INVENTARIO_PRODUCTO_INSUMOS.ID_INSTANCIA" => $INSTANCIA,
                        "TBL_DHONOR_INVENTARIO_PRODUCTO_INSUMOS.ID_PRODUCTO_PRINCIPAL" => $id_producto,
                        "TBL_DHONOR_INVENTARIO_PRODUCTO_INSUMOS.ARCHIVADO" => 0
                    ]
                );
                
                if($recetas_simples && count($recetas_simples) > 0)
                {
                    error_log("Consulta simple exitosa, procesando " . count($recetas_simples) . " recetas");
                    // Procesar cada receta para obtener datos adicionales
                    $recetas = [];
                    foreach($recetas_simples as $receta_simple)
                    {
                        // Obtener datos del producto insumo
                        $producto_insumo = $database->get("TBL_DHONOR_INVENTARIO_PRODUCTOS", 
                            ["SKU", "NOMBRE"],
                            [
                                "ID_PRODUCTO" => $receta_simple["ID_INSUMO"],
                                "ID_INSTANCIA" => $INSTANCIA,
                                "ARCHIVADO" => 0
                            ]
                        );
                        
                        // Obtener datos de la unidad de medida
                        $unidad_medida = $database->get("TBL_DHONOR_CATALOGOS_UNIDADES_MEDIDA", 
                            ["NOMBRE"],
                            [
                                "ID_UNIDAD_MEDIDA" => $receta_simple["ID_UNIDAD_MEDIDA"],
                                "ARCHIVADO" => 0
                            ]
                        );
                        
                        $recetas[] = [
                            "ID_INSUMO" => $receta_simple["ID_INSUMO"],
                            "CANTIDAD_NECESARIA" => $receta_simple["CANTIDAD_NECESARIA"],
                            "ES_OPCIONAL" => $receta_simple["ES_OPCIONAL"],
                            "OBSERVACIONES" => $receta_simple["OBSERVACIONES"],
                            "SKU" => $producto_insumo ? $producto_insumo["SKU"] : "N/A",
                            "NOMBRE_INSUMO" => $producto_insumo ? $producto_insumo["NOMBRE"] : "Producto no encontrado",
                            "NOMBRE_UNIDAD" => $unidad_medida ? $unidad_medida["NOMBRE"] : "Unidad no encontrada"
                        ];
                    }
                    error_log("Recetas procesadas: " . count($recetas));
                }
            }

            if(!$recetas || count($recetas) == 0)
            {
                $resultado_producto["mensaje"] = "No hay receta disponible para fabricar este producto";
                foreach($producto_almacen["personas"] as $persona)
                {
                    $cantidad_solicitada_persona = floatval($persona["cantidad"]);
                    $cantidad_extra_persona = max(0, $cantidad_solicitada_persona - $stock_disponible["STOCK_DISPONIBLE"]);
                    
                    $resultado_producto["personas"][] = [
                        "id_temporal" => $persona["id_temporal"],
                        "cantidad_solicitada" => $cantidad_solicitada_persona,
                        "cantidad_extra" => $cantidad_extra_persona,
                        "mensaje_personal" => "No hay receta disponible para fabricar este producto"
                    ];
                }
                $resultado[] = $resultado_producto;
                continue;
            }

            // Calcular cantidad total de productos extra que se necesitan fabricar
            $cantidad_productos_extra_total = $cantidad_total - $stock_disponible["STOCK_DISPONIBLE"];
            
            // Verificar stock de insumos necesarios para los productos extra
            $insumos_faltantes = [];
            $cantidad_fabricable = PHP_INT_MAX;
            $puede_fabricar = true;

            foreach($recetas as $receta)
            {
                // Obtener stock del insumo en el almacén
                $stock_insumo = $database->get("TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN", 
                    [
                        "STOCK_DISPONIBLE"
                    ],
                    [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_ALMACEN" => $id_almacen,
                        "ID_PRODUCTO" => $receta["ID_INSUMO"],
                        "ARCHIVADO" => 0
                    ]
                );

                $stock_insumo_disponible = $stock_insumo ? $stock_insumo["STOCK_DISPONIBLE"] : 0;
                
                // Calcular cantidad necesaria para los productos extra totales
                $cantidad_necesaria_por_producto = $receta["CANTIDAD_NECESARIA"];
                $cantidad_total_necesaria = $cantidad_necesaria_por_producto * $cantidad_productos_extra_total;

                // Calcular cuántos productos extra se pueden fabricar con este insumo
                if($receta["CANTIDAD_NECESARIA"] > 0)
                {
                    $fabricable_con_este_insumo = floor($stock_insumo_disponible / $receta["CANTIDAD_NECESARIA"]);
                    $cantidad_fabricable = min($cantidad_fabricable, $fabricable_con_este_insumo);
                }

                // Calcular si falta stock para este insumo
                $falta = max(0, $cantidad_total_necesaria - $stock_insumo_disponible);
                
                // Agregar insumos necesarios a la lista
                $insumos_faltantes[] = [
                    "id_insumo" => $receta["ID_INSUMO"],
                    "sku" => $receta["SKU"],
                    "nombre_insumo" => $receta["NOMBRE_INSUMO"],
                    "cantidad_por_producto" => $cantidad_necesaria_por_producto,
                    "productos_extra_necesarios" => $cantidad_productos_extra_total,
                    "cantidad_total_necesaria" => $cantidad_total_necesaria,
                    "stock_disponible" => $stock_insumo_disponible,
                    "cantidad_falta" => $falta,
                    "unidad_medida" => $receta["NOMBRE_UNIDAD"],
                    "es_opcional" => $receta["ES_OPCIONAL"] == 1,
                    "observaciones" => $receta["OBSERVACIONES"]
                ];

                // Si el insumo no es opcional y falta stock, no se puede fabricar
                if($receta["ES_OPCIONAL"] == 0 && $falta > 0)
                {
                    $puede_fabricar = false;
                }
            }

            $stock_asignado = 0;
            
            foreach($producto_almacen["personas"] as $persona)
            {
                $cantidad_solicitada_persona = floatval($persona["CANTIDAD"]);
                $stock_disponible_persona = max(0, $stock_disponible["STOCK_DISPONIBLE"] - $stock_asignado);
                $cantidad_extra_persona = max(0, $cantidad_solicitada_persona - $stock_disponible_persona);
                $stock_asignado += min($cantidad_solicitada_persona, $stock_disponible_persona);
                
                $insumos_persona = [];
                foreach($insumos_faltantes as $insumo)
                {
                    $cantidad_necesaria_persona = $insumo["cantidad_por_producto"] * $cantidad_extra_persona;
                    $falta_persona = max(0, $cantidad_necesaria_persona - $insumo["stock_disponible"]);
                    
                    $insumos_persona[] = [
                        "id_insumo" => $insumo["id_insumo"],
                        "sku" => $insumo["sku"],
                        "nombre_insumo" => $insumo["nombre_insumo"],
                        "cantidad_por_producto" => $insumo["cantidad_por_producto"],
                        "productos_extra_necesarios" => $cantidad_extra_persona,
                        "cantidad_total_necesaria" => $cantidad_necesaria_persona,
                        "stock_disponible" => $insumo["stock_disponible"],
                        "cantidad_falta" => $falta_persona,
                        "unidad_medida" => $insumo["unidad_medida"],
                        "es_opcional" => $insumo["es_opcional"],
                        "observaciones" => $insumo["observaciones"]
                    ];
                }

                if($cantidad_extra_persona > 0)
                {
                    $persona_con_problema = $persona;
                    $persona_con_problema["mensaje_stock"] = $cantidad_extra_persona > 0 ? "Necesita fabricar {$cantidad_extra_persona} productos extra" : "Stock suficiente disponible";
                    $persona_con_problema["alerta_stock"] = $puede_fabricar ? 'warning' : 'danger';
                    $persona_con_problema["insumos_faltantes"] = $insumos_persona;
                    $persona_con_problema["cantidad_extra"] = $cantidad_extra_persona;
                    $persona_con_problema["cantidad_solicitada"] = $cantidad_solicitada_persona;
                    $persona_con_problema["stock_disponible"] = $stock_disponible["STOCK_DISPONIBLE"];

                    $personas_con_problemas[] = $persona_con_problema;
                    $hay_problemas = true;
                    $total_extra += $cantidad_extra_persona;

                    if(!$puede_fabricar)
                    {
                        $puede_fabricar_todo = false;
                    }
                }
            }

        }

        $resultado = [
            "personas_con_problemas" => $personas_con_problemas,
            "hay_problemas" => $hay_problemas,
            "puede_fabricar_todo" => $puede_fabricar_todo,
            "total_extra" => $total_extra
        ];

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Validación completada!",
                        "message" => "Se ha validado el stock correctamente",
                        "personas_con_problemas" => $resultado["personas_con_problemas"],
                        "hay_problemas" => $resultado["hay_problemas"],
                        "puede_fabricar_todo" => $resultado["puede_fabricar_todo"],
                        "total_extra" => $resultado["total_extra"]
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
                                    "RUTA_SERVICIO" => "POST::/validar_stock_recetas/",
                                    "UBICACION_ARCHIVO" => "dhonor_ventas.php",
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
                            "title" =>  "No se pudo validar el stock",
                            "message" => "No se pudo validar el stock <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudo validar el stock",
                            "message" => "No se pudo validar el stock. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_ventas_validar_stock_recetas");

// =============== GET ALL CLIENTES SIN LIMITACIÓN ================== //
$router->map('GET', "$entidad/clientes/all/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$clientes)
    {
        $clientes = $database->select("TBL_DHONOR_VENTAS_CLIENTES", "*",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" => 0,
                                                    "ORDER" => ["FOLIO_CLIENTA" => "ASC"]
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
                        "message" => "Se han obtenido los clientes correctamente",
                        "data" => $clientes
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
                                    "RUTA_SERVICIO" => "GET::/clientes/all/",
                                    "UBICACION_ARCHIVO" => "dhonor_ventas.php",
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
}, $entidad."_ventas_clientes_get_all");

// =============== GET ALL ALMACENES SIN LIMITACIÓN ================== //
$router->map('GET', "$entidad/almacenes/all/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$almacenes)
    {
        $almacenes = $database->select("TBL_DHONOR_INVENTARIO_ALMACENES", "*",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" => 0,
                                                    "ORDER" => ["CODIGO_ALMACEN" => "ASC"]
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
                        "message" => "Se han obtenido los almacenes correctamente",
                        "data" => $almacenes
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
                                    "RUTA_SERVICIO" => "GET::/almacenes/all/",
                                    "UBICACION_ARCHIVO" => "dhonor_ventas.php",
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
}, $entidad."_ventas_almacenes_get_all");

// =============== GET ALL PRODUCTOS DEL ALMACÉN SIN LIMITACIÓN ================== //
$router->map('GET', "$entidad/productos/all/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id_almacen = isset($_REQUEST["id_almacen"]) ? intval($_REQUEST["id_almacen"]) : null;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$productos_almacen, $id_almacen)
    {
        if(!$id_almacen)
        {
            $codigo_error = "ERR-000000000 | Falta parámetro id_almacen";
            $mensaje_error = "Se requiere el parámetro id_almacen para obtener los productos";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $almacen_existe = $database->has("TBL_DHONOR_INVENTARIO_ALMACENES",
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "ID_ALMACEN" => $id_almacen
            ]
        );

        if(!$almacen_existe)
        {
            $codigo_error = "ERR-000000000 | Almacén no encontrado";
            $mensaje_error = "No existe un almacén con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $productos_almacen = $database->select("TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN",
            [
                "[>]TBL_DHONOR_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID_PRODUCTO"],
                "[>]TBL_DHONOR_INVENTARIO_ALMACENES" => ["ID_ALMACEN" => "ID_ALMACEN"],
                "[>]TBL_DHONOR_CATALOGOS_CATEGORIAS" => ["TBL_DHONOR_INVENTARIO_PRODUCTOS.ID_CATEGORIA" => "ID_CATEGORIA"],
                "[>]TBL_DHONOR_COMPRAS_PROVEEDORES" => ["TBL_DHONOR_INVENTARIO_PRODUCTOS.ID_PROVEEDOR" => "ID_PROVEEDOR"]
            ],
            [
                "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN.ID_INVENTARIO",
                "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN",
                "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO",
                "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN.STOCK_ACTUAL",
                "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN.STOCK_DISPONIBLE",
                "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN.STOCK_MINIMO",
                "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN.PRECIO_VENTA_ALMACEN",
                "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN.UBICACION_FISICA",
                "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN.COSTO_PROMEDIO",
                "TBL_DHONOR_INVENTARIO_PRODUCTOS.SKU",
                "TBL_DHONOR_INVENTARIO_PRODUCTOS.NOMBRE(NOMBRE_PRODUCTO)",
                "TBL_DHONOR_INVENTARIO_PRODUCTOS.IMAGEN",
                "TBL_DHONOR_INVENTARIO_PRODUCTOS.TIPO_PRODUCTO",
                "TBL_DHONOR_INVENTARIO_PRODUCTOS.ID_CATEGORIA",
                "TBL_DHONOR_INVENTARIO_PRODUCTOS.ID_PROVEEDOR",
                "TBL_DHONOR_INVENTARIO_ALMACENES.CODIGO_ALMACEN",
                "TBL_DHONOR_INVENTARIO_ALMACENES.NOMBRE(NOMBRE_ALMACEN)",
                "TBL_DHONOR_CATALOGOS_CATEGORIAS.NOMBRE_CATEGORIA",
                "TBL_DHONOR_COMPRAS_PROVEEDORES.NOMBRE_COMERCIAL"
            ],
            [
                "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN.ID_INSTANCIA" => $INSTANCIA,
                // "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN.STOCK_DISPONIBLE[>]" => 0,
                "TBL_DHONOR_INVENTARIO_PRODUCTOS.TIPO_PRODUCTO" => "Comercial",
                "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN" => $id_almacen,
                "TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN.ARCHIVADO" => 0,
                "TBL_DHONOR_INVENTARIO_PRODUCTOS.ARCHIVADO" => 0,
                "TBL_DHONOR_INVENTARIO_ALMACENES.ARCHIVADO" => 0,
                "TBL_DHONOR_CATALOGOS_CATEGORIAS.ARCHIVADO" => 0,
                "TBL_DHONOR_COMPRAS_PROVEEDORES.ARCHIVADO" => 0,
                "ORDER" => ["TBL_DHONOR_INVENTARIO_PRODUCTOS.NOMBRE" => "ASC"]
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

        // echo $database->last();

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos obtenidos correctamente!",
                        "message" => "Se han obtenido los productos del almacén correctamente",
                        "data" => $productos_almacen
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
                                    "RUTA_SERVICIO" => "GET::/productos/all/",
                                    "UBICACION_ARCHIVO" => "dhonor_ventas.php",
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
}, $entidad."_ventas_productos_get_all");

// =============== POST VALIDAR Y RESERVAR INSUMOS (FLUJO HÍBRIDO) ================== //
$router->map('POST', "$entidad/validar_y_reservar_insumos/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_data = file_get_contents("php://input");
    $data_insumos = json_decode($json_data, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$data_insumos, &$resultado)
    {
        if(!isset($data_insumos["id_almacen"]) || !isset($data_insumos["productos"]))
        {
            $codigo_error = "ERR-000000000 | Parámetros inválidos";
            $mensaje_error = "Se requieren id_almacen y productos";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $id_almacen = intval($data_insumos["id_almacen"]);
        $productos_orden = $data_insumos["productos"];
        $modo = isset($data_insumos["modo"]) ? $data_insumos["modo"] : 'validar';
        $id_orden = isset($data_insumos["id_orden"]) ? $data_insumos["id_orden"] : null;

        $insumos_totales = [];

        foreach($productos_orden as $producto)
        {
            $id_producto = $producto["id_producto"];
            $cantidad_producto = floatval($producto["cantidad"]);
            $id_detalle_orden = isset($producto["id_detalle_orden"]) ? $producto["id_detalle_orden"] : null;

            $recetas = $database->select("TBL_DHONOR_INVENTARIO_PRODUCTO_INSUMOS",
                [
                    "[>]TBL_DHONOR_INVENTARIO_PRODUCTOS" => ["TBL_DHONOR_INVENTARIO_PRODUCTO_INSUMOS.ID_INSUMO" => "ID_PRODUCTO"]
                ],
                [
                    "TBL_DHONOR_INVENTARIO_PRODUCTO_INSUMOS.ID_INSUMO",
                    "TBL_DHONOR_INVENTARIO_PRODUCTO_INSUMOS.CANTIDAD_NECESARIA",
                    "TBL_DHONOR_INVENTARIO_PRODUCTOS.SKU",
                    "TBL_DHONOR_INVENTARIO_PRODUCTOS.NOMBRE(NOMBRE_INSUMO)"
                ],
                [
                    "TBL_DHONOR_INVENTARIO_PRODUCTO_INSUMOS.ID_PRODUCTO_PRINCIPAL" => $id_producto,
                    "TBL_DHONOR_INVENTARIO_PRODUCTO_INSUMOS.ID_INSTANCIA" => $INSTANCIA,
                    "TBL_DHONOR_INVENTARIO_PRODUCTO_INSUMOS.ARCHIVADO" => 0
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
            


            if(empty($recetas))
            {
                $productos_sin_recetas[] = [
                    "id_producto" => $id_producto,
                    "cantidad" => $cantidad_producto
                ];
                continue;
            }

            foreach($recetas as $receta)
            {
                $id_insumo = $receta["ID_INSUMO"];
                $cantidad_por_producto = floatval($receta["CANTIDAD_NECESARIA"]);
                $cantidad_total = $cantidad_por_producto * $cantidad_producto;

                $clave_insumo = $id_insumo . "_" . $id_detalle_orden;
                
                $insumos_totales[$clave_insumo] = [
                    "ID_INSUMO" => $id_insumo,
                    "NOMBRE_INSUMO" => $receta["NOMBRE_INSUMO"],
                    "SKU" => $receta["SKU"],
                    "CANTIDAD_NECESARIA" => $cantidad_total,
                    "ID_DETALLE_ORDEN" => $id_detalle_orden
                ];
            }
            
        }

        $insumos_completos = [];
        $insumos_parciales = [];
        $insumos_faltantes = [];
        $tiene_todos_insumos = true;
        $productos_sin_recetas = [];

        foreach($insumos_totales as $insumo)
        {
            $id_insumo = $insumo["ID_INSUMO"];
            $cantidad_necesaria = $insumo["CANTIDAD_NECESARIA"];
            $id_detalle_orden = $insumo["ID_DETALLE_ORDEN"];
            

            $stock_actual = $database->get("TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN",
                [
                    "STOCK_DISPONIBLE",
                    "STOCK_ACTUAL",
                    "STOCK_RESERVADO"
                ],
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_PRODUCTO" => $id_insumo,
                    "ID_ALMACEN" => $id_almacen,
                    "ARCHIVADO" => 0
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

            $stock_disponible = $stock_actual ? floatval($stock_actual["STOCK_DISPONIBLE"]) : 0;
            
            if($stock_actual === false || $stock_actual === null)
            {
                $insumos_faltantes[] = [
                    "ID_INSUMO" => $id_insumo,
                    "NOMBRE_INSUMO" => $insumo["NOMBRE_INSUMO"],
                    "SKU" => $insumo["SKU"],
                    "CANTIDAD_NECESARIA" => $cantidad_necesaria,
                    "STOCK_DISPONIBLE" => 0,
                    "CANTIDAD_RESERVABLE" => 0,
                    "CANTIDAD_FALTANTE" => $cantidad_necesaria,
                    "ID_DETALLE_ORDEN" => $id_detalle_orden,
                    "ERROR" => "No se encontró registro de stock para este insumo"
                ];
                $tiene_todos_insumos = false;
                continue;
            }

            if($stock_disponible >= $cantidad_necesaria)
            {
                $insumos_completos[] = [
                    "ID_INSUMO" => $id_insumo,
                    "NOMBRE_INSUMO" => $insumo["NOMBRE_INSUMO"],
                    "SKU" => $insumo["SKU"],
                    "CANTIDAD_NECESARIA" => $cantidad_necesaria,
                    "STOCK_DISPONIBLE" => $stock_disponible,
                    "CANTIDAD_RESERVABLE" => $cantidad_necesaria,
                    "CANTIDAD_FALTANTE" => 0,
                    "ID_DETALLE_ORDEN" => $id_detalle_orden
                ];
            }
            else if($stock_disponible > 0)
            {
                $insumos_parciales[] = [
                    "ID_INSUMO" => $id_insumo,
                    "NOMBRE_INSUMO" => $insumo["NOMBRE_INSUMO"],
                    "SKU" => $insumo["SKU"],
                    "CANTIDAD_NECESARIA" => $cantidad_necesaria,
                    "STOCK_DISPONIBLE" => $stock_disponible,
                    "CANTIDAD_RESERVABLE" => $stock_disponible,
                    "CANTIDAD_FALTANTE" => $cantidad_necesaria - $stock_disponible,
                    "ID_DETALLE_ORDEN" => $id_detalle_orden
                ];
                $tiene_todos_insumos = false;
            }
            else
            {
                $insumos_faltantes[] = [
                    "ID_INSUMO" => $id_insumo,
                    "NOMBRE_INSUMO" => $insumo["NOMBRE_INSUMO"],
                    "SKU" => $insumo["SKU"],
                    "CANTIDAD_NECESARIA" => $cantidad_necesaria,
                    "STOCK_DISPONIBLE" => 0,
                    "CANTIDAD_RESERVABLE" => 0,
                    "CANTIDAD_FALTANTE" => $cantidad_necesaria,
                    "ID_DETALLE_ORDEN" => $id_detalle_orden
                ];
                $tiene_todos_insumos = false;
            }
        }

        if($modo == 'reservar_todo' || $modo == 'reservar_parcial')
        {
            
            if($id_orden == null)
            {
                $codigo_error = "ERR-000000000 | ID de orden requerido";
                $mensaje_error = "Se requiere id_orden para reservar insumos";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }

            $insumos_a_reservar = [];
            if($modo == 'reservar_todo')
            {
                $insumos_a_reservar = array_merge($insumos_completos, $insumos_parciales, $insumos_faltantes);
            }
            else if($modo == 'reservar_parcial')
            {
                $insumos_a_reservar = array_merge($insumos_completos, $insumos_parciales, $insumos_faltantes);
            }

            $stock_reservado_por_insumo = [];

            foreach($insumos_a_reservar as $insumo)
            {
                $id_insumo = $insumo["ID_INSUMO"];
                $cantidad_necesaria = $insumo["CANTIDAD_NECESARIA"];
                
                if(!isset($stock_reservado_por_insumo[$id_insumo]))
                {
                    $stock_reservado_por_insumo[$id_insumo] = 0;
                }

                $stock_actual_insumo = $database->get("TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN",
                    [
                        "STOCK_DISPONIBLE"
                    ],
                    [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_PRODUCTO" => $id_insumo,
                        "ID_ALMACEN" => $id_almacen,
                        "ARCHIVADO" => 0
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

                $stock_disponible_actual = $stock_actual_insumo ? floatval($stock_actual_insumo["STOCK_DISPONIBLE"]) : 0;
                $cantidad_a_reservar = min($cantidad_necesaria, $stock_disponible_actual);
                $cantidad_faltante = $cantidad_necesaria - $cantidad_a_reservar;

                if($cantidad_a_reservar > 0)
                {
                    $database->update("TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN",
                        [
                            "STOCK_RESERVADO[+]" => $cantidad_a_reservar,
                            "STOCK_DISPONIBLE[-]" => $cantidad_a_reservar,
                            "USUARIO_ACTUALIZACION" => $USUARIO,
                            "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')
                        ],
                        [
                            "ID_INSTANCIA" => $INSTANCIA,
                            "ID_PRODUCTO" => $id_insumo,
                            "ID_ALMACEN" => $id_almacen,
                            "ARCHIVADO" => 0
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

                    $stock_reservado_por_insumo[$id_insumo] += $cantidad_a_reservar;
                }
                
                $resultado_insert = $database->insert("TBL_DHONOR_INVENTARIO_RESERVAS_ORDEN",
                    [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_ORDEN_VENTA" => $id_orden,
                        "ID_DETALLE_ORDEN" => $insumo["ID_DETALLE_ORDEN"],
                        "ID_INSUMO" => $id_insumo,
                        "CANTIDAD_RESERVADA" => $cantidad_a_reservar,
                        "CANTIDAD_FALTANTE" => $cantidad_faltante,
                        "USUARIO_CREACION" => $USUARIO,
                        "FECHA_CREACION" => date('Y-m-d H:i:s')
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
                
            }
        }

        if(empty($insumos_totales))
        {
            $tiene_todos_insumos = false;
        }

        $resultado = [
            "tiene_todos_insumos" => $tiene_todos_insumos,
            "insumos_completos" => $insumos_completos,
            "insumos_parciales" => $insumos_parciales,
            "insumos_faltantes" => $insumos_faltantes,
            "total_insumos_completos" => count($insumos_completos),
            "total_insumos_parciales" => count($insumos_parciales),
            "total_insumos_faltantes" => count($insumos_faltantes),
            "productos_sin_recetas" => $productos_sin_recetas,
            "modo_ejecutado" => $modo,
        ];

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Validación completada!",
                        "message" => "Se ha validado la disponibilidad de insumos correctamente",
                        "data" => $resultado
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
                                    "RUTA_SERVICIO" => "POST::/validar_y_reservar_insumos/",
                                    "UBICACION_ARCHIVO" => "dhonor_ventas.php",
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
                            "title" =>  "No se pudo validar los insumos",
                            "message" => "No se pudo validar los insumos <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudo validar los insumos",
                            "message" => "No se pudo validar los insumos. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_ventas_validar_reservar_insumos");

// =============== CONFIRMAR ORDEN (PLANIFICADO → CONFIRMADO) ================== //
$router->map('POST', "$entidad/ordenes_venta/confirmar_orden/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_orden = file_get_contents("php://input");
    $confirmar_orden = json_decode($json_orden, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$confirmar_orden, &$other_returns)
    {
        if(!isset($confirmar_orden["ID_ORDEN_VENTA"]))
        {
            $codigo_error = "ERR-000000000 | Falta campo ID_ORDEN_VENTA";
            $mensaje_error = "El endpoint requiere el campo ID_ORDEN_VENTA para confirmar la orden";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $existe_orden = $database->has("TBL_DHONOR_VENTAS_ORDENES",
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "ID_ORDEN_VENTA" => $confirmar_orden["ID_ORDEN_VENTA"]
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

        if(!$existe_orden)
        {
            $codigo_error = "ERR-000000000 | Orden no encontrada";
            $mensaje_error = "No existe una orden con este ID o no está vinculada con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $orden_actual = $database->get("TBL_DHONOR_VENTAS_ORDENES",
            ["ID_ESTADO_ORDEN"],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "ID_ORDEN_VENTA" => $confirmar_orden["ID_ORDEN_VENTA"]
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

        $estado_planificado = $database->get("TBL_DHONOR_CATALOGOS_ESTADOS",
            ["ID_ESTADO"],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "NOMBRE_ESTADO" => "PLANIFICADO",
                "TIPO_PROCESO" => "ORDEN_VENTA",
                "ARCHIVADO" => 0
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

        if($orden_actual["ID_ESTADO_ORDEN"] != $estado_planificado["ID_ESTADO"])
        {
            $codigo_error = "ERR-000000000 | Estado inválido";
            $mensaje_error = "La orden debe estar en estado PLANIFICADO para poder confirmarla";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $estado_confirmado = $database->get("TBL_DHONOR_CATALOGOS_ESTADOS",
            ["ID_ESTADO"],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "NOMBRE_ESTADO" => "CONFIRMADO",
                "TIPO_PROCESO" => "ORDEN_VENTA",
                "ARCHIVADO" => 0
            ]
        );

        $data_update = $database->update("TBL_DHONOR_VENTAS_ORDENES",
            [
                "ID_ESTADO_ORDEN" => $estado_confirmado["ID_ESTADO"],
                "FECHA_CONFIRMACION" => date('Y-m-d H:i:s'),
                "USUARIO_CONFIRMACION" => $USUARIO,
                "USUARIO_ACTUALIZACION" => $USUARIO,
                "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')
            ],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_ORDEN_VENTA" => $confirmar_orden["ID_ORDEN_VENTA"]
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
        $other_returns["updated"] = $confirmar_orden;

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Orden confirmada correctamente!",
                        "message" => "Se ha confirmado la orden correctamente",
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
                                    "RUTA_SERVICIO" => "POST::/confirmar_orden/",
                                    "UBICACION_ARCHIVO" => "dhonor_ventas.php",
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
                            "title" =>  "No se pudo confirmar la orden",
                            "message" => "No se pudo confirmar la orden <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudo confirmar la orden",
                            "message" => "No se pudo confirmar la orden. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_ventas_ordenes_venta_confirmar_orden");

// =============== MARCAR COMO FABRICADA (CONFIRMADO → FABRICADA) ================== //
$router->map('POST', "$entidad/ordenes_venta/marcar_fabricada/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_orden = file_get_contents("php://input");
    $fabricar_orden = json_decode($json_orden, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$fabricar_orden, &$other_returns)
    {
        if(!isset($fabricar_orden["ID_ORDEN_VENTA"]))
        {
            $codigo_error = "ERR-000000000 | Falta campo ID_ORDEN_VENTA";
            $mensaje_error = "El endpoint requiere el campo ID_ORDEN_VENTA para marcar como fabricada";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $existe_orden = $database->has("TBL_DHONOR_VENTAS_ORDENES",
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "ID_ORDEN_VENTA" => $fabricar_orden["ID_ORDEN_VENTA"]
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

        if(!$existe_orden)
        {
            $codigo_error = "ERR-000000000 | Orden no encontrada";
            $mensaje_error = "No existe una orden con este ID o no está vinculada con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $orden_actual = $database->get("TBL_DHONOR_VENTAS_ORDENES",
            ["ID_ESTADO_ORDEN"],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "ID_ORDEN_VENTA" => $fabricar_orden["ID_ORDEN_VENTA"]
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

        $estado_confirmado = $database->get("TBL_DHONOR_CATALOGOS_ESTADOS",
            ["ID_ESTADO"],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "NOMBRE_ESTADO" => "CONFIRMADO",
                "TIPO_PROCESO" => "ORDEN_VENTA",
                "ARCHIVADO" => 0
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

        if($orden_actual["ID_ESTADO_ORDEN"] != $estado_confirmado["ID_ESTADO"])
        {
            $codigo_error = "ERR-000000000 | Estado inválido";
            $mensaje_error = "La orden debe estar en estado CONFIRMADO para poder marcarla como fabricada";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $estado_fabricada = $database->get("TBL_DHONOR_CATALOGOS_ESTADOS",
            ["ID_ESTADO"],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "NOMBRE_ESTADO" => "FABRICADA",
                "TIPO_PROCESO" => "ORDEN_VENTA",
                "ARCHIVADO" => 0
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

        // NUEVA LÓGICA: Validar stock necesario vs disponible
        // 1. Obtener todos los productos de la orden
        $detalles_orden = $database->select("TBL_DHONOR_VENTAS_DETALLE_ORDENES",
            ["ID_DETALLE_ORDEN", "ID_PRODUCTO", "CANTIDAD"],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_ORDEN_VENTA" => $fabricar_orden["ID_ORDEN_VENTA"],
                "ARCHIVADO" => 0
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

        if(empty($detalles_orden))
        {
            $codigo_error = "ERR-000000000 | Sin productos";
            $mensaje_error = "No hay productos en esta orden para fabricar";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // 2. Obtener el almacén de la orden
        $orden_info = $database->get("TBL_DHONOR_VENTAS_ORDENES",
            ["ID_ALMACEN"],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_ORDEN_VENTA" => $fabricar_orden["ID_ORDEN_VENTA"],
                "ARCHIVADO" => 0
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

        if(!$orden_info)
        {
            $codigo_error = "ERR-000000000 | Orden no encontrada";
            $mensaje_error = "No se pudo obtener la información de la orden";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // 3. Calcular insumos necesarios totales
        $insumos_necesarios = [];
        foreach($detalles_orden as $detalle)
        {
            // Obtener recetas del producto
            $recetas = $database->select("TBL_DHONOR_INVENTARIO_PRODUCTO_INSUMOS",
                ["ID_INSUMO", "CANTIDAD_NECESARIA"],
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_PRODUCTO_PRINCIPAL" => $detalle["ID_PRODUCTO"],
                    "ARCHIVADO" => 0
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

            // Acumular insumos necesarios
            foreach($recetas as $receta)
            {
                $id_insumo = $receta["ID_INSUMO"];
                $cantidad_por_producto = floatval($receta["CANTIDAD_NECESARIA"]);
                $cantidad_total = $cantidad_por_producto * floatval($detalle["CANTIDAD"]);

                if(isset($insumos_necesarios[$id_insumo]))
                {
                    $insumos_necesarios[$id_insumo] += $cantidad_total;
                }
                else
                {
                    $insumos_necesarios[$id_insumo] = $cantidad_total;
                }
            }
        }

        // 4. Validar stock disponible para cada insumo
        $insumos_faltantes = [];
        foreach($insumos_necesarios as $id_insumo => $cantidad_necesaria)
        {
            // Obtener stock actual del insumo
            $stock_actual = $database->get("TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN",
                ["STOCK_ACTUAL", "STOCK_DISPONIBLE", "STOCK_RESERVADO"],
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_ALMACEN" => $orden_info["ID_ALMACEN"],
                    "ID_PRODUCTO" => $id_insumo,
                    "ARCHIVADO" => 0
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

            if(!$stock_actual)
            {
                $insumos_faltantes[] = [
                    "ID_INSUMO" => $id_insumo,
                    "CANTIDAD_NECESARIA" => $cantidad_necesaria,
                    "STOCK_ACTUAL" => 0,
                    "STOCK_DISPONIBLE" => 0,
                    "STOCK_RESERVADO" => 0,
                    "FALTANTE" => $cantidad_necesaria
                ];
                continue;
            }

            // Obtener cantidad ya reservada para esta orden
            $cantidad_reservada_orden = $database->sum("TBL_DHONOR_INVENTARIO_RESERVAS_ORDEN",
                "CANTIDAD_RESERVADA",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_ORDEN_VENTA" => $fabricar_orden["ID_ORDEN_VENTA"],
                    "ID_INSUMO" => $id_insumo,
                    "ESTADO_RESERVA" => "RESERVADO",
                    "ARCHIVADO" => 0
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

            $cantidad_reservada_orden = $cantidad_reservada_orden ? floatval($cantidad_reservada_orden) : 0;

            // Calcular faltante real: cantidad_necesaria - cantidad_reservada
            $faltante_real = $cantidad_necesaria - $cantidad_reservada_orden;

            // Verificar si hay stock suficiente para el faltante
            if($faltante_real > 0 && $stock_actual["STOCK_DISPONIBLE"] < $faltante_real)
            {
                $insumos_faltantes[] = [
                    "ID_INSUMO" => $id_insumo,
                    "CANTIDAD_NECESARIA" => $cantidad_necesaria,
                    "CANTIDAD_RESERVADA" => $cantidad_reservada_orden,
                    "STOCK_ACTUAL" => $stock_actual["STOCK_ACTUAL"],
                    "STOCK_DISPONIBLE" => $stock_actual["STOCK_DISPONIBLE"],
                    "STOCK_RESERVADO" => $stock_actual["STOCK_RESERVADO"],
                    "FALTANTE" => $faltante_real
                ];
            }
        }
        // 5. Si hay insumos faltantes, mostrar error
        if(!empty($insumos_faltantes))
        {
            $codigo_error = "ERR-000000000 | Stock insuficiente";
            $mensaje_error = "No hay stock suficiente para fabricar. Insumos faltantes: " . count($insumos_faltantes);
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            $other_returns["insumos_faltantes"] = $insumos_faltantes;
            return false;
        }

        $data_update = $database->update("TBL_DHONOR_VENTAS_ORDENES",
            [
                "ID_ESTADO_ORDEN" => $estado_fabricada["ID_ESTADO"],
                "FECHA_FABRICACION" => date('Y-m-d H:i:s'),
                "USUARIO_FABRICACION" => $USUARIO,
                "USUARIO_ACTUALIZACION" => $USUARIO,
                "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')
            ],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_ORDEN_VENTA" => $fabricar_orden["ID_ORDEN_VENTA"]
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

        // NUEVA LÓGICA: Consumir stock de insumos
        // 1. Actualizar detalles de la orden
        foreach($detalles_orden as $detalle)
        {
            $update_detalle = $database->update("TBL_DHONOR_VENTAS_DETALLE_ORDENES",
                [
                    "CANTIDAD_FABRICADA" => $detalle["CANTIDAD"],
                    "FECHA_FABRICACION" => date('Y-m-d H:i:s'),
                    "USUARIO_FABRICACION" => $USUARIO,
                    "USUARIO_ACTUALIZACION" => $USUARIO,
                    "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')
                ],
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_DETALLE_ORDEN" => $detalle["ID_DETALLE_ORDEN"]
                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BD-000000000 | ". $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
        }

        // 2. Consumir stock de cada insumo necesario
        foreach($insumos_necesarios as $id_insumo => $cantidad_consumir)
        {
            // Obtener cuánto estaba reservado específicamente para esta orden
            $cantidad_reservada_orden = $database->sum("TBL_DHONOR_INVENTARIO_RESERVAS_ORDEN",
                "CANTIDAD_RESERVADA",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_ORDEN_VENTA" => $fabricar_orden["ID_ORDEN_VENTA"],
                    "ID_INSUMO" => $id_insumo,
                    "ESTADO_RESERVA" => "RESERVADO",
                    "ARCHIVADO" => 0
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

            $cantidad_reservada_orden = $cantidad_reservada_orden ? floatval($cantidad_reservada_orden) : 0;

            // Obtener stock actual del insumo
            $stock_actual = $database->get("TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN",
                ["STOCK_ACTUAL", "STOCK_DISPONIBLE", "STOCK_RESERVADO"],
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_ALMACEN" => $orden_info["ID_ALMACEN"],
                    "ID_PRODUCTO" => $id_insumo,
                    "ARCHIVADO" => 0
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

            if(!$stock_actual)
            {
                $codigo_error = "ERR-000000000 | Stock no encontrado";
                $mensaje_error = "No se encontró stock para el insumo ID: " . $id_insumo;
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }

            // Calcular nuevos valores de stock
            // STOCK_ACTUAL siempre se reduce por la cantidad total consumida
            $nuevo_stock_actual = $stock_actual["STOCK_ACTUAL"] - $cantidad_consumir;
            
            // STOCK_RESERVADO solo se reduce por lo que realmente estaba reservado para esta orden
            $nuevo_stock_reservado = $stock_actual["STOCK_RESERVADO"] - $cantidad_reservada_orden;
            
            // STOCK_DISPONIBLE se calcula como: STOCK_ACTUAL - STOCK_RESERVADO
            $nuevo_stock_disponible = $nuevo_stock_actual - $nuevo_stock_reservado;

            // Actualizar stock del insumo
            $update_stock = $database->update("TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN",
                [
                    "STOCK_ACTUAL" => $nuevo_stock_actual,
                    "STOCK_DISPONIBLE" => $nuevo_stock_disponible,
                    "STOCK_RESERVADO" => $nuevo_stock_reservado,
                    "USUARIO_ACTUALIZACION" => $USUARIO,
                    "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')
                ],
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_ALMACEN" => $orden_info["ID_ALMACEN"],
                    "ID_PRODUCTO" => $id_insumo,
                    "ARCHIVADO" => 0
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

            // Generar folio de movimiento
            $folio_movimiento = "CONS-" . date('Ymd') . "-" . str_pad($database->count("TBL_DHONOR_INVENTARIO_MOVIMIENTOS", ["ID_INSTANCIA" => $INSTANCIA]) + 1, 4, "0", STR_PAD_LEFT);

            // Registrar movimiento de inventario
            $movimiento = $database->insert("TBL_DHONOR_INVENTARIO_MOVIMIENTOS",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "FOLIO_MOVIMIENTO" => $folio_movimiento,
                    "ID_ALMACEN" => $orden_info["ID_ALMACEN"],
                    "ID_PRODUCTO" => $id_insumo,
                    "TIPO_MOVIMIENTO" => "SALIDA",
                    "MOTIVO_MOVIMIENTO" => "CONSUMO_FABRICACION",
                    "STOCK_ANTERIOR" => $stock_actual["STOCK_ACTUAL"],
                    "RESERVA_ANTERIOR" => $stock_actual["STOCK_RESERVADO"],
                    "CANTIDAD" => $cantidad_consumir,
                    "CANTIDAD_RESERVA" => $cantidad_consumir,
                    "STOCK_POSTERIOR" => $nuevo_stock_actual,
                    "RESERVA_POSTERIOR" => $nuevo_stock_reservado,
                    "DISPONIBLE_POSTERIOR" => $nuevo_stock_disponible,
                    "COSTO_UNITARIO" => 0,
                    "COSTO_TOTAL" => 0,
                    "OBSERVACIONES" => "Consumo por fabricación de orden: " . $fabricar_orden["ID_ORDEN_VENTA"],
                    "USUARIO_MOVIMIENTO" => $USUARIO,
                    "FECHA_HORA_MOVIMIENTO" => date('Y-m-d H:i:s'),
                    "USUARIO_CREACION" => $USUARIO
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
        }

        // 3. Actualizar estado de reservas a CONSUMIDO
        $update_reservas = $database->update("TBL_DHONOR_INVENTARIO_RESERVAS_ORDEN",
            [
                "ESTADO_RESERVA" => "CONSUMIDO",
                "USUARIO_ACTUALIZACION" => $USUARIO,
                "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')
            ],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_ORDEN_VENTA" => $fabricar_orden["ID_ORDEN_VENTA"],
                "ESTADO_RESERVA" => "RESERVADO",
                "ARCHIVADO" => 0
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

        $other_returns["count"] = $data_update->rowCount();
        $other_returns["reservas_consumidas"] = $update_reservas->rowCount();
        $other_returns["updated"] = $fabricar_orden;

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Orden marcada como fabricada!",
                        "message" => "Se ha marcado la orden como fabricada y se han consumido los insumos",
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
                                    "RUTA_SERVICIO" => "POST::/marcar_fabricada/",
                                    "UBICACION_ARCHIVO" => "dhonor_ventas.php",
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
                            "title" =>  "No se pudo marcar como fabricada",
                            "message" => "No se pudo marcar como fabricada <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudo marcar como fabricada",
                            "message" => "No se pudo marcar como fabricada. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_ventas_ordenes_venta_marcar_fabricada");

// =============== MARCAR COMO ENTREGADA (FABRICADA → ENTREGADO) ================== //
$router->map('POST', "$entidad/ordenes_venta/marcar_entregada/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_orden = file_get_contents("php://input");
    $entregar_orden = json_decode($json_orden, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$entregar_orden, &$other_returns)
    {
        if(!isset($entregar_orden["ID_ORDEN_VENTA"]))
        {
            $codigo_error = "ERR-000000000 | Falta campo ID_ORDEN_VENTA";
            $mensaje_error = "El endpoint requiere el campo ID_ORDEN_VENTA para marcar como entregada";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $existe_orden = $database->has("TBL_DHONOR_VENTAS_ORDENES",
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "ID_ORDEN_VENTA" => $entregar_orden["ID_ORDEN_VENTA"]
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

        if(!$existe_orden)
        {
            $codigo_error = "ERR-000000000 | Orden no encontrada";
            $mensaje_error = "No existe una orden con este ID o no está vinculada con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $orden_actual = $database->get("TBL_DHONOR_VENTAS_ORDENES",
            ["ID_ESTADO_ORDEN"],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "ID_ORDEN_VENTA" => $entregar_orden["ID_ORDEN_VENTA"]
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

        $estado_fabricada = $database->get("TBL_DHONOR_CATALOGOS_ESTADOS",
            ["ID_ESTADO"],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "NOMBRE_ESTADO" => "FABRICADA",
                "TIPO_PROCESO" => "ORDEN_VENTA",
                "ARCHIVADO" => 0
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

        if($orden_actual["ID_ESTADO_ORDEN"] != $estado_fabricada["ID_ESTADO"])
        {
            $codigo_error = "ERR-000000000 | Estado inválido";
            $mensaje_error = "La orden debe estar en estado FABRICADA para poder marcarla como entregada";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $estado_entregado = $database->get("TBL_DHONOR_CATALOGOS_ESTADOS",
            ["ID_ESTADO"],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "NOMBRE_ESTADO" => "ENTREGADO",
                "TIPO_PROCESO" => "ORDEN_VENTA",
                "ARCHIVADO" => 0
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

        $data_update = $database->update("TBL_DHONOR_VENTAS_ORDENES",
            [
                "ID_ESTADO_ORDEN" => $estado_entregado["ID_ESTADO"],
                "FECHA_ENTREGA" => date('Y-m-d H:i:s'),
                "USUARIO_ENTREGA" => $USUARIO,
                "USUARIO_ACTUALIZACION" => $USUARIO,
                "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')
            ],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_ORDEN_VENTA" => $entregar_orden["ID_ORDEN_VENTA"]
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

        $detalles_orden = $database->select("TBL_DHONOR_VENTAS_DETALLE_ORDENES",
            ["ID_DETALLE_ORDEN", "CANTIDAD", "ID_PRODUCTO"],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_ORDEN_VENTA" => $entregar_orden["ID_ORDEN_VENTA"],
                "ARCHIVADO" => 0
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

        foreach($detalles_orden as $detalle)
        {
            $update_detalle = $database->update("TBL_DHONOR_VENTAS_DETALLE_ORDENES",
                [
                    "CANTIDAD_ENTREGADA" => $detalle["CANTIDAD"],
                    "FECHA_ENTREGA" => date('Y-m-d H:i:s'),
                    "USUARIO_ENTREGA" => $USUARIO,
                    "USUARIO_ACTUALIZACION" => $USUARIO,
                    "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')
                ],
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_DETALLE_ORDEN" => $detalle["ID_DETALLE_ORDEN"]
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

            $stock_actual = $database->get("TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN",
                ["STOCK_ACTUAL"],
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_PRODUCTO" => $detalle["ID_PRODUCTO"],
                    "ARCHIVADO" => 0
                ]
            );

            $nuevo_stock_actual = $stock_actual["STOCK_ACTUAL"] - $detalle["CANTIDAD"];

            $update_stock = $database->update("TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN",
                [
                    "STOCK_ACTUAL" => $nuevo_stock_actual,
                    "USUARIO_ACTUALIZACION" => $USUARIO,
                    "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')
                ],
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_PRODUCTO" => $detalle["ID_PRODUCTO"],
                    "ARCHIVADO" => 0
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

            $database->insert("TBL_DHONOR_INVENTARIO_MOVIMIENTOS",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_PRODUCTO" => $detalle["ID_PRODUCTO"],
                    "TIPO_MOVIMIENTO" => "SALIDA",
                    "CANTIDAD" => $detalle["CANTIDAD"],
                    "STOCK_ANTERIOR" => $stock_actual["STOCK_ACTUAL"],
                    "STOCK_POSTERIOR" => $nuevo_stock_actual,
                    "MOTIVO" => "ENTREGA_ORDEN_VENTA",
                    "ID_ORDEN_VENTA" => $entregar_orden["ID_ORDEN_VENTA"],
                    "FECHA_HORA_MOVIMIENTO" => date('Y-m-d H:i:s'),
                    "USUARIO_CREACION" => $USUARIO,
                    "FECHA_CREACION" => date('Y-m-d H:i:s'),
                    "ARCHIVADO" => 0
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
        }

        $other_returns["count"] = $data_update->rowCount();
        $other_returns["updated"] = $entregar_orden;

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Orden marcada como entregada!",
                        "message" => "Se ha marcado la orden como entregada y se ha registrado la salida de inventario",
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
                                    "RUTA_SERVICIO" => "POST::/marcar_entregada/",
                                    "UBICACION_ARCHIVO" => "dhonor_ventas.php",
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
                            "title" =>  "No se pudo marcar como entregada",
                            "message" => "No se pudo marcar como entregada <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudo marcar como entregada",
                            "message" => "No se pudo marcar como entregada. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_ventas_ordenes_venta_marcar_entregada");

// =============== CANCELAR ORDEN (CUALQUIER → CANCELADO) ================== //
$router->map('POST', "$entidad/ordenes_venta/cancelar_orden/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_orden = file_get_contents("php://input");
    $cancelar_orden = json_decode($json_orden, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$cancelar_orden, &$other_returns)
    {
        if(!isset($cancelar_orden["ID_ORDEN_VENTA"]))
        {
            $codigo_error = "ERR-000000000 | Falta campo ID_ORDEN_VENTA";
            $mensaje_error = "El endpoint requiere el campo ID_ORDEN_VENTA para cancelar la orden";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $existe_orden = $database->has("TBL_DHONOR_VENTAS_ORDENES",
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "ID_ORDEN_VENTA" => $cancelar_orden["ID_ORDEN_VENTA"]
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

        if(!$existe_orden)
        {
            $codigo_error = "ERR-000000000 | Orden no encontrada";
            $mensaje_error = "No existe una orden con este ID o no está vinculada con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $orden_actual = $database->get("TBL_DHONOR_VENTAS_ORDENES",
            ["ID_ESTADO_ORDEN"],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "ID_ORDEN_VENTA" => $cancelar_orden["ID_ORDEN_VENTA"]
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

        $estado_entregado = $database->get("TBL_DHONOR_CATALOGOS_ESTADOS",
            ["ID_ESTADO"],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "NOMBRE_ESTADO" => "ENTREGADO",
                "TIPO_PROCESO" => "ORDEN_VENTA",
                "ARCHIVADO" => 0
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

        if($orden_actual["ID_ESTADO_ORDEN"] == $estado_entregado["ID_ESTADO"])
        {
            $codigo_error = "ERR-000000000 | Estado inválido";
            $mensaje_error = "No se puede cancelar una orden que ya fue entregada";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $estado_cancelado = $database->get("TBL_DHONOR_CATALOGOS_ESTADOS",
            ["ID_ESTADO"],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "NOMBRE_ESTADO" => "CANCELADO",
                "TIPO_PROCESO" => "ORDEN_VENTA",
                "ARCHIVADO" => 0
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

        $data_update = $database->update("TBL_DHONOR_VENTAS_ORDENES",
            [
                "ID_ESTADO_ORDEN" => $estado_cancelado["ID_ESTADO"],
                "MOTIVO_CANCELACION" => isset($cancelar_orden["MOTIVO_CANCELACION"]) ? $cancelar_orden["MOTIVO_CANCELACION"] : "Cancelada por el usuario",
                "USUARIO_ACTUALIZACION" => $USUARIO,
                "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')
            ],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_ORDEN_VENTA" => $cancelar_orden["ID_ORDEN_VENTA"]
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

        $reservas_orden = $database->select("TBL_DHONOR_INVENTARIO_RESERVAS_ORDEN",
            ["ID_RESERVA", "ID_INSUMO", "CANTIDAD_RESERVADA"],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_ORDEN_VENTA" => $cancelar_orden["ID_ORDEN_VENTA"],
                "ESTADO_RESERVA" => "RESERVADO",
                "ARCHIVADO" => 0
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

        foreach($reservas_orden as $reserva)
        {
            $update_reserva = $database->update("TBL_DHONOR_INVENTARIO_RESERVAS_ORDEN",
                [
                    "ESTADO_RESERVA" => "LIBERADO",
                    "USUARIO_ACTUALIZACION" => $USUARIO,
                    "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')
                ],
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_RESERVA" => $reserva["ID_RESERVA"]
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

            $stock_actual = $database->get("TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN",
                ["STOCK_ACTUAL", "STOCK_RESERVADO", "STOCK_DISPONIBLE"],
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_PRODUCTO" => $reserva["ID_INSUMO"],
                    "ARCHIVADO" => 0
                ]
            );

            $nuevo_stock_disponible = $stock_actual["STOCK_DISPONIBLE"] + $reserva["CANTIDAD_RESERVADA"];
            $nuevo_stock_reservado = $stock_actual["STOCK_RESERVADO"] - $reserva["CANTIDAD_RESERVADA"];

            $update_stock = $database->update("TBL_DHONOR_INVENTARIO_PRODUCTO_ALMACEN",
                [
                    "STOCK_DISPONIBLE" => $nuevo_stock_disponible,
                    "STOCK_RESERVADO" => $nuevo_stock_reservado,
                    "USUARIO_ACTUALIZACION" => $USUARIO,
                    "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')
                ],
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_PRODUCTO" => $reserva["ID_INSUMO"],
                    "ARCHIVADO" => 0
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
        }

        $other_returns["count"] = $data_update->rowCount();
        $other_returns["updated"] = $cancelar_orden;

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Orden cancelada correctamente!",
                        "message" => "Se ha cancelado la orden y se han liberado los insumos reservados",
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
                                    "RUTA_SERVICIO" => "POST::/cancelar_orden/",
                                    "UBICACION_ARCHIVO" => "dhonor_ventas.php",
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
                            "title" =>  "No se pudo cancelar la orden",
                            "message" => "No se pudo cancelar la orden <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudo cancelar la orden",
                            "message" => "No se pudo cancelar la orden. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_ventas_ordenes_venta_cancelar_orden");

/*
 * endpoint: GET /private/dhonor/ventas/ordenes_venta/detalle_entregas/
 * Obtiene los detalles de una orden para gestión de entregas
 * params: id_orden_venta
 * output: objeto JSON con detalles de la orden y productos
*/

$router->map('GET', "$entidad/ordenes_venta/detalle_entregas/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id_orden_venta = $_REQUEST["id_orden_venta"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id_orden_venta, &$other_returns)
    {
        // Obtener información de la orden
        $orden_info = $database->get("TBL_DHONOR_VENTAS_ORDENES",
            ["ID_ORDEN_VENTA", "FOLIO_ORDEN", "ID_CLIENTE", "ID_ALMACEN", "ID_ESTADO_ORDEN", "FECHA_ORDEN"],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_ORDEN_VENTA" => $id_orden_venta,
                "ARCHIVADO" => 0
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

        if(!$orden_info)
        {
            $codigo_error = "ERR-000000000 | Orden no encontrada";
            $mensaje_error = "No se encontró la orden especificada";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // Obtener detalles de la orden con información de entregas
        $detalles_orden = $database->select("TBL_DHONOR_VENTAS_DETALLE_ORDENES",
            [
                "[>]TBL_DHONOR_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID_PRODUCTO"]
            ],
            [
                "TBL_DHONOR_VENTAS_DETALLE_ORDENES.ID_DETALLE_ORDEN",
                "TBL_DHONOR_VENTAS_DETALLE_ORDENES.ID_PRODUCTO",
                "TBL_DHONOR_VENTAS_DETALLE_ORDENES.FOLIO_PERSONA",
                "TBL_DHONOR_VENTAS_DETALLE_ORDENES.CANTIDAD",
                "TBL_DHONOR_VENTAS_DETALLE_ORDENES.CANTIDAD_FABRICADA",
                "TBL_DHONOR_VENTAS_DETALLE_ORDENES.CANTIDAD_ENTREGADA",
                "TBL_DHONOR_INVENTARIO_PRODUCTOS.NOMBRE(PRODUCTO_NOMBRE)",
                "TBL_DHONOR_VENTAS_DETALLE_ORDENES.NOMBRE_COMPLETO",
                "TBL_DHONOR_VENTAS_DETALLE_ORDENES.TELEFONO_PERSONA",
                "TBL_DHONOR_INVENTARIO_PRODUCTOS.SKU"
            ],
            [
                "TBL_DHONOR_VENTAS_DETALLE_ORDENES.ID_INSTANCIA" => $INSTANCIA,
                "TBL_DHONOR_VENTAS_DETALLE_ORDENES.ID_ORDEN_VENTA" => $id_orden_venta,
                "TBL_DHONOR_VENTAS_DETALLE_ORDENES.ARCHIVADO" => 0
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

        $other_returns["orden_info"] = $orden_info;
        $other_returns["detalles_orden"] = $detalles_orden;

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
            "response" => "success",
            "title" => "¡Detalles obtenidos correctamente!",
            "message" => "Se han obtenido los detalles de la orden",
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
                    "RUTA_SERVICIO" => "GET::/detalle_entregas/",
                    "UBICACION_ARCHIVO" => "dhonor_ventas.php",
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
                "title" => "No se pudo obtener la información",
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
}, $entidad."_ordenes_venta_detalle_entregas");

/*
 * endpoint: POST /private/dhonor/ventas/ordenes_venta/registrar_entrega/
 * Registra una entrega parcial de productos
 * input: objeto JSON con id_orden_venta y array de entregas
 * output: objeto JSON con el resultado de la operación
*/

$router->map('POST', "$entidad/ordenes_venta/registrar_entrega/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_entrega = file_get_contents("php://input");
    $entrega_data = json_decode($json_entrega, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $entrega_data, &$other_returns)
    {
        if(!isset($entrega_data["id_orden_venta"]) || !isset($entrega_data["entregas"]))
        {
            $codigo_error = "ERR-000000000 | Datos incompletos";
            $mensaje_error = "Se requiere id_orden_venta y array de entregas";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $id_orden_venta = $entrega_data["id_orden_venta"];
        $entregas = $entrega_data["entregas"];

        // Verificar que la orden existe y está en estado FABRICADA
        $orden_info = $database->get("TBL_DHONOR_VENTAS_ORDENES",
            [
                "[>]TBL_DHONOR_CATALOGOS_ESTADOS" => ["ID_ESTADO_ORDEN" => "ID_ESTADO"]
            ],
            ["ID_ORDEN_VENTA", "ID_ALMACEN", "ID_ESTADO_ORDEN", "TBL_DHONOR_CATALOGOS_ESTADOS.NOMBRE_ESTADO(ESTADO_ORDEN)"],
            [
                "TBL_DHONOR_VENTAS_ORDENES.ID_INSTANCIA" => $INSTANCIA,
                "TBL_DHONOR_VENTAS_ORDENES.ID_ORDEN_VENTA" => $id_orden_venta,
                "TBL_DHONOR_VENTAS_ORDENES.ARCHIVADO" => 0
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

        if(!$orden_info)
        {
            $codigo_error = "ERR-000000000 | Orden no encontrada";
            $mensaje_error = "No se encontró la orden especificada";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if($orden_info["ESTADO_ORDEN"] != "FABRICADA")
        {
            $codigo_error = "ERR-000000000 | Estado incorrecto";
            $mensaje_error = "La orden debe estar en estado FABRICADA para poder entregar";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $total_entregado = 0;
        $total_fabricado = 0;

        // Procesar cada entrega
        foreach($entregas as $entrega)
        {
            if(!isset($entrega["id_detalle_orden"]) || !isset($entrega["cantidad_entregar"]))
            {
                $codigo_error = "ERR-000000000 | Datos de entrega incompletos";
                $mensaje_error = "Cada entrega debe tener id_detalle_orden y cantidad_entregar";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }

            $id_detalle_orden = $entrega["id_detalle_orden"];
            $cantidad_entregar = floatval($entrega["cantidad_entregar"]);

            if($cantidad_entregar <= 0)
            {
                continue; // Saltar entregas con cantidad 0
            }

            // Obtener información del detalle
            $detalle_info = $database->get("TBL_DHONOR_VENTAS_DETALLE_ORDENES",
                ["CANTIDAD", "CANTIDAD_FABRICADA", "CANTIDAD_ENTREGADA"],
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_DETALLE_ORDEN" => $id_detalle_orden,
                    "ARCHIVADO" => 0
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

            if(!$detalle_info)
            {
                $codigo_error = "ERR-000000000 | Detalle no encontrado";
                $mensaje_error = "No se encontró el detalle de orden especificado";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }

            // Validar que no se entregue más de lo fabricado
            $cantidad_fabricada = floatval($detalle_info["CANTIDAD_FABRICADA"]);
            $cantidad_ya_entregada = floatval($detalle_info["CANTIDAD_ENTREGADA"]);
            $cantidad_pendiente = $cantidad_fabricada - $cantidad_ya_entregada;

            if($cantidad_entregar > $cantidad_pendiente)
            {
                $codigo_error = "ERR-000000000 | Cantidad excede lo disponible";
                $mensaje_error = "No se puede entregar más de lo fabricado. Disponible: " . $cantidad_pendiente . ", Solicitado: " . $cantidad_entregar;
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }

            // Actualizar cantidad entregada
            $nueva_cantidad_entregada = $cantidad_ya_entregada + $cantidad_entregar;
            
            $update_detalle = $database->update("TBL_DHONOR_VENTAS_DETALLE_ORDENES",
                [
                    "CANTIDAD_ENTREGADA" => $nueva_cantidad_entregada,
                    "FECHA_ENTREGA" => date('Y-m-d H:i:s'),
                    "USUARIO_ENTREGA" => $USUARIO,
                    "USUARIO_ACTUALIZACION" => $USUARIO,
                    "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')
                ],
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_DETALLE_ORDEN" => $id_detalle_orden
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

            $total_entregado += $cantidad_entregar;
            $total_fabricado += $cantidad_fabricada;
        }

        // Verificar si toda la orden fue entregada
        $detalles_completos = $database->select("TBL_DHONOR_VENTAS_DETALLE_ORDENES",
            ["CANTIDAD_FABRICADA", "CANTIDAD_ENTREGADA"],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_ORDEN_VENTA" => $id_orden_venta,
                "ARCHIVADO" => 0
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

        $orden_completa = true;
        foreach($detalles_completos as $detalle)
        {
            if(floatval($detalle["CANTIDAD_FABRICADA"]) != floatval($detalle["CANTIDAD_ENTREGADA"]))
            {
                $orden_completa = false;
                break;
            }
        }

        // Si toda la orden fue entregada, cambiar estado a ENTREGADO
        if($orden_completa)
        {
            $estado_entregado = $database->get("TBL_DHONOR_CATALOGOS_ESTADOS",
                ["ID_ESTADO"],
                [
                    "NOMBRE_ESTADO" => "ENTREGADO",
                    "TIPO_PROCESO" => "ORDEN_VENTA",
                    "ARCHIVADO" => 0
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

            if($estado_entregado)
            {
                $update_orden = $database->update("TBL_DHONOR_VENTAS_ORDENES",
                    [
                        "ID_ESTADO_ORDEN" => $estado_entregado["ID_ESTADO"],
                        "FECHA_ENTREGA" => date('Y-m-d H:i:s'),
                        "USUARIO_ENTREGA" => $USUARIO,
                        "USUARIO_ACTUALIZACION" => $USUARIO,
                        "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')
                    ],
                    [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_ORDEN_VENTA" => $id_orden_venta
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
            }
        }

        $other_returns["total_entregado"] = $total_entregado;
        $other_returns["orden_completa"] = $orden_completa;
        $other_returns["entregas_procesadas"] = count($entregas);

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
            "response" => "success",
            "title" => "¡Entrega registrada correctamente!",
            "message" => "Se ha registrado la entrega de " . $other_returns["total_entregado"] . " productos",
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
                    "RUTA_SERVICIO" => "POST::/registrar_entrega/",
                    "UBICACION_ARCHIVO" => "dhonor_ventas.php",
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
                "title" => "No se pudo registrar la entrega",
                "message" => "No se pudo registrar la entrega <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
            ];
        }
        else
        {
            $response = [
                "response" => "error",
                "title" => "No se pudo registrar la entrega",
                "message" => "No se pudo registrar la entrega. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_ordenes_venta_registrar_entrega");

// =============== FUNCIONES PARA CONVERSIONES DE UNIDADES ================== //
/**
 * Convierte una cantidad a metros según la unidad de medida
 * @param float $cantidad - La cantidad a convertir
 * @param string $abreviatura - La abreviatura de la unidad (M, CM, IN)
 * @return float - La cantidad convertida a metros
 */
function convertir_a_metros($cantidad, $abreviatura) 
{
    if (!$cantidad || $cantidad == 0) return 0;
    
    $cantidad_numerica = floatval($cantidad);
    
    switch(strtoupper(trim($abreviatura))) 
    {
        case 'CM':
            return $cantidad_numerica / 100; // Centímetros a metros
        case 'IN':
            return $cantidad_numerica * 0.0254; // Pulgadas a metros
        case 'M':
        default:
            return $cantidad_numerica; // Ya está en metros o unidad desconocida
    }
}

/**
 * Determina si una unidad es de longitud
 * @param string $abreviatura - La abreviatura de la unidad
 * @return bool - True si es unidad de longitud
 */
function es_unidad_longitud($abreviatura) 
{
    return in_array(strtoupper(trim($abreviatura)), ['M', 'CM', 'IN']);
}

/**
 * Formatea una cantidad para mostrar SIN conversión automática
 * NOTA: Se comentó la lógica de conversión automática para mantener una vista limpia,
 * pero se conserva el código por si se requiere en el futuro
 * @param float $cantidad - La cantidad original
 * @param string $abreviatura - La abreviatura de la unidad
 * @return string - La cantidad formateada para mostrar
 */
function formatear_cantidad_display($cantidad, $abreviatura) 
{
    if (!$cantidad || $cantidad == 0) return '0.00 ' . $abreviatura;
    
    $cantidad_numerica = floatval($cantidad);
    $abrev_upper = strtoupper(trim($abreviatura));
    
    // CÓDIGO COMENTADO: Conversión automática
    /*
    // Para unidades de longitud, mostrar conversión si no es metros
    if(es_unidad_longitud($abreviatura)) 
    {
        $metros = convertir_a_metros($cantidad_numerica, $abreviatura);
        
        if($abrev_upper === 'M') 
        {
            return number_format($cantidad_numerica, 2) . ' ' . $abreviatura;
        } 
        else 
        {
            return number_format($cantidad_numerica, 2) . ' ' . $abreviatura . ' (' . number_format($metros, 3) . ' M)';
        }
    }
    */
    
    // Mostrar solo la cantidad original (sin conversión automática)
    return number_format($cantidad_numerica, 2) . ' ' . $abreviatura;
}

/**
 * Procesa un array de reservas agregando campos calculados para conversiones
 * @param array $reservas - Array de reservas desde la base de datos
 * @return array - Array de reservas con campos calculados agregados
 */
function procesar_reservas_con_conversiones($reservas) 
{
    $reservas_procesadas = [];
    
    foreach($reservas as $reserva) 
    {
        // Copiar toda la reserva original
        $reserva_procesada = $reserva;
        
        // Obtener valores base
        $cantidad_reservada = floatval($reserva['CANTIDAD_RESERVADA'] ?? 0);
        $cantidad_faltante = floatval($reserva['CANTIDAD_FALTANTE'] ?? 0);
        $abreviatura = $reserva['ABREVIATURA_UNIDAD_MEDIDA'] ?? '';
        
        // Agregar campos calculados
        $reserva_procesada['CANTIDAD_EN_METROS'] = convertir_a_metros($cantidad_reservada, $abreviatura);
        $reserva_procesada['CANTIDAD_FALTANTE_EN_METROS'] = convertir_a_metros($cantidad_faltante, $abreviatura);
        
        $reserva_procesada['CANTIDAD_DISPLAY'] = formatear_cantidad_display($cantidad_reservada, $abreviatura);
        $reserva_procesada['CANTIDAD_FALTANTE_DISPLAY'] = formatear_cantidad_display($cantidad_faltante, $abreviatura);
        
        $reserva_procesada['ES_UNIDAD_LONGITUD'] = es_unidad_longitud($abreviatura);
        
        $reservas_procesadas[] = $reserva_procesada;
    }
    
    return $reservas_procesadas;
}

/*
 * endpoint: GET /private/dhonor/ventas/reportes/generar_reporte_ventas/
 * Genera un reporte de ventas
 * input: objeto JSON con fecha_inicio y fecha_fin
 * output: objeto JSON con el resultado de la operación
*/

$router ->map('GET', "$entidad/reportes/generar_reporte_ventas/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $fecha_inicio = $_REQUEST["fecha_inicio"]??'';
    $fecha_fin = $_REQUEST["fecha_fin"] ?? '';

    function validateDate($date, $format = 'Y-m-d')
    {
        $d = DateTime::createFromFormat($format, $date);
        return $d && $d->format($format) === $date;
    }


    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $fecha_inicio, $fecha_fin, &$other_returns)
    {
        if(!$fecha_inicio && !$fecha_fin)
        {
            $codigo_error = "ERR-000000000 | Falta fecha_inicio o fecha_fin";
            $mensaje_error = "Se requieren los parámetros fecha_inicio o fecha_fin para generar el reporte";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if($fecha_inicio && !validateDate($fecha_inicio, 'Y-m-d'))
        {
            $codigo_error = "ERR-000000000 | Formato de fecha_inicio inválido";
            $mensaje_error = "El formato de fecha_inicio debe ser YYYY-MM-DD";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if($fecha_fin && !validateDate($fecha_fin, 'Y-m-d'))
        {
            $codigo_error = "ERR-000000000 | Formato de fecha_fin inválido";
            $mensaje_error = "El formato de fecha_fin debe ser YYYY-MM-DD";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if(!$fecha_inicio)
        {
            $fecha_inicio = '2000-01-01';
        }

        if(!$fecha_fin)
        {
            $fecha_fin = date('Y-m-d');
        }

        // if($fecha_inicio > $fecha_fin)
        // {
        //     $codigo_error = "ERR-000000000 | Rango de fechas inválido";
        //     $mensaje_error = "La fecha de inicio no puede ser mayor a la fecha final";
        //     $tipo_error = "VALIDACIÓN DE PARÁMETROS";
        //     return false;
        // }

        $ventas_reporte = $database->select("TBL_DHONOR_VENTAS_ORDENES",
            [
                "[>]TBL_DHONOR_VENTAS_CLIENTES" => ["ID_CLIENTE" => "ID_CLIENTE"],
                "[>]TBL_DHONOR_CATALOGOS_ESTADOS" => ["ID_ESTADO_ORDEN" => "ID_ESTADO"],
                "[>]TBL_DHONOR_INVENTARIO_ALMACENES" => ["ID_ALMACEN" => "ID_ALMACEN"]
            ],
            [
                "TBL_DHONOR_VENTAS_ORDENES.ID_ORDEN_VENTA",
                "TBL_DHONOR_INVENTARIO_ALMACENES.NOMBRE (ALMACEN)",
                "TBL_DHONOR_VENTAS_ORDENES.FOLIO_ORDEN",
                "TBL_DHONOR_VENTAS_CLIENTES.NOMBRE_CLIENTE(NOMBRE_CLIENTE)",
                "TBL_DHONOR_VENTAS_ORDENES.FECHA_ORDEN",
                "TBL_DHONOR_VENTAS_ORDENES.FECHA_EVENTO",
                "TBL_DHONOR_VENTAS_ORDENES.FECHA_PROMESA",
                "TBL_DHONOR_VENTAS_ORDENES.FECHA_BRINDIS",
                "TBL_DHONOR_CATALOGOS_ESTADOS.NOMBRE_ESTADO(ESTADO_ORDEN)"
            ],
            [
                "TBL_DHONOR_VENTAS_ORDENES.ID_INSTANCIA" => $INSTANCIA,
                "TBL_DHONOR_VENTAS_ORDENES.FECHA_ORDEN[<>]" => [$fecha_inicio, $fecha_fin],
                "TBL_DHONOR_VENTAS_ORDENES.ARCHIVADO" => 0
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

        if($ventas_reporte && count($ventas_reporte) > 0)
        {
            foreach($ventas_reporte as &$venta)
            {
                $total_orden = $database->sum("TBL_DHONOR_VENTAS_DETALLE_ORDENES", "SUBTOTAL",
                    [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_ORDEN_VENTA" => $venta["ID_ORDEN_VENTA"],
                        "ARCHIVADO" => 0
                    ]
                );

                $venta["TOTAL_ORDEN"] = $total_orden ? floatval($total_orden) : 0;
            }
            unset($venta);
        }

        $other_returns = $ventas_reporte;

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
            "response" => "success",
            "title" => "¡Reportes obtenidos correctamente!",
            "message" => "Se han obtenido reportes de las ventas",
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
                    "RUTA_SERVICIO" => "GET::/reportes/generar_reporte_ventas/",
                    "UBICACION_ARCHIVO" => "dhonor_ventas.php",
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
                "title" => "No se pudo obtener la información",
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
}, $entidad."_ventas_generar_reporte_ventas");

// =============== GET ALL RESERVAS ORDEN ================== //
$router->map('GET', "$entidad/reservas_orden/", function()
{
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$reservas_orden)
    {
        $reservas_orden = $database->select("TBL_DHONOR_INVENTARIO_RESERVAS_ORDEN",
            [
                "[>]TBL_DHONOR_INVENTARIO_PRODUCTOS" => ["ID_INSUMO" => "ID_PRODUCTO"],
                "[>]TBL_DHONOR_VENTAS_ORDENES" => ["ID_ORDEN_VENTA" => "ID_ORDEN_VENTA"],
                "[>]TBL_DHONOR_VENTAS_DETALLE_ORDENES" => ["TBL_DHONOR_INVENTARIO_RESERVAS_ORDEN.ID_DETALLE_ORDEN" => "ID_DETALLE_ORDEN"],
                "[>]TBL_DHONOR_COMPRAS_PROVEEDORES" => ["TBL_DHONOR_INVENTARIO_PRODUCTOS.ID_PROVEEDOR" => "ID_PROVEEDOR"],
                "[>]TBL_DHONOR_INVENTARIO_PRODUCTO_INSUMOS" =>
                                                                [
                                                                    "TBL_DHONOR_INVENTARIO_RESERVAS_ORDEN.ID_INSUMO" => "ID_INSUMO",
                                                                    "TBL_DHONOR_VENTAS_DETALLE_ORDENES.ID_PRODUCTO" => "ID_PRODUCTO_PRINCIPAL"
                                                                ],
                "[>]TBL_DHONOR_CATALOGOS_UNIDADES_MEDIDA" => ["TBL_DHONOR_INVENTARIO_PRODUCTO_INSUMOS.ID_UNIDAD_MEDIDA" => "ID_UNIDAD_MEDIDA"]
            ],
            [
                "TBL_DHONOR_INVENTARIO_RESERVAS_ORDEN.ID_RESERVA",
                "TBL_DHONOR_INVENTARIO_RESERVAS_ORDEN.ID_INSTANCIA",
                "TBL_DHONOR_INVENTARIO_RESERVAS_ORDEN.ID_ORDEN_VENTA",
                "TBL_DHONOR_INVENTARIO_RESERVAS_ORDEN.ID_DETALLE_ORDEN",
                "TBL_DHONOR_INVENTARIO_RESERVAS_ORDEN.ID_INSUMO",
                "TBL_DHONOR_INVENTARIO_RESERVAS_ORDEN.CANTIDAD_RESERVADA",
                "TBL_DHONOR_INVENTARIO_RESERVAS_ORDEN.CANTIDAD_FALTANTE",
                "TBL_DHONOR_INVENTARIO_RESERVAS_ORDEN.ESTADO_RESERVA",
                "TBL_DHONOR_INVENTARIO_RESERVAS_ORDEN.FECHA_RESERVA",
                "TBL_DHONOR_INVENTARIO_RESERVAS_ORDEN.OBSERVACIONES",
                "TBL_DHONOR_INVENTARIO_RESERVAS_ORDEN.USUARIO_CREACION",
                "TBL_DHONOR_INVENTARIO_RESERVAS_ORDEN.FECHA_CREACION",
                "TBL_DHONOR_INVENTARIO_RESERVAS_ORDEN.USUARIO_ACTUALIZACION",
                "TBL_DHONOR_INVENTARIO_RESERVAS_ORDEN.FECHA_ACTUALIZACION",
                "TBL_DHONOR_INVENTARIO_RESERVAS_ORDEN.ARCHIVADO",
                "TBL_DHONOR_INVENTARIO_PRODUCTOS.SKU",
                "TBL_DHONOR_INVENTARIO_PRODUCTOS.NOMBRE(NOMBRE_INSUMO)",
                "TBL_DHONOR_VENTAS_ORDENES.FOLIO_ORDEN",
                "TBL_DHONOR_COMPRAS_PROVEEDORES.NOMBRE_COMERCIAL",
                "TBL_DHONOR_CATALOGOS_UNIDADES_MEDIDA.NOMBRE(NOMBRE_UNIDAD_MEDIDA)",
                "TBL_DHONOR_CATALOGOS_UNIDADES_MEDIDA.ABREVIATURA(ABREVIATURA_UNIDAD_MEDIDA)"
            ],
            [
                "TBL_DHONOR_INVENTARIO_RESERVAS_ORDEN.ID_INSTANCIA" => $INSTANCIA,
                "TBL_DHONOR_INVENTARIO_RESERVAS_ORDEN.ESTADO_RESERVA" => "RESERVADO",
                "TBL_DHONOR_INVENTARIO_RESERVAS_ORDEN.ARCHIVADO" => 0,
                "TBL_DHONOR_INVENTARIO_PRODUCTOS.TIPO_PRODUCTO" => "Insumo"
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
        $reservas_procesadas = procesar_reservas_con_conversiones($reservas_orden);
        
        $response = [
                        "response" => "success",
                        "title" => "¡Datos obtenidos correctamente!",
                        "message" => "Se han obtenido las reservas de órdenes correctamente",
                        "data" => $reservas_procesadas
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
                                    "RUTA_SERVICIO" => "GET::/reservas_orden/",
                                    "UBICACION_ARCHIVO" => "dhonor_ventas.php",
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
}, $entidad."_ventas_reservas_orden_get_all");

// =============== GET RESERVAS POR ORDEN ================== //
$router->map('GET', "$entidad/reservas_orden/get_reserva/", function()
{
    global $database, $INSTANCIA, $USUARIO;

    $id_orden = $_REQUEST["id_orden"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id_orden, &$reservas_orden)
    {
        $orden_existe = $database->has("TBL_DHONOR_VENTAS_ORDENES",
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "ID_ORDEN_VENTA" => $id_orden
            ]
        );

        if(!$orden_existe)
        {
            $codigo_error = "ERR-000000000 | Orden no encontrada";
            $mensaje_error = "No existe una orden con este ID o no está vinculada con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $reservas_orden = $database->select("TBL_DHONOR_INVENTARIO_RESERVAS_ORDEN",
            [
                "[>]TBL_DHONOR_INVENTARIO_PRODUCTOS" => ["ID_INSUMO" => "ID_PRODUCTO"],
                "[>]TBL_DHONOR_VENTAS_ORDENES" => ["ID_ORDEN_VENTA" => "ID_ORDEN_VENTA"],
                "[>]TBL_DHONOR_VENTAS_DETALLE_ORDENES" => ["TBL_DHONOR_INVENTARIO_RESERVAS_ORDEN.ID_DETALLE_ORDEN" => "ID_DETALLE_ORDEN"],
                "[>]TBL_DHONOR_COMPRAS_PROVEEDORES" => ["TBL_DHONOR_INVENTARIO_PRODUCTOS.ID_PROVEEDOR" => "ID_PROVEEDOR"],
                "[>]TBL_DHONOR_VENTAS_CLIENTES" => ["TBL_DHONOR_VENTAS_ORDENES.ID_CLIENTE" => "ID_CLIENTE"],
                "[>]TBL_DHONOR_INVENTARIO_ALMACENES" => ["TBL_DHONOR_VENTAS_ORDENES.ID_ALMACEN" => "ID_ALMACEN"],
                "[>]TBL_DHONOR_INVENTARIO_PRODUCTO_INSUMOS" => 
                                                                [
                                                                    "TBL_DHONOR_INVENTARIO_RESERVAS_ORDEN.ID_INSUMO" => "ID_INSUMO",
                                                                    "TBL_DHONOR_VENTAS_DETALLE_ORDENES.ID_PRODUCTO" => "ID_PRODUCTO_PRINCIPAL"
                                                                ],
                "[>]TBL_DHONOR_CATALOGOS_UNIDADES_MEDIDA" => ["TBL_DHONOR_INVENTARIO_PRODUCTO_INSUMOS.ID_UNIDAD_MEDIDA" => "ID_UNIDAD_MEDIDA"]
            ],
            [
                "TBL_DHONOR_INVENTARIO_RESERVAS_ORDEN.ID_RESERVA",
                "TBL_DHONOR_INVENTARIO_RESERVAS_ORDEN.ID_INSTANCIA",
                "TBL_DHONOR_INVENTARIO_RESERVAS_ORDEN.ID_ORDEN_VENTA",
                "TBL_DHONOR_INVENTARIO_RESERVAS_ORDEN.ID_DETALLE_ORDEN",
                "TBL_DHONOR_INVENTARIO_RESERVAS_ORDEN.ID_INSUMO",
                "TBL_DHONOR_INVENTARIO_RESERVAS_ORDEN.CANTIDAD_RESERVADA",
                "TBL_DHONOR_INVENTARIO_RESERVAS_ORDEN.CANTIDAD_FALTANTE",
                "TBL_DHONOR_INVENTARIO_RESERVAS_ORDEN.ESTADO_RESERVA",
                "TBL_DHONOR_INVENTARIO_RESERVAS_ORDEN.FECHA_RESERVA",
                "TBL_DHONOR_INVENTARIO_RESERVAS_ORDEN.OBSERVACIONES",
                "TBL_DHONOR_INVENTARIO_RESERVAS_ORDEN.USUARIO_CREACION",
                "TBL_DHONOR_INVENTARIO_RESERVAS_ORDEN.FECHA_CREACION",
                "TBL_DHONOR_INVENTARIO_RESERVAS_ORDEN.USUARIO_ACTUALIZACION",
                "TBL_DHONOR_INVENTARIO_RESERVAS_ORDEN.FECHA_ACTUALIZACION",
                "TBL_DHONOR_INVENTARIO_RESERVAS_ORDEN.ARCHIVADO",
                "TBL_DHONOR_INVENTARIO_PRODUCTOS.SKU",
                "TBL_DHONOR_INVENTARIO_PRODUCTOS.NOMBRE(NOMBRE_INSUMO)",
                "TBL_DHONOR_VENTAS_ORDENES.FOLIO_ORDEN",
                "TBL_DHONOR_COMPRAS_PROVEEDORES.NOMBRE_COMERCIAL",
                "TBL_DHONOR_COMPRAS_PROVEEDORES.RAZON_SOCIAL",
                "TBL_DHONOR_COMPRAS_PROVEEDORES.RFC",
                "TBL_DHONOR_COMPRAS_PROVEEDORES.TELEFONO",
                "TBL_DHONOR_COMPRAS_PROVEEDORES.EMAIL",
                "TBL_DHONOR_COMPRAS_PROVEEDORES.DIRECCION",
                "TBL_DHONOR_COMPRAS_PROVEEDORES.CONTACTO_PRINCIPAL",
                "TBL_DHONOR_VENTAS_CLIENTES.NOMBRE_CLIENTE",
                "TBL_DHONOR_INVENTARIO_ALMACENES.NOMBRE(NOMBRE_ALMACEN)",
                "TBL_DHONOR_CATALOGOS_UNIDADES_MEDIDA.NOMBRE(NOMBRE_UNIDAD_MEDIDA)",
                "TBL_DHONOR_CATALOGOS_UNIDADES_MEDIDA.ABREVIATURA(ABREVIATURA_UNIDAD_MEDIDA)"
            ],
            [
                "TBL_DHONOR_INVENTARIO_RESERVAS_ORDEN.ID_INSTANCIA" => $INSTANCIA,
                "TBL_DHONOR_INVENTARIO_RESERVAS_ORDEN.ESTADO_RESERVA" => "RESERVADO",
                "TBL_DHONOR_INVENTARIO_RESERVAS_ORDEN.ARCHIVADO" => 0,
                "TBL_DHONOR_INVENTARIO_RESERVAS_ORDEN.ID_ORDEN_VENTA" => $id_orden,
                "TBL_DHONOR_INVENTARIO_PRODUCTOS.TIPO_PRODUCTO" => "Insumo"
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
        // Procesar reservas con conversiones de unidades
        $reservas_procesadas = procesar_reservas_con_conversiones($reservas_orden);
        
        $response = [
                        "response" => "success",
                        "title" => "¡Datos obtenidos correctamente!",
                        "message" => "Se han obtenido las reservas de la orden correctamente",
                        "data" => $reservas_procesadas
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
                                    "RUTA_SERVICIO" => "GET::/reservas_orden/get_reserva/",
                                    "UBICACION_ARCHIVO" => "dhonor_ventas.php",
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
}, $entidad."_ventas_reservas_orden_get_reserva");
