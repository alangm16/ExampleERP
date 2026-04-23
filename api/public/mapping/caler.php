<?php
// =============== RUTA DE SERVICIOS ==================
$entidad = "public/caler";
// ================== ENVÍO DE EMAIL AL CORREO DE CALER ===============================
$router->map('GET', "$entidad/sendmail/", function () {
    global $mailjet, $mailjet_resources, $database, $INSTANCIA;

    $nombre = $_REQUEST["nombre"] ?? '';
    $correo = $_REQUEST["correo"] ?? '';
    $celular = preg_replace('/\D/', '', $_REQUEST["celular"] ?? '');
    $mensaje = $_REQUEST["mensaje"] ?? '';
    $empresa = $_REQUEST["empresa"] ?? '';
    $servicio = $_REQUEST["servicio"] ?? '';

    $variables = [
        "name_company" => "CALER",
        "sender_name" => $nombre,
        "email" => $correo,
        "telefono" => $celular,
        "servicio_interes" => $servicio,
        "sender_message" => $mensaje
    ];

    $body = [
        'Messages' => [
            [
                'From' => [
                    'Email' => "noreplay@clevertechnology.com.mx",  // Correo de donde se envia
                    'Name' => "caler.mx"
                ],
                'To' => [
                    [
                        'Email' => "contacto@caler.com.mx",    // A quién se envia
                        'Name' => "contacto caler"
                    ]
                ],
                'ReplyTo' => [
                    'Email' => $correo,      // El correo del visitante
                    'Name' => $nombre
                ],
                'Subject' => "Mensaje nuevo desde el sitio CALER",
                'TemplateID' => 7137721,
                'TemplateLanguage' => true,
                'Variables' => [
                    "name_company" => "CALER",
                    "sender_name" => $nombre,
                    "emial" => $correo,
                    "telefono" => $celular,
                    "servicio_interes" => $servicio,
                    "sender_message" => $mensaje
                ]
            ]
        ]
    ];

    $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);

    if ($email_result->success()) {

        $insert_result = $database->insert("TBL_WEBSITE_MENSAJES_CONTACTO", [
            "ID_INSTANCIA" => $INSTANCIA,
            "NOMBRE" => $nombre,
            "EMAIL" => $correo,
            "TELEFONO" => $celular,
            "MENSAJE" => $mensaje
        ]);

        $error = $database->error();
        if ($error[0] !== '00000' || !$insert_result) {
            echo json_encode([
                "response" => "error_db",
                "message" => "Error al guardar en base de datos",
                "detalle" => $error,
                "query" => $database->last(),
                "resultado_insert" => $insert_result
            ]);
            return;
        }

        echo json_encode([
            "response" => "ok",
            "message" => "Correo enviado y datos guardados",
            "mailjet_response" => $email_result->getData()
        ]);
    } else {
        $error = $email_result->getData();
        echo json_encode([
            "response" => "error",
            "message" => "Error al enviar correo",
            "info" => $error
        ]);
    }
}, "$entidad" . '_enviarEmail');

// =============== GET ALL  - CURSOS ==================
$router->map('GET', "$entidad/cursos/", function () {
    global $database, $INSTANCIA;

    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    //Implementación dinámica de condiciones de la consulta
    $where = "TBL_CUSTOM_CALER_CURSOS.ID_INSTANCIA = " . $database->quote($INSTANCIA) . " AND TBL_CUSTOM_CALER_CURSOS.ARCHIVADO = 0";
    $limit = "";

    if ($pagina != 'null' && $registros_pagina != 'null') {
        $limit = " LIMIT " . (($pagina - 1) * $registros_pagina) . ", " . $registros_pagina;
    }

    $cursos_disponibles = $database->query("SELECT
                                                `TBL_CUSTOM_CALER_CURSOS`.`ID`,
                                                `TBL_CUSTOM_CALER_CURSOS`.`NOMBRE`,
                                                `TBL_CUSTOM_CALER_CURSOS`.`DESCRIPCION`,
                                                `TBL_CUSTOM_CALER_CURSOS`.`COSTO`,
                                                `TBL_CUSTOM_CALER_CURSOS`.`DURACION_HORAS`
                                            FROM
                                                TBL_CUSTOM_CALER_CURSOS
                                            WHERE
                                            " . $where . "
                                            " . $limit . "
                                            ")->fetchAll(PDO::FETCH_ASSOC);
    // Obtener cursos para paginacion
    $total_cursos_query = $database->query("
        SELECT COUNT(*) AS total 
        FROM TBL_CUSTOM_CALER_CURSOS 
        WHERE $where
    ")->fetch(PDO::FETCH_ASSOC);

    $num_cursos = intval($total_cursos_query["total"]);

    //Manejo de errores por ejecución de la consulta
    if ($database->error()[2]) {
        $error_info = $database->error();
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if (!$mensaje_error) {
        $response["response"] = "success";
        $response["data"] = [
            "cursos" => $cursos_disponibles,
            "total" => $num_cursos
        ];
    } else {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
    }
    print_r(json_encode($response));
}, $entidad . "_get_all_cursos");

// =============== GET ALL CURSOS CON BUSQUEDA ==================
$router->map('GET', "$entidad/cursos-search/", function () {
    global $database;

    $busqueda = $_REQUEST["busqueda"] ?? null;
    $pagina = $_REQUEST["pagina"] ?? null;
    $registros_pagina = $_REQUEST["registros_pagina"] ?? null;
    $mes = $_REQUEST["mes"] ?? null;
    $anio = $_REQUEST["anio"] ?? null;

    $sql = "
        SELECT DISTINCT
            C.ID,
            C.NOMBRE,
            C.DESCRIPCION,
            C.COSTO,
            C.DURACION_HORAS,
            F.FECHA_INICIO
        FROM TBL_CUSTOM_CALER_CURSOS C
        INNER JOIN TBL_CUSTOM_CALER_FECHAS F ON F.ID_CURSO = C.ID
        WHERE
            C.ARCHIVADO = 0
            AND F.ARCHIVADO = 0
            AND DATE(F.FECHA_INICIO) >= CURDATE()
    ";

    if (!empty($busqueda)) {
        $sql .= " AND C.NOMBRE LIKE '%" . $busqueda . "%'";
    }

    if (!empty($mes)) {
        $sql .= " AND MONTH(F.FECHA_INICIO) = " . intval($mes);
    }

    if (!empty($anio)) {
        $sql .= " AND YEAR(F.FECHA_INICIO) = " . intval($anio);
    }

    $sql .= " ORDER BY F.FECHA_INICIO ASC";

    if (!empty($pagina) && !empty($registros_pagina)) {
        $offset = ($pagina - 1) * $registros_pagina;
        $sql .= " LIMIT $offset, $registros_pagina";
    }

    $cursos_disponibles = $database->query($sql)->fetchAll(PDO::FETCH_ASSOC);

    $total_sql = "
        SELECT COUNT(DISTINCT C.ID) AS total
        FROM TBL_CUSTOM_CALER_CURSOS C
        INNER JOIN TBL_CUSTOM_CALER_FECHAS F ON F.ID_CURSO = C.ID
        WHERE
            C.ARCHIVADO = 0
            AND F.ARCHIVADO = 0
            AND DATE(F.FECHA_INICIO) >= CURDATE()
    ";

    if (!empty($busqueda)) {
        $total_sql .= " AND C.NOMBRE LIKE '%" . $busqueda . "%'";
    }

    if (!empty($mes)) {
        $total_sql .= " AND MONTH(F.FECHA_INICIO) = " . intval($mes);
    }

    if (!empty($anio)) {
        $total_sql .= " AND YEAR(F.FECHA_INICIO) = " . intval($anio);
    }

    $total = (int) $database->query($total_sql)->fetch(PDO::FETCH_ASSOC)["total"];

    echo json_encode([
        "response" => "success",
        "data" => [
            "cursos" => $cursos_disponibles,
            "total" => $total
        ]
    ]);
}, $entidad . "_search_all_cursos");


// =============== GET CURSO BY ID ==================
$router->map('GET', "$entidad/cursos-by-id/", function () {
    global $database, $INSTANCIA;

    $id = $_REQUEST["id"];

    if (!($database->has("TBL_CUSTOM_CALER_CURSOS", ["ID" => $_REQUEST["id"]]))) {
        $codigo_error = "INT-001";
        $mensaje_error = "No se ha podido encontrar el registro con ID: " . $_REQUEST["id"] . ".";
    } else {
        $database->action(function ($database) use (&$INSTANCIA, &$codigo_error, &$mensaje_error, &$curso, &$id) {
            $curso = $database->query("SELECT
                                            C.ID,
                                            C.NOMBRE AS NOMBRE_CURSO,
                                            C.DESCRIPCION AS DESCRIPCION_CURSO,
                                            C.COSTO,
                                            C.DURACION_HORAS,
                                            M.NOMBRE AS MODALIDAD,
                                            F.FECHA_INICIO,
                                            F.FECHA_FIN,
                                            H.NOMBRE AS HORARIOS_CURSO,
                                            H.DESCRIPCION AS DESCRIPCION_HORARIOS
                                        FROM TBL_CUSTOM_CALER_CURSOS C
                                        INNER JOIN TBL_CUSTOM_CALER_FECHAS F ON F.ID_CURSO = C.ID
                                        INNER JOIN TBL_CUSTOM_CALER_HORARIOS H ON F.ID_HORARIOS = H.ID
                                        INNER JOIN TBL_CUSTOM_CALER_MODALIDADES M ON H.ID_MODALIDAD = M.ID
                                        WHERE C.ID = $id
                                    ")->fetchAll(PDO::FETCH_ASSOC);
        }, true);
    }
    //Manejo de errores por ejecución de la consulta
    if ($database->error()[2]) {
        $error_info = $database->error();
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }
    if (!$mensaje_error) {
        $response["response"] = "success";
        $response["data"]["CURSO"] = $curso;
    } else {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
    }
    print_r(json_encode($response));
}, $entidad . "_get_curso_by_id");

// =============== FILTRAR HORARIOS DE CURSO POR TIPO ==================
$router->map('GET', "$entidad/horarios-tipo/", function () {
    global $database, $INSTANCIA;

    $id = isset($_REQUEST["id"]) && is_numeric($_REQUEST["id"]) ? intval($_REQUEST["id"]) : 0;
    $tipo = isset($_REQUEST["tipo"]) ? $_REQUEST["tipo"] : null;

    $mensaje_error = null;
    $codigo_error = null;
    $curso = [];

    if (!$id || !$tipo) {
        $codigo_error = "INT-001";
        $mensaje_error = "Faltan parámetros requeridos (id o tipo).";
    } elseif (!$database->has("TBL_CUSTOM_CALER_CURSOS", ["ID" => $id])) {
        $codigo_error = "INT-002";
        $mensaje_error = "No se encontró el curso con ID: $id.";
    } else {
        try {
            $sql = "SELECT
                        C.ID,
                        F.ID,
                        C.NOMBRE AS NOMBRE_CURSO,
                        C.DURACION_HORAS,
                        M.NOMBRE AS MODALIDAD,
                        F.FECHA_INICIO,
                        F.FECHA_FIN,
                        H.NOMBRE AS HORARIOS_CURSO,
                        H.DESCRIPCION AS DESCRIPCION_HORARIOS,
                        H.HORARIO AS H_CURSO
                    FROM
                        TBL_CUSTOM_CALER_CURSOS C
                    INNER JOIN
                        TBL_CUSTOM_CALER_FECHAS F ON F.ID_CURSO = C.ID
                    INNER JOIN
                        TBL_CUSTOM_CALER_HORARIOS H ON F.ID_HORARIOS = H.ID
                    INNER JOIN
                        TBL_CUSTOM_CALER_MODALIDADES M ON H.ID_MODALIDAD = M.ID
                    WHERE
                        C.ID = :id
                        AND M.NOMBRE = :tipo
                        AND C.ARCHIVADO = 0
                        AND F.ARCHIVADO = 0
                        AND H.ARCHIVADO = 0";

            $stmt = $database->pdo->prepare($sql);
            $stmt->execute([
                ':id' => $id,
                ':tipo' => $tipo
            ]);
            $curso = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $codigo_error = "PDO-ERROR";
            $mensaje_error = $e->getMessage();
        }
    }
    $response = !$mensaje_error ? [
        "response" => "success",
        "data" => ["CURSO" => $curso]
    ] : [
        "response" => "error",
        "data" => [
            "CODIGO" => $codigo_error,
            "MENSAJE" => $mensaje_error
        ]
    ];
    header('Content-Type: application/json');
    echo json_encode($response);
}, $entidad . "_get_horarios_por_tipo");

// =============== POST - ENVIAR LOS DATOS A LA BASE PARA SEGUIMIENTO DE CURSOS POR FORMULARIO EN VISTA ==================
$router->map('POST', "$entidad/solicitar_curso/", function () {
    global $database, $INSTANCIA;

    // Capturar datos del formulario
    $nombre = $_POST['nombre'] ?? null;
    $email = $_POST['email'] ?? null;
    $telefono = $_POST['telefono'] ?? null;
    $empresa = $_POST['empresa'] ?? null;
    $modalidad = $_POST['modalidad'] ?? null;
    $participantes = $_POST['participantes'] ?? null;
    $id_curso = $_POST['id_curso'] ?? null;
    $pago_anticipado = $_POST['pago_anticipado'] ?? "sin anticipacion";
    $tipo_cliente = $_POST['tipo_cliente'] ?? "Fisica";
    $id_fecha = $_POST['id_fecha'] ?? null;
    $id_inscripcion = $_POST['id_inscripcion'] ?? null;

    // Obtener ID del usuario logueado (si existe)
    $configPath = __DIR__ . '/../../../sitio/publish/caler.mx/includes/config.php';
    require_once $configPath;
    caler_require_once(CALER_INCLUDES . '/session-manager.php');

    $userSession = CalerSessionManager::getUserSession();
    $id_usuario = $userSession['ID'] ?? 0; // Si no hay sesión, usa 0

    // Validar campos obligatorios
    if (!$nombre || !$email || !$telefono) {
        echo json_encode([
            "response" => "error",
            "data" => "Faltan datos obligatorios (nombre, email, telefono)."
        ]);
        exit;
    }

    // Validar que id_fecha no sea NULL o vacío
    if (!$id_fecha || $id_fecha === '' || $id_fecha === 'null') {
        echo json_encode([
            "response" => "error",
            "data" => "Debe seleccionar una fecha del curso (id_fecha es obligatorio)."
        ]);
        exit;
    }

    $fecha = $database->get("TBL_CUSTOM_CALER_FECHAS", "*", [
        "ID" => $id_fecha,
        "ID_INSTANCIA" => $INSTANCIA,
        "ARCHIVADO" => 0
    ]);

    if (!$fecha) {
        echo json_encode([
            "response" => "error",
            "data" => "Fecha no encontrada o no disponible."
        ]);
        exit;
    }

    // Obtener id_curso desde la fecha
    $id_curso = $fecha["ID_CURSO"];

    try {
        // Buscar o crear lead
        $lead = $database->get("TBL_CUSTOM_CALER_LEADS", "*", [
            "EMAIL" => $email,
            "ID_INSTANCIA" => $INSTANCIA
        ]);

        if (!$lead) {
            $database->insert("TBL_CUSTOM_CALER_LEADS", [
                "ID_INSTANCIA" => $INSTANCIA,
                "NOMBRE" => $nombre,
                "EMAIL" => $email,
                "TELEFONO" => $telefono,
                "EMPRESA" => $empresa,
                "ES_LEAD" => 1
            ]);
            $id_lead = $database->id();
        } else {
            // Actualizar ES_LEAD a 1 si ya tiene sesion o esta registrado
            if ($lead["ES_LEAD"] != 1) {
                $database->update("TBL_CUSTOM_CALER_LEADS", [
                    "ES_LEAD" => 1
                ], [
                    "ID" => $lead["ID"]
                ]);
            }
            $id_lead = $lead["ID"];
        }

        // Buscar curso por ID
        $curso = $database->get("TBL_CUSTOM_CALER_CURSOS", "*", [
            "ID" => $id_curso,
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0
        ]);

        if (!$curso) {
            echo json_encode([
                "response" => "error",
                "data" => "Curso no encontrado."
            ]);
            exit;
        }

        // Insertar o recuperar LEAD_CURSOS
        $leadCurso = $database->get("TBL_CUSTOM_CALER_LEAD_CURSOS", "*", [
            "ID_LEAD" => $id_lead,
            "ID_CURSO" => $id_curso,
            "ID_INSTANCIA" => $INSTANCIA
        ]);

        if (!$leadCurso) {
            $database->insert("TBL_CUSTOM_CALER_LEAD_CURSOS", [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_LEAD" => $id_lead,
                "ID_CURSO" => $id_curso,
                "ID_FECHA" => $id_fecha,
                "STATUS" => "Nuevo"
            ]);
            $id_lead_curso = $database->id();
        } else {
            $id_lead_curso = $leadCurso["ID"];
        }

        // Insertar registro inicial en seguimiento SOLO si no existe
        $seguimiento = $database->get("TBL_CUSTOM_CALER_SEGUIMIENTO_CURSOS", "*", [
            "ID_LEAD_CURSOS" => $id_lead_curso
        ]);

        if (!$seguimiento) {
            $database->insert("TBL_CUSTOM_CALER_SEGUIMIENTO_CURSOS", [
                "ID_LEAD_CURSOS" => $id_lead_curso,
                "RESPONSABLE" => "Sistema",
                "NOTAS" => "Solicitud recibida. Modalidad: $modalidad, Participantes: $participantes",
                "ESTADO" => "Pendiente"
            ]);
        }

        $fechaCurso = $database->get("TBL_CUSTOM_CALER_FECHAS", "FECHA_INICIO", [
            "ID_CURSO" => $id_curso,
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0
        ]);

        $fecha_curso = $fechaCurso ?: date('Y-m-d');

        // ==================== Registrar Cotización ====================
        try {
            $precio_base = floatval($curso["COSTO"]);
            $participantes = intval($participantes) ?: 1;
            $base = $precio_base * $participantes;

            // Configuración descuentos/impuestos
            $descuentos = $database->select("TBL_CUSTOM_CALER_DESCUENTOS_CONFIG", ["TIPO", "PORCENTAJE"], ["ARCHIVADO" => 0]);
            $impuestos = $database->select("TBL_CUSTOM_CALER_IMPUESTOS_CONFIG", ["TIPO", "PORCENTAJE"], ["ARCHIVADO" => 0]);

            $config = [];
            foreach ($descuentos as $d)
                $config[strtolower($d["TIPO"])] = floatval($d["PORCENTAJE"]);
            foreach ($impuestos as $i)
                $config[strtolower($i["TIPO"])] = floatval($i["PORCENTAJE"]);

            // IVA sobre base
            $iva = $base * ($config["iva_general"] / 100);

            // Subtotal con IVA
            $subtotalConIva = $base + $iva;

            // Calcular descuentos (sobre base)
            $descuento = 0;
            if ($pago_anticipado == "1 semana antes") {
                $descuento += $subtotalConIva * ($config["pago_anticipado_1_semana"] / 100);
            }
            if ($pago_anticipado == "2 semanas antes") {
                $descuento += $subtotalConIva * ($config["pago_anticipado_2_semanas"] / 100);
            }
            if ($participantes == 3) {
                $descuento += $subtotalConIva * ($config["tres_participantes"] / 100);
            } elseif ($participantes > 3) {
                $descuento += $subtotalConIva * ($config["mas_tres_participantes"] / 100);
            }
            if ($modalidad == "Virtual") {
                $descuento += $subtotalConIva * ($config["via_remota"] / 100);
            }

            // Retenciones solo para Persona Moral
            $retISR = 0;
            $retIVA = 0;
            if ($tipo_cliente === "Persona Moral") {
                // Calcular subtotal después de descuentos (sin IVA)
                $subtotalDespuesDescuentos = $subtotalConIva - $descuento;
                $subtotalSinIVA = $subtotalDespuesDescuentos / (1 + ($config["iva_general"] / 100));
                $ivaFinal = $subtotalSinIVA * ($config["iva_general"] / 100);

                // Retenciones sobre el subtotal después de descuentos
                $retISR = $subtotalSinIVA * ($config["retencion_isr_moral"] / 100);
                $retIVA = $ivaFinal * ($config["retencion_iva_moral"] / 100);
            }

            // Total
            $total = $subtotalConIva - $descuento - $retISR - $retIVA;

            //=== Calculo de la validez según pago anticipado ===
            if ($pago_anticipado == "1 semana antes") {
                $validez = date("Y-m-d", strtotime($fecha_curso . " -7 days"));
            } elseif ($pago_anticipado == "2 semanas antes") {
                $validez = date("Y-m-d", strtotime($fecha_curso . " -14 days"));
            } else {
                $validez = $fecha_curso;
            }

            // === Generar CLAVE (usa misma lógica de proxima_clave) ===
            $anio = date('y');
            $id_curso_str = str_pad($id_curso, 2, '0', STR_PAD_LEFT);

            $sql = "
                SELECT MAX(CAST(RIGHT(CLAVE, 3) AS UNSIGNED)) as maxconsec
                FROM TBL_CUSTOM_CALER_COTIZACIONES
                WHERE LEFT(RIGHT(CLAVE, 5), 2) = ?
            ";
            $stmt = $database->pdo->prepare($sql);
            $stmt->execute([$anio]);
            $row = $stmt->fetch();

            $max = (int) ($row && $row['maxconsec'] ? $row['maxconsec'] : 0);
            $proximo = $max + 1;
            if ($proximo > 999)
                $proximo = 1;

            $clave = $id_curso_str . $anio . str_pad($proximo, 3, '0', STR_PAD_LEFT);

            // === Determinar tipo de cotización ===
            // Solo es "multiple" cuando el tipo de cliente es "Ambos" (muestra Moral y Física)
            // En todos los demás casos es "individual" (sin importar participantes)
            $tipo_cotizacion = ($tipo_cliente === "Ambos") ? "multiple" : "individual";

            // === Insertar cotización ===
            $database->insert("TBL_CUSTOM_CALER_COTIZACIONES", [
                "ID_LEAD" => $id_lead,
                "ID_CURSO" => 1,
                "ID_INSCRIPCION" => null,
                "ID_FECHA" => $id_fecha,
                "CANTIDAD_PARTICIPANTES" => $participantes,
                "SUBTOTAL" => $subtotalConIva,
                "DESCUENTO" => $descuento,
                "TOTAL" => $total,
                "ESTATUS" => "Solicitada",
                "MODALIDAD" => $modalidad,
                "PAGO_ANTICIPADO" => $pago_anticipado,
                "TIPO_CLIENTE" => $tipo_cliente,
                "TIPO_COTIZACION" => $tipo_cotizacion,
                "CLAVE" => $clave,
                "VALIDEZ_COTIZACION" => $validez,
                "USUARIO_CREACION" => 0,  // ID del usuario logueado
                "USUARIO_ACTUALIZACION" => 0,  // ID del usuario logueado id_usuario
                "ARCHIVADO" => 0,
                "FECHA_CREACION" => date('Y-m-d H:i:s'),
                "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')
            ]);
            $id_cotizacion = $database->id();

            // Verificar si hubo error en el INSERT
            $error_info = $database->error();
            if ($error_info[2]) {
                error_log("❌ Error SQL en INSERT cotización: " . print_r($error_info, true));
                error_log("📋 ID_FECHA enviado: " . $id_fecha);
                error_log("📋 Datos POST: " . print_r($_POST, true));

                throw new Exception("Error SQL: " . $error_info[2]);
            }

            // Log para debugging
            error_log("✅ Cotización insertada - ID: " . $id_cotizacion);
            error_log("📋 ID_FECHA usado: " . $id_fecha);

        } catch (Exception $e) {
            $id_cotizacion = null;
            error_log("❌ Error al registrar cotización: " . $e->getMessage());
            error_log("📋 ID_FECHA recibido: " . $id_fecha);
            error_log("📋 Datos completos: " . print_r($_POST, true));

            echo json_encode([
                "response" => "error",
                "message" => "Error al registrar cotización: " . $e->getMessage()
            ]);
            exit; // ← DETENER ejecución si falla
        }

        echo json_encode([
            "response" => "success",
            "data" => [
                "ID_LEAD" => $id_lead,
                "ID_CURSO" => $id_curso,
                "ID_LEAD_CURSO" => $id_lead_curso,
                "ID_COTIZACION" => $id_cotizacion,  // ← NUEVO
                "TIPO_CLIENTE" => $tipo_cliente,
                "MENSAJE" => "Solicitud registrada correctamente."
            ]
        ]);

    } catch (Exception $e) {
        echo json_encode([
            "response" => "error",
            "data" => $e->getMessage()
        ]);
    }
}, $entidad . "_post_solicitar_curso");

// ================== POST - Iniciar Sesion con Session ==============================
$router->map('POST', "$entidad/login_password/", function () {
    global $database, $INSTANCIA;

    $configPath = __DIR__ . '/../../../sitio/publish/caler.mx/includes/config.php';
    require_once $configPath;

    caler_require_once(CALER_INCLUDES . '/session-manager.php');

    $response = ['response' => 'error', 'message' => 'El correo o contraseña son incorrectos'];

    $correo = $_REQUEST['email'] ?? '';
    $password = $_REQUEST['password'] ?? '';

    if (!$correo || !$password) {
        $response['message'] = 'Faltan datos requeridos';
        print_r(json_encode($response));
        return;
    }

    $usuario = $database->get(
        "TBL_WEBSITE_USUARIOS_PUBLICOS",
        [
            "ID(ID_USUARIO)",
            "NOMBRE",
            "APELLIDOS",
            "USUARIO",
            "EMAIL",
            "PASSWORD",
            "TELEFONO",
        ],
        [
            "EMAIL" => $correo,
            "ID_INSTANCIA" => $INSTANCIA,
            "ACTIVO" => 1
        ]
    );

    if (!$usuario) {
        $response['message'] = 'El correo o la contraseña son incorrectos';
        print_r(json_encode($response));
        return;
    }

    if (!password_verify($password, $usuario["PASSWORD"])) {
        $response['message'] = 'El correo o la contraseña son incorrectos';
        print_r(json_encode($response));
        return;
    }

    $lead = $database->get(
        "TBL_CUSTOM_CALER_LEADS",
        [
            "EMPRESA"
        ],
        [
            "EMAIL" => $correo,
            "ID_INSTANCIA" => $INSTANCIA
        ]
    );

    $hash = md5(date("YmdHmi") . $usuario["ID_USUARIO"] . bin2hex(random_bytes(8)));
    $sesion = [
        "ID_USUARIO" => $usuario["ID_USUARIO"],
        "ACTIVA" => 1,
        "HASH" => $hash
    ];
    $database->insert("TBL_WEBSITE_SESIONES_PUBLICAS", $sesion);

    unset($usuario["PASSWORD"]);
    $usuario["HASH"] = $hash;

    $usuario["EMPRESA"] = $lead["EMPRESA"] ?? null;

    $sessionData = [
        'ID' => $usuario["ID_USUARIO"],
        'ID_INSTANCIA' => $INSTANCIA,
        'EMAIL' => $usuario["EMAIL"],
        'USUARIO' => $usuario["USUARIO"],
        'NOMBRE' => $usuario["NOMBRE"],
        'APELLIDOS' => $usuario["APELLIDOS"],
        'TELEFONO' => $usuario["TELEFONO"],
        'EMPRESA' => $usuario["EMPRESA"],
        'HASH' => $hash
    ];

    // Establecer la sesión del usuario
    CalerSessionManager::setUserSession($sessionData);

    $response["response"] = "success";
    $response["message"] = "Login correcto";
    $response["data"] = $usuario;
    print_r(json_encode($response));
});
// ================== POST - Cerrar Sesion ===============================
$router->map('POST', "$entidad/logout/", function () {
    global $database, $INSTANCIA;

    $configPath = __DIR__ . '/../../../sitio/publish/caler.mx/includes/config.php';
    require_once $configPath;
    caler_require_once(CALER_INCLUDES . '/session-manager.php');

    $response = ['response' => 'error', 'message' => 'No se pudo cerrar la sesión.'];

    $userSession = CalerSessionManager::getUserSession();
    $hash = $userSession['HASH'] ?? null;

    if ($hash) {
        $updateResult = $database->update(
            "TBL_WEBSITE_SESIONES_PUBLICAS",
            ["ACTIVA" => 0],
            ["HASH" => $hash]
        );

        if ($updateResult) {
            CalerSessionManager::logout();
            $response['response'] = 'success';
            $response['message'] = 'Sesión cerrada correctamente.';
        }
    } else {
        $response['message'] = 'No se encontró la sesión activa.';
    }

    print_r(json_encode($response));
});
// ================== POST - Registrarse ===============================
$router->map('POST', "$entidad/registrarse/", function () {
    global $database, $INSTANCIA;

    $response = ['response' => 'error', 'message' => 'No se pudo completar el registro.'];

    $correo = $_REQUEST['email'] ?? '';
    $password = $_REQUEST['password'] ?? '';
    $nombre = $_REQUEST['nombre'] ?? '';
    $apellidos = $_REQUEST['apellidos'] ?? '';
    $usuario = $_REQUEST['usuario'] ?? '';
    $telefono = $_REQUEST['telefono'] ?? '';
    $empresa = $_REQUEST['empresa'] ?? '';

    if (!$correo || !$password || !$nombre || !$usuario) {
        $response['message'] = 'Faltan datos requeridos (nombre, usuario, email y contraseña son obligatorios).';
        print_r(json_encode($response));
        return;
    }

    $existeUsuario = $database->get(
        "TBL_WEBSITE_USUARIOS_PUBLICOS",
        ["ID"],
        [
            "EMAIL" => $correo,
            "ID_INSTANCIA" => $INSTANCIA
        ]
    );

    $existeLead = $database->get(
        "TBL_CUSTOM_CALER_LEADS",
        ["ID"],
        [
            "EMAIL" => $correo,
            "ID_INSTANCIA" => $INSTANCIA
        ]
    );

    if ($existeUsuario && $existeLead) {
        $response['message'] = 'Cuenta ya registrada, ingrese un nuevo correo.';
        print_r(json_encode($response));
        return;
    }

    if ($existeUsuario) {
        $response['message'] = 'Este correo ya tiene una cuenta registrada. Por favor, inicie sesión.';
        print_r(json_encode($response));
        return;
    }

    if ($existeLead) {
        $lead = $database->get(
            "TBL_CUSTOM_CALER_LEADS",
            ["NOMBRE", "TELEFONO", "EMPRESA"],
            [
                "EMAIL" => $correo,
                "ID_INSTANCIA" => $INSTANCIA
            ]
        );

        $database->update("TBL_CUSTOM_CALER_LEADS", [
            "NOMBRE" => $nombre ?: $lead["NOMBRE"],
            "TELEFONO" => $telefono ?: $lead["TELEFONO"],
            "EMPRESA" => $empresa ?: $lead["EMPRESA"],
            "ES_LEAD" => 1,
            "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
        ], [
            "EMAIL" => $correo,
            "ID_INSTANCIA" => $INSTANCIA
        ]);
    } else {
        $nuevoLead = [
            "ID_INSTANCIA" => $INSTANCIA,
            "NOMBRE" => $nombre,
            "EMAIL" => $correo,
            "TELEFONO" => $telefono,
            "EMPRESA" => $empresa,
            "ES_LEAD" => 1,
            "FECHA_CREACION" => date("Y-m-d H:i:s")
        ];
        $database->insert("TBL_CUSTOM_CALER_LEADS", $nuevoLead);
    }

    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    $nuevoUsuario = [
        "ID_INSTANCIA" => $INSTANCIA,
        "NOMBRE" => $nombre,
        "APELLIDOS" => $apellidos,
        "USUARIO" => $usuario,
        "EMAIL" => $correo,
        "TELEFONO" => $telefono,
        "PASSWORD" => $hashedPassword,
        "ACTIVO" => 1,
        "FECHA_CREACION" => date("Y-m-d H:i:s")
    ];

    $idUsuario = $database->insert("TBL_WEBSITE_USUARIOS_PUBLICOS", $nuevoUsuario);

    if (!$idUsuario) {
        $response['message'] = 'No se pudo crear el usuario. Intente más tarde.';
        print_r(json_encode($response));
        return;
    }

    $response["response"] = "success";
    $response["message"] = $existeLead
        ? "Registro exitoso y vinculado al lead existente."
        : "Registro exitoso.";
    $response["data"] = [
        "ID_USUARIO" => $idUsuario,
        "NOMBRE" => $nombre,
        "APELLIDOS" => $apellidos,
        "USUARIO" => $usuario,
        "EMAIL" => $correo,
        "TELEFONO" => $telefono,
        "EMPRESA" => $empresa
    ];

    print_r(json_encode($response));
});

// ================== GET - Verificar Lead o Usuario por Email ===============================
$router->map('GET', "$entidad/verificar_lead/", function () {
    global $database, $INSTANCIA;

    $correo = $_GET['email'] ?? '';
    $response = ['response' => 'error', 'message' => 'No se proporcionó un correo válido.'];

    if (!$correo) {
        print_r(json_encode($response));
        return;
    }

    $usuario = $database->get(
        "TBL_WEBSITE_USUARIOS_PUBLICOS",
        ["ID"],
        [
            "EMAIL" => $correo,
            "ID_INSTANCIA" => $INSTANCIA
        ]
    );

    $lead = $database->get(
        "TBL_CUSTOM_CALER_LEADS",
        ["NOMBRE", "EMAIL", "TELEFONO", "EMPRESA"],
        [
            "EMAIL" => $correo,
            "ID_INSTANCIA" => $INSTANCIA
        ]
    );

    if ($usuario && $lead) {
        $response = [
            "response" => "error",
            "message" => "Cuenta ya registrada, ingrese un nuevo correo."
        ];
        print_r(json_encode($response));
        return;
    }

    if ($usuario) {
        $response = [
            "response" => "error",
            "message" => "Este correo ya tiene una cuenta registrada. Por favor, inicie sesión."
        ];
        print_r(json_encode($response));
        return;
    }

    if ($lead) {
        $response = [
            "response" => "success",
            "message" => "Lead existente",
            "data" => $lead
        ];
        print_r(json_encode($response));
        return;
    }

    $response = [
        "response" => "success",
        "message" => "Correo disponible."
    ];
    print_r(json_encode($response));
});


// ================== POST - Editar Perfil ===============================
$router->map('POST', "$entidad/editar-perfil/", function () {
    global $database, $INSTANCIA;

    require_once __DIR__ . '/../../../sitio/publish/caler.mx/includes/config.php';
    caler_require_once(CALER_INCLUDES . '/session-manager.php');

    header('Content-Type: application/json');
    $response = ['response' => 'error', 'message' => 'No se pudo actualizar el perfil.'];

    $userSession = CalerSessionManager::getUserSession();
    $idUsuario = $userSession['ID'] ?? '';

    if (!$idUsuario) {
        $response['message'] = 'Usuario no autenticado o sesión inválida.';
        echo json_encode($response);
        return;
    }

    $inputJSON = file_get_contents('php://input');
    $data = json_decode($inputJSON, true) ?: $_REQUEST;

    $nombre = $data['nombre'] ?? '';
    $usuario_nombre = $data['usuario'] ?? '';

    $apellidos = $data['apellidos'] ?? '';
    $telefono = $data['telefono'] ?? '';
    $empresa = $data['empresa'] ?? '';

    if (!$nombre || !$usuario_nombre) {
        $response['message'] = 'Faltan datos requeridos: Nombre y Usuario son obligatorios.';
        echo json_encode($response);
        return;
    }

    if ($telefono && !preg_match('/^\d{10}$/', $telefono)) {
        $response['message'] = 'Teléfono debe tener 10 dígitos.';
        echo json_encode($response);
        return;
    }

    $usuarioActual = $database->get("TBL_WEBSITE_USUARIOS_PUBLICOS", ["USUARIO", "EMAIL"], [
        "ID" => $idUsuario,
        "ID_INSTANCIA" => $INSTANCIA
    ]);

    if (!$usuarioActual) {
        $response['message'] = 'Usuario no encontrado.';
        echo json_encode($response);
        return;
    }

    $emailOriginal = $usuarioActual["EMAIL"];
    $usuarioOriginal = $usuarioActual["USUARIO"];

    if (
        $usuario_nombre !== $usuarioOriginal && $database->has("TBL_WEBSITE_USUARIOS_PUBLICOS", [
            "USUARIO" => $usuario_nombre,
            "ID_INSTANCIA" => $INSTANCIA,
            "ID[!]" => $idUsuario
        ])
    ) {
        $response['message'] = 'El nombre de usuario ya está en uso.';
        echo json_encode($response);
        return;
    }

    $updateResult = $database->update("TBL_WEBSITE_USUARIOS_PUBLICOS", [
        "NOMBRE" => $nombre,
        "APELLIDOS" => $apellidos,
        "USUARIO" => $usuario_nombre,
        "TELEFONO" => $telefono
    ], [
        "ID" => $idUsuario,
        "ID_INSTANCIA" => $INSTANCIA
    ]);

    if (!$updateResult) {
        $response['message'] = 'Error al actualizar en la base de datos.';
        echo json_encode($response);
        return;
    }

    $leadId = $database->get("TBL_CUSTOM_CALER_LEADS", "ID", [
        "EMAIL" => $emailOriginal,
        "ID_INSTANCIA" => $INSTANCIA
    ]);

    if ($leadId) {
        $database->update("TBL_CUSTOM_CALER_LEADS", [
            "NOMBRE" => $nombre,
            "TELEFONO" => $telefono,
            "EMPRESA" => $empresa
        ], ["ID" => $leadId, "ID_INSTANCIA" => $INSTANCIA]);
    }

    echo json_encode([
        'response' => 'success',
        'message' => 'Perfil actualizado correctamente.',
        'data' => [
            'idUsuario' => $idUsuario,
            'nombre' => $nombre,
            'apellidos' => $apellidos,
            'usuario_nombre' => $usuario_nombre,
            'email' => $emailOriginal,
            'telefono' => $telefono,
            'empresa' => $empresa
        ]
    ]);
});
// ================== POST - Recuperar Contraseña por Mailjet ===================
$router->map('POST', "$entidad/recuperar_password/", function () {
    header('Content-Type: application/json');
    global $mailjet, $mailjet_resources, $database, $INSTANCIA;

    $response = ['response' => 'error', 'message' => 'No se pudo procesar la solicitud.'];

    $input = json_decode(file_get_contents('php://input'), true);
    $email = $input['email'] ?? $_REQUEST['email'] ?? '';

    if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['message'] = 'Correo electrónico inválido o no proporcionado.';
        echo json_encode($response);
        exit;
    }

    $usuario = $database->get(
        "TBL_WEBSITE_USUARIOS_PUBLICOS",
        [
            "ID(ID_USUARIO)",
            "NOMBRE",
            "APELLIDOS",
            "EMAIL"
        ],
        [
            "EMAIL" => $email,
            "ID_INSTANCIA" => $INSTANCIA,
            "ACTIVO" => 1
        ]
    );

    if (!$usuario) {
        $response['message'] = 'No se encontró una cuenta activa con este correo.';
        echo json_encode($response);
        exit;
    }

    $codigo = str_pad(strval(random_int(0, 999999)), 6, '0', STR_PAD_LEFT);

    $updateResult = $database->update(
        "TBL_WEBSITE_USUARIOS_PUBLICOS",
        [
            "TOKEN" => $codigo
        ],
        [
            "ID" => $usuario["ID_USUARIO"],
            "EMAIL" => $email,
            "ID_INSTANCIA" => $INSTANCIA
        ]
    );

    if ($updateResult === false) {
        $response['message'] = 'No se pudo actualizar el código de recuperación. Intenta nuevamente.';
        echo json_encode($response);
        exit;
    }

    $mailjet_key = "MailjetTemplateRecuperarPassword";
    $template_config = $database->get("TBL_SUPERADMIN_INSTANCIA_CONFIG", "VALUE", [
        "ID_INSTANCIA" => $INSTANCIA,
        "KEY" => $mailjet_key
    ]);

    if (!$template_config) {
        $response['message'] = 'Configuración de template no encontrada. Contacte al administrador.';
        echo json_encode($response);
        exit;
    }

    $template_info = json_decode($template_config, true);
    $template_id = $template_info['template_id'];
    $subject = $template_info['asunto'];

    $body = [
        'Messages' => [
            [
                'From' => [
                    'Email' => "noreplay@clevertechnology.com.mx",
                    'Name' => "CALER Consultoría"
                ],
                'To' => [
                    [
                        'Email' => $email,
                        'Name' => $usuario["NOMBRE"] . ' ' . $usuario["APELLIDOS"]
                    ]
                ],
                'Subject' => $subject,
                'TemplateID' => $template_id,
                'TemplateLanguage' => true,
                'Variables' => [
                    "nombre_receptor" => $usuario["NOMBRE"] . ' ' . $usuario["APELLIDOS"],
                    "codigo" => $codigo
                ]
            ]
        ]
    ];

    $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);

    if ($email_result->success()) {
        $response["response"] = "success";
        $response["message"] = "Se ha enviado un código de verificación a tu correo electrónico.";
    } else {
        $response["response"] = "error";
        $response["message"] = "Error al enviar correo";
        $response["info"] = $email_result->getData();
    }

    echo json_encode($response);
    exit;
});
// ================== POST VALIDAR CÓDIGO ===============================
$router->map('POST', "$entidad/validar_codigo_recuperar/", function () {
    header('Content-Type: application/json');

    $configPath = __DIR__ . '/../../../sitio/publish/caler.mx/includes/config.php';
    if (file_exists($configPath)) {
        require_once $configPath;
    }

    global $database, $INSTANCIA;

    $response = ['response' => 'error', 'message' => 'No se pudo procesar la solicitud.'];

    $input = json_decode(file_get_contents('php://input'), true);
    $email = $input['email'] ?? $_REQUEST['email'] ?? '';
    $token = $input['token'] ?? $_REQUEST['token'] ?? '';
    $password = $input['password'] ?? $_REQUEST['password'] ?? '';

    if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['message'] = 'Correo electrónico inválido o no proporcionado.';
        echo json_encode($response);
        exit;
    }
    if (!$token || !preg_match('/^[0-9]{6}$/', $token)) {
        $response['message'] = 'El código de verificación es inválido.';
        echo json_encode($response);
        exit;
    }
    if (!$password || strlen($password) < 6) {
        $response['message'] = 'La contraseña debe tener al menos 6 caracteres.';
        echo json_encode($response);
        exit;
    }

    $usuario = $database->get(
        "TBL_WEBSITE_USUARIOS_PUBLICOS",
        [
            "ID(ID_USUARIO)",
            "EMAIL"
        ],
        [
            "EMAIL" => $email,
            "ID_INSTANCIA" => $INSTANCIA,
            "ACTIVO" => 1,
            "TOKEN" => $token
        ]
    );

    if (!$usuario) {
        $response['message'] = 'El código de verificación es incorrecto o ha expirado.';
        echo json_encode($response);
        exit;
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);

    $updateResult = $database->update(
        "TBL_WEBSITE_USUARIOS_PUBLICOS",
        [
            "PASSWORD" => $hash,
            "TOKEN" => null
        ],
        [
            "ID" => $usuario["ID_USUARIO"],
            "EMAIL" => $email,
            "ID_INSTANCIA" => $INSTANCIA
        ]
    );

    if ($updateResult === false) {
        $response['message'] = 'No se pudo actualizar la contraseña. Intenta nuevamente.';
        echo json_encode($response);
        exit;
    }

    $response['response'] = 'success';
    $response['message'] = 'Contraseña actualizada exitosamente. Ahora puedes iniciar sesión.';
    echo json_encode($response);
    exit;
});

// ================== GET OBTENER PERFIL ===============================
$router->map('GET', "$entidad/obtener-perfil/", function () {
    global $database, $INSTANCIA;

    require_once __DIR__ . '/../../../sitio/publish/caler.mx/includes/config.php';
    caler_require_once(CALER_INCLUDES . '/session-manager.php');

    header('Content-Type: application/json');
    $userSession = CalerSessionManager::getUserSession();
    $idUsuario = $userSession['ID'] ?? '';

    if (!$idUsuario) {
        echo json_encode(['response' => 'error', 'message' => 'Usuario no autenticado o sesión inválida.']);
        return;
    }

    $usuario = $database->get("TBL_WEBSITE_USUARIOS_PUBLICOS", [
        "NOMBRE",
        "APELLIDOS",
        "USUARIO",
        "EMAIL",
        "TELEFONO"
    ], [
        "ID" => $idUsuario,
        "ID_INSTANCIA" => $INSTANCIA
    ]);

    if (!$usuario) {
        echo json_encode(['response' => 'error', 'message' => 'Usuario no encontrado.']);
        return;
    }

    // Obtener datos adicionales de la tabla de leads (empresa)
    $lead = $database->get("TBL_CUSTOM_CALER_LEADS", [
        "EMPRESA"
    ], [
        "EMAIL" => $usuario["EMAIL"],
        "ID_INSTANCIA" => $INSTANCIA
    ]);

    // Agregar empresa al array de usuario
    $usuario["EMPRESA"] = $lead["EMPRESA"] ?? null;

    echo json_encode([
        'response' => 'success',
        'data' => $usuario
    ]);
});
// ================== GET OBTENER COTIZACIONES SEGUN EMAIL ===============================
$router->map('GET', "$entidad/cotizaciones-usuario", function () {
    header('Content-Type: application/json; charset=utf-8');
    global $database;

    $email = $_GET['email'] ?? '';

    if (empty($email)) {
        echo json_encode([
            "response" => "error",
            "message" => "Email requerido"
        ], JSON_UNESCAPED_UNICODE);
        return;
    }

    // Buscar el lead
    $lead = $database->get("TBL_CUSTOM_CALER_LEADS", ["ID", "NOMBRE"], [
        "EMAIL" => $email,
        "ARCHIVADO" => 0
    ]);

    if (!$lead || empty($lead["ID"])) {
        echo json_encode([
            "response" => "success",
            "data" => [],
            "message" => "No se encontró lead"
        ], JSON_UNESCAPED_UNICODE);
        return;
    }

    $id_lead = $lead["ID"];

    // Obtener cotizaciones
    $cotizaciones = $database->select(
        "TBL_CUSTOM_CALER_COTIZACIONES",
        [
            "ID",
            "ID_LEAD",
            "ID_CURSO",
            "ID_FECHA",  // ← AGREGADO: Necesario para obtener el curso
            "FECHA_CREACION",
            "CANTIDAD_PARTICIPANTES",
            "SUBTOTAL",
            "DESCUENTO",
            "TOTAL",
            "ESTATUS",
            "ARCHIVO_PDF",
            "MODALIDAD",
            "PAGO_ANTICIPADO",
            "TIPO_CLIENTE",
            "TIPO_COTIZACION",
            "VALIDEZ_COTIZACION",
            "CLAVE"
        ],
        [
            "AND" => [
                "ID_LEAD" => $id_lead,
                "ARCHIVADO" => 0
            ],
            "ORDER" => ["FECHA_CREACION" => "DESC"]
        ]
    );

    // Enriquecer con datos del curso
    foreach ($cotizaciones as &$cot) {
        $id_curso = null;

        // Obtener ID_CURSO desde ID_FECHA (preferido)
        if (!empty($cot['ID_FECHA'])) {
            $fecha = $database->get(
                "TBL_CUSTOM_CALER_FECHAS",
                ["ID_CURSO"],
                ["ID" => $cot['ID_FECHA']]
            );
            $id_curso = $fecha['ID_CURSO'] ?? null;
        }

        // Fallback: usar ID_CURSO directo si no hay ID_FECHA
        if (!$id_curso && !empty($cot['ID_CURSO'])) {
            $id_curso = $cot['ID_CURSO'];
        }

        // Actualizar ID_CURSO en la cotización con el valor correcto
        if ($id_curso) {
            $cot['ID_CURSO'] = $id_curso;
        }

        // Obtener datos del curso
        if ($id_curso) {
        $curso = $database->get(
            "TBL_CUSTOM_CALER_CURSOS",
            ["NOMBRE", "DURACION_HORAS", "COSTO"],
                ["ID" => $id_curso]
        );

        $cot['CURSO_NOMBRE'] = $curso['NOMBRE'] ?? 'Curso no encontrado';
        $cot['DURACION_HORAS'] = $curso['DURACION_HORAS'] ?? 0;
        $cot['PRECIO_BASE'] = $curso['COSTO'] ?? 0;

            // Obtener FECHA_CURSO desde TBL_CUSTOM_CALER_FECHAS
            if (!empty($cot['ID_FECHA'])) {
                $fechaCurso = $database->get(
                    "TBL_CUSTOM_CALER_FECHAS",
                    ["FECHA_INICIO"],
                    ["ID" => $cot['ID_FECHA']]
                );
                $cot['FECHA_CURSO'] = $fechaCurso['FECHA_INICIO'] ?? null;
            }
        } else {
            $cot['CURSO_NOMBRE'] = 'Curso no encontrado';
            $cot['DURACION_HORAS'] = 0;
            $cot['PRECIO_BASE'] = 0;
        }

        $cot['TOTAL'] = floatval($cot['TOTAL'] ?? 0);
        $cot['SUBTOTAL'] = floatval($cot['SUBTOTAL'] ?? 0);
        $cot['DESCUENTO'] = floatval($cot['DESCUENTO'] ?? 0);
        $cot['CANTIDAD_PARTICIPANTES'] = intval($cot['CANTIDAD_PARTICIPANTES'] ?? 0);
    }

    $response = [
        "response" => "success",
        "data" => $cotizaciones,
        "total" => count($cotizaciones),
        "lead_info" => [
            "id" => $lead["ID"],
            "nombre" => $lead["NOMBRE"]
        ]
    ];

    echo json_encode($response, JSON_UNESCAPED_UNICODE);

}, $entidad . "_get_cotizaciones_usuario_publico");

// ===== GET - OBTENER CONFIGURACIÓN DE COTIZACIONES (IMPUESTOS Y DESCUENTOS) ==========================
$router->map('GET', "$entidad/obtener_configuracion", function () {
    header('Content-Type: application/json');
    global $database;

    // Obtener descuentos activos
    $descuentos = $database->select("TBL_CUSTOM_CALER_DESCUENTOS_CONFIG", [
        "ID",
        "TIPO",
        "PORCENTAJE"
    ], [
        "ARCHIVADO" => 0
    ]);

    // Obtener impuestos activos
    $impuestos = $database->select("TBL_CUSTOM_CALER_IMPUESTOS_CONFIG", [
        "ID",
        "TIPO",
        "PORCENTAJE"
    ], [
        "ARCHIVADO" => 0
    ]);

    http_response_code(200);
    $response = [
        "response" => "success",
        "data" => [
            "descuentos" => $descuentos,
            "impuestos" => $impuestos
        ]
    ];

    echo json_encode($response);
}, "calers_get_configuracion_cotizaciones");

// ===== POST - REGISTRAR NUEVO LEAD (SITIO WEB) =================
$router->map('POST', "$entidad/leads", function () {
    header('Content-Type: application/json');
    global $database, $INSTANCIA, $USUARIO;

    try {
        $data = json_decode(file_get_contents("php://input"), true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception("Error decoding JSON: " . json_last_error_msg());
        }

        // MODO SOLO VALIDACIÓN (sin insertar)
        $solo_validar = $data["SOLO_VALIDAR"] ?? false;

        // Validaciones básicas
        if (empty($data["NOMBRE"]) || empty($data["EMAIL"]) || empty($data["TELEFONO"]) || empty($data["EMPRESA"])) {
            http_response_code(400);
            echo json_encode([
                "response" => "error",
                "message" => "Faltan campos obligatorios"
            ]);
            return;
        }

        // Preparar datos
        $nombre = trim($data['NOMBRE']);
        $email = trim($data['EMAIL']);
        $telefono = preg_replace('/\D/', '', trim($data['TELEFONO']));
        $empresa = trim($data['EMPRESA']);
        $es_lead = isset($data["ES_LEAD"]) ? (int) $data["ES_LEAD"] : 0;

        // Validaciones
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            echo json_encode(["response" => "error", "message" => "Email inválido"]);
            return;
        }

        if (strlen($telefono) < 10) {
            http_response_code(400);
            echo json_encode(["response" => "error", "message" => "Teléfono debe tener 10 dígitos"]);
            return;
        }

        // VERIFICAR SI EL EMAIL YA EXISTE (SOLO SI NO ES EL USUARIO LOGUEADO)
        $skip_email_validation = $data["SKIP_EMAIL_VALIDATION"] ?? false;

        if (!$skip_email_validation) {
        $email_existe = $database->has("TBL_CUSTOM_CALER_LEADS", [
            "AND" => [
                "EMAIL" => $email,
                "ARCHIVADO" => 0
            ]
        ]);

        if ($email_existe) {
            http_response_code(400);
            echo json_encode([
                "response" => "error",
                "message" => "El correo electrónico '$email' ya está registrado. Por favor usa otro correo."
            ]);
            return;
            }
        }

        // SI ES SOLO VALIDACIÓN, RETORNAR ÉXITO SIN INSERTAR
        if ($solo_validar) {
            http_response_code(200);
            echo json_encode([
                "response" => "success",
                "data" => "Email válido y disponible"
            ]);
            return;
        }

        // VERIFICAR Y DEFINIR VARIABLES GLOBALES
        if (!isset($INSTANCIA) || empty($INSTANCIA)) {
            $INSTANCIA = 1; // Valor por defecto si no está definido
        }

        // SI SE OMITE LA VALIDACIÓN (usuario logueado), BUSCAR EL LEAD EXISTENTE
        if ($skip_email_validation) {
            $lead_existente = $database->get("TBL_CUSTOM_CALER_LEADS", [
                "ID"
            ], [
                "AND" => [
                    "EMAIL" => $email,
                    "ARCHIVADO" => 0
                ]
            ]);

            if ($lead_existente && $lead_existente["ID"]) {
                // Lead existe, retornar su ID sin crear uno nuevo
                http_response_code(200);
                echo json_encode([
                    "response" => "success",
                    "data" => "Lead existente encontrado",
                    "lead_id" => $lead_existente["ID"]
                ]);
                return;
            }
        }

        // INSERTAR EN BD (solo si no es solo validación y no se encontró lead existente)
        $insertData = [
            'ID_INSTANCIA' => $INSTANCIA,
            'NOMBRE' => $nombre,
            'EMAIL' => $email,
            'TELEFONO' => $telefono,
            'EMPRESA' => $empresa,
            'ES_LEAD' => $es_lead,
            // 'USUARIO_CREACION' => $USUARIO   se pondrá NULL por defecto
        ];

        $result = $database->insert('TBL_CUSTOM_CALER_LEADS', $insertData);

        if (!$result) {
            $error = $database->error();
            throw new Exception("Error BD: " . $error[2]);
        }

        $lead_id = $database->id();

        if (!$lead_id) {
            $lead_id = $database->query("SELECT LAST_INSERT_ID() as id")->fetch()['id'];
        }

        http_response_code(201);
        echo json_encode([
            "response" => "success",
            "data" => "Lead registrado exitosamente",
            "lead_id" => $lead_id
        ]);

    } catch (Exception $e) {
        error_log("ERROR Lead: " . $e->getMessage());
        http_response_code(500);
        echo json_encode([
            "response" => "error",
            "message" => "Error interno del servidor"
        ]);
    }
}, "public_post_new_lead");

// ===== POST - CREAR INSCRIPCIÓN (SITIO WEB) ====================
$router->map('POST', "$entidad/inscripciones", function () {
    header('Content-Type: application/json');
    global $database, $INSTANCIA, $USUARIO;

    try {
        $data = json_decode(file_get_contents("php://input"), true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception("Error decoding JSON: " . json_last_error_msg());
        }

        $id_lead = !empty($data["ID_LEAD"]) ? intval($data["ID_LEAD"]) : null;
        $id_fecha = !empty($data["ID_FECHA"]) ? intval($data["ID_FECHA"]) : null;
        $id_participante = !empty($data["ID_PARTICIPANTE"]) ? intval($data["ID_PARTICIPANTE"]) : null;

        if (empty($id_lead) || empty($id_fecha)) {
            http_response_code(400);
            echo json_encode([
                "response" => "error",
                "message" => "Faltan parámetros obligatorios: ID_LEAD, ID_FECHA",
                "debug" => [
                    "id_lead_recibido" => $data["ID_LEAD"] ?? "no recibido",
                    "id_fecha_recibido" => $data["ID_FECHA"] ?? "no recibido",
                    "id_lead_procesado" => $id_lead,
                    "id_fecha_procesado" => $id_fecha
                ]
            ]);
            return;
        }

        // Verificar si el lead existe
        $lead_existe = $database->has("TBL_CUSTOM_CALER_LEADS", ["ID" => $id_lead]);
        if (!$lead_existe) {
            http_response_code(400);
            echo json_encode([
                "response" => "error",
                "message" => "El lead especificado no existe"
            ]);
            return;
        }

        // VERIFICAR Y DEFINIR VARIABLES GLOBALES
        if (!isset($INSTANCIA) || empty($INSTANCIA)) {
            $INSTANCIA = 1; // Valor por defecto si no está definido
        }

        $inscripcion_id = null;

        // DIFERENTE FLUJO SEGÚN SI VIENE PARTICIPANTE O NO
        if (!empty($id_participante)) {
            // MODO: AGREGAR PARTICIPANTE A UNA INSCRIPCIÓN EXISTENTE

            // Verificar que el participante exista
            $participante_existe = $database->has("TBL_CUSTOM_CALER_LEADS", ["ID" => $id_participante]);
            if (!$participante_existe) {
                http_response_code(400);
        echo json_encode([
            "response" => "error",
                    "message" => "El participante especificado no existe"
                ]);
                return;
            }

            // Obtener la inscripción existente del lead principal
            $inscripcion_existente = $database->get("TBL_CUSTOM_CALER_INSCRIPCIONES", ["ID"], [
                "AND" => [
                    "ID_LEAD" => $id_lead,
                    "ID_FECHA" => $id_fecha,
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ARCHIVADO" => 0
                ]
            ]);

            if (!$inscripcion_existente) {
                http_response_code(400);
            echo json_encode([
                "response" => "error",
                    "message" => "La inscripción principal no existe. Por favor, crea la inscripción principal primero."
            ]);
            return;
        }

            $inscripcion_id = $inscripcion_existente["ID"];

            // Verificar que el participante no esté ya agregado
            $ya_agregado = $database->has("TBL_CUSTOM_CALER_INSCRIPCION_PARTICIPANTES", [
                "AND" => [
                    "ID_INSCRIPCION" => $inscripcion_id,
                    "ID_PARTICIPANTE" => $id_participante,
                    "ARCHIVADO" => 0
                ]
            ]);

            if ($ya_agregado) {
                http_response_code(400);
            echo json_encode([
                "response" => "error",
                    "message" => "Este participante ya fue agregado a la inscripción"
            ]);
            return;
        }

            // Agregar el participante
            $database->insert("TBL_CUSTOM_CALER_INSCRIPCION_PARTICIPANTES", [
                "ID_INSCRIPCION" => $inscripcion_id,
                "ID_PARTICIPANTE" => $id_participante,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]);

            $error_info = $database->error();
            if ($error_info[0] !== '00000') {
                throw new Exception("Error al agregar participante: " . $error_info[2]);
            }

        } else {
            // MODO: CREAR INSCRIPCIÓN DEL LEAD PRINCIPAL (sin participante)

            // Verificar si ya existe inscripción para este lead principal en este curso
            $ya_inscrito = $database->has("TBL_CUSTOM_CALER_INSCRIPCIONES", [
                "AND" => [
                    "ID_LEAD" => $id_lead,
                    "ID_FECHA" => $id_fecha,
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ARCHIVADO" => 0
                ]
            ]);

            if ($ya_inscrito) {
                http_response_code(400);
        echo json_encode([
            "response" => "error",
                    "message" => "Este lead ya está inscrito en este curso"
                ]);
        return;
    }

            // Preparar datos para inserción del lead principal
            $insertData = [
                "ID_LEAD" => $id_lead,
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_FECHA" => $id_fecha,
                "COTIZACION" => "En proceso",
                "ARCHIVADO" => 0
            ];

            // Insertar la inscripción del lead principal
            $database->insert("TBL_CUSTOM_CALER_INSCRIPCIONES", $insertData);

            $error_info = $database->error();
            if ($error_info[0] !== '00000') {
                throw new Exception("Error de base de datos: " . $error_info[2]);
            }

            $inscripcion_id = $database->id();

            // Obtener el parámetro PARTICIPARA (indica si el lead principal participa o no)
            // Si es 1 o true: agregar lead como participante
            // Si es 0 o false: NO agregar (solo para seguimiento)
            $participara = 1; // Por defecto 1 (participa)
            if (isset($data['PARTICIPARA'])) {
                $participara = intval($data['PARTICIPARA']);
            } elseif (isset($_POST['PARTICIPARA'])) {
                $participara = intval($_POST['PARTICIPARA']);
            }

            error_log("ℹ️ PARTICIPARA recibido: " . $participara . " (tipo: " . gettype($participara) . ")");
            $participara = intval($participara);  // Convertir a int

            if ($participara === 1) {
                // El lead PARTICIPA: agregarlo a PARTICIPANTES
                $ya_es_participante = $database->has("TBL_CUSTOM_CALER_INSCRIPCION_PARTICIPANTES", [
                    "AND" => [
                        "ID_INSCRIPCION" => $inscripcion_id,
                        "ID_PARTICIPANTE" => $id_lead,
                        "ARCHIVADO" => 0
                    ]
                ]);

                if (!$ya_es_participante) {
                    $database->insert("TBL_CUSTOM_CALER_INSCRIPCION_PARTICIPANTES", [
                        "ID_INSCRIPCION" => $inscripcion_id,
                        "ID_PARTICIPANTE" => $id_lead,
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ARCHIVADO" => 0
                    ]);

                    $error_info = $database->error();
                    if ($error_info[0] !== '00000') {
                        throw new Exception("Error al agregar lead como participante: " . $error_info[2]);
                    }
                }
            } else {
                // El lead NO PARTICIPA: solo se crea la inscripción para seguimiento
                // No se agrega a PARTICIPANTES
                error_log("ℹ️ Inscripción creada sin que el lead participe (solo para seguimiento)");
            }
        }

        http_response_code(201);
        echo json_encode([
            "response" => "success",
            "data" => "Inscripción creada exitosamente!",
            "inscripcion_id" => $inscripcion_id
        ]);

    } catch (Exception $e) {
        error_log("ERROR Inscripción: " . $e->getMessage());
        http_response_code(500);
        echo json_encode([
            "response" => "error",
            "message" => $e->getMessage()
        ]);
    }
}, "public_create_inscription");

// ===== GET - VERIFICAR SI EXISTE INSCRIPCIÓN DE UN LEAD =======================
$router->map('GET', "$entidad/inscripciones/verificar/[i:id_lead]/[i:id_fecha]", function ($id_lead, $id_fecha) {
    header('Content-Type: application/json');
    global $database, $INSTANCIA;

    try {
        if (!isset($INSTANCIA) || empty($INSTANCIA)) {
            $INSTANCIA = 1;
        }

        $inscripcion = $database->get(
            "TBL_CUSTOM_CALER_INSCRIPCIONES",
            ["ID"],
            [
                "AND" => [
                    "ID_LEAD" => $id_lead,
                    "ID_FECHA" => $id_fecha,
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ARCHIVADO" => 0
                ]
            ]
        );

        if ($inscripcion) {
            http_response_code(200);
            echo json_encode([
                "response" => "success",
                "existe_inscripcion" => true,
                "inscripcion_id" => $inscripcion['ID']
            ]);
        } else {
            http_response_code(200);
            echo json_encode([
                "response" => "success",
                "existe_inscripcion" => false,
                "inscripcion_id" => null
            ]);
        }
    } catch (Exception $e) {
        error_log("ERROR Verificar Inscripción: " . $e->getMessage());
        http_response_code(500);
        echo json_encode([
            "response" => "error",
            "message" => $e->getMessage()
        ]);
    }
}, "public_verificar_inscripcion");

?>