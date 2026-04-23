<?php

// =============== RUTA DE SERVICIOS ==================

$entidad = "private/domtech";

// DTP-000002 Validaciones generales
// BDD-000003 Error de base de datos (Consulta)

// ================ GET CASAS FRACCIONAMIENTO BY TERM =================
$router->map('GET', "$entidad/casas_fraccionamiento/by_term/", function () {
    global $INSTANCIA, $database;

    $response = ["response" => "success"];

    if (strpos($_REQUEST['term'], " ")) {
        $cadenas = explode(' ', $_REQUEST['term']);
        $paseo = $cadenas[0];
        $ncasa = $cadenas[1];
        $response['data'] = $database->select('TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO', ['ID', 'NUMERO_DE_PREDIO', 'PASEO', 'PROPIETARIO'], ['ID_INSTANCIA' => $INSTANCIA, 'NUMERO_DE_PREDIO' => $ncasa, 'PASEO[~]' => $paseo]);
    } else {
        if (is_numeric($_REQUEST['term'])) {
            $response['data'] = $database->select('TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO', ['ID', 'NUMERO_DE_PREDIO', 'PASEO', 'PROPIETARIO'], ['ID_INSTANCIA' => $INSTANCIA, 'NUMERO_DE_PREDIO' => $_REQUEST['term']]);
        } else {
            $response['data'] = $database->select('TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO', ['ID', 'NUMERO_DE_PREDIO', 'PASEO', 'PROPIETARIO'], ['ID_INSTANCIA' => $INSTANCIA, 'PASEO[~]' => $_REQUEST['term']]);
        }
    }

    /*$response['data'] = $database->select('TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO', ['ID', 'NUMERO_DE_PREDIO','PASEO','PROPIETARIO'],
    ['ID_INSTANCIA' => $INSTANCIA, "OR" => ['NUMERO_DE_PREDIO[~]' => $_REQUEST['term'],'PASEO[~]' => $_REQUEST['term'], 'PROPIETARIO[~]' => $_REQUEST['term']]]);*/

    foreach ($response['data'] as $key => $value) {
        //    var_dump($value['PROPIETARIO']);
        $propSplit = explode(" ", $value['PROPIETARIO']);
        $Fname = $propSplit[0];
        $Sname = substr($propSplit[1], 0, 1);
        $FullName = $Fname . " " . $Sname . ".";
        $response['data'][$key]['PROPIETARIO'] = $FullName;
        // var_dump($FullName);
    }

    print_r(json_encode($response));
}, $entidad . 'get_casas_fraccionamiento_by_term');

// ================ INSERT REGISTRO VISITA ================= 
/* $insert_registro_visita = new InsertDBOperation("TBL_CUSTOM_DOMTECH_REGISTRO", ["ID_CASA", "NOMBRE", "FECHA_ENTRADA", "FECHA_SALIDA", "LINK_QR", "STATUS"]);
$insert_registro_visita->add_external_value("ID_INSTANCIA", $INSTANCIA);
$router->map('POST', "$entidad/registro_visita/", function () {
    global $insert_registro_visita, $database, $INSTANCIA;

    $json = file_get_contents("php://input");
    $visita = json_decode($json);

    $restringido = $database->select(
        "TBL_CUSTOM_DOMTECH_BANEO",
        [
            "NOMBRE"
        ],
        [
            "ID_INSTANCIA" => $INSTANCIA,
            "NOMBRE" => $visita->NOMBRE,
            "ESTADO" => "1"
        ]
    );

    if ($restringido) {
        $response = ["response" => "restringido", "message" => "El visitante está restringido",];
    } else {
        $response = $insert_registro_visita->execute();
    }

    print_r(json_encode($response));
}, $entidad . "_insert_registro_visita"); */

// ================ GET REGISTROS VISITA BY TERM =================
$router->map("GET", "$entidad/registros_visita/by_term/", function () {
    global $INSTANCIA, $database;
    $response = ["response" => "success"];

    $response["data"] = $database->select(
        "TBL_CUSTOM_DOMTECH_REGISTRO",
        ["[><]TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO" => ["ID_CASA" => "ID", "ID_INSTANCIA" => "ID_INSTANCIA"]],
        ["TBL_CUSTOM_DOMTECH_REGISTRO.ID", "TBL_CUSTOM_DOMTECH_REGISTRO.ID_CASA", "TBL_CUSTOM_DOMTECH_REGISTRO.NOMBRE", "TBL_CUSTOM_DOMTECH_REGISTRO.FECHA_ENTRADA", "TBL_CUSTOM_DOMTECH_REGISTRO.FECHA_SALIDA", "TBL_CUSTOM_DOMTECH_REGISTRO.LINK_QR", "TBL_CUSTOM_DOMTECH_REGISTRO.STATUS", "TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO.NUMERO_DE_PREDIO"],
        ["TBL_CUSTOM_DOMTECH_REGISTRO.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_DOMTECH_REGISTRO.STATUS" => "activa", "OR" => ["TBL_CUSTOM_DOMTECH_REGISTRO.NOMBRE[~]" => $_REQUEST["term"], "TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO.NUMERO_DE_PREDIO[~]" => $_REQUEST["term"], "TBL_CUSTOM_DOMTECH_REGISTRO.FECHA_ENTRADA[~]" => $_REQUEST["term"], "TBL_CUSTOM_DOMTECH_REGISTRO.FECHA_SALIDA[~]" => $_REQUEST["term"]]]
    );
    print_r(json_encode($response));
}, $entidad . "get_registros_visita_by_term");

// ================ UPDATE REGISTRO VISITA  =================
$update_registro_visita = new UpdateDBOperation("TBL_CUSTOM_DOMTECH_REGISTRO", ["ID", "IMAGEN_ABERSO", "IMAGEN_REVERSO", "NUMERO_CASA", "PASEO", "FECHA_ENTRADA", "FECHA_SALIDA", "FOLIO", "STATUS"], "ID");
$router->map('PUT', "$entidad/registro_visita/", function () {
    global $update_registro_visita, $database;
    $response = $update_registro_visita->execute();
    print_r(json_encode($response));
}, $entidad . "_update_registro_visita");

// =============== GET ALL VISITAS ===========================
$get_visitas_all = new GetDBOperation("TBL_CUSTOM_DOMTECH_REGISTRO");
$get_visitas_all->columns = ["ID", "IMAGEN_AMBERSO", "IMAGEN_REVERSO", "NUMERO_CASA", "PASEO", "FECHA_ENTRADA", "FECHA_SALIDA", "FOLIO", "STATUS"];
$get_visitas_all->where = ["STATUS" => 'ACTIVO', "ARCHIVADO" => 0];

$router->map('GET', "$entidad/visitas_all/", function () {
    global $get_visitas_all;
    $response = $get_visitas_all->execute();
    print_r(json_encode($response));
}, $entidad . "get_visitas");

// =============== GET ALL PASEOS ===========================
$router->map('GET', "$entidad/buscar/paseos/", function () {
    global $INSTANCIA, $database;

    $query = $database->query("SELECT ID, MAX(PASEO) AS PASEO
    FROM TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO
    WHERE ID_INSTANCIA = '67'
    GROUP BY PASEO
    ORDER BY 
        CASE 
            WHEN PASEO LIKE 'San %' THEN SUBSTRING(PASEO, 5) 
            WHEN PASEO LIKE 'Santa %' THEN SUBSTRING(PASEO, 7)
            ELSE PASEO
        END;");

    if (!empty($query)) {
        $results = $query->fetchAll();
        $response['response'] = 'success';
        $response['message'] = 'Búsqueda exitosa';
        $response['data'] = $results;
    } else {
        $response['response'] = 'error';
        $response['message'] = 'No se encontraron resultados';
    }
    echo json_encode($response);
}, $entidad . "_buscar_paseos");

// =============== GET URL ===========================
$router->map('GET', "$entidad/obtener/url/", function () {
    global $database, $INSTANCIA;
    $query = $database->select('TBL_SUPERADMIN_INSTANCIA_CONFIG', [
        'VALUE'
    ], [
        'ID_INSTANCIA' => $INSTANCIA,
        'KEY' => 'DomtechURL',
    ]);
    if (!empty($query)) {
        $response['response'] = 'success';
        $response['message'] = 'Búsqueda exitosa';
        $response['data'] = $query;
    } else {
        $response['response'] = 'error';
        $response['message'] = 'No se encontraron resultados';
    }
    echo json_encode($response);
}, $entidad . "obtener_url");

// =============== Validar Casa y/o Folio ===========================
$router->map('GET', "$entidad/validar_datos/validar_casa/", function () {
    global $database;

    $response = array();
    $numeroCasa = $_REQUEST["numeroCasa"];
    $paseo = $_REQUEST["paseo"];
    //$folio = $_REQUEST["folio"];

    $ExistePaseo = $database->select('TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO', [
        'NUMERO_DE_PREDIO',
        'PASEO'
    ], [
        'NUMERO_DE_PREDIO' => $numeroCasa,
        'PASEO' => $paseo,
    ]);
    if (!empty($ExistePaseo)) {
        $response['response'] = 'success';
    } else {
        $response['response'] = 'error';
        $response['message'] = 'Casa no encontrada';
        $response['variableA'] = $numeroCasa;
        $response['variableB'] = $paseo;
    }

    echo json_encode($response);
}, $entidad . "validar_datos/validar_casa");



$router->map('GET', "$entidad/validar_datos/validar_folio/", function () {
    global $database;

    $response = array();
    /*$numeroCasa = $_REQUEST["numeroCasa"];
    $paseo = $_REQUEST["paseo"];*/
    $folio = $_REQUEST["folio"];

    $ExisteFolio = $database->select('TBL_CUSTOM_DOMTECH_QR', [
        'HASH',
        'STATUS',
    ], [
        'HASH' => $folio,
        'STATUS' => "DISPONIBLE",
    ]);

    if (!empty($ExisteFolio)) {
        $response['response'] = 'success';
    } else {
        $response['response'] = 'error';
        $response['message'] = 'El QR no existe';
        $response['variableA'] = $folio;
    }

    echo json_encode($response);
}, $entidad . "validar_datos/validar_folio");

// =============== Verificar dirección y QR (FOLIO) ===========================
$router->map('GET', "$entidad/verificar/paseo_folio/", function () {
    global $database;

    $response = array();
    $numeroCasa = $_REQUEST["numeroCasa"];
    $paseo = $_REQUEST["paseo"];
    $folio = $_REQUEST["folio"];

    $ExistePaseo = $database->select('TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO', [
        'NUMERO_DE_PREDIO',
        'PASEO'
    ], [
        'NUMERO_DE_PREDIO' => $numeroCasa,
        'PASEO' => $paseo,
    ]);

    if (!empty($ExistePaseo)) {
        $response['response'] = 'success';

        $ExisteFolio = $database->select('TBL_CUSTOM_DOMTECH_QR', [
            'HASH',
            'STATUS',
        ], [
            'HASH' => $folio,
            'STATUS' => "DISPONIBLE",
        ]);

        if (!empty($ExisteFolio)) {
            $response['response'] = 'success';
        } else {
            $response['response'] = 'error';
            $response['message'] = 'El QR no existe';
            $response['variableA'] = $folio;
        }
    } else {
        $response['response'] = 'error';
        $response['message'] = 'El paseo no existe';
        $response['variableA'] = $numeroCasa;
        $response['variableB'] = $paseo;
    }

    echo json_encode($response);
}, $entidad . "verificar/paseo_folio");

// ================ REGISTRAR VISITA =================
$router->map('POST', "$entidad/registrar_visita/", function () {
    global $database, $TOKEN, $global_repopath;

    $output_dir = $global_repopath . "/public/foto_id";

    $response = array();

    if (!file_exists($output_dir)) {
        mkdir($output_dir, 0755, true);
    }

    if (!empty($_FILES)) {
        $response = array();

        $errorAmberso = $_FILES["amberso"]["error"];
        $errorReverso = $_FILES["reverso"]["error"];

        if (!is_array($_FILES["amberso"]["name"]) && !is_array($_FILES["reverso"]["name"])) {
            $extAmberso = pathinfo($_FILES["amberso"]["name"], PATHINFO_EXTENSION);
            $extReverso = pathinfo($_FILES["reverso"]["name"], PATHINFO_EXTENSION);

            $fileNameAmberso = md5(date("YmdHis") . $_FILES["amberso"]["name"]) . "." . $extAmberso;
            $fileNameReverso = md5(date("YmdHis") . $_FILES["reverso"]["name"]) . "." . $extReverso;

            $movedAmberso = move_uploaded_file($_FILES["amberso"]["tmp_name"], $output_dir . "/" . $fileNameAmberso);
            $movedReverso = move_uploaded_file($_FILES["reverso"]["tmp_name"], $output_dir . "/" . $fileNameReverso);

            if ($movedAmberso && $movedReverso) {

                // Insertar los datos en la tabla TBL_CUSTOM_DOMTECH_REGISTRO
                $insert_registro_visita = new InsertDBOperation("TBL_CUSTOM_DOMTECH_REGISTRO", [
                    "IMAGEN_AMBERSO",
                    "IMAGEN_REVERSO",
                    "NUMERO_CASA",
                    "PASEO",
                    "FECHA_ENTRADA",
                    "FECHA_SALIDA",
                    "FOLIO",
                    "STATUS"
                ]);
                //$insert_registro_visita->add_external_value("ID_INSTANCIA", $INSTANCIA);
                $insert_registro_visita->add_external_value("IMAGEN_AMBERSO", $fileNameAmberso); // Agregar el nombre del amberso
                $insert_registro_visita->add_external_value("IMAGEN_REVERSO", $fileNameReverso); // Agregar el nombre del reverso
                $insert_registro_visita->add_external_value("NUMERO_CASA", $_POST["numero_Casa"]);
                $insert_registro_visita->add_external_value("PASEO", $_POST["paseo"]);
                $insert_registro_visita->add_external_value("FECHA_ENTRADA", Medoo\Medoo::raw('NOW()'));
                $insert_registro_visita->add_external_value("FECHA_SALIDA", $_POST["fechaSalida"]);
                $insert_registro_visita->add_external_value("FOLIO", $_POST["folio"]);
                $insert_registro_visita->add_external_value("STATUS", "ACTIVO");

                $response = $insert_registro_visita->execute();

                if (!empty($response)) {
                    $response['response'] = 'ok';
                }

                if ($response['response'] == 'ok') {
                    $response["message"] = "El archivo se ha guardado correctamente";
                    $response["filenameAmberso"] = $fileNameAmberso;
                    $response["filenameReverso"] = $fileNameReverso;
                } else {
                    $response["response"] = "error";
                    $response["message"] = "Error al guardar en la base de datos";
                }
            } else {
                $response["response"] = "error";
                $response["message"] = "No se guardaron las imágenes";
                $response["errorAmberso"] = $errorAmberso;
                $response["errorReverso"] = $errorReverso;
            }
        } else { // Multiple files, file[]
            $response["response"] = "error";
            $response["message"] = "No se aceptan múltiples archivos";
            $response["errorAmberso"] = $errorAmberso;
            $response["errorReverso"] = $errorReverso;
        }
    }
    echo json_encode($response);
}, $entidad . "registrar_visita");

// ================ REGISTRAR VISITA (INVALIDA)=================
$router->map('POST', "$entidad/registrar_visita/invalida/", function () {
    // Insertar los datos en la tabla TBL_CUSTOM_DOMTECH_REGISTRO
    $insert_registro_visita_invalida = new InsertDBOperation("TBL_CUSTOM_DOMTECH_REGISTRO_INVALIDO", [
        "NUMERO_CASA",
        "PASEO",
        "FECHA_ENTRADA",
        "FOLIO",
        "STATUS"
    ]);
    $insert_registro_visita_invalida->add_external_value("NUMERO_CASA", $_POST["numero_Casa"]);
    $insert_registro_visita_invalida->add_external_value("PASEO", $_POST["paseo"]);
    $insert_registro_visita_invalida->add_external_value("FECHA_ENTRADA", $_POST["fechaEntrada"]);
    $insert_registro_visita_invalida->add_external_value("FOLIO", $_POST["folio"]);
    $insert_registro_visita_invalida->add_external_value("STATUS", "INVALIDO");

    $response = $insert_registro_visita_invalida->execute();

    if (!empty($response)) {
        $response['response'] = 'ok';
    } else {
        $response["message"] = "Hubo un error al registrar la visita";
    }
    echo json_encode($response);
}, $entidad . "registrar_visita/invalida");

// =============== GET QR ===========================
$router->map('GET', "$entidad/buscar/qr/", function () {
    global $database;

    // Consulta para seleccionar solo el primer registro con STATUS "disponible"
    $query = $database->select('TBL_CUSTOM_DOMTECH_QR', [
        'ID',
        'QR',
        'HASH',
        'STATUS'
    ], [
        'STATUS' => 'DISPONIBLE'
    ]);

    if (!empty($query)) {
        $response['response'] = 'success';
        $response['message'] = 'Búsqueda exitosa';
        $response['data'] = $query[0];
    } else {
        $response['response'] = 'error';
        $response['message'] = 'No se encontraron resultados';
    }
    echo json_encode($response);
}, $entidad . "_buscar_qr");

// =============== GET ALL QR ===========================
$router->map('GET', "$entidad/get_all_qr/", function () {
    global $database;

    // Consulta para seleccionar solo el primer registro con STATUS "disponible"
    $query = $database->select('TBL_CUSTOM_DOMTECH_QR', [
        'ID',
        'QR',
        'HASH',
        'STATUS'
    ]);

    if (!empty($query)) {
        $response['response'] = 'success';
        $response['message'] = 'Búsqueda exitosa';
        $response['data'] = $query;
    } else {
        $response['response'] = 'error';
        $response['message'] = 'No se encontraron resultados';
    }
    echo json_encode($response);
}, $entidad . "_get_all_qr");

// ================ INSERT QR ================
$router->map('POST', "$entidad/insert_qr/", function () {
    global $database, $TOKEN, $global_repopath;

    $response_qr = array();

    // Ruta donde se guardará la imagen del QR
    $output_dir = $global_repopath . "/public/qr_visita/";

    if (!file_exists($output_dir)) {
        mkdir($output_dir, 0755, true);
    }

    $ext = pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION);
    $uniqueFileName = uniqid() . "_" . $_FILES["file"]["name"];
    $fileName = md5($uniqueFileName) . "." . $ext;
    // Mueve el archivo PNG existente a la carpeta temporal con el nombre único
    $moved = move_uploaded_file($_FILES["file"]["tmp_name"], $output_dir . "/" . $fileName);

    if ($moved) {
        // Guarda el nombre del archivo en la tabla TBL_CUSTOM_DOMTECH_QR
        $insert_qr = new InsertDBOperation("TBL_CUSTOM_DOMTECH_QR", ["QR", "HASH", "STATUS"]);
        $insert_qr->add_external_value("QR", $fileName);
        $insert_qr->add_external_value("HASH", $_POST["hash"]);
        $insert_qr->add_external_value("STATUS", "DISPONIBLE");

        $response_qr = $insert_qr->execute();

        if (!empty($response_qr)) {
            $response_qr['response'] = 'ok';
        }

        if ($response_qr['response'] == 'ok') {
            $response_qr["message"] = "El QR se ha almacenado correctamente";
            $response_qr["qr_image_name"] = $fileName;
        } else {
            $response_qr["response"] = "error";
            $response_qr["message"] = "Error al almacenar el QR en la base de datos";
        }
    } else {
        $response_qr["response"] = "error";
        $response_qr["message"] = "No se pudo mover el archivo al servidor";
    }

    echo json_encode($response_qr);
}, $entidad . "insert_qr");

// ================ UPDATE QR STATUS (ASIGNADO) ==============
$router->map('POST', "$entidad/asignar/qr_status/", function () {
    global $database;

    $id_Visita = $_POST["ID"];

    $registro = $database->select('TBL_CUSTOM_DOMTECH_REGISTRO', [
        'ID',
        'FOLIO'
    ], [
        'ID' => $id_Visita
    ]);

    // Obtén la consulta SQL ejecutada
    //$lastQuery = $database->last();

    // Prepara los datos para mostrar
    /*     $response = [
        'query' => $lastQuery,
        'results' => $registro,
        'idVisita' => $id_Visita
    ]; */

    if ($registro != null) {
        $folio = $registro[0]['FOLIO'];

        $updateResult = $database->update('TBL_CUSTOM_DOMTECH_QR', [
            'STATUS' => 'ASIGNADO'
        ], [
            'HASH' => $folio
        ]);

        //$lastQuery = $database->last();

        /*         $response = [
            'query' => $lastQuery,
            'idQR' => $id_Qr
        ]; */


        // Verificar el resultado de la actualización
        if ($updateResult) {
            $response['response'] = 'ok';
            $response['message'] = 'Estado del QR actualizado correctamente';
            //$response['query'] = $updateResult;
        } else {
            $response['response'] = 'error';
            $response['message'] = 'Error al actualizar el estado del QR';
        }

        // Devolver la respuesta en formato JSON
        echo json_encode($response);
    }
}, $entidad . "_asignar_qr_status");

// ================ UPDATE QR STATUS (DISPONIBLE) ==============
$router->map('POST', "$entidad/liberar/qr_status/", function () {
    global $database;

    $id_Visita = $_POST["ID"];

    $registro = $database->select('TBL_CUSTOM_DOMTECH_REGISTRO', [
        'ID',
        'FOLIO'
    ], [
        'ID' => $id_Visita
    ]);

    // Obtén la consulta SQL ejecutada
    //$lastQuery = $database->last();

    // Prepara los datos para mostrar
    /*     $response = [
        'query' => $lastQuery,
        'results' => $registro,
        'idVisita' => $id_Visita
    ]; */

    if ($registro != null) {
        $folio = $registro[0]['FOLIO'];

        $updateResult = $database->update('TBL_CUSTOM_DOMTECH_QR', [
            'STATUS' => 'DISPONIBLE'
        ], [
            'HASH' => $folio
        ]);

        //$lastQuery = $database->last();

        /*         $response = [
            'query' => $lastQuery,
            'idQR' => $id_Qr
        ]; */


        // Verificar el resultado de la actualización
        if ($updateResult) {
            $response['response'] = 'ok';
            $response['message'] = 'Estado del QR actualizado correctamente';
            //$response['query'] = $updateResult;
        } else {
            $response['response'] = 'error';
            $response['message'] = 'Error al actualizar el estado del QR';
        }

        // Devolver la respuesta en formato JSON
        echo json_encode($response);
    }
}, $entidad . "_liberar_qr_status");

// =============== GET ID CASA ===========================
/* $get_id_casa= new GetDBOperation("TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO");
$get_id_casa-> columns = ["NUMERO_DE_PREDIO"];
$get_id_casa-> where = ["ID_INSTANCIA" => $INSTANCIA];

$router->map( 'GET', "$entidad/id_casa", function(){
	global $get_id_casa;
	$response = $get_id_casa->execute();
	print_r(json_encode($response));
}, $entidad."get_id_casa"); */

// =============== GET ALL REGISTROS VISITA CASA ID===========================
$router->map('GET', "$entidad/visitas_all/", function () {
    global $INSTANCIA, $database;
    $response = ["response" => "success", "message" => "Datos obtenidos"];
    $id_casa = $_REQUEST["id"];
    $response["data"] = $database->query("SELECT
        u.ID,
        u.ID_CASA,
        u.NOMBRE,
        u.FECHA_ENTRADA,
        u.FECHA_SALIDA,
        u.STATUS,
        p.NUMERO_DE_PREDIO
        FROM TBL_CUSTOM_DOMTECH_REGISTRO u
        LEFT JOIN TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO p ON u.ID_CASA = p.ID
        WHERE u.STATUS = 'finalizada' AND p.ID = $id_casa")->fetchAll();
    if ($database->error()[1] > 0) {
        $response = ["response" => "error", "message" => $database->error()[2]];
        print_r(json_encode($response));
        die();
    }
    print_r(json_encode($response));
}, $entidad . "get_visitas_all");

$router->map('GET', "$entidad/visitas_agotadas_all/", function () {

    global $INSTANCIA, $database;
    $response = ["response" => "success", "message" => "Datos obtenidos"];
    $response["data"] = $database->query("SELECT
            u.ID,
            u.ID_CASA,
            u.NOMBRE,
            u.FECHA_ENTRADA,
            u.FECHA_SALIDA,
            u.STATUS,
            p.NUMERO_DE_PREDIO,
            FROM TBL_CUSTOM_DOMTECH_REGISTRO u
            LEFT JOIN TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO p ON u.ID_CASA = p.ID
            WHERE u.STATUS = 'finalizada'")->fetchAll();
    if ($database->error()[1] > 0) {
        $response = ["response" => "error", "message" => $database->error()[2]];
        print_r(json_encode($response));
        die();
    }
    print_r(json_encode($response));
}, $entidad . "get_visitas_agotado_all");

//=============== GET ALL REGISTROS VISITA CASA AND UPDATE AGOTADAS ===========================
$router->map('GET', "$entidad/visitas_agotadas/", function () {

    global $INSTANCIA, $database;
    $response = ["response" => "success", "message" => "Datos obtenidos"];

    //Obtener fecha actual (servidor)
    $date = date('Y-m-d H:i:s');

    //Hacer update de los registros que ya hayan pasado la hora establecida
    $database->update("TBL_CUSTOM_DOMTECH_REGISTRO", [
        "STATUS" => "agotada"
    ], [
        "AND" => ["STATUS" => "activa", "FECHA_SALIDA[<=]" => $date]
    ]);

    //Obtener todas las casas y retornarlas
    $response["data"] = $database->query("SELECT
            u.ID,
            u.ID_CASA,
            u.NOMBRE,
            u.FECHA_ENTRADA,
            u.FECHA_SALIDA,
            u.STATUS,
            p.NUMERO_DE_PREDIO
            FROM TBL_CUSTOM_DOMTECH_REGISTRO u
            LEFT JOIN TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO p ON u.ID_CASA = p.ID
            WHERE u.STATUS = 'agotada'")->fetchAll();

    if ($database->error()[1] > 0) {
        $response = ["response" => "error", "message" => $database->error()[2]];
        print_r(json_encode($response));
        die();
    }
    print_r(json_encode($response));
}, $entidad . "get_visitas_update_agotadas");

// ================ GET REGISTROS VISITAS AGOTADAS BY TERM =================
$router->map("GET", "$entidad/registros_visita_agotada/by_term/", function () {
    global $INSTANCIA, $database;
    $response = ["response" => "success"];

    $response["data"] = $database->select(
        "TBL_CUSTOM_DOMTECH_REGISTRO",
        ["[><]TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO" => ["ID_CASA" => "ID", "ID_INSTANCIA" => "ID_INSTANCIA"]],
        ["TBL_CUSTOM_DOMTECH_REGISTRO.ID", "TBL_CUSTOM_DOMTECH_REGISTRO.ID_CASA", "TBL_CUSTOM_DOMTECH_REGISTRO.NOMBRE", "TBL_CUSTOM_DOMTECH_REGISTRO.FECHA_ENTRADA", "TBL_CUSTOM_DOMTECH_REGISTRO.FECHA_SALIDA", "TBL_CUSTOM_DOMTECH_REGISTRO.LINK_QR", "TBL_CUSTOM_DOMTECH_REGISTRO.STATUS", "TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO.NUMERO_DE_PREDIO"],
        ["TBL_CUSTOM_DOMTECH_REGISTRO.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_DOMTECH_REGISTRO.STATUS" => "agotada", "AND" => ["TBL_CUSTOM_DOMTECH_REGISTRO.NOMBRE[~]" => $_REQUEST["term"], "TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO.NUMERO_DE_PREDIO[~]" => $_REQUEST["term"], "TBL_CUSTOM_DOMTECH_REGISTRO.FECHA_ENTRADA[~]" => $_REQUEST["term"], "TBL_CUSTOM_DOMTECH_REGISTRO.FECHA_SALIDA[~]" => $_REQUEST["term"]]]
    );
    print_r(json_encode($response));
}, $entidad . "get_registros_visita_by_term_agotadas");

// ================================ CARGA MASIVA DE CASAS DESDE EXCEL CON OPCIONES DE CARGA =============================
$router->map('POST', "$entidad/carga-masiva/", function () {
    global $global_repopath, $database, $INSTANCIA, $USUARIO;
    global $inputFileName, $sheet_data, $i_columnas, $registros_insertados, $lineas_de_error, $producto, $registros_updates;
    $response = [];
    $json = file_get_contents("php://input");
    $producto =    json_decode($json);
    $inputFileType = 'Xlsx';
    $inputFileName = $global_repopath . '/bulk_insert/inventario/productos/' . $producto->FILE;

    //Verifica que el archivo exista
    if (!file_exists($inputFileName)) {
        $response["response"] = "error";
        $response["message"] = "No se encuentra el archivo para cargar";
        print_r(json_encode($response));
        die();
    }
    $reader = PhpOffice\PhpSpreadsheet\IOFactory::createReader($inputFileType);
    $spreadsheet = $reader->load($inputFileName);
    $sheet_data = $spreadsheet->getActiveSheet()->toArray(null, false, true, false);
    for ($i = 0; $i < count($sheet_data); $i++) {
        $sheet_data[$i] = array_map('trim', $sheet_data[$i]);
    }

    $columnas = $sheet_data[0];
    $i_columnas = [];
    $columnas_requeridas = ["NUMERO_DE_PREDIO", "PASEO", "PROPIETARIO", "OBSERVACIONES", "SECCION"];
    $columnas_faltantes = [];


    // Validar que existen todas las columnas requeridas
    for ($i = 0; $i < count($columnas_requeridas); $i++) {
        if (!in_array($columnas_requeridas[$i], $columnas)) {
            array_push($columnas_faltantes, $columnas_requeridas[$i]);
        }
    }
    if (count($columnas_faltantes) > 0) {
        $response["response"] = "error";
        $response["message"] = "El archivo debe contener la(s) columna(s) " . implode(",", $columnas_faltantes);
        print_r(json_encode($response));
        unlink($inputFileName);
        die();
    }
    for ($i = 0; $i < count($columnas); $i++) {
        $columnas[$i] = trim($columnas[$i]);
        $i_columnas[$columnas[$i]] = $i; // Mapear columnas a indices
    }

    $registros_insertados = 0;
    $registros_updates = 0;
    $lineas_de_error = [];

    // Crea un rollback, en caso de algun error no inserta o actualiza los datos
    $database->action(function ($database) {
        global $INSTANCIA, $USUARIO, $inputFileName, $sheet_data, $i_columnas, $registros_insertados, $registros_updates, $lineas_de_error, $producto, $usuario_id, $calle;

        for ($i = 1; $i < count($sheet_data); $i++) {
            if (is_null($sheet_data[$i][0])) {
                break;
            }


            $usuario_id = $database->get("TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO", "ID", [
                "ID_INSTANCIA" => $INSTANCIA,
                "NUMERO_DE_PREDIO" => trim($sheet_data[$i][$i_columnas["NUMERO_DE_PREDIO"]]),
                "PASEO" => trim($sheet_data[$i][$i_columnas["PASEO"]]),
                "PROPIETARIO" => trim($sheet_data[$i][$i_columnas["PROPIETARIO"]]),
                "OBSERVACIONES" => trim($sheet_data[$i][$i_columnas["OBSERVACIONES"]]),
                "SECCION" => trim($sheet_data[$i][$i_columnas["SECCION"]]),
            ]);
            if (!$usuario_id) {
                //no existe un registro con esas caracteristicas, por lo tanto haremos la insercion 
                $to_insert = [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "NUMERO_DE_PREDIO" => trim($sheet_data[$i][$i_columnas["NUMERO_DE_PREDIO"]]),
                    "PASEO" => trim($sheet_data[$i][$i_columnas["PASEO"]]),
                    "PROPIETARIO" => trim($sheet_data[$i][$i_columnas["PROPIETARIO"]]),
                    "OBSERVACIONES" => trim($sheet_data[$i][$i_columnas["OBSERVACIONES"]]),
                    "SECCION" => trim($sheet_data[$i][$i_columnas["SECCION"]]),
                ];
                $database->insert("TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO", $to_insert);
                if ($database->error()[1] > 0) {
                    array_push($lineas_de_error, ["linea" => $i + 1, "message" => $database->error()[2]]);
                }

                $registros_insertados++;
            }
        }
        if (count($lineas_de_error) > 0) {
            $response = [
                "response" => "error",
                "message" => $lineas_de_error,
                "count" => count($lineas_de_error)
            ];
            print_r(json_encode($response));
            unlink($inputFileName);
            return false;
        }
    });

    // valida que no existan errores
    if (count($lineas_de_error) == 0) {
        $response["response"] = "success";
        $response["message"] = "Carga de usuarios exitosa";
        $response["insertados"] = $registros_insertados;
        $response["actualizados"] = $registros_updates;
        //if($registros_updates == 8){
        //    $response["actualizados"]= "No";
        //}else{
        //    $response["actualizados"]= "Si";
        //}
        print_r(json_encode($response));
        //unlink($inputFileName);	
    }
}, $entidad . "_bulk_cargar-usuarios-excel");
// ================ GET Casa by ID================= 
$get_casa_by_id = new GetByDBOperation("TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO");
$get_casa_by_id->columns = ["ID", "NUMERO_DE_PREDIO", "PASEO", "PROPIETARIO", "OBSERVACIONES", "SECCION"];
$get_casa_by_id->where = ["ID_INSTANCIA" => $INSTANCIA, "ID" => $_REQUEST["id"]];
$router->map('GET', "$entidad/casa_id/", function () {
    global $get_casa_by_id, $INSTANCIA;
    $response = $get_casa_by_id->execute();
    print_r(json_encode($response));
}, $entidad . "_get_casa_by_id");

// ================ UPDATE REGISTRO VISITA BY QR =================
$router->map('POST', "$entidad/upd_visita_by_qr/", function () {
    global $database, $response;

    $json = file_get_contents("php://input");
    $link = json_decode($json);

    $existeVisita = $database->select(
        "TBL_CUSTOM_DOMTECH_REGISTRO",
        [
            'ID',
            'FOLIO'
        ],
        [
            "FOLIO" => $link->FOLIO,
            "STATUS" => "ACTIVO"
        ]
    );
    if ($existeVisita != null) {
        $idRegistro = $existeVisita[0]['ID'];

        $update_visita = $database->update("TBL_CUSTOM_DOMTECH_REGISTRO", [
            'STATUS' => $link->STATUS,
            'FECHA_SALIDA' => Medoo\Medoo::raw('NOW()'),
        ], [
            'ID' => $idRegistro,
            'FOLIO' => $link->FOLIO
        ]);

        if ($update_visita) {
            /*             $response['response'] = 'ok';
            $response['message'] = 'Estado de la visita actualizado correctamente'; */
            $update_QR = $database->update("TBL_CUSTOM_DOMTECH_QR", [
                'STATUS' => "DISPONIBLE"
            ], [
                'HASH' => $link->FOLIO
            ]);

            if ($update_QR) {
                $response['response'] = 'success';
                $response['message'] = 'Estado de la visita y qr actualizado correctamente';
            } else {
                $response['response'] = 'error';
                $response['message'] = 'Error al actualizar el estado de la visita y qr';
            }
        } else {
            $response['response'] = 'error';
            $response['message'] = 'Error al actualizar el estado de la visita';
        }
    } else {
        $response = ["response" => "warning", "message" => "No existe la visita"];
    }
    // Obtén la consulta SQL ejecutada
    //$lastQuery = $database->last();

    //$response = ["query" => $lastQuery, "ID" => $idRegistro];

    print_r(json_encode($response));
}, $entidad . "upd_visita_by_qr");

// ================ GET REGISTRO VISITA BY QR ================= 
$router->map('GET', "$entidad/get_visita_by_qr/", function () {
    global $database, $INSTANCIA, $USUARIO;
    $response["data"] = $database->select("TBL_CUSTOM_DOMTECH_REGISTRO", "*", ["FOLIO" => $_REQUEST["folio"], "STATUS" => "ACTIVO"]);
    if ($response["data"]) {
        $response["response"] = "success";
        $response["message"] = "Se encontro la visita";
    } else {
        $database->insert(
            "TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "TIPO" => 'FOLIO INCORRECTO',
                "CODIGO" => 'DOM-000001',
                "DESCRIPCION" => 'No existe la visita o esta finaliza. FOLIO: ' . $_REQUEST["folio"],
                "RUTA_SERVICIO" => "GET::/get_visita_by_qr/",
                "UBICACION_ARCHIVO" => "domtech.php",
                "USUARIO_INCIDENCIA" => $USUARIO
            ]
        );
        $response["response"] = "warning";
        $response["message"] = "No existe la visita o esta finalizada";
    }
    print_r(json_encode($response));
}, $entidad . "get_visita_by_qr");

// ================ POST RESTRINGIR VISITA =================
$router->map('POST', "$entidad/restringir_visita/", function () {
    global $database, $INSTANCIA;
    $json = file_get_contents("php://input");
    $visita = json_decode($json);

    $response = ["response" => "success", "message" => "éxito"];

    $nombre_visita = $database->select(
        "TBL_CUSTOM_DOMTECH_REGISTRO",
        [
            "IMAGEN_AMBERSO",
            "FOLIO"
        ],
        [
            "ID" => $visita->ID
        ]
    );

    if ($nombre_visita != null) {
        $folio_qr = $nombre_visita[0]['FOLIO'];
    }

    $database->insert(
        "TBL_CUSTOM_DOMTECH_BANEO",
        [
            "ID_INSTANCIA" => $INSTANCIA,
            "NOMBRE" => $nombre_visita[0]['IMAGEN_AMBERSO'],
            "ID_REGISTRO" => $visita->ID,
            "DETALLE" => $visita->DETALLE,
            "ESTADO" => 1,
        ]
    );
    if ($database->error()[1] > 0) {
        $response = ["response" => "error", "message" => $database->error()[2]];
        print_r(json_encode($response));
        die();
    }

    $database->update(
        "TBL_CUSTOM_DOMTECH_REGISTRO",
        [
            "STATUS" => $visita->STATUS,
            "FECHA_SALIDA" => Medoo\Medoo::raw('NOW()')
        ],
        [
            "ID" => $visita->ID
        ]
    );
    if ($database->error()[1] > 0) {
        $response = ["response" => "error", "message" => $database->error()[2]];
        print_r(json_encode($response));
        die();
    }

    $database->update("TBL_CUSTOM_DOMTECH_QR", [
        'STATUS' => "DISPONIBLE"
    ], [
        'HASH' => $folio_qr
    ]);
    if ($database->error()[1] > 0) {
        $response = ["response" => "error", "message" => $database->error()[2]];
        print_r(json_encode($response));
        die();
    }

    print_r(json_encode($response));
}, $entidad . "post_restringir_visita");

// ================ POST RESTRINGIR VISITA BY QR =================
$router->map('POST', "$entidad/restringir_visita_by_qr/", function () {
    global $database, $INSTANCIA;
    $json = file_get_contents("php://input");
    $visita = json_decode($json);

    $response = ["response" => "success", "message" => "éxito"];

    $nombre_visita = $database->select(
        "TBL_CUSTOM_DOMTECH_REGISTRO",
        [
            "ID",
            "IMAGEN"
        ],
        [
            "HASH" => $visita->HASH
        ]
    );

    if ($nombre_visita != null) {
        $id_visita = $nombre_visita[0]['ID'];
    }

    $database->insert(
        "TBL_CUSTOM_DOMTECH_BANEO",
        [
            "ID_INSTANCIA" => $INSTANCIA,
            "NOMBRE" => $nombre_visita[0]['IMAGEN'],
            "ID_REGISTRO" => $id_visita,
            "DETALLE" => $visita->DETALLE,
            "ESTADO" => 1,
        ]
    );
    if ($database->error()[1] > 0) {
        $response = ["response" => "error", "message" => $database->error()[2]];
        print_r(json_encode($response));
        die();
    }

    $database->update(
        "TBL_CUSTOM_DOMTECH_REGISTRO",
        [
            "STATUS" => $visita->STATUS,
            "FECHA_SALIDA" => Medoo\Medoo::raw('NOW()')
        ],
        [
            "ID" => $id_visita
        ]
    );
    if ($database->error()[1] > 0) {
        $response = ["response" => "error", "message" => $database->error()[2]];
        print_r(json_encode($response));
        die();
    }

    $database->update("TBL_CUSTOM_DOMTECH_QR", [
        'STATUS' => "DISPONIBLE"
    ], [
        'HASH' => $visita->HASH
    ]);
    if ($database->error()[1] > 0) {
        $response = ["response" => "error", "message" => $database->error()[2]];
        print_r(json_encode($response));
        die();
    }

    print_r(json_encode($response));
}, $entidad . "post_restringir_visita_by_qr");

// ================ Actualizar Detalles de Restriccion =================
$router->map('POST', "$entidad/detalles_restriccion/", function () {
    global $database, $INSTANCIA;
    $json = file_get_contents("php://input");
    $datos = json_decode($json);

    $response = ["response" => "success", "message" => "Detalles de restricción actualizados con éxito"];

    $database->update(
        "TBL_CUSTOM_DOMTECH_BANEO",
        [
            "DETALLE" => $datos->detalles,
        ],
        [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID_REGISTRO" => $datos->idRegistro,
        ]
    );

    if ($database->error()[1] > 0) {
        $response = ["response" => "error", "message" => "Error al actualizar los detalles de restricción: " . $database->error()[2]];
        print_r(json_encode($response));
        die();
    }

    // Enviar una respuesta al cliente
    print_r(json_encode($response));
});

// ================ Obtener los datos de BANEO =================
$router->map("GET", "$entidad/personas_baneadas/", function () {
    global $INSTANCIA, $database;
    $response = ["response" => "success"];

    $data = $database->select(
        "TBL_CUSTOM_DOMTECH_BANEO",
        [
            "[><]TBL_CUSTOM_DOMTECH_REGISTRO" => ["ID_REGISTRO" => "ID"]
        ],
        [
            "TBL_CUSTOM_DOMTECH_BANEO.ID",
            "TBL_CUSTOM_DOMTECH_BANEO.ID_INSTANCIA",
            "TBL_CUSTOM_DOMTECH_BANEO.NOMBRE",
            "TBL_CUSTOM_DOMTECH_REGISTRO.FECHA_SALIDA",
            "TBL_CUSTOM_DOMTECH_BANEO.DETALLE",
            "TBL_CUSTOM_DOMTECH_BANEO.ID_REGISTRO",
            "TBL_CUSTOM_DOMTECH_BANEO.ESTADO"
        ],
        ["TBL_CUSTOM_DOMTECH_BANEO.ID_INSTANCIA" => $INSTANCIA]
    );

    $response["data"] = $data;

    header('Content-Type: application/json'); // Establecer el tipo de contenido como JSON
    echo json_encode($response);
}, "personas_baneadas_endpoint");


// ================ Quitar BAN =================
$router->map('POST', "$entidad/quitar_restriccion/", function () {
    global $database, $INSTANCIA;
    $json = file_get_contents("php://input");
    $datos = json_decode($json);

    $response = ["response" => "success", "message" => "Restricción quitada con éxito"];

    $database->update(
        "TBL_CUSTOM_DOMTECH_BANEO",
        [
            "ESTADO" => 0,
        ],
        [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID_REGISTRO" => $datos->idRegistro,
        ]
    );

    if ($database->error()[1] > 0) {
        $response = ["response" => "error", "message" => "Error al actualizar los detalles de restricción: " . $database->error()[2]];
        print_r(json_encode($response));
        die();
    }

    // Enviar una respuesta al cliente
    print_r(json_encode($response));
});

//================= CARGAR HISTORIAL VISITAS =================//
$router->map('GET', "$entidad/get_registro_all/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    // Obtener parámetros
    $pagina = isset($_REQUEST["pagina"]) ? (int)$_REQUEST["pagina"] : 1;
    $limite = isset($_REQUEST["limite"]) ? (int)$_REQUEST["limite"] : 10;
    $filtro = isset($_REQUEST["filtro"]) ? trim($_REQUEST["filtro"]) : "";
    $offset = ($pagina - 1) * $limite;

    $respuesta = $database->action(function ($database) use (&$registros, &$total, &$paginas_total, &$codigo_error, &$mensaje_error, &$tipo_error, $pagina, $limite, $offset, $filtro) {
        $condiciones = [
            "AND" => [
                "STATUS" => "FINALIZADA",
                "ARCHIVADO" => 0
            ],
            "ORDER" => ["ID" => "DESC"],
            "LIMIT" => [$offset, $limite]
        ];

        if (!empty($filtro)) {
            $condiciones["AND"]["OR"] = [
                "ID[~]" => $filtro,
                "PASEO[~]" => $filtro,
                "FOLIO[~]" => $filtro,
                "NUMERO_CASA[~]" => $filtro,
                "FECHA_ENTRADA[~]" => $filtro,
                "FECHA_SALIDA[~]" => $filtro
            ];
        }

        $condiciones_count = [
            "AND" => [
                "STATUS" => "FINALIZADA",
                "ARCHIVADO" => 0
            ]
        ];

        if (!empty($filtro)) {
            $condiciones_count["AND"]["OR"] = $condiciones["AND"]["OR"];
        }

        $total = $database->count("TBL_CUSTOM_DOMTECH_REGISTRO", "ID", $condiciones_count);

        $registros = $database->select(
            "TBL_CUSTOM_DOMTECH_REGISTRO",
            [
                "ID",
                "PASEO",
                "NUMERO_CASA",
                "FOLIO",
                "IMAGEN_AMBERSO",
                "IMAGEN_REVERSO",
                "FECHA_ENTRADA",
                "FECHA_SALIDA"
            ],
            $condiciones
        );

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BDC-000001 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $paginas_total = ($total > 0) ? ceil($total / $limite) : 1;
        return true;
    }, true);

    if (!$mensaje_error) {
        $response = [
            "response" => "success",
            "data" => $registros,
            "total" => $total,
            "pagina" => $pagina,
            "paginas" => $paginas_total
        ];
    } else {
        $respuesta_log_errores = $database->action(function ($database) use (&$id_error, $INSTANCIA, $USUARIO, $tipo_error, $codigo_error, $mensaje_error) {
            $database->insert(
                "TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "GET::/get_registro_all/",
                    "UBICACION_ARCHIVO" => "domtech.php",
                    "USUARIO_INCIDENCIA" => $USUARIO
                ]
            );

            if ($database->error()[2])
                return false;
            $id_error = $database->id();
            return true;
        }, true);

        if (!$respuesta_log_errores) {
            $response = [
                "response" => "error",
                "title" => "Error al obtener registros",
                "message" => "No se pudo obtener la información debido a un error interno. <br><br><b>Contacte al soporte con el número de seguimiento: <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
            ];
        } else {
            $response = [
                "response" => "error",
                "title" => "Error al obtener registros",
                "message" => "No se pudo obtener la información. <br><strong>Código:</strong> $codigo_error<br><strong>Mensaje:</strong> $mensaje_error<br><strong>Contacte al administrador.</strong>"
            ];
        }
    }

    echo json_encode($response);
}, "domtech_get_registros_all");

// =============== GET ALL PASEOS ===========================
$router->map('GET', "$entidad/obtener_paseos/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, &$paseos, $INSTANCIA) {

        $paseos = $database->select(
            "TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO",
            "*",
            [
                "ID_INSTANCIA" => $INSTANCIA,
            ]
        );

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BDD-000001 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $paseos = array_unique(array_column($paseos, 'PASEO'));

        return true;
    }, true);

    if (!$mensaje_error) {
        $response = [
            "response" => "success",
            "title" => "Paseos obtenidos",
            "message" => "Paseos obtenidos correctamente",
            "data" => $paseos
        ];
    } else {
        $response = [
            "response" => "error",
            "title" => "Error al obtener paseos",
            "message" => "No se pudo obtener los paseos debido a un error interno.<br>
                                        Código de error: <strong>" . $codigo_error . "</strong><br>
                                        Mensaje: " . $mensaje_error . "<br>
                                        <strong>Contacte a su administrador.</strong>"
        ];
    }

    // Responder con JSON
    echo json_encode($response);
}, $entidad . "_obtener_paseos");


// =============== POST NUEVO DOMICILIO ===========================
$router->map('POST', "$entidad/nuevo_domicilio/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $json = file_get_contents("php://input");
    $datos = json_decode($json);

    $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, &$datos, $INSTANCIA, $USUARIO) {

        if (empty($datos->NUMERO_PREDIO) || empty($datos->PASEO)) {
            $codigo_error = "DTP-000001";
            $mensaje_error = "No se han proporcionado todos los datos necesarios para registrar el domicilio";
            $tipo_error = "DATOS INCOMPLETOS";
            return false;
        }

        if ($datos->PASEO == "otro" && !empty($datos->NUEVO_PASEO)) {
            $datos->PASEO = $datos->NUEVO_PASEO;
        }

        $existe = $database->has(
            "TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO",
            [
                "AND" => [
                    "NUMERO_DE_PREDIO" => $datos->NUMERO_PREDIO,
                    "PASEO" => $datos->PASEO
                ]
            ]
        );

        if ($existe) {
            $codigo_error = "DTP-000001";
            $mensaje_error = "Ya existe un registro con ese número de predio y paseo.";
            $tipo_error = "DUPLICADO";
            return false;
        }

        $database->insert(
            "TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO",
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_TIPO_PREDIO" => $datos->ID_TIPO_PREDIO ? $datos->ID_TIPO_PREDIO : null,
                "NUMERO_DE_PREDIO" => $datos->NUMERO_PREDIO,
                "PASEO" => $datos->PASEO,
                "PROPIETARIO" => $datos->PROPIETARIO ? $datos->PROPIETARIO : "No especificado",
                "OBSERVACIONES" => $datos->OBSERVACIONES ? $datos->OBSERVACIONES : "Sin observaciones",
                "SECCION" => $datos->SECCION ? $datos->SECCION : "Sin sección",
                "FECHA_CREACION" => date("Y-m-d H:i:s"),
                "USUARIO_CREACION" => $USUARIO
            ]
        );

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BDD-000003 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;
    }, true);

    if ($respuesta) {
        $response = [
            "response" => "success",
            "title" => "Domicilio registrado",
            "message" => "Domicilio registrado correctamente"
        ];
    } else {
        $response = [
            "response" => "error",
            "title" => "Error al registrar domicilio",
            "message" => "No se pudo registrar el domicilio debido a un error interno.<br>
                                        Código de error: <strong>" . $codigo_error . "</strong><br>
                                        Mensaje: " . $mensaje_error . "<br>
                                        <strong>Contacte a su administrador.</strong>"
        ];
    }

    echo json_encode($response);
}, $entidad . "_nuevo_domicilio");

/*
 * endpoint: GET /get_all_predios_asignados/
 * output:  objeto JSON con todas las casas del fraccionamiento que tienen un ID_TIPO_PREDIO asignado
*/
$router->map("GET", "$entidad/get_all_predios_asignados/", function () {
    global $INSTANCIA, $database;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    $T_CASAS = "TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO";
    $T_TIPOS = "TBL_CUSTOM_DOMTECH_TIPOS_PREDIO";

    $pagina = isset($_REQUEST["pagina"]) ? (int)$_REQUEST["pagina"] : 1;
    $limite = isset($_REQUEST["limite"]) ? (int)$_REQUEST["limite"] : 50;
    $paseo = isset($_REQUEST["paseo"]) ? trim($_REQUEST["paseo"]) : "";
    $id_tipo_predio = isset($_REQUEST["id_tipo_predio"]) ? trim($_REQUEST["id_tipo_predio"]) : "";
    $busqueda = isset($_REQUEST["busqueda"]) ? trim($_REQUEST["busqueda"]) : "";

    $offset = ($pagina - 1) * $limite;

    $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, &$data, &$total, &$paginas_totales, $INSTANCIA, $pagina, $limite, $offset, $paseo, $id_tipo_predio, $busqueda, $T_CASAS, $T_TIPOS) {

        // --- 1. CONFIGURACIÓN DE PARÁMETROS Y CLÁUSULAS ---
        $where_clauses = "";
        $parametros = [
            ':instancia' => $INSTANCIA,
        ];

        // --- 2. CONSTRUCCIÓN DE LA CLÁUSULA WHERE DINÁMICA ---

        // Filtro fijo: ID_INSTANCIA, ARCHIVADO, NO NULO
        $where_clauses .= " WHERE {$T_CASAS}.ID_INSTANCIA = :instancia 
                            AND {$T_CASAS}.ARCHIVADO = 0
                            AND {$T_CASAS}.ID_TIPO_PREDIO IS NOT NULL";

        // Filtro: PASEO
        if (!empty($paseo)) {
            $where_clauses .= " AND {$T_CASAS}.PASEO = :paseo";
            $parametros[':paseo'] = $paseo;
        }

        // Filtro: ID_TIPO_PREDIO
        if (!empty($id_tipo_predio)) {
            $where_clauses .= " AND {$T_CASAS}.ID_TIPO_PREDIO = :id_tipo_predio";
            $parametros[':id_tipo_predio'] = $id_tipo_predio;
        }

        // Filtro: BÚSQUEDA AVANZADA (CONCAT y AND LIKE para todos los términos)
        if (!empty($busqueda)) {
            $terminos = array_filter(explode(' ', $busqueda));

            if (!empty($terminos)) {
                $columna_concatenada = "CONCAT(
                    {$T_CASAS}.PASEO, ' ', 
                    {$T_CASAS}.SECCION, ' ', 
                    {$T_TIPOS}.NOMBRE, ' ', 
                    {$T_CASAS}.NUMERO_DE_PREDIO
                )";

                foreach ($terminos as $index => $termino) {
                    $placeholder = ":t{$index}";
                    $where_clauses .= " AND ({$columna_concatenada} LIKE {$placeholder})";
                    $parametros[$placeholder] = "%{$termino}%";
                }
            }
        }

        // --- 3. CONSULTA SQL BASE (SIN LIMIT/ORDER) ---
        $sql_base = "
            FROM {$T_CASAS}
            LEFT JOIN {$T_TIPOS} 
                ON {$T_CASAS}.ID_TIPO_PREDIO = {$T_TIPOS}.ID
                AND {$T_CASAS}.ID_INSTANCIA = {$T_TIPOS}.ID_INSTANCIA
            {$where_clauses}
        ";

        // --- 4. EJECUCIÓN DEL COUNT ---
        $sql_count = "SELECT COUNT({$T_CASAS}.ID) " . $sql_base;
        $total_row = $database->query($sql_count, $parametros)->fetch(PDO::FETCH_NUM);
        $total = $total_row[0];

        // --- 5. EJECUCIÓN DEL SELECT (DATOS) ---
        $sql_data = "
            SELECT 
                {$T_CASAS}.ID,
                {$T_CASAS}.ID_TIPO_PREDIO,
                {$T_TIPOS}.NOMBRE AS TIPO_PREDIO_NOMBRE,
                {$T_CASAS}.NUMERO_DE_PREDIO,
                {$T_CASAS}.PASEO,
                {$T_CASAS}.SECCION,
                {$T_CASAS}.OBSERVACIONES,
                {$T_CASAS}.ID_INSTANCIA
            " . $sql_base;

        $sql_data .= " ORDER BY {$T_CASAS}.ID ASC";

        // Agregar LIMIT/OFFSET al final
        if ($limite > 0) {
            $sql_data .= " LIMIT :limite OFFSET :offset";
            $parametros[':limite'] = $limite;
            $parametros[':offset'] = $offset;
        }

        $data = $database->query($sql_data, $parametros)->fetchAll(PDO::FETCH_ASSOC);

        // --- 6. MANEJO DE ERRORES Y PAGINACIÓN ---
        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BDD-000003 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $paginas_totales = ($total > 0) ? ceil($total / $limite) : 1;
        return true;
    }, true);


    if ($respuesta) {
        $response = [
            "response" => "success",
            "data" => $data,
            "total" => $total,
            "pagina" => $pagina,
            "paginas" => $paginas_totales,
        ];
    } else {
        $response = [
            "response" => "error",
            "title" => "Error al obtener domicilios",
            "message" => "No se pudo obtener la información. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
        ];
    }

    print_r(json_encode($response));
}, $entidad . "get_all_predios_asignados");

/*
 * endpoint: GET /get_all_predios_no_asignados/
 * output:  objeto JSON con todas las casas del fraccionamiento que NO tienen un ID_TIPO_PREDIO asignado
*/
$router->map("GET", "$entidad/get_all_predios_no_asignados/", function () {
    global $INSTANCIA, $database;

    $response = ["response" => "success"];

    $response['data'] = $database->select(
        "TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO",
        [
            "TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO.ID",
            "TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO.ID_TIPO_PREDIO",
            "TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO.NUMERO_DE_PREDIO",
            "TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO.PASEO",
            "TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO.PROPIETARIO",
            "TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO.SECCION",
            "TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO.OBSERVACIONES",
            "TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO.ID_INSTANCIA"
        ],
        [
            "AND" => [
                "TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO.ID_INSTANCIA" => $INSTANCIA,
                "TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO.ARCHIVADO" => 0,
                "TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO.ID_TIPO_PREDIO" => null
            ]
        ]
    );

    print_r(json_encode($response));
}, $entidad . "get_all_predios_no_asignados");

/*
 * endpoint: GET /get_paseos_con_domicilios_sin_asignar/
 * output:  objeto JSON con los paseos que tienen domicilios sin ID_TIPO_PREDIO asignado
*/
$router->map("GET", "$entidad/get_paseos_con_domicilios_sin_asignar/", function () {
    global $INSTANCIA, $database;

    $response = ["response" => "success"];

    $paseos = $database->select(
        "TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO",
        [
            "PASEO"
        ],
        [
            "AND" => [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "ID_TIPO_PREDIO" => null
            ],
            "GROUP" => "PASEO",
            "ORDER" => "PASEO",
        ]
    );

    $response['data'] = array_column($paseos, 'PASEO');

    print_r(json_encode($response));
}, $entidad . "get_paseos_con_domicilios_sin_asignar");

/*
 * endpoint: GET /get_domicilios_sin_asignar_por_paseo/
 * output:  objeto JSON con los domicilios sin asignar de un paseo específico
*/
$router->map("GET", "$entidad/get_domicilios_sin_asignar_por_paseo/", function () {
    global $INSTANCIA, $database;

    $response = ["response" => "success"];

    $paseo = isset($_REQUEST["paseo"]) ? $_REQUEST["paseo"] : "";

    if (empty($paseo)) {
        $response = ["response" => "error", "message" => "El parámetro paseo es obligatorio"];
        print_r(json_encode($response));
        return;
    }

    $response['data'] = $database->select(
        "TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO",
        [
            "ID",
            "NUMERO_DE_PREDIO",
            "PASEO",
            "PROPIETARIO",
            "SECCION",
            "OBSERVACIONES"
        ],
        [
            "AND" => [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "ID_TIPO_PREDIO" => null,
                "PASEO" => $paseo
            ],
            "ORDER" => "NUMERO_DE_PREDIO"
        ]
    );

    print_r(json_encode($response));
}, $entidad . "get_domicilios_sin_asignar_por_paseo");

/*
 * endpoint: POST /asignar_tipo_predio_domicilios/
 * output:  objeto JSON con el resultado de asignar tipo de predio a múltiples domicilios
*/
$router->map('POST', "$entidad/asignar_tipo_predio_domicilios/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $json = file_get_contents("php://input");
    $datos = json_decode($json);

    $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $USUARIO, &$datos) {
        if (empty($datos->ID_TIPO_PREDIO)) {
            $codigo_error = "DTP-000001";
            $mensaje_error = "El ID_TIPO_PREDIO es obligatorio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if (empty($datos->IDS_DOMICILIOS) || !is_array($datos->IDS_DOMICILIOS) || count($datos->IDS_DOMICILIOS) == 0) {
            $codigo_error = "DTP-000001";
            $mensaje_error = "Debe seleccionar al menos un domicilio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $existe_tipo = $database->has("TBL_CUSTOM_DOMTECH_TIPOS_PREDIO", ["AND" => ["ID" => $datos->ID_TIPO_PREDIO, "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0]]);
        if (!$existe_tipo) {
            $codigo_error = "DTP-000001";
            $mensaje_error = "El tipo de predio especificado no existe";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $database->update(
            "TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO",
            [
                "ID_TIPO_PREDIO" => $datos->ID_TIPO_PREDIO,
                "USUARIO_ACTUALIZACION" => $USUARIO,
                "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
            ],
            [
                "AND" => [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID" => $datos->IDS_DOMICILIOS
                ]
            ]
        );

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BDD-000003 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;
    }, true);

    if ($respuesta) {
        $response = [
            "response" => "success",
            "title" => "Tipo de predio asignado",
            "message" => "Tipo de predio asignado correctamente a " . count($datos->IDS_DOMICILIOS) . " domicilio(s)"
        ];
    } else {
        $response = [
            "response" => "error",
            "title" => "Error al asignar tipo de predio",
            "message" => "No se pudo asignar el tipo de predio debido a un error interno.<br>
                                        Código de error: <strong>" . $codigo_error . "</strong><br>
                                        Mensaje: " . $mensaje_error . "<br>
                                        <strong>Contacte a su administrador.</strong>"
        ];
    }

    echo json_encode($response);
}, $entidad . "asignar_tipo_predio_domicilios");

/*
 * endpoint: PUT /update_domicilio/
 * output:  objeto JSON con el resultado de actualizar el tipo de predio y observaciones de un domicilio
*/
$router->map("PUT", "$entidad/update_domicilio/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $json = file_get_contents("php://input");
    $update_domicilio = json_decode($json);

    $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $USUARIO, &$update_domicilio) {
        if (empty($update_domicilio->ID)) {
            $codigo_error = "DTP-000001";
            $mensaje_error = "El ID del domicilio es obligatorio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $existe = $database->has("TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO", ["AND" => ["ID" => $update_domicilio->ID, "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0]]);
        if (!$existe) {
            $codigo_error = "DTP-000001";
            $mensaje_error = "No se encontró un domicilio con este ID";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if (isset($update_domicilio->PASEO) && empty(trim($update_domicilio->PASEO))) {
            $codigo_error = "DTP-000001";
            $mensaje_error = "El campo Paseo es obligatorio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if (isset($update_domicilio->NUMERO_DE_PREDIO) && empty(trim($update_domicilio->NUMERO_DE_PREDIO))) {
            $codigo_error = "DTP-000001";
            $mensaje_error = "El campo Número de predio es obligatorio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if (isset($update_domicilio->PASEO) && isset($update_domicilio->NUMERO_DE_PREDIO)) {
            $paseo_trim = trim($update_domicilio->PASEO);
            $numero_predio_trim = trim($update_domicilio->NUMERO_DE_PREDIO);
            $existe_duplicado = $database->has("TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO", [
                "AND" => [
                    "PASEO" => $paseo_trim,
                    "NUMERO_DE_PREDIO" => $numero_predio_trim,
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ARCHIVADO" => 0,
                    "ID[!]" => $update_domicilio->ID
                ]
            ]);
            if ($existe_duplicado) {
                $codigo_error = "DTP-000001";
                $mensaje_error = "Ya existe un domicilio con el mismo Paseo y Número de predio";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }
        }

        if (!empty($update_domicilio->ID_TIPO_PREDIO)) {
            $existe_tipo = $database->has("TBL_CUSTOM_DOMTECH_TIPOS_PREDIO", ["AND" => ["ID" => $update_domicilio->ID_TIPO_PREDIO, "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0]]);
            if (!$existe_tipo) {
                $codigo_error = "DTP-000001";
                $mensaje_error = "El tipo de predio especificado no existe";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }
        }

        $datos_actualizar = [];
        if (isset($update_domicilio->PASEO)) {
            $datos_actualizar["PASEO"] = trim($update_domicilio->PASEO);
        }
        if (isset($update_domicilio->NUMERO_DE_PREDIO)) {
            $datos_actualizar["NUMERO_DE_PREDIO"] = trim($update_domicilio->NUMERO_DE_PREDIO);
        }
        if (isset($update_domicilio->ID_TIPO_PREDIO)) {
            $datos_actualizar["ID_TIPO_PREDIO"] = $update_domicilio->ID_TIPO_PREDIO;
        }
        if (isset($update_domicilio->SECCION)) {
            $datos_actualizar["SECCION"] = $update_domicilio->SECCION;
        }
        if (isset($update_domicilio->OBSERVACIONES)) {
            $datos_actualizar["OBSERVACIONES"] = $update_domicilio->OBSERVACIONES;
        }
        $datos_actualizar["USUARIO_ACTUALIZACION"] = $USUARIO;
        $datos_actualizar["FECHA_ACTUALIZACION"] = date("Y-m-d H:i:s");

        $database->update(
            "TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO",
            $datos_actualizar,
            [
                "AND" => [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID" => $update_domicilio->ID
                ]
            ]
        );

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BDD-000003 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;
    }, true);

    if ($respuesta) {
        $response = [
            "response" => "success",
            "title" => "Domicilio actualizado",
            "message" => "Domicilio actualizado correctamente"
        ];
    } else {
        $response = [
            "response" => "error",
            "title" => "Error al actualizar domicilio",
            "message" => "No se pudo actualizar el domicilio debido a un error interno.<br>
                                        Código de error: <strong>" . $codigo_error . "</strong><br>
                                        Mensaje: " . $mensaje_error . "<br>
                                        <strong>Contacte a su administrador.</strong>"
        ];
    }

    echo json_encode($response);
}, $entidad . "update_domicilio");

/*
 * endpoint: DELETE /delete_domicilio/
 * Archiva un domicilio y todas sus relaciones (PREDIO_HABITANTES y PREDIO_HAB_ETIQUETAS)
 * params: id
 * output: objeto JSON con el resultado del intento del borrado lógico
*/
$router->map("DELETE", "$entidad/delete_domicilio/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $id = $_REQUEST["id"];

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $USUARIO, $id, &$other_returns) {
        if (empty($id)) {
            $codigo_error = "DTP-000001";
            $mensaje_error = "El ID del domicilio es obligatorio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $existe = $database->has("TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO", [
            "AND" => [
                "ID" => $id,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]
        ]);

        if (!$existe) {
            $codigo_error = "DTP-000001";
            $mensaje_error = "No existe un domicilio con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $predio_habitantes = $database->select("TBL_CUSTOM_DOMTECH_PREDIO_HABITANTES", ["ID"], [
            "AND" => [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_PREDIO" => $id,
                "ARCHIVADO" => 0
            ]
        ]);

        $ids_predio_habitantes = array_column($predio_habitantes, "ID");

        if (!empty($ids_predio_habitantes)) {
            $database->update("TBL_CUSTOM_DOMTECH_PREDIO_HABITANTES", [
                "ARCHIVADO" => 1,
                "USUARIO_MODIFICACION" => $USUARIO,
                "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
            ], [
                "AND" => [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_PREDIO" => $id,
                    "ARCHIVADO" => 0
                ]
            ]);

            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = "BDD-000003 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if (!empty($ids_predio_habitantes)) {
                $database->update("TBL_CUSTOM_DOMTECH_PREDIO_HAB_ETIQUETAS", [
                    "ARCHIVADO" => 1,
                    "ACTIVO" => 0,
                    "FECHA_CANCELACION" => date("Y-m-d H:i:s"),
                    "USUARIO_MODIFICACION" => $USUARIO,
                    "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
                ], [
                    "AND" => [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_PREDIO_HABITANTE[IN]" => $ids_predio_habitantes,
                        "ARCHIVADO" => 0
                    ]
                ]);
            }

            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = "BDD-000003 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
        }

        $data_update = $database->update("TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO", [
            "ARCHIVADO" => 1,
            "USUARIO_ACTUALIZACION" => $USUARIO,
            "FECHA_MODIFICACION" => date("Y-m-d H:i:s")
        ], [
            "AND" => [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID" => $id
            ]
        ]);

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BDD-000003 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $other_returns["count"] = $data_update->rowCount();
        return true;
    }, true);

    if ($respuesta) {
        $response = [
            "response" => "success",
            "title" => "¡Domicilio eliminado correctamente!",
            "message" => "Se ha(n) eliminado " . $other_returns["count"] . " registro(s)",
            "data" => $other_returns
        ];
    } else {
        $response = [
            "response" => "error",
            "title" => "No se pudo eliminar el domicilio",
            "message" => "No se pudo eliminar el domicilio. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
        ];
    }

    print_r(json_encode($response));
}, $entidad . "delete_domicilio");

/*
 * endpoint: GET /get_all_tipos_predio/
 * output:  objeto JSON con todos los tipos de predio 
*/

$router->map("GET", "$entidad/get_all_tipos_predio/", function () {
    global $INSTANCIA, $database;

    $mensaje_error = "";
    $codigo_error = "";
    $tipo_error = "";

    $response = ["response" => "success"];

    $response['data'] = $database->select('TBL_CUSTOM_DOMTECH_TIPOS_PREDIO', ['ID', 'CLAVE', 'NOMBRE', 'DESCRIPCION', 'ES_ACTIVO'], ['ID_INSTANCIA' => $INSTANCIA, 'ARCHIVADO' => 0]);

    $error_info = $database->error();
    if ($error_info[2]) {
        $codigo_error = "BDD-000003 | " . $error_info[1];
        $mensaje_error = $error_info[2];
        $tipo_error = "CONSULTA SQL";

        $response = [
            "response" => "error",
            "title" => "Error al obtener los tipos de predio",
            "message" => "No se pudo obtener los tipos de predio debido a un error interno.<br> Código de error: <strong>" . $codigo_error . "</strong><br> Mensaje: " . $mensaje_error . "<br> <strong>Contacte a su administrador.</strong>"
        ];
    } else {
        $response = ["response" => "success", "data" => $response['data']];
    }

    print_r(json_encode($response));
}, $entidad . "get_all_tipos_predio");
/*
 * endpoint: POST /insert_tipo_predio/
 * output:  objeto JSON con el resultado de la operación
*/

$router->map('POST', "$entidad/insert_tipo_predio/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $json = file_get_contents("php://input");
    $insert_tipo_predio = json_decode($json);

    $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $USUARIO, &$insert_tipo_predio) {
        $columnas_permitidas = ["CLAVE", "NOMBRE", "DESCRIPCION", "ES_ACTIVO"];
        $keys = array_keys($insert_tipo_predio);
        if (array_diff($keys, $columnas_permitidas)) {
            $codigo_error = "DTP-000001";
            $mensaje_error = "Se encontraron campos que no existen o no se permiten insertar";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        };

        if (empty($insert_tipo_predio->NOMBRE)) {
            $codigo_error = "DTP-000001";
            $mensaje_error = "El campo NOMBRE es obligatorio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $exists = $database->has("TBL_CUSTOM_DOMTECH_TIPOS_PREDIO", ["AND" => ["NOMBRE" => $insert_tipo_predio->NOMBRE, "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0]]);
        if ($exists) {
            $codigo_error = "DTP-000001";
            $mensaje_error = "Ya existe un tipo de predio con este nombre";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $database->insert("TBL_CUSTOM_DOMTECH_TIPOS_PREDIO", [
            "ID_INSTANCIA" => $INSTANCIA,
            "CLAVE" => $insert_tipo_predio->CLAVE ? $insert_tipo_predio->CLAVE : "",
            "NOMBRE" => $insert_tipo_predio->NOMBRE,
            "DESCRIPCION" => $insert_tipo_predio->DESCRIPCION ? $insert_tipo_predio->DESCRIPCION : "",
            "ES_ACTIVO" => $insert_tipo_predio->ES_ACTIVO ? $insert_tipo_predio->ES_ACTIVO : 1,
            "USUARIO_CREACION" => $USUARIO,
            "FECHA_CREACION" => date("Y-m-d H:i:s")
        ]);

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BDD-000003 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;
    }, true);

    if ($respuesta) {
        $response = [
            "response" => "success",
            "title" => "Tipo de predio insertado",
            "message" => "Tipo de predio insertado correctamente"
        ];
    } else {
        $response = [
            "response" => "error",
            "title" => "Error al insertar tipo de predio",
            "message" => "No se pudo insertar el tipo de predio debido a un error interno.<br>
                                        Código de error: <strong>" . $codigo_error . "</strong><br>
                                        Mensaje: " . $mensaje_error . "<br>
                                        <strong>Contacte a su administrador.</strong>"
        ];
    }

    echo json_encode($response);
}, $entidad . "insert_tipo_predio");

/*
 * endpoint: DELETE /delete_tipo_predio/
 * output:  objeto JSON con el resultado de la operación
*/

$router->map('DELETE', "$entidad/delete_tipo_predio/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $delete_id = $_REQUEST["id"];

    $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $USUARIO, &$delete_id) {
        if (empty($delete_id)) {
            $codigo_error = "DTP-000001";
            $mensaje_error = "El ID del tipo de predio es obligatorio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        };

        $exists = $database->has("TBL_CUSTOM_DOMTECH_TIPOS_PREDIO", ["AND" => ["ID" => $delete_id, "ID_INSTANCIA" => $INSTANCIA]]);
        if (!$exists) {
            $codigo_error = "DTP-000001";
            $mensaje_error = "No se encontró un tipo de predio con este ID";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        };

        $database->update("TBL_CUSTOM_DOMTECH_TIPOS_PREDIO", ["ES_ACTIVO" => 0, "ARCHIVADO" => 1, "USUARIO_MODIFICACION" => $USUARIO, "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")], ["AND" => ["ID" => $delete_id, "ID_INSTANCIA" => $INSTANCIA]]);
        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BDD-000003 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        };

        return true;
    });

    if ($respuesta) {
        $response = [
            "response" => "success",
            "title" => "Tipo de predio eliminado",
            "message" => "Tipo de predio eliminado correctamente"
        ];
    } else {
        $response = [
            "response" => "error",
            "title" => "Error al eliminar tipo de predio",
            "message" => "No se pudo eliminar el tipo de predio debido a un error interno.<br>
                                        Código de error: <strong>" . $codigo_error . "</strong><br>
                                        Mensaje: " . $mensaje_error . "<br>
                                        <strong>Contacte a su administrador.</strong>"
        ];
    }

    echo json_encode($response);
}, $entidad . "delete_tipo_predio");

/*
 * endpoint: PUT /update_tipo_predio/
 * output:  objeto JSON con el resultado de la operación
*/

$router->map("PUT", "$entidad/update_tipo_predio/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $json = file_get_contents("php://input");
    $udpate_tipo_predio = json_decode($json);

    $respuesta = $database->action(function ($database) use (&$mensaje_error, &$codigo_error, &$tipo_error, $INSTANCIA, $USUARIO, &$udpate_tipo_predio) {
        $columnas_permitidas = ["CLAVE", "NOMBRE", "DESCRIPCION", "ES_ACTIVO"];
        $keys = array_keys($udpate_tipo_predio);
        if (array_diff($keys, $columnas_permitidas)) {
            $codigo_error = "DTP-000001";
            $mensaje_error = "Se encontraron campos que no existen o no se permiten actualizar";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        };

        if (empty($udpate_tipo_predio->ID)) {
            $codigo_error = "DTP-000001";
            $mensaje_error = "El ID del tipo de predio es obligatorio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        };

        $exists = $database->has("TBL_CUSTOM_DOMTECH_TIPOS_PREDIO", ["AND" => ["ID" => $udpate_tipo_predio->ID, "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0]]);
        if (!$exists) {
            $codigo_error = "DTP-000001";
            $mensaje_error = "No se encontró un tipo de predio con este ID";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        };

        $database->update(
            "TBL_CUSTOM_DOMTECH_TIPOS_PREDIO",
            [
                "CLAVE" => $udpate_tipo_predio->CLAVE ? $udpate_tipo_predio->CLAVE : "",
                "NOMBRE" => $udpate_tipo_predio->NOMBRE,
                "DESCRIPCION" => $udpate_tipo_predio->DESCRIPCION ? $udpate_tipo_predio->DESCRIPCION : "",
                "ES_ACTIVO" => $udpate_tipo_predio->ES_ACTIVO,
                "USUARIO_MODIFICACION" => $USUARIO,
                "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
            ],
            ["AND" => ["ID" => $udpate_tipo_predio->ID, "ID_INSTANCIA" => $INSTANCIA]]
        );
        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BDD-000003 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        };

        return true;
    });

    if ($respuesta) {
        $response = [
            "response" => "success",
            "title" => "Tipo de predio actualizado",
            "message" => "Tipo de predio actualizado correctamente"
        ];
    } else {
        $response = [
            "response" => "error",
            "title" => "Error al actualizar tipo de predio",
            "message" => "No se pudo actualizar el tipo de predio debido a un error interno.<br>
                                        Código de error: <strong>" . $codigo_error . "</strong><br>
                                        Mensaje: " . $mensaje_error . "<br>
                                        <strong>Contacte a su administrador.</strong>"
        ];
    }

    echo json_encode($response);
}, $entidad . "update_tipo_predio");

/*
 * endpoint: GET /obtener_habitantes/
 * output:  objeto JSON con los habitantes del fraccionamiento
*/

$router->map("GET", "$entidad/obtener_habitantes/", function () {
    global $INSTANCIA, $USUARIO, $database;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, &$habitantes) {
        $sql = "SELECT 
            h.ID,
            h.NOMBRE,
            h.APELLIDO_PATERNO,
            h.APELLIDO_MATERNO,
            h.TELEFONO,
            h.CELULAR,
            h.EMAIL,
            h.RFC,
            h.ES_PERSONA_MORAL,
            h.NOTAS,
            c.PASEO,
            c.NUMERO_DE_PREDIO AS NUMERO_PREDIO,
            c.ID AS ID_PREDIO,
            tp.NOMBRE AS TIPO_PREDIO_NOMBRE,
            ph.TIPO_RELACION,
            ph.ES_RESPONSABLE_PAGO,
            ph.ES_PRINCIPAL,
            ph.REQUIERE_FACTURA_DEFAULT,
            ph.FECHA_INICIO,
            ph.FECHA_FIN,
            ph.OBSERVACIONES,
            c.OBSERVACIONES AS OBSERVACIONES_PREDIO,
            ph.ID AS ID_PREDIO_HABITANTE,
            pe.ID AS ID_ETIQUETA_REGISTRO,
            pe.ID_ETIQUETA,
            pe.MOTIVO AS ETIQUETA_MOTIVO,
            pe.ACTIVO AS ETIQUETA_ACTIVO,
            er.NOMBRE AS ETIQUETA_NOMBRE,
            er.ID AS ID_ETIQUETA,
            er.COLOR_HEX AS ETIQUETA_COLOR
        FROM TBL_CUSTOM_DOMTECH_HABITANTES h
        INNER JOIN TBL_CUSTOM_DOMTECH_PREDIO_HABITANTES ph ON h.ID = ph.ID_HABITANTE
        INNER JOIN TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO c ON ph.ID_PREDIO = c.ID
        LEFT JOIN TBL_CUSTOM_DOMTECH_TIPOS_PREDIO tp ON c.ID_TIPO_PREDIO = tp.ID AND c.ID_INSTANCIA = tp.ID_INSTANCIA
        LEFT JOIN TBL_CUSTOM_DOMTECH_PREDIO_HAB_ETIQUETAS pe ON ph.ID = pe.ID_PREDIO_HABITANTE
        LEFT JOIN TBL_CUSTOM_DOMTECH_ETIQUETAS_RESIDENTE er ON pe.ID_ETIQUETA = er.ID
        WHERE h.ID_INSTANCIA = :instancia
            AND h.ARCHIVADO = 0
            AND ph.ARCHIVADO = 0
            AND c.ARCHIVADO = 0
        ORDER BY h.ID ASC";

        $datos_habitantes = $database->query($sql, [":instancia" => $INSTANCIA])->fetchAll(PDO::FETCH_ASSOC);

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BD-000000000 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $habitantes_agrupados = [];
        $habitantes_index = [];
        $domicilios_index = [];

        foreach ($datos_habitantes as $row) {
            $id_habitante = $row["ID"];

            if (!isset($habitantes_index[$id_habitante])) {
                $habitante = [
                    "ID" => $row["ID"],
                    "NOMBRE" => $row["NOMBRE"],
                    "APELLIDO_PATERNO" => $row["APELLIDO_PATERNO"],
                    "APELLIDO_MATERNO" => $row["APELLIDO_MATERNO"],
                    "TELEFONO" => $row["TELEFONO"],
                    "CELULAR" => $row["CELULAR"],
                    "EMAIL" => $row["EMAIL"],
                    "RFC" => $row["RFC"],
                    "ES_PERSONA_MORAL" => $row["ES_PERSONA_MORAL"],
                    "NOTAS" => $row["NOTAS"],
                    "DOMICILIOS" => []
                ];

                $habitantes_agrupados[] = $habitante;
                $habitantes_index[$id_habitante] = count($habitantes_agrupados) - 1;
                $domicilios_index[$id_habitante] = [];
            }

            if (!empty($row["ID_PREDIO"])) {
                $id_predio = $row["ID_PREDIO"];
                $habitante_idx = $habitantes_index[$id_habitante];

                if (!isset($domicilios_index[$id_habitante][$id_predio])) {
                    $tipo_predio_nombre = null;
                    if (!empty($row["TIPO_PREDIO_NOMBRE"])) {
                        $tipo_predio_nombre = $row["TIPO_PREDIO_NOMBRE"];
                    }
                    $observaciones = null;
                    if (isset($row["OBSERVACIONES"])) {
                        $observaciones = $row["OBSERVACIONES"];
                    }
                    $domicilio = [
                        "ID_PREDIO" => $row["ID_PREDIO"],
                        "PASEO" => $row["PASEO"],
                        "NUMERO_PREDIO" => $row["NUMERO_PREDIO"],
                        "TIPO_PREDIO_NOMBRE" => $tipo_predio_nombre,
                        "TIPO_RELACION" => [],
                        "ETIQUETAS" => [],
                        "ES_RESPONSABLE_PAGO" => $row["ES_RESPONSABLE_PAGO"] ?? 0,
                        "ES_PRINCIPAL" => $row["ES_PRINCIPAL"] ?? 0,
                        "REQUIERE_FACTURA_DEFAULT" => $row["REQUIERE_FACTURA_DEFAULT"] ?? 0,
                        "FECHA_INICIO" => $row["FECHA_INICIO"] ?? null,
                        "FECHA_FIN" => $row["FECHA_FIN"] ?? null,
                        "OBSERVACIONES" => $observaciones
                    ];

                    $habitantes_agrupados[$habitante_idx]["DOMICILIOS"][] = $domicilio;
                    $domicilios_index[$id_habitante][$id_predio] = count($habitantes_agrupados[$habitante_idx]["DOMICILIOS"]) - 1;
                }

                if (!empty($row["TIPO_RELACION"])) {
                    $tipo_relacion = $row["TIPO_RELACION"];
                    $domicilio_idx = $domicilios_index[$id_habitante][$id_predio];
                    if (!in_array($tipo_relacion, $habitantes_agrupados[$habitante_idx]["DOMICILIOS"][$domicilio_idx]["TIPO_RELACION"])) {
                        $habitantes_agrupados[$habitante_idx]["DOMICILIOS"][$domicilio_idx]["TIPO_RELACION"][] = $tipo_relacion;
                    }
                    if (!isset($habitantes_agrupados[$habitante_idx]["DOMICILIOS"][$domicilio_idx]["TIPO_RELACION_DETALLE"])) {
                        $habitantes_agrupados[$habitante_idx]["DOMICILIOS"][$domicilio_idx]["TIPO_RELACION_DETALLE"] = [];
                    }
                    $es_principal = $row["ES_PRINCIPAL"] ?? 0;
                    $tipo_relacion_detalle_key = array_search($tipo_relacion, array_column($habitantes_agrupados[$habitante_idx]["DOMICILIOS"][$domicilio_idx]["TIPO_RELACION_DETALLE"], "TIPO_RELACION"));
                    if ($tipo_relacion_detalle_key === false) {
                        $habitantes_agrupados[$habitante_idx]["DOMICILIOS"][$domicilio_idx]["TIPO_RELACION_DETALLE"][] = [
                            "TIPO_RELACION" => $tipo_relacion,
                            "ES_PRINCIPAL" => $es_principal
                        ];
                    } else {
                        if ($es_principal == 1) {
                            $habitantes_agrupados[$habitante_idx]["DOMICILIOS"][$domicilio_idx]["TIPO_RELACION_DETALLE"][$tipo_relacion_detalle_key]["ES_PRINCIPAL"] = $es_principal;
                        }
                    }
                }

                if (!empty($row["ID_ETIQUETA"]) && isset($row["ETIQUETA_ACTIVO"]) && $row["ETIQUETA_ACTIVO"] == 1) {
                    $domicilio_idx = $domicilios_index[$id_habitante][$id_predio];
                    $etiqueta_existe = false;
                    foreach ($habitantes_agrupados[$habitante_idx]["DOMICILIOS"][$domicilio_idx]["ETIQUETAS"] as $etiqueta_existente) {
                        if ($etiqueta_existente["ID_ETIQUETA"] == $row["ID_ETIQUETA"]) {
                            $etiqueta_existe = true;
                            break;
                        }
                    }
                    if (!$etiqueta_existe) {
                        $habitantes_agrupados[$habitante_idx]["DOMICILIOS"][$domicilio_idx]["ETIQUETAS"][] = [
                            "ID_ETIQUETA" => $row["ID_ETIQUETA"],
                            "ID_ETIQUETA_REGISTRO" => $row["ID_ETIQUETA_REGISTRO"] ?? null,
                            "MOTIVO" => $row["ETIQUETA_MOTIVO"] ?? null,
                            "NOMBRE" => $row["ETIQUETA_NOMBRE"] ?? null,
                            "COLOR" => $row["ETIQUETA_COLOR"] ?? null
                        ];
                    }
                }
            }
        }

        foreach ($habitantes_agrupados as $key => $habitante) {
            if (empty($habitante["DOMICILIOS"])) {
                $habitantes_agrupados[$key]["DOMICILIOS"] = [];
            } else {
                foreach ($habitante["DOMICILIOS"] as $dom_key => $domicilio) {
                    $es_principal_por_tipo = [];
                    if (isset($domicilio["TIPO_RELACION_DETALLE"]) && is_array($domicilio["TIPO_RELACION_DETALLE"])) {
                        foreach ($domicilio["TIPO_RELACION_DETALLE"] as $detalle) {
                            if (isset($detalle["TIPO_RELACION"])) {
                                $es_principal_por_tipo[$detalle["TIPO_RELACION"]] = ($detalle["ES_PRINCIPAL"] ?? 0) == 1;
                            }
                        }
                    }
                    $habitantes_agrupados[$key]["DOMICILIOS"][$dom_key]["ES_PRINCIPAL_POR_TIPO"] = $es_principal_por_tipo;
                }
            }
        }

        $habitantes = $habitantes_agrupados;

        return true;
    }, true);

    if (!$mensaje_error) {
        $response = [
            "response" => "success",
            "title" => "¡Datos obtenidos correctamente!",
            "message" => "Se han obtenido los datos correctamente",
            "data" => $habitantes
        ];
    } else {
        $response = [
            "response" => "error",
            "title" => "No se pudo obtener la información",
            "message" => "No se pudo obtener la información. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
        ];
    }

    print_r(json_encode($response));
}, $entidad . "obtener_habitantes");

/*
 * endpoint: GET /get_predios_por_paseo/
 * output:  objeto JSON con los predios del paseo especificado
*/
$router->map("GET", "$entidad/get_predios_por_paseo/", function () {
    global $INSTANCIA, $database;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $paseo = isset($_REQUEST["paseo"]) ? trim($_REQUEST["paseo"]) : "";

    if (empty($paseo)) {
        $response = [
            "response" => "error",
            "title" => "Error al obtener predios",
            "message" => "El parámetro paseo es obligatorio"
        ];
        print_r(json_encode($response));
        return;
    }

    $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $paseo, &$predios) {
        $predios = $database->select(
            "TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO",
            [
                "ID",
                "NUMERO_DE_PREDIO",
                "PASEO",
                "PROPIETARIO",
                "SECCION",
                "OBSERVACIONES"
            ],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "PASEO" => $paseo,
                "ORDER" => ["NUMERO_DE_PREDIO" => "ASC"]
            ]
        );

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BD-000000000 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;
    }, true);

    if (!$mensaje_error) {
        $response = [
            "response" => "success",
            "title" => "¡Datos obtenidos correctamente!",
            "message" => "Se han obtenido los datos correctamente",
            "data" => $predios
        ];
    } else {
        $response = [
            "response" => "error",
            "title" => "No se pudo obtener la información",
            "message" => "No se pudo obtener la información. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
        ];
    }

    print_r(json_encode($response));
}, $entidad . "get_predios_por_paseo");

/*
 * endpoint: GET /get_all_etiquetas/
 * output:  objeto JSON con todas las etiquetas de residentes
*/
$router->map("GET", "$entidad/obtener_etiquetas/", function () {
    global $INSTANCIA, $database;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, &$etiquetas) {
        $etiquetas = $database->select(
            "TBL_CUSTOM_DOMTECH_ETIQUETAS_RESIDENTE",
            [
                "ID",
                "NOMBRE",
                "DESCRIPCION",
                "COLOR_HEX",
                "ES_SISTEMA",
                "ES_MOROSIDAD"
            ],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "ORDER" => ["ID" => "ASC"]
            ]
        );

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BD-000000000 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;
    }, true);

    if (!$mensaje_error) {
        $response = [
            "response" => "success",
            "title" => "¡Datos obtenidos correctamente!",
            "message" => "Se han obtenido los datos correctamente",
            "data" => $etiquetas
        ];
    } else {
        $response = [
            "response" => "error",
            "title" => "No se pudo obtener la información",
            "message" => "No se pudo obtener la información. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
        ];
    }

    print_r(json_encode($response));
}, $entidad . "obtener_etiquetas");

/*
 * endpoint: POST /insert_etiqueta/
 * output:  objeto JSON con el resultado de la operación
*/
$router->map("POST", "$entidad/insert_etiqueta/", function () {
    global $INSTANCIA, $USUARIO, $database;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_etiqueta = file_get_contents("php://input");
    $insert_etiqueta = json_decode($json_etiqueta, true);

    $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$insert_etiqueta, &$other_returns) {
        if (!isset($insert_etiqueta["NOMBRE"]) || empty($insert_etiqueta["NOMBRE"])) {
            $codigo_error = "ERR-000000000 | Falta campo NOMBRE";
            $mensaje_error = "El campo NOMBRE es obligatorio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $nombre_duplicado = $database->has(
            "TBL_CUSTOM_DOMTECH_ETIQUETAS_RESIDENTE",
            [
                "AND" => [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ARCHIVADO" => 0,
                    "NOMBRE" => $insert_etiqueta["NOMBRE"]
                ]
            ]
        );

        if ($nombre_duplicado) {
            $codigo_error = "ERR-000000001 | Nombre duplicado";
            $mensaje_error = "Ya existe una etiqueta con el nombre '" . $insert_etiqueta["NOMBRE"] . "' que no está archivada";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if (isset($insert_etiqueta["COLOR_HEX"]) && !empty($insert_etiqueta["COLOR_HEX"])) {
            $color_hex = trim($insert_etiqueta["COLOR_HEX"]);
            if (!preg_match("/^#[0-9A-Fa-f]{6}$/", $color_hex)) {
                $codigo_error = "ERR-000000002 | Formato de color inválido";
                $mensaje_error = "El color hexadecimal debe tener el formato #RRGGBB (ejemplo: #FF0000)";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }
        }

        if (isset($insert_etiqueta["ES_SISTEMA"]) && $insert_etiqueta["ES_SISTEMA"] != 0 && $insert_etiqueta["ES_SISTEMA"] != 1) {
            $codigo_error = "ERR-000000003 | Valor inválido para ES_SISTEMA";
            $mensaje_error = "El campo ES_SISTEMA debe ser 0 o 1";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if (isset($insert_etiqueta["ES_MOROSIDAD"]) && $insert_etiqueta["ES_MOROSIDAD"] != 0 && $insert_etiqueta["ES_MOROSIDAD"] != 1) {
            $codigo_error = "ERR-000000004 | Valor inválido para ES_MOROSIDAD";
            $mensaje_error = "El campo ES_MOROSIDAD debe ser 0 o 1";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $insert_etiqueta["ID_INSTANCIA"] = $INSTANCIA;
        $insert_etiqueta["USUARIO_CREACION"] = $USUARIO;

        $data_insert = $database->insert(
            "TBL_CUSTOM_DOMTECH_ETIQUETAS_RESIDENTE",
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "NOMBRE" => $insert_etiqueta["NOMBRE"],
                "DESCRIPCION" => $insert_etiqueta["DESCRIPCION"] ?? null,
                "COLOR_HEX" => $insert_etiqueta["COLOR_HEX"] ?? "#000000",
                "ES_SISTEMA" => $insert_etiqueta["ES_SISTEMA"] ?? 0,
                "ES_MOROSIDAD" => $insert_etiqueta["ES_MOROSIDAD"] ?? 0,
                "USUARIO_CREACION" => $USUARIO
            ]
        );

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BD-000000000 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $other_returns["count"] = 1;
        $other_returns["inserted"] = $insert_etiqueta;

        return true;
    }, true);

    if (!$mensaje_error) {
        $response = [
            "response" => "success",
            "title" => "¡Datos guardados correctamente!",
            "message" => "Se ha(n) insertado " . $other_returns["count"] . " registro(s)",
            "data" => $other_returns
        ];
    } else {
        $response = [
            "response" => "error",
            "title" => "No se pudo guardar la información",
            "message" => "No se pudo guardar la información. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
        ];
    }

    print_r(json_encode($response));
}, $entidad . "_insert_etiqueta");

/*
 * endpoint: PUT /update_etiqueta/
 * output:  objeto JSON con el resultado de la operación
*/
$router->map("PUT", "$entidad/update_etiqueta/", function () {
    global $INSTANCIA, $USUARIO, $database;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_etiqueta = file_get_contents("php://input");
    $update_etiqueta = json_decode($json_etiqueta, true);

    $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$update_etiqueta, &$other_returns) {
        if (!isset($update_etiqueta["ID"])) {
            $codigo_error = "ERR-000000000 | Falta campo ID";
            $mensaje_error = "El endpoint requiere el campo ID para actualizar el registro";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if (!isset($update_etiqueta["NOMBRE"]) || empty($update_etiqueta["NOMBRE"])) {
            $codigo_error = "ERR-000000000 | Falta campo NOMBRE";
            $mensaje_error = "El campo NOMBRE es obligatorio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $existe = $database->has(
            "TBL_CUSTOM_DOMTECH_ETIQUETAS_RESIDENTE",
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "ID" => $update_etiqueta["ID"]
            ]
        );

        if (!$existe) {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe una etiqueta con este ID o no está vinculada con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $nombre_duplicado = $database->has(
            "TBL_CUSTOM_DOMTECH_ETIQUETAS_RESIDENTE",
            [
                "AND" => [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ARCHIVADO" => 0,
                    "NOMBRE" => $update_etiqueta["NOMBRE"],
                    "ID[!]" => $update_etiqueta["ID"]
                ]
            ]
        );

        if ($nombre_duplicado) {
            $codigo_error = "ERR-000000001 | Nombre duplicado";
            $mensaje_error = "Ya existe una etiqueta con el nombre '" . $update_etiqueta["NOMBRE"];
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if (isset($update_etiqueta["COLOR_HEX"]) && !empty($update_etiqueta["COLOR_HEX"])) {
            $color_hex = trim($update_etiqueta["COLOR_HEX"]);
            if (!preg_match("/^#[0-9A-Fa-f]{6}$/", $color_hex)) {
                $codigo_error = "ERR-000000002 | Formato de color inválido";
                $mensaje_error = "El color hexadecimal debe tener el formato #RRGGBB (ejemplo: #FF0000)";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }
        }

        if (isset($update_etiqueta["ES_SISTEMA"]) && $update_etiqueta["ES_SISTEMA"] != 0 && $update_etiqueta["ES_SISTEMA"] != 1) {
            $codigo_error = "ERR-000000003 | Valor inválido para ES_SISTEMA";
            $mensaje_error = "El campo ES_SISTEMA debe ser 0 o 1";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if (isset($update_etiqueta["ES_MOROSIDAD"]) && $update_etiqueta["ES_MOROSIDAD"] != 0 && $update_etiqueta["ES_MOROSIDAD"] != 1) {
            $codigo_error = "ERR-000000004 | Valor inválido para ES_MOROSIDAD";
            $mensaje_error = "El campo ES_MOROSIDAD debe ser 0 o 1";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data_update = $database->update(
            "TBL_CUSTOM_DOMTECH_ETIQUETAS_RESIDENTE",
            [
                "NOMBRE" => $update_etiqueta["NOMBRE"],
                "DESCRIPCION" => $update_etiqueta["DESCRIPCION"] ?? null,
                "COLOR_HEX" => $update_etiqueta["COLOR_HEX"] ?? "#000000",
                "ES_SISTEMA" => $update_etiqueta["ES_SISTEMA"] ?? 0,
                "ES_MOROSIDAD" => $update_etiqueta["ES_MOROSIDAD"] ?? 0,
                "USUARIO_MODIFICACION" => $USUARIO
            ],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "ID" => $update_etiqueta["ID"]
            ]
        );

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BD-000000000 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $other_returns["count"] = $data_update->rowCount();
        $other_returns["updated"] = $update_etiqueta;

        return true;
    }, true);

    if (!$mensaje_error) {
        $response = [
            "response" => "success",
            "title" => "¡Datos actualizados correctamente!",
            "message" => "Se ha(n) actualizado " . $other_returns["count"] . " registro(s)",
            "data" => $other_returns
        ];
    } else {
        $response = [
            "response" => "error",
            "title" => "No se pudo actualizar la información",
            "message" => "No se pudo actualizar la información. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
        ];
    }

    print_r(json_encode($response));
}, $entidad . "_update_etiqueta");

/*
 * endpoint: DELETE /delete_etiqueta/
 * output:  objeto JSON con el resultado de la operación
*/
$router->map("DELETE", "$entidad/delete_etiqueta/", function () {
    global $INSTANCIA, $USUARIO, $database;

    $id = $_REQUEST["id"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id, &$other_returns) {
        $existe = $database->has(
            "TBL_CUSTOM_DOMTECH_ETIQUETAS_RESIDENTE",
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "ID" => $id
            ]
        );

        if (!$existe) {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe una etiqueta con este ID o no está vinculada con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data_update = $database->update(
            "TBL_CUSTOM_DOMTECH_ETIQUETAS_RESIDENTE",
            [
                "ARCHIVADO" => 1
            ],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID" => $id
            ]
        );

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BD-000000000 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $other_returns["count"] = $data_update->rowCount();
        return true;
    }, true);

    if (!$mensaje_error) {
        $response = [
            "response" => "success",
            "title" => "¡Datos eliminados correctamente!",
            "message" => "Se ha(n) eliminado " . $other_returns["count"] . " registro(s)",
            "data" => $other_returns
        ];
    } else {
        $response = [
            "response" => "error",
            "title" => "No se pudo eliminar la información",
            "message" => "No se pudo eliminar la información. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
        ];
    }

    print_r(json_encode($response));
}, $entidad . "_delete_etiqueta");

/*
 * endpoint: POST /insertar_habitante/
 * output:  objeto JSON con el resultado de la operación
*/

$router->map("POST", "$entidad/insert_habitante/", function () {
    global $INSTANCIA, $USUARIO, $database;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_habitante = file_get_contents("php://input");
    $insert_habitante = json_decode($json_habitante, true);

    $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$insert_habitante, &$other_returns) {
        if (!isset($insert_habitante["NOMBRE"]) || empty($insert_habitante["NOMBRE"])) {
            $codigo_error = "ERR-000000000 | Falta campo NOMBRE";
            $mensaje_error = "El campo NOMBRE es obligatorio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if (!isset($insert_habitante["APELLIDO_PATERNO"]) || empty($insert_habitante["APELLIDO_PATERNO"])) {
            $codigo_error = "ERR-000000000 | Falta campo APELLIDO_PATERNO";
            $mensaje_error = "El campo APELLIDO_PATERNO es obligatorio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if (!isset($insert_habitante["APELLIDO_MATERNO"]) || empty($insert_habitante["APELLIDO_MATERNO"])) {
            $codigo_error = "ERR-000000000 | Falta campo APELLIDO_MATERNO";
            $mensaje_error = "El campo APELLIDO_MATERNO es obligatorio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if (!isset($insert_habitante["DOMICILIOS"]) || !is_array($insert_habitante["DOMICILIOS"]) || count($insert_habitante["DOMICILIOS"]) === 0) {
            $codigo_error = "ERR-000000000 | Falta campo DOMICILIOS";
            $mensaje_error = "Debe agregar al menos un domicilio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        foreach ($insert_habitante["DOMICILIOS"] as $index => $domicilio) {
            if (!isset($domicilio["ID_PREDIO"]) || empty($domicilio["ID_PREDIO"])) {
                $codigo_error = "ERR-000000000 | Falta campo ID_PREDIO";
                $mensaje_error = "El campo ID_PREDIO es obligatorio en el domicilio " . ($index + 1);
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }

            if (!isset($domicilio["TIPO_RELACION"]) || empty($domicilio["TIPO_RELACION"])) {
                $codigo_error = "ERR-000000000 | Falta campo TIPO_RELACION";
                $mensaje_error = "El campo TIPO_RELACION es obligatorio en el domicilio " . ($index + 1);
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }

            $existe_predio = $database->has(
                "TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ARCHIVADO" => 0,
                    "ID" => $domicilio["ID_PREDIO"]
                ]
            );

            if (!$existe_predio) {
                $codigo_error = "ERR-000000000 | Predio no encontrado";
                $mensaje_error = "No existe un predio con ID " . $domicilio["ID_PREDIO"] . " en el domicilio " . ($index + 1) . " o no está vinculado con la instancia";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }

            if (isset($domicilio["ETIQUETAS"]) && is_array($domicilio["ETIQUETAS"]) && count($domicilio["ETIQUETAS"]) > 0) {
                foreach ($domicilio["ETIQUETAS"] as $etiqueta) {
                    if (isset($etiqueta["ID_ETIQUETA"]) && !empty($etiqueta["ID_ETIQUETA"])) {
                        $existe_etiqueta = $database->has(
                            "TBL_CUSTOM_DOMTECH_ETIQUETAS_RESIDENTE",
                            [
                                "ID_INSTANCIA" => $INSTANCIA,
                                "ARCHIVADO" => 0,
                                "ID" => $etiqueta["ID_ETIQUETA"]
                            ]
                        );

                        if (!$existe_etiqueta) {
                            $codigo_error = "ERR-000000000 | Etiqueta no encontrada";
                            $mensaje_error = "No existe una etiqueta con ID " . $etiqueta["ID_ETIQUETA"] . " en el domicilio " . ($index + 1) . " o no está vinculada con la instancia";
                            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                            return false;
                        }
                    }
                }
            }
        }

        $insert_habitante["ID_INSTANCIA"] = $INSTANCIA;
        $insert_habitante["USUARIO_CREACION"] = $USUARIO;

        $data_insert = $database->insert(
            "TBL_CUSTOM_DOMTECH_HABITANTES",
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "NOMBRE" => $insert_habitante["NOMBRE"],
                "APELLIDO_PATERNO" => $insert_habitante["APELLIDO_PATERNO"],
                "APELLIDO_MATERNO" => $insert_habitante["APELLIDO_MATERNO"],
                "TELEFONO" => $insert_habitante["TELEFONO"] ?? null,
                "CELULAR" => $insert_habitante["CELULAR"] ?? null,
                "EMAIL" => $insert_habitante["EMAIL"] ?? null,
                "RFC" => $insert_habitante["RFC"] ?? null,
                "ES_PERSONA_MORAL" => $insert_habitante["ES_PERSONA_MORAL"] ?? 0,
                "NOTAS" => $insert_habitante["NOTAS"] ?? null,
                "USUARIO_CREACION" => $USUARIO
            ]
        );

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BD-000000000 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $id_habitante = $database->id();
        $total_registros_predio_habitante = 0;

        foreach ($insert_habitante["DOMICILIOS"] as $domicilio) {
            $tipos_relacion = is_array($domicilio["TIPO_RELACION"]) ? $domicilio["TIPO_RELACION"] : [$domicilio["TIPO_RELACION"]];

            foreach ($tipos_relacion as $tipo_relacion) {
                $es_principal = 0;
                if (isset($domicilio["ES_PRINCIPAL_POR_TIPO"]) && isset($domicilio["ES_PRINCIPAL_POR_TIPO"][$tipo_relacion])) {
                    $es_principal = ($domicilio["ES_PRINCIPAL_POR_TIPO"][$tipo_relacion] === true || $domicilio["ES_PRINCIPAL_POR_TIPO"][$tipo_relacion] == 1) ? 1 : 0;
                }

                $data_insert_predio_habitante = $database->insert(
                    "TBL_CUSTOM_DOMTECH_PREDIO_HABITANTES",
                    [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_PREDIO" => $domicilio["ID_PREDIO"],
                        "ID_HABITANTE" => $id_habitante,
                        "TIPO_RELACION" => $tipo_relacion,
                        "ES_RESPONSABLE_PAGO" => $domicilio["ES_RESPONSABLE_PAGO"] ?? 0,
                        "REQUIERE_FACTURA_DEFAULT" => $domicilio["REQUIERE_FACTURA_DEFAULT"] ?? 0,
                        "ES_PRINCIPAL" => $es_principal,
                        "FECHA_INICIO" => $domicilio["FECHA_INICIO"] ?? null,
                        "FECHA_FIN" => $domicilio["FECHA_FIN"] ?? null,
                        "OBSERVACIONES" => $domicilio["OBSERVACIONES"] ?? null,
                        "USUARIO_CREACION" => $USUARIO
                    ]
                );

                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = "BD-000000000 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    $other_returns["query"] = $database->last();
                    return false;
                }

                $id_predio_habitante = $database->id();
                $total_registros_predio_habitante++;

                if (isset($domicilio["ETIQUETAS"]) && is_array($domicilio["ETIQUETAS"]) && count($domicilio["ETIQUETAS"]) > 0) {
                    foreach ($domicilio["ETIQUETAS"] as $etiqueta) {
                        if (isset($etiqueta["ID_ETIQUETA"]) && !empty($etiqueta["ID_ETIQUETA"])) {
                            $etiqueta_existente = $database->get(
                                "TBL_CUSTOM_DOMTECH_PREDIO_HAB_ETIQUETAS",
                                ["ID", "ACTIVO", "ARCHIVADO"],
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_PREDIO_HABITANTE" => $id_predio_habitante,
                                    "ID_ETIQUETA" => $etiqueta["ID_ETIQUETA"]
                                ]
                            );

                            if ($etiqueta_existente && ($etiqueta_existente["ARCHIVADO"] ?? 0) == 0) {
                                $data_update_etiqueta = $database->update(
                                    "TBL_CUSTOM_DOMTECH_PREDIO_HAB_ETIQUETAS",
                                    [
                                        "ACTIVO" => 1,
                                        "MOTIVO" => $etiqueta["MOTIVO"] ?? null,
                                        "FECHA_ASIGNACION" => date("Y-m-d H:i:s"),
                                        "FECHA_CANCELACION" => null,
                                        "USUARIO_MODIFICACION" => $USUARIO,
                                        "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
                                    ],
                                    [
                                        "ID" => $etiqueta_existente["ID"]
                                    ]
                                );

                                $error_info = $database->error();
                                if ($error_info[2]) {
                                    $codigo_error = "BD-000000000 | " . $error_info[1];
                                    $mensaje_error = $error_info[2];
                                    $tipo_error = "CONSULTA SQL";
                                    $other_returns["query"] = $database->last();
                                    return false;
                                }
                            } else {
                                $data_insert_etiqueta = $database->insert(
                                    "TBL_CUSTOM_DOMTECH_PREDIO_HAB_ETIQUETAS",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID_PREDIO_HABITANTE" => $id_predio_habitante,
                                        "ID_ETIQUETA" => $etiqueta["ID_ETIQUETA"],
                                        "MOTIVO" => $etiqueta["MOTIVO"] ?? null,
                                        "ORIGEN" => "MANUAL",
                                        "ACTIVO" => 1,
                                        "FECHA_ASIGNACION" => date("Y-m-d H:i:s"),
                                        "USUARIO_CREACION" => $USUARIO
                                    ]
                                );

                                $error_info = $database->error();
                                if ($error_info[2]) {
                                    $codigo_error = "BD-000000000 | " . $error_info[1];
                                    $mensaje_error = $error_info[2];
                                    $tipo_error = "CONSULTA SQL";
                                    $other_returns["query"] = $database->last();
                                    return false;
                                }
                            }
                        }
                    }
                }
            }
        }

        $other_returns["count"] = $total_registros_predio_habitante;
        $other_returns["inserted"] = $insert_habitante;

        return true;
    }, true);

    if (!$mensaje_error) {
        $response = [
            "response" => "success",
            "title" => "¡Datos guardados correctamente!",
            "message" => "Se ha(n) insertado " . $other_returns["count"] . " registro(s)",
            "data" => $other_returns
        ];
    } else {
        $response = [
            "response" => "error",
            "title" => "No se pudo guardar la información",
            "message" => "No se pudo guardar la información. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
        ];
    }

    print_r(json_encode($response));
}, $entidad . "_insert_habitante");

/*
 * endpoint: PUT /update_habitante/
 * output:  objeto JSON con el resultado de la operación
*/
$router->map("PUT", "$entidad/update_habitante/", function () {
    global $INSTANCIA, $USUARIO, $database;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_habitante = file_get_contents("php://input");
    $update_habitante = json_decode($json_habitante, true);

    $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$update_habitante, &$other_returns) {
        if (!isset($update_habitante["ID"])) {
            $codigo_error = "ERR-000000000 | Falta campo ID";
            $mensaje_error = "El endpoint requiere el campo ID para actualizar el registro";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if (!isset($update_habitante["NOMBRE"]) || empty($update_habitante["NOMBRE"])) {
            $codigo_error = "ERR-000000000 | Falta campo NOMBRE";
            $mensaje_error = "El campo NOMBRE es obligatorio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if (!isset($update_habitante["APELLIDO_PATERNO"]) || empty($update_habitante["APELLIDO_PATERNO"])) {
            $codigo_error = "ERR-000000000 | Falta campo APELLIDO_PATERNO";
            $mensaje_error = "El campo APELLIDO_PATERNO es obligatorio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if (!isset($update_habitante["APELLIDO_MATERNO"]) || empty($update_habitante["APELLIDO_MATERNO"])) {
            $codigo_error = "ERR-000000000 | Falta campo APELLIDO_MATERNO";
            $mensaje_error = "El campo APELLIDO_MATERNO es obligatorio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $existe_habitante = $database->has(
            "TBL_CUSTOM_DOMTECH_HABITANTES",
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "ID" => $update_habitante["ID"]
            ]
        );

        if (!$existe_habitante) {
            $codigo_error = "ERR-000000000 | Habitante no encontrado";
            $mensaje_error = "No existe un habitante con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if (!isset($update_habitante["DOMICILIOS"]) || !is_array($update_habitante["DOMICILIOS"]) || count($update_habitante["DOMICILIOS"]) === 0) {
            $codigo_error = "ERR-000000000 | Falta campo DOMICILIOS";
            $mensaje_error = "Debe agregar al menos un domicilio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        foreach ($update_habitante["DOMICILIOS"] as $index => $domicilio) {
            if (!isset($domicilio["ID_PREDIO"]) || empty($domicilio["ID_PREDIO"])) {
                $codigo_error = "ERR-000000000 | Falta campo ID_PREDIO";
                $mensaje_error = "El campo ID_PREDIO es obligatorio en el domicilio " . ($index + 1);
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }

            if (!isset($domicilio["TIPO_RELACION"]) || empty($domicilio["TIPO_RELACION"])) {
                $codigo_error = "ERR-000000000 | Falta campo TIPO_RELACION";
                $mensaje_error = "El campo TIPO_RELACION es obligatorio en el domicilio " . ($index + 1);
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }

            $existe_predio = $database->has(
                "TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ARCHIVADO" => 0,
                    "ID" => $domicilio["ID_PREDIO"]
                ]
            );

            if (!$existe_predio) {
                $codigo_error = "ERR-000000000 | Predio no encontrado";
                $mensaje_error = "No existe un predio con ID " . $domicilio["ID_PREDIO"] . " en el domicilio " . ($index + 1) . " o no está vinculado con la instancia";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }

            if (isset($domicilio["ETIQUETAS"]) && is_array($domicilio["ETIQUETAS"]) && count($domicilio["ETIQUETAS"]) > 0) {
                foreach ($domicilio["ETIQUETAS"] as $etiqueta) {
                    if (isset($etiqueta["ID_ETIQUETA"]) && !empty($etiqueta["ID_ETIQUETA"])) {
                        $existe_etiqueta = $database->has(
                            "TBL_CUSTOM_DOMTECH_ETIQUETAS_RESIDENTE",
                            [
                                "ID_INSTANCIA" => $INSTANCIA,
                                "ARCHIVADO" => 0,
                                "ID" => $etiqueta["ID_ETIQUETA"]
                            ]
                        );

                        if (!$existe_etiqueta) {
                            $codigo_error = "ERR-000000000 | Etiqueta no encontrada";
                            $mensaje_error = "No existe una etiqueta con ID " . $etiqueta["ID_ETIQUETA"] . " en el domicilio " . ($index + 1) . " o no está vinculada con la instancia";
                            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                            return false;
                        }
                    }
                }
            }
        }

        $data_update = $database->update(
            "TBL_CUSTOM_DOMTECH_HABITANTES",
            [
                "NOMBRE" => $update_habitante["NOMBRE"],
                "APELLIDO_PATERNO" => $update_habitante["APELLIDO_PATERNO"],
                "APELLIDO_MATERNO" => $update_habitante["APELLIDO_MATERNO"],
                "TELEFONO" => $update_habitante["TELEFONO"] ?? null,
                "CELULAR" => $update_habitante["CELULAR"] ?? null,
                "EMAIL" => $update_habitante["EMAIL"] ?? null,
                "RFC" => $update_habitante["RFC"] ?? null,
                "ES_PERSONA_MORAL" => $update_habitante["ES_PERSONA_MORAL"] ?? 0,
                "NOTAS" => $update_habitante["NOTAS"] ?? null,
                "USUARIO_MODIFICACION" => $USUARIO
            ],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "ID" => $update_habitante["ID"]
            ]
        );

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BD-000000000 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $registros_predio_habitante_existentes = $database->select(
            "TBL_CUSTOM_DOMTECH_PREDIO_HABITANTES",
            ["ID", "ID_PREDIO", "TIPO_RELACION", "ES_RESPONSABLE_PAGO", "ES_PRINCIPAL", "REQUIERE_FACTURA_DEFAULT", "FECHA_INICIO", "FECHA_FIN", "OBSERVACIONES"],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_HABITANTE" => $update_habitante["ID"],
                "ARCHIVADO" => 0
            ]
        );

        $etiquetas_existentes_por_id = [];
        $etiquetas_existentes_por_predio_tipo_etiqueta = [];
        $ids_predio_habitante_existentes = [];
        foreach ($registros_predio_habitante_existentes as $registro) {
            $ids_predio_habitante_existentes[] = $registro["ID"];
            $etiquetas_registro = $database->select(
                "TBL_CUSTOM_DOMTECH_PREDIO_HAB_ETIQUETAS",
                ["ID", "ID_ETIQUETA", "ID_PREDIO_HABITANTE", "MOTIVO", "ACTIVO", "ARCHIVADO"],
                [
                    "ID_PREDIO_HABITANTE" => $registro["ID"]
                ]
            );
            foreach ($etiquetas_registro as $etiqueta_reg) {
                $etiquetas_existentes_por_id[$etiqueta_reg["ID"]] = [
                    "ID_REGISTRO" => $etiqueta_reg["ID"],
                    "ID_PREDIO_HABITANTE" => $registro["ID"],
                    "ID_PREDIO" => $registro["ID_PREDIO"],
                    "TIPO_RELACION" => $registro["TIPO_RELACION"],
                    "ID_ETIQUETA" => $etiqueta_reg["ID_ETIQUETA"],
                    "MOTIVO" => $etiqueta_reg["MOTIVO"],
                    "ACTIVO" => $etiqueta_reg["ACTIVO"],
                    "ARCHIVADO" => $etiqueta_reg["ARCHIVADO"] ?? 0
                ];

                $key_predio_tipo_etiqueta = $registro["ID_PREDIO"] . "_" . $registro["TIPO_RELACION"] . "_" . $etiqueta_reg["ID_ETIQUETA"];
                if (!isset($etiquetas_existentes_por_predio_tipo_etiqueta[$key_predio_tipo_etiqueta])) {
                    $etiquetas_existentes_por_predio_tipo_etiqueta[$key_predio_tipo_etiqueta] = $etiqueta_reg["ID"];
                }
            }
        }

        $mapa_registros_existentes_por_predio_tipo = [];
        $mapa_registros_existentes_por_tipo = [];
        foreach ($registros_predio_habitante_existentes as $registro) {
            $key_predio_tipo = $registro["ID_PREDIO"] . "_" . $registro["TIPO_RELACION"];
            if (!isset($mapa_registros_existentes_por_predio_tipo[$key_predio_tipo])) {
                $mapa_registros_existentes_por_predio_tipo[$key_predio_tipo] = [];
            }
            $mapa_registros_existentes_por_predio_tipo[$key_predio_tipo][] = $registro;

            $key_tipo = $registro["TIPO_RELACION"];
            if (!isset($mapa_registros_existentes_por_tipo[$key_tipo])) {
                $mapa_registros_existentes_por_tipo[$key_tipo] = [];
            }
            $mapa_registros_existentes_por_tipo[$key_tipo][] = $registro;
        }

        $registros_procesados = [];
        $total_registros_predio_habitante = 0;
        $etiquetas_procesadas = [];

        foreach ($update_habitante["DOMICILIOS"] as $domicilio) {
            $tipos_relacion = is_array($domicilio["TIPO_RELACION"]) ? $domicilio["TIPO_RELACION"] : [$domicilio["TIPO_RELACION"]];

            foreach ($tipos_relacion as $tipo_relacion) {
                $key_predio_tipo = $domicilio["ID_PREDIO"] . "_" . $tipo_relacion;
                $id_predio_habitante = null;
                $registro_existente = null;

                if (isset($mapa_registros_existentes_por_predio_tipo[$key_predio_tipo]) && count($mapa_registros_existentes_por_predio_tipo[$key_predio_tipo]) > 0) {
                    $registro_existente = array_shift($mapa_registros_existentes_por_predio_tipo[$key_predio_tipo]);
                    $id_predio_habitante = $registro_existente["ID"];
                    $registros_procesados[] = $id_predio_habitante;

                    $data_update_predio_habitante = $database->update(
                        "TBL_CUSTOM_DOMTECH_PREDIO_HABITANTES",
                        [
                            "ES_RESPONSABLE_PAGO" => $domicilio["ES_RESPONSABLE_PAGO"] ?? 0,
                            "REQUIERE_FACTURA_DEFAULT" => $domicilio["REQUIERE_FACTURA_DEFAULT"] ?? 0,
                            "ES_PRINCIPAL" => $domicilio["ES_PRINCIPAL"] ?? 0,
                            "FECHA_INICIO" => $domicilio["FECHA_INICIO"] ?? null,
                            "FECHA_FIN" => $domicilio["FECHA_FIN"] ?? null,
                            "OBSERVACIONES" => $domicilio["OBSERVACIONES"] ?? null,
                            "ARCHIVADO" => 0,
                            "USUARIO_MODIFICACION" => $USUARIO
                        ],
                        [
                            "ID" => $id_predio_habitante
                        ]
                    );

                    $error_info = $database->error();
                    if ($error_info[2]) {
                        $codigo_error = "BD-000000000 | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        $other_returns["query"] = $database->last();
                        return false;
                    }
                } else if (isset($mapa_registros_existentes_por_tipo[$tipo_relacion]) && count($mapa_registros_existentes_por_tipo[$tipo_relacion]) > 0) {
                    $registro_existente = array_shift($mapa_registros_existentes_por_tipo[$tipo_relacion]);
                    $id_predio_habitante = $registro_existente["ID"];
                    $registros_procesados[] = $id_predio_habitante;

                    $key_antigua = $registro_existente["ID_PREDIO"] . "_" . $tipo_relacion;
                    if (isset($mapa_registros_existentes_por_predio_tipo[$key_antigua])) {
                        $mapa_registros_existentes_por_predio_tipo[$key_antigua] = array_filter(
                            $mapa_registros_existentes_por_predio_tipo[$key_antigua],
                            function ($r) use ($id_predio_habitante) {
                                return $r["ID"] != $id_predio_habitante;
                            }
                        );
                        $mapa_registros_existentes_por_predio_tipo[$key_antigua] = array_values($mapa_registros_existentes_por_predio_tipo[$key_antigua]);
                    }

                    $data_update_predio_habitante = $database->update(
                        "TBL_CUSTOM_DOMTECH_PREDIO_HABITANTES",
                        [
                            "ID_PREDIO" => $domicilio["ID_PREDIO"],
                            "ES_RESPONSABLE_PAGO" => $domicilio["ES_RESPONSABLE_PAGO"] ?? 0,
                            "REQUIERE_FACTURA_DEFAULT" => $domicilio["REQUIERE_FACTURA_DEFAULT"] ?? 0,
                            "ES_PRINCIPAL" => $domicilio["ES_PRINCIPAL"] ?? 0,
                            "FECHA_INICIO" => $domicilio["FECHA_INICIO"] ?? null,
                            "FECHA_FIN" => $domicilio["FECHA_FIN"] ?? null,
                            "OBSERVACIONES" => $domicilio["OBSERVACIONES"] ?? null,
                            "ARCHIVADO" => 0,
                            "USUARIO_MODIFICACION" => $USUARIO
                        ],
                        [
                            "ID" => $id_predio_habitante
                        ]
                    );

                    $error_info = $database->error();
                    if ($error_info[2]) {
                        $codigo_error = "BD-000000000 | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        $other_returns["query"] = $database->last();
                        return false;
                    }
                } else {
                    $data_insert_predio_habitante = $database->insert(
                        "TBL_CUSTOM_DOMTECH_PREDIO_HABITANTES",
                        [
                            "ID_INSTANCIA" => $INSTANCIA,
                            "ID_PREDIO" => $domicilio["ID_PREDIO"],
                            "ID_HABITANTE" => $update_habitante["ID"],
                            "TIPO_RELACION" => $tipo_relacion,
                            "ES_RESPONSABLE_PAGO" => $domicilio["ES_RESPONSABLE_PAGO"] ?? 0,
                            "REQUIERE_FACTURA_DEFAULT" => $domicilio["REQUIERE_FACTURA_DEFAULT"] ?? 0,
                            "ES_PRINCIPAL" => $domicilio["ES_PRINCIPAL"] ?? 0,
                            "FECHA_INICIO" => $domicilio["FECHA_INICIO"] ?? null,
                            "FECHA_FIN" => $domicilio["FECHA_FIN"] ?? null,
                            "OBSERVACIONES" => $domicilio["OBSERVACIONES"] ?? null,
                            "ARCHIVADO" => 0,
                            "USUARIO_CREACION" => $USUARIO
                        ]
                    );

                    $error_info = $database->error();
                    if ($error_info[2]) {
                        $codigo_error = "BD-000000000 | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        $other_returns["query"] = $database->last();
                        return false;
                    }

                    $id_predio_habitante = $database->id();
                }

                $total_registros_predio_habitante++;

                if (isset($domicilio["ETIQUETAS"]) && is_array($domicilio["ETIQUETAS"]) && count($domicilio["ETIQUETAS"]) > 0) {
                    foreach ($domicilio["ETIQUETAS"] as $etiqueta) {
                        if (isset($etiqueta["ID_ETIQUETA"]) && !empty($etiqueta["ID_ETIQUETA"])) {
                            $id_etiqueta_registro = null;
                            $key_predio_tipo_etiqueta = $domicilio["ID_PREDIO"] . "_" . $tipo_relacion . "_" . $etiqueta["ID_ETIQUETA"];

                            if (isset($etiquetas_existentes_por_predio_tipo_etiqueta[$key_predio_tipo_etiqueta])) {
                                $id_etiqueta_registro_existente = $etiquetas_existentes_por_predio_tipo_etiqueta[$key_predio_tipo_etiqueta];

                                if (isset($etiquetas_existentes_por_id[$id_etiqueta_registro_existente])) {
                                    $etiqueta_existente = $etiquetas_existentes_por_id[$id_etiqueta_registro_existente];

                                    if (($etiqueta_existente["ARCHIVADO"] ?? 0) == 0) {
                                        $id_etiqueta_registro = $id_etiqueta_registro_existente;
                                        $etiquetas_procesadas[] = $id_etiqueta_registro;

                                        $motivo_nuevo = $etiqueta["MOTIVO"] ?? null;
                                        $motivo_actual = $etiqueta_existente["MOTIVO"] ?? null;
                                        $necesita_actualizar = false;

                                        if ($motivo_nuevo !== $motivo_actual) {
                                            $necesita_actualizar = true;
                                        }

                                        if ($etiqueta_existente["ACTIVO"] == 0) {
                                            $necesita_actualizar = true;
                                        }

                                        if ($necesita_actualizar) {
                                            $data_update_etiqueta = $database->update(
                                                "TBL_CUSTOM_DOMTECH_PREDIO_HAB_ETIQUETAS",
                                                [
                                                    "ID_PREDIO_HABITANTE" => $id_predio_habitante,
                                                    "MOTIVO" => $motivo_nuevo,
                                                    "ACTIVO" => 1,
                                                    "FECHA_ASIGNACION" => date("Y-m-d H:i:s"),
                                                    "FECHA_CANCELACION" => null,
                                                    "USUARIO_MODIFICACION" => $USUARIO,
                                                    "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
                                                ],
                                                [
                                                    "ID" => $id_etiqueta_registro
                                                ]
                                            );

                                            $error_info = $database->error();
                                            if ($error_info[2]) {
                                                $codigo_error = "BD-000000000 | " . $error_info[1];
                                                $mensaje_error = $error_info[2];
                                                $tipo_error = "CONSULTA SQL";
                                                $other_returns["query"] = $database->last();
                                                return false;
                                            }
                                        }
                                    }
                                }
                            }

                            if (!$id_etiqueta_registro) {
                                $etiqueta_historica = $database->get(
                                    "TBL_CUSTOM_DOMTECH_PREDIO_HAB_ETIQUETAS",
                                    ["ID", "ACTIVO", "ARCHIVADO"],
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID_PREDIO_HABITANTE" => $id_predio_habitante,
                                        "ID_ETIQUETA" => $etiqueta["ID_ETIQUETA"]
                                    ]
                                );

                                if ($etiqueta_historica && ($etiqueta_historica["ARCHIVADO"] ?? 0) == 0) {
                                    $data_update_etiqueta = $database->update(
                                        "TBL_CUSTOM_DOMTECH_PREDIO_HAB_ETIQUETAS",
                                        [
                                            "ACTIVO" => 1,
                                            "MOTIVO" => $etiqueta["MOTIVO"] ?? null,
                                            "FECHA_ASIGNACION" => date("Y-m-d H:i:s"),
                                            "FECHA_CANCELACION" => null,
                                            "USUARIO_MODIFICACION" => $USUARIO,
                                            "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
                                        ],
                                        [
                                            "ID" => $etiqueta_historica["ID"]
                                        ]
                                    );

                                    $error_info = $database->error();
                                    if ($error_info[2]) {
                                        $codigo_error = "BD-000000000 | " . $error_info[1];
                                        $mensaje_error = $error_info[2];
                                        $tipo_error = "CONSULTA SQL";
                                        $other_returns["query"] = $database->last();
                                        return false;
                                    }
                                } else {
                                    $data_insert_etiqueta = $database->insert(
                                        "TBL_CUSTOM_DOMTECH_PREDIO_HAB_ETIQUETAS",
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ID_PREDIO_HABITANTE" => $id_predio_habitante,
                                            "ID_ETIQUETA" => $etiqueta["ID_ETIQUETA"],
                                            "MOTIVO" => $etiqueta["MOTIVO"] ?? null,
                                            "ORIGEN" => "MANUAL",
                                            "ACTIVO" => 1,
                                            "FECHA_ASIGNACION" => date("Y-m-d H:i:s"),
                                            "USUARIO_CREACION" => $USUARIO
                                        ]
                                    );

                                    $error_info = $database->error();
                                    if ($error_info[2]) {
                                        $codigo_error = "BD-000000000 | " . $error_info[1];
                                        $mensaje_error = $error_info[2];
                                        $tipo_error = "CONSULTA SQL";
                                        $other_returns["query"] = $database->last();
                                        return false;
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }

        foreach ($etiquetas_existentes_por_id as $id_registro => $etiqueta_existente) {
            if (!in_array($id_registro, $etiquetas_procesadas)) {
                $database->update(
                    "TBL_CUSTOM_DOMTECH_PREDIO_HAB_ETIQUETAS",
                    [
                        "ACTIVO" => 0,
                        "FECHA_CANCELACION" => date("Y-m-d H:i:s"),
                        "USUARIO_MODIFICACION" => $USUARIO
                    ],
                    [
                        "ID" => $id_registro
                    ]
                );

                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = "BD-000000000 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    $other_returns["query"] = $database->last();
                    return false;
                }
            }
        }

        foreach ($registros_predio_habitante_existentes as $registro) {
            if (!in_array($registro["ID"], $registros_procesados)) {
                $database->update(
                    "TBL_CUSTOM_DOMTECH_PREDIO_HABITANTES",
                    [
                        "ARCHIVADO" => 1,
                        "USUARIO_MODIFICACION" => $USUARIO
                    ],
                    [
                        "ID" => $registro["ID"]
                    ]
                );

                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = "BD-000000000 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    $other_returns["query"] = $database->last();
                    return false;
                }

                $database->update(
                    "TBL_CUSTOM_DOMTECH_PREDIO_HAB_ETIQUETAS",
                    [
                        "ARCHIVADO" => 1,
                        "ACTIVO" => 0,
                        "FECHA_CANCELACION" => date("Y-m-d H:i:s"),
                        "USUARIO_MODIFICACION" => $USUARIO
                    ],
                    [
                        "ID_PREDIO_HABITANTE" => $registro["ID"]
                    ]
                );

                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = "BD-000000000 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    $other_returns["query"] = $database->last();
                    return false;
                }
            }
        }

        $other_returns["count"] = $total_registros_predio_habitante;
        $other_returns["updated"] = $update_habitante;

        return true;
    }, true);

    if (!$mensaje_error) {
        $response = [
            "response" => "success",
            "title" => "¡Datos actualizados correctamente!",
            "message" => "Se ha(n) actualizado " . $other_returns["count"] . " registro(s) de relación",
            "data" => $other_returns
        ];
    } else {
        $response = [
            "response" => "error",
            "title" => "No se pudo actualizar la información",
            "message" => "No se pudo actualizar la información. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
        ];
    }

    print_r(json_encode($response));
}, $entidad . "_update_habitante");

/*
 * endpoint: DELETE /delete_habitante/
 * output:  objeto JSON con el resultado de la operación
*/

$router->map("DELETE", "$entidad/delete_habitante/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $id = $_REQUEST["id"];

    $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id, &$other_returns) {
        if (!isset($id) || empty($id)) {
            $codigo_error = "ERR-000000000 | Falta campo ID";
            $mensaje_error = "El endpoint requiere el campo ID para eliminar el registro";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $existe = $database->has(
            "TBL_CUSTOM_DOMTECH_HABITANTES",
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "ID" => $id
            ]
        );

        if (!$existe) {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe un habitante con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $ids_predio_habitante = $database->select(
            "TBL_CUSTOM_DOMTECH_PREDIO_HABITANTES",
            ["ID"],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_HABITANTE" => $id,
                "ARCHIVADO" => 0
            ]
        );

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BD-000000000 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        if (!empty($ids_predio_habitante)) {
            $ids_predio_habitante_array = array_column($ids_predio_habitante, "ID");

            $data_update_etiquetas = $database->update(
                "TBL_CUSTOM_DOMTECH_PREDIO_HAB_ETIQUETAS",
                [
                    "ACTIVO" => 0,
                    "FECHA_CANCELACION" => date("Y-m-d H:i:s"),
                    "ARCHIVADO" => 1,
                    "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s"),
                    "USUARIO_MODIFICACION" => $USUARIO
                ],
                [
                    "ID_PREDIO_HABITANTE" => $ids_predio_habitante_array
                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = "BD-000000000 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                $other_returns["query"] = $database->last();
                return false;
            }
        }

        $data_update_predio_habitantes = $database->update(
            "TBL_CUSTOM_DOMTECH_PREDIO_HABITANTES",
            [
                "ARCHIVADO" => 1,
                "USUARIO_MODIFICACION" => $USUARIO,
                "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
            ],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_HABITANTE" => $id
            ]
        );

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BD-000000000 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $data_update_habitante = $database->update(
            "TBL_CUSTOM_DOMTECH_HABITANTES",
            [
                "ARCHIVADO" => 1,
                "USUARIO_MODIFICACION" => $USUARIO,
                "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
            ],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID" => $id
            ]
        );

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BD-000000000 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $other_returns["count_habitante"] = $data_update_habitante->rowCount();
        $other_returns["count_predio_habitantes"] = $data_update_predio_habitantes->rowCount();
        $other_returns["count_etiquetas"] = isset($data_update_etiquetas) ? $data_update_etiquetas->rowCount() : 0;

        return true;
    }, true);

    if (!$mensaje_error) {
        $response = [
            "response" => "success",
            "title" => "¡Datos eliminados correctamente!",
            "message" => "Se ha(n) eliminado " . ($other_returns["count_habitante"] ?? 0) . " registro(s) de habitante, " . ($other_returns["count_predio_habitantes"] ?? 0) . " registro(s) de relaciones con predios y " . ($other_returns["count_etiquetas"] ?? 0) . " registro(s) de etiquetas",
            "data" => $other_returns
        ];
    } else {
        $response = [
            "response" => "error",
            "title" => "No se pudo eliminar la información",
            "message" => "No se pudo eliminar la información. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
        ];
    }

    print_r(json_encode($response));
}, $entidad . "_delete_habitante");

/*
 * endpoint: GET /obtener_domicilios_habitantes/
 * output: objeto JSON con todos los registros de PREDIO_HABITANTES activos, agrupados por domicilio y habitante, que no tengan un calendario asignado
*/
$router->map("GET", "$entidad/obtener_domicilios_habitantes/", function () {
    global $database, $INSTANCIA;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    $data = [];

    $excluir_calendario_id = isset($_REQUEST["excluir_calendario_id"]) && $_REQUEST["excluir_calendario_id"] !== "" ? intval($_REQUEST["excluir_calendario_id"]) : null;

    $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, &$data, $excluir_calendario_id) {
        $params = [":instancia" => $INSTANCIA];
        $id_predio_habitante_calendario = null;

        if ($excluir_calendario_id !== null) {
            $calendario_actual = $database->get("TBL_CUSTOM_DOMTECH_CALENDARIO_PAGOS", ["ID_PREDIO_HABITANTE"], [
                "AND" => [
                    "ID" => $excluir_calendario_id,
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ARCHIVADO" => 0
                ]
            ]);

            if ($calendario_actual) {
                $id_predio_habitante_calendario = $calendario_actual["ID_PREDIO_HABITANTE"];
            }
        }

        $sql = "SELECT 
                    ph.ID,
                    ph.ID_PREDIO,
                    ph.ID_HABITANTE,
                    CONCAT(h.NOMBRE, ' ', COALESCE(h.APELLIDO_PATERNO, ''), ' ', COALESCE(h.APELLIDO_MATERNO, '')) AS NOMBRE_COMPLETO,
                    CONCAT(c.PASEO, ' #', c.NUMERO_DE_PREDIO) AS DOMICILIO
                FROM TBL_CUSTOM_DOMTECH_PREDIO_HABITANTES ph
                INNER JOIN TBL_CUSTOM_DOMTECH_HABITANTES h ON ph.ID_HABITANTE = h.ID AND ph.ID_INSTANCIA = h.ID_INSTANCIA
                INNER JOIN TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO c ON ph.ID_PREDIO = c.ID AND ph.ID_INSTANCIA = c.ID_INSTANCIA
                WHERE ph.ID_INSTANCIA = :instancia
                    AND ph.ARCHIVADO = 0
                    AND h.ARCHIVADO = 0
                    AND c.ARCHIVADO = 0";

        if ($id_predio_habitante_calendario !== null) {
            $sql .= "
                    AND (
                        ph.ID = :id_predio_habitante_calendario
                        OR NOT EXISTS (
                            SELECT 1
                            FROM TBL_CUSTOM_DOMTECH_CALENDARIO_PAGOS cal
                            INNER JOIN TBL_CUSTOM_DOMTECH_PREDIO_HABITANTES ph2 ON cal.ID_PREDIO_HABITANTE = ph2.ID AND cal.ID_INSTANCIA = ph2.ID_INSTANCIA
                            WHERE cal.ID_INSTANCIA = :instancia
                                AND cal.ARCHIVADO = 0";

            if ($excluir_calendario_id !== null) {
                $sql .= "
                                AND cal.ID != :excluir_calendario_id";
                $params[":excluir_calendario_id"] = $excluir_calendario_id;
            }

            $sql .= "
                                AND ph2.ID_PREDIO = ph.ID_PREDIO
                                AND ph2.ID_HABITANTE = ph.ID_HABITANTE
                                AND ph2.ARCHIVADO = 0
                        )
                    )";
            $params[":id_predio_habitante_calendario"] = $id_predio_habitante_calendario;
        } else {
            $sql .= "
                    AND NOT EXISTS (
                        SELECT 1
                        FROM TBL_CUSTOM_DOMTECH_CALENDARIO_PAGOS cal
                        INNER JOIN TBL_CUSTOM_DOMTECH_PREDIO_HABITANTES ph2 ON cal.ID_PREDIO_HABITANTE = ph2.ID AND cal.ID_INSTANCIA = ph2.ID_INSTANCIA
                        WHERE cal.ID_INSTANCIA = :instancia
                            AND cal.ARCHIVADO = 0";

            if ($excluir_calendario_id !== null) {
                $sql .= "
                            AND cal.ID != :excluir_calendario_id";
                $params[":excluir_calendario_id"] = $excluir_calendario_id;
            }

            $sql .= "
                            AND ph2.ID_PREDIO = ph.ID_PREDIO
                            AND ph2.ID_HABITANTE = ph.ID_HABITANTE
                            AND ph2.ARCHIVADO = 0
                    )";
        }

        $sql .= "
                ORDER BY c.PASEO ASC, c.NUMERO_DE_PREDIO ASC, h.NOMBRE ASC";

        $data = $database->query($sql, $params)->fetchAll(PDO::FETCH_ASSOC);

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BDD-000003 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;
    }, true);

    if ($respuesta) {
        $response = [
            "response" => "success",
            "data" => $data
        ];
    } else {
        $response = [
            "response" => "error",
            "title" => "Error al obtener domicilios de habitantes",
            "message" => "No se pudieron obtener los domicilios de habitantes. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b>"
        ];
    }

    print_r(json_encode($response));
}, $entidad . "obtener_domicilios_habitantes");

/*
 * endpoint: GET /obtener_calendarios/
 * output: objeto JSON con todos los calendarios
*/
$router->map("GET", "$entidad/obtener_calendarios/", function () {
    global $database, $INSTANCIA;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    $data = [];

    $busqueda = isset($_REQUEST["busqueda"]) ? trim($_REQUEST["busqueda"]) : "";
    $paseo = isset($_REQUEST["paseo"]) ? trim($_REQUEST["paseo"]) : "";
    $frecuencia = isset($_REQUEST["frecuencia"]) ? trim($_REQUEST["frecuencia"]) : "";
    $monto_min = isset($_REQUEST["monto_min"]) && $_REQUEST["monto_min"] !== "" ? floatval($_REQUEST["monto_min"]) : null;
    $monto_max = isset($_REQUEST["monto_max"]) && $_REQUEST["monto_max"] !== "" ? floatval($_REQUEST["monto_max"]) : null;
    $dia_min = isset($_REQUEST["dia_min"]) && $_REQUEST["dia_min"] !== "" ? intval($_REQUEST["dia_min"]) : null;
    $dia_max = isset($_REQUEST["dia_max"]) && $_REQUEST["dia_max"] !== "" ? intval($_REQUEST["dia_max"]) : null;
    $cerca_fecha_pago = isset($_REQUEST["cerca_fecha_pago"]) && $_REQUEST["cerca_fecha_pago"] == "1";
    $pagina = isset($_REQUEST["pagina"]) ? (int)$_REQUEST["pagina"] : 1;
    $registros_pagina = isset($_REQUEST["registros_pagina"]) ? (int)$_REQUEST["registros_pagina"] : 10;
    $offset = ($pagina - 1) * $registros_pagina;

    $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, &$data, &$total, $busqueda, $paseo, $frecuencia, $monto_min, $monto_max, $dia_min, $dia_max, $cerca_fecha_pago, $offset, $registros_pagina) {
        $where_conditions = ["c.ID_INSTANCIA = :instancia", "c.ARCHIVADO = 0"];
        $params = [":instancia" => $INSTANCIA];

        if (!empty($busqueda)) {
            $where_conditions[] = "(CONCAT(h.NOMBRE, ' ', COALESCE(h.APELLIDO_PATERNO, ''), ' ', COALESCE(h.APELLIDO_MATERNO, '')) LIKE :busqueda OR CONCAT(casa.PASEO, ' #', casa.NUMERO_DE_PREDIO) LIKE :busqueda)";
            $params[":busqueda"] = "%" . $busqueda . "%";
        }

        if (!empty($paseo)) {
            $where_conditions[] = "casa.PASEO = :paseo";
            $params[":paseo"] = $paseo;
        }

        if (!empty($frecuencia)) {
            $where_conditions[] = "c.FRECUENCIA = :frecuencia";
            $params[":frecuencia"] = $frecuencia;
        }

        if ($monto_min !== null) {
            $where_conditions[] = "c.MONTO_CUOTA >= :monto_min";
            $params[":monto_min"] = $monto_min;
        }

        if ($monto_max !== null) {
            $where_conditions[] = "c.MONTO_CUOTA <= :monto_max";
            $params[":monto_max"] = $monto_max;
        }

        if ($dia_min !== null) {
            $where_conditions[] = "(c.DIA_PAGO IS NOT NULL AND c.DIA_PAGO >= :dia_min)";
            $params[":dia_min"] = $dia_min;
        }

        if ($dia_max !== null) {
            $where_conditions[] = "(c.DIA_PAGO IS NOT NULL AND c.DIA_PAGO <= :dia_max)";
            $params[":dia_max"] = $dia_max;
        }

        $where_clause = "WHERE " . implode(" AND ", $where_conditions);

        $sql = "SELECT 
                    MIN(c.ID) AS ID,
                    MIN(c.ID_PREDIO_HABITANTE) AS ID_PREDIO_HABITANTE,
                    c.DIA_PAGO,
                    c.FRECUENCIA,
                    c.MONTO_CUOTA,
                    c.MONEDA,
                    c.FECHA_INICIO,
                    c.FECHA_FIN,
                    c.OBSERVACIONES,
                    MIN(h.CANALES_NOTIFICACION) AS CANALES_NOTIFICACION,
                    MIN(h.DIAS_ANTICIPACION_NOTIFICACION) AS DIAS_ANTICIPACION_NOTIFICACION,
                    MIN(CONCAT(h.NOMBRE, ' ', COALESCE(h.APELLIDO_PATERNO, ''), ' ', COALESCE(h.APELLIDO_MATERNO, ''))) AS NOMBRE_COMPLETO,
                    CONCAT(casa.PASEO, ' #', casa.NUMERO_DE_PREDIO) AS DOMICILIO,
                    ph.ID_PREDIO
                FROM TBL_CUSTOM_DOMTECH_CALENDARIO_PAGOS c
                INNER JOIN TBL_CUSTOM_DOMTECH_PREDIO_HABITANTES ph ON c.ID_PREDIO_HABITANTE = ph.ID AND c.ID_INSTANCIA = ph.ID_INSTANCIA
                INNER JOIN TBL_CUSTOM_DOMTECH_HABITANTES h ON ph.ID_HABITANTE = h.ID AND ph.ID_INSTANCIA = h.ID_INSTANCIA
                INNER JOIN TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO casa ON ph.ID_PREDIO = casa.ID AND ph.ID_INSTANCIA = casa.ID_INSTANCIA
                {$where_clause}
                GROUP BY ph.ID_PREDIO, c.DIA_PAGO, c.FRECUENCIA, c.MONTO_CUOTA, c.MONEDA, c.FECHA_INICIO, c.FECHA_FIN, c.OBSERVACIONES, casa.PASEO, casa.NUMERO_DE_PREDIO
                ORDER BY c.FECHA_INICIO DESC";

        $sql_total = "SELECT COUNT(*) as total FROM (
            SELECT 
                ph.ID_PREDIO
            FROM TBL_CUSTOM_DOMTECH_CALENDARIO_PAGOS c
            INNER JOIN TBL_CUSTOM_DOMTECH_PREDIO_HABITANTES ph ON c.ID_PREDIO_HABITANTE = ph.ID AND c.ID_INSTANCIA = ph.ID_INSTANCIA
            INNER JOIN TBL_CUSTOM_DOMTECH_HABITANTES h ON ph.ID_HABITANTE = h.ID AND ph.ID_INSTANCIA = h.ID_INSTANCIA
            INNER JOIN TBL_CUSTOM_DOMTECH_CASAS_FRACCIONAMIENTO casa ON ph.ID_PREDIO = casa.ID AND ph.ID_INSTANCIA = casa.ID_INSTANCIA
            {$where_clause}
            GROUP BY ph.ID_PREDIO, c.DIA_PAGO, c.FRECUENCIA, c.MONTO_CUOTA, c.MONEDA, c.FECHA_INICIO, c.FECHA_FIN, c.OBSERVACIONES, casa.PASEO, casa.NUMERO_DE_PREDIO
        ) as subquery";

        if ($cerca_fecha_pago) {
            $data_sin_paginacion = $database->query($sql, array_diff_key($params, [":limit" => "", ":offset" => ""]))->fetchAll(PDO::FETCH_ASSOC);
            $data_filtrada = [];
            foreach ($data_sin_paginacion as $row) {
                if (isset($row["CANALES_NOTIFICACION"]) && !empty($row["CANALES_NOTIFICACION"])) {
                    $canales_decoded = json_decode($row["CANALES_NOTIFICACION"], true);
                    if (json_last_error() === JSON_ERROR_NONE && is_array($canales_decoded)) {
                        $row["CANALES_NOTIFICACION"] = $canales_decoded;
                    } else {
                        $row["CANALES_NOTIFICACION"] = [];
                    }
                } else {
                    $row["CANALES_NOTIFICACION"] = [];
                }

                $proxima_fecha = calcular_proxima_fecha_pago_backend($row["FECHA_INICIO"], $row["FRECUENCIA"], $row["DIA_PAGO"], $row["FECHA_FIN"]);
                if ($proxima_fecha) {
                    $hoy = new DateTime();
                    $fecha_pago = new DateTime($proxima_fecha);
                    $diferencia = $hoy->diff($fecha_pago);
                    $dias_restantes = $diferencia->days;
                    if ($fecha_pago < $hoy) {
                        $dias_restantes = -$dias_restantes;
                    }
                    if ($dias_restantes >= 0 && $dias_restantes < 5) {
                        $data_filtrada[] = $row;
                    }
                }
            }
            $total = count($data_filtrada);
            $data = array_slice($data_filtrada, $offset, $registros_pagina);
        } else {
            $result_total = $database->query($sql_total, $params)->fetch(PDO::FETCH_ASSOC);
            $total = isset($result_total["total"]) ? (int)$result_total["total"] : 0;

            $sql .= " LIMIT :limit OFFSET :offset";
            $params[":limit"] = $registros_pagina;
            $params[":offset"] = $offset;

            $data = $database->query($sql, $params)->fetchAll(PDO::FETCH_ASSOC);
            foreach ($data as &$row) {
                if (isset($row["CANALES_NOTIFICACION"]) && !empty($row["CANALES_NOTIFICACION"])) {
                    $canales_decoded = json_decode($row["CANALES_NOTIFICACION"], true);
                    if (json_last_error() === JSON_ERROR_NONE && is_array($canales_decoded)) {
                        $row["CANALES_NOTIFICACION"] = $canales_decoded;
                    } else {
                        $row["CANALES_NOTIFICACION"] = [];
                    }
                } else {
                    $row["CANALES_NOTIFICACION"] = [];
                }
            }
        }

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BDD-000003 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;
    }, true);

    if ($respuesta) {
        $paginas_totales = ($total > 0) ? ceil($total / $registros_pagina) : 1;
        $response = [
            "response" => "success",
            "data" => $data,
            "total" => $total,
            "pagina" => $pagina,
            "paginas_totales" => $paginas_totales
        ];
    } else {
        $response = [
            "response" => "error",
            "title" => "Error al obtener calendarios",
            "message" => "No se pudieron obtener los calendarios. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b>"
        ];
    }

    print_r(json_encode($response));
}, $entidad . "obtener_calendarios");

function calcular_proxima_fecha_pago_backend($fecha_inicio, $frecuencia, $dia_pago, $fecha_fin)
{
    if (empty($fecha_inicio) || empty($frecuencia)) {
        return null;
    }

    $fecha_inicio_obj = new DateTime($fecha_inicio);
    $hoy = new DateTime();
    $hoy->setTime(0, 0, 0, 0);

    $meses_a_sumar = 0;
    switch ($frecuencia) {
        case 'MENSUAL':
            $meses_a_sumar = 1;
            break;
        case 'BIMESTRAL':
            $meses_a_sumar = 2;
            break;
        case 'TRIMESTRAL':
            $meses_a_sumar = 3;
            break;
        case 'SEMESTRAL':
            $meses_a_sumar = 6;
            break;
        case 'ANUAL':
            $meses_a_sumar = 12;
            break;
        default:
            return null;
    }

    $proxima_fecha = clone $fecha_inicio_obj;

    if ($dia_pago && $dia_pago >= 1 && $dia_pago <= 31) {
        $ultimo_dia_mes = (int)$proxima_fecha->format('t');
        $dia_a_usar = min($dia_pago, $ultimo_dia_mes);
        $proxima_fecha->setDate((int)$proxima_fecha->format('Y'), (int)$proxima_fecha->format('m'), $dia_a_usar);
    }

    if ($proxima_fecha <= $hoy) {
        while ($proxima_fecha <= $hoy) {
            $proxima_fecha->modify("+{$meses_a_sumar} months");
            if ($dia_pago && $dia_pago >= 1 && $dia_pago <= 31) {
                $ultimo_dia_mes = (int)$proxima_fecha->format('t');
                $dia_a_usar = min($dia_pago, $ultimo_dia_mes);
                $proxima_fecha->setDate((int)$proxima_fecha->format('Y'), (int)$proxima_fecha->format('m'), $dia_a_usar);
            }
        }
    }

    if ($fecha_fin) {
        $fecha_fin_obj = new DateTime($fecha_fin);
        $fecha_fin_obj->setTime(0, 0, 0, 0);
        if ($proxima_fecha > $fecha_fin_obj) {
            return null;
        }
    }

    return $proxima_fecha->format('Y-m-d');
}

/*
 * endpoint: POST /insert_calendario/
 * input: objeto JSON con los datos del calendario
 * output: objeto JSON con el resultado de la operación
*/
$router->map("POST", "$entidad/insert_calendario/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $json = file_get_contents("php://input");
    $insert_calendario = json_decode($json);

    $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $USUARIO, &$insert_calendario, &$other_returns) {
        if (empty($insert_calendario->ID_PREDIO_HABITANTE)) {
            $codigo_error = "DTP-000001";
            $mensaje_error = "El campo ID_PREDIO_HABITANTE es obligatorio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if (empty($insert_calendario->FRECUENCIA)) {
            $codigo_error = "DTP-000001";
            $mensaje_error = "El campo Frecuencia es obligatorio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if (empty($insert_calendario->MONTO_CUOTA) || $insert_calendario->MONTO_CUOTA <= 0) {
            $codigo_error = "DTP-000001";
            $mensaje_error = "El campo Monto cuota es obligatorio y debe ser mayor a 0";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if (empty($insert_calendario->MONEDA)) {
            $codigo_error = "DTP-000001";
            $mensaje_error = "El campo Moneda es obligatorio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if (empty($insert_calendario->FECHA_INICIO)) {
            $codigo_error = "DTP-000001";
            $mensaje_error = "El campo Fecha inicio es obligatorio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if (!empty($insert_calendario->FECHA_FIN) && $insert_calendario->FECHA_FIN < $insert_calendario->FECHA_INICIO) {
            $codigo_error = "DTP-000001";
            $mensaje_error = "La fecha fin debe ser posterior a la fecha inicio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if (empty($insert_calendario->CANALES_NOTIFICACION)) {
            $codigo_error = "DTP-000001";
            $mensaje_error = "Debe seleccionar al menos un canal de recordatorio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $canales_array = is_string($insert_calendario->CANALES_NOTIFICACION) ? explode(',', $insert_calendario->CANALES_NOTIFICACION) : $insert_calendario->CANALES_NOTIFICACION;
        $canales_json = json_encode($canales_array);

        if (empty($insert_calendario->DIAS_ANTICIPACION_NOTIFICACION) || $insert_calendario->DIAS_ANTICIPACION_NOTIFICACION < 0) {
            $codigo_error = "DTP-000001";
            $mensaje_error = "El campo Días de anticipación del recordatorio es obligatorio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $predio_habitante_seleccionado = $database->get("TBL_CUSTOM_DOMTECH_PREDIO_HABITANTES", ["ID_PREDIO", "ID_HABITANTE"], [
            "AND" => [
                "ID" => $insert_calendario->ID_PREDIO_HABITANTE,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]
        ]);

        if (!$predio_habitante_seleccionado) {
            $codigo_error = "DTP-000001";
            $mensaje_error = "La relación domicilio-habitante especificada no existe";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $id_predio = $predio_habitante_seleccionado["ID_PREDIO"];
        $id_habitante = $predio_habitante_seleccionado["ID_HABITANTE"];

        $todos_predio_habitantes = $database->select("TBL_CUSTOM_DOMTECH_PREDIO_HABITANTES", ["ID", "ID_HABITANTE"], [
            "AND" => [
                "ID_PREDIO" => $id_predio,
                "ID_HABITANTE" => $id_habitante,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]
        ]);

        if (empty($todos_predio_habitantes)) {
            $codigo_error = "DTP-000001";
            $mensaje_error = "No se encontraron registros de habitante para este domicilio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $ids_habitantes_unicos = [];
        $calendarios_insertados = 0;

        foreach ($todos_predio_habitantes as $ph) {
            $data_insert = $database->insert("TBL_CUSTOM_DOMTECH_CALENDARIO_PAGOS", [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_PREDIO_HABITANTE" => $ph["ID"],
                "DIA_PAGO" => $insert_calendario->DIA_PAGO ?? null,
                "FRECUENCIA" => $insert_calendario->FRECUENCIA,
                "MONTO_CUOTA" => $insert_calendario->MONTO_CUOTA,
                "MONEDA" => $insert_calendario->MONEDA,
                "FECHA_INICIO" => $insert_calendario->FECHA_INICIO,
                "FECHA_FIN" => $insert_calendario->FECHA_FIN ?? null,
                "OBSERVACIONES" => $insert_calendario->OBSERVACIONES ?? null,
                "USUARIO_CREACION" => $USUARIO,
                "FECHA_CREACION" => date("Y-m-d H:i:s")
            ]);

            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = "BDD-000003 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                $other_returns["query"] = $database->last();
                return false;
            }

            $calendarios_insertados++;
            if (!in_array($ph["ID_HABITANTE"], $ids_habitantes_unicos)) {
                $ids_habitantes_unicos[] = $ph["ID_HABITANTE"];
            }
        }

        foreach ($ids_habitantes_unicos as $id_habitante) {
            $database->update("TBL_CUSTOM_DOMTECH_HABITANTES", [
                "CANALES_NOTIFICACION" => $canales_json,
                "DIAS_ANTICIPACION_NOTIFICACION" => $insert_calendario->DIAS_ANTICIPACION_NOTIFICACION,
                "USUARIO_MODIFICACION" => $USUARIO,
                "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
            ], [
                "AND" => [
                    "ID" => $id_habitante,
                    "ID_INSTANCIA" => $INSTANCIA
                ]
            ]);

            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = "BDD-000003 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
        }

        $other_returns["count"] = $calendarios_insertados;
        $other_returns["inserted"] = $insert_calendario;

        return true;
    }, true);

    if (!$mensaje_error) {
        $response = [
            "response" => "success",
            "title" => "¡Calendario creado correctamente!",
            "message" => "Se ha creado el calendario correctamente",
            "data" => $other_returns
        ];
    } else {
        $response = [
            "response" => "error",
            "title" => "No se pudo crear el calendario",
            "message" => "No se pudo crear el calendario. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b>"
        ];
    }

    print_r(json_encode($response));
}, $entidad . "insert_calendario");

/*
 * endpoint: PUT /update_calendario/
 * input: objeto JSON con los datos del calendario a actualizar
 * output: objeto JSON con el resultado de la operación
*/
$router->map("PUT", "$entidad/update_calendario/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $json = file_get_contents("php://input");
    $update_calendario = json_decode($json);

    $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $USUARIO, &$update_calendario, &$other_returns) {
        if (empty($update_calendario->ID)) {
            $codigo_error = "DTP-000001";
            $mensaje_error = "El ID del calendario es obligatorio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $existe = $database->has("TBL_CUSTOM_DOMTECH_CALENDARIO_PAGOS", [
            "AND" => [
                "ID" => $update_calendario->ID,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]
        ]);

        if (!$existe) {
            $codigo_error = "DTP-000001";
            $mensaje_error = "No existe un calendario con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if (isset($update_calendario->ID_PREDIO_HABITANTE) && empty($update_calendario->ID_PREDIO_HABITANTE)) {
            $codigo_error = "DTP-000001";
            $mensaje_error = "El campo ID_PREDIO_HABITANTE es obligatorio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if (isset($update_calendario->FRECUENCIA) && empty($update_calendario->FRECUENCIA)) {
            $codigo_error = "DTP-000001";
            $mensaje_error = "El campo Frecuencia es obligatorio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if (isset($update_calendario->MONTO_CUOTA) && ($update_calendario->MONTO_CUOTA <= 0 || empty($update_calendario->MONTO_CUOTA))) {
            $codigo_error = "DTP-000001";
            $mensaje_error = "El campo Monto cuota es obligatorio y debe ser mayor a 0";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if (isset($update_calendario->MONEDA) && empty($update_calendario->MONEDA)) {
            $codigo_error = "DTP-000001";
            $mensaje_error = "El campo Moneda es obligatorio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if (isset($update_calendario->FECHA_INICIO) && empty($update_calendario->FECHA_INICIO)) {
            $codigo_error = "DTP-000001";
            $mensaje_error = "El campo Fecha inicio es obligatorio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if (isset($update_calendario->FECHA_FIN) && isset($update_calendario->FECHA_INICIO) && $update_calendario->FECHA_FIN < $update_calendario->FECHA_INICIO) {
            $codigo_error = "DTP-000001";
            $mensaje_error = "La fecha fin debe ser posterior a la fecha inicio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if (isset($update_calendario->CANALES_NOTIFICACION) && empty($update_calendario->CANALES_NOTIFICACION)) {
            $codigo_error = "DTP-000001";
            $mensaje_error = "Debe seleccionar al menos un canal de recordatorio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $canales_json_update = null;
        if (isset($update_calendario->CANALES_NOTIFICACION)) {
            $canales_array_update = is_string($update_calendario->CANALES_NOTIFICACION) ? explode(',', $update_calendario->CANALES_NOTIFICACION) : $update_calendario->CANALES_NOTIFICACION;
            $canales_json_update = json_encode($canales_array_update);
        }

        if (isset($update_calendario->DIAS_ANTICIPACION_NOTIFICACION) && ($update_calendario->DIAS_ANTICIPACION_NOTIFICACION < 0 || empty($update_calendario->DIAS_ANTICIPACION_NOTIFICACION))) {
            $codigo_error = "DTP-000001";
            $mensaje_error = "El campo Días de anticipación del recordatorio es obligatorio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $calendario_actual = $database->get("TBL_CUSTOM_DOMTECH_CALENDARIO_PAGOS", ["ID_PREDIO_HABITANTE"], [
            "AND" => [
                "ID" => $update_calendario->ID,
                "ID_INSTANCIA" => $INSTANCIA
            ]
        ]);

        if (!$calendario_actual) {
            $codigo_error = "DTP-000001";
            $mensaje_error = "No se encontró el calendario a actualizar";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $id_predio_habitante_actual = $calendario_actual["ID_PREDIO_HABITANTE"];
        $id_predio_habitante_nuevo = isset($update_calendario->ID_PREDIO_HABITANTE) ? $update_calendario->ID_PREDIO_HABITANTE : $id_predio_habitante_actual;

        if (isset($update_calendario->ID_PREDIO_HABITANTE)) {
            $existe_predio_habitante = $database->has("TBL_CUSTOM_DOMTECH_PREDIO_HABITANTES", [
                "AND" => [
                    "ID" => $update_calendario->ID_PREDIO_HABITANTE,
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ARCHIVADO" => 0
                ]
            ]);

            if (!$existe_predio_habitante) {
                $codigo_error = "DTP-000001";
                $mensaje_error = "La relación domicilio-habitante especificada no existe";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }
        }

        $predio_habitante_actual = $database->get("TBL_CUSTOM_DOMTECH_PREDIO_HABITANTES", ["ID_PREDIO"], [
            "AND" => [
                "ID" => $id_predio_habitante_actual,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]
        ]);

        $predio_habitante_nuevo = $database->get("TBL_CUSTOM_DOMTECH_PREDIO_HABITANTES", ["ID_PREDIO"], [
            "AND" => [
                "ID" => $id_predio_habitante_nuevo,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]
        ]);

        $id_predio = $predio_habitante_nuevo ? $predio_habitante_nuevo["ID_PREDIO"] : ($predio_habitante_actual ? $predio_habitante_actual["ID_PREDIO"] : null);

        if (!$id_predio) {
            $codigo_error = "DTP-000001";
            $mensaje_error = "No se pudo determinar el domicilio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $predio_habitante_actual_completo = $database->get("TBL_CUSTOM_DOMTECH_PREDIO_HABITANTES", ["ID_HABITANTE"], [
            "AND" => [
                "ID" => $id_predio_habitante_actual,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]
        ]);

        $predio_habitante_nuevo_completo = isset($update_calendario->ID_PREDIO_HABITANTE) ? $database->get("TBL_CUSTOM_DOMTECH_PREDIO_HABITANTES", ["ID_HABITANTE"], [
            "AND" => [
                "ID" => $update_calendario->ID_PREDIO_HABITANTE,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]
        ]) : null;

        $id_habitante = $predio_habitante_nuevo_completo ? $predio_habitante_nuevo_completo["ID_HABITANTE"] : ($predio_habitante_actual_completo ? $predio_habitante_actual_completo["ID_HABITANTE"] : null);

        if (!$id_habitante) {
            $codigo_error = "DTP-000001";
            $mensaje_error = "No se pudo determinar el habitante";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $todos_predio_habitantes = $database->select("TBL_CUSTOM_DOMTECH_PREDIO_HABITANTES", ["ID", "ID_HABITANTE"], [
            "AND" => [
                "ID_PREDIO" => $id_predio,
                "ID_HABITANTE" => $id_habitante,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]
        ]);

        if (empty($todos_predio_habitantes)) {
            $codigo_error = "DTP-000001";
            $mensaje_error = "No se encontraron registros de habitante para este domicilio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $ids_predio_habitantes = array_column($todos_predio_habitantes, "ID");
        $ids_habitantes_unicos = array_unique(array_column($todos_predio_habitantes, "ID_HABITANTE"));

        $datos_actualizar = [];
        if (isset($update_calendario->DIA_PAGO)) {
            $datos_actualizar["DIA_PAGO"] = $update_calendario->DIA_PAGO;
        }
        if (isset($update_calendario->FRECUENCIA)) {
            $datos_actualizar["FRECUENCIA"] = $update_calendario->FRECUENCIA;
        }
        if (isset($update_calendario->MONTO_CUOTA)) {
            $datos_actualizar["MONTO_CUOTA"] = $update_calendario->MONTO_CUOTA;
        }
        if (isset($update_calendario->MONEDA)) {
            $datos_actualizar["MONEDA"] = $update_calendario->MONEDA;
        }
        if (isset($update_calendario->FECHA_INICIO)) {
            $datos_actualizar["FECHA_INICIO"] = $update_calendario->FECHA_INICIO;
        }
        if (isset($update_calendario->FECHA_FIN)) {
            $datos_actualizar["FECHA_FIN"] = $update_calendario->FECHA_FIN;
        }
        if (isset($update_calendario->OBSERVACIONES)) {
            $datos_actualizar["OBSERVACIONES"] = $update_calendario->OBSERVACIONES;
        }
        $datos_actualizar["USUARIO_MODIFICACION"] = $USUARIO;
        $datos_actualizar["FECHA_ACTUALIZACION"] = date("Y-m-d H:i:s");

        $calendarios_existentes = $database->select("TBL_CUSTOM_DOMTECH_CALENDARIO_PAGOS", ["ID", "ID_PREDIO_HABITANTE"], [
            "AND" => [
                "ID_PREDIO_HABITANTE[IN]" => $ids_predio_habitantes,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]
        ]);

        $mapa_calendarios = [];
        foreach ($calendarios_existentes as $cal) {
            $mapa_calendarios[$cal["ID_PREDIO_HABITANTE"]] = $cal["ID"];
        }

        foreach ($ids_predio_habitantes as $id_ph) {
            if (isset($mapa_calendarios[$id_ph])) {
                $database->update("TBL_CUSTOM_DOMTECH_CALENDARIO_PAGOS", $datos_actualizar, [
                    "AND" => [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID" => $mapa_calendarios[$id_ph]
                    ]
                ]);
            } else {
                $database->insert("TBL_CUSTOM_DOMTECH_CALENDARIO_PAGOS", array_merge($datos_actualizar, [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_PREDIO_HABITANTE" => $id_ph,
                    "USUARIO_CREACION" => $USUARIO,
                    "FECHA_CREACION" => date("Y-m-d H:i:s")
                ]));
            }

            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = "BDD-000003 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                $other_returns["query"] = $database->last();
                return false;
            }
        }

        if (isset($update_calendario->CANALES_NOTIFICACION) || isset($update_calendario->DIAS_ANTICIPACION_NOTIFICACION)) {
            foreach ($ids_habitantes_unicos as $id_habitante) {
                $datos_habitante_actualizar = [];
                if (isset($update_calendario->CANALES_NOTIFICACION)) {
                    $datos_habitante_actualizar["CANALES_NOTIFICACION"] = $canales_json_update;
                }
                if (isset($update_calendario->DIAS_ANTICIPACION_NOTIFICACION)) {
                    $datos_habitante_actualizar["DIAS_ANTICIPACION_NOTIFICACION"] = $update_calendario->DIAS_ANTICIPACION_NOTIFICACION;
                }
                if (!empty($datos_habitante_actualizar)) {
                    $datos_habitante_actualizar["USUARIO_MODIFICACION"] = $USUARIO;
                    $datos_habitante_actualizar["FECHA_ACTUALIZACION"] = date("Y-m-d H:i:s");

                    $database->update("TBL_CUSTOM_DOMTECH_HABITANTES", $datos_habitante_actualizar, [
                        "AND" => [
                            "ID" => $id_habitante,
                            "ID_INSTANCIA" => $INSTANCIA
                        ]
                    ]);

                    $error_info = $database->error();
                    if ($error_info[2]) {
                        $codigo_error = "BDD-000003 | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }
                }
            }
        }

        $other_returns["count"] = count($ids_predio_habitantes);
        $other_returns["updated"] = $update_calendario;

        return true;
    }, true);

    if (!$mensaje_error) {
        $response = [
            "response" => "success",
            "title" => "¡Calendario actualizado correctamente!",
            "message" => "Se ha actualizado el calendario correctamente",
            "data" => $other_returns
        ];
    } else {
        $response = [
            "response" => "error",
            "title" => "No se pudo actualizar el calendario",
            "message" => "No se pudo actualizar el calendario. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b>"
        ];
    }

    print_r(json_encode($response));
}, $entidad . "update_calendario");

/*
 * endpoint: DELETE /delete_calendario/
 * Archiva un calendario.
 * params: id
 * output: objeto JSON con el resultado del intento del borrado lógico
*/
$router->map("DELETE", "$entidad/delete_calendario/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $id = $_REQUEST["id"];

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $USUARIO, $id, &$other_returns) {
        if (empty($id)) {
            $codigo_error = "DTP-000001";
            $mensaje_error = "El ID del calendario es obligatorio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $existe = $database->has("TBL_CUSTOM_DOMTECH_CALENDARIO_PAGOS", [
            "AND" => [
                "ID" => $id,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]
        ]);

        if (!$existe) {
            $codigo_error = "DTP-000001";
            $mensaje_error = "No existe un calendario con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data_update = $database->update("TBL_CUSTOM_DOMTECH_CALENDARIO_PAGOS", [
            "ARCHIVADO" => 1,
            "USUARIO_MODIFICACION" => $USUARIO,
            "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
        ], [
            "AND" => [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID" => $id
            ]
        ]);

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BDD-000003 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $other_returns["count"] = $data_update->rowCount();
        return true;
    }, true);

    if ($respuesta) {
        $response = [
            "response" => "success",
            "title" => "¡Calendario eliminado correctamente!",
            "message" => "Se ha eliminado el calendario correctamente",
            "data" => $other_returns
        ];
    } else {
        $response = [
            "response" => "error",
            "title" => "No se pudo eliminar el calendario",
            "message" => "No se pudo eliminar el calendario. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b>"
        ];
    }

    print_r(json_encode($response));
}, $entidad . "delete_calendario");


/*
 * endpoint: POST /enviar_recordatorios_pagos/
 * Envía recordatorios de pago a los habitantes cuya días hasta la fecha de pago son menores o iguales a los establecidos en el campo DIAS_ANTICIPACION_NOTIFICACION
 * output: 
*/

$router->map("POST", "$entidad/enviar_recordatorios_pagos/", function () {
    global $INSTANCIA, $USUARIO, $database, $mailjet, $mailjet_resources;

    $mensaje_error = "";
    $codigo_error = "";
    $tipo_error = "";
    $template = 7635615;

    $respuesta = $database->action(function ($database) use ($INSTANCIA, $USUARIO, &$mensaje_error, &$codigo_error, &$tipo_error, $mailjet, $mailjet_resources, &$calendarios_enviar_recordatorios, &$template, &$other_returns) {
        $other_returns = [];
        $sql = "SELECT 
                    c.ID,
                    c.ID_PREDIO_HABITANTE,
                    c.FECHA_INICIO,
                    c.FRECUENCIA,
                    c.DIA_PAGO,
                    c.FECHA_FIN,
                    c.MONTO_CUOTA,
                    c.MONEDA,
                    h.ID AS ID_HABITANTE,
                    h.DIAS_ANTICIPACION_NOTIFICACION,
                    h.EMAIL,
                    h.NOMBRE
                FROM TBL_CUSTOM_DOMTECH_CALENDARIO_PAGOS c
                INNER JOIN TBL_CUSTOM_DOMTECH_PREDIO_HABITANTES ph ON c.ID_PREDIO_HABITANTE = ph.ID AND c.ID_INSTANCIA = ph.ID_INSTANCIA
                INNER JOIN TBL_CUSTOM_DOMTECH_HABITANTES h ON ph.ID_HABITANTE = h.ID AND ph.ID_INSTANCIA = h.ID_INSTANCIA
                WHERE c.ID_INSTANCIA = :instancia
                AND c.ARCHIVADO = 0
                AND h.DIAS_ANTICIPACION_NOTIFICACION IS NOT NULL
                AND h.DIAS_ANTICIPACION_NOTIFICACION >= 0";

        $params = [":instancia" => $INSTANCIA];
        $calendarios_todos = $database->query($sql, $params)->fetchAll(PDO::FETCH_ASSOC);

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BDD-000003 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $calendarios_enviar_recordatorios = [];
        $hoy = new DateTime();
        $hoy->setTime(0, 0, 0, 0);

        foreach ($calendarios_todos as $calendario) {
            $proxima_fecha = calcular_proxima_fecha_pago_backend(
                $calendario["FECHA_INICIO"],
                $calendario["FRECUENCIA"],
                $calendario["DIA_PAGO"],
                $calendario["FECHA_FIN"]
            );

            if ($proxima_fecha) {
                $fecha_pago = new DateTime($proxima_fecha);
                $fecha_pago->setTime(0, 0, 0, 0);
                $diferencia = $hoy->diff($fecha_pago);
                $dias_restantes = $diferencia->days;

                if ($fecha_pago < $hoy) {
                    $dias_restantes = -$dias_restantes;
                }

                $dias_anticipacion = (int)$calendario["DIAS_ANTICIPACION_NOTIFICACION"];

                if ($dias_restantes >= 0 && $dias_restantes <= $dias_anticipacion) {
                    $calendarios_enviar_recordatorios[] = [
                        "ID" => $calendario["ID"],
                        "ID_PREDIO_HABITANTE" => $calendario["ID_PREDIO_HABITANTE"],
                        "ID_HABITANTE" => $calendario["ID_HABITANTE"],
                        "FECHA_INICIO" => $calendario["FECHA_INICIO"],
                        "FRECUENCIA" => $calendario["FRECUENCIA"],
                        "DIA_PAGO" => $calendario["DIA_PAGO"],
                        "FECHA_FIN" => $calendario["FECHA_FIN"],
                        "MONTO_CUOTA" => $calendario["MONTO_CUOTA"],
                        "MONEDA" => $calendario["MONEDA"],
                        "PROXIMA_FECHA_PAGO" => $proxima_fecha,
                        "DIAS_ANTICIPACION" => $dias_anticipacion,
                        "EMAIL" => $calendario["EMAIL"],
                        "NOMBRE" => $calendario["NOMBRE"]
                    ];
                }
            }
        }

        $calendarios_agrupados = [];
        foreach ($calendarios_enviar_recordatorios as $calendario) {
            $clave_agrupacion = $calendario["ID_HABITANTE"] . "_" . $calendario["PROXIMA_FECHA_PAGO"];
            if (!isset($calendarios_agrupados[$clave_agrupacion])) {
                $calendarios_agrupados[$clave_agrupacion] = $calendario;
            }
        }

        foreach ($calendarios_agrupados as $calendario) {
            $proxima_fecha_pago = $calendario["PROXIMA_FECHA_PAGO"];
            $proxima_fecha_pago_obj = new DateTime($proxima_fecha_pago);
            $proxima_fecha_pago_obj->setTime(0, 0, 0, 0);

            $hoy = new DateTime();
            $hoy->setTime(0, 0, 0, 0);

            $dias_anticipacion = (int)$calendario["DIAS_ANTICIPACION"];
            $fecha_inicio_rango_envio = clone $proxima_fecha_pago_obj;
            $fecha_inicio_rango_envio->modify("-{$dias_anticipacion} days");
            $fecha_fin_rango_envio = clone $proxima_fecha_pago_obj;

            $notificaciones_existentes = $database->query(
                "SELECT n.ID, n.FECHA_ENVIO, n.ESTADO
                FROM TBL_CUSTOM_DOMTECH_NOTIFICACIONES n
                INNER JOIN TBL_CUSTOM_DOMTECH_PREDIO_HABITANTES ph ON n.ID_PREDIO_HABITANTE = ph.ID AND n.ID_INSTANCIA = ph.ID_INSTANCIA
                WHERE ph.ID_HABITANTE = :id_habitante
                AND n.ID_INSTANCIA = :instancia
                AND n.ARCHIVADO = 0",
                [
                    ":id_habitante" => $calendario["ID_HABITANTE"],
                    ":instancia" => $INSTANCIA
                ]
            )->fetchAll(PDO::FETCH_ASSOC);

            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = "BDD-000003 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $debe_enviar = true;
            $existe_notificacion_para_fecha_actual = false;
            $notificacion_fallida_para_fecha_actual = false;

            if (!empty($notificaciones_existentes)) {
                foreach ($notificaciones_existentes as $notificacion) {
                    if (isset($notificacion["FECHA_ENVIO"]) && !empty($notificacion["FECHA_ENVIO"])) {
                        $fecha_envio_notificacion = new DateTime($notificacion["FECHA_ENVIO"]);
                        $fecha_envio_notificacion->setTime(0, 0, 0, 0);

                        if ($fecha_envio_notificacion >= $fecha_inicio_rango_envio && $fecha_envio_notificacion <= $fecha_fin_rango_envio) {
                            $existe_notificacion_para_fecha_actual = true;

                            if (isset($notificacion["ESTADO"]) && strtolower($notificacion["ESTADO"]) === "fallida") {
                                $notificacion_fallida_para_fecha_actual = true;
                                $debe_enviar = true;
                            } else {
                                $debe_enviar = false;
                            }
                            break;
                        }
                    }
                }

                if (!$existe_notificacion_para_fecha_actual) {
                    $hay_notificacion_futura = false;
                    foreach ($notificaciones_existentes as $notificacion) {
                        if (isset($notificacion["FECHA_ENVIO"]) && !empty($notificacion["FECHA_ENVIO"])) {
                            $fecha_envio_notificacion = new DateTime($notificacion["FECHA_ENVIO"]);
                            $fecha_envio_notificacion->setTime(0, 0, 0, 0);

                            if ($fecha_envio_notificacion > $fecha_fin_rango_envio) {
                                $hay_notificacion_futura = true;
                                break;
                            }
                        }
                    }

                    if ($hay_notificacion_futura) {
                        $debe_enviar = false;
                    } else {
                        $todas_las_notificaciones_son_pasadas = true;
                        foreach ($notificaciones_existentes as $notificacion) {
                            if (isset($notificacion["FECHA_ENVIO"]) && !empty($notificacion["FECHA_ENVIO"])) {
                                $fecha_envio_notificacion = new DateTime($notificacion["FECHA_ENVIO"]);
                                $fecha_envio_notificacion->setTime(0, 0, 0, 0);

                                if ($fecha_envio_notificacion >= $fecha_inicio_rango_envio) {
                                    $todas_las_notificaciones_son_pasadas = false;
                                    break;
                                }
                            }
                        }

                        if ($todas_las_notificaciones_son_pasadas && $proxima_fecha_pago_obj > $hoy) {
                            $debe_enviar = true;
                        } else {
                            $debe_enviar = false;
                        }
                    }
                }
            }

            if ($debe_enviar) {
                $body = [
                    "Messages" => [
                        [
                            "From" => [
                                "Email" => "noreplay@clevercloud.mx",
                                "Name" => "Domtech"
                            ],
                            "To" => [
                                [
                                    "Email" => $calendario["EMAIL"],
                                    "Name" => $calendario["NOMBRE"],
                                ]
                            ],
                            "TemplateID" => $template,
                            "TemplateLanguage" => true,
                            "Subject" => "Tu fecha de pago está cerca",
                            "Variables" => [
                                "fecha_vencimiento" => $proxima_fecha_pago_obj->format('d/m/Y'),
                                "monto" => $calendario["MONTO_CUOTA"] . " " . $calendario["MONEDA"],
                                "concepto" => "Pago de cuota",
                                "nombre" => $calendario["NOMBRE"]
                            ]
                        ]
                    ]
                ];

                try {
                    $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
                    $email_data = $email_result->getData();

                    if (!isset($email_data['Messages']) || empty($email_data['Messages'])) {
                        $codigo_error = "SOP-000007";
                        $mensaje_error = "No se recibió respuesta válida del servicio de correo para " . $calendario["EMAIL"];
                        $tipo_error = "ENVIO DE CORREO";

                        $database->insert(
                            "TBL_CUSTOM_DOMTECH_NOTIFICACIONES",
                            [
                                "ID_PREDIO_HABITANTE" => $calendario["ID_PREDIO_HABITANTE"],
                                "ID_INSTANCIA" => $INSTANCIA,
                                "ASUNTO" => "Tu fecha de pago está cerca",
                                "MENSAJE" => "Se le ha enviado un recordatorio de pago para la fecha de pago: " . $proxima_fecha_pago_obj->format('d/m/Y'),
                                "TIPO_NOTIFICACION" => "aviso",
                                "CANAL" => "email",
                                "ESTADO" => "fallida",
                                "FECHA_ENVIO" => date("Y-m-d H:i:s"),
                                "ARCHIVADO" => 0
                            ]
                        );
                        return false;
                    }

                    $envio_response = $email_data['Messages'][0];

                    if (!isset($envio_response['Status']) || $envio_response['Status'] !== 'success') {
                        $codigo_error = "SOP-000007";
                        $mensaje_error = "No se logró enviar un correo a " . $calendario["EMAIL"];
                        $tipo_error = "ENVIO DE CORREO";

                        $database->insert(
                            "TBL_CUSTOM_DOMTECH_NOTIFICACIONES",
                            [
                                "ID_PREDIO_HABITANTE" => $calendario["ID_PREDIO_HABITANTE"],
                                "ID_INSTANCIA" => $INSTANCIA,
                                "ASUNTO" => "Tu fecha de pago está cerca",
                                "MENSAJE" => "Se le ha enviado un recordatorio de pago para la fecha de pago: " . $proxima_fecha_pago_obj->format('d/m/Y'),
                                "TIPO_NOTIFICACION" => "aviso",
                                "CANAL" => "email",
                                "ESTADO" => "fallida",
                                "FECHA_ENVIO" => date("Y-m-d H:i:s"),
                                "ARCHIVADO" => 0
                            ]
                        );

                        $error_info = $database->error();
                        if ($error_info[2]) {
                            $codigo_error = "BDD-000003 | " . $error_info[1];
                            $mensaje_error = $error_info[2];
                            $tipo_error = "CONSULTA SQL";
                            return false;
                        }
                        return false;
                    }
                } catch (Exception $e) {
                    $codigo_error = "SOP-000007";
                    $mensaje_error = "Error al enviar correo a " . $calendario["EMAIL"] . ": " . $e->getMessage();
                    $tipo_error = "ENVIO DE CORREO";

                    $database->insert(
                        "TBL_CUSTOM_DOMTECH_NOTIFICACIONES",
                        [
                            "ID_PREDIO_HABITANTE" => $calendario["ID_PREDIO_HABITANTE"],
                            "ID_INSTANCIA" => $INSTANCIA,
                            "ASUNTO" => "Tu fecha de pago está cerca",
                            "MENSAJE" => "Se le ha enviado un recordatorio de pago para la fecha de pago: " . $proxima_fecha_pago_obj->format('d/m/Y'),
                            "TIPO_NOTIFICACION" => "aviso",
                            "CANAL" => "email",
                            "ESTADO" => "fallida",
                            "FECHA_ENVIO" => date("Y-m-d H:i:s"),
                            "ARCHIVADO" => 0
                        ]
                    );
                    return false;
                }

                $database->insert(
                    "TBL_CUSTOM_DOMTECH_NOTIFICACIONES",
                    [
                        "ID_PREDIO_HABITANTE" => $calendario["ID_PREDIO_HABITANTE"],
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ASUNTO" => "Tu fecha de pago está cerca",
                        "MENSAJE" => "Se le ha enviado un recordatorio de pago para la fecha de pago: " . $proxima_fecha_pago_obj->format('d/m/Y'),
                        "TIPO_NOTIFICACION" => "aviso",
                        "CANAL" => "email",
                        "ESTADO" => "enviada",
                        "FECHA_ENVIO" => date("Y-m-d H:i:s"),
                        "ARCHIVADO" => 0
                    ]
                );

                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = "BDD-000003 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
            }
        }
        return true;
    }, true);

    if ($respuesta) {
        $response = [
            "response" => "success",
            "title" => "¡Recordatorios enviados correctamente!",
            "message" => "Se han enviado los recordatorios correctamente",
        ];
    } else {
        $response = [
            "response" => "error",
            "title" => "No se pudieron enviar los recordatorios",
            "message" => "No se pudieron enviar los recordatorios. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b>"
        ];
    }

    print_r(json_encode($response));
}, $entidad . "enviar_recordatorios_pagos");
