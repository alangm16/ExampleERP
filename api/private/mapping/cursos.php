<?php

// =============== RUTA DE SERVICIOS ==================

$entidad = "private/cursos";


// ================ GET ALL CURSOS ================= 
$get_cursos = new GetDBOperation("TBL_CUSTOM_CURSOS");
$get_cursos->columns = ["ID", "IMAGEN", "NOMBRE", "DESCRIPCION", "DURACION", "ACTIVO"];
$get_cursos->where = ["ID_INSTANCIA" => $INSTANCIA];
$router->map( 'GET', "$entidad/cursos/", function(){
    global $get_cursos;
    $response = $get_cursos->execute();
    print_r(json_encode($response));
}, $entidad."get_cursos");

// ================ GET ALL CURSOS NO BORRADOS================= 
// $get_cursos_no_borrados = new GetDBOperation("TBL_CUSTOM_CURSOS");
// $get_cursos_no_borrados->columns = ["ID", "IMAGEN", "NOMBRE", "DESCRIPCION", "DURACION", "ACTIVO"];
// $get_cursos_no_borrados->where = ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO"=> 0];
// $router->map( 'GET', "$entidad/cursos/no_borrados/", function(){
//     global $get_cursos_no_borrados;
//     $response = $get_cursos_no_borrados->execute();
//     print_r(json_encode($response));
// }, $entidad."get_cursos_no_borrados");
$router->map('GET', "$entidad/cursos/no_borrados/", function(){
	global $database,$USUARIO, $INSTANCIA;

	$get_cursos_no_borrados = $database->select("TBL_CUSTOM_CURSOS",
		"*",
		[
			"AND" => [
				"ID_INSTANCIA" => $INSTANCIA,
				"ARCHIVADO" => 0
			],
			"ORDER" => [
				"ID" => "DESC"
			]
		]
	);

	$error_info = $database->error();
		if($error_info[2])
		{
			$response["CODIGO_ERROR"] = $error_info[1];
			$response["MENSAJE_ERROR"] = $error_info[2];
		}
		else{
			$response = $get_cursos_no_borrados;
		}
		print_r(json_encode($response));
}, $entidad."get_cursos_no_borrados");

/*
 * endpoint: GET /private/cursos/cursos/obtener_cursos/
 * params:  page (opcional), pageSize (opcional), query (opcional)
 * output:  objeto JSON que describe los cursos con paginación
*/

$router->map('GET', "$entidad/cursos/obtener_cursos/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$cursos, &$total_registros)
    {
        $where_conditions = [
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0,
        ];

        if(isset($_REQUEST["query"]) && !empty($_REQUEST["query"]))
        {
            $query = $_REQUEST["query"];
            $where_conditions["OR"] = [
                "NOMBRE[~]" => $query,
                "DESCRIPCION[~]" => $query
            ];
        }

        $total_registros = $database->count("TBL_CUSTOM_CURSOS", $where_conditions);

        $error_info = $database->error();
        if($error_info[2])
        {
           $codigo_error = "BD-000000000 | ".$error_info[1];
           $mensaje_error = $error_info[2];
           $tipo_error = "CONSULTA SQL";
           return false;
        }

        $page = isset($_REQUEST["page"]) ? intval($_REQUEST["page"]) : 1;
        $pageSize = isset($_REQUEST["pageSize"]) ? intval($_REQUEST["pageSize"]) : (isset($_REQUEST["registros_pagina"]) ? intval($_REQUEST["registros_pagina"]) : 25);

        if($page < 1)
        {
            $page = 1;
        }
        if($pageSize < 1)
        {
            $pageSize = 25;
        }

        $limit = $pageSize;
        $offset = ($page - 1) * $pageSize;

        $where_conditions["ORDER"] = ["ACTIVO" => "DESC", "ID" => "DESC"];
        $where_conditions["LIMIT"] = [$offset, $limit];

        $cursos = $database->select("TBL_CUSTOM_CURSOS", "*", $where_conditions);

        $error_info = $database->error();
        if($error_info[2])
        {
           $codigo_error = "BD-000000000 | ".$error_info[1];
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
                        "title" => "¡Datos obtenidos correctamente!",
                        "message" => "Se han obtenido los datos correctamente",
                        "data" => $cursos,
                        "total" => $total_registros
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
                                    "RUTA_SERVICIO" => "GET::/obtener_cursos/",
                                    "UBICACION_ARCHIVO" => "cursos.php",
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
}, $entidad."_cursos_obtener_cursos");

/*
 * endpoint: PUT /private/cursos/curso/eliminar/
 * Archiva un curso y lo desactiva.
 * params:  objeto JSON con el campo ID
 * output:  objeto JSON con el resultado del intento del borrado lógico
*/

$router->map('PUT', "$entidad/curso/eliminar/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_curso = file_get_contents("php://input");
    $update_curso = json_decode($json_curso, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$update_curso, &$other_returns)
    {
        if(!isset($update_curso["ID"]))
        {
            $codigo_error = "ERR-000000000 | Falta campo ID";
            $mensaje_error = "El endpoint requiere el campo ID para archivar el registro";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $existe = $database->has("TBL_CUSTOM_CURSOS",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0,
                                        "ID" => $update_curso["ID"]
                                    ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe un curso con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data_update = $database->update("TBL_CUSTOM_CURSOS",
                                            [
                                                "ARCHIVADO" => 1,
                                                "ACTIVO" => 0
                                            ],
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID" => $update_curso["ID"]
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
        $other_returns["updated"] = $update_curso;

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos eliminados correctamente!",
                        "message" => "Se ha(n) eliminado ".$other_returns["count"]." registro(s)",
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
                                    "RUTA_SERVICIO" => "PUT::/curso/eliminar/",
                                    "UBICACION_ARCHIVO" => "cursos.php",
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
                            "title" =>  "No se pudo eliminar la información",
                            "message" => "No se pudo eliminar la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudo eliminar la información",
                            "message" => "No se pudo eliminar la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_curso_eliminar");

//-================ Nuevas APIS AGREGADAS=================
$get_cursos_nombre = new GetByDBOperation("TBL_WEBINARS_CURSOS_DETALLES");

	$get_cursos_nombre->columns = ["TBL_WEBINARS_CURSOS_DETALLES.ID", "ID_WEBINAR",
							"TBL_WEBINARS_CURSOS_DETALLES.FECHA_INICIO", "TBL_WEBINARS_CURSOS_DETALLES.FECHA_FINAL",  "NOMBRE","TBL_WEBINARS_CURSOS_DETALLES.HORA_INICIO","TBL_WEBINARS_CURSOS_DETALLES.HORA_FINAL","DESCRIPCION","COSTO"];
	$get_cursos_nombre->join = ["[><]TBL_WEBINARS_CURSOS" => ["ID_WEBINAR" => "ID"]]; 
	$get_cursos_nombre->where = ["TBL_WEBINARS_CURSOS_DETALLES.ID" => $_REQUEST["id"]];
	$router->map( 'GET', "$entidad/nombre/", function(){
		global $get_cursos_nombre;
		$response = $get_cursos_nombre->execute();
		print_r(json_encode($response));
	}, $entidad."get_cursos_nombre"); 

	
// ================ GET COSTO =================
	$get_cursos_costo = new GetbyDBOperation("TBL_CUSTOM_CURSOS");
	$get_cursos_costo->columns = ["ID","NOMBRE","COSTO"];
	$get_cursos_costo->where =  ["ID_INSTANCIA" => $INSTANCIA, "ID"=> $_REQUEST["id"]];
	$router->map( 'GET', "$entidad/costo/", function(){
		global $get_cursos_costo;
		$response = $get_cursos_costo->execute();
		print_r(json_encode($response));
	}, $entidad."get_cursos_costo");
	
	// ================ VALIDAR INSCRIPCION INSTANCIA-USUARIO-CURSO(FECHA) ================= 
	$router->map( 'GET', "$entidad/validar_compra_repetida/", function() {
		global $database, $INSTANCIA;
		if($database->has(
			"TBL_WEBINARS_PAGO",
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_CURSO" => $_REQUEST["curso"],
				"ID_USUARIO" => $_REQUEST["usuario"],
				"STATUS" => ["pagada"/*, "creada"*/]
			]
		)) {
			$response = ["response" => "success", "message" => "Este usuario ya esta inscrito a este curso en esa fecha por favor elije otra"];
			print_r(json_encode($response));
			die();
		}
		$response = ["response" => "error", "message" => "No se econtraron registros con esos parámetros "];
		print_r(json_encode($response));
	}, $entidad."_get_validar_compra_repetida");

	// ================ GET SIGLE CUPON ================= 
	$get_cursos_cupon = new GetByDBOperation("TBL_WEBINARS_CUPONES");
	$get_cursos_cupon->columns = ["ID", "CUPON", "TIPO", "VALOR", "MINIMO_COMPRA", "LIMITE", "ACTIVO"];
	$get_cupon->columns = ["ID", "CUPON", "TIPO", "VALOR", "MINIMO_COMPRA", "LIMITE", "ACTIVO"];
	$get_cursos_cupon->where = ["ID" => $_REQUEST["id"],"ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/cupon/", function(){
		global $get_cursos_cupon;
		$response = $get_cursos_cupon->execute();
		print_r(json_encode($response));
	}, $entidad."get_cursos_cupon");
// ================ GET SIGLE CUPON BY NAME =================
	$get_cursos_cupon_by_name = new GetByDBOperation("TBL_WEBINARS_CUPONES");
	$get_cursos_cupon_by_name->columns = ["ID", "CUPON", "TIPO", "VALOR", "MINIMO_COMPRA"];
	$get_cursos_cupon_by_name->where = ["CUPON" => $_REQUEST["cupon"], "ACTIVO" => 1, "ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/cupon_by_name/", function(){
		global $get_cursos_cupon_by_name, $database, $INSTANCIA;
		if($database->has("TBL_WEBINARS_CUPONES", ["CUPON" => $_REQUEST["cupon"], "ACTIVO" => 1, "ID_INSTANCIA" => $INSTANCIA, "LIMITE[<=]CONTADOR"])) {
			$response = ["response" => "warning", "message" => "Este cupón ya no puede ser aplicado debido a que ya llego a su limite"];
			print_r(json_encode($response));
			die();
		}
		if($database->has("TBL_WEBINARS_CUPONES", ["CUPON" => $_REQUEST["cupon"], "ACTIVO" => 0, "ID_INSTANCIA" => $INSTANCIA])) {
			$response = ["response" => "warning", "message" => "Este cupón esta inactivo y no puede ser aplicado"];
			print_r(json_encode($response));
			die();
		}
		$response = $get_cursos_cupon_by_name->execute();
		print_r(json_encode($response));
	}, $entidad."_get_cursos_cupon_by_name");

	//===== GET ALL CREDITOS POR USUARIO ====
	$get_creditos_usuario = new GetDBOperation("TBL_WEBINARS_PAGO");
	$get_creditos_usuario->columns =["ID_WEBINAR", "ID_CURSO","STATUS"];
	$get_creditos_usuario->where = ["ID_USUARIO" => $_REQUEST["id_usuario"]];
	$router->map( 'GET', "$entidad/creditos-usuario/", function(){
		global $get_creditos_usuario, $database, $INSTANCIA;
		$data = $get_creditos_usuario->execute();
		$pagos = $data["data"];
		$creditos = 0;
		if($pagos)
		{
			foreach ($pagos as $key => $value)
			{
				//Verificamos primero el status del pago (usuario inscrito)
				if($pagos[$key]["STATUS"] === "pagada")
				{
					//Luego verificar si es webinar, en caso de que sí, obtener la información del webinar
					if($pagos[$key]["ID_WEBINAR"] !== null)
					{
						$webinar = $database->get("TBL_WEBINARS_CURSOS_DETALLES",
													[
														"[><]TBL_WEBINARS_CURSOS" => ["ID_WEBINAR" => "ID"]
													],
													[
														"TBL_WEBINARS_CURSOS_DETALLES.ID",
														"TBL_WEBINARS_CURSOS_DETALLES.ID_WEBINAR",
														"TBL_WEBINARS_CURSOS.CREDITOS",
														"TBL_WEBINARS_CURSOS.VALIDO_CERTIFICACION",
														"TBL_WEBINARS_CURSOS_DETALLES.FECHA_FINAL",
														"TBL_WEBINARS_CURSOS_DETALLES.HORA_FINAL",
													],
													[
														"TBL_WEBINARS_CURSOS_DETALLES.ID" => $pagos[$key]["ID_WEBINAR"]
													]
						);

						//Verificar que el webinar exista
						if($webinar)
						{

							//Obtenemos la fecha actual y combinamos fecha y hora del registro de webinar
							$fecha_actual = date("Y-m-d H:i:s");
							$fecha_hora_fin_webinar = $webinar["FECHA_FINAL"] . " " . $webinar["HORA_FINAL"];

							//Convertimos a objetos DateTime para compararlos
							$fecha_hora_fin_webinar_obj = new DateTime($fecha_hora_fin_webinar);
							$fecha_hora_actual_obj = new DateTime($fecha_actual);

							//Si la fecha actual es mayor o igual que la fecha y hora del webinar, sumamos los creditos del webinar
							// if ($fecha_hora_fin_webinar_obj < $fecha_hora_actual_obj && $webinar["VALIDO_CERTIFICACION"] === "1")
							// {
								$creditos = $creditos + $webinar["CREDITOS"];
							// }
						}
						else
						{
							$response = array("response"=>"error","message"=>"No se encontró el webinar");
						}

						//Si no es webinar, verificamos si es curso
					}
					else if($pagos[$key]["ID_CURSO"] !== null)
					{
						//Obtenemos los creditos del curso
						$creditos_curso = $database->get("TBL_CUSTOM_CURSOS", ["CREDITOS", "VALIDO_CERTIFICACION"], ["ID" => $pagos[$key]["ID_CURSO"]]);

						//Obtenemos los modulos del curso
						$modulos_curso = $database->select(
							"TBL_CUSTOM_CURSOS_MODULOS",
							["[><]TBL_CUSTOM_CURSOS" => ["ID_CURSO" => "ID"]],
							["TBL_CUSTOM_CURSOS_MODULOS.ID, COUNT(TBL_CUSTOM_CURSOS_MODULOS.ID) AS CANTIDAD_modulos"], 
							["TBL_CUSTOM_CURSOS.ID" => $pagos[$key]["ID_CURSO"], "TBL_CUSTOM_CURSOS_MODULOS.ARCHIVADO" => 0]
						);

						//Si existen modulos, obtenemos la cantidad de clases por cada modulo, además de las clases vistas
						if($modulos_curso)
						{
							$total_clases = 0;
							$total_clases_vistas = 0;
							foreach($modulos_curso as $key2 => $value)
							{

								//Obtenemos la cantidad clases por modulo
								$cantidad_clases = $database->count("TBL_CUSTOM_CURSOS_CLASES",
									"ID",
									["TBL_CUSTOM_CURSOS_CLASES.ID_MODULO" => $value["ID"], "TBL_CUSTOM_CURSOS_CLASES.ARCHIVADO" => 0]
								);

								//Obtenemos la cantidad de clases vistas
								$cant_clases_vistas = $database -> count("TBL_CUSTOM_CLASES_USUARIO",
									["[><]TBL_CUSTOM_CURSOS_CLASES" => ["ID_CLASE" => "ID"]],
									["VISTO"],
									["TBL_CUSTOM_CURSOS_CLASES.ID_MODULO" => $value["ID"], "TBL_CUSTOM_CLASES_USUARIO.ID_USUARIO" => $_REQUEST["id_usuario"],
									"TBL_CUSTOM_CLASES_USUARIO.VISTO" => 1]
								);

								//Actualizamos el total de clases y clases vistas
								$total_clases = $total_clases + $cantidad_clases;
								$total_clases_vistas = $total_clases_vistas + $cant_clases_vistas;

							}
							if($total_clases_vistas === $total_clases && $creditos_curso["VALIDO_CERTIFICACION"] === "1")
							{
								$creditos = $creditos + $creditos_curso["CREDITOS"];
							}
						}
					}
				}
			}

			$creditos_extra = $database->get("TBL_WEBINARS_CREDITOS_EXTRA", "CREDITOS_EXTRA",
										[
											"ID_USUARIO" => $_REQUEST["id_usuario"],
											"ARCHIVADO" => 0
										]
			);

			if($creditos_extra)
			{
				$creditos += $creditos_extra;
			}

			$response = array("response"=>"success","data"=>$creditos);
		}
		else
		{
			$response = array("response"=>"error","message"=>"No se encontraron pagos para este usuario");
		}

		print_r(json_encode($response));
	}, $entidad."_get_creditos_usuario");

// ================ GET CREDITOS EXTRA POR USUARIO =======
	$router->map('GET', "$entidad/creditos-extra/", function() {
		global $database;
		$id_usuario = $_REQUEST["id_usuario"];
		if (isset($id_usuario) && !empty($id_usuario)) {
			$creditos_extra = $database->get("TBL_WEBINARS_CREDITOS_EXTRA", "CREDITOS_EXTRA", [
				"ID_USUARIO" => $_REQUEST['id_usuario'],
				"ARCHIVADO" => 0 
			]);
	
			if ($creditos_extra !== null) {
				$response = array("response" => "success", "data" => $creditos_extra);
			} else {
				$response = array("response" => "error", "message" => "No se encontraron créditos extras para este usuario");
			}
		} else {
			$response = array("response" => "error", "message" => "ID de usuario no proporcionado");
		}
	
		print_r(json_encode($response));
	}, $entidad . "_get_creditos_extra_usuario");

// ================ INSERT PAGO=======
	$insert_cursos_pago = new InsertDBOperation("TBL_WEBINARS_PAGO",["ID_WEBINAR","ID_CURSO","ID_USUARIO","TIPO_PAGO"."TOTAL","PAGA_CON","CAMBIO","TIPO_TARJETA","CUPON","FOLIO_BAUCHER","BANCO","CUENTA","REFERENCIA","FECHA","HORA", "STATUS", "LUGAR_INSCRIPCION"]);
	$insert_cursos_pago->add_external_value("USUARIO_CREACION", $USUARIO);
	$insert_cursos_pago->add_external_value("ID_INSTANCIA", $INSTANCIA);
	
	$router->map("POST","$entidad/pago/",function() { 

		global $insert_cursos_pago, $database, $INSTANCIA;

		$json =	file_get_contents("php://input"); 
		$pago =	json_decode($json); 
		if($database->has(
			"TBL_WEBINARS_PAGO",
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_CURSO" => $pago->ID_CURSO,
				"ID_USUARIO" => $pago->ID_USUARIO,
				"STATUS" => ["pagada"/*, "creada"*/]
			]
		)) {
			$response = ["response" => "warning", "message" => "Este usuario ya esta inscrito a este curso en esa fecha por favor elije otra"];
			print_r(json_encode($response));
			die();
		}
		$response = $insert_cursos_pago->execute();
		print_r(json_encode($response));

	}, $entidad."insert_cursos_pago");

	// ================ INSERT USUARIO =======
	$insert_cursos_cliente = new InsertDBOperation("TBL_WEBSITE_USUARIOS_PUBLICOS",["NOMBRE","EMAIL"."TELEFONO"]);
	$insert_cursos_cliente->add_external_value("USUARIO_CREACION", $USUARIO);
	$insert_cursos_cliente->add_external_value("ID_INSTANCIA", $INSTANCIA);
	
	$router->map("POST","$entidad/cliente/",function() { 

		global $insert_cursos_cliente, $database;

		$json =	file_get_contents("php://input"); 
		$cliente =	json_decode($json); 


		$response = $insert_cursos_cliente->execute();
		$response["ID"]=$database->id();
		print_r(json_encode($response));

	}, $entidad."insert_cursos_cliente");

	// ================ UPDATE CUPON USE =================
	$router->map('PUT', "$entidad/cupon_uso/", function () {
		global $database, $INSTANCIA;
		$response = ["response" => "success", "message" => "Se ha actualizado usado el cupon"];
		$json 	= 	file_get_contents("php://input");
		$data   =	json_decode($json);



		$database->update(
			"TBL_WEBINARS_CUPONES",
			[
				"CONTADOR[+]" => 1,

			],
			[
				"ID" => $data->ID
			]
		);

		if ($database->error()[1] > 0
		) {
			$response = ["response" => "error", "message" => $database->error()[2]];
			echo (json_encode($response));
			die();
		}
		echo (json_encode($response));
		die();
	},  $entidad."_update_cursos_cupon_uso");





//==========================FIN DE APIS NUEVAS================================

$router->map('POST', "$entidad/curso/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_objeto = file_get_contents("php://input");
    $insert_objeto = json_decode($json_objeto, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$insert_objeto, &$other_returns)
    {
        $insert_objeto["ID_INSTANCIA"] = $INSTANCIA;
        $insert_objeto["USUARIO_CREACION"] = $USUARIO;

        $data_insert = $database->insert("TBL_CUSTOM_CURSOS", $insert_objeto);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000012 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $other_returns["count"] = $data_insert->rowCount();
        $other_returns["inserted"] = $insert_objeto;
        $other_returns["id"] = $database->id();

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos guardados correctamente!",
                        "message" => "Se ha(n) insertado ".$other_returns["count"]." registro(s)",
                        "data" => $other_returns,
                        "id" => $other_returns["id"]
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
                                    "RUTA_SERVICIO" => "POST::/curso/",
                                    "UBICACION_ARCHIVO" => "cursos.php",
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
}, $entidad."_insert_curso");

$router->map('GET', "$entidad/curso/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, &$objeto)
    {
        $objeto = $database->select("TBL_CUSTOM_CURSOS", "*",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" => 0,
                                                    "ID" => $_REQUEST["id"]
                                                ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
           $codigo_error = "BD-000000010 | ".$error_info[1];
           $mensaje_error = $error_info[2];
           $tipo_error = "CONSULTA SQL";
           return false;
        }

        if(empty($objeto))
        {
            $codigo_error = "ERR-000000010 | Registro no encontrado";
            $mensaje_error = "No existe un curso con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos obtenidos correctamente!",
                        "message" => "Se han obtenido los datos correctamente",
                        "data" => $objeto[0]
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
                                    "RUTA_SERVICIO" => "GET::/curso/",
                                    "UBICACION_ARCHIVO" => "cursos.php",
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
}, $entidad."_get_curso");

// ================ GET SINGLE CURSO BY NAME =================
$get_curso_by_name = new GetByDBOperation("TBL_CUSTOM_CURSOS");
$get_curso_by_name->columns = ["ID", "IMAGEN", "NOMBRE", "RESUMEN", "DURACION", "DESCRIPCION", "QUE_APRENDERAS", "VALIDO_CERTIFICACION", "PARA_QUIEN","PORQUE_TOMARLO","PORQUE_TOMARLO","PERMALINK","ETIQUETAS","REQUISITOS", "CREDITOS", "COSTO", "EVIDENCIAS"];
$get_curso_by_name->where = ["NOMBRE" => $_REQUEST["nombre"], "ID_INSTANCIA" => $INSTANCIA];
$router->map( 'GET', "$entidad/curso/by_name/", function(){
	global $get_curso_by_name, $database;
	$response = $get_curso_by_name->execute();
   // $response["last"]=$database->last();
	print_r(json_encode($response));
}, $entidad."_get_curso_by_name");

$router->map('PUT', "$entidad/usuarios/eliminar/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id = $_REQUEST["id"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id, &$other_returns)
    {
        $existe = $database->has("TBL_WEBINARS_PAGO",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0,
                                        "ID" => $id
                                    ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000021 | Registro no encontrado";
            $mensaje_error = "No existe un pago con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data_update = $database->update("TBL_WEBINARS_PAGO",
                                            [
                                                "ARCHIVADO" => 1
                                            ],
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID" => $id
                                            ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BD-000000019 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $other_returns["count"] = $data_update->rowCount();
        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos eliminados correctamente!",
                        "message" => "Se ha(n) eliminado ".$other_returns["count"]." registro(s)",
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
                                    "RUTA_SERVICIO" => "PUT::/usuarios/eliminar/",
                                    "UBICACION_ARCHIVO" => "cursos.php",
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
                            "title" =>  "No se pudo eliminar la información",
                            "message" => "No se pudo eliminar la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudo eliminar la información",
                            "message" => "No se pudo eliminar la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_usuarios_eliminar");

$router->map('PUT', "$entidad/curso/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_objeto = file_get_contents("php://input");
    $update_objeto = json_decode($json_objeto, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$update_objeto, &$other_returns)
    {
        if(!isset($update_objeto["ID"]))
        {
            $codigo_error = "ERR-000000011 | Falta campo ID";
            $mensaje_error = "El endpoint requiere el campo ID para actualizar el registro";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $existe = $database->has("TBL_CUSTOM_CURSOS",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0,
                                        "ID" => $update_objeto["ID"]
                                    ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000012 | Registro no encontrado";
            $mensaje_error = "No existe un curso con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data_update = $database->update("TBL_CUSTOM_CURSOS",
                                            $update_objeto,
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ARCHIVADO" => 0,
                                                "ID" => $update_objeto["ID"]
                                            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000011 | ". $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $other_returns["count"] = $data_update->rowCount();
        $other_returns["updated"] = $update_objeto;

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
                                    "RUTA_SERVICIO" => "PUT::/curso/",
                                    "UBICACION_ARCHIVO" => "cursos.php",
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
}, $entidad."_update_curso");

// ================ INSERT MODULO =================
    $insert_modulo = new InsertDBOperation("TBL_CUSTOM_CURSOS_MODULOS", ["NOMBRE", "DESCRIPCION","ORDEN"]);
	$insert_modulo ->add_external_value("ID_INSTANCIA", $INSTANCIA);
    $insert_modulo ->add_external_value("USUARIO_CREACION", $USUARIO);
	$router->map( 'POST', "$entidad/modulo/", function(){
		global $insert_modulo , $database, $INSTANCIA;
		$response = $insert_modulo ->execute();
		$response["id"] = $database->id();
       // $response["last"]=$database->last();
		print_r(json_encode($response));
	}, $entidad."_insert_modulo ");

// ================ GET ALL MODULOS =================
	$get_all_modulos = new GetDBOperation("TBL_CUSTOM_CURSOS_MODULOS");
	$get_all_modulos->columns = "*";
	$get_all_modulos->where = ["ID_CURSO" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA,"ORDER"=>"ORDEN"];
	$router->map( 'GET', "$entidad/modulos/", function(){
		global $get_all_modulos, $database,$INSTANCIA;
		$modulo = $get_all_modulos->execute();
		$modulo = $modulo["data"];
	foreach ($modulo as $key => $value) {
		$modulo[$key]["CLASES"]=$database->select("TBL_CUSTOM_CURSOS_CLASES", ["ID","ORDEN","NOMBRE","INSTRUCCIONES","LINK","ID_MODULO"], ["ID_INSTANCIA" => $INSTANCIA, "ID_MODULO"=>$value["ID"],"ORDER"=>"ORDEN"]); 
		
	}
	$response = ["response"=>"success", "message"=>"datos obtenidos"];
	  $response["data"]=$modulo;
		print_r(json_encode($response)); 
	}, $entidad."_get_all_modulos");

// ================ GET ALL MODULOS NO BORRADOS =================
	$get_all_modulos_no_borrados = new GetDBOperation("TBL_CUSTOM_CURSOS_MODULOS");
	$get_all_modulos_no_borrados->columns = "*";
	$get_all_modulos_no_borrados->where = ["ID_CURSO" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA,"ORDER"=>"ORDEN", "ARCHIVADO" => 0];
	$router->map( 'GET', "$entidad/modulos/no_borrados/", function(){
		global $get_all_modulos_no_borrados, $database,$INSTANCIA;
		$modulo = $get_all_modulos_no_borrados->execute();
		$modulo = $modulo["data"];
	foreach ($modulo as $key => $value) {
		$modulo[$key]["CLASES"]=$database->select("TBL_CUSTOM_CURSOS_CLASES", ["ID","ORDEN","NOMBRE","INSTRUCCIONES","LINK","ID_MODULO"], 
		["ID_INSTANCIA" => $INSTANCIA, "ID_MODULO"=>$value["ID"],"ORDER"=>"ORDEN", "ARCHIVADO" => 0]); 
		
	}
	$response = ["response"=>"success", "message"=>"datos obtenidos"];
	$response["data"]=$modulo;
		print_r(json_encode($response)); 
	}, $entidad."_get_all_modulos_no_borrados");

// ================ GET SINGLE MODULO =================
 
	$get_single_modulo = new GetByDBOperation("TBL_CUSTOM_CURSOS_MODULOS");
	$get_single_modulo->columns = "*";
	$get_single_modulo->where = ["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA];
	
	$router->map( 'GET', "$entidad/modulo/", function(){
		global $get_single_modulo, $database,$INSTANCIA;
		$modulo = $get_single_modulo->execute();
		
		$modulo = $modulo["data"];
		$modulo["CLASES"] = $database->select("TBL_CUSTOM_CURSOS_CLASES", "*", ["ID_INSTANCIA" => $INSTANCIA, "ID_MODULO"=>$_REQUEST["id"],"ARCHIVADO" => 0, "ORDER"=>"ORDEN"]); 

		foreach($modulo["CLASES"] as $key => $clase){
			if($clase["ID_BLOG"] == null){
				$modulo["CLASES"][$key]["ID_BLOG"] = "";
			}
		}

		$response = ["response"=>"success", "message"=>"datos obtenidos"];
		$response["data"]=$modulo;
		print_r(json_encode($response)); 

	}, $entidad."_get_single_modulo");

$router->map('PUT', "$entidad/modulo/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_objeto = file_get_contents("php://input");
    $update_objeto = json_decode($json_objeto, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$update_objeto, &$other_returns)
    {
        if(!isset($update_objeto["ID"]))
        {
            $codigo_error = "ERR-000000016 | Falta campo ID";
            $mensaje_error = "El endpoint requiere el campo ID para actualizar el registro";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $existe = $database->has("TBL_CUSTOM_CURSOS_MODULOS",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0,
                                        "ID" => $update_objeto["ID"]
                                    ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000017 | Registro no encontrado";
            $mensaje_error = "No existe un módulo con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data_update = $database->update("TBL_CUSTOM_CURSOS_MODULOS",
                                            $update_objeto,
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ARCHIVADO" => 0,
                                                "ID" => $update_objeto["ID"]
                                            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000016 | ". $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $other_returns["count"] = $data_update->rowCount();
        $other_returns["updated"] = $update_objeto;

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
                                    "RUTA_SERVICIO" => "PUT::/modulo/",
                                    "UBICACION_ARCHIVO" => "cursos.php",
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
}, $entidad."_update_modulo");

$router->map('DELETE', "$entidad/clase/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id = $_REQUEST["clase_id"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id, &$other_returns)
    {
        $existe = $database->has("TBL_CUSTOM_CURSOS_CLASES",
                                       [
                                           "ID_INSTANCIA" => $INSTANCIA,
                                           "ARCHIVADO" => 0,
                                           "ID" => $id
                                       ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000015 | Registro no encontrado";
            $mensaje_error = "No existe una clase con este ID o no está vinculada con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data_update = $database->update("TBL_CUSTOM_CURSOS_CLASES",
                                            [
                                                "ARCHIVADO" => 1
                                            ],
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID" => $id
                                            ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BD-000000014 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $other_returns["count"] = $data_update->rowCount();
        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos eliminados correctamente!",
                        "message" => "Se ha(n) eliminado ".$other_returns["count"]." registro(s)",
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
                                    "RUTA_SERVICIO" => "DELETE::/clase/",
                                    "UBICACION_ARCHIVO" => "cursos.php",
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
                            "title" =>  "No se pudo eliminar la información",
                            "message" => "No se pudo eliminar la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudo eliminar la información",
                            "message" => "No se pudo eliminar la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_delete_clase");

$router->map('PUT', "$entidad/clase/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_objeto = file_get_contents("php://input");
    $update_objeto = json_decode($json_objeto, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$update_objeto, &$other_returns)
    {
        if(!isset($update_objeto["ID"]))
        {
            $codigo_error = "ERR-000000013 | Falta campo ID";
            $mensaje_error = "El endpoint requiere el campo ID para actualizar el registro";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $existe = $database->has("TBL_CUSTOM_CURSOS_CLASES",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0,
                                        "ID" => $update_objeto["ID"]
                                    ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000014 | Registro no encontrado";
            $mensaje_error = "No existe una clase con este ID o no está vinculada con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data_update = $database->update("TBL_CUSTOM_CURSOS_CLASES",
                                            $update_objeto,
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ARCHIVADO" => 0,
                                                "ID" => $update_objeto["ID"]
                                            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000013 | ". $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $other_returns["count"] = $data_update->rowCount();
        $other_returns["updated"] = $update_objeto;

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
                                    "RUTA_SERVICIO" => "PUT::/clase/",
                                    "UBICACION_ARCHIVO" => "cursos.php",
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
}, $entidad."_update_clase");

$router->map('POST', "$entidad/clase/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_objeto = file_get_contents("php://input");
    $insert_objeto = json_decode($json_objeto, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$insert_objeto, &$other_returns)
    {
        $insert_objeto["ID_INSTANCIA"] = $INSTANCIA;
        $insert_objeto["USUARIO_CREACION"] = $USUARIO;

        $data_insert = $database->insert("TBL_CUSTOM_CURSOS_CLASES", $insert_objeto);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000015 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $other_returns["count"] = $data_insert->rowCount();
        $other_returns["inserted"] = $insert_objeto;
        $other_returns["id"] = $database->id();

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos guardados correctamente!",
                        "message" => "Se ha(n) insertado ".$other_returns["count"]." registro(s)",
                        "data" => $other_returns,
                        "id" => $other_returns["id"]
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
                                    "RUTA_SERVICIO" => "POST::/clase/",
                                    "UBICACION_ARCHIVO" => "cursos.php",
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
}, $entidad."_insert_clase");
/*
 * endpoint: DELETE /modulo/
 * Archiva un módulo y todas sus clases.
 * params:  modulo_id
 * output:  objeto JSON con el resultado del intento del borrado lógico
*/

$router->map('DELETE', "$entidad/modulo/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id = $_REQUEST["modulo_id"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id, &$other_returns)
    {
        $existe = $database->has("TBL_CUSTOM_CURSOS_MODULOS",
                                       [
                                           "ID_INSTANCIA" => $INSTANCIA,
                                           "ARCHIVADO" => 0,
                                           "ID" => $id
                                       ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000018 | Registro no encontrado";
            $mensaje_error = "No existe un módulo con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $clases = $database->select("TBL_CUSTOM_CURSOS_CLASES", "ID",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID_MODULO" => $id,
                                        "ARCHIVADO" => 0
                                    ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000017 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        foreach($clases as $clase_id)
        {
            $data_update_clases = $database->update("TBL_CUSTOM_CURSOS_CLASES",
                                                    [
                                                        "ARCHIVADO" => 1
                                                    ],
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ID_MODULO" => $id,
                                                        "ARCHIVADO" => 0,
                                                        "ID" => $clase_id
                                                    ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BD-000000018 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                $other_returns["query"] = $database->last();
                return false;
            }
        }

        $data_update = $database->update("TBL_CUSTOM_CURSOS_MODULOS",
                                            [
                                                "ARCHIVADO" => 1,
												"ACTIVO" => 0
                                            ],
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID" => $id
                                            ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BD-000000019 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $other_returns["count"] = $data_update->rowCount();
        $other_returns["clases_archivadas"] = count($clases);
        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos eliminados correctamente!",
                        "message" => "Se ha(n) eliminado ".$other_returns["count"]." registro(s) y ".$other_returns["clases_archivadas"]." clase(s)",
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
                                    "RUTA_SERVICIO" => "DELETE::/modulo/",
                                    "UBICACION_ARCHIVO" => "cursos.php",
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
                            "title" =>  "No se pudo eliminar la información",
                            "message" => "No se pudo eliminar la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudo eliminar la información",
                            "message" => "No se pudo eliminar la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_delete_modulo");
// ================ UPDATE CLASE=================
	$update_orden_moduloo = new UpdateDBOperation("TBL_CUSTOM_CURSOS_MODULOS", ["ORDEN"], "ID");
		$router->map( 'PUT', "$entidad/modulo_orden/", function(){
			global $update_orden_moduloo, $database;
			$response = $update_orden_moduloo->execute();
			//$response["last"]= $database->last();
			print_r(json_encode($response));
		}, $entidad."_update_orden_modulo");

// ================ GET ALL ARCHIVOS=================
	$get_all_archivos = new GetDBOperation("TBL_CUSTOM_CURSOS_ARCHIVOS");
	$get_all_archivos->columns = "*";
	$get_all_archivos->where = ["ID_INSTANCIA" => $INSTANCIA,"ID_MODULO"=>$_REQUEST["id"]];
	$router->map( 'GET', "$entidad/archivos/", function(){
		global $get_all_archivos;
		$response = $get_all_archivos->execute();
		print_r(json_encode($response));
	}, $entidad."get_all_archivos");

// ================ GET ALL ARCHIVOS NO BORRADOS=================
$get_all_archivos_no_borrados = new GetDBOperation("TBL_CUSTOM_CURSOS_ARCHIVOS");
$get_all_archivos_no_borrados->columns = "*";
$get_all_archivos_no_borrados->where = ["ID_INSTANCIA" => $INSTANCIA,"ID_MODULO"=>$_REQUEST["id"], "ARCHIVADO"=> 0];
$router->map( 'GET', "$entidad/archivos/no_borrados/", function(){
    global $get_all_archivos_no_borrados;
    $response = $get_all_archivos_no_borrados->execute();
    print_r(json_encode($response));
}, $entidad."get_all_archivos_no_borrados");

// ================ DELETE ARCHIVO ================= 
$delete_archivo = new UpdateDBOperation("TBL_CUSTOM_CURSOS_ARCHIVOS", ["ARCHIVADO"], "ID");
$router->map( 'PUT', "$entidad/archivos/eliminar/", function(){
	global $delete_archivo, $database;
	$response = $delete_archivo->execute();
	print_r(json_encode($response));
}, $entidad."delete_archivo");

// ================ INSERT RECURSO A CURSO =======
	$insert_cursos_archivo = new InsertDBOperation("TBL_CUSTOM_CURSOS_ARCHIVOS",["ID_MODULO","NOMBRE","DESCRIPCION","ARCHIVO","LINK"]);
	$insert_cursos_archivo->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$router->map("POST","$entidad/archivos/",function() { 
		global $insert_cursos_archivo, $database;
		$json =	file_get_contents("php://input"); 
		$cliente =	json_decode($json); 
		$response = $insert_cursos_archivo->execute();
		print_r(json_encode($response));

	}, $entidad."insert_cursos_archivo");

// ================ UPDATE CURSO AGREGAR MANUAL =======
$update_cursos_manual = new UpdateDBOperation("TBL_CUSTOM_CURSOS", ["MANUAL_PDF", "NAME_MANUAL_PDF"], "ID");

$router->map("PUT", "$entidad/agregar-manual/", function () {
    global $update_cursos_manual, $database;
    $response = $update_cursos_manual->execute();
    print_r(json_encode($response));
}, $entidad . "_update_cursos_manual");

// ================ GET CURSO PARA SU MANUAL ================== 
// PHP code to handle the GET request for curso-manual data
$get_curso_manual = new GetDBOperation("TBL_CUSTOM_CURSOS");
$get_curso_manual->columns = ["MANUAL_PDF", "NAME_MANUAL_PDF"];
$get_curso_manual->where = ["ID" => $_REQUEST["id"]];
$router->map('GET', "$entidad/curso-manual/", function () {
    global $get_curso_manual;
    $response = $get_curso_manual->execute();
    print_r(json_encode($response));
}, $entidad."get_curso");

	
// ================ UPDATE RECURSO ================= 
$$update_curso_recurso = new UpdateDBOperation("TBL_CUSTOM_CURSOS_ARCHIVOS",  ["NOMBRE", "DESCRIPCION", "ARCHIVO", "LINK"], "ID");
$router->map( 'PUT', "$entidad/recurso/", function(){
	global $$update_curso_recurso, $database;
	$response = $$update_curso_recurso->execute();
	print_r(json_encode($response));
}, $entidad."_$update_curso_recurso");

// ================ GET SINGLE DETALLES RECURSO EN UN CURSO  =================
	$get_cursos_archivos_detalles = new GetByDBOperation("TBL_CUSTOM_CURSOS_ARCHIVOS");
	$get_cursos_archivos_detalles->columns = ["ID","NOMBRE", "DESCRIPCION", "ARCHIVO","LINK"];
	$get_cursos_archivos_detalles->where = ["ID" => $_REQUEST["id"],"ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/archivo/detalle/", function(){
		global $get_cursos_archivos_detalles;
		$response = $get_cursos_archivos_detalles->execute();
		print_r(json_encode($response));
	}, $entidad."_get_cursos_archivos_detalles");


// ================ GET ALL CURSOS ALUMNOS INSCRITOS ================= 
	$get_cursos_alumnos_inscritos = new GetDBOperation("TBL_WEBINARS_PAGO");
	$get_cursos_alumnos_inscritos->columns = ["TBL_WEBINARS_PAGO.ARCHIVADO","TIPO_DE_PAGO", "TBL_WEBINARS_USUARIOS.NOMBRE", "TBL_WEBINARS_PAGO.ID" ,"TBL_WEBINARS_USUARIOS.TELEFONO", "TBL_WEBINARS_USUARIOS.EMAIL", "CUPON", "TBL_WEBINARS_PAGO.FECHA_ACTUALIZACION", "TBL_WEBINARS_PAGO.TOTAL", "TBL_WEBINARS_PAGO.STATUS", "TBL_WEBINARS_PAGO.LUGAR_INSCRIPCION","ID_PAGO"];
	$get_cursos_alumnos_inscritos->join = ["[><]TBL_WEBINARS_USUARIOS" => ["ID_USUARIO" => "ID"]];
	$get_cursos_alumnos_inscritos->where = ["TBL_WEBINARS_PAGO.ID_INSTANCIA" => $INSTANCIA, "TBL_WEBINARS_PAGO.ID_CURSO" => $_REQUEST["curso"] ,"TBL_WEBINARS_PAGO.STATUS" => ["pagada", "pagado"], "TBL_WEBINARS_PAGO.ARCHIVADO" => ["0"]];
	$router->map( 'GET', "$entidad/curso/alumnos_inscritos/", function() {
		global $get_cursos_alumnos_inscritos, $database;
		$response = $get_cursos_alumnos_inscritos->execute();		
		print_r(json_encode($response));
	}, $entidad."get_cursos_alumnos_inscritos");


// ================ UPDATE CLASE VIDEO================= 
	$update_curso_modulo_clase_video = new UpdateDBOperation("TBL_CUSTOM_CURSOS_CLASES", ["LINK"], "ID");
	$router->map( 'PUT', "$entidad/modulo/clase/video/", function(){
		global $update_curso_modulo_clase_video, $database;
		$response = $update_curso_modulo_clase_video->execute();
		//$response["last"]= $database->last();
		print_r(json_encode($response));
	}, $entidad."_update_curso_modulo_clase_video");

// ================ GET EVIDENCIAS BY CURSO =================
	$router->map('GET', "$entidad/evidencias_por_curso/", function(){
		global $INSTANCIA, $database;

		$response["data"] = $database->query("
			SELECT E.ID, C.NOMBRE AS CLASE, concat_ws(' ', U.NOMBRE, U.APELLIDO) AS USUARIO, E.FECHA_CREACION, E.ARCHIVO
			FROM TBL_CUSTOM_CURSOS_EVIDENCIAS E
			INNER JOIN TBL_WEBINARS_USUARIOS U ON E.ID_USUARIO = U.ID
			INNER JOIN TBL_CUSTOM_CURSOS_CLASES C ON E.ID_CLASE = C.ID
			INNER JOIN TBL_CUSTOM_CURSOS_MODULOS M ON C.ID_MODULO = M.ID
			INNER JOIN TBL_CUSTOM_CURSOS T ON M.ID_CURSO = T.ID
			WHERE T.ID_INSTANCIA = " . $INSTANCIA . " 
			AND T.ID = " . $_REQUEST["curso"] . " 
			ORDER BY E.ID
		")->fetchAll();

		$info_error = $database->error();
		if($info_error[2]){
			$response["response"] = "error";
			$response["CODIGO_ERROR"] =$info_error[1];
			$response["MENSAJE_ERROR"] = $info_error[2];
			//$response["last"] = $database->last();
		}
		else {
			$response["response"] = "success";
		}

		echo json_encode($response);
	}, $entidad."_get_evidencias_por_curso");

// ================ GET EVIDENCIAS BY USER =======================
$router->map('GET', "$entidad/evidencias-por-usuario/", function(){
	global $INSTANCIA, $database;

	$response = [];
	$id_usuario_publico = $_REQUEST["id"];

	$tareas = [];

	$tareas = $database->select("TBL_CUSTOM_CURSOS_EVIDENCIAS(TAREA)",
		[
			//JOINS
			"[><]TBL_WEBINARS_USUARIOS(USUARIO)" => ["TAREA.ID_USUARIO" => "ID"],
			"[><]TBL_CUSTOM_CURSOS_CLASES(CLASE)" => ["TAREA.ID_CLASE" => "ID"],
			"[><]TBL_CUSTOM_CURSOS_MODULOS(MODULO)" => ["CLASE.ID_MODULO" => "ID"],
			"[><]TBL_CUSTOM_CURSOS(CURSO)" => ["MODULO.ID_CURSO" => "ID"]
		],
		[
			//COLUMNS
			"TAREA.ID",
			"CLASE.NOMBRE(CLASE)",
			"MODULO.NOMBRE(MODULO)",
			"CURSO.NOMBRE(CURSO)",
			"USUARIO.NOMBRE",
			"USUARIO.APELLIDO",
			"TAREA.FECHA_CREACION",
			"TAREA.ARCHIVO"
		],
		[
			//WHERE
			"AND" => [
				"CURSO.ID_INSTANCIA" => $INSTANCIA,
				"USUARIO.ID_USUARIO_PUBLICO" => $id_usuario_publico
			],
			"ORDER" => [
				"TAREA.ID" => "DESC"
			]
		]
	);

	$error_info = $database->error();
	if($error_info[2]){
		$response["response"] = "error";
		$response["message"] = "Hubo un problema al intentar obtener las tareas del usuario.";
		$response["CODIGO_ERROR"] = $error_info[1];
		$response["MENSAJE_ERROR"] = $error_info[2];
		//$response["last"] = $database->last();	for debug only
	}
	else {
		$response["response"] = "success";
		$response["data"] = $tareas;
		$response["message"] = "Se obtuvo la información del usuario de manera correcta.";
		//$response["last"] = $database->last();	for debug only
	}

	echo json_encode($response);

}, $entidad."_get_evidencias_por_usuario");

// =============== GET ALMACENAMIENTO DE VÍDEOS ==================
	$router->map( 'GET', "$entidad/videos/almacenamiento/", function(){
		global $global_repopath, $INSTANCIA, $database;
		
		$videos_db = $database->select("TBL_CUSTOM_CURSOS_CLASES", ["ID", "NOMBRE (NOMBRE_CLASE)", "LINK (RUTA)", "ARCHIVADO"]);

		$videos = [];
		$total = 0;

		foreach($videos_db as $i => $reg_video) {
			$nombre = $reg_video["RUTA"];
			$reg_video["RUTA"] = $global_repopath."/public/".$reg_video["RUTA"];
			if(!empty($nombre) && file_exists($reg_video["RUTA"]) ){
				$reg_video["ESPACIO_EN_BYTES"] = filesize($reg_video["RUTA"]);
				$total += $reg_video["ESPACIO_EN_BYTES"];
				array_push($videos, $reg_video);
			}
			
		}

		$response["data"] = array("TOTAL_ESPACIO_EN_BYTES" => $total, "DETALLES" => $videos );

		print_r(json_encode($response));
	}, $entidad."_get_cursos_videos_almacenamiento");


	// ================ GET ALL PAGOS CON CUSTOM_CURSO PARA UN USUARIO  =================
	$router->map( 'GET', "$entidad/pagos/usuario/", function(){
		global $database, $INSTANCIA;
		$response 	= 	array("response"=>"success");
		$data = $database->select(
			"TBL_WEBINARS_PAGO",
			[
				"[><]TBL_CUSTOM_CURSOS" => ["ID_CURSO" => "ID"],
				"[><]TBL_WEBINARS_USUARIOS" => ["TBL_WEBINARS_PAGO.ID_USUARIO" => "ID"],
			],
			[
				"TBL_WEBINARS_PAGO.ID",
				"TBL_CUSTOM_CURSOS.NOMBRE",
				"TBL_WEBINARS_PAGO.STATUS",
				"TBL_WEBINARS_PAGO.TIPO_DE_PAGO",
				"TBL_WEBINARS_PAGO.FECHA_ACTUALIZACION",
				"TBL_WEBINARS_PAGO.FECHA_CREACION",
				"TBL_WEBINARS_PAGO.TOTAL",
			],
			[
				"AND"=>[
					"TBL_WEBINARS_USUARIOS.ID_USUARIO_PUBLICO" => $_REQUEST["id"],
					"TBL_WEBINARS_PAGO.ID_INSTANCIA" => $INSTANCIA,
					// "TBL_WEBINARS_PAGO.ARCHIVADO" => 0,
					"STATUS" => ["pagada", "pagado"],
					"TBL_CUSTOM_CURSOS.ACTIVO" => 1,
				]
			]
		);
		$cursos=[];
		foreach ($data as $key => $value) {
			array_push(
				$cursos,
				[
					"ID"=>$value[ID],
					"NOMBRE"=>$value[NOMBRE],
					"STATUS"=>$value[STATUS],
					"TIPO_DE_PAGO"=>$value[TIPO_DE_PAGO],
					"FECHA_ACTUALIZACION"=>$value[FECHA_ACTUALIZACION],
					"FECHA_CREACION"=>$value[FECHA_CREACION],
					"TOTAL"=>$value[TOTAL],
				]
			);
		}
		$response["data"] = $cursos;
		print_r(json_encode($response));
	}, $entidad."_get_pagos_cursos_usuario");

	// ================ GET ALL CURSOS PARA UN USUARIO FROM PAGOS =================
$router->map( 'GET', "$entidad/pagados/usuario/", function(){
	global $database, $INSTANCIA;
	$response 	= 	array("response"=>"success");
	$data = $database->select(
		"TBL_WEBINARS_PAGO",
		[
			"[><]TBL_CUSTOM_CURSOS" => ["ID_CURSO" => "ID"],
			"[><]TBL_WEBINARS_USUARIOS" => ["TBL_WEBINARS_PAGO.ID_USUARIO" => "ID"],
		],
		[
			"TBL_CUSTOM_CURSOS.ID",
			"TBL_CUSTOM_CURSOS.NOMBRE",
			"TBL_CUSTOM_CURSOS.RESUMEN",
			"TBL_CUSTOM_CURSOS.FECHA_CREACION",
			"TBL_CUSTOM_CURSOS.FECHA_ACTUALIZACION",
			"TBL_CUSTOM_CURSOS.IMAGEN",
			"TBL_CUSTOM_CURSOS.PERMALINK",
			"TBL_WEBINARS_PAGO.ARCHIVADO",
			"TBL_CUSTOM_CURSOS.ETIQUETAS"
		],
		[
			"AND"=>[
				"TBL_WEBINARS_USUARIOS.ID_USUARIO_PUBLICO" => $_REQUEST["id"],
				"TBL_WEBINARS_PAGO.ID_INSTANCIA" => $INSTANCIA,
				//"TBL_WEBINARS_PAGO.ARCHIVADO" => 0,
				"STATUS" => ["pagada", "pagado"],
				"TBL_CUSTOM_CURSOS.ACTIVO" => 1,
			]
		]
	);
	$cursos=[];
	foreach ($data as $key => $value) {
		array_push(
			$cursos,
			[
				"ID"=>$value[ID],
				"NOMBRE"=>$value[NOMBRE],
				"RESUMEN"=>$value[RESUMEN],
				"FECHA_CREACION"=>$value[FECHA_CREACION],
				"FECHA_ACTUALIZACION"=>$value[FECHA_ACTUALIZACION],
				"IMAGEN"=>$value[IMAGEN],
				"PERMALINK"=>$value[PERMALINK],
				"ARCHIVADO" => $value[ARCHIVADO],
				"ETIQUETAS"=>$value[ETIQUETAS]
			]
		);
	}
	$response["data"] = $cursos;
	print_r(json_encode($response));
}, $entidad."_get_custom_cursos_pagos_usuario");

// =============== ARCHIVAR CURSO POR USUARIO ==========
$router->map('POST', "$entidad/archivar_curso/", function(){
	global $database, $USUARIO, $INSTANCIA;

	$json = file_get_contents("php://input");
	$data = json_decode($json);              

    // var_dump($data);
    $id_usuario = $data->ID_USUARIO;
    $id_curso = $data->ID_CURSO;
	$estado = $data->ESTADO;

	$archivar_webinar = $database->update("TBL_WEBINARS_PAGO",
											[
												"ARCHIVADO" => $estado
											],
											[
												"ID_CURSO" => $id_curso,
												"ID_USUARIO" => $id_usuario
											]
										);
	
	if ( $database->error()[1] > 0) {
		$response = ["response"=>"error", "message"=>$database->error()[2]];
	}

	$response["last"] = $database->last();
	$response["response"] = "success";	

	print_r(json_encode($response));
}, $entidad."archivar_curso");

// ================ UPDATE VALIDO_CERTIFICACION =================
$update_curso_valido = new UpdateDBOperation("TBL_CUSTOM_CURSOS",  ["VALIDO_CERTIFICACION"], "ID");
$router->map( 'PUT', "$entidad/curso/valido_certificacion/", function(){
	global $update_curso_valido, $database;
	$response = $update_curso_valido->execute();
	$response["last"] = $database->last(); 
	print_r(json_encode($response));
}, $entidad."_update_curso_valido_certificacion");

// ================ GET ALL PAGOS CON CUSTOM_CURSO PARA UN USUARIO  =================
$router->map( 'GET', "$entidad/check_instancia/", function(){
	global $database, $INSTANCIA;	

	$data = $database->get(
		"TBL_SUPERADMIN_INSTANCIAS",
		"*",
		[
			"ID" => $INSTANCIA
		]
	);

	$response["data"] = $data;
	print_r(json_encode($response));

}, $entidad."_check_instancia");

// =================== INSERT VIDEO EN CLASE ==========================

$router->map("PUT", "$entidad/blog_clase/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $blog = file_get_contents("php://input");
    $blog = json_decode($blog);

	$blog->ID_BLOG = ($blog->ID_BLOG === "") ? null : $blog->ID_BLOG;

    $database->update("TBL_CUSTOM_CURSOS_CLASES",
                                [									
                                    "CATEGORIA" => 1,
									"ID_BLOG" => $blog->ID_BLOG
								],
								[
									"ID" => $blog->ID_CLASE,
									"ID_INSTANCIA" => $INSTANCIA,
									"ID_MODULO" => $blog->ID_MODULO,
									"ARCHIVADO" => 0
								]
    );

    $error_info = $database->error(); 

    if($error_info[2]){
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }                            

    if(!$mensaje_error){
        $response["response"] = "success";
        $response["message"] = "Registro insertado con éxito";
    }            
    else{
        $response["response"] = "error";
        $response["message"] = $mensaje_error;
        $response["codigo"] = $codigo_error;
    }

    print_r(json_encode($response));
},$entidad."_insert_blog_clase");

// =================== INSERT ARCHIVO EN CLASE ==========================

$router->map("PUT", "$entidad/archivo_clase/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $documento = file_get_contents("php://input");
    $documento = json_decode($documento);


    $database->update("TBL_CUSTOM_CURSOS_CLASES",
                                [
									"CATEGORIA" => 4,
                                    "NOMBRE_DOCUMENTO" => $documento->NOMBRE,
									"DOCUMENTO" => $documento->ARCHIVO
								],
								[
									"ID" => $documento->ID_CLASE,
									"ID_INSTANCIA" => $INSTANCIA,
									"ID_MODULO" => $documento->ID_MODULO,
									"ARCHIVADO" => 0
								]
    );

    $error_info = $database->error(); 

    if($error_info[2]){
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }                            

    if(!$mensaje_error){
        $response["response"] = "success";
        $response["message"] = "Registro insertado con éxito";
    }            
    else{
        $response["response"] = "error";
        $response["message"] = $mensaje_error;
        $response["codigo"] = $codigo_error;
    }

    print_r(json_encode($response));
},$entidad."_insert_archivo_clase");

// =================== INSERT VIDEO EN CLASE ==========================

$router->map("PUT", "$entidad/video_clase/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $video = file_get_contents("php://input");
    $video = json_decode($video);


    $database->update("TBL_CUSTOM_CURSOS_CLASES",
                                [
									"CATEGORIA" => 5,
                                    "LINK" => $video->LINK,
									"NOMBRE_DOCUMENTO" => $video->NOMBRE,
									"DOCUMENTO" => $video->ARCHIVO
								],
								[
									"ID" => $video->ID_CLASE,
									"ID_INSTANCIA" => $INSTANCIA,
									"ID_MODULO" => $video->ID_MODULO,
									"ARCHIVADO" => 0
								]
    );

    $error_info = $database->error(); 

    if($error_info[2]){
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }                            

    if(!$mensaje_error){
        $response["response"] = "success";
        $response["message"] = "Registro insertado con éxito";
    }            
    else{
        $response["response"] = "error";
        $response["message"] = $mensaje_error;
        $response["codigo"] = $codigo_error;
    }

    print_r(json_encode($response));
},$entidad."_insert_video_clase");


// =================== INSERT VIDEO YOUTUBE EN CLASE ==========================

$router->map("PUT", "$entidad/youtube_clase/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_youtube = file_get_contents("php://input");
    $update_youtube = json_decode($json_youtube, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$update_youtube, &$other_returns)
    {
        if(!isset($update_youtube["ID_CLASE"]))
        {
            $codigo_error = "ERR-000000000 | Falta campo ID_CLASE";
            $mensaje_error = "El endpoint requiere el campo ID_CLASE para actualizar el registro";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $existe = $database->has("TBL_CUSTOM_CURSOS_CLASES",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0,
                                        "ID" => $update_youtube["ID_CLASE"]
                                    ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe una clase con este ID o no está vinculada con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if(isset($update_youtube["YOUTUBE"]))
        {
            preg_match('/v=([^&]+)/', $update_youtube["YOUTUBE"], $matches);
            if(isset($matches[1]))
            {
                $videoId = $matches[1];
                $update_youtube["YOUTUBE"] = "https://www.youtube.com/embed/" . $videoId;
            }
        }

        $data_update = $database->update("TBL_CUSTOM_CURSOS_CLASES",
                                            [
                                                "CATEGORIA" => 6,
                                                "NOMBRE_YOUTUBE" => $update_youtube["NOMBRE_YOUTUBE"],
                                                "YOUTUBE" => $update_youtube["YOUTUBE"]
                                            ],
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ARCHIVADO" => 0,
                                                "ID" => $update_youtube["ID_CLASE"]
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
        $other_returns["updated"] = $update_youtube;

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
                                    "RUTA_SERVICIO" => "PUT::/youtube_clase/",
                                    "UBICACION_ARCHIVO" => "cursos.php",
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
},$entidad."_insert_youtube_clase");

// ================ GET ALL ALUMNOS CURSO =================
$router->map('GET', "$entidad/alumnos_by_curso/", function() {
    global $database, $INSTANCIA;

    $query = isset($_REQUEST['query']) ? trim($_REQUEST['query']) : "";
    $estado = isset($_REQUEST['estado']) ? trim($_REQUEST['estado']) : "";
    $cupon = isset($_REQUEST['cupon']) ? trim($_REQUEST['cupon']) : "";
	$estado_publico = isset($_REQUEST['estado_publico']) ? trim($_REQUEST['estado_publico']) : "";
    $pagina = isset($_REQUEST['page']) ? max(1, intval($_REQUEST['page'])) : 1;
    $pageSize = isset($_REQUEST['pageSize']) ? intval($_REQUEST['pageSize']) : 25;

    $codigo_error = "";
    $mensaje_error = "";
    $lista_alumnos = [];
    $total_alumnos = 0;

    $respuesta = $database->action(function($database) use ( $query, $estado, $cupon, $estado_publico, $pagina, $pageSize, $INSTANCIA, &$lista_alumnos, &$total_alumnos, &$codigo_error, &$mensaje_error ) 
	{
        $select = "TBL_WEBINARS_USUARIOS(U)"; // Usamos alias 'U'
        $join = [
            "[>]TBL_WEBINARS_PAGO(P)" => ["U.ID" => "ID_USUARIO"],
            "[>]TBL_ELEARNING_USUARIOS_PUBLICOS(E)" => ["U.ID_USUARIO_PUBLICO" => "ID_USUARIO_PUBLICO"]

        ];
        $columns = [
            "U.ID",
            "U.ID_USUARIO_PUBLICO",
            "U.NOMBRE",
            "U.EMAIL",
            "U.TELEFONO",
            "P.ID(ID_PAGO)",
            "P.ARCHIVADO(ESTATUS)",
            "P.CUPON",
			"E.ESTADO(ESTADO_PUBLICO)"
        ];

        $where = [
            "U.ID_INSTANCIA" => $INSTANCIA,
			"P.STATUS" => "pagada"
        ];

        if ($query !== "") 
		{
            $where["OR"] = [
                "U.NOMBRE[~]" => $query,
                "U.EMAIL[~]" => $query
            ];
        }

        if ($estado !== "") 
		{
            $where["P.ARCHIVADO"] = $estado;
        }

        if ($cupon !== "") 
		{
            $where["P.CUPON[~]"] = $cupon;
        }
        
		if ($estado_publico != ""){
            $where["E.ESTADO[~]"] = $estado_publico;
        }
        
        $where_for_count = $where;
        
        $subquery_result = $database->select($select, $join, "U.ID", array_merge($where_for_count, ["GROUP" => "U.ID"]));
        $total_alumnos = count($subquery_result);
        
        $error_info = $database->error();
        if ($error_info[2]) 
		{
            $codigo_error = "DB-COUNT-ERR";
            $mensaje_error = $error_info[2];
            return false;
        }

        $offset = ($pagina - 1) * $pageSize;
        $where["ORDER"] = ["U.ID" => "DESC"];
        $where["LIMIT"] = [$offset, $pageSize];
        $where["GROUP"] = "U.ID";

        $lista_alumnos = $database->select($select, $join, $columns, $where);
        $error_info = $database->error();
        if ($error_info[2]) 
		{
            $codigo_error = "DB-SELECT-ERR";
            $mensaje_error = $error_info[2];
            return false;
        }

        return true;
    });

    if ($respuesta) 
	{
        $response = [
            "response" => "success",
            "data" => $lista_alumnos,
            "total" => intval($total_alumnos),
            "page" => $pagina,
            "pageSize" => $pageSize
        ];
    } 
	else 
	{
        $response = [
            "response" => "error",
            "title" => "Error al obtener alumnos",
            "message" => "CODIGO: $codigo_error | MENSAJE: $mensaje_error"
        ];
    }

    print_r(json_encode($response));
}, $entidad."_get_alumnos_by_curso");

// ================ GET ALL ENTREGAS BY CURSO =================
$router->map( 'GET', "$entidad/entregas_by_curso/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $response = array();

    $codigo_error = "";
    $mensaje_error = "";

	$pagina_solicitada = intval($_REQUEST['p']);
    $registros_por_pagina = 50;

    $offset = (($pagina_solicitada-1)*$registros_por_pagina);
    $limit = ($registros_por_pagina);

	$evidencias = $database->query("
							SELECT 
							TBL_CUSTOM_CURSOS_EVIDENCIAS.ID_CLASE,
							TBL_CUSTOM_CURSOS_EVIDENCIAS.ID_USUARIO,
							TBL_CUSTOM_CURSOS_EVIDENCIAS.STATUS,
							TBL_ELEARNING_USUARIOS_PUBLICOS.NOMBRE,
							TBL_ELEARNING_USUARIOS_PUBLICOS.INSTITUTO,
							MAX(TBL_CUSTOM_CURSOS_EVIDENCIAS.FECHA_CREACION) AS FECHA_CREACION,
							TBL_CUSTOM_CURSOS_CLASES.NOMBRE AS CLASE, 
							TBL_CUSTOM_CURSOS_MODULOS.NOMBRE AS MODULO
							FROM TBL_CUSTOM_CURSOS_EVIDENCIAS

							INNER JOIN TBL_WEBINARS_USUARIOS
							ON TBL_CUSTOM_CURSOS_EVIDENCIAS.ID_USUARIO = TBL_WEBINARS_USUARIOS.ID

							LEFT JOIN TBL_ELEARNING_USUARIOS_PUBLICOS
							ON TBL_WEBINARS_USUARIOS.ID_USUARIO_PUBLICO = TBL_ELEARNING_USUARIOS_PUBLICOS.ID_USUARIO_PUBLICO


							INNER JOIN TBL_CUSTOM_CURSOS_CLASES 
							ON TBL_CUSTOM_CURSOS_EVIDENCIAS.ID_CLASE = TBL_CUSTOM_CURSOS_CLASES.ID 

							INNER JOIN TBL_CUSTOM_CURSOS_MODULOS 
							ON TBL_CUSTOM_CURSOS_CLASES.ID_MODULO = TBL_CUSTOM_CURSOS_MODULOS.ID

							WHERE TBL_CUSTOM_CURSOS_EVIDENCIAS.ID_INSTANCIA = $INSTANCIA
							AND TBL_CUSTOM_CURSOS_EVIDENCIAS.ARCHIVADO = 0
							AND TBL_CUSTOM_CURSOS_CLASES.ARCHIVADO = 0 
							AND TBL_CUSTOM_CURSOS_MODULOS.ARCHIVADO = 0
							AND TBL_CUSTOM_CURSOS_EVIDENCIAS.STATUS = 'PENDIENTE'
							-- AND NOT EXISTS (
							-- 	SELECT 1 
							-- 	FROM TBL_CUSTOM_CLASES_USUARIO
							-- 	WHERE 
							-- 		TBL_CUSTOM_CLASES_USUARIO.ID_INSTANCIA = $INSTANCIA
							-- 		AND TBL_CUSTOM_CLASES_USUARIO.VISTO = 1
							-- 		AND TBL_CUSTOM_CLASES_USUARIO.ID_USUARIO = TBL_CUSTOM_CURSOS_EVIDENCIAS.ID_USUARIO
							-- 		AND TBL_CUSTOM_CLASES_USUARIO.ID_CLASE = TBL_CUSTOM_CURSOS_EVIDENCIAS.ID_CLASE
							-- )

							GROUP BY 
							TBL_CUSTOM_CURSOS_EVIDENCIAS.ID_CLASE, 
							TBL_CUSTOM_CURSOS_EVIDENCIAS.ID_USUARIO,
							TBL_ELEARNING_USUARIOS_PUBLICOS.NOMBRE, 
							TBL_ELEARNING_USUARIOS_PUBLICOS.INSTITUTO, 
							TBL_CUSTOM_CURSOS_CLASES.NOMBRE, 
							TBL_CUSTOM_CURSOS_MODULOS.NOMBRE

							ORDER BY FECHA_CREACION DESC	
							LIMIT $limit OFFSET $offset
	")->fetchAll();           

	foreach($evidencias as $key => $evidencia){
		
		$fechaOriginal = $evidencia["FECHA_CREACION"];		
		$fecha = new DateTime($fechaOriginal);
	
		// Definir los meses en español
		$mesesEspanol = array(
			'January' => 'Enero',
			'February' => 'Febrero',
			'March' => 'Marzo',
			'April' => 'Abril',
			'May' => 'Mayo',
			'June' => 'Junio',
			'July' => 'Julio',
			'August' => 'Agosto',
			'September' => 'Septiembre',
			'October' => 'Octubre',
			'November' => 'Noviembre',
			'December' => 'Diciembre'
		);
	
		$mesIngles = $fecha->format('F');				
		$mesEspanol = $mesesEspanol[$mesIngles];
	
		// Formatear la fecha como 'd de [mes] Y'
		$fechaFormateada = $fecha->format('d') . ' de ' . $mesEspanol . ' ' . $fecha->format('Y');			
		$evidencias[$key]["FECHA_CREACION"] =  $fechaFormateada;

		if($database->has("TBL_CUSTOM_CLASES_USUARIO",["ID_INSTANCIA" => $INSTANCIA, "VISTO" => 1, "ID_USUARIO" => $evidencia["ID_USUARIO"], "ID_CLASE" => $evidencia["ID_CLASE"]])){
			$evidencias[$key]["APROBADA"] = true;
		}
		else{
			$evidencias[$key]["APROBADA"] = false;
		}
	}

	// $evidencias = array_filter($evidencias, function($evidencia) {
	// 	return !$evidencia["APROBADA"];
	// });
	
	$total = $database->query("
			SELECT 
			TBL_CUSTOM_CURSOS_EVIDENCIAS.ID_CLASE,
			TBL_CUSTOM_CURSOS_EVIDENCIAS.ID_USUARIO,
			TBL_ELEARNING_USUARIOS_PUBLICOS.NOMBRE,
			TBL_ELEARNING_USUARIOS_PUBLICOS.INSTITUTO,
			MAX(TBL_CUSTOM_CURSOS_EVIDENCIAS.FECHA_CREACION) AS FECHA_CREACION,
			TBL_CUSTOM_CURSOS_CLASES.NOMBRE AS CLASE, 
			TBL_CUSTOM_CURSOS_MODULOS.NOMBRE AS MODULO
			FROM TBL_CUSTOM_CURSOS_EVIDENCIAS

			INNER JOIN TBL_WEBINARS_USUARIOS
			ON TBL_CUSTOM_CURSOS_EVIDENCIAS.ID_USUARIO = TBL_WEBINARS_USUARIOS.ID

			LEFT JOIN TBL_ELEARNING_USUARIOS_PUBLICOS
			ON TBL_WEBINARS_USUARIOS.ID_USUARIO_PUBLICO = TBL_ELEARNING_USUARIOS_PUBLICOS.ID_USUARIO_PUBLICO


			INNER JOIN TBL_CUSTOM_CURSOS_CLASES 
			ON TBL_CUSTOM_CURSOS_EVIDENCIAS.ID_CLASE = TBL_CUSTOM_CURSOS_CLASES.ID 

			INNER JOIN TBL_CUSTOM_CURSOS_MODULOS 
			ON TBL_CUSTOM_CURSOS_CLASES.ID_MODULO = TBL_CUSTOM_CURSOS_MODULOS.ID

			WHERE TBL_CUSTOM_CURSOS_EVIDENCIAS.ID_INSTANCIA = $INSTANCIA
			AND TBL_CUSTOM_CURSOS_EVIDENCIAS.ARCHIVADO = 0
			AND TBL_CUSTOM_CURSOS_CLASES.ARCHIVADO = 0 
			AND TBL_CUSTOM_CURSOS_MODULOS.ARCHIVADO = 0
			AND NOT EXISTS (
				SELECT 1 
				FROM TBL_CUSTOM_CLASES_USUARIO
				WHERE 
					TBL_CUSTOM_CLASES_USUARIO.ID_INSTANCIA = $INSTANCIA
					AND TBL_CUSTOM_CLASES_USUARIO.VISTO = 1
					AND TBL_CUSTOM_CLASES_USUARIO.ID_USUARIO = TBL_CUSTOM_CURSOS_EVIDENCIAS.ID_USUARIO
					AND TBL_CUSTOM_CLASES_USUARIO.ID_CLASE = TBL_CUSTOM_CURSOS_EVIDENCIAS.ID_CLASE
			)

			GROUP BY 
			TBL_CUSTOM_CURSOS_EVIDENCIAS.ID_CLASE, 
			TBL_CUSTOM_CURSOS_EVIDENCIAS.ID_USUARIO,
			TBL_ELEARNING_USUARIOS_PUBLICOS.NOMBRE, 
			TBL_ELEARNING_USUARIOS_PUBLICOS.INSTITUTO, 
			TBL_CUSTOM_CURSOS_CLASES.NOMBRE, 
			TBL_CUSTOM_CURSOS_MODULOS.NOMBRE

			ORDER BY FECHA_CREACION DESC;				
	")->fetchAll(); 

	$total = count($total);

    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }    
    
    if (!$mensaje_error) {
        $response["response"] = "success";
        $response["data"] = $evidencias;
        $response["total"] = $total;
    } 
    else {
        $response["response"] = "error";           
        $response["title"] = "Error al obtener las evidencias del curso.";
        $response["message"] = ["No se pudo encontrar las evidencias del curso debido a un problema interno: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
    }
    
    print_r(json_encode($response));

}, $entidad."_get_entregas_by_curso");

// ================ GET ALL ENTREGAS BY ALUMNO CURSO =================
$router->map( 'GET', "$entidad/entregas_alumnos_by_curso/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $response = array();

	$ID_ALUMNO = $_REQUEST["id_alumno"];

    $codigo_error = "";
    $mensaje_error = "";

    $pagina_solicitada = intval($_REQUEST['p']);
    $registros_por_pagina = 50;

    $offset = (($pagina_solicitada-1)*$registros_por_pagina);
    $limit = ($registros_por_pagina);

	$evidencias = $database->query("
							SELECT 
								TBL_CUSTOM_CURSOS_EVIDENCIAS.ID_CLASE,
								TBL_CUSTOM_CURSOS_EVIDENCIAS.STATUS,
								MAX(TBL_CUSTOM_CURSOS_EVIDENCIAS.FECHA_CREACION) AS FECHA_CREACION,
								TBL_CUSTOM_CURSOS_CLASES.NOMBRE AS CLASE, 
								TBL_CUSTOM_CURSOS_MODULOS.NOMBRE AS MODULO
							FROM TBL_CUSTOM_CURSOS_EVIDENCIAS
							INNER JOIN TBL_CUSTOM_CURSOS_CLASES 
								ON TBL_CUSTOM_CURSOS_EVIDENCIAS.ID_CLASE = TBL_CUSTOM_CURSOS_CLASES.ID 
							INNER JOIN TBL_CUSTOM_CURSOS_MODULOS 
								ON TBL_CUSTOM_CURSOS_CLASES.ID_MODULO = TBL_CUSTOM_CURSOS_MODULOS.ID
							WHERE TBL_CUSTOM_CURSOS_EVIDENCIAS.ID_INSTANCIA = $INSTANCIA
								AND TBL_CUSTOM_CURSOS_EVIDENCIAS.ID_USUARIO = $ID_ALUMNO
								AND TBL_CUSTOM_CURSOS_EVIDENCIAS.ARCHIVADO = 0
								AND TBL_CUSTOM_CURSOS_CLASES.ARCHIVADO = 0 
								AND TBL_CUSTOM_CURSOS_MODULOS.ARCHIVADO = 0
							GROUP BY TBL_CUSTOM_CURSOS_EVIDENCIAS.ID_CLASE, TBL_CUSTOM_CURSOS_CLASES.NOMBRE, TBL_CUSTOM_CURSOS_MODULOS.NOMBRE;		
							LIMIT $limit OFFSET $offset
	")->fetchAll();           

	foreach($evidencias as $key => $evidencia){
		
		$fechaOriginal = $evidencia["FECHA_CREACION"];		
		$fecha = new DateTime($fechaOriginal);
	
		// Definir los meses en español
		$mesesEspanol = array(
			'January' => 'Enero',
			'February' => 'Febrero',
			'March' => 'Marzo',
			'April' => 'Abril',
			'May' => 'Mayo',
			'June' => 'Junio',
			'July' => 'Julio',
			'August' => 'Agosto',
			'September' => 'Septiembre',
			'October' => 'Octubre',
			'November' => 'Noviembre',
			'December' => 'Diciembre'
		);
	
		$mesIngles = $fecha->format('F');				
		$mesEspanol = $mesesEspanol[$mesIngles];
	
		// Formatear la fecha como 'd de [mes] Y'
		$fechaFormateada = $fecha->format('d') . ' de ' . $mesEspanol . ' ' . $fecha->format('Y');			
		$evidencias[$key]["FECHA_CREACION"] =  $fechaFormateada;

		if($database->has("TBL_CUSTOM_CLASES_USUARIO",["ID_INSTANCIA" => $INSTANCIA, "VISTO" => 1, "ID_USUARIO" => $ID_ALUMNO, "ID_CLASE" => $evidencia["ID_CLASE"]])){
			$evidencias[$key]["APROBADA"] = true;
		}
		else{
			$evidencias[$key]["APROBADA"] = false;
		}
	}
	
	$total = $database->query("
		SELECT 
			TBL_CUSTOM_CURSOS_EVIDENCIAS.ID_CLASE,
			MAX(TBL_CUSTOM_CURSOS_EVIDENCIAS.FECHA_CREACION) AS FECHA_CREACION,
			TBL_CUSTOM_CURSOS_CLASES.NOMBRE AS CLASE, 
			TBL_CUSTOM_CURSOS_MODULOS.NOMBRE AS MODULO
		FROM TBL_CUSTOM_CURSOS_EVIDENCIAS
		INNER JOIN TBL_CUSTOM_CURSOS_CLASES 
			ON TBL_CUSTOM_CURSOS_EVIDENCIAS.ID_CLASE = TBL_CUSTOM_CURSOS_CLASES.ID 
		INNER JOIN TBL_CUSTOM_CURSOS_MODULOS 
			ON TBL_CUSTOM_CURSOS_CLASES.ID_MODULO = TBL_CUSTOM_CURSOS_MODULOS.ID
		WHERE TBL_CUSTOM_CURSOS_EVIDENCIAS.ID_INSTANCIA = $INSTANCIA
			AND TBL_CUSTOM_CURSOS_EVIDENCIAS.ID_USUARIO = $ID_ALUMNO
			AND TBL_CUSTOM_CURSOS_EVIDENCIAS.ARCHIVADO = 0
			AND TBL_CUSTOM_CURSOS_CLASES.ARCHIVADO = 0 
			AND TBL_CUSTOM_CURSOS_MODULOS.ARCHIVADO = 0
		GROUP BY TBL_CUSTOM_CURSOS_EVIDENCIAS.ID_CLASE, TBL_CUSTOM_CURSOS_CLASES.NOMBRE, TBL_CUSTOM_CURSOS_MODULOS.NOMBRE;				
	")->fetchAll(); 

	$total = count($total);

    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }    
    
    if (!$mensaje_error) {
        $response["response"] = "success";
        $response["data"] = $evidencias;
        $response["total"] = $total;
    } 
    else {
        $response["response"] = "error";           
        $response["title"] = "Error al obtener evidencias del alumno.";
        $response["message"] = ["No se pudo encontrar las evidencias del alumno debido a un problema interno: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
    }
    
    print_r(json_encode($response));

}, $entidad."_get_entregas_alumnos_by_curso");

// ================ GET DETALLES ENTREGA ALUMNO BY CLASE =================
$router->map( 'GET', "$entidad/detalles_entrega_alumno_by_clase/", function(){
	global $database, $INSTANCIA, $USUARIO;

	$id_quizz = $_REQUEST["ID_QUIZZ"];
	$id_alumno = $_REQUEST["ID_ALUMNO"];

	$codigo_error = "";
	$mensaje_error = "";
	$tipo_error = "";

	$detalles_entrega = [];
	$info_clase = [];
	
	$respuesta = $database->action(function($database) use (&$INSTANCIA,  &$codigo_error, &$mensaje_error, &$tipo_error, &$id_quizz, &$id_alumno, &$detalles_entrega, &$info_clase)
	{ 
		// ----- Obtenemos preguntas del quizz ---------

			$info_clase = $database->get("TBL_CUSTOM_CURSOS_CLASES",
							[
								"[><]TBL_CUSTOM_CURSOS_MODULOS" => ["ID_MODULO" => "ID"]
							],
							[
								"TBL_CUSTOM_CURSOS_CLASES.NOMBRE(CLASE)",
								"TBL_CUSTOM_CURSOS_MODULOS.NOMBRE(MODULO)"
							],
							[
								"TBL_CUSTOM_CURSOS_CLASES.ID" => $id_quizz,
								"TBL_CUSTOM_CURSOS_CLASES.ID_INSTANCIA" => $INSTANCIA,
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

		// -------------------------------------------------------

		// ----- Obtenemos preguntas del quizz ---------

			$info_clase["APROBADA"] = $database->has("TBL_CUSTOM_CLASES_USUARIO",
					[
						"TBL_CUSTOM_CLASES_USUARIO.ID_CLASE" => $id_quizz,
						"TBL_CUSTOM_CLASES_USUARIO.ID_USUARIO" => $id_alumno,
						"TBL_CUSTOM_CLASES_USUARIO.ID_INSTANCIA" => $INSTANCIA,
						"TBL_CUSTOM_CLASES_USUARIO.VISTO" => 1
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

		// ----- Obtenemos preguntas del quizz ---------

			$preguntas = $database->select("TBL_CUSTOM_CURSOS_QUIZZES_PREGUNTAS",
										"*",
										[
											"ID_QUIZZ" => $id_quizz,
											"ID_INSTANCIA" => $INSTANCIA,
											"ARCHIVADO" => 0,
											"ORDER" => ["ID" => "ASC"]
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

		// -------- Obtenemos las respuestas por parte del alumno --------------

			foreach($preguntas as $key => $pregunta){

				if($pregunta["TIPO"] == 'text' || $pregunta["TIPO"] == 'drag'){

					$preguntas[$key]["RESPUESTA"] = $database->get("TBL_CUSTOM_CURSOS_EVIDENCIAS", 
																	"*", 
																	[
																		"ID_INSTANCIA" => $INSTANCIA, 																		
																		"ID_CLASE" => $id_quizz, 
																		"ID_USUARIO" => $id_alumno,
																		"PREGUNTA" => $pregunta["ORDEN_PREGUNTA"],
																		"ARCHIVADO" => 0,
																		"ORDER" => ["ID" => "ASC"]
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

				}

				else if($pregunta["TIPO"] == 'doc'){

					$preguntas[$key]["RESPUESTA"] = $database->select("TBL_CUSTOM_CURSOS_EVIDENCIAS",
																	   "*",
																	   [
																			"ID_INSTANCIA" => $INSTANCIA, 																			
																			"ID_CLASE" => $id_quizz, 
																			"ID_USUARIO" => $id_alumno,	
																			"PREGUNTA" => null,
																			"RESPUESTA" => null,	
																			"ARCHIVADO" => 0,
																			"ORDER" => ["ID" => "ASC"]																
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

				}

				else if ($pregunta["TIPO"] == 'sortable'){

					$preguntas[$key]["RESPUESTA"] = $database->get("TBL_CUSTOM_CURSOS_EVIDENCIAS", 
																	[
																		"RESPUESTA"
																	], 
																	[
																		"ID_INSTANCIA" => $INSTANCIA, 																		
																		"ID_CLASE" => $id_quizz, 
																		"ID_USUARIO" => $id_alumno,
																		"PREGUNTA" => $pregunta["ORDEN_PREGUNTA"],
																		"ARCHIVADO" => 0,
																		"ORDER" => ["ID" => "ASC"]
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

					$orden = $preguntas[$key]["RESPUESTA"]["RESPUESTA"];
					
					$preguntas[$key]["OPCIONES"] = $database->select("TBL_CUSTOM_CURSOS_QUIZZES_SORTABLE",
																		"*",
																		[
																			"ID_PREGUNTA" => $pregunta["ID"],
																			"ID_INSTANCIA" => $INSTANCIA,
																			"ARCHIVADO" => 0,
																			"ORDER" => $database->raw("FIELD(ORDEN, $orden)")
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

				}

			}


		// -------------------------------------------------------

		// ----- Obtenemos el status de la entrega ---------

			$status = $database->get("TBL_CUSTOM_CURSOS_EVIDENCIAS",
							[
								"STATUS"
							],
							[
								"ID_CLASE" => $id_quizz,
								"ID_USUARIO" => $id_alumno,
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

		$info_clase["STATUS"] = $status["STATUS"];
		
		$detalles_entrega = $preguntas;		

		return true;
	}, true);
	
	if(!$mensaje_error)
	{
		$response = [
						"response" => "success",
						"title" => "¡Información obtenida!",
						"message" => "Se han obtenido los detalles de la entrega.",
						"data" => $detalles_entrega,
						"clase" => 	$info_clase,														
					];
	}
	else
	{
		$response = [
						"response" => "error",
						"title" => "Error al obtener la información requerida.",
						"message" => "No se pudo obtener los detalles de la entrega debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
					];
	}
	
	print_r(json_encode($response));
}, $entidad."_get_detalles_entrega_alumno_by_clase");

// ================ GET INFO GENERAL ALUMNO =================
$router->map( 'GET', "$entidad/info_general_alumno/", function(){
	global $database, $INSTANCIA, $USUARIO;
	
	$id_alumno = $_REQUEST["id_alumno"];

	$codigo_error = "";
	$mensaje_error = "";
	$tipo_error = "";

	$alumno = [];
	
	$respuesta = $database->action(function($database) use (&$INSTANCIA,  &$codigo_error, &$mensaje_error, &$tipo_error, &$id_quizz, &$id_alumno, &$alumno)
	{ 
		// ----- Obtenemos preguntas del quizz ---------

			$alumno = $database->select("TBL_WEBINARS_USUARIOS",
										"*",
										[
											"ID" => $id_alumno,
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

		// -------------------------------------------------------

		return true;
	}, true);
	
	if(!$mensaje_error)
	{
		$response = [
						"response" => "success",
						"title" => "¡Información obtenida!",
						"data" => $alumno,											
						"message" => "Se han obtenido la información general del alumno.",
					];
	}
	else
	{
		$response = [
						"response" => "error",
						"title" => "Error al obtener la información requerida.",
						"message" => "No se pudo obtener la información del alumno debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
					];
	}
	
	print_r(json_encode($response));
}, $entidad."_get_info_general_alumno");

// ================ POST ENTREGA APROBADA BY ALUMNO =================
$router->map( 'POST', "$entidad/entrega_aprobada_by_alumno/", function(){
	global $database, $INSTANCIA, $USUARIO, $mailjet, $mailjet_resources;
	
	$id_alumno = $_REQUEST["id_alumno"];
	$id_clase = $_REQUEST["id_clase"];

	$codigo_error = "";
	$mensaje_error = "";
	$tipo_error = "";

	
	$respuesta = $database->action(function($database) use (&$INSTANCIA,  &$codigo_error, &$mensaje_error, &$tipo_error, &$id_clase, &$id_alumno, $mailjet, $mailjet_resources)
	{ 

		// ----- Obtenemos información del alumno ---------

			$info_alumno = $database->get("TBL_WEBINARS_USUARIOS",	
					"*",								
					[											
						"ID" => $id_alumno,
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

		// -------------------------------------------------------

		// ----- Obtenemos información de la clase---------

			$info_clase = $database->get("TBL_CUSTOM_CURSOS_CLASES",	
					[
						"[><]TBL_CUSTOM_CURSOS_MODULOS" => ["ID_MODULO" => "ID"]
					],
					[
						"TBL_CUSTOM_CURSOS_CLASES.ID",
						"TBL_CUSTOM_CURSOS_CLASES.NOMBRE(CLASE)",
						"TBL_CUSTOM_CURSOS_CLASES.PUNTOS",
						"TBL_CUSTOM_CURSOS_CLASES.TIPO_CURSO",
						"TBL_CUSTOM_CURSOS_CLASES.ID_MODULO",
						"TBL_CUSTOM_CURSOS_MODULOS.NOMBRE(MODULO)"
					],							
					[											
						"TBL_CUSTOM_CURSOS_CLASES.ID" => $id_clase,
						"TBL_CUSTOM_CURSOS_CLASES.ID_INSTANCIA" => $INSTANCIA,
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

			if(!$info_clase)
			{
				$codigo_error = "ELN-0000052A";
				$mensaje_error = "No se encontró la información de la clase";
				$tipo_error = "VALIDACION";
				return false;
			}

		// -------------------------------------------------------

		// ----- Obtenemos ID_USUARIO_PUBLICO e ID_ELEARNING_USUARIO ---------

			$ID_USUARIO_PUBLICO = $info_alumno["ID_USUARIO_PUBLICO"];

			$ID_ELEARNING_USUARIO = $database->get("TBL_ELEARNING_USUARIOS_PUBLICOS", "ID",
											[
												"ID_USUARIO_PUBLICO" => $ID_USUARIO_PUBLICO,
												"ID_INSTANCIA" => $INSTANCIA,
												"ARCHIVADO" => 0
											]
			);

			$error_info = $database->error();
			if($error_info[2])
			{
				$codigo_error = "ELN-0000052B";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

			if(!$ID_ELEARNING_USUARIO)
			{
				$codigo_error = "ELN-0000052C";
				$mensaje_error = "No se encontró el usuario de elearning";
				$tipo_error = "VALIDACION";
				return false;
			}

		// -------------------------------------------------------

		// ----- Obtenemos fecha de envío de la evidencia ---------

			$evidencia_fecha = $database->get("TBL_CUSTOM_CURSOS_EVIDENCIAS",
					"FECHA_ACTUALIZACION",
					[
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_USUARIO" => $id_alumno,
						"ID_CLASE" => $id_clase,
						"ARCHIVADO" => 0
					],
					[
						"ORDER" => ["FECHA_ACTUALIZACION" => "DESC"],
						"LIMIT" => 1
					]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "ELN-0000052D";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

			$fecha_envio = $evidencia_fecha ? $evidencia_fecha : date('Y-m-d H:i:s');

		// -------------------------------------------------------

		// ----- Insertamos el progreso de la clase ---------

			$alumno = $database->insert("TBL_CUSTOM_CLASES_USUARIO",									
										[											
											"ID_INSTANCIA" => $INSTANCIA,
											"ID_USUARIO" => $id_alumno,
											"ID_CLASE" => $id_clase											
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

		// ----- Actualizamos el status de las entregas ---------

			$status = $database->update("TBL_CUSTOM_CURSOS_EVIDENCIAS",									
					[
						"STATUS" => "APROBADA"
					],
					[											
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_USUARIO" => $id_alumno,
						"ID_CLASE" => $id_clase											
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

		// ----- PUNTOS Y BONIFICACIONES ---------

			$PUNTOS = isset($info_clase["PUNTOS"]) ? intval($info_clase["PUNTOS"]) : 0;
			$TIPO_CURSO = isset($info_clase["TIPO_CURSO"]) && $info_clase["TIPO_CURSO"] ? $info_clase["TIPO_CURSO"] : null;
			$ID_MODULO = isset($info_clase["ID_MODULO"]) ? intval($info_clase["ID_MODULO"]) : null;

			if(!$TIPO_CURSO)
			{
				$codigo_error = "ELN-0000052E";
				$mensaje_error = "No se pudo determinar el tipo de curso de la clase";
				$tipo_error = "VALIDACION";
				return false;
			}

			$tipos_validos = ['teorico','completo'];
			if(!in_array(strtolower($TIPO_CURSO), $tipos_validos, true))
			{
				$codigo_error = "ERR-1004";
				$mensaje_error = "TIPO_CURSO inválido";
				$tipo_error = "VALIDACION";
				return false;
			}

			$PUNTOS_BONIFICACION = 0;
			$fecha_envio_datetime = $fecha_envio;
			$fecha_envio_date = date('Y-m-d', strtotime($fecha_envio));
			$fecha_envio_time = date('H:i:s', strtotime($fecha_envio));

			$bonificacion = $database->get("TBL_ELEARNING_CURSOS_BONOS",
										[
											"ID",
											"NOMBRE",
											"DESCRIPCION",
											"PUNTOS",
											"FECHA_INICIO",
											"HORA_INICIO",
											"FECHA_FIN",
											"HORA_FIN"
										],
										[
											"ID_INSTANCIA" => $INSTANCIA,
											"ID_CLASE" => $id_clase,
											"ARCHIVADO" => 0,
											"ACTIVO" => 1
										]
			);

			$error_info = $database->error();
			if($error_info[2])
			{
				$codigo_error = "ELN-0000052F";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

			if($bonificacion)
			{
				$fecha_inicio_valida = true;
				$fecha_fin_valida = true;

				if($bonificacion["FECHA_INICIO"])
				{
					$fecha_inicio_completa = $bonificacion["FECHA_INICIO"];
					if($bonificacion["HORA_INICIO"])
					{
						$fecha_inicio_completa = date('Y-m-d', strtotime($bonificacion["FECHA_INICIO"])) . ' ' . $bonificacion["HORA_INICIO"];
					}
					else
					{
						$fecha_inicio_completa = date('Y-m-d', strtotime($bonificacion["FECHA_INICIO"])) . ' 00:00:00';
					}
					$fecha_inicio_valida = (strtotime($fecha_inicio_completa) <= strtotime($fecha_envio_datetime));
				}

				if($bonificacion["FECHA_FIN"])
				{
					$fecha_fin_completa = $bonificacion["FECHA_FIN"];
					if($bonificacion["HORA_FIN"])
					{
						$fecha_fin_completa = date('Y-m-d', strtotime($bonificacion["FECHA_FIN"])) . ' ' . $bonificacion["HORA_FIN"];
					}
					else
					{
						$fecha_fin_completa = date('Y-m-d', strtotime($bonificacion["FECHA_FIN"])) . ' 23:59:59';
					}
					$fecha_fin_valida = (strtotime($fecha_fin_completa) >= strtotime($fecha_envio_datetime));
				}

				$tiene_cupon_valido = false;
				$aplicar_a_todos = false;

				if($fecha_inicio_valida && $fecha_fin_valida)
				{
					$ID_BONO = $bonificacion["ID"];

					$tiene_cupones_bonificacion = $database->has("TBL_ELEARNING_CURSOS_BONOS_CUPONES",
						[
							"ID_INSTANCIA" => $INSTANCIA,
							"ID_BONO" => $ID_BONO,
							"ARCHIVADO" => 0
						]
					);

					$error_info = $database->error();
					if($error_info[2])
					{
						$codigo_error = "ELN-0000052G";
						$mensaje_error = $error_info[2];
						$tipo_error = "CONSULTA SQL";
						return false;
					}

					if(!$tiene_cupones_bonificacion)
					{
						$aplicar_a_todos = true;
					}

					$cupones_usuario = $database->select("TBL_WEBINARS_PAGO",
						"CUPON",
						[
							"ID_USUARIO" => $id_alumno,
							"ID_INSTANCIA" => $INSTANCIA,
							"CUPON[!]" => null,
							"ARCHIVADO" => 0
						]
					);

					$error_info = $database->error();
					if($error_info[2])
					{
						$codigo_error = "ELN-0000052G";
						$mensaje_error = $error_info[2];
						$tipo_error = "CONSULTA SQL";
						return false;
					}

					if(!empty($cupones_usuario))
					{
						$ids_cupones_usuario = [];

						foreach($cupones_usuario as $cupon_raw)
						{
							if($cupon_raw !== null && $cupon_raw !== "" && trim($cupon_raw) != "")
							{
								$cupon_limpio = $cupon_raw;
								if(substr($cupon_raw, 0, 1) === '{')
								{
									$json_decoded = json_decode($cupon_raw, true);
									if(isset($json_decoded['CUPON']))
									{
										$cupon_limpio = $json_decoded['CUPON'];
									}
								}

								$cupon_info = $database->get("TBL_WEBINARS_CUPONES",
									["ID"],
									[
										"CUPON" => $cupon_limpio,
										"ID_INSTANCIA" => $INSTANCIA,
										"ACTIVO" => 1
									]
								);

								$error_info = $database->error();
								if($error_info[2])
								{
									$codigo_error = "ELN-0000052H";
									$mensaje_error = $error_info[2];
									$tipo_error = "CONSULTA SQL";
									return false;
								}

								if($cupon_info && !in_array($cupon_info['ID'], $ids_cupones_usuario))
								{
									$ids_cupones_usuario[] = $cupon_info['ID'];
								}
							}
						}

						if(!empty($ids_cupones_usuario))
						{
							$relacion_bono_cupon = $database->has("TBL_ELEARNING_CURSOS_BONOS_CUPONES",
								[
									"ID_INSTANCIA" => $INSTANCIA,
									"ID_BONO" => $ID_BONO,
									"ID_CUPON" => $ids_cupones_usuario,
									"ARCHIVADO" => 0
								]
							);

							$error_info = $database->error();
							if($error_info[2])
							{
								$codigo_error = "ELN-0000052I";
								$mensaje_error = $error_info[2];
								$tipo_error = "CONSULTA SQL";
								return false;
							}

							if($relacion_bono_cupon)
							{
								$tiene_cupon_valido = true;
							}
						}
					}

					if($aplicar_a_todos || $tiene_cupon_valido)
					{
						$PUNTOS_BONIFICACION = $bonificacion["PUNTOS"] ? intval($bonificacion["PUNTOS"]) : 0;
					}
				}
			}

			$PUNTOS_TOTALES = $PUNTOS + $PUNTOS_BONIFICACION;

			$existe_puntos = $database->has("TBL_ELEARNING_USUARIOS_PUNTOS",
							[
								"ID_ELEARNING_USUARIO" => $ID_ELEARNING_USUARIO,
								"ID_CLASE" => $id_clase,
								"ID_INSTANCIA" => $INSTANCIA,
								"ARCHIVADO" => 0
							]
			);

			$error_info = $database->error();
			if($error_info[2])
			{
				$codigo_error = "ELN-0000052J";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

			if(!$existe_puntos)
			{
				$database->insert("TBL_ELEARNING_USUARIOS_PUNTOS",
								[
									"ID_INSTANCIA" => $INSTANCIA,
									"ID_ELEARNING_USUARIO" => $ID_ELEARNING_USUARIO,
									"ID_CLASE" => $id_clase,
									"ID_MODULO" => $ID_MODULO,
									"PUNTOS" => $PUNTOS_TOTALES,
									"DESCRIPCION" => "Puntos otorgados por la clase: " . ($info_clase["CLASE"] ?? "N/A")
								]
				);

				$error_info = $database->error();
				if($error_info[2])
				{
					$codigo_error = "ELN-0000052K";
					$mensaje_error = $error_info[2];
					$tipo_error = "CONSULTA SQL";
					return false;
				}

				$database->update("TBL_ELEARNING_USUARIOS_PUBLICOS",
								[
									"PUNTOS[+]" => $PUNTOS_TOTALES
								],
								[
									"ID" => $ID_ELEARNING_USUARIO,
									"ID_INSTANCIA" => $INSTANCIA
								]
				);

				$error_info = $database->error();
				if($error_info[2])
				{
					$codigo_error = "ELN-0000052L";
					$mensaje_error = $error_info[2];
					$tipo_error = "CONSULTA SQL";
					return false;
				}

				if($PUNTOS_BONIFICACION > 0)
				{
					$database->insert("TBL_ELEARNING_USUARIOS_PUNTOS",
									[
										"ID_INSTANCIA" => $INSTANCIA,
										"ID_ELEARNING_USUARIO" => $ID_ELEARNING_USUARIO,
										"ID_CLASE" => $id_clase,
										"ID_MODULO" => $ID_MODULO,
										"PUNTOS" => $PUNTOS_BONIFICACION,
										"DESCRIPCION" => "Bono de la clase: " . ($info_clase["CLASE"] ?? "N/A")
									]
					);

					$error_info = $database->error();
					if($error_info[2])
					{
						$codigo_error = "ELN-0000052M";
						$mensaje_error = $error_info[2];
						$tipo_error = "CONSULTA SQL";
						return false;
					}

					$database->update("TBL_ELEARNING_USUARIOS_PUBLICOS",
									[
										"PUNTOS[+]" => $PUNTOS_BONIFICACION
									],
									[
										"ID" => $ID_ELEARNING_USUARIO,
										"ID_INSTANCIA" => $INSTANCIA
									]
					);

					$error_info = $database->error();
					if($error_info[2])
					{
						$codigo_error = "ELN-0000052N";
						$mensaje_error = $error_info[2];
						$tipo_error = "CONSULTA SQL";
						return false;
					}
				}
			}

		// -------------------------------------------------------

		// ----- INSIGNIAS ---------

			$INSIGNIA = $database->get("TBL_ELEARNING_INSIGNIAS", "ID",
									[
										"ID_INSTANCIA" => $INSTANCIA,
										"ARCHIVADO" => 0,
										"ID_MODULO" => $ID_MODULO,
										"TIPO_CURSO" => $TIPO_CURSO
									]
			);

			$error_info = $database->error();
			if($error_info[2])
			{
				$codigo_error = "ELN-0000052O";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

			if($INSIGNIA)
			{
				$CLASES_INSIGNIA = $database->select("TBL_CUSTOM_CURSOS_CLASES", "*",
													[
														"ID_MODULO" => $ID_MODULO,
														"TIPO_CURSO" => $TIPO_CURSO,
														"ID_INSTANCIA" => $INSTANCIA,
														"ARCHIVADO" => 0
													]
				);

				$error_info = $database->error();
				if($error_info[2])
				{
					$codigo_error = "ELN-0000052P";
					$mensaje_error = $error_info[2];
					$tipo_error = "CONSULTA SQL";
					return false;
				}

				$CLASES_USUARIO = $database->select("TBL_CUSTOM_CLASES_USUARIO",
											[
												'[><]TBL_CUSTOM_CURSOS_CLASES' => ['ID_CLASE' => 'ID'],
												'[>]TBL_CUSTOM_CURSOS_MODULOS' => ['TBL_CUSTOM_CURSOS_CLASES.ID_MODULO' => 'ID']
											],
											[
												"TBL_CUSTOM_CURSOS_CLASES.ID",
												"TBL_CUSTOM_CURSOS_CLASES.NOMBRE",
												"TBL_CUSTOM_CURSOS_CLASES.ID_MODULO",
												"TBL_CUSTOM_CURSOS_CLASES.TIPO_CURSO",
											],
											[
												"TBL_CUSTOM_CLASES_USUARIO.ID_USUARIO" => $id_alumno,
												"TBL_CUSTOM_CLASES_USUARIO.ID_INSTANCIA" => $INSTANCIA,
												"TBL_CUSTOM_CURSOS_MODULOS.ID" => $ID_MODULO,
												"TBL_CUSTOM_CURSOS_MODULOS.ARCHIVADO" => 0,
												"TBL_CUSTOM_CURSOS_CLASES.ARCHIVADO" => 0,
												"TBL_CUSTOM_CURSOS_CLASES.TIPO_CURSO" => $TIPO_CURSO,
												"TBL_CUSTOM_CLASES_USUARIO.VISTO" => 1,
											]
				);

				$error_info = $database->error();
				if($error_info[2])
				{
					$codigo_error = "ELN-0000052Q";
					$mensaje_error = $error_info[2];
					$tipo_error = "CONSULTA SQL";
					return false;
				}

				$EVIDENCIAS_APROBADAS = $database->query("
					SELECT E.ID_CLASE
					FROM TBL_CUSTOM_CURSOS_EVIDENCIAS E
					INNER JOIN TBL_CUSTOM_CURSOS_CLASES C ON E.ID_CLASE = C.ID
					WHERE E.ID_INSTANCIA = " . $INSTANCIA . "
						AND E.ID_USUARIO = " . $id_alumno . "
						AND C.ID_MODULO = " . $ID_MODULO . "
						AND C.TIPO_CURSO = '" . $TIPO_CURSO . "'
						AND E.ARCHIVADO = 0
						AND C.ARCHIVADO = 0
					GROUP BY E.ID_CLASE
					HAVING COUNT(*) = SUM(CASE WHEN E.STATUS = 'APROBADA' THEN 1 ELSE 0 END)
				")->fetchAll();

				$error_info = $database->error();
				if($error_info[2])
				{
					$codigo_error = "ELN-0000052R";
					$mensaje_error = $error_info[2];
					$tipo_error = "CONSULTA SQL";
					return false;
				}

				$ids_clases_insignia = array_column($CLASES_INSIGNIA, "ID");
				$ids_clases_usuario = array_column($CLASES_USUARIO, "ID");
				$ids_clases_evidencias = array_column($EVIDENCIAS_APROBADAS, "ID_CLASE");

				$todas_las_clases_presentes = true;
				foreach($ids_clases_insignia as $id_clase_insignia)
				{
					if(!in_array($id_clase_insignia, $ids_clases_usuario) && !in_array($id_clase_insignia, $ids_clases_evidencias))
					{
						$todas_las_clases_presentes = false;
						break;
					}
				}

				if($todas_las_clases_presentes)
				{
					$INSIGNIA_EXISTE = $database->has("TBL_ELEARNING_USUARIOS_INSIGNIAS",
									[
										"ID_INSTANCIA" => $INSTANCIA,
										"ID_ELEARNING_USUARIO" => $ID_ELEARNING_USUARIO,
										"ID_INSIGNIA" => $INSIGNIA,
										"ARCHIVADO" => 0
									]
					);

					$error_info = $database->error();
					if($error_info[2])
					{
						$codigo_error = "ELN-0000052S";
						$mensaje_error = $error_info[2];
						$tipo_error = "CONSULTA SQL";
						return false;
					}

					if(!$INSIGNIA_EXISTE)
					{
						$database->insert("TBL_ELEARNING_USUARIOS_INSIGNIAS",
										[
											"ID_INSTANCIA" => $INSTANCIA,
											"ID_ELEARNING_USUARIO" => $ID_ELEARNING_USUARIO,
											"ID_INSIGNIA" => $INSIGNIA,
											"ARCHIVADO" => 0
										]
						);

						$error_info = $database->error();
						if($error_info[2])
						{
							$codigo_error = "ELN-0000052T";
							$mensaje_error = $error_info[2];
							$tipo_error = "CONSULTA SQL";
							return false;
						}
					}
				}
			}

		// -------------------------------------------------------

		// ----- POTENCIADORES ---------

			$activar_potenciadores = $database->get(
				"TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA",
				[
					"[>]TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
				],
				"TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA.VALOR",
				[
					"TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
					"TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "ACTIVAR_POTENCIADORES",
					"TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => 0
				]
			);

			$error_info = $database->error();
			if($error_info[2])
			{
				$codigo_error = "ELN-0000052U";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

			$potenciadores_activos_global = ($activar_potenciadores === '1' || $activar_potenciadores === 1);

			if($potenciadores_activos_global)
			{
				$configuracion_potenciadores = $database->get(
					"TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA",
					[
						"[>]TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
					],
					"TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA.VALOR",
					[
						"TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
						"TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "POTENCIADORES_CLASES",
						"TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => 0
					]
				);

				$error_info = $database->error();
				if($error_info[2])
				{
					$codigo_error = "ELN-0000052V";
					$mensaje_error = $error_info[2];
					$tipo_error = "CONSULTA SQL";
					return false;
				}

				if($configuracion_potenciadores !== null)
				{
					$potenciadores_data = json_decode($configuracion_potenciadores, true);
					if(json_last_error() === JSON_ERROR_NONE && isset($potenciadores_data["clases"]) && is_array($potenciadores_data["clases"]))
					{
						$nombre_clase = $info_clase["CLASE"];

						foreach($potenciadores_data["clases"] as $potenciador)
						{
							if(isset($potenciador["clase"]) && $potenciador["clase"] === $nombre_clase && isset($potenciador["activo"]) && $potenciador["activo"] === true)
							{
								$puntos_potenciador = isset($potenciador["puntos"]) ? intval($potenciador["puntos"]) : 0;
								$evidencias_requeridas = isset($potenciador["evidencias_requeridas"]) ? intval($potenciador["evidencias_requeridas"]) : 0;
								$descripcion_potenciador = isset($potenciador["descripcion"]) ? $potenciador["descripcion"] : "";

								if($puntos_potenciador > 0 && $evidencias_requeridas > 0)
								{
									$nombre_clase_escaped = addslashes($nombre_clase);
									$clases_cumplen = $database->query("
										SELECT 
											E.ID_CLASE,
											COUNT(*) AS TOTAL_EVIDENCIAS,
											SUM(CASE WHEN E.STATUS = 'APROBADA' THEN 1 ELSE 0 END) AS EVIDENCIAS_APROBADAS,
											COUNT(DISTINCT DATE(E.FECHA_ACTUALIZACION)) AS DIAS_DIFERENTES
										FROM TBL_CUSTOM_CURSOS_EVIDENCIAS E
										INNER JOIN TBL_CUSTOM_CURSOS_CLASES C ON E.ID_CLASE = C.ID
										WHERE E.ID_INSTANCIA = " . $INSTANCIA . "
											AND E.ID_USUARIO = " . $id_alumno . "
											AND C.NOMBRE = '" . $nombre_clase_escaped . "'
											AND E.ARCHIVADO = 0
											AND C.ARCHIVADO = 0
										GROUP BY E.ID_CLASE
										HAVING TOTAL_EVIDENCIAS = EVIDENCIAS_APROBADAS
											AND DIAS_DIFERENTES = 1
									")->fetchAll();

									$error_info = $database->error();
									if($error_info[2])
									{
										$codigo_error = "ELN-0000052W";
										$mensaje_error = $error_info[2];
										$tipo_error = "CONSULTA SQL";
										return false;
									}

									$total_clases_cumplen = count($clases_cumplen);

									if($total_clases_cumplen >= $evidencias_requeridas)
									{
										$existe_potenciador = $database->has("TBL_ELEARNING_USUARIOS_PUNTOS",
														[
															"ID_ELEARNING_USUARIO" => $ID_ELEARNING_USUARIO,
															"ID_INSTANCIA" => $INSTANCIA,
															"DESCRIPCION[~]" => "Potenciador de " . $nombre_clase,
															"ARCHIVADO" => 0
														]
										);

										$error_info = $database->error();
										if($error_info[2])
										{
											$codigo_error = "ELN-0000052X";
											$mensaje_error = $error_info[2];
											$tipo_error = "CONSULTA SQL";
											return false;
										}

										if(!$existe_potenciador)
										{
											$descripcion_potenciador_final = "Potenciador de " . $nombre_clase;
											if($descripcion_potenciador)
											{
												$descripcion_potenciador_final .= ": " . $descripcion_potenciador;
											}

											$database->insert("TBL_ELEARNING_USUARIOS_PUNTOS",
															[
																"ID_INSTANCIA" => $INSTANCIA,
																"ID_ELEARNING_USUARIO" => $ID_ELEARNING_USUARIO,
																"ID_CLASE" => null,
																"ID_MODULO" => null,
																"PUNTOS" => $puntos_potenciador,
																"DESCRIPCION" => $descripcion_potenciador_final
															]
											);

											$error_info = $database->error();
											if($error_info[2])
											{
												$codigo_error = "ELN-0000052Y";
												$mensaje_error = $error_info[2];
												$tipo_error = "CONSULTA SQL";
												return false;
											}

											$database->update("TBL_ELEARNING_USUARIOS_PUBLICOS",
															[
																"PUNTOS[+]" => $puntos_potenciador
															],
															[
																"ID" => $ID_ELEARNING_USUARIO,
																"ID_INSTANCIA" => $INSTANCIA
															]
											);

											$error_info = $database->error();
											if($error_info[2])
											{
												$codigo_error = "ELN-0000052Z";
												$mensaje_error = $error_info[2];
												$tipo_error = "CONSULTA SQL";
												return false;
											}
										}
									}
								}
								break;
							}
						}
					}
				}
			}

		// -------------------------------------------------------

		// --------------- Correo de aviso a alumno------------------

			$body = [
				'Messages' => [
					[
						'From' => [
							'Email' => 'noreplay@clevertechnology.com.mx',
							'Name' => 'Fundación en Cuentos te Encuentro'
						],
						'To' => [
							[
								'Email' => $info_alumno["EMAIL"],
							]
						],
						'TemplateID' => 6405535,
						'TemplateLanguage' => true,
						'Subject' =>  'Evidencia Aprobada',
						'Variables' => [
							"usuario" => $info_alumno["NOMBRE"],
							"clase" => $info_clase["CLASE"],
							"modulo" => $info_clase["MODULO"]
						]
					]
				]
			];
		
			$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);

			$envio_response = $email_result->getData()['Messages'][0];
			if($envio_response['Status'] !== 'success') {
				$codigo_error = "SOP-000007";
				$mensaje_error = "No se logró enviar un correo a " . $info_alumno["EMAIL"];
				$tipo_error = "VALIDACION DATA OBTENIDA	";
				return false;
			} 

		// -------------------------------------------------------

		return true;
	}, true);
	
	if(!$mensaje_error)
	{
		$response = [
						"response" => "success",
						"title" => "¡Evidencia aprobada!",														
						"message" => "Se ha marcado como aprobada la evidencia del alumno.",
					];
	}
	else
	{
		$response = [
						"response" => "error",
						"title" => "Error al aprobar la evidencia.",
						"message" => "No se pudo aprobar la evidencia debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
					];
	}
	
	print_r(json_encode($response));
}, $entidad."_post_entrega_probada_by_alumno");

// ================ POST ENTREGA APROBADA BY ALUMNO =================
$router->map( 'POST', "$entidad/entrega_rechazada_by_alumno/", function(){
	global $database, $INSTANCIA, $USUARIO, $mailjet, $mailjet_resources;
	
	$id_alumno = $_REQUEST["id_alumno"];
	$id_clase = $_REQUEST["id_clase"];

	$codigo_error = "";
	$mensaje_error = "";
	$tipo_error = "";

	
	$respuesta = $database->action(function($database) use (&$INSTANCIA,  &$codigo_error, &$mensaje_error, &$tipo_error, &$id_clase, &$id_alumno, $mailjet, $mailjet_resources)
	{ 

		// ----- Obtenemos información del alumno ---------

			$info_alumno = $database->get("TBL_WEBINARS_USUARIOS",	
					"*",								
					[											
						"ID" => $id_alumno,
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

		// -------------------------------------------------------

		// ----- Obtenemos información de la clase---------

			$info_clase = $database->get("TBL_CUSTOM_CURSOS_CLASES",	
					[
						"[><]TBL_CUSTOM_CURSOS_MODULOS" => ["ID_MODULO" => "ID"]
					],
					[
						"TBL_CUSTOM_CURSOS_CLASES.NOMBRE(CLASE)",
						"TBL_CUSTOM_CURSOS_MODULOS.NOMBRE(MODULO)"
					],							
					[											
						"TBL_CUSTOM_CURSOS_CLASES.ID" => $id_clase,
						"TBL_CUSTOM_CURSOS_CLASES.ID_INSTANCIA" => $INSTANCIA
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

		// ----- Actualizamos el status de las entregas ---------

				$status = $database->update("TBL_CUSTOM_CURSOS_EVIDENCIAS",									
						[
							"STATUS" => "RECHAZADA"
						],
						[											
							"ID_INSTANCIA" => $INSTANCIA,
							"ID_USUARIO" => $id_alumno,
							"ID_CLASE" => $id_clase											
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


		// --------------- Correo de aviso a alumno------------------

			$body = [
				'Messages' => [
					[
						'From' => [
							'Email' => 'noreplay@clevertechnology.com.mx',
							'Name' => 'Fundación en Cuentos te Encuentro'
						],
						'To' => [
							[
								'Email' => $info_alumno["EMAIL"],
							]
						],
						'TemplateID' => 6616702,
						'TemplateLanguage' => true,
						'Subject' =>  'Evidencia Rechazada',
						'Variables' => [
							"usuario" => $info_alumno["NOMBRE"],
							"clase" => $info_clase["CLASE"],
							"modulo" => $info_clase["MODULO"]
						]
					]
				]
			];
		
			$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);

			$envio_response = $email_result->getData()['Messages'][0];
			if($envio_response['Status'] !== 'success') {
				$codigo_error = "SOP-000007";
				$mensaje_error = "No se logró enviar un correo a " . $info_alumno["EMAIL"];
				$tipo_error = "VALIDACION DATA OBTENIDA	";
				return false;
			} 

		// -------------------------------------------------------

		return true;
	}, true);
	
	if(!$mensaje_error)
	{
		$response = [
						"response" => "success",
						"title" => "¡Evidencia rechazada!",														
						"message" => "Se ha marcado como rechazada la evidencia del alumno.",
					];
	}
	else
	{
		$response = [
						"response" => "error",
						"title" => "Error al rechazar la evidencia.",
						"message" => "No se pudo rechazar la evidencia debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
					];
	}
	
	print_r(json_encode($response));
}, $entidad."_post_entrega_rechazada_by_alumno");

// ================ GET COMENTARIOS PREVIOS EVIDENCIA =================
$router->map( 'GET', "$entidad/comentarios_previos_evidencia/", function(){
	global $database, $INSTANCIA, $USUARIO;
	
	$id_alumno = $_REQUEST["id_alumno"];
	$id_clase = $_REQUEST["id_clase"];

	$codigo_error = "";
	$mensaje_error = "";
	$tipo_error = "";

	$comentarios = [];
	
	$respuesta = $database->action(function($database) use (&$INSTANCIA,  &$codigo_error, &$mensaje_error, &$tipo_error, &$id_clase, &$id_alumno, &$comentarios)
	{ 
		// ----- Obtenemos preguntas del quizz ---------

			$comentarios = $database->select("TBL_CUSTOM_CURSOS_EVIDENCIAS_COMENTARIOS",
										"*",
										[											
											"ID_INSTANCIA" => $INSTANCIA,
											"ID_CLASE" => $id_clase,
											"ID_USUARIO" => $id_alumno,
											"ARCHIVADO" => 0,
											"ORDER" => ["ID" => "DESC"]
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

		return true;
	}, true);
	
	if(!$mensaje_error)
	{
		$response = [
						"response" => "success",
						"title" => "¡Información obtenida!",
						"data" => $comentarios,											
						"message" => "Se han obtenido los comentarios previos de la evidencia.",
					];
	}
	else
	{
		$response = [
						"response" => "error",
						"title" => "Error al obtener la información requerida.",
						"message" => "No se pudo obtener los comentarios previos a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
					];
	}
	
	print_r(json_encode($response));
}, $entidad."_get_comentarios_previos_evidencia");

// ================ POST COMENTARIO SOBRE ENTREGA =================
$router->map( 'POST', "$entidad/comentario_entrega/", function(){
	global $database, $INSTANCIA, $USUARIO, $mailjet, $mailjet_resources;

	$json =	file_get_contents("php://input"); 
	$entrega =	json_decode($json); 

	$codigo_error = "";
	$mensaje_error = "";
	$tipo_error = "";
	
	$respuesta = $database->action(function($database) use (&$INSTANCIA,  &$codigo_error, &$mensaje_error, &$tipo_error, &$entrega, $mailjet, $mailjet_resources)
	{ 
		// ----- Obtenemos información del alumno ---------

			$info_alumno = $database->get("TBL_WEBINARS_USUARIOS",	
					"*",								
					[											
						"ID" => $entrega->ID_USUARIO,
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

		// -------------------------------------------------------

		// ----- Obtenemos información de la clase---------

			$info_clase = $database->get("TBL_CUSTOM_CURSOS_CLASES",	
					[
						"[><]TBL_CUSTOM_CURSOS_MODULOS" => ["ID_MODULO" => "ID"]
					],
					[
						"TBL_CUSTOM_CURSOS_CLASES.NOMBRE(CLASE)",
						"TBL_CUSTOM_CURSOS_MODULOS.NOMBRE(MODULO)"
					],							
					[											
						"TBL_CUSTOM_CURSOS_CLASES.ID" => $entrega->ID_CLASE,
						"TBL_CUSTOM_CURSOS_CLASES.ID_INSTANCIA" => $INSTANCIA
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

		// ----- Agregamos el comentario sobre la evidencia ---------

			$alumno = $database->insert("TBL_CUSTOM_CURSOS_EVIDENCIAS_COMENTARIOS",									
										[											
											"ID_INSTANCIA" => $INSTANCIA,
											"ID_USUARIO" => $entrega->ID_USUARIO,
											"ID_CLASE" => $entrega->ID_CLASE,
											"COMENTARIO" => $entrega->COMENTARIOS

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

		// --------------- Correo de aviso a alumno------------------

			$body = [
				'Messages' => [
					[
						'From' => [
							'Email' => 'noreplay@clevertechnology.com.mx',
							'Name' => 'Fundación en Cuentos te Encuentro'
						],
						'To' => [
							[
								'Email' => $info_alumno["EMAIL"],
							]
						],
						'TemplateID' => 6405545,
						'TemplateLanguage' => true,
						'Subject' =>  'Comentarios Sobre Evidencia',
						'Variables' => [
							"usuario" => $info_alumno["NOMBRE"],
							"clase" => $info_clase["CLASE"],
							"modulo" => $info_clase["MODULO"],
							"comentario" => $entrega->COMENTARIOS
						]
					]
				]
			];
		
			$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);

			$envio_response = $email_result->getData()['Messages'][0];
			if($envio_response['Status'] !== 'success') {
				$codigo_error = "SOP-000007";
				$mensaje_error = "No se logró enviar un correo a " . $info_alumno["EMAIL"];
				$tipo_error = "VALIDACION DATA OBTENIDA	";
				return false;
			} 

		// -------------------------------------------------------

		return true;
	}, true);
	
	if(!$mensaje_error)
	{
		$response = [
						"response" => "success",
						"title" => "¡Comentario agregado!",														
						"message" => "Se ha agregado el comentario sobre la entrega.",
					];
	}
	else
	{
		$response = [
						"response" => "error",
						"title" => "Error al agregar comentario.",
						"message" => "No se pudo agregar el comentario debido a un error interno. <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
					];
	}
	
	print_r(json_encode($response));
}, $entidad."_post_comentario_entrega");

// ================ GET ARCHIVOS POR USUARIO/ALUMNO =================
$get_evidencias_usuario = new GetDBOperation("TBL_CUSTOM_CURSOS_EVIDENCIAS");
$get_evidencias_usuario->columns = ["ID", "ID_CLASE", "ARCHIVO", "PREGUNTA", "RESPUESTA", "STATUS", "FECHA_CREACION"];
$get_evidencias_usuario->where = ["ID_USUARIO" => $_REQUEST["id_usuario"], "ARCHIVADO" => 0];
$router->map('GET', "$entidad/evidencias-alumno/", function(){
    global $get_evidencias_usuario, $database;
    $response = $get_evidencias_usuario->execute();
    print_r(json_encode($response));
}, $entidad."get_evidencias_usuario");

// ================ GET PREGUNTAS Y RESPUESTAS POR USUARIO =================
$router->map('GET', "$entidad/preguntas_respuestas_usuario/", function () { 
    global $database, $INSTANCIA, $USUARIO;
    $id_alumno = $_REQUEST["ID_ALUMNO"];
    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    $preguntas_respuestas = [];
    $respuesta = $database->action(function ($database) use (&$INSTANCIA, &$id_alumno, &$preguntas_respuestas, &$codigo_error, &$mensaje_error, &$tipo_error) {
        //Obtener preguntas 
        $preguntas = $database->select("TBL_CUSTOM_CURSOS_QUIZZES_PREGUNTAS", "*", [
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0,
            "ORDER" => ["ID_QUIZZ" => "ASC", "ORDEN_PREGUNTA" => "ASC"]
        ]);
        if ($database->error()[2]) {
            $codigo_error = "ELN-0000052";
            $mensaje_error = $database->error()[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        $quizz_info = [];
        foreach ($preguntas as $pregunta) {
            $id_quizz = $pregunta["ID_QUIZZ"];
            if (!isset($quizz_info[$id_quizz])) {
                $quizz_info[$id_quizz] = $database->get("TBL_CUSTOM_CURSOS_CLASES", [
                    "[><]TBL_CUSTOM_CURSOS_MODULOS" => ["ID_MODULO" => "ID"]
                ], [
                    "TBL_CUSTOM_CURSOS_CLASES.NOMBRE(CLASE)",
                    "TBL_CUSTOM_CURSOS_MODULOS.NOMBRE(MODULO)"
                ], [
                    "TBL_CUSTOM_CURSOS_CLASES.ID" => $id_quizz,
                    "TBL_CUSTOM_CURSOS_CLASES.ID_INSTANCIA" => $INSTANCIA,
                    "TBL_CUSTOM_CURSOS_CLASES.ARCHIVADO" => 0
                ]);
                if ($database->error()[2]) {
                    $codigo_error = "ELN-0000053";
                    $mensaje_error = "Error al obtener módulo y clase: " . $database->error()[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
            }
        }
        //Buscar respuesta del usuario por cada pregunta
        foreach ($preguntas as $key => $pregunta) {
            $tipo_pregunta = $pregunta["TIPO"];
            $id_pregunta = $pregunta["ID"];
            $id_quizz = $pregunta["ID_QUIZZ"];
            $orden_pregunta = $pregunta["ORDEN_PREGUNTA"];
            $imagen = $pregunta["IMAGEN"] ?? null; 
            $preguntas_respuestas[$key] = [
                "MODULO" => $quizz_info[$id_quizz]["MODULO"] ?? "Desconocido",
                "CLASE" => $quizz_info[$id_quizz]["CLASE"] ?? "Desconocida",
                "ID_QUIZZ" => $id_quizz,
                "ID_PREGUNTA" => $id_pregunta,
                "PREGUNTA" => $pregunta["PREGUNTA"],
                "TIPO" => $tipo_pregunta,
                "IMAGEN" => $imagen,  
                "RESPUESTA" => null,
                "STATUS" => "SIN RESPUESTA"
            ];
            // Si es sortable
            if ($tipo_pregunta == 'sortable') {
                $respuesta_usuario = $database->get("TBL_CUSTOM_CURSOS_EVIDENCIAS", ["RESPUESTA", "STATUS"], [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_CLASE" => $id_quizz,
                    "ID_USUARIO" => $id_alumno,
                    "PREGUNTA" => $orden_pregunta,
					"STATUS" => "APROBADA",
                    "ARCHIVADO" => 0
                ]);
                if ($respuesta_usuario && !empty($respuesta_usuario["RESPUESTA"])) {
                    $orden = $respuesta_usuario["RESPUESTA"];
                    $opciones_ordenadas = $database->select("TBL_CUSTOM_CURSOS_QUIZZES_SORTABLE", ["OPCION"], [
                        "ID_PREGUNTA" => $id_pregunta,
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ARCHIVADO" => 0,
                        "ORDER" => $database->raw("FIELD(ORDEN, $orden)")
                    ]);
                    if ($opciones_ordenadas) {
                        $preguntas_respuestas[$key]["RESPUESTA"] = implode("\n", array_column($opciones_ordenadas, "OPCION"));
                    }
                }
                if ($respuesta_usuario) {
                    $preguntas_respuestas[$key]["STATUS"] = $respuesta_usuario["STATUS"];
                }
            } else {
                $respuesta_usuario = $database->get("TBL_CUSTOM_CURSOS_EVIDENCIAS", ["RESPUESTA", "STATUS"], [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_CLASE" => $id_quizz,
                    "ID_USUARIO" => $id_alumno,
                    "PREGUNTA" => $orden_pregunta,
					"STATUS" => "APROBADA",
                    "ARCHIVADO" => 0
                ]);
                if ($respuesta_usuario) {
                    $preguntas_respuestas[$key]["RESPUESTA"] = $respuesta_usuario["RESPUESTA"];
                    $preguntas_respuestas[$key]["STATUS"] = $respuesta_usuario["STATUS"];
                }
            }
            if ($database->error()[2]) {
                $codigo_error = "ELN-0000053";
                $mensaje_error = "Error al obtener respuestas: " . $database->error()[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
        }
        return true;
    });
    if (!$respuesta) {
        echo json_encode([
            "success" => false,
            "codigo_error" => $codigo_error,
            "mensaje_error" => $mensaje_error,
            "tipo_error" => $tipo_error
        ]);
    } else {
        echo json_encode(["success" => true, "data" => $preguntas_respuestas]);
    }
});

// ================ ENDPOINT PARA SUBIR PDF TEMPORAL DE ALUMNO =================
$router->map('POST', "$entidad/upload_temp_pdf_alumno/", function() {
    global $database, $INSTANCIA, $USUARIO, $global_repopath;

    try {
        // Verificar que se subió un archivo
        if (!isset($_FILES['pdf']) || $_FILES['pdf']['error'] !== UPLOAD_ERR_OK) {
            $response = [
                "response" => "error",
                "title" => "Error de subida",
                "message" => "No se pudo subir el archivo PDF."
            ];
            print_r(json_encode($response));
            return;
        }

        $user_folder = $_POST['user_folder'] ?? '';
        $id_usuario = $_POST['id_usuario'] ?? '';

        if (empty($user_folder) || empty($id_usuario)) {
            $response = [
                "response" => "error",
                "title" => "Datos faltantes",
                "message" => "Faltan datos requeridos (user_folder, id_usuario)."
            ];
            print_r(json_encode($response));
            return;
        }

        // Crear directorio temporal si no existe
        $temp_dir = $global_repopath . "/temp/zip_alumno_" . preg_replace('/[^a-zA-Z0-9_\-]/', '', $id_usuario) . "/";
        if (!file_exists($temp_dir)) {
            if (!mkdir($temp_dir, 0755, true)) {
                $response = [
                    "response" => "error",
                    "title" => "Error de directorio",
                    "message" => "No se pudo crear el directorio temporal."
                ];
                print_r(json_encode($response));
                return;
            }
        }

        // Generar nombre único para el archivo
        $extension = pathinfo($_FILES['pdf']['name'], PATHINFO_EXTENSION);
        $filename = $user_folder . '_' . uniqid() . '.' . $extension;
        $filepath = $temp_dir . $filename;

        // Mover archivo subido
        if (move_uploaded_file($_FILES['pdf']['tmp_name'], $filepath)) {
            $response = [
                "response" => "success",
                "title" => "Éxito",
                "message" => "PDF subido correctamente.",
                "filename" => $filename,
                "path" => $filepath
            ];
        } else {
            $response = [
                "response" => "error",
                "title" => "Error de movimiento",
                "message" => "No se pudo guardar el archivo en el servidor."
            ];
        }

    } catch (Exception $e) {
        $response = [
            "response" => "error",
            "title" => "Error del servidor",
            "message" => "Error interno: " . $e->getMessage()
        ];
    }

    print_r(json_encode($response));
    
}, $entidad . "_upload_temp_pdf_alumno");

// ================ ENDPOINT PARA GENERAR ZIP DE ALUMNO =================
$router->map('POST', "$entidad/generar_zip_alumno/", function() {
    global $database, $INSTANCIA, $USUARIO, $global_repopath;

    $data = json_decode(file_get_contents("php://input"), true);
    
    $id_usuario = $data["id_usuario"] ?? null;
    $nombre_usuario = $data["nombre_usuario"] ?? null;
    $archivo_pdf = $data["archivo_pdf"] ?? null;
    $incluir_evidencias = $data["incluir_evidencias"] ?? false;
    
    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    // Validaciones iniciales
    if (!$id_usuario || !$nombre_usuario) {
        $response = [
            "response" => "error",
            "title" => "Datos faltantes",
            "message" => "El ID de usuario y nombre son obligatorios."
        ];
        print_r(json_encode($response));
        return;
    }

    // Configuración de entorno
    ini_set('memory_limit', '2G');
    ini_set('max_execution_time', 600); // 10 minutos
    set_time_limit(600);

    $respuesta = $database->action(function($database) use (&$id_usuario, &$nombre_usuario, &$archivo_pdf, &$incluir_evidencias, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $global_repopath) {
        
        // ========== OBTENER ARCHIVOS DE EVIDENCIAS SI SE REQUIEREN ==========
        $archivos_evidencias = [];
        if ($incluir_evidencias) {
            $archivos_evidencias = $database->select("TBL_CUSTOM_CURSOS_EVIDENCIAS", [
                "[><]TBL_CUSTOM_CURSOS_CLASES" => ["ID_CLASE" => "ID"],
                "[><]TBL_CUSTOM_CURSOS_MODULOS" => ["TBL_CUSTOM_CURSOS_CLASES.ID_MODULO" => "ID"]
            ], [
                "TBL_CUSTOM_CURSOS_EVIDENCIAS.ARCHIVO",
                "TBL_CUSTOM_CURSOS_EVIDENCIAS.STATUS",
                "TBL_CUSTOM_CURSOS_CLASES.NOMBRE(CLASE)",
                "TBL_CUSTOM_CURSOS_MODULOS.NOMBRE(MODULO)"
            ], [
                "TBL_CUSTOM_CURSOS_EVIDENCIAS.ID_USUARIO" => $id_usuario,
                "TBL_CUSTOM_CURSOS_EVIDENCIAS.ID_INSTANCIA" => $INSTANCIA,
                "TBL_CUSTOM_CURSOS_EVIDENCIAS.ARCHIVADO" => 0,
                "TBL_CUSTOM_CURSOS_EVIDENCIAS.STATUS" => "APROBADA",
                "TBL_CUSTOM_CURSOS_EVIDENCIAS.ARCHIVO[!]" => null
            ]);

            // Filtrar archivos válidos
            $archivos_evidencias = array_filter($archivos_evidencias, function($archivo) {
                return !empty(trim($archivo["ARCHIVO"]));
            });
        }

        // ========== GENERAR ZIP ==========
        
        // Verificar que ZipArchive esté disponible
        if (!class_exists('ZipArchive')) {
            $codigo_error = "ZIP-ALUMNO-001";
            $mensaje_error = "La extensión ZipArchive no está disponible en el servidor.";
            $tipo_error = "EXTENSION FALTANTE";
            return false;
        }

        $zip = new ZipArchive();
        $zip_filename = preg_replace('/[^a-zA-Z0-9_\-\s]/', '', $nombre_usuario);
        $zip_filename = preg_replace('/\s+/', '_', $zip_filename) . "_evidencias_" . date('Y-m-d_H-i-s') . ".zip";
        
        // Crear directorio temp si no existe
        $temp_dir = $global_repopath . "/temp/";
        if (!file_exists($temp_dir)) {
            if (!mkdir($temp_dir, 0755, true)) {
                $codigo_error = "ZIP-ALUMNO-002";
                $mensaje_error = "No se pudo crear el directorio temporal.";
                $tipo_error = "CREACION DIRECTORIO";
                return false;
            }
        }
        
        $zip_path = $temp_dir . $zip_filename;
        
        $result = $zip->open($zip_path, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        if ($result !== TRUE) {
            $codigo_error = "ZIP-ALUMNO-003";
            $mensaje_error = "No se pudo crear el archivo ZIP. Código de error ZipArchive: " . $result;
            $tipo_error = "CREACION DE ARCHIVO";
            return false;
        }

        $hay_contenido = false;
        $errores_descarga = [];
        $archivos_incluidos = 0;

        // ========== AGREGAR PDF SI EXISTE ==========
        if ($archivo_pdf) {
            $temp_pdf_dir = $global_repopath . "/temp/zip_alumno_" . preg_replace('/[^a-zA-Z0-9_\-]/', '', $id_usuario) . "/";
            $pdf_path = $temp_pdf_dir . $archivo_pdf['filename'];
            
            if (file_exists($pdf_path) && is_readable($pdf_path)) {
                $pdf_name = $archivo_pdf['original_name'];
                
                $success = $zip->addFile($pdf_path, $pdf_name);
                if ($success) {
                    $hay_contenido = true;
                    $archivos_incluidos++;
                } else {
                    $errores_descarga[] = "PDF de respuestas";
                }
            } else {
                $errores_descarga[] = "PDF de respuestas (archivo no encontrado)";
            }
        }

        // ========== AGREGAR ARCHIVOS DE EVIDENCIAS ==========
        foreach ($archivos_evidencias as $evidencia) {
            if (!$evidencia["ARCHIVO"]) continue;

            try {
                $modulo_folder = preg_replace('/[^a-zA-Z0-9ñÑáéíóúÁÉÍÓÚüÜ\s]/u', '', $evidencia["MODULO"]);
                $modulo_folder = preg_replace('/\s+/', '_', trim($modulo_folder));

                $clase_folder = preg_replace('/[^a-zA-Z0-9ñÑáéíóúÁÉÍÓÚüÜ\s]/u', '', $evidencia["CLASE"]);
                $clase_folder = preg_replace('/\s+/', '_', trim($clase_folder));

                $file_path = $global_repopath . "/public/" . $evidencia["ARCHIVO"];
                
                if (file_exists($file_path) && is_readable($file_path)) {
                    $filename = basename($evidencia["ARCHIVO"]);
                    $filename = preg_replace('/[^a-zA-Z0-9._\-]/', '', $filename);
                    
                    // Estructura: Modulo/Clase/archivo.ext
                    $zip_internal_path = $modulo_folder . "/" . $clase_folder . "/" . $filename;
                    
                    $success = $zip->addFile($file_path, $zip_internal_path);
                    if ($success) {
                        $hay_contenido = true;
                        $archivos_incluidos++;
                    } else {
                        $errores_descarga[] = $filename;
                    }
                } else {
                    $errores_descarga[] = basename($evidencia["ARCHIVO"]) . " (no encontrado)";
                }
            } catch (Exception $e) {
                $errores_descarga[] = basename($evidencia["ARCHIVO"]) . " (error: " . $e->getMessage() . ")";
            }
        }

        if (!$hay_contenido) {
            $zip->close();
            if (file_exists($zip_path)) {
                unlink($zip_path);
            }
            $codigo_error = "ZIP-ALUMNO-004";
            $mensaje_error = "No se encontraron archivos para generar el ZIP.";
            $tipo_error = "VALIDACION DE CONTENIDO";
            return false;
        }

        // CERRAR EL ZIP
        $close_result = $zip->close();
        if (!$close_result) {
            $codigo_error = "ZIP-ALUMNO-005";
            $mensaje_error = "Error al cerrar/finalizar el archivo ZIP.";
            $tipo_error = "FINALIZACION ZIP";
            return false;
        }
        
        // Verificar que el archivo se creó correctamente
        if (!file_exists($zip_path) || filesize($zip_path) == 0) {
            $codigo_error = "ZIP-ALUMNO-006";
            $mensaje_error = "El archivo ZIP no se generó correctamente o está vacío.";
            $tipo_error = "VERIFICACION ARCHIVO";
            return false;
        }

        // ========== LIMPIAR ARCHIVO PDF TEMPORAL ==========
        if ($archivo_pdf) {
            $temp_pdf_dir = $global_repopath . "/temp/zip_alumno_" . preg_replace('/[^a-zA-Z0-9_\-]/', '', $id_usuario) . "/";
            $pdf_path = $temp_pdf_dir . $archivo_pdf['filename'];
            if (file_exists($pdf_path)) {
                unlink($pdf_path);
            }
            
            // Eliminar directorio temporal si está vacío
            if (is_dir($temp_pdf_dir) && count(scandir($temp_pdf_dir)) == 2) {
                rmdir($temp_pdf_dir);
            }
        }

        // Retornar información del archivo generado
        return [
            "zip_path" => $zip_path,
            "zip_filename" => $zip_filename,
            "archivos_incluidos" => $archivos_incluidos,
            "errores_descarga" => $errores_descarga
        ];
         
    }, true);

    if ($respuesta) {
        // Preparar descarga del archivo
        $zip_path = $respuesta["zip_path"];
        $zip_filename = $respuesta["zip_filename"];
        
        if (file_exists($zip_path) && filesize($zip_path) > 0) {
            // Limpiar cualquier output previo
            if (ob_get_level()) {
                ob_end_clean();
            }
            
            // Headers para descarga
            header('Content-Type: application/zip');
            header('Content-Disposition: attachment; filename="' . $zip_filename . '"');
            header('Content-Length: ' . filesize($zip_path));
            header('Cache-Control: no-cache, must-revalidate');
            header('Expires: 0');
            header('Pragma: public');
            
            // Leer y enviar archivo
            readfile($zip_path);
            
            // Limpiar archivo temporal después de la descarga
            register_shutdown_function(function() use ($zip_path) {
                if (file_exists($zip_path)) {
                    unlink($zip_path);
                }
            });
            
            exit;
        } else {
            $response = [
                "response" => "error",
                "title" => "Archivo no encontrado",
                "message" => "El archivo ZIP generado no se encontró o está vacío."
            ];
        }
    } else {
        $response = [
            "response" => "error", 
            "title" => "Error al generar ZIP",
            "message" => "No se pudo generar el archivo ZIP. <br><b>CODIGO: $codigo_error</b><br><b>MENSAJE: $mensaje_error</b><br><b>TIPO: $tipo_error</b><br><strong>Corrija el problema y si persiste contacte a soporte.</strong>"
        ];
    }

    print_r(json_encode($response));
}, $entidad . "_generar_zip_alumno");

// ================ GET-ALL-RECOMPENSAS ================= -

$router->map('GET', "$entidad/recompensas/get_all_recomepensas/", function(){
	global $database, $INSTANCIA, $USUARIO;

	$codigo_error = null;
	$mensaje_error = null;
	$tipo_error = null;

	$respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$objeto)
	{
		$string_de_busqueda = $_GET['string_de_busqueda'] ?? '';
		$elementos_por_pagina = $_GET['elementos_por_pagina'] ?? 30;
		$pagina = $_GET['pagina'] ?? 1;
		$incluir_opciones = isset($_GET['incluir_opciones']) && $_GET['incluir_opciones'] == '1';

		$registros = $database->select("TBL_ELEARNING_RECOMPENSAS", "*",
												[
													"ID_INSTANCIA" => $INSTANCIA,
													"ARCHIVADO" => 0,
												]
		);

		$error_info = $database->error();
		if($error_info[2])
		{
		   $codigo_error = "BD-000000000 | ".$error_info[1];
		   $mensaje_error = $error_info[2];
		   $tipo_error = "CONSULTA SQL";
		   return false;
		}

		$filtrados = [];
		if($string_de_busqueda != '')
		{
			foreach ($registros as $key => $registro)
			{
				if(strpos(strtolower($registro['NOMBRE']), strtolower($string_de_busqueda)) !== false || strpos(strtolower($registro['DESCRIPCION']), strtolower($string_de_busqueda)) !== false)
				{
					$filtrados[] = $registro;
				}
			}
		}
		else
		{
			$filtrados = $registros;
		}

		if($incluir_opciones)
		{
			foreach($filtrados as &$recompensa)
			{
				$opciones = $database->select("TBL_ELEARNING_RECOMPENSAS_OPCIONES", "*",
					[
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_RECOMPENSA" => $recompensa['ID'],
						"ARCHIVADO" => 0
					]
				);

				$error_info = $database->error();
				if($error_info[2])
				{
					$codigo_error = "BD-000000000 | ".$error_info[1];
					$mensaje_error = $error_info[2];
					$tipo_error = "CONSULTA SQL";
					return false;
				}

				$recompensa['OPCIONES'] = $opciones;
			}
			unset($recompensa);
		}

		$objeto['TOTAL'] = count($filtrados);

		$objeto['REGISTROS'] = array_slice($filtrados, $elementos_por_pagina * ($pagina - 1), $elementos_por_pagina);


		$error_info = $database->error();
		if($error_info[2])
		{
		   $codigo_error = "BD-000000000 | ".$error_info[1];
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
						"title" => "¡Datos obtenidos correctamente!",
						"message" => "Se han obtenido los datos correctamente",
						"data" => $objeto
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
									"RUTA_SERVICIO" => "GET::/recompensas/get_all_recomepensas/",
									"UBICACION_ARCHIVO" => "webinars.php",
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
							"title" =>  "No se pudo obtener la información",
							"message" => "No se pudo obtener la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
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
}, $entidad."get_all_recomepensas");

// ================ EXPORTAR RECOMPENSAS CSV =================
$router->map('GET', "$entidad/recompensas/exportar_csv/", function(){
	global $database, $INSTANCIA, $USUARIO;

	$codigo_error = null;
	$mensaje_error = null;
	$tipo_error = null;

	$respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$recompensas)
	{
		$recompensas = $database->select("TBL_ELEARNING_RECOMPENSAS", 
			["ID", "NOMBRE", "DESCRIPCION", "VISTAS_TOTAL", "ADQUIRIDOS"],
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ARCHIVADO" => 0,
			]
		);

		$error_info = $database->error();
		if($error_info[2])
		{
			$codigo_error = "BD-000000000 | ".$error_info[1];
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			return false;
		}

		foreach($recompensas as &$recompensa)
		{
			$opciones = $database->select("TBL_ELEARNING_RECOMPENSAS_OPCIONES",
				["ID", "NOMBRE", "COSTO", "EXISTENCIAS", "ADQUIRIDOS", "CATEGORIA"],
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_RECOMPENSA" => $recompensa['ID'],
					"ARCHIVADO" => 0
				]
			);

			$error_info = $database->error();
			if($error_info[2])
			{
				$codigo_error = "BD-000000000 | ".$error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

			$recompensa['opciones'] = $opciones;
		}
		unset($recompensa);

		return true;
	}, true);

	if($mensaje_error)
	{
		$respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
		{
			$database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"TIPO" => $tipo_error,
					"CODIGO" => $codigo_error,
					"DESCRIPCION" => $mensaje_error,
					"RUTA_SERVICIO" => "GET::/recompensas/exportar_csv/",
					"UBICACION_ARCHIVO" => "cursos.php",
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

	$response = [
		"response" => "error",
		"title" =>  "No se pudo exportar la información",
		"message" => "No se pudo exportar la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
	];
	print_r(json_encode($response));
	return;
}

while (ob_get_level()) {
	ob_end_clean();
}

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="recompensas_' . date('Y-m-d') . '.csv"');

echo "\xEF\xBB\xBF";

$output = fopen('php://output', 'w');

fputcsv($output, ['ID Recompensa', 'Nombre Recompensa', 'Descripción Recompensa', 'Vistas Totales', 'Canjeados Totales', 'ID Opción', 'Nombre Opción', 'Categoría Opción', 'Costo Opción', 'Existencias Opción', 'Canjeados Opción'], ',');

foreach ($recompensas as $recompensa)
{
	if(count($recompensa['opciones']) > 0)
	{
		foreach($recompensa['opciones'] as $opcion)
		{
			fputcsv($output, [
				$recompensa['ID'],
				$recompensa['NOMBRE'],
				$recompensa['DESCRIPCION'],
				$recompensa['VISTAS_TOTAL'] ?? 0,
				$recompensa['ADQUIRIDOS'] ?? 0,
				$opcion['ID'],
				$opcion['NOMBRE'],
				$opcion['CATEGORIA'] ?? '',
				$opcion['COSTO'],
				$opcion['EXISTENCIAS'] ?? 0,
				$opcion['ADQUIRIDOS'] ?? 0
			], ',');
		}
	}
	else
	{
		fputcsv($output, [
			$recompensa['ID'],
			$recompensa['NOMBRE'],
			$recompensa['DESCRIPCION'],
			$recompensa['VISTAS_TOTAL'] ?? 0,
			$recompensa['ADQUIRIDOS'] ?? 0,
			'',
			'',
			'',
			'',
			'',
			''
		], ',');
	}
}

fclose($output);
exit;

}, $entidad."exportar_recompensas_csv");

$router->map('GET', "$entidad/recompensas/get_recompensa", function(){
	global $database, $INSTANCIA, $USUARIO;

	$codigo_error = null;
	$mensaje_error = null;
	$tipo_error = null;

	$respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$objeto)
	{
		$objeto = $database->get("TBL_ELEARNING_RECOMPENSAS", "*",
												[
													"ID_INSTANCIA" => $INSTANCIA,
													"ARCHIVADO" => 0,
													"ID" => $_GET['ID']
												]
		);

		$error_info = $database->error();
		if ($error_info[2])
		{
		   $codigo_error = "BD-000000000 | ".$error_info[1];
		   $mensaje_error = $error_info[2];
		   $tipo_error = "CONSULTA SQL";
		   return false;
		}

		if($objeto)
		{
			$opciones = $database->select("TBL_ELEARNING_RECOMPENSAS_OPCIONES", "*",
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_RECOMPENSA" => $_GET['ID'],
					"ARCHIVADO" => 0
				]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
			   $codigo_error = "BD-000000000 | ".$error_info[1];
			   $mensaje_error = $error_info[2];
			   $tipo_error = "CONSULTA SQL";
			   return false;
			}

			foreach($opciones as &$opcion)
			{
				$cupones = $database->select("TBL_ELEARNING_RECOMPENSAS_CUPONES", "*",
					[
						"ID_OPCION" => $opcion['ID'],
						"ARCHIVADO" => 0
					]
				);

				$error_info = $database->error();
				if ($error_info[2])
				{
				   $codigo_error = "BD-000000000 | ".$error_info[1];
				   $mensaje_error = $error_info[2];
				   $tipo_error = "CONSULTA SQL";
				   return false;
				}

				$opcion['cupones'] = $cupones;
			}
			unset($opcion);

			$objeto['opciones'] = $opciones;
		}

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
		$respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
		{
			$database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
								[
									"ID_INSTANCIA" => $INSTANCIA,
									"TIPO" => $tipo_error,
									"CODIGO" => $codigo_error,
									"DESCRIPCION" => $mensaje_error,
									"RUTA_SERVICIO" => "GET::/obtener_objeto/",
									"UBICACION_ARCHIVO" => "nombre_archivo.php",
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
							"title" =>  "No se pudo obtener la información",
                            "message" => "No se pudo archivar la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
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
}, $entidad."get_recomepensa");


$router->map('POST', "$entidad/recompensas/guardar_recompensa/", function(){
	global $database, $INSTANCIA, $USUARIO;

	$columnas_permitidas = ["objeto", "accion"];

	$codigo_error = null;
	$mensaje_error = null;
	$tipo_error = null;

	$json_objeto = file_get_contents("php://input");
	$insert_objeto = json_decode($json_objeto, true);

	$respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$update_objeto, &$insert_objeto, &$columnas_permitidas, &$other_returns)
	{
		$keys = array_keys($insert_objeto);
		if(array_diff($keys, $columnas_permitidas))
		{
			$codigo_error = "ERR-000000000 | Campo(s) no permitidos en el payload";
			$mensaje_error = "Se encontraron campos que no existen o no se permite insertar";
			$tipo_error = "VALIDACIÓN DE PARÁMETROS";
			$other_returns["diff"] = array_diff($keys, $columnas_permitidas);
			return false;
		}

		$insert_objeto["ID_INSTANCIA"] = $INSTANCIA;
		$insert_objeto["USUARIO_CREACION"] = $USUARIO;
		if($insert_objeto["accion"] === 'guardar')
		{
			$data_insert = $database->insert("TBL_ELEARNING_RECOMPENSAS",
				[
					"ID_INSTANCIA" => $insert_objeto["ID_INSTANCIA"],
					"USUARIO_CREACION" => $USUARIO,
					"NOMBRE" => $insert_objeto['objeto']['NOMBRE'],
					"DESCRIPCION" => $insert_objeto['objeto']['DESCRIPCION'],
					"ADQUIRIDOS" => 0,
					"ACTIVO" => $insert_objeto['objeto']['ACTIVO'] ? 1 : 0,
					"IMAGEN" => $insert_objeto['objeto']['IMAGEN'] ? $insert_objeto['objeto']['IMAGEN'] : 'no-image.png',
					"DOCUMENTO" => isset($insert_objeto['objeto']['DOCUMENTO']) ? $insert_objeto['objeto']['DOCUMENTO'] : null
				]
			);

			$error_info = $database->error();
			if($error_info[2])
			{
				$codigo_error = "BD-000000000 | " . $error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				$other_returns["query"] = $database->last();
				return false;
			}

			$other_returns["id_recompensa"] = $database->id();
		}
		else if ($insert_objeto["accion"] === 'actualizar')
		{
			if(!isset($insert_objeto['objeto']["ID"]))
			{
				$codigo_error = "ERR-000000000 | Falta campo ID";
				$mensaje_error = "El endpoint requiere el campo ID para actualizar el registro";
				$tipo_error = "VALIDACIÓN DE PARÁMETROS";
				return false;
			}

			$existe = $database->has("TBL_ELEARNING_RECOMPENSAS",
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ARCHIVADO" => 0,
					"ID" => $insert_objeto['objeto']["ID"]
				]
			);

			if(!$existe)
			{
				$codigo_error = "ERR-000000000 | Registro no encontrado";
				$mensaje_error = "No existe una recompensa con este ID o no está vinculada con la instancia";
				$tipo_error = "VALIDACIÓN DE PARÁMETROS";
				return false;
			}

			$update_data = [
				"USUARIO_ACTUALIZACION" => $USUARIO,
				"NOMBRE" => $insert_objeto['objeto']['NOMBRE'],
				"DESCRIPCION" => $insert_objeto['objeto']['DESCRIPCION'],
				"ACTIVO" => $insert_objeto['objeto']['ACTIVO'] ? 1 : 0,
				"IMAGEN" => $insert_objeto['objeto']['IMAGEN'] ? $insert_objeto['objeto']['IMAGEN'] : 'no-image.png'
			];

			if(isset($insert_objeto['objeto']['DOCUMENTO']))
			{
				$update_data["DOCUMENTO"] = $insert_objeto['objeto']['DOCUMENTO'];
			}

			$data_insert = $database->update("TBL_ELEARNING_RECOMPENSAS",
				$update_data,
				[
					"ID" => $insert_objeto['objeto']["ID"],
					"ID_INSTANCIA" => $INSTANCIA
				]
			);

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

		$other_returns["count"] = $data_insert->rowCount();
		$other_returns["inserted"] = $insert_objeto;

		return true;
	}, true);

	if(!$mensaje_error)
	{
		$response = [
						"response" => "success",
						"title" => "¡Datos actualizados correctamente!",
						"message" => "Se ha(n) insertado ".$other_returns["count"]." registro(s)"."Se ha realizado la acción: ".$insert_objeto["accion"],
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
									"RUTA_SERVICIO" => "POST::/insert_objeto/",
									"UBICACION_ARCHIVO" => "nombre_archivo.php",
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
                            "message" => "No se pudo archivar la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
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
}, $entidad."post_recompensa");

$router->map('POST', "$entidad/recompensas/upload_imagen/", function(){
	global $database, $INSTANCIA, $USUARIO, $global_repopath;

	$codigo_error = null;
	$mensaje_error = null;
	$tipo_error = null;

	$respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $global_repopath, &$other_returns)
	{
		if(!isset($_FILES["myFile"]))
		{
			$codigo_error = "ERR-000000000 | Archivo no encontrado";
			$mensaje_error = "No se ha enviado ningún archivo en la petición";
			$tipo_error = "VALIDACIÓN DE PARÁMETROS";
			return false;
		}

		if(is_array($_FILES["myFile"]["name"]))
		{
			$codigo_error = "ERR-000000000 | Múltiples archivos no permitidos";
			$mensaje_error = "No se aceptan múltiples archivos en una sola petición";
			$tipo_error = "VALIDACIÓN DE PARÁMETROS";
			return false;
		}

		$output_dir = rtrim($global_repopath, '/') . "/public";

		if(!file_exists($output_dir))
		{
			if(!mkdir($output_dir, 0755, true))
			{
				$codigo_error = "ERR-000000000 | Error al crear directorio";
				$mensaje_error = "No se pudo crear el directorio de destino";
				$tipo_error = "OPERACIÓN DE ARCHIVO";
				return false;
			}
		}

		set_time_limit(0);
		$ext = pathinfo($_FILES["myFile"]["name"], PATHINFO_EXTENSION);
		$fileName = date('YmdHis') . md5(date("YmdHisu") . uniqid() . microtime(true) . rand(1000, 9999)) . "." . $ext;

		$moved = move_uploaded_file($_FILES["myFile"]["tmp_name"], "$output_dir/$fileName");

		if(!$moved)
		{
			$codigo_error = "ERR-000000000 | Error al mover archivo";
			$mensaje_error = "No se pudo guardar el archivo en el servidor";
			$tipo_error = "OPERACIÓN DE ARCHIVO";
			return false;
		}

		$other_returns["filename"] = $fileName;
		$other_returns["originName"] = $_FILES["myFile"]["name"];
		$other_returns["path"] = "/public/$fileName";

		return true;
	}, true);

	if(!$mensaje_error)
	{
		$response = [
						"response" => "success",
						"title" => "¡Archivo subido correctamente!",
						"message" => "El archivo se ha guardado correctamente",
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
									"RUTA_SERVICIO" => "POST::/upload_imagen/",
									"UBICACION_ARCHIVO" => "webinars.php",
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
							"title" =>  "No se pudo subir el archivo",
                            "message" => "No se pudo archivar la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
						];
		}
		else
		{
			$response = [
							"response" => "error",
							"title" => "No se pudo subir el archivo",
							"message" => "No se pudo subir el archivo. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
						];
		}
	}

	print_r(json_encode($response));
}, $entidad."upload_imagen_recompensa");

$router->map('POST', "$entidad/recompensas/upload_archivo/", function(){
	global $database, $INSTANCIA, $USUARIO, $global_repopath;

	$codigo_error = null;
	$mensaje_error = null;
	$tipo_error = null;

	$respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $global_repopath, &$other_returns)
	{
		if(!isset($_FILES["myFile"]))
		{
			$codigo_error = "ERR-000000000 | Archivo no encontrado";
			$mensaje_error = "No se ha enviado ningún archivo en la petición";
			$tipo_error = "VALIDACIÓN DE PARÁMETROS";
			return false;
		}

		if(is_array($_FILES["myFile"]["name"]))
		{
			$codigo_error = "ERR-000000000 | Múltiples archivos no permitidos";
			$mensaje_error = "No se aceptan múltiples archivos en una sola petición";
			$tipo_error = "VALIDACIÓN DE PARÁMETROS";
			return false;
		}

		$allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'application/pdf'];
		$file_type = $_FILES["myFile"]["type"];

		if(!in_array($file_type, $allowed_types))
		{
			$codigo_error = "ERR-000000000 | Tipo de archivo no permitido";
			$mensaje_error = "Solo se permiten archivos de imagen (JPG, PNG, GIF) o PDF";
			$tipo_error = "VALIDACIÓN DE PARÁMETROS";
			return false;
		}

		$max_file_size = 10 * 1024 * 1024;
		if($_FILES["myFile"]["size"] > $max_file_size)
		{
			$codigo_error = "ERR-000000000 | Archivo demasiado grande";
			$mensaje_error = "El archivo no debe exceder 10MB";
			$tipo_error = "VALIDACIÓN DE PARÁMETROS";
			return false;
		}

		$output_dir = rtrim($global_repopath, '/') . "/public";

		if(!file_exists($output_dir))
		{
			if(!mkdir($output_dir, 0755, true))
			{
				$codigo_error = "ERR-000000000 | Error al crear directorio";
				$mensaje_error = "No se pudo crear el directorio de destino";
				$tipo_error = "OPERACIÓN DE ARCHIVO";
				return false;
			}
		}

		set_time_limit(0);
		$ext = pathinfo($_FILES["myFile"]["name"], PATHINFO_EXTENSION);
		$fileName = date('YmdHis') . md5(date("YmdHisu") . uniqid() . microtime(true) . rand(1000, 9999)) . "." . $ext;

		$moved = move_uploaded_file($_FILES["myFile"]["tmp_name"], "$output_dir/$fileName");

		if(!$moved)
		{
			$codigo_error = "ERR-000000000 | Error al mover archivo";
			$mensaje_error = "No se pudo guardar el archivo en el servidor";
			$tipo_error = "OPERACIÓN DE ARCHIVO";
			return false;
		}

		$other_returns["filename"] = $fileName;
		$other_returns["originName"] = $_FILES["myFile"]["name"];
		$other_returns["path"] = "/public/$fileName";
		$other_returns["type"] = $file_type;

		return true;
	}, true);

	if(!$mensaje_error)
	{
		$response = [
						"response" => "success",
						"title" => "¡Archivo subido correctamente!",
						"message" => "El archivo se ha guardado correctamente",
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
									"RUTA_SERVICIO" => "POST::/upload_archivo/",
									"UBICACION_ARCHIVO" => "cursos.php",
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
							"title" =>  "No se pudo subir el archivo",
                            "message" => "No se pudo archivar la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
						];
		}
		else
		{
			$response = [
							"response" => "error",
							"title" => "No se pudo subir el archivo",
							"message" => "No se pudo subir el archivo. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
						];
		}
	}

	print_r(json_encode($response));
}, $entidad."upload_archivo_recompensa");

$router->map('DELETE', "$entidad/recompensas/delete_recompensa/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id = $_REQUEST["id"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id, &$other_returns)
    {
        $existe = $database->has("TBL_ELEARNING_RECOMPENSAS",
                                   [
                                       "ID_INSTANCIA" => $INSTANCIA,
                                       "ARCHIVADO" => 0,
                                       "ID" => $id
                                   ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe una recompensa con este ID o no está vinculada con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data_update = $database->update("TBL_ELEARNING_RECOMPENSAS",
                                            [
                                                "ARCHIVADO" => 1,
												"ACTIVO" => 0,
												"USUARIO_ACTUALIZACION" => $USUARIO
                                            ],
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID" => $id
                                            ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BD-000000000 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }


		$opciones = $database->select("TBL_ELEARNING_RECOMPENSAS_OPCIONES", ["ID"],
			[
				"ID_RECOMPENSA" => $id,
				"ARCHIVADO" => 0
			]
		);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = "BD-000000000 | ".$error_info[1];
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			$other_returns["query"] = $database->last();
			return false;
		}

		foreach($opciones as $opcion)
		{
			$database->update("TBL_ELEARNING_RECOMPENSAS_OPCIONES",
				[
					"ARCHIVADO" => 1,
					"USUARIO_ACTUALIZACION" => $USUARIO
				],
				[
					"ID" => $opcion['ID']
				]
			);

			$error_info_opciones = $database->error();
			if ($error_info_opciones[2])
			{
				$codigo_error = "BD-000000000 | ".$error_info_opciones[1];
				$mensaje_error = $error_info_opciones[2];
				$tipo_error = "CONSULTA SQL";
				$other_returns["query"] = $database->last();
				return false;
			}
		}

        $other_returns["count"] = $data_update->rowCount();
        $other_returns["count_opciones"] = count($opciones);
        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos archivados correctamente!",
                        "message" => "Se ha(n) archivado ".$other_returns["count"]." recompensa(s) y ".$other_returns["count_opciones"]." opción(es)",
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
                                    "RUTA_SERVICIO" => "DELETE::/delete_recompensa/",
                                    "UBICACION_ARCHIVO" => "webinars.php",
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
                            "title" =>  "No se pudo archivar la información",
                            "message" => "No se pudo archivar la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudo archivar la información",
                            "message" => "No se pudo archivar la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."delete_recompensa");

// ================ GET-OPCIONES-RECOMPENSA =================

$router->map('GET', "$entidad/recompensas/get_opciones/", function(){
	global $database, $INSTANCIA, $USUARIO;

	$codigo_error = null;
	$mensaje_error = null;
	$tipo_error = null;

	$respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$objeto)
	{
		if(!isset($_GET['ID_RECOMPENSA']))
		{
			$codigo_error = "ERR-000000000 | Falta parámetro ID_RECOMPENSA";
			$mensaje_error = "El endpoint requiere el parámetro ID_RECOMPENSA";
			$tipo_error = "VALIDACIÓN DE PARÁMETROS";
			return false;
		}

		$existe_recompensa = $database->has("TBL_ELEARNING_RECOMPENSAS",
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ARCHIVADO" => 0,
				"ID" => $_GET['ID_RECOMPENSA']
			]
		);

		if(!$existe_recompensa)
		{
			$codigo_error = "ERR-000000000 | Recompensa no encontrada";
			$mensaje_error = "No existe una recompensa con este ID o no está vinculada con la instancia";
			$tipo_error = "VALIDACIÓN DE PARÁMETROS";
			return false;
		}

		$opciones = $database->select("TBL_ELEARNING_RECOMPENSAS_OPCIONES", "*",
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_RECOMPENSA" => $_GET['ID_RECOMPENSA'],
				"ARCHIVADO" => 0
			]
		);

		$error_info = $database->error();
		if($error_info[2])
		{
		   $codigo_error = "BD-000000000 | ".$error_info[1];
		   $mensaje_error = $error_info[2];
		   $tipo_error = "CONSULTA SQL";
		   return false;
		}

		foreach($opciones as &$opcion)
		{
			$cupones = $database->select("TBL_ELEARNING_RECOMPENSAS_CUPONES", "*",
				[
					"ID_OPCION" => $opcion['ID'],
					"ARCHIVADO" => 0
				]
			);

			$error_info = $database->error();
			if($error_info[2])
			{
			   $codigo_error = "BD-000000000 | ".$error_info[1];
			   $mensaje_error = $error_info[2];
			   $tipo_error = "CONSULTA SQL";
			   return false;
			}

			$opcion['cupones'] = $cupones;
		}
		unset($opcion);

		$objeto = $opciones;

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
		$respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
		{
			$database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
								[
									"ID_INSTANCIA" => $INSTANCIA,
									"TIPO" => $tipo_error,
									"CODIGO" => $codigo_error,
									"DESCRIPCION" => $mensaje_error,
									"RUTA_SERVICIO" => "GET::/recompensas/get_opciones/",
									"UBICACION_ARCHIVO" => "cursos.php",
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
}, $entidad."get_opciones_recompensa");

// ================ GET-RECOMPENSA-INFO =================

$router->map('GET', "$entidad/recompensas/get_recompensa_info/", function(){
	global $database, $INSTANCIA, $USUARIO;

	$codigo_error = null;
	$mensaje_error = null;
	$tipo_error = null;

	$respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$objeto)
	{
		if(!isset($_GET['ID_RECOMPENSA']))
		{
			$codigo_error = "ERR-000000000 | Falta parámetro ID_RECOMPENSA";
			$mensaje_error = "El endpoint requiere el parámetro ID_RECOMPENSA";
			$tipo_error = "VALIDACIÓN DE PARÁMETROS";
			return false;
		}

		$objeto = $database->get("TBL_ELEARNING_RECOMPENSAS", ["ID", "NOMBRE"],
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ARCHIVADO" => 0,
				"ID" => $_GET['ID_RECOMPENSA']
			]
		);

		$error_info = $database->error();
		if($error_info[2])
		{
		   $codigo_error = "BD-000000000 | ".$error_info[1];
		   $mensaje_error = $error_info[2];
		   $tipo_error = "CONSULTA SQL";
		   return false;
		}

		if(!$objeto)
		{
			$codigo_error = "ERR-000000000 | Recompensa no encontrada";
			$mensaje_error = "No existe una recompensa con este ID o no está vinculada con la instancia";
			$tipo_error = "VALIDACIÓN DE PARÁMETROS";
			return false;
		}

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
		$respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
		{
			$database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
								[
									"ID_INSTANCIA" => $INSTANCIA,
									"TIPO" => $tipo_error,
									"CODIGO" => $codigo_error,
									"DESCRIPCION" => $mensaje_error,
									"RUTA_SERVICIO" => "GET::/recompensas/get_recompensa_info/",
									"UBICACION_ARCHIVO" => "cursos.php",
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
}, $entidad."get_recompensa_info");

// ================ POST-GUARDAR-OPCION =================

$router->map('POST', "$entidad/recompensas/guardar_opcion/", function(){
	global $database, $INSTANCIA, $USUARIO;

	$columnas_permitidas = ["objeto", "accion"];

	$codigo_error = null;
	$mensaje_error = null;
	$tipo_error = null;

	$json_objeto = file_get_contents("php://input");
	$insert_objeto = json_decode($json_objeto, true);

	$respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$insert_objeto, &$columnas_permitidas, &$other_returns)
	{
		$keys = array_keys($insert_objeto);
		if(array_diff($keys, $columnas_permitidas))
		{
			$codigo_error = "ERR-000000000 | Campo(s) no permitidos en el payload";
			$mensaje_error = "Se encontraron campos que no existen o no se permite insertar";
			$tipo_error = "VALIDACIÓN DE PARÁMETROS";
			$other_returns["diff"] = array_diff($keys, $columnas_permitidas);
			return false;
		}

		if(!isset($insert_objeto['objeto']['ID_RECOMPENSA']))
		{
			$codigo_error = "ERR-000000000 | Falta campo ID_RECOMPENSA";
			$mensaje_error = "El endpoint requiere el campo ID_RECOMPENSA";
			$tipo_error = "VALIDACIÓN DE PARÁMETROS";
			return false;
		}

		$existe_recompensa = $database->has("TBL_ELEARNING_RECOMPENSAS",
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ARCHIVADO" => 0,
				"ID" => $insert_objeto['objeto']['ID_RECOMPENSA']
			]
		);

		if(!$existe_recompensa)
		{
			$codigo_error = "ERR-000000000 | Recompensa no encontrada";
			$mensaje_error = "No existe una recompensa con este ID o no está vinculada con la instancia";
			$tipo_error = "VALIDACIÓN DE PARÁMETROS";
			return false;
		}

		if($insert_objeto["accion"] === 'guardar')
		{
			$data_insert = $database->insert("TBL_ELEARNING_RECOMPENSAS_OPCIONES",
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_RECOMPENSA" => $insert_objeto['objeto']['ID_RECOMPENSA'],
					"NOMBRE" => $insert_objeto['objeto']['NOMBRE'],
					"DESCRIPCION" => $insert_objeto['objeto']['DESCRIPCION'] ?? '',
					"CATEGORIA" => $insert_objeto['objeto']['CATEGORIA'] ?? '',
					"COSTO" => $insert_objeto['objeto']['COSTO'],
					"EXISTENCIAS" => isset($insert_objeto['objeto']['cupones']) ? count($insert_objeto['objeto']['cupones']) : 0,
					"ADQUIRIDOS" => 0,
					"ACTIVO" => isset($insert_objeto['objeto']['ACTIVO']) ? ($insert_objeto['objeto']['ACTIVO'] ? 1 : 0) : 1,
					"USUARIO_CREACION" => $USUARIO
				]
			);

			$error_info = $database->error();
			if($error_info[2])
			{
				$codigo_error = "BD-000000000 | " . $error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				$other_returns["query"] = $database->last();
				return false;
			}

			$id_opcion = $database->id();

			if(isset($insert_objeto['objeto']['cupones']) && is_array($insert_objeto['objeto']['cupones']))
			{
				foreach($insert_objeto['objeto']['cupones'] as $cupon)
				{
					$existe_codigo = $database->has("TBL_ELEARNING_RECOMPENSAS_CUPONES", [
						"CODIGO" => $cupon['CODIGO'],
						"ID_OPCION" => $id_opcion,
						"ARCHIVADO" => 0
					]);

					if(!$existe_codigo)
					{
						$database->insert("TBL_ELEARNING_RECOMPENSAS_CUPONES",
							[
								"ID_OPCION" => $id_opcion,
								"CODIGO" => $cupon['CODIGO'],
								"ESTADO" => $cupon['ESTADO'] ?? 'DISPONIBLE',
								"FECHA_EXPIRACION" => $cupon['FECHA_EXPIRACION'] ?? null,
								"USUARIO_CREACION" => $USUARIO
							]
						);
					}
				}
			}

			$total_cupones = $database->count("TBL_ELEARNING_RECOMPENSAS_CUPONES",
				[
					"ID_OPCION" => $id_opcion,
					"ARCHIVADO" => 0
				]
			);

			$database->update("TBL_ELEARNING_RECOMPENSAS_OPCIONES",
				[
					"EXISTENCIAS" => $total_cupones
				],
				[
					"ID" => $id_opcion
				]
			);

			$other_returns["id_opcion"] = $id_opcion;
		}
		else if ($insert_objeto["accion"] === 'actualizar')
		{
			if(!isset($insert_objeto['objeto']["ID"]))
			{
				$codigo_error = "ERR-000000000 | Falta campo ID";
				$mensaje_error = "El endpoint requiere el campo ID para actualizar el registro";
				$tipo_error = "VALIDACIÓN DE PARÁMETROS";
				return false;
			}

			$existe = $database->has("TBL_ELEARNING_RECOMPENSAS_OPCIONES",
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_RECOMPENSA" => $insert_objeto['objeto']['ID_RECOMPENSA'],
					"ARCHIVADO" => 0,
					"ID" => $insert_objeto['objeto']["ID"]
				]
			);

			if(!$existe)
			{
				$codigo_error = "ERR-000000000 | Registro no encontrado";
				$mensaje_error = "No existe una opción con este ID o no está vinculada con la recompensa";
				$tipo_error = "VALIDACIÓN DE PARÁMETROS";
				return false;
			}

			$data_update = $database->update("TBL_ELEARNING_RECOMPENSAS_OPCIONES",
				[
					"USUARIO_ACTUALIZACION" => $USUARIO,
					"NOMBRE" => $insert_objeto['objeto']['NOMBRE'],
					"DESCRIPCION" => $insert_objeto['objeto']['DESCRIPCION'] ?? '',
					"CATEGORIA" => $insert_objeto['objeto']['CATEGORIA'] ?? '',
					"COSTO" => $insert_objeto['objeto']['COSTO'],
					"ACTIVO" => isset($insert_objeto['objeto']['ACTIVO']) ? ($insert_objeto['objeto']['ACTIVO'] ? 1 : 0) : 1
				],
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID" => $insert_objeto['objeto']["ID"],
					"ID_RECOMPENSA" => $insert_objeto['objeto']['ID_RECOMPENSA']
				]
			);

			$error_info = $database->error();
			if($error_info[2])
			{
				$codigo_error = "BD-000000000 | " . $error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				$other_returns["query"] = $database->last();
				return false;
			}

			$cupones_existentes = $database->select("TBL_ELEARNING_RECOMPENSAS_CUPONES", 
				["ID", "CODIGO", "ESTADO", "FECHA_EXPIRACION"], 
				[
					"ID_OPCION" => $insert_objeto['objeto']["ID"],
					"ARCHIVADO" => 0
				]
			);

			$error_info = $database->error();
			if($error_info[2])
			{
				$codigo_error = "BD-000000000 | " . $error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				$other_returns["query"] = $database->last();
				return false;
			}

			$cupones_nuevos = [];
			$cupones_actualizar = [];

			if(isset($insert_objeto['objeto']['cupones']) && is_array($insert_objeto['objeto']['cupones']))
			{
				$codigos_nuevos = [];
				foreach($insert_objeto['objeto']['cupones'] as $cupon)
				{
					$existe_en_actual = false;
					foreach($cupones_existentes as $existente)
					{
						if($existente['CODIGO'] === $cupon['CODIGO'])
						{
							$estado_real = $existente['ESTADO'];
							$estado_enviado = $cupon['ESTADO'] ?? 'DISPONIBLE';
							
							if($estado_real === 'CANJEADO' && $estado_enviado !== 'CANJEADO')
							{
								$estado_final = 'CANJEADO';
							}
							else
							{
								$estado_final = $estado_enviado;
							}
							
							$cupones_actualizar[] = [
								'ID' => $existente['ID'],
								'ESTADO' => $estado_final,
								'FECHA_EXPIRACION' => $cupon['FECHA_EXPIRACION'] ?? $existente['FECHA_EXPIRACION'] ?? null
							];
							$existe_en_actual = true;
							break;
						}
					}

					if(!$existe_en_actual)
					{
						$existe_archivado_en_actual = $database->select(
							"TBL_ELEARNING_RECOMPENSAS_CUPONES", 
							["ID", "ESTADO", "FECHA_EXPIRACION"], 
							[
								"CODIGO" => $cupon['CODIGO'],
								"ID_OPCION" => $insert_objeto['objeto']["ID"],
								"ARCHIVADO" => 1
							]
						);

						if(!empty($existe_archivado_en_actual))
						{
							$estado_archivado = $existe_archivado_en_actual[0]['ESTADO'];
							$estado_enviado = $cupon['ESTADO'] ?? 'DISPONIBLE';
							
							if($estado_archivado === 'CANJEADO' && $estado_enviado !== 'CANJEADO')
							{
								$estado_final = 'CANJEADO';
							}
							else
							{
								$estado_final = $estado_enviado;
							}
							
							$cupones_actualizar[] = [
								'ID' => $existe_archivado_en_actual[0]['ID'],
								'ESTADO' => $estado_final,
								'FECHA_EXPIRACION' => $cupon['FECHA_EXPIRACION'] ?? $existe_archivado_en_actual[0]['FECHA_EXPIRACION'] ?? null
							];
						}
						else
						{
							if(!in_array($cupon['CODIGO'], $codigos_nuevos)) {
								$cupones_nuevos[] = $cupon;
								$codigos_nuevos[] = $cupon['CODIGO'];
							}
						}
					}
				}
			}

			$database->update("TBL_ELEARNING_RECOMPENSAS_CUPONES",
				[
					"ARCHIVADO" => 1
				],
				[
					"ID_OPCION" => $insert_objeto['objeto']["ID"],
				]
			);

			$error_info = $database->error();
			if($error_info[2])
			{
				$codigo_error = "BD-000000000 | " . $error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				$other_returns["query"] = $database->last();
				return false;
			}

			foreach($cupones_actualizar as $cupon_act)
			{
				$database->update("TBL_ELEARNING_RECOMPENSAS_CUPONES",
					[
						"ESTADO" => $cupon_act['ESTADO'],
						"FECHA_EXPIRACION" => $cupon_act['FECHA_EXPIRACION'] ?? null,
						"ARCHIVADO" => 0,
						"USUARIO_ACTUALIZACION" => $USUARIO
					],
					[
						"ID" => $cupon_act['ID']
					]
				);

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

			foreach($cupones_nuevos as $cupon_nuevo)
			{
				$database->insert("TBL_ELEARNING_RECOMPENSAS_CUPONES",
					[
						"ID_OPCION" => $insert_objeto['objeto']["ID"],
						"CODIGO" => $cupon_nuevo['CODIGO'],
						"ESTADO" => $cupon_nuevo['ESTADO'] ?? 'DISPONIBLE',
						"FECHA_EXPIRACION" => $cupon_nuevo['FECHA_EXPIRACION'] ?? null,
						"USUARIO_CREACION" => $USUARIO
					]
				);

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

			$total_cupones = $database->count("TBL_ELEARNING_RECOMPENSAS_CUPONES",
				[
					"ID_OPCION" => $insert_objeto['objeto']["ID"],
					"ARCHIVADO" => 0
				]
			);

			$error_info = $database->error();
			if($error_info[2])
			{
				$codigo_error = "BD-0000003001 | " . $error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				$other_returns["query"] = $database->last();
				return false;
			}

			$database->update("TBL_ELEARNING_RECOMPENSAS_OPCIONES",
				[
					"EXISTENCIAS" => $total_cupones
				],
				[
					"ID" => $insert_objeto['objeto']["ID"]
				]
			);

			$error_info = $database->error();
			if($error_info[2])
			{
				$codigo_error = "BD-0000003002 | " . $error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				$other_returns["query"] = $database->last();
				return false;
			}
		}

		$other_returns["count"] = isset($data_insert) ? $data_insert->rowCount() : (isset($data_update) ? $data_update->rowCount() : 0);
		$other_returns["inserted"] = $insert_objeto;

		return true;
	}, true);

	if(!$mensaje_error)
	{
		$response = [
						"response" => "success",
						"title" => "¡Datos actualizados correctamente!",
						"message" => "Se ha(n) guardado ".$other_returns["count"]." registro(s)",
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
									"RUTA_SERVICIO" => "POST::/recompensas/guardar_opcion/",
									"UBICACION_ARCHIVO" => "cursos.php",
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
}, $entidad."guardar_opcion");

// ================ DELETE-OPCION =================

$router->map('DELETE', "$entidad/recompensas/delete_opcion/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id = $_REQUEST["id"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id, &$other_returns)
    {
        $existe = $database->has("TBL_ELEARNING_RECOMPENSAS_OPCIONES",
                                   [
                                       "ID_INSTANCIA" => $INSTANCIA,
                                       "ARCHIVADO" => 0,
                                       "ID" => $id
                                   ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe una opción con este ID";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data_update = $database->update("TBL_ELEARNING_RECOMPENSAS_OPCIONES",
                                            [
                                                "ARCHIVADO" => 1,
												"ACTIVO" => 0,
												"USUARIO_ACTUALIZACION" => $USUARIO
                                            ],
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID" => $id
                                            ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BD-000000000 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $cupones = $database->select("TBL_ELEARNING_RECOMPENSAS_CUPONES", ["ID"],
								[
									"ID_OPCION" => $id
								]
		);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = "BD-000000000 | ".$error_info[1];
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			$other_returns["query"] = $database->last();
			return false;
		}

		foreach($cupones as $cupon)
		{
			$database->update("TBL_ELEARNING_RECOMPENSAS_CUPONES",
								[
									"ARCHIVADO" => 1,
									"USUARIO_ACTUALIZACION" => $USUARIO
								],
								[
									"ID" => $cupon['ID']
								]
			);

			$error_info_cupones = $database->error();
			if ($error_info_cupones[2])
			{
				$codigo_error = "BD-000000000 | ".$error_info_cupones[1];
				$mensaje_error = $error_info_cupones[2];
				$tipo_error = "CONSULTA SQL";
				$other_returns["query"] = $database->last();
				return false;
			}
		}

        $other_returns["count"] = $data_update->rowCount();
        $other_returns["count_cupones"] = count($cupones);
        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos archivados correctamente!",
                        "message" => "Se ha(n) archivado ".$other_returns["count"]." opción(es) y ".$other_returns["count_cupones"]." cupón(es)",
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
                                    "RUTA_SERVICIO" => "DELETE::/delete_opcion/",
                                    "UBICACION_ARCHIVO" => "cursos.php",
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
                            "title" =>  "No se pudo archivar la información",
                            "message" => "No se pudo archivar la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudo archivar la información",
                            "message" => "No se pudo archivar la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."delete_opcion");

//========================= GET ALL BONIFICACIONES ==========================
$router->map('GET', "$entidad/bonificaciones/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $bonificaciones = [];

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, &$bonificaciones)
    {

        $where = [
            "TBL_ELEARNING_CURSOS_BONOS.ARCHIVADO" => 0,
            "TBL_ELEARNING_CURSOS_BONOS.ID_INSTANCIA" => $INSTANCIA
        ];

        $bonificaciones = $database->select(
            "TBL_ELEARNING_CURSOS_BONOS",
            [
                "[>]TBL_CUSTOM_CURSOS_CLASES" => ["ID_CLASE" => "ID"],
                "[>]TBL_CUSTOM_CURSOS_MODULOS" => ["TBL_CUSTOM_CURSOS_CLASES.ID_MODULO" => "ID"]
            ],
            [
                "TBL_ELEARNING_CURSOS_BONOS.ID",
                "TBL_ELEARNING_CURSOS_BONOS.NOMBRE",
                "TBL_ELEARNING_CURSOS_BONOS.DESCRIPCION",
                "TBL_ELEARNING_CURSOS_BONOS.FECHA_INICIO",
                "TBL_ELEARNING_CURSOS_BONOS.HORA_INICIO",
                "TBL_ELEARNING_CURSOS_BONOS.FECHA_FIN",
                "TBL_ELEARNING_CURSOS_BONOS.HORA_FIN",
                "TBL_ELEARNING_CURSOS_BONOS.PUNTOS",
                "TBL_ELEARNING_CURSOS_BONOS.FECHA_CREACION",
                "TBL_ELEARNING_CURSOS_BONOS.ACTIVO",
                "TBL_CUSTOM_CURSOS_CLASES.NOMBRE(CLASE_NOMBRE)",
                "TBL_CUSTOM_CURSOS_CLASES.ID(CLASE_ID)",
                "TBL_CUSTOM_CURSOS_MODULOS.NOMBRE(MODULO_NOMBRE)"
            ],
            $where
        );

        $error_info = $database->error();
        if($error_info[2])
        {
           $codigo_error = "BD-000000000 | ".$error_info[1];
           $mensaje_error = $error_info[2];
           $tipo_error = "CONSULTA SQL";
           return false;
        }

        foreach($bonificaciones as &$b)
        {
            $b["activo"] = intval($b["ACTIVO"]) === 1 ? "activo" : "inactivo";
        }

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos obtenidos correctamente!",
                        "message" => "Se han obtenido los datos correctamente",
                        "bonificaciones" => $bonificaciones
                    ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "API" => "PRIVADA",
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "STATUS" => "CREADO",
                                    "RUTA_SERVICIO" => "GET::/bonificaciones/",
                                    "UBICACION_ARCHIVO" => "cursos.php",
                                    "USUARIO_INCIDENCIA" => $USUARIO ?? 'sys',
                                    "USUARIO_CREACION" => $USUARIO ?? 'sys',
                                    "USUARIO_ACTUALIZACION" => $USUARIO ?? 'sys'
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
}, $entidad."_get_bonificaciones");

//========================= PUT EDITAR BONIFICACION ==========================
$router->map('PUT', "$entidad/editar_bonificacion/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $columnas_permitidas = ["ID", "ID_CLASE", "NOMBRE", "DESCRIPCION", "FECHA_INICIO", "HORA_INICIO", "FECHA_FIN", "HORA_FIN", "PUNTOS", "ARCHIVADO", "ACTIVO", "CUPONES"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $other_returns = [];

    $json_objeto = file_get_contents("php://input");
    $update_objeto = json_decode($json_objeto, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$update_objeto, &$columnas_permitidas, &$other_returns)
    {
        if(!isset($update_objeto["ID"]))
        {
            $codigo_error = "ERR-000000000 | Falta campo ID";
            $mensaje_error = "El endpoint requiere el campo ID para actualizar el registro";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $keys = array_keys($update_objeto);
        if(array_diff($keys, $columnas_permitidas))
        {
            $codigo_error = "ERR-000000000 | Campo(s) no permitidos en el payload";
            $mensaje_error = "Se encontraron campos que no existen o no se permite actualizarlos";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            $other_returns["diff"] = array_diff($keys, $columnas_permitidas);
            return false;
        }

        $existe = $database->has("TBL_ELEARNING_CURSOS_BONOS",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0,
                                        "ID" => $update_objeto["ID"]
                                    ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe un objeto con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $cupones = null;
        if(isset($update_objeto["CUPONES"]))
        {
            $cupones = $update_objeto["CUPONES"];
            unset($update_objeto["CUPONES"]);
        }

        $data_update = $database->update("TBL_ELEARNING_CURSOS_BONOS",
                                            $update_objeto,
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ARCHIVADO" => 0,
                                                "ID" => $update_objeto["ID"]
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

        if($cupones !== null)
        {
            $database->update("TBL_ELEARNING_CURSOS_BONOS_CUPONES",
                [
                    "ARCHIVADO" => 1
                ],
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_BONO" => $update_objeto["ID"],
                    "ARCHIVADO" => 0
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

            if(is_array($cupones) && count($cupones) > 0)
            {
                foreach($cupones as $id_cupon)
                {
                    $existe_relacion = $database->has("TBL_ELEARNING_CURSOS_BONOS_CUPONES",
                        [
                            "ID_INSTANCIA" => $INSTANCIA,
                            "ID_BONO" => $update_objeto["ID"],
                            "ID_CUPON" => $id_cupon
                        ]
                    );

                    if(!$existe_relacion)
                    {
                        $database->insert("TBL_ELEARNING_CURSOS_BONOS_CUPONES",
                            [
                                "ID_INSTANCIA" => $INSTANCIA,
                                "ID_BONO" => $update_objeto["ID"],
                                "ID_CUPON" => $id_cupon,
                                "ARCHIVADO" => 0
                            ]
                        );
                    }
                    else
                    {
                        $database->update("TBL_ELEARNING_CURSOS_BONOS_CUPONES",
                            [
                                "ARCHIVADO" => 0
                            ],
                            [
                                "ID_INSTANCIA" => $INSTANCIA,
                                "ID_BONO" => $update_objeto["ID"],
                                "ID_CUPON" => $id_cupon
                            ]
                        );
                    }

                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = "BD-000000000 | ". $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        $other_returns["query"] = $database->last();
                        return false;
                    }
                }
            }
        }

        $other_returns["count"] = $data_update->rowCount();
        $other_returns["updated"] = $update_objeto;

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos actualizados correctamente!",
                        "message" => "Se ha actualizado la bonificación correctamente",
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
                                    "RUTA_SERVICIO" => "PUT::/editar_bonificacion/",
                                    "UBICACION_ARCHIVO" => "cursos.php",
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
}, $entidad."_editar_bonificacion");

//================================= ADD BONIFICACION ==========================
$router->map('POST', "$entidad/agregar_bonificacion/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $columnas_permitidas = ["ID_CLASE", "NOMBRE", "DESCRIPCION", "FECHA_INICIO", "HORA_INICIO", "FECHA_FIN", "HORA_FIN", "PUNTOS", "ARCHIVADO", "ACTIVO", "CUPONES"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $other_returns = [];

    $json_objeto = file_get_contents("php://input");
    $insert_objeto = json_decode($json_objeto, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$insert_objeto, &$columnas_permitidas, &$other_returns)
    {
        $keys = array_keys($insert_objeto);
        if(array_diff($keys, $columnas_permitidas))
        {
            $codigo_error = "ERR-000000000 | Campo(s) no permitidos en el payload";
            $mensaje_error = "Se encontraron campos que no existen o no se permite insertar";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            $other_returns["diff"] = array_diff($keys, $columnas_permitidas);
            return false;
        }

        $cupones = null;
        if(isset($insert_objeto["CUPONES"]))
        {
            $cupones = $insert_objeto["CUPONES"];
            unset($insert_objeto["CUPONES"]);
        }

        $insert_objeto["ID_INSTANCIA"] = $INSTANCIA;
        $insert_objeto["USUARIO_CREACION"] = $USUARIO;

        $data_insert = $database->insert("TBL_ELEARNING_CURSOS_BONOS", $insert_objeto);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000000 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $id_bono = $database->id();

        if($cupones !== null && is_array($cupones) && count($cupones) > 0)
        {
            foreach($cupones as $id_cupon)
            {
                $database->insert("TBL_ELEARNING_CURSOS_BONOS_CUPONES",
                    [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_BONO" => $id_bono,
                        "ID_CUPON" => $id_cupon,
                        "ARCHIVADO" => 0
                    ]
                );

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

        $other_returns["count"] = $data_insert->rowCount();
        $other_returns["inserted"] = $insert_objeto;
        $other_returns["id_bono"] = $id_bono;

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos guardados correctamente!",
                        "message" => "Se ha(n) insertado ".$other_returns["count"]." registro(s)",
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
                                    "RUTA_SERVICIO" => "POST::/agregar_bonificacion/",
                                    "UBICACION_ARCHIVO" => "cursos.php",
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
}, $entidad."_agregar_bonificacion");

//================================= DELETE BONIFICACION ==========================
$router->map('DELETE', "$entidad/eliminar_bonificacion/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id = $_REQUEST["ID"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $other_returns = [];

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id, &$other_returns)
    {
        $existe = $database->has("TBL_ELEARNING_CURSOS_BONOS",
                                       [
                                           "ID_INSTANCIA" => $INSTANCIA,
                                           "ARCHIVADO" => 0,
                                           "ID" => $id
                                       ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-00000001 | Registro no encontrado";
            $mensaje_error = "No existe un objeto con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data_update = $database->update("TBL_ELEARNING_CURSOS_BONOS",
                                            [
                                                "ARCHIVADO" => 1
                                            ],
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID" => $id
                                            ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BD-000000000 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $other_returns["count"] = $data_update->rowCount();
        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos eliminados correctamente!",
                        "message" => "Se ha(n) eliminado ".$other_returns["count"]." registro(s)",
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
                                    "RUTA_SERVICIO" => "DELETE::/eliminar_bonificacion/",
                                    "UBICACION_ARCHIVO" => "cursos.php",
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
                            "title" =>  "No se pudo eliminar la información",
                            "message" => "No se pudo eliminar la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudo eliminar la información",
                            "message" => "No se pudo eliminar la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_eliminar_bonificacion");

//================================= GET BONIFICACION POR ID ==========================
$router->map('GET', "$entidad/bonificacion/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id = $_REQUEST["ID"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id, &$bonificacion)
    {
        $bonificacion = null;

        if(!isset($id) || empty($id))
        {
            $codigo_error = "ERR-000000000 | Falta campo ID";
            $mensaje_error = "El endpoint requiere el campo ID para obtener el registro";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $bonificacion = $database->get("TBL_ELEARNING_CURSOS_BONOS",
                                        [
                                            "[>]TBL_CUSTOM_CURSOS_CLASES" => ["ID_CLASE" => "ID"]
                                        ],
                                        [
                                            "TBL_ELEARNING_CURSOS_BONOS.ID",
                                            "TBL_ELEARNING_CURSOS_BONOS.ID_CLASE",
                                            "TBL_ELEARNING_CURSOS_BONOS.NOMBRE",
                                            "TBL_ELEARNING_CURSOS_BONOS.DESCRIPCION",
                                            "TBL_ELEARNING_CURSOS_BONOS.FECHA_INICIO",
                                            "TBL_ELEARNING_CURSOS_BONOS.HORA_INICIO",
                                            "TBL_ELEARNING_CURSOS_BONOS.FECHA_FIN",
                                            "TBL_ELEARNING_CURSOS_BONOS.HORA_FIN",
                                            "TBL_ELEARNING_CURSOS_BONOS.PUNTOS",
                                            "TBL_ELEARNING_CURSOS_BONOS.ACTIVO",
                                            "TBL_CUSTOM_CURSOS_CLASES.NOMBRE(CLASE_NOMBRE)"
                                        ],
                                        [
                                            "TBL_ELEARNING_CURSOS_BONOS.ID_INSTANCIA" => $INSTANCIA,
                                            "TBL_ELEARNING_CURSOS_BONOS.ARCHIVADO" => 0,
                                            "TBL_ELEARNING_CURSOS_BONOS.ID" => $id
                                        ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
           $codigo_error = "BD-000000000 | ".$error_info[1];
           $mensaje_error = $error_info[2];
           $tipo_error = "CONSULTA SQL";
           return false;
        }

        if($bonificacion)
        {
            $cupones_relacionados = $database->select("TBL_ELEARNING_CURSOS_BONOS_CUPONES",
                [
                    "ID_CUPON"
                ],
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_BONO" => $id,
                    "ARCHIVADO" => 0
                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
               $codigo_error = "BD-000000000 | ".$error_info[1];
               $mensaje_error = $error_info[2];
               $tipo_error = "CONSULTA SQL";
               return false;
            }

            $bonificacion["CUPONES"] = [];
            if($cupones_relacionados)
            {
                foreach($cupones_relacionados as $cupon)
                {
                    $bonificacion["CUPONES"][] = $cupon["ID_CUPON"];
                }
            }
        }

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos obtenidos correctamente!",
                        "message" => "Se han obtenido los datos correctamente",
                        "data" => $bonificacion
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
                                    "RUTA_SERVICIO" => "GET::/bonificacion/",
                                    "UBICACION_ARCHIVO" => "cursos.php",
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
}, $entidad."_get_bonificacion_por_id");

//================================= GET CLASES ==========================
$router->map('GET', "$entidad/clases/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $clases = [];

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, &$clases)
    {
        $clases = $database->select(
            "TBL_CUSTOM_CURSOS_CLASES",
            [
                "[>]TBL_CUSTOM_CURSOS_MODULOS" => ["ID_MODULO" => "ID"]
            ],
            [
                "TBL_CUSTOM_CURSOS_CLASES.ID",
                "TBL_CUSTOM_CURSOS_CLASES.NOMBRE(CLASE_NOMBRE)",
                "TBL_CUSTOM_CURSOS_MODULOS.NOMBRE(MODULO_NOMBRE)"
            ],
            [
                "TBL_CUSTOM_CURSOS_CLASES.ID_INSTANCIA" => $INSTANCIA,
                "TBL_CUSTOM_CURSOS_CLASES.ARCHIVADO" => 0,
                "TBL_CUSTOM_CURSOS_MODULOS.ARCHIVADO" => 0
            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
           $codigo_error = "BD-000000000 | ".$error_info[1];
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
                        "title" => "¡Datos obtenidos correctamente!",
                        "message" => "Se han obtenido los datos correctamente",
                        "clases" => $clases
                    ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "API" => "PUBLICA",
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "STATUS" => "CREADO",
                                    "RUTA_SERVICIO" => "GET::/clases/",
                                    "UBICACION_ARCHIVO" => "elearning.php",
                                    "USUARIO_INCIDENCIA" => $USUARIO ?? 'sys',
                                    "USUARIO_CREACION" => $USUARIO ?? 'sys',
                                    "USUARIO_ACTUALIZACION" => $USUARIO ?? 'sys'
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
}, $entidad."_get_clases");

//================================= GET CUPONES ACTIVOS ==========================
$router->map('GET', "$entidad/cupones_activos/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $cupones = [];

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, &$cupones)
    {
        $cupones = $database->select(
            "TBL_WEBINARS_CUPONES",
            [
                "ID",
                "CUPON",
                "TIPO",
                "VALOR",
                "MINIMO_COMPRA",
                "CONTADOR",
                "LIMITE",
                "ACTIVO"
            ],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ACTIVO" => 1,
                "ORDER" => ["CUPON" => "ASC"]
            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
           $codigo_error = "BD-000000000 | ".$error_info[1];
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
                        "title" => "¡Datos obtenidos correctamente!",
                        "message" => "Se han obtenido los datos correctamente",
                        "data" => $cupones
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
                                    "RUTA_SERVICIO" => "GET::/cupones_activos/",
                                    "UBICACION_ARCHIVO" => "cursos.php",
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
}, $entidad."_get_cupones_activos");

$router->map('GET', "$entidad/configuracion_potenciadores/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, &$valor)
    {
        $configuracion = $database->get(
            "TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA",
            [
                "[>]TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
            ],
            "TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA.VALOR",
            [
                "TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "ACTIVAR_POTENCIADORES",
                "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => 0
            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000000 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $valor = $configuracion !== null ? ($configuracion === '1' || $configuracion === 1 || $configuracion === true) : false;

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos obtenidos correctamente!",
                        "message" => "Se han obtenido los datos correctamente",
                        "data" => ["ACTIVAR_POTENCIADORES" => $valor]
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
                                    "RUTA_SERVICIO" => "GET::/configuracion_potenciadores/",
                                    "UBICACION_ARCHIVO" => "cursos.php",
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
}, $entidad."_get_configuracion_potenciadores");

$router->map('PUT', "$entidad/configuracion_potenciadores/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $columnas_permitidas = ["ACTIVAR_POTENCIADORES"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_objeto = file_get_contents("php://input");
    $update_objeto = json_decode($json_objeto, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$update_objeto, &$columnas_permitidas ,&$other_returns)
    {
        if(!isset($update_objeto["ACTIVAR_POTENCIADORES"]))
        {
            $codigo_error = "ERR-000000000 | Falta campo ACTIVAR_POTENCIADORES";
            $mensaje_error = "El endpoint requiere el campo ACTIVAR_POTENCIADORES para actualizar la configuración";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $keys = array_keys($update_objeto);
        if(array_diff($keys, $columnas_permitidas))
        {
            $codigo_error = "ERR-000000000 | Campo(s) no permitidos en el payload";
            $mensaje_error = "Se encontraron campos que no existen o no se permite actualizarlos";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            $other_returns["diff"] = array_diff($keys, $columnas_permitidas);
            return false;
        }

        $valor = $update_objeto["ACTIVAR_POTENCIADORES"] ? '1' : '0';

        $id_catalogo = $database->get(
            "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES",
            "ID",
            [
                "CLAVE" => "ACTIVAR_POTENCIADORES",
                "ARCHIVADO" => 0
            ]
        );

        if(!$id_catalogo)
        {
            $codigo_error = "ERR-000000000 | Variable no encontrada";
            $mensaje_error = "No existe la variable ACTIVAR_POTENCIADORES en el catálogo";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $existe = $database->has("TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "CLAVE" => $id_catalogo
                                    ]
        );

        if($existe)
        {
            $data_update = $database->update("TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA",
                                                [
                                                    "VALOR" => $valor
                                                ],
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "CLAVE" => $id_catalogo
                                                ]
            );
        }
        else
        {
            $data_insert = $database->insert("TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "CLAVE" => $id_catalogo,
                                                    "VALOR" => $valor
                                                ]
            );
        }

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000000 | ". $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $other_returns["count"] = isset($data_update) ? $data_update->rowCount() : 1;
        $other_returns["updated"] = ["ACTIVAR_POTENCIADORES" => $valor === '1'];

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
                                    "RUTA_SERVICIO" => "PUT::/configuracion_potenciadores/",
                                    "UBICACION_ARCHIVO" => "cursos.php",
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
}, $entidad."_update_configuracion_potenciadores");

$router->map('GET', "$entidad/potenciadores_clases/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, &$valor)
    {
        $configuracion = $database->get(
            "TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA",
            [
                "[>]TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
            ],
            "TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA.VALOR",
            [
                "TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "POTENCIADORES_CLASES",
                "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => 0
            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000000 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if($configuracion !== null)
        {
            $valor = json_decode($configuracion, true);
            if(json_last_error() !== JSON_ERROR_NONE)
            {
                $valor = ["clases" => []];
            }
        }
        else
        {
            $valor = ["clases" => []];
        }

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos obtenidos correctamente!",
                        "message" => "Se han obtenido los datos correctamente",
                        "data" => $valor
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
                                    "RUTA_SERVICIO" => "GET::/potenciadores_clases/",
                                    "UBICACION_ARCHIVO" => "cursos.php",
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
}, $entidad."_get_potenciadores_clases");

$router->map('PUT', "$entidad/potenciadores_clases/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_objeto = file_get_contents("php://input");
    $update_objeto = json_decode($json_objeto, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$update_objeto, &$other_returns)
    {
        if(!isset($update_objeto["clases"]) || !is_array($update_objeto["clases"]))
        {
            $codigo_error = "ERR-000000000 | Campo clases inválido";
            $mensaje_error = "El endpoint requiere el campo clases como un array";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $id_catalogo = $database->get(
            "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES",
            "ID",
            [
                "CLAVE" => "POTENCIADORES_CLASES",
                "ARCHIVADO" => 0
            ]
        );

        if(!$id_catalogo)
        {
            $codigo_error = "ERR-000000000 | Variable no encontrada";
            $mensaje_error = "No existe la variable POTENCIADORES_CLASES en el catálogo";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $valor_json = json_encode($update_objeto);
        if(json_last_error() !== JSON_ERROR_NONE)
        {
            $codigo_error = "ERR-000000000 | JSON inválido";
            $mensaje_error = "Error al codificar el JSON: " . json_last_error_msg();
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $existe = $database->has("TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "CLAVE" => $id_catalogo
                                    ]
        );

        if($existe)
        {
            $data_update = $database->update("TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA",
                                                [
                                                    "VALOR" => $valor_json
                                                ],
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "CLAVE" => $id_catalogo
                                                ]
            );
        }
        else
        {
            $data_insert = $database->insert("TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "CLAVE" => $id_catalogo,
                                                    "VALOR" => $valor_json
                                                ]
            );
        }

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000000 | ". $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $other_returns["count"] = isset($data_update) ? $data_update->rowCount() : 1;
        $other_returns["updated"] = $update_objeto;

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
                                    "RUTA_SERVICIO" => "PUT::/potenciadores_clases/",
                                    "UBICACION_ARCHIVO" => "cursos.php",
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
}, $entidad."_update_potenciadores_clases");

?>