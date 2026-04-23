<?php
use Medoo\Medoo;

// ===== RUTA DE SERVICIOS ====================================================
$entidad = "private/caler";

// ===== CÓDIGOS DE ERROR =====================================================
//
// --- ERRORES DE NEGOCIO (NDC - Negocio del Cliente) -----
// NDC-000001: Parámetro faltante
// NDC-000002: Datos no encontrados
// NDC-000003: Ya existe un registro con esa información

// --- ERRORES DE BACKEND / BASE DE DATOS (BDC) -----------
// BDC-000001: Error interno del servidor
// BDC-000002: Error al ejecutar la consulta SQL

// --- ERRORES DE VALIDACIÓN (VAL) ------------------------
// VAL-000001: Longitud de campo excedida o inválida
// VAL-000002: Campo obligatorio vacío
// VAL-000003: Tipo de dato inválido

// Función para manejo de errores
function error_handler($codigo, $mensaje, $tipo, $http_code = 400)
{
    http_response_code($http_code);

    $response = [
        "response" => "error",
        "title" => "Error al procesar la solicitud.",
        "message" => "Ocurrió un error durante la operación.<br>
                        <b>TIPO: </b>$tipo<br>
                        <b>CÓDIGO: </b>$codigo<br>
                        <b>MENSAJE: </b>$mensaje"
    ];

    print_r(json_encode($response));
}

// Endpoints para operaciones CRUD de leads ===================================
// ===== GET - OBTENER TODOS LOS LEADS ========================================
$router->map('GET', "$entidad/leads", function () {
    header('Content-Type: application/json');
    global $database, $INSTANCIA;

    $pagina = isset($_GET['pagina']) ? intval($_GET['pagina']) : 1;
    $limite = isset($_GET['limite']) ? intval($_GET['limite']) : 30;
    $offset = ($pagina - 1) * $limite;

    $search = isset($_GET['search']) ? trim($_GET['search']) : '';
    $fecha = isset($_GET['fecha']) ? $_GET['fecha'] : null;

    $condiciones = [
        "AND" => [
            "TBL_CUSTOM_CALER_LEADS.ID_INSTANCIA" => $INSTANCIA,
            "TBL_CUSTOM_CALER_LEADS.ES_LEAD" => 1,
            "TBL_CUSTOM_CALER_LEADS.ARCHIVADO" => 0
        ],
        "GROUP" => "TBL_CUSTOM_CALER_LEADS.ID",
        "LIMIT" => [$offset, $limite]
    ];

    if ($search !== '') {
        $condiciones["AND"]["OR"] = [
            "TBL_CUSTOM_CALER_LEADS.NOMBRE[~]" => $search,
            "TBL_CUSTOM_CALER_LEADS.EMAIL[~]" => $search,
            "TBL_CUSTOM_CALER_LEADS.TELEFONO[~]" => $search,
            "TBL_CUSTOM_CALER_LEADS.EMPRESA[~]" => $search
        ];
    }

    if ($fecha) {
        $condiciones["AND"]["TBL_CUSTOM_CALER_LEADS.FECHA_ULTIMO_CONTACTO[<=]"] = $fecha;
        $condiciones["AND"]["TBL_CUSTOM_CALER_LEADS.FECHA_PROXIMO_CONTACTO[>=]"] = $fecha;
    }

    $leads = $database->select(
        "TBL_CUSTOM_CALER_LEADS",
        [
            "[>]TBL_CUSTOM_CALER_LEAD_CURSOS" => ["ID" => "ID_LEAD"]
        ],
        [
            "TBL_CUSTOM_CALER_LEADS.ID",
            "TBL_CUSTOM_CALER_LEADS.NOMBRE",
            "TBL_CUSTOM_CALER_LEADS.EMAIL",
            "TBL_CUSTOM_CALER_LEADS.EXTENSION",
            "TBL_CUSTOM_CALER_LEADS.TELEFONO",
            "TBL_CUSTOM_CALER_LEADS.EMPRESA",
            "TBL_CUSTOM_CALER_LEADS.NOTAS",
            "TBL_CUSTOM_CALER_LEADS.FECHA_ULTIMO_CONTACTO",
            "TBL_CUSTOM_CALER_LEADS.FECHA_PROXIMO_CONTACTO",
            "TOTAL_CURSOS" => Medoo::raw("COUNT(TBL_CUSTOM_CALER_LEAD_CURSOS.ID_CURSO)")
        ],
        $condiciones
    );

    $condicionesCount = $condiciones;
    unset($condicionesCount["LIMIT"], $condicionesCount["GROUP"]);

    $total_registros = $database->count(
        "TBL_CUSTOM_CALER_LEADS",
        $condicionesCount
    );

    $response = [
        "response" => "success",
        "data" => $leads,
        "total_registros" => $total_registros,
        "total_paginas" => ceil($total_registros / $limite),
        "pagina_actual" => $pagina,
        "limite" => $limite
    ];

    echo json_encode($response);
}, $entidad . "get_all_leads");

// ===== POST - REGISTRAR NUEVO LEAD ==========================================
$router->map('POST', "$entidad/leads", function () {
    header('Content-Type: application/json');
    global $database, $INSTANCIA, $USUARIO;

    $data = json_decode(file_get_contents("php://input"), true);
    $nombre = $data["NOMBRE"];
    $email = $data["EMAIL"];
    $telefono = $data["TELEFONO"];
    $empresa = $data["EMPRESA"] ?? ''; // Permitir vacío
    $fecha_contacto = $data["FECHA_ULTIMO_CONTACTO"];
    $fecha_proximo = $data["FECHA_PROXIMO_CONTACTO"];
    $es_lead = $data["ES_LEAD"] ?? 1; // Valor por defecto 0 si no se proporciona
    $extension = $data["EXTENSION"] ?? null;
    $notas = $data["NOTAS"] ?? null;

    //validar campo de telefono
    if (!preg_match('/^[0-9]{10}$/', $telefono)) {
        error_handler(
            "VAL-000003",
            "El teléfono debe contener exactamente 10 dígitos numéricos",
            "Formato inválido",
            400
        );
        return;
    }

    if (!empty($extension) && !preg_match('/^[0-9]{1,4}$/', $extension)) {
        error_handler(
            "VAL-000004",
            "La extension debe contener solo números y máximo 4 dígitos",
            "Formato inválido",
            400
        );
        return;
    }

    // Solo validar campos obligatorios
    if (empty($nombre) || empty($email) || empty($telefono)) {
        error_handler("NDC-000001", "Faltan parámetros obligatorios: NOMBRE, EMAIL y TELEFONO", "Parámetros faltantes", 400);
        return;
    }

    // Validar que el email no esté duplicado
    $email_existe = $database->has("TBL_CUSTOM_CALER_LEADS", [
        "AND" => [
            "EMAIL" => $email,
            "ARCHIVADO" => 0
        ]
    ]);

    if ($email_existe) {
        http_response_code(409);
        echo json_encode([
            "response" => "error",
            "message" => "El email '{$email}' ya está registrado en el sistema"
        ]);
        return;
    }

    $database->insert(
        "TBL_CUSTOM_CALER_LEADS",
        [
            "ID_INSTANCIA" => $INSTANCIA,
            "NOMBRE" => $nombre,
            "EMAIL" => $email,
            "EXTENSION" => $extension,
            "TELEFONO" => $telefono,
            "EMPRESA" => $empresa,
            "NOTAS" => $notas,
            "FECHA_ULTIMO_CONTACTO" => $fecha_contacto,
            "FECHA_PROXIMO_CONTACTO" => $fecha_proximo,
            "USUARIO_CREACION" => $USUARIO,
            "ES_LEAD" => $es_lead,
        ]
    );

    $error_info = $database->error();
    if ($error_info[2]) {
        error_handler("BDC-000002", $error_info[2], "CONSULTA SQL", 500);
        return;
    }

    $lead_id = $database->id();

    http_response_code(201);
    $response = [
        "response" => "success",
        "data" => "Lead registrado exitosamente!",
        "lead_id" => $lead_id
    ];

    echo json_encode($response);
}, $entidad . "post_new_lead");

// ===== PUT - ACTUALIZAR INFO DE LEAD ========================================
// Modificar el endpoint PUT para que solo actualice los campos que se envían
$router->map('PUT', "$entidad/leads/[i:id_lead]", function ($id_lead) {
    header('Content-Type: application/json');
    global $database, $INSTANCIA, $USUARIO;

    $data = json_decode(file_get_contents("php://input"), true);

    // Validar que el lead existe
    $lead_existente = $database->get("TBL_CUSTOM_CALER_LEADS", "*", [
        "AND" => [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID" => $id_lead,
            "ARCHIVADO" => 0
        ]
    ]);

    if (!$lead_existente) {
        http_response_code(404);
        echo json_encode(["response" => "error", "message" => "Lead no encontrado"]);
        return;
    }

    // Preparar datos para actualizar
    $datos_actualizacion = [
        "USUARIO_ACTUALIZACION" => $USUARIO
    ];

    // Solo actualizar los campos que se envían
    if (isset($data["NOMBRE"])) {
        $datos_actualizacion["NOMBRE"] = trim($data["NOMBRE"]);
    }

    if (isset($data["EMAIL"])) {
        $datos_actualizacion["EMAIL"] = trim($data["EMAIL"]);
    }

    if (isset($data["TELEFONO"])) {
        $telefono = trim($data["TELEFONO"]);
        if (!preg_match('/^[0-9]{10}$/', $telefono)) {
            http_response_code(400);
            echo json_encode([
                "response" => "error",
                "message" => "El teléfono debe contener exactamente 10 dígitos numéricos"
            ]);
            return;
        }
        $datos_actualizacion["TELEFONO"] = $telefono;
    }

    if (isset($data["EMPRESA"])) {
        $datos_actualizacion["EMPRESA"] = trim($data["EMPRESA"]);
    }

    if (isset($data["FECHA_ULTIMO_CONTACTO"])) {
        $datos_actualizacion["FECHA_ULTIMO_CONTACTO"] = $data["FECHA_ULTIMO_CONTACTO"];
    }

    if (isset($data["FECHA_PROXIMO_CONTACTO"])) {
        $datos_actualizacion["FECHA_PROXIMO_CONTACTO"] = $data["FECHA_PROXIMO_CONTACTO"];
    }

    if (isset($data["EXTENSION"])) {
        $extension = trim($data["EXTENSION"]);
        if (!empty($extension) && !preg_match('/^[0-9]{1,4}$/', $extension)) {
            http_response_code(400);
            echo json_encode([
                "response" => "error",
                "message" => "La extension debe contener solo números y máximo 4 dígitos"
            ]);
            return;
        }
        $datos_actualizacion["EXTENSION"] = $extension;
    }

    if (isset($data["NOTAS"])) {
        $datos_actualizacion["NOTAS"] = trim($data["NOTAS"]);
    }

    // Actualizar ES_LEAD si se envía
    if (isset($data["ES_LEAD"])) {
        $datos_actualizacion["ES_LEAD"] = intval($data["ES_LEAD"]);
    }

    // Solo actualizar si hay datos (además de USUARIO_ACTUALIZACION)
    if (count($datos_actualizacion) > 1) {
        $database->update(
            "TBL_CUSTOM_CALER_LEADS",
            $datos_actualizacion,
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID" => $id_lead
            ]
        );

        $error_info = $database->error();
        if ($error_info[2]) {
            error_log("Error BD al actualizar lead $id_lead: " . $error_info[2]);
            http_response_code(500);
            echo json_encode(["response" => "error", "message" => "Error al actualizar en la base de datos"]);
            return;
        }
    }

    http_response_code(200);
    echo json_encode([
        "response" => "success",
        "message" => "Lead actualizado exitosamente!"
    ]);
}, $entidad . "update_lead");

// ===== PATCH - ELIMINAR LÓGICAMENTE UN LEAD =================================
$router->map('PATCH', "$entidad/leads/[i:id_lead]", function ($id_lead) {
    header('Content-Type: application/json');
    global $database, $INSTANCIA, $USUARIO;

    $lead_exists = $database->has("TBL_CUSTOM_CALER_LEADS", [
        "AND" => [
            "ID" => $id_lead,
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0
        ]
    ]);

    if (!$lead_exists) {
        error_handler("NDC-000002", "El lead no existe o ya está archivado", "Datos no encontrados", 404);
        return;
    }

    $database->update(
        "TBL_CUSTOM_CALER_LEADS",
        [
            "ARCHIVADO" => 1,
            "USUARIO_ACTUALIZACION" => $USUARIO
        ],
        [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID" => $id_lead
        ]
    );

    $error_info = $database->error();
    if ($error_info[2]) {
        error_handler("BDC-000002", $error_info[2], "CONSULTA SQL", 500);
        return;
    }

    http_response_code(200);
    $response = [
        "response" => "success",
        "data" => "Lead archivado exitosamente!"
    ];

    echo json_encode($response);
}, $entidad . "archive_lead");

// Endpoints para operaciones CRUD de cursos ====================================================================================
// ===== GET - OBTENER CURSOS ======================
$router->map('GET', "$entidad/cursos", function () {
    header('Content-Type: application/json');
    global $database, $INSTANCIA;

    $pagina = max(1, (int) ($_REQUEST['pagina'] ?? 1));
    $limite = max(1, (int) ($_REQUEST['limite'] ?? 10));
    $offset = ($pagina - 1) * $limite;

    $busqueda = trim($_REQUEST['busqueda'] ?? '');
    $modalidad = trim($_REQUEST['modalidad'] ?? '');
    $mes = trim($_REQUEST['mes'] ?? '');

    $whereCursos = "c.ID_INSTANCIA = :instancia AND c.ARCHIVADO = 0";
    $params = ["instancia" => $INSTANCIA];

    if ($busqueda !== '') {
        $whereCursos .= " AND (
            c.NOMBRE LIKE :busqueda
            OR c.DESCRIPCION LIKE :busqueda
            OR c.ID LIKE :busqueda)";
        $params['busqueda'] = "%$busqueda%";
    }

    $whereFechas = "f.ARCHIVADO = 0";

    if ($modalidad !== '') {
        $whereFechas .= " AND m.NOMBRE = :modalidad";
        $params['modalidad'] = $modalidad;
    }

    if ($mes !== '') {
        $whereFechas .= " AND MONTH(f.FECHA_INICIO) = :mes";
        $params['mes'] = (int) $mes;
    }

    $total = $database->query("
        SELECT COUNT(DISTINCT c.ID) total
        FROM TBL_CUSTOM_CALER_CURSOS c
        LEFT JOIN TBL_CUSTOM_CALER_FECHAS f ON f.ID_CURSO = c.ID
        LEFT JOIN TBL_CUSTOM_CALER_HORARIOS h ON h.ID = f.ID_HORARIOS
        LEFT JOIN TBL_CUSTOM_CALER_MODALIDADES m ON m.ID = h.ID_MODALIDAD
        WHERE $whereCursos
        AND ($whereFechas)", $params)->fetch()['total'];

    $total_paginas = ceil($total / $limite);

    $cursoIDs = $database->query("
        SELECT DISTINCT c.ID
        FROM TBL_CUSTOM_CALER_CURSOS c
        LEFT JOIN TBL_CUSTOM_CALER_FECHAS f ON f.ID_CURSO = c.ID
        LEFT JOIN TBL_CUSTOM_CALER_HORARIOS h ON h.ID = f.ID_HORARIOS
        LEFT JOIN TBL_CUSTOM_CALER_MODALIDADES m ON m.ID = h.ID_MODALIDAD
        WHERE $whereCursos
        AND ($whereFechas)
        ORDER BY c.ID
        LIMIT $limite OFFSET $offset", $params)->fetchAll(PDO::FETCH_COLUMN);

    if (empty($cursoIDs)) {
        echo json_encode([
            "response" => "success",
            "data" => [],
            "total_registros" => (int) $total,
            "total_paginas" => $total_paginas,
            "pagina_actual" => $pagina,
            "limite" => $limite
        ]);
        return;
    }

    $ids = implode(',', array_map('intval', $cursoIDs));

    $rows = $database->query("
        SELECT
            c.ID,
            c.NOMBRE,
            c.DESCRIPCION,
            c.COSTO,
            c.DURACION_HORAS,
            f.ID AS ID_FECHA,
            f.FECHA_INICIO,
            f.FECHA_FIN,
            h.NOMBRE AS HORARIO,
            m.NOMBRE AS MODALIDAD
        FROM TBL_CUSTOM_CALER_CURSOS c
        LEFT JOIN TBL_CUSTOM_CALER_FECHAS f ON f.ID_CURSO = c.ID
        LEFT JOIN TBL_CUSTOM_CALER_HORARIOS h ON h.ID = f.ID_HORARIOS
        LEFT JOIN TBL_CUSTOM_CALER_MODALIDADES m ON m.ID = h.ID_MODALIDAD
        WHERE c.ID IN ($ids)
        AND $whereCursos
        AND ($whereFechas)
        ORDER BY c.ID, f.FECHA_INICIO", $params)->fetchAll();

    $cursos = [];

    foreach ($rows as $r) {
        $id = $r['ID'];

        if (!isset($cursos[$id])) {
            $cursos[$id] = [
                'ID' => $id,
                'NOMBRE' => $r['NOMBRE'],
                'DESCRIPCION' => $r['DESCRIPCION'],
                'COSTO' => $r['COSTO'],
                'DURACION_HORAS' => $r['DURACION_HORAS'],
                'MODALIDADES' => [],
                'FECHAS_DISPONIBLES' => [],
                'PERIODO' => []
            ];
        }

        if (!empty($r['MODALIDAD'])) {
            $cursos[$id]['MODALIDADES'][$r['MODALIDAD']] = true;
        }

        if (!empty($r['FECHA_INICIO'])) {
            $cursos[$id]['FECHAS_DISPONIBLES'][] = [
                'ID_FECHA' => $r['ID_FECHA'],
                'FECHA_INICIO' => $r['FECHA_INICIO'],
                'FECHA_FIN' => $r['FECHA_FIN'],
                'MODALIDAD' => $r['MODALIDAD'],
                'HORARIO' => $r['HORARIO']
            ];

            $cursos[$id]['PERIODO'][] =
                "{$r['FECHA_INICIO']} - {$r['FECHA_FIN']} ({$r['MODALIDAD']})";
        }
    }

    foreach ($cursos as &$c) {
        $c['MODALIDADES'] = implode(', ', array_keys($c['MODALIDADES']));
        $c['PERIODO'] = implode("\n", array_unique($c['PERIODO']));
    }

    echo json_encode([
        "response" => "success",
        "data" => array_values($cursos),
        "total_registros" => (int) $total,
        "total_paginas" => $total_paginas,
        "pagina_actual" => $pagina,
        "limite" => $limite
    ]);
}, $entidad . "get_all_cursos");

// ===== POST - REGISTRAR NUEVO CURSO =========================================
$router->map('POST', "$entidad/cursos", function () {
    header('Content-Type: application/json');
    global $database, $USUARIO, $INSTANCIA;

    $data = json_decode(file_get_contents("php://input"), true);
    $nombre = $data["NOMBRE"] ?? null;
    $descripcion = $data["DESCRIPCION"] ?? null;
    $costo = $data["COSTO"] ?? null;
    $duracion = $data["DURACION_HORAS"] ?? null;

    if (empty($nombre) || empty($descripcion) || $costo === null || $duracion === null) {
        error_handler("NDC-000001", "Faltan parámetros dentro de la solicitud", "Parámetros faltantes", 400);
        return;
    }

    $database->insert("TBL_CUSTOM_CALER_CURSOS", [
        "ID_INSTANCIA" => $INSTANCIA,
        "NOMBRE" => $nombre,
        "DESCRIPCION" => $descripcion,
        "COSTO" => $costo,
        "DURACION_HORAS" => $duracion,
        "ARCHIVADO" => 0,
        "USUARIO_CREACION" => $USUARIO,
        "USUARIO_ACTUALIZACION" => $USUARIO
    ]);

    $error_info = $database->error();
    if ($error_info[2]) {
        error_handler("BDC-000002", $error_info[2], "CONSULTA SQL", 500);
        return;
    }

    $curso_id = $database->id();

    http_response_code(201);
    $response = [
        "response" => "success",
        "data" => "Curso registrado exitosamente!",
        "curso_id" => $curso_id
    ];

    echo json_encode($response);
}, $entidad . "post_new_curso");

// ===== POST - AGREGAR FECHA A UN CURSO =============================================
$router->map('POST', "$entidad/fechas", function () {
    header('Content-Type: application/json');
    global $database, $INSTANCIA, $USUARIO;

    $data = json_decode(file_get_contents("php://input"), true);
    $id_curso = $data["ID_CURSO"] ?? null;
    $id_horarios = $data["ID_HORARIOS"] ?? null;
    $fecha_inicio = $data["FECHA_INICIO"] ?? null;
    $fecha_fin = $data["FECHA_FIN"] ?? null;

    // Obtener modalidad del horario si existe
    $id_modalidad = null;
    if ($id_horarios) {
        $id_modalidad = $database->get("TBL_CUSTOM_CALER_HORARIOS", "ID_MODALIDAD", ["ID" => $id_horarios]);
    }

    // Si la modalidad es 'Corto', solo FECHA_INICIO es obligatoria y FECHA_FIN = FECHA_INICIO
    $esCorto = false;
    if ($id_modalidad) {
        $nombre_modalidad = $database->get("TBL_CUSTOM_CALER_MODALIDADES", "NOMBRE", ["ID" => $id_modalidad]);
        if ($nombre_modalidad && stripos($nombre_modalidad, 'corto') !== false) {
            $esCorto = true;
        }
    }

    if (empty($id_curso) || empty($fecha_inicio) || (!$esCorto && (empty($id_horarios) || empty($fecha_fin)))) {
        error_handler("NDC-000001", "Faltan parámetros para registrar la fecha", "Parámetros faltantes", 400);
        return;
    }

    if ($esCorto) {
        $fecha_fin = $fecha_inicio;
    }

    $insertData = [
        "ID_CURSO" => $id_curso,
        "FECHA_INICIO" => $fecha_inicio,
        "FECHA_FIN" => $fecha_fin,
        "ID_INSTANCIA" => $INSTANCIA,
        "USUARIO_CREACION" => $USUARIO,
        "USUARIO_ACTUALIZACION" => $USUARIO
    ];
    if ($id_horarios) {
        $insertData["ID_HORARIOS"] = $id_horarios;
    }

    $database->insert("TBL_CUSTOM_CALER_FECHAS", $insertData);

    $error_info = $database->error();
    if ($error_info[2]) {
        error_handler("BDC-000002", $error_info[2], "CONSULTA SQL", 500);
        return;
    }

    http_response_code(201);
    echo json_encode([
        "response" => "success",
        "data" => "Fecha registrada exitosamente!"
    ]);
}, $entidad . "post_fecha_curso");

// ===== GET - OBTENER MODALIDADES Y HORARIOS POR INSTANCIA =============================
$router->map('GET', "$entidad/modalidades-horarios", function () {
    header('Content-Type: application/json');
    global $database, $INSTANCIA;

    // Obtener modalidades activas para la instancia

    $modalidades = $database->select(
        "TBL_CUSTOM_CALER_MODALIDADES",
        ["ID", "NOMBRE", "DESCRIPCION"],
        ["ID_INSTANCIA" => $INSTANCIA]
    );

    // Obtener horarios activos para la instancia, junto con su modalidad y descripcion
    $horarios = $database->select(
        "TBL_CUSTOM_CALER_HORARIOS",
        ["ID", "NOMBRE", "DESCRIPCION", "ID_MODALIDAD", "HORARIO"],
        ["ID_INSTANCIA" => $INSTANCIA]
    );

    $error_info = $database->error();
    if ($error_info[2]) {
        error_handler("BDC-000002", $error_info[2], "CONSULTA SQL", 500);
        return;
    }

    echo json_encode([
        "response" => "success",
        "data" => [
            "modalidades" => $modalidades,
            "horarios" => $horarios
        ]
    ]);
}, $entidad . "get_modalidades_horarios");

// ===== DELETE - ARCHIVAR FECHA DE CURSO (BORRADO LÓGICO) =============================
$router->map('DELETE', "$entidad/fechas/[i:id_fecha]", function ($id_fecha) {
    header('Content-Type: application/json');
    global $database, $INSTANCIA, $USUARIO;

    // Verificar que la fecha existe y pertenece a la instancia
    $fecha = $database->get("TBL_CUSTOM_CALER_FECHAS", "*", [
        "ID" => $id_fecha,
        "ID_INSTANCIA" => $INSTANCIA,
        "ARCHIVADO" => 0
    ]);
    if (!$fecha) {
        error_handler("NDC-000002", "La fecha no existe o ya está archivada", "Datos no encontrados", 404);
        return;
    }

    // Si hay tablas relacionadas, archivarlas aquí también (ejemplo: asistencia, inscripciones, etc)
    // $database->update("TBL_ASISTENCIAS", ["ARCHIVADO" => 1, "USUARIO_ACTUALIZACION" => $USUARIO], ["ID_FECHA" => $id_fecha]);
    // $database->update("TBL_INSCRIPCIONES", ["ARCHIVADO" => 1, "USUARIO_ACTUALIZACION" => $USUARIO], ["ID_FECHA" => $id_fecha]);

    // Archivar la fecha (borrado lógico)
    $database->update("TBL_CUSTOM_CALER_FECHAS", [
        "ARCHIVADO" => 1,
        "USUARIO_ACTUALIZACION" => $USUARIO
    ], [
        "ID" => $id_fecha,
        "ID_INSTANCIA" => $INSTANCIA
    ]);

    $error_info = $database->error();
    if ($error_info[2]) {
        error_handler("BDC-000002", $error_info[2], "CONSULTA SQL", 500);
        return;
    }

    http_response_code(200);
    echo json_encode([
        "response" => "success",
        "data" => "Fecha archivada correctamente"
    ]);
}, $entidad . "delete_fecha");

// ===== PUT - ACTUALIZAR INFO DE CURSO =======================================
$router->map('PUT', "$entidad/cursos/[i:id_curso]", function ($id_curso) {
    header('Content-Type: application/json');
    global $database, $USUARIO, $INSTANCIA;

    $data = json_decode(file_get_contents("php://input"), true);
    $nombre = $data["NOMBRE"] ?? null;
    $descripcion = $data["DESCRIPCION"] ?? null;
    $costo = $data["COSTO"] ?? null;
    $duracion = $data["DURACION_HORAS"] ?? null;
    // Eliminar modalidad y periodo, solo actualizar los campos válidos
    if (empty($nombre) || empty($descripcion) || $costo === null || $duracion === null) {
        error_handler("VAL-000002", "No se aceptan campos vacíos", "Campo obligatorio vacío", 400);
        return;
    }

    $updateData = [
        "NOMBRE" => $nombre,
        "DESCRIPCION" => $descripcion,
        "COSTO" => $costo,
        "DURACION_HORAS" => $duracion,
        "USUARIO_ACTUALIZACION" => $USUARIO
    ];

    $database->update("TBL_CUSTOM_CALER_CURSOS", $updateData, [
        "ID_INSTANCIA" => $INSTANCIA,
        "ID" => $id_curso
    ]);

    $error_info = $database->error();
    if ($error_info[2]) {
        error_handler("BDC-000002", $error_info[2], "CONSULTA SQL", 500);
        return;
    }

    http_response_code(200);
    $response = [
        "response" => "success",
        "data" => "Curso actualizado exitosamente!"
    ];

    echo json_encode($response);
}, $entidad . "update_curso");

// ===== GET - DETALLE DE CURSO CON FECHAS, MODALIDAD Y HORARIO ==========
$router->map('GET', "$entidad/cursos/[i:id_curso]/detalle", function ($id_curso) {
    header('Content-Type: application/json');
    global $database, $INSTANCIA;

    // Traer datos del curso
    $curso = $database->get("TBL_CUSTOM_CALER_CURSOS", [
        "ID",
        "NOMBRE",
        "DESCRIPCION",
        "COSTO",
        "DURACION_HORAS",
        "TEMARIO"
    ], [
        "ID" => $id_curso,
        "ID_INSTANCIA" => $INSTANCIA,
        "ARCHIVADO" => 0
    ]);
    if (!$curso) {
        error_handler("NDC-000002", "El curso no existe", "Datos no encontrados", 404);
        return;
    }

    // Traer fechas asociadas con modalidad y horario
    $fechas = $database->select(
        "TBL_CUSTOM_CALER_FECHAS",
        [
            "[>]TBL_CUSTOM_CALER_HORARIOS" => ["ID_HORARIOS" => "ID"],
            "[>]TBL_CUSTOM_CALER_MODALIDADES" => ["TBL_CUSTOM_CALER_HORARIOS.ID_MODALIDAD" => "ID"]
        ],
        [
            "TBL_CUSTOM_CALER_FECHAS.ID",
            "TBL_CUSTOM_CALER_FECHAS.FECHA_INICIO",
            "TBL_CUSTOM_CALER_FECHAS.FECHA_FIN",
            "TBL_CUSTOM_CALER_HORARIOS.ID(ID_HORARIO)",
            "TBL_CUSTOM_CALER_HORARIOS.NOMBRE(HORARIO_NOMBRE)",
            "TBL_CUSTOM_CALER_HORARIOS.DESCRIPCION(HORARIO_DESCRIPCION)",
            "TBL_CUSTOM_CALER_MODALIDADES.ID(ID_MODALIDAD)",
            "TBL_CUSTOM_CALER_MODALIDADES.NOMBRE(MODALIDAD_NOMBRE)"
        ],
        [
            "TBL_CUSTOM_CALER_FECHAS.ID_CURSO" => $id_curso,
            "TBL_CUSTOM_CALER_FECHAS.ID_INSTANCIA" => $INSTANCIA,
            "TBL_CUSTOM_CALER_FECHAS.ARCHIVADO" => 0
        ]
    );

    echo json_encode([
        "response" => "success",
        "data" => [
            "curso" => $curso,
            "fechas" => $fechas
        ]
    ]);
}, $entidad . "get_curso_detalle");

// ===== PATCH - ELIMINAR LÓGICAMENTE UN CURSO ===============================
$router->map('PATCH', "$entidad/cursos/[i:id_curso]", function ($id_curso) {
    header('Content-Type: application/json');
    global $database, $USUARIO, $INSTANCIA;

    $curso_exists = $database->has("TBL_CUSTOM_CALER_CURSOS", [
        "AND" => [
            "ID" => $id_curso,
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0
        ]
    ]);

    if (!$curso_exists) {
        error_handler("NDC-000002", "El curso no existe o ya está archivado", "Datos no encontrados", 404);
        return;
    }

    $database->update(
        "TBL_CUSTOM_CALER_CURSOS",
        [
            "ARCHIVADO" => 1,
            "USUARIO_ACTUALIZACION" => $USUARIO
        ],
        [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID" => $id_curso
        ]
    );

    $error_info = $database->error();
    if ($error_info[2]) {
        error_handler("BDC-000002", $error_info[2], "CONSULTA SQL", 500);
        return;
    }

    http_response_code(200);
    $response = [
        "response" => "success",
        "data" => "Curso archivado exitosamente!"
    ];

    echo json_encode($response);
}, $entidad . "archive_curso");

// ===== GET - OBTENER TODOS LOS CURSOS INDIVIDUALES (FECHAS) =======================================
$router->map('GET', "$entidad/fechas", function () {
    header('Content-Type: application/json');
    global $database, $INSTANCIA;

    $pagina = max(1, (int) ($_REQUEST['pagina'] ?? 1));
    $limite = max(1, (int) ($_REQUEST['limite'] ?? 10));
    $offset = ($pagina - 1) * $limite;

    $busqueda = trim($_REQUEST['busqueda'] ?? '');
    $modalidad = trim($_REQUEST['modalidad'] ?? '');
    $mes = trim($_REQUEST['mes'] ?? '');
    $estatus = trim($_REQUEST['estatus'] ?? '');

    $where = "
        c.ARCHIVADO = 0
        AND c.ID_INSTANCIA = :instancia
        AND f.ARCHIVADO = 0
    ";

    $params = [
        "instancia" => $INSTANCIA
    ];

    if ($busqueda !== '') {
        $where .= " AND (
            c.NOMBRE LIKE :busqueda
            OR l.NOMBRE LIKE :busqueda
            OR l.EMAIL LIKE :busqueda
        )";
        $params['busqueda'] = "%$busqueda%";
    }

    if ($mes !== '') {
        $where .= " AND MONTH(f.FECHA_INICIO) = :mes";
        $params['mes'] = (int) $mes;
    }

    if ($modalidad !== '') {
        $where .= " AND m.NOMBRE = :modalidad";
        $params['modalidad'] = $modalidad;
    }

    if ($estatus !== '') {
        if ($estatus === 'proximo') {
            $where .= " AND f.FECHA_INICIO > CURDATE()";
        } elseif ($estatus === 'activo') {
            $where .= " AND CURDATE() BETWEEN f.FECHA_INICIO AND f.FECHA_FIN";
        } elseif ($estatus === 'vencido') {
            $where .= " AND f.FECHA_FIN < CURDATE()";
        }
    }

    $total = $database->query("
        SELECT COUNT(DISTINCT f.ID) AS total
        FROM TBL_CUSTOM_CALER_FECHAS f
        LEFT JOIN TBL_CUSTOM_CALER_CURSOS c ON c.ID = f.ID_CURSO
        LEFT JOIN TBL_CUSTOM_CALER_HORARIOS h ON h.ID = f.ID_HORARIOS
        LEFT JOIN TBL_CUSTOM_CALER_MODALIDADES m ON m.ID = h.ID_MODALIDAD
        LEFT JOIN TBL_CUSTOM_CALER_INSCRIPCIONES i 
            ON i.ID_FECHA = f.ID AND i.ARCHIVADO = 0
        LEFT JOIN TBL_CUSTOM_CALER_LEADS l ON l.ID = i.ID_LEAD
        WHERE $where
    ", $params)->fetch()['total'];

    $total_paginas = $total > 0 ? ceil($total / $limite) : 1;

    $ids = $database->query("
        SELECT DISTINCT f.ID
        FROM TBL_CUSTOM_CALER_FECHAS f
        LEFT JOIN TBL_CUSTOM_CALER_CURSOS c ON c.ID = f.ID_CURSO
        LEFT JOIN TBL_CUSTOM_CALER_HORARIOS h ON h.ID = f.ID_HORARIOS
        LEFT JOIN TBL_CUSTOM_CALER_MODALIDADES m ON m.ID = h.ID_MODALIDAD
        LEFT JOIN TBL_CUSTOM_CALER_INSCRIPCIONES i 
            ON i.ID_FECHA = f.ID AND i.ARCHIVADO = 0
        LEFT JOIN TBL_CUSTOM_CALER_LEADS l ON l.ID = i.ID_LEAD
        WHERE $where
        ORDER BY c.ID ASC, f.FECHA_INICIO ASC
        LIMIT $limite OFFSET $offset
    ", $params)->fetchAll(PDO::FETCH_COLUMN);

    if (empty($ids)) {
        echo json_encode([
            "response" => "success",
            "data" => [],
            "total_registros" => (int) $total,
            "total_paginas" => $total_paginas,
            "pagina_actual" => $pagina,
            "limite" => $limite
        ]);
        return;
    }

    $idList = implode(',', array_map('intval', $ids));

    $rows = $database->query("
        SELECT 
            f.ID AS ID_FECHA,
            c.ID AS ID_CURSO,
            c.NOMBRE AS NOMBRE_CURSO,
            c.DESCRIPCION,
            c.COSTO,
            c.DURACION_HORAS,
            h.NOMBRE AS HORARIO,
            h.HORARIO AS HORARIO_DETALLE,
            m.NOMBRE AS MODALIDAD,
            f.FECHA_INICIO,
            f.FECHA_FIN,
            CONCAT(
                UPPER(SUBSTRING(f.MODALIDAD_ASISTENCIA, 1, 1)),
                LOWER(SUBSTRING(f.MODALIDAD_ASISTENCIA, 2))
            ) AS ASISTENCIA,
            COUNT(DISTINCT ip.ID_PARTICIPANTE) AS INSCRITOS
        FROM TBL_CUSTOM_CALER_FECHAS f
        LEFT JOIN TBL_CUSTOM_CALER_CURSOS c ON c.ID = f.ID_CURSO
        LEFT JOIN TBL_CUSTOM_CALER_HORARIOS h ON h.ID = f.ID_HORARIOS
        LEFT JOIN TBL_CUSTOM_CALER_MODALIDADES m ON m.ID = h.ID_MODALIDAD
        LEFT JOIN TBL_CUSTOM_CALER_INSCRIPCIONES i 
            ON i.ID_FECHA = f.ID AND i.ARCHIVADO = 0
        LEFT JOIN TBL_CUSTOM_CALER_INSCRIPCION_PARTICIPANTES ip 
            ON ip.ID_INSCRIPCION = i.ID AND ip.ARCHIVADO = 0
        WHERE f.ID IN ($idList)
        GROUP BY f.ID
        ORDER BY FIELD(f.ID, $idList)
    ")->fetchAll(PDO::FETCH_ASSOC);

    $error_info = $database->error();
    if ($error_info[2]) {
        error_handler("BDC-000002", $error_info[2], "CONSULTA SQL", 500);
        return;
    }

    echo json_encode([
        "response" => "success",
        "data" => $rows ?: [],
        "total_registros" => (int) $total,
        "total_paginas" => $total_paginas,
        "pagina_actual" => $pagina,
        "limite" => $limite
    ]);
}, $entidad . "get_all_fechas");


// ===== POST - CREAR INSCRIPCIÓN ====================
$router->map('POST', "$entidad/inscripciones", function () {
    header('Content-Type: application/json');
    global $database, $INSTANCIA, $USUARIO;

    try {
        $data = json_decode(file_get_contents("php://input"), true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception("Error decoding JSON: " . json_last_error_msg());
        }

        $id_lead = $data["ID_LEAD"] ?? null;
        $id_fecha = $data["ID_FECHA"] ?? null;
        $cotizacion = $data["COTIZACION"] ?? "En proceso"; // Campo opcional
        $participara = $data["PARTICIPARA"] ?? 1;  // Por defecto 1 (participa)

        if (empty($id_lead) || empty($id_fecha)) {
            http_response_code(400);
            echo json_encode([
                "response" => "error",
                "message" => "Faltan parámetros obligatorios: ID_LEAD, ID_FECHA"
            ]);
            return;
        }

        // Verificar si ya existe una inscripción activa para este lead principal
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
                "message" => "El lead ya está inscrito en este curso"
            ]);
            return;
        }

        // Preparar datos para inserción en TBL_CUSTOM_CALER_INSCRIPCIONES
        // Ahora solo se registran leads principales independientemente de si están inscritos
        $inscripcion_data = [
            "ID_LEAD" => $id_lead,
            "ID_INSTANCIA" => $INSTANCIA,
            "ID_FECHA" => $id_fecha,
            "USUARIO_CREACION" => $USUARIO,
            "COTIZACION" => $cotizacion,
            "ARCHIVADO" => 0
        ];

        // Insertar la inscripción
        $database->insert("TBL_CUSTOM_CALER_INSCRIPCIONES", $inscripcion_data);

        $error_info = $database->error();
        if ($error_info[0] !== '00000') {
            throw new Exception("Error de base de datos: " . $error_info[2]);
        }

        $inscripcion_id = $database->id();

        // Obtener el parámetro PARTICIPARA (indica si el lead principal participa o no)
        // Si es 1 o true: agregar lead como participante
        // Si es 0 o false: NO agregar (solo para seguimiento)
        $participara = intval($participara);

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
                    "USUARIO_CREACION" => $USUARIO,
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

// ===== PUT - ACTUALIZAR INFORMACIÓN DE INSCRITO ===========
$router->map('PUT', "$entidad/inscripciones/[i:id_inscripcion]", function ($id_inscripcion) {
    header('Content-Type: application/json');
    global $database, $INSTANCIA;

    $input = json_decode(file_get_contents('php://input'), true);

    // Validar datos requeridos
    if (!isset($input['NOMBRE']) || !isset($input['EMAIL']) || !isset($input['TELEFONO'])) {
        http_response_code(400);
        echo json_encode(["response" => "error", "message" => "Datos incompletos"]);
        return;
    }

    // 1. Buscar el registro en TBL_CUSTOM_CALER_INSCRIPCION_PARTICIPANTES
    $participante_registro = $database->get(
        "TBL_CUSTOM_CALER_INSCRIPCION_PARTICIPANTES",
        ["ID_INSCRIPCION", "ID_PARTICIPANTE"],
        [
            "AND" => [
                "ID" => $id_inscripcion,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]
        ]
    );

    if (!$participante_registro) {
        http_response_code(404);
        echo json_encode(["response" => "error", "message" => "Registro de participante no encontrado"]);
        return;
    }

    $id_participante = $participante_registro['ID_PARTICIPANTE'];
    $id_inscripcion_grupo = $participante_registro['ID_INSCRIPCION'];

    // 2. Obtener el lead actual
    $lead_actual = $database->get("TBL_CUSTOM_CALER_LEADS", "*", [
        "ID" => $id_participante,
        "ARCHIVADO" => 0
    ]);

    if (!$lead_actual) {
        http_response_code(404);
        echo json_encode(["response" => "error", "message" => "Lead no encontrado"]);
        return;
    }

    // 3. Obtener información del lead principal del grupo
    $inscripcion_grupo = $database->get(
        "TBL_CUSTOM_CALER_INSCRIPCIONES",
        ["ID_LEAD"],
        [
            "ID" => $id_inscripcion_grupo,
            "ID_INSTANCIA" => $INSTANCIA
        ]
    );

    // 4. Si el participante NO es el lead principal, usar empresa del lead principal
    $empresa_a_guardar = $lead_actual['EMPRESA'];
    if ($inscripcion_grupo && $inscripcion_grupo['ID_LEAD'] != $id_participante) {
        $lead_principal = $database->get(
            "TBL_CUSTOM_CALER_LEADS",
            ["EMPRESA"],
            [
                "ID" => $inscripcion_grupo['ID_LEAD'],
                "ARCHIVADO" => 0
            ]
        );

        if ($lead_principal && !empty($lead_principal['EMPRESA'])) {
            $empresa_a_guardar = $lead_principal['EMPRESA'];
        }
    }

    // 5. Verificar si el email está cambiando
    if (strtolower($input['EMAIL']) !== strtolower($lead_actual['EMAIL'])) {
        // Verificar si el nuevo email ya existe
        $email_existente = $database->has("TBL_CUSTOM_CALER_LEADS", [
            "EMAIL" => trim($input['EMAIL']),
            "ID[!]" => $id_participante,
            "ARCHIVADO" => 0
        ]);

        if ($email_existente) {
            http_response_code(409);
            echo json_encode([
                "response" => "error",
                "message" => "El email ya está registrado en el sistema"
            ]);
            return;
        }
    }

    // 6. Validar fechas
    if (isset($input['FECHA_ULTIMO_CONTACTO']) && isset($input['FECHA_PROXIMO_CONTACTO'])) {
        $fecha_ultimo = strtotime($input['FECHA_ULTIMO_CONTACTO']);
        $fecha_proximo = strtotime($input['FECHA_PROXIMO_CONTACTO']);

        if ($fecha_proximo < $fecha_ultimo) {
            http_response_code(400);
            echo json_encode([
                "response" => "error",
                "message" => "La fecha de próximo contacto no puede ser anterior a la fecha de último contacto"
            ]);
            return;
        }
    }

    // 7. Actualizar el lead
    $datos_actualizacion = [
        "NOMBRE" => trim($input['NOMBRE']),
        "EMAIL" => trim($input['EMAIL']),
        "TELEFONO" => trim($input['TELEFONO']),
        "EMPRESA" => $empresa_a_guardar,
        "FECHA_ULTIMO_CONTACTO" => $input['FECHA_ULTIMO_CONTACTO'] ?? $lead_actual['FECHA_ULTIMO_CONTACTO'],
        "FECHA_PROXIMO_CONTACTO" => $input['FECHA_PROXIMO_CONTACTO'] ?? $lead_actual['FECHA_PROXIMO_CONTACTO']
    ];

    $actualizado = $database->update("TBL_CUSTOM_CALER_LEADS", $datos_actualizacion, [
        "ID" => $id_participante
    ]);

    if ($actualizado === false) {
        $error_info = $database->error();
        // Manejar error de duplicado de MySQL
        if (isset($error_info[2]) && strpos($error_info[2], 'Duplicate entry') !== false) {
            http_response_code(409);
            echo json_encode([
                "response" => "error",
                "message" => "El email ya está registrado en el sistema"
            ]);
            return;
        }

        http_response_code(500);
        echo json_encode(["response" => "error", "message" => "Error al actualizar en la base de datos"]);
        return;
    }

    http_response_code(200);
    echo json_encode([
        "response" => "success",
        "message" => "Información actualizada correctamente"
    ]);
}, $entidad . "update_inscription_info");

/// ===== POST - AGREGAR PARTICIPANTE A UN GRUPO =================
$router->map('POST', "$entidad/inscripciones/[i:id_inscripcion]/participantes", function ($id_inscripcion) {
    header('Content-Type: application/json');
    global $database, $INSTANCIA, $USUARIO;

    try {
        $data = json_decode(file_get_contents("php://input"), true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception("Error decoding JSON: " . json_last_error_msg());
        }

        $id_participante = $data["ID_PARTICIPANTE"] ?? null;

        if (empty($id_participante)) {
            http_response_code(400);
            echo json_encode([
                "response" => "error",
                "message" => "Faltan parámetros obligatorios: ID_PARTICIPANTE"
            ]);
            return;
        }

        // 1. Verificar que la inscripción existe y obtener información del lead principal
        $inscripcion = $database->get(
            "TBL_CUSTOM_CALER_INSCRIPCIONES",
            ["ID_LEAD", "ID_FECHA", "ARCHIVADO"],
            [
                "AND" => [
                    "ID" => $id_inscripcion,
                    "ID_INSTANCIA" => $INSTANCIA
                ]
            ]
        );

        if (!$inscripcion) {
            http_response_code(404);
            echo json_encode([
                "response" => "error",
                "message" => "La inscripción no existe"
            ]);
            return;
        }

        // Verificar que la inscripción no esté archivada
        if ($inscripcion['ARCHIVADO'] == 1) {
            http_response_code(400);
            echo json_encode([
                "response" => "error",
                "message" => "No se pueden agregar participantes a una inscripción archivada"
            ]);
            return;
        }

        $id_lead_principal = $inscripcion['ID_LEAD'];
        $id_fecha_curso = $inscripcion['ID_FECHA'];

        // 2. Verificar si el participante ya está inscrito en este curso (en cualquier grupo)
        $ya_inscrito_en_curso = $database->has(
            "TBL_CUSTOM_CALER_INSCRIPCION_PARTICIPANTES",
            [
                "[>]TBL_CUSTOM_CALER_INSCRIPCIONES" => ["ID_INSCRIPCION" => "ID"]
            ],
            [
                "AND" => [
                    "TBL_CUSTOM_CALER_INSCRIPCION_PARTICIPANTES.ID_PARTICIPANTE" => $id_participante,
                    "TBL_CUSTOM_CALER_INSCRIPCIONES.ID_FECHA" => $id_fecha_curso,
                    "TBL_CUSTOM_CALER_INSCRIPCION_PARTICIPANTES.ARCHIVADO" => 0,
                    "TBL_CUSTOM_CALER_INSCRIPCIONES.ARCHIVADO" => 0
                ]
            ]
        );

        if ($ya_inscrito_en_curso) {
            http_response_code(400);
            echo json_encode([
                "response" => "error",
                "message" => "Este participante ya está inscrito en este curso"
            ]);
            return;
        }

        // 3. Verificar si ya existe un registro de participante para esta inscripción específica
        $ya_agregado = $database->has("TBL_CUSTOM_CALER_INSCRIPCION_PARTICIPANTES", [
            "AND" => [
                "ID_INSCRIPCION" => $id_inscripcion,
                "ID_PARTICIPANTE" => $id_participante,
                "ARCHIVADO" => 0
            ]
        ]);

        if ($ya_agregado) {
            http_response_code(400);
            echo json_encode([
                "response" => "error",
                "message" => "Este participante ya está agregado a este grupo"
            ]);
            return;
        }

        // 4. Obtener empresa del lead principal para asignarla al participante
        $lead_principal = $database->get(
            "TBL_CUSTOM_CALER_LEADS",
            ["EMPRESA"],
            ["ID" => $id_lead_principal]
        );

        $empresa_lead_principal = $lead_principal['EMPRESA'] ?? '';

        // 5. Si el participante ya existe como lead, actualizar su empresa con la del lead principal
        $participante_existente = $database->get(
            "TBL_CUSTOM_CALER_LEADS",
            ["ID", "EMPRESA"],
            ["ID" => $id_participante]
        );

        if ($participante_existente && !empty($empresa_lead_principal)) {
            // Actualizar la empresa del participante con la del lead principal
            $database->update(
                "TBL_CUSTOM_CALER_LEADS",
                ["EMPRESA" => $empresa_lead_principal],
                ["ID" => $id_participante]
            );
        }

        // 6. Insertar el participante en TBL_CUSTOM_CALER_INSCRIPCION_PARTICIPANTES
        $database->insert("TBL_CUSTOM_CALER_INSCRIPCION_PARTICIPANTES", [
            "ID_INSCRIPCION" => $id_inscripcion,
            "ID_PARTICIPANTE" => $id_participante,
            "ID_INSTANCIA" => $INSTANCIA,
            "USUARIO_CREACION" => $USUARIO,
            "ARCHIVADO" => 0
        ]);

        $error_info = $database->error();
        if ($error_info[0] !== '00000') {
            throw new Exception("Error de base de datos: " . $error_info[2]);
        }

        $participante_id = $database->id();

        http_response_code(201);
        echo json_encode([
            "response" => "success",
            "message" => "Participante agregado al grupo exitosamente!",
            "participante_id" => $participante_id,
            "empresa_asignada" => $empresa_lead_principal
        ]);

    } catch (Exception $e) {
        error_log("ERROR Agregar Participante: " . $e->getMessage());
        http_response_code(500);
        echo json_encode([
            "response" => "error",
            "message" => $e->getMessage()
        ]);
    }
}, $entidad . "agregar_participante_grupo");

// ===== PATCH - ELIMINAR LEAD PRINCIPAL (ARCHIVAR INSCRIPCIÓN SI NO HAY PARTICIPANTES ACTIVOS) =============
$router->map('PATCH', "$entidad/inscripciones/[i:id_inscripcion]/lead-principal", function ($id_inscripcion) {
    header('Content-Type: application/json');
    global $database, $INSTANCIA, $USUARIO;

    try {
        // Validar que USUARIO está definido
        if (!isset($USUARIO) || empty($USUARIO)) {
            $USUARIO = 0;
        }

        // 1. Obtener la inscripción
        $inscripcion = $database->get(
            "TBL_CUSTOM_CALER_INSCRIPCIONES",
            ["ID", "ID_LEAD", "ID_FECHA"],
            [
                "AND" => [
                    "ID" => $id_inscripcion,
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ARCHIVADO" => 0
                ]
            ]
        );

        if (!$inscripcion) {
            http_response_code(404);
            echo json_encode([
                "response" => "error",
                "message" => "Inscripción no encontrada o ya archivada"
            ]);
            return;
        }

        $id_lead_principal = $inscripcion['ID_LEAD'];

        // 2. Verificar si el lead principal está inscrito como participante
        $lead_principal_como_participante = $database->get(
            "TBL_CUSTOM_CALER_INSCRIPCION_PARTICIPANTES",
            ["ID"],
            [
                "AND" => [
                    "ID_INSCRIPCION" => $id_inscripcion,
                    "ID_PARTICIPANTE" => $id_lead_principal,
                    "ARCHIVADO" => 0
                ]
            ]
        );

        // 3. Si está como participante, archivarlo
        if ($lead_principal_como_participante) {
            $database->update(
                "TBL_CUSTOM_CALER_INSCRIPCION_PARTICIPANTES",
                [
                    "ARCHIVADO" => 1,
                    "USUARIO_ACTUALIZACION" => ($USUARIO ?: null)
                ],
                [
                    "ID" => $lead_principal_como_participante['ID']
                ]
            );

            $error_info = $database->error();
            if ($error_info[0] !== '00000') {
                throw new Exception("Error al archivar lead principal como participante: " . $error_info[2]);
            }
        }

        // 4. Contar participantes activos restantes
        $participantes_activos = $database->count(
            "TBL_CUSTOM_CALER_INSCRIPCION_PARTICIPANTES",
            [
                "AND" => [
                    "ID_INSCRIPCION" => $id_inscripcion,
                    "ARCHIVADO" => 0
                ]
            ]
        );

        // 5. Si no hay participantes activos, archivar la inscripción
        if ($participantes_activos == 0) {
            $database->update(
                "TBL_CUSTOM_CALER_INSCRIPCIONES",
                [
                    "ARCHIVADO" => 1,
                    "USUARIO_ACTUALIZACION" => ($USUARIO ?: null)
                ],
                [
                    "ID" => $id_inscripcion
                ]
            );

            $error_info = $database->error();
            if ($error_info[0] !== '00000') {
                throw new Exception("Error al archivar inscripción: " . $error_info[2]);
            }

            $mensaje = "Lead principal eliminado y inscripción archivada (sin participantes activos)";
        } else {
            $mensaje = "Lead principal eliminado (quedan $participantes_activos participantes activos)";
        }

        http_response_code(200);
        echo json_encode([
            "response" => "success",
            "message" => $mensaje,
            "participantes_restantes" => $participantes_activos
        ]);

    } catch (Exception $e) {
        error_log("ERROR Eliminar Lead Principal: " . $e->getMessage());
        http_response_code(500);
        echo json_encode([
            "response" => "error",
            "message" => $e->getMessage()
        ]);
    }
}, $entidad . "eliminar_lead_principal");

// ===== PATCH - ELIMINAR PARTICIPANTE DE UN GRUPO =============================
$router->map('PATCH', "$entidad/participantes/[i:id_participante]", function ($id_participante) {
    header('Content-Type: application/json');
    global $database, $INSTANCIA, $USUARIO;

    try {
        // Validar que USUARIO está definido
        if (!isset($USUARIO) || empty($USUARIO)) {
            $USUARIO = 0;
        }

        // Obtener información del participante a archivar
        $participante = $database->get(
            "TBL_CUSTOM_CALER_INSCRIPCION_PARTICIPANTES",
            ["ID", "ID_INSCRIPCION", "ID_PARTICIPANTE"],
            [
                "AND" => [
                    "ID" => $id_participante,
                    "ARCHIVADO" => 0
                ]
            ]
        );

        if (!$participante) {
            http_response_code(404);
            echo json_encode([
                "response" => "error",
                "message" => "El participante no existe o ya está archivado"
            ]);
            return;
        }

        $id_inscripcion = $participante['ID_INSCRIPCION'];
        $id_participante_lead = $participante['ID_PARTICIPANTE'];

        // Obtener información de la inscripción
        $inscripcion = $database->get(
            "TBL_CUSTOM_CALER_INSCRIPCIONES",
            ["ID_LEAD"],
            ["ID" => $id_inscripcion]
        );

        if (!$inscripcion) {
            http_response_code(404);
            echo json_encode(["response" => "error", "message" => "Inscripción no encontrada"]);
            return;
        }

        $id_lead_principal = $inscripcion['ID_LEAD'];

        // Archivar el participante
        $database->update(
            "TBL_CUSTOM_CALER_INSCRIPCION_PARTICIPANTES",
            [
                "ARCHIVADO" => 1,
                "USUARIO_ACTUALIZACION" => ($USUARIO ?: null)
            ],
            ["ID" => $id_participante]
        );

        $error_info = $database->error();
        if ($error_info[0] !== '00000') {
            throw new Exception("Error de base de datos al archivar participante: " . $error_info[2]);
        }

        // VERIFICAR SI DEBEMOS ARCHIVAR LA INSCRIPCIÓN
        // Solo si no queda ningún participante activo Y el lead principal tampoco está como participante activo

        // 1. Contar participantes activos (excluyendo el lead principal si no participa)
        $participantes_activos = $database->count(
            "TBL_CUSTOM_CALER_INSCRIPCION_PARTICIPANTES",
            [
                "AND" => [
                    "ID_INSCRIPCION" => $id_inscripcion,
                    "ARCHIVADO" => 0
                ]
            ]
        );

        // 2. Verificar si el lead principal es participante activo
        $lead_principal_activo = $database->has(
            "TBL_CUSTOM_CALER_INSCRIPCION_PARTICIPANTES",
            [
                "AND" => [
                    "ID_INSCRIPCION" => $id_inscripcion,
                    "ID_PARTICIPANTE" => $id_lead_principal,
                    "ARCHIVADO" => 0
                ]
            ]
        );

        // 3. Archivar inscripción solo si:
        //    - No hay participantes activos
        //    - El lead principal NO es participante activo
        if ($participantes_activos == 0 && !$lead_principal_activo) {
            $database->update(
                "TBL_CUSTOM_CALER_INSCRIPCIONES",
                [
                    "ARCHIVADO" => 1,
                    "USUARIO_ACTUALIZACION" => ($USUARIO ?: null)
                ],
                ["ID" => $id_inscripcion]
            );

            $error_info = $database->error();
            if ($error_info[0] !== '00000') {
                throw new Exception("Error al archivar inscripción: " . $error_info[2]);
            }
        }

        http_response_code(200);
        echo json_encode([
            "response" => "success",
            "message" => "Participante eliminado del grupo"
        ]);

    } catch (Exception $e) {
        error_log("ERROR Eliminar Participante: " . $e->getMessage());
        http_response_code(500);
        echo json_encode([
            "response" => "error",
            "message" => $e->getMessage()
        ]);
    }
}, $entidad . "eliminar_participante_grupo");

// ===== GET - OBTENER INSCRIPCIONES Y LEADS PRINCIPALES DE UN CURSO ==============================
$router->map('GET', "$entidad/cursos/[i:id_curso]/inscripciones", function ($id_curso) {
    header('Content-Type: application/json');
    global $database, $INSTANCIA;

    // 1. Obtener TODOS los leads principales activos
    $inscripciones = $database->select(
        "TBL_CUSTOM_CALER_INSCRIPCIONES",
        [
            "[>]TBL_CUSTOM_CALER_LEADS" => ["ID_LEAD" => "ID"]
        ],
        [
            "TBL_CUSTOM_CALER_INSCRIPCIONES.ID",
            "TBL_CUSTOM_CALER_INSCRIPCIONES.ID_LEAD",
            "TBL_CUSTOM_CALER_INSCRIPCIONES.COTIZACION",
            "TBL_CUSTOM_CALER_LEADS.ES_LEAD",
            "TBL_CUSTOM_CALER_LEADS.NOMBRE",
            "TBL_CUSTOM_CALER_LEADS.EMAIL",
            "TBL_CUSTOM_CALER_LEADS.TELEFONO",
            "TBL_CUSTOM_CALER_LEADS.EMPRESA"
        ],
        [
            "AND" => [
                "TBL_CUSTOM_CALER_INSCRIPCIONES.ID_FECHA" => $id_curso,
                "TBL_CUSTOM_CALER_INSCRIPCIONES.ID_INSTANCIA" => $INSTANCIA,
                "TBL_CUSTOM_CALER_INSCRIPCIONES.ARCHIVADO" => 0,
                "TBL_CUSTOM_CALER_LEADS.ARCHIVADO" => 0
            ]
        ]
    );

    $resultado_inscripciones = [];
    foreach ($inscripciones as $inscripcion) {
        $id_inscripcion = $inscripcion['ID'];
        $id_lead_principal = $inscripcion['ID_LEAD'];

        // Obtener participantes REALES (con email y nombre)
        $participantes_raw = $database->select(
            "TBL_CUSTOM_CALER_INSCRIPCION_PARTICIPANTES",
            [
                "[>]TBL_CUSTOM_CALER_LEADS" => ["ID_PARTICIPANTE" => "ID"]
            ],
            [
                "TBL_CUSTOM_CALER_INSCRIPCION_PARTICIPANTES.ID (ID_PARTICIPANTE_TABLA)",
                "TBL_CUSTOM_CALER_LEADS.ID",
                "TBL_CUSTOM_CALER_LEADS.NOMBRE",
                "TBL_CUSTOM_CALER_LEADS.EMAIL",
                "TBL_CUSTOM_CALER_LEADS.TELEFONO",
                "TBL_CUSTOM_CALER_LEADS.EMPRESA",
                "TBL_CUSTOM_CALER_LEADS.ES_LEAD"
            ],
            [
                "AND" => [
                    "TBL_CUSTOM_CALER_INSCRIPCION_PARTICIPANTES.ID_INSCRIPCION" => $id_inscripcion,
                    "TBL_CUSTOM_CALER_INSCRIPCION_PARTICIPANTES.ARCHIVADO" => 0,
                    "TBL_CUSTOM_CALER_LEADS.ARCHIVADO" => 0,
                    "TBL_CUSTOM_CALER_LEADS.EMAIL[!]" => NULL,
                    "TBL_CUSTOM_CALER_LEADS.EMAIL[<>]" => ""
                ]
            ]
        );

        // Procesar participantes
        $participantes = [];
        $leadPrincipalParticipa = false;

        foreach ($participantes_raw as $p) {
            // Verificar datos mínimos
            if (empty($p['NOMBRE']) || empty($p['EMAIL'])) {
                continue; // Saltar participantes incompletos
            }

            $participante = [
                "ID_PARTICIPANTE_TABLA" => $p['ID_PARTICIPANTE_TABLA'],
                "ID" => $p['ID'],
                "NOMBRE" => $p['NOMBRE'],
                "EMAIL" => $p['EMAIL'],
                "TELEFONO" => $p['TELEFONO'] ?? '',
                "EMPRESA" => $p['EMPRESA'] ?? '',
                "ES_LEAD" => $p['ES_LEAD'] ?? 0
            ];

            // Verificar si este participante es el lead principal
            if ($p['ID'] == $id_lead_principal) {
                $leadPrincipalParticipa = true;
            }

            $participantes[] = $participante;
        }

        // DEBUG
        error_log("DEBUG Inscripción $id_inscripcion: leadParticipa=" . ($leadPrincipalParticipa ? 'true' : 'false') .
            ", participantes=" . count($participantes));

        // SOLO incluir la inscripción si tiene al menos UN participante activo (NO archivado)
        // Si no hay participantes, no mostrar la inscripción
        if (count($participantes) > 0) {
            $inscripcion['PARTICIPANTES'] = $participantes;
            $inscripcion['LEAD_PARTICIPA'] = $leadPrincipalParticipa;
            $inscripcion['ESTA_INSCRITO'] = true;
            $inscripcion['ID_INSCRIPCION'] = $id_inscripcion;

            $resultado_inscripciones[] = $inscripcion;
        }
    }

    http_response_code(200);
    echo json_encode([
        "response" => "success",
        "data" => [
            "inscripciones" => $resultado_inscripciones,
            "leads_principales" => [] // Ya no se necesita, los leads principales están en inscripciones
        ]
    ]);
}, $entidad . "get_course_inscriptions");

// ===== GET - VERIFICAR SI PARTICIPANTE YA ESTÁ EN UNA INSCRIPCIÓN ESPECÍFICA ===
$router->map('GET', "$entidad/inscripciones/[i:id_inscripcion]/verificar-participante/[i:id_participante]", function ($id_inscripcion, $id_participante) {
    header('Content-Type: application/json');
    global $database, $INSTANCIA;

    try {
        $ya_agregado = $database->has("TBL_CUSTOM_CALER_INSCRIPCION_PARTICIPANTES", [
            "AND" => [
                "ID_INSCRIPCION" => $id_inscripcion,
                "ID_PARTICIPANTE" => $id_participante,
                "ARCHIVADO" => 0
            ]
        ]);

        http_response_code(200);
        echo json_encode([
            "response" => "success",
            "ya_agregado" => $ya_agregado,
            "id_inscripcion" => $id_inscripcion,
            "id_participante" => $id_participante
        ]);

    } catch (Exception $e) {
        error_log("ERROR Verificar Participante en Inscripción: " . $e->getMessage());
        http_response_code(500);
        echo json_encode([
            "response" => "error",
            "message" => $e->getMessage()
        ]);
    }
}, $entidad . "verificar_participante_inscripcion");

// ===== GET - BUSCAR LEADS ===================================================
$router->map('GET', "$entidad/leads/buscar", function () {
    header('Content-Type: application/json');
    global $database, $INSTANCIA;

    $query = $_GET['q'] ?? '';

    if (empty($query)) {
        echo json_encode(["response" => "success", "data" => []]);
        return;
    }

    $leads = $database->select("TBL_CUSTOM_CALER_LEADS", [
        "ID",
        "NOMBRE",
        "EMAIL",
        "TELEFONO",
        "EMPRESA"
    ], [
        "AND" => [
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0,
            "OR" => [
                "NOMBRE[~]" => $query,
                "EMAIL[~]" => $query
            ]
        ],
        "LIMIT" => 10
    ]);

    echo json_encode([
        "response" => "success",
        "data" => $leads
    ]);
}, $entidad . "search_leads");

// ===== GET - VERIFICAR SI LEAD YA ESTÁ INSCRITO EN CURSO ====================
$router->map('GET', "$entidad/inscripciones/verificar/[i:id_lead]/[i:id_fecha]", function ($id_lead, $id_fecha) {
    header('Content-Type: application/json');
    global $database, $INSTANCIA;

    try {
        // 1. Verificar si es lead principal de alguna inscripción
        $como_lead_principal = $database->has("TBL_CUSTOM_CALER_INSCRIPCIONES", [
            "AND" => [
                "ID_LEAD" => $id_lead,
                "ID_FECHA" => $id_fecha,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]
        ]);

        // 2. Verificar si está como participante en alguna inscripción
        $como_participante = $database->has(
            "TBL_CUSTOM_CALER_INSCRIPCION_PARTICIPANTES",
            [
                "[>]TBL_CUSTOM_CALER_INSCRIPCIONES" => ["ID_INSCRIPCION" => "ID"]
            ],
            [
                "AND" => [
                    "TBL_CUSTOM_CALER_INSCRIPCION_PARTICIPANTES.ID_PARTICIPANTE" => $id_lead,
                    "TBL_CUSTOM_CALER_INSCRIPCIONES.ID_FECHA" => $id_fecha,
                    "TBL_CUSTOM_CALER_INSCRIPCION_PARTICIPANTES.ARCHIVADO" => 0,
                    "TBL_CUSTOM_CALER_INSCRIPCIONES.ARCHIVADO" => 0
                ]
            ]
        );

        $existe_inscripcion = $como_lead_principal || $como_participante;

        // 3. Si existe, obtener detalles
        $detalles = [];
        if ($existe_inscripcion) {
            // Obtener todas las inscripciones donde esté involucrado
            $inscripciones = $database->select(
                "TBL_CUSTOM_CALER_INSCRIPCIONES",
                [
                    "[>]TBL_CUSTOM_CALER_INSCRIPCION_PARTICIPANTES" => ["ID" => "ID_INSCRIPCION"]
                ],
                [
                    "TBL_CUSTOM_CALER_INSCRIPCIONES.ID",
                    "TBL_CUSTOM_CALER_INSCRIPCIONES.ID_LEAD",
                    "TBL_CUSTOM_CALER_INSCRIPCION_PARTICIPANTES.ID (id_participante_registro)"
                ],
                [
                    "AND" => [
                        "TBL_CUSTOM_CALER_INSCRIPCIONES.ID_FECHA" => $id_fecha,
                        "TBL_CUSTOM_CALER_INSCRIPCIONES.ID_INSTANCIA" => $INSTANCIA,
                        "TBL_CUSTOM_CALER_INSCRIPCIONES.ARCHIVADO" => 0,
                        "OR" => [
                            "TBL_CUSTOM_CALER_INSCRIPCIONES.ID_LEAD" => $id_lead,
                            "TBL_CUSTOM_CALER_INSCRIPCION_PARTICIPANTES.ID_PARTICIPANTE" => $id_lead
                        ]
                    ]
                ]
            );

            foreach ($inscripciones as $insc) {
                $detalles[] = [
                    "id_inscripcion" => $insc['ID'],
                    "es_lead_principal" => ($insc['ID_LEAD'] == $id_lead),
                    "es_participante" => isset($insc['id_participante_registro'])
                ];
            }
        }

        http_response_code(200);
        echo json_encode([
            "response" => "success",
            "existe_inscripcion" => $existe_inscripcion,
            "como_lead_principal" => $como_lead_principal,
            "como_participante" => $como_participante,
            "detalles" => $detalles,
            "mensaje" => $existe_inscripcion ?
                "El lead ya está registrado en este curso" :
                "El lead no está inscrito en este curso"
        ]);

    } catch (Exception $e) {
        error_log("ERROR Verificar Inscripción: " . $e->getMessage());
        http_response_code(500);
        echo json_encode([
            "response" => "error",
            "message" => $e->getMessage()
        ]);
    }
}, $entidad . "verificar_inscripcion");

// ===== PATCH - ELIMINAR LÓGICAMENTE UNA INSCRIPCIÓN =========================
$router->map('PATCH', "$entidad/inscripciones/[i:id_inscripcion]", function ($id_inscripcion) {
    header('Content-Type: application/json');
    global $database, $INSTANCIA, $USUARIO;

    try {
        $inscripcion_exists = $database->has("TBL_CUSTOM_CALER_INSCRIPCIONES", [
            "AND" => [
                "ID" => $id_inscripcion,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]
        ]);

        if (!$inscripcion_exists) {
            error_handler("NDC-000003", "La inscripción no existe", "Datos no encontrados", 404);
            return;
        }

        // Obtener información de la inscripción
        $inscripcion = $database->get("TBL_CUSTOM_CALER_INSCRIPCIONES", "*", [
            "AND" => [
                "ID" => $id_inscripcion,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]
        ]);

        // Verificar si hay participantes activos (no archivados)
        $participantes_activos = $database->count("TBL_CUSTOM_CALER_INSCRIPCION_PARTICIPANTES", [
            "AND" => [
                "ID_INSCRIPCION" => $id_inscripcion,
                "ARCHIVADO" => 0
            ]
        ]);

        if ($participantes_activos > 0) {
            // Todavía hay participantes, no archivar
            http_response_code(200);
            echo json_encode([
                "response" => "success",
                "message" => "La inscripción mantiene participantes activos, no se archiva"
            ]);
            return;
        }

        // No hay participantes: archivar la inscripción
        $database->update("TBL_CUSTOM_CALER_INSCRIPCIONES", [
            "ARCHIVADO" => 1,
            "USUARIO_ACTUALIZACION" => $USUARIO
        ], [
            "AND" => [
                "ID" => $id_inscripcion,
                "ID_INSTANCIA" => $INSTANCIA
            ]
        ]);

        $error_info = $database->error();
        if ($error_info[0] !== '00000') {
            throw new Exception("Error al archivar inscripción: " . $error_info[2]);
        }

        http_response_code(200);
        echo json_encode([
            "response" => "success",
            "message" => "Inscripción archivada correctamente"
        ]);

    } catch (Exception $e) {
        error_handler("ERR-001", "Error al archivar inscripción: " . $e->getMessage(), $e->getMessage(), 500);
    }
}, $entidad . "archive_inscription");

// ===== POST - ENVIAR CORREO CONFIRMACIÓN INSCRIPCIÓN ==========================
$router->map('POST', "$entidad/inscripcion/enviar-correo-confirmacion", function () {
    global $database, $mailjet, $mailjet_resources, $INSTANCIA;

    header('Content-Type: application/json; charset=utf-8');

    $raw = file_get_contents("php://input");
    $body = json_decode($raw, true) ?: [];

    $idLead = isset($body['id_lead']) ? (int) $body['id_lead'] : 0;
    $idFecha = isset($body['id_fecha']) ? (int) $body['id_fecha'] : 0;

    if ($idLead <= 0 || $idFecha <= 0) {
        echo json_encode(['response' => 'error', 'message' => 'Parámetros inválidos: id_lead e id_fecha deben ser > 0']);
        return;
    }

    $result = $database->action(function (Medoo $db) use ($idLead, $idFecha, $mailjet, $mailjet_resources, $INSTANCIA) {

        $lead = $db->get('TBL_CUSTOM_CALER_LEADS', ['NOMBRE', 'EMAIL'], ['ID' => $idLead]);
        if (!$lead || empty($lead['EMAIL'])) {
            return ['ok' => false, 'msg' => 'No se encontró el lead o no tiene correo registrado'];
        }

        $toEmail = $lead['EMAIL'];

        $inscripcion = $db->get('TBL_CUSTOM_CALER_INSCRIPCIONES', ['FECHA_CREACION'], [
            'ID_LEAD' => $idLead,
            'ID_FECHA' => $idFecha,
            'ARCHIVADO' => 0
        ]);

        $fechaInscripcion = date('d/m/Y');
        if ($inscripcion && isset($inscripcion['FECHA_CREACION'])) {
            $fechaInscripcionObj = new DateTime($inscripcion['FECHA_CREACION']);
            $fechaInscripcion = $fechaInscripcionObj->format('d/m/Y');
        }

        $fechaInfo = $db->get('TBL_CUSTOM_CALER_FECHAS', [
            '[>]TBL_CUSTOM_CALER_CURSOS' => ['ID_CURSO' => 'ID'],
            '[>]TBL_CUSTOM_CALER_HORARIOS' => ['ID_HORARIOS' => 'ID'],
            '[>]TBL_CUSTOM_CALER_MODALIDADES' => ['TBL_CUSTOM_CALER_HORARIOS.ID_MODALIDAD' => 'ID']
        ], [
            'TBL_CUSTOM_CALER_CURSOS.NOMBRE(curso_nombre)',
            'TBL_CUSTOM_CALER_CURSOS.DURACION_HORAS',
            'TBL_CUSTOM_CALER_FECHAS.FECHA_INICIO',
            'TBL_CUSTOM_CALER_FECHAS.FECHA_FIN',
            'TBL_CUSTOM_CALER_MODALIDADES.NOMBRE(modalidad)',
            'TBL_CUSTOM_CALER_HORARIOS.NOMBRE(horario)'
        ], [
            'TBL_CUSTOM_CALER_FECHAS.ID' => $idFecha,
            'TBL_CUSTOM_CALER_FECHAS.ARCHIVADO' => 0
        ]);

        if (!$fechaInfo) {
            return ['ok' => false, 'msg' => 'No se encontró la información del curso'];
        }

        $fechaInicio = $fechaInfo['FECHA_INICIO'] ?? '';
        $fechaFin = $fechaInfo['FECHA_FIN'] ?? '';

        $meses = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];

        $fechaFormateada = '';
        if ($fechaInicio) {
            $fechaInicioObj = new DateTime($fechaInicio);
            $diaInicio = $fechaInicioObj->format('d');
            $mesInicio = $meses[(int) $fechaInicioObj->format('m') - 1];
            $añoInicio = $fechaInicioObj->format('Y');

            if ($fechaFin && $fechaInicio !== $fechaFin) {
                $fechaFinObj = new DateTime($fechaFin);
                $diaFin = $fechaFinObj->format('d');
                $mesFin = $meses[(int) $fechaFinObj->format('m') - 1];
                $añoFin = $fechaFinObj->format('Y');

                if ($fechaInicioObj->format('Y-m') === $fechaFinObj->format('Y-m')) {
                    $fechaFormateada = $diaInicio . ' y ' . $diaFin . ' de ' . $mesInicio . ' del ' . $añoInicio;
                } else if ($añoInicio === $añoFin) {
                    $fechaFormateada = $diaInicio . ' de ' . $mesInicio . ' al ' . $diaFin . ' de ' . $mesFin . ' del ' . $añoInicio;
                } else {
                    $fechaFormateada = $diaInicio . ' de ' . $mesInicio . ' del ' . $añoInicio . ' al ' . $diaFin . ' de ' . $mesFin . ' del ' . $añoFin;
                }
            } else {
                $fechaFormateada = $diaInicio . ' de ' . $mesInicio . ' del ' . $añoInicio;
            }
        }

        $mailjet_key = "MailjetTemplateInscripcion";
        $template_config = $db->get("TBL_SUPERADMIN_INSTANCIA_CONFIG", "VALUE", [
            "ID_INSTANCIA" => $INSTANCIA,
            "KEY" => $mailjet_key
        ]);

        if (!$template_config) {
            return ['ok' => false, 'msg' => 'Configuración de template no encontrada. Contacte al administrador.'];
        }

        $template_info = json_decode($template_config, true);
        $template_id = $template_info['template_id'] ?? null;
        $subject = $template_info['asunto'] ?? 'Confirmación de inscripción al curso';

        if (!$template_id) {
            return ['ok' => false, 'msg' => 'Template ID no configurado en la base de datos.'];
        }

        $vars = [
            'nombre_lead' => $lead['NOMBRE'] ?? '',
            'curso_nombre' => $fechaInfo['curso_nombre'] ?? '',
            'hrs' => $fechaInfo['DURACION_HORAS'] ?? 'N/A',
            'fecha_curso' => $fechaFormateada,
            'participante' => $lead['NOMBRE'] ?? '',
            'email' => $lead['EMAIL'] ?? '',
            'modalidad' => $fechaInfo['modalidad'] ?? '',
            'fecha_inscripcion' => $fechaInscripcion
        ];

        try {
            $bodyMailjet = [
                'Messages' => [
                    [
                        'From' => ['Email' => 'noreplay@clevertechnology.com.mx', 'Name' => 'CALER'],
                        'To' => [['Email' => $toEmail]],
                        'TemplateID' => $template_id,
                        'TemplateLanguage' => true,
                        'Subject' => $subject,
                        'Variables' => $vars
                    ]
                ]
            ];

            $response = $mailjet->post($mailjet_resources::$Email, ['body' => $bodyMailjet]);

            return [
                'ok' => true,
                'mailjet_status' => $response->getStatus(),
                'body' => $response->getBody()
            ];

        } catch (\Throwable $e) {
            return ['ok' => false, 'msg' => 'Error al enviar correo: ' . $e->getMessage()];
        }

    }, true);

    if (!$result || (isset($result['ok']) && !$result['ok'])) {
        echo json_encode([
            "response" => "error",
            "message" => $result['msg'] ?? 'Error al enviar correo de confirmación.',
            "debug" => $result
        ], JSON_UNESCAPED_UNICODE);
        return;
    }

    echo json_encode([
        "response" => "success",
        "message" => 'Correo de confirmación enviado correctamente',
        "debug" => $result
    ], JSON_UNESCAPED_UNICODE);

}, $entidad . "_enviar_inscripcion_email_confirmacion");

// ===== GET - OBTENER HORARIOS CON FILTROS Y PAGINACIÓN =========================
$router->map('GET', "$entidad/horarios", function () {
    header('Content-Type: application/json');
    global $database, $INSTANCIA;

    $pagina = isset($_GET['pagina']) ? max(1, (int) $_GET['pagina']) : 1;
    $limite = isset($_GET['limite']) ? max(1, (int) $_GET['limite']) : 10;
    $offset = ($pagina - 1) * $limite;

    $search = trim($_GET['search'] ?? '');
    $modalidad = trim($_GET['modalidad'] ?? '');

    $where = [
        "h.ID_INSTANCIA" => $INSTANCIA,
        "h.ARCHIVADO" => 0
    ];

    if ($modalidad !== '') {
        $where["h.ID_MODALIDAD"] = $modalidad;
    }

    if ($search !== '') {
        $where["OR"] = [
            "h.NOMBRE[~]" => $search,
            "h.DESCRIPCION[~]" => $search,
            "h.ID" => $search
        ];
    }

    $total_registros = $database->count(
        "TBL_CUSTOM_CALER_HORARIOS(h)",
        [
            "[>]TBL_CUSTOM_CALER_MODALIDADES(m)" => ["h.ID_MODALIDAD" => "ID"]
        ],
        "h.ID",
        $where
    );

    $horarios = $database->select(
        "TBL_CUSTOM_CALER_HORARIOS(h)",
        [
            "[>]TBL_CUSTOM_CALER_MODALIDADES(m)" => ["h.ID_MODALIDAD" => "ID"]
        ],
        [
            "h.ID",
            "h.ID_MODALIDAD",
            "h.NOMBRE",
            "h.DESCRIPCION",
            "h.HORAS_POR_DIA",
            "h.DIAS",
            "h.HORARIO",
            "m.NOMBRE(MODALIDAD)"
        ],
        array_merge($where, [
            "ORDER" => [
                "h.ID_MODALIDAD" => "ASC",
                "h.DIAS" => "ASC",
                "h.HORAS_POR_DIA" => "ASC"
            ],
            "LIMIT" => [$offset, $limite]
        ])
    );

    $error = $database->error();
    if ($error[2]) {
        error_handler("BDC-000003", $error[2], "CONSULTA HORARIOS", 500);
        return;
    }

    echo json_encode([
        "response" => "success",
        "data" => $horarios,
        "total_registros" => $total_registros,
        "total_paginas" => ceil($total_registros / $limite),
        "pagina_actual" => $pagina,
        "limite" => $limite
    ]);
}, $entidad . "get_horarios");

// ===== POST - REGISTRAR NUEVO HORARIO ========================================
$router->map('POST', "$entidad/horarios", function () {
    header('Content-Type: application/json');
    global $database, $USUARIO, $INSTANCIA;

    $data = json_decode(file_get_contents("php://input"), true);

    $idModalidad = $data["ID_MODALIDAD"] ?? null;
    $nombre = $data["NOMBRE"] ?? null;
    $descripcion = $data["DESCRIPCION"] ?? null;
    $horasPorDia = $data["HORAS_POR_DIA"] ?? null;
    $dias = $data["DIAS"] ?? null;
    $horario = $data["HORARIO"] ?? null;

    // Validar que todos los campos requeridos estén presentes
    if (
        empty($idModalidad) || empty($nombre) || empty($descripcion) ||
        $horasPorDia === null || $dias === null || empty($horario)
    ) {
        error_handler("NDH-000001", "Faltan parámetros dentro de la solicitud", "Parámetros faltantes", 400);
        return;
    }

    // ========== VALIDACIÓN: Rango horario coherente ==========
    // Extraer horas de inicio y fin del string
    if (!preg_match('/(\d{1,2}:\d{2})\s*a\s*(\d{1,2}:\d{2})/i', $horario, $matches)) {
        error_handler(
            "NDH-000014",
            "El formato del horario debe ser 'HH:MM a HH:MM'",
            "Formato de horario inválido",
            400
        );
        return;
    }

    $horaInicio = $matches[1];
    $horaFin = $matches[2];

    // Convertir a minutos para comparar
    list($horaInicioH, $minutoInicioM) = explode(':', $horaInicio);
    list($horaFinH, $minutoFinM) = explode(':', $horaFin);

    $minutosInicio = (int) $horaInicioH * 60 + (int) $minutoInicioM;
    $minutosFin = (int) $horaFinH * 60 + (int) $minutoFinM;

    if ($minutosInicio >= $minutosFin) {
        error_handler(
            "NDH-000015",
            "La hora de inicio debe ser anterior a la hora de fin",
            "Rango horario inválido",
            400
        );
        return;
    }

    // Validar que las horas estén en formato 24h válido
    if (
        (int) $horaInicioH > 23 || (int) $horaInicioH < 0 ||
        (int) $minutoInicioM > 59 || (int) $minutoInicioM < 0 ||
        (int) $horaFinH > 23 || (int) $horaFinH < 0 ||
        (int) $minutoFinM > 59 || (int) $minutoFinM < 0
    ) {
        error_handler(
            "NDH-000016",
            "Las horas deben estar en formato 24h válido (00:00 a 23:59)",
            "Horas fuera de rango",
            400
        );
        return;
    }

    // Validar que no exista un horario con el mismo nombre para la misma modalidad
    $horarioExistente = $database->select("TBL_CUSTOM_CALER_HORARIOS", "ID", [
        "ID_INSTANCIA" => $INSTANCIA,
        "ID_MODALIDAD" => $idModalidad,
        "NOMBRE" => $nombre,
        "ARCHIVADO" => 0
    ]);

    if (!empty($horarioExistente)) {
        error_handler("NDH-000003", "Ya existe un horario con este nombre para la modalidad seleccionada", "Horario duplicado", 409);
        return;
    }

    // Insertar el nuevo horario
    $database->insert("TBL_CUSTOM_CALER_HORARIOS", [
        "ID_INSTANCIA" => $INSTANCIA,
        "ID_MODALIDAD" => $idModalidad,
        "NOMBRE" => $nombre,
        "DESCRIPCION" => $descripcion,
        "HORAS_POR_DIA" => $horasPorDia,
        "DIAS" => $dias,
        "HORARIO" => $horario,
        "ARCHIVADO" => 0,
        "USUARIO_CREACION" => $USUARIO,
        "USUARIO_ACTUALIZACION" => $USUARIO,
        "FECHA_CREACION" => date("Y-m-d H:i:s"),
        "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
    ]);

    $error_info = $database->error();
    if ($error_info[2]) {
        error_handler("BDH-000001", $error_info[2], "CONSULTA SQL", 500);
        return;
    }

    $horario_id = $database->id();

    // Obtener los datos completos del horario recién creado
    $nuevoHorario = $database->get("TBL_CUSTOM_CALER_HORARIOS", [
        "[>]TBL_CUSTOM_CALER_MODALIDADES" => ["ID_MODALIDAD" => "ID"]
    ], [
        "TBL_CUSTOM_CALER_HORARIOS.ID",
        "TBL_CUSTOM_CALER_HORARIOS.ID_MODALIDAD",
        "TBL_CUSTOM_CALER_HORARIOS.NOMBRE",
        "TBL_CUSTOM_CALER_HORARIOS.DESCRIPCION",
        "TBL_CUSTOM_CALER_HORARIOS.HORAS_POR_DIA",
        "TBL_CUSTOM_CALER_HORARIOS.DIAS",
        "TBL_CUSTOM_CALER_HORARIOS.HORARIO",
        "TBL_CUSTOM_CALER_MODALIDADES.NOMBRE(MODALIDAD)"
    ], [
        "TBL_CUSTOM_CALER_HORARIOS.ID" => $horario_id
    ]);

    http_response_code(201);
    $response = [
        "response" => "success",
        "message" => "Horario registrado exitosamente!",
        "data" => $nuevoHorario
    ];

    echo json_encode($response);
}, $entidad . "post_new_horario");

// ===== PUT - ACTUALIZAR HORARIO ==============================================
$router->map('PUT', "$entidad/horarios/[i:id]", function ($id) {
    header('Content-Type: application/json');
    global $database, $USUARIO, $INSTANCIA;

    $data = json_decode(file_get_contents("php://input"), true);

    $idModalidad = $data["ID_MODALIDAD"] ?? null;
    $nombre = $data["NOMBRE"] ?? null;
    $descripcion = $data["DESCRIPCION"] ?? null;
    $horasPorDia = $data["HORAS_POR_DIA"] ?? null;
    $dias = $data["DIAS"] ?? null;
    $horario = $data["HORARIO"] ?? null;

    // Validar que el horario exista
    $horarioExistente = $database->get("TBL_CUSTOM_CALER_HORARIOS", "*", [
        "ID" => $id,
        "ID_INSTANCIA" => $INSTANCIA,
        "ARCHIVADO" => 0
    ]);

    if (empty($horarioExistente)) {
        error_handler("NDH-000004", "El horario especificado no existe", "Horario no encontrado", 404);
        return;
    }

    // Validar que todos los campos requeridos estén presentes
    if (
        empty($idModalidad) || empty($nombre) || empty($descripcion) ||
        $horasPorDia === null || $dias === null || empty($horario)
    ) {
        error_handler("NDH-000005", "Faltan parámetros dentro de la solicitud", "Parámetros faltantes", 400);
        return;
    }

    // Validar que no exista otro horario con el mismo nombre para la misma modalidad (excluyendo el actual)
    $horarioDuplicado = $database->select("TBL_CUSTOM_CALER_HORARIOS", "ID", [
        "ID_INSTANCIA" => $INSTANCIA,
        "ID_MODALIDAD" => $idModalidad,
        "NOMBRE" => $nombre,
        "ARCHIVADO" => 0,
        "ID[!]" => $id
    ]);

    if (!empty($horarioDuplicado)) {
        error_handler("NDH-000007", "Ya existe otro horario con este nombre para la modalidad seleccionada", "Horario duplicado", 409);
        return;
    }

    // Actualizar el horario
    $database->update("TBL_CUSTOM_CALER_HORARIOS", [
        "ID_MODALIDAD" => $idModalidad,
        "NOMBRE" => $nombre,
        "DESCRIPCION" => $descripcion,
        "HORAS_POR_DIA" => $horasPorDia,
        "DIAS" => $dias,
        "HORARIO" => $horario,
        "USUARIO_ACTUALIZACION" => $USUARIO,
        "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
    ], [
        "ID" => $id,
        "ID_INSTANCIA" => $INSTANCIA
    ]);

    $error_info = $database->error();
    if ($error_info[2]) {
        error_handler("BDH-000002", $error_info[2], "CONSULTA SQL", 500);
        return;
    }

    // Obtener los datos actualizados del horario
    $horarioActualizado = $database->get("TBL_CUSTOM_CALER_HORARIOS", [
        "[>]TBL_CUSTOM_CALER_MODALIDADES" => ["ID_MODALIDAD" => "ID"]
    ], [
        "TBL_CUSTOM_CALER_HORARIOS.ID",
        "TBL_CUSTOM_CALER_HORARIOS.ID_MODALIDAD",
        "TBL_CUSTOM_CALER_HORARIOS.NOMBRE",
        "TBL_CUSTOM_CALER_HORARIOS.DESCRIPCION",
        "TBL_CUSTOM_CALER_HORARIOS.HORAS_POR_DIA",
        "TBL_CUSTOM_CALER_HORARIOS.DIAS",
        "TBL_CUSTOM_CALER_HORARIOS.HORARIO",
        "TBL_CUSTOM_CALER_MODALIDADES.NOMBRE(MODALIDAD)"
    ], [
        "TBL_CUSTOM_CALER_HORARIOS.ID" => $id
    ]);

    $response = [
        "response" => "success",
        "message" => "Horario actualizado exitosamente!",
        "data" => $horarioActualizado
    ];

    echo json_encode($response);
}, $entidad . "put_update_horario");

// ===== PATCH - ELIMINAR LÓGICAMENTE HORARIO ==================================
$router->map('PATCH', "$entidad/horarios/[i:id]", function ($id) {
    header('Content-Type: application/json');
    global $database, $USUARIO, $INSTANCIA;

    // Validar que el horario exista y no esté ya archivado
    $horarioExistente = $database->get("TBL_CUSTOM_CALER_HORARIOS", "*", [
        "ID" => $id,
        "ID_INSTANCIA" => $INSTANCIA,
        "ARCHIVADO" => 0
    ]);

    if (empty($horarioExistente)) {
        error_handler("NDH-000008", "El horario especificado no existe o ya fue eliminado", "Horario no encontrado", 404);
        return;
    }

    // Verificar si el horario está siendo usado en alguna fecha activa
    $horarioEnUso = $database->select("TBL_CUSTOM_CALER_FECHAS", "ID", [
        "ID_HORARIOS" => $id,
        "ARCHIVADO" => 0
    ]);

    if (!empty($horarioEnUso)) {
        error_handler("NDH-000009", "No se puede eliminar el horario porque está siendo utilizado en fechas programadas", "Horario en uso", 409);
        return;
    }

    // Marcar como archivado (eliminación lógica)
    $database->update("TBL_CUSTOM_CALER_HORARIOS", [
        "ARCHIVADO" => 1,
        "USUARIO_ACTUALIZACION" => $USUARIO,
        "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
    ], [
        "ID" => $id,
        "ID_INSTANCIA" => $INSTANCIA
    ]);

    $error_info = $database->error();
    if ($error_info[2]) {
        error_handler("BDH-000003", $error_info[2], "CONSULTA SQL", 500);
        return;
    }

    // Verificar que se actualizó correctamente
    $verificacion = $database->get("TBL_CUSTOM_CALER_HORARIOS", "ARCHIVADO", [
        "ID" => $id
    ]);

    if ($verificacion != 1) {
        error_handler("BDH-000004", "No se pudo completar la eliminación lógica del horario", "Error en actualización", 500);
        return;
    }

    $response = [
        "response" => "success",
        "message" => "Horario eliminado exitosamente!",
        "data" => [
            "id" => $id,
            "archivado" => true
        ]
    ];

    echo json_encode($response);
}, $entidad . "patch_delete_horario");

// Endpoints para subida y descarga del temario ===================================================================================

//UPLOAD ARCHIVOS AL PROYECTO CALER
$router->map('POST', "$entidad/cursos/upload_archivos/", function () {
    global $global_repopath;
    $carpeta = "archivos_temarios"; // Carpeta donde se guardan los temarios

    $output_dir = $global_repopath . "/caler/" . $carpeta;

    if (!file_exists($output_dir)) {
        mkdir($output_dir, 0777, true); // Crear carpeta si no existe
    }

    if (isset($_FILES["myFile"])) {
        $response = [];

        if (!is_array($_FILES["myFile"]["name"])) {
            $file = $_FILES["myFile"]["name"];

            if (isset($_REQUEST["name"]) && $_REQUEST["name"] != "") {
                $file = $_REQUEST["name"];
            }

            if ($file == "") {
                echo json_encode(["response" => "error", "message" => "No se pudo guardar el archivo"]);
                die();
            }

            $fileName = str_replace(" ", "_", $file);
            $ext = pathinfo($fileName, PATHINFO_EXTENSION);
            $fileName = str_replace(".pdf", "", $fileName);
            $fileName = $fileName . md5(date("YmdHisu") . uniqid()) . "." . $ext;

            if (file_exists($output_dir . "/" . $fileName)) {
                echo json_encode(["response" => "error", "message" => "El archivo ya existe"]);
                die();
            }

            $moved = move_uploaded_file($_FILES["myFile"]["tmp_name"], $output_dir . "/" . $fileName);

            if ($moved) {
                echo json_encode(["response" => "ok", "message" => "Archivo guardado", "filename" => $fileName]);
            } else {
                echo json_encode(["response" => "error", "message" => "No se guardó el archivo"]);
            }

        } else {
            echo json_encode(["response" => "error", "message" => "No se aceptan múltiples archivos"]);
        }
    }
}, $entidad . "_upload_archivos_cursos");

// DESCARGAR ARCHIVO DE TEMARIO
$router->map('GET', "$entidad/cursos/download_archivo/[*:filename]", function ($filename) {
    global $global_repopath;
    $file_path = $global_repopath . "/caler/archivos_temarios/" . $filename;

    if (!file_exists($file_path)) {
        header("HTTP/1.0 404 Not Found");
        echo "Archivo no encontrado.";
        die();
    }

    // Forzar descarga
    header('Content-Description: File Transfer');
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="' . basename($file_path) . '"');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize($file_path));
    readfile($file_path);
    exit;
}, $entidad . "_download_archivo_cursos");


// ===== GET - OBTENER LEAD DEL CLIENTE =======================================
$router->map('GET', "$entidad/datosCliente/[i:id]", function ($id) {
    header('Content-Type: application/json');
    global $database, $INSTANCIA;

    error_log(">>> ID recibido: " . $id);
    error_log(">>> INSTANCIA actual: " . $INSTANCIA);

    $lead = $database->select(
        "TBL_CUSTOM_CALER_LEADS",
        [
            "NOMBRE",
            "EMAIL",
            "TELEFONO",
            "EMPRESA",
            "FECHA_ULTIMO_CONTACTO",
            "FECHA_PROXIMO_CONTACTO"
        ],
        [
            "AND" => [
                "ID" => (int) $id,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]
        ]
    );

    error_log(">>> Resultado lead: " . json_encode($lead));

    $lead = $lead[0] ?? null;

    $error_info = $database->error();
    if ($error_info[2]) {
        error_handler("BDL-000002", $error_info[2], "CONSULTA SQL", 500);
        return;
    }

    if (!$lead) {
        echo json_encode([
            "response" => "debug",
            "id" => $id,
            "instancia" => $INSTANCIA,
            "consulta" => "ID = $id AND ID_INSTANCIA = $INSTANCIA AND ARCHIVADO = 0",
            "resultado" => $lead
        ]);
        return;
    }

    echo json_encode([
        "response" => "success",
        "data" => $lead
    ]);
}, $entidad . "get_lead_id");


// ===== GET - OBTENER CURSOS DEL LEAD ESPECIFICO =======================================
$router->map('GET', "$entidad/cursosLead/[i:id]", function ($id) {
    header('Content-Type: application/json');
    global $database, $INSTANCIA;
    // Función para formatear fechas según el tipo de modalidad (MOVIDA FUERA DEL FOREACH)
    function formatearFechaCursoBackend($fecha_inicio, $fecha_fin, $modalidad_nombre = null)
    {
        $inicio = new DateTime($fecha_inicio);
        $fin = new DateTime($fecha_fin);
        $meses = [
            1 => 'enero',
            2 => 'febrero',
            3 => 'marzo',
            4 => 'abril',
            5 => 'mayo',
            6 => 'junio',
            7 => 'julio',
            8 => 'agosto',
            9 => 'septiembre',
            10 => 'octubre',
            11 => 'noviembre',
            12 => 'diciembre'
        ];
        // Caso 1: Misma fecha inicio y fin (curso de un día)
        if ($fecha_inicio === $fecha_fin) {
            return $inicio->format('j') . ' de ' . $meses[(int) $inicio->format('n')] . ' del ' . $inicio->format('Y');
        }
        // Caso 2: Curso sabatino
        if ($modalidad_nombre && stripos($modalidad_nombre, 'sabatino') !== false) {
            $sabados = [];
            $actual = clone $inicio;
            // Encontrar el primer sábado (día 6)
            while ($actual->format('w') != 6 && $actual <= $fin) {
                $actual->add(new DateInterval('P1D'));
            }
            // Agregar todos los sábados hasta la fecha fin
            while ($actual <= $fin) {
                $sabados[] = clone $actual;
                $actual->add(new DateInterval('P7D')); // Siguiente sábado
            }
            if (empty($sabados)) {
                return $inicio->format('j') . ' de ' . $meses[(int) $inicio->format('n')] . ' del ' . $inicio->format('Y');
            }
            $dias = array_map(function ($s) {
                return $s->format('j');
            }, $sabados);
            $mes = $meses[(int) $sabados[0]->format('n')];
            $año = $sabados[0]->format('Y');
            return implode(', ', $dias) . ' de ' . $mes . ' del ' . $año;
        }
        // Caso 3: Curso regular o corto (múltiples días)
        $todosLosDias = [];
        $actual = clone $inicio;
        while ($actual <= $fin) {
            $todosLosDias[] = clone $actual;
            $actual->add(new DateInterval('P1D'));
        }
        // Si es el mismo mes y año
        if ($inicio->format('n') == $fin->format('n') && $inicio->format('Y') == $fin->format('Y')) {
            // Si son solo 2 días, usar "y"
            if (count($todosLosDias) == 2) {
                $diaInicio = $todosLosDias[0]->format('j');
                $diaFin = $todosLosDias[1]->format('j');
                $mes = $meses[(int) $inicio->format('n')];
                $año = $inicio->format('Y');
                return $diaInicio . ' y ' . $diaFin . ' de ' . $mes . ' del ' . $año;
            }
            // Si son más de 2 días, listar todos
            else {
                $dias = array_map(function ($d) {
                    return $d->format('j');
                }, $todosLosDias);
                $mes = $meses[(int) $inicio->format('n')];
                $año = $inicio->format('Y');
                return implode(', ', $dias) . ' de ' . $mes . ' del ' . $año;
            }
        }
        // Si cruza meses o años (caso complejo)
        $diasInicio = array_filter($todosLosDias, function ($d) use ($inicio) {
            return $d->format('n') == $inicio->format('n') && $d->format('Y') == $inicio->format('Y');
        });
        $diasFin = array_filter($todosLosDias, function ($d) use ($fin) {
            return $d->format('n') == $fin->format('n') && $d->format('Y') == $fin->format('Y');
        });
        $diasInicioStr = implode(', ', array_map(function ($d) {
            return $d->format('j');
        }, $diasInicio));
        $diasFinStr = implode(', ', array_map(function ($d) {
            return $d->format('j');
        }, $diasFin));
        $mesInicio = $meses[(int) $inicio->format('n')];
        $mesFin = $meses[(int) $fin->format('n')];
        $año = $inicio->format('Y');
        if ($inicio->format('Y') == $fin->format('Y')) {
            if (!empty($diasFin)) {
                return $diasInicioStr . ' de ' . $mesInicio . ' y ' . $diasFinStr . ' de ' . $mesFin . ' del ' . $año;
            } else {
                return $diasInicioStr . ' de ' . $mesInicio . ' del ' . $año;
            }
        } else {
            return $diasInicioStr . ' de ' . $mesInicio . ' del ' . $inicio->format('Y') . ' y ' . $diasFinStr . ' de ' . $mesFin . ' del ' . $fin->format('Y');
        }
    }
    $cursos = $database->select(
        "TBL_CUSTOM_CALER_LEAD_CURSOS",
        [
            "[>]TBL_CUSTOM_CALER_CURSOS" => ["ID_CURSO" => "ID"],
            "[>]TBL_CUSTOM_CALER_FECHAS" => ["ID_FECHA" => "ID"],
            "[>]TBL_CUSTOM_CALER_HORARIOS" => ["TBL_CUSTOM_CALER_FECHAS.ID_HORARIOS" => "ID"],
            "[>]TBL_CUSTOM_CALER_MODALIDADES" => ["TBL_CUSTOM_CALER_HORARIOS.ID_MODALIDAD" => "ID"]
        ],
        [
            "TBL_CUSTOM_CALER_LEAD_CURSOS.ID(id_lead_curso)",
            "TBL_CUSTOM_CALER_CURSOS.ID(id_curso)",
            "TBL_CUSTOM_CALER_CURSOS.NOMBRE",
            "TBL_CUSTOM_CALER_CURSOS.DESCRIPCION",
            "TBL_CUSTOM_CALER_CURSOS.DURACION_HORAS",
            "TBL_CUSTOM_CALER_CURSOS.COSTO",
            "TBL_CUSTOM_CALER_LEAD_CURSOS.STATUS",
            "TBL_CUSTOM_CALER_LEAD_CURSOS.FECHA_CREACION(fechaRegistro)",
            "TBL_CUSTOM_CALER_FECHAS.FECHA_INICIO(fecha_curso)",
            "TBL_CUSTOM_CALER_FECHAS.FECHA_FIN(fecha_fin)",
            "TBL_CUSTOM_CALER_MODALIDADES.NOMBRE(MODALIDAD_NOMBRE)"
        ],
        [
            "AND" => [
                "TBL_CUSTOM_CALER_LEAD_CURSOS.ID_LEAD" => $id,
                "TBL_CUSTOM_CALER_LEAD_CURSOS.ID_INSTANCIA" => $INSTANCIA,
                "TBL_CUSTOM_CALER_LEAD_CURSOS.ARCHIVADO" => 0
            ]
        ]
    );
    $error_info = $database->error();
    if ($error_info[2]) {
        error_handler("BDC-000002", $error_info[2], "CONSULTA SQL", 500);
        return;
    }
    if (empty($cursos)) {
        echo json_encode([
            "response" => "success",
            "data" => []
        ]);
        return;
    }
    // Para cada curso, obtener la fecha de próximo contacto
    foreach ($cursos as &$curso) {
        // Obtener próxima fecha de contacto
        $proximo_contacto = $database->get(
            "TBL_CUSTOM_CALER_SEGUIMIENTO_CURSOS",
            ["FECHA_PROXIMO_CONTACTO"],
            [
                "AND" => [
                    "ID_LEAD_CURSOS" => $curso['id_lead_curso'],
                    "ARCHIVADO" => 0,
                    "FECHA_PROXIMO_CONTACTO[!]" => null,
                    "FECHA_PROXIMO_CONTACTO[>]" => date('Y-m-d H:i:s')
                ],
                "ORDER" => ["FECHA_PROXIMO_CONTACTO" => "ASC"]
            ]
        );
        $curso['seguimientos'] = 0;
        $curso['ultimoSeguimiento'] = "N/A";
        $curso['fechaCurso'] = formatearFechaCursoBackend($curso['fecha_curso'], $curso['fecha_fin'], $curso['MODALIDAD_NOMBRE']);
        $curso['proximoContacto'] = $proximo_contacto['FECHA_PROXIMO_CONTACTO'] ?? null;
        unset($curso['fecha_curso']);
        unset($curso['fecha_fin']);
    }
    echo json_encode([
        "response" => "success",
        "data" => $cursos
    ]);
}, $entidad . "get_cursos_lead");

// ===== POST - AGREGAR CURSO A UN LEAD =======================================
$router->map('POST', "$entidad/leads/[i:id_lead]/cursos", function ($id_lead) {
    header('Content-Type: application/json');
    global $database, $INSTANCIA, $USUARIO;

    $data = json_decode(file_get_contents("php://input"), true);
    $id_curso = $data["ID_CURSO"];
    $id_fecha = $data["ID_FECHA"];
    $status = $data["STATUS"] ?? "Nuevo";

    if (empty($id_curso)) {
        error_handler("NDC-000001", "Falta el ID del curso", "Parámetros faltantes", 400);
        return;
    }

    if (empty($id_fecha)) {
        error_handler("NDC-000001", "Falta el ID de la fecha", "Parámetros faltantes", 400);
        return;
    }

    // Obtener información de la fecha seleccionada
    $fecha_info = $database->get("TBL_CUSTOM_CALER_FECHAS", "*", [
        "ID" => $id_fecha,
        "ID_CURSO" => $id_curso,
        "ID_INSTANCIA" => $INSTANCIA,
        "ARCHIVADO" => 0
    ]);

    // Verificar que el lead existe
    $lead_exists = $database->has("TBL_CUSTOM_CALER_LEADS", [
        "AND" => [
            "ID" => $id_lead,
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0
        ]
    ]);

    if (!$lead_exists) {
        error_handler("NDC-000002", "El lead no existe", "Datos no encontrados", 404);
        return;
    }

    // Verificar que el curso existe
    $curso_exists = $database->has("TBL_CUSTOM_CALER_CURSOS", [
        "AND" => [
            "ID" => $id_curso,
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0
        ]
    ]);

    if (!$curso_exists) {
        error_handler("NDC-000002", "El curso no existe", "Datos no encontrados", 404);
        return;
    }

    if (!$fecha_info) {
        error_handler("NDC-000003", "La fecha no existe o no pertenece al curso", "Datos no encontrados", 404);
        return;
    }

    // Verificar que no existe ya esta combinación curso-fecha para este lead
    $relacion_exists = $database->has("TBL_CUSTOM_CALER_LEAD_CURSOS", [
        "AND" => [
            "ID_LEAD" => $id_lead,
            "ID_CURSO" => $id_curso,
            "ID_FECHA" => $id_fecha,
            "ARCHIVADO" => 0
        ]
    ]);

    if ($relacion_exists) {
        error_handler("NDC-000004", "Este curso ya está registrado para esta fecha", "Datos duplicados", 400);
        return;
    }

    $database->insert(
        "TBL_CUSTOM_CALER_LEAD_CURSOS",
        [
            "ID_LEAD" => $id_lead,
            "ID_CURSO" => $id_curso,
            "ID_FECHA" => $id_fecha,
            "STATUS" => $status,
            "ID_INSTANCIA" => $INSTANCIA,
            "USUARIO_CREACION" => $USUARIO,
            "USUARIO_ACTUALIZACION" => $USUARIO,
            "ARCHIVADO" => 0
        ]
    );

    $error_info = $database->error();
    if ($error_info[2]) {
        error_handler("BDC-000002", $error_info[2], "CONSULTA SQL", 500);
        return;
    }

    http_response_code(201);
    $response = [
        "response" => "success",
        "data" => "Curso agregado al lead exitosamente!"
    ];

    echo json_encode($response);
}, $entidad . "add_course_to_lead");

// ===== GET - OBTENER SEGUIMIENTOS DE LEAD Y CURSO ==========================
$router->map('GET', "$entidad/obtener_seguimientos", function () {
    header('Content-Type: application/json');
    global $database;

    if (!isset($_GET['id']) || !isset($_GET['curso'])) {
        http_response_code(400);
        echo json_encode([
            "response" => "error",
            "message" => "Faltan parámetros: id (ID del lead) y curso (ID del curso)"
        ]);
        exit;
    }

    $idLead = (int) $_GET['id'];
    $idCurso = (int) $_GET['curso'];

    try {
        $seguimientos = $database->select(
            "TBL_CUSTOM_CALER_SEGUIMIENTO_CURSOS(sc)",
            "TBL_CUSTOM_CALER_LEAD_CURSOS(lc)",
            [
                "sc.ID",
                "sc.ID_LEAD",
                "sc.ID_LEAD_CURSOS",
                "sc.FECHA_ULTIMO_CONTACTO",
                "sc.FECHA_PROXIMO_CONTACTO",
                "sc.RESPONSABLE",
                "sc.NOTAS",
                "sc.ESTADO",
                "sc.FECHA_CREACION",
                "sc.FECHA_ACTUALIZACION",
                "lc.ID_LEAD",
                "lc.ID_CURSO"
            ],
            [
                "AND" => [
                    "sc.ARCHIVADO" => 0,
                    "lc.ID_LEAD" => $idLead,   // filtramos por lead
                    "lc.ID_CURSO" => $idCurso   // filtramos por curso
                ],
                "ORDER" => ["sc.FECHA_CREACION" => "ASC"]
            ]
        );

        http_response_code(200);
        echo json_encode([
            "response" => "success",
            "data" => $seguimientos
        ]);

    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            "response" => "error",
            "message" => "Error al obtener seguimientos",
            "error" => $e->getMessage()
        ]);
    }
});

// ===== GET - OBTENER SEGUIMIENTOS DE CURSOS =======================================
$router->map('GET', "$entidad/seguimientos/[i:id]", function ($id) {
    header('Content-Type: application/json');
    global $database;

    // Traer seguimientos vinculados al lead
    $seguimientos = $database->select(
        "TBL_CUSTOM_CALER_SEGUIMIENTO_CURSOS",
        [
            "[>]TBL_CUSTOM_CALER_LEAD_CURSOS" => ["ID_LEAD_CURSOS" => "ID"],
            "[>]TBL_CUSTOM_CALER_CURSOS" => ["TBL_CUSTOM_CALER_LEAD_CURSOS.ID_CURSO" => "ID"]
        ],
        [
            "TBL_CUSTOM_CALER_SEGUIMIENTO_CURSOS.ID",
            "TBL_CUSTOM_CALER_SEGUIMIENTO_CURSOS.ID_LEAD_CURSOS",
            "TBL_CUSTOM_CALER_CURSOS.NOMBRE(curso_nombre)",
            "TBL_CUSTOM_CALER_SEGUIMIENTO_CURSOS.FECHA_ULTIMO_CONTACTO",
            "TBL_CUSTOM_CALER_SEGUIMIENTO_CURSOS.FECHA_PROXIMO_CONTACTO",
            "TBL_CUSTOM_CALER_SEGUIMIENTO_CURSOS.RESPONSABLE",
            "TBL_CUSTOM_CALER_SEGUIMIENTO_CURSOS.NOTAS",
            "TBL_CUSTOM_CALER_SEGUIMIENTO_CURSOS.ESTADO",
            "TBL_CUSTOM_CALER_SEGUIMIENTO_CURSOS.FECHA_CREACION",
            "TBL_CUSTOM_CALER_SEGUIMIENTO_CURSOS.FECHA_ACTUALIZACION"
        ],
        [
            "AND" => [
                "TBL_CUSTOM_CALER_SEGUIMIENTO_CURSOS.ID_LEAD_CURSOS" => $id,
                "TBL_CUSTOM_CALER_SEGUIMIENTO_CURSOS.ARCHIVADO" => 0
            ],
            "ORDER" => ["TBL_CUSTOM_CALER_SEGUIMIENTO_CURSOS.FECHA_CREACION" => "DESC"]
        ]
    );

    $error_info = $database->error();
    if ($error_info[2]) {
        error_handler("BDC-000003", $error_info[2], "CONSULTA SQL", 500);
        return;
    }

    if (empty($seguimientos)) {
        error_handler("NDC-000003", "No se encontraron seguimientos", "Datos no encontrados", 404);
        return;
    }

    $response = [
        "response" => "success",
        "data" => $seguimientos
    ];

    echo json_encode($response);
}, $entidad . "get_all_seguimientos");


// ===== POST - AGREGAR SEGUIMIENTO DE LEAD CURSOS ==========================
$router->map('POST', "$entidad/crear_seguimiento", function () {
    header('Content-Type: application/json');
    global $database, $USUARIO;

    if (!isset($_GET['id'])) {
        http_response_code(400);
        echo json_encode([
            "response" => "error",
            "message" => "Falta el parámetro id (ID del lead curso)"
        ]);
        exit;
    }

    $id_lead_CURSO = (int) $_GET['id'];

    $input = json_decode(file_get_contents("php://input"), true);

    if (!$input || !isset($input['responsable'])) {
        http_response_code(400);
        echo json_encode([
            "response" => "error",
            "message" => "Faltan parámetros requeridos: responsable"
        ]);
        exit;
    }

    // Obtener nombre del usuario autenticado
    $usuarioInfo = $database->get("TBL_SUPERADMIN_USUARIOS", "NOMBRE", ["ID" => $USUARIO]);

    $data = [
        "ID_LEAD_CURSOS" => $id_lead_CURSO,
        "FECHA_ULTIMO_CONTACTO" => $input['fecha_ultimo_contacto'] ?? null,
        "FECHA_PROXIMO_CONTACTO" => $input['fecha_proximo_contacto'] ?? null,
        "RESPONSABLE" => $usuarioInfo,
        "NOTAS" => $input['notas'] ?? null,
        "ESTADO" => $input['estado'] ?? "Pendiente",
        "ARCHIVADO" => 0,
        "USUARIO_CREACION" => $USUARIO,
        "USUARIO_ACTUALIZACION" => $USUARIO,
        "FECHA_CREACION" => date("Y-m-d H:i:s"),
    ];

    try {
        // Insertar nuevo seguimiento
        $database->insert("TBL_CUSTOM_CALER_SEGUIMIENTO_CURSOS", $data);
        $idInsertado = $database->id();

        if (!empty($input['estado'])) {
            $database->update("TBL_CUSTOM_CALER_LEAD_CURSOS", [
                "STATUS" => $input['estado']
            ], [
                "ID" => $id_lead_CURSO
            ]);
        }

        http_response_code(201);
        echo json_encode([
            "response" => "success",
            "message" => "Seguimiento creado correctamente y estado del curso actualizado",
            "id" => $idInsertado
        ]);

    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            "response" => "error",
            "message" => "Error al crear el seguimiento",
            "error" => $e->getMessage()
        ]);
    }
}, "calers_post_crear_seguimiento");

// ===== DELETE - ELIMINAR SEGUIMIENTOS ==========================
$router->map('DELETE', "$entidad/delete_seguimientos/[i:id]", function ($id) {
    header('Content-Type: application/json');
    global $database, $USUARIO;

    try {
        // Actualizamos el seguimiento a "archivado"
        $updateData = ["ARCHIVADO" => 1, "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")];
        if (isset($USUARIO)) {
            $updateData['USUARIO_ACTUALIZACION'] = $USUARIO;
        }

        $data = $database->update(
            "TBL_CUSTOM_CALER_SEGUIMIENTO_CURSOS",
            ["ARCHIVADO" => 1, "USUARIO_ACTUALIZACION" => $USUARIO],
            ["ID" => $id]
        );

        $error_info = $database->error();
        if ($error_info[2]) {
            http_response_code(500);
            echo json_encode([
                "response" => "error",
                "message" => "Error en la base de datos",
                "error" => $error_info[2]
            ]);
            return;
        }

        if ($data->rowCount() === 0) {
            http_response_code(404);
            echo json_encode([
                "response" => "error",
                "message" => "No se encontró el seguimiento con ID $id"
            ]);
            return;
        }

        echo json_encode([
            "response" => "success",
            "message" => "Seguimiento eliminado correctamente",
            "id" => $id
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            "response" => "error",
            "message" => "Error al eliminar el seguimiento",
            "error" => $e->getMessage()
        ]);
    }
}, $entidad . "_delete_seguimiento");

// ===== PUT - EDITAR SEGUIMIENTO DE LEAD CURSOS ==========================
$router->map('PUT', "$entidad/seguimiento/[i:id]", function ($id) {
    header('Content-Type: application/json');
    global $database, $USUARIO;

    $input = json_decode(file_get_contents("php://input"), true);

    if (!$input) {
        http_response_code(400);
        echo json_encode([
            "response" => "error",
            "message" => "No se recibieron datos para actualizar"
        ]);
        exit;
    }

    $usuarioInfo = $database->get("TBL_SUPERADMIN_USUARIOS", "NOMBRE", ["ID" => $USUARIO]);
    // Construcción de datos a actualizar
    $data = [
        "FECHA_ULTIMO_CONTACTO" => $input['fecha_ultimo_contacto'] ?? null,
        "FECHA_PROXIMO_CONTACTO" => $input['fecha_proximo_contacto'] ?? null,
        "RESPONSABLE" => $usuarioInfo,
        "NOTAS" => $input['notas'] ?? null,
        "ESTADO" => $input['estado'] ?? null,
        "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s"),
        "USUARIO_ACTUALIZACION" => $USUARIO
    ];

    try {
        $usuarioInfo = $database->get("TBL_SUPERADMIN_USUARIOS", "NOMBRE", ["ID" => $USUARIO]);

        $dataSeguimiento = [
            "FECHA_ULTIMO_CONTACTO" => $input['fecha_ultimo_contacto'] ?? null,
            "FECHA_PROXIMO_CONTACTO" => $input['fecha_proximo_contacto'] ?? null,
            "RESPONSABLE" => $usuarioInfo,
            "NOTAS" => $input['notas'] ?? null,
            "USUARIO_ACTUALIZACION" => $USUARIO
        ];

        // Actualizar el seguimiento
        $affected = $database->update("TBL_CUSTOM_CALER_SEGUIMIENTO_CURSOS", $dataSeguimiento, [
            "ID" => $id
        ]);

        // Verificar si hay datos para actualizar el estado del curso
        if (!empty($input['status']) && !empty($input['id_lead_curso'])) {
            $idLeadCurso = $input['id_lead_curso'];
            $fechaActual = $input['fecha_ultimo_contacto'] ?? null;

            // Obtener la fecha más reciente de último contacto de todos los seguimientos del curso
            $fechaMasReciente = $database->max("TBL_CUSTOM_CALER_SEGUIMIENTO_CURSOS", "FECHA_ULTIMO_CONTACTO", [
                "ID_LEAD_CURSOS" => $idLeadCurso
            ]);

            // Solo actualizar el estado del curso si este seguimiento es el más reciente
            if ($fechaActual === $fechaMasReciente) {
                $database->update("TBL_CUSTOM_CALER_LEAD_CURSOS", [
                    "STATUS" => $input['status'],
                    "USUARIO_ACTUALIZACION" => $USUARIO
                ], [
                    "ID" => $idLeadCurso
                ]);
            }
        }

        // 🔹 Respuesta según resultado
        if ($affected->rowCount() > 0) {
            echo json_encode([
                "response" => "success",
                "message" => "Seguimiento actualizado correctamente"
            ]);
        } else {
            http_response_code(404);
            echo json_encode([
                "response" => "error",
                "message" => "No se encontró el seguimiento con ID $id"
            ]);
        }
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            "response" => "error",
            "message" => "Error al actualizar el seguimiento",
            "error" => $e->getMessage()
        ]);
    }
}, "calers_put_editar_seguimiento");

// ===== GET - OBTENER COMENTARIOS DE LEAD ESPECIFICO PARA AGENDA =======================================
$router->map('GET', "$entidad/obtener_comentarios", function () {
    header('Content-Type: application/json');
    global $database, $INSTANCIA;

    $id_lead = $_GET['id'];

    $leads = $database->select(
        "TBL_CUSTOM_CALER_COMENTARIOS",
        [
            "[>]TBL_CUSTOM_CALER_LEADS" => ["ID_LEAD" => "ID"]
        ],
        [
            "TBL_CUSTOM_CALER_COMENTARIOS.ID",
            "TBL_CUSTOM_CALER_COMENTARIOS.ID_LEAD",
            "TBL_CUSTOM_CALER_COMENTARIOS.FECHA",
            "TBL_CUSTOM_CALER_COMENTARIOS.COMENTARIO",
            "TBL_CUSTOM_CALER_COMENTARIOS.FECHA_CREACION",
            "TBL_CUSTOM_CALER_COMENTARIOS.STATUS"
        ],
        [
            "TBL_CUSTOM_CALER_COMENTARIOS.ID_LEAD" => $id_lead,
            "TBL_CUSTOM_CALER_COMENTARIOS.ARCHIVADO" => 0
        ]
    );

    $error_info = $database->error();
    if ($error_info[2]) {
        error_handler("BDC-000002", $error_info[2], "CONSULTA SQL", 500);
        return;
    }

    if (empty($leads)) {
        error_handler("NDC-000002", "No se encontraron comentarios", "Datos no encontrados", 404);
        return;
    }

    $response = [
        "response" => "success",
        "data" => $leads
    ];

    echo json_encode($response);
}, $entidad . "get_all_comentarios");

// ===== POST - AGREGAR COMENTARIO PARA AGENDA =======================================
$router->map('POST', "$entidad/insert_comentario/", function () {

    header('Content-Type: application/json');
    global $database, $INSTANCIA, $USUARIO;

    $data = json_decode(file_get_contents('php://input'), true);

    if (!isset($data['ID_LEAD']) || !isset($data['ID_USUARIO']) || !isset($data['COMENTARIO'])) {
        echo json_encode(['response' => 'error', 'message' => 'Faltan campos obligatorios: ID_LEAD, ID_USUARIO, COMENTARIO']);
        return;
    }

    $ID_LEAD = (int) $data['ID_LEAD'];
    $ID_USUARIO = (int) $data['ID_USUARIO'];
    $COMENTARIO = trim($data['COMENTARIO']);
    $USUARIO_CREACION = $data['USUARIO_CREACION'];

    if ($COMENTARIO === '') {
        echo json_encode(['response' => 'error', 'message' => 'El comentario no puede estar vacío']);
        return;
    }

    $insertData = [
        'ID_INSTANCIA' => $INSTANCIA,
        'ID_LEAD' => $ID_LEAD,
        'FECHA' => date('Y-m-d H:i:s'),
        'ID_USUARIO' => $ID_USUARIO,
        'COMENTARIO' => $COMENTARIO,
        'STATUS' => $data['STATUS'] ?? 'Por hacer',
        'ARCHIVADO' => 0,
        'USUARIO_CREACION' => $USUARIO,
        'USUARIO_ACTUALIZACION' => $USUARIO
    ];

    $inserted = $database->insert('TBL_CUSTOM_CALER_COMENTARIOS', $insertData);

    $error_info = $database->error();
    if ($error_info[2]) {
        echo json_encode(['response' => 'error', 'message' => 'Hubo un problema al agregar el comentario', 'details' => $error_info[2]]);
        return;
    }

    echo json_encode(['response' => 'success', 'message' => 'Comentario agregado correctamente', 'id' => $database->id()]);

}, $entidad . "insert_comentarios");


// ===== POST - ARCHIVAR COMENTARIO =======================================
$router->map('POST', "$entidad/archivar_comentario/", function () {

    $data = json_decode(file_get_contents('php://input'), true);

    if (!isset($data['ID'])) {
        echo json_encode(['response' => 'error', 'message' => 'Falta el ID del comentario']);
        return;
    }

    $ID = $data['ID'];

    global $database, $USUARIO;

    $updated = $database->update('TBL_CUSTOM_CALER_COMENTARIOS', [
        'ARCHIVADO' => 1,
        'USUARIO_ACTUALIZACION' => $USUARIO
    ], [
        'ID' => $ID
    ]);

    if ($updated->rowCount() > 0) {
        echo json_encode(['response' => 'success', 'message' => 'Comentario archivado correctamente']);
    } else {
        $error_info = $database->error();
        echo json_encode(['response' => 'error', 'message' => 'No se pudo archivar el comentario', 'details' => $error_info[2]]);
    }

}, $entidad . "archivar_comentario");

// ===== POST - CAMBIAR STATUS DE COMENTARIO =======================================
$router->map('POST', "$entidad/update_status_comentario/", function () {

    $data = json_decode(file_get_contents('php://input'), true);

    if (!isset($data['ID']) || !isset($data['STATUS'])) {
        echo json_encode(['response' => 'error', 'message' => 'Faltan datos']);
        return;
    }

    $ID = $data['ID'];
    $STATUS = $data['STATUS'];

    global $database, $USUARIO;

    $updated = $database->update('TBL_CUSTOM_CALER_COMENTARIOS', [
        'STATUS' => $STATUS,
        'USUARIO_ACTUALIZACION' => $USUARIO
    ], [
        'ID' => $ID
    ]);

    if ($updated->rowCount() > 0) {
        echo json_encode(['response' => 'success', 'message' => 'Status actualizado']);
    } else {
        echo json_encode(['response' => 'error', 'message' => 'No se pudo actualizar']);
    }

}, $entidad . "update_status_comentario");


/******************************************************************************
================= VISTA DEL TAB DE COTIZACIONES EN LEADS ======================
******************************************************************************/

// ===== GET - OBTENER COTIZACIONES PARA  =======================================
$router->map('GET', "$entidad/cotizaciones/[i:id]", function ($id) {
    header('Content-Type: application/json');
    global $database, $INSTANCIA;

    $cursos = $database->select(
        "TBL_CUSTOM_CALER_COTIZACIONES",
        [
            "[>]TBL_CUSTOM_CALER_FECHAS" => ["ID_FECHA" => "ID"],  // JOIN con fechas
            "[>]TBL_CUSTOM_CALER_CURSOS" => ["TBL_CUSTOM_CALER_FECHAS.ID_CURSO" => "ID"]  // JOIN con cursos
        ],
        [
            "TBL_CUSTOM_CALER_COTIZACIONES.ID",
            "TBL_CUSTOM_CALER_COTIZACIONES.ID_LEAD",
            "TBL_CUSTOM_CALER_CURSOS.NOMBRE",
            "TBL_CUSTOM_CALER_COTIZACIONES.CANTIDAD_PARTICIPANTES",
            "TBL_CUSTOM_CALER_COTIZACIONES.SUBTOTAL",
            "TBL_CUSTOM_CALER_COTIZACIONES.DESCUENTO",
            "TBL_CUSTOM_CALER_COTIZACIONES.TOTAL",
            "TBL_CUSTOM_CALER_COTIZACIONES.ESTATUS",
            "TBL_CUSTOM_CALER_COTIZACIONES.ARCHIVO_PDF",
            "TBL_CUSTOM_CALER_COTIZACIONES.MODALIDAD",
            "TBL_CUSTOM_CALER_COTIZACIONES.PAGO_ANTICIPADO",
            "TBL_CUSTOM_CALER_COTIZACIONES.VALIDEZ_COTIZACION",
            "TBL_CUSTOM_CALER_COTIZACIONES.TIPO_COTIZACION",
            "TBL_CUSTOM_CALER_COTIZACIONES.FECHA_CREACION",
            "TBL_CUSTOM_CALER_COTIZACIONES.CLAVE"
        ],
        [
            "AND" => [
                "TBL_CUSTOM_CALER_COTIZACIONES.ID_LEAD" => $id,
                //"TBL_CUSTOM_CALER_CURSOS.ARCHIVADO" => 0,
                "TBL_CUSTOM_CALER_COTIZACIONES.ARCHIVADO" => 0
            ]
        ]
    );

    $error_info = $database->error();
    if ($error_info[2]) {
        error_handler("BDC-000002", $error_info[2], "CONSULTA SQL", 500);
        return;
    }

    if (empty($cursos)) {
        error_handler("NDC-000002", "No se encontraron cotizaciones", "Datos no encontrados", 404);
        return;
    }

    $response = [
        "response" => "success",
        "data" => $cursos
    ];

    echo json_encode($response);
}, $entidad . "get_all_cotizaciones");

//================ GET - OBTENER TODAS LAS COTIZACIONES SEGUN STATUS, FILTRO, BUSQUEDA Y PAGINACION ==================================
$router->map('GET', "$entidad/obtener-cotizaciones", function () {
    header('Content-Type: application/json');
    global $database;

    $estatus = isset($_GET['estatus']) && $_GET['estatus'] !== '' ? ucfirst(strtolower($_GET['estatus'])) : null;
    $modalidad = isset($_GET['modalidad']) && $_GET['modalidad'] !== '' ? $_GET['modalidad'] : null;
    $busqueda = isset($_GET['busqueda']) ? trim($_GET['busqueda']) : '';
    $pagina = isset($_GET['pagina']) ? max(1, intval($_GET['pagina'])) : 1;
    $limite = isset($_GET['limite']) ? intval($_GET['limite']) : 13;
    $offset = ($pagina - 1) * $limite;

    $condiciones = [
        "TBL_CUSTOM_CALER_COTIZACIONES.ARCHIVADO" => 0
    ];

    if ($estatus)
        $condiciones["TBL_CUSTOM_CALER_COTIZACIONES.ESTATUS"] = $estatus;
    if ($modalidad)
        $condiciones["TBL_CUSTOM_CALER_COTIZACIONES.MODALIDAD"] = $modalidad;

    if ($busqueda) {
        $condiciones["OR"] = [
            "TBL_CUSTOM_CALER_COTIZACIONES.ID[~]" => $busqueda,
            "TBL_CUSTOM_CALER_COTIZACIONES.CLAVE[~]" => $busqueda,
            "TBL_CUSTOM_CALER_CURSOS.NOMBRE[~]" => $busqueda
        ];
    }

    $total_registros = $database->count(
        "TBL_CUSTOM_CALER_COTIZACIONES",
        [
            "[>]TBL_CUSTOM_CALER_FECHAS" => ["ID_FECHA" => "ID"],
            "[>]TBL_CUSTOM_CALER_CURSOS" => ["TBL_CUSTOM_CALER_FECHAS.ID_CURSO" => "ID"]
        ],
        "TBL_CUSTOM_CALER_COTIZACIONES.ID",
        ["AND" => $condiciones]
    );

    $subquery = $database->select(
        "TBL_CUSTOM_CALER_COTIZACIONES",
        "MAX(ID)",
        [
            "ARCHIVADO" => 0,
            "GROUP" => "CLAVE"
        ]
    );

    $cotizaciones = $database->select(
        "TBL_CUSTOM_CALER_COTIZACIONES",
        [
            "[>]TBL_CUSTOM_CALER_FECHAS" => ["ID_FECHA" => "ID"],
            "[>]TBL_CUSTOM_CALER_CURSOS" => ["TBL_CUSTOM_CALER_FECHAS.ID_CURSO" => "ID"],
            "[>]TBL_CUSTOM_CALER_LEADS" => ["ID_LEAD" => "ID"]
        ],
        [
            "TBL_CUSTOM_CALER_COTIZACIONES.ID",
            "TBL_CUSTOM_CALER_COTIZACIONES.CLAVE",
            "TBL_CUSTOM_CALER_COTIZACIONES.ID_LEAD",
            "TBL_CUSTOM_CALER_COTIZACIONES.ID_FECHA",
            "TBL_CUSTOM_CALER_CURSOS.ID(ID_CURSO)",
            "TBL_CUSTOM_CALER_CURSOS.NOMBRE(NOMBRE_CURSO)",
            "TBL_CUSTOM_CALER_CURSOS.DURACION_HORAS(HORAS)",
            "TBL_CUSTOM_CALER_CURSOS.COSTO(PRECIO_CURSO)",
            "TBL_CUSTOM_CALER_COTIZACIONES.CANTIDAD_PARTICIPANTES",
            "TBL_CUSTOM_CALER_COTIZACIONES.SUBTOTAL",
            "TBL_CUSTOM_CALER_COTIZACIONES.DESCUENTO",
            "TBL_CUSTOM_CALER_COTIZACIONES.TOTAL",
            "TBL_CUSTOM_CALER_COTIZACIONES.ESTATUS",
            "TBL_CUSTOM_CALER_COTIZACIONES.ARCHIVO_PDF",
            "TBL_CUSTOM_CALER_COTIZACIONES.MODALIDAD",
            "TBL_CUSTOM_CALER_COTIZACIONES.PAGO_ANTICIPADO",
            "TBL_CUSTOM_CALER_COTIZACIONES.TIPO_CLIENTE",
            "TBL_CUSTOM_CALER_COTIZACIONES.TIPO_COTIZACION",
            "TBL_CUSTOM_CALER_COTIZACIONES.VALIDEZ_COTIZACION",
            "TBL_CUSTOM_CALER_COTIZACIONES.FECHA_CREACION",
            "TBL_CUSTOM_CALER_FECHAS.FECHA_INICIO(FECHA_CURSO)",
            "TBL_CUSTOM_CALER_LEADS.NOMBRE(NOMBRE_LEAD)",
            "TBL_CUSTOM_CALER_LEADS.EMAIL(EMAIL_LEAD)",
            "TBL_CUSTOM_CALER_LEADS.TELEFONO(TELEFONO_LEAD)"
        ],
        [
            "AND" => $condiciones,
            "ORDER" => ["TBL_CUSTOM_CALER_COTIZACIONES.FECHA_CREACION" => "DESC"],
            "LIMIT" => [$offset, $limite]
        ]
    );

    $clavesVistas = [];
    $cotizacionesUnicas = [];

    foreach ($cotizaciones as $c) {
        if ($c['CLAVE'] && !in_array($c['CLAVE'], $clavesVistas)) {
            $cotizacionesUnicas[] = $c;
            $clavesVistas[] = $c['CLAVE'];
        } elseif (!$c['CLAVE']) {
            $cotizacionesUnicas[] = $c;
        }
    }

    $cotizacionesUnicas = array_slice($cotizacionesUnicas, 0, $limite);

    if ($database->error()[2]) {
        error_handler("BDC-000002", $database->error()[2], "CONSULTA SQL", 500);
        return;
    }

    echo json_encode([
        "response" => "success",
        "data" => $cotizaciones,
        "total_registros" => $total_registros,
        "pagina_actual" => $pagina,
        "total_paginas" => ceil($total_registros / $limite)
    ]);

}, $entidad . "obtener_cotizaciones");

//================ OBTENER TODODS LOS CURSOS PARA COTIZAR EL CURSO ==================================
$router->map('GET', "$entidad/obtener_cursos", function () {
    header('Content-Type: application/json');
    global $database, $INSTANCIA;
    try {
        // Obtener todos los cursos activos
        $cursos = $database->select(
            "TBL_CUSTOM_CALER_CURSOS",
            ["ID", "NOMBRE", "COSTO"],
            ["ARCHIVADO" => 0]
        );
        $error_info = $database->error();
        if ($error_info[2]) {
            error_handler("BDC-000002", $error_info[2], "CONSULTA SQL", 500);
            return;
        }
        if (empty($cursos)) {
            error_handler("NDC-000002", "No se encontraron cursos", "Datos no encontrados", 404);
            return;
        }
        // Agregar fechas a cada curso
        foreach ($cursos as &$curso) {
            $fechas = $database->select(
                "TBL_CUSTOM_CALER_FECHAS",
                ["ID", "FECHA_INICIO", "FECHA_FIN"],
                [
                    "ID_CURSO" => $curso["ID"],
                    "ARCHIVADO" => 0  // ← Solo fechas activas
                ]
            );
            $curso["FECHAS"] = $fechas ?: [];
        }
        $response = [
            "response" => "success",
            "data" => $cursos
        ];
        echo json_encode($response);
    } catch (Exception $e) {
        error_handler("INT-000001", $e->getMessage(), "Error interno", 500);
    }
}, $entidad . "_get_all_cursos");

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

// ===== POST - ENVIAR CORREO COTIZACION INDIVIDUAL ==========================
$router->map('POST', "$entidad/cotizacion/enviar-correo-individual", function () {
    global $database, $mailjet, $mailjet_resources;

    header('Content-Type: application/json; charset=utf-8');

    $raw = file_get_contents("php://input");
    $body = json_decode($raw, true) ?: [];

    $idLead = isset($body['id_lead']) ? (int) $body['id_lead'] : 0;
    $clave = $body['clave'] ?? null;
    $cotizacion = $body['cotizacion'] ?? [];

    if ($idLead <= 0) {
        echo json_encode(['response' => 'error', 'message' => 'Parámetro inválido: id_lead debe ser > 0']);
        return;
    }

    $result = $database->action(function (Medoo $db) use ($idLead, $cotizacion, $mailjet, $mailjet_resources, $clave) {

        // Obtener datos del lead
        $lead = $db->get('TBL_CUSTOM_CALER_LEADS', ['NOMBRE', 'EMAIL'], ['ID' => $idLead]);
        if (!$lead || empty($lead['EMAIL'])) {
            return ['ok' => false, 'msg' => 'No se encontró el lead o no tiene correo registrado'];
        }

        $toEmail = $lead['EMAIL'];

        // Obtener datos del curso (opcional)
        $curso = $db->get('TBL_CUSTOM_CALER_CURSOS', ['NOMBRE', 'DURACION_HORAS'], [
            'NOMBRE' => $cotizacion['curso_nombre']
        ]);

        // Variables dinámicas para Mailjet
        $vars = [
            'nombre_lead' => $lead['NOMBRE'] ?? '',
            'curso_nombre' => $cotizacion['nombre_curso'] ?? ($curso['NOMBRE'] ?? ''),
            'hrs' => $cotizacion['horas'] ?? ($curso['DURACION_HORAS'] ?? 'N/A'),
            'fecha' => $cotizacion['fecha'] ?? '',
            'num_participantes' => $cotizacion['participantes'] ?? 1,
            'modalidad' => $cotizacion['modalidad'] ?? '',
            'tipo_cliente' => $cotizacion['tipo_cliente'] ?? 'Física',
            'desc_part' => $cotizacion['desc_part'] ?? 0,
            'anticipo' => $cotizacion['pago_anticipado'] ?? 'Sin anticipación',
            'remota_si_no' => (($cotizacion['modalidad'] ?? '') === 'Virtual') ? 'Sí' : 'No',
            'desc_total' => $cotizacion['desc_total'] ?? 0,
            'fecha_max_pago' => $cotizacion['fecha_max_pago'] ?? $cotizacion['fecha'] ?? '',
            'total_moral' => $cotizacion['total_moral'] ?? 0,
            'total_fisica' => $cotizacion['total_fisica'] ?? 0,
            'ahorro' => $cotizacion['ahorro'] ?? 0,
            'clave' => $clave ?? '',
        ];

        // Enviar correo usando el template de Mailjet (ID 7398023)
        try {
            $bodyMailjet = [
                'Messages' => [
                    [
                        'From' => ['Email' => 'noreplay@clevertechnology.com.mx', 'Name' => 'CALER'],
                        'To' => [['Email' => $toEmail]],
                        'TemplateID' => 7398023,  // <-- ID del template en Mailjet
                        'TemplateLanguage' => true,
                        'Subject' => 'Cotización individual realizada',
                        'Variables' => $vars
                    ]
                ]
            ];

            $response = $mailjet->post($mailjet_resources::$Email, ['body' => $bodyMailjet]);

            return [
                'ok' => true,
                'mailjet_status' => $response->getStatus(),
                'body' => $response->getBody()
            ];

        } catch (\Throwable $e) {
            return ['ok' => false, 'msg' => 'Error al enviar correo: ' . $e->getMessage()];
        }

    }, true);

    if (!$result || (isset($result['ok']) && !$result['ok'])) {
        echo json_encode([
            "response" => "error",
            "message" => $result['msg'] ?? 'Error al enviar cotización.',
            "debug" => $result
        ], JSON_UNESCAPED_UNICODE);
        return;
    }

    echo json_encode([
        "response" => "success",
        "message" => 'Correo enviado correctamente',
        "debug" => $result
    ], JSON_UNESCAPED_UNICODE);

}, $entidad . "_enviar_cotizacion_email_individual");

// ===== POST - ENVIAR CORREO COTIZACION MULTUPLES ==========================
$router->map('POST', "$entidad/cotizacion/enviar-correo-multiple", function () {
    global $database, $mailjet, $mailjet_resources;

    header('Content-Type: application/json; charset=utf-8');

    $raw = file_get_contents("php://input");
    $body = json_decode($raw, true) ?: [];

    $idLead = isset($body['id_lead']) ? (int) $body['id_lead'] : 0;
    $cotizacion = $body['cotizacion'] ?? [];
    $clave = $body['clave'] ?? null;


    if ($idLead <= 0 || !isset($cotizacion['resultados']) || !is_array($cotizacion['resultados'])) {
        echo json_encode(['response' => 'error', 'message' => 'Parámetros inválidos']);
        return;
    }

    // Detectar si se deben mostrar columnas
    $mostrarMoral = isset($cotizacion['mostrar_moral']) ? (bool) $cotizacion['mostrar_moral'] : true;
    $mostrarFisica = isset($cotizacion['mostrar_fisica']) ? (bool) $cotizacion['mostrar_fisica'] : true;

    $result = $database->action(function (Medoo $db) use ($idLead, $cotizacion, $mailjet, $mailjet_resources, $mostrarMoral, $mostrarFisica, $clave) {

        $lead = $db->get('TBL_CUSTOM_CALER_LEADS', ['NOMBRE', 'EMAIL'], ['ID' => $idLead]);
        if (!$lead || empty($lead['EMAIL'])) {
            return ['ok' => false, 'msg' => 'No se encontró el lead o no tiene correo registrado'];
        }

        $toEmail = $lead['EMAIL'];

        // Obtener ID_FECHA (prioridad) o curso_ID (fallback)
        $idFecha = isset($cotizacion['id_fecha']) ? (int) $cotizacion['id_fecha'] : 0;
        $cursoId = isset($cotizacion['curso_ID']) ? (int) $cotizacion['curso_ID'] : 0;

        // Si viene ID_FECHA, obtener el curso desde la tabla de fechas
        if ($idFecha > 0) {
            $fecha = $db->get('TBL_CUSTOM_CALER_FECHAS', ['ID_CURSO'], ['ID' => $idFecha]);
            if ($fecha) {
                $cursoId = $fecha['ID_CURSO'];
            }
        }

        $curso = $db->get('TBL_CUSTOM_CALER_CURSOS', ['NOMBRE', 'DURACION_HORAS'], ['ID' => $cursoId]);

        // =========================
        // Construir la tabla dinámica como HTML (estilo igual al individual)
        // =========================
        $tbody = '';
        foreach ($cotizacion['resultados'] as $r) {
            $num_participantes = (int) ($r['num_participantes'] ?? 0);
            $desc_part = (float) ($r['desc_part'] ?? 0);
            $anticipo = htmlspecialchars((string) ($r['anticipo'] ?? ''), ENT_QUOTES);
            $remota = htmlspecialchars((string) ($r['remota_si_no'] ?? ''), ENT_QUOTES);
            $desc_total = (float) ($r['desc_total'] ?? 0);
            $fecha_pago = htmlspecialchars((string) ($r['fecha_max_pago'] ?? ''), ENT_QUOTES);
            $total_moral = number_format((float) ($r['total_moral'] ?? 0), 2, '.', ' ');
            $total_fisica = number_format((float) ($r['total_fisica'] ?? 0), 2, '.', ' ');
            $ahorro = number_format((float) ($r['ahorro'] ?? 0), 2, '.', ' ');
            $clave = $clave ?? '';

            $tbody .= "
                <tr style='background-color:#ffffff;'>
                    <td style='border:1px solid #E5E8E4;padding:12px 8px;text-align:center;font-size:14px;color:#000000;'>{$num_participantes}</td>
                    <td style='border:1px solid #E5E8E4;padding:12px 8px;text-align:center;font-size:14px;color:#000000;'>{$desc_part}%</td>
                    <td style='border:1px solid #E5E8E4;padding:12px 8px;text-align:center;font-size:14px;color:#000000;'>{$anticipo}</td>
                    <td style='border:1px solid #E5E8E4;padding:12px 8px;text-align:center;font-size:14px;color:#000000;'>{$remota}</td>
                    <td style='border:1px solid #E5E8E4;padding:12px 8px;text-align:center;font-size:14px;color:#000000;'>{$desc_total}%</td>
                    <td style='border:1px solid #E5E8E4;padding:12px 8px;text-align:center;font-size:14px;color:#000000;'>{$fecha_pago}</td>";

            if ($mostrarMoral) {
                $tbody .= "<td style='border:1px solid #E5E8E4;padding:12px 8px;text-align:center;font-size:14px;color:#d32f2f;font-weight:bold;'>$ {$total_moral}</td>";
            }

            if ($mostrarFisica) {
                $tbody .= "<td style='border:1px solid #E5E8E4;padding:12px 8px;text-align:center;font-size:14px;color:#d32f2f;font-weight:bold;'>$ {$total_fisica}</td>";
            }

            $tbody .= "<td style='border:1px solid #E5E8E4;padding:12px 8px;text-align:center;font-size:14px;color:#0066AC;font-weight:bold;'>$ {$ahorro}</td>
                </tr>";
        }

        // =========================
        // Preparar variables para Mailjet (tabla estandarizada)
        // =========================
        $variables = [
            'nombre_lead' => $lead['NOMBRE'] ?? '',
            'curso_nombre' => $curso['NOMBRE'] ?? 'Sin curso',
            'hrs' => $curso['DURACION_HORAS'] ?? 'N/A',
            'fecha' => $cotizacion['fecha'] ?? '',
            'clave' => $clave ?? '',
            'tabla_cotizacion' => "
                <div style='width:100%;overflow-x:auto;margin:20px 0;border-radius:6px;box-shadow:0 2px 8px rgba(0,0,0,0.08);border:1px solid #E5E8E4;'>
                    <table style='width:100%;border-collapse:collapse;min-width:600px;background-color:#ffffff;'>
                        <thead>
                            <tr>
                                <th style='border:1px solid #9CD4F0;padding:12px 8px;text-align:center;font-size:14px;color:#ffffff;background-color:#0066AC;font-weight:600;'>Participantes</th>
                                <th style='border:1px solid #9CD4F0;padding:12px 8px;text-align:center;font-size:14px;color:#ffffff;background-color:#0066AC;font-weight:600;'>Desc. participantes</th>
                                <th style='border:1px solid #9CD4F0;padding:12px 8px;text-align:center;font-size:14px;color:#ffffff;background-color:#0066AC;font-weight:600;'>Anticipación Sem.</th>
                                <th style='border:1px solid #9CD4F0;padding:12px 8px;text-align:center;font-size:14px;color:#ffffff;background-color:#0066AC;font-weight:600;'>Vía remota</th>
                                <th style='border:1px solid #9CD4F0;padding:12px 8px;text-align:center;font-size:14px;color:#ffffff;background-color:#0066AC;font-weight:600;'>Desc. total</th>
                                <th style='border:1px solid #9CD4F0;padding:12px 8px;text-align:center;font-size:14px;color:#ffffff;background-color:#0066AC;font-weight:600;'>Fecha límite pago</th>"
        ];

        if ($mostrarMoral)
            $variables['tabla_cotizacion'] .= "<th style='border:1px solid #9CD4F0;padding:12px 8px;text-align:center;font-size:14px;color:#ffffff;background-color:#0066AC;font-weight:600;'>Total persona moral</th>";

        if ($mostrarFisica)
            $variables['tabla_cotizacion'] .= "<th style='border:1px solid #9CD4F0;padding:12px 8px;text-align:center;font-size:14px;color:#ffffff;background-color:#0066AC;font-weight:600;'>Total persona física</th>";

        $variables['tabla_cotizacion'] .= "
                                <th style='border:1px solid #9CD4F0;padding:12px 8px;text-align:center;font-size:14px;color:#ffffff;background-color:#0066AC;font-weight:600;'>Ahorro</th>
                            </tr>
                        </thead>
                        <tbody>{$tbody}</tbody>
                    </table>
                </div>";

        // =========================
        // Enviar correo usando Mailjet
        // =========================
        try {
            $bodyMailjet = [
                'Messages' => [
                    [
                        'From' => ['Email' => 'noreplay@clevertechnology.com.mx', 'Name' => 'CALER'],
                        'To' => [['Email' => $toEmail]],
                        'TemplateID' => 7398037,
                        'TemplateLanguage' => true,
                        'Subject' => 'Cotización múltiple realizada',
                        'Variables' => $variables
                    ]
                ]
            ];

            $response = $mailjet->post($mailjet_resources::$Email, ['body' => $bodyMailjet]);
            return [
                'ok' => true,
                'mailjet_status' => $response->getStatus(),
                'body' => $response->getBody()
            ];
        } catch (\Throwable $e) {
            return ['ok' => false, 'msg' => 'Error al enviar correo: ' . $e->getMessage()];
        }

    }, true);

    if (!$result || (isset($result['ok']) && !$result['ok'])) {
        echo json_encode([
            'response' => 'error',
            'message' => $result['msg'] ?? 'Error al enviar cotización.'
        ], JSON_UNESCAPED_UNICODE);
        return;
    }

    echo json_encode([
        'response' => 'success',
        'message' => 'Correo enviado correctamente'
    ], JSON_UNESCAPED_UNICODE);
}, $entidad . "_enviar_cotizacion_email_multiple");

// ===== PUT - ACTUALIZAR CONFIGURACIÓN DE COTIZACIONES (IMPUESTOS Y DESCUENTOS) ==========================
$router->map('PUT', "$entidad/actualizar_configuracion", function () {
    header('Content-Type: application/json');
    global $database, $USUARIO;

    $data = json_decode(file_get_contents("php://input"), true);

    // Actualizar DESCUENTOS
    if (!empty($data['descuentos'])) {
        foreach ($data['descuentos'] as $d) {
            $database->update(
                "TBL_CUSTOM_CALER_DESCUENTOS_CONFIG",
                [
                    "PORCENTAJE" => $d['PORCENTAJE'],
                    "USUARIO_ACTUALIZACION" => $USUARIO
                ],
                [
                    "TIPO" => $d['TIPO']
                ]
            );
            $error_info = $database->error();
            if ($error_info[2]) {
                error_handler("BDC-000004", $error_info[2], "CONSULTA SQL (descuentos)", 500);
                return;
            }
        }
    }

    // Actualizar IMPUESTOS
    if (!empty($data['impuestos'])) {
        foreach ($data['impuestos'] as $i) {
            $database->update(
                "TBL_CUSTOM_CALER_IMPUESTOS_CONFIG",
                [
                    "PORCENTAJE" => $i['PORCENTAJE'],
                    "USUARIO_ACTUALIZACION" => $USUARIO
                ],
                [
                    "TIPO" => $i['TIPO']
                ]
            );
            $error_info = $database->error();
            if ($error_info[2]) {
                error_handler("BDC-000005", $error_info[2], "CONSULTA SQL (impuestos)", 500);
                return;
            }
        }
    }

    http_response_code(200);
    $response = [
        "response" => "success",
        "data" => "Configuración de cotizaciones actualizada exitosamente!"
    ];

    echo json_encode($response);
}, "calers_update_configuracion_cotizaciones");

//

// ===== POST - REGISTRAR NUEVA COTIZACIÓN (INDIVIDUAL o MÚLTIPLE) ===========
$router->map('POST', "$entidad/registrar_cotizacion", function () {
    header('Content-Type: application/json');
    global $database, $INSTANCIA, $USUARIO;

    $data = json_decode(file_get_contents("php://input"), true);

    // Extraer datos
    $id_lead = $data["ID_LEAD"] ?? null;
    $id_curso = $data["ID_CURSO"] ?? null;
    $fecha_curso = $data["VALIDEZ_COTIZACION"] ?? null; // Viene como texto (YYYY-MM-DD)
    $participantes = $data["CANTIDAD_PARTICIPANTES"] ?? null;
    $subtotal = $data["SUBTOTAL"] ?? null;
    $descuento = $data["DESCUENTO"] ?? null;
    $total = $data["TOTAL"] ?? null;
    $estatus = $data["ESTATUS"] ?? "Enviada";
    $archivo_pdf = $data["ARCHIVO_PDF"] ?? "";
    $modalidad = $data["MODALIDAD"] ?? null;
    $pago_anticipado = $data["PAGO_ANTICIPADO"] ?? null;
    $tipo_cliente = $data["TIPO_CLIENTE"] ?? null;
    $tipo_cotizacion = $data["TIPO_COTIZACION"] ?? null;
    $clave = $data["CLAVE"] ?? null;
    $validez = $data["VALIDEZ_COTIZACION"] ?? null;
    $id_fecha = $data["ID_FECHA"] ?? null;  // ← Obtener ID_FECHA del frontend
    $id_inscripcion = $data["ID_INSCRIPCION"] ?? null;  // ← NUEVO: Obtener ID_INSCRIPCION del frontend

    if (!$id_lead || !$id_curso || !$participantes || $subtotal === null || $descuento === null || $total === null || !$modalidad || !$pago_anticipado || !$validez) {
        error_handler("NDC-000001", "Faltan datos requeridos para registrar cotización", "Parámetros faltantes", 400);
        return;
    }

    // Si no viene ID_FECHA del frontend, buscarlo (fallback)
    if (!$id_fecha) {
        $fecha = $database->get("TBL_CUSTOM_CALER_FECHAS", "ID", [
            "AND" => [
                "ID_CURSO" => $id_curso,
                "FECHA_INICIO[~]" => date("Y-m-d", strtotime($fecha_curso))
            ]
        ]);

        if (!$fecha) {
            error_handler("NDC-000002", "No se encontró ID_FECHA para el curso y fecha seleccionada", "FECHA no válida", 400);
            return;
        }

        $id_fecha = $fecha;
    }

    // --- 1️⃣ Verificar o crear LEAD_CURSOS ---
    $leadCurso = $database->get("TBL_CUSTOM_CALER_LEAD_CURSOS", "*", [
        "ID_LEAD" => $id_lead,
        "ID_FECHA" => $id_fecha,
        "ARCHIVADO" => 0
    ]);

    if (!$leadCurso) {
        $database->insert("TBL_CUSTOM_CALER_LEAD_CURSOS", [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID_LEAD" => $id_lead,
            "ID_CURSO" => $id_curso,
            "ID_FECHA" => $id_fecha,
            "STATUS" => "Cotizado",
            "USUARIO_CREACION" => $USUARIO,
            "USUARIO_ACTUALIZACION" => $USUARIO,
            "ARCHIVADO" => 0
        ]);

        if ($database->error()[2]) {
            error_handler("BDC-000003", $database->error()[2], "Error al insertar LEAD_CURSOS", 500);
            return;
        }

        $id_lead_cursos = $database->id();
        $msg_lead_curso = "Lead-curso creado correctamente.";
    } else {
        $id_lead_cursos = $leadCurso["ID"];
        $msg_lead_curso = "El lead-curso ya existía.";
    }

    // --- 2️⃣ Verificar o crear SEGUIMIENTO ---
    $seguimiento = $database->get("TBL_CUSTOM_CALER_SEGUIMIENTO_CURSOS", "*", [
        "ID_LEAD_CURSOS" => $id_lead_cursos,
        "ARCHIVADO" => 0
    ]);

    if (!$seguimiento) {
        $database->insert("TBL_CUSTOM_CALER_SEGUIMIENTO_CURSOS", [
            "ID_LEAD_CURSOS" => $id_lead_cursos,
            "RESPONSABLE" => $USUARIO,
            "NOTAS" => "Cotización generada automáticamente el " . date("Y-m-d H:i:s"),
            "ESTADO" => "Cotizado",
            "USUARIO_CREACION" => $USUARIO,
            "USUARIO_ACTUALIZACION" => $USUARIO,
            "ARCHIVADO" => 0
        ]);

        if ($database->error()[2]) {
            error_handler("BDC-000004", $database->error()[2], "Error al insertar SEGUIMIENTO", 500);
            return;
        }

        $msg_seguimiento = "Seguimiento creado correctamente.";
    } else {
        $msg_seguimiento = "Ya existía un seguimiento para este lead-curso.";
    }

    // --- 3️⃣ Insertar cotización ---
    $insertData = [
        "ID_LEAD" => $id_lead,
        "ID_CURSO" => 2,
        "ID_FECHA" => $id_fecha,  // ← AGREGADO: Guardar ID_FECHA
        "CANTIDAD_PARTICIPANTES" => $participantes,
        "SUBTOTAL" => $subtotal,
        "DESCUENTO" => $descuento,
        "TOTAL" => $total,
        "ESTATUS" => $estatus,
        "ARCHIVO_PDF" => $archivo_pdf,
        "MODALIDAD" => $modalidad,
        "PAGO_ANTICIPADO" => $pago_anticipado,
        "VALIDEZ_COTIZACION" => $validez,
        "TIPO_CLIENTE" => $tipo_cliente,
        "TIPO_COTIZACION" => $tipo_cotizacion,
        "CLAVE" => $clave,
        "USUARIO_CREACION" => $USUARIO,
        "USUARIO_ACTUALIZACION" => $USUARIO,
        "ARCHIVADO" => 0
    ];

    // Agregar ID_INSCRIPCION si existe
    if ($id_inscripcion) {
        $insertData["ID_INSCRIPCION"] = $id_inscripcion;
    }

    $database->insert("TBL_CUSTOM_CALER_COTIZACIONES", $insertData);

    if ($database->error()[2]) {
        error_handler("BDC-000002", $database->error()[2], "CONSULTA SQL", 500);
        return;
    }

    $cotizacion_id = $database->id();

    // --- 4️⃣ Respuesta ---
    http_response_code(201);
    echo json_encode([
        "response" => "success",
        "message" => "Cotización registrada exitosamente",
        "cotizacion_id" => $cotizacion_id,
        "lead_curso_id" => $id_lead_cursos,
        "msg_lead_curso" => $msg_lead_curso,
        "msg_seguimiento" => $msg_seguimiento,
        "data" => "Cotización registrada exitosamente!",
    ]);
}, $entidad . "post_cotizacion");

// ===== POST - Actualizar Estado de Cotizacion ===========
$router->map('PUT', "$entidad/actualizar_estado", function () {
    header('Content-Type: application/json');
    global $database, $USUARIO;

    $data = json_decode(file_get_contents("php://input"), true);
    $id = $data["ID_COTIZACION"] ?? null;
    $estado = $data["ESTADO"] ?? null;
    $validos = ['Trabajando', 'Enviada', 'Aprobada', 'Rechazada'];

    if (!$id || !in_array($estado, $validos)) {
        http_response_code(400);
        echo json_encode(["response" => "error", "message" => "ID o ESTADO inválido"]);
        return;
    }

    $database->update("TBL_CUSTOM_CALER_COTIZACIONES", [
        "ESTATUS" => $estado,
        "USUARIO_ACTUALIZACION" => $USUARIO
    ], ["ID" => intval($id)]);

    $err = $database->error();
    if ($err[2]) {
        http_response_code(500);
        echo json_encode(["response" => "error", "message" => $err[2]]);
        return;
    }

    echo json_encode(["response" => "success", "message" => "Estado actualizado"]);
}, $entidad . "put_actualizar_estado_cotizacion");

// ===== PUT - Actualizar Estado de Cotizacion en Inscripcion ===========
$router->map('PUT', "$entidad/actualizar_estado_inscripcion", function () {
    header('Content-Type: application/json');
    global $database, $USUARIO;

    $data = json_decode(file_get_contents("php://input"), true);
    $id = $data["ID_INSCRIPCION"] ?? null;
    $estado = $data["ESTADO"] ?? null;
    $validos = ['En proceso', 'Completa'];

    if (!$id || !in_array($estado, $validos)) {
        http_response_code(400);
        echo json_encode(["response" => "error", "message" => "ID o ESTADO inválido"]);
        return;
    }

    $database->update("TBL_CUSTOM_CALER_INSCRIPCIONES", [
        "COTIZACION" => $estado,
        "USUARIO_ACTUALIZACION" => $USUARIO
    ], ["ID" => intval($id)]);

    $err = $database->error();
    if ($err[2]) {
        http_response_code(500);
        echo json_encode(["response" => "error", "message" => $err[2]]);
        return;
    }

    echo json_encode(["response" => "success", "message" => "Estado actualizado"]);
}, $entidad . "put_actualizar_estado_inscripcion");

// ===== GET - OBTENER CALENDARIO DE CURSOS ==========================
$router->map('GET', "$entidad/obtener_calendario", function () {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, &$cursos) {
        $query = $database->query('
            SELECT 
                f.ID AS ID_SESION,
                c.NOMBRE AS CURSO,
                m.NOMBRE AS MODALIDAD,
                h.NOMBRE AS HORARIO,
                h.DESCRIPCION AS DESCRIPCION_HORARIO,
                f.MODALIDAD_ASISTENCIA,
                f.FECHA_INICIO,
                f.FECHA_FIN
            FROM TBL_CUSTOM_CALER_FECHAS f
            LEFT JOIN TBL_CUSTOM_CALER_HORARIOS h ON f.ID_HORARIOS = h.ID
            LEFT JOIN TBL_CUSTOM_CALER_MODALIDADES m ON h.ID_MODALIDAD = m.ID
            LEFT JOIN TBL_CUSTOM_CALER_CURSOS c ON f.ID_CURSO = c.ID
            WHERE f.ARCHIVADO = 0
            AND f.ID_INSTANCIA = :instancia
            ORDER BY f.FECHA_INICIO ASC
        ');
        $query->execute(["instancia" => $INSTANCIA]);
        $cursos = $query->fetchAll(PDO::FETCH_ASSOC);

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BD-000000001 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;
    }, true);

    if (!$mensaje_error) {
        $data = [];
        foreach ($cursos as $curso) {
            $data[] = [
                "id" => $curso['ID_SESION'],
                "title" => $curso['CURSO'] ?? "Curso sin nombre",
                "start" => $curso['FECHA_INICIO'],
                "end" => $curso['FECHA_FIN'],
                "modalidad" => $curso['MODALIDAD'] ?? null,
                "horario" => $curso['HORARIO'] ?? null,
                "descripcion_horario" => $curso['DESCRIPCION_HORARIO'] ?? null,
                "asistencia" => $curso['MODALIDAD_ASISTENCIA'],
                "tooltip" => ($curso['CURSO'] ?? "Curso") . " (" . $curso['FECHA_INICIO'] . ")",
                "color" => ($curso['MODALIDAD_ASISTENCIA'] === "PRESENCIAL") ? "#4CAF50" : "#2196F3"
            ];
        }

        $response = [
            "response" => "success",
            "data" => $data
        ];
    } else {
        $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
                "ID_INSTANCIA" => $INSTANCIA,
                "TIPO" => $tipo_error,
                "CODIGO" => $codigo_error,
                "DESCRIPCION" => $mensaje_error,
                "RUTA_SERVICIO" => "GET::/obtener_calendario/",
                "UBICACION_ARCHIVO" => "caler.php",
                "USUARIO_INCIDENCIA" => $USUARIO
            ]);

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
                "title" => "No se pudo obtener el calendario",
                "message" => "No se pudo obtener el calendario <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
            ];
        } else {
            $response = [
                "response" => "error",
                "title" => "No se pudo obtener el calendario",
                "message" => "No se pudo obtener el calendario. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        }
    }

    print_r(json_encode($response));
}, $entidad . "_get_calendario_cursos");

// ===== POST -  IMPORTAR LEADS DESDE EXCEL =======================================
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

$router->map('POST', "$entidad/import_leads_excel", function () {
    header('Content-Type: application/json');
    global $database, $INSTANCIA, $USUARIO;

    if (!isset($_FILES['files'])) {
        error_handler("NDC-000001", "No se recibieron archivos", "Parámetro faltante", 400);
        return;
    }

    $files = $_FILES['files'];
    $errores = [];
    $exitosos = 0;

    $file_count = is_array($files['name']) ? count($files['name']) : 1;

    for ($k = 0; $k < $file_count; $k++) {
        $tmp_name = is_array($files['tmp_name']) ? $files['tmp_name'][$k] : $files['tmp_name'];
        $name = is_array($files['name']) ? $files['name'][$k] : $files['name'];

        // Validación de extensión y tipo MIME
        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        $allowedExts = ['xlsx', 'xls'];
        $allowedTypes = [
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', // .xlsx
            'application/vnd.ms-excel', // .xls
            'application/octet-stream' // Algunos servidores pueden marcarlo así, pero no siempre es confiable
        ];
        $fileType = mime_content_type($tmp_name);

        if (!in_array($ext, $allowedExts) || !in_array($fileType, $allowedTypes)) {
            $errores[] = "El archivo $name no tiene un formato Excel válido (.xlsx o .xls).";
            continue;
        }

        if (!file_exists($tmp_name)) {
            $errores[] = "No se pudo subir el archivo $name.";
            continue;
        }

        try {
            $spreadsheet = IOFactory::load($tmp_name);
            $sheet = $spreadsheet->getActiveSheet();
            $highestRow = $sheet->getHighestRow();
            $highestColumn = $sheet->getHighestColumn();
            $headerRow = $sheet->rangeToArray('A1:' . $highestColumn . '1', NULL, TRUE, FALSE)[0];

            // Mapea encabezados a índices
            $headerMap = [];
            foreach ($headerRow as $i => $col) {
                $headerMap[strtoupper(trim($col))] = $i;
            }

            // Campos obligatorios
            $camposOblig = ['NOMBRE', 'EMAIL', 'TELEFONO'];
            $faltan = false;
            foreach ($camposOblig as $col) {
                if (!isset($headerMap[$col])) {
                    $errores[] = "El archivo $name no tiene la columna obligatoria '$col'.";
                    $faltan = true;
                }
            }
            if ($faltan)
                continue;

            // PRIMER PASO: Validar todas las filas y acumular datos válidos
            $datosParaInsertar = [];
            for ($i = 2; $i <= $highestRow; $i++) {
                $val = [];
                $fila = $sheet->rangeToArray('A' . $i . ':' . $highestColumn . $i, NULL, TRUE, FALSE)[0];

                foreach ($camposOblig as $col) {
                    $val[$col] = isset($headerMap[$col]) ? trim($fila[$headerMap[$col]]) : '';
                }

                // Campo opcional EMPRESA
                $val['EMPRESA'] = isset($headerMap['EMPRESA']) ? trim($fila[$headerMap['EMPRESA']]) : '';

                // Campos opcionales EXTENSION y NOTAS
                $val['EXTENSION'] = isset($headerMap['EXTENSION'])
                    ? trim($fila[$headerMap['EXTENSION']])
                    : null;

                $val['NOTAS'] = isset($headerMap['NOTAS'])
                    ? trim($fila[$headerMap['NOTAS']])
                    : null;

                // Procesar FECHA_ULTIMO_CONTACTO y FECHA_PROXIMO_CONTACTO (opcionales)
                $fechasOpcionales = ['FECHA_ULTIMO_CONTACTO', 'FECHA_PROXIMO_CONTACTO'];
                foreach ($fechasOpcionales as $fechaCampo) {
                    $val[$fechaCampo] = null;
                    if (isset($headerMap[$fechaCampo])) {
                        $colIndex = $headerMap[$fechaCampo];
                        $excelCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex + 1);
                        $cell = $sheet->getCell($excelCol . $i);

                        $rawValue = $cell->getValue();
                        $formatted = $cell->getFormattedValue();

                        if (
                            !empty($rawValue) &&
                            $cell->getDataType() === \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_NUMERIC &&
                            ExcelDate::isDateTime($cell)
                        ) {
                            $fechaObj = ExcelDate::excelToDateTimeObject($rawValue);
                            $val[$fechaCampo] = $fechaObj ? $fechaObj->format('Y-m-d') : null;
                        } elseif (is_string($rawValue) && preg_match('/^(\d{2})\/(\d{2})\/(\d{4})$/', $rawValue, $m)) {
                            $val[$fechaCampo] = "{$m[3]}-{$m[2]}-{$m[1]}";
                        } elseif (is_string($rawValue) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $rawValue)) {
                            $val[$fechaCampo] = $rawValue;
                        } elseif ($formatted && preg_match('/^\d{4}-\d{2}-\d{2}$/', $formatted)) {
                            $val[$fechaCampo] = $formatted;
                        } elseif ($formatted && preg_match('/^(\d{2})\/(\d{2})\/(\d{4})$/', $formatted, $m)) {
                            $val[$fechaCampo] = "{$m[3]}-{$m[2]}-{$m[1]}";
                        }
                    }
                }

                // Acumular errores por fila
                $erroresFila = [];

                // Validación campos obligatorios
                foreach ($camposOblig as $col) {
                    if (empty($val[$col])) {
                        $erroresFila[] = "El campo '$col' es obligatorio";
                    }
                }

                // Solo continúa validando si no faltan campos obligatorios
                if (empty($erroresFila)) {
                    // Validación email
                    if (!filter_var($val['EMAIL'], FILTER_VALIDATE_EMAIL)) {
                        $erroresFila[] = "El email '" . $val['EMAIL'] . "' no es válido";
                    } else {
                        $emailImportado = strtolower(trim($val['EMAIL']));

                        // Validación email único
                        $emailExistente = $database->has("TBL_CUSTOM_CALER_LEADS", [
                            "AND" => [
                                "EMAIL" => $emailImportado,
                                "ID_INSTANCIA" => $INSTANCIA
                            ]
                        ]);
                        if ($emailExistente) {
                            $erroresFila[] = "El email '" . $val['EMAIL'] . "' ya existe";
                        }
                    }

                    // Validación teléfono: 10 dígitos, solo números
                    if (!preg_match('/^\d{10}$/', $val['TELEFONO'])) {
                        // Verifica si tiene símbolos o letras
                        if (!ctype_digit($val['TELEFONO'])) {
                            $erroresFila[] = "El teléfono debe contener solo números (sin letras ni símbolos)";
                        } else {
                            $erroresFila[] = "El teléfono debe tener 10 dígitos";
                        }
                    }

                    // Validación EXTENSION 
                    if (!empty($val['EXTENSION']) && !ctype_digit($val['EXTENSION'])) {
                        $erroresFila[] = "La extension debe contener solo numeros";
                    }
                }

                // Si hubo errores, los añade al array general, si no, agrega a datos válidos
                if (!empty($erroresFila)) {
                    foreach ($erroresFila as $err) {
                        $errores[] = "Fila $i ($name): $err";
                    }
                } else {
                    // Prepara datos para inserción
                    $insertData = [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "NOMBRE" => $val['NOMBRE'],
                        "EMAIL" => strtolower(trim($val['EMAIL'])),
                        "TELEFONO" => $val['TELEFONO'],
                        "EMPRESA" => $val['EMPRESA'],
                        "EXTENSION" => !empty($val['EXTENSION']) ? $val['EXTENSION'] : null,
                        "NOTAS" => !empty($val['NOTAS']) ? $val['NOTAS'] : null,
                        "USUARIO_CREACION" => $USUARIO,
                        "ES_LEAD" => 1
                    ];

                    if (!empty($val['FECHA_ULTIMO_CONTACTO'])) {
                        $insertData["FECHA_ULTIMO_CONTACTO"] = $val['FECHA_ULTIMO_CONTACTO'];
                    }
                    if (!empty($val['FECHA_PROXIMO_CONTACTO'])) {
                        $insertData["FECHA_PROXIMO_CONTACTO"] = $val['FECHA_PROXIMO_CONTACTO'];
                    }

                    $datosParaInsertar[] = $insertData;
                }
            }

            // SEGUNDO PASO: Si hubo errores, no inserta nada
            if (!empty($errores)) {
                continue; // No inserta ninguno de este archivo
            }

            // TERCER PASO: Si no hubo errores, inserta todos los datos válidos
            foreach ($datosParaInsertar as $insertData) {
                $database->insert("TBL_CUSTOM_CALER_LEADS", $insertData);
                $err = $database->error();
                if ($err[2]) {
                    $errores[] = "Error BD: " . htmlspecialchars($err[2]);
                } else {
                    $exitosos++;
                }
            }

        } catch (Exception $e) {
            $errores[] = "Error procesando archivo $name: Ingrese un archivo con el formato excel correcto.";
        }
    }

    echo json_encode([
        "exitosos" => $exitosos,
        "errores" => $errores
    ]);
}, $entidad . "import_leads_excel");

// ===== GET - Obtener próxima clave de cotización (año detector automático) ==========
$router->map('GET', "$entidad/proxima_clave", function () {
    header('Content-Type: application/json');
    global $database;

    $id_curso = isset($_GET['id_curso']) ? intval($_GET['id_curso']) : null;
    $anio = date('y'); // año actual a 2 dígitos

    if (!$id_curso) {
        http_response_code(400);
        echo json_encode([
            "response" => "error",
            "message" => "Falta id_curso"
        ]);
        return;
    }

    // Si el id_curso es menor a 10, agregar un cero adelante
    $id_curso_str = ($id_curso < 10) ? ('0' . $id_curso) : (string) $id_curso;

    // Busca la última clave de CUALQUIER CURSO de ese año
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

    // CLAVE = id_curso_str + año + consecutivo global
    $clave = $id_curso_str . $anio . str_pad($proximo, 3, '0', STR_PAD_LEFT);

    echo json_encode([
        "response" => "success",
        "nextConsecutivo" => str_pad($proximo, 3, '0', STR_PAD_LEFT),
        "clave" => $clave
    ]);
}, $entidad . "get_proxima_clave");


?>