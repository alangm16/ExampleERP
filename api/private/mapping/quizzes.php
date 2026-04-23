<?php

// =============== RUTA DE SERVICIOS ==================
$entidad = "private/quizzes";

/** endpoint: GET private/quizzes/obtener_quizzes_full/
 * params:  none
 * output:  array JSON que describe el listado completo de quizzes
 */

$router->map('GET', "$entidad/oizm_obtener_quizzes_full/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $filtro = isset($_GET['filtro']) ? trim($_GET['filtro']) : '';

    $sql = "
        SELECT
            q.ID,
            q.ID_INSTANCIA,
            q.ID_WEBINAR,
            q.NOMBRE,
            q.IMAGEN,
            q.DESCRIPCION,
            q.FECHA_CREACION,
            q.FECHA_ACTUALIZACION,
            q.USUARIO_CREACION,
            q.USUARIO_ACTUALIZACION,
            q.ARCHIVADO,
            d.DESCRIPCION AS webinar_descripcion
        FROM
            TBL_WEBINARS_CURSOS_QUIZZES q
        INNER JOIN
            TBL_WEBINARS_CURSOS_DETALLES d
        ON
            q.ID_WEBINAR = d.ID
        WHERE
            q.ID_INSTANCIA = :instancia
            AND q.ARCHIVADO = 0
    ";

    $params = [":instancia" => $INSTANCIA];
    if (!empty($filtro)) {
        $sql .= " AND q.NOMBRE LIKE :filtro";
        $params[":filtro"] = "%" . $filtro . "%";
    }

    $all_quizzes = $database->query($sql, $params)->fetchAll();

    $filtered_quizzes = array_map(function ($quiz) {
        return [
            "ID" => $quiz["ID"],
            "ID_INSTANCIA" => $quiz["ID_INSTANCIA"],
            "ID_WEBINAR" => $quiz["ID_WEBINAR"],
            "NOMBRE" => $quiz["NOMBRE"],
            "IMAGEN" => $quiz["IMAGEN"],
            "DESCRIPCION" => $quiz["DESCRIPCION"],
            "FECHA_CREACION" => $quiz["FECHA_CREACION"],
            "FECHA_ACTUALIZACION" => $quiz["FECHA_ACTUALIZACION"],
            "USUARIO_CREACION" => $quiz["USUARIO_CREACION"],
            "USUARIO_ACTUALIZACION" => $quiz["USUARIO_ACTUALIZACION"],
            "ARCHIVADO" => $quiz["ARCHIVADO"],
            "webinar_descripcion" => $quiz["webinar_descripcion"],
        ];
    }, $all_quizzes);

    $response = [
        "response" => "success select Quizz",
        "total" => count($filtered_quizzes),
        "data" => $filtered_quizzes
    ];

    print_r(json_encode($response));
}, $entidad . "_oizm_obtener_quizzes_full");

/** endpoint: POST private/quizzes/insert_quizz/
 * Inserta un producto
 * params:  objeto JSON que describe un quizz con los campos que se requieran actualizar
 * output:  objeto JSON con el resultado del intento de actualización
 */

$router->map('POST', "$entidad/oizm_insert_quizzes/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $columnas_permitidas = ["ID_WEBINAR", "NOMBRE", "DESCRIPCION"];

    $json_quizz = file_get_contents("php://input");
    $insert_quizz = json_decode($json_quizz, true);

    $keys = array_keys($insert_quizz);
    if (array_diff($keys, $columnas_permitidas)) {
        $response = [
            "response" => "error",
            "message" => "Se encontraron campos que no existen o no se permite insertar",
            "diff" => array_diff($keys, $columnas_permitidas)
        ];
        print_r(json_encode($response));
        die();
    }

    $insert_quizz["ID_INSTANCIA"] = $INSTANCIA;

    $insert_quizz["USUARIO_CREACION"] = $USUARIO;

    $data_insert = $database->insert(
        "TBL_WEBINARS_CURSOS_QUIZZES",
        $insert_quizz
    );

    if ($database->error()[2]) {
        $response = [
            "response" => "error",
            "message" => "MySQL Error: " . $database->error()[2],
            "query" => $database->last(),
        ];
        print_r(json_encode($response));
        die();
    }

    $insert_quizz["ID"] = $database->id();
    $response = [
        "response" => "success",
        "message" => "Se ha(n) insertado " . $data_insert->rowCount() . " registro(s)",
        "inserted" => $insert_quizz,
    ];
    print_r(json_encode($response));


}, $entidad . "_oizm_insert_quizzes");


/** endpoint: PUT private/quizzes/update_quizz/
 * Actualiza un producto por su ID.
 * params:  objeto JSON que describe un producto con los campos que se requieran actualizar
 * output:  objeto JSON con el resultado del intento de actualización
 */

$router->map('PUT', "$entidad/oizm_update_quizz/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $columnas_permitidas = ["ID", "ID_WEBINAR", "NOMBRE", "DESCRIPCION"];

    $json_quizz = file_get_contents("php://input");
    $update_quizz = json_decode($json_quizz, true);

    if (!isset($update_quizz[ID])) {
        $response = [
            "response" => "error",
            "message" => "El endpoint requiere el campo ID para actualizar el registro"
        ];
        print_r(json_encode($response));
        die();
    }

    $keys = array_keys($update_quizz);
    if (array_diff($keys, $columnas_permitidas)) {
        $response = [
            "response" => "error",
            "message" => "Se encontraron campos que no existen o no se permite actualizarlos",
            "diff" => array_diff($keys, $columnas_permitidas)
        ];
        print_r(json_encode($response)); // @output
        die();
    }

    $existe = $database->has(
        "TBL_WEBINARS_CURSOS_QUIZZES",
        [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID" => $update_quizz[ID]
        ]
    );
    if (!$existe) {
        $response = [
            "response" => "error",
            "message" => "No existe un producto con este ID o no está vinculado con la instancia",
        ];
        print_r(json_encode($response));
        die();
    }

    $data_update = $database->update(
        "TBL_WEBINARS_CURSOS_QUIZZES",
        $update_quizz,
        [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID" => $update_quizz[ID]
        ]
    );

    if ($database->error()[2]) {
        $response = [
            "response" => "error",
            "message" => "MySQL Error: " . $database->error()[2],
            "query" => $database->last(),
        ];
        print_r(json_encode($response));
        die();
    }

    $response = [
        "response" => "success",
        "message" => "Se ha(n) actualizado " . $data_update->rowCount() . " registro(s)",
        "count" => $data_update->rowCount(),
        "updated" => $update_quizz,
    ];
    print_r(json_encode($response));


}, $entidad . "_oizm_update_quizz");


/** endpoint: GET private/tutorial/obtener_webinar_instancia
 *
 * output:  objeto JSON que describe los detalles de todos los webinar ligados a una instancia
 */

$router->map('GET', "$entidad/obtener_webinar_instancia/", function () {
    global $database, $INSTANCIA, $USUARIO;


    $producto = $database->select(
        "TBL_WEBINARS_CURSOS_DETALLES",
        [
            "ID",
            "DESCRIPCION",
            "FECHA_INICIO",
            "FECHA_FINAL"
        ],
        [
            "ID_INSTANCIA" => $INSTANCIA,
            "ELIMINADO" => 0
        ]
    );

    $response = [
        "response" => "success",
        "data" => $producto
    ];

    print_r(json_encode($response));

}, $entidad . "_obtener_webinar_instancia");


/** endpoint: GET private/tutorial/obtener_quizz_por_id/
 * params:  sku
 * output:  objeto JSON que describe un producto
 */

$router->map('GET', "$entidad/obtener_quizz_por_id/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $ide = $_REQUEST["ID"];

    $producto = $database->get(
        "TBL_WEBINARS_CURSOS_QUIZZES",
        [
            "ID",
            "ID_WEBINAR",
            "NOMBRE",
            "IMAGEN",
            "DESCRIPCION"
        ],
        [
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0,
            "ID" => $ide
        ]
    );

    $response = [
        "response" => "success",
        "data" => $producto
    ];

    print_r(json_encode($response));

}, $entidad . "_obtener_quizz_por_id");

?>