<?php

// =============== RUTA DE SERVICIOS ==================

$entidad = "private/elearning";


// ================ GET ALL CURSOS =================
	$get_elearning_cursos = new GetDBOperation("TBL_ELEARNING_CURSOS");
	$get_elearning_cursos->columns = ["ID", "IMAGEN", "NOMBRE", "DESCRIPCION", "PRECIO", "ORDEN", "PUBLICADO", "FECHA_CREACION"];
	$get_elearning_cursos->where = ["ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/cursos/", function(){
		global $get_elearning_cursos;
		$response = $get_elearning_cursos->execute();
		print_r(json_encode($response));
	}, $entidad."get_elearning_cursos");


// ================ GET SINGLE CURSO =================

	$get_elearning_curso = new GetByDBOperation("TBL_ELEARNING_CURSOS");
	$get_elearning_curso->columns = ["ID", "IMAGEN", "NOMBRE", "DESCRIPCION", "PRECIO", "ORDEN", "PUBLICADO", "FECHA_CREACION"];
	$get_elearning_curso->where = ["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/curso/", function(){
		global $get_elearning_curso;
		$response = $get_elearning_curso->execute();
		print_r(json_encode($response));
	}, $entidad."_get_elearning_curso");


// ================ INSERT CURSO =================

	$insert_elearning_curso = new InsertDBOperation("TBL_ELEARNING_CURSOS", ["IMAGEN", "NOMBRE", "DESCRIPCION", "PRECIO", "ORDEN", "PUBLICADO"]);
	$insert_elearning_curso->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$router->map( 'POST', "$entidad/curso/", function(){
		global $insert_elearning_curso, $database, $INSTANCIA;
		$response = $insert_elearning_curso->execute();
		print_r(json_encode($response));
	}, $entidad."_insertelearning_curso");

// ================ UPDATE CURSO =================

	$update_elearning_curso = new UpdateDBOperation("TBL_ELEARNING_CURSOS",  ["IMAGEN", "NOMBRE", "DESCRIPCION", "PRECIO", "ORDEN", "PUBLICADO"], "ID");
	$router->map( 'PUT', "$entidad/curso/", function(){
		global $update_elearning_curso;
		$response = $update_elearning_curso->execute();
		print_r(json_encode($response));
	}, $entidad."_updateelearning_curso");


// ================ GET CLASES GROUP BY MODULO =================
	$get_clases_by_modulo = new GetGroupByDBOperation("TBL_ELEARNING_CLASES", "ID_MODULO");
	$get_clases_by_modulo->columns = ["TBL_ELEARNING_CLASES.ID(ID_CLASE)", "TBL_ELEARNING_CLASES.NOMBRE(NOMBRE_CLASE)", "TBL_ELEARNING_MODULOS.ID(ID_MODULO)", "TBL_ELEARNING_MODULOS.NOMBRE(NOMBRE_MODULO)"];
	$get_clases_by_modulo->join = ["[<]TBL_ELEARNING_MODULOS" => ["ID_MODULO" => "ID"]];
	$get_clases_by_modulo->where = ["AND"=>["ID_INSTANCIA"=>$INSTANCIA, "ID_CURSO"=>$_REQUEST["curso"]]];
	$router->map( 'GET', "$entidad/clases_by_modulo/", function(){
		global $get_clases_by_modulo;
		$response = $get_clases_by_modulo->execute();
		print_r(json_encode($response));
	}, $entidad."_get_clases_by_modulo");

// ================ GET ALL SUPERVISORES  =================
$router->map('GET', "$entidad/supervisores/", function() {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $objeto = null;
    $total_supervisores = 0;

    $query     = isset($_REQUEST['query']) ? trim($_REQUEST['query']) : "";
    $estado    = isset($_REQUEST['estado']) ? $_REQUEST['estado'] : null;
    $instituto = isset($_REQUEST['instituto']) ? trim($_REQUEST['instituto']) : "";
    $pagina    = isset($_REQUEST['page']) ? max(1, intval($_REQUEST['page'])) : 1;
    $pageSize  = isset($_REQUEST['pageSize']) ? intval($_REQUEST['pageSize']) : 25;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, &$objeto, &$total_supervisores, $query, $estado, $instituto, $pagina, $pageSize, $INSTANCIA
    ) {
        $select = "TBL_ELEARNING_SUPERVISORES(U)";
        $columns = [
            "U.ID",
            "U.NOMBRE",
            "U.APELLIDOS",
            "U.CORREO",
            "U.TELEFONO",
            "U.INSTITUTO",
            "U.ACTIVO"
        ];

        $where = [
            "U.ID_INSTANCIA" => $INSTANCIA
        ];

        if ($query !== "") {
            $where["OR"] = [
                "U.NOMBRE[~]"    => $query,
                "U.CORREO[~]"    => $query,
                "U.INSTITUTO[~]" => $query
            ];
        }

        if ($estado !== "" && $estado !== null) {
            $where["U.ACTIVO"] = intval($estado);
        }

        if ($instituto !== "") {
            $where["U.INSTITUTO[~]"] = $instituto;
        }

        $total_supervisores = $database->count($select, "U.ID", $where);

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error  = "BD-COUNT-SUPERVISORES | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error    = "CONSULTA SQL";
            return false;
        }

        $offset = ($pagina - 1) * $pageSize;
        $where["ORDER"] = ["U.ID" => "ASC"];
        $where["LIMIT"] = [$offset, $pageSize];

        $lista_supervisores = $database->select($select, $columns, $where);

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error  = "BD-SELECT-SUPERVISORES | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error    = "CONSULTA SQL";
            return false;
        }

        $objeto = [
            "lista_supervisores" => $lista_supervisores,
            "total_supervisores" => $total_supervisores
        ];

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
            "response" => "success",
            "title" => "¡Datos obtenidos correctamente!",
            "message" => "Se han obtenido los datos correctamente",
            "data" => $objeto
        ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
            [
                "ID_INSTANCIA"      => $INSTANCIA,
                "TIPO"              => $tipo_error,
                "CODIGO"            => $codigo_error,
                "DESCRIPCION"       => $mensaje_error,
                "RUTA_SERVICIO"     => "GET::/supervisores/",
                "UBICACION_ARCHIVO" => "supervisores_get.php",
                "USUARIO_INCIDENCIA" => $USUARIO
            ]);

            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error  = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $id_error = $database->id();
            return true;
        }, true);

        if($respuesta_log_errores)
        {
            $response = [
                "response" => "error",
                "title"    => "No se pudo obtener la información",
                "message"  => "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
            ];
        }
        else
        {
            $response = [
                "response" => "error",
                "title"    => "Error inesperado",
                "message"  => "No se pudo obtener la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        }
    }

    print_r(json_encode($response));
}, $entidad . "_supervisores_get");

// ================ PUT BAJA SUPERVISOR =================
$router->map('PUT', "$entidad/supervisores/baja/", function(){
	global $database, $INSTANCIA, $USUARIO;

	$codigo_error = null;
	$mensaje_error = null;
	$tipo_error = null;
	$objeto = null;
	
	$data = json_decode(file_get_contents("php://input"), true);
	$id_supervisor = $data["ID_SUPERVISOR"];

	$respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO,$id_supervisor)
	{
		$supervisor = $database->get("TBL_ELEARNING_SUPERVISORES", "*",
												[
													"ID" => $id_supervisor,
													"ID_INSTANCIA" => $INSTANCIA,
												]
		);


		if(!$supervisor)
		{
			$codigo_error  = "NO-EXISTE";
			$mensaje_error = "No se encontró el supervisor.";
			$tipo_error    = "VALIDACIÓN";
			return false;
		}

		$email = $supervisor["CORREO"];

		$database->update("TBL_ELEARNING_SUPERVISORES",
						  [
							 "ACTIVO"               => 0,
							 "FECHA_ACTUALIZACION"  => date("Y-m-d H:i:s"),
							 "USUARIO_ACTUALIZACION"=> $USUARIO
						  ],
						  [
							 "ID"           => $id_supervisor,
							 "ID_INSTANCIA" => $INSTANCIA
						  ]
						);

		$error_info = $database->error();
		if ($error_info[2])
		{
		   $codigo_error = "BD-UPDATE-SUPERVISOR | ".$error_info[1];
		   $mensaje_error = $error_info[2];
		   $tipo_error = "CONSULTA SQL";
		   return false;
		}


		$usuario = $database->get("TBL_SUPERADMIN_USUARIOS", "*",
								  [
									 "EMAIL" => $email
								  ]
							 );

		if($usuario)
		{
			$database->update("TBL_SUPERADMIN_USUARIOS",
							  [
								 "ACTIVO"               => 0,
								 "FECHA_ACTUALIZACION"  => date("Y-m-d H:i:s"),
								 "USUARIO_ACTUALIZACION"=> $USUARIO
							  ],
							  [
								 "ID" => $usuario["ID"]
							  ]
							);

		$error_info = $database->error();
			if($error_info[2])
			{
				$codigo_error  = "BD-UPDATE-SUPERADMIN | ".$error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error    = "CONSULTA SQL";
				return false;
			}
		}

		return true;
	}, true);



	if(!$mensaje_error)
	{
		$response = [
						"response" => "success",
						"title" => "¡Supervisor dado de baja!",
						"message" => "El supervisor y su usuario (si existía) fueron archivados correctamente.",
						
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
									"RUTA_SERVICIO" => "PUT::/supervisores/baja/",
									"UBICACION_ARCHIVO" => "supervisores_baja.php",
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
							"title" =>  "No se pudo actualizar la información",
							"message" => "Ocurrió un error<br><br> <b> Número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
						];
		}
		else
		{
			$response = [
							"response" => "error",
							"title" => "Error al actualizar",
							"message" => "No se pudo obtener la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Error </strong>"
						];
		}
	}

	print_r(json_encode($response));
}, $entidad."_supervisores_baja");


// ================ GET SINGLE SUPERVISOR  =================
$get_supervisor = new GetDBOperation("TBL_ELEARNING_SUPERVISORES");
$get_supervisor->columns = "*";
$get_supervisor->where = (isset($_REQUEST["ID_SUPERVISOR"])) ? ["AND"=>["ID_INSTANCIA"=>$INSTANCIA, "ID"=>$_REQUEST["ID_SUPERVISOR"]]] : ["AND"=>["ID_INSTANCIA"=>$INSTANCIA, "CORREO"=>$_REQUEST["EMAIL"]]];
$router->map( 'GET', "$entidad/supervisor/", function(){
	global $get_supervisor;
	$response = $get_supervisor->execute();
	print_r(json_encode($response));
}, $entidad."_get_single_supervisor");

// ================ GET ALL ALUMNOS  =================
$router->map('GET', "$entidad/alumnos/", function() {

    global $database, $INSTANCIA, $USUARIO;

    $query     = isset($_REQUEST['query']) ? trim($_REQUEST['query']) : "";
    $estado    = isset($_REQUEST['estado_publico']) ? trim($_REQUEST['estado_publico']) : "";
    $sexo      = isset($_REQUEST['sexo']) ? trim($_REQUEST['sexo']) : "";
    $cupon     = isset($_REQUEST['cupon']) ? trim($_REQUEST['cupon']) : "";

    $pagina    = isset($_REQUEST['page']) ? max(1, intval($_REQUEST['page'])) : 1;
    $pageSize  = isset($_REQUEST['pageSize']) ? intval($_REQUEST['pageSize']) : 25;

    $codigo_error  = null;
    $mensaje_error = null;
    $tipo_error    = null;
    $objeto        = null;
    $id_error      = 0;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$objeto, $query, $estado, $sexo, $cupon, $pagina, $pageSize )
    {
        $select = "TBL_ELEARNING_USUARIOS_PUBLICOS(U)";

        $join = [
            "[>]TBL_WEBINARS_USUARIOS(W)" => ["U.ID_USUARIO_PUBLICO" => "ID_USUARIO_PUBLICO"],
            "[>]TBL_WEBINARS_PAGO(P)"     => ["W.ID" => "ID_USUARIO"]
        ];

        $columns = [
            "U.ID",
            "U.NOMBRE",
            "U.EMAIL",
            "U.TELEFONO",
            "U.SEXO",
            "U.ESTADO",
            "U.FECHA_NACIMIENTO",
            "U.INSTITUTO",
            "U.GRADO_ESTUDIOS",
            "P.CUPON",
            "P.ARCHIVADO(ESTATUS_PAGO)"
        ];

        $where = [
            "U.ID_INSTANCIA" => $INSTANCIA,
            "P.STATUS"       => "pagada",
            "P.ARCHIVADO"    => 0
        ];

        if ($query !== "") {
            $where["OR"] = [
                "U.NOMBRE[~]"   => $query,
                "U.EMAIL[~]"    => $query,
                "U.TELEFONO[~]" => $query
            ];
        }

        if ($cupon !== "") {
            $where["P.CUPON[~]"] = $cupon;
        }

        if ($estado !== "") {
            $where["U.ESTADO"] = $estado;
        }

        if ($sexo !== "") {
            $where["U.SEXO"] = $sexo;
        }

        $count_query = $database->select(
            $select,
            $join,
            "U.ID",
            array_merge($where, ["GROUP" => "U.ID"])
        );

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error  = "BD-COUNT-ALUMNOS | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error    = "CONSULTA SQL";
            return false;
        }

        $total_alumnos = count($count_query);

        $offset = ($pagina - 1) * $pageSize;

        $where["GROUP"] = "U.ID";
        $where["ORDER"] = ["U.ID" => "ASC"];
        $where["LIMIT"] = [$offset, $pageSize];

        $lista_alumnos = $database->select($select, $join, $columns, $where);

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error  = "BD-SELECT-ALUMNOS | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error    = "CONSULTA SQL";
            return false;
        }

        $objeto = [
            "lista_alumnos" => $lista_alumnos,
            "total_alumnos" => intval($total_alumnos),
            "pagina"        => $pagina,
            "pageSize"      => $pageSize
        ];

        return true;
    }, true);

    if (!$mensaje_error)
    {
        $response = [
            "response" => "success",
			"title" => "¡Datos obtenidos correctamente!",
            "message" => "Se han obtenido los datos correctamente",
            "data"     => $objeto
        ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, $codigo_error, $mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
                "ID_INSTANCIA"      => $INSTANCIA,
                "TIPO"              => $tipo_error,
                "CODIGO"            => $codigo_error,
                "DESCRIPCION"       => $mensaje_error,
                "RUTA_SERVICIO"     => "GET::/alumnos/",
                "UBICACION_ARCHIVO" => "alumnos_get.php",
                "USUARIO_INCIDENCIA"=> $USUARIO
            ]);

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

        if($respuesta_log_errores)
        {
            $response = [
                "response" => "error",
                "title"    => "No se pudo obtener la información",
                "message"  => "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
            ];
        }
        else
        {
            $response = [
                "response" => "error",
                "title"    => "Error inesperado",
                "message"  => "No se pudo obtener la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        }
    }

    print_r(json_encode($response));
}, $entidad . "_get_all_alumnos");


$router->map("GET", "$entidad/validar/usuario/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $nombre = isset($_REQUEST["nombre"]) ? trim($_REQUEST["nombre"]) : "";
    $apellidos = isset($_REQUEST["apellidos"]) ? trim($_REQUEST["apellidos"]) : "";

    if(empty($nombre) || empty($apellidos))
    {
        $response = [
            "response" => "success",
            "existe" => false,
            "sugerencias" => []
        ];
        print_r(json_encode($response));
        return;
    }

    $usuario_completo = $nombre . " " . $apellidos;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $usuario_completo, $nombre, $apellidos, &$existe, &$sugerencias)
    {
        $existe = $database->has("TBL_SUPERADMIN_USUARIOS",
                                    [
                                        "USUARIO" => $usuario_completo
                                    ]
        );

        $sugerencias = [];
        if($existe)
        {
            $anio_actual = date("Y");
            $sugerencias = [
                $nombre . " " . $apellidos . " 1",
                $nombre . " " . $apellidos . " 2",
                $nombre . " " . $apellidos . " " . $anio_actual,
                $nombre . " " . $apellidos . " " . substr($anio_actual, -2),
                $nombre . " " . $apellidos . " " . date("m") . $anio_actual
            ];

            for($i = 0; $i < count($sugerencias); $i++)
            {
                $sugerencia_existe = $database->has("TBL_SUPERADMIN_USUARIOS",
                                                    [
                                                        "USUARIO" => $sugerencias[$i]
                                                    ]
                );
                if($sugerencia_existe)
                {
                    unset($sugerencias[$i]);
                }
            }
            $sugerencias = array_values($sugerencias);
        }

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
            "response" => "success",
            "existe" => $existe,
            "sugerencias" => $sugerencias
        ];
    }
    else
    {
        $response = [
            "response" => "error",
            "existe" => false,
            "sugerencias" => []
        ];
    }

    print_r(json_encode($response));
}, $entidad . "_validar_usuario");


$router->map("POST", "$entidad/insertar/supervisor/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_supervisor = file_get_contents("php://input");
    $insert_supervisor = json_decode($json_supervisor, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$insert_supervisor, &$other_returns)
    {
        if(!isset($insert_supervisor["NOMBRE"]))
        {
            $codigo_error = "ERR-000000000 | Falta campo NOMBRE";
            $mensaje_error = "El endpoint requiere el campo NOMBRE";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if(!isset($insert_supervisor["APELLIDOS"]))
        {
            $codigo_error = "ERR-000000000 | Falta campo APELLIDOS";
            $mensaje_error = "El endpoint requiere el campo APELLIDOS";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if(!isset($insert_supervisor["TELEFONO"]))
        {
            $codigo_error = "ERR-000000000 | Falta campo TELEFONO";
            $mensaje_error = "El endpoint requiere el campo TELEFONO";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if(!isset($insert_supervisor["CORREO"]))
        {
            $codigo_error = "ERR-000000000 | Falta campo CORREO";
            $mensaje_error = "El endpoint requiere el campo CORREO";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if(!isset($insert_supervisor["INSTITUTO"]))
        {
            $codigo_error = "ERR-000000000 | Falta campo INSTITUTO";
            $mensaje_error = "El endpoint requiere el campo INSTITUTO";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $supervisor_existente = $database->get("TBL_ELEARNING_SUPERVISORES", "*",
                                                [
                                                    "CORREO" => $insert_supervisor["CORREO"],
                                                    "ACTIVO" => 1
                                                ]
        );

        if($supervisor_existente)
        {
            $codigo_error = "ERR-000000000 | Supervisor duplicado";
            $mensaje_error = "Ya existe un supervisor con este correo";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $insert_supervisor["ID_INSTANCIA"] = $INSTANCIA;
        $insert_supervisor["USUARIO_CREACION"] = $USUARIO;

        $data_insert = $database->insert("TBL_ELEARNING_SUPERVISORES", [
            "ID_INSTANCIA" => $INSTANCIA,
            "NOMBRE" => $insert_supervisor["NOMBRE"],
            "APELLIDOS" => $insert_supervisor["APELLIDOS"],
            "TELEFONO" => $insert_supervisor["TELEFONO"],
            "CORREO" => $insert_supervisor["CORREO"],
            "INSTITUTO" => $insert_supervisor["INSTITUTO"],
            "USUARIO_CREACION" => $USUARIO
        ]);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000000 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $id_supervisor = $database->id();

        $existe_usuario_panel = $database->has("TBL_SUPERADMIN_USUARIOS",
                                                [
                                                    "USUARIO" => $insert_supervisor["NOMBRE"] . " " . $insert_supervisor["APELLIDOS"]
                                                ]
        );

        if($existe_usuario_panel)
        {
            $codigo_error = "ERR-000000000 | Usuario duplicado";
            $mensaje_error = "El usuario ya existe en panel";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data_insert_usuario = $database->insert("TBL_SUPERADMIN_USUARIOS", [
            "NOMBRE" => $insert_supervisor["NOMBRE"] . " " . $insert_supervisor["APELLIDOS"],
            "USUARIO" => $insert_supervisor["NOMBRE"] . " " . $insert_supervisor["APELLIDOS"],
            "TELEFONO" => $insert_supervisor["TELEFONO"],
            "EMAIL" => $insert_supervisor["CORREO"],
            "USUARIO_CREACION" => $USUARIO
        ]);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000000 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $id_usuario_panel = $database->id();

        $data_insert_instancia_usuario = $database->insert("TBL_SUPERADMIN_INSTANCIA_USUARIO", [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID_USUARIO" => $id_usuario_panel,
            "USUARIO_CREACION" => $USUARIO
        ]);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000000 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        if(isset($insert_supervisor["ALUMNOS"]) && !empty($insert_supervisor["ALUMNOS"]))
        {
            foreach($insert_supervisor["ALUMNOS"] as $alumno)
            {
                $data_insert_alumno = $database->insert("TBL_ELEARNING_SUPERVISORES_ALUMNOS", [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_SUPERVISOR" => $id_supervisor,
                    "ID_USUARIO" => $alumno,
                    "USUARIO_CREACION" => $USUARIO
                ]);

                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = "BD-000000000 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    $other_returns["query"] = $database->last();
                    return false;
                }
            }
        }

        $modulo = $database->get("TBL_SUPERADMIN_MODULOS", "ID",
                                [
                                    "KEY" => "supervisor"
                                ]
        );

        if(!$modulo)
        {
            $codigo_error = "ERR-000000000 | Módulo no encontrado";
            $mensaje_error = "No se encontró el módulo con KEY 'supervisor'";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data_insert_modulo = $database->insert("TBL_SUPERADMIN_INSTANCIA_USUARIO_MODULO", [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID_USUARIO" => $id_usuario_panel,
            "ID_MODULO" => $modulo,
            "USUARIO_CREACION" => $USUARIO
        ]);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000000 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $vista = $database->get("TBL_SUPERADMIN_VISTAS", "ID",
                                [
                                    "SCRIPT" => "supervisor-alumnos"
                                ]
        );

        if(!$vista)
        {
            $codigo_error = "ERR-000000000 | Vista no encontrada";
            $mensaje_error = "No se encontró la vista con SCRIPT 'supervisor-alumnos'";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data_insert_vista = $database->insert("TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA", [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID_USUARIO" => $id_usuario_panel,
            "ID_VISTA" => $vista,
            "USUARIO_CREACION" => $USUARIO
        ]);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000000 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $other_returns["count"] = $data_insert->rowCount();
        $other_returns["inserted"] = $insert_supervisor;
        $other_returns["id_supervisor"] = $id_supervisor;

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $email_enviado = false;
        $mensaje_email = "";

        if(isset($insert_supervisor["CORREO"]) && !empty($insert_supervisor["CORREO"]))
        {
            try
            {
                global $mailjet, $mailjet_resources, $global_clevercloudpath;

                if(isset($mailjet) && isset($mailjet_resources) && isset($global_clevercloudpath))
                {
                    date_default_timezone_set('America/Mexico_City');
                    $hora_actual = date('Y-m-d H:i:s');
                    $token_timeout = date('Y-m-d H:i:s', strtotime($hora_actual . ' + 20 minutes'));

                    $email_token = md5($insert_supervisor["CORREO"] . microtime());

                    $r_update = $database->update("TBL_SUPERADMIN_USUARIOS",
                        ["TOKEN" => $email_token, "TOKEN_TIMEOUT" => $token_timeout],
                        ["EMAIL" => $insert_supervisor["CORREO"]]
                    );

                    $nombre_usuario = $insert_supervisor["NOMBRE"] . " " . $insert_supervisor["APELLIDOS"];

                    $str_from_name = "Clever Cloud";
                    $str_from_email = "no-responder@clevercloudapp.com";
                    $str_asunto = "Clever Cloud - Restablece tu contraseña";
                    $template_id = 4527512;
                    $url_link = $global_clevercloudpath . "/login/nuevo-password.php?t=" . $email_token;

                    $additional_variables = [
                        "name" => $nombre_usuario,
                        "link" => $url_link,
                    ];

                    $body = [
                        'Messages' => [
                            [
                                'From' => [
                                    'Email' => $str_from_email,
                                    'Name' => $str_from_name,
                                ],
                                'To' => [
                                    [
                                        'Email' => $insert_supervisor["CORREO"],
                                        'Name' => $nombre_usuario
                                    ]
                                ],
                                'TemplateID' => $template_id,
                                'TemplateLanguage' => true,
                                'Subject' => $str_asunto,
                                'Variables' => $additional_variables
                            ]
                        ]
                    ];

                    $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
                    $email_enviado = true;
                    $mensaje_email = "Correo de restablecimiento de contraseña enviado correctamente";
                }
                else
                {
                    $mensaje_email = "No se pudo enviar el correo (servicio de correo no disponible)";
                }
            }
            catch(Exception $e)
            {
                $mensaje_email = "Error al enviar correo: " . $e->getMessage();
            }
        }

        $response = [
                        "response" => "success",
                        "title" => "¡Datos actualizados correctamente!",
                        "message" => "Se ha(n) insertado ".$other_returns["count"]." registro(s)" . ($email_enviado ? ". " . $mensaje_email : ""),
                        "data" => $other_returns,
                        "email_enviado" => $email_enviado,
                        "mensaje_email" => $mensaje_email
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
                                    "RUTA_SERVICIO" => "POST::/insertar/supervisor/",
                                    "UBICACION_ARCHIVO" => "elearning.php",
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
                            "title" =>  "No se pudo guardar la información",
                            "message" => "No se pudo guardar la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudo guardar la información",
                            "message" => "No se pudo guardar la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_insertar_supervisor");




// ================ GET ALL ALUMNOS ASIGNADOS A UN SUPERVISOR  =================
$router->map( 'GET', "$entidad/supervisor/alumnos/", function(){
	global $database, $INSTANCIA, $USUARIO;

	$codigo_error = "";
	$mensaje_error = "";
	$data=[];
	
	if ($_REQUEST["ID_SUPERVISOR"] == null && !is_numeric($_REQUEST["ID_SUPERVISOR"]) && $_REQUEST["EMAIL"] == null ) {
		$response = ["response" => "error", "error" => "No se ha enviado la informacion del supervisor"];
		print_r(json_encode($response));
		die();
	}
	if(isset($_REQUEST["EMAIL"])){
		$alumnos = $database->get('TBL_ELEARNING_SUPERVISORES', 
			'*',
			[
				'AND' =>[
					'CORREO' => $_REQUEST["EMAIL"],
					'ID_INSTANCIA' => $INSTANCIA,
					'ACTIVO' => 1
				],
			]
		);
	}
	$id_supervisor = (isset($_REQUEST["EMAIL"])) ? $alumnos["ID"] : $_REQUEST["ID_SUPERVISOR"];
	$respuesta = $database->action(function($database) use (&$codigo_error,&$mensaje_error,&$data, &$id_supervisor,$INSTANCIA){
			$alumnos = $database->select('TBL_ELEARNING_SUPERVISORES_ALUMNOS', 
				[
					"[><]TBL_ELEARNING_USUARIOS_PUBLICOS" => ["ID_USUARIO" => "ID"],
					"[><]TBL_WEBINARS_USUARIOS" => ["TBL_ELEARNING_USUARIOS_PUBLICOS.ID_USUARIO_PUBLICO" => "ID_USUARIO_PUBLICO"]
				],
				
				[
					'TBL_ELEARNING_SUPERVISORES_ALUMNOS.ID',
					'TBL_WEBINARS_USUARIOS.ID(ID_USUARIO_PUBLICO)',
				 	'TBL_ELEARNING_SUPERVISORES_ALUMNOS.ID_INSTANCIA',
					'TBL_ELEARNING_SUPERVISORES_ALUMNOS.ID_SUPERVISOR',
					"TBL_ELEARNING_SUPERVISORES_ALUMNOS.ID_USUARIO",
					"TBL_ELEARNING_SUPERVISORES_ALUMNOS.ACTIVO",
					"TBL_ELEARNING_USUARIOS_PUBLICOS.NOMBRE",
					"TBL_ELEARNING_USUARIOS_PUBLICOS.EMAIL",
					"TBL_ELEARNING_USUARIOS_PUBLICOS.TELEFONO"
				],
				[
					'AND' =>[
						'TBL_ELEARNING_SUPERVISORES_ALUMNOS.ID_SUPERVISOR' => $id_supervisor,
						'TBL_ELEARNING_SUPERVISORES_ALUMNOS.ID_INSTANCIA' => $INSTANCIA,
						'TBL_ELEARNING_SUPERVISORES_ALUMNOS.ACTIVO' => 1
					],
				]
			);
	$error_info = $database->error();
	if($error_info[2]){
		$codigo_error = $error_info[1];
		$mensaje_error = $error_info[2];
		return false;
	}

	$data = $alumnos;
	return true;
	},true);
	if($mensaje_error == ""){
		$response["response"] ="success";
		$response["data"] = $data;
	}else{
		$response["response"] ="error";
		$response["message"] = "Error interno. <br> CÓDIGO: $codigo_error <br> MENSAJE: $mensaje_error";
	}
	print_r(json_encode($response));

}, $entidad."_buscar_supervisor_alumnos");

// ================ GET ALL ALUMNOS ASIGNADOS A UN SUPERVISOR + INFORMACION DE LAS ENTREGAS DE LOS ALUMNOS  =================
$router->map( 'GET', "$entidad/supervisor/alumnos/avances/", function(){
	global $database, $INSTANCIA, $USUARIO;

	$codigo_error = "";
	$mensaje_error = "";
	$data=[];
	
	if ($_REQUEST["ID_SUPERVISOR"] == null && !is_numeric($_REQUEST["ID_SUPERVISOR"]) && $_REQUEST["EMAIL"] == null ) {
		$response = ["response" => "error", "error" => "No se ha enviado la informacion del supervisor"];
		print_r(json_encode($response));
		die();
	}

	if(isset($_REQUEST["EMAIL"])){
		$alumnos = $database->get('TBL_ELEARNING_SUPERVISORES', 
			'*',
			[
				'AND' =>[
					'CORREO' => $_REQUEST["EMAIL"],
					'ID_INSTANCIA' => $INSTANCIA,
					'ACTIVO' => 1
				],
			]
		);
	}
	$id_supervisor = (isset($_REQUEST["EMAIL"])) ? $alumnos["ID"] : $_REQUEST["ID_SUPERVISOR"];

	$respuesta = $database->action(function($database) use (&$codigo_error,&$mensaje_error,&$data, &$id_supervisor,$INSTANCIA){
			$alumnos = $database->select('TBL_ELEARNING_SUPERVISORES_ALUMNOS', 
				[
					"[><]TBL_ELEARNING_USUARIOS_PUBLICOS" => ["ID_USUARIO" => "ID"],
					"[><]TBL_WEBINARS_USUARIOS" => ["TBL_ELEARNING_USUARIOS_PUBLICOS.ID_USUARIO_PUBLICO" => "ID_USUARIO_PUBLICO"]
				],
				
				[
					'TBL_ELEARNING_SUPERVISORES_ALUMNOS.ID',
					'TBL_WEBINARS_USUARIOS.ID(ID_USUARIO_PUBLICO)',
				 	'TBL_ELEARNING_SUPERVISORES_ALUMNOS.ID_INSTANCIA',
					'TBL_ELEARNING_SUPERVISORES_ALUMNOS.ID_SUPERVISOR',
					"TBL_ELEARNING_SUPERVISORES_ALUMNOS.ID_USUARIO",
					"TBL_ELEARNING_SUPERVISORES_ALUMNOS.ACTIVO",
					"TBL_ELEARNING_USUARIOS_PUBLICOS.ID_USUARIO_PUBLICO(ID_WEBINAR_PUBLICO)",
					"TBL_ELEARNING_USUARIOS_PUBLICOS.NOMBRE",
					"TBL_ELEARNING_USUARIOS_PUBLICOS.EMAIL",
					"TBL_ELEARNING_USUARIOS_PUBLICOS.TELEFONO",
					"TBL_ELEARNING_USUARIOS_PUBLICOS.INSTITUTO"
				],
				[
					'AND' =>[
						'TBL_ELEARNING_SUPERVISORES_ALUMNOS.ID_SUPERVISOR' => $id_supervisor,
						'TBL_ELEARNING_SUPERVISORES_ALUMNOS.ID_INSTANCIA' => $INSTANCIA,
						'TBL_ELEARNING_SUPERVISORES_ALUMNOS.ACTIVO' => 1
					],
				]
			);
			$error_info = $database->error();
			if($error_info[2]){
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
			}
			$id_curso = $_REQUEST["ID_CURSO"];
			foreach($alumnos as $key => $alumno){
				$progreso = 0;
				$total_clases = 0;
				$modulos_vistos = 0;
				$total_modulos=0;
				$total_clases_vistas = 0;
				// print_r(json_encode($alumno));
				// die();
					// -------- Obtenemos total de clases de curso -----------

				$clases = $database->select("TBL_CUSTOM_CURSOS_CLASES",
				[
					'[><]TBL_CUSTOM_CURSOS_MODULOS' => ['ID_MODULO' => 'ID']
					],
					[
						"TBL_CUSTOM_CURSOS_CLASES.ID",
						"TBL_CUSTOM_CURSOS_CLASES.ID_MODULO",
					],
					[
						"TBL_CUSTOM_CURSOS_MODULOS.ID_CURSO" => $id_curso,
						"TBL_CUSTOM_CURSOS_CLASES.ID_INSTANCIA" => $INSTANCIA,
						"TBL_CUSTOM_CURSOS_CLASES.ID_QUIZZ[!]" => NULL,
						"TBL_CUSTOM_CURSOS_CLASES.ARCHIVADO" => 0
					]
				);

				$clases_totales = $database->select("TBL_CUSTOM_CURSOS_CLASES",
				[
					'[><]TBL_CUSTOM_CURSOS_MODULOS' => ['ID_MODULO' => 'ID']
					],
					[
						"TBL_CUSTOM_CURSOS_CLASES.ID_MODULO",
						"TBL_CUSTOM_CURSOS_CLASES.ID"
					],
					[
						"TBL_CUSTOM_CURSOS_MODULOS.ID_CURSO" => $id_curso,
						"TBL_CUSTOM_CURSOS_CLASES.ID_INSTANCIA" => $INSTANCIA,
						// "TBL_CUSTOM_CURSOS_CLASES.ID_QUIZZ[!]" => NULL,
						"TBL_CUSTOM_CURSOS_CLASES.ARCHIVADO" => 0
					]
				);

				$error_info = $database->error();
				if ($error_info[2])
				{
					$codigo_error = $error_info[1];
					$mensaje_error = $error_info[2];
					return false;
				}

				$total_clases = count($clases);

				// -------------------------------------------------------

		// ------ Obtenemos ID_WEBINAR_USUARIO --------

				$id_webinar_usuario = $database->get("TBL_WEBINARS_USUARIOS",
												"*",
												[											
													"ID_USUARIO_PUBLICO" => $alumno["ID_WEBINAR_PUBLICO"],
													"ID_INSTANCIA" =>$INSTANCIA,
													"ACTUALIZADO" => 0
												]
				);

				$error_info = $database->error();
				if ($error_info[2])
				{
					$codigo_error = "ELN-0000051";
					$mensaje_error = $error_info[2];
					$tipo_error = "CONSULTA SQL";
					return false;
				}

				// -------------------------------------------------------

				$modulos = [];
					foreach ($clases_totales as $clase) {
						if (!in_array($clase['ID_MODULO'], $modulos)) {
							$id_modulo = $clase['ID_MODULO'];
							$modulos[] = $clase['ID_MODULO'];
							// $clases_modulo = array_filter($clases_totales, function($item) use ($id_modulo) {
							// 	return $item['ID_MODULO'] === $id_modulo;
							// });
							$clases_modulo = array_filter($clases_totales, function ($item) use ($id_modulo) {
        
								if ($item['ID_MODULO'] == $id_modulo) {
									$new_item = [
										"ID" => $item["ID"]
									];
									return $new_item;
								}
						
							});
							$clases_modulo = array_values($clases_modulo);
							$clases_vistas_modulo = $database->select("TBL_CUSTOM_CLASES_USUARIO",
														[
															'[><]TBL_CUSTOM_CURSOS_CLASES' => ['ID_CLASE' => 'ID'],
															'[>]TBL_CUSTOM_CURSOS_MODULOS' => ['TBL_CUSTOM_CURSOS_CLASES.ID_MODULO' => 'ID']
														],
														[
															'TBL_CUSTOM_CLASES_USUARIO.ID_CLASE(ID)',
															'TBL_CUSTOM_CURSOS_MODULOS.ID(ID_MODULO)',
														],
														[
															"TBL_CUSTOM_CURSOS_MODULOS.ID_CURSO" => $id_curso,
															"TBL_CUSTOM_CURSOS_MODULOS.ID" => $id_modulo,
															"TBL_CUSTOM_CLASES_USUARIO.ID_USUARIO" => $id_webinar_usuario["ID"],
															// "TBL_CUSTOM_CURSOS_CLASES.ID_QUIZZ[!]" => NULL,
															"TBL_CUSTOM_CLASES_USUARIO.ID_INSTANCIA" => $INSTANCIA
														]
							);
							if($clases_modulo == $clases_vistas_modulo){
								$modulos_vistos++;
							}
						}
					}
					$total_modulos = count($modulos);

				// ----- Obtenemos total de clases vistas por usuario ----

					$clases_evidencias = $database->select("TBL_CUSTOM_CURSOS_EVIDENCIAS",
									[
										'[><]TBL_CUSTOM_CURSOS_CLASES' => ['ID_CLASE' => 'ID'],
										'[>]TBL_CUSTOM_CURSOS_MODULOS' => ['TBL_CUSTOM_CURSOS_CLASES.ID_MODULO' => 'ID']
									],
									[
										'TBL_CUSTOM_CURSOS_EVIDENCIAS.ID',
										'TBL_CUSTOM_CURSOS_EVIDENCIAS.ID_CLASE'
									],
									[
										"TBL_CUSTOM_CURSOS_MODULOS.ID_CURSO" => $id_curso,
										"TBL_CUSTOM_CURSOS_EVIDENCIAS.ID_USUARIO" => $id_webinar_usuario["ID"],
										"TBL_CUSTOM_CURSOS_CLASES.ID_QUIZZ[!]" => NULL,
										"TBL_CUSTOM_CURSOS_EVIDENCIAS.ID_INSTANCIA" => $INSTANCIA
									]
					);
					$clases_vistas=[];
					foreach ($clases_evidencias as $clase) {
						if (!in_array($clase['ID_CLASE'], $clases_vistas)) {
							$clases_vistas[] = $clase['ID_CLASE'];
						}
					}

					$error_info = $database->error();
					if ($error_info[2])
					{
						$codigo_error = "ELN-0000052";
						$mensaje_error = $error_info[2];
						$tipo_error = "CONSULTA SQL";
						return false;
					}
				
					$total_clases_vistas = count($clases_vistas);

				// -------------------------------------------------------

		// -------- Obtenemos el progreso del alumno -------------

					$progreso = (intval($total_clases_vistas)/intval($total_clases))*100;
					$progreso = [
						"PORCENTAJE" => $progreso,
						"TOTAL_CLASES" => $total_clases,
						"TOTAL_MODULOS" => $total_modulos,
						"TOTAL_CLASES_VISTAS" => $total_clases_vistas,
						"TOTAL_MODULOS_VISTOS" => $modulos_vistos,
					];
					$alumnos[$key]["PROGRESO_CLASES"] = $progreso;

				// -------------------------------------------------------

			}
	

	$data = $alumnos;
	return true;
	},true);
	if($mensaje_error == ""){
		$response["response"] ="success";
		$response["data"] = $data;
	}else{
		$response["response"] ="error";
		$response["message"] = "Error interno. <br> CÓDIGO: $codigo_error <br> MENSAJE: $mensaje_error";
	}
	print_r(json_encode($response));

}, $entidad."_buscar_supervisor_alumnos_y_progreso");

// ================ PUT ALUMNOS ASIGNADOS A SUPERVISOR (AGREGAR / QUITAR ALUMNOS ASINGNADOS A SUPERVISOR)  =================
$router->map( 'PUT', "$entidad/supervisor/alumnos/", function(){
	global $database, $INSTANCIA;

	$json = file_get_contents("php://input");
	$data = json_decode($json);
	
	if (!isset($data->ALUMNOS)) {
	    $response = ["response" => "error", "error" => "No se ha enviado la lista de alumnos"];
	    print_r(json_encode($response));
	    die();
	}

	if ($data->ID_SUPERVISOR == null || !is_numeric($data->ID_SUPERVISOR)) {
		$response = ["response" => "error", "error" => "No se ha enviado el id del supervisor"];
		print_r(json_encode($response));
		die();
	}
	try{
		$database->pdo->beginTransaction();
		$archivar_alumnos = $database->update("TBL_ELEARNING_SUPERVISORES_ALUMNOS",
			[
				"ACTIVO" => 0
			],
			[
				'AND' =>[
					"ID_SUPERVISOR" => $data->ID_SUPERVISOR,
					"ID_INSTANCIA" => $INSTANCIA
					]
			]
		);
		if ($database->error()[2]) {
			throw new Exception($database->error()[2]);
		}
		foreach($data->ALUMNOS as $key => $alumno){
			$user = $database->get(
				"TBL_ELEARNING_SUPERVISORES_ALUMNOS",
				"*",
				[
					"ID_SUPERVISOR" => $data->ID_SUPERVISOR,
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_USUARIO" => $alumno
				]
			);
			if ($database->error()[2]) {
				throw new Exception($database->error()[2]);
			}
			if($user == true){
				$activar_alumnos = $database->update("TBL_ELEARNING_SUPERVISORES_ALUMNOS",
					[
						"ACTIVO" => 1
					],
					[
						'AND' =>[
							"ID_SUPERVISOR" => $data->ID_SUPERVISOR,
							"ID_USUARIO" => $alumno,
							"ID_INSTANCIA" => $INSTANCIA
							]
					]
				);
				if ($database->error()[2]) {
					throw new Exception($database->error()[2]);
				}
			}else{
				$alumno = $database->insert(
					'TBL_ELEARNING_SUPERVISORES_ALUMNOS',
					[
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_SUPERVISOR" => $data->ID_SUPERVISOR,
						"ID_USUARIO" => $alumno
					]
				);
				if ($database->error()[2]) {
					throw new Exception($database->error()[2]);
				}
			}
		}
		$database->pdo->commit();
		$response["response"] = "success";
		$response["message"] = "Supervisor actualizado, los alumnos han sido asignados exitosamente";
	}catch (Exception $e){
		$database->pdo->rollBack();
		$response["response"] = "error";
		$response["message"] = "Ocurrió un error, no se pudo actualizar al supervisor";
		$response["error"] = $e->getMessage();
	}
	
	print_r(json_encode($response));

}, $entidad."_editar_supervisor_alumnos");

// ============= GET PROGRESO CURSO BY ALUMNO ==========================
$router->map('GET', "$entidad/progreso_curso_by_alumno/", function (){
	global $database, $INSTANCIA, $USUARIO;
	$codigo_error = "";
	$mensaje_error = "";
	$tipo_error = "";

	$id_alumno = $_REQUEST["ID_ALUMNO"];
	$id_curso = $_REQUEST["ID_CURSO"];

	$progreso = 0;
	$total_clases = 0;
	$modulos_vistos = 0;
	$total_modulos=0;
	$total_clases_vistas = 0;
	$nombre_alumno = "";
	$respuesta = $database->action(function($database) use (&$INSTANCIA,  &$codigo_error, &$mensaje_error, &$tipo_error, &$id_alumno, &$id_curso, &$nombre_alumno, &$progreso, &$modulos_vistos, &$total_modulos, &$total_clases, &$total_clases_vistas)
	{
		// -------- Obtenemos total de clases de curso -----------

			$clases = $database->select("TBL_CUSTOM_CURSOS_CLASES",
				[
					'[><]TBL_CUSTOM_CURSOS_MODULOS' => ['ID_MODULO' => 'ID']
				],
				[
					"TBL_CUSTOM_CURSOS_CLASES.ID",
					"TBL_CUSTOM_CURSOS_CLASES.ID_MODULO",
				],
				["AND" => [
					"TBL_CUSTOM_CURSOS_MODULOS.ID_CURSO" => $id_curso,
					"TBL_CUSTOM_CURSOS_CLASES.ID_INSTANCIA" => $INSTANCIA,
					"TBL_CUSTOM_CURSOS_CLASES.ARCHIVADO" => 0,
					"TBL_CUSTOM_CURSOS_CLASES.ID_QUIZZ[!]" => NULL
				]]
			);

			$clases_totales = $database->select("TBL_CUSTOM_CURSOS_CLASES",
				[
					'[><]TBL_CUSTOM_CURSOS_MODULOS' => ['ID_MODULO' => 'ID']
					],
					[
						"TBL_CUSTOM_CURSOS_CLASES.ID_MODULO",
						"TBL_CUSTOM_CURSOS_CLASES.ID"
					],
					[
						"TBL_CUSTOM_CURSOS_MODULOS.ID_CURSO" => $id_curso,
						"TBL_CUSTOM_CURSOS_CLASES.ID_INSTANCIA" => $INSTANCIA,
						// "TBL_CUSTOM_CURSOS_CLASES.ID_QUIZZ[!]" => NULL,
						"TBL_CUSTOM_CURSOS_CLASES.ARCHIVADO" => 0
					]
				);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "ELN-0000052";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

			$total_clases = count($clases);

		// -------------------------------------------------------

		// ------ Obtenemos ID_WEBINAR_USUARIO --------

			$id_webinar_usuario = $database->get("TBL_WEBINARS_USUARIOS",
											"*",
											[											
												"ID_USUARIO_PUBLICO" => $id_alumno,
												"ID_INSTANCIA" =>$INSTANCIA,
												"ACTUALIZADO" => 0
											]
			);
			$nombre_alumno = ($id_webinar_usuario["APELLIDO"] != "") ? $id_webinar_usuario["NOMBRE"]. " " .$id_webinar_usuario["APELLIDO"] : $id_webinar_usuario["NOMBRE"];
			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "ELN-0000051";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

		// -------------------------------------------------------

		$modulos = [];
		foreach ($clases_totales as $clase) {
			if (!in_array($clase['ID_MODULO'], $modulos)) {
				$id_modulo = $clase['ID_MODULO'];
				$modulos[] = $clase['ID_MODULO'];
				$clases_modulo = array_filter($clases_totales, function ($item) use ($id_modulo) {

					if ($item['ID_MODULO'] == $id_modulo) {
						$new_item = [
							"ID" => $item["ID"]
						];
						return $new_item;
					}
			
				});
				$clases_modulo = array_values($clases_modulo);
				$clases_vistas_modulo = $database->select("TBL_CUSTOM_CLASES_USUARIO",
											[
												'[><]TBL_CUSTOM_CURSOS_CLASES' => ['ID_CLASE' => 'ID'],
												'[>]TBL_CUSTOM_CURSOS_MODULOS' => ['TBL_CUSTOM_CURSOS_CLASES.ID_MODULO' => 'ID']
											],
											[
												'TBL_CUSTOM_CLASES_USUARIO.ID_CLASE(ID)',
												'TBL_CUSTOM_CURSOS_MODULOS.ID(ID_MODULO)',
											],
											[
												"TBL_CUSTOM_CURSOS_MODULOS.ID_CURSO" => $id_curso,
												"TBL_CUSTOM_CURSOS_MODULOS.ID" => $id_modulo,
												"TBL_CUSTOM_CLASES_USUARIO.ID_USUARIO" => $id_webinar_usuario["ID"],
												"TBL_CUSTOM_CLASES_USUARIO.ID_INSTANCIA" => $INSTANCIA
											]
				);
				if($clases_vistas_modulo != []){
					// print_r(json_encode($clases_vistas_modulo));
					// die();

				}
				if($clases_modulo == $clases_vistas_modulo){
					$modulos_vistos++;
				}
			}
		}
			$total_modulos = count($modulos);

		// ----- Obtenemos total de clases vistas por usuario ----

			$clases_evidencias = $database->select("TBL_CUSTOM_CURSOS_EVIDENCIAS",
												[
													'[><]TBL_CUSTOM_CURSOS_CLASES' => ['ID_CLASE' => 'ID'],
													'[>]TBL_CUSTOM_CURSOS_MODULOS' => ['TBL_CUSTOM_CURSOS_CLASES.ID_MODULO' => 'ID']
												],
												[
													'TBL_CUSTOM_CURSOS_EVIDENCIAS.ID',
													'TBL_CUSTOM_CURSOS_EVIDENCIAS.ID_CLASE'
												],
												[
													"TBL_CUSTOM_CURSOS_MODULOS.ID_CURSO" => $id_curso,
													"TBL_CUSTOM_CURSOS_EVIDENCIAS.ID_USUARIO" => $id_webinar_usuario["ID"],
													"TBL_CUSTOM_CURSOS_CLASES.ID_QUIZZ[!]" => NULL,
													"TBL_CUSTOM_CURSOS_EVIDENCIAS.ID_INSTANCIA" => $INSTANCIA
												]
			);
			$clases_vistas=[];
			foreach ($clases_evidencias as $clase) {
				if (!in_array($clase['ID_CLASE'], $clases_vistas)) {
					$id_clase = $clase['ID_CLASE'];
					$clases_vistas[] = $clase['ID_CLASE'];
				}
			}

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "ELN-0000052";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

			$total_clases_vistas = count($clases_vistas);

		// -------------------------------------------------------

		// -------- Obtenemos el progreso del alumno -------------

			$progreso = (intval($total_clases_vistas)/intval($total_clases))*100;

		// -------------------------------------------------------

		return true;
	}, true);
	
	if(!$mensaje_error)
	{
		$response = [
						"response" => "success",
						"title" => "¡Información obtenida!",
						"data" => $progreso,
						"total_clases" => $total_clases,
						"total_modulos" => $total_modulos,
						"total_clases_vistas" => $total_clases_vistas,
						"total_modulos_vistos" => $modulos_vistos,
						"message" => "Se ha obtenido el progreso del curso.",
						"nombre_alumno" => $nombre_alumno
					];
	}
	else
	{
		$response = [
						"response" => "error",
						"title" => "Error al obtener la información requerida de cursos.",
						"message" => "No se pudo obtener la información debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
					];
	}
	
	print_r(json_encode($response));
}, $entidad."_get_progreso_curso_by_alumno");

// ============= GET OBTENER INFO USUARIO ==========================
$router->map('GET', "$entidad/info_usuario/", function (){
	global $database, $INSTANCIA, $USUARIO;
	
	$id_alumno = $_REQUEST["ID_ALUMNO"];

	$codigo_error = "";
	$mensaje_error = "";
	$tipo_error = "";

	$info_usuario = [];
	
	$respuesta = $database->action(function($database) use (&$INSTANCIA,  &$codigo_error, &$mensaje_error, &$tipo_error, &$id_alumno, &$info_usuario)
	{ 
		// ----- Obtenemos información detallada del usuario ---------

			$elearning_usuario = $database->get("TBL_ELEARNING_USUARIOS_PUBLICOS",
										"*",
										[
											"ID_USUARIO_PUBLICO" => $id_alumno,
											"ID_INSTANCIA" => $INSTANCIA,
											"ARCHIVADO" => 0
										]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "ELN-0000052";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

		// -------------------------------------------------------

		// ----- Obtenemos información detallada del usuario ---------

			$webinar_usuario = $database->get("TBL_WEBINARS_USUARIOS",
							"*",
							[
								"ID_USUARIO_PUBLICO" => $id_alumno,
								"ID_INSTANCIA" => $INSTANCIA,
								"ACTUALIZADO" => 0
							]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
			$codigo_error = "ELN-0000052";
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			return false;
			}

		// -------------------------------------------------------

		$info_usuario["ELEARNING"] = $elearning_usuario;
		$info_usuario["WEBINAR"] = $webinar_usuario;


		return true;
	}, true);
	
	if(!$mensaje_error)
	{
		$response = [
						"response" => "success",
						"title" => "¡Información obtenida!",
						"data" => $info_usuario,
						"message" => "Se ha obtenido la información correspondiente al usuario.",
					];
	}
	else
	{
		$response = [
						"response" => "error",
						"title" => "Error al obtener la información requerida del usuario.",
						"message" => "No se pudo obtener la información debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
					];
	}
	
	print_r(json_encode($response));
}, $entidad."_get_info_usuario");

// ============= GET PROGRESO CURSO ALUMNOS ==========================

$router->map('GET', "$entidad/progreso_alumnos_curso/", function (){
	global $database, $INSTANCIA, $USUARIO;
	
	$codigo_error = "";
	$mensaje_error = "";
	$tipo_error = "";

	$alumnos = [];
	
	$respuesta = $database->action(function($database) use (&$INSTANCIA,  &$codigo_error, &$mensaje_error, &$tipo_error, &$alumnos)
	{ 
		// ----- Obtenemos los usuarios inscritos al curso ---------

			$alumnos = $database->select("TBL_WEBINARS_PAGO",
										[
											"[><]TBL_CUSTOM_CURSOS" => ["ID_CURSO" => "ID"]
										],
										[
											"TBL_WEBINARS_PAGO.ID_USUARIO",
											"TBL_WEBINARS_PAGO.CUPON",
											'TBL_WEBINARS_PAGO.FECHA_ACTUALIZACION'
										],									
										[											
											"TBL_WEBINARS_PAGO.ID_INSTANCIA" => $INSTANCIA,
											"TBL_WEBINARS_PAGO.ARCHIVADO" => 0,
											"TBL_WEBINARS_PAGO.STATUS" => 'pagada',
											"TBL_CUSTOM_CURSOS.PERMALINK" => 'educacion-emocional-matea',
											'TBL_WEBINARS_PAGO.CUPON[!]' => null
										]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "ELN-0000052";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

		// -------------------------------------------------------

		// ----- Obtenemos el total de clases, modulos y entregas ---------

			$clases = $database->select("TBL_CUSTOM_CURSOS_CLASES",
							"*",
							[																	
								"ID_INSTANCIA" => $INSTANCIA,
								"ARCHIVADO" => 0,
								"NOMBRE[!]" => 'ienvenid@ a Educación Emocional Matea'
							]								
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "ELN-0000052";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

			$clases_entregas = $database->select("TBL_CUSTOM_CURSOS_CLASES",
							"*",
							[																	
								"ID_INSTANCIA" => $INSTANCIA,
								"ARCHIVADO" => 0,
								"ID_QUIZZ[!]" => NULL
							]								
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "ELN-0000052";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

			$modulos = $database->select("TBL_CUSTOM_CURSOS_MODULOS",
							"*",
							[																	
								"ID_INSTANCIA" => $INSTANCIA,
								"ARCHIVADO" => 0
							]								
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "ELN-0000052";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

			$entregas = $database->select("TBL_CUSTOM_CLASES_USUARIO",
							"*",
							[
								"ID_INSTANCIA" => $INSTANCIA
							]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "ELN-0000052";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

			$supervisores = $database->select("TBL_ELEARNING_SUPERVISORES",
							"*",
							[
								"ID_INSTANCIA" => $INSTANCIA,
								"ACTIVO" => 1
							]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "ELN-0000052";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

			$supervisores_alumnos = $database->select("TBL_ELEARNING_SUPERVISORES_ALUMNOS",
							"*",
							[
								"ID_INSTANCIA" => $INSTANCIA,
								"ACTIVO" => 1
							]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "ELN-0000052";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}
			

		// -------------------------------------------------------

		// ----- Obtenemos la información de los alumnos inscritos ---------

			foreach	($alumnos as $key => $alumno){

				$id_webinar_usuario = $database->get("TBL_WEBINARS_USUARIOS",
								"*",
								[											
									"ID" => $alumno["ID_USUARIO"],
									"ID_INSTANCIA" =>$INSTANCIA,
									"ACTUALIZADO" => 0
								]
				);

				$error_info = $database->error();
				if ($error_info[2])
				{
					$codigo_error = "ELN-0000051";
					$mensaje_error = $error_info[2];
					$tipo_error = "CONSULTA SQL";
					return false;
				}

				$info_alumno = $database->get("TBL_ELEARNING_USUARIOS_PUBLICOS",
								"*",
								[											
									"ID_USUARIO_PUBLICO" => $id_webinar_usuario["ID_USUARIO_PUBLICO"],
									"ID_INSTANCIA" =>$INSTANCIA,
									"ARCHIVADO" => 0
								]								
				);

				$error_info = $database->error();
				if ($error_info[2])
				{
				$codigo_error = "ELN-0000052";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
				}

				if($info_alumno != null){
					$alumnos[$key]['INFO_ALUMNO'] = $info_alumno;
				}
				else{
					unset($alumnos[$key]);
				}				

			}

		// -------------------------------------------------------

		// ----- Obtenemos el progreso de cada alumno ---------
			foreach	($alumnos as $key => $alumno){
				$fecha_ultima_tarea = null;
				$fecha_primera_tarea = null;
				$progreso_clases = 0;
				$numero_clases_filtradas = 0;
				foreach($clases as $key1 => $clase){
					foreach($entregas as $key2 => $entrega){
						if ($entrega['ID_CLASE'] == $clase['ID'] &&
							$entrega['ID_USUARIO'] == $alumno["ID_USUARIO"] &&
							$entrega['VISTO'] == 1
						)
						{
							$progreso_clases++;
							$fecha = new DateTime($entrega['FECHA_ACTUALIZACION']);
							
            				if ($fecha_primera_tarea === null || $fecha < $fecha_primera_tarea) {
            				    $fecha_primera_tarea = $fecha;
            				}
						
            				if ($fecha_ultima_tarea === null ||  $fecha > $fecha_ultima_tarea) {
            				    $fecha_ultima_tarea = $fecha;
            				}
						}
					}
				}
				$alumnos[$key]["FECHA_FINAL"] = $fecha_ultima_tarea ? $fecha_ultima_tarea->format('Y-m-d') : null;
				$alumnos[$key]["FECHA_INICIO"] = $fecha_primera_tarea ? $fecha_primera_tarea->format('Y-m-d') : null;

				$alumnos[$key]["PROGRESO_CLASES"] = $progreso_clases;
				$alumnos[$key]["TOTAL_CLASES"] = 75;

				$progreso_entregas = 0;
				$progreso_ser = 0;
				$progreso_ensenar = 0;
				$progreso_liderar = 0;
				$progreso_ser_total = 0;
				$progreso_ensenar_total = 0;
				$progreso_liderar_total = 0;


				foreach($clases_entregas as $key2 => $clase){
					if($database->has("TBL_CUSTOM_CLASES_USUARIO",
						[
							"AND" => [
								"ID_CLASE" => $clase["ID"],
								"ID_USUARIO" => $alumno["ID_USUARIO"],
								"ID_INSTANCIA" => $INSTANCIA,
								"VISTO" => 1
							]
						]
					)){
						$progreso_entregas++;
						switch ($clase[NOMBRE]) {
							case 'Ser':
								$progreso_ser++;
								break;
							case 'Las caras de la tristeza':
								$progreso_ser++;
								break;
							case 'Enseñar':
								$progreso_ensenar++;
								break;
							case 'Liderar':
								$progreso_liderar++;
								break;
						}
					}
					switch ($clase[NOMBRE]) {
						case 'Ser':
							$progreso_ser_total++;
							break;
						case 'Las caras de la tristeza':
							$progreso_ser_total++;
							break;
						case 'Enseñar':
							$progreso_ensenar_total++;
							break;
						case 'Liderar':
							$progreso_liderar_total++;
							break;
					}
				}

				$alumnos[$key]["PROGRESO_ENTREGAS"] = $progreso_entregas;
				$alumnos[$key]["PROGRESO_SER"] = $progreso_ser;
				$alumnos[$key]["PROGRESO_ENSENAR"] = $progreso_ensenar;
				$alumnos[$key]["PROGRESO_LIDERAR"] = $progreso_liderar;
				$alumnos[$key]["PROGRESO_SER_TOTAL"] = $progreso_ser_total;
				$alumnos[$key]["PROGRESO_ENSENAR_TOTAL"] = $progreso_ensenar_total;
				$alumnos[$key]["PROGRESO_LIDERAR_TOTAL"] = $progreso_liderar_total;
				$alumnos[$key]["TOTAL_ENTREGAS"] = count($clases_entregas) - 1;
				$supervisor_asignado = 'ninguno';
				$supervisor_instituto = 'ninguno';
				$progreso_modulos = 0;
				foreach($supervisores_alumnos as $key5 => $supervisor_alumnos)
				{
					if ($alumnos[$key]["INFO_ALUMNO"]["ID"] == $supervisores_alumnos[$key5]["ID_USUARIO"]) {
						foreach ($supervisores as $key6 => $supervisor)
						{
							if($supervisores[$key6]["ID"] == $supervisores_alumnos[$key5]["ID_USUARIO"])
							{
								$supervisor_asignado = $supervisores[$key6]["NOMBRE"];
								$supervisor_instituto = $supervisores[$key6]["INSTITUTO"];
							}
						}
					}
				}

				$alumnos[$key]["SUPERVISOR"] = $supervisor_asignado;
				$alumnos[$key]["SUPERVISOR_INSTITUTO"] = $supervisor_instituto;
				foreach($modulos as $key3 => $modulo){

					$modulos[$key3]['CLASES'] = $database->select("TBL_CUSTOM_CURSOS_CLASES",
						"*",
						[
							"AND" => [
								"ID_MODULO" => $modulo["ID"],
								"ID_INSTANCIA" => $INSTANCIA,
								"ARCHIVADO" => 0
							]
						]
					);

					$clases_modulo = $modulos[$key3]['CLASES'];
					
					$all_classes_viewed = true;
					
					foreach($clases_modulo as $key4 => $clase){
						if(!$database->has("TBL_CUSTOM_CLASES_USUARIO",
							[
								"AND" => [
									"ID_CLASE" => $clase["ID"],
									"ID_USUARIO" => $alumno["ID_USUARIO"],
									"ID_INSTANCIA" => $INSTANCIA,
									"VISTO" => 1
								]
							]
						)){
							$all_classes_viewed = false;
							break;
						}
					}
					
					if ($all_classes_viewed) {
						$progreso_modulos++;
					}
				
				}

				$alumnos[$key]["PROGRESO_MODULOS"] = $progreso_modulos;
				$alumnos[$key]["TOTAL_MODULOS"] = count($modulos);

				$alumnos[$key]["PROGRESO_TOTAL"] = round(($progreso_clases/count($clases)*100), 2);
				
			}

		// -------------------------------------------------------


		return true;
	}, true);
	
	if(!$mensaje_error)
	{
		$response = [
						"response" => "success",
						"title" => "¡Información obtenida!",
						"data" => $alumnos,						
						"message" => "Se ha obtenido la información correspondiente al progreso de los alumnos.",
					];
	}
	else
	{
		$response = [
						"response" => "error",
						"title" => "Error al obtener la información requerida.",
						"message" => "No se pudo obtener la información debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
					];
	}
	
	print_r(json_encode($response));
}, $entidad."_get_progreso_alumnos_curso");

// ============= GET PROGRESO CURSO ALUMNOS BY SUPERVISOR ==========================

$router->map('GET', "$entidad/progreso_alumnos_curso_by_supervisor/", function (){
	global $database, $INSTANCIA, $USUARIO;
	
	$codigo_error = "";
	$mensaje_error = "";
	$tipo_error = "";

	$alumnos = [];
	
	$respuesta = $database->action(function($database) use (&$INSTANCIA,  &$codigo_error, &$mensaje_error, &$tipo_error, &$alumnos)
	{ 
		// ============ Obtenemos el ID del supervisor ===============

		if(isset($_REQUEST["EMAIL"])){
			$supervisor = $database->get('TBL_ELEARNING_SUPERVISORES', 
				'*',
				[
					'AND' =>[
						'CORREO' => $_REQUEST["EMAIL"],
						'ID_INSTANCIA' => $INSTANCIA,
						'ACTIVO' => 1
					],
				]
			);
	
			$id_supervisor = $supervisor["ID"];
		}		

		// ----- Obtenemos los alumnos asignados al supervisor ---------

			$alumnos = $database->select("TBL_ELEARNING_SUPERVISORES_ALUMNOS",
										[
											"ID_USUARIO"
										],
										[											
											"ID_SUPERVISOR" => $id_supervisor,
											"ID_INSTANCIA" => $INSTANCIA,
											"ACTIVO" => 1
										]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "ELN-0000052";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

		// -------------------------------------------------------

		// ----- Obtenemos el total de clases, modulos y entregas ---------

			$clases = $database->select("TBL_CUSTOM_CURSOS_CLASES",
							"*",
							[																	
								"ID_INSTANCIA" => $INSTANCIA,
								"ARCHIVADO" => 0
							]								
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "ELN-0000052";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

			$clases_entregas = $database->select("TBL_CUSTOM_CURSOS_CLASES",
							"*",
							[																	
								"ID_INSTANCIA" => $INSTANCIA,
								"ARCHIVADO" => 0,
								"ID_QUIZZ[!]" => NULL
							]								
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "ELN-0000052";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

			$modulos = $database->select("TBL_CUSTOM_CURSOS_MODULOS",
							"*",
							[																	
								"ID_INSTANCIA" => $INSTANCIA,
								"ARCHIVADO" => 0
							]								
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "ELN-0000052";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}
			

		// -------------------------------------------------------

		// ----- Obtenemos la información de los alumnos inscritos ---------

			foreach	($alumnos as $key => $alumno){

				$info_alumno = $database->get("TBL_ELEARNING_USUARIOS_PUBLICOS",
								"*",
								[											
									"ID" => $alumno["ID_USUARIO"],
									"ID_INSTANCIA" =>$INSTANCIA,
									"ARCHIVADO" => 0
								]								
				);

				$error_info = $database->error();
				if ($error_info[2])
				{
				$codigo_error = "ELN-0000052";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
				}

				if($info_alumno != null){
					$alumnos[$key]['INFO_ALUMNO'] = $info_alumno;
				}
				else{
					unset($alumnos[$key]);
				}		
				
				$id_webinar_usuario = $database->get("TBL_WEBINARS_USUARIOS",
								"*",
								[											
									"ID_USUARIO_PUBLICO" => $info_alumno["ID_USUARIO_PUBLICO"],
									"ID_INSTANCIA" =>$INSTANCIA,
									"ACTUALIZADO" => 0
								]
				);

				$error_info = $database->error();
				if ($error_info[2])
				{
					$codigo_error = "ELN-0000052";
					$mensaje_error = $error_info[2];
					$tipo_error = "CONSULTA SQL";
					return false;
				}

				$alumnos[$key]['ID_USUARIO'] = $id_webinar_usuario["ID"];

			}

		// -------------------------------------------------------

		// ----- Obtenemos el progreso de cada alumno ---------
 
			foreach	($alumnos as $key => $alumno){

				$progreso_clases = 0;

				foreach($clases as $key1 => $clase){
					if($database->has("TBL_CUSTOM_CLASES_USUARIO",
						[
							"AND" => [
								"ID_CLASE" => $clase["ID"],
								"ID_USUARIO" => $alumno["ID_USUARIO"],
								"ID_INSTANCIA" => $INSTANCIA,
								"VISTO" => 1
							]
						]
					)){
						$progreso_clases++;
					}
				}

				$alumnos[$key]["PROGRESO_CLASES"] = $progreso_clases;
				$alumnos[$key]["TOTAL_CLASES"] = count($clases);

				$progreso_entregas = 0;
				
				foreach($clases_entregas as $key2 => $clase){
					if($database->has("TBL_CUSTOM_CLASES_USUARIO",
						[
							"AND" => [
								"ID_CLASE" => $clase["ID"],
								"ID_USUARIO" => $alumno["ID_USUARIO"],
								"ID_INSTANCIA" => $INSTANCIA,
								"VISTO" => 1
							]
						]
					)){
						$progreso_entregas++;
					}
				}

				$alumnos[$key]["PROGRESO_ENTREGAS"] = $progreso_entregas;
				$alumnos[$key]["TOTAL_ENTREGAS"] = count($clases_entregas);

				$progreso_modulos = 0;

				foreach($modulos as $key3 => $modulo){

					$modulos[$key3]['CLASES'] = $database->select("TBL_CUSTOM_CURSOS_CLASES",
						"*",
						[
							"AND" => [
								"ID_MODULO" => $modulo["ID"],
								"ID_INSTANCIA" => $INSTANCIA,
								"ARCHIVADO" => 0
							]
						]
					);

					$clases_modulo = $modulos[$key3]['CLASES'];
					
					$all_classes_viewed = true;
					
					foreach($clases_modulo as $key4 => $clase){
						if(!$database->has("TBL_CUSTOM_CLASES_USUARIO",
							[
								"AND" => [
									"ID_CLASE" => $clase["ID"],
									"ID_USUARIO" => $alumno["ID_USUARIO"],
									"ID_INSTANCIA" => $INSTANCIA,
									"VISTO" => 1
								]
							]
						)){
							$all_classes_viewed = false;
							break;
						}
					}
					
					if ($all_classes_viewed) {
						$progreso_modulos++;
					}
				
				}

				$alumnos[$key]["PROGRESO_MODULOS"] = $progreso_modulos;
				$alumnos[$key]["TOTAL_MODULOS"] = count($modulos);

				$alumnos[$key]["PROGRESO_TOTAL"] = round(($progreso_clases/count($clases)*100), 2);
				
			}

		// -------------------------------------------------------


		return true;
	}, true);
	
	if(!$mensaje_error)
	{
		$response = [
						"response" => "success",
						"title" => "¡Información obtenida!",
						"data" => $alumnos,													
						"message" => "Se ha obtenido la información correspondiente al progreso de los alumnos.",
					];
	}
	else
	{
		$response = [
						"response" => "error",
						"title" => "Error al obtener la información requerida.",
						"message" => "No se pudo obtener la información debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
					];
	}
	
	print_r(json_encode($response));
}, $entidad."_get_progreso_alumnos_curso_by_supervisor");