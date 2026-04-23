<?php

// ================== RUTA DE SERVICIOS ==================
$entidad = "private/libros";

/** 
 * Endpoint: GET private/libros/obtener_planes/
 */
$router->map('GET', "$entidad/obtener_planes/", function() {
    global $database, $INSTANCIA, $USUARIO;

    // SELECT con campos específicos de los planes
    $all_planes = $database->select(
        "TBL_CUSTOM_LIBROS_PLANES", // FROM
        [
            "ID_INSTANCIA",
            "NOMBRE_PLAN",
            "NOMBRE_BASE",
            "DESCRIPCION_PLAN",
            "PRECIO_PLAN",
            "DURACION_MESES"
        ],
        [ // WHERE
            "ID_INSTANCIA" => $INSTANCIA
        ]
    );

    // Construcción de respuesta
    $response = [
        "response" => "success",
        "total" => count($all_planes),
        "data" => $all_planes
    ];

    // Salida JSON
    print_r(json_encode($response));

}, $entidad . "_obtener_planes");

// ================== GET SUSCRIPCIONES DETALLE (SOLO ACTIVAS) ==================
$router->map('GET', "$entidad/suscripciones/", function() {
    global $database, $INSTANCIA;

    // Consulta JOIN: usuarios + suscripciones + planes
    $query = "
        SELECT 
            u.NOMBRE_USUARIO,
            u.EMAIL,
            
            CONCAT_WS(
                '\n', -- El separador ahora es un salto de línea
                IF(u.CALLE IS NOT NULL AND u.CALLE <> '', CONCAT('Calle: ', u.CALLE), NULL),
                IF(u.NUMERO_EXTERIOR IS NOT NULL AND u.NUMERO_EXTERIOR <> '', CONCAT('Num. exterior: ', u.NUMERO_EXTERIOR), NULL),
                IF(u.NUMERO_INTERIOR IS NOT NULL AND u.NUMERO_INTERIOR <> '', CONCAT('Num. interior: ', u.NUMERO_INTERIOR), NULL),
                IF(u.COLONIA IS NOT NULL AND u.COLONIA <> '', CONCAT('Colonia: ', u.COLONIA), NULL),
                IF(u.MUNICIPIO IS NOT NULL AND u.MUNICIPIO <> '', CONCAT('Municipio: ', u.MUNICIPIO), NULL),
                IF(u.CODIGO_POSTAL IS NOT NULL AND u.CODIGO_POSTAL <> '', CONCAT('CP: ', u.CODIGO_POSTAL), NULL),
                IF(u.CIUDAD IS NOT NULL AND u.CIUDAD <> '', CONCAT('Ciudad: ', u.CIUDAD), NULL),
                IF(u.ESTADO IS NOT NULL AND u.ESTADO <> '', CONCAT('Estado: ', u.ESTADO), NULL),
                IF(u.PAIS IS NOT NULL AND u.PAIS <> '', CONCAT('País: ', u.PAIS), NULL)
            ) AS DIRECCION_COMPLETA,
            
            u.REFERENCIAS,
            u.TELEFONO,
            s.ID AS SUSCRIPCION_ID,
            s.STATUS AS ESTADO_SUSCRIPCION,
            s.INICIO_SUSCRIPCION,
            s.PROXIMO_COBRO,
            p.NOMBRE_PLAN,
            p.PRECIO_PLAN,
            p.DURACION_MESES
        FROM TBL_CUSTOM_LIBROS_SUSCRIPCIONES s
        INNER JOIN TBL_CUSTOM_LIBROS_USUARIOS u
            ON u.ID = s.ID_USUARIO AND u.ID_INSTANCIA = s.ID_INSTANCIA
        INNER JOIN TBL_CUSTOM_LIBROS_PLANES p
            ON p.ID = s.ID_PLAN AND p.ID_INSTANCIA = s.ID_INSTANCIA
        WHERE s.ID_INSTANCIA = :instancia
          AND s.STATUS = 'Activa'
          AND s.ARCHIVADO = 0
          AND u.ARCHIVADO = 0
          AND p.ARCHIVADO = 0
    ";

    $stmt = $database->pdo->prepare($query);
    $stmt->execute([":instancia" => $INSTANCIA]);

    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "response" => "success",
        "count" => count($result),
        "data" => $result
    ]);
}, $entidad . "_get_suscripciones_detalle");

// ================== CANCELAR SUSCRIPCION ==================
$router->map('PUT', "$entidad/subscriptions/[i:id]/cancel", function($id) {
    global $database, $INSTANCIA;

    // Obtener suscripción específica
    $suscripcion = $database->get(
        "TBL_CUSTOM_LIBROS_SUSCRIPCIONES",
        ["ID", "STATUS"],
        ["AND" => ["ID" => $id, "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0]]
    );

    if (!$suscripcion) {
        $response = [
            "response" => "error",
            "message" => "No se encontró la suscripción"
        ];
        print_r(json_encode($response));
        return;
    }

    $fechaCancelacion = date("Y-m-d H:i:s");

    // Actualizar estado de la suscripción a "Cancelada"
    $database->update(
        "TBL_CUSTOM_LIBROS_SUSCRIPCIONES",
        [
            "STATUS" => "Cancelada",
            "FECHA_CANCELACION" => $fechaCancelacion
        ],
        ["ID" => $id, "ID_INSTANCIA" => $INSTANCIA]
    );

    if ($database->error()[1] > 0) {
        $response = [
            "response" => "error",
            "message" => "Error al cancelar la suscripción: " . $database->error()[2]
        ];
    } else {
        $response = [
            "response" => "success",
            "message" => "Suscripción cancelada correctamente",
            "subscription_id" => $id,
            "status" => "Cancelada"
        ];
    }

    // Salida JSON final
    print_r(json_encode($response));

}, $entidad . "_cancel_subscription");

?>
