<?php
// =============== RUTA DE SERVICIOS ================

$entidad = "private/kubotix/soporte";
// AQUÍ DEBEN DEJARSE LOS ÚLTIMOS CÓDIGOS DE ERROR USADOS. SERÁ UN NÚMERO ÚNICO POR ARCHIVO DE API 
// SOP-000014 -- Para validaciones generales
// BDS-000031 | -- Para problemas en la BD, nos ayudará a detectar el punto exacto donde está el problema

// ******************************************************************************************
// **************************** ERRORES PARA SOPORTE ****************************************
// ******************************************************************************************

// =============== GET OBTENER ERRORES ====================
$router->map('GET', "$entidad/log_errores/errores_sistema/", function () {
    global $database;

    $busqueda = $_REQUEST["busqueda"];
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];
    $operacion = "~"; //like o igual
    if (substr($busqueda, 0, 1) === '"' && substr($busqueda, -1) === '"')
    {
        $operacion = "=";
        $busqueda = substr($busqueda, 1, -1);
    }

    $where = [
                "TBL_KUBOTIX_SOPORTE_LOG_ERRORES.ARCHIVADO" => 0,
                "ORDER" => ["TBL_KUBOTIX_SOPORTE_LOG_ERRORES.FECHA_CREACION" => "DESC"]
    ];

    if ($busqueda != 'null' && $busqueda != '') 
    {
        $where["OR"] =  [
                            "TBL_SUPERADMIN_INSTANCIAS.TITULO[$operacion]" => $busqueda,
                            "TBL_SUPERADMIN_INSTANCIAS.NOMBRE[$operacion]" => $busqueda,
                            "TBL_KUBOTIX_SOPORTE_LOG_ERRORES.ID[$operacion]" => $busqueda,
                            "TBL_KUBOTIX_SOPORTE_LOG_ERRORES.TIPO[$operacion]" => $busqueda,
                            "TBL_KUBOTIX_SOPORTE_LOG_ERRORES.DESCRIPCION[$operacion]" => $busqueda,
                            "TBL_KUBOTIX_SOPORTE_LOG_ERRORES.STATUS[$operacion]" => $busqueda,
                            "TBL_KUBOTIX_SOPORTE_LOG_ERRORES.RUTA_SERVICIO[$operacion]" => $busqueda,
                            "TBL_KUBOTIX_SOPORTE_LOG_ERRORES.UBICACION_ARCHIVO[$operacion]" => $busqueda,
                            "TBL_KUBOTIX_SOPORTE_LOG_ERRORES.FECHA_CREACION[$operacion]" => $busqueda,
                            "TBL_KUBOTIX_SOPORTE_LOG_ERRORES.FECHA_ACTUALIZACION[$operacion]" => $busqueda
                        ];
    }

    if ($pagina != 'null' && $registros_pagina != '') 
    {
        $where["LIMIT"] = [(($pagina - 1) * $registros_pagina), $registros_pagina];
    }

    $respuesta = $database->action(function($database)use($INSTANCIA, $where, &$codigo_error, &$mensaje_error, &$data)
    {
        $data = $database -> select("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                        [
                                            "[><]TBL_SUPERADMIN_INSTANCIAS" => ["TBL_KUBOTIX_SOPORTE_LOG_ERRORES.ID_INSTANCIA" => "ID"],
                                            "[>]TBL_SUPERADMIN_USUARIOS(USUARIOS_CREACION)" => ["TBL_KUBOTIX_SOPORTE_LOG_ERRORES.USUARIO_CREACION" => "ID"],
                                            "[>]TBL_SUPERADMIN_USUARIOS(USUARIOS_ACTUALIZACION)" => ["TBL_KUBOTIX_SOPORTE_LOG_ERRORES.USUARIO_CREACION" => "ID"]
                                        ],
                                        [
                                            "TBL_KUBOTIX_SOPORTE_LOG_ERRORES.ID",
                                            "TBL_SUPERADMIN_INSTANCIAS.ID(ID_INSTANCIA)",
                                            "TBL_SUPERADMIN_INSTANCIAS.TITULO(NOMBRE_INSTANCIA)",
                                            "TBL_KUBOTIX_SOPORTE_LOG_ERRORES.TIPO",
                                            "TBL_KUBOTIX_SOPORTE_LOG_ERRORES.CODIGO",
                                            "TBL_KUBOTIX_SOPORTE_LOG_ERRORES.DESCRIPCION",
                                            "TBL_KUBOTIX_SOPORTE_LOG_ERRORES.STATUS",
                                            "TBL_KUBOTIX_SOPORTE_LOG_ERRORES.RUTA_SERVICIO",
                                            "TBL_KUBOTIX_SOPORTE_LOG_ERRORES.UBICACION_ARCHIVO",
                                            "TBL_KUBOTIX_SOPORTE_LOG_ERRORES.PRIORITARIO",
                                            "TBL_KUBOTIX_SOPORTE_LOG_ERRORES.FECHA_CREACION",
                                            "TBL_KUBOTIX_SOPORTE_LOG_ERRORES.FECHA_ACTUALIZACION",
                                            "USUARIOS_CREACION.ID(ID_USUARIO_CREACION)",
                                            "USUARIOS_ACTUALIZACION.ID(ID_USUARIO_ACTUALIZACION)",
                                            "USUARIOS_CREACION.NOMBRE(NOMBRE_USUARIO_CREACION)",
                                            "USUARIOS_ACTUALIZACION.NOMBRE(NOMBRE_USUARIO_ACTUALIZACION)"
                                        ],
                                        $where
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = $error_info [1];
            $mensaje_error = $error_info[2];
            return false;
        }

        return true;
    },true);

    if($respuesta)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Obtención de datos correcta!",
                        "message" => "Lista de errores obtenida con éxito",
                        "data" => $data,
                        "total" => count($data)
                    ];
    }
    else 
    {
        $response = [
                        "response" => "error",
                        "title" => "Error al intentar obtener la lista de errores",
                        "message" => "No se pudieron encontrar la lista de errores <br><b> CODIGO: " . $codigo_error . "</b><br><b> MENSAJE: " . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                    ];
    }

    print_r(json_encode($response));

}, $entidad . "_get_all_errores");

// =============== PUT ACTUALIZAR PRIORIDAD ====================
$router->map("PUT", "$entidad/log_errores/error_sistema/prioridad/", function () {
    global $database, $INSTANCIA;

    $data = file_get_contents('php://input');
    $data = json_decode($data, true);

    $respuesta = $database->action(function($database)use(&$codigo_error, &$mensaje_error, &$data)
    {
        $database -> update(    "TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                        [
                                            "TBL_KUBOTIX_SOPORTE_LOG_ERRORES.PRIORITARIO" => 1,
                                        ],
                                        [
                                            "TBL_KUBOTIX_SOPORTE_LOG_ERRORES.ID" => $data['ID']
                                        ]
        );
    
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = $error_info [1];
            $mensaje_error = $error_info[2];
            return false;
        }
    
        return true;
    },true);
    
    if($respuesta)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Actualización de prioridad completada!",
                        "message" => "Se ha aumentado la prioridad de atención del problema con éxito"
                    ];
    }
    else 
    {
        $response = [
                        "response" => "error",
                        "title" => "Error al intentar actualizar la prioridad del error seleccionado",
                        "message" => "No se pudieron encontrar la lista de errores<br><b> CODIGO: " . $codigo_error . "</b><br><b> MENSAJE: " . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                    ];
    }    

    print_r(json_encode($response));

}, $entidad . "_put_error_sistema_prioridad");

// =============== PUT ACTUALIZAR STATUS ====================
$router->map("PUT", "$entidad/log_errores/error_sistema/status/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $data = file_get_contents('php://input');
    $data = json_decode($data, true);

    $respuesta = $database->action(function($database)use(&$codigo_error, &$mensaje_error, &$data)
    {
        //Validación de parámetros
        $claves_requeridas = ["ID", "STATUS"];

        if(!$data)
        {
            $codigo_error = "SOP-000001";
            $mensaje_error = "No se han recibido parámetros datos";
            return false;
        }

        foreach($claves_requeridas as $clave)
        {
            if (!array_key_exists($clave, $data) || $data[$clave] === null || $data[$clave] === '' || $data[$clave] == 'undefined')
            {
                $codigo_error = "SOP-000002";
                $mensaje_error = "No se han recibido los parámetros necesarios para ejecutar esta acción, problema con datos en la clave: " . $clave;
                return false;
            }
        }

        if(!in_array($data["STATUS"], ["APLAZADO", "ATENDIDO", "RESUELTO"]))
        {
            $codigo_error = "SOP-000003";
            $mensaje_error = "No se ha enviado un estado posible para actualizar";
            return false;
        }

        //Operación de negocio

        $data = $database -> update(    "TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                        [
                                            "STATUS" => $data["STATUS"],
                                            "USUARIO_ACTUALIZACION" => $USUARIO
                                        ],
                                        [
                                            "TBL_KUBOTIX_SOPORTE_LOG_ERRORES.ID" => $data["ID"]
                                        ]
        );
    
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = $error_info [1];
            $mensaje_error = $error_info[2];
            return false;
        }
    
        return true;
    },true);
    
    if($respuesta)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Actualización completada!",
                        "message" => "¡El estado del error se ha cambiado exitosamente!"
                    ];
    }
    else 
    {
        $response = [
                        "response" => "error",
                        "title" => "¡Actualización no concretada!",
                        "message" => "No se pudo concretar la actualización del estado del error.<br><b> CODIGO: " . $codigo_error . "</b><br><b> MENSAJE: " . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                    ];
    }    

    print_r(json_encode($response));

}, $entidad . "_put_error_sistema_status");



// ******************************************************************************************
// ************************** ANALÍTICAS POR INSTANCIA **************************************
// ******************************************************************************************

// =============== GET OBTENER INSTANCIAS ====================
$router->map('GET', "$entidad/lista_instancias/", function () {
    global $database;

    $busqueda = $_REQUEST["busqueda"];
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    $where = [
        "OR" => [
            "TBL_SUPERADMIN_INSTANCIAS.TIPO" => "kubotix", //Probablemente la vamos a quitar para que solo sea en función de los módulos que tengan asignados
            "TBL_SUPERADMIN_MODULOS.KEY[~]" => 'kubotix%',
        ]
    ];

    if ($busqueda != 'null' && $busqueda != '') 
    {
        $where["OR"] = 
                [
                        "TBL_SUPERADMIN_INSTANCIAS.NOMBRE[~]" => $busqueda,
                        "TBL_SUPERADMIN_INSTANCIAS.TITULO[~]" => $busqueda,
                        "TBL_SUPERADMIN_CLIENTES.NOMBRE[~]" => $busqueda,
                ];
    }

    if ($pagina != 'null' && $registros_pagina != '') 
    {
        $where["LIMIT"] = [(($pagina - 1) * $registros_pagina), $registros_pagina];
    }

    $respuesta = $database->action(function($database)use($where, &$codigo_error, &$mensaje_error, &$data)
    {
        $data = $database -> select("TBL_SUPERADMIN_INSTANCIAS",
                                        [
                                            "[><]TBL_SUPERADMIN_CLIENTES" => ["ID_CLIENTE" => "ID"],
                                            "[><]TBL_SUPERADMIN_INSTANCIA_MODULO" => ["ID" => "ID_INSTANCIA"],
                                            "[><]TBL_SUPERADMIN_MODULOS" => ["TBL_SUPERADMIN_INSTANCIA_MODULO.ID_MODULO" => "ID"],
                                        ],
                                        [
                                            "ID" => Medoo\Medoo::raw("DISTINCT TBL_SUPERADMIN_INSTANCIAS.ID"),
                                            "TBL_SUPERADMIN_INSTANCIAS.ID",
                                            "TBL_SUPERADMIN_INSTANCIAS.NOMBRE(INSTANCIA)",
                                            "TBL_SUPERADMIN_INSTANCIAS.TITULO(NOMBRE)",
                                            "TBL_SUPERADMIN_CLIENTES.NOMBRE(CLIENTE)",
                                            "TBL_SUPERADMIN_INSTANCIAS.TIPO",
                                            "TBL_SUPERADMIN_INSTANCIAS.ACTIVO(ESTADO)",
                                        ],
                                        $where
        );
    
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = $error_info [1];
            $mensaje_error = $error_info[2];
            return false;
        }
    
        return true;
    },true);
    
    if($respuesta)
    {
        $response = [
                        "response" => "success",
                        "data" => $data,
                        "total" => count($data)
                    ];
    }
    else 
    {
        $response = [
                        "response" => "error",
                        "title" => "Error al obtener todas las instancias",
                        "message" => "No se pudieron encontrar la lista de instancias <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                    ];
    }

    print_r(json_encode($response));

}, $entidad . "_get_all_instancias");

// =============== GET OBTENER INSTANCIA POR ID ====================
$router->map('GET', "$entidad/instancia/", function () {
    global $database;

    $id_instancia = $_REQUEST["id"];

    $respuesta = $database->action(function($database)use($id_instancia, &$codigo_error, &$mensaje_error, &$data)
    {
        $data = $database -> get("TBL_SUPERADMIN_INSTANCIAS",
                                        [
                                            "[><]TBL_SUPERADMIN_CLIENTES" => ["ID_CLIENTE" => "ID"],
                                        ],
                                        [
                                            "TBL_SUPERADMIN_INSTANCIAS.ID",
                                            "TBL_SUPERADMIN_INSTANCIAS.NOMBRE(INSTANCIA)",
                                            "TBL_SUPERADMIN_INSTANCIAS.TITULO(NOMBRE)",
                                            "TBL_SUPERADMIN_CLIENTES.NOMBRE(CLIENTE)",
                                            "TBL_SUPERADMIN_INSTANCIAS.TIPO",
                                            "TBL_SUPERADMIN_INSTANCIAS.ACTIVO(ESTADO)",
                                        ],
                                        [
                                            "TBL_SUPERADMIN_INSTANCIAS.ID" => $id_instancia
                                        ]
        );
    
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = $error_info [1];
            $mensaje_error = $error_info[2];
            return false;
        }
    
        return true;
    },true);
    
    if($respuesta)
    {
        $response = [
                        "response" => "success",
                        "data" => $data,
                    ];
    }
    else 
    {
        $response = [
                        "response" => "error",
                        "title" => "Error al obtener la instancia requerida",
                        "message" => "No se pudo encontrar la instancia seleccionada <br><b> CODIGO: " . $codigo_error . "</b><br><b> MENSAJE: " . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                    ];
    }

    print_r(json_encode($response));

}, $entidad . "_get_id_instancia");

// ==================== GET ANÁLISIS VISTAS UNIDAD POR MES ===================== 
$router->map('GET', "$entidad/analisis/instancia/conteo_de_vistas/", function () {
    global $database;

    $id_instancia = $_REQUEST["id"];
    $fecha_inicial = $_REQUEST["fecha_inicial"];
    $fecha_final = $_REQUEST["fecha_final"];
    $data = array_fill(0, 12, 0); 

    $respuesta = $database->action(function($database)use($id_instancia, $fecha_inicial, $fecha_final, &$codigo_error, &$mensaje_error, &$data)
    {
        $totales = $database -> select("TBL_SUPERADMIN_SESION_VISTAS",
                                        [
                                            "[><]TBL_SUPERADMIN_SESIONES" => ["TBL_SUPERADMIN_SESION_VISTAS.HASH_SESION" => "HASH"],
                                            "[><]TBL_SUPERADMIN_INSTANCIA_USUARIO" => ["TBL_SUPERADMIN_SESIONES.ID_USUARIO" => "ID_USUARIO"],
                                        ],
                                        [
                                            "MES" => Medoo\Medoo::raw("MONTH(TBL_SUPERADMIN_SESION_VISTAS.FECHA_HORA)"),
                                            "CANTIDAD" => Medoo\Medoo::raw("COUNT(TBL_SUPERADMIN_SESION_VISTAS.HASH_SESION)")
                                        ],
                                        [
                                            "TBL_SUPERADMIN_SESION_VISTAS.FECHA_HORA[>=]" => $fecha_inicial . " 00:00:00",
                                            "TBL_SUPERADMIN_SESION_VISTAS.FECHA_HORA[<=]" => $fecha_final . " 23:59:59",
                                            "TBL_SUPERADMIN_INSTANCIA_USUARIO.ID_INSTANCIA" => $id_instancia,
                                            "GROUP" => ["MES"],
                                        ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = $error_info [1];
            $mensaje_error = $error_info[2];
            return false;
        }

        foreach ($totales as $total) 
        {
            $mes = intval($total["MES"]) - 1; 
            $data[$mes] = intval($total["CANTIDAD"]);
        }
    
        return true;
    }, true);
    
    if($respuesta)
    {
        $response = [
                        "response" => "success",
                        "data" => ["VISITAS_PANEL_MES" => $data],
                    ];
    }
    else 
    {
        $response = [
                        "response" => "error",
                        "title" => "Error al buscar resumen de las vistas del panel por mes",
                        "message" => "No se pudo generar un resumen de las vistas del panel por mes <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                    ];
    }

    print_r(json_encode($response));

}, $entidad . "get_conteo_de_vistas_by_id_instancia");

// ==================== GET ANÁLISIS VISTAS MAS VISITADAS===================== 
$router->map('GET', "$entidad/analisis/instancia/vistas_mas_visitadas/", function () {
    global $database;

    $id_instancia = $_REQUEST["id"];
    $fecha_inicial = $_REQUEST["fecha_inicial"];
    $fecha_final = $_REQUEST["fecha_final"];
    
    $respuesta = $database->action(function($database)use($id_instancia, $fecha_inicial, $fecha_final, &$codigo_error, &$mensaje_error, &$data)
    {
        $vistas = $database -> select("TBL_SUPERADMIN_SESION_VISTAS",
                                        [
                                            "[><]TBL_SUPERADMIN_SESIONES" => ["TBL_SUPERADMIN_SESION_VISTAS.HASH_SESION" => "HASH"],
                                            "[><]TBL_SUPERADMIN_VISTAS" => ["TBL_SUPERADMIN_SESION_VISTAS.VISTA_SCRIPT" => "SCRIPT"],
                                            "[><]TBL_SUPERADMIN_INSTANCIA_USUARIO" => ["TBL_SUPERADMIN_SESIONES.ID_USUARIO" => "ID_USUARIO"],
                                        ],
                                        [
                                            "TBL_SUPERADMIN_VISTAS.NOMBRE(VISTAS)",
                                            "TOTALES_VISTAS" => Medoo\Medoo::raw("COUNT(*)")
                                        ],
                                        [
                                            "TBL_SUPERADMIN_SESION_VISTAS.FECHA_HORA[>=]" => $fecha_inicial . " 00:00:00",
                                            "TBL_SUPERADMIN_SESION_VISTAS.FECHA_HORA[<=]" => $fecha_final . " 23:59:59",
                                            "TBL_SUPERADMIN_INSTANCIA_USUARIO.ID_INSTANCIA" => $id_instancia,
                                            "GROUP" => [
                                                "VISTAS"
                                            ],
                                            "ORDER" => [
                                                            "TOTALES_VISTAS" => "DESC"
                                            ],
                                            "LIMIT" => 5
                                        ]
        );
    
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = $error_info [1];
            $mensaje_error = $error_info[2];
            return false;
        }

        $data = [
            "VISTAS" => array_column($vistas, "VISTAS"),
            "TOTALES_VISTAS" => array_column($vistas, "TOTALES_VISTAS")
        ];
    
        return true;
    }, true);
    
    if($respuesta)
    {
        $response = [
                        "response" => "success",
                        "data" => $data,
                    ];
    }
    else 
    {
        $response = [
                        "response" => "error",
                        "title" => "Error al procesar la estadística",
                        "message" => "No se pudo generar la estadística de vistas mas visitadas <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                    ];
    }

    print_r(json_encode($response));

}, $entidad . "get_vistas_mas_visitadas_by_id_instancia");

// ==================== GET ANÁLISIS CONTEO DE ARCHIVOS SUBIDOS ===================== 
$router->map('GET', "$entidad/analisis/instancia/archivos_subidos/", function () {
    global $database;

    $id_instancia = $_REQUEST["id"];
    $fecha_inicial = $_REQUEST["fecha_inicial"];
    $fecha_final = $_REQUEST["fecha_final"];

    $respuesta = $database->action(function($database)use($id_instancia, $fecha_inicial, $fecha_final, &$codigo_error, &$mensaje_error, &$data)
    {
        $archivos = $database -> query("SELECT 
                                            'Archivos de ingresos' AS ARCHIVOS,
                                            COUNT(*) AS CANTIDAD_ARCHIVOS 
                                        FROM TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_INGRESOS 
                                        WHERE 
                                                ID_INSTANCIA =  " . $database->quote($id_instancia) . " AND 
                                                FECHA_CREACION >= " . $database->quote($fecha_inicial." 00:00:00") . " AND 
                                                FECHA_CREACION <= " . $database->quote($fecha_final." 23:59:59") . " 
                                        UNION
                                            SELECT
                                                'Archivos de egresos' AS ARCHIVOS,
                                                COUNT(*) 
                                            FROM TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_EGRESOS 
                                            WHERE 
                                                ID_INSTANCIA = " . $database->quote($id_instancia) . " AND 
                                                FECHA_CREACION >= " . $database->quote($fecha_inicial." 00:00:00") . " AND 
                                                FECHA_CREACION <= " . $database->quote($fecha_final." 23:59:59") . " 
                                        UNION
                                            SELECT 
                                                'Archivos CxP' AS ARCHIVOS,
                                                COUNT(*) 
                                            FROM TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_CUENTAS_X_PAGAR 
                                            WHERE
                                                ID_INSTANCIA = " . $database->quote($id_instancia) . " AND 
                                                FECHA_CREACION >= " . $database->quote($fecha_inicial." 00:00:00") . " AND 
                                                FECHA_CREACION <= " . $database->quote($fecha_final." 23:59:59") . "
                                        UNION
                                            SELECT
                                                'Archivos CxC' AS ARCHIVOS,
                                                COUNT(*) 
                                            FROM TBL_KUBOTIX_CONTABILIDAD_ARCHIVOS_CUENTAS_X_COBRAR 
                                            WHERE
                                                ID_INSTANCIA = " . $database->quote($id_instancia) . " AND 
                                                FECHA_CREACION >= " . $database->quote($fecha_inicial." 00:00:00") . " AND 
                                                FECHA_CREACION <= " . $database->quote($fecha_final." 23:59:59") . "
        ")->fetchAll();

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = $error_info [1];
            $mensaje_error = $error_info[2];
            return false;
        }

        $data = [
            "ARCHIVOS" => array_column($archivos, "0"),
            "CANTIDAD_ARCHIVOS" => array_column($archivos, "1")
        ];
    
        return true;
    },true);
    
    if($respuesta)
    {
        $response = [
                        "response" => "success",
                        "data" => $data,
                    ];
    }
    else 
    {
        $response = [
                        "response" => "error",
                        "title" => "Error al procesar la tabla de archivos subidos",
                        "message" => "No se pudo generar la tabla de archivos subidos <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                    ];
    }
    
    print_r(json_encode($response));

}, $entidad . "get_archivos_by_id_instancia");

// ==================== GET ANÁLISIS DE VOLUMEN DE DATOS  ===================== 
$router->map('GET', "$entidad/analisis/instancia/volumen_de_datos/", function () {
    global $database;

    $id_instancia = $_REQUEST["id"];
    $fecha_inicial = $_REQUEST["fecha_inicial"];
    $fecha_final = $_REQUEST["fecha_final"];

    $respuesta = $database->action(function($database)use($id_instancia, $fecha_inicial, $fecha_final, &$codigo_error, &$mensaje_error, &$data)
    {
        $data = $database -> query("SELECT 
                                        'Productos registrados' AS REGISTROS,
                                        COUNT(*) AS CANTIDAD
                                    FROM TBL_KUBOTIX_INVENTARIO_PRODUCTOS
                                    WHERE
                                        ID_INSTANCIA = " . $database->quote($id_instancia) . " AND 
                                        FECHA_CREACION >= " . $database->quote($fecha_inicial." 00:00:00") . " AND 
                                        FECHA_CREACION <= " . $database->quote($fecha_final." 23:59:59") . "
                                    UNION
                                        SELECT
                                            'Ventas registradas', 
                                            (   SELECT
                                                    COUNT(*) 
                                                FROM TBL_KUBOTIX_POS_VENTAS_DETALLADAS 
                                                WHERE
                                                    ID_INSTANCIA = " . $database->quote($id_instancia) . " AND 
                                                    FECHA_CREACION >= " . $database->quote($fecha_inicial." 00:00:00") . " AND 
                                                    FECHA_CREACION <= " . $database->quote($fecha_final." 23:59:59") . 
                                            ")
                                    UNION
                                        SELECT
                                            'Ingresos registrados', 
                                            (   SELECT
                                                    COUNT(*) 
                                                FROM TBL_KUBOTIX_CONTABILIDAD_INGRESOS 
                                                WHERE
                                                    ID_INSTANCIA = " . $database->quote($id_instancia) . " AND 
                                                    FECHA_CREACION >= " . $database->quote($fecha_inicial." 00:00:00") . " AND 
                                                    FECHA_CREACION <= " . $database->quote($fecha_final." 23:59:59") .
                                            ")
                                    UNION
                                        SELECT
                                            'Egresos registrados', 
                                            (   SELECT
                                                    COUNT(*) 
                                                FROM TBL_KUBOTIX_CONTABILIDAD_EGRESOS 
                                                WHERE
                                                    ID_INSTANCIA = " . $database->quote($id_instancia) . " AND 
                                                    FECHA_CREACION >= " . $database->quote($fecha_inicial." 00:00:00") . " AND 
                                                    FECHA_CREACION <= " . $database->quote($fecha_final." 23:59:59") .
                                            ");
        ")->fetchAll();
    
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = $error_info [1];
            $mensaje_error = $error_info[2];
            return false;
        }
    
        return true;
    },true);
    
    if($respuesta)
    {
        $response = [
                        "response" => "success",
                        "data" => $data,
                    ];
    }
    else 
    {
        $response = [
                        "response" => "error",
                        "title" => "Error al procesar la tabla de volumen de datos",
                        "message" => "No se pudo generar la tabla de volumen de datos <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                    ];
    }
    
    print_r(json_encode($response));

}, $entidad . "get_volumen_de_datos_by_id_instancia");



// ******************************************************************************************
// *********************** ESTADISTICAS GLOBALES KUBOTIX ************************************
// ******************************************************************************************

// =========== GET ESTADISTICAS DE USO KUBOTIX ================
$router->map('GET', "$entidad/estadisticas_globales/uso_x_mes/", function() {
    global $database, $INSTANCIA, $USUARIO;
    
    $filtro_fecha = $_REQUEST["filtro_fecha"] ?? null;

    $respuesta = $database->action(function($database)use($filtro_fecha, &$codigo_error, &$mensaje_error, &$tipo_error, &$data)
    {
        if (!$filtro_fecha)
        {
            $codigo_error = 'SOP-000004';
            $mensaje_error = "Falta el parámetro 'filtro_fecha'";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }

        $fecha_seleccionada = DateTime::createFromFormat('m-Y', $filtro_fecha);
        $fecha_actual = new DateTime();

        if (!$fecha_seleccionada || $fecha_seleccionada->format('m-Y') !== $filtro_fecha)
        {
            $codigo_error = 'SOP-000005';
            $mensaje_error = "Formato de fecha inválido";
            $tipo_error = "FORMATO DATOS PARÁMETROS";
            return false;
        }

        if ($fecha_seleccionada > $fecha_actual) {
            $codigo_error = 'SOP-000006';
            $mensaje_error = "La fecha debe ser anterior a la fecha actual";
            $tipo_error = "VALIDACION DE PARÁMETROS";
            return false;
        }

        list($mes, $anio) = explode('-', $fecha_seleccionada->format('m-Y'));

        $fecha_inicio = $anio . "-" . $mes . "-01";
        $fecha_fin = $anio . "-" . $mes . "-31";

        $instancias_vistas = $database -> select("TBL_SUPERADMIN_SESIONES",
                                                    [
                                                        "[><]TBL_SUPERADMIN_SESION_VISTAS" => ["TBL_SUPERADMIN_SESIONES.HASH" => "HASH_SESION"],
                                                        "[><]TBL_SUPERADMIN_VISTAS" => ["TBL_SUPERADMIN_SESION_VISTAS.VISTA_SCRIPT" => "SCRIPT"],
                                                    ],
                                                    [
                                                        "TBL_SUPERADMIN_VISTAS.NOMBRE(NOMBRE)",
                                                        "TOTAL_DE_VISITAS" => Medoo\Medoo::raw("COUNT(TBL_SUPERADMIN_SESIONES.ID)")
                                                    ],
                                                    [
                                                        "TBL_SUPERADMIN_SESIONES.ACTIVA" => 1,
                                                        "TBL_SUPERADMIN_VISTAS.SCRIPT[~]" => 'kubotix%',
                                                        "TBL_SUPERADMIN_SESIONES.HEARTBEAT[>=]" => $fecha_inicio,
                                                        "TBL_SUPERADMIN_SESIONES.HEARTBEAT[<=]" => $fecha_fin,
                                                        "GROUP" => [
                                                            "TBL_SUPERADMIN_VISTAS.NOMBRE"
                                                        ],
                                                        "ORDER" => [
                                                            "TOTAL_DE_VISITAS" => "DESC"
                                                        ],
                                                        "LIMIT" => 5
                                                    ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = $error_info [1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $instancias_activas = $database -> select("TBL_SUPERADMIN_INSTANCIA_MODULO",
                                                    [
                                                        "[><]TBL_SUPERADMIN_INSTANCIAS" => ["TBL_SUPERADMIN_INSTANCIA_MODULO.ID_INSTANCIA" => "ID"],
                                                        "[><]TBL_SUPERADMIN_MODULOS" => ["TBL_SUPERADMIN_INSTANCIA_MODULO.ID_MODULO" => "ID"],
                                                    ],
                                                    [
                                                        "ID_INSTANCIA" => Medoo\Medoo::raw("DISTINCT TBL_SUPERADMIN_INSTANCIAS.ID"),
                                                    ],
                                                    [
                                                        "TBL_SUPERADMIN_MODULOS.KEY[~]" => 'kubotix%',
                                                        "TBL_SUPERADMIN_INSTANCIAS.ACTIVO" => 1
                                                    ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = $error_info [1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $instancias_retencion = $database -> select("TBL_SUPERADMIN_INSTANCIA_MODULO",
                                                    [
                                                        "[><]TBL_SUPERADMIN_INSTANCIAS" => ["TBL_SUPERADMIN_INSTANCIA_MODULO.ID_INSTANCIA" => "ID"],
                                                        "[><]TBL_SUPERADMIN_MODULOS" => ["TBL_SUPERADMIN_INSTANCIA_MODULO.ID_MODULO" => "ID"],
                                                    ],
                                                    [
                                                        "ID_INSTANCIA" => Medoo\Medoo::raw("DISTINCT TBL_SUPERADMIN_INSTANCIAS.ID"),
                                                    ],
                                                    [
                                                        "TBL_SUPERADMIN_MODULOS.KEY[~]" => 'kubotix%',
                                                    ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = $error_info [1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $data = [
            "VISTAS_MAS_USADAS" => $instancias_vistas,
            "INSTANCIAS_KUBOTIX_ACTIVAS" => count($instancias_activas),
            "PORCENTAJE_RETENCION_DE_CLIENTES" => (count($instancias_activas) / count($instancias_retencion)) * 100
        ];
    
        return true;
    },true);
    
    if($respuesta)
    {
        $response = [
                        "response" => "success",
                        "data" => $data,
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
                                    "RUTA_SERVICIO" => "/estadisticas_globales/uso_x_mes/",
                                    "UBICACION_ARCHIVO" => "kubotix_soporte.php",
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
                            "title" => "Error al procesar las estadísticas",
                            "message" => "No se pudieron procesar las estadísticas debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al procesar las estadísticas",
                            "message" => "No se pudieron procesar las estadísticas debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
        
    }

    print_r(json_encode($response));

}, $entidad . "_get_estadisticas_globales_uso_x_mes");



/* ************************************************************************************************** */
/* *********************** Servicios para traer información de una instancia a otra ***************** */
/* ************************************************************************************************** */

// ================ PROCESO 0: Mudanza de la instancia   ================= 
$router->map( 'POST', "$entidad/instancia/mudar_datos/proceso_0/" , function(){
    global $database, $INSTANCIA, $USUARIO;

    $datos = file_get_contents('php://input');
    $datos = json_decode($datos, true);

    $data = [];

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, &$datos, $INSTANCIA, $USUARIO, &$data) 
    {
        //Validación de parámetros
            $claves_requeridas = ["ID_INSTANCIA_ORIGEN", "RENOMBRE", "RETITULO"];

            if(!$datos)
            {
                $codigo_error = "SOP-000007";
                $mensaje_error = "No se han recibido parámetros datos";
                $tipo_error = "PARAMETROS FALTANTES";
                return false;
            }

            foreach($claves_requeridas as $clave)
            {
                if (!array_key_exists($clave, $datos) || $datos[$clave] === null || $datos[$clave] === '' || $datos[$clave] == 'undefined')
                {
                    $codigo_error = "SOP-000008";
                    $mensaje_error = "No se han recibido los parámetros necesarios para ejecutar esta acción, problema con datos en la clave: " . $clave;
                    $tipo_error = "PARAMETROS FALTANTES";
                    return false;
                }
            }
        //Obtención de datos de la instancia actual
            $instancia = $database->get(   "TBL_SUPERADMIN_INSTANCIAS", "*",
                                                [
                                                    "ACTIVO" => 1,
                                                    "ID" => $datos["ID_INSTANCIA_ORIGEN"]
                                                ]
            );
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000001 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if (!$instancia) 
            {
                $codigo_error = "SOP-000009";
                $mensaje_error = "Error al intentar obtener la instancia, asegúrese de que esté activa";
                $tipo_error = "VALIDACION DATA OBTENIDA";
                return false;
            }

            if($instancia["NOMBRE"] == $datos["RENOMBRE"] || $instancia["TITULO"] == $datos["RETITULO"])
            {
                $codigo_error = "SOP-000010";
                $mensaje_error = "El renombrado y retitulado necesitan ser valores diferentes a los originales";
                $tipo_error = "VALIDACION DE PARÁMETROS";
                return false;
            }

        //Actualización de la instancia actual para volverla la antigua
            $database->update(   "TBL_SUPERADMIN_INSTANCIAS",
                                                [
                                                    "NOMBRE" => $datos["RENOMBRE"],
                                                    "TITULO" => $datos["RETITULO"],
                                                    "HASH" => substr(sha1($datos["RETITULO"]), 0, 35),
                                                    "ACTIVO" => "0",
                                                ],
                                                [
                                                    "ID" => $datos["ID_INSTANCIA_ORIGEN"]
                                                ]
            );
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000002 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

        //Inserción de la instancia (duplicación de lo que era la anterior)
            $database->insert(   "TBL_SUPERADMIN_INSTANCIAS",
                                    [
                                        "ID_CLIENTE" => $instancia["ID_CLIENTE"],
                                        "CUSTOMER_STRIPE_ID" => $instancia["CUSTOMER_STRIPE_ID"],
                                        "NOMBRE" => $instancia["NOMBRE"],
                                        "HASH" => $instancia["HASH"],
                                        "TITULO" => $instancia["TITULO"],
                                        "CSS" => $instancia["CSS"],
                                        "TIPO" => $instancia["TIPO"],
                                        "LINK_TOKEN" => $instancia["LINK_TOKEN"],
                                        "EMAIL_INSTANCIA" => $instancia["EMAIL_INSTANCIA"],
                                        "ID_TEMPLATE_MAILJET" => $instancia["ID_TEMPLATE_MAILJET"],
                                        "TIMEOUT_SESSION" => $instancia["TIMEOUT_SESSION"],
                                    ]
            );
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000003 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $data["ID_INSTANCIA_NUEVA"] = $database->id();

        //Variables de configuración
            $variables = $database->select(   "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
                                                [
                                                    "ID_INSTANCIA" => Medoo\Medoo::raw($data["ID_INSTANCIA_NUEVA"]),
                                                    "CLAVE",
                                                    "VALOR",
                                                ],
                                                [
                                                    "ID_INSTANCIA" => $datos["ID_INSTANCIA_ORIGEN"]
                                                ]
                            );
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000004 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $database->insert('TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA', $variables);
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000005 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

        //Relación de instancias_imagenes
            $instancia_imagen = $database->get(   "TBL_SUPERADMIN_INSTANCIAS_IMAGENES", "*",
                                                    [
                                                        "ID_INSTANCIA" => $datos["ID_INSTANCIA_ORIGEN"]
                                                    ]
            );
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000006 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if (!$instancia_imagen) 
            {
                $codigo_error = "SOP-000011";
                $mensaje_error = "Error al intentar obtener la relación instancia-imagen, asegúrese de que existe el valor";
                $tipo_error = "VALIDACION DATA OBTENIDA";
                return false;
            }
            unset($instancia_imagen['ID']);
            $instancia_imagen["ID_INSTANCIA"] = $data["ID_INSTANCIA_NUEVA"];

            $database->insert(   "TBL_SUPERADMIN_INSTANCIAS_IMAGENES", $instancia_imagen);
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000007 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

        //Mudar la relación INSTANCIA-MODULO
            $relaciones_instancia_modulo = $database->select(   "TBL_SUPERADMIN_INSTANCIA_MODULO",
                                                                    [
                                                                        "ID_INSTANCIA" => Medoo\Medoo::raw($data["ID_INSTANCIA_NUEVA"]),
                                                                        "ID_MODULO",
                                                                    ],
                                                                    [
                                                                        "ID_INSTANCIA" => $datos["ID_INSTANCIA_ORIGEN"]
                                                                    ]
            );
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000008 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $database->insert('TBL_SUPERADMIN_INSTANCIA_MODULO', $relaciones_instancia_modulo);
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000009 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
        
        //Mudar la relación INSTANCIA-USUARIO
            $relaciones_instancia_usuario = $database->select(   "TBL_SUPERADMIN_INSTANCIA_USUARIO",
                                                                    [
                                                                        "ID_INSTANCIA" => Medoo\Medoo::raw($data["ID_INSTANCIA_NUEVA"]),
                                                                        "ID_USUARIO",
                                                                    ],
                                                                    [
                                                                        "ID_INSTANCIA" => $datos["ID_INSTANCIA_ORIGEN"]
                                                                    ]
            );
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000010 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $database->insert('TBL_SUPERADMIN_INSTANCIA_USUARIO', $relaciones_instancia_usuario);
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000011 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            
        //Mudar la relación INSTANCIA-USUARIO-MODULO
            $relaciones_instancia_usuario_modulo = $database->select(   "TBL_SUPERADMIN_INSTANCIA_USUARIO_MODULO",
                                                                            [
                                                                                "ID_INSTANCIA" => Medoo\Medoo::raw($data["ID_INSTANCIA_NUEVA"]),
                                                                                "ID_USUARIO", "ID_MODULO"
                                                                            ],
                                                                            [
                                                                                "ID_INSTANCIA" => $datos["ID_INSTANCIA_ORIGEN"]
                                                                            ]
            );
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000012 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $database->insert('TBL_SUPERADMIN_INSTANCIA_USUARIO_MODULO', $relaciones_instancia_usuario_modulo);
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000013 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

        //Mudar la relación INSTANCIA-USUARIO-VISTA
            $relaciones_instancia_usuario_vista = $database->select(   "TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA",
                                                                            [
                                                                                "ID_INSTANCIA" => Medoo\Medoo::raw($data["ID_INSTANCIA_NUEVA"]),
                                                                                "ID_USUARIO", "ID_VISTA"
                                                                            ],
                                                                            [
                                                                                "ID_INSTANCIA" => $datos["ID_INSTANCIA_ORIGEN"]
                                                                            ]
            );
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error ="BDS-000014 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $database->insert('TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA', $relaciones_instancia_usuario_vista);
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000015 | ".$error_info[1];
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
                        "title" => "El proceso 0 se culminó con éxito",
                        "message" => "La mudanza de información de la instancia se completó correctamente y se ha guardado con el id: <b> ". $data["ID_INSTANCIA_NUEVA"],
                        "data" => $data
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
                                    "RUTA_SERVICIO" => "/instancia/mudar_datos/proceso_0/",
                                    "UBICACION_ARCHIVO" => "kubotix_soporte.php",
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
                            "title" => "Error en el proceso 0 de mudanza de datos de la instancia",
                            "message" => "No se pudo concretar la mudanza de datos de la instancia <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error en el proceso 0 de mudanza de datos de la instancia",
                            "message" => "No se pudo concretar la mudanza de datos de la instancia: <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));

}, $entidad."_mudar_datos_instancia");

// ================ PROCESO 1: Mudanza de categorías de productos, proveedores, almacenes, categorías, características de productos y permisos================= 
$router->map( 'POST', "$entidad/instancia/mudar_datos/proceso_1/" , function(){
    global $database, $INSTANCIA, $USUARIO;

    $datos = file_get_contents('php://input');
    $datos = json_decode($datos, true);

    $id_instancia_origen = $datos["ID_INSTANCIA_ORIGEN"];
    $id_instancia_destino = $datos["ID_INSTANCIA_DESTINO"];

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, &$datos, $INSTANCIA, $USUARIO, &$id_instancia_origen, &$id_instancia_destino) 
    {
        // LISTA DE ALMACENES
            $almacenes = $database->select(   "TBL_KUBOTIX_INVENTARIO_ALMACENES",
                                                [
                                                    "ID(ID_ANTERIOR)",
                                                    "ID_INSTANCIA" => Medoo\Medoo::raw($id_instancia_destino),
                                                    "CLAVE",
                                                    "NOMBRE_ALMACEN",
                                                    "DIRECCION_ALMACEN",
                                                    "TIPO_ALMACEN",
                                                ],
                                                [
                                                    "ARCHIVADO" => 0,
                                                    "ID_INSTANCIA" => $id_instancia_origen
                                                ]
            );
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000016 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            foreach ($almacenes as $index => $almacen) 
            {
                $almacen_insertar = array(
                                            "ID_INSTANCIA" => $almacen["ID_INSTANCIA"], 
                                            "CLAVE" => $almacen["CLAVE"],
                                            "NOMBRE_ALMACEN" => $almacen["NOMBRE_ALMACEN"], 
                                            "DIRECCION_ALMACEN" => $almacen["DIRECCION_ALMACEN"],
                                            "TIPO_ALMACEN" => $almacen["TIPO_ALMACEN"]
                );

                $database->insert('TBL_KUBOTIX_INVENTARIO_ALMACENES', $almacen_insertar);
                $error_info = $database->error();
                if ($error_info[2]) 
                {
                    $codigo_error = "BDS-000017 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
                $almacenes[$index]['ID_NUEVO'] = $database->id();
            }

        // LISTA DE PROVEEDORES
            $proveedores = $database->select(   "TBL_KUBOTIX_COMPRAS_PROVEEDORES",
                                                    [
                                                        "ID(ID_ANTERIOR)",
                                                        "ID_INSTANCIA" => Medoo\Medoo::raw($id_instancia_destino),
                                                        "CLAVE",
                                                        "NOMBRE",
                                                        "RFC",
                                                        "DIRECCION",
                                                        "TELEFONO_1",
                                                        "TELEFONO_2",
                                                        "EMAIL",
                                                        "RAZON_SOCIAL", 
                                                        "BANCO",
                                                        "NO_CUENTA",
                                                        "CLABE_INTERBANCARIA",
                                                        "TITULAR",  
                                                    ],
                                                    [
                                                        "ARCHIVADO" => 0,
                                                        "ID_INSTANCIA" => $id_instancia_origen
                                                    ]
            );
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000018 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            foreach ($proveedores as $index => $proveedor) 
            {
                $proveedor_insertar = array(
                            "ID_INSTANCIA" => $proveedor["ID_INSTANCIA"],
                            "CLAVE" => $proveedor["CLAVE"],
                            "NOMBRE" => $proveedor["NOMBRE"], 
                            "RFC" => $proveedor["RFC"],
                            "DIRECCION" => $proveedor["DIRECCION"],
                            "TELEFONO_1" => $proveedor["TELEFONO_1"], 
                            "TELEFONO_2" => $proveedor["TELEFONO_2"],
                            "EMAIL" => $proveedor["EMAIL"],
                            "RAZON_SOCIAL" => $proveedor["RAZON_SOCIAL"], 
                            "DIRECCION" => $proveedor["DIRECCION"],
                            "TELEFONO_1" => $proveedor["TELEFONO_1"],
                            "TELEFONO_2" => $proveedor["TELEFONO_2"], 
                            "EMAIL" => $proveedor["EMAIL"],
                            "RAZON_SOCIAL" => $proveedor["RAZON_SOCIAL"],
                            "BANCO" => $proveedor["BANCO"], 
                            "NO_CUENTA" => $proveedor["NO_CUENTA"],
                            "CLABE_INTERBANCARIA" => $proveedor["CLABE_INTERBANCARIA"],
                            "EMAIL" => $proveedor["EMAIL"], 
                            "TITULAR" => $proveedor["TITULAR"]
                );

                $database->insert('TBL_KUBOTIX_COMPRAS_PROVEEDORES', $proveedor_insertar);
                $error_info = $database->error();
                if ($error_info[2]) 
                {
                    $codigo_error = "BDS-000019 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
                $proveedores[$index]['ID_NUEVO'] = $database->id();
            }

        // LISTA DE CATEGORIAS DE PRODUCTOS
            $categorias = $database->select(   "TBL_KUBOTIX_INVENTARIO_CATEGORIAS",
                                                    [
                                                        "ID(ID_ANTERIOR)",
                                                        "ID_INSTANCIA" => Medoo\Medoo::raw($id_instancia_destino),
                                                        "NOMBRE_CORTO_CATEGORIA",
                                                        "NOMBRE_LARGO_CATEGORIA",
                                                        "CLAVE_INTERNA_CATEGORIA"
                                                    ],
                                                    [
                                                        "ARCHIVADO" => 0,
                                                        "ID_INSTANCIA" => $id_instancia_origen
                                                    ]
            );
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000020 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            foreach ($categorias as $index => $categoria) 
            {
                $categoria_insertar = array(
                                            "ID_INSTANCIA" => $categoria["ID_INSTANCIA"],
                                            "NOMBRE_CORTO_CATEGORIA" => $categoria["NOMBRE_CORTO_CATEGORIA"],
                                            "NOMBRE_LARGO_CATEGORIA" => $categoria["NOMBRE_LARGO_CATEGORIA"],
                                            "CLAVE_INTERNA_CATEGORIA" => $categoria["CLAVE_INTERNA_CATEGORIA"]
                );

                $database->insert('TBL_KUBOTIX_INVENTARIO_CATEGORIAS', $categoria_insertar);
                $error_info = $database->error();
                if ($error_info[2]) 
                {
                    $codigo_error = "BDS-000021 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
                $categorias[$index]['ID_NUEVO'] = $database->id();
            }

        // LISTA DE PRODUCTOS
            $productos = $database->select(   "TBL_KUBOTIX_INVENTARIO_PRODUCTOS",
                                                [
                                                    "ID(ID_ANTERIOR)",
                                                    "ID_INSTANCIA" => Medoo\Medoo::raw($id_instancia_destino),
                                                    "ID_CATEGORIA",
                                                    "ID_PROVEEDOR",
                                                    "SKU",
                                                    "NOMBRE_PRODUCTO",
                                                    "IMAGEN",
                                                    "DESCRIPCION",
                                                    "PRECIO_REFERENCIA",
                                                    "COSTO_REFERENCIA",
                                                    "TIPO"
                                                ],
                                                [
                                                    "ARCHIVADO" => 0,
                                                    "ID_INSTANCIA" => $id_instancia_origen
                                                ]
            );
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000022 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $IDS_ANTERIORES_CATEGORIAS = array_column($categorias, 'ID_ANTERIOR');
            $IDS_ANTERIORES_PROVEEDORES = array_column($proveedores, 'ID_ANTERIOR');
            foreach ($productos as $index => $producto) 
            {
                $indice_categoria = array_search($producto["ID_CATEGORIA"], $IDS_ANTERIORES_CATEGORIAS);
                $indice_proveedor = array_search($producto["ID_PROVEEDOR"], $IDS_ANTERIORES_PROVEEDORES);
                if ($indice_categoria === false)
                {
                    $codigo_error = "SOP-000012";
                    $mensaje_error = "No se localizó una de las categorías";
                    $tipo_error = "VALIDACION OPERATIVA";
                    return false;
                }
                if ($indice_proveedor === false)
                {
                    $codigo_error = "SOP-000013";
                    $mensaje_error = "No se localizó uno de los proveedores";
                    $tipo_error = "VALIDACION OPERATIVA";
                    return false;
                }

                $producto_insertar = array(
                                            "ID_INSTANCIA" => $producto["ID_INSTANCIA"],
                                            "ID_CATEGORIA" => $categorias[$indice_categoria]['ID_NUEVO'],
                                            "ID_PROVEEDOR" => $proveedores[$indice_proveedor]['ID_NUEVO'],
                                            "SKU" => $producto["SKU"],
                                            "NOMBRE_PRODUCTO" => $producto["NOMBRE_PRODUCTO"], 
                                            "IMAGEN" => $producto["IMAGEN"],
                                            "DESCRIPCION" => $producto["DESCRIPCION"],
                                            "PRECIO_REFERENCIA" => $producto["PRECIO_REFERENCIA"],
                                            "COSTO_REFERENCIA" => $producto["COSTO_REFERENCIA"],
                                            "TIPO" => $producto["TIPO"]
                );

                $database->insert('TBL_KUBOTIX_INVENTARIO_PRODUCTOS', $producto_insertar);
                $error_info = $database->error();
                if ($error_info[2]) 
                {
                    $codigo_error = "BDS-000023 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
                $productos[$index]['ID_NUEVO'] = $database->id();
            }


        // LISTA DE CARACTERÍSTICAS DE PRODUCTOS
            $caracteristicas = $database->select(   "TBL_KUBOTIX_INVENTARIO_CARATERISTICAS",
                                                        [
                                                            "ID(ID_ANTERIOR)",
                                                            "ID_INSTANCIA" => Medoo\Medoo::raw($id_instancia_destino),
                                                            "CARACTERISTICA",
                                                            "DESCRIPCION"
                                                        ],
                                                        [
                                                            "ARCHIVADO" => 0,
                                                            "ID_INSTANCIA" => $id_instancia_origen
                                                        ]
            );
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000024 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            foreach ($caracteristicas as $index => $caracteristica) 
            {
                $caracteristica_insertar = array(
                                                    "ID_INSTANCIA" => $caracteristica["ID_INSTANCIA"],
                                                    "CARACTERISTICA" => $caracteristica["CARACTERISTICA"],
                                                    "DESCRIPCION" => $caracteristica["DESCRIPCION"]
                );

                $database->insert('TBL_KUBOTIX_INVENTARIO_CARATERISTICAS', $caracteristica_insertar);
                $error_info = $database->error();
                if ($error_info[2]) 
                {
                    $codigo_error = "BDS-000025 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
                $caracteristicas[$index]['ID_NUEVO'] = $database->id();
            }

        // LISTA DE RELACIÓN DE CARACTERÍSTICAS DE PRODUCTOS CON LOS PRODUCTOS
            $productos_caracteristicas = $database->select(   "TBL_KUBOTIX_INVENTARIO_PRODUCTOS_CARATERISTICAS(TPC)",
                                                                [
                                                                    "[><]TBL_KUBOTIX_INVENTARIO_CARATERISTICAS" => ["TPC.ID_CARACTERISTICA" => "ID"],
                                                                ],
                                                                [
                                                                    "TPC.ID(ID_ANTERIOR)", 
                                                                    "TPC.ID_PRODUCTO", 
                                                                    "TPC.ID_CARACTERISTICA",
                                                                    "TPC.DETALLE",
                                                                ],
                                                                [
                                                                    "TPC.ARCHIVADO" => 0,
                                                                    "TBL_KUBOTIX_INVENTARIO_CARATERISTICAS.ID_INSTANCIA" => $id_instancia_origen
                                                                ]
            );
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000026 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $IDS_ANTERIORES_PRODUCTOS = array_column($productos, 'ID_ANTERIOR');
            $IDS_ANTERIORES_CARACTERISTICAS = array_column($caracteristicas, 'ID_ANTERIOR');
            foreach ($productos_caracteristicas as $index => $producto_caracteristica) 
            {
                $indice_producto = array_search($producto_caracteristica["ID_PRODUCTO"], $IDS_ANTERIORES_PRODUCTOS);
                $indice_caracteristica = array_search($producto_caracteristica["ID_CARACTERISTICA"], $IDS_ANTERIORES_CARACTERISTICAS);

                $producto_caracteristica_insertar = array(
                            "ID_PRODUCTO" => $productos[$indice_producto]['ID_NUEVO'],
                            "ID_CARACTERISTICA" => $caracteristicas[$indice_caracteristica]['ID_NUEVO'],
                            "DETALLE" => $producto_caracteristica["DETALLE"],
                );

                $database->insert('TBL_KUBOTIX_INVENTARIO_PRODUCTOS_CARATERISTICAS', $producto_caracteristica_insertar);
                $error_info = $database->error();
                if ($error_info[2]) 
                {
                    $codigo_error = "BDS-000027 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
                $productos_caracteristicas[$index]['ID_NUEVO'] = $database->id();
            }
        
        // LISTA DE PERMISOS EN INVENTARIO ALMACEN_USUARIO
            $permisos_inv_alm_usu = $database->select(   "TBL_KUBOTIX_INVENTARIO_ALMACEN_USUARIO", "*",
                                                            [
                                                                "ARCHIVADO" => 0,
                                                                "ID_INSTANCIA" => $id_instancia_origen
                                                            ]
            );
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000028 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $IDS_ANTERIORES_ALMACENES = array_column($almacenes, 'ID_ANTERIOR');
            foreach ($permisos_inv_alm_usu as $index => $permiso) 
            {
                $indice_almacen = array_search($permiso["ID_ALMACEN"], $IDS_ANTERIORES_ALMACENES);

                $permiso_insertar = array(
                                            "ID_INSTANCIA" => $id_instancia_destino,
                                            "ID_ALMACEN" => $almacenes[$indice_almacen]['ID_NUEVO'],
                                            "ID_EMPLEADO" => $permiso['ID_EMPLEADO'],
                );

                $database->insert('TBL_KUBOTIX_INVENTARIO_ALMACEN_USUARIO', $permiso_insertar);
                $error_info = $database->error();
                if ($error_info[2]) 
                {
                    $codigo_error = "BDS-000029 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
            }
        
        // LISTA DE PERMISOS EN INVENTARIO ALMACEN_USUARIO
            $permisos_pos_alm_usu = $database->select(   "TBL_KUBOTIX_POS_ALMACEN_USUARIO", "*",
                                                            [
                                                                "ARCHIVADO" => 0,
                                                                "ID_INSTANCIA" => $id_instancia_origen
                                                            ]
            );

            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000030 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $IDS_ANTERIORES_ALMACENES = array_column($almacenes, 'ID_ANTERIOR');
            foreach ($permisos_pos_alm_usu as $index => $permiso) 
            {
                $indice_almacen = array_search($permiso["ID_SUCURSAL"], $IDS_ANTERIORES_ALMACENES);

                $permiso_insertar = array(
                                            "ID_INSTANCIA" => $id_instancia_destino,
                                            "ID_SUCURSAL" => $almacenes[$indice_almacen]['ID_NUEVO'],
                                            "ID_VENDEDOR" => $permiso['ID_VENDEDOR'],
                                            "PERMITIR_DESCUENTOS" => $permiso['PERMITIR_DESCUENTOS'],
                                            "DESCUENTO_MAXIMO" => $permiso['DESCUENTO_MAXIMO'],
                );

                $database->insert('TBL_KUBOTIX_POS_ALMACEN_USUARIO', $permiso_insertar);
                $error_info = $database->error();
                if ($error_info[2]) 
                {
                    $codigo_error = "BDS-000031 | ".$error_info[1];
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
                        "response" => "success",
                        "title" => "¡Proceso 1 de la mudanza de datos completada!",
                        "message" => "La mudanza de datos padre (almacenes, categorías, proveedores, productos y sus características), inventario y permisos de traslado y en PV se completó correctamente"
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
                                    "RUTA_SERVICIO" => "/instancia/mudar_datos/proceso_1/",
                                    "UBICACION_ARCHIVO" => "kubotix_soporte.php",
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
                            "title" =>  "Error en el proceso 1 de mudanza de datos padre de la instancia",
                            "message" => "No se pudo concretar la mudanza de datos de la instancia <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error en el proceso 1 de mudanza de datos padre de la instancia",
                            "message" => "No se pudo concretar la mudanza de datos padre, inventario y permisos: <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));

}, $entidad."_mudar_datos_padre");


/* ====================================================================================================
================================= GESTOR DE TIMBRES PARA FACTURAS =====================================
===================================================================================================== */

// =============== GET OBTENER INSTANCIAS DE TIMBRES DE FACTURACION ====================
$router->map('GET', "$entidad/instancias/kubotix/timbres/", function () {
    global $database, $INSTANCIA;

    $busqueda = $_REQUEST["busqueda"];
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    $where = [
                "TBL_KUBOTIX_FACTURACION_TIMBRES.ARCHIVADO" => 0,
    ];

    if ($busqueda != 'null' && $busqueda != '') 
    {
        $where["OR"] = 
                [
                    "TBL_SUPERADMIN_INSTANCIAS.ID[~]" => $busqueda,    
                    "TBL_SUPERADMIN_INSTANCIAS.NOMBRE[~]" => $busqueda,
                    "TBL_SUPERADMIN_INSTANCIAS.TITULO[~]" => $busqueda,
                ];
    }

    if ($pagina != 'null' && $registros_pagina != '') {
        $where["LIMIT"] = [(($pagina - 1) * $registros_pagina), $registros_pagina];
    }

    $respuesta = $database->action(function($database)use( $INSTANCIA, $where, &$codigo_error, &$mensaje_error, &$data)
    { 
        $data = $database -> select("TBL_KUBOTIX_FACTURACION_TIMBRES",
                                    [
                                        "[><]TBL_SUPERADMIN_INSTANCIAS" => ["TBL_KUBOTIX_FACTURACION_TIMBRES.ID_INSTANCIA" => "ID"]
                                    ],
                                    [
                                        "TBL_KUBOTIX_FACTURACION_TIMBRES.ID",
                                        "TBL_KUBOTIX_FACTURACION_TIMBRES.CANTIDAD_TIMBRADOS",
                                        "TBL_SUPERADMIN_INSTANCIAS.ID(ID_INSTANCIA)",     
                                        "TBL_SUPERADMIN_INSTANCIAS.NOMBRE",
                                        "TBL_SUPERADMIN_INSTANCIAS.TITULO",
                                        "TBL_SUPERADMIN_INSTANCIAS.TIPO"
                                    ],
                                    $where
        );

        $error_info=$database->error();
        if($error_info[2])
        {
            $codigo_error = $error_info [1];
            $mensaje_error = $error_info[2];
            return false;
        }

        return true;
    },true);

    if($respuesta)
    {
        $response = [
            "response" => "success",
            "data" => $data,
            "total" => count($data),
        ];
    }
    else 
    {
        $response = [
            "response" => "error",
            "title" => "Error al intentar obtener la lista de isntancias con timbrado",
            "message" => "No se pudieron encontrar la lista de instancias con timbrado <br><b> CODIGO: " . $codigo_error . "</b><br><b> MENSAJE: " . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
        ];
    }

    print_r(json_encode($response));

}, $entidad . "_get_facturacion_timbres");


// =============== POST EDITAR TIMBRES DE FACTURACION ====================
$router->map('POST', "$entidad/instancias/kubotix/asignar_timbres/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $timbres = file_get_contents('php://input');
    $timbres = json_decode($timbres, true);

    $INSTANCIA_SELECCIONADA = $timbres["INSTANCIA_SELECCIONADA"];
    $TIMBRES_NUEVOS = $timbres["TIMBRES_NUEVOS"];
    $respuesta = $database->action(function($database)use( $MOVIMIENTO, $TIMBRES_NUEVOS, $INSTANCIA_SELECCIONADA, &$codigo_error, &$mensaje_error)
    { 
        if($TIMBRES_NUEVOS <= 0)
        {
            $codigo_error = "SOP-000015";
            $mensaje_error = "Solo pueden sumarse timbres en esta función";
            return false;
        }

        $instancia_timbres_bd = $database->get("TBL_KUBOTIX_FACTURACION_TIMBRES", "*",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA_SELECCIONADA,
                                                    "ARCHIVADO" => 0
                                                ]
        );
        $error_info=$database->error();
        if($error_info[2])
        {
            $codigo_error = $error_info [1];
            $mensaje_error = $error_info[2];
            return false;
        }

        if(!$instancia_timbres_bd)
        {
            $codigo_error = "SOP-000014";
            $mensaje_error = "No se encontró una configuración para timbres, contactar al administrador";
            return false;
        }

        $timbres_anteriores = $instancia_timbres_bd["CANTIDAD_TIMBRADOS"];
        $database->update("TBL_KUBOTIX_FACTURACION_TIMBRES", 
                                [
                                    "CANTIDAD_TIMBRADOS" => $TIMBRES_NUEVOS + $timbres_anteriores,
                                ], 
                                [
                                    "ID" => $instancia_timbres_bd["ID"]
                                ]
        );
        $error_info=$database->error();
        if($error_info[2])
        {
            $codigo_error = $error_info [1];
            $mensaje_error = $error_info[2];
            return false;
        }

        $instancia_timbres_bd = $database->get("TBL_KUBOTIX_FACTURACION_TIMBRES", "*",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA_SELECCIONADA,
                                                    "ARCHIVADO" => 0
                                                ]
        );
        $error_info=$database->error();
        if($error_info[2])
        {
            $codigo_error = $error_info [1];
            $mensaje_error = $error_info[2];
            return false;
        }
        $data = $database->insert("TBL_KUBOTIX_FACTURACION_TIMBRES_BITACORA", 
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA_SELECCIONADA,
                                        "ID_TIMBRADO" =>$instancia_timbres_bd["ID"],
                                        "TIMBRES_ANTERIORES" => $timbres_anteriores,
                                        "TIMBRES_NUEVOS" => $instancia_timbres_bd["CANTIDAD_TIMBRADOS"],
                                        "TIMBRES_MOVIMIENTO" => $instancia_timbres_bd["CANTIDAD_TIMBRADOS"] - $timbres_anteriores,
                                        "TIPO_MOVIMIENTO" => "RECARGA"
                                    ]
        );
        $error_info=$database->error();
        if($error_info[2])
        {
            $codigo_error = $error_info [1];
            $mensaje_error = $error_info[2];
            return false;
        }

        

        return true;
    },true);

    if($respuesta)
    {
        $response = [
            "response" => "success",
            "data" => $data,
        ];
    }
    else 
    {
        $response = [
            "response" => "error",
            "title" => "Error al agregar la camtidad de timbres asignados",
            "message" => "No se pudieron agregar la camtidad de timbres asignados <br><b> CODIGO: " . $codigo_error . "</b><br><b> MENSAJE: " . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
        ];
    }

    print_r(json_encode($response));

}, $entidad . "_get_facturacion_asignar_timbres");


?>