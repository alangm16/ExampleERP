<?php

// =============== RUTA DE SERVICIOS ==================

$entidad = "private/nubira/talento";

// =============== GET ALL VACANTES DISPONIBLES ==================
$router->map( 'GET', "$entidad/vacantes/", function(){
    global $database, $INSTANCIA;

    //Lectura de parámetros de filtrado
    $status = $_REQUEST["status"];
    $busqueda = $_REQUEST["busqueda"];
    
    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    //Implementación dinámica de condiciones de la consulta
    $where = "TBL_NUBIRA_TALENTO_VACANTES.ID_INSTANCIA = ".$database->quote($INSTANCIA)." AND TBL_NUBIRA_TALENTO_VACANTES.ARCHIVADO = 0";
    $limit = "";
    
    //busqueda por departamento
    if ($busqueda != 'null' && $busqueda != "") {
        $where .= " AND ( TBL_NUBIRA_TALENTO_VACANTES_DEPARTAMENTOS.NOMBRE LIKE '%".$busqueda."%'";
        $where .= " OR TBL_NUBIRA_TALENTO_VACANTES.NOMBRE LIKE '%".$busqueda."%')";

    }
    if ($status != 'null' && $status != ""){
        $where .= " AND TBL_NUBIRA_TALENTO_VACANTES_STATUS.ID = ".$status;
    }
    if ($pagina != 'null' && $registros_pagina != 'null' ) {
        $limit = " LIMIT ".(($pagina - 1) * $registros_pagina).", ".$registros_pagina;
    }

    $actualizar = $database->query("UPDATE TBL_NUBIRA_TALENTO_VACANTES 
                                            SET NO_SOLICITUDES = (
                                                SELECT COUNT(*) 
                                                FROM TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP 
                                                WHERE ID_STATUS_CANDIDATO = 2
                                                AND ID_VACANTE = TBL_NUBIRA_TALENTO_VACANTES.ID
                                            )"                                    
                                        );
        
    $vacantes_disponibles = $database->query("SELECT 
                                                `TBL_NUBIRA_TALENTO_VACANTES`.`ID`,
                                                `TBL_NUBIRA_TALENTO_VACANTES`.`NOMBRE`,
                                                `TBL_NUBIRA_TALENTO_VACANTES`.`MODALIDAD`,
                                                `TBL_NUBIRA_TALENTO_VACANTES`.`TIPO_CONTRATO`,
                                                `TBL_NUBIRA_TALENTO_VACANTES_DEPARTAMENTOS`.`NOMBRE` AS `DEPARTAMENTO`,
                                                `TBL_NUBIRA_TALENTO_VACANTES`.`PERSONAL_LABORAL`,
                                                `TBL_NUBIRA_TALENTO_VACANTES`.`NO_SOLICITUDES`,
                                                `TBL_NUBIRA_TALENTO_VACANTES`.`ESPACIOS_DISPONIBLES`,
                                                `TBL_NUBIRA_TALENTO_VACANTES_STATUS`.`NOMBRE` AS `NOMBRE_STATUS`
                                            FROM 
                                                TBL_NUBIRA_TALENTO_VACANTES 
                                            INNER JOIN 
                                                TBL_NUBIRA_TALENTO_VACANTES_STATUS ON TBL_NUBIRA_TALENTO_VACANTES.ID_STATUS = TBL_NUBIRA_TALENTO_VACANTES_STATUS.ID
                                            INNER JOIN 
                                                TBL_NUBIRA_TALENTO_VACANTES_DEPARTAMENTOS ON TBL_NUBIRA_TALENTO_VACANTES.ID_DEPARTAMENTO = TBL_NUBIRA_TALENTO_VACANTES_DEPARTAMENTOS.ID

                                            WHERE                                                                                                
                                            ".$where."
                                            ".$limit."
                                            ")->fetchAll(PDO::FETCH_ASSOC);
    
    
    $num_vacantes = count($vacantes_disponibles); //Obtener total de registros (usado en paginaciones)

    if ($database->error()[2]) //Manejo de errores por ejecución de la consulta
    {
        $error_info = $database->error();
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"]["LISTA_VACANTES"] = $vacantes_disponibles;
        $response["data"]["NUM_VACANTES"] = $num_vacantes;
    }
    else
    {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
    }
    
    print_r(json_encode($response));

}, $entidad."_get_all_vacantes");

// =============== GET CATALOGO DE STATUS VACANTES  ==================
$router->map( 'GET', "$entidad/lista/status_vacantes/", function(){
    global $database, $INSTANCIA;


    $proveedores = $database->select(   "TBL_NUBIRA_TALENTO_VACANTES_STATUS", "*",
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ARCHIVADO" => "0",
                                                'ORDER' => ['ID' => 'ASC',]
                                            ]
    );        

    if ($database->error()[2])
    {
        $error_info = $database->error();
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] = $proveedores;
    }
    else
    {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
    }
    

    print_r(json_encode($response));

}, $entidad."_get_lista_status_vacantes");

// =============== ELIMINAR LÓGICAMENTE UNA VACANTE ==================
$router->map('DELETE', "$entidad/vacantes/", function(){
    global $database, $INSTANCIA;

    $codigo_error = "";
    $mensaje_error = "";

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $INSTANCIA) 
    {
        //Se borra cambiando el campo archivado a 1, no físicamente
        $resultado = $database -> update( "TBL_NUBIRA_TALENTO_VACANTES",
                                                [
                                                    "ARCHIVADO" => "1"
                                                ],
                                                [
                                                    'ID' => $_REQUEST['ID']
                                                ]
        );

        if ($database->error()[2])
        {
            $error_info = $database->error();
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        return true;
    }, true, $codigo_error, $mensaje_error, $INSTANCIA);


    if($respuesta)
    {
        $response = ["response"=>"success", "title" => "¡Vacante eliminada correctamente!", 
                    "message"=>"La lista de vacantes fue actualizada con éxito.", "OE" => $_REQUEST['ID']];
        print_r(json_encode($response));
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡No logramos eliminar la vacante!", 
                    "message"=>"Hubo un problema interno al intentar eliminar la vacante.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"];
        print_r(json_encode($response));
    }

}, $entidad."_delete_vacante");

// =============== GET ALL DEPARTAMENTOS ==================
$router->map('GET', "$entidad/departamentos/", function() {
    global $database, $INSTANCIA;
    $codigo_error = null;
	$mensaje_error = null;

    $departamentos = null;

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$departamentos, $INSTANCIA) {
        $departamentos = $database->select('TBL_NUBIRA_TALENTO_VACANTES_DEPARTAMENTOS',
                                            [
                                                'ID',
                                                'NOMBRE'
                                            ],
                                            [
                                                'ID_INSTANCIA' => $INSTANCIA,
                                                'ARCHIVADO' => '0'
                                            ]
        );
        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        return true;
    }, true);

    $response = [];
	if($respuesta)
	{
		$response["response"] = "success";
        $response["data"] = $departamentos;
	}
	else
    {
		$response["response"] = "error";
		$response["title"] = "Error al procesar la solicitud";
		$response["message"] = "No se pudo procesar la solicitud debido a un error interno: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b> <br>";
	}
	print_r(json_encode($response));
}, "${entidad}_get_departamentos");

// =============== GET ALL HABILIDADES ==================
$router->map('GET', "$entidad/habilidades/", function() {
    global $database, $INSTANCIA;
    $codigo_error = null;
	$mensaje_error = null;

    $habilidades = null;

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$habilidades, $INSTANCIA) {
        $habilidades = $database->select('TBL_NUBIRA_TALENTO_HABILIDADES',
                                            [
                                                'ID',
                                                'NOMBRE_HABILIDAD'
                                            ],
                                            [
                                                'ID_INSTANCIA' => $INSTANCIA,
                                                'ARCHIVADO' => '0'
                                            ]
        );
        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        return true;
    }, true);

    $response = [];
	if($respuesta)
	{
		$response["response"] = "success";
        $response["data"] = $habilidades;
	}
	else
    {
		$response["response"] = "error";
		$response["title"] = "Error al procesar la solicitud";
		$response["message"] = "No se pudo procesar la solicitud debido a un error interno: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b> <br>";
	}
	print_r(json_encode($response));
}, "${entidad}_get_habilidad");

// =============== INSERT HABILIDAD ==================
$router->map('POST', "$entidad/habilidades/", function() {
    global $database, $INSTANCIA;
    $codigo_error = null;
	$mensaje_error = null;

    $id_habilidad = null;
    $json = file_get_contents("php://input");
    $payload = json_decode($json, true);

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$id_habilidad, $INSTANCIA, $payload) {

        $database->insert(  'TBL_NUBIRA_TALENTO_HABILIDADES', [
                            'ID_INSTANCIA' => $INSTANCIA,
                            'NOMBRE_HABILIDAD' => $payload["NOMBRE_HABILIDAD"],
        ]);
        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        $id_habilidad = $database->id();

        return true;
    }, true);

    $response = [];
	if($respuesta)
	{
		$response["response"] = "success";
		$response["message"] = "Datos guardados";
        $response["data"]["ID"] = $id_habilidad;
        $response["data"]["NOMBRE_HABILIDAD"] = $payload["NOMBRE_HABILIDAD"];
	}
	else
    {
		$response["response"] = "error";
		$response["title"] = "Error al procesar la solicitud";
		$response["message"] = "No se pudo procesar la solicitud debido a un error interno: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b> <br>";
	}
	print_r(json_encode($response));
}, "${entidad}_insert_habilidad");

// =============== INSERT VACANTE ==================
$router->map('POST', "$entidad/vacantes/", function() {
    global $database, $INSTANCIA;
    $codigo_error = null;
	$mensaje_error = null;

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $INSTANCIA) {
        $json = file_get_contents("php://input");
        $payload = json_decode($json, true);

        $database->insert(  'TBL_NUBIRA_TALENTO_VACANTES', [
                            'ID_INSTANCIA' => $INSTANCIA,
                            'NOMBRE' => $payload['NOMBRE_PUESTO'],
                            'MODALIDAD' => $payload['MODALIDAD'],
                            'TIPO_CONTRATO' => $payload['TIPO_DE_EMPLEO'],
                            'PERSONAL_LABORAL' => $payload['PROGRAMA_DE_BECARIOS'] ? 'Becario' : 'Empleado',
                            'SUELDO' => $payload['SALARIO_PUESTO'],
                            'EXPERIENCIA' => $payload['EXPERIENCIA'],
                            'DESCRIPCION' => $payload['DESCRIPCION_DEL_PUESTO'],
                            'NO_SOLICITUDES' => $payload['NUMERO_DE_SOLICITUDES'],
                            'ESPACIOS_DISPONIBLES' => $payload['NUMERO_DE_SOLICITUDES'], // Mismo que NUMERO_DE_SOLICITUDES ya que es vacante nueva
                            'ESCOLARIDAD' => $payload['ESCOLARIDAD'],
                            'ID_STATUS' => 1,
                            'ID_DEPARTAMENTO' => $payload['DEPARTAMENTO'],
                            'FECHA_INICIO_INTERNSHIP' => $payload['FECHA_INICIO_INTERNSHIP'] ?? null,
                            'FECHA_FIN_INTERNSHIP' => $payload['FECHA_FIN_INTERNSHIP'] ?? null,
                            'BENEFICIOS_OPORTUNIDADES_INTERNSHIP' => $payload['BENEFICIOS_OPORTUNIDADES_INTERNSHIP'] ?? null,
        ]);
        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        $id_vacante = $database->id();
        $requisitos_vacante = $payload['REQUISITOS_VACANTE'];

        foreach ($requisitos_vacante as $id_habilidad) {
            $database->insert(  'TBL_NUBIRA_TALENTO_VACANTE_HABILIDADES',[
                                'ID_INSTANCIA' => $INSTANCIA,
                                'ID_HABILIDAD' => $id_habilidad,
                                'ID_VACANTE' => $id_vacante,
            ]);
            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
        }

        return true;
    }, true);

    $response = [];
	if($respuesta)
	{
		$response["response"] = "success";
		$response["message"] = "Datos guardados";
	}
	else
    {
		$response["response"] = "error";
		$response["title"] = "Error al procesar la solicitud";
		$response["message"] = "No se pudo procesar la solicitud debido a un error interno: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b> <br>";
	}
	print_r(json_encode($response));
}, "${entidad}_insert_vacante");

// =============== ACTUALIZAR VACANTE ==================
$router->map('PUT', "$entidad/vacantes/[i:id]/", function($id_vacante) {
    global $database, $INSTANCIA;
    $codigo_error = null;
	$mensaje_error = null;

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $INSTANCIA, $id_vacante) {
        $json = file_get_contents("php://input");
        $payload = json_decode($json, true);

        $database->update(  'TBL_NUBIRA_TALENTO_VACANTES',
                        [
                            'ID_INSTANCIA' => $INSTANCIA,
                            'NOMBRE' => $payload['NOMBRE_PUESTO'],
                            'MODALIDAD' => $payload['MODALIDAD'],
                            'TIPO_CONTRATO' => $payload['TIPO_DE_EMPLEO'],
                            'PERSONAL_LABORAL' => $payload['PROGRAMA_DE_BECARIOS'] ? 'Becario' : 'Empleado',
                            'SUELDO' => $payload['SALARIO_PUESTO'],
                            'EXPERIENCIA' => $payload['EXPERIENCIA'],
                            'DESCRIPCION' => $payload['DESCRIPCION_DEL_PUESTO'],
                            'NO_SOLICITUDES' => $payload['NUMERO_DE_SOLICITUDES'],
                            'ESPACIOS_DISPONIBLES' => $payload['NUMERO_DE_SOLICITUDES'], // Mismo que NUMERO_DE_SOLICITUDES ya que es vacante nueva
                            'ESCOLARIDAD' => $payload['ESCOLARIDAD'],
                            'ID_STATUS' => 1,
                            'ID_DEPARTAMENTO' => $payload['DEPARTAMENTO'],
                            'FECHA_INICIO_INTERNSHIP' => $payload['FECHA_INICIO_INTERNSHIP'] ?? null,
                            'FECHA_FIN_INTERNSHIP' => $payload['FECHA_FIN_INTERNSHIP'] ?? null,
                            'BENEFICIOS_OPORTUNIDADES_INTERNSHIP' => $payload['BENEFICIOS_OPORTUNIDADES_INTERNSHIP'] ?? null,
                        ],
                        [
                            'ID' => $id_vacante,
                        ]
        );
        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        // Se Archivan las habilidades anteriores para poder actualizar las nuevas
        $database->update('TBL_NUBIRA_TALENTO_VACANTE_HABILIDADES', ['ARCHIVADO' => 1], ['ID_VACANTE' => $id_vacante]);
        
        $requisitos_vacante = $payload['REQUISITOS_VACANTE'];
        foreach ($requisitos_vacante as $id_habilidad) {
            $database->insert(  'TBL_NUBIRA_TALENTO_VACANTE_HABILIDADES',
                                    [
                                        'ID_INSTANCIA' => $INSTANCIA,
                                        'ID_HABILIDAD' => $id_habilidad,
                                        'ID_VACANTE' => $id_vacante,
                                    ]
            );
            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
        }

        return true;
    }, true);

    $response = [];
	if($respuesta)
	{
		$response["response"] = "success";
		$response["message"] = "Datos actualizados correctamente.";
	}
	else
    {
		$response["response"] = "error";
		$response["title"] = "Error al procesar la solicitud";
		$response["message"] = "No se pudo procesar la solicitud debido a un error interno: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b> <br>";
	}
	print_r(json_encode($response));
}, "${entidad}_update_vacante");

// =============== GET VACANTE BY ID (MODAL) ==================
$router->map('GET', "$entidad/vacantes/[i:id]/", function($id_vacante) {
    global $database, $INSTANCIA;
    $codigo_error = null;
	$mensaje_error = null;

    $vacante = null;
    $requisitos_vacante = null;

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$vacante, &$requisitos_vacante, $id_vacante, $INSTANCIA) {
        $vacante = $database->get('TBL_NUBIRA_TALENTO_VACANTES',
                                            [
                                                'ID',
                                                'NOMBRE(NOMBRE_PUESTO)',
                                                'MODALIDAD',
                                                'TIPO_CONTRATO(TIPO_DE_EMPLEO)',
                                                'PERSONAL_LABORAL(PROGRAMA_DE_BECARIOS)',
                                                'SUELDO(SALARIO_PUESTO)',
                                                'EXPERIENCIA',
                                                'DESCRIPCION(DESCRIPCION_DEL_PUESTO)',
                                                'ESPACIOS_DISPONIBLES(NUMERO_DE_SOLICITUDES)',
                                                'ESCOLARIDAD',
                                                'ID_DEPARTAMENTO(DEPARTAMENTO)',
                                                'FECHA_INICIO_INTERNSHIP',
                                                'FECHA_FIN_INTERNSHIP',
                                                'BENEFICIOS_OPORTUNIDADES_INTERNSHIP',
                                            ],
                                            [
                                                'ID' => $id_vacante,
                                                'ID_INSTANCIA' => $INSTANCIA,
                                                'ARCHIVADO' => '0'
                                            ]
        );
        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        $requisitos_vacante = $database->select('TBL_NUBIRA_TALENTO_VACANTE_HABILIDADES',
                                                [
                                                    'ID_HABILIDAD'
                                                ],
                                                [
                                                    'ID_VACANTE' => $vacante['ID'],
                                                    'ID_INSTANCIA' => $INSTANCIA,
                                                    'ARCHIVADO' => 0
                                                ]
        );
        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }
        $requisitos_vacante = array_column($requisitos_vacante, 'ID_HABILIDAD');

        return true;
    }, true);

    $response = [];
	if($respuesta)
	{
		$response["response"] = "success";
        $response["data"] = $vacante;
        $response["data"]["REQUISITOS_VACANTE"] = $requisitos_vacante;
	}
	else
    {
		$response["response"] = "error";
		$response["title"] = "Error al procesar la solicitud";
		$response["message"] = "No se pudo procesar la solicitud debido a un error interno: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b> <br>";
	}
	print_r(json_encode($response));
}, "${entidad}_get_vacante_by_id_modal");

// ******************************************************************************************
// ************************** VISTA INDIVIDUAL DETALLE DE VACANTE ***************************
// ******************************************************************************************

// ==================== GET VACANTE BY ID ===================== 
$router->map('GET', "$entidad/vacante_by_id/", function () {
    global $database, $INSTANCIA;

    $id = $_REQUEST["id"];

    if (!($database->has("TBL_NUBIRA_TALENTO_VACANTES", ["ID" => $_REQUEST["id"]]))) {
        $codigo_error = "INT-001";
        $mensaje_error = "No se ha podido encontrar el registro con ID: " . $_REQUEST["id"] . ".";
    } 
    else {
        $database->action(function ($database) use (&$INSTANCIA, &$codigo_error, &$mensaje_error, &$data, &$id, &$actualizar) {                                      

            $data = $database->query("SELECT 
                                                `TBL_NUBIRA_TALENTO_VACANTES`.`ID`,
                                                `TBL_NUBIRA_TALENTO_VACANTES`.`NOMBRE`,
                                                `TBL_NUBIRA_TALENTO_VACANTES`.`MODALIDAD`,
                                                `TBL_NUBIRA_TALENTO_VACANTES`.`TIPO_CONTRATO`,
                                                `TBL_NUBIRA_TALENTO_VACANTES_DEPARTAMENTOS`.`NOMBRE` AS `DEPARTAMENTO`,
                                                `TBL_NUBIRA_TALENTO_VACANTES`.`PERSONAL_LABORAL`,
                                                `TBL_NUBIRA_TALENTO_VACANTES`.`NO_SOLICITUDES`,
                                                `TBL_NUBIRA_TALENTO_VACANTES`.`ESPACIOS_DISPONIBLES`,
                                                `TBL_NUBIRA_TALENTO_VACANTES`.`SUELDO`,
                                                `TBL_NUBIRA_TALENTO_VACANTES`.`ESCOLARIDAD`,
                                                `TBL_NUBIRA_TALENTO_VACANTES`.`EXPERIENCIA`,
                                                `TBL_NUBIRA_TALENTO_VACANTES_STATUS`.`NOMBRE` AS `NOMBRE_STATUS`
                                            FROM 
                                                TBL_NUBIRA_TALENTO_VACANTES 
                                            INNER JOIN 
                                                TBL_NUBIRA_TALENTO_VACANTES_STATUS ON TBL_NUBIRA_TALENTO_VACANTES.ID_STATUS = TBL_NUBIRA_TALENTO_VACANTES_STATUS.ID
                                            INNER JOIN 
                                                TBL_NUBIRA_TALENTO_VACANTES_DEPARTAMENTOS ON TBL_NUBIRA_TALENTO_VACANTES.ID_DEPARTAMENTO = TBL_NUBIRA_TALENTO_VACANTES_DEPARTAMENTOS.ID

                                            WHERE                                                                                                
                                            `TBL_NUBIRA_TALENTO_VACANTES`.`ID` = $id
                                            "
                                )->fetchAll(PDO::FETCH_ASSOC);

        }, true);
    }

    if (!$mensaje_error) {
        $response["response"] = "success";
        $response["data"] = $data;
    } 
    else {
        $response = ["response" => "error", 
                    "title" => "¡No se encontró la orden!",
                    "message" => "Hubo un problema interno al intentar obtener los detalles de la orden.<br> <strong> Código de error: </strong>" .
                                $codigo_error . " <br> <strong> Mensaje: </strong>" . $mensaje_error .
                                "<br> <strong>Contacte a su administrador y asegurese de haber seleccionado una orden con un ID válido.</strong>"
                    ];
    }

    print_r(json_encode($response));

}, $entidad . "get_vacante_by_id");


// ==================== GET DETALLES BY ID ===================== 
$router->map('GET', "$entidad/detalles_by_id/", function () {
    global $database, $INSTANCIA;

    $pagina = $_REQUEST["pagina"] ?? null;
    $registros_pagina = $_REQUEST["registros_pagina"] ?? null;
    $filtro = $_REQUEST["filtro"];
    $id_vacante = $_REQUEST['id'];
    $busqueda = $_REQUEST["busqueda"] ?? null; 

    $limit_sql = "";
    if ($pagina != null && $registros_pagina != null) {
        $limit_sql = " LIMIT " . (($pagina - 1) * $registros_pagina) . ", " . $registros_pagina;
    }

    $search_sql = "";
    if ($busqueda != null && $busqueda != '' && $busqueda != 'null') {
        $search_sql = " AND (
            TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.NOMBRE LIKE '%$busqueda%' 
            OR TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.EMAIL LIKE '%$busqueda%' 
            OR TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.CELULAR LIKE '%$busqueda%'
            OR TBL_NUBIRA_TALENTO_UNIVERSIDADES.NOMBRE LIKE '%$busqueda%' 
            OR TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.ID_UNIVERSIDAD LIKE '%$busqueda%'
        )";
    }

    $respuesta = $database->action(function($database) use (&$data, &$codigo_error, &$mensaje_error, $limit_sql, $search_sql, $filtro, $INSTANCIA, $id_vacante, &$total_registros)
    {        
            
            $sql = "SELECT 
                        TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.ID,
                        TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.NOMBRE,
                        TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.EMAIL,
                        COALESCE(TBL_NUBIRA_TALENTO_UNIVERSIDADES.NOMBRE, TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.ID_UNIVERSIDAD) AS UNIVERSIDAD,
                        TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.FUENTE_DE_REFERENCIA,
                        DATE_FORMAT(TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.FECHA_CREACION, '%d-%m-%Y') AS FECHA,
                        TBL_NUBIRA_TALENTO_CANDIDATO_STATUS.NOMBRE AS STATUS_CANDIDATO,
                        TBL_NUBIRA_TALENTO_ROLES.NOMBRE AS ROL,
                        TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.CELULAR
                    FROM 
                        TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP
                    INNER JOIN TBL_NUBIRA_TALENTO_CANDIDATO_STATUS 
                        ON TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.ID_STATUS_CANDIDATO = TBL_NUBIRA_TALENTO_CANDIDATO_STATUS.ID
                    INNER JOIN TBL_NUBIRA_TALENTO_ROLES 
                        ON TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.ID_ROL = TBL_NUBIRA_TALENTO_ROLES.ID
                    LEFT JOIN TBL_NUBIRA_TALENTO_UNIVERSIDADES
                        ON TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.ID_UNIVERSIDAD = TBL_NUBIRA_TALENTO_UNIVERSIDADES.ID
                    WHERE 
                        TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.ID_VACANTE = $id_vacante
                        AND TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.ID_INSTANCIA = $INSTANCIA                                    
                        AND TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.ARCHIVADO = 0
                        AND TBL_NUBIRA_TALENTO_CANDIDATO_STATUS.ID = $filtro
                        $search_sql"; 

            $data = $database->query($sql . $limit_sql)->fetchAll(PDO::FETCH_ASSOC);

            $total_registros = $database->query("SELECT COUNT(*) FROM ($sql) as sub")->fetchColumn();

            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }        

        return true;
    }, true);
    
    if($respuesta) {
        $response = ["response" => "success", "data" => $data, "total" => (int)$total_registros];
    } else {
        $response = ["response" => "error", "title" => "Error", "message" => $mensaje_error];
    }

    print_r(json_encode($response));

}, $entidad . "get_detalles_by_id");

// =============== POSTULANTE CANDIDATO ==================
$router->map('DELETE', "$entidad/vacantes/postulante/", function(){
    global $database, $INSTANCIA;

    $codigo_error = "";
    $mensaje_error = "";

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $INSTANCIA) 
    {
        
        $resultado = $database -> update( "TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP",
                                                [
                                                    "ID_STATUS_CANDIDATO" => "2"
                                                ],
                                                [
                                                    'ID' => $_REQUEST['ID']
                                                ]
        );

        if ($database->error()[2])
        {
            $error_info = $database->error();
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }        

        return true;
    }, true, $codigo_error, $mensaje_error, $INSTANCIA);


    if($respuesta)
    {
        $response = ["response"=>"success", "title" => "¡Postulante agregado!", 
                    "message"=>"La lista de candidatos fue actualizada con éxito.", "OE" => $_REQUEST['ID']];
        print_r(json_encode($response));
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡No logramos aceptar al candidato!", 
                    "message"=>"Hubo un problema interno al intentar rechazar al candidato.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar nuevamente.</strong>"];
        print_r(json_encode($response));
    }

}, $entidad."_postulante_candidato");

// =============== ACEPTAR LÓGICAMENTE UN CANDIDATO ==================
$router->map('DELETE', "$entidad/vacantes/aceptar/", function(){
    global $database, $INSTANCIA;

    $codigo_error = "";
    $mensaje_error = "";

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $INSTANCIA) 
    {
        
        $resultado = $database -> update( "TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP",
                                                [
                                                    "ID_STATUS_CANDIDATO" => "1"
                                                ],
                                                [
                                                    'ID' => $_REQUEST['ID']
                                                ]
        );

        if ($database->error()[2])
        {
            $error_info = $database->error();
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }        

        return true;
    }, true, $codigo_error, $mensaje_error, $INSTANCIA);


    if($respuesta)
    {
        $response = ["response"=>"success", "title" => "¡Candidato aceptado correctamente!", 
                    "message"=>"La lista de candidatos fue actualizada con éxito.", "OE" => $_REQUEST['ID']];
        print_r(json_encode($response));
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡No logramos aceptar al candidato!", 
                    "message"=>"Hubo un problema interno al intentar rechazar al candidato.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar nuevamente.</strong>"];
        print_r(json_encode($response));
    }

}, $entidad."_aceptar_candidato");

// =============== RECHAZAR LÓGICAMENTE UN CANDIDATO ==================
$router->map('DELETE', "$entidad/vacantes/rechazar/", function(){
    global $database, $INSTANCIA;

    $codigo_error = "";
    $mensaje_error = "";

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $INSTANCIA) 
    {
        
        $resultado = $database -> update( "TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP",
                                                [
                                                    "ID_STATUS_CANDIDATO" => "3"
                                                ],
                                                [
                                                    'ID' => $_REQUEST['ID']
                                                ]
        );

        if ($database->error()[2])
        {
            $error_info = $database->error();
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        return true;
    }, true, $codigo_error, $mensaje_error, $INSTANCIA);


    if($respuesta)
    {
        $response = ["response"=>"success", "title" => "¡Candidato rechazado correctamente!", 
                    "message"=>"La lista de candidatos fue actualizada con éxito.", "OE" => $_REQUEST['ID']];
        print_r(json_encode($response));
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡No logramos rechazar al candidato!", 
                    "message"=>"Hubo un problema interno al intentar rechazar al candidato.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar nuevamente.</strong>"];
        print_r(json_encode($response));
    }

}, $entidad."_rechazar_candidato");

// =============== DAR DE BAJA LÓGICAMENTE UN CANDIDATO ==================
$router->map('DELETE', "$entidad/vacantes/dar_baja/", function(){
    global $database, $INSTANCIA;

    $codigo_error = "";
    $mensaje_error = "";

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $INSTANCIA) 
    {
        
        $resultado = $database -> update( "TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP",
                                                [
                                                    "ID_STATUS_CANDIDATO" => "4"
                                                ],
                                                [
                                                    'ID' => $_REQUEST['ID']
                                                ]
        );

        if ($database->error()[2])
        {
            $error_info = $database->error();
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        return true;
    }, true, $codigo_error, $mensaje_error, $INSTANCIA);


    if($respuesta)
    {
        $response = ["response"=>"success", "title" => "¡Candidato dado de baja correctamente!", 
                    "message"=>"La lista de candidatos fue actualizada con éxito.", "OE" => $_REQUEST['ID']];
        print_r(json_encode($response));
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡No logramos dar de baja al candidato!", 
                    "message"=>"Hubo un problema interno al intentar dar de baja al candidato.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página.</strong>"];
        print_r(json_encode($response));
    }

}, $entidad."_dar_baja_candidato");

// =============== DESAFIO CANDIDATO ==================
$router->map('DELETE', "$entidad/vacantes/desafio/", function(){
    global $database, $INSTANCIA;

    $codigo_error = "";
    $mensaje_error = "";

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $INSTANCIA) 
    {
        
        $resultado = $database -> update( "TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP",
                                                [
                                                    "ID_STATUS_CANDIDATO" => "5"
                                                ],
                                                [
                                                    'ID' => $_REQUEST['ID']
                                                ]
        );

        if ($database->error()[2])
        {
            $error_info = $database->error();
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }        

        return true;
    }, true, $codigo_error, $mensaje_error, $INSTANCIA);


    if($respuesta)
    {
        $response = ["response"=>"success", "title" => "¡El candidato paso a la etapa de desafio!", 
                    "message"=>"La lista de candidatos fue actualizada con éxito.", "OE" => $_REQUEST['ID']];
        print_r(json_encode($response));
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡No logramos aceptar al candidato!", 
                    "message"=>"Hubo un problema interno al intentar rechazar al candidato.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar nuevamente.</strong>"];
        print_r(json_encode($response));
    }

}, $entidad."_desafio_candidato");

// =============== VIDEO CANDIDATO ==================
$router->map('DELETE', "$entidad/vacantes/video/", function(){
    global $database, $INSTANCIA;

    $codigo_error = "";
    $mensaje_error = "";

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $INSTANCIA) 
    {
        
        $resultado = $database -> update( "TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP",
                                                [
                                                    "ID_STATUS_CANDIDATO" => "6"
                                                ],
                                                [
                                                    'ID' => $_REQUEST['ID']
                                                ]
        );

        if ($database->error()[2])
        {
            $error_info = $database->error();
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }        

        return true;
    }, true, $codigo_error, $mensaje_error, $INSTANCIA);


    if($respuesta)
    {
        $response = ["response"=>"success", "title" => "¡El candidato mando su video!", 
                    "message"=>"La lista de candidatos fue actualizada con éxito.", "OE" => $_REQUEST['ID']];
        print_r(json_encode($response));
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡No logramos aceptar al candidato!", 
                    "message"=>"Hubo un problema interno al intentar rechazar al candidato.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar nuevamente.</strong>"];
        print_r(json_encode($response));
    }

}, $entidad."_video_candidato");

// =============== ENTREVISTA CANDIDATO ==================
$router->map('DELETE', "$entidad/vacantes/entrevista/", function(){
    global $database, $INSTANCIA;

    $codigo_error = "";
    $mensaje_error = "";

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $INSTANCIA) 
    {
        
        $resultado = $database -> update( "TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP",
                                                [
                                                    "ID_STATUS_CANDIDATO" => "7"
                                                ],
                                                [
                                                    'ID' => $_REQUEST['ID']
                                                ]
        );

        if ($database->error()[2])
        {
            $error_info = $database->error();
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }        

        return true;
    }, true, $codigo_error, $mensaje_error, $INSTANCIA);


    if($respuesta)
    {
        $response = ["response"=>"success", "title" => "¡Agendamos la entrevista del candidato!", 
                    "message"=>"La lista de candidatos fue actualizada con éxito.", "OE" => $_REQUEST['ID']];
        print_r(json_encode($response));
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡No logramos aceptar al candidato!", 
                    "message"=>"Hubo un problema interno al intentar rechazar al candidato.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar nuevamente.</strong>"];
        print_r(json_encode($response));
    }

}, $entidad."_entrevista_candidato");

// =============== ACEPTADO CANDIDATO (STATUS 11) ==================
$router->map('DELETE', "$entidad/vacantes/aceptado/", function(){
    global $database, $INSTANCIA;

    $codigo_error = "";
    $mensaje_error = "";

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $INSTANCIA) 
    {
        $resultado = $database->update("TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP",
            [
                "ID_STATUS_CANDIDATO" => "11" 
            ],
            [
                'ID' => $_REQUEST['ID']
            ]
        );

        if ($database->error()[2])
        {
            $error_info = $database->error();
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        return true;
    }, true, $codigo_error, $mensaje_error, $INSTANCIA);

    if($respuesta)
    {
        $response = ["response"=>"success", "title" => "¡Candidato Aceptado!", 
                       "message"=>"La lista de candidatos fue actualizada con éxito.", "OE" => $_REQUEST['ID']];
        print_r(json_encode($response));
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡No logramos actualizar al candidato!", 
                       "message"=>"Hubo un problema interno.<br> Código de error: <strong>".
                                    $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                    " <br><strong>Contacte a su administrador.</strong>"];
        print_r(json_encode($response));
    }

}, $entidad."_aceptado_candidato"); 


// =============== PENDIENTE CANDIDATO ==================
$router->map('DELETE', "$entidad/vacantes/pendiente/", function(){
    global $database, $INSTANCIA;

    $codigo_error = "";
    $mensaje_error = "";

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $INSTANCIA) 
    {
        
        $resultado = $database -> update( "TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP",
                                                [
                                                    "ID_STATUS_CANDIDATO" => "8"
                                                ],
                                                [
                                                    'ID' => $_REQUEST['ID']
                                                ]
        );

        if ($database->error()[2])
        {
            $error_info = $database->error();
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }        

        return true;
    }, true, $codigo_error, $mensaje_error, $INSTANCIA);


    if($respuesta)
    {
        $response = ["response"=>"success", "title" => "¡El candidato esta pendiente de ser aceptado!", 
                    "message"=>"La lista de candidatos fue actualizada con éxito.", "OE" => $_REQUEST['ID']];
        print_r(json_encode($response));
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡No logramos aceptar al candidato!", 
                    "message"=>"Hubo un problema interno al intentar rechazar al candidato.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar nuevamente.</strong>"];
        print_r(json_encode($response));
    }

}, $entidad."_pendiente_candidato");

// =============== ONBOARDING CANDIDATO ==================
$router->map('DELETE', "$entidad/vacantes/onboarding/", function(){
    global $database, $INSTANCIA;

    $codigo_error = "";
    $mensaje_error = "";

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $INSTANCIA) 
    {
        $resultado = $database->update("TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP",
            [
                "ID_STATUS_CANDIDATO" => "9" // <-- Aquí se establece el estatus a 9
            ],
            [
                'ID' => $_REQUEST['ID']
            ]
        );

        if ($database->error()[2])
        {
            $error_info = $database->error();
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        return true;
    }, true, $codigo_error, $mensaje_error, $INSTANCIA);

    if($respuesta)
    {
        $response = ["response"=>"success", "title" => "¡El candidato ha pasado a On-Boarding!", 
                     "message"=>"La lista de candidatos fue actualizada con éxito.", "OE" => $_REQUEST['ID']];
        print_r(json_encode($response));
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡No logramos actualizar al candidato!", 
                     "message"=>"Hubo un problema interno.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador.</strong>"];
        print_r(json_encode($response));
    }

}, $entidad."_onboarding_candidato");

// =============== ESTADOS CANDIDATOS ================== 
$router->map('GET', "$entidad/status_candidatos/", function() {
    global $database, $INSTANCIA;
    $codigo_error = null;
	$mensaje_error = null;

    $status_candidatos = null;

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$status_candidatos, $INSTANCIA) {
        $status_candidatos = $database->select('TBL_NUBIRA_TALENTO_CANDIDATO_STATUS',
                                            [
                                                'ID',
                                                'NOMBRE'
                                            ],
                                            [
                                                'ID_INSTANCIA' => $INSTANCIA,
                                                'ARCHIVADO' => 0
                                            ]
        );
        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        return true;
    }, true);

    $response = [];
	if($respuesta)
	{
		$response["response"] = "success";
        $response["data"] = $status_candidatos;
	}
	else
    {
		$response["response"] = "error";
		$response["title"] = "Error al procesar la solicitud";
		$response["message"] = "No se pudo procesar la solicitud debido a un error interno: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b> <br>";
	}
	print_r(json_encode($response));
}, "${entidad}_status_candidatos");


// =============== REACTIVAR CANDIDATO ==================

$router->map('PUT', "$entidad/vacantes/reactivar/", function() {
    global $database, $INSTANCIA;

    $codigo_error = "";
    $mensaje_error = "";

    $detalle = file_get_contents('php://input');
    $detalle = json_decode($detalle, true);

    if (!isset($detalle["ID"]) || !isset($detalle["ID_STATUS_CANDIDATO"])) {
        $response = [
            "response" => "error",
            "title" => "Datos incompletos",
            "message" => "Debe proporcionar el ID del candidato y el nuevo estado"
        ];
        print_r(json_encode($response));
        return;
    }

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $detalle) {
        $database->update(
            "TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP",
            ["ID_STATUS_CANDIDATO" => $detalle["ID_STATUS_CANDIDATO"]],
            ["ID" => $detalle["ID"]]
        );

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }
        return true;
    }, true);

    if($respuesta) {
        $response = [
            "response" => "success",
            "title" => "¡Candidato reactivado!",
            "message" => "El estado del candidato se ha actualizado correctamente."
        ];
    } else {
        $response = [
            "response" => "error",
            "title" => "¡No se pudo reactivar al candidato!",
            "message" => "Código de error: <strong>$codigo_error</strong><br>Mensaje: $mensaje_error"
        ];
    }

    print_r(json_encode($response));
}, $entidad . "_reactivar_candidato");

// =============== ACTUALIZAR DETALLES VACANTE ==================
$router->map( 'PUT', "$entidad/vacante/actualizar/", function(){
    global $database, $INSTANCIA;

    $codigo_error = "";
    $mensaje_error = "";

    $detalle = file_get_contents('php://input');
    $detalle = json_decode($detalle, true);

    $respuesta = $database->action(function($database) use (&$INSTANCIA, &$detalle, &$codigo_error, &$mensaje_error) {        
        
        $database->update("TBL_NUBIRA_TALENTO_VACANTES",
                            [
                                "EXPERIENCIA" => $detalle["EXPERIENCIA"],
                                "ESCOLARIDAD" => $detalle["ESCOLARIDAD"],                            
                                "SUELDO" => $detalle["SUELDO"],
                                "MODALIDAD" => $detalle["MODALIDAD"]                                
                            ],
                            [
                                "ID" => $detalle["ID"]
                            ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        return true;
    }, true);

    if($respuesta)
    {
        $response = [
                        "response"=>"success", 
                        "title" => "¡Actualización completada!", 
                        "message"=>"¡Se ha actualizado correctamente los detalles de la vacante!"
                    ];
    }
    else
    {
        $response = [
                        "response"=>"error", 
                        "title" => "¡No logramos actualizar los datos!", 
                        "message"=>"Hubo un problema interno al intentar actualizar los detalles de la vacante.<br> Código de error: <strong>".
                                    $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                    " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar actualizar nuevamente.</strong>"
                    ];
    }

    print_r(json_encode($response));

}, $entidad."update_detalles_vacante");

// ******************************************************************************************
// ************************** VISTA INDIVIDUAL SOLICITUD CANDIDATO **************************
// ******************************************************************************************

// ==================== GET CANDIDATO BY ID ===================== 

$router->map('GET', "$entidad/candidato_by_id/", function () {
    global $database, $INSTANCIA;

    $id = $_REQUEST["id"];
    $consulta_universidad = $database->query("SELECT `ID_UNIVERSIDAD` FROM `TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP` WHERE `ID` = $id")->fetch();

    if (!($database->has("TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP", ["ID" => $_REQUEST["id"]]))) {
        $codigo_error = "INT-001";
        $mensaje_error = "No se ha podido encontrar el registro con ID: " . $_REQUEST["id"] . ".";
    } 
    else if(filter_var($consulta_universidad['ID_UNIVERSIDAD'], FILTER_VALIDATE_INT) !== false) {
        $database->action(function ($database) use (&$INSTANCIA, &$codigo_error, &$mensaje_error, &$data, &$id, &$actualizar) {                                      

            $data = $database->query("SELECT 
                                                `TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP`.`ID`,
                                                `TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP`.`NOMBRE`,
                                                `TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP`.`EDAD`,
                                                `TBL_NUBIRA_TALENTO_CANDIDATO_STATUS`.`NOMBRE` AS `NOMBRE_STATUS`,
                                                `TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP`.`EMAIL`,
                                                `TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP`.`CELULAR`,
                                                `TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP`.`CARRERA`,
                                                `TBL_NUBIRA_TALENTO_UNIVERSIDADES`.`NOMBRE` AS `UNIVERSIDAD`,
                                                `TBL_NUBIRA_TALENTO_ROLES`.`NOMBRE` AS `ROL`,
                                                `TBL_NUBIRA_TALENTO_ESTADOS`.`NOMBRE` AS `ESTADO`                                 
                                            FROM
                                                TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP
                                            LEFT JOIN 
                                                TBL_NUBIRA_TALENTO_ESTADOS ON TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.ID_ESTADO = TBL_NUBIRA_TALENTO_ESTADOS.ID
                                            LEFT JOIN 
                                                TBL_NUBIRA_TALENTO_ROLES ON TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.ID_ROL = TBL_NUBIRA_TALENTO_ROLES.ID
                                            LEFT JOIN 
                                                TBL_NUBIRA_TALENTO_CANDIDATO_STATUS ON TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.ID_STATUS_CANDIDATO = TBL_NUBIRA_TALENTO_CANDIDATO_STATUS.ID
                                            LEFT JOIN 
                                                TBL_NUBIRA_TALENTO_UNIVERSIDADES ON TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.ID_UNIVERSIDAD = TBL_NUBIRA_TALENTO_UNIVERSIDADES.ID
                                            WHERE                                                                                                
                                                `TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP`.`ID` = $id
                                            "
                                )->fetchAll(PDO::FETCH_ASSOC);

        }, true);
    
    }
    else {
        $database->action(function ($database) use (&$INSTANCIA, &$codigo_error, &$mensaje_error, &$data, &$id, &$actualizar) {                                      

            $data = $database->query("SELECT 
                                                `TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP`.`ID`,
                                                `TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP`.`NOMBRE`,
                                                `TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP`.`EDAD`,
                                                `TBL_NUBIRA_TALENTO_CANDIDATO_STATUS`.`NOMBRE` AS `NOMBRE_STATUS`,
                                                `TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP`.`EMAIL`,
                                                `TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP`.`CELULAR`,
                                                `TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP`.`CARRERA`,
                                                `TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP`.`ID_UNIVERSIDAD` AS `UNIVERSIDAD`,
                                                `TBL_NUBIRA_TALENTO_ROLES`.`NOMBRE` AS `ROL`,
                                                `TBL_NUBIRA_TALENTO_ESTADOS`.`NOMBRE` AS `ESTADO`                                 
                                            FROM
                                                TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP
                                            LEFT JOIN 
                                                TBL_NUBIRA_TALENTO_ESTADOS ON TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.ID_ESTADO = TBL_NUBIRA_TALENTO_ESTADOS.ID
                                            LEFT JOIN 
                                                TBL_NUBIRA_TALENTO_ROLES ON TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.ID_ROL = TBL_NUBIRA_TALENTO_ROLES.ID
                                            LEFT JOIN 
                                                TBL_NUBIRA_TALENTO_CANDIDATO_STATUS ON TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.ID_STATUS_CANDIDATO = TBL_NUBIRA_TALENTO_CANDIDATO_STATUS.ID
                                            WHERE                                                                                                
                                                `TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP`.`ID` = $id
                                            "
                                )->fetchAll(PDO::FETCH_ASSOC);

        }, true);
    
    }

    if (!$mensaje_error) {
        $response["response"] = "success";
        $response["data"] = $data;
    } 
    else {
        $response = ["response" => "error", 
                    "title" => "¡No se encontró el candidato!",
                    "message" => "Hubo un problema interno al intentar obtener los detalles del candidato.<br> <strong> Código de error: </strong>" .
                                $codigo_error . " <br> <strong> Mensaje: </strong>" . $mensaje_error .
                                "<br> <strong>Contacte a su administrador y asegurese de haber seleccionado un candidato con un ID válido.</strong>"
                    ];
    }

    print_r(json_encode($response));

}, $entidad . "get_candidato_by_id");


// ==================== GET ANÁLISIS NIVELES DE INTERESES EN DIFERENTES AREAS ===================== 
$router->map('GET', "$entidad/candidato/areas_interes/", function () {
    global $database, $INSTANCIA;

    //Lectura de parámetros de filtrado
    $id_candidato = $_REQUEST["id"];

    $proveedores_mas_ventas = $database -> query("SELECT
                                                    TBL_NUBIRA_TALENTO_NIVEL_INTERESES.ID_CANDIDATO,
                                                    TBL_NUBIRA_TALENTO_ROLES.NOMBRE,
                                                    TBL_NUBIRA_TALENTO_NIVEL_INTERESES.NIVEL_INTERES                                                    
                                                FROM 
                                                    TBL_NUBIRA_TALENTO_NIVEL_INTERESES                                                                                                
                                                INNER JOIN 
                                                    TBL_NUBIRA_TALENTO_ROLES ON TBL_NUBIRA_TALENTO_NIVEL_INTERESES.ID_ROL = TBL_NUBIRA_TALENTO_ROLES.ID                                                
                                                WHERE TBL_NUBIRA_TALENTO_NIVEL_INTERESES.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                                                    AND TBL_NUBIRA_TALENTO_NIVEL_INTERESES.ID_CANDIDATO = " . $database->quote($id_candidato) . "
                                                    AND TBL_NUBIRA_TALENTO_NIVEL_INTERESES.ARCHIVADO = 0                                                                                                    
    ")->fetchAll();

    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if (!$mensaje_error) {
        $response["response"] = "success";

        $data["ID_CANDIDATO"] = array_column($proveedores_mas_ventas, "0");
        $data["NOMBRES_ROLES"] = array_column($proveedores_mas_ventas, "1");
        $data["NIVELES_INTERES"] = array_column($proveedores_mas_ventas, "2");
        $response["data"] = $data;
    } 
    else {
        $response["response"] = "error";
        $response["title"] = "Error al procesar la estadística";
        $response["message"] = ["No se pudieron encontrar los niveles de intereses del candidato: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
    }
    
    print_r(json_encode($response));

}, $entidad . "get_niveles_interes");

$router->map('POST', "$entidad/upload_archivos/[i:id_candidato]/", function($id_candidato) {
    global $global_repopath, $database, $INSTANCIA;
    
    $response = [];
    $output_dir = $global_repopath."/kubotix/logos_documentos";
    
    if (!isset($_FILES["myFile"])) {
        $response["response"] = "error";
        $response["message"] = "No se encontró el archivo o imágen.";
        http_response_code(400);
        print_r(json_encode($response));
        die();
    }

    if(is_array($_FILES["myFile"]["name"])) {
        $response["response"] = "error";
        $response["message"] = "No se aceptan multiples archivos";
        http_response_code(400);
        echo json_encode($response);
        die();
    }
    
    set_time_limit(0);

    $file = preg_replace('/[^a-zA-Z0-9_\-\.]/', '', $_FILES["myFile"]["name"]);;

    if ($file == "") {
        $response["response"] = "error";
        $response["message"] = "El nombre del archivo no es válido";
        http_response_code(400);
        echo json_encode($response);
        die();
    }

    $fileName = uniqid() . "_" . $file;

    if (file_exists($output_dir . "/" . $fileName)) {
        $response["response"] = "error";
        $response["message"] = "El archivo ya existe";
        http_response_code(409);
        echo json_encode($response);
        die();
    }

    $archivo_creado = move_uploaded_file($_FILES["myFile"]["tmp_name"], $output_dir . "/" . $fileName);
    
    if ($archivo_creado) {
        
        $codigo_error = null;
        $mensaje_error = null;

        $transaccion_exitosa = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $INSTANCIA, $id_candidato, $fileName) {

            $database->insert(  'TBL_NUBIRA_TALENTO_CANDIDATO_DOCUMENTOS', [
                                'ID_INSTANCIA' => $INSTANCIA,
                                'ID_CANDIDATO' => $id_candidato,
                                'NOMBRE' => $fileName,
            ]);
            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
            return true;
        }, true);

        if($transaccion_exitosa) {
            $response["response"] = "success";
            $response["message"] = "El archivo se ha guardado correctamente";
            $response["file_name"] = $fileName;
            http_response_code(201);
        }
        else {
            $response["response"] = "error";
            $response["title"] = "Error al procesar la solicitud";
            $response["message"] = "No se pudo procesar la solicitud debido a un error interno: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b> <br>";
            http_response_code(500);
        }

        echo json_encode($response);
    } else {
        $response["response"] = "error";
        $response["message"] = "No se guardó el archivo";
        http_response_code(500);
        echo json_encode($response);
    }

}, "${entidad}_subir_logo_documentos");

// ==================== GET DETALLES DE BUSQUEDA DE CANDIDATO ===================== 
$router->map('GET', "$entidad/busqueda_candidato/", function () {
    global $database, $INSTANCIA;

    $buscarPos = $_REQUEST["buscarPos"];
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];
    $id_vacante = $_REQUEST["id_vacante"];
    $estatus = $_REQUEST["estatus"];

    $sql = "SELECT 
                TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.ID,
                TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.NOMBRE,
                TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.EMAIL,
                TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.FUENTE_DE_REFERENCIA,
                DATE_FORMAT(TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.FECHA_CREACION, '%d-%m-%Y') AS FECHA,
                COALESCE(TBL_NUBIRA_TALENTO_UNIVERSIDADES.NOMBRE, TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.ID_UNIVERSIDAD) AS UNIVERSIDAD,
                TBL_NUBIRA_TALENTO_CANDIDATO_STATUS.NOMBRE AS STATUS_CANDIDATO,
                TBL_NUBIRA_TALENTO_ROLES.NOMBRE AS ROL,
                TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.CELULAR
            FROM 
                TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP
            INNER JOIN TBL_NUBIRA_TALENTO_CANDIDATO_STATUS 
                ON TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.ID_STATUS_CANDIDATO = TBL_NUBIRA_TALENTO_CANDIDATO_STATUS.ID
            INNER JOIN TBL_NUBIRA_TALENTO_ROLES 
                ON TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.ID_ROL = TBL_NUBIRA_TALENTO_ROLES.ID
            LEFT JOIN TBL_NUBIRA_TALENTO_UNIVERSIDADES
                ON TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.ID_UNIVERSIDAD = TBL_NUBIRA_TALENTO_UNIVERSIDADES.ID";

    if ($buscarPos != 'null' && $buscarPos != '') {
    $sql .= " WHERE 
                (
                    TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.NOMBRE LIKE '%$buscarPos%' 
                    OR TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.EMAIL LIKE '%$buscarPos%' 
                    OR TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.CELULAR LIKE '%$buscarPos%'
                    OR TBL_NUBIRA_TALENTO_UNIVERSIDADES.NOMBRE LIKE '%$buscarPos%'
                    OR TBL_NUBIRA_TALENTO_UNIVERSIDADES.SIGLAS LIKE '%$buscarPos%'
                )
                AND TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.ID_STATUS_CANDIDATO = $estatus
                AND TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.ID_INSTANCIA = $INSTANCIA  
                AND TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.ID_VACANTE = $id_vacante";
    } else {
        $sql .= " WHERE 
                    TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.ID_STATUS_CANDIDATO = $estatus
                    AND TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.ID_INSTANCIA = $INSTANCIA 
                    AND TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.ID_VACANTE = $id_vacante";
    }


    if ($pagina != 'null' && $registros_pagina != '') {
        $offset = (($pagina - 1) * $registros_pagina);
        $sql .= " LIMIT $offset, $registros_pagina";
    }

    $data = $database->query($sql)->fetchAll();
 
    $total = count($data);

    $response = [];

    if ($data !== false) {
        $response = [
            "response" => "success",
            "data" => $data,
            "total" => $total
        ];
    } else {
        $error = $database->error();
        $response = [
            "response" => "error",
            "message" => "Error al obtener los registros de la base de datos: " . $error[2]
        ];
    }

    print_r(json_encode($response));

}, $entidad . "get_busqueda_candidato");


// ===============  GENERAR AMBIENTE ====================
$router->map('GET', "$entidad/obtener_ambiente/", function () {
    global $database, $INSTANCIA;

    $codigo_error = "";
    $mensaje_error = "";

    $nombre_candidato = $_REQUEST["nombre_candidato"];

    if (empty($nombre_candidato) || strlen($nombre_candidato) < 3) {
        $codigo_error = "INT-002";
        $mensaje_error = "El nombre del candidato proporcionado no es válido. Debe contener al menos 3 caracteres.";
    } else {

        // Función para eliminar acentos
        function removeAccents($string) {
            $unwanted_array = array(
                'á' => 'a', 'Á' => 'A',
                'é' => 'e', 'É' => 'E',
                'í' => 'i', 'Í' => 'I',
                'ó' => 'o', 'Ó' => 'O',
                'ú' => 'u', 'Ú' => 'U',
                'ñ' => 'n', 'Ñ' => 'N',
                '¿' => '', '¡' => ''
            );
            return strtr($string, $unwanted_array);
        }

        // Eliminar acentos del nombre
        $nombre_candidato = removeAccents($nombre_candidato);

        // Dividir el nombre en partes
        $nombre_parts = explode(" ", $nombre_candidato);
        $primer_nombre = mb_strtoupper(mb_substr($nombre_parts[0], 0, 5));  
        $segundo_nombre = isset($nombre_parts[1]) ? mb_strtoupper(mb_substr($nombre_parts[1], 0, 2)) : ''; 
        $primer_apellido = isset($nombre_parts[2]) ? mb_strtoupper(mb_substr($nombre_parts[2], 0, 2)) : '';  
        $segundo_apellido = isset($nombre_parts[3]) ? mb_strtoupper(mb_substr($nombre_parts[3], 0, 3)) : '';  

       
        if ($primer_nombre === 'PENEL') { // Se condicionan los 5 caracteres de "PENELOPE" para evitar nombres ofensivos
            $primer_nombre = mb_strtoupper(mb_substr($nombre_parts[0], 0, 8));
            $primer_apellido = mb_strtoupper(mb_substr($nombre_parts[2], 0, 3));  
            $segundo_apellido = isset($nombre_parts[3]) ? mb_strtoupper(mb_substr($nombre_parts[3], 0, 3)) : ''; 
        }

        // Generar el nombre de ambiente
        $nombre_ambiente_generado = $primer_nombre . ($segundo_nombre ?: $primer_apellido);
        $nombre_ambiente_generado = mb_substr($nombre_ambiente_generado, 0, 8, 'UTF-8');  

        
        // Convertir el nombre a minúsculas
        $nombre_ambiente_generado = strtolower($nombre_ambiente_generado);

        $query = "SELECT AMBIENTE FROM TBL_NUBIRA_TALENTO_COLABORADORES WHERE AMBIENTE LIKE '$nombre_ambiente_generado%'";
        $resultados = $database->query($query)->fetchAll(PDO::FETCH_ASSOC);

        // Si hay duplicados, agregar un número al final
        if (count($resultados) > 0) {
            $contador = count($resultados) + 1; 
            // Evitar nombre ofensivos: Si el ambiente termina en "PE", agregar el contador con un guion 
            if (mb_substr($nombre_ambiente_generado, -2) === 'PE' && $contador === 2) {
                $nombre_ambiente_generado .= "-" . $contador;  
            } else {
                $nombre_ambiente_generado .= $contador;  
            }
        }

        if (empty($nombre_ambiente_generado)) {
            $codigo_error = "INT-003";
            $mensaje_error = "No se pudo generar un nombre de ambiente válido a partir del nombre proporcionado.";
        }
    }

    if (!$mensaje_error) {
        $response["response"] = "success";
        $response["data"] = ["ambiente" => $nombre_ambiente_generado];
    } else {
        $response = [
            "response" => "error",
            "title" => "¡Nombre invalido para la creación de ambientes!",
            "message" => "Hubo un problema interno al intentar obtener el ambiente.<br> <strong> Código de error: </strong>" .
                        $codigo_error . " <br> <strong> Mensaje: </strong>" . $mensaje_error .
                        "<br> <strong>Contacte a su administrador y asegurese de haber proporcionado un nombre válido.</strong>"
        ];
    }

    print_r(json_encode($response));

}, $entidad . "get_obtener_ambiente");


// ===============  INSERTAR O ACTUALIZAR NUEVO COLABORADOR A ONBOARDING ====================
$router->map('POST', "$entidad/colaborador_nuevo/", function() {
    global $database, $INSTANCIA;
    $codigo_error = null;
    $mensaje_error = null;

    $id_colaborador = null;
    $json = file_get_contents("php://input");
    $payload = json_decode($json, true);

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$id_colaborador, $INSTANCIA, $payload) {

      
        $colaborador_existente = $database->get("TBL_NUBIRA_TALENTO_COLABORADORES", "*", [
            "ID_CANDIDATO" => $payload["ID_CANDIDATO"]
        ]);

        if ($colaborador_existente) {
           $database->update('TBL_NUBIRA_TALENTO_COLABORADORES', [
                'FECHA_INGRESO' => $payload["FECHA_INGRESO"],
                'FECHA_SALIDA' => $payload["FECHA_SALIDA"],
            ], [
                'ID_CANDIDATO' => $payload["ID_CANDIDATO"]
            ]);
            $id_colaborador = $colaborador_existente['ID'];
            $payload["AMBIENTE"] = $colaborador_existente['AMBIENTE'];
        } else {
            function removeAccents($string) { return strtr($string, ['á'=>'a', 'Á'=>'A', 'é'=>'e', 'É'=>'E', 'í'=>'i', 'Í'=>'I', 'ó'=>'o', 'Ó'=>'O', 'ú'=>'u', 'Ú'=>'U', 'ñ'=>'n', 'Ñ'=>'N']); }
            $nombre_candidato = $database->get("TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP", "NOMBRE", ["ID" => $payload["ID_CANDIDATO"]]);
            $nombre_candidato_limpio = removeAccents($nombre_candidato);
            $nombre_parts = explode(" ", $nombre_candidato_limpio);
            $primer_nombre = mb_strtoupper(mb_substr($nombre_parts[0], 0, 5));
            $segundo_nombre = isset($nombre_parts[1]) ? mb_strtoupper(mb_substr($nombre_parts[1], 0, 2)) : '';
            $nombre_ambiente_base = strtolower($primer_nombre . $segundo_nombre);

            $ambientes_similares = $database->select("TBL_NUBIRA_TALENTO_COLABORADORES", "AMBIENTE", ["AMBIENTE[~]" => $nombre_ambiente_base]);
            $contador = count($ambientes_similares);
            if ($contador > 0) {
                 $nombre_ambiente_generado = $nombre_ambiente_base . ($contador + 1);
            } else {
                 $nombre_ambiente_generado = $nombre_ambiente_base;
            }
            
            $payload["AMBIENTE"] = $nombre_ambiente_generado;

            $database->insert('TBL_NUBIRA_TALENTO_COLABORADORES', [
                'ID_INSTANCIA' => $INSTANCIA,
                'ID_CANDIDATO' => $payload["ID_CANDIDATO"],
                'FECHA_INGRESO' => $payload["FECHA_INGRESO"],
                'FECHA_SALIDA' => $payload["FECHA_SALIDA"],
                'AMBIENTE' => $payload["AMBIENTE"],
            ]);
            $id_colaborador = $database->id();
        }
        // <-- FINALIZA LA CORRECCIÓN

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        return true;
    }, true);

    $response = [];
	if($respuesta)
	{
		$response["response"] = "success";
		$response["message"] = "Datos guardados";
        $response["data"]["ID"] = $id_colaborador;
        $response["data"]["ID_CANDIDATO"] = $payload["ID_CANDIDATO"];
        $response["data"]["FECHA_INGRESO"] = $payload["FECHA_INGRESO"];
        $response["data"]["FECHA_SALIDA"] = $payload["FECHA_SALIDA"];
        $response["data"]["AMBIENTE"] = $payload["AMBIENTE"];
	}
	else
    {
		$response["response"] = "error";
		$response["title"] = "Error al procesar la solicitud";
		$response["message"] = "No se pudo procesar la solicitud debido a un error interno: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b> <br>";
	}
	print_r(json_encode($response));

}, "${entidad}_colaborador_nuevo");

// ******************************************************************************************
// **************************** VISTA ON-BOARDING *****************************
// ******************************************************************************************

// =============== VER TODOS LOS DETALLES DE COLABORADORES ACEPTADOS   ====================
$router->map('GET', "$entidad/detalles_aceptados/", function () {
    global $database, $INSTANCIA;
    
    // Lectura de parámetros
    $pagina = $_REQUEST["pagina"] ?? 1;
    $registros_pagina = $_REQUEST["registros_pagina"] ?? 10;
    $buscarPos = $_REQUEST["buscarPos"] ?? null; // <-- AÑADIDO: Leer el término de búsqueda
    $filtro = 9; // Status Onboarding

    // Construir WHERE
    $where_sql = " WHERE s.ID = $filtro AND i.ID_INSTANCIA = $INSTANCIA AND i.ARCHIVADO = 0 AND c.ARCHIVADO = 0";

    if ($buscarPos != null && $buscarPos != '') {
        $where_sql .= " AND (
            i.NOMBRE LIKE '%$buscarPos%'
            OR i.EMAIL LIKE '%$buscarPos%'
            OR i.CELULAR LIKE '%$buscarPos%'
            OR u.NOMBRE LIKE '%$buscarPos%' 
            OR i.ID_UNIVERSIDAD LIKE '%$buscarPos%'
        )";
    }

    // Construir LIMIT
    $limit_sql = "";
    if ($pagina != null && $registros_pagina != null) {
        $offset = (($pagina - 1) * $registros_pagina);
        $limit_sql = " LIMIT $offset, $registros_pagina";
    }

    $respuesta = $database->action(function($database) use (&$data, &$total_sin_limit, &$codigo_error, &$mensaje_error, $where_sql, $limit_sql, $INSTANCIA)
    {
        try {
            
            $query_from = "
                FROM TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP i
                INNER JOIN TBL_NUBIRA_TALENTO_CANDIDATO_STATUS s ON i.ID_STATUS_CANDIDATO = s.ID
                INNER JOIN TBL_NUBIRA_TALENTO_ROLES r ON i.ID_ROL = r.ID
                INNER JOIN TBL_NUBIRA_TALENTO_COLABORADORES c ON i.ID = c.ID_CANDIDATO
                LEFT JOIN TBL_NUBIRA_TALENTO_UNIVERSIDADES u ON i.ID_UNIVERSIDAD = u.ID
                LEFT JOIN TBL_NUBIRA_TALENTO_EQUIPOS e ON c.id_equipo = e.ID
                $where_sql
            ";

        
            $data = $database->query("
                SELECT 
                    i.ID, i.NOMBRE, i.EMAIL, i.CELULAR,
                    COALESCE(u.NOMBRE, i.ID_UNIVERSIDAD) AS UNIVERSIDAD,
                    c.FECHA_INGRESO, c.FECHA_SALIDA,
                    r.NOMBRE AS ROL,
                    e.NOMBRE_EQUIPO AS EQUIPO,
                    e.ID AS ID_EQUIPO,
                    c.AMBIENTE, c.PROCESO,
                    s.NOMBRE AS STATUS_CANDIDATO
                $query_from
                $limit_sql
            ")->fetchAll(PDO::FETCH_ASSOC);

            // Consulta para obtener el total de registros (para la paginación)
            $total_sin_limit = $database->query("SELECT COUNT(i.ID) $query_from")->fetchColumn();

            return true;
        } catch (PDOException $e) {
            $codigo_error = $e->getCode();
            $mensaje_error = $e->getMessage();
            return false;
        }
    }, true);

    if($respuesta)
    {
        // Devuelve el total real para que la paginación funcione
        $response = ["response" => "success", "data" => $data, "total" => (int)$total_sin_limit];
    }
    else
    {
        $response = ["response" => "error",
            "title" => "¡No se encontraron detalles!",
            "message" => "Hubo un problema interno...<br> <strong> Código de error: </strong>" .
                         $codigo_error . " <br> <strong> Mensaje: </strong>" . $mensaje_error
        ];
    }
    print_r(json_encode($response));

}, $entidad . "get_detalles_aceptados");

// =============== PROCESO ONBOARDING BY ID   ====================
$router->map('GET', "$entidad/colabProceso_by_id/", function () {
    global $database, $INSTANCIA;

    // Lectura de página actual
    $id = $_REQUEST["id"];
    $filtro = 9;

    $respuesta = $database->action(function($database) use (&$data, &$codigo_error, &$mensaje_error, &$id, &$filtro, $INSTANCIA)
    {        
            $data = $database->query("SELECT 
                                                TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.ID,
                                                TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.NOMBRE,
                                                TBL_NUBIRA_TALENTO_COLABORADORES.PROCESO

                                            FROM 
                                                TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP
                                            INNER JOIN TBL_NUBIRA_TALENTO_CANDIDATO_STATUS 
                                            ON TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.ID_STATUS_CANDIDATO = TBL_NUBIRA_TALENTO_CANDIDATO_STATUS.ID
                                   
                                            INNER JOIN TBL_NUBIRA_TALENTO_COLABORADORES
                                            ON TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.ID = TBL_NUBIRA_TALENTO_COLABORADORES.ID_CANDIDATO

                              
                                                                                        
                                            WHERE                                                                                                
                                            TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.ID_INSTANCIA = $INSTANCIA                                           
                                            AND TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.ARCHIVADO = 0
                                            AND TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.ID = $id
                                            AND TBL_NUBIRA_TALENTO_CANDIDATO_STATUS.ID = $filtro;"
        )->fetchAll(PDO::FETCH_ASSOC);

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }        

        return true;
    }, true);
    

    if($respuesta)
    {
        $response = ["response" => "success", "data" => $data, "total" => count($data)];
    }
    else
    {
        $response = ["response" => "error",
                    "title" => "¡No se encontraron detalles!",
                    "message" => "Hubo un problema interno al intentar obtener los detalles de la orden.<br> <strong> Código de error: </strong>" .
                                $codigo_error . " <br> <strong> Mensaje: </strong>" . $mensaje_error .
                                "<br> <strong>Contacte a su administrador o soporte y envíe una captura del error.</strong>"
                    ];
    }

    print_r(json_encode($response));

}, $entidad . "colabProceso_by_id");

// ==================== GET DETALLES DE BUSQUEDA DE ACEPTADOS ===================== 
$router->map('GET', "$entidad/busqueda_aceptados/", function () {
    global $database, $INSTANCIA;

    $buscarPos = $_REQUEST["buscarPos"] ?? null;
    $pagina = $_REQUEST["pagina"] ?? 1;
    $registros_pagina = $_REQUEST["registros_pagina"] ?? 10;
    $estatus = 9; // Status Onboarding

    // Definir JOINS (con alias)
    $joins = "
        FROM TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP i
        INNER JOIN TBL_NUBIRA_TALENTO_CANDIDATO_STATUS s ON i.ID_STATUS_CANDIDATO = s.ID
        INNER JOIN TBL_NUBIRA_TALENTO_ROLES r ON i.ID_ROL = r.ID
        INNER JOIN TBL_NUBIRA_TALENTO_COLABORADORES c ON i.ID = c.ID_CANDIDATO
        LEFT JOIN TBL_NUBIRA_TALENTO_UNIVERSIDADES u ON i.ID_UNIVERSIDAD = u.ID
    "; // Nota: El JOIN a TBL_NUBIRA_TALENTO_EQUIPOS no estaba en tu original, así que no lo añado aquí.

    // Definir WHERE
    $where_sql = " WHERE s.ID = $estatus AND i.ID_INSTANCIA = $INSTANCIA AND i.ARCHIVADO = 0 AND c.ARCHIVADO = 0";

    if ($buscarPos != 'null' && $buscarPos != '') {
        $where_sql .= " AND (
            i.NOMBRE LIKE '%$buscarPos%'
            OR i.EMAIL LIKE '%$buscarPos%'
            OR i.CELULAR LIKE '%$buscarPos%'
            OR u.NOMBRE LIKE '%$buscarPos%' 
            OR i.ID_UNIVERSIDAD LIKE '%$buscarPos%'
        )";
    }

    // Definir LIMIT
    $limit_sql = "";
    if ($pagina != 'null' && $registros_pagina != '') {
        $offset = (($pagina - 1) * $registros_pagina);
        $limit_sql = " LIMIT $offset, $registros_pagina";
    }

    // Definir SELECT
    $select_sql = "
        SELECT 
            i.ID, i.NOMBRE, i.EMAIL, i.CELULAR,
            COALESCE(u.NOMBRE, i.ID_UNIVERSIDAD) AS UNIVERSIDAD,
            c.FECHA_INGRESO, c.FECHA_SALIDA,
            r.NOMBRE AS ROL, c.AMBIENTE,
            s.NOMBRE AS STATUS_CANDIDATO
    ";

    // Ejecutar Consultas
    try {
        $data = $database->query("$select_sql $joins $where_sql $limit_sql")->fetchAll(PDO::FETCH_ASSOC);
        $total = $database->query("SELECT COUNT(i.ID) $joins $where_sql")->fetchColumn();
        
        $response = [
            "response" => "success",
            "data" => $data,
            "total" => (int)$total // Total real para paginación
        ];

    } catch (PDOException $e) {
        $error = $database->error();
        $response = [
            "response" => "error",
            "message" => "Error al obtener los registros de la base de datos: " . ($error[2] ?? $e->getMessage())
        ];
    }

    print_r(json_encode($response));

}, $entidad . "get_busqueda_aceptados");

// =============== ACTIVAR LÓGICAMENTE AL COLABORADOR ==================
$router->map('DELETE', "$entidad/activo_colaborador/", function(){
    global $database, $INSTANCIA;

    $codigo_error = "";
    $mensaje_error = "";

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $INSTANCIA) 
    {
        
        $resultado = $database -> update( "TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP",
                                                [
                                                    "ID_STATUS_CANDIDATO" => "1"
                                                ],
                                                [
                                                    'ID' => $_REQUEST['ID']
                                                ]
        );

        if ($database->error()[2])
        {
            $error_info = $database->error();
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }        

        return true;
    }, true, $codigo_error, $mensaje_error, $INSTANCIA);


    if($respuesta)
    {
        $response = ["response"=>"success", "title" => "¡Candidato activado correctamente!", 
                    "message"=>"La lista de candidatos fue actualizada con éxito.", "OE" => $_REQUEST['ID']];
        print_r(json_encode($response));
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡No logramos activar al candidato!", 
                    "message"=>"Hubo un problema interno al intentar rechazar al candidato.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar nuevamente.</strong>"];
        print_r(json_encode($response));
    }

}, $entidad."_activo_colaborador");

// ===============  ASIGNAR EQUIPO AL COLABORADOR (ID_EQUIPO) ====================
$router->map('PUT', "$entidad/equipo_clever/", function(){
    global $database, $INSTANCIA;

    $codigo_error = "";
    $mensaje_error = "";

    $json = file_get_contents("php://input");
    $payload = json_decode($json, true);

    // Validar parámetros
    if (!isset($payload['ID_CANDIDATO']) || !isset($payload['ID_EQUIPO'])) {
        echo json_encode([
            "response" => "error",
            "title" => "¡Faltan parámetros!",
            "message" => "Los campos 'ID_CANDIDATO' y 'ID_EQUIPO' son requeridos."
        ]);
        return;
    }

    $respuesta = $database->action(function($database) use (&$payload, &$codigo_error, &$mensaje_error) {        
        $database->update(
            "TBL_NUBIRA_TALENTO_COLABORADORES",
            [
                "ID_EQUIPO" => $payload["ID_EQUIPO"],
                "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
            ],
            [
                "ID_CANDIDATO" => $payload['ID_CANDIDATO'],
                "ARCHIVADO" => 0
            ]
        );

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        return true;
    }, true);

    if($respuesta) {
        $response = [
            "response" => "success", 
            "title" => "¡Equipo asignado!", 
            "message" => "¡Se ha actualizado correctamente el equipo del colaborador!",
            "data" => [
                "ID_CANDIDATO" => $payload["ID_CANDIDATO"],
                "ID_EQUIPO" => $payload["ID_EQUIPO"]
            ]
        ];
    } else {
        $response = [
            "response" => "error", 
            "title" => "¡No logramos actualizar los datos!", 
            "message" => "Hubo un problema interno al intentar actualizar el equipo del colaborador.<br>
                          Código de error: <strong>".$codigo_error."</strong> <br>
                          Mensaje: ".$mensaje_error.
                          " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar actualizar nuevamente.</strong>"
        ];
    }

    echo json_encode($response);

}, $entidad."equipo_clever");

// ===============  ASIGNAR PROCESOS PENDIENTES AL COLABORADOR ====================
$router->map('PUT', "$entidad/proceso_onboarding/", function() {
    global $database, $INSTANCIA;

    $json = file_get_contents("php://input");
    $payload = json_decode($json, true);

    $ID_CANDIDATO = $payload['ID_CANDIDATO'] ?? null;
    $PROCESO = $payload['PROCESO'] ?? null;
    $ID_EQUIPO = $payload['ID_EQUIPO'] ?? null;

    if (!$ID_CANDIDATO || !isset($PROCESO)) {
        echo json_encode([
            "response" => "error",
            "title" => "¡Faltan parámetros!",
            "message" => "Los campos 'ID_CANDIDATO' y 'PROCESO' son requeridos."
        ]);
        return;
    }

    // Validar que PROCESO sea un array (si viene como string, intentar decodificar)
    if (is_string($PROCESO)) {
        $PROCESO_ARRAY = json_decode($PROCESO, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            echo json_encode([
                "response" => "error",
                "title" => "¡Datos inválidos!",
                "message" => "'PROCESO' no es un JSON válido."
            ]);
            return;
        }
    } elseif (is_array($PROCESO)) {
        $PROCESO_ARRAY = $PROCESO;
    } else {
        echo json_encode([
            "response" => "error",
            "title" => "¡Datos inválidos!",
            "message" => "'PROCESO' debe ser un arreglo o JSON válido."
        ]);
        return;
    }

    $updatedProcess = json_encode($PROCESO_ARRAY);

    // Actualización en transacción
    $respuesta = $database->action(function($database) use ($ID_CANDIDATO, $updatedProcess, $ID_EQUIPO) {

        // Actualizar tabla colaboradores: proceso y equipo
        $updateData = ["PROCESO" => $updatedProcess, "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")];
        if ($ID_EQUIPO) $updateData["ID_EQUIPO"] = $ID_EQUIPO;

        $database->update("TBL_NUBIRA_TALENTO_COLABORADORES", $updateData, [
            "ID_CANDIDATO" => $ID_CANDIDATO,
            "ARCHIVADO" => 0
        ]);

        $error_info = $database->error();
        if ($error_info[2]) {
            return false;
        }

        return true;
    }, true);

    if ($respuesta) {
        echo json_encode([
            "response" => "success",
            "title" => "¡Proceso Onboarding actualizado!",
            "message" => "Se actualizaron correctamente los procesos y equipo del colaborador.",
            "data" => [
                "ID_CANDIDATO" => $ID_CANDIDATO,
                "PROCESO" => $updatedProcess,
                "ID_EQUIPO" => $ID_EQUIPO
            ]
        ]);
    } else {
        $error_info = $database->error();
        echo json_encode([
            "response" => "error",
            "title" => "¡No se pudo actualizar!",
            "message" => "Ocurrió un error interno al actualizar proceso o equipo.<br>Código: {$error_info[1]}<br>Mensaje: {$error_info[2]}"
        ]);
    }
}, $entidad . "proceso_onboarding");

// ******************************************************************************************
// **************************** VISTA COLABORADORES *****************************
// ******************************************************************************************

// =============== VER TODOS LOS DETALLES DE COLABORADORES ACTIVOS  ====================
$router->map('GET', "$entidad/detalles_activos/", function () {
    global $database, $INSTANCIA;

    $equipo = $_REQUEST["equipo"] ?? null;
    $busqueda = $_REQUEST["busqueda"] ?? null;
    $pagina = $_REQUEST["pagina"] ?? 1;
    $registros_pagina = $_REQUEST["registros_pagina"] ?? 10;
    $filtro = 1; 

    $where = [];
    $where[] = "i.ID_INSTANCIA = $INSTANCIA";
    $where[] = "c.ARCHIVADO = 0";
    $where[] = "s.ID = $filtro";

    if (!empty($busqueda)) {
        $busqueda_like = $database->quote('%' . $busqueda . '%');
        $where[] = "(
            LOWER(i.NOMBRE) LIKE LOWER($busqueda_like)
            OR LOWER(i.EMAIL) LIKE LOWER($busqueda_like)
            OR LOWER(i.CELULAR) LIKE LOWER($busqueda_like)
            OR LOWER(u.NOMBRE) LIKE LOWER($busqueda_like)
            OR LOWER(i.ID_UNIVERSIDAD) LIKE LOWER($busqueda_like)
        )";
    }

    if (!empty($equipo)) {
        $equipo = $database->quote('%' . $equipo . '%');
        $where[] = "e.NOMBRE_EQUIPO LIKE $equipo";
    }

    $where_sql = implode(" AND ", $where);
    $offset = ($pagina - 1) * $registros_pagina;
    $limit = "LIMIT $offset, $registros_pagina";

    $respuesta = $database->action(function($database) use (&$data, &$total, &$codigo_error, &$mensaje_error, $where_sql, $limit) {
        try {
            $query_from = "
                FROM TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP i
                INNER JOIN TBL_NUBIRA_TALENTO_CANDIDATO_STATUS s ON i.ID_STATUS_CANDIDATO = s.ID
                INNER JOIN TBL_NUBIRA_TALENTO_ROLES r ON i.ID_ROL = r.ID
                INNER JOIN TBL_NUBIRA_TALENTO_COLABORADORES c ON i.ID = c.ID_CANDIDATO
                LEFT JOIN TBL_NUBIRA_TALENTO_EQUIPOS e ON c.ID_EQUIPO = e.ID AND e.ARCHIVADO = 0
                LEFT JOIN TBL_NUBIRA_TALENTO_UNIVERSIDADES u ON i.ID_UNIVERSIDAD = u.ID
                WHERE $where_sql
            ";

            $total = $database->query("
                SELECT COUNT(i.ID) 
                $query_from
            ")->fetchColumn();

            $data = $database->query("
                SELECT 
                    i.ID, i.NOMBRE, i.EMAIL, i.CELULAR,
                    COALESCE(u.NOMBRE, i.ID_UNIVERSIDAD) AS UNIVERSIDAD,
                    c.FECHA_INGRESO, c.FECHA_SALIDA,
                    r.NOMBRE AS ROL,
                    e.NOMBRE_EQUIPO AS EQUIPO,
                    e.ID AS ID_EQUIPO,
                    c.AMBIENTE, c.PROCESO,
                    s.NOMBRE AS STATUS_CANDIDATO
                $query_from
                $limit
            ")->fetchAll(PDO::FETCH_ASSOC);

            return true;

        } catch (PDOException $e) {
            $codigo_error = $e->getCode();
            $mensaje_error = $e->getMessage();
            return false;
        }
    }, true);

    if ($respuesta) {
        $response = [
            "response" => "success",
            "data" => $data,
            "total" => (int)$total 
        ];
    } else {
        $response = [
            "response" => "error",
            "title" => "¡No se encontraron detalles!",
            "message" => "Hubo un problema interno al intentar obtener los detalles del colaborador.<br>
                          <strong>Código de error:</strong> $codigo_error <br>
                          <strong>Mensaje:</strong> $mensaje_error"
        ];
    }
    print_r(json_encode($response));
}, $entidad . "get_detalles_activos");
// ==================== GET DETALLES DE BUSQUEDA DE ACTIVOS ===================== 
$router->map('GET', "$entidad/busqueda_activos/", function () {
    global $database, $INSTANCIA;

    $buscarPos = $_REQUEST["buscarPos"] ?? null;
    $equipo = $_REQUEST["equipo"] ?? null;
    $pagina = $_REQUEST["pagina"] ?? 1;
    $registros_pagina = $_REQUEST["registros_pagina"] ?? 10;
    $estatus = 1;

    $where = [];
    $where[] = "i.ID_STATUS_CANDIDATO = $estatus";
    $where[] = "i.ID_INSTANCIA = $INSTANCIA";
    $where[] = "c.ARCHIVADO = 0";

    if (!empty($buscarPos) && $buscarPos !== 'null') {
        $buscarPos_like = $database->quote('%' . $buscarPos . '%');
        // AÑADIDO: Búsqueda por universidad (u.NOMBRE y i.ID_UNIVERSIDAD)
        $where[] = "(
            i.NOMBRE LIKE $buscarPos_like 
            OR i.EMAIL LIKE $buscarPos_like 
            OR i.CELULAR LIKE $buscarPos_like
            OR u.NOMBRE LIKE $buscarPos_like
            OR i.ID_UNIVERSIDAD LIKE $buscarPos_like
        )";
    }

    if (!empty($equipo) && $equipo !== 'null') {
        $equipo = $database->quote('%' . $equipo . '%');
        $where[] = "e.NOMBRE_EQUIPO LIKE $equipo";
    }

    $where_sql = implode(" AND ", $where);
    $offset = ($pagina - 1) * $registros_pagina;
    $limit = "LIMIT $offset, $registros_pagina";

    // Definir JOINS
    $joins = "
        FROM TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP i
        INNER JOIN TBL_NUBIRA_TALENTO_CANDIDATO_STATUS s ON i.ID_STATUS_CANDIDATO = s.ID
        INNER JOIN TBL_NUBIRA_TALENTO_ROLES r ON i.ID_ROL = r.ID
        INNER JOIN TBL_NUBIRA_TALENTO_COLABORADORES c ON i.ID = c.ID_CANDIDATO
        LEFT JOIN TBL_NUBIRA_TALENTO_EQUIPOS e ON c.ID_EQUIPO = e.ID
        LEFT JOIN TBL_NUBIRA_TALENTO_UNIVERSIDADES u ON i.ID_UNIVERSIDAD = u.ID
        WHERE $where_sql
    ";

    // Definir SELECT
    $sql = "
        SELECT 
            i.ID, i.NOMBRE, i.EMAIL, i.CELULAR,
            COALESCE(u.NOMBRE, i.ID_UNIVERSIDAD) AS UNIVERSIDAD,
            c.FECHA_INGRESO, c.FECHA_SALIDA,
            r.NOMBRE AS ROL, c.AMBIENTE,
            e.NOMBRE_EQUIPO AS EQUIPO,
            e.ID AS ID_EQUIPO,
            s.NOMBRE AS STATUS_CANDIDATO
        $joins
        $limit
    ";

    try {
        $data = $database->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        // Calcula el total real para la paginación
        $total = $database->query("SELECT COUNT(i.ID) $joins")->fetchColumn();

        $response = ["response" => "success", "data" => $data, "total" => (int)$total];

    } catch (PDOException $e) {
        $error = $database->error();
        $response = ["response" => "error", "message" => "Error al obtener los registros: " . ($error[2] ?? $e->getMessage())];
    }

    print_r(json_encode($response));
}, $entidad . "get_busqueda_activos");

// ==================== LISTAR EQUIPOS =====================
$router->map('GET', "$entidad/listar_equipos/", function () {
    global $database, $INSTANCIA;

    $respuesta = $database->action(function($database) use (&$data, &$codigo_error, &$mensaje_error) {
        $data = $database->query("
            SELECT ID, NOMBRE_EQUIPO
            FROM TBL_NUBIRA_TALENTO_EQUIPOS
            WHERE ARCHIVADO = 0
            ORDER BY NOMBRE_EQUIPO ASC
        ")->fetchAll(PDO::FETCH_ASSOC);

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }
        return true;
    }, true);

    if ($respuesta) {
        $response = ["response" => "success", "data" => $data];
    } else {
        $response = [
            "response" => "error",
            "title" => "¡No se pudieron cargar los equipos!",
            "message" => "Hubo un problema interno al intentar obtener los equipos.<br>
                          <strong>Código de error:</strong> $codigo_error <br>
                          <strong>Mensaje:</strong> $mensaje_error"
        ];
    }

    print_r(json_encode($response));
}, $entidad . "get_listar_equipos");

// ==================== OBTENER EQUIPO POR ID =====================
$router->map('GET', "$entidad/obtener_equipo/", function () {
    global $database, $INSTANCIA;

    $ID_EQUIPO = $_GET["ID_EQUIPO"] ?? null;

    if (!$ID_EQUIPO) {
        echo json_encode([
            "response" => "error",
            "message" => "Falta el parámetro ID_EQUIPO."
        ]);
        return;
    }

    $respuesta = $database->action(function($database) use ($ID_EQUIPO, &$data, &$codigo_error, &$mensaje_error, $INSTANCIA) {
        $data = $database->query("
            SELECT ID, NOMBRE_EQUIPO
            FROM TBL_NUBIRA_TALENTO_EQUIPOS
            WHERE ID = :id AND ID_INSTANCIA = :instancia AND ARCHIVADO = 0
        ", [
            ":id" => $ID_EQUIPO,
            ":instancia" => $INSTANCIA
        ])->fetch(PDO::FETCH_ASSOC);

        if (!$data) {
            $codigo_error = 404;
            $mensaje_error = "Equipo no encontrado.";
            return false;
        }

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }
        return true;
    }, true);

    if ($respuesta) {
        echo json_encode([
            "response" => "success",
            "data" => $data
        ]);
    } else {
        echo json_encode([
            "response" => "error",
            "message" => $mensaje_error,
            "codigo_error" => $codigo_error
        ]);
    }
}, $entidad . "get_obtener_equipo");

// ==================== AGREGAR NUEVO EQUIPO =====================
$router->map('POST', "$entidad/agregar_equipo/", function () {
    global $database, $INSTANCIA;

    $json = file_get_contents("php://input");
    $payload = json_decode($json, true);
    $NOMBRE_EQUIPO = trim($payload["NOMBRE_EQUIPO"] ?? "");

    if (empty($NOMBRE_EQUIPO)) {
        echo json_encode([
            "response" => "error",
            "message" => "El nombre del equipo es obligatorio."
        ]);
        return;
    }

    $respuesta = $database->action(function($database) use ($NOMBRE_EQUIPO, $INSTANCIA, &$codigo_error, &$mensaje_error, &$nuevo_id) {
        // 1️⃣ Buscar equipo existente en la misma instancia
        $existente = $database->query("
            SELECT ID, ARCHIVADO
            FROM TBL_NUBIRA_TALENTO_EQUIPOS
            WHERE NOMBRE_EQUIPO = :nombre AND ID_INSTANCIA = :instancia
        ", [
            ":nombre" => $NOMBRE_EQUIPO,
            ":instancia" => $INSTANCIA
        ])->fetch(PDO::FETCH_ASSOC);

        if ($existente) {
            if ($existente['ARCHIVADO'] == 1) {
                // 2️⃣ Reactivar equipo archivado
                $database->update("TBL_NUBIRA_TALENTO_EQUIPOS", [
                    "ARCHIVADO" => 0,
                    "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
                ], ["ID" => $existente['ID']]);

                $nuevo_id = $existente['ID'];
                return true;
            } else {
                // 3️⃣ Equipo activo ya existe → error
                $codigo_error = 1;
                $mensaje_error = "El nombre del equipo ya existe.";
                return false;
            }
        }

        // Insertar nuevo equipo si no existe
        $database->insert("TBL_NUBIRA_TALENTO_EQUIPOS", [
            "ID_INSTANCIA" => $INSTANCIA,
            "NOMBRE_EQUIPO" => $NOMBRE_EQUIPO,
        ]);

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        $nuevo_id = $database->id();
        return true;
    }, true);

    if ($respuesta) {
        echo json_encode([
            "response" => "success",
            "message" => "¡Equipo agregado correctamente!",
            "data" => [
                "ID" => $nuevo_id,
                "NOMBRE_EQUIPO" => $NOMBRE_EQUIPO
            ]
        ]);
    } else {
        echo json_encode([
            "response" => "error",
            "message" => "No se pudo agregar el equipo.<br>Código: $codigo_error <br>Mensaje: $mensaje_error"
        ]);
    }
}, $entidad . "post_agregar_equipo");

// ==================== EDITAR EQUIPO EXISTENTE =====================
$router->map('PUT', "$entidad/editar_equipo/", function () {
    global $database, $INSTANCIA;

    $json = file_get_contents("php://input");
    $payload = json_decode($json, true);

    $ID_EQUIPO = $payload["ID_EQUIPO"] ?? null;
    $NOMBRE_EQUIPO = trim($payload["NOMBRE_EQUIPO"] ?? "");

    if (!$ID_EQUIPO || empty($NOMBRE_EQUIPO)) {
        echo json_encode([
            "response" => "error",
            "message" => "Faltan parámetros: ID_EQUIPO o NOMBRE_EQUIPO."
        ]);
        return;
    }

    $respuesta = $database->action(function($database) use ($ID_EQUIPO, $NOMBRE_EQUIPO, $INSTANCIA, &$codigo_error, &$mensaje_error) {
        $database->update("TBL_NUBIRA_TALENTO_EQUIPOS", [
            "NOMBRE_EQUIPO" => $NOMBRE_EQUIPO,
            "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
        ], [
            "ID" => $ID_EQUIPO,
            "ID_INSTANCIA" => $INSTANCIA
        ]);

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }
        return true;
    }, true);

    if ($respuesta) {
        echo json_encode([
            "response" => "success",
            "message" => "¡Equipo actualizado correctamente!",
            "data" => [
                "ID_EQUIPO" => $ID_EQUIPO,
                "NOMBRE_EQUIPO" => $NOMBRE_EQUIPO
            ]
        ]);
    } else {
        echo json_encode([
            "response" => "error",
            "message" => "Error al actualizar equipo.<br>Código: $codigo_error <br>Mensaje: $mensaje_error"
        ]);
    }
}, $entidad . "put_editar_equipo");

// ==================== ELIMINAR (LÓGICO) EQUIPO =====================
$router->map('DELETE', "$entidad/eliminar_equipo/", function () {
    global $database, $INSTANCIA;

    $ID_EQUIPO = $_REQUEST["ID_EQUIPO"] ?? null;

    if (!$ID_EQUIPO) {
        echo json_encode([
            "response" => "error",
            "message" => "Falta el parámetro ID_EQUIPO."
        ]);
        return;
    }

    $respuesta = $database->action(function($database) use ($ID_EQUIPO, $INSTANCIA, &$codigo_error, &$mensaje_error) {
        $database->update("TBL_NUBIRA_TALENTO_EQUIPOS", [
            "ARCHIVADO" => 1,
            "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
        ], [
            "ID" => $ID_EQUIPO,
            "ID_INSTANCIA" => $INSTANCIA
        ]);

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }
        return true;
    }, true);

    if ($respuesta) {
        echo json_encode([
            "response" => "success",
            "message" => "Equipo archivado correctamente",
            "data" => ["ID_EQUIPO" => $ID_EQUIPO]
        ]);
    } else {
        echo json_encode([
            "response" => "error",
            "message" => "Error al archivar equipo.<br>Código: $codigo_error <br>Mensaje: $mensaje_error"
        ]);
    }
}, $entidad . "delete_eliminar_equipo");

// ==================== AGREGAR MOTIVO DE DESERCIÓN  ===================== 
$router->map( 'PUT', "$entidad/agregar_motivo/", function(){
    global $database, $INSTANCIA;

    $codigo_error = "";
    $mensaje_error = "";

    $json = file_get_contents("php://input");
    $payload = json_decode($json, true);

    $respuesta = $database->action(function($database) use (&$INSTANCIA, &$payload, &$codigo_error, &$mensaje_error) {        
        
        $database->update("TBL_NUBIRA_TALENTO_COLABORADORES",
                            [
                                "MOTIVO" => $payload["MOTIVO"]                                
                            ],
                            [
                                'ID_CANDIDATO' => $_REQUEST['ID']
                            ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        return true;
    }, true);

    if($respuesta)
    {
        $response = [
                        "response"=>"success", 
                        "title" => "¡Motivo asignado!", 
                        "message"=>"¡Se ha actualizado correctamente el motivo de deserción del colaborador!"
                    ];
        $response["data"]["ID_CANDIDATO"] = $payload["ID_CANDIDATO"];
        $response["data"]["MOTIVO"] = $payload["MOTIVO"];
    }
    else
    {
        $response = [
                        "response"=>"error", 
                        "title" => "¡No logramos actualizar los datos!", 
                        "message"=>"Hubo un problema interno al intentar actualizar los datos de equipo del colaborador.<br> Código de error: <strong>".
                                    $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                    " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar actualizar nuevamente.</strong>"
                    ];
    }

    print_r(json_encode($response));

}, $entidad."agregar_motivo");

// ==================== EDITAR COLABORADOR  ===================== 
$router->map('PUT', "$entidad/editar_colaborador/", function () {
    global $database, $INSTANCIA;

    $json = file_get_contents("php://input");
    $payload = json_decode($json, true);

    $ID_CANDIDATO = $payload["ID"] ?? null;
    $NOMBRE = $payload["NOMBRE"] ?? null;
    $ID_EQUIPO = $payload["ID_EQUIPO"] ?? null;
    $EMAIL = $payload["EMAIL"] ?? null;
    $CELULAR = $payload["CELULAR"] ?? null;
    $FECHA_INGRESO = $payload["FECHA_INGRESO"] ?? null;
    $FECHA_SALIDA = $payload["FECHA_SALIDA"] ?? null;
    $AMBIENTE = $payload["AMBIENTE"] ?? null;
    $nombreUniversidad = trim($payload["UNIVERSIDAD"] ?? "");

    if (!$ID_CANDIDATO) {
        echo json_encode(["response" => "error", "message" => "Falta el parámetro ID_CANDIDATO."]);
        return;
    }

    $respuesta = $database->action(function($database) use ($ID_CANDIDATO, $NOMBRE, $ID_EQUIPO, $EMAIL, $CELULAR, $FECHA_INGRESO, $FECHA_SALIDA, $AMBIENTE, $nombreUniversidad, $INSTANCIA, &$codigo_error, &$mensaje_error) {

        $ID_UNIVERSIDAD = null;

        // ======= Crear o reactivar universidad =======
        if ($nombreUniversidad) {
            $uniExistente = $database->query("
                SELECT ID, ARCHIVADO
                FROM TBL_NUBIRA_TALENTO_UNIVERSIDADES
                WHERE BINARY NOMBRE = :nombre AND ID_INSTANCIA = :instancia
            ", [
                ":nombre" => $nombreUniversidad,
                ":instancia" => $INSTANCIA
            ])->fetch(PDO::FETCH_ASSOC);

            if ($uniExistente) {
                if ($uniExistente['ARCHIVADO'] == 1) {
                    $database->update("TBL_NUBIRA_TALENTO_UNIVERSIDADES", [
                        "ARCHIVADO" => 0,
                        "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
                    ], ["ID" => $uniExistente['ID']]);
                }
                $ID_UNIVERSIDAD = $uniExistente['ID'];
            } else {
                $database->insert("TBL_NUBIRA_TALENTO_UNIVERSIDADES", [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "NOMBRE" => $nombreUniversidad
                ]);
                $ID_UNIVERSIDAD = $database->id();
            }
        }

        // ======= Actualizar tabla colaboradores =======
        $database->update("TBL_NUBIRA_TALENTO_COLABORADORES", [
            "ID_EQUIPO" => $ID_EQUIPO,
            "FECHA_INGRESO" => $FECHA_INGRESO,
            "FECHA_SALIDA" => $FECHA_SALIDA,
            "AMBIENTE" => $AMBIENTE,
            "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
        ], [
            "ID_CANDIDATO" => $ID_CANDIDATO,
            "ARCHIVADO" => 0
        ]);

        // ======= Actualizar tabla candidato internship =======
        $database->update("TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP", [
            "NOMBRE" => $NOMBRE,
            "EMAIL" => $EMAIL,
            "CELULAR" => $CELULAR,
            "ID_UNIVERSIDAD" => $ID_UNIVERSIDAD
        ], [
            "ID" => $ID_CANDIDATO
        ]);

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        return true;
    }, true);

    if ($respuesta) {
        echo json_encode([
            "response" => "success",
            "message" => "¡Colaborador actualizado correctamente!"
        ]);
    } else {
        echo json_encode([
            "response" => "error",
            "message" => "Error al actualizar colaborador.<br>Código: $codigo_error <br>Mensaje: $mensaje_error"
        ]);
    }
}, $entidad . "put_editar_colaborador");

// ==================== LISTAR UNIVERSIDADES =====================
$router->map('GET', "$entidad/listar_universidades/", function () {
    global $database, $INSTANCIA;

    $respuesta = $database->action(function($database) use (&$data, &$codigo_error, &$mensaje_error) {
        $data = $database->query("
            SELECT ID, NOMBRE
            FROM TBL_NUBIRA_TALENTO_UNIVERSIDADES
            WHERE ARCHIVADO = 0
            ORDER BY NOMBRE ASC
        ")->fetchAll(PDO::FETCH_ASSOC);

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }
        return true;
    }, true);

    if ($respuesta) {
        $response = ["response" => "success", "data" => $data];
    } else {
        $response = [
            "response" => "error",
            "title" => "¡No se pudieron cargar las universidades!",
            "message" => "Hubo un problema interno al intentar obtener las universidades.<br>
                          <strong>Código de error:</strong> $codigo_error <br>
                          <strong>Mensaje:</strong> $mensaje_error"
        ];
    }

    print_r(json_encode($response));
}, $entidad . "get_listar_universidades");

// ==================== AGREGAR NUEVA UNIVERSIDAD Y ASIGNAR AL CANDIDATO =====================
$router->map('POST', "$entidad/agregar_universidad/", function () {
    global $database, $INSTANCIA;

    $json = file_get_contents("php://input");
    $payload = json_decode($json, true);
    $NOMBRE = trim($payload["NOMBRE"] ?? "");
    $ID_CANDIDATO = $payload["ID_CANDIDATO"] ?? null;

    if (empty($NOMBRE)) {
        echo json_encode([
            "response" => "error",
            "message" => "El nombre de la universidad es obligatorio."
        ]);
        return;
    }

    if (empty($ID_CANDIDATO)) {
        echo json_encode([
            "response" => "error",
            "message" => "Falta el parámetro ID_CANDIDATO."
        ]);
        return;
    }

    $respuesta = $database->action(function($database) use ($NOMBRE, $ID_CANDIDATO, $INSTANCIA, &$codigo_error, &$mensaje_error, &$nuevo_id) {
        // 1Buscar universidad existente (sensible a mayúsculas/minúsculas)
        $existente = $database->query("
            SELECT ID, ARCHIVADO
            FROM TBL_NUBIRA_TALENTO_UNIVERSIDADES
            WHERE BINARY NOMBRE = :nombre AND ID_INSTANCIA = :instancia
        ", [
            ":nombre" => $NOMBRE,
            ":instancia" => $INSTANCIA
        ])->fetch(PDO::FETCH_ASSOC);

        // 2️ Si ya existe archivada → reactivarla
        if ($existente) {
            if ($existente['ARCHIVADO'] == 1) {
                $database->update("TBL_NUBIRA_TALENTO_UNIVERSIDADES", [
                    "ARCHIVADO" => 0,
                    "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
                ], ["ID" => $existente['ID']]);

                $nuevo_id = $existente['ID'];
            } else {
                $nuevo_id = $existente['ID']; 
            }
        } else {
            // 3️ Crear nueva universidad
            $database->insert("TBL_NUBIRA_TALENTO_UNIVERSIDADES", [
                "ID_INSTANCIA" => $INSTANCIA,
                "NOMBRE" => $NOMBRE
            ]);

            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $nuevo_id = $database->id();
        }

        // 4️ Actualizar el campo ID_UNIVERSIDAD del candidato
        $database->update("TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP", [
            "ID_UNIVERSIDAD" => $nuevo_id,
            "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
        ], [
            "ID" => $ID_CANDIDATO,
            "ARCHIVADO" => 0
        ]);

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        return true;
    }, true);

    if ($respuesta) {
        echo json_encode([
            "response" => "success",
            "message" => "¡Universidad agregada y asignada correctamente al candidato!",
            "data" => [
                "ID_UNIVERSIDAD" => $nuevo_id,
                "NOMBRE" => $NOMBRE,
                "ID_CANDIDATO" => $ID_CANDIDATO
            ]
        ]);
    } else {
        echo json_encode([
            "response" => "error",
            "message" => "No se pudo agregar la universidad o actualizar el candidato.<br>Código: $codigo_error <br>Mensaje: $mensaje_error"
        ]);
    }
}, $entidad . "post_agregar_universidad");

// ******************************************************************************************
// **************************** VISTA DE BAJAS *****************************
// ******************************************************************************************

// =============== VER TODOS LOS DETALLES DE COLABORADORES DE BAJA Y OFF-BOARDING ====================
$router->map('GET', "$entidad/detalles_bajas/", function () {
    global $database, $INSTANCIA;

    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];
    $filtros = [4, 10]; 
    
    $limit = "";
    if ($pagina != null && $registros_pagina != null) {
        $limit = " LIMIT " . (($pagina - 1) * $registros_pagina) . ", " . $registros_pagina;
    }

    $respuesta = $database->action(function($database) use (&$data, &$codigo_error, &$mensaje_error, $limit, &$filtros, $INSTANCIA)
    {        
        $data = $database->query("SELECT 
                                        i.ID,
                                        i.NOMBRE,
                                        i.EMAIL,
                                        i.CELULAR,
                                        COALESCE(u.NOMBRE, i.ID_UNIVERSIDAD) AS UNIVERSIDAD,
                                        c.FECHA_INGRESO,
                                        c.FECHA_SALIDA,
                                        r.NOMBRE AS ROL,
                                        e.NOMBRE_EQUIPO AS EQUIPO,
                                        c.AMBIENTE,
                                        c.PROCESO,
                                        c.RESTRINGIDO,
                                        s.NOMBRE AS STATUS_CANDIDATO
                                    FROM 
                                        TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP i
                                    INNER JOIN TBL_NUBIRA_TALENTO_CANDIDATO_STATUS s 
                                    ON i.ID_STATUS_CANDIDATO = s.ID
                                    INNER JOIN TBL_NUBIRA_TALENTO_ROLES r 
                                    ON i.ID_ROL = r.ID
                                    INNER JOIN TBL_NUBIRA_TALENTO_COLABORADORES c
                                    ON i.ID = c.ID_CANDIDATO
                                    LEFT JOIN TBL_NUBIRA_TALENTO_UNIVERSIDADES u
                                    ON i.ID_UNIVERSIDAD = u.ID 
                                    LEFT JOIN TBL_NUBIRA_TALENTO_EQUIPOS e
                                    ON c.id_equipo = e.ID
                                    WHERE 
                                    i.ID_INSTANCIA = $INSTANCIA 
                                    AND i.ARCHIVADO = 0
                                    AND (s.ID = ".$filtros[0]." 
                                    OR s.ID = ".$filtros[1].")
                                    $limit"
        )->fetchAll(PDO::FETCH_ASSOC);

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        } 
        return true;
    }, true);
    
    if($respuesta) {
        $response = ["response" => "success", "data" => $data, "total" => count($data)];
    } else {
        $response = ["response" => "error",
                    "title" => "¡No se encontraron detalles!",
                    "message" => "Hubo un problema interno...<br> <strong> Código de error: </strong>" .
                                $codigo_error . " <br> <strong> Mensaje: </strong>" . $mensaje_error
                    ];
    }
    print_r(json_encode($response));

}, $entidad . "get_detalles_bajas");



// ==================== GET DETALLES DE BUSQUEDA DE BAJAS Y OFF-BOARDING ===================== 
$router->map('GET', "$entidad/busqueda_bajas/", function () {
    global $database, $INSTANCIA;

    // --- LECTURA DE PARÁMETROS ---
    $buscarPos = $_REQUEST["buscarPos"] ?? null;
    $equipo = $_REQUEST["equipo"] ?? null; // <-- AÑADIDO: Leer parámetro de equipo
    $pagina = $_REQUEST["pagina"] ?? 1;
    $registros_pagina = $_REQUEST["registros_pagina"] ?? 10;
    
    $estatusBaja = 4; 
    $estatusOffBoarding = 10; 

    $joins = "
        FROM TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP i
        INNER JOIN TBL_NUBIRA_TALENTO_CANDIDATO_STATUS s ON i.ID_STATUS_CANDIDATO = s.ID
        INNER JOIN TBL_NUBIRA_TALENTO_ROLES r ON i.ID_ROL = r.ID
        INNER JOIN TBL_NUBIRA_TALENTO_COLABORADORES c ON i.ID = c.ID_CANDIDATO
        LEFT JOIN TBL_NUBIRA_TALENTO_UNIVERSIDADES u ON i.ID_UNIVERSIDAD = u.ID
        LEFT JOIN TBL_NUBIRA_TALENTO_EQUIPOS e ON c.id_equipo = e.ID AND e.ARCHIVADO = 0
    "; 
    $where = [];
    $where[] = "i.ID_INSTANCIA = $INSTANCIA";
    $where[] = "i.ARCHIVADO = 0";
    $where[] = "(s.ID = $estatusBaja OR s.ID = $estatusOffBoarding)";

    if (!empty($buscarPos) && $buscarPos !== 'null') {
        $buscarPos_like = $database->quote('%' . $buscarPos . '%');
        
        $where[] = "(
            i.NOMBRE LIKE $buscarPos_like 
            OR i.EMAIL LIKE $buscarPos_like 
            OR i.CELULAR LIKE $buscarPos_like
            OR u.NOMBRE LIKE $buscarPos_like
            OR i.ID_UNIVERSIDAD LIKE $buscarPos_like
        )";
    }

    if (!empty($equipo) && $equipo !== 'null') {
        $equipo_like = $database->quote('%' . $equipo . '%');
        $where[] = "e.NOMBRE_EQUIPO LIKE $equipo_like";
    }

    $where_sql = " WHERE " . implode(" AND ", $where);

    $limit_sql = "";
    if ($pagina != 'null' && $registros_pagina != '') {
        $offset = (($pagina - 1) * $registros_pagina);
        $limit_sql = " LIMIT $offset, $registros_pagina";
    }

    $select_sql = "
        SELECT 
            i.ID, i.NOMBRE, i.EMAIL, i.CELULAR,
            COALESCE(u.NOMBRE, i.ID_UNIVERSIDAD) AS UNIVERSIDAD,
            c.FECHA_INGRESO, c.FECHA_SALIDA,
            r.NOMBRE AS ROL, c.AMBIENTE,
            e.NOMBRE_EQUIPO AS EQUIPO,
            c.RESTRINGIDO,
            s.NOMBRE AS STATUS_CANDIDATO
    ";

    // --- EJECUTAR CONSULTAS ---
    try {
        // CORREGIDO: Se ejecuta el COUNT(*) primero, sin LIMIT, para el total real
        $total = $database->query("SELECT COUNT(i.ID) $joins $where_sql")->fetchColumn();
        
        // Se ejecuta la consulta de datos con LIMIT
        $data = $database->query("$select_sql $joins $where_sql $limit_sql")->fetchAll(PDO::FETCH_ASSOC);

        $response = [
            "response" => "success",
            "data" => $data,
            "total" => (int)$total // <-- CORREGIDO: Se envía el total real
        ];

    } catch (PDOException $e) {
        $error = $database->error();
        $response = [
            "response" => "error",
            "message" => "Error al obtener los registros de la base de datos: " . ($error[2] ?? $e->getMessage())
        ];
    }

    print_r(json_encode($response));

}, $entidad . "get_busqueda_bajas");

// =============== PROCESOS RESTRINGIDOS AL COLABORADOR ====================
$router->map('PUT', "$entidad/procesos_restringidos/", function() {
    global $database, $INSTANCIA;

    $codigo_error = "";
    $mensaje_error = "";

    $json = file_get_contents("php://input");
    $payload = json_decode($json, true);  // Decodificar el JSON a un array asociativo

    // Verificar si los campos requeridos están presentes
    if (!isset($payload['ID_CANDIDATO']) || !isset($payload['RESTRINGIDO'])) {
        $response = [
            "response" => "error",
            "title" => "¡Faltan parámetros!",
            "message" => "Los campos 'ID_CANDIDATO' y 'RESTRINGIDO' son requeridos en la solicitud."
        ];
        echo json_encode($response);
        return;
    }

    // Verificar que 'RESTRINGIDO' es un arreglo
    if (isset($payload['RESTRINGIDO']) && is_string($payload['RESTRINGIDO'])) {
        // Si 'RESTRINGIDO' es una cadena (JSON), decodificarla a un arreglo
        $restringidoArray = json_decode($payload['RESTRINGIDO'], true);
        
        // Verificar si la decodificación fue exitosa
        if (json_last_error() !== JSON_ERROR_NONE) {
            $response = [
                "response" => "error",
                "title" => "¡Datos inválidos!",
                "message" => "'RESTRINGIDO' no es un arreglo JSON válido."
            ];
            echo json_encode($response);
            return;
        }
    } elseif (isset($payload['RESTRINGIDO']) && is_array($payload['RESTRINGIDO'])) {
        // Si 'RESTRINGIDO' ya es un arreglo, utilizarlo directamente
        $restringidoArray = $payload['RESTRINGIDO'];
    } else {
        // Si no es ni un arreglo ni una cadena válida JSON
        $response = [
            "response" => "error",
            "title" => "¡Datos inválidos!",
            "message" => "'RESTRINGIDO' debe ser un arreglo."
        ];
        echo json_encode($response);
        return;
    }

    // Ahora que tenemos el arreglo 'RESTRINGIDO', proceder con la lógica para actualizar la base de datos
    $updatedRestrict = json_encode($restringidoArray);

    // Actualizar el campo RESTRINGIDO en la base de datos
    $respuesta = $database->update(
        "TBL_NUBIRA_TALENTO_COLABORADORES",
        [
            "RESTRINGIDO" => $updatedRestrict
        ],
        [
            'ID_CANDIDATO' => $payload['ID_CANDIDATO']
        ]
    );

    // Verificar si hubo un error al actualizar la base de datos
    $error_info = $database->error();
    if ($error_info[2]) {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
        $response = [
            "response" => "error",
            "title" => "¡No logramos actualizar los datos!",
            "message" => "Hubo un problema interno al intentar actualizar la lista de procesos restringidos del colaborador.<br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error .
                        " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar actualizar nuevamente.</strong>"
        ];
        echo json_encode($response);
        return;
    }

    // Respuesta exitosa
    $response = [
        "response" => "success",
        "title" => "¡Se ha actualizado la lista de procesos restringidos!",
        "message" => "¡Se ha actualizado correctamente la lista de procesos completados!",
        "data" => [
            "ID_CANDIDATO" => $payload["ID_CANDIDATO"],
            "RESTRINGIDO" => $updatedRestrict
        ]
    ];

    echo json_encode($response);

}, $entidad . "procesos_restringidos");


// =============== ELIMINAR AMBIENTE CON LEYENDA "restrict" ====================
$router->map( 'PUT', "$entidad/eliminar_ambiente/", function(){
    global $database, $INSTANCIA;

    $codigo_error = "";
    $mensaje_error = "";

    $respuesta = $database->action(function($database) use (&$INSTANCIA, &$codigo_error, &$mensaje_error) {        
        
        $database->update("TBL_NUBIRA_TALENTO_COLABORADORES",
                            [
                                "AMBIENTE" => "restrict"                           
                            ],
                            [
                                'ID_CANDIDATO' => $_REQUEST['ID']
                            ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        return true;
    }, true);

    if($respuesta)
    {
        $response = [
                        "response"=>"success", 
                        "title" => "¡Ambiente eliminado!", 
                        "message"=>"¡Se ha eliminado correctamente el ambiente del colaborador!"
                    ];

    }
    else
    {
        $response = [
                        "response"=>"error", 
                        "title" => "¡No logramos actualizar los datos!", 
                        "message"=>"Hubo un problema interno al intentar actualizar los datos de ambiente del colaborador.<br> Código de error: <strong>".
                                    $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                    " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar actualizar nuevamente.</strong>"
                    ];
    }

    print_r(json_encode($response));

}, $entidad."eliminar_ambiente");

// =============== PROCESO ONBOARDING BY ID   ====================
$router->map('GET', "$entidad/offProceso_by_id/", function () {
    global $database, $INSTANCIA;

    // Lectura de página actual
    $id = $_REQUEST["id"];
    $filtros = [4, 10]; 

    $respuesta = $database->action(function($database) use (&$data, &$codigo_error, &$mensaje_error, &$id, &$filtros, $INSTANCIA)
    {        
            $data = $database->query("SELECT 
                                                TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.ID,
                                                TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.NOMBRE,
                                                TBL_NUBIRA_TALENTO_COLABORADORES.RESTRINGIDO

                                            FROM 
                                                TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP
                                            INNER JOIN TBL_NUBIRA_TALENTO_CANDIDATO_STATUS 
                                            ON TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.ID_STATUS_CANDIDATO = TBL_NUBIRA_TALENTO_CANDIDATO_STATUS.ID
                                   
                                            INNER JOIN TBL_NUBIRA_TALENTO_COLABORADORES
                                            ON TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.ID = TBL_NUBIRA_TALENTO_COLABORADORES.ID_CANDIDATO

                              
                                                                                        
                                            WHERE                                                                                                
                                            TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.ID_INSTANCIA = $INSTANCIA                                           
                                            AND TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.ARCHIVADO = 0
                                            AND TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP.ID = $id
                                            AND (TBL_NUBIRA_TALENTO_CANDIDATO_STATUS.ID = ".$filtros[0]." 
                                            OR TBL_NUBIRA_TALENTO_CANDIDATO_STATUS.ID = ".$filtros[1].");"
        )->fetchAll(PDO::FETCH_ASSOC);

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }        

        return true;
    }, true);
    

    if($respuesta)
    {
        $response = ["response" => "success", "data" => $data, "total" => count($data)];
    }
    else
    {
        $response = ["response" => "error",
                    "title" => "¡No se encontraron detalles!",
                    "message" => "Hubo un problema interno al intentar obtener los detalles de la orden.<br> <strong> Código de error: </strong>" .
                                $codigo_error . " <br> <strong> Mensaje: </strong>" . $mensaje_error .
                                "<br> <strong>Contacte a su administrador o soporte y envíe una captura del error.</strong>"
                    ];
    }

    print_r(json_encode($response));

}, $entidad . "offProceso_by_id");

// ******************************************************************************************
// **************************** TALENTO UNIVERSIDADES *****************************
// ******************************************************************************************


// =============== OBTENER UNIVERSIDADES ====================

$router->map('GET', "$entidad/all_universidades/", function () {
    global $database, $INSTANCIA;

    $busqueda = $_REQUEST["busqueda"];

    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    $select = "*";

    $from = "TBL_NUBIRA_TALENTO_UNIVERSIDADES";

    $where = 
        [
            "TBL_NUBIRA_TALENTO_UNIVERSIDADES.ID_INSTANCIA" => $INSTANCIA,
            "TBL_NUBIRA_TALENTO_UNIVERSIDADES.ARCHIVADO" => 0
        ];

    if ($busqueda != 'null' && $busqueda != '') 
    {
        $where["OR"] = 
                [
                        "NOMBRE[~]" => $busqueda,
                        "SIGLAS[~]" => $busqueda,
                        "CCT[~]" => $busqueda,
                ];
    }

    if ($pagina != 'null' && $registros_pagina != '') {
        $where["LIMIT"] = [(($pagina - 1) * $registros_pagina), $registros_pagina];
    }

    $data = $database->select($from, $select, $where);
    $total = count($data);

    $response = [];

    if ($data!== false) 
    {
        $response = 
        [
            "response" => "success",
            "data" => $data,
            "total" => $total
        ];
    } 
    else 
    {
        $error = $database->error();
        $response = 
        [
            "response" => "error",
            "message" => "Error al obtener los registros de la base de datos: " . $error[2]
        ];
    } 

    print_r(json_encode($response));
}, $entidad . "_get_all_universidades");



// =============== OBTENER REGISTRO (UNIVERSIDAD) BY ID ====================

$router->map('GET', "$entidad/universidad_by_id/", function () {
    global $database, $INSTANCIA;

    $select = "*";

    $from = "TBL_NUBIRA_TALENTO_UNIVERSIDADES";

    $where = 
        [
            "ID" => $_REQUEST["id"],
            "TBL_NUBIRA_TALENTO_UNIVERSIDADES.ID_INSTANCIA" => $INSTANCIA,
            "TBL_NUBIRA_TALENTO_UNIVERSIDADES.ARCHIVADO" => 0

        ];

    $data = $database->get($from, $select, $where);

    if ($data) {
        $response = 
            [
                "response" => "success",
                "data" => $data
            ];
    } 
    else 
    {
        $response = 
            [
                "response" => "error",
                "message" => "No se encontraron datos para el id proporcionado."
            ];
    }
    print_r(json_encode($response));
}, $entidad . "_get_by_universidad");



// =============== INSERTAR UNIVERSIDAD ======================

$router->map('POST', "$entidad/insertar/universidad/", function () {
    global $database, $INSTANCIA;
    $json = file_get_contents("php://input");
    $universidad = json_decode($json, true);

    if ($universidad){

        if ($database->connect_error) {
            $codigo_error = "INT-002";
            $mensaje_error = "El registro no se ha podido agregar";
        }
        else
        {

            $database->action(function ($database) use (&$INSTANCIA, &$universidad, &$codigo_error, &$mensaje_error, &$data) {

                $data = $database->insert("TBL_NUBIRA_TALENTO_UNIVERSIDADES",
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "NOMBRE" => $universidad["NOMBRE"],
                                                "SIGLAS" => $universidad["SIGLAS"],
                                                "CCT" => $universidad["CCT"],
                                            ]
                );

                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
            }, true);

        }
    }
    else
    {
        $codigo_error = "INT-001";
        $mensaje_error = "Universidad no registrada.";
    }    

    if(!$mensaje_error) {
        $response["response"] = "success";
        $response["data"] = $data;
    }
    else
    {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
    }

    print_r(json_encode($response));
}, $entidad . "_post_universidad");



// =============== ACTUALIZAR UNIVERSIDAD ==================

$router->map('PUT', "$entidad/update/universidad/", function () {
    global $database, $INSTANCIA;

    $json = file_get_contents('php://input');
    $universidad = json_decode($json, true);

    if ($universidad) {

        if (!($database->has("TBL_NUBIRA_TALENTO_UNIVERSIDADES", ["ID" => $universidad["ID"]]))) {
            $codigo_error = "INT-002";
            $mensaje_error = "El registro no se ha podido actualizar, no existe el registro de la universidad";
        } 
        else 
        {

            $database->action(function ($database) use (&$INSTANCIA, &$universidad, &$codigo_error, &$mensaje_error, &$data) {


                $data = $database->update("TBL_NUBIRA_TALENTO_UNIVERSIDADES",
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "NOMBRE" => $universidad["NOMBRE"],
                                                "SIGLAS" => $universidad["SIGLAS"],
                                                "CCT" => $universidad["CCT"]
                                            ],
                                            ["ID" => $universidad["ID"]]
                );

                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
            }, true);
        }
    } 
    else 
    {
        $codigo_error = "INT-001";
        $mensaje_error = "La universidad no se ha podido actualizar.";
    }


    if (!$mensaje_error) {
        $response["response"] = "success";
        $response["data"] = $data;
    } 
    else 
    {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
    }

    print_r(json_encode($response));
}, $entidad . "_update_universidad");



// =============== ELIMINAR REGISTRO (UNIVERSIDAD) BY ID ====================

$router->map('PUT', "$entidad/eliminar/universidad/", function () {
    global $database, $INSTANCIA;

    $json = file_get_contents('php://input');
    $universidad = json_decode($json, true);

    if ($universidad) {

        if (!($database->has("TBL_NUBIRA_TALENTO_UNIVERSIDADES",
            ["ID" => $universidad["ID"]]
        ))) {
            $codigo_error = "INT-002";
            $mensaje_error = "El registro no se ha podido eliminar";
        } 
        else 
        {

            $database->action(function ($database) use (&$INSTANCIA, &$universidad, &$codigo_error, &$mensaje_error, &$data) {

                $data = $database->update(
                    "TBL_NUBIRA_TALENTO_UNIVERSIDADES",
                    ["ARCHIVADO" => 1],
                    ["ID" => $universidad["ID"]]
                );

                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
            }, true);
        }
    } 
    else 
    {
        $codigo_error = "INT-001";
        $mensaje_error = "La universidad no se ha eliminado.";
    }


    if (!$mensaje_error) {
        $response["response"] = "success";
        $response["data"] = $data;
    } 
    else 
    {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
    }


    print_r(json_encode($response));
}, $entidad . "_delete_universidad");



// ******************************************************************************************
// **************************** DEPARTAMENTOS *****************************
// ******************************************************************************************



// =============== OBTENER DEPARTAMENTOS ====================
$router->map('GET', "$entidad/all_departamentos/", function () {
    global $database, $INSTANCIA;
    $busqueda = $_REQUEST["busqueda"];
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];
    $select = "*";
    $from = "TBL_NUBIRA_TALENTO_VACANTES_DEPARTAMENTOS";
    $where =
        [
            "TBL_NUBIRA_TALENTO_VACANTES_DEPARTAMENTOS.ID_INSTANCIA" => $INSTANCIA,
            "TBL_NUBIRA_TALENTO_VACANTES_DEPARTAMENTOS.ARCHIVADO" => 0
        ];
    if ($busqueda != 'null' && $busqueda != '')
    {
        $where["OR"] = [
            "NOMBRE[~]" => $busqueda,
            "CLAVE[~]" => $busqueda,
        ];
    }
    if ($pagina != 'null' && $registros_pagina != '')
    {
        $where["LIMIT"] = [(($pagina - 1) * $registros_pagina), $registros_pagina];
    }
    $data = $database->select($from, $select, $where);
    $total = count($data);
    $response = [];
    if ($data!== false)
    {
        $response =
        [
            "response" => "success",
            "data" => $data,
            "total" => $total
        ];
    }
    else
    {
        $error = $database->error();
        $response =
        [
            "response" => "error",
            "message" => "Error al obtener los registros de la base de datos: " . $error[2]
        ];
    }
    print_r(json_encode($response));
}, $entidad . "_get_all_departamentos");



// =============== INSERTAR DEPARTAMENTO ======================
$router->map('POST', "$entidad/insertar/departamento/", function () {
    global $database, $INSTANCIA;
    $json = file_get_contents("php://input");
    $departamento = json_decode($json, true);
    if ($departamento){
        if ($database->connect_error) {
            $codigo_error = "INT-002";
            $mensaje_error = "El registro no se ha podido agregar";
        }
        else
        {
            $database->action(function ($database) use (&$INSTANCIA, &$departamento, &$codigo_error, &$mensaje_error, &$data) {
                $data = $database->insert("TBL_NUBIRA_TALENTO_VACANTES_DEPARTAMENTOS",
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "NOMBRE" => $departamento["NOMBRE"],
                                                "CLAVE" => $departamento["CLAVE"],
                                            ]
                );
                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
            }, true);
        }
    }
    else
    {
        $codigo_error = "INT-001";
        $mensaje_error = "departamento no registrado.";
    }
    if(!$mensaje_error) {
        $response["response"] = "success";
        $response["data"] = $data;
    }
    else
    {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
    }
    print_r(json_encode($response));
}, $entidad . "_post_departamento");



// =============== OBTENER DEPARTAMENTO BY ID ====================
$router->map('GET', "$entidad/departamento_by_id/", function () {
    global $database, $INSTANCIA;
    $select = "*";
    $from = "TBL_NUBIRA_TALENTO_VACANTES_DEPARTAMENTOS";
    $where =
        [
            "ID" => $_REQUEST["id"],
            "TBL_NUBIRA_TALENTO_VACANTES_DEPARTAMENTOS.ID_INSTANCIA" => $INSTANCIA,
            "TBL_NUBIRA_TALENTO_VACANTES_DEPARTAMENTOS.ARCHIVADO" => 0
        ];
    $data = $database->get($from, $select, $where);
    if ($data) {
        $response =
            [
                "response" => "success",
                "data" => $data
            ];
    }
    else
    {
        $response =
            [
                "response" => "error",
                "message" => "No se encontraron datos para el id proporcionado."
            ];
    }
    print_r(json_encode($response));
}, $entidad . "_get_by_departamento");



// =============== ACTUALIZAR DEPARTAMENTO ==================
$router->map('PUT', "$entidad/update/departamento/", function () {
    global $database, $INSTANCIA;
    $json = file_get_contents('php://input');
    $departamento = json_decode($json, true);
    if ($departamento) {
        if (!($database->has("TBL_NUBIRA_TALENTO_VACANTES_DEPARTAMENTOS", ["ID" => $departamento["ID"]]))) {
            $codigo_error = "INT-002";
            $mensaje_error = "El registro no se ha podido actualizar, no existe el departamento";
        }
        else
        {
            $database->action(function ($database) use (&$INSTANCIA, &$departamento, &$codigo_error, &$mensaje_error, &$data) {
                $data = $database->update("TBL_NUBIRA_TALENTO_VACANTES_DEPARTAMENTOS",
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "NOMBRE" => $departamento["NOMBRE"],
                                                "CLAVE" => $departamento["CLAVE"],
                                            ],
                                            ["ID" => $departamento["ID"]]
                );
                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
            }, true);
        }
    }
    else
    {
        $codigo_error = "INT-001";
        $mensaje_error = "El departamento no se ha podido actualizar.";
    }
    if (!$mensaje_error) {
        $response["response"] = "success";
        $response["data"] = $data;
    }
    else
    {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
    }
    print_r(json_encode($response));
}, $entidad . "_update_departamento");



// =============== ELIMINAR DEPARTAMENTO BY ID ====================
$router->map('PUT', "$entidad/eliminar/departamento/", function () {
    global $database, $INSTANCIA;
    $json = file_get_contents('php://input');
    $departamento = json_decode($json, true);
    if ($departamento) {
        if (!($database->has("TBL_NUBIRA_TALENTO_VACANTES_DEPARTAMENTOS",
            ["ID" => $departamento["ID"]]
        ))) {
            $codigo_error = "INT-002";
            $mensaje_error = "El registro no se ha podido eliminar";
        }
        else
        {
            $database->action(function ($database) use (&$INSTANCIA, &$departamento, &$codigo_error, &$mensaje_error, &$data) {
                $data = $database->update(
                    "TBL_NUBIRA_TALENTO_VACANTES_DEPARTAMENTOS",
                    ["ARCHIVADO" => 1],
                    ["ID" => $departamento["ID"]]
                );
                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
            }, true);
        }
    }
    else
    {
        $codigo_error = "INT-001";
        $mensaje_error = "El departamento no se ha eliminado.";
    }
    if (!$mensaje_error) {
        $response["response"] = "success";
        $response["data"] = $data;
    }
    else
    {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
    }
    print_r(json_encode($response));
}, $entidad . "_delete_departamento");


// =============== RESTAURAR CANDIDATO (CAMBIAR STATUS A 1 O 9) ==================
$router->map('PUT', "$entidad/restaurar_candidato/", function(){
    global $database, $INSTANCIA;

    $codigo_error = "";
    $mensaje_error = "";

    $json = file_get_contents("php://input");
    $payload = json_decode($json, true);

    $ID_CANDIDATO = $payload['ID_CANDIDATO'] ?? null;
    $ID_STATUS_NUEVO = $payload['ID_STATUS_NUEVO'] ?? null;

    if (!$ID_CANDIDATO || !$ID_STATUS_NUEVO) {
        echo json_encode(["response" => "error", "message" => "Faltan parámetros (ID_CANDIDATO o ID_STATUS_NUEVO)."]);
        return;
    }
    if ($ID_STATUS_NUEVO != 9 && $ID_STATUS_NUEVO != 1) {
        echo json_encode(["response" => "error", "message" => "El nuevo estatus no es válido (solo se permite 9 o 1)."]);
        return;
    }

    $respuesta = $database->action(function($database) use (&$ID_CANDIDATO, &$ID_STATUS_NUEVO, &$codigo_error, &$mensaje_error, $INSTANCIA) 
    {
        function removeAccents($string) {
            $unwanted_array = array(
                'á' => 'a', 'Á' => 'A',
                'é' => 'e', 'É' => 'E',
                'í' => 'i', 'Í' => 'I',
                'ó' => 'o', 'Ó' => 'O',
                'ú' => 'u', 'Ú' => 'U',
                'ñ' => 'n', 'Ñ' => 'N',
                '¿' => '', '¡' => ''
            );
            return strtr($string, $unwanted_array);
        }

        $nombre_candidato = $database->get("TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP", "NOMBRE", [
            "ID" => $ID_CANDIDATO
        ]);

        if (!$nombre_candidato) {
            $codigo_error = "404";
            $mensaje_error = "No se encontró el candidato con ID " . $ID_CANDIDATO;
            return false;
        }

        $nombre_candidato_limpio = removeAccents($nombre_candidato);
        $nombre_parts = explode(" ", $nombre_candidato_limpio);
        
        $primer_nombre = mb_strtoupper(mb_substr($nombre_parts[0], 0, 5));
        $segundo_nombre = isset($nombre_parts[1]) ? mb_strtoupper(mb_substr($nombre_parts[1], 0, 2)) : '';
        $primer_apellido = isset($nombre_parts[2]) ? mb_strtoupper(mb_substr($nombre_parts[2], 0, 2)) : '';
        
        if ($primer_nombre === 'PENEL') { 
            $primer_nombre = mb_strtoupper(mb_substr($nombre_parts[0], 0, 8));
            $primer_apellido = mb_strtoupper(mb_substr($nombre_parts[2], 0, 3));
        }

        $nombre_ambiente_base = $primer_nombre . ($segundo_nombre ?: $primer_apellido);
        $nombre_ambiente_base = mb_substr($nombre_ambiente_base, 0, 8, 'UTF-8');
        $nombre_ambiente_base = strtolower($nombre_ambiente_base);

        $query = "SELECT AMBIENTE FROM TBL_NUBIRA_TALENTO_COLABORADORES WHERE AMBIENTE LIKE '" . $nombre_ambiente_base . "%' AND ID_CANDIDATO != " . $database->quote($ID_CANDIDATO);
        $resultados = $database->query($query)->fetchAll(PDO::FETCH_ASSOC);
        $nombre_ambiente_generado = $nombre_ambiente_base;

        if (count($resultados) > 0) {
            $contador = count($resultados) + 1;
            
            if (mb_substr($nombre_ambiente_base, -2) === 'pe' && $contador === 2) {
                $nombre_ambiente_generado .= "-" . $contador;
            } else {
                $nombre_ambiente_generado .= $contador;
            }
        }

        $resultado = $database->update("TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP",
            [
                "ID_STATUS_CANDIDATO" => $ID_STATUS_NUEVO
            ],
            [
                "ID" => $ID_CANDIDATO,
                "ID_INSTANCIA" => $INSTANCIA
            ]
        );

        if ($database->error()[2]) {
            $error_info = $database->error();
            $codigo_error = $error_info[1];
            $mensaje_error = "Error al actualizar TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP: " . $error_info[2];
            return false;
        }

        $updateDataColab = [
            "MOTIVO" => null, 
            "AMBIENTE" => $nombre_ambiente_generado,
            "RESTRINGIDO" => null 
        ];

        if ($ID_STATUS_NUEVO == 9) {
            $updateDataColab["PROCESO"] = null;
        }
        
        $resultado_colab = $database->update("TBL_NUBIRA_TALENTO_COLABORADORES",
            $updateDataColab,
            [
                "ID_CANDIDATO" => $ID_CANDIDATO
            ]
        );
        
        if ($database->error()[2]) {
            $error_info = $database->error();
            $codigo_error = $error_info[1];
            $mensaje_error = "Error al actualizar TBL_NUBIRA_TALENTO_COLABORADORES: " . $error_info[2];
            return false;
        }
        
        return true;

    }, true, $codigo_error, $mensaje_error, $INSTANCIA);

    if($respuesta)
    {
        $response = ["response"=>"success", "message"=>"Candidato restaurado exitosamente."];
    }
    else
    {
        $response = ["response"=>"error", "message"=>"Hubo un problema interno.<br> Código: <strong>".
                        $codigo_error."</strong> <br>Mensaje: ".$mensaje_error];
    }
    
    print_r(json_encode($response));

}, $entidad."_put_restaurar_candidato");


// =============== INICIAR OFF-BOARDING (STATUS 10) ==================
$router->map('PUT', "$entidad/iniciar_offboarding/", function(){
    global $database, $INSTANCIA;

    $codigo_error = "";
    $mensaje_error = "";
    
    $ID_CANDIDATO = $_REQUEST['ID'] ?? null;

    if (!$ID_CANDIDATO) {
        echo json_encode(["response" => "error", "message" => "Falta ID_CANDIDATO."]);
        return;
    }

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $INSTANCIA, $ID_CANDIDATO) 
    {
        $resultado = $database->update("TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP",
            [
                "ID_STATUS_CANDIDATO" => "10" // Status 10 = Off-Boarding
            ],
            [
                "ID" => $ID_CANDIDATO,
                "ID_INSTANCIA" => $INSTANCIA
            ]
        );

        if ($database->error()[2])
        {
            $error_info = $database->error();
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        return true;
    }, true, $codigo_error, $mensaje_error, $INSTANCIA);


    if($respuesta)
    {
        $response = ["response"=>"success", "title" => "¡Proceso de Off-boarding iniciado!", 
                     "message"=>"El colaborador fue actualizado con éxito."];
        print_r(json_encode($response));
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡No logramos actualizar al colaborador!", 
                     "message"=>"Hubo un problema interno.<br> Código: <strong>".
                     $codigo_error."</strong> <br>Mensaje: ".$mensaje_error];
        print_r(json_encode($response));
    }

}, $entidad."_put_iniciar_offboarding");
?>