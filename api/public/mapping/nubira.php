<?php

$entidad = "public/nubira";

// ================ INSERT CANDIDATO INTERNSHIP ================== 
$router->map("POST", "$entidad/candidato/", function () {
    global $INSTANCIA, $database, $USUARIO;

    $candidato = file_get_contents('php://input');
    $candidato = json_decode($candidato, true);

    if ($candidato) {
    // Verificación de existencia de candidato con límite de 30 días
    $existencia_candidato = $database->select(
        "TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP",
        ["ID", "FECHA_CREACION"],
        ["AND" => [
            "OR" => [
                "EMAIL" => $candidato["EMAIL"],
                "CELULAR" => $candidato["CELULAR"]
            ],
            "FECHA_CREACION[>]" => date('Y-m-d H:i:s', strtotime('-30 days'))
        ]]
    );

    // Verificación de errores en la consulta
    if ($database->error()[2]) {
        echo "Error en la consulta de existencia: " . $database->error()[2] . "\n";
    }

    if (!empty($existencia_candidato)) {
        $ultimo_registro = $existencia_candidato[0];
        $fecha_ultimo = new DateTime($ultimo_registro['FECHA_CREACION']);
        $fecha_actual = new DateTime();
        $diferencia = $fecha_actual->diff($fecha_ultimo);
        $dias_restantes = 30 - $diferencia->days;
        
        $response = ["response" => "error", "title" => "¡Ya te encuentras inscrito!", 
                     "message" => "Ya te encuentras inscrito en la convocatoria. <br><br>Si requieres inscribirte nuevamente escríbenos vía WhatsApp a <a href='https://wa.me/525574832293' target='_blank' style='color: #25D366; font-weight: bold;'>+52 55 7483 2293</a>"];
        print_r(json_encode($response));
        return;
    }
        $respuesta= $database->action(function ($database) use (&$INSTANCIA, &$candidato, &$id_nuevo, &$codigo_error, &$mensaje_error, &$USUARIO) 
        {

            $database->insert(
                "TBL_NUBIRA_TALENTO_CANDIDATO_INTERNSHIP",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_UNIVERSIDAD" => $candidato["ID_UNIVERSIDAD"],
                    "ID_ESTADO" => ($candidato["PAIS_ORIGEN"] === 'mexico') ? $candidato["ID_ESTADO"] : null,
                    "ID_ROL" => $candidato["ID_ROL"],
                    "NOMBRE" => $candidato["NOMBRE"],
                    "EDAD" => $candidato["EDAD"],
                    "FECHA_NACIMIENTO" => $candidato["FECHA_NACIMIENTO"],
                    "EMAIL" => $candidato["EMAIL"],
                    "CARRERA" => $candidato["CARRERA"],
                    "CELULAR" => $candidato["CELULAR"],
                    "PAIS_ORIGEN" => $candidato["PAIS_ORIGEN"],
                    "PAIS_OTRO" => $candidato["PAIS_OTRO"],
                    "CIUDAD_OTRO" => $candidato["CIUDAD_OTRO"],
                    "MOTIVOS_PARTICIPACION" => $candidato["MOTIVOS_PARTICIPACION"],
                    "MOTIVO" => $candidato["MOTIVO"],
                    "FUENTE_DE_REFERENCIA" => $candidato["FUENTE_DE_REFERENCIA"],
                    "AVISO" => $candidato["AVISO"]
                    
                ]
            );

            $id_nuevo = $database->id();

            $error_info = $database->error();

            if ($error_info[2]) 
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
            foreach ($candidato["TECNOLOGIAS"] as $key => $value) 
            {
                $database->insert(
                    "TBL_NUBIRA_TALENTO_CANDIDATO_TECNOLOGIA",
                    [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_CANDIDATO" => $id_nuevo,
                        "ID_TECNOLOGIA" => $value,
                        "USUARIO_CREACION" => $USUARIO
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
    } 
    else {
        $codigo_error = "INT-001";
        $mensaje_error = "No se ha enviado un formato JSON valido.";
        $respuesta = false;
    }

    if($respuesta)
    {
        $response = ["response"=>"success", "title" => "¡Registro de candidato exitoso!", 
                    "message"=>"Los datos han sido registrados exitosamente. Próximamente nos comunicaremos contigo. ¡Gracias!"];
        $response["last"] = $database->last();        
        print_r(json_encode($response));
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡Se ha producido un problema al intentar guardar la información del candidato.!", 
                    "message"=>"Hubo un problema interno al intentar guardar los datos del candidato.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Puede comunicarse con el administrador y volver a intentar cargar la página..</strong>"];
        $response["last"] = $database->last();
        print_r(json_encode($response));
    }
}, $entidad . "_insert_candidato");

// ================ GET ALL TALENTO ROLES ================
$router->map( 'GET', "$entidad/talento_roles/", function(){
    global $database, $INSTANCIA;


    $talento_roles = $database->select( "TBL_NUBIRA_TALENTO_ROLES", 
                                        [
                                            "TBL_NUBIRA_TALENTO_ROLES.ID",
                                            "TBL_NUBIRA_TALENTO_ROLES.NOMBRE"
                                        ],
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA
                                        ]

    );        

    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] = $talento_roles;
    }
    else
    {
        $response = [
                        "response"=>"error",
                        "title" => "¡TABLA NO ENCONTRADA!", 
                        "message"=>"No se pudo obtener la lista de los roles existentes  .<br> Código de error: <strong>".
                                    $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                    " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"
                    ];
    }
    

    print_r(json_encode($response));

}, $entidad."_get_talento_roles");	

// ================ GET ALL TALENTO UNIVERSIDADES ================
$router->map( 'GET', "$entidad/talento_universidades/", function(){
    global $database, $INSTANCIA;


    $talento_universidades = $database->select( "TBL_NUBIRA_TALENTO_UNIVERSIDADES",
                                                [
                                                    "TBL_NUBIRA_TALENTO_UNIVERSIDADES.ID",
                                                    "TBL_NUBIRA_TALENTO_UNIVERSIDADES.NOMBRE"
                                                ],
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA
                                                ]

    );        

    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] = $talento_universidades;
    }
    else
    {
        $response = [
                        "response"=>"error",
                        "title" => "¡TABLA NO ENCONTRADA!", 
                        "message"=>"No se pudo obtener la lista de las universiades existentes.<br> Código de error: <strong>".
                                    $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                    " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"
                    ];
    }
    

    print_r(json_encode($response));

}, $entidad."_get_talento_universidades");	

// ================ GET ALL TALENTO ESTADOS ================
$router->map( 'GET', "$entidad/talento_estados/", function(){
    global $database, $INSTANCIA;


    $talento_estados = $database->select( "TBL_NUBIRA_TALENTO_ESTADOS",
                                            [
                                                "TBL_NUBIRA_TALENTO_ESTADOS.ID",
                                                "TBL_NUBIRA_TALENTO_ESTADOS.NOMBRE"
                                            ],
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA
                                            ]

    );        

    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] = $talento_estados;
    }
     else
    {
        $response = [
                        "response"=>"error",
                        "title" => "¡TABLA NO ENCONTRADA!", 
                        "message"=>"No se pudo obtener la lista de los estado de residencia existentes.<br> Código de error: <strong>".
                                    $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                    " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"
                    ];
    }
    

    print_r(json_encode($response));

}, $entidad."_get_talento_estados");

// ================ GET ALL TALENTO TECNOLOGIAS ================
$router->map( 'GET', "$entidad/talento_tecnologias/", function(){
    global $database, $INSTANCIA;


    $talento_estados = $database->select( "TBL_NUBIRA_TALENTO_TECNOLOGIAS",
                                            [
                                                "TBL_NUBIRA_TALENTO_TECNOLOGIAS.ID",
                                                "TBL_NUBIRA_TALENTO_TECNOLOGIAS.TECNOLOGIA"
                                            ],
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA
                                            ]

    );        

    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] = $talento_estados;
    }
     else
    {
        $response = [
                        "response"=>"error",
                        "title" => "¡TABLA NO ENCONTRADA!", 
                        "message"=>"No se pudo obtener la lista de las tecnologías existentes.<br> Código de error: <strong>".
                                    $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                    " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"
                    ];
    }

    print_r(json_encode($response));

}, $entidad."_get_talento_tecnologias");

// ================ VALIDA CERTIFICADO POR HASH ================
$router->map('GET', "$entidad/valida_certificado/", function(){
    global $database, $INSTANCIA;

    $hash = $_REQUEST["hash"];
    $codigo_error = null;
    $mensaje_error = null;

    if(!$hash)
    {
        $response = [
            "response" => "error",
            "title" => "Parámetro requerido",
            "message" => "El parámetro HASH es requerido para buscar el certificado"
        ];
        print_r(json_encode($response));
        return;
    }

    $certificado = $database->get(
        "TBL_CERTIFICADOS_VALIDACION",
        [
            "ID",
            "ID_INSTANCIA", 
            "NOMBRE_INTERN",
            "HASH_VALIDACION",
            "EQUIPO",
            "PERIODO",
            "FECHA_CREACION"
        ],
        [
            "AND" => [
                "ID_INSTANCIA" => $INSTANCIA,
                "HASH_VALIDACION" => $hash,
                "ARCHIVADO" => 0
            ]
        ]
    );

    $error_info = $database->error();
    if($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if(!$mensaje_error)
    {
        if($certificado)
        {
            $response = [
                "response" => "success",
                "title" => "Certificado encontrado",
                "message" => "El certificado ha sido localizado exitosamente",
                "data" => $certificado
            ];
        }
        else
        {
            $response = [
                "response" => "not_found",
                "title" => "Certificado no encontrado",
                "message" => "No se encontró ningún certificado con el HASH proporcionado"
            ];
        }
    }
    else
    {
        $response = [
            "response" => "error",
            "title" => "Error en la consulta",
            "message" => "No se pudo realizar la búsqueda del certificado.<br> Código de error: <strong>".
                        $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                        " <br><strong>Contacte a su administrador.</strong>"
        ];
    }

    print_r(json_encode($response));

}, $entidad."_valida_certificado");
?>