<?php
// =============== RUTA DE SERVICIOS ==================
$entidad = "private/dabar";

// ================== CÓDIGOS DE ERROR ==================

// NDC-000001: Parámetro faltante
// NDC-000002: Datos no encontrados
// BDC-000013: Error en consulta SQL

// ================== FUNCIÓN HELPER PARA HISTORIAL ==================

function obtener_status_orden($status_web)
{
    $ordenes = [
        "REVISION DE INVENTARIO" => 1,
        "EN REVISION" => 2,
        "REVISADO" => 3,
        "PREPARACIÓN DE PEDIDO" => 4,
        "EMPACADO" => 5,
        "ENVIADO" => 6,
        "COMPLETADO" => 7,
        "INCOMPLETO" => 8
    ];
    return isset($ordenes[$status_web]) ? $ordenes[$status_web] : 0;
}

function registrar_historial_status($database, $INSTANCIA, $ID_PEDIDO, $STATUS_WEB, $USUARIO)
{
    $status_orden = obtener_status_orden($STATUS_WEB);
    if($status_orden == 0)
    {
        return false;
    }

    $insert_historial = $database->insert("TBL_CUSTOM_DABAR_PEDIDOS_HISTORIAL",
        [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID_PEDIDO" => $ID_PEDIDO,
            "STATUS_WEB" => $STATUS_WEB,
            "STATUS_ORDEN" => $status_orden,
            "ARCHIVADO" => 0,
            "USUARIO_CREACION" => $USUARIO
        ]
    );

    $error_info = $database->error();
    if($error_info[2])
    {
        return false;
    }

    return true;
}

// =============== GET ALL PEDIDOS ==================
$router->map('GET', "private/dabar/pedidos/obtener_pedidos/", function () {
    global $database, $INSTANCIA;

    $mensaje_error = "";
    $codigo_error = "";
    $tipo_error = "";

    $busqueda = $_REQUEST["busqueda"] ?? null;
    $filtroStatus = $_REQUEST["status"] ?? null;
    $pagina = isset($_REQUEST["pagina"]) ? (int) $_REQUEST["pagina"] : 1;

    $limite_por_status = 6;
    $limite_total = 18;
    $limite = empty($filtroStatus) ? $limite_por_status : $limite_total;
    $offset = ($pagina - 1) * $limite;

    $respuesta = $database->action(function ($database) use (&$INSTANCIA, &$mensaje_error, &$codigo_error, &$tipo_error, &$busqueda, &$where_total, &$where, &$filtroStatus, $offset, $limite, $limite_por_status) {

        $where = [
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0,
            "FECHA[>=]" => "2025-11-01"
        ];

        if (!empty($busqueda)) {
            $where["OR"] = [
                "ID[~]" => "%$busqueda%",
                "NOMBRE_CLIENTE[~]" => "%$busqueda%",
                "DIRECCION[~]" => "%$busqueda%",
                "STATUS[~]" => "%$busqueda%"
            ];
        }

        $where_total = $where;
        if (!empty($filtroStatus)) {
            $where_total["STATUS"] = $filtroStatus;
        }

        $total = $database->count("TBL_CUSTOM_DABAR_PEDIDOS", "ID", $where_total);

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BDC-000013";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $pedidos = [];

        if (!empty($filtroStatus)) {
            $where["STATUS"] = $filtroStatus;
            $pedidos = $database->select(
                "TBL_CUSTOM_DABAR_PEDIDOS",
                "*",
                [
                    "AND" => $where,
                    "LIMIT" => [$offset, $limite]
                ]
            );
        } else {
            $pedidos_por_status = ["SURTIDO", "PROCESADO", "ENVIADO"];
            foreach ($pedidos_por_status as $status) {
                $where["STATUS"] = $status;
                $pedidos_status = $database->select(
                    "TBL_CUSTOM_DABAR_PEDIDOS",
                    "*",
                    [
                        "AND" => $where,
                        "LIMIT" => [$offset, $limite_por_status]
                    ]
                );

                $pedidos = array_merge($pedidos, $pedidos_status);
            }
        }

        foreach ($pedidos as $index => $pedido) {
            $productos = $database->select(
                "TBL_CUSTOM_DABAR_PEDIDO_PRODUCTOS",
                "*",
                [
                    "ID_PEDIDO" => $pedido["ID"],
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ARCHIVADO" => 0
                ]
            );

            $pedidos[$index]["PRODUCTOS"] = $productos;
        }

        return ["pedidos" => $pedidos, "total" => $total];
    }, true);

    if (!$mensaje_error) {
        $response = [
            "response" => "success",
            "data" => $respuesta["pedidos"],
            "total" => $respuesta["total"],
            "pagina" => $pagina,
            "paginas" => ($respuesta["total"] > 0) ? ceil($respuesta["total"] / $limite) : 1
        ];
    } else {
        $response = [
            "response" => "error",
            "title" => "Error al obtener los pedidos",
            "message" => "No se pudieron obtener los pedidos.<br><b>CÓDIGO: </b>" . $codigo_error . "<br><b>MENSAJE: </b>" . $mensaje_error
        ];
    }

    print_r(json_encode($response));
}, $entidad . "_dabar_get_pedidos_all");

// =============== POST MARCAR PEDIDO COMO LISTO ==================
$router->map('POST', "$entidad/pedidos/marcar_como_listo/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    $nuevo_status = "";

    $data = json_decode(file_get_contents("php://input"), true);

    $ID = $data['ID'] ?? null;
    $NOTA = $data['NOTA'] ?? null;
    $PRODUCTOS = $data['PRODUCTOS'] ?? [];

    $respuesta = $database->action(function ($database) use (&$INSTANCIA, &$USUARIO, $ID, $NOTA, $PRODUCTOS, &$codigo_error, &$mensaje_error, &$tipo_error, &$nuevo_status) {
        if (!$ID) {
            $codigo_error = "NDC-000001";
            $mensaje_error = "ID de pedido no proporcionado";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }

        $todos_seleccionados = count($PRODUCTOS) > 0 && array_reduce($PRODUCTOS, function ($carry, $prod) {
            return $carry && (isset($prod['checked']) && filter_var($prod['checked'], FILTER_VALIDATE_BOOLEAN));
        }, true);

        $pedido_actual = $database->get(
            "TBL_CUSTOM_DABAR_PEDIDOS",
            "STATUS",
            [
                "ID" => $ID,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]
        );


        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BDC-000013";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $nuevo_status = $todos_seleccionados ? (($pedido_actual === "PROCESADO") ? "ENVIADO" : "PROCESADO") : "SURTIDO";

        $actualizar = $database->update(
            "TBL_CUSTOM_DABAR_PEDIDOS",
            [
                "NOTA" => $NOTA,
                "STATUS" => $nuevo_status,
                "USUARIO_ACTUALIZACION" => $USUARIO,
            ],
            [
                "ID" => $ID,
                "STATUS[!]" => $nuevo_status,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]
        );

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BDC-000013";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return $actualizar->rowCount() > 0;
    }, true);

    if (!$mensaje_error) {
        $response = [
            "response" => "success",
            "title" => "Pedido actualizado",
            "message" => "Pedido marcado como " . $nuevo_status . " y nota guardada"
        ];
    } else {
        $response = [
            "response" => "error",
            "title" => "Error al actualizar",
            "message" => "No se pudo actualizar el pedido.<br><b>CÓDIGO: </b>" . $codigo_error . "<br><b>MENSAJE: </b>" . $mensaje_error
        ];
    }

    print_r(json_encode($response));
}, $entidad . "_marcar_como_listo");

// =============== GET OBTENER PEDIDOS SURTIDOS ==================
$router->map('GET', "private/dabar/pedidos/obtener_pedidos_surtidos/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $mensaje_error = "";
    $codigo_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function ($database) use (&$INSTANCIA, &$USUARIO, &$mensaje_error, &$codigo_error, &$tipo_error) {

        function es_dia_habil($fecha)
        {
            $dia_semana = (int) $fecha->format('N'); // 1 = lunes, 7 = domingo
            return $dia_semana >= 1 && $dia_semana <= 5;
        }

        function siguiente_dia_habil($fecha)
        {
            do {
                $fecha->modify('+1 day');
            } while (!es_dia_habil($fecha));
            return $fecha;
        }

        $where = [
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0,
            "STATUS" => "Surtido",
            "limit" => 10
        ];

        $total = $database->count("TBL_CUSTOM_DABAR_PEDIDOS", "ID", $where);

        $pedidos = $database->select("TBL_CUSTOM_DABAR_PEDIDOS", "*", ["AND" => $where]);

        foreach ($pedidos as $index => $pedido) {
            $productos = $database->select("TBL_CUSTOM_DABAR_PEDIDO_PRODUCTOS", "*", [
                "ID_PEDIDO" => $pedido["ID"]
            ]);
            $pedidos[$index]["PRODUCTOS"] = $productos;

            $existe = $database->has("TBL_CUSTOM_DABAR_PEDIDO_WEB", [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_PEDIDO" => $pedido["ID"],
                "ARCHIVADO" => 0
            ]);

            if (!$existe) {
                $fecha_pedido = DateTime::createFromFormat('Y-m-d H:i:s', $pedido["FECHA"]);
                if (!$fecha_pedido)
                    continue;

                $hora = (int) $fecha_pedido->format('H');
                $es_habil = es_dia_habil($fecha_pedido);

                // Calcular fecha permitida de inserción
                if (!$es_habil || $hora >= 13) {
                    $fecha_permitida = siguiente_dia_habil(clone $fecha_pedido);
                } else {
                    $fecha_permitida = clone $fecha_pedido;
                }

                // Solo insertar si ya se llegó a la fecha permitida
                $hoy = new DateTime('now');
                if ($hoy->format('Y-m-d') >= $fecha_permitida->format('Y-m-d')) {
                    $database->insert("TBL_CUSTOM_DABAR_PEDIDO_WEB", [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_PEDIDO" => $pedido["ID"],
                        "STATUS_WEB" => "REVISION DE INVENTARIO",
                        "FECHA_CREACION" => date("Y-m-d H:i:s"),
                        "USUARIO_CREACION" => $USUARIO,
                        "USUARIO_ACTUALIZACION" => $USUARIO,
                        "ARCHIVADO" => 0
                    ]);

                    $error_info = $database->error();
                    if ($error_info[2]) {
                        $codigo_error = "BDC-000014";
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }

                    $historial_registrado = registrar_historial_status($database, $INSTANCIA, $pedido["ID"], "REVISION DE INVENTARIO", $USUARIO);
                    if(!$historial_registrado)
                    {
                        $error_info = $database->error();
                        $codigo_error = "BDC-000030 | " . $error_info[1];
                        $mensaje_error = "Error al registrar historial: " . ($error_info[2] ?? "Error desconocido");
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }
                }
            }
        }

        return ["pedidos" => $pedidos, "total" => $total];
    }, true);

    if (!$mensaje_error) {
        $response = [
            "response" => "success",
            "data" => $respuesta["pedidos"],
            "total" => $respuesta["total"]
        ];
    } else {
        $response = [
            "response" => "error",
            "title" => "Error al obtener los pedidos",
            "message" => "No se pudieron obtener los pedidos.<br><b>CÓDIGO: </b>" . $codigo_error . "<br><b>MENSAJE: </b>" . $mensaje_error
        ];
    }

    echo json_encode($response);
}, "private_dabar_dabar_get_pedidos_surtidos");

// =============== GET OBTENER PEDIDOS WEB ==================
$router->map('GET', "private/dabar/pedidos/obtener_pedidos_web/", function () {
    global $database, $INSTANCIA;

    $pagina = isset($_REQUEST["pagina"]) ? max(1, (int) $_REQUEST["pagina"]) : 1;
    $filtro_status = $_REQUEST["status"] ?? null;
    $limite_por_status = isset($_REQUEST["limite"]) ? (int) $_REQUEST["limite"] : 3;
    $busqueda = $_REQUEST["busqueda"] ?? null;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $statuses = ["REVISION DE INVENTARIO", "PREPARACIÓN DE PEDIDO", "ENVIADO", "INCOMPLETO"];
    $statuses_filtrar = $filtro_status ? [$filtro_status] : $statuses;

    $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $statuses_filtrar, $pagina, $limite_por_status, $busqueda, &$pedidos_data, &$totales) {
        $pedidos_finales = [];
        $productos_por_pedido = [];
        $totales = [];

        foreach ($statuses_filtrar as $status) {
            $offset = ($pagina - 1) * $limite_por_status;
            $es_revision_o_incompleto = ($status === 'REVISION DE INVENTARIO' || $status === 'INCOMPLETO');
            $prefijo_folio = $es_revision_o_incompleto ? 'PD%' : 'DA%';

            $sql_where = "w.ID_INSTANCIA = :instancia 
                AND w.ARCHIVADO = 0 
                AND w.STATUS_WEB = :status
                AND p.ARCHIVADO = 0 
                AND p.ID_INSTANCIA = :instancia2
                AND p.FOLIO_MICROSIP LIKE :prefijo";

            $params = [
                ":instancia" => $INSTANCIA,
                ":instancia2" => $INSTANCIA,
                ":status" => $status,
                ":prefijo" => $prefijo_folio
            ];

            if ($busqueda) {
                $sql_where .= " AND (p.FOLIO_MICROSIP LIKE :busqueda 
                    OR p.NOMBRE_CLIENTE LIKE :busqueda 
                    OR p.CALLE LIKE :busqueda 
                    OR p.PRIORIDAD LIKE :busqueda)";
                $params[":busqueda"] = "%$busqueda%";
            }

            $sql_campos = "w.ID_PEDIDO,
                w.STATUS_WEB,
                w.CLAVE_RASTREO,
                w.FECHA_ENVIO,
                w.FECHA_CREACION,
                w.FECHA_MODIFICACION,
                w.EFICIENCIA,
                p.FOLIO_MICROSIP,
                p.NOMBRE_CLIENTE,
                p.CALLE,
                p.FECHA,
                p.PRIORIDAD,
                p.HORARIO_RECEPCION";

            if ($es_revision_o_incompleto) {
                $sql_campos .= ", p.PRECIO";
            }

            $sql_join_da = "";
            $sql_where_da = "";
            if ($es_revision_o_incompleto) {
                $sql_join_da = " LEFT JOIN TBL_CUSTOM_DABAR_PEDIDOS da ON 
                    da.NOMBRE_CLIENTE = p.NOMBRE_CLIENTE
                    AND da.PRECIO = p.PRECIO
                    AND da.FOLIO_MICROSIP LIKE 'DA%'
                    AND da.ARCHIVADO = 0
                    AND da.ID_INSTANCIA = :instancia3";
                $sql_where_da = " AND da.ID IS NULL";
                $params[":instancia3"] = $INSTANCIA;
            }

            $sql = "SELECT $sql_campos
                FROM TBL_CUSTOM_DABAR_PEDIDO_WEB w
                INNER JOIN TBL_CUSTOM_DABAR_PEDIDOS p ON w.ID_PEDIDO = p.ID
                $sql_join_da
                WHERE $sql_where $sql_where_da
                GROUP BY w.ID_PEDIDO
                ORDER BY p.FECHA ASC
                LIMIT :limite OFFSET :offset";

            $params[":limite"] = $limite_por_status;
            $params[":offset"] = $offset;

            $stmt = $database->pdo->prepare($sql);
            foreach ($params as $key => $value) {
                if ($key === ':limite' || $key === ':offset') {
                    $stmt->bindValue($key, $value, PDO::PARAM_INT);
                } else {
                    $stmt->bindValue($key, $value);
                }
            }

            if (!$stmt->execute()) {
                $error_info = $stmt->errorInfo();
                $codigo_error = "BD-000013 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach ($pedidos as $p) {
                $id = $p["ID_PEDIDO"];
                if ($id) {
                    $productos_por_pedido[$id] = [];
                }
                $pedidos_finales[] = $p;
            }

            $sql_count = "SELECT COUNT(DISTINCT w.ID_PEDIDO) as total
                FROM TBL_CUSTOM_DABAR_PEDIDO_WEB w
                INNER JOIN TBL_CUSTOM_DABAR_PEDIDOS p ON w.ID_PEDIDO = p.ID
                $sql_join_da
                WHERE $sql_where $sql_where_da";

            $stmt_count = $database->pdo->prepare($sql_count);
            foreach ($params as $key => $value) {
                if ($key !== ':limite' && $key !== ':offset') {
                    $stmt_count->bindValue($key, $value);
                }
            }

            if (!$stmt_count->execute()) {
                $error_info = $stmt_count->errorInfo();
                $codigo_error = "BD-000014 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $result = $stmt_count->fetch(PDO::FETCH_ASSOC);
            $totales[$status] = (int) $result['total'];
        }

        if (!empty($productos_por_pedido)) {
            $ids_pedidos = array_keys($productos_por_pedido);
            $placeholders = implode(',', array_fill(0, count($ids_pedidos), '?'));

            $sql_productos = "SELECT ID_PEDIDO, NOMBRE_PRODUCTO, CANTIDAD_REQUERIDA 
                FROM TBL_CUSTOM_DABAR_PEDIDO_PRODUCTOS 
                WHERE ID_PEDIDO IN ($placeholders)";

            $stmt_prod = $database->pdo->prepare($sql_productos);
            if (!$stmt_prod->execute($ids_pedidos)) {
                $error_info = $stmt_prod->errorInfo();
                $codigo_error = "BD-000015 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $productos = $stmt_prod->fetchAll(PDO::FETCH_ASSOC);

            foreach ($productos as $prod) {
                $id = $prod["ID_PEDIDO"];
                $nombre = $prod["NOMBRE_PRODUCTO"];
                $cantidad = (int) $prod["CANTIDAD_REQUERIDA"];

                if (!isset($productos_por_pedido[$id][$nombre])) {
                    $productos_por_pedido[$id][$nombre] = [
                        "NOMBRE_PRODUCTO" => $nombre,
                        "CANTIDAD_REQUERIDA" => $cantidad
                    ];
                } else {
                    $productos_por_pedido[$id][$nombre]["CANTIDAD_REQUERIDA"] += $cantidad;
                }
            }

            foreach ($productos_por_pedido as $id => $agrupados) {
                $productos_por_pedido[$id] = array_values($agrupados);
            }
        }

        foreach ($pedidos_finales as &$p) {
            $id = $p["ID_PEDIDO"];
            $p["PRODUCTOS"] = $productos_por_pedido[$id] ?? [];

            if (!empty($p["FECHA_ENVIO"])) {
                $fecha_dt = DateTime::createFromFormat('Y-m-d', $p["FECHA_ENVIO"]);
                if ($fecha_dt) {
                    $p["FECHA_ENVIO"] = $fecha_dt->format('d/m/Y');
                }
            }
        }

        $pedidos_data = $pedidos_finales;
        return true;
    }, true);

    if (!$mensaje_error) {
        $paginas_totales = empty($totales) ? 1 : max(array_map(function ($total) use ($limite_por_status) {
            return $total > 0 ? ceil($total / $limite_por_status) : 1;
        }, $totales));

        $response = [
            "response" => "success",
            "title" => "¡Datos obtenidos correctamente!",
            "message" => "Se han obtenido los pedidos web correctamente",
            "data" => $pedidos_data,
            "totales" => $totales,
            "pagina" => $pagina,
            "paginas" => $paginas_totales
        ];
    } else {
        $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA) {
            $database->insert(
                "TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "GET::/pedidos/obtener_pedidos_web/",
                    "UBICACION_ARCHIVO" => "dabar.php",
                    "USUARIO_INCIDENCIA" => 0
                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $id_error = $database->id();
            return true;
        }, true);

        if ($respuesta_log_errores) {
            $response = [
                "response" => "error",
                "title" => "No se pudo obtener la información",
                "message" => "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
            ];
        } else {
            $response = [
                "response" => "error",
                "title" => "No se pudo obtener la información",
                "message" => "No se pudo obtener la información. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        }
    }

    print_r(json_encode($response));
}, "private_dabar_obtener_pedidos_web");
// =============== POST PARA STATUS DE ENVIO WEB ==================
$router->map('POST', "private/dabar/pedidos/cambiar_status_web/", function () {
    global $database, $INSTANCIA, $USUARIO;

    header('Content-Type: application/json');
    $data = json_decode(file_get_contents("php://input"), true);
    $ID_PEDIDO = $data["ID_PEDIDO"] ?? null;
    $NUEVO_STATUS = $data["NUEVO_STATUS"] ?? null;

    $mensaje_error = "";
    $codigo_error = "";
    $tipo_error = "";
    $reemplazo_realizado = false;

    $respuesta = $database->action(function ($database) use (&$INSTANCIA, &$USUARIO, &$mensaje_error, &$codigo_error, &$tipo_error, &$reemplazo_realizado, &$ID_PEDIDO, $NUEVO_STATUS) {
        if (empty($ID_PEDIDO) || empty($NUEVO_STATUS)) {
            $codigo_error = "NDC-000001";
            $mensaje_error = "Faltan parámetros necesarios";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }

        $pedido_actual = $database->get("TBL_CUSTOM_DABAR_PEDIDOS", "*", [
            "ID" => $ID_PEDIDO,
            "ID_INSTANCIA" => $INSTANCIA
        ]);

        if (!$pedido_actual) {
            $codigo_error = "NDC-000016";
            $mensaje_error = "Pedido no encontrado";
            $tipo_error = "PEDIDO NO ENCONTRADO";
            return false;
        }

        if ($NUEVO_STATUS === "PREPARACIÓN DE PEDIDO" && strpos($pedido_actual["FOLIO_MICROSIP"], 'PD') === 0) {
            $pedido_da = $database->get("TBL_CUSTOM_DABAR_PEDIDOS", "*", [
                "AND" => [
                    "NOMBRE_CLIENTE" => $pedido_actual["NOMBRE_CLIENTE"],
                    "PRECIO" => $pedido_actual["PRECIO"],
                    "FOLIO_MICROSIP[~]" => "DA%",
                    "ARCHIVADO" => 0,
                    "ID_INSTANCIA" => $INSTANCIA
                ]
            ]);

            if ($pedido_da) {
                $campos_actualizar = [];

                if (empty($pedido_da['PRIORIDAD']) && !empty($pedido_actual['PRIORIDAD'])) {
                    $campos_actualizar['PRIORIDAD'] = $pedido_actual['PRIORIDAD'];
                }

                if (empty($pedido_da['HORARIO_RECEPCION']) && !empty($pedido_actual['HORARIO_RECEPCION'])) {
                    $campos_actualizar['HORARIO_RECEPCION'] = $pedido_actual['HORARIO_RECEPCION'];
                }

                if (!empty($campos_actualizar)) {
                    $database->update("TBL_CUSTOM_DABAR_PEDIDOS", $campos_actualizar, [
                        "ID" => $pedido_da["ID"]
                    ]);
                }

                $database->update("TBL_CUSTOM_DABAR_PEDIDO_WEB", [
                    "ID_PEDIDO" => $pedido_da["ID"]
                ], [
                    "ID_PEDIDO" => $ID_PEDIDO,
                    "ID_INSTANCIA" => $INSTANCIA
                ]);

                $reemplazo_realizado = true;
                $ID_PEDIDO = $pedido_da["ID"];
                $pedido_actual = $pedido_da; // actualizamos la referencia
            } else {
                $codigo_error = "NDC-000019";
                $mensaje_error = "No se encontró la factura (DA) correspondiente. Asegúrese de que el pedido ha sido facturado.";
                $tipo_error = "FACTURA NO ENCONTRADA";
                return false;
            }
        }

        $actualizado_web = $database->update("TBL_CUSTOM_DABAR_PEDIDO_WEB", [
            "STATUS_WEB" => $NUEVO_STATUS,
            "FECHA_MODIFICACION" => date("Y-m-d H:i:s"),
            "USUARIO_ACTUALIZACION" => $USUARIO
        ], [
            "ID_PEDIDO" => $ID_PEDIDO,
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0
        ]);

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BDC-000013";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $historial_registrado = registrar_historial_status($database, $INSTANCIA, $ID_PEDIDO, $NUEVO_STATUS, $USUARIO);
        if(!$historial_registrado)
        {
            $error_info = $database->error();
            $codigo_error = "BDC-000028 | " . $error_info[1];
            $mensaje_error = "Error al registrar historial: " . ($error_info[2] ?? "Error desconocido");
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $estatus_custom = $NUEVO_STATUS === "ENVIADO" ? "Enviado" : $NUEVO_STATUS;

        $actualizado_custom = $database->update("TBL_CUSTOM_DABAR_PEDIDOS", [
            "STATUS" => $estatus_custom
        ], [
            "ID" => $ID_PEDIDO,
            "ID_INSTANCIA" => $INSTANCIA
        ]);

        if (!$actualizado_web && !$actualizado_custom) {
            $codigo_error = "NDC-000021";
            $mensaje_error = "No se pudo actualizar el estado del pedido.";
            $tipo_error = "ACTUALIZACIÓN FALLIDA";
            return false;
        }

        // Calcular eficiencia si el nuevo estado es ENVIADO
        if ($NUEVO_STATUS === "ENVIADO" && !empty($pedido_actual["FECHA"])) {
            $fecha_pedido = DateTime::createFromFormat('Y-m-d H:i:s', $pedido_actual["FECHA"]);

            if (!$fecha_pedido) {
                $codigo_error = "NDC-000020";
                $mensaje_error = "Formato de fecha inválido para el pedido.";
                $tipo_error = "FORMATO FECHA";
                return false;
            }

            $fecha_env = new DateTime();

            $calcularDiasHabiles = function (DateTime $inicio, DateTime $fin) {
                $dias = 0;
                $intervalo = new DateInterval('P1D');
                $periodo = new DatePeriod($inicio, $intervalo, $fin);

                foreach ($periodo as $fecha) {
                    if ((int) $fecha->format('N') <= 5) {
                        $dias++;
                    }
                }
                return $dias;
            };

            $dias_habiles = $calcularDiasHabiles($fecha_pedido, $fecha_env);
            $eficiencia = ($dias_habiles <= 3) ? "Eficiente" : "Deficiente";

            $eficiencia_actualizada = $database->update("TBL_CUSTOM_DABAR_PEDIDO_WEB", [
                "EFICIENCIA" => $eficiencia
            ], [
                "ID_PEDIDO" => $ID_PEDIDO,
                "ID_INSTANCIA" => $INSTANCIA
            ]);

            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = "BDC-000014";
                $mensaje_error = $error_info[2] . "<br>Al calcular la eficiencia del pedido.";
                $tipo_error = "CONSULTA SQL";
                return false;
            }
        }

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BDC-000013";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;
    }, true);

    if (!$mensaje_error) {
        echo json_encode([
            "response" => "success",
            "message" => $reemplazo_realizado
                ? "Pedido asociado a factura (DA) correctamente"
                : "Estado actualizado a \"$NUEVO_STATUS\""
        ]);
    } else {
        echo json_encode([
            "response" => "error",
            "message" => $mensaje_error,
            "codigo" => $codigo_error,
            "tipo" => $tipo_error
        ]);
    }
}, "private_dabar_cambiar_status_web");


// =============== GET EFICIENCIA ENVÍOS ==================
$router->map('GET', "private/dabar/pedidos/obtener_eficiencia_envios/", function () {
    global $database, $INSTANCIA;

    $mensaje_error = "";
    $codigo_error = "";
    $tipo_error = "";

    $anio = isset($_GET['anio']) ? $_GET['anio'] : date('Y');

    $respuesta = $database->action(function ($db) use (&$mensaje_error, &$codigo_error, &$tipo_error, $INSTANCIA, $anio) {
        // Validar año
        if (!is_numeric($anio)) {
            $codigo_error = "NDC-000020";
            $mensaje_error = "Año inválido";
            $tipo_error = "PARÁMETRO INVÁLIDO";
            return false;
        }

        // Consulta para obtener datos de eficiencia
        $sql = "
            SELECT 
                MONTH(STR_TO_DATE(p.FECHA, '%Y-%m-%d')) AS mes,
                w.EFICIENCIA,
                COUNT(*) AS total
            FROM TBL_CUSTOM_DABAR_PEDIDOS p
            INNER JOIN TBL_CUSTOM_DABAR_PEDIDO_WEB w ON p.ID = w.ID_PEDIDO
            WHERE 
                p.ID_INSTANCIA = :instancia
                AND p.ARCHIVADO = 0
                AND p.STATUS = 'Enviado'
                AND w.ARCHIVADO = 0
                AND w.STATUS_WEB = 'ENVIADO'
                AND p.FECHA LIKE :anio_pattern
            GROUP BY mes, w.EFICIENCIA
            ORDER BY mes ASC
        ";

        $stmt = $db->pdo->prepare($sql);
        if (!$stmt) {
            $error_info = $db->pdo->errorInfo();
            $codigo_error = "BDC-000014";
            $mensaje_error = $error_info[2];
            $tipo_error = "PREPARACIÓN SQL";
            return false;
        }

        $executed = $stmt->execute([
            ":instancia" => $INSTANCIA,
            ":anio_pattern" => "$anio%"
        ]);

        if (!$executed) {
            $error_info = $stmt->errorInfo();
            $codigo_error = "BDC-000015";
            $mensaje_error = $error_info[2];
            $tipo_error = "EJECUCIÓN SQL";
            return false;
        }

        $datos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Verificar si hay datos
        if (empty($datos)) {
            $codigo_error = "NDC-000021";
            $mensaje_error = "No se encontraron datos para el año especificado";
            $tipo_error = "DATOS NO ENCONTRADOS";
            return false;
        }

        // Estructura para todos los meses
        $meses = [
            1 => "Enero",
            2 => "Febrero",
            3 => "Marzo",
            4 => "Abril",
            5 => "Mayo",
            6 => "Junio",
            7 => "Julio",
            8 => "Agosto",
            9 => "Septiembre",
            10 => "Octubre",
            11 => "Noviembre",
            12 => "Diciembre"
        ];

        $resultado = [];
        $totales = ['Eficiente' => 0, 'Deficiente' => 0];

        // Inicializar todos los meses
        foreach ($meses as $num => $nombre) {
            $resultado[$nombre] = [
                'Eficiente' => 0,
                'Deficiente' => 0
            ];
        }

        foreach ($datos as $fila) {
            $mes_numero = (int) $fila['mes'];
            if (!isset($meses[$mes_numero]))
                continue;

            $mes_nombre = $meses[$mes_numero];
            $eficiencia = $fila['EFICIENCIA'];
            $total = (int) $fila['total'];

            $resultado[$mes_nombre][$eficiencia] = $total;
            $totales[$eficiencia] += $total;
        }

        return [
            'grafica' => $resultado,
            'totales' => $totales,
            'debug_info' => [ // Para diagnóstico
                'sql' => $sql,
                'params' => [':instancia' => $INSTANCIA, ':anio_pattern' => "$anio%"],
                'raw_data_count' => count($datos)
            ]
        ];

    }, true);

    if ($respuesta !== false && !$mensaje_error) {
        echo json_encode([
            "response" => "success",
            "data" => $respuesta
        ]);
    } else {
        $response = [
            "response" => "error",
            "title" => "Error al obtener eficiencia",
            "message" => "No se pudieron obtener los datos",
            "code" => $codigo_error ?: "UNKNOWN_ERROR",
            "details" => $mensaje_error
        ];

        // Solo en ambiente de desarrollo
        if (ENVIRONMENT === 'development') {
            $response['debug'] = [
                'error_type' => $tipo_error,
                'full_error' => $mensaje_error
            ];
        }

        echo json_encode($response);
    }
}, "private_dabar_obtener_eficiencia_envios");

// =============== GET TOTALES POR MES Y EFICIENCIA (CON FILTRO DE MES ESPECÍFICO) ==================
$router->map('GET', "private/dabar/pedidos/totales_por_mes_y_eficiencia/", function () {
    global $database, $INSTANCIA;

    $mensaje_error = "";
    $codigo_error = "";
    $tipo_error = "";
    $anio = isset($_GET['anio']) ? $_GET['anio'] : date('Y');
    $mes = isset($_GET['mes']) ? $_GET['mes'] : null; // Nuevo parámetro para mes específico

    $respuesta = $database->action(function ($db) use (&$mensaje_error, &$codigo_error, &$tipo_error, $INSTANCIA, $anio, $mes) {
        // Validar año
        if (!is_numeric($anio)) {
            $codigo_error = "NDC-000022";
            $mensaje_error = "Año inválido";
            $tipo_error = "PARÁMETRO INVÁLIDO";
            return false;
        }

        // Validar mes si fue proporcionado
        if ($mes !== null && (!is_numeric($mes) || $mes < 1 || $mes > 12)) {
            $codigo_error = "NDC-000023";
            $mensaje_error = "Mes inválido. Debe ser un número entre 1 y 12";
            $tipo_error = "PARÁMETRO INVÁLIDO";
            return false;
        }

        // Construcción base del SQL
        $sql = "
            SELECT 
                MONTH(STR_TO_DATE(p.FECHA, '%Y-%m-%d')) AS mes,
                w.EFICIENCIA,
                COUNT(*) AS total
            FROM TBL_CUSTOM_DABAR_PEDIDOS p
            INNER JOIN TBL_CUSTOM_DABAR_PEDIDO_WEB w ON p.ID = w.ID_PEDIDO
            WHERE 
                p.ID_INSTANCIA = :instancia
                AND p.ARCHIVADO = 0
                AND p.STATUS = 'Enviado'
                AND w.ARCHIVADO = 0
                AND w.STATUS_WEB = 'ENVIADO'
                AND p.FECHA LIKE :anio_pattern
        ";

        // Agregar condición para mes específico si fue proporcionado
        if ($mes !== null) {
            $sql .= " AND MONTH(STR_TO_DATE(p.FECHA, '%Y-%m-%d')) = :mes";
        }

        $sql .= " GROUP BY mes, w.EFICIENCIA ORDER BY mes ASC";

        $stmt = $db->pdo->prepare($sql);

        // Parámetros para la consulta
        $params = [
            ":instancia" => $INSTANCIA,
            ":anio_pattern" => "$anio%"
        ];

        if ($mes !== null) {
            $params[":mes"] = $mes;
        }

        if (!$stmt) {
            $error_info = $db->pdo->errorInfo();
            $codigo_error = "BDC-000016";
            $mensaje_error = $error_info[2];
            $tipo_error = "PREPARACIÓN SQL";
            return false;
        }

        $executed = $stmt->execute($params);

        if (!$executed) {
            $error_info = $stmt->errorInfo();
            $codigo_error = "BDC-000017";
            $mensaje_error = $error_info[2];
            $tipo_error = "EJECUCIÓN SQL";
            return false;
        }

        $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Si se filtró por mes específico, retornar solo ese mes
        if ($mes !== null) {
            if (empty($resultados)) {
                $meses = [
                    1 => "Enero",
                    2 => "Febrero",
                    3 => "Marzo",
                    4 => "Abril",
                    5 => "Mayo",
                    6 => "Junio",
                    7 => "Julio",
                    8 => "Agosto",
                    9 => "Septiembre",
                    10 => "Octubre",
                    11 => "Noviembre",
                    12 => "Diciembre"
                ];

                return [
                    [
                        "mes" => $meses[$mes],
                        "Eficiente" => 0,
                        "Deficiente" => 0
                    ]
                ];
            }

            $mes_nombre = date('F', mktime(0, 0, 0, $mes, 1));
            $formatted = [
                "mes" => $mes_nombre,
                "Eficiente" => 0,
                "Deficiente" => 0
            ];

            foreach ($resultados as $r) {
                if ($r['EFICIENCIA'] == 'Eficiente') {
                    $formatted['Eficiente'] = (int) $r['total'];
                } else {
                    $formatted['Deficiente'] = (int) $r['total'];
                }
            }

            return [$formatted];
        }

        // Procesamiento normal para todos los meses
        $meses = [
            1 => "Enero",
            2 => "Febrero",
            3 => "Marzo",
            4 => "Abril",
            5 => "Mayo",
            6 => "Junio",
            7 => "Julio",
            8 => "Agosto",
            9 => "Septiembre",
            10 => "Octubre",
            11 => "Noviembre",
            12 => "Diciembre"
        ];

        $eficiencias = ['Eficiente', 'Deficiente'];
        $datos = [];

        foreach ($meses as $num => $nombre) {
            $fila = ["mes" => $nombre];
            foreach ($eficiencias as $eficiencia) {
                $fila[$eficiencia] = 0;
            }
            $datos[$num] = $fila;
        }

        foreach ($resultados as $r) {
            $mes_num = (int) $r["mes"];
            $eficiencia = $r["EFICIENCIA"];
            $total = (int) $r["total"];

            if (isset($datos[$mes_num]) && in_array($eficiencia, $eficiencias)) {
                $datos[$mes_num][$eficiencia] = $total;
            }
        }

        return array_values($datos);
    }, true);

    if ($respuesta !== false && !$mensaje_error) {
        echo json_encode([
            "response" => "success",
            "data" => $respuesta
        ]);
    } else {
        $response = [
            "response" => "error",
            "title" => "Error al obtener totales por mes y eficiencia",
            "message" => "No se pudieron obtener los datos",
            "code" => $codigo_error ?: "UNKNOWN_ERROR",
            "details" => $mensaje_error
        ];

        if (ENVIRONMENT === 'development') {
            $response['debug'] = [
                'error_type' => $tipo_error,
                'full_error' => $mensaje_error
            ];
        }

        echo json_encode($response);
    }
}, "private_dabar_totales_por_mes_y_eficiencia");


// =============== GET OBTENER TOTAL ANUAL ACTUAL ==================
$router->map('GET', "private/dabar/pedidos/obtener_total_actual/", function () {
    global $database, $INSTANCIA;

    $mensaje_error = "";
    $codigo_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function ($db) use (&$INSTANCIA, &$mensaje_error, &$codigo_error, &$tipo_error) {
        // Filtro por año actual
        $year_actual = date('Y');

        $total = $db->count("TBL_CUSTOM_DABAR_PEDIDOS", "ID", [
            "AND" => [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "fecha[~]" => "$year_actual%" // FECHA tipo varchar
            ]
        ]);

        $error_info = $db->error();
        if ($error_info[2]) {
            $codigo_error = "BDC-000013";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return $total;
    }, true);

    if (!$mensaje_error) {
        echo json_encode([
            "response" => "success",
            "total" => $respuesta,
            "anio" => date('Y')
        ]);
    } else {
        echo json_encode([
            "response" => "error",
            "title" => "Error al obtener el total de pedidos del año actual",
            "message" => "No se pudo obtener la cantidad de pedidos.<br><b>CÓDIGO:</b> $codigo_error<br><b>MENSAJE:</b> $mensaje_error"
        ]);
    }
}, "private_dabar_pedidos_total_actual");

// =============== GET OBTENER TOTALES POR STATUS ANUAL ==================
$router->map('GET', "private/dabar/pedidos/obtener_totales_por_status_anual/", function () {
    global $database, $INSTANCIA;

    $mensaje_error = "";
    $codigo_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function ($db) use (&$INSTANCIA, &$mensaje_error, &$codigo_error, &$tipo_error) {
        $year_actual = date('Y');

        $sql = "
    SELECT
        MONTH(STR_TO_DATE(p.FECHA, '%Y-%m-%d')) AS mes,
        CASE
            WHEN p.STATUS = 'CANCELADO' AND p.FOLIO_MICROSIP LIKE 'DA%' THEN 'CANCELADO_FACTURACION'
            WHEN p.STATUS = 'CANCELADO' AND (p.FOLIO_MICROSIP LIKE 'PD%' OR p.FOLIO_MICROSIP REGEXP '^[0-9]') THEN 'CANCELADO_PEDIDO'
            ELSE p.STATUS
        END AS STATUS,
        COUNT(*) AS total
    FROM TBL_CUSTOM_DABAR_PEDIDOS p
    WHERE p.ID_INSTANCIA = :instancia
        AND p.ARCHIVADO = 0
        AND p.FECHA LIKE :anio
    GROUP BY mes, STATUS
    ORDER BY mes ASC
    ";

        $stmt = $db->pdo->prepare($sql);
        $stmt->execute([
            ":instancia" => $INSTANCIA,
            ":anio" => date('Y') . '%'
        ]);

        $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return $resultados;
    }, true);

    if (!$mensaje_error) {
        echo json_encode([
            "response" => "success",
            "data" => $respuesta
        ]);
    } else {
        echo json_encode([
            "response" => "error",
            "title" => "Error al obtener totales por status",
            "message" => "No se pudieron obtener los totales.<br><b>CÓDIGO: </b>" . $codigo_error . "<br><b>MENSAJE: </b>" . $mensaje_error
        ]);
    }
}, "private_dabar_pedidos_totales_status_anual");

// =============== GET TOTALES POR MES Y STATUS ==================
$router->map('GET', "private/dabar/pedidos/totales_por_mes_y_status/", function () {
    global $database, $INSTANCIA;

    $mensaje_error = "";
    $codigo_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function ($db) use (&$mensaje_error, &$codigo_error, &$tipo_error, $INSTANCIA) {
        $year = date("Y");

        $sql = "
    SELECT
        MONTH(STR_TO_DATE(p.FECHA, '%Y-%m-%d')) AS mes,
        CASE
            WHEN p.STATUS = 'CANCELADO' AND p.FOLIO_MICROSIP LIKE 'DA%' THEN 'CANCELADO_FACTURACION'
            WHEN p.STATUS = 'CANCELADO' AND (p.FOLIO_MICROSIP LIKE 'PD%' OR p.FOLIO_MICROSIP REGEXP '^[0-9]') THEN 'CANCELADO_PEDIDO'
            ELSE p.STATUS
        END AS STATUS,
        COUNT(*) AS total
    FROM TBL_CUSTOM_DABAR_PEDIDOS p
    WHERE p.ID_INSTANCIA = :instancia
        AND p.ARCHIVADO = 0
        AND p.FECHA LIKE :anio
    GROUP BY mes, STATUS
    ORDER BY mes ASC
    ";

        $stmt = $db->pdo->prepare($sql);
        $stmt->execute([
            ":instancia" => $INSTANCIA,
            ":anio" => date('Y') . '%'
        ]);

        $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $error_info = $db->error();
        if ($error_info[2]) {
            $codigo_error = "BDC-000013";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        // Inicializar estructura de datos
        $meses = [
            1 => "Enero",
            2 => "Febrero",
            3 => "Marzo",
            4 => "Abril",
            5 => "Mayo",
            6 => "Junio",
            7 => "Julio",
            8 => "Agosto",
            9 => "Septiembre",
            10 => "Octubre",
            11 => "Noviembre",
            12 => "Diciembre"
        ];

        $statuses = ['Cotizacion', 'Enviado', 'Pedido', 'Surtido', 'Facturado', 'Devolucion', 'CANCELADO_PEDIDO', 'CANCELADO_FACTURACION'];
        $datos = [];

        foreach ($meses as $num => $nombre) {
            $fila = ["mes" => $nombre];
            foreach ($statuses as $status) {
                $fila[$status] = 0;
            }
            $datos[$num] = $fila;
        }

        // Rellenar con datos reales
        foreach ($resultados as $r) {
            $mes_num = (int) $r["mes"];
            $status = $r["STATUS"];
            $total = (int) $r["total"];
            $datos[$mes_num][$status] = $total;
        }

        return array_values($datos);
    }, true);

    if (!$mensaje_error) {
        echo json_encode([
            "response" => "success",
            "data" => $respuesta
        ]);
    } else {
        echo json_encode([
            "response" => "error",
            "title" => "Error al obtener datos por mes",
            "message" => "<b>CÓDIGO:</b> $codigo_error<br><b>MENSAJE:</b> $mensaje_error"
        ]);
    }
}, "private_dabar_totales_por_mes_y_status");

// =============== GET STATUS PEDIDOS ==================
$router->map('GET', "$entidad/status_pedidos/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = '';
    $mensaje_error = '';
    $tipo_error = '';
    $data = [];

    $respuesta = $database->action(function ($db) use (&$codigo_error, &$mensaje_error, &$tipo_error, &$data, $INSTANCIA) {

        $status_list = $db->select('TBL_CUSTOM_DABAR_PEDIDOS', [
            'STATUS'
        ], [
            'AND' => [
                'ID_INSTANCIA' => $INSTANCIA,
                'ARCHIVADO' => 0
            ],
            'GROUP' => ['STATUS'],
            'ORDER' => ['STATUS' => 'ASC']
        ]);

        $error_info = $db->error();
        if ($error_info[2]) {
            $codigo_error = 'BDC-000201';
            $mensaje_error = $error_info[2];
            $tipo_error = 'CONSULTA SQL';
            return false;
        }

        $data = array_values(array_filter(array_column($status_list, 'STATUS'), function ($v) {
            return !empty($v);
        }));

        return true;
    }, true);

    if ($respuesta && !$mensaje_error) {
        echo json_encode([
            'response' => 'success',
            'title' => 'Lista de estatus de pedidos',
            'message' => 'Consulta realizada correctamente.',
            'data' => $data
        ]);
        return;
    }

    echo json_encode([
        'response' => 'error',
        'title' => 'Error al consultar estatus',
        'message' => $mensaje_error ?: 'No fue posible obtener los estatus.',
        'codigo_error' => $codigo_error,
        'data' => []
    ]);
}, $entidad . '_get_status_pedidos');


// =============== GET ALL PEDIDOS ==================
$router->map('GET', "$entidad/obten_pedidos/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $busqueda = isset($_REQUEST['busqueda']) ? trim((string)$_REQUEST['busqueda']) : '';

    $status_raw = isset($_REQUEST['status']) ? $_REQUEST['status'] : null;
    $status_array = [];

    if(is_array($status_raw))
    {
        $status_array = array_values(array_filter(array_map('strval', $status_raw)));
    }
    elseif(is_string($status_raw) && trim($status_raw) !== '')
    {
        $status_array = array_values(array_filter(array_map('trim', explode(',', $status_raw))));
    }

    $tipo_folio = isset($_REQUEST['categoria']) ? strtoupper(trim((string)$_REQUEST['categoria'])) : '';

    $prioridad = isset($_REQUEST['prioridad']) ? strtoupper(trim((string)$_REQUEST['prioridad'])) : '';

    if($prioridad === '' && isset($_REQUEST['almacen']))
    {
        $prioridad = strtoupper(trim((string)$_REQUEST['almacen']));
    }

    $pagina = isset($_REQUEST['pagina']) ? (int)$_REQUEST['pagina'] : 1;
    $limite_total = isset($_REQUEST['registros_pagina']) ? (int)$_REQUEST['registros_pagina'] : 18;

    if($pagina < 1)
    {
        $pagina = 1;
    }
    if($limite_total < 1)
    {
        $limite_total = 18;
    }

    $offset = ($pagina - 1) * $limite_total;

    $respuesta = $database->action(function ($db) use (&$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $busqueda, $status_array, $tipo_folio, $prioridad, $offset, $limite_total)
    {
        $where = [];
        $params = [];

        $where[] = "p.ID_INSTANCIA = :instancia";
        $params[':instancia'] = $INSTANCIA;

        $where[] = "p.ARCHIVADO = 0";

        if(!empty($status_array))
        {
            $status_clauses = [];

            foreach($status_array as $i => $st)
            {
                $label = trim((string)$st);
                if($label === '')
                {
                    continue;
                }

                $label_upper = strtoupper($label);
                $label_upper = strtr($label_upper, [
                    'Á' => 'A',
                    'É' => 'E',
                    'Í' => 'I',
                    'Ó' => 'O',
                    'Ú' => 'U'
                ]);

                switch ($label_upper)
                {
                    case 'COTIZACION':
                        $status_clauses[] = "(p.FOLIO_MICROSIP LIKE 'CD%')";
                        break;

                    case 'EN PREPARACION':
                        $status_clauses[] = "(p.FOLIO_MICROSIP LIKE 'PD%' AND UPPER(p.STATUS) = 'PENDIENTE')";
                        break;

                    case 'SURTIDO':
                        $status_clauses[] = "(UPPER(p.STATUS) = 'SURTIDO')";
                        break;

                    case 'FACTURADO':
                        $status_clauses[] = "(
                            p.FOLIO_MICROSIP LIKE 'DA%'
                            AND NOT EXISTS (
                                SELECT 1
                                FROM TBL_CUSTOM_DABAR_PEDIDO_WEB w
                                WHERE w.ID_PEDIDO = p.ID
                                  AND w.ID_INSTANCIA = p.ID_INSTANCIA
                                  AND w.ARCHIVADO = 0
                                  AND w.ID = (
                                      SELECT MAX(w2.ID)
                                      FROM TBL_CUSTOM_DABAR_PEDIDO_WEB w2
                                      WHERE w2.ID_PEDIDO = p.ID
                                        AND w2.ID_INSTANCIA = p.ID_INSTANCIA
                                        AND w2.ARCHIVADO = 0
                                  )
                                  AND UPPER(w.STATUS_WEB) IN ('EMPACADO','ENVIADO')
                            )
                        )";
                        break;

                    case 'EMPACADO':
                        $status_clauses[] = "(
                            p.FOLIO_MICROSIP LIKE 'DA%'
                            AND EXISTS (
                                SELECT 1
                                FROM TBL_CUSTOM_DABAR_PEDIDO_WEB w
                                WHERE w.ID_PEDIDO = p.ID
                                  AND w.ID_INSTANCIA = p.ID_INSTANCIA
                                  AND w.ARCHIVADO = 0
                                  AND w.ID = (
                                      SELECT MAX(w2.ID)
                                      FROM TBL_CUSTOM_DABAR_PEDIDO_WEB w2
                                      WHERE w2.ID_PEDIDO = p.ID
                                        AND w2.ID_INSTANCIA = p.ID_INSTANCIA
                                        AND w2.ARCHIVADO = 0
                                  )
                                  AND UPPER(w.STATUS_WEB) = 'EMPACADO'
                            )
                        )";
                        break;

                    case 'ENVIADO':
                        $status_clauses[] = "(
                            p.FOLIO_MICROSIP LIKE 'DA%'
                            AND EXISTS (
                                SELECT 1
                                FROM TBL_CUSTOM_DABAR_PEDIDO_WEB w
                                WHERE w.ID_PEDIDO = p.ID
                                  AND w.ID_INSTANCIA = p.ID_INSTANCIA
                                  AND w.ARCHIVADO = 0
                                  AND w.ID = (
                                      SELECT MAX(w2.ID)
                                      FROM TBL_CUSTOM_DABAR_PEDIDO_WEB w2
                                      WHERE w2.ID_PEDIDO = p.ID
                                        AND w2.ID_INSTANCIA = p.ID_INSTANCIA
                                        AND w2.ARCHIVADO = 0
                                  )
                                  AND UPPER(w.STATUS_WEB) = 'ENVIADO'
                            )
                        )";
                        break;

                    default:
                        // Fallback: STATUS crudo
                        $key = ":st{$i}";
                        $params[$key] = $label;
                        $status_clauses[] = "p.STATUS = $key";
                        break;
                }
            }

            if(!empty($status_clauses))
            {
                $where[] = "(" . implode(' OR ', $status_clauses) . ")";
            }
        }

        $prefijos_validos = ['CD', 'PD', 'DA', 'NC'];
        if($tipo_folio !== '' && in_array($tipo_folio, $prefijos_validos, true))
        {
            $where[] = "p.FOLIO_MICROSIP LIKE :prefix_folio";
            $params[':prefix_folio'] = $tipo_folio . '%';
        }

        $prioridades_validas = ['BAJA', 'ALTA', 'CRITICA', 'EXTREMA'];

        if($prioridad !== '')
        {
            $prioridad_upper = strtr($prioridad, [
                'Á' => 'A',
                'É' => 'E',
                'Í' => 'I',
                'Ó' => 'O',
                'Ú' => 'U'
            ]);

            switch ($prioridad_upper)
            {
                case 'ENVIADO':
                    $where[] = "(
                        p.FOLIO_MICROSIP LIKE 'DA%'
                        AND EXISTS (
                            SELECT 1
                            FROM TBL_CUSTOM_DABAR_PEDIDO_WEB w
                            WHERE w.ID_PEDIDO = p.ID
                              AND w.ID_INSTANCIA = p.ID_INSTANCIA
                              AND w.ARCHIVADO = 0
                              AND w.ID = (
                                  SELECT MAX(w2.ID)
                                  FROM TBL_CUSTOM_DABAR_PEDIDO_WEB w2
                                  WHERE w2.ID_PEDIDO = p.ID
                                    AND w2.ID_INSTANCIA = p.ID_INSTANCIA
                                    AND w2.ARCHIVADO = 0
                              )
                              AND UPPER(w.STATUS_WEB) = 'ENVIADO'
                        )
                    )";
                    break;

                case 'BAJA':
                case 'ALTA':
                case 'CRITICA':
                case 'EXTREMA':
                    $where[] = "p.PRIORIDAD = :prioridad";
                    $params[':prioridad'] = $prioridad_upper;
                    break;

                default:
                    break;
            }
        }

        if($busqueda !== '')
        {
            $where[] = "(CAST(p.ID AS CHAR)  LIKE :q
                            OR p.FOLIO_MICROSIP LIKE :q
                            OR p.NOMBRE_CLIENTE LIKE :q
                            OR p.DIRECCION      LIKE :q
                            OR p.STATUS         LIKE :q
                        )";
            $params[':q'] = '%' . $busqueda . '%';
        }

        $where_sql = implode(' AND ', $where);

        $count_sql = "SELECT COUNT(*) AS total
                        FROM TBL_CUSTOM_DABAR_PEDIDOS p
                        WHERE $where_sql";

        $stmt_count = $db->query($count_sql, $params);
        if(!$stmt_count)
        {
            $error_info = $db->error();
            $codigo_error = 'BDC-0001';
            $mensaje_error = isset($error_info[2]) ? $error_info[2] : 'Error al contar pedidos';
            $tipo_error = 'database';
            return false;
        }

        $total = (int)$stmt_count->fetchColumn();

        if($tipo_folio === 'CD')
        {
            $order_sql = "
                CASE
                    WHEN UPPER(p.STATUS) = 'PENDIENTE' THEN 1
                    WHEN UPPER(p.STATUS) IN ('CERRADO','CERRADA') THEN 2
                    WHEN UPPER(p.STATUS) IN ('CANCELADO','CANCELADA') THEN 3
                    ELSE 4
                END ASC,
                p.FECHA ASC,
                p.ID ASC
            ";
        }
        else
        {
            $order_sql = "
                -- 0) Enviados hasta el final (DA con STATUS_WEB_DA = 'ENVIADO')
                CASE
                    WHEN p.FOLIO_MICROSIP LIKE 'DA%' AND UPPER(STATUS_WEB_DA) = 'ENVIADO' THEN 2
                    ELSE 1
                END ASC,

                -- 1) Regla vieja PD/SURTIDO
                CASE
                    WHEN p.FOLIO_MICROSIP LIKE 'PD%' AND UPPER(p.STATUS) = 'SURTIDO' THEN 3
                    ELSE 1
                END ASC,

                -- 2) Prioridad de negocio
                CASE
                    WHEN p.PRIORIDAD = 'EXTREMA' THEN 1
                    WHEN p.PRIORIDAD = 'CRITICA' THEN 2
                    WHEN p.PRIORIDAD = 'ALTA'    THEN 3
                    WHEN p.PRIORIDAD = 'BAJA'    THEN 4
                    ELSE 5
                END ASC,

                -- 3) Reglas adicionales antiguas (PD pendiente / DA enviado dentro del grupo)
                CASE
                    WHEN p.PRIORIDAD IN ('BAJA','ALTA','CRITICA','EXTREMA')
                         AND p.FOLIO_MICROSIP LIKE 'PD%' AND UPPER(p.STATUS) = 'PENDIENTE' THEN 1
                    WHEN p.PRIORIDAD IN ('BAJA','ALTA','CRITICA','EXTREMA')
                         AND p.FOLIO_MICROSIP LIKE 'DA%' AND UPPER(p.STATUS) = 'ENVIADO' THEN 3
                    WHEN p.PRIORIDAD IN ('BAJA','ALTA','CRITICA','EXTREMA') THEN 2
                    ELSE 4
                END ASC,

                -- 4) Orden por fecha (prioritarios cronológicos vs resto)
                CASE
                    WHEN p.PRIORIDAD IN ('BAJA','ALTA','CRITICA','EXTREMA')
                        THEN UNIX_TIMESTAMP(p.FECHA)
                    ELSE -UNIX_TIMESTAMP(p.FECHA)
                END ASC,

                p.ID ASC
            ";
        }

        $sql = "
            SELECT
                p.*,
                p.HORARIO_RECEPCION AS HORARIO_RECEPCION,
                p.FECHA AS FECHA,
                (
                    SELECT p_ant.FOLIO_MICROSIP
                    FROM TBL_CUSTOM_DABAR_PEDIDOS p_ant
                    WHERE p_ant.ID = p.ID_FOLIO_ANTERIOR
                    AND p_ant.ID_INSTANCIA = p.ID_INSTANCIA
                    AND p_ant.ARCHIVADO = 0
                    LIMIT 1
                ) AS FOLIO_ANTERIOR,
                COALESCE(
                    (
                        SELECT SUM(pp.CANTIDAD_REQUERIDA)
                        FROM TBL_CUSTOM_DABAR_PEDIDO_PRODUCTOS pp
                        WHERE pp.ID_PEDIDO = p.ID
                          AND pp.ARCHIVADO = 0
                    ),
                    (
                        SELECT SUM(pp2.CANTIDAD_REQUERIDA)
                        FROM TBL_CUSTOM_DABAR_PEDIDO_PRODUCTOS pp2
                        WHERE pp2.ID_PEDIDO = p.ID_FOLIO_ANTERIOR
                          AND pp2.ARCHIVADO = 0
                    ),
                    (
                        SELECT SUM(pp3.CANTIDAD_REQUERIDA)
                        FROM TBL_CUSTOM_DABAR_PEDIDO_PRODUCTOS pp3
                        WHERE pp3.ID_PEDIDO = (
                            SELECT p2.ID_FOLIO_ANTERIOR
                            FROM TBL_CUSTOM_DABAR_PEDIDOS p2
                            WHERE p2.ID = p.ID_FOLIO_ANTERIOR
                        )
                        AND pp3.ARCHIVADO = 0
                    ),
                    0
                ) AS PRODUCTOS_TOTAL,
                (
                    SELECT w.STATUS_WEB
                    FROM TBL_CUSTOM_DABAR_PEDIDO_WEB w
                    WHERE w.ID_PEDIDO = p.ID
                      AND w.ID_INSTANCIA = p.ID_INSTANCIA
                      AND w.ARCHIVADO = 0
                    ORDER BY w.ID DESC
                    LIMIT 1
                ) AS STATUS_WEB_DA
            FROM TBL_CUSTOM_DABAR_PEDIDOS p
            WHERE
                $where_sql
                AND p.ID = (
                    SELECT MAX(p2.ID)
                    FROM TBL_CUSTOM_DABAR_PEDIDOS p2
                    WHERE p2.FOLIO_MICROSIP = p.FOLIO_MICROSIP
                      AND p2.ID_INSTANCIA   = p.ID_INSTANCIA
                      AND p2.ARCHIVADO      = 0
                )
            ORDER BY $order_sql
            LIMIT $offset, $limite_total
        ";

        $stmt = $db->query($sql, $params);
        if(!$stmt)
        {
            $error_info = $db->error();
            $codigo_error = 'BDC-0002';
            $mensaje_error = isset($error_info[2]) ? $error_info[2] : 'Error en consulta de pedidos';
            $tipo_error = 'database';
            return false;
        }

        $pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $obtener_ultimo_folio = function ($id_pedido, $db, $INSTANCIA)
        {
            $max_iteraciones = 10;
            $iteraciones = 0;
            $id_actual = $id_pedido;
            $ultimo_folio = null;

            while($iteraciones < $max_iteraciones)
            {
                $pedido_actual = $db->get("TBL_CUSTOM_DABAR_PEDIDOS", [
                                                                            "ID",
                                                                            "FOLIO_MICROSIP",
                                                                            "ID_FOLIO_SIGUIENTE"
                                                                        ],[
                                                                            "ID" => $id_actual,
                                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                                            "ARCHIVADO" => 0
                                                                        ]
                                            );

                if(!$pedido_actual)
                {
                    break;
                }

                $ultimo_folio = $pedido_actual['FOLIO_MICROSIP'];

                if(empty($pedido_actual['ID_FOLIO_SIGUIENTE']) || (int)$pedido_actual['ID_FOLIO_SIGUIENTE'] === 0)
                {
                    break;
                }

                $id_actual = (int)$pedido_actual['ID_FOLIO_SIGUIENTE'];
                $iteraciones++;
            }

            return $ultimo_folio;
        };

        foreach($pedidos as $i => $row)
        {
            if(isset($pedidos[$i]['ARCHIVADO']))
            {
                unset($pedidos[$i]['ARCHIVADO']);
            }

            $ultimo_folio = $obtener_ultimo_folio($row['ID'], $db, $INSTANCIA);

            $folio_microsip = isset($row['FOLIO_MICROSIP']) ? strtoupper((string)$row['FOLIO_MICROSIP']) : '';
            $status_original = isset($row['STATUS']) ? strtoupper((string)$row['STATUS']) : '';
            $status_web_da = isset($row['STATUS_WEB_DA']) ? strtoupper((string)$row['STATUS_WEB_DA']) : '';

            $pedidos[$i]['STATUS_ORIGINAL'] = $row['STATUS'];
            $pedidos[$i]['HORARIO_RECEPCION'] = $row['HORARIO_RECEPCION'] ?? null;
            $pedidos[$i]['FECHA'] = $row['FECHA'] ?? null;

            $status_nuevo = $row['STATUS'];

            if($status_original === 'CANCELADA')
            {
                $status_nuevo = 'Cancelada';
            }
            else
            {
                $prefijo = substr($folio_microsip, 0, 2);

                switch ($prefijo)
                {
                    case 'CD':
                        $status_nuevo = 'Cotización';
                        break;

                    case 'PD':
                        if($status_original === 'PENDIENTE')
                        {
                            $status_nuevo = 'En preparación';
                        }
                        elseif($status_original === 'SURTIDO')
                        {
                            $status_nuevo = 'Facturado';
                        }
                        break;

                    case 'DA':
                        if($status_web_da === 'ENVIADO')
                        {
                            $status_nuevo = 'Enviado';
                        }
                        elseif($status_web_da === 'EMPACADO')
                        {
                            $status_nuevo = 'Empacado';
                        }
                        else
                        {
                            $status_nuevo = 'Facturado';
                        }
                        break;

                    default:
                        break;
                }
            }

            $pedidos[$i]['STATUS'] = $status_nuevo;
        }

        return [
                    'pedidos' => $pedidos,
                    'total' => $total
                ];
    }, true);

    if(!$respuesta)
    {
        $response = [
                        'response' => 'error',
                        'title' => 'Error al obtener pedidos',
                        'message' => $mensaje_error ?: 'No se pudieron obtener los pedidos',
                        'data' => null,
                        'codigo_error' => $codigo_error
                    ];

        print_r(json_encode($response));
        return;
    }

    $total_de_resultados = isset($respuesta['total']) ? (int)$respuesta['total'] : 0;
    $paginas = $total_de_resultados > 0 ? (int)ceil($total_de_resultados / $limite_total) : 1;

    $response = [
                    'response' => 'success',
                    'title' => 'Pedidos',
                    'message' => 'OK',
                    'data' => $respuesta['pedidos'],
                    'total_de_resultados' => $total_de_resultados,
                    'pagina' => $pagina,
                    'paginas' => $paginas
                ];

    print_r(json_encode($response));
}, $entidad . "_dabar_get_pedido_all");

// =============== GET prductos de cada pedido==================
$router->map('GET', "$entidad/pedidos_productos/", function () {
    global $database, $INSTANCIA;

    $codigo_error = '';
    $mensaje_error = '';
    $tipo_error = '';
    $data = null;

    $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    $folio = isset($_GET['folio']) ? trim((string) $_GET['folio']) : null;

    $respuesta = $database->action(function ($db) use (&$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $id, $folio, &$data) {

        $pedido_id = 0;

        if ($id > 0) {
            $pedido_id = $id;
        } else {
            if (!$folio) {
                $codigo_error = 'NDC-400';
                $mensaje_error = 'ID o folio requerido';
                $tipo_error = 'VALIDACION';
                return false;
            }
            $pedido_id = $db->get('TBL_CUSTOM_DABAR_PEDIDOS', 'ID', [
                'AND' => [
                    'ID_INSTANCIA' => $INSTANCIA,
                    'FOLIO_MICROSIP' => $folio,
                    'ARCHIVADO' => 0
                ],
                'ORDER' => ['FECHA' => 'DESC', 'ID' => 'DESC']
            ]);
            if (!$pedido_id) {
                $codigo_error = 'NDC-404';
                $mensaje_error = 'Pedido no encontrado por folio';
                $tipo_error = 'VALIDACION';
                return false;
            }
        }

        $existe = $db->has('TBL_CUSTOM_DABAR_PEDIDOS', [
            'AND' => [
                'ID' => $pedido_id,
                'ID_INSTANCIA' => $INSTANCIA,
                'ARCHIVADO' => 0
            ]
        ]);
        if (!$existe) {
            $codigo_error = 'NDC-404';
            $mensaje_error = 'Pedido no encontrado';
            $tipo_error = 'VALIDACION';
            return false;
        }

        $max_saltos = 5;
        $saltos = 0;
        $id_cursor = $pedido_id;
        $id_origen = $pedido_id;
        $folio_solicitado = $db->get('TBL_CUSTOM_DABAR_PEDIDOS', 'FOLIO_MICROSIP', ['ID' => $pedido_id]);

        while (true) {
            $productos = $db->select('TBL_CUSTOM_DABAR_PEDIDO_PRODUCTOS', '*', [
                'AND' => [
                    'ID_PEDIDO' => $id_cursor,
                    'ARCHIVADO' => 0
                ],
                'ORDER' => ['ID' => 'ASC']
            ]);

            $err = $db->error();
            if (!empty($err[2])) {
                $codigo_error = 'BDC-001';
                $mensaje_error = $err[2];
                $tipo_error = 'DATABASE';
                return false;
            }

            if ($productos && count($productos) > 0) {
                $id_origen = $id_cursor;
                $folio_origen = $db->get('TBL_CUSTOM_DABAR_PEDIDOS', 'FOLIO_MICROSIP', ['ID' => $id_origen]);

                $total_articulos = count($productos);
                $total_piezas = 0.0;
                foreach ($productos as $p) {
                    $cant = isset($p['CANTIDAD_REQUERIDA']) ? (float) $p['CANTIDAD_REQUERIDA'] : 0.0;
                    $total_piezas += $cant;
                }

                $data = [
                    'id_pedido' => $pedido_id,
                    'folio_pedido' => $folio_solicitado,
                    'id_origen_productos' => $id_origen,
                    'folio_origen_productos' => $folio_origen,
                    'id_folio_origen' => $id_origen,
                    'saltos_retroceso' => $saltos,
                    'resumen' => [
                        'total_articulos' => $total_articulos,
                        'total_piezas' => $total_piezas
                    ],
                    'productos' => $productos
                ];
                return true;
            }

            if ($saltos >= $max_saltos) {
                $data = [
                    'id_pedido' => $pedido_id,
                    'folio_pedido' => $folio_solicitado,
                    'id_origen_productos' => null,
                    'folio_origen_productos' => null,
                    'id_folio_origen' => null,
                    'saltos_retroceso' => $saltos,
                    'resumen' => [
                        'total_articulos' => 0,
                        'total_piezas' => 0
                    ],
                    'productos' => []
                ];
                return true;
            }

            $prev_id = $db->get('TBL_CUSTOM_DABAR_PEDIDOS', 'ID_FOLIO_ANTERIOR', [
                'AND' => [
                    'ID' => $id_cursor,
                    'ID_INSTANCIA' => $INSTANCIA,
                    'ARCHIVADO' => 0
                ]
            ]);

            $err = $db->error();
            if (!empty($err[2])) {
                $codigo_error = 'BDC-002';
                $mensaje_error = $err[2];
                $tipo_error = 'DATABASE';
                return false;
            }

            if (!$prev_id) {
                $data = [
                    'id_pedido' => $pedido_id,
                    'folio_pedido' => $folio_solicitado,
                    'id_origen_productos' => null,
                    'folio_origen_productos' => null,
                    'saltos_retroceso' => $saltos,
                    'resumen' => [
                        'total_articulos' => 0,
                        'total_piezas' => 0
                    ],
                    'productos' => []
                ];
                return true;
            }

            $id_cursor = (int) $prev_id;
            $saltos++;
        }
    }, true);

    if ($respuesta) {
        echo json_encode([
            'response' => 'success',
            'title' => 'Productos del pedido',
            'message' => 'OK',
            'data' => $data
        ]);
        return;
    }

    echo json_encode([
        'response' => 'error',
        'title' => 'No se pudo obtener el detalle',
        'message' => $mensaje_error ?: 'Error desconocido',
        'data' => null,
        'codigo_error' => $codigo_error
    ]);
}, $entidad . "_dabar_get_pedido_productos");



// =================== GET OBTENER TOTAL POR MES ===================
$router->map('GET', "$entidad/pedidos/obtener_total_por_mes/", function () {
    global $database, $INSTANCIA;

    $codigo_error = '';
    $mensaje_error = '';
    $tipo_error = '';
    $mes = $_GET["mes"] ?? null;

    $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, &$mes, $INSTANCIA) {

        if (!$mes) {
            $codigo_error = "NDC-000006";
            $mensaje_error = "No se ha proporcionado el mes.";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }

        $datos = $database->select("TBL_CUSTOM_DABAR_PEDIDOS", [
            "STATUS",
            "total" => $database->raw("COUNT(*)")
        ], [
            "AND" => [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "FECHA[~]" => "$mes%"
            ],
            "GROUP" => "STATUS"
        ]);

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BDC-000016 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if (!$datos) {
            $codigo_error = "NDC-000007";
            $mensaje_error = "No se encontraron pedidos en el mes especificado.";
            $tipo_error = "DATOS NO ENCONTRADOS";
            return false;
        }

        return $datos;
    }, true);

    if (!$mensaje_error) {
        $total_general = array_sum(array_column($respuesta, "total"));
        $response = [
            "response" => "success",
            "title" => "Total de pedidos obtenido",
            "total" => $total_general,
            "por_status" => $respuesta
        ];
    } else {
        $response = [
            "response" => "error",
            "title" => "Error al obtener total por mes",
            "message" => "No se pudo obtener el total. <br><b>CÓDIGO:</b> $codigo_error<br><b>MENSAJE:</b> $mensaje_error<br><b>TIPO:</b> $tipo_error"
        ];
    }

    echo json_encode($response);
}, $entidad . "_get_total_por_mes");

// =================== GET OBTENER TOTALES POR STATUS EN EL MES ===================
$router->map('GET', "$entidad/pedidos/obtener_totales_por_status_mes/", function () {
    global $database, $INSTANCIA;

    $codigo_error = '';
    $mensaje_error = '';
    $tipo_error = '';
    $mes = $_GET["mes"] ?? null;

    $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, &$mes, $INSTANCIA) {

        if (!$mes) {
            $codigo_error = "NDC-000008";
            $mensaje_error = "No se ha proporcionado el mes.";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }

        $sql = "
            SELECT
                CASE
                    WHEN STATUS = 'CANCELADO' AND FOLIO_MICROSIP LIKE 'DA%' THEN 'CANCELADO_FACTURACION'
                    WHEN STATUS = 'CANCELADO' AND (FOLIO_MICROSIP LIKE 'PD%' OR FOLIO_MICROSIP REGEXP '^[0-9]') THEN 'CANCELADO_PEDIDO'
                    ELSE STATUS
                END AS STATUS,
                COUNT(*) AS total
            FROM TBL_CUSTOM_DABAR_PEDIDOS
            WHERE ID_INSTANCIA = :instancia
              AND ARCHIVADO = 0
              AND FECHA LIKE :mes
            GROUP BY STATUS
            ORDER BY STATUS ASC
        ";

        $stmt = $database->pdo->prepare($sql);
        $stmt->execute([
            ":instancia" => $INSTANCIA,
            ":mes" => "$mes%"
        ]);

        $datos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BDC-000017 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if (!$datos) {
            $codigo_error = "NDC-000009";
            $mensaje_error = "No se encontraron pedidos agrupados por status.";
            $tipo_error = "DATOS NO ENCONTRADOS";
            return false;
        }

        return $datos;
    }, true);

    if (!$mensaje_error) {
        $response = [
            "response" => "success",
            "title" => "Totales por status obtenidos",
            "data" => $respuesta
        ];
    } else {
        $response = [
            "response" => "error",
            "title" => "Error al obtener totales por status",
            "message" => "No se pudo obtener los totales. <br><b>CÓDIGO:</b> $codigo_error<br><b>MENSAJE:</b> $mensaje_error<br><b>TIPO:</b> $tipo_error"
        ];
    }

    echo json_encode($response);
}, $entidad . "_get_totales_por_status_mes");

// =================== POST GUARDAR DATOS DE ENVÍO MODAL ENVIADOS ===================
$router->map('POST', "$entidad/pedidos/guardar_datos_envio/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $data = json_decode(file_get_contents("php://input"), true);
    $ID_PEDIDO = $data["ID_PEDIDO"] ?? null;
    $PAQUETERIA = $data["NOMBRE_PAQUETERIA"] ?? null;
    $CLAVE = $data["CLAVE_RASTREO"] ?? null;
    $FECHA = $data["FECHA_ENVIO"] ?? null;

    $mensaje_error = "";
    $codigo_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function ($database) use ($ID_PEDIDO, $PAQUETERIA, $CLAVE, $FECHA, $USUARIO, $INSTANCIA, &$mensaje_error, &$codigo_error, &$tipo_error) {
        if (!$ID_PEDIDO || !$PAQUETERIA || !$CLAVE || !$FECHA) {
            $codigo_error = "NDC-000001";
            $mensaje_error = "Faltan datos necesarios";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }

        $fecha_dt = DateTime::createFromFormat('d/m/Y', $FECHA);
        if (!$fecha_dt) {
            $codigo_error = "NDC-000010";
            $mensaje_error = "Formato de fecha inválido";
            $tipo_error = "VALIDACION DE PARAMETROS";
            return false;
        }

        $existe = $database->has("TBL_CUSTOM_DABAR_PEDIDO_WEB", [
            "ID_PEDIDO" => $ID_PEDIDO,
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0
        ]);

        if (!$existe) {
            $codigo_error = "NDC-000011";
            $mensaje_error = "No se encontró el pedido a actualizar";
            $tipo_error = "VALIDACION DE EXISTENCIA";
            return false;
        }

        $update = $database->update("TBL_CUSTOM_DABAR_PEDIDO_WEB", [
            "CLAVE_RASTREO" => $CLAVE,
            "FECHA_ENVIO" => $fecha_dt->format("Y-m-d"),
            "USUARIO_ACTUALIZACION" => $USUARIO
        ], [
            "ID_PEDIDO" => $ID_PEDIDO,
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0
        ]);

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BDC-000018";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if ($update->rowCount() == 0) {
            $codigo_error = "NDC-000012";
            $mensaje_error = "No se actualizó el pedido (ya estaba igual o no se encontró)";
            $tipo_error = "ACTUALIZACION SIN CAMBIOS";
            return false;
        }

        return true;
    }, true);

    if (!$mensaje_error) {
        echo json_encode([
            "response" => "success",
            "message" => "Datos de envío actualizados"
        ]);
    } else {
        echo json_encode([
            "response" => "error",
            "message" => "Error al actualizar envío.<br><b>CÓDIGO:</b> $codigo_error<br><b>MENSAJE:</b> $mensaje_error<br><b>TIPO:</b> $tipo_error"
        ]);
    }
}, $entidad . "_guardar_datos_envio");

// ============= GET OBTENER HISTORIAL ==========================

$router->map('GET', "$entidad/obten_historial_pedido/", function ()
{
    global $database, $INSTANCIA, $USUARIO;

    header('Content-Type: application/json; charset=utf-8');

    $codigo_error = '';
    $mensaje_error = '';
    $tipo_error = '';
    $historial_pedido = null;
    $cancelado = 0;

    $pedido_id = isset($_REQUEST['id']) ? (int)$_REQUEST['id'] : 0;
    if($pedido_id <= 0)
    {
        $response = [
                        'response' => 'error',
                        'title' => 'Solicitud inválida',
                        'message' => "Falta el parámetro 'id' o no es válido",
                        'data' => null,
                        'codigo_error' => 'NDC-0001'
                    ];

        print_r(json_encode($response, JSON_UNESCAPED_UNICODE));
        return;
    }

    $pedido_data = null;
    $response = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, &$historial_pedido, &$pedido_data, $INSTANCIA, $pedido_id, &$cancelado)
    {
        $campos_pedidos = [
                            'ID',
                            'FOLIO_MICROSIP',
                            'STATUS',
                            'FECHA',
                            'ID_FOLIO_ANTERIOR',
                            'ID_FOLIO_SIGUIENTE',
                            'ARCHIVADO',
                            'ID_INSTANCIA'
                        ];

        $get_by_id = function ($id) use ($database, $INSTANCIA, $campos_pedidos)
        {
            return $database->get('TBL_CUSTOM_DABAR_PEDIDOS', $campos_pedidos, [
                                                                                    'AND' => [
                                                                                                'ID' => (int)$id,
                                                                                                'ID_INSTANCIA' => $INSTANCIA,
                                                                                                'ARCHIVADO' => 0
                                                                                            ]
                                                                                ]);
        };

        $start = $get_by_id($pedido_id);
        if(!$start)
        {
            $codigo_error = 'NDC-0002';
            $mensaje_error = 'No se encontró el pedido indicado';
            $tipo_error = 'validacion';
            return false;
        }

        $is_prefix = function ($folio, $prefijo)
        {
            $folio_str = strtoupper((string)$folio);
            $pref = strtoupper((string)$prefijo);
            return strpos($folio_str, $pref) === 0;
        };

        $visitados = [];
        $cadena_prev = [];
        $actual = $start;
        $limite = 50;
        $cont = 0;
        while(!empty($actual['ID_FOLIO_ANTERIOR']) && $cont < $limite)
        {
            $prev_id = (int)$actual['ID_FOLIO_ANTERIOR'];
            if($prev_id <= 0 || isset($visitados[$prev_id]))
            {
                break;
            }
            $prev = $get_by_id($prev_id);
            if(!$prev)
            {
                break;
            }
            $cadena_prev[] = $prev;
            $visitados[$prev_id] = true;
            $actual = $prev;
            $cont++;
        }
        $cadena_prev = array_reverse($cadena_prev);

        $cadena_next = [];
        $actual = $start;
        $cont = 0;

        while(!empty($actual['ID_FOLIO_SIGUIENTE']) && $cont < $limite)
        {
            $next_id = (int)$actual['ID_FOLIO_SIGUIENTE'];
            if($next_id <= 0 || isset($visitados[$next_id]))
            {
                break;
            }
            $next = $get_by_id($next_id);
            if(!$next)
            {
                break;
            }
            $cadena_next[] = $next;
            $visitados[$next_id] = true;
            $actual = $next;
            $cont++;
        }

        $cadena = array_merge($cadena_prev, [$start], $cadena_next);

        $cancelado = 0;

        foreach($cadena as $row)
        {
            $status_origen = strtoupper(trim((string)$row['STATUS']));
            if($status_origen === 'CANCELADA')
            {
                $cancelado = 1;
                break;
            }
        }
        $pedido_cd = null;
        $pedido_pd = null;
        $pedido_da = null;

        foreach($cadena as $row)
        {
            $folio = (string)$row['FOLIO_MICROSIP'];

            if(!$pedido_cd && $is_prefix($folio, 'CD'))
            {
                $pedido_cd = $row;
                continue;
            }
            if(!$pedido_pd && $is_prefix($folio, 'PD'))
            {
                $pedido_pd = $row;
                continue;
            }
            if(!$pedido_da && $is_prefix($folio, 'DA'))
            {
                $pedido_da = $row;
                continue;
            }
        }

        $id_pd = $pedido_pd ? (int)$pedido_pd['ID'] : 0;
        $id_da = $pedido_da ? (int)$pedido_da['ID'] : 0;

        $revisado_row = null;
        $empacado_row = null;
        $enviado_row = null;
        $cancelado_row = null;

        $ids_historial = [];
        if($id_pd > 0)
        {
            $ids_historial[] = $id_pd;
        }
        if($id_da > 0)
        {
            $ids_historial[] = $id_da;
        }

        if(!empty($ids_historial))
        {
            $historial_rows = $database->select('TBL_CUSTOM_DABAR_PEDIDOS_HISTORIAL', [
                                                                                            'ID_PEDIDO',
                                                                                            'STATUS_WEB',
                                                                                            'STATUS_ORDEN',
                                                                                            'FECHA_CREACION'
                                                                                        ], [
                                                                                            'AND' => [
                                                                                                        'ID_PEDIDO' => $ids_historial,
                                                                                                        'ID_INSTANCIA' => $INSTANCIA,
                                                                                                        'ARCHIVADO' => 0,
                                                                                                        'STATUS_ORDEN' => [3, 5, 6]
                                                                                                    ],
                                                                                            'ORDER' => [
                                                                                                        'FECHA_CREACION' => 'ASC'
                                                                                                    ]
                                                                                        ]);

            foreach($historial_rows as $h)
            {
                $id_ped = (int)$h['ID_PEDIDO'];
                $orden = (int)$h['STATUS_ORDEN'];

                switch($orden)
                {
                    case 3:
                        if($id_ped === $id_pd && !$revisado_row)
                        {
                            $revisado_row = $h;
                        }
                        break;

                    case 5:
                        if($id_ped === $id_da && !$empacado_row)
                        {
                            $empacado_row = $h;
                        }
                        break;

                    case 6:
                        if($id_ped === $id_da && !$enviado_row)
                        {
                            $enviado_row = $h;
                        }
                        break;
                }
            }

            $pedido_web_row = null;

            if($id_da > 0 && ($empacado_row || $enviado_row))
            {
                $campos_pedido_web = [
                                        'NUM_CAJAS',
                                        'ATADOS',
                                        'PAQUETES',
                                        'PESO',
                                        'TRANSPORTE',
                                        'C_SEGURO',
                                        'FLETE',
                                        'TIPO_ENTREGA',
                                        'FOTOGRAFIA'
                                    ];

                $pedido_web_row = $database->get('TBL_CUSTOM_DABAR_PEDIDO_WEB',
                                                                [
                                                                    'NUM_CAJAS',
                                                                    'ATADOS',
                                                                    'PAQUETES',
                                                                    'PESO',
                                                                    'TRANSPORTE',
                                                                    'C_SEGURO',
                                                                    'FLETE',
                                                                    'TIPO_ENTREGA',
                                                                    'FOTOGRAFIA'
                                                                ],
                                                                [
                                                                    'AND' => [
                                                                        'ID_PEDIDO' => $id_da,
                                                                        'ID_INSTANCIA' => $INSTANCIA,
                                                                        'ARCHIVADO' => 0
                                                                    ]
                                                                ]
                                                );
            }
        }

        $steps = [
                    'cotizacion' => [
                                        'clave' => 'cotizacion',
                                        'titulo' => 'Cotización',
                                        'encontrado' => false,
                                        'folio' => null,
                                        'fecha' => null,
                                        'status_origen' => null,
                                        'status_web' => null,
                                        'descripcion' => 'No se encontró información de cotización para este pedido.'
                                    ],
                    'pedido' => [
                                    'clave' => 'pedido',
                                    'titulo' => 'Pedido',
                                    'encontrado' => false,
                                    'folio' => null,
                                    'fecha' => null,
                                    'status_origen' => null,
                                    'status_web' => null,
                                    'descripcion' => 'No se encontró información del pedido en el sistema.'
                                ],
                    'revisado' => [
                                    'clave' => 'revisado',
                                    'titulo' => 'Revisado',
                                    'encontrado' => false,
                                    'folio' => null,
                                    'fecha' => null,
                                    'status_origen' => null,
                                    'status_web' => null,
                                    'descripcion' => 'No se ha registrado la revisión de inventario para este pedido.'
                                ],
                    'facturado' => [
                                    'clave' => 'facturado',
                                    'titulo' => 'Facturado',
                                    'encontrado' => false,
                                    'folio' => null,
                                    'fecha' => null,
                                    'status_origen' => null,
                                    'status_web' => null,
                                    'descripcion' => 'No se ha registrado la factura para este pedido.'
                                ],
                    'empacado' => [
                                    'clave' => 'empacado',
                                    'titulo' => 'Empacado',
                                    'encontrado' => false,
                                    'folio' => null,
                                    'fecha' => null,
                                    'status_origen' => null,
                                    'status_web' => null,
                                    'descripcion' => 'No se ha registrado el empacado de este pedido.'
                                ],
                    'enviado' => [
                                    'clave' => 'enviado',
                                    'titulo' => 'Enviado',
                                    'encontrado' => false,
                                    'folio' => null,
                                    'fecha' => null,
                                    'status_origen' => null,
                                    'status_web' => null,
                                    'descripcion' => 'No se ha registrado el envío de este pedido.'
                                ]
                ];

        
        $pedido_web_data = null;

        if($pedido_web_row)
        {
            $pedido_web_data = [
                'num_cajas' => isset($pedido_web_row['NUM_CAJAS']) ? (int)$pedido_web_row['NUM_CAJAS'] : 0,
                'num_atados' => isset($pedido_web_row['ATADOS']) ? (int)$pedido_web_row['ATADOS'] : 0,
                'num_paquetes' => isset($pedido_web_row['PAQUETES']) ? (int)$pedido_web_row['PAQUETES'] : 0,
                'peso_kg' => isset($pedido_web_row['PESO']) ? (float)$pedido_web_row['PESO'] : 0,
                'transporte' => $pedido_web_row['TRANSPORTE'] ?? null,
                'c_seguro' => isset($pedido_web_row['C_SEGURO']) ? (int)$pedido_web_row['C_SEGURO'] : 0,
                'flete' => $pedido_web_row['FLETE'] ?? null,
                'tipo_entrega' => $pedido_web_row['TIPO_ENTREGA'] ?? null,
                'fotografia' => $pedido_web_row['FOTOGRAFIA'] ?? null
            ];
        }
        if($pedido_cd)
        {
            $steps['cotizacion']['encontrado'] = true;
            $steps['cotizacion']['folio'] = $pedido_cd['FOLIO_MICROSIP'];
            $steps['cotizacion']['fecha'] = $pedido_cd['FECHA'];
            $steps['cotizacion']['status_origen'] = $pedido_cd['STATUS'];
            $steps['cotizacion']['descripcion'] = 'Pedido registrado para cotización.';
        }

        if($pedido_pd)
        {
            $steps['pedido']['encontrado'] = true;
            $steps['pedido']['folio'] = $pedido_pd['FOLIO_MICROSIP'];
            $steps['pedido']['fecha'] = $pedido_pd['FECHA'];
            $steps['pedido']['status_origen'] = $pedido_pd['STATUS'];
            $steps['pedido']['descripcion'] = 'Preparando productos en almacén.';
        }

        if($revisado_row && $pedido_pd)
        {
            $steps['revisado']['encontrado'] = true;
            $steps['revisado']['folio'] = $pedido_pd['FOLIO_MICROSIP'];
            $steps['revisado']['fecha'] = $revisado_row['FECHA_CREACION'];
            $steps['revisado']['status_web'] = $revisado_row['STATUS_WEB'];
            $steps['revisado']['descripcion'] = 'Falta revisar el inventario antes de facturar.';
        }

        if($pedido_da)
        {
            $steps['facturado']['encontrado'] = true;
            $steps['facturado']['folio'] = $pedido_da['FOLIO_MICROSIP'];
            $steps['facturado']['fecha'] = $pedido_da['FECHA'];
            $steps['facturado']['status_origen'] = $pedido_da['STATUS'];
            $steps['facturado']['descripcion'] = 'Factura generada y pendiente de empacado.';
        }

        if($empacado_row && $pedido_da)
        {
            $steps['empacado']['encontrado'] = true;
            $steps['empacado']['folio'] = $pedido_da['FOLIO_MICROSIP'];
            $steps['empacado']['fecha'] = $empacado_row['FECHA_CREACION'];
            $steps['empacado']['status_web'] = $empacado_row['STATUS_WEB'];
            $steps['empacado']['descripcion'] = 'Pedido empacado y pendiente de envío.';
            $steps['empacado']['pedido_web'] = $pedido_web_data;
        }

        if($enviado_row && $pedido_da)
        {
            $steps['enviado']['encontrado'] = true;
            $steps['enviado']['folio'] = $pedido_da['FOLIO_MICROSIP'];
            $steps['enviado']['fecha'] = $enviado_row['FECHA_CREACION'];
            $steps['enviado']['status_web'] = $enviado_row['STATUS_WEB'];
            $steps['enviado']['descripcion'] = 'Pedido enviado al cliente.';
            $steps['enviado']['pedido_web'] = $pedido_web_data;
        }

        $historial_pedido = array_values($steps);

        $pedido_completo = null;
        if($start)
        {
            $pedido_completo = $database->get('TBL_CUSTOM_DABAR_PEDIDOS', [
                'ID',
                'FOLIO_MICROSIP',
                'NOMBRE_CLIENTE',
                'CALLE',
                'NUM_EXTERIOR',
                'COLONIA',
                'CIUDAD',
                'ESTADO',
                'CODIGO_POSTAL',
                'FECHA',
                'HORARIO_RECEPCION',
                'PRECIO',
                'STATUS',
                'PRIORIDAD',
                'DESCRIPCION',
                'NOTA'
            ], [
                'ID' => $pedido_id,
                'ID_INSTANCIA' => $INSTANCIA,
                'ARCHIVADO' => 0
            ]);
        }

        $historial_pedido = $historial_pedido;
        $pedido_data = $pedido_completo;

        return true;
    }, true);

    if(!$response || $mensaje_error)
    {
        $response = [
                        'response' => 'error',
                        'title' => 'No fue posible obtener el historial',
                        'message' => $mensaje_error ?: 'Error al consultar historial del pedido',
                        'data' => null,
                        'pedido' => null,
                        'codigo_error' => $codigo_error ?: 'SOP-0001'
                    ];

        print_r(json_encode($response, JSON_UNESCAPED_UNICODE));
        return;
    }

    $response = [
                    'response' => 'success',
                    'title' => 'Historial de pedido',
                    'message' => 'OK',
                    'cancelado' => $cancelado,
                    'data' => $historial_pedido,
                    'pedido' => $pedido_data
                ];

    print_r(json_encode($response, JSON_UNESCAPED_UNICODE));
}, $entidad . '_dabar_get_historial_pedido');

// ===================== PUT ARCHIVAR PRODUCTOS DE UN PEDIDO ======================
$router->map('PUT', "$entidad/archivar_productos_pedido/", function () {
    global $database, $INSTANCIA;

    $codigo_error = '';
    $mensaje_error = '';
    $tipo_error = '';

    $datos = json_decode(file_get_contents("php://input"), true);

    $respuesta = $database->action(function ($database) use (&$datos, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA) {
        if (!isset($datos['id_pedido']) || !isset($datos['productos']) || !is_array($datos['productos'])) {
            $codigo_error = "APP-PUT-0001";
            $mensaje_error = "Faltan parámetros requeridos: id_pedido y productos.";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }

        $id_pedido = $datos['id_pedido'];
        $productos = $datos['productos'];

        foreach ($productos as $id_producto) {
            $update = $database->update("TBL_CUSTOM_DABAR_PEDIDO_PRODUCTOS", [
                "ARCHIVADO" => 1
            ], [
                "ID" => $id_producto,
                "ID_PEDIDO" => $id_pedido,
            ]);

            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = "APP-PUT-0002 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
        }

        return true;
    }, true);

    if (!$mensaje_error) {
        $response = [
            "response" => "success",
            "title" => "¡Productos archivados!",
            "message" => "Los productos fueron marcados como archivados correctamente."
        ];
    } else {
        $response = [
            "response" => "error",
            "title" => "Error al archivar productos",
            "message" => "No se pudo completar la operación. <br><b>CÓDIGO:</b> $codigo_error<br><b>MENSAJE:</b> $mensaje_error<br><b>TIPO:</b> $tipo_error"
        ];
    }

    echo json_encode($response);
}, $entidad . "_put_archivar_productos_pedido");


// ============= PUT ACTUALIZAR PRODUCTOS DE UN PEDIDO ==========================
$router->map('PUT', "$entidad/actualiza_pedido_productos", function () {
    global $database, $INSTANCIA;

    $codigo_error = '';
    $mensaje_error = '';
    $tipo_error = '';

    $entrada = json_decode(file_get_contents('php://input'), true);

    $respuesta = $database->action(function ($database) use (&$entrada, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA) {

        if (!$entrada || !isset($entrada["id_pedido"]) || !isset($entrada["productos"])) {
            $codigo_error = "PDP-000001";
            $mensaje_error = "id_pedido y productos son obligatorios.";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }

        $pedido_id = $entrada["id_pedido"];
        $productos = $entrada["productos"];

        // Verificar que el pedido exista y pertenezca a la instancia
        $pedido = $database->get("TBL_CUSTOM_DABAR_PEDIDOS", "ID", [
            "ID" => $pedido_id,
            "ID_INSTANCIA" => $INSTANCIA
        ]);

        if (!$pedido) {
            $codigo_error = "PDP-000002";
            $mensaje_error = "El pedido no fue encontrado o no pertenece a esta instancia.";
            $tipo_error = "PEDIDO NO ENCONTRADO";
            return false;
        }

        foreach ($productos as $p) {
            if (!isset($p["id"]))
                continue;

            $datos_update = [];
            if (isset($p["cantidad"])) {
                $cantidad = intval($p["cantidad"]);
                if ($cantidad <= 0)
                    continue;
                $datos_update["CANTIDAD_REQUERIDA"] = $cantidad;
            }

            if (isset($p["archivado"])) {
                $datos_update["ARCHIVADO"] = 1;
            }

            if (!empty($datos_update)) {
                $update = $database->update("TBL_CUSTOM_DABAR_PEDIDO_PRODUCTOS", $datos_update, [
                    "ID" => $p["id"],
                    "ID_PEDIDO" => $pedido_id
                ]);

                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = "PDP-000003 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
            }
        }

        return true;
    }, true);

    if (!$mensaje_error) {
        $response = [
            "response" => "success",
            "title" => "¡Productos actualizados!",
            "message" => "Se actualizaron los productos correctamente."
        ];
    } else {
        $response = [
            "response" => "error",
            "title" => "Error al actualizar productos",
            "message" => "No se pudo actualizar. <br><b>CÓDIGO:</b> $codigo_error<br><b>MENSAJE:</b> $mensaje_error<br><b>TIPO:</b> $tipo_error"
        ];
    }

    echo json_encode($response);
}, $entidad . "_put_actualiza_pedido_productos");

/*
 * endpoint: GET /private/dabar/log_errores/obtener_objeto/
 * output:  objeto JSON que describe un objeto
 */
$router->map('GET', "$entidad/log_errores_obtener_objeto/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $mensaje_error = "";
    $codigo_error = "";
    $tipo_error = "";

    // Parámetros
    $busqueda = $_REQUEST["busqueda"] ?? null;
    $filtroStatus = $_REQUEST["filtroStatus"] ?? null;
    $pagina = isset($_REQUEST["pagina"]) ? (int) $_REQUEST["pagina"] : 1;

    $limite = 20;
    $offset = ($pagina - 1) * $limite;

    $respuesta = $database->action(function ($database) use (&$mensaje_error, &$codigo_error, &$tipo_error, &$INSTANCIA, &$busqueda, &$filtroStatus, $offset, $limite) {
        $where = [
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0,
            "FECHA_CREACION[>=]" => "2025-11-01"
        ];

        if (!empty($filtroStatus)) {
            $where["CODIGO[~]"] = strtoupper($filtroStatus) . "%";
        }

        if (!empty($busqueda)) {
            $where["OR"] = [
                "TIPO[~]" => "%$busqueda%",
                "CODIGO[~]" => "%$busqueda%",
                "DESCRIPCION[~]" => "%$busqueda%"
            ];
        }

        $where_total = $where;

        $total = $database->count("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", "ID", $where_total);
        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BD-000001 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $errores = $database->select("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", "*", [
            "AND" => $where,
            "ORDER" => ["ID" => "DESC"],
            "LIMIT" => [$offset, $limite]
        ]);

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BD-000002 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        // Transformar PRIORITARIO: 0 => BAJA, 1 => ALTA
        foreach ($errores as &$error) {
            if (isset($error["PRIORITARIO"])) {
                $error["PRIORITARIO"] = ($error["PRIORITARIO"] == 1) ? "ALTA" : "BAJA";
            }
        }

        return ["errores" => $errores, "total" => $total];
    }, true);

    if (!$mensaje_error) {
        $response = [
            "response" => "success",
            "title" => "¡Errores obtenidos correctamente!",
            "message" => "Se han obtenido los errores correctamente",
            "data" => $respuesta["errores"],
            "total" => $respuesta["total"],
            "pagina" => $pagina,
            "paginas" => ($respuesta["total"] > 0) ? ceil($respuesta["total"] / $limite) : 1
        ];
    } else {
        $database->action(function ($database) use (&$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
                "ID_INSTANCIA" => $INSTANCIA,
                "TIPO" => $tipo_error,
                "CODIGO" => $codigo_error,
                "DESCRIPCION" => $mensaje_error,
                "RUTA_SERVICIO" => "GET::/log_errores/obtener_objeto/",
                "UBICACION_ARCHIVO" => "nombre_archivo.php",
                "USUARIO_INCIDENCIA" => $USUARIO
            ]);
        }, true);

        $response = [
            "response" => "error",
            "title" => "No se pudo obtener la información",
            "message" => "No se pudo obtener la información.<br><b>CÓDIGO: </b>" . $codigo_error . "<br><b>MENSAJE: </b>" . $mensaje_error
        ];
    }

    print_r(json_encode($response));
}, $entidad . "_log_errores_obtener_objeto");


$router->map('GET', "$entidad/log_errores_tipos_disponibles/", function()
{
    global $database, $INSTANCIA;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use(&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, &$tipos)
    {
        $tipos = $database->select("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                    [
                                        "TIPO"
                                    ],
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0,
                                        "GROUP" => "TIPO",
                                        "ORDER" => ["TIPO" => "ASC"]
                                    ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000003 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $tipos_unicos = array_column($tipos, 'TIPO');
        $response = [
                        "response" => "success",
                        "title" => "¡Tipos obtenidos correctamente!",
                        "message" => "Se han obtenido los tipos disponibles",
                        "data" => array_values(array_unique($tipos_unicos))
                    ];
    }
    else
    {
        $response = [
                        "response" => "error",
                        "title" => "No se pudo obtener la información",
                        "message" => "No se pudo obtener los tipos disponibles. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b>"
                    ];
    }

    print_r(json_encode($response));
}, $entidad."_log_errores_tipos_disponibles");

// =============== POST REGRESAR A SURTIR ==================
$router->map('POST', "private/dabar/pedidos/regresar_a_surtir/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $data = json_decode(file_get_contents("php://input"), true);
    $ID_PEDIDO = $data["ID_PEDIDO"] ?? null;

    $mensaje_error = "";
    $codigo_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function ($database) use (&$INSTANCIA, &$USUARIO, $ID_PEDIDO, &$mensaje_error, &$codigo_error, &$tipo_error) {
        if (!$ID_PEDIDO) {
            $codigo_error = "NDC-000001";
            $mensaje_error = "ID de pedido no proporcionado";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }

        $pedido_web = $database->get("TBL_CUSTOM_DABAR_PEDIDO_WEB", "*", [
            "ID_PEDIDO" => $ID_PEDIDO,
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0
        ]);

        if (!$pedido_web) {
            $codigo_error = "NDC-000014";
            $mensaje_error = "Pedido no encontrado";
            $tipo_error = "PEDIDO NO ENCONTRADO";
            return false;
        }

        if ($pedido_web["STATUS_WEB"] !== "INCOMPLETO") {
            $codigo_error = "NDC-000015";
            $mensaje_error = "El pedido no está en estado INCOMPLETO";
            $tipo_error = "ESTADO INVALIDO";
            return false;
        }

        $actualizar_web = $database->update("TBL_CUSTOM_DABAR_PEDIDO_WEB", [
            "STATUS_WEB" => "REVISION DE INVENTARIO",
            "FECHA_MODIFICACION" => date("Y-m-d H:i:s"),
            "USUARIO_ACTUALIZACION" => $USUARIO
        ], [
            "ID_PEDIDO" => $ID_PEDIDO,
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0
        ]);

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BDC-000019";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $historial_registrado = registrar_historial_status($database, $INSTANCIA, $ID_PEDIDO, "REVISION DE INVENTARIO", $USUARIO);
        if(!$historial_registrado)
        {
            $error_info = $database->error();
            $codigo_error = "BDC-000029 | " . $error_info[1];
            $mensaje_error = "Error al registrar historial: " . ($error_info[2] ?? "Error desconocido");
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $actualizar_pedido = $database->update("TBL_CUSTOM_DABAR_PEDIDOS", [
            "STATUS" => "Surtido"
        ], [
            "ID" => $ID_PEDIDO,
            "ID_INSTANCIA" => $INSTANCIA
        ]);

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BDC-000019";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;
    }, true);

    if (!$mensaje_error) {
        $response = [
            "response" => "success",
            "message" => "Pedido regresado a la etapa de Surtir"
        ];
    } else {
        $response = [
            "response" => "error",
            "message" => "Error al regresar el pedido. Código: $codigo_error, Mensaje: $mensaje_error"
        ];
    }

    echo json_encode($response);
}, "private_dabar_regresar_a_surtir");

$router->map('GET', "$entidad/ventas/obtener_pedidos/", function()
{
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $pedidos = [];
    $total = 0;

    $pagina = isset($_REQUEST["pagina"]) ? (int)$_REQUEST["pagina"] : 1;
    $busqueda = $_REQUEST["busqueda"] ?? null;
    $filtro_status = $_REQUEST["status"] ?? null;
    $limite_por_estado = 10;
    $offset_por_estado = ($pagina - 1) * $limite_por_estado;

    $fecha_desde = "2025-11-01";
    $fecha_hasta = date("Y-m-d");

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$pedidos, &$total, &$total_por_estado, &$total_general, &$totales_por_estado, $pagina, $busqueda, $filtro_status, $limite_por_estado, $offset_por_estado, $fecha_desde, $fecha_hasta)
    {
        $pedidos_finales = [];
        $estados_a_consultar = [];
        $total_por_estado = 0;
        $total_general = 0;
        $totales_por_estado = [];

        if($filtro_status)
        {
            $estados_a_consultar = [$filtro_status];
        }
        else
        {
            $estados_a_consultar = ["REVISION DE INVENTARIO", "EN REVISION", "REVISADO", "Facturado", "Cancelado"];
        }

        foreach($estados_a_consultar as $estado)
        {
            $sql_where = "";
            $params = [
                ":instancia" => $INSTANCIA,
                ":fecha_desde" => $fecha_desde,
                ":fecha_hasta" => $fecha_hasta
            ];

            if($estado === "REVISION DE INVENTARIO")
            {
                $sql_where = "w.ID_INSTANCIA = :instancia 
                              AND w.ARCHIVADO = 0 
                              AND w.STATUS_WEB = :status
                              AND p.ARCHIVADO = 0 
                              AND p.ID_INSTANCIA = :instancia2
                              AND DATE(p.FECHA) >= :fecha_desde 
                              AND DATE(p.FECHA) <= :fecha_hasta";

                $params[":instancia2"] = $INSTANCIA;
                $params[":status"] = "REVISION DE INVENTARIO";

                $sql = "SELECT p.ID,
                               p.FOLIO_MICROSIP,
                               p.ID_FOLIO_ANTERIOR,
                               p.ID_FOLIO_SIGUIENTE,
                               p.NOMBRE_CLIENTE,
                               p.DIRECCION,
                               p.CALLE,
                               p.NUM_EXTERIOR,
                               p.COLONIA,
                               p.CIUDAD,
                               p.ESTADO,
                               p.CODIGO_POSTAL,
                               p.FECHA,
                               p.HORARIO_RECEPCION,
                               p.PRECIO,
                               p.STATUS,
                               p.PRIORIDAD,
                               p.DESCRIPCION,
                               p.NOTA,
                               w.STATUS_WEB as STATUS_FINAL,
                               w.CLAVE_RASTREO,
                               w.FECHA_ENVIO,
                               w.EFICIENCIA,
                               w.FECHA_MODIFICACION,
                               w.ID as ID_WEB
                        FROM TBL_CUSTOM_DABAR_PEDIDO_WEB w
                        INNER JOIN TBL_CUSTOM_DABAR_PEDIDOS p ON w.ID_PEDIDO = p.ID
                        LEFT JOIN TBL_CUSTOM_DABAR_PEDIDOS p_sig ON p.ID_FOLIO_SIGUIENTE = p_sig.ID AND p_sig.ID_INSTANCIA = :instancia3 AND p_sig.ARCHIVADO = 0
                        WHERE $sql_where
                        AND (p.ID_FOLIO_SIGUIENTE IS NULL 
                             OR p.ID_FOLIO_SIGUIENTE = 0 
                             OR p_sig.ID IS NULL
                             OR NOT ((p_sig.FOLIO_MICROSIP LIKE 'DA%') OR p_sig.STATUS = 'Cancelada'))";

                $params[":instancia3"] = $INSTANCIA;

                if($busqueda)
                {
                    $sql .= " AND (p.ID LIKE :busqueda 
                                OR p.FOLIO_MICROSIP LIKE :busqueda 
                                OR p.NOMBRE_CLIENTE LIKE :busqueda)";
                    $params[":busqueda"] = "%$busqueda%";
                }

                $sql_count = "SELECT COUNT(*) as total
                    FROM TBL_CUSTOM_DABAR_PEDIDO_WEB w
                    INNER JOIN TBL_CUSTOM_DABAR_PEDIDOS p ON w.ID_PEDIDO = p.ID
                    LEFT JOIN TBL_CUSTOM_DABAR_PEDIDOS p_sig ON p.ID_FOLIO_SIGUIENTE = p_sig.ID AND p_sig.ID_INSTANCIA = :instancia3 AND p_sig.ARCHIVADO = 0
                    WHERE $sql_where
                    AND (p.ID_FOLIO_SIGUIENTE IS NULL 
                         OR p.ID_FOLIO_SIGUIENTE = 0 
                         OR p_sig.ID IS NULL
                         OR NOT ((p_sig.FOLIO_MICROSIP LIKE 'DA%') OR p_sig.STATUS = 'Cancelada'))";
                
                if($busqueda)
                {
                    $sql_count .= " AND (p.ID LIKE :busqueda 
                                OR p.FOLIO_MICROSIP LIKE :busqueda 
                                OR p.NOMBRE_CLIENTE LIKE :busqueda)";
                }

                $params_count = $params;
                unset($params_count[":limite"]);
                unset($params_count[":offset"]);

                $stmt_count = $database->pdo->prepare($sql_count);
                foreach($params_count as $key => $value)
                {
                    $stmt_count->bindValue($key, $value);
                }

                if($stmt_count->execute())
                {
                    $result_count = $stmt_count->fetch(PDO::FETCH_ASSOC);
                    $count_estado = (int)($result_count["total"] ?? 0);
                    
                    if($filtro_status)
                    {
                        $total_por_estado = $count_estado;
                    }
                    else
                    {
                        $total_general += $count_estado;
                        $totales_por_estado[$estado] = $count_estado;
                    }
                }

                $sql .= " ORDER BY 
                    CASE 
                        WHEN p.PRIORIDAD = 'EXTREMA' THEN 1
                        WHEN p.PRIORIDAD = 'CRITICA' THEN 2
                        WHEN p.PRIORIDAD = 'ALTA' THEN 3
                        WHEN p.PRIORIDAD = 'BAJA' THEN 4
                        ELSE 5
                    END ASC
                    LIMIT :limite OFFSET :offset";
            }
            else if($estado === "EN REVISION" || $estado === "REVISADO")
            {
                $sql_where = "w.ID_INSTANCIA = :instancia 
                              AND w.ARCHIVADO = 0 
                              AND w.STATUS_WEB = :status
                              AND p.ARCHIVADO = 0 
                              AND p.ID_INSTANCIA = :instancia2
                              AND DATE(p.FECHA) >= :fecha_desde 
                              AND DATE(p.FECHA) <= :fecha_hasta";

                $params[":instancia2"] = $INSTANCIA;
                $params[":status"] = $estado;

                $sql = "SELECT p.ID,
                               p.FOLIO_MICROSIP,
                               p.ID_FOLIO_ANTERIOR,
                               p.ID_FOLIO_SIGUIENTE,
                               p.NOMBRE_CLIENTE,
                               p.DIRECCION,
                               p.CALLE,
                               p.NUM_EXTERIOR,
                               p.COLONIA,
                               p.CIUDAD,
                               p.ESTADO,
                               p.CODIGO_POSTAL,
                               p.FECHA,
                               p.HORARIO_RECEPCION,
                               p.PRECIO,
                               p.STATUS,
                               p.PRIORIDAD,
                               p.DESCRIPCION,
                               p.NOTA,
                               w.STATUS_WEB as STATUS_FINAL,
                               w.CLAVE_RASTREO,
                               w.FECHA_ENVIO,
                               w.EFICIENCIA,
                               w.FECHA_MODIFICACION,
                               w.ID as ID_WEB
                        FROM TBL_CUSTOM_DABAR_PEDIDO_WEB w
                        INNER JOIN TBL_CUSTOM_DABAR_PEDIDOS p ON w.ID_PEDIDO = p.ID
                        LEFT JOIN TBL_CUSTOM_DABAR_PEDIDOS p_sig ON p.ID_FOLIO_SIGUIENTE = p_sig.ID AND p_sig.ID_INSTANCIA = :instancia3 AND p_sig.ARCHIVADO = 0
                        WHERE $sql_where
                        AND (p.ID_FOLIO_SIGUIENTE IS NULL 
                             OR p.ID_FOLIO_SIGUIENTE = 0 
                             OR p_sig.ID IS NULL
                             OR NOT ((p_sig.STATUS = 'Normal' AND p_sig.FOLIO_MICROSIP LIKE 'DA%') OR p_sig.STATUS = 'Cancelada'))";

                $params[":instancia3"] = $INSTANCIA;

                if($busqueda)
                {
                    $sql .= " AND (p.ID LIKE :busqueda 
                                OR p.FOLIO_MICROSIP LIKE :busqueda 
                                OR p.NOMBRE_CLIENTE LIKE :busqueda)";
                    $params[":busqueda"] = "%$busqueda%";
                }

                $sql_count = "SELECT COUNT(*) as total
                    FROM TBL_CUSTOM_DABAR_PEDIDO_WEB w
                    INNER JOIN TBL_CUSTOM_DABAR_PEDIDOS p ON w.ID_PEDIDO = p.ID
                    LEFT JOIN TBL_CUSTOM_DABAR_PEDIDOS p_sig ON p.ID_FOLIO_SIGUIENTE = p_sig.ID AND p_sig.ID_INSTANCIA = :instancia3 AND p_sig.ARCHIVADO = 0
                    WHERE $sql_where
                    AND (p.ID_FOLIO_SIGUIENTE IS NULL 
                         OR p.ID_FOLIO_SIGUIENTE = 0 
                         OR p_sig.ID IS NULL
                         OR NOT ((p_sig.STATUS = 'Normal' AND p_sig.FOLIO_MICROSIP LIKE 'DA%') OR p_sig.STATUS = 'Cancelada'))";
                
                if($busqueda)
                {
                    $sql_count .= " AND (p.ID LIKE :busqueda 
                                OR p.FOLIO_MICROSIP LIKE :busqueda 
                                OR p.NOMBRE_CLIENTE LIKE :busqueda)";
                }

                $params_count = $params;
                unset($params_count[":limite"]);
                unset($params_count[":offset"]);

                $stmt_count = $database->pdo->prepare($sql_count);
                foreach($params_count as $key => $value)
                {
                    $stmt_count->bindValue($key, $value);
                }

                if($stmt_count->execute())
                {
                    $result_count = $stmt_count->fetch(PDO::FETCH_ASSOC);
                    $count_estado = (int)($result_count["total"] ?? 0);
                    
                    if($filtro_status)
                    {
                        $total_por_estado = $count_estado;
                    }
                    else
                    {
                        $total_general += $count_estado;
                        $totales_por_estado[$estado] = $count_estado;
                    }
                }

                $sql .= " ORDER BY 
                    CASE 
                        WHEN p.PRIORIDAD = 'EXTREMA' THEN 1
                        WHEN p.PRIORIDAD = 'CRITICA' THEN 2
                        WHEN p.PRIORIDAD = 'ALTA' THEN 3
                        WHEN p.PRIORIDAD = 'BAJA' THEN 4
                        ELSE 5
                    END ASC
                    LIMIT :limite OFFSET :offset";
            }
            else if($estado === "Facturado")
            {
                $sql_where = "p.ID_INSTANCIA = :instancia 
                              AND p.ARCHIVADO = 0 
                              AND p.STATUS = :status
                              AND p.FOLIO_MICROSIP LIKE 'DA%'
                              AND DATE(p.FECHA) >= :fecha_desde 
                              AND DATE(p.FECHA) <= :fecha_hasta";

                $params[":status"] = "Facturado";

                $sql = "SELECT p.ID,
                               p.FOLIO_MICROSIP,
                               p.ID_FOLIO_ANTERIOR,
                               p.ID_FOLIO_SIGUIENTE,
                               p.NOMBRE_CLIENTE,
                               p.DIRECCION,
                               p.CALLE,
                               p.NUM_EXTERIOR,
                               p.COLONIA,
                               p.CIUDAD,
                               p.ESTADO,
                               p.CODIGO_POSTAL,
                               p.FECHA,
                               p.HORARIO_RECEPCION,
                               p.PRECIO,
                               p.STATUS,
                               p.PRIORIDAD,
                               p.DESCRIPCION,
                               p.NOTA,
                               'Facturado' as STATUS_FINAL,
                               w.CLAVE_RASTREO,
                               w.FECHA_ENVIO,
                               w.EFICIENCIA,
                               w.FECHA_MODIFICACION,
                               w.ID as ID_WEB
                        FROM TBL_CUSTOM_DABAR_PEDIDOS p
                        LEFT JOIN TBL_CUSTOM_DABAR_PEDIDO_WEB w ON w.ID_PEDIDO = p.ID AND w.ARCHIVADO = 0
                        WHERE $sql_where";

                if($busqueda)
                {
                    $sql .= " AND (p.ID LIKE :busqueda 
                                OR p.FOLIO_MICROSIP LIKE :busqueda 
                                OR p.NOMBRE_CLIENTE LIKE :busqueda)";
                    $params[":busqueda"] = "%$busqueda%";
                }

                $sql_count = "SELECT COUNT(*) as total
                    FROM TBL_CUSTOM_DABAR_PEDIDOS p
                    LEFT JOIN TBL_CUSTOM_DABAR_PEDIDO_WEB w ON w.ID_PEDIDO = p.ID AND w.ARCHIVADO = 0
                    WHERE $sql_where";
                
                if($busqueda)
                {
                    $sql_count .= " AND (p.ID LIKE :busqueda 
                                OR p.FOLIO_MICROSIP LIKE :busqueda 
                                OR p.NOMBRE_CLIENTE LIKE :busqueda)";
                }

                $params_count = $params;
                unset($params_count[":limite"]);
                unset($params_count[":offset"]);

                $stmt_count = $database->pdo->prepare($sql_count);
                foreach($params_count as $key => $value)
                {
                    $stmt_count->bindValue($key, $value);
                }

                if($stmt_count->execute())
                {
                    $result_count = $stmt_count->fetch(PDO::FETCH_ASSOC);
                    $count_estado = (int)($result_count["total"] ?? 0);
                    
                    if($filtro_status)
                    {
                        $total_por_estado = $count_estado;
                    }
                    else
                    {
                        $total_general += $count_estado;
                        $totales_por_estado[$estado] = $count_estado;
                    }
                }

                $sql .= " ORDER BY p.FECHA DESC, p.ID DESC
                    LIMIT :limite OFFSET :offset";
            }
            else if($estado === "Cancelado")
            {
                $sql_where = "p.ID_INSTANCIA = :instancia 
                              AND p.ARCHIVADO = 0 
                              AND p.STATUS = :status
                              AND DATE(p.FECHA) >= :fecha_desde 
                              AND DATE(p.FECHA) <= :fecha_hasta";

                $params[":status"] = "Cancelada";

                $sql = "SELECT p.ID,
                               p.FOLIO_MICROSIP,
                               p.ID_FOLIO_ANTERIOR,
                               p.ID_FOLIO_SIGUIENTE,
                               p.NOMBRE_CLIENTE,
                               p.DIRECCION,
                               p.CALLE,
                               p.NUM_EXTERIOR,
                               p.COLONIA,
                               p.CIUDAD,
                               p.ESTADO,
                               p.CODIGO_POSTAL,
                               p.FECHA,
                               p.HORARIO_RECEPCION,
                               p.PRECIO,
                               p.STATUS,
                               p.PRIORIDAD,
                               p.DESCRIPCION,
                               p.NOTA,
                               'Cancelado' as STATUS_FINAL,
                               w.CLAVE_RASTREO,
                               w.FECHA_ENVIO,
                               w.EFICIENCIA,
                               w.FECHA_MODIFICACION,
                               w.ID as ID_WEB
                        FROM TBL_CUSTOM_DABAR_PEDIDOS p
                        LEFT JOIN TBL_CUSTOM_DABAR_PEDIDO_WEB w ON w.ID_PEDIDO = p.ID AND w.ARCHIVADO = 0
                        WHERE $sql_where";

                if($busqueda)
                {
                    $sql .= " AND (p.ID LIKE :busqueda 
                                OR p.FOLIO_MICROSIP LIKE :busqueda 
                                OR p.NOMBRE_CLIENTE LIKE :busqueda)";
                    $params[":busqueda"] = "%$busqueda%";
                }

                $sql_count = "SELECT COUNT(*) as total
                    FROM TBL_CUSTOM_DABAR_PEDIDOS p
                    LEFT JOIN TBL_CUSTOM_DABAR_PEDIDO_WEB w ON w.ID_PEDIDO = p.ID AND w.ARCHIVADO = 0
                    WHERE $sql_where";
                
                if($busqueda)
                {
                    $sql_count .= " AND (p.ID LIKE :busqueda 
                                OR p.FOLIO_MICROSIP LIKE :busqueda 
                                OR p.NOMBRE_CLIENTE LIKE :busqueda)";
                }

                $params_count = $params;
                unset($params_count[":limite"]);
                unset($params_count[":offset"]);

                $stmt_count = $database->pdo->prepare($sql_count);
                foreach($params_count as $key => $value)
                {
                    $stmt_count->bindValue($key, $value);
                }

                if($stmt_count->execute())
                {
                    $result_count = $stmt_count->fetch(PDO::FETCH_ASSOC);
                    $count_estado = (int)($result_count["total"] ?? 0);
                    
                    if($filtro_status)
                    {
                        $total_por_estado = $count_estado;
                    }
                    else
                    {
                        $total_general += $count_estado;
                        $totales_por_estado[$estado] = $count_estado;
                    }
                }

                $sql .= " ORDER BY p.FECHA DESC, p.ID DESC
                    LIMIT :limite OFFSET :offset";
            }

            $params[":limite"] = $limite_por_estado;
            $params[":offset"] = $offset_por_estado;

            $stmt = $database->pdo->prepare($sql);
            foreach($params as $key => $value)
            {
                if($key === ':limite' || $key === ':offset')
                {
                    $stmt->bindValue($key, $value, PDO::PARAM_INT);
                }
                else
                {
                    $stmt->bindValue($key, $value);
                }
            }

            if(!$stmt->execute())
            {
                $error_info = $stmt->errorInfo();
                $codigo_error = "BD-000021 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $pedidos_estado = $stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach($pedidos_estado as $pedido)
            {
                $max_saltos = 5;
                $saltos = 0;
                $id_cursor = $pedido["ID"];
                $productos_raw = [];
                $total_productos = 0;

                while(true)
                {
                    $productos_temp = $database->select("TBL_CUSTOM_DABAR_PEDIDO_PRODUCTOS",
                        ["ID", "NOMBRE_PRODUCTO", "CANTIDAD_REQUERIDA"],
                        [
                            "ID_PEDIDO" => $id_cursor,
                            "ARCHIVADO" => 0,
                            "ORDER" => ["ID" => "ASC"]
                        ]
                    );

                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = "BD-000026 | ".$error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }

                    if($productos_temp && count($productos_temp) > 0)
                    {
                        $productos_raw = $productos_temp;
                        break;
                    }

                    if($saltos >= $max_saltos)
                    {
                        break;
                    }

                    $prev_id = $database->get("TBL_CUSTOM_DABAR_PEDIDOS", "ID_FOLIO_ANTERIOR",
                        [
                            "ID" => $id_cursor,
                            "ID_INSTANCIA" => $INSTANCIA,
                            "ARCHIVADO" => 0
                        ]
                    );

                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = "BD-000027 | ".$error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }

                    if(!$prev_id)
                    {
                        break;
                    }

                    $id_cursor = (int)$prev_id;
                    $saltos++;
                }

                $productos_agrupados = [];
                foreach($productos_raw as $prod)
                {
                    $nombre = $prod["NOMBRE_PRODUCTO"];
                    $cantidad_requerida = (int)($prod["CANTIDAD_REQUERIDA"] ?? 0);

                    if(!isset($productos_agrupados[$nombre]))
                    {
                        $productos_agrupados[$nombre] = 0;
                    }

                    $productos_agrupados[$nombre] += $cantidad_requerida;
                }

                foreach($productos_agrupados as $cantidad)
                {
                    $total_productos += $cantidad;
                }

                $pedido["TOTAL_PRODUCTOS"] = (int)$total_productos;

                if($estado === "REVISADO")
                {
                    $tiene_faltantes = false;
                    $max_saltos_faltantes = 5;
                    $saltos_faltantes = 0;
                    $id_cursor_faltantes = $pedido["ID"];
                    $productos_faltantes_check = [];

                    while(true)
                    {
                        $productos_check = $database->select("TBL_CUSTOM_DABAR_PEDIDO_PRODUCTOS",
                            ["NOMBRE_PRODUCTO", "CANTIDAD_REQUERIDA", "CANTIDAD_DISPONIBLE"],
                            [
                                "ID_PEDIDO" => $id_cursor_faltantes,
                                "ARCHIVADO" => 0,
                                "ORDER" => ["ID" => "ASC"]
                            ]
                        );

                        $error_info = $database->error();
                        if($error_info[2])
                        {
                            break;
                        }

                        if($productos_check && count($productos_check) > 0)
                        {
                            $productos_faltantes_check = $productos_check;
                            break;
                        }

                        if($saltos_faltantes >= $max_saltos_faltantes)
                        {
                            break;
                        }

                        $prev_id_faltantes = $database->get("TBL_CUSTOM_DABAR_PEDIDOS", "ID_FOLIO_ANTERIOR",
                            [
                                "ID" => $id_cursor_faltantes,
                                "ID_INSTANCIA" => $INSTANCIA,
                                "ARCHIVADO" => 0
                            ]
                        );

                        $error_info = $database->error();
                        if($error_info[2])
                        {
                            break;
                        }

                        if(!$prev_id_faltantes)
                        {
                            break;
                        }

                        $id_cursor_faltantes = (int)$prev_id_faltantes;
                        $saltos_faltantes++;
                    }

                    $productos_agrupados_faltantes = [];
                    foreach($productos_faltantes_check as $prod_check)
                    {
                        $nombre_check = $prod_check["NOMBRE_PRODUCTO"];
                        $cantidad_requerida_check = (int)($prod_check["CANTIDAD_REQUERIDA"] ?? 0);
                        $cantidad_disponible_check = (int)($prod_check["CANTIDAD_DISPONIBLE"] ?? 0);

                        if(!isset($productos_agrupados_faltantes[$nombre_check]))
                        {
                            $productos_agrupados_faltantes[$nombre_check] = [
                                "requerida" => 0,
                                "disponible" => 0
                            ];
                        }

                        $productos_agrupados_faltantes[$nombre_check]["requerida"] += $cantidad_requerida_check;
                        $productos_agrupados_faltantes[$nombre_check]["disponible"] += $cantidad_disponible_check;
                    }

                    foreach($productos_agrupados_faltantes as $prod_data)
                    {
                        if($prod_data["disponible"] < $prod_data["requerida"])
                        {
                            $tiene_faltantes = true;
                            break;
                        }
                    }

                    $pedido["TIENE_FALTANTES"] = $tiene_faltantes;
                }

                $pedidos_finales[] = $pedido;
            }
        }

        $pedidos = $pedidos_finales;
        if($filtro_status)
        {
            $total = $total_por_estado;
        }
        else
        {
            $total = $total_general;
        }

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $total_paginas = 1;
        if($filtro_status)
        {
            $total_paginas = ($total > 0) ? ceil($total / $limite_por_estado) : 1;
        }
        else
        {
            $max_total_estado = 0;
            if(isset($totales_por_estado) && is_array($totales_por_estado) && count($totales_por_estado) > 0)
            {
                $max_total_estado = max($totales_por_estado);
            }
            $total_paginas = ($max_total_estado > 0) ? ceil($max_total_estado / $limite_por_estado) : 1;
        }

        $response = [
                        "response" => "success",
                        "title" => "¡Datos obtenidos correctamente!",
                        "message" => "Se han obtenido los pedidos correctamente",
                        "data" => $pedidos,
                        "total" => $total,
                        "pagina" => $pagina,
                        "paginas" => $total_paginas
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
                                    "RUTA_SERVICIO" => "GET::/ventas/obtener_pedidos/",
                                    "UBICACION_ARCHIVO" => "dabar.php",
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
}, "private_dabar_ventas_obtener_pedidos");

$router->map('GET', "$entidad/ventas/obtener_pedido_completo/", function()
{
    global $database, $INSTANCIA, $USUARIO;

    $id_pedido = $_REQUEST["id_pedido"] ?? null;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use(&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $id_pedido, &$pedido_data)
    {
        if(!$id_pedido)
        {
            $codigo_error = "ERR-000000001 | Falta parámetro id_pedido";
            $mensaje_error = "El endpoint requiere el parámetro id_pedido";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $pedido_data = $database->get("TBL_CUSTOM_DABAR_PEDIDOS",
            [
                "[><]TBL_CUSTOM_DABAR_PEDIDO_WEB" => ["ID" => "ID_PEDIDO"]
            ],
            [
                "TBL_CUSTOM_DABAR_PEDIDOS.ID",
                "TBL_CUSTOM_DABAR_PEDIDOS.FOLIO_MICROSIP",
                "TBL_CUSTOM_DABAR_PEDIDOS.ID_FOLIO_ANTERIOR",
                "TBL_CUSTOM_DABAR_PEDIDOS.ID_FOLIO_SIGUIENTE",
                "TBL_CUSTOM_DABAR_PEDIDOS.NOMBRE_CLIENTE",
                "TBL_CUSTOM_DABAR_PEDIDOS.CALLE",
                "TBL_CUSTOM_DABAR_PEDIDOS.NUM_EXTERIOR",
                "TBL_CUSTOM_DABAR_PEDIDOS.COLONIA",
                "TBL_CUSTOM_DABAR_PEDIDOS.CIUDAD",
                "TBL_CUSTOM_DABAR_PEDIDOS.ESTADO",
                "TBL_CUSTOM_DABAR_PEDIDOS.CODIGO_POSTAL",
                "TBL_CUSTOM_DABAR_PEDIDOS.FECHA",
                "TBL_CUSTOM_DABAR_PEDIDOS.PRIORIDAD",
                "TBL_CUSTOM_DABAR_PEDIDOS.HORARIO_RECEPCION",
                "TBL_CUSTOM_DABAR_PEDIDOS.STATUS",
                "TBL_CUSTOM_DABAR_PEDIDOS.NOTA",
                "TBL_CUSTOM_DABAR_PEDIDO_WEB.STATUS_WEB",
                "TBL_CUSTOM_DABAR_PEDIDO_WEB.EFICIENCIA",
                "TBL_CUSTOM_DABAR_PEDIDO_WEB.CLAVE_RASTREO",
                "TBL_CUSTOM_DABAR_PEDIDO_WEB.FECHA_ENVIO"
            ],
            [
                "TBL_CUSTOM_DABAR_PEDIDOS.ID" => $id_pedido,
                "TBL_CUSTOM_DABAR_PEDIDOS.ID_INSTANCIA" => $INSTANCIA,
                "TBL_CUSTOM_DABAR_PEDIDOS.ARCHIVADO" => 0
            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDC-000023 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(!$pedido_data)
        {
            $codigo_error = "ERR-000000002 | Pedido no encontrado";
            $mensaje_error = "No existe un pedido con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $max_saltos = 5;
        $saltos = 0;
        $id_cursor = $id_pedido;
        $productos_raw = [];

        while(true)
        {
            $productos_temp = $database->select("TBL_CUSTOM_DABAR_PEDIDO_PRODUCTOS",
                ["ID", "NOMBRE_PRODUCTO", "CANTIDAD_REQUERIDA", "CANTIDAD_DISPONIBLE"],
                [
                    "ID_PEDIDO" => $id_cursor,
                    "ARCHIVADO" => 0,
                    "ORDER" => ["ID" => "ASC"]
                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDC-000024 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if($productos_temp && count($productos_temp) > 0)
            {
                $productos_raw = $productos_temp;
                break;
            }

            if($saltos >= $max_saltos)
            {
                break;
            }

            $prev_id = $database->get("TBL_CUSTOM_DABAR_PEDIDOS", "ID_FOLIO_ANTERIOR",
                [
                    "ID" => $id_cursor,
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ARCHIVADO" => 0
                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDC-000025 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if(!$prev_id)
            {
                break;
            }

            $id_cursor = (int)$prev_id;
            $saltos++;
        }

        $productos_agrupados = [];
        foreach($productos_raw as $prod)
        {
            $nombre = $prod["NOMBRE_PRODUCTO"];
            $cantidad_requerida = (int)($prod["CANTIDAD_REQUERIDA"] ?? 0);
            $cantidad_disponible = (int)($prod["CANTIDAD_DISPONIBLE"] ?? 0);

            if(!isset($productos_agrupados[$nombre]))
            {
                $productos_agrupados[$nombre] = [
                    "ID" => $prod["ID"],
                    "NOMBRE_PRODUCTO" => $nombre,
                    "CANTIDAD_REQUERIDA" => 0,
                    "CANTIDAD_DISPONIBLE" => 0
                ];
            }

            $productos_agrupados[$nombre]["CANTIDAD_REQUERIDA"] += $cantidad_requerida;
            $productos_agrupados[$nombre]["CANTIDAD_DISPONIBLE"] += $cantidad_disponible;
        }

        $productos = array_values($productos_agrupados);
        $productos_faltantes = [];
        $productos_disponibles = [];
        $total_productos = 0;

        $historial_notas = [];
        $max_saltos_nota = 5;
        $saltos_nota = 0;
        $id_cursor_nota = $pedido_data["ID"] ?? null;

        while($id_cursor_nota && $saltos_nota < $max_saltos_nota)
        {
            $folio_actual = $database->get("TBL_CUSTOM_DABAR_PEDIDOS",
                ["ID", "FOLIO_MICROSIP", "NOTA", "ID_FOLIO_ANTERIOR"],
                [
                    "ID" => $id_cursor_nota,
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ARCHIVADO" => 0
                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                break;
            }

            if($folio_actual && !empty($folio_actual["NOTA"]) && trim($folio_actual["NOTA"]) !== "")
            {
                $historial_notas[] = [
                    "ID" => $folio_actual["ID"],
                    "FOLIO_MICROSIP" => $folio_actual["FOLIO_MICROSIP"],
                    "NOTA" => $folio_actual["NOTA"]
                ];
            }

            $id_cursor_nota = $folio_actual["ID_FOLIO_ANTERIOR"] ?? null;
            $saltos_nota++;
        }

        $pedido_data["NOTA"] = $pedido_data["NOTA"] ?? null;
        $pedido_data["HISTORIAL_NOTAS"] = array_reverse($historial_notas);

        foreach($productos as $prod)
        {
            $cantidad_requerida = (int)($prod["CANTIDAD_REQUERIDA"] ?? 0);
            $cantidad_disponible = (int)($prod["CANTIDAD_DISPONIBLE"] ?? 0);
            $total_productos += $cantidad_requerida;

            $status_web = $pedido_data["STATUS_WEB"] ?? null;
            $status = $pedido_data["STATUS"] ?? null;

            if($status_web === "REVISADO")
            {
                if($cantidad_disponible < $cantidad_requerida)
                {
                    if($cantidad_disponible > 0)
                    {
                        $productos_disponibles[] = [
                            "ID" => $prod["ID"],
                            "NOMBRE_PRODUCTO" => $prod["NOMBRE_PRODUCTO"],
                            "CANTIDAD_REQUERIDA" => $cantidad_requerida,
                            "CANTIDAD_DISPONIBLE" => $cantidad_disponible
                        ];
                    }
                    $productos_faltantes[] = [
                        "ID" => $prod["ID"],
                        "NOMBRE_PRODUCTO" => $prod["NOMBRE_PRODUCTO"],
                        "CANTIDAD_REQUERIDA" => $cantidad_requerida,
                        "CANTIDAD_DISPONIBLE" => $cantidad_disponible,
                        "CANTIDAD_FALTANTE" => $cantidad_requerida - $cantidad_disponible
                    ];
                }
                else
                {
                    $productos_disponibles[] = [
                        "ID" => $prod["ID"],
                        "NOMBRE_PRODUCTO" => $prod["NOMBRE_PRODUCTO"],
                        "CANTIDAD_REQUERIDA" => $cantidad_requerida,
                        "CANTIDAD_DISPONIBLE" => $cantidad_disponible
                    ];
                }
            }
            else
            {
                $productos_disponibles[] = [
                    "ID" => $prod["ID"],
                    "NOMBRE_PRODUCTO" => $prod["NOMBRE_PRODUCTO"],
                    "CANTIDAD_REQUERIDA" => $cantidad_requerida,
                    "CANTIDAD_DISPONIBLE" => $cantidad_disponible
                ];
            }
        }

        $pedido_data["PRODUCTOS"] = $productos;
        $pedido_data["PRODUCTOS_FALTANTES"] = $productos_faltantes;
        $pedido_data["PRODUCTOS_DISPONIBLES"] = $productos_disponibles;
        $pedido_data["TOTAL_PRODUCTOS"] = $total_productos;
        $pedido_data["ES_COMPLETO"] = empty($productos_faltantes);

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos obtenidos correctamente!",
                        "message" => "Se han obtenido los datos del pedido correctamente",
                        "data" => $pedido_data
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
                                    "RUTA_SERVICIO" => "GET::/ventas/obtener_pedido_completo/",
                                    "UBICACION_ARCHIVO" => "dabar.php",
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
}, "private_dabar_ventas_obtener_pedido_completo");

$router->map('POST', "$entidad/ventas/guardar_nota/", function()
{
    global $database, $INSTANCIA, $USUARIO;

    $json_pedido = file_get_contents("php://input");
    $update_pedido = json_decode($json_pedido, true);

    $columnas_permitidas = ["ID_PEDIDO", "NOTA"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$update_pedido, &$columnas_permitidas, &$other_returns)
    {
        if(!isset($update_pedido["ID_PEDIDO"]))
        {
            $codigo_error = "ERR-000000003 | Falta campo ID_PEDIDO";
            $mensaje_error = "El endpoint requiere el campo ID_PEDIDO para actualizar el registro";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $keys = array_keys($update_pedido);
        if(array_diff($keys, $columnas_permitidas))
        {
            $codigo_error = "ERR-000000004 | Campo(s) no permitidos en el payload";
            $mensaje_error = "Se encontraron campos que no existen o no se permite actualizarlos";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            $other_returns["diff"] = array_diff($keys, $columnas_permitidas);
            return false;
        }

        $existe = $database->has("TBL_CUSTOM_DABAR_PEDIDOS",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0,
                                        "ID" => $update_pedido["ID_PEDIDO"]
                                    ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000005 | Registro no encontrado";
            $mensaje_error = "No existe un pedido con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data_update = $database->update("TBL_CUSTOM_DABAR_PEDIDOS",
                                            [
                                                "NOTA" => $update_pedido["NOTA"] ?? null,
                                                "USUARIO_ACTUALIZACION" => $USUARIO
                                            ],
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ARCHIVADO" => 0,
                                                "ID" => $update_pedido["ID_PEDIDO"]
                                            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDC-000025 | ". $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $other_returns["count"] = $data_update->rowCount();
        $other_returns["updated"] = $update_pedido;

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
                                    "RUTA_SERVICIO" => "POST::/ventas/guardar_nota/",
                                    "UBICACION_ARCHIVO" => "dabar.php",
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
}, "private_dabar_ventas_guardar_nota");

$router->map('PUT', "$entidad/ventas/actualizar_descripcion/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_pedido = file_get_contents("php://input");
    $update_pedido = json_decode($json_pedido, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$update_pedido, &$other_returns)
    {
        if(!isset($update_pedido["ID_PEDIDO"]))
        {
            $codigo_error = "ERR-000000000 | Falta campo ID_PEDIDO";
            $mensaje_error = "El endpoint requiere el campo ID_PEDIDO para actualizar el registro";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $existe = $database->has("TBL_CUSTOM_DABAR_PEDIDOS",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0,
                                        "ID" => $update_pedido["ID_PEDIDO"]
                                    ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe un pedido con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data_update = $database->update("TBL_CUSTOM_DABAR_PEDIDOS",
                                            [
                                                "DESCRIPCION" => $update_pedido["DESCRIPCION"] ?? null,
                                                "USUARIO_ACTUALIZACION" => $USUARIO
                                            ],
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ARCHIVADO" => 0,
                                                "ID" => $update_pedido["ID_PEDIDO"]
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
        $other_returns["updated"] = $update_pedido;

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
                                    "RUTA_SERVICIO" => "PUT::/ventas/actualizar_descripcion/",
                                    "UBICACION_ARCHIVO" => "dabar.php",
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
}, $entidad."_ventas_actualizar_descripcion");

$router->map('GET', "$entidad/pedidos/obtener_revision_inventario/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $pedidos = [];
    $total = 0;

    $pagina = isset($_REQUEST["pagina"]) ? (int) $_REQUEST["pagina"] : 1;
    $registros_pagina = isset($_REQUEST["registros_pagina"]) ? (int) $_REQUEST["registros_pagina"] : 50;
    $busqueda = $_REQUEST["busqueda"] ?? null;

    $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$pedidos, &$total, $pagina, $registros_pagina, $busqueda) {
        $offset = ($pagina - 1) * $registros_pagina;

        $where = [
            "w.ID_INSTANCIA" => $INSTANCIA,
            "w.ARCHIVADO" => 0,
            "w.STATUS_WEB" => "REVISION DE INVENTARIO",
            "p.ARCHIVADO" => 0
        ];

        $sql_where = "w.ID_INSTANCIA = :instancia 
                      AND w.ARCHIVADO = 0 
                      AND (w.STATUS_WEB = :status1 OR w.STATUS_WEB = :status2)
                      AND p.ARCHIVADO = 0
                      AND p.FECHA >= :fecha_minima
                      AND NOT (
                          p.FOLIO_MICROSIP LIKE 'PD%'
                          AND (
                              EXISTS (
                                  SELECT 1 FROM TBL_CUSTOM_DABAR_PEDIDOS p_sig
                                  WHERE p_sig.ID = p.ID_FOLIO_SIGUIENTE
                                  AND p_sig.FOLIO_MICROSIP LIKE 'DA%'
                                  AND p_sig.STATUS != 'CANCELADO'
                                  AND p_sig.ARCHIVADO = 0
                                  AND p_sig.ID_INSTANCIA = :instancia_sig
                              )
                              OR EXISTS (
                                  SELECT 1 FROM TBL_CUSTOM_DABAR_PEDIDOS p_ant
                                  WHERE p_ant.ID = p.ID_FOLIO_ANTERIOR
                                  AND p_ant.FOLIO_MICROSIP LIKE 'DA%'
                                  AND p_ant.STATUS != 'CANCELADO'
                                  AND p_ant.ARCHIVADO = 0
                                  AND p_ant.ID_INSTANCIA = :instancia_ant
                              )
                          )
                      )";

        $params = [
            ":instancia" => $INSTANCIA,
            ":status1" => "REVISION DE INVENTARIO",
            ":status2" => "EN REVISION",
            ":fecha_minima" => "2025-11-01",
            ":instancia_sig" => $INSTANCIA,
            ":instancia_ant" => $INSTANCIA
        ];

        if ($busqueda) {
            $sql_where .= " AND (p.ID LIKE :busqueda 
                            OR p.FOLIO_MICROSIP LIKE :busqueda 
                            OR p.NOMBRE_CLIENTE LIKE :busqueda)";
            $params[":busqueda"] = "%$busqueda%";
        }

        $sql_count = "SELECT COUNT(DISTINCT w.ID) as total
                      FROM TBL_CUSTOM_DABAR_PEDIDO_WEB w
                      INNER JOIN TBL_CUSTOM_DABAR_PEDIDOS p ON w.ID_PEDIDO = p.ID
                      WHERE $sql_where";

        $stmt_count = $database->pdo->prepare($sql_count);
        foreach ($params as $key => $value) {
            $stmt_count->bindValue($key, $value);
        }

        if (!$stmt_count->execute()) {
            $error_info = $stmt_count->errorInfo();
            $codigo_error = "BD-000020 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $result = $stmt_count->fetch(PDO::FETCH_ASSOC);
        $total = (int) $result['total'];

        $sql = "SELECT w.ID,
                       w.ID_PEDIDO,
                       w.STATUS_WEB,
                       p.ID as PEDIDO_ID,
                       p.FOLIO_MICROSIP,
                       p.ID_FOLIO_ANTERIOR,
                       p.ID_FOLIO_SIGUIENTE,
                       p.NOMBRE_CLIENTE,
                       p.FECHA,
                       p.PRIORIDAD,
                       p.STATUS
                FROM TBL_CUSTOM_DABAR_PEDIDO_WEB w
                INNER JOIN TBL_CUSTOM_DABAR_PEDIDOS p ON w.ID_PEDIDO = p.ID
                WHERE $sql_where
                ORDER BY p.FECHA ASC
                LIMIT :limite OFFSET :offset";

        $params[":limite"] = $registros_pagina;
        $params[":offset"] = $offset;

        $stmt = $database->pdo->prepare($sql);
        foreach ($params as $key => $value) {
            if ($key === ':limite' || $key === ':offset') {
                $stmt->bindValue($key, $value, PDO::PARAM_INT);
            } else {
                $stmt->bindValue($key, $value);
            }
        }

        if (!$stmt->execute()) {
            $error_info = $stmt->errorInfo();
            $codigo_error = "BD-000021 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($pedidos as &$pedido) {
            if (isset($pedido["FECHA"]) && $pedido["FECHA"]) {
                $fecha = new DateTime($pedido["FECHA"]);
                $pedido["FECHA"] = $fecha->format("d/m/Y H:i:s");
            }
        }
        unset($pedido);

        return true;
    }, true);

    if (!$mensaje_error) {
        $total_paginas = ($total > 0) ? ceil($total / $registros_pagina) : 1;

        $response = [
            "response" => "success",
            "title" => "¡Datos obtenidos correctamente!",
            "message" => "Se han obtenido los pedidos correctamente",
            "data" => $pedidos,
            "total" => $total,
            "pagina" => $pagina,
            "paginas" => $total_paginas
        ];
    } else {
        $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
            $database->insert(
                "TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "GET::/pedidos/obtener_revision_inventario/",
                    "UBICACION_ARCHIVO" => "dabar.php",
                    "USUARIO_INCIDENCIA" => $USUARIO
                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $id_error = $database->id();
            return true;
        }, true);

        if ($respuesta_log_errores) {
            $response = [
                "response" => "error",
                "title" => "No se pudo obtener la información",
                "message" => "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
            ];
        } else {
            $response = [
                "response" => "error",
                "title" => "No se pudo obtener la información",
                "message" => "No se pudo obtener la información. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        }
    }

    print_r(json_encode($response));
}, $entidad . "_obtener_revision_inventario");

$router->map('POST', "$entidad/pedidos/iniciar_revision/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $estado_anterior = null;

    $json_data = file_get_contents("php://input");
    $data = json_decode($json_data, true);

    $id_pedido = $data["id_pedido"] ?? null;

    $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id_pedido, &$estado_anterior) {
        if (!$id_pedido) {
            $codigo_error = "ERR-000003 | ID de pedido no proporcionado";
            $mensaje_error = "Debe proporcionar un ID de pedido";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $existe_pedido = $database->has(
            "TBL_CUSTOM_DABAR_PEDIDOS",
            [
                "ID" => $id_pedido,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]
        );

        if (!$existe_pedido) {
            $codigo_error = "ERR-000004 | Pedido no encontrado";
            $mensaje_error = "No existe un pedido con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $pedido_web = $database->get(
            "TBL_CUSTOM_DABAR_PEDIDO_WEB",
            "*",
            [
                "ID_PEDIDO" => $id_pedido,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]
        );

        if (!$pedido_web) {
            $codigo_error = "ERR-000005 | Pedido web no encontrado";
            $mensaje_error = "No se encontró el registro web del pedido";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if ($pedido_web["STATUS_WEB"] !== "REVISION DE INVENTARIO" && $pedido_web["STATUS_WEB"] !== "EN REVISION") {
            $codigo_error = "ERR-000006 | Estado inválido";
            $mensaje_error = "El pedido no está en estado REVISION DE INVENTARIO o EN REVISION";
            $tipo_error = "VALIDACIÓN DE ESTADO";
            return false;
        }

        $estado_anterior = $pedido_web["STATUS_WEB"];

        if ($pedido_web["STATUS_WEB"] === "REVISION DE INVENTARIO") {
            $update_web = $database->update(
                "TBL_CUSTOM_DABAR_PEDIDO_WEB",
                [
                    "STATUS_WEB" => "EN REVISION",
                    "FECHA_MODIFICACION" => date("Y-m-d H:i:s"),
                    "USUARIO_ACTUALIZACION" => $USUARIO
                ],
                [
                    "ID_PEDIDO" => $id_pedido,
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ARCHIVADO" => 0
                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = "BD-000025 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $historial_registrado = registrar_historial_status($database, $INSTANCIA, $id_pedido, "EN REVISION", $USUARIO);
            if(!$historial_registrado)
            {
                $error_info = $database->error();
                $codigo_error = "BD-000026 | " . $error_info[1];
                $mensaje_error = "Error al registrar historial: " . ($error_info[2] ?? "Error desconocido");
                $tipo_error = "CONSULTA SQL";
                return false;
            }
        }

        return true;
    }, true);

    if (!$mensaje_error) {
        $mensaje = $estado_anterior === "REVISION DE INVENTARIO"
            ? "El estado del pedido se ha cambiado a EN REVISION"
            : "Continuando con la revisión del pedido";

        $response = [
            "response" => "success",
            "title" => "¡Revisión iniciada!",
            "message" => $mensaje
        ];
    } else {
        $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
            $database->insert(
                "TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "POST::/pedidos/iniciar_revision/",
                    "UBICACION_ARCHIVO" => "dabar.php",
                    "USUARIO_INCIDENCIA" => $USUARIO
                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $id_error = $database->id();
            return true;
        }, true);

        if ($respuesta_log_errores) {
            $response = [
                "response" => "error",
                "title" => "No se pudo iniciar la revisión",
                "message" => "No se pudo iniciar la revisión <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
            ];
        } else {
            $response = [
                "response" => "error",
                "title" => "No se pudo iniciar la revisión",
                "message" => "No se pudo iniciar la revisión. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        }
    }

    print_r(json_encode($response));
}, $entidad . "_iniciar_revision");

$router->map('GET', "$entidad/pedidos/obtener_productos_pedido/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $id_pedido = isset($_REQUEST["id_pedido"]) ? (int) $_REQUEST["id_pedido"] : null;
    $id_folio_anterior = isset($_REQUEST["id_folio_anterior"]) ? (int) $_REQUEST["id_folio_anterior"] : null;
    $id_folio_siguiente = isset($_REQUEST["id_folio_siguiente"]) ? (int) $_REQUEST["id_folio_siguiente"] : null;

    $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id_pedido, $id_folio_anterior, $id_folio_siguiente, &$productos) {
        $ids_pedidos = [];

        if ($id_pedido) {
            $ids_pedidos[] = $id_pedido;
        }

        if ($id_folio_anterior) {
            $ids_pedidos[] = $id_folio_anterior;
        }

        if ($id_folio_siguiente) {
            $ids_pedidos[] = $id_folio_siguiente;
        }

        if (empty($ids_pedidos)) {
            $codigo_error = "ERR-000007 | No se proporcionaron IDs de pedidos";
            $mensaje_error = "Debe proporcionar al menos un ID de pedido";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $placeholders = implode(',', array_fill(0, count($ids_pedidos), '?'));
        $sql = "SELECT pp.*
                FROM TBL_CUSTOM_DABAR_PEDIDO_PRODUCTOS pp
                INNER JOIN TBL_CUSTOM_DABAR_PEDIDOS p ON pp.ID_PEDIDO = p.ID
                WHERE pp.ID_PEDIDO IN ($placeholders)
                  AND pp.ARCHIVADO = 0
                  AND p.ARCHIVADO = 0
                  AND p.ID_INSTANCIA = ?
                ORDER BY pp.ID ASC";

        $params = array_merge($ids_pedidos, [$INSTANCIA]);
        $stmt = $database->pdo->prepare($sql);

        if (!$stmt->execute($params)) {
            $error_info = $stmt->errorInfo();
            $codigo_error = "BD-000026 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return true;
    }, true);

    if (!$mensaje_error) {
        $response = [
            "response" => "success",
            "title" => "¡Datos obtenidos correctamente!",
            "message" => "Se han obtenido los productos correctamente",
            "data" => $productos
        ];
    } else {
        $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
            $database->insert(
                "TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "GET::/pedidos/obtener_productos_pedido/",
                    "UBICACION_ARCHIVO" => "dabar.php",
                    "USUARIO_INCIDENCIA" => $USUARIO
                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $id_error = $database->id();
            return true;
        }, true);

        if ($respuesta_log_errores) {
            $response = [
                "response" => "error",
                "title" => "No se pudo obtener la información",
                "message" => "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
            ];
        } else {
            $response = [
                "response" => "error",
                "title" => "No se pudo obtener la información",
                "message" => "No se pudo obtener la información. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        }
    }

    print_r(json_encode($response));
}, $entidad . "_obtener_productos_pedido");

$router->map('POST', "$entidad/pedidos/finalizar_revision/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $productos_actualizados_count = 0;

    $json_data = file_get_contents("php://input");
    $data = json_decode($json_data, true);

    $id_pedido = $data["id_pedido"] ?? null;
    $notas = $data["notas"] ?? "";
    $productos = $data["productos"] ?? [];

    $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id_pedido, $notas, $productos, &$productos_actualizados_count) {
        if (!$id_pedido) {
            $codigo_error = "ERR-000001 | ID de pedido no proporcionado";
            $mensaje_error = "Debe proporcionar un ID de pedido";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $existe_pedido = $database->has(
            "TBL_CUSTOM_DABAR_PEDIDOS",
            [
                "ID" => $id_pedido,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]
        );

        if (!$existe_pedido) {
            $codigo_error = "ERR-000002 | Pedido no encontrado";
            $mensaje_error = "No existe un pedido con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        foreach ($productos as $producto) {
            $id_producto = $producto["ID"] ?? null;
            $cantidad_disponible = isset($producto["CANTIDAD_DISPONIBLE"]) ? (int) $producto["CANTIDAD_DISPONIBLE"] : 0;

            if (!$id_producto) {
                $codigo_error = "ERR-000009 | ID de producto no proporcionado";
                $mensaje_error = "Debe proporcionar un ID de producto";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }


            $existe_producto = $database->has(
                "TBL_CUSTOM_DABAR_PEDIDO_PRODUCTOS",
                [
                    "ID" => $id_producto,
                    "ARCHIVADO" => 0
                ]
            );

            if (!$existe_producto) {
                $codigo_error = "ERR-000008 | Producto no encontrado";
                $mensaje_error = "No existe un producto con este ID o no está vinculado con el pedido";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }

            $update_producto = $database->update(
                "TBL_CUSTOM_DABAR_PEDIDO_PRODUCTOS",
                [
                    "CANTIDAD_DISPONIBLE" => $cantidad_disponible
                ],
                [
                    "ID" => $id_producto,
                    "ARCHIVADO" => 0
                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = "BD-000022 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $rows_affected = $update_producto->rowCount();
            if ($rows_affected > 0) {
                $productos_actualizados_count++;
            }
        }

        $update_pedido = $database->update(
            "TBL_CUSTOM_DABAR_PEDIDOS",
            [
                "NOTA" => $notas,
                "USUARIO_ACTUALIZACION" => $USUARIO
            ],
            [
                "ID" => $id_pedido,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]
        );

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BD-000023 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $update_web = $database->update(
            "TBL_CUSTOM_DABAR_PEDIDO_WEB",
            [
                "STATUS_WEB" => "REVISADO",
                "FECHA_MODIFICACION" => date("Y-m-d H:i:s"),
                "USUARIO_ACTUALIZACION" => $USUARIO
            ],
            [
                "ID_PEDIDO" => $id_pedido,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]
        );

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BD-000024 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $historial_registrado = registrar_historial_status($database, $INSTANCIA, $id_pedido, "REVISADO", $USUARIO);
        if(!$historial_registrado)
        {
            $error_info = $database->error();
            $codigo_error = "BD-000027 | " . $error_info[1];
            $mensaje_error = "Error al registrar historial: " . ($error_info[2] ?? "Error desconocido");
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;
    }, true);

    if (!$mensaje_error) {
        $response = [
            "response" => "success",
            "title" => "¡Revisión finalizada!",
            "message" => "La revisión del pedido se ha completado exitosamente. Se actualizaron " . $productos_actualizados_count . " producto(s)",
            "productos_actualizados" => $productos_actualizados_count
        ];
    } else {
        $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
            $database->insert(
                "TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "POST::/pedidos/finalizar_revision/",
                    "UBICACION_ARCHIVO" => "dabar.php",
                    "USUARIO_INCIDENCIA" => $USUARIO
                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $id_error = $database->id();
            return true;
        }, true);

        if ($respuesta_log_errores) {
            $response = [
                "response" => "error",
                "title" => "No se pudo finalizar la revisión",
                "message" => "No se pudo finalizar la revisión <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
            ];
        } else {
            $response = [
                "response" => "error",
                "title" => "No se pudo finalizar la revisión",
                "message" => "No se pudo finalizar la revisión. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        }
    }

    print_r(json_encode($response));
}, $entidad . "_finalizar_revision");



// EMPACADOR
$router->map('GET', "$entidad/empacador/listar_para_empacar/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $data = null;
    $id_error = null;

    $pagina = isset($_GET['pagina']) ? max(1, (int)$_GET['pagina']) : 1;
    $registros_pagina = isset($_GET['registros_pagina']) ? max(1, (int)$_GET['registros_pagina']) : 25;
    $busqueda = $_REQUEST["busqueda"] ?? null;
    $folio = isset($_GET['folio']) ? trim((string)$_GET['folio']) : '';
    $offset = ($pagina - 1) * $registros_pagina;

    $respuesta = $database->action(function($db) use (&$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $pagina, $registros_pagina, $offset, &$data, $busqueda, $folio) {

        $formatear_fecha = function($fecha) {
            if(empty($fecha)) return '';
            $timestamp = strtotime($fecha);
            if($timestamp === false) return $fecha;
            return date('d/m/Y H:i:s', $timestamp);
        };

        $resumir_productos = function ($id_pedido) use ($db, $INSTANCIA) {
            $max_saltos = 5;
            $saltos = 0;
            $id_cursor = (int)$id_pedido;

            while (true) {
                $productos = $db->select('TBL_CUSTOM_DABAR_PEDIDO_PRODUCTOS', '*',
                                                [
                                                    'AND' => [
                                                                'ID_PEDIDO' => $id_cursor,
                                                                'ARCHIVADO' => 0
                                                            ],
                                                    'ORDER' => ['ID' => 'ASC']
                                                ]
                                        );

                $error_info = $db->error();
                if ($error_info[2])
                {
                    return [
                                'error' => true,
                                'codigo' => 'BDC-000701',
                                'mensaje' => $error_info[2]
                            ];
                }

                if ($productos && count($productos) > 0)
                {
                    $total_articulos = count($productos);
                    $total_piezas = 0.0;
                    foreach ($productos as $p)
                    {
                        $total_piezas += isset($p['CANTIDAD_REQUERIDA']) ? (float)$p['CANTIDAD_REQUERIDA'] : 0.0;
                    }
                    return [
                                'error' => false,
                                'resumen' => [
                                                'total_articulos' => (int)$total_articulos,
                                                'total_piezas' => (float)$total_piezas
                                            ],
                                'id_origen_productos' => $id_cursor,
                                'saltos_retroceso' => $saltos
                            ];
                }

                if ($saltos >= $max_saltos)
                {
                    return [
                                'error' => false,
                                'resumen' => [
                                                'total_articulos' => 0,
                                                'total_piezas' => 0
                                            ],
                                'id_origen_productos' => null,
                                'saltos_retroceso' => $saltos
                            ];
                }

                $prev_id = $db->get('TBL_CUSTOM_DABAR_PEDIDOS', 'ID_FOLIO_ANTERIOR',
                                        [
                                            'AND' =>[
                                                        'ID_INSTANCIA' => $INSTANCIA,
                                                        'ID' => $id_cursor,
                                                        'ARCHIVADO' => 0
                                                    ]
                                        ]
                                    );

                $error_info = $db->error();
                if ($error_info[2])
                {
                    return [
                                'error' => true,
                                'codigo' => 'BDC-000702',
                                'mensaje' => $error_info[2]
                            ];
                }

                if (!$prev_id)
                {
                    return [
                                'error' => false,
                                'resumen' => [
                                                'total_articulos' => 0,
                                                'total_piezas' => 0
                                            ],
                                'id_origen_productos' => null,
                                'saltos_retroceso' => $saltos
                            ];
                }
                $id_cursor = (int)$prev_id;
                $saltos++;
            }
        };

        $where = [
                    'AND' => [
                                'web.ID_INSTANCIA' => $INSTANCIA,
                                'web.STATUS_WEB' => 'PREPARACIÓN DE PEDIDO',
                                'web.ARCHIVADO' => 0,
                                'p.ARCHIVADO' => 0,
                                'p.FECHA[>]' => '2025-11-01 00:00:00',
                                'p.STATUS[!]' => 'Cancelada'
                            ]
                ];

        if ($folio !== '')
        {
            $where['AND']['p.FOLIO_MICROSIP'] = $folio;
        }

        if ($busqueda !== '')
        {
            $where['AND']['OR'] = [
                                    'p.NOMBRE_CLIENTE[~]' => $busqueda,
                                    'p.FOLIO_MICROSIP[~]' => $busqueda
                                ];
        }

        $total_registros = $db->count('TBL_CUSTOM_DABAR_PEDIDO_WEB(web)',
                                            [
                                                "[>]TBL_CUSTOM_DABAR_PEDIDOS(p)" => [
                                                                                        "web.ID_PEDIDO" => "ID",
                                                                                        "web.ID_INSTANCIA" => "ID_INSTANCIA"
                                                                                    ]
                                            ],
                                            'web.ID',
                                            $where
        );

        $error_info = $db->error();
        if ($error_info[2])
        {
            $codigo_error = 'BDC-000703';
            $mensaje_error = $error_info[2];
            $tipo_error = 'DATABASE';
            return false;
        }

        if ((int)$total_registros === 0)
        {
            $data = [
                        'pagina' => $pagina,
                        'registros_pagina' => $registros_pagina,
                        'total_registros' => 0,
                        'items' => []
                    ];
            return true;
        }

        // Listado paginado (ORDER y LIMIT dentro del where)
        $where['ORDER'] = Medoo\Medoo::raw("DATE(p.FECHA) ASC, CASE WHEN p.HORARIO_RECEPCION='AM' THEN 0 ELSE 1 END ASC, p.FECHA ASC, p.ID ASC");
        $where['LIMIT'] = [$offset, $registros_pagina];

        $filas = $db->select(
                                'TBL_CUSTOM_DABAR_PEDIDO_WEB(web)',
                                                                [
                                                                    "[>]TBL_CUSTOM_DABAR_PEDIDOS(p)" => [
                                                                                                            "web.ID_PEDIDO" => "ID",
                                                                                                            "web.ID_INSTANCIA" => "ID_INSTANCIA"
                                                                                                        ]
                                                                ],
                                                                [
                                                                    'web.ID(id_web)',
                                                                    'web.ID_PEDIDO(id_pedido)',
                                                                    'p.FOLIO_MICROSIP(folio)',
                                                                    'p.NOMBRE_CLIENTE(cliente)',
                                                                    'p.PRIORIDAD(prioridad)', // PARA DEVOLVER LA PRIORIDAD DEL PEDIDO
                                                                    'p.FECHA(fecha)',
                                                                    'p.HORARIO_RECEPCION(horario_recepcion)'
                                                                ],
                                                                $where
                            );

        $error_info = $db->error();
        if ($error_info[2])
        {
            $codigo_error = 'BDC-000704';
            $mensaje_error = $error_info[2];
            $tipo_error = 'DATABASE';
            return false;
        }

        $items = [];
        foreach ($filas as $row)
        {
            $sum = $resumir_productos((int)$row['id_pedido']);
            if (isset($sum['error']) && $sum['error'] === true)
            {
                $codigo_error = $sum['codigo'];
                $mensaje_error = $sum['mensaje'];
                $tipo_error = 'DATABASE';
                return false;
            }

            $items[] =[
                        'id_web' => (int)$row['id_web'],
                        'id_pedido' => (int)$row['id_pedido'],
                        'folio' => (string)$row['folio'],
                        'cliente' => (string)$row['cliente'],
                        'prioridad' => (string)($row['prioridad'] ?? 'BAJA'), //Para devolver la prioridad del pedido
                        'fecha' => $formatear_fecha($row['fecha']),
                        'horario_recepcion' => (string)$row['horario_recepcion'],
                        'resumen_productos' => $sum['resumen'],
                        'id_origen_productos' => $sum['id_origen_productos'],
                        'saltos_retroceso' => $sum['saltos_retroceso']
                    ];
        }

        $data = [
                    'pagina' => $pagina,
                    'registros_pagina' => $registros_pagina,
                    'total_registros' => (int)$total_registros,
                    'items' => $items
                ];

        return true;
    }, true);

    if (!$mensaje_error)
    {
        $response = [
                        'response' => 'success',
                        'title' => 'Pedidos para empacar',
                        'message' => 'Listado generado correctamente',
                        'data' => $data
                    ];
        print_r(json_encode($response));
        return;
    }
    else
    {
        $respuesta_log_errores = $database->action(function($db) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
            $db->insert('TBL_KUBOTIX_SOPORTE_LOG_ERRORES', [
                                                                'ID_INSTANCIA' => $INSTANCIA,
                                                                'TIPO' => $tipo_error,
                                                                'CODIGO' => $codigo_error,
                                                                'DESCRIPCION' => $mensaje_error,
                                                                'RUTA_SERVICIO' => 'GET::/empacador/listar_para_empacar/',
                                                                'UBICACION_ARCHIVO' => 'empacador_listar_para_empacar.php',
                                                                'USUARIO_INCIDENCIA' => $USUARIO
                                                            ]
                        );

            $error_info = $db->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
            $id_error = $db->id();
            return true;
        }, true);

        if ($respuesta_log_errores)
        {
            $response = [
                            'response' => 'error',
                            'title' => 'No se pudo listar los pedidos',
                            'message' => "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>".$id_error."</span></b>"
                        ];
        }
        else
        {
            $response = [
                            'response' => 'error',
                            'title' => 'No se pudo listar los pedidos',
                            'message' => "No se pudo obtener la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envíe una captura del error </strong>"
                        ];
        }
    }
    print_r(json_encode($response));
}, $entidad . "_empacador_listar_para_empacar");

$router->map('GET', "$entidad/empacador/detalles_pedido_empacar/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $data = null;
    $id_error = null;

    $id_pedido = isset($_GET['id_pedido']) ? (int)$_GET['id_pedido'] : 0;

    $respuesta = $database->action(function($db) use (&$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $id_pedido, &$data) {

        $formatear_fecha = function($fecha) {
            if(empty($fecha)) return '';
            $timestamp = strtotime($fecha);
            if($timestamp === false) return $fecha;
            return date('d/m/Y H:i:s', $timestamp);
        };

        $resolver_productos = function($id_inicial) use ($db, $INSTANCIA) {
            $max_saltos = 5;
            $saltos = 0;
            $id_cursor = (int)$id_inicial;

            while (true) {
                $productos = $db->select('TBL_CUSTOM_DABAR_PEDIDO_PRODUCTOS', [
                                                                                'NOMBRE_PRODUCTO',
                                                                                'CANTIDAD_REQUERIDA'
                                                                            ],
                                                                            [
                                                                                'AND' => [
                                                                                    'ID_PEDIDO' => $id_cursor,
                                                                                    'ARCHIVADO' => 0
                                                                                ],
                                                                                'ORDER' => ['ID' => 'ASC']
                                                                            ]
                                        );

                $error_info = $db->error();
                if ($error_info[2])
                {
                    return [
                                'ok' => false,
                                'error' => 'BDC-000802',
                                'mensaje' => $error_info[2]
                            ];
                }

                if ($productos && count($productos) > 0)
                {
                    $total_articulos = count($productos);
                    $total_piezas = 0.0;
                    foreach ($productos as $p)
                    {
                        $total_piezas += isset($p['CANTIDAD_REQUERIDA']) ? (float)$p['CANTIDAD_REQUERIDA'] : 0.0;
                    }

                    return [
                                'ok' => true,
                                'productos' => $productos,
                                'id_origen_productos' => $id_cursor,
                                'saltos_retroceso' => $saltos,
                                'resumen' => [
                                                'total_articulos' => (int)$total_articulos,
                                                'total_piezas' => (float)$total_piezas
                                            ]
                            ];
                }

                if ($saltos >= $max_saltos)
                {
                    return [
                                'ok' => true,
                                'productos' => [],
                                'id_origen_productos' => null,
                                'saltos_retroceso' => $saltos,
                                'resumen' => ['total_articulos' => 0, 'total_piezas' => 0]
                            ];
                }

                $prev_id = $db->get('TBL_CUSTOM_DABAR_PEDIDOS', 'ID_FOLIO_ANTERIOR', [
                                                                                        'AND' => [
                                                                                            'ID_INSTANCIA' => $INSTANCIA,
                                                                                            'ID' => $id_cursor,
                                                                                            'ARCHIVADO' => 0
                                                                                        ]
                                                                                    ]
                                    );

                $error_info = $db->error();
                if ($error_info[2])
                {
                    return [
                                'ok' => false,
                                'error' => 'BDC-000802',
                                'mensaje' => $error_info[2]
                            ];
                }

                if (!$prev_id) {
                    return [
                                'ok' => true,
                                'productos' => [],
                                'id_origen_productos' => null,
                                'saltos_retroceso' => $saltos,
                                'resumen' => [
                                                'total_articulos' => 0,
                                                'total_piezas' => 0
                                            ]
                            ];
                }

                $id_cursor = (int)$prev_id;
                $saltos++;
            }
        };

        if ($id_pedido <= 0)
        {
            $codigo_error = 'NDC-400';
            $mensaje_error = 'Parámetro id_pedido es requerido';
            $tipo_error = 'VALIDACION';
            return false;
        }

        $existe = $db->has('TBL_CUSTOM_DABAR_PEDIDOS', [
                                                        'AND' => [
                                                                    'ID_INSTANCIA' => $INSTANCIA,
                                                                    'ID' => $id_pedido,
                                                                    'ARCHIVADO' => 0
                                                                ]
                                                        ]
                            );

        $error_info = $db->error();
        if ($error_info[2])
        {
            $codigo_error = 'BDC-000803';
            $mensaje_error = $error_info[2];
            $tipo_error = 'DATABASE';
            return false;
        }

        if (!$existe)
        {
            $codigo_error = 'NDC-404';
            $mensaje_error = 'Pedido no encontrado';
            $tipo_error = 'VALIDACION';
            return false;
        }

        // Obtener pedido
        $pedido = $db->get('TBL_CUSTOM_DABAR_PEDIDOS', [
                                                            'ID',
                                                            'FOLIO_MICROSIP',
                                                            'NOMBRE_CLIENTE',
                                                            'DIRECCION',
                                                            'FECHA',
                                                            'HORARIO_RECEPCION',
                                                            'CIUDAD',
                                                            'PRECIO',
                                                            'DESCRIPCION',
                                                            'NOTA',
                                                            'RFC',
                                                            'TELEFONO',
                                                            'TELEFONO_2',
                                                        ],
                                                        [
                                                            'AND' => [
                                                                        'ID_INSTANCIA' => $INSTANCIA,
                                                                        'ID' => $id_pedido,
                                                                        'ARCHIVADO' => 0
                                                                    ]
                                                        ]
                            );

        $error_info = $db->error();
        if ($error_info[2])
        {
            $codigo_error = 'BDC-000804';
            $mensaje_error = $error_info[2];
            $tipo_error = 'DATABASE';
            return false;
        }

        if (!$pedido)
        {
            $codigo_error = 'NDC-404';
            $mensaje_error = 'No se pudieron leer los datos del pedido';
            $tipo_error = 'VALIDACION';
            return false;
        }

        $res = $resolver_productos((int)$pedido['ID']);
        if (!$res['ok'])
        {
            $codigo_error = isset($res['error']) ? $res['error'] : 'BDC-000805';
            $mensaje_error = isset($res['mensaje']) ? $res['mensaje'] : 'Error al resolver productos';
            $tipo_error = 'DATABASE';
            return false;
        }

        $data = [
                    'pedido' => [
                                    'id_pedido' => (int)$pedido['ID'],
                                    'folio' => (string)$pedido['FOLIO_MICROSIP'],
                                    'cliente' => (string)$pedido['NOMBRE_CLIENTE'],
                                    'direccion' => (string)$pedido['DIRECCION'],
                                    'fecha' => $formatear_fecha($pedido['FECHA']),
                                    'horario' => (string)$pedido['HORARIO_RECEPCION'],
                                    'ciudad' => isset($pedido['CIUDAD']) ? (string)$pedido['CIUDAD'] : '',
                                    'precio' => isset($pedido['PRECIO']) ? (float)$pedido['PRECIO'] : 0,
                                    'descripcion' => isset($pedido['DESCRIPCION']) ? (string)$pedido['DESCRIPCION'] : '',
                                    'nota' => isset($pedido['NOTA']) ? (string)$pedido['NOTA'] : '',
                                    'rfc' => isset($pedido['RFC']) ? (string)$pedido['RFC'] : '',
                                    'telefono' => isset($pedido['TELEFONO']) ? (string)$pedido['TELEFONO'] : '',
                                    'telefono_2' => isset($pedido['TELEFONO_2']) ? (string)$pedido['TELEFONO_2'] : ''
                                ],
                                'productos' => array_map(function($p) {
                                                                            return
                                                                            [
                                                                                'NOMBRE_PRODUCTO' => (string)$p['NOMBRE_PRODUCTO'],
                                                                                'CANTIDAD_REQUERIDA' => (float)$p['CANTIDAD_REQUERIDA']
                                                                            ];
                                                                        }, $res['productos']
                                                        ),
                                'resumen' => $res['resumen'],
                                'id_origen_productos' => $res['id_origen_productos'],
                                'saltos_retroceso' => $res['saltos_retroceso']
                ];
                return true;
    }, true);

    if (!$mensaje_error)
    {
        $response = [
                        'response' => 'success',
                        'title' => 'Detalle del pedido',
                        'message' => 'Datos obtenidos correctamente',
                        'data' => $data
                    ];
        print_r(json_encode($response));
        return;
    }
    else
    {
        $respuesta_log_errores = $database->action(function($db) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
        {
            $db->insert('TBL_KUBOTIX_SOPORTE_LOG_ERRORES',
                        [
                            'ID_INSTANCIA' => $INSTANCIA,
                            'TIPO' => $tipo_error,
                            'CODIGO' => $codigo_error,
                            'DESCRIPCION' => $mensaje_error,
                            'RUTA_SERVICIO' => 'GET::/empacador/detalles_pedido_empacar/',
                            'UBICACION_ARCHIVO' => 'empacador_detalles_pedido_empacar.php',
                            'USUARIO_INCIDENCIA' => $USUARIO
                        ]
            );

            $error_info = $db->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $id_error = $db->id();
            return true;
        }, true);

        if ($respuesta_log_errores)
        {
            $response = [
                            'response' => 'error',
                            'title' => 'No se pudo obtener el detalle',
                            'message' => "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>".$id_error."</span></b>"
                        ];
        }
        else
        {
            $response = [
                            'response' => 'error',
                            'title' => 'No se pudo obtener el detalle',
                            'message' => "No se pudo obtener la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envíe una captura del error </strong>"
                        ];
        }
    }
    print_r(json_encode($response));
}, $entidad . "_empacador_detalle_modal_pedido");

$router->map('PUT', "$entidad/empacador/guardar_y_finalizar/", function (){
    global $database, $INSTANCIA, $USUARIO, $global_repopath;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $id_error = null;
    $response = null;

    $upload_rel = "/public/dabar/EMPACADOR";
    $output_dir = rtrim($global_repopath, "/") . $upload_rel;
    $max_bytes = 10 * 1024 * 1024;
    $allow_mime = array('image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp');

    $raw = file_get_contents('php://input');
    $as_json = json_decode($raw, true);
    $body = is_array($as_json) ? $as_json : $_REQUEST;

    $id_pedido = isset($body['id_pedido']) ? $body['id_pedido'] : null;
    $num_cajas = isset($body['num_cajas']) ? $body['num_cajas'] : null;
    $peso_total_kg = array_key_exists('peso_total_kg', $body) ? $body['peso_total_kg'] : null;

    $num_atados = array_key_exists('num_atados', $body) ? $body['num_atados'] : null;
    $num_paquetes = array_key_exists('num_paquetes', $body) ? $body['num_paquetes'] : null;

    $c_seguro = array_key_exists('c_seguro', $body) ? $body['c_seguro'] : null;
    $importe = array_key_exists('importe', $body) ? $body['importe'] : null;
    $flete = isset($body['flete']) ? trim((string)$body['flete']) : null;
    $tipo_entrega = isset($body['tipo_entrega']) ? trim((string)$body['tipo_entrega']) : null;
    $ciudad = isset($body['ciudad']) ? trim((string)$body['ciudad']) : null;
    $direccion = isset($body['direccion']) ? trim((string)$body['direccion']) : null;
    $nota = isset($body['nota']) ? trim((string)$body['nota']) : null;
    $transporte = isset($body['transporte']) ? trim((string)$body['transporte']) : null;
    $id_paqueteria = isset($body['id_paqueteria']) ? $body['id_paqueteria'] : null;

    $folio_override = isset($body['folio']) ? trim((string)$body['folio']) : '';

    $fotos_dataurl = isset($body['fotos_dataurl']) ? $body['fotos_dataurl'] : null;
    $fotos_urls = isset($body['fotos_urls']) ? $body['fotos_urls'] : null;
    $meta = isset($body['meta']) ? $body['meta'] : null;

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $USUARIO, $id_pedido, $num_cajas,$num_atados, $num_paquetes, $c_seguro, $importe, $flete, $tipo_entrega, $ciudad, $direccion, $nota, $transporte , $peso_total_kg, $fotos_dataurl, $fotos_urls, $meta, $folio_override, $upload_rel, $output_dir, $max_bytes, $allow_mime, $id_paqueteria)
    {
        $parse_dataurl = function($dataurl)
        {
            if(strpos($dataurl, 'data:') !== 0) return [false, null, null];
            $parts = explode(',', $dataurl, 2);
            if(count($parts) !== 2) return [false, null, null];
            $meta = $parts[0];
            $b64 = $parts[1];
            $mime = null;
            if(preg_match('#data:(.*?);base64#', $meta, $m)) $mime = $m[1];
            $bytes = base64_decode($b64);
            if($bytes === false) return [false, null, null];
            return [true, $mime, $bytes];
        };

        $make_name = function($folio, $n, $ext, $reservados)
        {
            $base = $folio . "_ft" . $n;
            $name = $base . "." . $ext;
            $i = 2;
            while(in_array($name, $reservados, true))
            {
                $name = $base . "_" . $i . "." . $ext;
                $i++;
            }
            return $name;
        };

        $sanitize_folio = function($folio)
        {
            $folio = (string)$folio;
            if($folio === '') return '';
            return preg_replace('/[^A-Za-z0-9_\-]/', '', $folio);
        };

        $push_meta = function($idx) use ($meta)
        {
            if(is_array($meta) && isset($meta[$idx]) && is_array($meta[$idx]))
            {
                $m = $meta[$idx];
                return [
                            'box' => isset($m['box']) ? intval($m['box']) : null,
                            'taken_at' => isset($m['taken_at']) ? $m['taken_at'] : null
                        ];
            }
            return ['box' => null, 'taken_at' => null];
        };

        if(!$id_pedido)
        {
            $codigo_error = 'NDC-0201';
            $mensaje_error = 'Parámetros requeridos: id_pedido.';
            $tipo_error = 'VALIDACION';
            return false;
        }

        if($num_cajas === null || !is_numeric($num_cajas) || (int)$num_cajas < 0)
        {
            $codigo_error = 'NDC-0201';
            $mensaje_error = 'Parámetro requerido: num_cajas (mínimo 0).';
            $tipo_error = 'VALIDACION';
            return false;
        }

        if($num_atados === null || !is_numeric($num_atados) || (int)$num_atados < 0)
        {
            $codigo_error = 'NDC-0201';
            $mensaje_error = 'Parámetro requerido: num_atados (mínimo 0).';
            $tipo_error = 'VALIDACION';
            return false;
        }

        if($num_paquetes === null || !is_numeric($num_paquetes) || (int)$num_paquetes < 1)
        {
            $codigo_error = 'NDC-0201';
            $mensaje_error = 'Parámetro requerido: num_paquetes (mínimo 1).';
            $tipo_error = 'VALIDACION';
            return false;
        }

        if($peso_total_kg === null || !is_numeric($peso_total_kg) || (float)$peso_total_kg <= 0)
        {
            $codigo_error = 'NDC-0201';
            $mensaje_error = 'Parámetro requerido: peso_total_kg (mayor a 0).';
            $tipo_error = 'VALIDACION';
            return false;
        }

        if($c_seguro === null || !in_array((string)$c_seguro, ['0', '1'], true))
        {
            $codigo_error = 'NDC-0201';
            $mensaje_error = 'Parámetro requerido: c_seguro (0 o 1).';
            $tipo_error = 'VALIDACION';
            return false;
        }

        if($flete === null || !in_array((string)$flete, ['0', '1'], true))
        {
            $codigo_error = 'NDC-0201';
            $mensaje_error = 'Parámetro requerido: flete (0 o 1).';
            $tipo_error = 'VALIDACION';
            return false;
        }

        $flete_txt = ((int)$flete === 1) ? 'Pagado' : 'Por cobrar';

        if(!$tipo_entrega || !in_array($tipo_entrega, ['Domicilio', 'Ocurre'], true))
        {
            $codigo_error = 'NDC-0201';
            $mensaje_error = 'Parámetro requerido: tipo_entrega (Domicilio u Ocurre).';
            $tipo_error = 'VALIDACION';
            return false;
        }

        if($id_paqueteria === null || !is_numeric($id_paqueteria) || (int)$id_paqueteria <= 0)
        {
            $codigo_error = 'NDC-0201';
            $mensaje_error = 'Parámetro requerido: id_paqueteria válido.';
            $tipo_error = 'VALIDACION';
            return false;
        }

        $id_paqueteria = (int)$id_paqueteria;

        $paqueteria_nombre = $database->get(
                                                'TBL_CUSTOM_DABAR_PAQUETERIAS',
                                                'PAQUETERIA',
                                                [
                                                    'ID' => $id_paqueteria,
                                                    'ARCHIVADO' => 0,
                                                    'OCULTO' => 'N'
                                                ]
                                            );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = 'BDC-0206';
            $mensaje_error = $error_info[2];
            $tipo_error = 'DATABASE';
            return false;
        }

        if(!$paqueteria_nombre)
        {
            $codigo_error = 'NDC-0201';
            $mensaje_error = 'La paquetería seleccionada no existe o no está disponible.';
            $tipo_error = 'VALIDACION';
            return false;
        }

        $transporte = trim((string)$paqueteria_nombre);

        if(!$transporte || mb_strlen($transporte) > 100)
        {
            $codigo_error = 'NDC-0201';
            $mensaje_error = 'Parámetro requerido: transporte (1 a 100 caracteres).';
            $tipo_error = 'VALIDACION';
            return false;
        }

        if(!file_exists($output_dir)) @mkdir($output_dir, 0755, true);
        if(!is_dir($output_dir) || !is_writable($output_dir))
        {
            $codigo_error = 'SOP-0201';
            $mensaje_error = 'Directorio no disponible para guardar fotos.';
            $tipo_error = 'FS';
            return false;
        }

        $tareas = [];
        if(is_array($fotos_dataurl))
        {
            for($i = 0; $i < count($fotos_dataurl); $i++)
            {
                $tareas[] = ['tipo' => 'dataurl', 'payload' => $fotos_dataurl[$i], 'meta' => $push_meta($i)];
            }
        }
        if(is_array($fotos_urls))
        {
            for($i = 0; $i < count($fotos_urls); $i++)
            {
                $tareas[] = ['tipo' => 'url', 'payload' => $fotos_urls[$i], 'meta' => $push_meta($i)];
            }
        }
        if(!count($tareas))
        {
            $codigo_error = 'NDC-0202';
            $mensaje_error = 'No se recibieron fotos.';
            $tipo_error = 'VALIDACION';
            return false;
        }

        $folio = $sanitize_folio($folio_override);
        if($folio === '')
        {
            $row = $database->get('TBL_CUSTOM_DABAR_PEDIDOS', 'FOLIO_MICROSIP', [
                                                                                    'ID_INSTANCIA' => $INSTANCIA,
                                                                                    'ID' => $id_pedido,
                                                                                    'ARCHIVADO' => 0
                                                                                ]);
            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = 'BDC-0201';
                $mensaje_error = $error_info[2];
                $tipo_error = 'DATABASE';
                return false;
            }
            $folio = $row ? $sanitize_folio($row) : $sanitize_folio('PD_' . $id_pedido);
        }

        $meta_fotos = [];
        $written_files = [];
        $reservados = [];

        for($i = 0; $i < count($tareas); $i++)
        {
            $tipo = $tareas[$i]['tipo'];
            $m = $tareas[$i]['meta'];
            $box = isset($m['box']) ? $m['box'] : null;
            $taken_at = (isset($m['taken_at']) && $m['taken_at']) ? $m['taken_at'] : gmdate('c');

            if($tipo === 'dataurl')
            {
                list($okp, $mime, $bytes) = $parse_dataurl($tareas[$i]['payload']);
                if(!$okp || !$mime || !$bytes)
                {
                    $codigo_error = 'NDC-0206';
                    $mensaje_error = 'dataURL inválido';
                    $tipo_error = 'ARCHIVO';
                    if(!empty($written_files)) foreach($written_files as $p) @unlink($p);
                    return false;
                }
                if(strlen($bytes) > $max_bytes)
                {
                    $codigo_error = 'NDC-0203';
                    $mensaje_error = 'Foto > 10MB';
                    $tipo_error = 'ARCHIVO';
                    if(!empty($written_files)) foreach($written_files as $p) @unlink($p);
                    return false;
                }
                if(!isset($allow_mime[$mime]))
                {
                    $codigo_error = 'NDC-0204';
                    $mensaje_error = 'MIME no permitido';
                    $tipo_error = 'ARCHIVO';
                    if(!empty($written_files)) foreach($written_files as $p) @unlink($p);
                    return false;
                }

                $ext = $allow_mime[$mime];
                $filename = $make_name($folio, $i + 1, $ext, $reservados);
                $reservados[] = $filename;

                $path = $output_dir . '/' . $filename;
                $okw = @file_put_contents($path, $bytes);
                if($okw === false)
                {
                    $codigo_error = 'SOP-0202';
                    $mensaje_error = 'No se pudo escribir archivo';
                    $tipo_error = 'FS';
                    if(!empty($written_files)) foreach($written_files as $p) @unlink($p);
                    return false;
                }
                $written_files[] = $path;

                $meta_fotos[] = [
                                    'filename' => $filename,
                                    'box' => $box,
                                    'taken_at' => $taken_at,
                                    'url' => $upload_rel . '/' . $filename
                                ];
            }
            else
            {
                $purl = parse_url($tareas[$i]['payload']);
                $fn = isset($purl['path']) ? basename($purl['path']) : ($folio . '_ft' . ($i + 1));
                $candidate = $fn; $k = 2;
                while(in_array($candidate, $reservados, true))
                {
                    $name = pathinfo($fn, PATHINFO_FILENAME);
                    $extx = pathinfo($fn, PATHINFO_EXTENSION);
                    $candidate = $name . "_" . $k . ($extx ? "." . $extx : "");
                    $k++;
                }
                $reservados[] = $candidate;

                $meta_fotos[] = [
                                    'filename' => $candidate,
                                    'box' => $box,
                                    'taken_at' => $taken_at,
                                    'url' => $tareas[$i]['payload']
                                ];
            }
        }

        $foto_json = json_encode($meta_fotos);

        $existe = $database->has('TBL_CUSTOM_DABAR_PEDIDO_WEB', [
                                                                    'ID_INSTANCIA' => $INSTANCIA,
                                                                    'ID_PEDIDO' => $id_pedido
                                                                ]);
        $error_info = $database->error();
        if($error_info[2])
        {
            if(!empty($written_files)) foreach($written_files as $p) @unlink($p);
            $codigo_error = 'BDC-0202';
            $mensaje_error = $error_info[2];
            $tipo_error = 'DATABASE';
            return false;
        }

        if($existe)
        {
            $database->update('TBL_CUSTOM_DABAR_PEDIDO_WEB', [
                                                                'NUM_CAJAS' => $num_cajas,
                                                                'PESO' => $peso_total_kg,
                                                                'ATADOS' => (int)$num_atados,
                                                                'PAQUETES' => (int)$num_paquetes,
                                                                'C_SEGURO' => (int)$c_seguro,
                                                                'FLETE' => $flete_txt,
                                                                'TIPO_ENTREGA' => $tipo_entrega,
                                                                'ID_PAQUETERIA' => $id_paqueteria,
                                                                'TRANSPORTE' => $transporte,
                                                                'FOTOGRAFIA' => $foto_json,
                                                                'STATUS_WEB' => 'EMPACADO'
                                                            ], [
                                                                'ID_INSTANCIA' => $INSTANCIA,
                                                                'ID_PEDIDO' => $id_pedido
                                                            ]);
            $error_info = $database->error();
            if($error_info[2])
            {
                if(!empty($written_files)) foreach($written_files as $p) @unlink($p);
                $codigo_error = 'BDC-0203';
                $mensaje_error = $error_info[2];
                $tipo_error = 'DATABASE';
                return false;
            }
        }
        else
        {
            $database->insert('TBL_CUSTOM_DABAR_PEDIDO_WEB', [
                                                                'ID_INSTANCIA' => $INSTANCIA,
                                                                'ID_PEDIDO' => $id_pedido,
                                                                'NUM_CAJAS' => (int)$num_cajas,
                                                                'ATADOS' => (int)$num_atados,
                                                                'PAQUETES' => (int)$num_paquetes,
                                                                'C_SEGURO' => (int)$c_seguro,
                                                                'FLETE' => $flete_txt,
                                                                'ID_PAQUETERIA' => $id_paqueteria,
                                                                'TIPO_ENTREGA' => $tipo_entrega,
                                                                'TRANSPORTE' => $transporte,
                                                                'PESO' => (float)$peso_total_kg,
                                                                'FOTOGRAFIA' => $foto_json,
                                                                'STATUS_WEB' => 'EMPACADO'
                                                            ]);
            $error_info = $database->error();
            if($error_info[2])
            {
                if(!empty($written_files)) foreach($written_files as $p) @unlink($p);
                $codigo_error = 'BDC-0204';
                $mensaje_error = $error_info[2];
                $tipo_error = 'DATABASE';
                return false;
            }
        }

        if($ciudad !== null || $importe !== null || $direccion !== null || $nota !== null)
        {
            $update_pedido = [];
            if($ciudad !== null)
            {
                $update_pedido['CIUDAD'] = $ciudad;
            }
            if($importe !== null)
            {
                $update_pedido['PRECIO'] = (float)$importe;
            }
            if($direccion !== null)
            {
                $update_pedido['DIRECCION'] = $direccion;
            }
            if($nota !== null)
            {
                $update_pedido['NOTA'] = $nota;
            }
            if(!empty($update_pedido))
            {
                $update_pedido['USUARIO_ACTUALIZACION'] = $USUARIO;
                $database->update('TBL_CUSTOM_DABAR_PEDIDOS', $update_pedido, [
                    'ID_INSTANCIA' => $INSTANCIA,
                    'ID' => $id_pedido,
                    'ARCHIVADO' => 0
                ]);
                $error_info = $database->error();
                if($error_info[2])
                {
                    if(!empty($written_files)) foreach($written_files as $p) @unlink($p);
                    $codigo_error = 'BDC-0206';
                    $mensaje_error = 'Error al actualizar pedido: ' . $error_info[2];
                    $tipo_error = 'DATABASE';
                    return false;
                }
            }
        }

        // ---  BLOQUE HISTORIAL: INSERTAR REGISTRO DE CAMBIO A EMPACADO ---
        // =========================================================================
        $database->insert('TBL_CUSTOM_DABAR_PEDIDOS_HISTORIAL', [
            'ID_INSTANCIA' => $INSTANCIA,
            'ID_PEDIDO' => $id_pedido,
            'STATUS_WEB' => 'EMPACADO',
            'STATUS_ORDEN' => 5, // Orden 5 para EMPACADO
            'ARCHIVADO' => 0,
            // 'FECHA_CREACION' => Se genera automático por la BD
            'USUARIO_CREACION' => $USUARIO
        ]);

        $error_info = $database->error();
        if($error_info[2])
        {
            // Si falla el historial, borramos las fotos y revertimos la transacción (al retornar false)
            if(!empty($written_files)) foreach($written_files as $p) @unlink($p);
            $codigo_error = 'BDC-0205';
            $mensaje_error = 'Error al guardar historial: ' . $error_info[2];
            $tipo_error = 'DATABASE';
            return false;
        }
        // =========================================================================
        // --- FIN BLOQUE ---
        $GLOBALS['__gyf__data'] = [
                                        'id_pedido' => $id_pedido,
                                        'folio' => $folio,
                                        'num_cajas' => (int)$num_cajas,
                                        'num_atados' => (int)$num_atados,
                                        'num_paquetes' => (int)$num_paquetes,
                                        'c_seguro' => (int)$c_seguro,
                                        'FLETE' => $flete_txt,
                                        'tipo_entrega' => $tipo_entrega,
                                        'id_paqueteria' => (int)$id_paqueteria,
                                        'transporte' => $transporte,
                                        'peso_total_kg' => (float)$peso_total_kg,
                                        'fotos' => $meta_fotos
                                    ];

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        'response' => 'success',
                        'title' => 'Empacado',
                        'message' => 'Pedido actualizado y fotos registradas.',
                        'data' => (isset($GLOBALS['__gyf__data']) ? $GLOBALS['__gyf__data'] : null)
                    ];
        print_r(json_encode($response));
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
        {
            $database->insert('TBL_KUBOTIX_SOPORTE_LOG_ERRORES', [
                                                                    'ID_INSTANCIA' => $INSTANCIA,
                                                                    'TIPO' => ($tipo_error ?: 'OPERATIVO'),
                                                                    'CODIGO' => ($codigo_error ?: 'SOP-0200'),
                                                                    'DESCRIPCION' => ($mensaje_error ?: 'Error al guardar y finalizar'),
                                                                    'RUTA_SERVICIO' => 'PUT::/empacador/guardar_y_finalizar/',
                                                                    'UBICACION_ARCHIVO' => 'empacador_guardar_y_finalizar.php',
                                                                    'USUARIO_INCIDENCIA' => $USUARIO
                                                                ]);
            $error_info = $database->error();
            if($error_info[2]) return false;
            $id_error = $database->id();
            return true;
        }, true);

        if($respuesta_log_errores)
        {
            $response = [
                            'response' => 'error',
                            'title' => 'No se pudo completar la operación',
                            'message' => "No se pudo completar la operación <br><br> <b>Número de seguimiento:</b> <span class='font-size-h4 text-dark'>".$id_error."</span>",
                            'data' => null
                        ];
        }
        else
        {
            $response = [
                            'response' => 'error',
                            'title' => 'No se pudo completar la operación',
                            'message' => "No se pudo completar la operación. <br> CÓDIGO: <b>".($codigo_error ?: 'SOP-0200')."</b> <br>Mensaje: <b>".($mensaje_error ?: 'Error de transacción')."</b>",
                            'data' => null
                        ];
        }
        print_r(json_encode($response));
    }
}, "$entidad/empacador/guardar_y_finalizar/");


// CHOFER
$router->map('GET', "$entidad/chofer/listar_para_enviar/", function (){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $data = null;
    $id_error = null;

    $pagina = isset($_GET['pagina']) ? max(1, (int)$_GET['pagina']) : 1;
    $registros_pagina = isset($_GET['registros_pagina']) ? max(1, (int)$_GET['registros_pagina']) : 25;
    $offset = ($pagina - 1) * $registros_pagina;

    $respuesta = $database->action(function($database) use ( &$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $pagina, $registros_pagina, $offset, &$data)
    {

        $formatear_fecha = function($fecha) {
            if(empty($fecha)) return '';
            $timestamp = strtotime($fecha);
            if($timestamp === false) return $fecha;
            return date('d/m/Y H:i:s', $timestamp);
        };

        $resumir_productos = function ($id_pedido) use ($database, $INSTANCIA) {
            $max_saltos = 5;
            $saltos = 0;
            $id_cursor = (int)$id_pedido;

            while (true) {
                $productos = $database->select('TBL_CUSTOM_DABAR_PEDIDO_PRODUCTOS', '*',
                                                [
                                                    'AND' => [
                                                                'ID_PEDIDO' => $id_cursor,
                                                                'ARCHIVADO' => 0
                                                            ],
                                                    'ORDER' => ['ID' => 'ASC']
                                                ]
                                        );

                $error_info = $database->error();
                if ($error_info[2])
                {
                    return [
                                'error' => true,
                                'codigo' => 'BDC-000801',
                                'mensaje' => $error_info[2]
                            ];
                }

                if ($productos && count($productos) > 0)
                {
                    $total_articulos = count($productos);
                    $total_piezas = 0.0;
                    foreach ($productos as $p)
                    {
                        $total_piezas += isset($p['CANTIDAD_REQUERIDA']) ? (float)$p['CANTIDAD_REQUERIDA'] : 0.0;
                    }
                    return [
                                'error' => false,
                                'resumen' => [
                                                'total_articulos' => (int)$total_articulos,
                                                'total_piezas' => (float)$total_piezas,
                                                'num_cajas' => 0.0,
                                                'peso_kg' => 0.0
                                            ],
                                'id_origen_productos' => $id_cursor,
                                'saltos_retroceso' => $saltos
                            ];
                }

                if ($saltos >= $max_saltos)
                {
                    return [
                                'error' => false,
                                'resumen' => [
                                                'total_articulos' => 0,
                                                'total_piezas' => 0,
                                                'num_cajas' => 0.0,
                                                'peso_kg' => 0.0
                                            ],
                                'id_origen_productos' => null,
                                'saltos_retroceso' => $saltos
                            ];
                }

                $prev_id = $database->get('TBL_CUSTOM_DABAR_PEDIDOS', 'ID_FOLIO_ANTERIOR',
                                        [
                                            'AND' =>[
                                                        'ID_INSTANCIA' => $INSTANCIA,
                                                        'ID' => $id_cursor,
                                                        'ARCHIVADO' => 0
                                                    ]
                                        ]
                                    );

                $error_info = $database->error();
                if ($error_info[2])
                {
                    return [
                                'error' => true,
                                'codigo' => 'BDC-000802',
                                'mensaje' => $error_info[2]
                            ];
                }

                if (!$prev_id)
                {
                    return [
                                'error' => false,
                                'resumen' => [
                                                'total_articulos' => 0,
                                                'total_piezas' => 0,
                                                'num_cajas' => 0.0,
                                                'peso_kg' => 0.0
                                            ],
                                'id_origen_productos' => null,
                                'saltos_retroceso' => $saltos
                            ];
                }
                $id_cursor = (int)$prev_id;
                $saltos++;
            }
        };

        $where_base = [
                        'AND' =>
                                [
                                    'web.ID_INSTANCIA' => $INSTANCIA,
                                    'web.STATUS_WEB' => 'EMPACADO',
                                    'web.ARCHIVADO' => 0,
                                    'p.ARCHIVADO' => 0,
                                    'p.FECHA[>]' => '2025-11-01 00:00:00',
                                    'p.STATUS[!]' => 'Cancelada'
                                ]
                    ];

        $busqueda = isset($_GET['busqueda']) ? trim($_GET['busqueda']) : '';
        if ($busqueda !== '')
        {
            $like = '%'.$busqueda.'%';
            $where_base['AND']['OR'] = [
                                            'p.FOLIO_MICROSIP[~]' => $like,
                                            'p.NOMBRE_CLIENTE[~]' => $like,
                                            'p.ID[~]' => $like
                                        ];
            if (ctype_digit($busqueda))
            {
                $where_base['AND']['OR']['p.ID'] = (int)$busqueda;
            }
        }

        $total_registros = $database->count('TBL_CUSTOM_DABAR_PEDIDO_WEB(web)',
                                                [
                                                    "[>]TBL_CUSTOM_DABAR_PEDIDOS(p)" =>
                                                                                        [
                                                                                            "web.ID_PEDIDO" => "ID",
                                                                                            "web.ID_INSTANCIA" => "ID_INSTANCIA"
                                                                                        ]
                                                ],
                                                '*',$where_base
                                            );

        $error_info = $database->error();

        if ($error_info[2]) {
            $codigo_error  = "BDC-000802 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error    = "CONSULTA SQL";
            return false;
        }

        $filas = $database->select('TBL_CUSTOM_DABAR_PEDIDO_WEB(web)',
                                                                [
                                                                    "[>]TBL_CUSTOM_DABAR_PEDIDOS(p)" =>
                                                                                                        [
                                                                                                            "web.ID_PEDIDO" => "ID",
                                                                                                            "web.ID_INSTANCIA" => "ID_INSTANCIA"
                                                                                                        ]
                                                                ],
                                                                [
                                                                    'web.ID(id_web)',
                                                                    'web.ID_PEDIDO(id_pedido)',
                                                                    'web.NUM_CAJAS(num_cajas_web)',
                                                                    'web.PESO(peso_web)',
                                                                    'p.FOLIO_MICROSIP(folio)',
                                                                    'p.NOMBRE_CLIENTE(cliente)',
                                                                    'p.PRIORIDAD(prioridad)',  // <-- linea para la prioridad
                                                                    'p.FECHA(fecha)'
                                                                ],
                                                                $where_base +
                                                                                [
                                                                                    'ORDER' => [ 'p.FECHA' => 'ASC', 'p.ID' => 'ASC' ],
                                                                                    'LIMIT' => [ $offset, $registros_pagina ]
                                                                                ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error  = "BDC-000803 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error    = "CONSULTA SQL";
            return false;
        }

        $items = [];
        foreach ($filas as $row)
        {
            $sum = $resumir_productos((int)$row['id_pedido']);
            if (isset($sum['error']) && $sum['error'] === true)
            {
                $codigo_error = $sum['codigo'];
                $mensaje_error = $sum['mensaje'];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $num_cajas_web = isset($row['num_cajas_web']) ? (float)$row['num_cajas_web'] : 0.0;
            $peso_web = isset($row['peso_web']) ? (float)$row['peso_web'] : 0.0;

            $num_cajas_calc = isset($sum['resumen']['num_cajas']) ? (float)$sum['resumen']['num_cajas'] : 0.0;
            $peso_calc = isset($sum['resumen']['peso_kg']) ? (float)$sum['resumen']['peso_kg'] : 0.0;

            $items[] = [
                            'id_web' => (int)$row['id_web'],
                            'id_pedido' => (int)$row['id_pedido'],
                            'folio' => (string)$row['folio'],
                            'cliente' => (string)$row['cliente'],
                            'prioridad' => (string)($row['prioridad'] ?? 'BAJA'),  // <-- Linea para prioridad
                            'fecha' => $formatear_fecha($row['fecha']),
                            'num_cajas' => ($num_cajas_web > 0) ? $num_cajas_web : $num_cajas_calc,
                            'peso_kg' => ($peso_web > 0) ? $peso_web : $peso_calc,
                            'total_articulos' => isset($sum['resumen']['total_articulos']) ? (int)$sum['resumen']['total_articulos'] : 0,
                            'total_piezas' => isset($sum['resumen']['total_piezas']) ? (float)$sum['resumen']['total_piezas'] : 0.0
                        ];
        }
        $data = [
                    'pagina'            => $pagina,
                    'registros_pagina'  => $registros_pagina,
                    'total_registros'   => (int)$total_registros,
                    'items'             => $items
                ];

        return true;
    }, true);

    if (!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title"    => "Pedidos listos para enviar",
                        "message"  => "Listado generado correctamente",
                        "data"     => $data
                    ];
    }
    else
    {

        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
                                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                                    "TIPO" => $tipo_error ?: 'OPERATIVO',
                                                                    "CODIGO" => $codigo_error ?: 'SOP-0200',
                                                                    "DESCRIPCION" => $mensaje_error ?: 'Fallo al listar pedidos (transacción)',
                                                                    "RUTA_SERVICIO" => "GET::/chofer/listar_para_enviar/",
                                                                    "UBICACION_ARCHIVO"=> "chofer_listar_para_enviar.php",
                                                                    "USUARIO_INCIDENCIA"=> $USUARIO
                                                                ]
                                );

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error  = "BDC-LOG-0001 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $id_error = $database->id();
            return true;
        }, true);

        if ($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title"    => "No se pudo obtener la información",
                            "message"  => "No se pudo obtener la información <br><br> <b>Contacte a su administrador o soporte y facilite el <u>número de seguimiento:</u> <span class='font-size-h4 text-dark'>".$id_error."</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title"    => "No se pudo obtener la información",
                            "message"  => "No se pudo obtener la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong>Contacte a su administrador o soporte y envíe una captura del error</strong>"
                        ];
        }
    }
    print_r(json_encode($response));
}, $entidad . "_listar_para_enviar");

$router->map('GET', "$entidad/chofer/obtener_pedido_para_enviar/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $data = null;
    $id_error = null;
    $id_pedido = isset($_GET['id_pedido']) ? (int)$_GET['id_pedido'] : 0;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $id_pedido, &$data) {

        $formatear_fecha = function($fecha) {
            if(empty($fecha)) return '';
            $timestamp = strtotime($fecha);
            if($timestamp === false) return $fecha;
            return date('d/m/Y H:i:s', $timestamp);
        };

        if ($id_pedido <= 0)
        {
            $codigo_error = 'NDC-0301';
            $mensaje_error = 'Falta id_pedido válido.';
            $tipo_error = 'VALIDACION';
            return false;
        }
        $p = $database->get('TBL_CUSTOM_DABAR_PEDIDOS', [
                                                            'ID',
                                                            'FOLIO_MICROSIP',
                                                            'NOMBRE_CLIENTE',
                                                            'FECHA',
                                                            'HORARIO_RECEPCION',
                                                            'DIRECCION',
                                                            'CIUDAD',
                                                            'PRECIO',
                                                            'DESCRIPCION',
                                                            'NOTA',
                                                            'ARCHIVADO',
                                                            'RFC',
                                                            'TELEFONO',
                                                            'TELEFONO_2',
                                                        ],
                                                        [
                                                            'AND' => [
                                                                        'ID' => $id_pedido,
                                                                        'ID_INSTANCIA' => $INSTANCIA,
                                                                        'ARCHIVADO' => 0
                                                                    ]
                                                        ]
                            );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDC-0302 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if (!$p) {
            $codigo_error = 'NDC-0302';
            $mensaje_error = 'Pedido no encontrado.';
            $tipo_error = 'VALIDACION';
            return false;
        }

        $w = $database->get('TBL_CUSTOM_DABAR_PEDIDO_WEB', [
                                                                'ID(id_web)',

                                                                'NUM_CAJAS(num_cajas_web)',
                                                                'ATADOS(num_atados_web)',
                                                                'PAQUETES(num_paquetes_web)',

                                                                'PESO(peso_web)',

                                                                'C_SEGURO(c_seguro_web)',
                                                                'FLETE(flete_web)',
                                                                'TIPO_ENTREGA(tipo_entrega_web)',
                                                                'TRANSPORTE(transporte_web)',

                                                                'FOTOGRAFIA(fotografia_json)',
                                                                'STATUS_WEB(status_web)',
                                                                'ARCHIVADO'
                                                            ],
                                                            [
                                                                'AND' => [
                                                                            'ID_INSTANCIA' => $INSTANCIA,
                                                                            'ID_PEDIDO' => $id_pedido,
                                                                            'ARCHIVADO' => 0
                                                                        ]
                                                            ]
                                );


        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDC-0303 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $folio = isset($p['FOLIO_MICROSIP']) ? $p['FOLIO_MICROSIP'] : '';
        $cliente = isset($p['NOMBRE_CLIENTE']) ? $p['NOMBRE_CLIENTE'] : '';
        $fecha = isset($p['FECHA']) ? $p['FECHA'] : '';
        $horario = isset($p['HORARIO_RECEPCION']) ? $p['HORARIO_RECEPCION'] : '';
        $direccion = isset($p['DIRECCION']) ? (string)$p['DIRECCION'] : '';
        $ciudad = isset($p['CIUDAD']) ? (string)$p['CIUDAD'] : '';
        $precio = isset($p['PRECIO']) ? (float)$p['PRECIO'] : 0;
        $descripcion = isset($p['DESCRIPCION']) ? (string)$p['DESCRIPCION'] : '';
        $nota = isset($p['NOTA']) ? (string)$p['NOTA'] : '';
        $rfc = isset($p['RFC']) ? $p['RFC'] : '';
        $telefono = isset($p['TELEFONO']) ? $p['TELEFONO'] : '';
        $telefono_2 = isset($p['TELEFONO_2']) ? $p['TELEFONO_2'] : '';

        $id_web = $w && isset($w['id_web']) ? (int)$w['id_web'] : null;

        $num_cajas = $w && isset($w['num_cajas_web']) ? (int)$w['num_cajas_web'] : 0;
        $num_atados = $w && isset($w['num_atados_web']) ? (int)$w['num_atados_web'] : 0;
        $num_paquetes = $w && isset($w['num_paquetes_web']) ? (int)$w['num_paquetes_web'] : ($num_cajas + $num_atados);

        $peso_kg = $w && isset($w['peso_web']) ? (float)$w['peso_web'] : 0.0;

        $c_seguro = $w && isset($w['c_seguro_web']) ? (int)$w['c_seguro_web'] : 0;
        $flete_raw = $w && isset($w['flete_web']) ? trim((string)$w['flete_web']) : '';
        $flete_txt = '';

        if(in_array($flete_raw, ['0', '1'], true))
        {
            $flete_txt = ((int)$flete_raw === 1) ? 'Pagado' : 'Por cobrar';
        }
        else
        {
            $flete_txt = $flete_raw;
        }

        $tipo_entrega = $w && isset($w['tipo_entrega_web']) ? (string)$w['tipo_entrega_web'] : '';
        $transporte = $w && isset($w['transporte_web']) ? (string)$w['transporte_web'] : '';

        $status_web = $w && !empty($w['status_web']) ? (string)$w['status_web'] : 'EMPACADO';

        $fotos = [];
        if ($w && !empty($w['fotografia_json']))
        {
            $decoded = json_decode($w['fotografia_json'], true);
            if (is_array($decoded))
            {
                foreach ($decoded as $f)
                {
                    if (is_array($f))
                    {
                        $url = isset($f['url']) ? $f['url'] : null;
                        if ($url)
                        {
                            $fotos[] = [
                                            'filename' => isset($f['filename']) ? $f['filename'] : null,
                                            'box' => isset($f['box']) ? $f['box'] : null,
                                            'taken_at' => isset($f['taken_at']) ? $f['taken_at'] : null,
                                            'url' => $url
                                        ];
                        }
                    }
                }
            }
        }

        $data = [
                    'id_pedido' => (int)$id_pedido,
                    'id_web' => $id_web,
                    'folio' => (string)$folio,
                    'cliente' => (string)$cliente,
                    'fecha' => $formatear_fecha($fecha),
                    'horario_recepcion' => (string)$horario,
                    'direccion' => $direccion,
                    'ciudad' => $ciudad,
                    'precio' => $precio,
                    'descripcion' => $descripcion,
                    'nota' => $nota,
                    'rfc' => (string)$rfc,
                    'telefono' => (string)$telefono,
                    'telefono_2' => (string)$telefono_2,

                    'status_web' => (string)$status_web,

                    'num_cajas' => (int)$num_cajas,
                    'num_atados' => (int)$num_atados,
                    'num_paquetes' => (int)$num_paquetes,

                    'peso_kg' => (float)$peso_kg,

                    'c_seguro' => (int)$c_seguro,
                    'flete' => (string)$flete_txt,
                    'tipo_entrega' => (string)$tipo_entrega,
                    'transporte' => (string)$transporte,

                    'fotos' => $fotos
                ];
        return true;
    }, true);

    if (!$mensaje_error)
    {
        $response = [
                        'response' => 'success',
                        'title' => 'Pedido para envío',
                        'message' => 'Datos obtenidos correctamente.',
                        'data' => $data
                    ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
        {
            $database->insert('TBL_KUBOTIX_SOPORTE_LOG_ERRORES', [
                                                                    'ID_INSTANCIA' => $INSTANCIA,
                                                                    'TIPO' => $tipo_error ?: 'OPERATIVO',
                                                                    'CODIGO' => $codigo_error ?: 'SOP-0200',
                                                                    'DESCRIPCION' => $mensaje_error ?: 'Fallo al obtener pedido (transacción)',
                                                                    'RUTA_SERVICIO' => 'GET::/chofer/obtener_pedido_para_enviar/',
                                                                    'UBICACION_ARCHIVO' => 'chofer_obtener_pedido_para_enviar.php',
                                                                    'USUARIO_INCIDENCIA' => $USUARIO
                                                                ]
                                );

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = "BDC-LOG-0001 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $id_error = $database->id();
            return true;
        }, true);

        if ($respuesta_log_errores)
        {
            $response = [
                            'response' => 'error',
                            'title' => 'No se pudo obtener la información',
                            'message' => "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento:</u> <span class='font-size-h4 text-dark'>".$id_error."</span></b>"
                        ];
        } else {
            $response = [
                            'response' => 'error',
                            'title' => 'No se pudo obtener la información',
                            'message' => "No se pudo obtener la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envíe una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad . "_chofer_obtener_pedido_para_enviar");

$router->map('PUT', "$entidad/chofer/registrar_envio/", function ()
{
    global $database, $INSTANCIA, $USUARIO, $global_repopath;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $id_error = null;
    $data = null;

    $raw = file_get_contents('php://input');
    $as_json = json_decode($raw, true);
    $body = is_array($as_json) ? $as_json : $_REQUEST;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $body, &$data){
        $id_pedido = isset($body['id_pedido']) ? (int)$body['id_pedido'] : 0;
        $nombre_paqueteria = isset($body['nombre_paqueteria']) ? trim($body['nombre_paqueteria']) : '';
        $clave_rastreo = isset($body['clave_rastreo']) ? trim($body['clave_rastreo']) : '';
        $fecha_envio_str = isset($body['fecha_envio']) ? trim($body['fecha_envio']) : '';

        $fotos_dataurl = (isset($body['fotos_dataurl']) && is_array($body['fotos_dataurl'])) ? $body['fotos_dataurl'] : [];
        $meta = (isset($body['meta']) && is_array($body['meta'])) ? $body['meta'] : [];

        if($id_pedido <= 0 ||  $fecha_envio_str === '')
        {
            $codigo_error = 'NDC-0401';
            $mensaje_error = 'Parámetros requeridos: id_pedido, fecha_envio.';
            $tipo_error = 'VALIDACION';
            return false;
        }

        if(!count($fotos_dataurl))
        {
            $codigo_error = 'NDC-0406';
            $mensaje_error = 'Debes enviar al menos una foto del envío (fotos_dataurl).';
            $tipo_error = 'VALIDACION';
            return false;
        }

        $fecha_envio = DateTime::createFromFormat('Y-m-d H:i:s', $fecha_envio_str);
        if(!$fecha_envio)
        {
            $fecha_envio = DateTime::createFromFormat('Y-m-d', $fecha_envio_str);
            if($fecha_envio) { $fecha_envio->setTime(12, 0, 0); }
        }
        if(!$fecha_envio)
        {
            $codigo_error = 'NDC-0402';
            $mensaje_error = 'fecha_envio inválida. Usa "YYYY-MM-DD" o "YYYY-MM-DD HH:MM:SS".';
            $tipo_error = 'VALIDACION';
            return false;
        }
        $fecha_envio_sql = $fecha_envio->format('Y-m-d H:i:s');

        $dias_habiles_fn = function (DateTime $inicio, DateTime $fin)
        {
            if($fin < $inicio) return 0;
            $dias = 0;
            $one = new DateInterval('P1D');
            $periodo = new DatePeriod($inicio, $one, $fin);
            foreach($periodo as $d)
            {
                $n = (int)$d->format('N');
                if($n <= 5) $dias++;
            }
            return $dias;
        };

        $pedido = $database->get('TBL_CUSTOM_DABAR_PEDIDOS', [
                                                                'FOLIO_MICROSIP',
                                                                'ID_FOLIO_ANTERIOR'
                                                            ],
                                                            [
                                                                'AND' => [
                                                                            'ID_INSTANCIA' => $INSTANCIA,
                                                                            'ID' => $id_pedido
                                                                        ]
                                                            ]
                                );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = 'BDC-0400 | '.$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = 'CONSULTA SQL';
            return false;
        }

        if(!$pedido || !isset($pedido['FOLIO_MICROSIP']) || trim($pedido['FOLIO_MICROSIP']) === '')
        {
            $codigo_error = 'NDC-0407';
            $mensaje_error = 'No fue posible obtener el folio del pedido para nombrar las fotos.';
            $tipo_error = 'NOT_FOUND';
            return false;
        }

        $folio = trim($pedido['FOLIO_MICROSIP']);
        $id_folio_anterior = isset($pedido['ID_FOLIO_ANTERIOR']) ? (int)$pedido['ID_FOLIO_ANTERIOR'] : 0;

        $web = $database->get('TBL_CUSTOM_DABAR_PEDIDO_WEB', [
                                                                'ID',
                                                                'STATUS_WEB',
                                                                'FECHA_MODIFICACION',
                                                                'FECHA_ENVIO',
                                                                'FOTOGRAFIA'
                                                            ], [
                                                                'AND' => [
                                                                            'ID_INSTANCIA' => $INSTANCIA,
                                                                            'ID_PEDIDO' => $id_pedido,
                                                                            'ARCHIVADO' => 0
                                                                        ]
                                                            ]);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = 'BDC-0401 | '.$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = 'CONSULTA SQL';
            return false;
        }

        if(!$web)
        {
            $codigo_error = 'NDC-0403';
            $mensaje_error = 'Pedido WEB no encontrado.';
            $tipo_error = 'NOT_FOUND';
            return false;
        }

        if(!isset($web['STATUS_WEB']) || $web['STATUS_WEB'] !== 'EMPACADO')
        {
            $codigo_error = 'NDC-0404';
            $mensaje_error = 'Solo se puede registrar envío cuando el STATUS_WEB actual es EMPACADO.';
            $tipo_error = 'ESTADO_INVALIDO';
            return false;
        }

        global $global_repopath;

        $upload_rel = "/public/dabar/CHOFER";
        $output_dir = rtrim($global_repopath, "/") . $upload_rel;

        if(!file_exists($output_dir)) @mkdir($output_dir, 0755, true);

        if(!is_dir($output_dir) || !is_writable($output_dir))
        {
            $tipo_error = "FS";
            $codigo_error = "SOP-0408";

            $mensaje_error = "Directorio no disponible para guardar fotos (CHOFER).";

            $diag = [
                        "output_dir" => $output_dir,
                        "upload_rel" => $upload_rel,
                        "exists" => file_exists($output_dir) ? 1 : 0,
                        "is_dir" => is_dir($output_dir) ? 1 : 0,
                        "is_writable" => is_writable($output_dir) ? 1 : 0
                    ];

            return false;
        }

        $max_bytes = 8 * 1024 * 1024;
        $allow_mime = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

        $fotos_guardadas = [];

        for($i = 0; $i < count($fotos_dataurl); $i++)
        {
            $src = $fotos_dataurl[$i];
            if(!is_string($src) || $src === '')
            {
                $codigo_error = 'NDC-0409';
                $mensaje_error = 'Formato inválido en fotos_dataurl.';
                $tipo_error = 'VALIDACION';
                return false;
            }

            if(preg_match('/^data:(image\/[a-zA-Z0-9\-\+\.]+);base64,(.+)$/', $src, $m) !== 1)
            {
                $codigo_error = 'NDC-0410';
                $mensaje_error = 'Una foto no tiene formato dataurl base64 válido.';
                $tipo_error = 'VALIDACION';
                return false;
            }

            $mime = strtolower(trim($m[1]));
            if(!isset($allow_mime[$mime]))
            {
                $codigo_error = 'NDC-0411';
                $mensaje_error = 'Formato de imagen no permitido. Usa JPG/PNG/WEBP.';
                $tipo_error = 'VALIDACION';
                return false;
            }

            $bin = base64_decode($m[2], true);
            if($bin === false)
            {
                $codigo_error = 'NDC-0412';
                $mensaje_error = 'No se pudo decodificar una imagen (base64).';
                $tipo_error = 'VALIDACION';
                return false;
            }

            if(strlen($bin) > $max_bytes)
            {
                $codigo_error = 'NDC-0413';
                $mensaje_error = 'Una imagen excede el tamaño máximo permitido.';
                $tipo_error = 'VALIDACION';
                return false;
            }

            $ext = $allow_mime[$mime];
            $idx = $i + 1;
            $filename = $folio . "_ft" . $idx . "." . $ext;
            $fullpath = $output_dir . '/' . $filename;

            if(file_exists($fullpath))
            {
                $k = 2;
                $base = $folio . "_ft" . $idx;
                $filename = $base . "_" . $k . "." . $ext;
                $fullpath = $output_dir . '/' . $filename;
                while(file_exists($fullpath))
                {
                    $k++;
                    $filename = $base . "_" . $k . "." . $ext;
                    $fullpath = $output_dir . '/' . $filename;
                }
            }

            if(file_put_contents($fullpath, $bin) === false)
            {
                $codigo_error = 'SOP-0414';
                $mensaje_error = 'No se pudo guardar una foto en disco.';
                $tipo_error = 'OPERATIVO';
                return false;
            }

            $taken_at = isset($meta[$i]['taken_at']) ? trim((string)$meta[$i]['taken_at']) : date('c');
            $box = isset($meta[$i]['box']) ? (int)$meta[$i]['box'] : $idx;

            $fotos_guardadas[] = [
                                    'filename' => $filename,
                                    'box' => $box,
                                    'taken_at' => $taken_at,
                                    'url' => $upload_rel . '/' . $filename
                                ];
        }

        $foto_json_actual = [];
        if(isset($web['FOTOGRAFIA']) && $web['FOTOGRAFIA'])
        {
            $tmp = json_decode($web['FOTOGRAFIA'], true);
            if(is_array($tmp)) $foto_json_actual = $tmp;
        }

        $foto_json_actual['chofer'] = [
        'carpeta' => $upload_rel,
        'fotos' => $fotos_guardadas
    ];

        $foto_json = json_encode($foto_json_actual, JSON_UNESCAPED_UNICODE);

        $fecha_empacado_sql = isset($web['FECHA_MODIFICACION']) && $web['FECHA_MODIFICACION'] ? $web['FECHA_MODIFICACION'] : null;
        $fecha_empacado_dt = $fecha_empacado_sql ? DateTime::createFromFormat('Y-m-d H:i:s', $fecha_empacado_sql) : null;
        if(!$fecha_empacado_dt) { $fecha_empacado_dt = new DateTime($fecha_envio_sql); }

        $dias_habiles = $dias_habiles_fn($fecha_empacado_dt, new DateTime($fecha_envio_sql));
        $eficiencia = ($dias_habiles <= 3) ? 'Eficiente' : 'Deficiente';

        $database->update('TBL_CUSTOM_DABAR_PEDIDO_WEB', [
                                                            'TRANSPORTE' => $nombre_paqueteria,
                                                            'CLAVE_RASTREO' => $clave_rastreo,
                                                            'FECHA_ENVIO' => $fecha_envio_sql,
                                                            'STATUS_WEB' => 'ENVIADO',
                                                            'EFICIENCIA' => $eficiencia,
                                                            'FOTOGRAFIA' => $foto_json,
                                                            'FECHA_MODIFICACION' => date('Y-m-d H:i:s'),
                                                            'USUARIO_ACTUALIZACION' => $USUARIO
                                                        ], [
                                                            'AND' => [
                                                                        'ID_INSTANCIA' => $INSTANCIA,
                                                                        'ID_PEDIDO' => $id_pedido,
                                                                        'ARCHIVADO' => 0
                                                                    ]
                                                        ]);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = 'BDC-0402 | '.$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = 'CONSULTA SQL';
            return false;
        }

        $database->update('TBL_CUSTOM_DABAR_PEDIDOS', [
                                                        'STATUS' => 'Enviado',
                                                        'PRIORIDAD' => 'Enviado'
                                                    ], [
                                                        'AND' => [
                                                                    'ID' => $id_pedido,
                                                                    'ID_INSTANCIA' => $INSTANCIA
                                                                ]
                                                    ]);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = 'BDC-0403 | '.$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = 'CONSULTA SQL';
            return false;
        }

        if($id_folio_anterior > 0)
        {
            $database->update('TBL_CUSTOM_DABAR_PEDIDOS', [
                                                            'PRIORIDAD' => 'ENVIADO'
                                                        ],
                                                        [
                                                            'AND' => [
                                                                        'ID_INSTANCIA' => $INSTANCIA,
                                                                        'ID' => $id_folio_anterior
                                                                    ]
                                                        ]
                            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = 'BDC-0404 | '.$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = 'CONSULTA SQL';
                return false;
            }
        }
        $database->insert('TBL_CUSTOM_DABAR_PEDIDOS_HISTORIAL', [
                                                                    'ID_INSTANCIA' => $INSTANCIA,
                                                                    'ID_PEDIDO' => $id_pedido,
                                                                    'STATUS_WEB' => 'ENVIADO',
                                                                    'STATUS_ORDEN' => 6,
                                                                    'ARCHIVADO' => 0,
                                                                    'USUARIO_CREACION' => $USUARIO
                                                                ]);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = 'BDC-0405 | ' . $error_info[1];
            $mensaje_error = 'Error al guardar historial: ' . $error_info[2];
            $tipo_error = 'DATABASE';
            return false;
        }

        $data = [
                    'id_pedido' => $id_pedido,
                    'folio' => $folio,
                    'nombre_paqueteria' => $nombre_paqueteria,
                    'clave_rastreo' => $clave_rastreo,
                    'fecha_envio' => $fecha_envio_sql,
                    'eficiencia' => $eficiencia,
                    'fotos' => $fotos_guardadas
                ];

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        'response' => 'success',
                        'title' => 'Envío registrado',
                        'message' => 'Pedido marcado como ENVIADO (solo permitido desde EMPACADO). Ya no aparecerá en la tabla del chofer.',
                        'data' => $data
                    ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
        {
            $database->insert('TBL_KUBOTIX_SOPORTE_LOG_ERRORES', [
                                                                    'ID_INSTANCIA' => $INSTANCIA,
                                                                    'TIPO' => $tipo_error ?: 'OPERATIVO',
                                                                    'CODIGO' => $codigo_error ?: 'SOP-0200',
                                                                    'DESCRIPCION' => $mensaje_error ?: 'Fallo al registrar envío (transacción)',
                                                                    'RUTA_SERVICIO' => 'PUT::/chofer/registrar_envio/',
                                                                    'UBICACION_ARCHIVO' => 'chofer_registrar_envio.php',
                                                                    'USUARIO_INCIDENCIA' => $USUARIO
                                                                ]
                            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = 'BDC-LOG-0001 | '.$error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $id_error = $database->id();
            return true;
        }, true);

        if($respuesta_log_errores)
        {
            $response = [
                            'response' => 'error',
                            'title' => 'No se pudo registrar el envío',
                            'message' => "No se pudo registrar el envío. <br><br> <b>Contacte a su administrador o soporte y facilite el <u>número de seguimiento:</u> <span class='font-size-h4 text-dark'>".$id_error."</span></b>"
                        ];
        }
        else
        {
            $response = [
                            'response' => 'error',
                            'title' => 'No se pudo registrar el envío',
                            'message' => "No se pudo registrar el envío. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong>Contacte a su administrador o soporte y envíe una captura del error</strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, "$entidad/chofer/registrar_envio");

// PAQUETERIAS
$router->map('GET', "$entidad/paqueterias/buscar/", function () {
    global $database, $INSTANCIA, $USUARIO;

    header('Content-Type: application/json; charset=utf-8');

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $error_info = null;
    $id_error = null;

    $data = null;

    $q = isset($_GET['q']) ? trim($_GET['q']) : '';
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 15;

    $archivado = isset($_GET['archivado']) ? (int)$_GET['archivado'] : 0;
    $oculto = isset($_GET['oculto']) ? trim($_GET['oculto']) : 'N';

    if ($limit <= 0) $limit = 15;
    if ($limit > 30) $limit = 30;

    if ($archivado !== 0 && $archivado !== 1) $archivado = 0;

    $oculto = mb_strtoupper($oculto);
    if ($oculto !== 'S' && $oculto !== 'N') $oculto = 'N';

    $respuesta = $database->action(function ($database) use ( &$tipo_error, &$codigo_error, &$mensaje_error, &$error_info, &$data, $q, $limit, $archivado, $oculto) {
        $where = [
                    "ARCHIVADO" => $archivado,
                    "OCULTO" => $oculto,
                    "ORDER" => [
                                    "PREDETERMINADO" => "DESC",
                                    "PAQUETERIA" => "ASC"
                                ],
                                "LIMIT" => $limit
                ];

        if ($q !== '')
        {
            $where["PAQUETERIA[~]"] = $q;
        }

        $rows = $database->select("TBL_CUSTOM_DABAR_PAQUETERIAS",
                                                                [
                                                                    "ID(id_paqueteria)",
                                                                    "PAQUETERIA(paqueteria)",
                                                                    "PREDETERMINADO(predeterminado)"
                                                                ],
                                                                $where
                                );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $tipo_error = "CONSULTA SQL";
            $codigo_error = "BDC-0701";
            $mensaje_error = "No fue posible consultar las paqueterías.";
            return false;
        }

        if (!is_array($rows)) $rows = [];

        $data = [
                    "q" => $q,
                    "limit" => $limit,
                    "archivado" => $archivado,
                    "oculto" => $oculto,
                    "total" => count($rows),
                    "resultados" => $rows
                ];

        return true;
    }, true);

    if (!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "Paqueterías",
                        "message" => "Datos obtenidos correctamente.",
                        "data" => $data
                    ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function ($database) use ( &$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO ) {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
                                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                                    "TIPO" => $tipo_error,
                                                                    "CODIGO" => $codigo_error,
                                                                    "DESCRIPCION" => $mensaje_error,
                                                                    "RUTA_SERVICIO" => "GET::/paqueterias/buscar/",
                                                                    "UBICACION_ARCHIVO" => "dabar_paqueterias.php",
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

        if ($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudo obtener la información",
                            "message" => "No se pudo obtener la información <br><br> <b>Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudo obtener la información",
                            "message" => "No se pudo obtener la información. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    echo json_encode($response);
}, $entidad . "_paqueterias_buscar");


?>
