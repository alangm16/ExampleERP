<?php

// =============== RUTA DE SERVICIOS ==================

$entidad = "private/webinars";

// ================ GET ALL CURSOS ================= 
	$get_webinars_cursos = new GetDBOperation("TBL_WEBINARS_CURSOS");
	$get_webinars_cursos->columns = ["ID", "IMAGEN", "NOMBRE", "DESCRIPCION_CORTA", "DURACION", "ACTIVO", "PLAZOS", "ID_CATEGORIA"];
	$get_webinars_cursos->where = ["ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/cursos/", function(){
		global $get_webinars_cursos;
		$response = $get_webinars_cursos->execute();
		print_r(json_encode($response));
	}, $entidad."get_webinars_cursos");


// ================ GET ALL CURSOS EN LINEA NO ARCHIVADOS ================= 
$get_webinars_cursos_en_linea = new GetDBOperation("TBL_CUSTOM_CURSOS");
$get_webinars_cursos_en_linea->columns = ["ID", "IMAGEN", "NOMBRE", "DESCRIPCION","DURACION", "ACTIVO"];
$get_webinars_cursos_en_linea->where = 	[
									"AND" => [
										"ID_INSTANCIA" => $INSTANCIA,
										"ARCHIVADO" => 0
									],
									"ORDER" => [
										"ID" => "DESC"
									]
								];

$router->map('GET', "$entidad/cursos-en-linea/no-archivados/", function(){
	global $get_webinars_cursos_en_linea, $database, $INSTANCIA;
	$response_cursos = $get_webinars_cursos_en_linea->execute();

	if(!isset($_REQUEST["id"])) {
		foreach($response_cursos['data'] as &$elemento) {
			$elemento['AGREGADO'] = false;
		}
		unset($elemento);
	} else {
		$cursos_auto = $database->select("TBL_WEBINARS_CURSOS_INSCRIPCION_AUTOMATICA", 
		["ID", "ID_WEBINAR", "ID_CUSTOM_CURSO"], 
		["ID_INSTANCIA"=>$INSTANCIA,"ID_WEBINAR"=>$_REQUEST["id"], "ARCHIVADO"=>0]);

		foreach($response_cursos['data'] as &$elemento) {
			$elemento['AGREGADO'] = false;
			foreach($cursos_auto as $elemento2) {
				if($elemento["ID"] === $elemento2["ID_CUSTOM_CURSO"]) {
					$elemento['AGREGADO'] = true;
					break;
				}
			}
		}
		unset($elemento);
	}

	print_r(json_encode($response_cursos));
}, $entidad."get_cursos_en_linea_no_archivados");

// ================  GET USUARIOS ACTIVADOS DE ALGUN CURSO ================= 

$router->map('GET', "$entidad/usuarios-alta/", function () 
{
    global $database, $INSTANCIA;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    $data = [];

    $respuesta = $database->action(function ($database) use (&$INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$data) 
	{
        $where = [
					"TBL_WEBSITE_USUARIOS_PUBLICOS.ID_INSTANCIA" => $INSTANCIA,
					"TBL_WEBINARS_PAGO.ID_INSTANCIA" => $INSTANCIA,
					"TBL_WEBINARS_PAGO.ARCHIVADO" => 0,
					"TBL_WEBINARS_PAGO.STATUS" => ["pagada", "pagado"]
				];

        $data = $database->select("TBL_WEBSITE_USUARIOS_PUBLICOS",
								[
									"[><]TBL_WEBINARS_USUARIOS" => ["ID" => "ID_USUARIO_PUBLICO"],
									"[><]TBL_WEBINARS_PAGO" => ["TBL_WEBINARS_USUARIOS.ID" => "ID_USUARIO"]
								],
								"*",
								$where
        );

        $error_info = $database->error();
        if ($error_info[2]) 
		{
            $codigo_error = "BDC-000011 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

    }, true);

    if(!$mensaje_error)
	{
        $response = [
						"response" => "success",
						"title" => "¡Usuarios de alta encontrados!",
						"data" => $data,
						"total" => count($data)
					];
    }
	else
	{
        $response = [
						"response" => "error",
						"title" => "Error al obtener los usuarios de alta",
						"message" => "No se pudo concretar la búsqueda de los usuarios debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envíe una captura del error </strong>"
					];
    }

    print_r(json_encode($response));
}, $entidad . "_get_usuarios_alta");

// ================  GET USUARIOS DESACTIVADOS DE ALGUN CURSO ================= 

$router->map('GET', "$entidad/usuarios-baja/", function () 
{
    global $database, $INSTANCIA;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    $data = [];

    $respuesta = $database->action(function ($database) use (&$INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$data) 
	{
        $where = [
					"TBL_WEBSITE_USUARIOS_PUBLICOS.ID_INSTANCIA" => $INSTANCIA,
					"TBL_WEBINARS_PAGO.ID_INSTANCIA" => $INSTANCIA,
					"TBL_WEBINARS_PAGO.ARCHIVADO" => 1,
					"TBL_WEBINARS_PAGO.STATUS" => ["pagada", "pagado"]
				];

        $data = $database->select("TBL_WEBSITE_USUARIOS_PUBLICOS",
								[
									"[><]TBL_WEBINARS_USUARIOS" => ["ID" => "ID_USUARIO_PUBLICO"],
									"[><]TBL_WEBINARS_PAGO" => ["TBL_WEBINARS_USUARIOS.ID" => "ID_USUARIO"]
								],
								"*",
								$where
        );

        $error_info = $database->error();
        if($error_info[2])
		{
            $codigo_error = "BDC-000011 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
    }, true);

    if(!$mensaje_error)
	{
        $response = [
						"response" => "success",
						"title" => "¡Usuarios dados de baja encontrados!",
						"data" => $data,
						"total" => count($data)
					];
    }
	else
	{
        $response = [
						"response" => "error",
						"title" => "Error al obtener los usuarios dados de baja",
						"message" => "No se pudo concretar la búsqueda de los usuarios debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envíe una captura del error </strong>"
					];
    }

    print_r(json_encode($response));
}, $entidad . "_get_usuarios_baja");

// ================  UPDATE DESACTIVAR USUARIOS POR CUPÓN ================= 

$router->map('PUT', "$entidad/usuarios-baja-alta-cupon/", function () 
{
    global $database, $INSTANCIA;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
	$cupon = isset($_REQUEST["CUPON"]) ? $_REQUEST["CUPON"] : null;
	$alumnos = [];

    $respuesta = $database->action(function ($database) use (&$INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$data, &$cupon, &$alumnos) 
	{
		if ($_REQUEST["ACCION"] != 1 && $_REQUEST["ACCION"] != 0)
		{
			$mensaje_error = "Error de argumentos. Acción inválida";
			return false;
		}
		$alumnos = $database->select("TBL_WEBINARS_PAGO",
							"ID_USUARIO",
							[
								"CUPON[~]" => $cupon,
								"ID_INSTANCIA" => $INSTANCIA,
							]
						);
		$alumnos = array_unique($alumnos);
		foreach ($alumnos as $alumno) {
			$database->update("TBL_WEBINARS_PAGO",
							[
								"ARCHIVADO" => $_REQUEST["ACCION"]
							],
							[
								"ID_USUARIO" => $alumno
							]
						);
			$id_usuario_público = $database->get("TBL_WEBINARS_USUARIOS",
							"ID_USUARIO_PUBLICO",
							[
								"ID_USUARIO" => $alumno
							]);
			$database->update("TBL_WEBSITE_USUARIOS_PUBLICOS",
							[
								"ACTIVO" => $_REQUEST["ACCION"]
							],
							[
								"ID" => $id_usuario_público
							]
						);
			/* $database->update("TBL_WEBINARS_USUARIOS",
							[
								"ARCHIVADO" => 1
							],
							[
								"ID" => $alumno
							]
						); */	
		}

        $error_info = $database->error();
        if($error_info[2])
		{
            $codigo_error = "BDC-000011 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
		else {
			return true;
		}
    }, true);
	if($respuesta){
		$response["response"] = "success";
		$response["message"] = "Los datos han sido actualizados correctamente";
		$response["ids_afectadas"] = json_encode($alumnos);
	}
	else {
		$response["response"] = "error";
		$response["title"] = "Hubo un problema al intentar acutalizar los datos.";
		$response["message"] = "Error al actualizar los datos del usuario. CODIGO: ".$codigo_error." MENSAJE: ".$mensaje_error;
		//$response["last"] = $database->last();
	}
    print_r(json_encode($response));
}, $entidad . "_put_usuarios_baja_alta_cupon");

  // ===============  GET SINGLE USUARIO ==================

  $get_single_usuario_publico = new GetDBOperation("TBL_WEBINARS_USUARIOS");
  $get_single_usuario_publico->columns = ["ID","ID_USUARIO_PUBLICO" ,"NOMBRE", "APELLIDO", "EMAIL", "TELEFONO", "FECHA_NACIMIENTO"];
  $get_single_usuario_publico->where = ["ID_USUARIO_PUBLICO"=>$_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA];
  $router->map( 'GET', "$entidad/usuario/", function(){
    global $get_single_usuario_publico;
    $response = $get_single_usuario_publico->execute();
    print_r(json_encode($response)); 
  }, $entidad."get_single_usuario_publico");

  // ===================== UPDATE USUARIO ========================
  $router->map('PUT', "$entidad/editar-usuario/", function(){
	global $database, $INSTANCIA;

	$json = file_get_contents('php://input');
	$edit_user = json_decode($json);
	$response = [];
	$mensaje_error = "";
	$codigo_error = "";

	$respuesta = $database->action(function ($database) use (&$edit_user, $mensaje_error, $codigo_error, $INSTANCIA){

		$database->update("TBL_WEBINARS_USUARIOS",
							[
								"NOMBRE" => $edit_user->NOMBRE,
								"APELLIDO" => $edit_user->APELLIDO,
								"EMAIL" => $edit_user->EMAIL,
								"TELEFONO" => $edit_user->TELEFONO,
								"FECHA_NACIMIENTO" => $edit_user->FECHA_NACIMIENTO
							],
							[
								"ID_INSTANCIA" => $INSTANCIA,
								"ID_USUARIO_PUBLICO" => $edit_user->ID_USUARIO_PUBLICO
							]
						);

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

		$database->update("TBL_WEBSITE_USUARIOS_PUBLICOS",
							[
								"NOMBRE" => $edit_user->NOMBRE,
								"APELLIDOS" => $edit_user->APELLIDO,
								"EMAIL" => $edit_user->EMAIL,
								"TELEFONO" => $edit_user->TELEFONO
							],
							[
								"ID" => $edit_user->ID_USUARIO_PUBLICO,
								"ID_INSTANCIA" => $INSTANCIA,
								"ACTIVO" => 1
							]
						);

		$error_info = $database->error();
		if ($error_info[2])
		{
		$codigo_error = $error_info[1];
		$mensaje_error = $error_info[2];
		return false;
		}

		$creditos_extra = $database->get("TBL_WEBINARS_CREDITOS_EXTRA", "ID", [
            "ID_USUARIO" => $edit_user->ID_USUARIO
        ]);

        if ($creditos_extra) {
            $database->update("TBL_WEBINARS_CREDITOS_EXTRA", 
									[
										"CREDITOS_EXTRA" => $edit_user->CREDITOS_EXTRA,
										"USUARIO_ACTUALIZACION" => $edit_user->ID_USUARIO, 
										"FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
									], 
									[
										"ID_USUARIO" => $edit_user->ID_USUARIO
									]
								);
        } 
		else {
            $database->insert("TBL_WEBINARS_CREDITOS_EXTRA", 
									[
										"ID_USUARIO" => $edit_user->ID_USUARIO,
										"CREDITOS_EXTRA" => $edit_user->CREDITOS_EXTRA,
										"USUARIO_CREACION" => $edit_user->ID_USUARIO,
										"USUARIO_ACTUALIZACION" => $edit_user->ID_USUARIO,
										"FECHA_CREACION" => date("Y-m-d H:i:s"),
										"FECHA_ACTUALIZACION" => date("Y-m-d H:i:s"),
										"ARCHIVADO" => 0
									]
								);
        }

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

		return true;
	}, true);

	if($respuesta){
		$response["response"] = "success";
		$response["message"] = "Los datos han sido actualizados correctamente";
		$response["data"] = $edit_user;
	}
	else {
		$response["response"] = "error";
		$response["title"] = "Hubo un problema al intentar acutalizar los datos.";
		$response["message"] = "Error al actualizar los datos del usuario. CODIGO: ".$codigo_error." MENSAJE: ".$mensaje_error;
		//$response["last"] = $database->last();
	}

	print_r(json_encode($response));

  }, $entidad."_update_usuario_publico");

  /*// ===============  GET SALDOS CURSO BY USER ==================
  $router->map( 'GET', "$entidad/saldos/user/", function(){
    global $database, $INSTANCIA;
    $response = [	"response" => "success", 
					"message" => "datos obtenidos"];
    
	$id = filter_input(INPUT_GET, "id", FILTER_SANITIZE_NUMBER_INT);

	
    $saldos = $database->select("TBL_WEBINARS_SALDOS",
	[
		"[>]TBL_WEBINARS_USUARIOS" => ["ID_USUARIO" => "ID"],
		"[>]TBL_WEBINARS_CURSOS_DETALLES" => ["ID_WEBINAR" => "ID"],
		"[>]TBL_WEBINARS_CURSOS" => ["TBL_WEBINARS_CURSOS_DETALLES.ID_WEBINAR" => "ID"],
	],
	[
		"TBL_WEBINARS_SALDOS.ID",
		"TBL_WEBINARS_USUARIOS.ID_USUARIO_PUBLICO",
		"TBL_WEBINARS_SALDOS.SALDO_TOTAL",
		"TBL_WEBINARS_SALDOS.SALDO_INICIAL",
		"TBL_WEBINARS_CURSOS_DETALLES.ID_WEBINAR",
		"TBL_WEBINARS_CURSOS.NOMBRE",
		"TBL_WEBINARS_SALDOS.FECHA_ACTUALIZACION"
									
	],
	[
		"AND" =>[
		"TBL_WEBINARS_USUARIOS.ID_USUARIO_PUBLICO" => "$id",
				]
	]);
    $response["data"] = $saldos;
    print_r(json_encode($response));

  }, $entidad."get_saldos_cursos_user");*/

// ================ GET ALL DETALLES CURSOS PARA UN USUARIO =================
$router->map( 'GET', "$entidad/cursos/usuario/", function(){
	global $database, $INSTANCIA;
	$response 	= 	array("response"=>"success");
	$data = $database->select(
		"TBL_WEBINARS_PAGO",
		[
			"[><]TBL_WEBINARS_CURSOS_DETALLES" => ["ID_WEBINAR" => "ID"],
			"[><]TBL_WEBINARS_CURSOS" => ["TBL_WEBINARS_CURSOS_DETALLES.ID_WEBINAR" => "ID"],
			"[><]TBL_WEBINARS_USUARIOS" => ["TBL_WEBINARS_PAGO.ID_USUARIO" => "ID"],
		],
		[
			"TBL_WEBINARS_CURSOS.ID",
			"TBL_WEBINARS_CURSOS.NOMBRE",
			"TBL_WEBINARS_CURSOS_DETALLES.DESCRIPCION",
			"TBL_WEBINARS_CURSOS_DETALLES.FECHA_INICIO",
			"TBL_WEBINARS_CURSOS_DETALLES.FECHA_FINAL",
			"TBL_WEBINARS_CURSOS.IMAGEN",
			"TBL_WEBINARS_CURSOS.PERMALINK",
			//"TBL_WEBINARS_CURSOS_DETALLES.ID (ID_FECHA)",
			"TBL_WEBINARS_CURSOS.ETIQUETAS"
		],
		[
			"AND"=>[
				"TBL_WEBINARS_USUARIOS.ID_USUARIO_PUBLICO" => $_REQUEST["id"],
				//"TBL_WEBINARS_PAGO.ID_USUARIO"=>$_REQUEST["id"],
				"TBL_WEBINARS_PAGO.ID_INSTANCIA" => $INSTANCIA,
				"TBL_WEBINARS_PAGO.ARCHIVADO" => 0,
				"STATUS" => ["pagada", "pagado"],
				"TBL_WEBINARS_CURSOS_DETALLES.ELIMINADO" => 0,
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
					"DESCRIPCION"=>$value[DESCRIPCION],
					"FECHA_INICIO"=>$value[FECHA_INICIO],
					"FECHA_FINAL"=>$value[FECHA_FINAL],
					"IMAGEN"=>$value[IMAGEN],
					"PERMALINK"=>$value[PERMALINK],
					"ETIQUETAS"=>$value[ETIQUETAS]
				]
			);

	}
	$response["data"] = $cursos;
	print_r(json_encode($response));
}, $entidad."_get_webinars_cursos_usuario");

$router->map( 'GET', "$entidad/cursos/usuario2/", function(){
    global $database, $INSTANCIA;
    $response = array("response" => "success");
    $data = $database->select(
        "TBL_WEBINARS_PAGO",
        [
            "[><]TBL_WEBINARS_CURSOS_DETALLES" => ["ID_WEBINAR" => "ID"],
            "[><]TBL_WEBINARS_CURSOS" => ["TBL_WEBINARS_CURSOS_DETALLES.ID_WEBINAR" => "ID"],
            "[><]TBL_WEBINARS_USUARIOS" => ["TBL_WEBINARS_PAGO.ID_USUARIO" => "ID"],
        ],
        [
            "TBL_WEBINARS_CURSOS.ID(ID_CURSO)",
            "TBL_WEBINARS_CURSOS_DETALLES.ID(ID_DETALLE)",
            "TBL_WEBINARS_CURSOS.NOMBRE(NOMBRE)",
            "TBL_WEBINARS_CURSOS_DETALLES.DESCRIPCION(DESCRIPCION)",
            "TBL_WEBINARS_CURSOS_DETALLES.FECHA_INICIO(FECHA_INICIO)",
            "TBL_WEBINARS_CURSOS_DETALLES.FECHA_FINAL(FECHA_FINAL)",
            "TBL_WEBINARS_CURSOS.IMAGEN(IMAGEN)",
            "TBL_WEBINARS_CURSOS.PERMALINK(PERMALINK)",
			"TBL_WEBINARS_PAGO.ARCHIVADO(ARCHIVADO)",
            "TBL_WEBINARS_CURSOS.ETIQUETAS(ETIQUETAS)"
        ],
        [
            "AND"=>[
                "TBL_WEBINARS_USUARIOS.ID_USUARIO_PUBLICO" => $_REQUEST["id"],
                "TBL_WEBINARS_PAGO.ID_INSTANCIA" => $INSTANCIA,
                //"TBL_WEBINARS_PAGO.ARCHIVADO" => 0,
                "STATUS" => ["pagada", "pagado"],
                "TBL_WEBINARS_CURSOS_DETALLES.ELIMINADO" => 0,
            ]
        ]
    );

    $cursos=[];
foreach ($data as $key => $value) {
    array_push(
        $cursos,
        [
            "ID" => $value['ID_CURSO'], // Agregar el ID de TBL_WEBINARS_CURSOS
            "ID_DETALLE" => $value['ID_DETALLE'], // Agregar el ID de TBL_WEBINARS_CURSOS_DETALLES
            "NOMBRE" => $value['NOMBRE'],
            "DESCRIPCION" => $value['DESCRIPCION'],
            "FECHA_INICIO" => $value['FECHA_INICIO'],
            "FECHA_FINAL" => $value['FECHA_FINAL'],
            "IMAGEN" => $value['IMAGEN'],
            "PERMALINK" => $value['PERMALINK'],
			"ARCHIVADO" => $value['ARCHIVADO'],
            "ETIQUETAS" => $value['ETIQUETAS']
        ]
    );
}

    $response["data"] = $cursos;
    print_r(json_encode($response));
}, $entidad."_get_webinars_cursos_usuario2");

  
// ================ GET ALL CURSOS(WEBINARS) NO ARCHIVADOS ================= 
// $get_webinars_cursos_no_borrados = new GetDBOperation("TBL_WEBINARS_CURSOS");
// $get_webinars_cursos_no_borrados->columns = ["ID", "IMAGEN", "NOMBRE", "DESCRIPCION_CORTA", "DURACION", "ACTIVO", "PLAZOS", "ID_CATEGORIA"];
// $get_webinars_cursos_no_borrados->where = ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO"=> 0];
// $router->map( 'GET', "$entidad/cursos/no_borrados/", function(){
// 	global $get_webinars_cursos_no_borrados;
// 	$response = $get_webinars_cursos_no_borrados->execute();
// 	print_r(json_encode($response));
// }, $entidad."get_webinars_cursos_no_borrados");

$router->map('GET', "$entidad/cursos/no_borrados/", function(){
	global $database, $USUARIO, $INSTANCIA;

	$get_webinars_cursos_no_borrados = $database->select("TBL_WEBINARS_CURSOS",
		[
			"ID",
			"IMAGEN",
			"NOMBRE",
			"DESCRIPCION_CORTA",
			"DURACION",
			"ACTIVO",
			"PLAZOS",
			"ID_CATEGORIA"
		],
		[
			"AND" => [
				"ID_INSTANCIA" => $INSTANCIA,
				"ARCHIVADO"=> 0
			],
			"ORDER" => [
				"ID" => "DESC"
			]

		]
	);

	$error_info = $database->error();
        if ($error_info[2])
        {
            $response["CODIGO_ERROR"] = $error_info[1];
            $response["MENSAJE_ERROR"] = $error_info[2];
        }
        else{
            $response = $get_webinars_cursos_no_borrados;
        }
        print_r(json_encode($response));
		
}, $entidad."get_webinars_cursos_no_borrados");

// ================ DELETE WEBINAR ================= 
$delete_webinars_curso = new UpdateDBOperation("TBL_WEBINARS_CURSOS", ["ARCHIVADO"], "ID");
$router->map( 'PUT', "$entidad/curso/webinar_eliminar/", function(){
	global $delete_webinars_curso, $database;
	$response = $delete_webinars_curso->execute();
	print_r(json_encode($response));
}, $entidad."delete_webinars_curso");

// ================ GET SINGLE CURSO ================= 
	$get_webinars_curso = new GetByDBOperation("TBL_WEBINARS_CURSOS");
	$get_webinars_curso->columns = ["ID", "IMAGEN", "NOMBRE", "DESCRIPCION_CORTA", "DESCRIPCION_LARGA", "PERMALINK", "LINK_WHATSAPP","VIDEO","DOCENTE", "LINK_ZOOM", "MANUAL_PDF", "PRESENTACION_PDF", "VALIDO_CERTIFICACION", "ETIQUETAS", "DURACION","LINK_VIDEO","ID_CATEGORIA","BROCHURE_PDF","PARA_QUIEN","PORQUE_TOMARLO","QUE_APRENDERAS","REQUISITOS", "CREDITOS", "FECHA_INICIO","HORA_INICIO","FECHA_FIN","HORA_FIN","ACTIVO","FORMULARIO_CUSTOM", "ES_PRIVADO", "MODALIDAD_ASISTENCIA","PLAZOS","PAGO_USD","PAGO_MXN","PLAZO_USD_UNO","PLAZO_MXN_UNO","PLAZO_USD_DOS","PLAZO_MXN_DOS", "COMPRA_FECHA_VENCIDA"];
	$get_webinars_curso->where = ["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/curso/", function(){
		global $get_webinars_curso;
		$response = $get_webinars_curso->execute();
		print_r(json_encode($response));
	}, $entidad."_get_webinars_curso");

// ================ INSERT CURSO ================= 
	$router->map( 'POST', "$entidad/curso/", function(){
		global $database, $INSTANCIA;
		$response =	array(); 
		$json =	file_get_contents("php://input"); 
		$webinar =	json_decode($json); 
		$errores = [];

		$cursos_id = $webinar->CURSOS;
		$webinar->ID_INSTANCIA = $INSTANCIA;
		unset($webinar->CURSOS);
		if(isset($webinar->PORCENTAJE_DESCUENTO))
		{
			unset($webinar->PORCENTAJE_DESCUENTO);
		}

		$database->insert("TBL_WEBINARS_CURSOS", (array)$webinar);
		
		if ($database->error()[2]) { //error en db
			array_push($errores, ["line" => 1, "db_message"=>$database->error()[2]]);
			$response["response"]	=	"error";
			$response["message"]	=	"No se insertaron registros";
			$response["errors"]		=	$errores;
			print_r(json_encode($response));
			return;
		}
		
		$webinar_id = $database->id();
		//Insertar todos los cursos
		if(count($cursos_id) > 0) {
			$cursos_auto_data = array();
			foreach($cursos_id as $id){
				$nuevo_curso_auto = [
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_WEBINAR" => $webinar_id,
					"ID_CUSTOM_CURSO" => $id
				];

				array_push($cursos_auto_data, $nuevo_curso_auto);
			}
			$database->insert("TBL_WEBINARS_CURSOS_INSCRIPCION_AUTOMATICA", $cursos_auto_data);
		}

		if ($database->error()[2]) { //error en db
			array_push($errores, ["line" => 1, "db_message"=>$database->error()[2]]);
			$response["response"]	=	"error";
			$response["message"]	=	"No se insertaron los cursos automáticos correctamente";
			$response["errors"]		=	$errores;
			print_r(json_encode($response));
			return;
		}

		$response["response"]	=	"success";
		$response["message"]	=	"Registros insertado correctamente";
		$response["data"]	=	$webinar;
		$response["id"]	=	$webinar_id;

		print_r(json_encode($response));
	}, $entidad."_insert_webinars_curso");

// ==================== UPDATE CURSO =================
	$router->map('PUT', "$entidad/curso/", function () {
		global $database, $INSTANCIA, $USUARIO;

		$codigo_error = "";
		$mensaje_error = "";
		$tipo_error = "";

		$json = file_get_contents("php://input");
		$object = json_decode($json);
		$edit_data = $object->edit_data;
		if(isset($edit_data->PORCENTAJE_DESCUENTO))
		{
			unset($edit_data->PORCENTAJE_DESCUENTO);
		}
		$edit_cursos = $object->cursos_edit;

		$respuesta = $database->action(function ($database) use (&$INSTANCIA, &$USUARIO, &$codigo_error, &$mensaje_error, &$tipo_error, &$edit_data, &$edit_cursos) {

			// Actualizar información del curso principal
			$database->update("TBL_WEBINARS_CURSOS", (array)$edit_data, ["ID" => $edit_data->ID]);

			$error_info = $database->error();
			if ($error_info[2]) {
				$codigo_error = "BDC-000013 | " . $error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

			// Obtener los cursos actualmente inscritos automáticamente
			$cursos_auto_db = $database->select("TBL_WEBINARS_CURSOS_INSCRIPCION_AUTOMATICA",
				["ID", "ID_WEBINAR", "ID_CUSTOM_CURSO", "ARCHIVADO", "ACTIVO"],
				["ID_INSTANCIA" => $INSTANCIA, "ID_WEBINAR" => $edit_data->ID]
			);

			$error_info = $database->error();
			if ($error_info[2]) {
				$codigo_error = "BDC-000013 | " . $error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

			$cursos_agregar = [];
			$cursos_archivar = [];
			$cursos_desarchivar = [];

			foreach ($edit_cursos as $curso_input) {
				$curso_existe = false;

				foreach ($cursos_auto_db as $curso_db) {
					if ($curso_input->ID === $curso_db["ID_CUSTOM_CURSO"]) {
						$curso_existe = true;

						if ($curso_input->AGREGADO && $curso_db["ARCHIVADO"] == 1) {
							$cursos_desarchivar[] = $curso_input->ID;
						} elseif (!$curso_input->AGREGADO && $curso_db["ARCHIVADO"] == 0) {
							$cursos_archivar[] = $curso_input->ID;
						}
						break;
					}
				}

				if (!$curso_existe && $curso_input->AGREGADO) {
					$cursos_agregar[] = [
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_WEBINAR" => $edit_data->ID,
						"ID_CUSTOM_CURSO" => $curso_input->ID,
						"ARCHIVADO" => 0,
						"ACTIVO" => 1
					];
				}
			}

			if (!empty($cursos_agregar)) {
				$database->insert("TBL_WEBINARS_CURSOS_INSCRIPCION_AUTOMATICA", $cursos_agregar);
			}

			if (!empty($cursos_archivar)) {
				$database->update("TBL_WEBINARS_CURSOS_INSCRIPCION_AUTOMATICA",
					["ARCHIVADO" => 1, "ACTIVO" => 0],
					["ID_INSTANCIA" => $INSTANCIA, "ID_WEBINAR" => $edit_data->ID, "ID_CUSTOM_CURSO" => $cursos_archivar]
				);
			}

			if (!empty($cursos_desarchivar)) {
				$database->update("TBL_WEBINARS_CURSOS_INSCRIPCION_AUTOMATICA",
					["ARCHIVADO" => 0, "ACTIVO" => 1],
					["ID_INSTANCIA" => $INSTANCIA, "ID_WEBINAR" => $edit_data->ID, "ID_CUSTOM_CURSO" => $cursos_desarchivar]
				);
			}

			// Proceso de archivado
			foreach ($cursos_archivar as $cursoID) {
				// Verificar si el curso está activo en otro webinar para el mismo usuario
				$usuarios_inscritos = $database->select("TBL_WEBINARS_PAGO", "ID_USUARIO",
					[
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_CURSO" => $cursoID,
						"ARCHIVADO" => 0,  // Solo pagos activos
					]
				);

				$error_info = $database->error();
				if($error_info[2]) {
					$codigo_error = "BDC-000013 | " . $error_info[1];
					$mensaje_error = $error_info[2];
					$tipo_error = "CONSULTA SQL";
					return false;
				}

				// Revisamos si el curso está activo en otro webinar para el mismo usuario
				foreach ($usuarios_inscritos as $usuarioID) {

					
					// Verificar si el curso está activo en otro webinar 
					/*echo "<pre>USUARIO CON ID: ";
					print_r($usuarioID);  
					echo "</pre>";*/

					$activo_en_otro = $database->select(
						"TBL_WEBINARS_CURSOS_INSCRIPCION_AUTOMATICA", "ID_WEBINAR",
						[
							"ID_INSTANCIA" => $INSTANCIA,
							"ID_CUSTOM_CURSO" => $cursoID,
							"ARCHIVADO" => 0,  // Solo pagos activos
							"ACTIVO" => 1,
							"ID_WEBINAR[!]" => $edit_data->ID  // No considerar el webinar que estamos editando
						]
					);

					$error_info = $database->error();
					if($error_info[2]) {
						$codigo_error = "BDC-000030 | " . $error_info[1];
						$mensaje_error = $error_info[2];
						$tipo_error = "CONSULTA SQL";
						return false;
					}

					// Ya sabemos que otro curso lo tiene activo
					if ($activo_en_otro) {

						/*echo "<pre>Id webinars donde tambien esta activo: ";
						print_r($activo_en_otro);  // Muestra los detalles obtenidos de TBL_WEBINARS_CURSOS_DETALLES
						echo "</pre>";*/

						$sql = "
								SELECT
									wc.ID_WEBINAR
								FROM
									TBL_WEBINARS_PAGO wp
								INNER JOIN
									TBL_WEBINARS_CURSOS_DETALLES wc
								ON
									wp.ID_WEBINAR = wc.ID
								WHERE
									wp.ID_INSTANCIA = :instancia
									AND wp.ARCHIVADO = 0
									AND wp.ID_USUARIO = :usuarioID
							";

							$params = [
								":instancia" => $INSTANCIA, 
								":usuarioID" => $usuarioID  
							];

							$webinars_detalles = $database->query($sql, $params)->fetchAll();

						
						
						$error_info = $database->error();
						if($error_info[2]) {
							$codigo_error = "BDC-000031 | " . $error_info[1];
							$mensaje_error = $error_info[2];
							$tipo_error = "CONSULTA SQL";
							return false;
						}

						
						// Obtener solo los ID_WEBINAR de los detalles de los webinars donde el usuario está inscrito
						$webinars_detalles_ids = array_column($webinars_detalles, "ID_WEBINAR");

						/*echo "<pre>webinars donde el usu: ";
						print_r($webinars_detalles_ids);  // Muestra los detalles obtenidos de TBL_WEBINARS_CURSOS_DETALLES
						echo "</pre>";*/

						$activo_en_otro = array_map('intval', $activo_en_otro);  // Aseguramos que todos sean enteros
						$webinars_detalles_ids = array_map('intval', $webinars_detalles_ids);  // Aseguramos que todos sean enteros

						// Comparar ambos arrays y encontrar las coincidencias
						$coincidencias = array_intersect($activo_en_otro, $webinars_detalles_ids);

						/*echo "<pre>coincidencias: ";
						print_r($coincidencias); 
						echo "</pre>";*/


						// Si no hay coincidencias, podemos archivar el curso para este usuario
						if (empty($coincidencias)) {
							// El curso no está activo en ningún webinar en el que el usuario esté inscrito, así que lo podemos archivar
							/*echo "<pre>curso a archivar: ";
							print_r($cursoID);  
							echo "</pre>";*/
							$database->update("TBL_WEBINARS_PAGO", ["ARCHIVADO" => 1],
								[
									"ID_INSTANCIA" => $INSTANCIA,
									"ID_CURSO" => $cursoID,
									"ID_USUARIO" => $usuarioID,
									"ARCHIVADO" => 0,
								]
							);
							$error_info = $database->error();
							if ($error_info[2]) {
								$codigo_error = "BDC-000032 | " . $error_info[1];
								$mensaje_error = $error_info[2];
								$tipo_error = "CONSULTA SQL";
								return false;
							}
						} else {
							// Si hay coincidencias, significa que el curso sigue activo en algún webinar donde el usuario está inscrito, no lo archivamos
							continue;  // Pasamos al siguiente usuario
						}

					}
					
					else{
						$database->update("TBL_WEBINARS_PAGO", ["ARCHIVADO" => 1],
							[
								"ID_INSTANCIA" => $INSTANCIA,
								"ID_CURSO" => $cursoID,
								"ARCHIVADO" => 0,
							]
						);

						$error_info = $database->error();
						if($error_info[2]) {
							$codigo_error = "BDC-000033 | " . $error_info[1];
							$mensaje_error = $error_info[2];
							$tipo_error = "CONSULTA SQL";
							return false;
						}
					}
				}
				

				
			}

			$cursos_nuevos_o_desarchivados = array_merge($cursos_agregar,
											array_map(function($idC) use ($INSTANCIA, $edit_data)
											{
												return [
															"ID_INSTANCIA" => $INSTANCIA,
															"ID_WEBINAR" => $edit_data->ID,
															"ID_CUSTOM_CURSO" => $idC
													];
											}, $cursos_desarchivar)
				);

				$ids_cursos_interes = array_column($cursos_nuevos_o_desarchivados, "ID_CUSTOM_CURSO");

				if(count($ids_cursos_interes) > 0)
				{
					$detalles_ids = $database->select("TBL_WEBINARS_CURSOS_DETALLES", "ID",
													[
														"ID_INSTANCIA" => $INSTANCIA,
														"ID_WEBINAR" => $edit_data->ID,
														"ELIMINADO" => 0
													]
					);

					$error_info = $database->error();
					if($error_info[2])
					{
						$codigo_error = "BDC-000013 | " . $error_info[1];
						$mensaje_error = $error_info[2];
						$tipo_error = "CONSULTA SQL";
						return false;
					}

					if(count($detalles_ids) > 0)
					{
						$usuarios_inscritos = $database->select("TBL_WEBINARS_PAGO", "ID_USUARIO",
														[
															"ID_INSTANCIA" => $INSTANCIA,
															"ID_WEBINAR"   => $detalles_ids,
															"ARCHIVADO"    => 0
														]
						);

						$error_info = $database->error();
						if($error_info[2])
						{
							$codigo_error = "BDC-000013 | " . $error_info[1];
							$mensaje_error = $error_info[2];
							$tipo_error = "CONSULTA SQL";
							return false;
						}

						$usuarios_inscritos = array_unique($usuarios_inscritos);

						$nuevosPagos = [];
						foreach($usuarios_inscritos as $idUsuario)
						{
							foreach($ids_cursos_interes as $idCursoCustom)
							{
								$existePago = $database->has("TBL_WEBINARS_PAGO",
													[
														"ID_INSTANCIA" => $INSTANCIA,
														"ID_CURSO" => $idCursoCustom,
														"ID_USUARIO" => $idUsuario,
														"STATUS" => ["pagada", "creada"]
													]
								);

								$existedoble = $database->has("TBL_WEBINARS_PAGO",
													[
														"ID_INSTANCIA" => $INSTANCIA,
														"ID_CURSO" => $idCursoCustom,
														"ID_USUARIO" => $idUsuario,
														"STATUS" => ["pagada", "creada"],
														"ARCHIVADO" => 0
													]
								);

								if(!$existePago)
								{
									$nuevosPagos[] = [
														"ID_INSTANCIA" => $INSTANCIA,
														"ID_WEBINAR" => null,
														"ID_CURSO" => $idCursoCustom,
														"ID_USUARIO" => $idUsuario,
														"MODALIDAD_ASISTENCIA" => "zoom",
														"TIPO_DE_PAGO" => "contado",
														"CUPON" => null,
														"TOTAL" => 0.00,
														"PAGA_CON" => 0.00,
														"CAMBIO" => 0.00,
														"TIPO_TARJETA" => null,
														"FOLIO_BAUCHER" => null,
														"BANCO" => null,
														"CUENTA" => null,
														"REFERENCIA" => null,
														"FECHA" => null,
														"HORA" => null,
														"STATUS" => "pagada",
														"ARCHIVADO" => 0,
														"LUGAR_INSCRIPCION" => "panel, inscripcion automatica",
														"USUARIO_CREACION" => $USUARIO,
													];
								}
								if($existedoble){
									//no hacer nada porque uno ya esta activo
								}
								else
								{
									$database->update(
										"TBL_WEBINARS_PAGO",
										[
											'ARCHIVADO' => 0
										],
										[
											"AND" => [
												"ID_INSTANCIA" => $INSTANCIA,
												"ID_CURSO"     => $idCursoCustom,
												"ID_USUARIO"   => $idUsuario,
												"STATUS"       => ["pagada", "creada"],
												"ARCHIVADO"    => 1
											],
											"ORDER" => ["ID" => "DESC"], 
											"LIMIT" => 1
										]
									);
									
								}
							}
						}

						if(count($nuevosPagos) > 0)
						{
							$database->insert("TBL_WEBINARS_PAGO", $nuevosPagos);
							$error_info = $database->error();
							if($error_info[2])
							{
								$codigo_error = "BDC-000013 | " . $error_info[1];
								$mensaje_error = $error_info[2];
								$tipo_error = "CONSULTA SQL";
								return false;
							}
						}
					}
				}

			

			return true;
		}, true);

		if(!$mensaje_error)
		{
			$response = [
							"response" => "success",
							"title" => "Curso actualizado",
							"message" => "El curso ha sido actualizado exitosamente..."
						];
		} else {
			$response = [
							"response" => "error",
							"title" => "Error al actualizar curso",
							"message" => "No se pudo actualizar el curso debido a un error interno.<br><b>CÓDIGO: " . $codigo_error . "</b><br><b>MENSAJE: " . $mensaje_error . "</b>"
						];
		}
		echo json_encode($response);
		
	}, $entidad . "_update_webinars_curso");

// ================ UPDATE CURSO-PRIVADO ================= 
	$update_webinar_privado = new UpdateDBOperation("TBL_WEBINARS_CURSOS",  ["ES_PRIVADO"], "ID");
	$router->map( 'PUT', "$entidad/webinar/privado/", function(){
		global $update_webinar_privado, $database;
		$response = $update_webinar_privado->execute();
		$response["last"] = $database->last(); 
		print_r(json_encode($response));
	}, $entidad."_update_webinar_privado");

// ================ UPDATE CURSO-COMPRA_FECHA_VENCIDA ================= 
	$update_webinar_comprar_fecha_vencida = new UpdateDBOperation("TBL_WEBINARS_CURSOS",  ["COMPRA_FECHA_VENCIDA"], "ID");
	$router->map( 'PUT', "$entidad/webinar/comprar_fecha_vencida/", function(){
		global $update_webinar_comprar_fecha_vencida, $database;
		$response = $update_webinar_comprar_fecha_vencida->execute();
		$response["last"] = $database->last(); 
		print_r(json_encode($response));
	}, $entidad."_update_webinar_comprar_fecha_vencida");

// ================ UPDATE VALIDO_CERTIFICACION =================
$update_webinar_valido = new UpdateDBOperation("TBL_WEBINARS_CURSOS",  ["VALIDO_CERTIFICACION"], "ID");
$router->map( 'PUT', "$entidad/webinar/valido_certificacion/", function(){
	global $update_webinar_valido, $database;
	$response = $update_webinar_valido->execute();
	$response["last"] = $database->last(); 
	print_r(json_encode($response));
}, $entidad."_update_webinar_valido_certificacion");

// ================ UPDATE ARTICULO-ACTIVO ================= 
	$update_webinar_activo = new UpdateDBOperation("TBL_WEBINARS_CURSOS",  ["ACTIVO"], "ID");
	$router->map( 'PUT', "$entidad/webinar/activo/", function(){
		global $update_webinar_activo, $database;
		$response = $update_webinar_activo->execute();
		$response["last"] = $database->last();
		print_r(json_encode($response));
	}, $entidad."_update_webinar_activo");

// ================ GET ALL TEMAS FROM CURSO ================= 
	$get_webinars_curso_temas = new GetDBOperation("TBL_WEBINARS_CURSO_TEMAS");
	$get_webinars_curso_temas->columns = ["ID", "ID_INSTANCIA", "NOMBRE", "DESCRIPCION"];
	$get_webinars_curso_temas->where = ["ID_INSTANCIA" => $INSTANCIA, "ID_CURSO" => $_REQUEST["curso"],"ACTIVO"=>1, "ORDER" => "ORDEN"];

	$router->map( 'GET', "$entidad/curso/temario/", function(){
		global $get_webinars_curso_temas, $database;

		// $get_webinars_curso_temas->print_last_query();

		$response = $get_webinars_curso_temas->execute();
		print_r(json_encode($response));
	}, $entidad."get_webinars_curso_temas");

// ================ GET SINGLE TEMA ================= 
	$get_webinars_tema = new GetByDBOperation("TBL_WEBINARS_CURSO_TEMAS");
	$get_webinars_tema->columns = ["ID", "ID_INSTANCIA", "NOMBRE", "DESCRIPCION", "ORDEN"];
	$get_webinars_tema->where = ["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/curso/tema/", function(){
		global $get_webinars_tema;
		$response = $get_webinars_tema->execute();
		print_r(json_encode($response));
	}, $entidad."_get_webinars_tema");


// ================ INSERT TEMA =================
	$insert_webinars_curso_tema = new InsertDBOperation("TBL_WEBINARS_CURSO_TEMAS", ["NOMBRE", "DESCRIPCION", "ORDEN"]);
	$insert_webinars_curso_tema->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$router->map( 'POST', "$entidad/curso/tema/", function(){
		global $insert_webinars_curso_tema, $database, $INSTANCIA;
		$response = $insert_webinars_curso_tema->execute();
		print_r(json_encode($response));
	}, $entidad."_insert_webinars_curso_tema");

// ================ DELETE TEMA ================= 
	$delete_webinars_curso_tema = new UpdateDBOperation("TBL_WEBINARS_CURSO_TEMAS",  ["ACTIVO"], "ID");
	$router->map( 'PUT', "$entidad/curso/tema_eliminar/", function(){
		global $delete_webinars_curso_tema, $database;
		$response = $delete_webinars_curso_tema->execute();
		print_r(json_encode($response));
	}, $entidad."_delete_webinars_curso_tema");


// ================ UPDATE TEMA ================= 
	$update_webinars_curso_tema = new UpdateDBOperation("TBL_WEBINARS_CURSO_TEMAS",  ["ID_INSTANCIA", "NOMBRE", "DESCRIPCION", "ORDEN"], "ID");
	$router->map( 'PUT', "$entidad/curso/tema/", function(){
		global $update_webinars_curso_tema, $database;
		$response = $update_webinars_curso_tema->execute();
		print_r(json_encode($response));
	}, $entidad."_update_webinars_curso_tema");

// ================ GET ALL ICONOS FROM CURSO ================= 
	$get_webinars_curso_iconos = new GetDBOperation("TBL_WEBINARS_CURSO_ICONOS");
	$get_webinars_curso_iconos->columns = ["ID", "NOMBRE", "IMAGEN", "DESCRIPCION"];
	$get_webinars_curso_iconos->where = ["ID_INSTANCIA" => $INSTANCIA, "ID_CURSO" => $_REQUEST["id_curso"], "NOMBRE[!]" => ["BENEFICIOS", "TESTIMONIOS", "PREGUNTAS"], "ACTIVO" => 1];
	$router->map( 'GET', "$entidad/curso/iconos/", function(){
		global $get_webinars_curso_iconos;
		$response = $get_webinars_curso_iconos->execute();
		print_r(json_encode($response));
	}, $entidad."get_webinars_curso_iconos");

// ================ GET SINGLE ICONOS FROM CURSO ================= 
	$get_webinars_curso_icono = new GetByDBOperation("TBL_WEBINARS_CURSO_ICONOS");
	$get_webinars_curso_icono->columns = ["ID", "NOMBRE", "IMAGEN", "DESCRIPCION"];
	$get_webinars_curso_icono->where = ["ID_INSTANCIA" => $INSTANCIA, "ID" => $_REQUEST["id"]];
	$router->map( 'GET', "$entidad/curso/icono/", function(){
		global $get_webinars_curso_icono;
		$response = $get_webinars_curso_icono->execute();
		print_r(json_encode($response));
	}, $entidad."get_webinars_curso_icono");

// ================ INSERT ICONO =================
	$insert_webinars_curso_icono = new InsertDBOperation("TBL_WEBINARS_CURSO_ICONOS", ["ID_CURSO", "NOMBRE", "IMAGEN", "DESCRIPCION"]);
	$insert_webinars_curso_icono->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$router->map( 'POST', "$entidad/curso/icono/", function(){
		global $insert_webinars_curso_icono, $database, $INSTANCIA;
		$response = $insert_webinars_curso_icono->execute();
		print_r(json_encode($response));
	}, $entidad."_insert_webinars_curso_icono");

// ================ DELETE ICONO ================= 
	$delete_webinars_curso_icono = new UpdateDBOperation("TBL_WEBINARS_CURSO_ICONOS", ["ACTIVO"], "ID");
	$router->map( 'PUT', "$entidad/curso/icono_eliminar/", function(){
		global $delete_webinars_curso_icono, $database;
		$response = $delete_webinars_curso_icono->execute();
		print_r(json_encode($response));
	}, $entidad."_delete_webinars_curso_icono");

// ================ UPDATE ICONO ================= 
	$update_webinars_curso_icono = new UpdateDBOperation("TBL_WEBINARS_CURSO_ICONOS", ["NOMBRE", "IMAGEN", "DESCRIPCION"], "ID");
	$router->map( 'PUT', "$entidad/curso/icono/", function(){
		global $update_webinars_curso_icono, $database;
		$response = $update_webinars_curso_icono->execute();
		print_r(json_encode($response));
	}, $entidad."_update_webinars_curso_icono");

// ================ GET ALL BENEFICIOS FROM CURSO ================= 
$get_webinars_curso_beneficios = new GetDBOperation("TBL_WEBINARS_CURSO_ICONOS");
$get_webinars_curso_beneficios->columns = ["ID", "NOMBRE", "IMAGEN", "DESCRIPCION"];
$get_webinars_curso_beneficios->where = ["ID_INSTANCIA" => $INSTANCIA, "ID_CURSO" => $_REQUEST["id_curso"],"ACTIVO" => 1, "NOMBRE" => "BENEFICIOS"];
$router->map( 'GET', "$entidad/curso/beneficios/", function(){
	global $get_webinars_curso_beneficios;
	$response = $get_webinars_curso_beneficios->execute();
	print_r(json_encode($response));
}, $entidad."get_webinars_curso_beneficios");

// ================ INSERT BENEFICIO =================
$insert_webinars_curso_beneficio = new InsertDBOperation("TBL_WEBINARS_CURSO_ICONOS", ["ID_CURSO", "IMAGEN", "DESCRIPCION"]);
$insert_webinars_curso_beneficio->add_external_value("ID_INSTANCIA", $INSTANCIA);
$insert_webinars_curso_beneficio->add_external_value("NOMBRE", "BENEFICIOS");
$router->map( 'POST', "$entidad/curso/beneficio/", function(){
	global $insert_webinars_curso_beneficio;
	$response = $insert_webinars_curso_beneficio->execute();
	print_r(json_encode($response));
}, $entidad."_insert_webinars_curso_beneficio");

// ================ UPDATE BENEFICIO ================= 
$update_webinars_curso_beneficio = new UpdateDBOperation("TBL_WEBINARS_CURSO_ICONOS", ["IMAGEN", "DESCRIPCION"], "ID");
$router->map( 'PUT', "$entidad/curso/beneficio/", function(){
	global $update_webinars_curso_beneficio;
	$response = $update_webinars_curso_beneficio->execute();
	print_r(json_encode($response));
}, $entidad."_update_webinars_curso_beneficio");

// ================ GET ALL TESTIMONIOS FROM CURSO ================= 
$get_webinars_curso_testimonios = new GetDBOperation("TBL_WEBINARS_CURSO_ICONOS");
$get_webinars_curso_testimonios->columns = ["ID", "NOMBRE", "IMAGEN", "DESCRIPCION"];
$get_webinars_curso_testimonios->where = ["ID_INSTANCIA" => $INSTANCIA, "ID_CURSO" => $_REQUEST["id_curso"],"ACTIVO" => 1, "NOMBRE" => "TESTIMONIOS"];
$router->map( 'GET', "$entidad/curso/testimonios/", function(){
	global $get_webinars_curso_testimonios;
	$response = $get_webinars_curso_testimonios->execute();
	print_r(json_encode($response));
}, $entidad."get_webinars_curso_testimonios");

// ================ INSERT TESTIMONIO =================
$insert_webinars_curso_testimonio = new InsertDBOperation("TBL_WEBINARS_CURSO_ICONOS", ["ID_CURSO", "IMAGEN", "DESCRIPCION"]);
$insert_webinars_curso_testimonio->add_external_value("ID_INSTANCIA", $INSTANCIA);
$insert_webinars_curso_testimonio->add_external_value("NOMBRE", "TESTIMONIOS");
$router->map( 'POST', "$entidad/curso/testimonio/", function(){
	global $insert_webinars_curso_testimonio;
	$response = $insert_webinars_curso_testimonio->execute();
	print_r(json_encode($response));
}, $entidad."_insert_webinars_curso_testimonio");

// ================ UPDATE TESTIMONIO ================= 
$update_webinars_curso_testimonio = new UpdateDBOperation("TBL_WEBINARS_CURSO_ICONOS", ["IMAGEN", "DESCRIPCION"], "ID");
$router->map( 'PUT', "$entidad/curso/testimonio/", function(){
	global $update_webinars_curso_testimonio;
	$response = $update_webinars_curso_testimonio->execute();
	print_r(json_encode($response));
}, $entidad."_update_webinars_curso_testimonio");

// ================ GET ALL PREGUNTAS FRECUENTES FROM CURSO ================= 
$get_webinars_curso_preguntas = new GetDBOperation("TBL_WEBINARS_CURSO_ICONOS");
$get_webinars_curso_preguntas->columns = ["ID", "PREGUNTA", "RESPUESTA"];
$get_webinars_curso_preguntas->where = ["ID_INSTANCIA" => $INSTANCIA, "ID_CURSO" => $_REQUEST["id_curso"],"ACTIVO" => 1, "NOMBRE" => "PREGUNTAS"];
$router->map( 'GET', "$entidad/curso/preguntas/", function(){
	global $get_webinars_curso_preguntas;
	$response = $get_webinars_curso_preguntas->execute();
	print_r(json_encode($response));
}, $entidad."get_webinars_curso_preguntas");

// ================ INSERT PREGUNTA FRECUENTE =================
$insert_webinars_curso_pregunta = new InsertDBOperation("TBL_WEBINARS_CURSO_ICONOS", ["ID_CURSO", "PREGUNTA", "RESPUESTA"]);
$insert_webinars_curso_pregunta->add_external_value("ID_INSTANCIA", $INSTANCIA);
$insert_webinars_curso_pregunta->add_external_value("NOMBRE", "PREGUNTAS");
$router->map( 'POST', "$entidad/curso/pregunta/", function(){
	global $insert_webinars_curso_pregunta;
	$response = $insert_webinars_curso_pregunta->execute();
	print_r(json_encode($response));
}, $entidad."_insert_webinars_curso_pregunta");

// ================ UPDATE PREGUNTA FRECUENTE ================= 
$update_webinars_curso_pregunta = new UpdateDBOperation("TBL_WEBINARS_CURSO_ICONOS", ["PREGUNTA", "RESPUESTA"], "ID");
$router->map( 'PUT', "$entidad/curso/pregunta/", function(){
	global $update_webinars_curso_pregunta;
	$response = $update_webinars_curso_pregunta->execute();
	print_r(json_encode($response));
}, $entidad."_update_webinars_curso_pregunta");

// ================ GET SINGLE PREGUNTA FROM CURSO ================= 
$get_webinars_curso_pregunta = new GetByDBOperation("TBL_WEBINARS_CURSO_ICONOS");
$get_webinars_curso_pregunta->columns = ["ID", "PREGUNTA", "RESPUESTA"];
$get_webinars_curso_pregunta->where = ["ID_INSTANCIA" => $INSTANCIA, "ID" => $_REQUEST["id"]];
$router->map( 'GET', "$entidad/curso/pregunta/", function(){
	global $get_webinars_curso_pregunta;
	$response = $get_webinars_curso_pregunta->execute();
	print_r(json_encode($response));
}, $entidad."get_webinars_curso_pregunta");

// ================ GET ALL CATEGORIAS ================= 
	$get_webinars_categorias = new GetDBOperation("TBL_WEBINARS_CATEGORIAS");
	$get_webinars_categorias->columns = ["ID", "NOMBRE"];
	$get_webinars_categorias->where = ["ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/categorias/", function(){
		global $get_webinars_categorias;
		$response = $get_webinars_categorias->execute();
		print_r(json_encode($response));
	}, $entidad."get_webinars_categorias");

// ================ GET ALL PROFESORES FROM CURSO ================= 
	$get_webinars_profesores = new GetDBOperation("TBL_WEBINARS_CURSO_PROFESORES");
	$get_webinars_profesores->columns = ["ID", "FOTO", "NOMBRE", "TITULO_PROFESIONAL", "DESCRIPCION"];
	$get_webinars_profesores->where = ["ID_INSTANCIA" => $INSTANCIA, "ID_CURSO" => $_REQUEST["id_curso"],"ORDER" => "ORDEN"];
	$router->map( 'GET', "$entidad/curso/profesores/", function(){
		global $get_webinars_profesores;
		$response = $get_webinars_profesores->execute();
		print_r(json_encode($response));
	}, $entidad."get_webinars_profesores");

// ================ GET ALL PROFESORES FROM CURSO NO ARCHIVADOS ================= 
$get_webinars_profesores_no_borrados = new GetDBOperation("TBL_WEBINARS_CURSO_PROFESORES");
$get_webinars_profesores_no_borrados->columns = ["ID", "FOTO", "NOMBRE", "TITULO_PROFESIONAL", "DESCRIPCION"];
$get_webinars_profesores_no_borrados->where = ["ID_INSTANCIA" => $INSTANCIA, "ID_CURSO" => $_REQUEST["id_curso"],"ORDER" => "ORDEN", "ARCHIVADO"=> 0];
$router->map( 'GET', "$entidad/curso/profesores/no_borrados/", function(){
    global $get_webinars_profesores_no_borrados;
    $response = $get_webinars_profesores_no_borrados->execute();
    print_r(json_encode($response));
}, $entidad."get_webinars_profesores_no_borrados");

// ================ DELETE PROFESOR ================= 
$delete_profesor_webinar = new UpdateDBOperation("TBL_WEBINARS_CURSO_PROFESORES", ["ARCHIVADO"], "ID");
$router->map( 'PUT', "$entidad/curso/profesores/eliminar/", function(){
	global $delete_profesor_webinar, $database;
	$response = $delete_profesor_webinar->execute();
	print_r(json_encode($response));
}, $entidad."delete_profesor_webinar");

// ================ GET SINGLE PROFESORES FROM CURSO ================= 
	$get_webinars_profesor = new GetByDBOperation("TBL_WEBINARS_CURSO_PROFESORES");
	$get_webinars_profesor->columns = ["ID", "FOTO", "NOMBRE", "TITULO_PROFESIONAL", "DESCRIPCION"];
	$get_webinars_profesor->where = ["ID_INSTANCIA" => $INSTANCIA, "ID" => $_REQUEST["id"]];
	$router->map( 'GET', "$entidad/curso/profesor/", function(){
		global $get_webinars_profesor;
		$response = $get_webinars_profesor->execute();
		print_r(json_encode($response));
	}, $entidad."get_webinars_profesor");

// ================ INSERT PROFESOR ================= 
	$insert_webinars_profesor = new InsertDBOperation("TBL_WEBINARS_CURSO_PROFESORES", ["ID_CURSO","NOMBRE", "TITULO_PROFESIONAL", "DESCRIPCION", "ORDEN"]);
	$insert_webinars_profesor->add_external_value("USUARIO_CREACION", $USUARIO);
	$insert_webinars_profesor->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$router->map( 'POST', "$entidad/curso/profesor/", function(){
		global $insert_webinars_profesor, $database, $INSTANCIA;
		$response = $insert_webinars_profesor->execute();
		print_r(json_encode($response));
	}, $entidad."insert_webinars_profesor");

// ================ UPDATE PROFESOR ================= 
	$update_webinars_curso_profesor = new UpdateDBOperation("TBL_WEBINARS_CURSO_PROFESORES",  ["FOTO", "NOMBRE", "TITULO_PROFESIONAL", "DESCRIPCION"], "ID");
	$router->map( 'PUT', "$entidad/curso/profesor/", function(){
		global $update_webinars_curso_profesor, $database;
		$response = $update_webinars_curso_profesor->execute();
		print_r(json_encode($response));
	}, $entidad."_update_webinars_curso_profesor");

// ================ GET DATE CURSO ================= 
	$get_webinars_fecha = new GetDBOperation("TBL_WEBINARS_CURSOS_DETALLES");
	$get_webinars_fecha->columns = ["ID", "ID_WEBINAR", "FECHA_INICIO","FECHA_FINAL"];
	$get_webinars_fecha->where = ["ID_INSTANCIA" => $INSTANCIA, "ID_WEBINAR" => $_REQUEST["id"],"FECHA_INICIO[>=]" => date("Y-m-d"), "ELIMINADO" => 0];
	$router->map( 'GET', "$entidad/fecha/", function(){
		global $get_webinars_fecha;
		$response = $get_webinars_fecha->execute();
		print_r(json_encode($response));
	}, $entidad."get_webinars_fecha");

// ================ GET ALL FECHAS WEBINAR ================= 
$get_webinars_fecha_all = new GetDBOperation("TBL_WEBINARS_CURSOS_DETALLES");
$get_webinars_fecha_all->columns = ["ID", "ID_WEBINAR", "FECHA_INICIO","FECHA_FINAL"];
$get_webinars_fecha_all->where = ["ID_INSTANCIA" => $INSTANCIA, "ID_WEBINAR" => $_REQUEST["id"], "ELIMINADO" => 0];
$router->map( 'GET', "$entidad/fecha/all/", function(){
	global $get_webinars_fecha_all;
	$response = $get_webinars_fecha_all->execute();
	print_r(json_encode($response));
}, $entidad."get_webinars_fecha_all");

// ================ GET COSTO ================= 
	$get_webinars_costo = new GetByDBOperation("TBL_WEBINARS_CURSOS_DETALLES");
	$get_webinars_costo->columns = ["TBL_WEBINARS_CURSOS_DETALLES.ID", "ID_WEBINAR", "TBL_WEBINARS_CURSOS_DETALLES.FECHA_INICIO","TBL_WEBINARS_CURSOS_DETALLES.FECHA_FINAL","TBL_WEBINARS_CURSOS_DETALLES.COSTO","TBL_WEBINARS_CURSOS.NOMBRE"];
	$get_webinars_costo->join = ["[><]TBL_WEBINARS_CURSOS" => ["ID_WEBINAR" => "ID"]]; 
	$get_webinars_costo->where = ["TBL_WEBINARS_CURSOS.ID_INSTANCIA" => $INSTANCIA, "TBL_WEBINARS_CURSOS_DETALLES.ID" => $_REQUEST["id"]];
	$router->map( 'GET', "$entidad/costo/", function(){
		global $get_webinars_costo;
		$response = $get_webinars_costo->execute();
		print_r(json_encode($response));
	}, $entidad."get_webinars_costo");


// ================GET ALL INSCRIPCIONES RECIENTES ================= 
	$get_webinars_reportes = new GetDBOperation("TBL_WEBINARS_PAGO");
	$get_webinars_reportes->columns = [
		"TBL_WEBINARS_PAGO.ID",
		"TBL_WEBINARS_PAGO.ID_USUARIO",
		"TBL_WEBINARS_PAGO.STATUS",
		"TBL_WEBINARS_USUARIOS.NOMBRE",
		"TBL_WEBINARS_USUARIOS.EMAIL",
		"TBL_WEBINARS_PAGO.FECHA_CREACION",
		"TBL_WEBINARS_PAGO.GRUPO_WHATSAPP",
		"TBL_WEBINARS_CURSOS.NOMBRE(NOMBRE_CURSO)",
		"TBL_WEBINARS_USUARIOS.TELEFONO",
		"TBL_WEBINARS_USUARIOS.FECHA_NACIMIENTO",
		"TBL_WEBINARS_PAGO.MODALIDAD_ASISTENCIA",
	];
	$get_webinars_reportes->join = ["[><]TBL_WEBINARS_CURSOS_DETALLES" => ["ID_WEBINAR" => "ID"],"[><]TBL_WEBINARS_USUARIOS" => ["ID_USUARIO" => "ID"], "[><]TBL_WEBINARS_CURSOS" => ["TBL_WEBINARS_CURSOS_DETALLES.ID_WEBINAR" => "ID"]]; 
	$get_webinars_reportes->where = [
		"TBL_WEBINARS_CURSOS.ID_INSTANCIA" => $INSTANCIA,
		"TBL_WEBINARS_PAGO.STATUS" => ["pagada", "pagado"],
		"ORDER" => ["FECHA_CREACION" => "DESC"]
	];
	$router->map( 'GET', "$entidad/reportes/", function(){
		global $get_webinars_reportes, $database;
		$response = $get_webinars_reportes->execute();
		// $response['last']=$database -> last(); 
		print_r(json_encode($response));
	}, $entidad."get_webinars_reportes");

// ================ INSERT USUARIO =======
	$insert_webinars_cliente = new InsertDBOperation("TBL_WEBSITE_USUARIOS_PUBLICOS",["NOMBRE","EMAIL"."TELEFONO"]);
	$insert_webinars_cliente->add_external_value("USUARIO_CREACION", $USUARIO);
	$insert_webinars_cliente->add_external_value("ID_INSTANCIA", $INSTANCIA);
	
	$router->map("POST","$entidad/cliente/",function() { 

		global $insert_webinars_cliente, $database;

		$json =	file_get_contents("php://input"); 
		$cliente =	json_decode($json); 


		$response = $insert_webinars_cliente->execute();
		$response["ID"]=$database->id();
		print_r(json_encode($response));

	}, $entidad."insert_webinars_cliente");

// ======= IF EXIST USUARIO =========

	$get_webinars_cliente_by_email = new GetByDBOperation("TBL_WEBINARS_USUARIOS");

	$get_webinars_cliente_by_email->columns = ["ID","NOMBRE","EMAIL","TELEFONO", "ID_USUARIO_PUBLICO"];
	$get_webinars_cliente_by_email->where = ["EMAIL" => $_REQUEST["email"],"ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/cliente_val/", function(){
		global $get_webinars_cliente_by_email;
		$response = $get_webinars_cliente_by_email->execute();
		print_r(json_encode($response));
	}, $entidad."get_webinars_cliente_by_email"); 

	/*
	* endpoint: POST /pago/
	* output:  JSON estandarizado con success / error y mensajes
	*/

	$router->map('POST', "$entidad/pago/", function(){
		global $database, $INSTANCIA, $USUARIO;

		$codigo_error = null;
		$mensaje_error = null;
		$tipo_error = null;
		$json_pago_raw = file_get_contents('php://input');

		$respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$id_pago_principal, $json_pago_raw)
		{
			// Leer y validar el body
			$pago = json_decode($json_pago_raw);

			if (json_last_error() !== JSON_ERROR_NONE)
			{
				$codigo_error = 'REQ-000000001';
				$mensaje_error = 'El cuerpo no es un JSON válido.';
				$tipo_error = 'SOLICITUD INVALIDA';
				return false;
			}

			// Campos obligatorios
			if (!isset($pago->ID_WEBINAR) || !isset($pago->ID_USUARIO))
			{
				$codigo_error = 'REQ-000000002';
				$mensaje_error = 'Faltan campos obligatorios: ID_WEBINAR y/o ID_USUARIO.';
				$tipo_error = 'DATOS INCOMPLETOS';
				return false;
			}

			// Doble inscripción (activos/no archivados)
			$ya_pagado = $database->has('TBL_WEBINARS_PAGO',
										[
											'ID_INSTANCIA' => $INSTANCIA,
											'ID_WEBINAR'   => $pago->ID_WEBINAR,
											'ID_USUARIO'   => $pago->ID_USUARIO,
											'ARCHIVADO'    => 0,
											'STATUS'       => ['pagada']
										]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = 'BD-000000100 | '.$error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = 'CONSULTA SQL';
				return false;
			}

			if ($ya_pagado)
			{
				$codigo_error = 'VAL-000000001';
				$mensaje_error = 'Este usuario ya está inscrito/pagado para este webinar en esa fecha. Por favor elige otra.';
				$tipo_error = 'VALIDACION';
				return false;
			}

			// Insertar pago principal
			$registro_pago = [
								'ID_INSTANCIA'       => $INSTANCIA,
								'USUARIO_CREACION'   => $USUARIO,
								'ID_WEBINAR'         => $pago->ID_WEBINAR,
								'ID_USUARIO'         => $pago->ID_USUARIO,
								'TIPO_DE_PAGO'       => $pago->TIPO_DE_PAGO      ?? null,
								'TOTAL'              => $pago->TOTAL             ?? null,
								'PAGA_CON'           => $pago->PAGA_CON          ?? null,
								'CAMBIO'             => $pago->CAMBIO            ?? null,
								'TIPO_TARJETA'       => $pago->TIPO_TARJETA      ?? null,
								'CUPON'              => $pago->CUPON             ?? null,
								'FOLIO_BAUCHER'      => $pago->FOLIO_BAUCHER     ?? null,
								'BANCO'              => $pago->BANCO             ?? null,
								'CUENTA'             => $pago->CUENTA            ?? null,
								'REFERENCIA'         => $pago->REFERENCIA        ?? null,
								'FECHA'              => $pago->FECHA             ?? null,
								'HORA'               => $pago->HORA              ?? null,
								'STATUS'             => 'pagada',
								'LUGAR_INSCRIPCION'  => $pago->LUGAR_INSCRIPCION ?? null
							];

			$database->insert('TBL_WEBINARS_PAGO', $registro_pago);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = 'BD-000000101 | '.$error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = 'INSERTAR PAGO WEBINAR';
				return false;
			}

			$id_pago_principal = $database->id();

			// Inscripciones automáticas a cursos relacionados
			$id_webinar_ref = $_REQUEST['id'] ?? $pago->ID_WEBINAR;

			$cursos_auto = $database->select('TBL_WEBINARS_CURSOS_INSCRIPCION_AUTOMATICA',
											[
												'ID',
												'ID_WEBINAR',
												'ID_CUSTOM_CURSO',
										    ],
											[
												'ID_INSTANCIA' => $INSTANCIA,
												'ID_WEBINAR'   => $id_webinar_ref,
												'ARCHIVADO'    => 0
											]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = 'BD-000000102 | '.$error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = 'SELECCIONAR CURSOS AUTO';
				return false;
			}

			if ($cursos_auto && count($cursos_auto) > 0)
			{
				$insert_pago_cursos = [];

				foreach($cursos_auto as $curso_auto)
				{
					$existePago = $database->has('TBL_WEBINARS_PAGO',
												[
													'ID_INSTANCIA' => $INSTANCIA,
													'ID_CURSO'     => $curso_auto['ID_CUSTOM_CURSO'],
													'ID_USUARIO'   => $pago->ID_USUARIO,
													'STATUS'       => ['pagada']
												]
					);

					$existedoble = $database->has('TBL_WEBINARS_PAGO',
												[
													'ID_INSTANCIA' => $INSTANCIA,
													'ID_CURSO'     => $curso_auto['ID_CUSTOM_CURSO'],
													'ID_USUARIO'   => $pago->ID_USUARIO,
													'STATUS'       => ['pagada'],
													'ARCHIVADO'    => 0
												]
					);

					if (!$existePago)
					{
						$insert_pago_cursos[] = [
													'ID_INSTANCIA'       => $INSTANCIA,
													'USUARIO_CREACION'   => $USUARIO,
													'ID_WEBINAR'         => null,
													'ID_CURSO'           => $curso_auto['ID_CUSTOM_CURSO'],
													'ID_USUARIO'         => $pago->ID_USUARIO,
													'TIPO_DE_PAGO'       => $pago->TIPO_DE_PAGO      ?? null,
													'TOTAL'              => 0,
													'PAGA_CON'           => $pago->PAGA_CON          ?? null,
													'CAMBIO'             => $pago->CAMBIO            ?? null,
													'TIPO_TARJETA'       => $pago->TIPO_TARJETA      ?? null,
													'CUPON'              => $pago->CUPON             ?? null,
													'FOLIO_BAUCHER'      => $pago->FOLIO_BAUCHER     ?? null,
													'BANCO'              => $pago->BANCO             ?? null,
													'CUENTA'             => $pago->CUENTA            ?? null,
													'REFERENCIA'         => $pago->REFERENCIA        ?? null,
													'FECHA'              => $pago->FECHA             ?? null,
													'HORA'               => $pago->HORA              ?? null,
													'STATUS'             => 'pagada',
													'LUGAR_INSCRIPCION'  => $pago->LUGAR_INSCRIPCION ?? null
												];
					}

					if (!$existedoble)
					{
						$database->update('TBL_WEBINARS_PAGO',
										['ARCHIVADO' => 0],
										[
											'AND' => [
												'ID_INSTANCIA' => $INSTANCIA,
												'ID_CURSO'     => $curso_auto['ID_CUSTOM_CURSO'],
												'ID_USUARIO'   => $pago->ID_USUARIO,
												'STATUS'       => ['pagada'],
												'ARCHIVADO'    => 1
											],
											'ORDER' => ['ID' => 'DESC'],
											'LIMIT' => 1
										]
						);

						$error_info = $database->error();
						if ($error_info[2])
						{
							$codigo_error = 'BD-000000103 | '.$error_info[1];
							$mensaje_error = $error_info[2];
							$tipo_error = 'UPDATES REACTIVAR CURSO';
							return false;
						}
					}
				}

				if (count($insert_pago_cursos) > 0)
				{
					$database->insert('TBL_WEBINARS_PAGO', $insert_pago_cursos);

					$error_info = $database->error();
					if ($error_info[2])
					{
						$codigo_error = 'BD-000000104 | '.$error_info[1];
						$mensaje_error = $error_info[2];
						$tipo_error = 'INSERT PAGOS CURSOS AUTO';
						return false;
					}
				}
			}

			return true;
		}, true);

		if(!$mensaje_error)
		{
			$response = [
							'response' => 'success',
							'title' => '¡Pago registrado correctamente!',
							'message' => 'Se guardó el pago y se procesaron las inscripciones automáticas.',
							'data' => ['id' => $id_pago_principal]
						];
		}
		else
		{
			$respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO, $json_pago_raw)
			{
				$descripcion_con_json = $mensaje_error;
				if($json_pago_raw)
				{
					$descripcion_con_json .= " | JSON_PAGO: " . $json_pago_raw;
				}

				$database->insert('TBL_KUBOTIX_SOPORTE_LOG_ERRORES',
								[
									'ID_INSTANCIA' => $INSTANCIA,
									'TIPO' => $tipo_error,
									'CODIGO' => $codigo_error,
									'DESCRIPCION' => $descripcion_con_json,
									'RUTA_SERVICIO' => 'POST::/pago/',
									'UBICACION_ARCHIVO' => 'webinars.php',
									'USUARIO_INCIDENCIA' => $USUARIO
								]
				);

				$error_info = $database->error();
				if ($error_info[2])
				{
					$codigo_error = $error_info[1];
					$mensaje_error = $error_info[2] . " | JSON_PAGO: " . $json_pago_raw;
					return false;
				}

				$id_error = $database->id();
				return true;
			},true);

			if($respuesta_log_errores)
			{
				$response = [
								'response' => 'error',
								'title' =>  'No se pudo registrar el pago',
								'message' => "No se pudo completar la operación. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador y envíe una captura del error </strong>"
							];
			}
			else
			{
				$response = [
								'response' => 'error',
								'title' => 'No se pudo registrar el pago',
								'message' => "No se pudo completar la operación. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador y envíe una captura del error </strong>"
							];
			}
		}

		print_r(json_encode($response));
	}, $entidad.'_pago_insert_webinars_pago');

// ================ GET FECHAS-CURSO ================= 
	$get_webinars_fechas = new GetDBOperation("TBL_WEBINARS_CURSOS_DETALLES");
	$get_webinars_fechas->columns = [
    "TBL_WEBINARS_CURSOS_DETALLES.ID",
    "TBL_WEBINARS_CURSOS_DETALLES.ID_WEBINAR",
    "TBL_WEBINARS_CURSOS_DETALLES.FECHA_INICIO",
    "TBL_WEBINARS_CURSOS_DETALLES.FECHA_FINAL",
    "TBL_WEBINARS_CURSOS_DETALLES.COSTO",
    "TBL_WEBINARS_CURSOS_DETALLES.PORCENTAJE_DESCUENTO",
    "TBL_WEBINARS_CURSOS.NOMBRE",
    "TBL_WEBINARS_CURSOS_DETALLES.DESCRIPCION",
    "TBL_WEBINARS_CURSOS_DETALLES.DOCENTE"
	];
	$get_webinars_fechas->join = ["[><]TBL_WEBINARS_CURSOS" => ["ID_WEBINAR" => "ID"]];
	$get_webinars_fechas->where = [
		"ID_WEBINAR" => $_REQUEST["id"],
		"TBL_WEBINARS_CURSOS_DETALLES.ELIMINADO" => 0,
	];
	$router->map( 'GET', "$entidad/fechas/", function(){
		global $get_webinars_fechas;
		$response = $get_webinars_fechas->execute();
		print_r(json_encode($response));
	}, $entidad."get_webinars_fechas"); 

// ================ GET-SINGLE-WEBINAR CON FECHAS================= 
	$get_webinars_nombre = new GetByDBOperation("TBL_WEBINARS_CURSOS_DETALLES");

$get_webinars_nombre->columns = ["TBL_WEBINARS_CURSOS_DETALLES.ID", "ID_WEBINAR",
							"TBL_WEBINARS_CURSOS_DETALLES.FECHA_INICIO", "TBL_WEBINARS_CURSOS_DETALLES.FECHA_FINAL",  "NOMBRE","TBL_WEBINARS_CURSOS_DETALLES.HORA_INICIO","TBL_WEBINARS_CURSOS_DETALLES.HORA_FINAL","DESCRIPCION","COSTO","TBL_WEBINARS_CURSOS_DETALLES.PORCENTAJE_DESCUENTO","TBL_WEBINARS_CURSOS_DETALLES.DOCENTE"];
	$get_webinars_nombre->join = ["[><]TBL_WEBINARS_CURSOS" => ["ID_WEBINAR" => "ID"]]; 
	$get_webinars_nombre->where = ["TBL_WEBINARS_CURSOS_DETALLES.ID" => $_REQUEST["id"]];
	$router->map( 'GET', "$entidad/nombre/", function(){
		global $get_webinars_nombre;
		$response = $get_webinars_nombre->execute();
		print_r(json_encode($response));
	}, $entidad."get_webinars_nombre"); 


// ================ GET-ALL-USUARIOS-IN-WEBINAR================= 
	$get_webinars_usuarios = new GetDBOperation("TBL_WEBINARS_PAGO");
	$get_webinars_usuarios->columns = ["NOMBRE","APELLIDO","EMAIL","TBL_WEBINARS_PAGO.STATUS","TELEFONO","FECHA_NACIMIENTO"];
	$get_webinars_usuarios->join = ["[><]TBL_WEBINARS_USUARIOS" => ["ID_USUARIO" => "ID"]]; 
	$get_webinars_usuarios->where = [
		"TBL_WEBINARS_PAGO.ID_WEBINAR" => $_REQUEST["id"],
		"TBL_WEBINARS_PAGO.ID_INSTANCIA" => $INSTANCIA,
		"TBL_WEBINARS_PAGO.STATUS" => ["pagada", "creada"]
	];
	$router->map( 'GET', "$entidad/usuarios/", function(){
		global $get_webinars_usuarios;
		$response = $get_webinars_usuarios->execute();
		print_r(json_encode($response));
	}, $entidad."get_webinars_usuarios"); 

	// ================ GET-ALL-USUARIOS (NO BORRADOS)-IN-WEBINAR (VARIANTE) =================
	$get_usuarios_webinar_activos = new GetDBOperation("TBL_WEBINARS_PAGO");
	$get_usuarios_webinar_activos->columns = [
		"TBL_WEBINARS_PAGO.ID",
		"NOMBRE",
		"APELLIDO",
		"EMAIL",
		"TBL_WEBINARS_PAGO.STATUS",
		"TELEFONO",
		"FECHA_NACIMIENTO",
		"TIPO_DE_PAGO",
		"CUPON",
		"TBL_WEBINARS_PAGO.FECHA_ACTUALIZACION",
		"TBL_WEBINARS_PAGO.GRUPO_WHATSAPP",
		"TBL_WEBINARS_PAGO.TOTAL",
		"TBL_WEBINARS_PAGO.LUGAR_INSCRIPCION",
		"TBL_WEBINARS_PAGO.MODALIDAD_ASISTENCIA",
		"ID_PAGO"
	];
	$get_usuarios_webinar_activos->join = [
		"[><]TBL_WEBINARS_USUARIOS" => ["ID_USUARIO" => "ID"]
	];
	$get_usuarios_webinar_activos->where = [
		"TBL_WEBINARS_PAGO.ID_WEBINAR" => $_REQUEST["id"],
		"TBL_WEBINARS_PAGO.ID_INSTANCIA" => $INSTANCIA,
		"TBL_WEBINARS_PAGO.ARCHIVADO" => 0,
		"TBL_WEBINARS_PAGO.STATUS" => ["pagada", "creada"]
	];

	$router->map('GET', "$entidad/usuarios/activos/", function() {
		global $get_usuarios_webinar_activos;
		$response = $get_usuarios_webinar_activos->execute();
		print_r(json_encode($response));
	}, $entidad."get_usuarios_webinar_activos");

// ================ GET-ALL-USUARIOS IN-WEBINAR CONGRESO================= 
	$router->map( 'GET', "$entidad/usuarios/congreso/", function(){
		global $get_webinars_congreso, $database, $INSTANCIA;
		$id_categoria = $database->get("TBL_WEBINARS_CATEGORIAS", "ID", ["ID_INSTANCIA" => $INSTANCIA, "NOMBRE" => "Congreso"]);
		$id_congreso = $database->get("TBL_WEBINARS_CURSOS", ["ID", "PERMALINK"], ["ID_CATEGORIA" => $id_categoria]);
		$fases = $database->select("TBL_WEBINARS_CURSOS_DETALLES", "*", 
	[
		"ID_INSTANCIA" => $INSTANCIA,
		"ID_WEBINAR" => $id_congreso["ID"],
		"ORDER" => "FECHA_INICIO"
	]);
	
	$id_fases= array_column($fases, "ID");
	
	$data = $database->select("TBL_WEBINARS_PAGO",["[><]TBL_WEBINARS_USUARIOS" => ["ID_USUARIO" => "ID"], "[><]TBL_WEBINARS_CURSOS_DETALLES" => ["ID_WEBINAR" => "ID"]],["TBL_WEBINARS_PAGO.ID", "TBL_WEBINARS_USUARIOS.NOMBRE","TBL_WEBINARS_USUARIOS.APELLIDO","TBL_WEBINARS_USUARIOS.EMAIL","TBL_WEBINARS_PAGO.STATUS", "TIPO_DE_PAGO", "TBL_WEBINARS_PAGO.CUPON", "TBL_WEBINARS_PAGO.FECHA_ACTUALIZACION", "TBL_WEBINARS_PAGO.TOTAL", "TBL_WEBINARS_PAGO.LUGAR_INSCRIPCION", "ID_PAGO"],["TBL_WEBINARS_PAGO.ID_WEBINAR" => $id_fases,
		"TBL_WEBINARS_PAGO.STATUS" => ["pagada", "creada"]]);
	$response=["response" => "success","data" => $data];
	if ( $database->error()[1] > 0) {
		$response["error"] = $database->error()[2];
		$response["fases"]= $fases;
	}
	$response["last"]= $database->last();
		print_r(json_encode($response));

	}, $entidad."get_webinars_congreso");


// ================ GET ALL USUARIOS FFL ================= 
$get_webinars_usuarios_all = new GetDBOperation("TBL_WEBINARS_USUARIOS");
$get_webinars_usuarios_all->columns = ["ID", "NOMBRE", "APELLIDO", "EMAIL"];
$get_webinars_usuarios_all->where = ["ID_INSTANCIA" => $INSTANCIA, "EMAIL[!]" => null];
$router->map( 'GET', "$entidad/usuarios/all/", function(){
	global $get_webinars_usuarios_all;
	$response = $get_webinars_usuarios_all->execute();
	print_r(json_encode($response));
}, $entidad."get_webinars_usuarios_all");

// ================ DELETE USUARIO ================= 
$delete_usuario = new UpdateDBOperation("TBL_WEBINARS_PAGO", ["ARCHIVADO"], "ID");
$router->map( 'PUT', "$entidad/usuarios/eliminar/", function(){
	global $delete_usuario, $database;
	$response = $delete_usuario->execute();
	print_r(json_encode($response));
}, $entidad."delete_usuario");

// ================ INSERT-SINGLE-FECHA-WEBINAR =======
$insert_webinars_fecha = new InsertDBOperation("TBL_WEBINARS_CURSOS_DETALLES",["ID_WEBINAR","COSTO","PORCENTAJE_DESCUENTO","FECHA_INICIO","FECHA_FINAL","HORA_INICIO","HORA_FINAL","DESCRIPCION","DOCENTE"]);
	$insert_webinars_fecha->add_external_value("USUARIO_CREACION", $USUARIO);
	$insert_webinars_fecha->add_external_value("ID_INSTANCIA", $INSTANCIA);
	
	$router->map("POST","$entidad/fecha/",function() { 

		global $insert_webinars_fecha, $database;

		$json =	file_get_contents("php://input"); 
		$cliente =	json_decode($json); 


		$response = $insert_webinars_fecha->execute();
		print_r(json_encode($response));

	}, $entidad."insert_webinars_fecha");
	
// ================ UPDATE-SINGLE-FECHA-WEBINAR ================= 
	/* 
	 * endpoint: PUT /webinars/curso/fecha/
	 * output: actualiza fechas del curso y envía notificaciones por correo
	 */
	$router->map('PUT', "$entidad/curso/fecha/", function(){
		global $database, $INSTANCIA, $USUARIO, $mailjet, $mailjet_resources, $email_result;

		$json_input = file_get_contents('php://input');
		$put_data = json_decode($json_input, true);
		
		$request_data = array_merge($_REQUEST, $put_data ?: []);

		$codigo_error = null;
		$mensaje_error = null;
		$tipo_error = null;
		$datos_anteriores = null;
		$usuarios_inscritos = null;
		$notificaciones_enviadas = 0;
		$cambios_detectados = false;
		$mensaje_cambios = "";

		$respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$datos_anteriores, &$usuarios_inscritos, &$notificaciones_enviadas, &$cambios_detectados, $request_data, &$mensaje_cambios, $mailjet, $mailjet_resources)
		{
			$id_curso = $request_data['ID'];
			
			$datos_anteriores = $database->get("TBL_WEBINARS_CURSOS_DETALLES", 
			[
				"[><]TBL_WEBINARS_CURSOS" => ["ID_WEBINAR" => "ID"]
			], 
			[
				"TBL_WEBINARS_CURSOS_DETALLES.FECHA_INICIO",
				"TBL_WEBINARS_CURSOS_DETALLES.FECHA_FINAL", 
				"TBL_WEBINARS_CURSOS_DETALLES.HORA_INICIO",
				"TBL_WEBINARS_CURSOS_DETALLES.HORA_FINAL",
				"TBL_WEBINARS_CURSOS_DETALLES.PORCENTAJE_DESCUENTO",
				"TBL_WEBINARS_CURSOS_DETALLES.ID_WEBINAR",
				"TBL_WEBINARS_CURSOS.NOMBRE(TITULO)"
			], 
			[
				"TBL_WEBINARS_CURSOS_DETALLES.ID" => $id_curso,
				"TBL_WEBINARS_CURSOS_DETALLES.ID_INSTANCIA" => $INSTANCIA
			]);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "BD-000000001 | ".$error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

			if (!$datos_anteriores) 
			{
				$codigo_error = "CURSO-404";
				$mensaje_error = "Curso no encontrado";
				$tipo_error = "VALIDACION";
				return false;
			}

			$datos_actualizacion = [];
			if (isset($request_data['FECHA_INICIO'])) $datos_actualizacion['FECHA_INICIO'] = $request_data['FECHA_INICIO'];
			if (isset($request_data['FECHA_FINAL'])) $datos_actualizacion['FECHA_FINAL'] = $request_data['FECHA_FINAL'];
			if (isset($request_data['HORA_INICIO'])) $datos_actualizacion['HORA_INICIO'] = $request_data['HORA_INICIO'];
			if (isset($request_data['HORA_FINAL'])) $datos_actualizacion['HORA_FINAL'] = $request_data['HORA_FINAL'];
			if (isset($request_data['DOCENTE'])) $datos_actualizacion['DOCENTE'] = $request_data['DOCENTE'];
			if (isset($request_data['DESCRIPCION'])) $datos_actualizacion['DESCRIPCION'] = $request_data['DESCRIPCION'];
			if (isset($request_data['COSTO'])) $datos_actualizacion['COSTO'] = $request_data['COSTO'];
			if (isset($request_data['PORCENTAJE_DESCUENTO'])) $datos_actualizacion['PORCENTAJE_DESCUENTO'] = $request_data['PORCENTAJE_DESCUENTO'];

			$database->update("TBL_WEBINARS_CURSOS_DETALLES", $datos_actualizacion, [
				"ID" => $id_curso
			]);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "BD-000000002 | ".$error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

			$cambios_detectados = false;
			$mensaje_cambios = "";
			
			if (isset($request_data['FECHA_INICIO']) && $request_data['FECHA_INICIO'] !== $datos_anteriores['TBL_WEBINARS_CURSOS_DETALLES.FECHA_INICIO']) 
			{
				$cambios_detectados = true;
				$mensaje_cambios .= "Fecha de inicio cambió de {$datos_anteriores['TBL_WEBINARS_CURSOS_DETALLES.FECHA_INICIO']} a {$request_data['FECHA_INICIO']}\n";
			}
			
			if (isset($request_data['FECHA_FINAL']) && $request_data['FECHA_FINAL'] !== $datos_anteriores['TBL_WEBINARS_CURSOS_DETALLES.FECHA_FINAL']) 
			{
				$cambios_detectados = true;
				$mensaje_cambios .= "Fecha de finalización cambió de {$datos_anteriores['TBL_WEBINARS_CURSOS_DETALLES.FECHA_FINAL']} a {$request_data['FECHA_FINAL']}\n";
			}
			
			if (isset($request_data['HORA_INICIO']) && $request_data['HORA_INICIO'] !== $datos_anteriores['TBL_WEBINARS_CURSOS_DETALLES.HORA_INICIO']) 
			{
				$cambios_detectados = true;
				$mensaje_cambios .= "Hora de inicio cambió de {$datos_anteriores['TBL_WEBINARS_CURSOS_DETALLES.HORA_INICIO']} a {$request_data['HORA_INICIO']}\n";
			}
			
			if (isset($request_data['HORA_FINAL']) && $request_data['HORA_FINAL'] !== $datos_anteriores['TBL_WEBINARS_CURSOS_DETALLES.HORA_FINAL']) 
			{
				$cambios_detectados = true;
				$mensaje_cambios .= "Hora de finalización cambió de {$datos_anteriores['TBL_WEBINARS_CURSOS_DETALLES.HORA_FINAL']} a {$request_data['HORA_FINAL']}\n";
			}
			
			if (isset($request_data['PORCENTAJE_DESCUENTO']) && $request_data['PORCENTAJE_DESCUENTO'] !== $datos_anteriores['TBL_WEBINARS_CURSOS_DETALLES.PORCENTAJE_DESCUENTO'])
			{
				$cambios_detectados = true;
				$mensaje_cambios .= "Porcentaje de descuento cambió de {$datos_anteriores['TBL_WEBINARS_CURSOS_DETALLES.PORCENTAJE_DESCUENTO']} a {$request_data['PORCENTAJE_DESCUENTO']}\n";
			}

			return true;
		}, true);

		if(!$mensaje_error)
		{
			$response = [
				"response" => "success",
				"title" => "¡Datos actualizados correctamente!",
				"message" => "Los datos del curso han sido actualizados exitosamente y se enviaron " . $notificaciones_enviadas . " notificaciones por correo",
				"notificaciones_enviadas" => $notificaciones_enviadas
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
						"RUTA_SERVICIO" => "PUT::/webinars/curso/fecha/",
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
					"title" =>  "No se pudieron actualizar los datos",
					"message" => "No se pudieron actualizar los datos <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
				];
			}
			else
			{
				$response = [
					"response" => "error",
					"title" => "No se pudieron actualizar los datos",
					"message" => "No se pudieron actualizar los datos. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
				];
			}
		}

		print_r(json_encode($response));
	}, $entidad."_update_webinars_curso_fecha");

// =================== DELETE-SINGLE-FECHA-WEBINAR =================== 
		$router->map( 'PUT', "$entidad/eliminar/fecha/", function(){

		global $database;

		$id_fecha	= $_REQUEST["id_fecha"];
		$response = array("response"=>"success");
		$data = $database->update(
			"TBL_WEBINARS_CURSOS_DETALLES",
			["ELIMINADO" => 1],
			["ID" => $id_fecha]
		);
		$response["data"] = $data->errorInfo();
		print_r(json_encode($response));

	}, $entidad."_delete_fecha");

//========== GET ALL USUARIOS EN UN CURSO USUARIOS ================= 
	$get_webinars_curso_usuarios = new GetDBOperation("TBL_WEBINARS_USUARIOS_PUBLICOS_CURSOS");
	$get_webinars_curso_usuarios->columns = ["ID_USUARIO_PUBLICO", "ID_CURSO"];
	$get_webinars_curso_usuarios->where = ["ID_CURSO" => $_REQUEST["id"],"ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/curso/usuarios/", function(){
		global $get_webinars_curso_usuarios;
		$response = $get_webinars_curso_usuarios->execute();
		print_r(json_encode($response));
	}, $entidad."_get_webinars_curso_usuarios");

// ================ GET ALL DETALLES RECURSOS EN UN CURSO  =================
	$get_webinars_curso_recursos_detalles = new GetDBOperation("TBL_WEBINARS_CURSO_RECURSOS");
	$get_webinars_curso_recursos_detalles->columns = ["ID","NOMBRE", "DESCRIPCION", "LINK"];
	$get_webinars_curso_recursos_detalles->where = ["ID_FECHA" => $_REQUEST["id"],"ID_INSTANCIA" => $INSTANCIA,"ARCHIVADO"=>0];
	$router->map( 'GET', "$entidad/curso/recursos/", function(){
		global $get_webinars_curso_recursos_detalles;
		$response = $get_webinars_curso_recursos_detalles->execute();
		print_r(json_encode($response));
	}, $entidad."_get_webinars_curso_recursos_detalles");

// ================ INSERT RECURSO A CURSO =======
	$insert_webinars_recurso = new InsertDBOperation("TBL_WEBINARS_CURSO_RECURSOS",["ID_FECHA","NOMBRE","DESCRIPCION","ARCHIVO","LINK"]);
	$insert_webinars_recurso->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$router->map("POST","$entidad/recurso/",function() { 
		global $insert_webinars_recurso, $database;
		$json =	file_get_contents("php://input"); 
		$cliente =	json_decode($json); 
		$response = $insert_webinars_recurso->execute();
		print_r(json_encode($response));

	}, $entidad."insert_webinars_recurso");

// ================ GET SINGLE DETALLES RECURSO EN UN CURSO  =================
	$get_webinars_curso_recurso_detalles = new GetByDBOperation("TBL_WEBINARS_CURSO_RECURSOS");
	$get_webinars_curso_recurso_detalles->columns = ["ID","NOMBRE", "DESCRIPCION", "ARCHIVO","LINK"];
	$get_webinars_curso_recurso_detalles->where = ["ID" => $_REQUEST["id"],"ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/curso/recurso/", function(){
		global $get_webinars_curso_recurso_detalles;
		$response = $get_webinars_curso_recurso_detalles->execute();
		print_r(json_encode($response));
	}, $entidad."_get_webinars_curso_recurso_detalles");

// ================ UPDATE RECURSO ================= 
	$update_webinars_recurso = new UpdateDBOperation("TBL_WEBINARS_CURSO_RECURSOS",  ["NOMBRE", "DESCRIPCION", "ARCHIVO", "LINK"], "ID");
	$router->map( 'PUT', "$entidad/recurso/", function(){
		global $update_webinars_recurso, $database;
		$response = $update_webinars_recurso->execute();
		print_r(json_encode($response));
	}, $entidad."_update_webinars_recurso");

// ================ GET ALL CUPONES ================= 
	$get_webinars_cupones = new GetDBOperation("TBL_WEBINARS_CUPONES");
	$get_webinars_cupones->columns = ["ID", "CUPON", "TIPO", "VALOR", "MINIMO_COMPRA", "CONTADOR", "LIMITE", "ACTIVO", "FECHA_CREACION", "FECHA_ACTUALIZACION"];
	$get_webinars_cupones->where = ["ID_INSTANCIA" => $INSTANCIA, "ORDER" => ["FECHA_CREACION" => "DESC"]];
	$router->map( 'GET', "$entidad/cupones/", function(){
		global $get_webinars_cupones;
		$response = $get_webinars_cupones->execute();
		print_r(json_encode($response));
	}, $entidad."get_webinars_cupones");
// ================ GET IMAGENES FOR REPORTE ================= 
	$get_webinars_reporte_imagenes = new GetDBOperation("TBL_ELEARNING_REPORTE_IMAGENES");
	$get_webinars_reporte_imagenes->columns = '*';
	$get_webinars_reporte_imagenes->where = ["ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/reporte_imagenes/", function(){
		global $get_webinars_reporte_imagenes;
		$response = $get_webinars_reporte_imagenes->execute();
		print_r(json_encode($response));
	}, $entidad."get_webinars_reporte_imagenes");

// ================ GET SIGLE CUPON ================= 
	$get_webinars_cupon = new GetByDBOperation("TBL_WEBINARS_CUPONES");
	$get_webinars_cupon->columns = ["ID", "CUPON", "TIPO", "VALOR", "MINIMO_COMPRA", "LIMITE", "ACTIVO","FECHA_CREACION","FECHA_ACTUALIZACION"];
	$get_webinars_cupon->where = ["ID" => $_REQUEST["id"],"ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/cupon/", function(){
		global $get_webinars_cupon;
		$response = $get_webinars_cupon->execute();
		print_r(json_encode($response));
	}, $entidad."get_webinars_cupon");
// ================ GET SIGLE CUPON BY NAME ================= 
	$get_webinars_cupon_by_name = new GetByDBOperation("TBL_WEBINARS_CUPONES");
	$get_webinars_cupon_by_name->columns = ["ID", "CUPON", "TIPO", "VALOR", "MINIMO_COMPRA"];
	$get_webinars_cupon_by_name->where = ["CUPON" => $_REQUEST["cupon"], "ACTIVO" => 1, "ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/cupon_by_name/", function(){
		global $get_webinars_cupon_by_name, $database, $INSTANCIA;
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
		$response = $get_webinars_cupon_by_name->execute();
		print_r(json_encode($response));
	}, $entidad."_get_webinars_cupon_by_name");


// ================ INSERT CUPON ================= 
	$insert_webinar_cupon = new InsertDBOperation("TBL_WEBINARS_CUPONES", []);
	$insert_webinar_cupon->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$insert_webinar_cupon->add_external_value("USUARIO_CREACION", $USUARIO);
	$router->map( 'POST', "$entidad/cupon/", function(){
		global $insert_webinar_cupon, $database, $INSTANCIA;
		$response = $insert_webinar_cupon->execute();
		print_r(json_encode($response));
	}, $entidad."_insert_webinar_cupon");
// ================ UPDATE CUPON ================= 

$update_webinar_cupon = new UpdateDBOperation("TBL_WEBINARS_CUPONES",  [], "ID");
$update_webinar_cupon->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);
$router->map( 'PUT', "$entidad/cupon/", function(){
	global $update_webinar_cupon, $database;

	$response = $update_webinar_cupon->execute();
	print_r(json_encode($response));
}, $entidad."_update_webinar_cupon");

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
	},  $entidad."_update_webinars_cupon_uso");

// ================ UPDATE PROFESOR ORDEN ================= 
$update_webinars_orden_profesor = new UpdateDBOperation("TBL_WEBINARS_CURSO_PROFESORES",  ["ORDEN"], "ID");
$router->map( 'PUT', "$entidad/curso/orden_profesores/", function(){
	global $update_webinars_orden_profesor, $database;
	$response = $update_webinars_orden_profesor->execute();
	print_r(json_encode($response));
}, $entidad."_update_webinars_orden_profesor");

// ================ UPDATE TEMA ORDEN ================= 
$update_webinars_orden_tema = new UpdateDBOperation("TBL_WEBINARS_CURSO_TEMAS",  ["ORDEN"], "ID");
$router->map( 'PUT', "$entidad/curso/orden_temario/", function(){
	global $update_webinars_orden_tema, $database;
	$response = $update_webinars_orden_tema->execute();
	print_r(json_encode($response));
}, $entidad."_update_webinars_orden_temario");

// ================ VALIDAR INSCRIPCION INSTANCIA-USUARIO-CURSO(FECHA) ================= 
	$router->map( 'GET', "$entidad/validar_compra_repetida/", function() {
		global $database, $INSTANCIA;
		if($database->has(
			"TBL_WEBINARS_PAGO",
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_WEBINAR" => $_REQUEST["webinar"],
				"ID_USUARIO" => $_REQUEST["usuario"],
				"ARCHIVADO" => 0,
				"STATUS" => ["pagada", "creada", "plazos"]
			]
		)) {
			$response = ["response" => "success", "message" => "Este usuario ya esta inscrito a este curso en esa fecha por favor elije otra"];
			print_r(json_encode($response));
			die();
		}
		$response = ["response" => "error", "message" => "No se econtraron registros con esos parámetros "];
		print_r(json_encode($response));
	}, $entidad."_get_validar_compra_repetida");

// ================ GET NOTIFICACIONES ==========
$router->map('GET', "$entidad/notificaciones", function() {
	global $database, $INSTANCIA;
	$response = $database->select(
		'TBL_WEBINARS_CURSOS_NOTIFICACIONES',
		'*',
		[
			'ID_INSTANCIA' => $INSTANCIA,
			'ID_WEBINAR' => $_REQUEST["webinar"]
		]
	);
	$response = [
		"response" => "success",
		"data" => $response
	];
	print_r(json_encode($response));
}, $entidad."_get_notificaciones");

// ================ ADD NOTIFICACIONES ==========
$router->map('POST', "$entidad/notificaciones", function() {
	global $database, $INSTANCIA;
	$data = file_get_contents("php://input");
	$data = json_decode($data, true);

	$database->insert(
		'TBL_WEBINARS_CURSOS_NOTIFICACIONES',
		[
			'ID_INSTANCIA' => $INSTANCIA,
			'ID_WEBINAR' => $data["webinar"],
			'TEXTO' => $data["texto"]
		]
	);
	$response = [
		"response" => "success"
	];
	print_r(json_encode($response));
}, $entidad."_post_notificaciones");

// =================== DELETE RECURSO WEBINAR ==========================
	$router->map( 'PUT', "$entidad/eliminar/recurso/webinar/", function() {
		global $database;
		$id_recurso = $_REQUEST["id_recurso"];
		$response = array("response"=>"success");
		$data = $database->update(
			"TBL_WEBINARS_CURSO_RECURSOS",
			["ARCHIVADO" => 1],
			["ID" => $id_recurso]
		);
		$response["data"] = $data->errorInfo();
		print_r(json_encode($response));
	}, $entidad."_delete_recurso_webinar");

// ================ GET EVENTOS POR AÑO NO BORRADOS ==========
	$get_webinars_eventos_no_borrados = new GetDBOperation("TBL_WEBINARS_CALENDARIO_EVENTOS");
	$get_webinars_eventos_no_borrados->columns = ["ID", "ID_INSTANCIA", "TITULO", "FECHA_INICIO", "FECHA_FIN"];
	$get_webinars_eventos_no_borrados->where = [
		"OR" => [
			"FECHA_INICIO[<>]" => [date("Y-m-d H:i:s", mktime(0,0,0,1,1,$_REQUEST["year"])), date("Y-m-d H:i:s", mktime(23,59,59,12,31,$_REQUEST["year"]))],
			"FECHA_FIN[<>]" => [date("Y-m-d H:i:s", mktime(0,0,0,1,1,$_REQUEST["year"])), date("Y-m-d H:i:s", mktime(23,59,59,12,31,$_REQUEST["year"]))]
		], 
		"ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO"=> 0];
	$router->map( 'GET', "$entidad/eventos/no_borrados/", function(){
		global $get_webinars_eventos_no_borrados;
		$response = $get_webinars_eventos_no_borrados->execute();
		print_r(json_encode($response));
	}, $entidad."get_webinars_eventos_no_borrados");

// ================ GET EVENTOS POR RANGO NO BORRADOS ==========
$get_webinars_eventos_no_borrados = new GetDBOperation("TBL_WEBINARS_CALENDARIO_EVENTOS");
$get_webinars_eventos_no_borrados->columns = ["ID", "ID_INSTANCIA", "TITULO", "FECHA_INICIO", "FECHA_FIN"];
$get_webinars_eventos_no_borrados->where = [
	"OR" => [
		"FECHA_INICIO[<>]" => [$_REQUEST["start"], $_REQUEST["end"]],
		"FECHA_FIN[<>]" => [$_REQUEST["start"], $_REQUEST["end"]]
	], 
	"ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO"=> 0];
$router->map( 'GET', "$entidad/eventos/no_borrados/rango/", function(){
	global $get_webinars_eventos_no_borrados;
	$response = $get_webinars_eventos_no_borrados->execute();
	print_r(json_encode($response));
}, $entidad."get_webinars_eventos_rango_no_borrados");

// ================ GET SINGLE EVENTO ============
	$get_webinars_evento = new GetByDBOperation("TBL_WEBINARS_CALENDARIO_EVENTOS");
	$get_webinars_evento->columns = ["ID", "ID_INSTANCIA", "TITULO", "FECHA_INICIO", "FECHA_FIN"];
	$get_webinars_evento->where = ["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0];
	$router->map( 'GET', "$entidad/evento/", function(){
		global $get_webinars_evento;
		$response = $get_webinars_evento->execute();
		print_r(json_encode($response));
	}, $entidad."_get_webinars_evento");

// ================ INSERT EVENTO ================
	$insert_webinars_evento = new InsertDBOperation("TBL_WEBINARS_CALENDARIO_EVENTOS", ["TITULO", "FECHA_INICIO", "FECHA_FIN"]);
	$insert_webinars_evento->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$router->map( 'POST', "$entidad/evento/", function(){
		global $insert_webinars_evento, $database, $INSTANCIA;
		$response = $insert_webinars_evento->execute();
		print_r(json_encode($response));
	}, $entidad."_insert_webinars_evento");

// ================ UPDATE EVENTO ================
	$update_webinars_evento = new UpdateDBOperation("TBL_WEBINARS_CALENDARIO_EVENTOS", ["TITULO", "FECHA_INICIO", "FECHA_FIN"], "ID");
	$router->map( 'PUT', "$entidad/evento/", function(){
		global $update_webinars_evento, $database;
		$response = $update_webinars_evento->execute();
		print_r(json_encode($response));
	}, $entidad."_update_webinars_evento");

// ================ DELETE EVENTO ================
	$delete_webinars_evento = new UpdateDBOperation("TBL_WEBINARS_CALENDARIO_EVENTOS", ["ARCHIVADO"], "ID");
	$router->map( 'PUT', "$entidad/evento/eliminar/", function(){
		global $delete_webinars_evento, $database;
		$response = $delete_webinars_evento->execute();
		print_r(json_encode($response));
	}, $entidad."_delete_webinars_evento");

	
// ================ GET NOTIFICACIONES ORDENADAS MAS RECIENTES ==========
$router->map('GET', "$entidad/notificaciones/recientes", function() {
	global $database, $INSTANCIA;
	$response = $database->select(
		'TBL_WEBINARS_CURSOS_DETALLES',
		[
			"[><]TBL_WEBINARS_CURSOS" => ["ID_WEBINAR" => "ID"],
			"[><]TBL_WEBINARS_CURSOS_NOTIFICACIONES" => ["ID" => "ID_WEBINAR"]
		],
		[
			"TBL_WEBINARS_CURSOS_NOTIFICACIONES.ID",
			"TBL_WEBINARS_CURSOS.NOMBRE",
			"TBL_WEBINARS_CURSOS_DETALLES.FECHA_INICIO",
			"TBL_WEBINARS_CURSOS_DETALLES.FECHA_FINAL",
			"TBL_WEBINARS_CURSOS_NOTIFICACIONES.TEXTO"
		],
		[
			'TBL_WEBINARS_CURSOS_NOTIFICACIONES.ID_INSTANCIA' => $INSTANCIA,
			'ORDER' => ["TBL_WEBINARS_CURSOS_NOTIFICACIONES.FECHA_CREACION" => "DESC"]
		]
	);
	$response = [
		"response" => "success",
		"data" => $response
	];
	print_r(json_encode($response));
}, $entidad."_get_notificaciones_recientes");

// ============== GET EMAILS USUARIOS DE WEBINAR PARA ENVIAR NOTIFICACION =====
$router->map('GET', "$entidad/notificaciones/emails_usuarios/", function(){
	global $database, $INSTANCIA;
	$response = $database->select(
		'TBL_WEBINARS_PAGO',
		[
			"[><]TBL_WEBINARS_USUARIOS" => ["ID_USUARIO" => "ID"],
			"[><]TBL_WEBINARS_CURSOS_DETALLES" => ["ID_WEBINAR" => "ID"]
		],
		[
			"TBL_WEBINARS_USUARIOS.EMAIL"
		],
		[
			"TBL_WEBINARS_CURSOS.ID_INSTANCIA" => $INSTANCIA,
			"TBL_WEBINARS_CURSOS_DETALLES.ID" => $_REQUEST["id"],
			"TBL_WEBINARS_PAGO.STATUS" => "pagada"
		]
	);
	$response = [
		"response" => "success",
		"data" => $response
	];
	print_r(json_encode($response));
}, $entidad."_get_notificaciones_emails_usuarios");
//================= GET ALL RESPUESTAS ENCUESTA ================
$router->map('GET',"$entidad/webinars/getAnswers",function(){
	global $database, $INSTANCIA;
	$data = $database->select("TBL_ENCUESTAS_RESPUESTAS",["ID","ID_INSTANCIA","ID_USUARIO","RESPUESTAS","CONTESTADO","FECHA_ACTUALIZACION"],["ACTIVO"=>0]);
	$response = array("response"=>"success","data"=>$data);
	print_r(json_encode($response));
},$entidad."_get_webinars_get_answers");


// ================= GET ASIGNACIONES BY TEMA =================
	$get_webinars_asignaciones = new GetDBOperation("TBL_WEBINARS_TAREAS_ASIGNACIONES");
	$get_webinars_asignaciones->columns = ["ID", "ID_INSTANCIA", "TITULO", "INSTRUCCIONES", "DOCUMENTOS_ADJUNTOS", "PUNTUACION_MAXIMA", "FECHA_LIMITE"];
	$get_webinars_asignaciones->where = ["ID_INSTANCIA" => $INSTANCIA, "ID_TEMA" => $_REQUEST["tema"]];
	$router->map( 'GET', "$entidad/asignaciones/", function(){
		global $get_webinars_asignaciones;
		$response = $get_webinars_asignaciones->execute();

		if($response["response"] == "success")
			foreach($response["data"] as $i => $asignacion)
				$response["data"][$i]["DOCUMENTOS_ADJUNTOS"] = json_decode($asignacion["DOCUMENTOS_ADJUNTOS"]);

		print_r(json_encode($response));
	}, $entidad."_get_webinars_asignaciones");


// ================= GET ASIGNACIONES BY TEMA NO BORRADAS =================
$get_webinars_asignaciones_no_borradas = new GetDBOperation("TBL_WEBINARS_TAREAS_ASIGNACIONES");
$get_webinars_asignaciones_no_borradas->columns = ["ID", "ID_INSTANCIA", "TITULO", "INSTRUCCIONES", "DOCUMENTOS_ADJUNTOS", "PUNTUACION_MAXIMA", "FECHA_LIMITE"];
$get_webinars_asignaciones_no_borradas->where = ["ID_INSTANCIA" => $INSTANCIA, "ID_TEMA" => $_REQUEST["tema"], "ARCHIVADO" => 0];
$router->map( 'GET', "$entidad/asignaciones/no_borradas/", function(){
	global $get_webinars_asignaciones_no_borradas;
	$response = $get_webinars_asignaciones_no_borradas->execute();

	if($response["response"] == "success")
		foreach($response["data"] as $i => $asignacion)
			$response["data"][$i]["DOCUMENTOS_ADJUNTOS"] = json_decode($asignacion["DOCUMENTOS_ADJUNTOS"]);

	print_r(json_encode($response));
}, $entidad."_get_webinars_asignaciones_no_borradas");


// ================= GET SINGLE ASIGNACION =================
$get_webinars_asignacion = new GetDBOperation("TBL_WEBINARS_TAREAS_ASIGNACIONES");
$get_webinars_asignacion->columns = ["ID", "ID_INSTANCIA", "ID_TEMA", "TITULO", "INSTRUCCIONES", "DOCUMENTOS_ADJUNTOS", "PUNTUACION_MAXIMA", "FECHA_LIMITE"];
$get_webinars_asignacion->where = ["ID_INSTANCIA" => $INSTANCIA, "ID" => $_REQUEST["id"], "ARCHIVADO" => 0];
$router->map( 'GET', "$entidad/asignacion/", function(){
	global $get_webinars_asignacion;
	$response = $get_webinars_asignacion->execute();

	if($response["response"] == "success")
		foreach($response["data"] as $i => $asignacion)
			$response["data"][$i]["DOCUMENTOS_ADJUNTOS"] = json_decode($asignacion["DOCUMENTOS_ADJUNTOS"]);

	print_r(json_encode($response));
}, $entidad."_get_webinars_asignacion");


// ================= INSERT ASIGNACION =================
	$router->map( 'POST', "$entidad/asignacion/", function(){
		global $database, $INSTANCIA;

		$data = file_get_contents("php://input");
		$data = json_decode($data, false);

		$documentos = json_encode($data->DOCUMENTOS_ADJUNTOS, 1);

		$response = ["response"=>"success", "message"=>"Se ha insertado la asignación"];

		$database->insert("TBL_WEBINARS_TAREAS_ASIGNACIONES",
		[
			"ID_INSTANCIA" => $INSTANCIA,
			"ID_TEMA" => $data->ID_TEMA,
			"TITULO" => $data->TITULO, 
			"INSTRUCCIONES" => $data->INSTRUCCIONES, 
			"DOCUMENTOS_ADJUNTOS" => $documentos,
			"PUNTUACION_MAXIMA" => $data->PUNTUACION_MAXIMA, 
			"FECHA_LIMITE" => $data->FECHA_LIMITE
		]);

		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r(json_encode($response));
			die();
		}

		print_r(json_encode($response));

	}, $entidad."_insert_webinars_asignacion");


// ================= UPDATE ASIGNACION =================
	$router->map( 'PUT', "$entidad/asignacion/", function(){
		global $database, $INSTANCIA;

		$data = file_get_contents("php://input");
		$data = json_decode($data, false);

		$documentos = json_encode($data->DOCUMENTOS_ADJUNTOS, 1);

		$response = ["response"=>"success", "message"=>"Se ha actualizado la asignación"];

		$database->update("TBL_WEBINARS_TAREAS_ASIGNACIONES",
		[
			"ID_TEMA" => $data->ID_TEMA,
			"TITULO" => $data->TITULO, 
			"INSTRUCCIONES" => $data->INSTRUCCIONES, 
			"DOCUMENTOS_ADJUNTOS" => $documentos,
			"PUNTUACION_MAXIMA" => $data->PUNTUACION_MAXIMA, 
			"FECHA_LIMITE" => $data->FECHA_LIMITE
		], ["ID" => $data->ID, "ID_INSTANCIA" => $INSTANCIA]);

		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r(json_encode($response));
			die();
		}

		print_r(json_encode($response));

	}, $entidad."_update_webinars_asignacion");


// ================= DELETE ASIGNACION =================
	$router->map( 'DELETE', "$entidad/asignacion/", function(){
		global $database, $INSTANCIA;

		$response = ["response"=>"success", "message"=>"Se ha borrado la asignación"];

		$database->update("TBL_WEBINARS_TAREAS_ASIGNACIONES",
		[
			"ARCHIVADO" => 1
		], 
		[
			"ID_INSTANCIA" => $INSTANCIA,
			"ID" => $_REQUEST["id"]
		]);

		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r(json_encode($response));
			die();
		}

		print_r(json_encode($response));

	}, $entidad."_delete_webinars_asignacion");


// ================= GET TAREAS BY ASIGNACION =================
	$get_webinars_tareas = new GetDBOperation("TBL_WEBINARS_TAREAS_ENTREGADAS");
	$get_webinars_tareas->columns = ["ID", "ID_INSTANCIA", "ID_USUARIO", "DOCUMENTOS_ADJUNTOS", "PUNTUACION", "FECHA_ENTREGA"];
	$get_webinars_tareas->where = ["ID_INSTANCIA" => $INSTANCIA, "ID_ASIGNACION" => $_REQUEST["asignacion"]];
	$router->map( 'GET', "$entidad/tareas/", function(){
		global $get_webinars_tareas;
		$response = $get_webinars_tareas->execute();

		if($response["response"] == "success")
			foreach($response["data"] as $i => $tarea)
				$response["data"][$i]["DOCUMENTOS_ADJUNTOS"] = json_decode($tarea["DOCUMENTOS_ADJUNTOS"]);

		print_r(json_encode($response));
	}, $entidad."_get_webinars_tareas");


// ================= GET TAREAS BY ASIGNACION NO BORRADAS =================
	$get_webinars_tareas_no_borradas = new GetDBOperation("TBL_WEBINARS_TAREAS_ENTREGADAS");
	$get_webinars_tareas_no_borradas->columns = ["ID", "ID_INSTANCIA", "ID_USUARIO", "DOCUMENTOS_ADJUNTOS", "PUNTUACION", "FECHA_ENTREGA"];
	$get_webinars_tareas_no_borradas->where = ["ID_INSTANCIA" => $INSTANCIA, "ID_ASIGNACION" => $_REQUEST["asignacion"], "ARCHIVADO" => 0];
	$router->map( 'GET', "$entidad/tareas/no_borradas/", function(){
		global $get_webinars_tareas_no_borradas;
		$response = $get_webinars_tareas_no_borradas->execute();

		if($response["response"] == "success")
			foreach($response["data"] as $i => $tarea)
				$response["data"][$i]["DOCUMENTOS_ADJUNTOS"] = json_decode($tarea["DOCUMENTOS_ADJUNTOS"]);

		print_r(json_encode($response));
	}, $entidad."_get_webinars_tareas_no_borradas");


// ================= GET SINGLE TAREA =================
	$get_webinars_tarea = new GetDBOperation("TBL_WEBINARS_TAREAS_ENTREGADAS");
	$get_webinars_tarea->columns = ["ID", "ID_INSTANCIA", "ID_ASIGNACION", "ID_USUARIO", "DOCUMENTOS_ADJUNTOS", "PUNTUACION", "FECHA_ENTREGA"];
	$get_webinars_tarea->where = ["ID_INSTANCIA" => $INSTANCIA, "ID" => $_REQUEST["id"], "ARCHIVADO" => 0];
	$router->map( 'GET', "$entidad/tarea/", function(){
		global $get_webinars_tarea;
		$response = $get_webinars_tarea->execute();

		if($response["response"] == "success")
			foreach($response["data"] as $i => $tarea)
				$response["data"][$i]["DOCUMENTOS_ADJUNTOS"] = json_decode($tarea["DOCUMENTOS_ADJUNTOS"]);

		print_r(json_encode($response));
	}, $entidad."_get_webinars_tarea");


// ================= CALIFICAR TAREA =================
	$router->map( 'PUT', "$entidad/tarea/calificar/", function(){
		global $database, $INSTANCIA;

		$data = file_get_contents("php://input");
		$data = json_decode($data, false);

		$response = ["response"=>"success", "message"=>"Se ha calificado la tarea"];

		$database->update("TBL_WEBINARS_TAREAS_ENTREGADAS",
		[
			"PUNTUACION" => $data->PUNTUACION,
		], 
		[
			"ID_INSTANCIA" => $INSTANCIA,
			"ID" => $data->ID
		]);

		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r(json_encode($response));
			die();
		}
		print_r(json_encode($response));

	}, $entidad."_update_webinars_calificar_tarea");
// =============== UPLOAD EXCEL USUARIOS  ==================

$router->map( 'POST', "$entidad/upload/bulk/cargar-usuarios-excel/", function(){
	global $database, $TOKEN, $INSTANCIA, $global_repopath;

	$output_dir = $global_repopath . '/bulk_insert/webinars/usuarios/';
	//print_r(scandir($output_dir));
	//print($output_dir);
	//print($_FILES["myFile"]);
	if(isset($_FILES["myFile"]))
	{
		$ret = array();
		
		$response = array();
		
		$error = $_FILES["myFile"]["error"];
	
		if(!is_array($_FILES["myFile"]["name"])) //single file
		{
			$ext = pathinfo($_FILES["myFile"]["name"], PATHINFO_EXTENSION);
		 	$fileName = date('YmdHis').md5(date("YmdHisu").uniqid()).".".$ext;

			// $ext = pathinfo($_FILES["myFile"]["name"], PATHINFO_EXTENSION);
			// $fileName = $TOKEN.".".$ext;

			$fileExists = $output_dir."/".$fileName;

			  if(file_exists($fileExists)){
				  $response["response"] = "error";
				$response["message"] = "Hay un archivo en proceso";
				  echo json_encode($response);
				  die();
			  }
			 $moved = move_uploaded_file($_FILES["myFile"]["tmp_name"],$output_dir."/".$fileName);
			 if ($moved) {
				 $response["response"] = "success";
				$response["message"] = "El archivo se ha guardado correctamente";
				$response["filename"] = $fileName;
				  echo json_encode($response);
			 }
			else{
				$response["response"] = "error";
				$response["message"] = "No se ha podido cargar el archivo";
				  echo json_encode($response);
			}
		}
		else  //Multiple files, file[]
		{
			$response["response"] = "error";
			$response["message"] = "No se aceptan multiples archivos";
			  echo json_encode($response);
			die();
		
		}
	   
	 }
	 
}, $entidad."_upload_bulk_cargar-usuarios-excel");


// ================ CARGA MASIVA DE PRODUCTOS DESDE EXCEL CON OPCIONES DE CARGA ================= 

$router->map( 'POST', "$entidad/bulk/cargar-usuarios-excel/", function(){

	global $global_repopath, $database, $INSTANCIA, $USUARIO;
	global $inputFileName, $sheet_data, $i_columnas, $columnas_adicionales, $registros_insertados, $lineas_de_error, $usuario, $usuarios_inscritos;
	$response = [];
	$json = file_get_contents("php://input"); 
	$usuario =	json_decode($json);

	$inputFileType = 'Xlsx';
	$inputFileName = $global_repopath . '/bulk_insert/webinars/usuarios/'.$usuario->FILE;
	
	//Verifica que el archivo exista
	if ( ! file_exists($inputFileName) ) {
		$response["response"] = "error";
		$response["message"] = "No se encuentra el archivo para cargar";
		print_r(json_encode($response));
		die();
	}

	$reader = PhpOffice\PhpSpreadsheet\IOFactory::createReader($inputFileType);
	$spreadsheet = $reader->load($inputFileName);
	$sheet_data = $spreadsheet->getActiveSheet()->toArray(null, false, true, false);
	for ($i=0; $i < count($sheet_data); $i++) { 
		$sheet_data[$i] = array_map('trim', $sheet_data[$i]);
	}
	$columnas = $sheet_data[0];

	$i_columnas = [];

	$columnas_requeridas = ["NOMBRE", "APELLIDOS", "EMAIL", "TIPO", "ID", "TIPO_DE_PAGO", "TOTAL", "PAGA_CON", "CAMBIO","USUARIO", "TELEFONO", "FECHA_NACIMIENTO", "CUPON", "STATUS" ];
	$columnas_faltantes = [];

	// Validar que existen todas las columnas requeridas
	for ($i=0; $i < count($columnas_requeridas); $i++) { 
		if ( ! in_array($columnas_requeridas[$i], $columnas) ) {
			array_push($columnas_faltantes, $columnas_requeridas[$i]);
		}
	}
	if(count($columnas_faltantes) > 0) {
		$response["response"] = "error";
		$response["message"] = "El archivo debe contener la(s) columna(s) " . implode(",",$columnas_faltantes);
		print_r(json_encode($response));
		unlink($inputFileName);
		die();
	}
	for ($i=0; $i < count($columnas) ; $i++) { 
		$columnas[$i] = trim($columnas[$i]);
		$i_columnas[$columnas[$i]] = $i; // Mapear columnas a indices
	}

	// hasta aquí sí llega
	
	$lineas_de_error = [];
	$emails_info = [];
	// Crea un rollback, en caso de algun error no inserta o actualiza los datos
	$database->action(function($database) use (&$emails_info){
		// se acceden a las variables del scope

		global $INSTANCIA, $inputFileName, $sheet_data, $i_columnas, $registros_insertados, $usuarios_inscritos, $lineas_de_error, $response;

		for ($i=1; $i < count($sheet_data); $i++) {
			if ( is_null($sheet_data[$i][0]) ) {
				break;
			}

			$usuario_id = $database->get("TBL_WEBSITE_USUARIOS_PUBLICOS", "ID", ["ID_INSTANCIA"=>$INSTANCIA,"EMAIL"=>trim($sheet_data[$i][$i_columnas["EMAIL"]])]);

			if ( ! $usuario_id ) { // Si no existe el USUARIO en TBL_WEBSITE_USUARIOS_PUBLICOS se debe insertar
				if( trim($sheet_data[$i][$i_columnas["NOMBRE"]]) != ""){
					$to_insert = [
						"ID_INSTANCIA"=>$INSTANCIA,
						"NOMBRE"=>trim($sheet_data[$i][$i_columnas["NOMBRE"]]),
						"APELLIDOS"=>trim($sheet_data[$i][$i_columnas["APELLIDOS"]]),
						"EMAIL"=>trim($sheet_data[$i][$i_columnas["EMAIL"]]),
						"USUARIO"=>trim($sheet_data[$i][$i_columnas["USUARIO"]]),
						"TELEFONO"=>trim($sheet_data[$i][$i_columnas["TELEFONO"]])
					];
					$database->insert("TBL_WEBSITE_USUARIOS_PUBLICOS", $to_insert);
					if ( $database->error()[1] > 0) {
						array_push($lineas_de_error, ["linea" => $i+1, "message"=> $database->error()[2]]);
					}
					
					$usuario_id = $database->id();
				}
			}

			$usuario_webinar_id = $database->get("TBL_WEBINARS_USUARIOS", "ID", ["ID_INSTANCIA"=>$INSTANCIA,"ID_USUARIO_PUBLICO"=>$usuario_id]);

			if ( ! $usuario_webinar_id ) { // Si no existe el USUARIO en TBL_WEBINARS_CURSOS_DETALLES se debe insertar
				if ( trim($sheet_data[$i][$i_columnas["NOMBRE"]]) != ""){
					$to_insert = [
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_USUARIO_PUBLICO" => $usuario_id,
						"NOMBRE"=>trim($sheet_data[$i][$i_columnas["NOMBRE"]]),
						"APELLIDO"=>trim($sheet_data[$i][$i_columnas["APELLIDOS"]]),
						"EMAIL"=>trim($sheet_data[$i][$i_columnas["EMAIL"]]),
						"TELEFONO"=>trim($sheet_data[$i][$i_columnas["TELEFONO"]]),
						"FECHA_NACIMIENTO"=>trim($sheet_data[$i][$i_columnas["FECHA_NACIMIENTO"]]),	
					];
					$database->insert("TBL_WEBINARS_USUARIOS", $to_insert);
					if ( $database->error()[1] > 0) {
						array_push($lineas_de_error, ["linea" => $i+1, "message"=> $database->error()[2]]);
					}

					$usuario_webinar_id = $database->id();
					$registros_insertados++;
				}
			}
			

			$id_webinar_detalles = trim($sheet_data[$i][$i_columnas["ID"]]);

			if (
				strtolower(trim($sheet_data[$i][$i_columnas["TIPO"]])) == "webinar" && !$database->get("TBL_WEBINARS_PAGO", "ID", [
					"AND" => [
						"ID_WEBINAR"=>$id_webinar_detalles,
						"ID_INSTANCIA"=>$INSTANCIA,
						"ID_USUARIO"=>$usuario_webinar_id,
						"ARCHIVADO" => 0
					]
				])
			) { // Si el usuario no está inscrito se inserta en la tabla TBL_WEBINARS_PAGO

				$info_webinar = $database->get("TBL_WEBINARS_CURSOS_DETALLES", 
				[
					"[>]TBL_WEBINARS_CURSOS" => ["TBL_WEBINARS_CURSOS_DETALLES.ID_WEBINAR" => "ID"]
				],
				["TBL_WEBINARS_CURSOS.ID", "TBL_WEBINARS_CURSOS.NOMBRE"], 
				["TBL_WEBINARS_CURSOS.ID_INSTANCIA"=>$INSTANCIA, "TBL_WEBINARS_CURSOS_DETALLES.ID" => $id_webinar_detalles]);
	
				if (!$info_webinar) {
					array_push($lineas_de_error, ["linea" => $i+1, "message"=> $database->error()[2]]);
					break;
				}
				
				$to_insert = [
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_WEBINAR"=>$id_webinar_detalles,
					"ID_USUARIO" => $usuario_webinar_id,
					"TIPO_DE_PAGO"=>trim($sheet_data[$i][$i_columnas["TIPO_DE_PAGO"]]),
					"CUPON"=>trim($sheet_data[$i][$i_columnas["CUPON"]]),
					"TOTAL"=>trim($sheet_data[$i][$i_columnas["TOTAL"]]),
					"PAGA_CON"=>trim($sheet_data[$i][$i_columnas["PAGA_CON"]]),
					"CAMBIO"=>trim($sheet_data[$i][$i_columnas["CAMBIO"]]),
					"STATUS"=>trim($sheet_data[$i][$i_columnas["STATUS"]])
				];
				$database->insert("TBL_WEBINARS_PAGO", $to_insert);
				if ( $database->error()[1] > 0) {
					array_push($lineas_de_error, ["linea" => $i+1, "message"=> $database->error()[2]]);
				}

				array_push($emails_info, [
					"EMAIL" => $sheet_data[$i][$i_columnas["EMAIL"]],
					"VARIABLES" => [
						"NOMBRE_CURSO" => $info_webinar["NOMBRE"]
					]
				]);
				//Insetar cursos automaticamente
				$insert_pago_cursos = [];
				$cursos_datos = $database->select("TBL_WEBINARS_CURSOS_INSCRIPCION_AUTOMATICA",
				[
					"[>]TBL_CUSTOM_CURSOS" => ["TBL_WEBINARS_CURSOS_INSCRIPCION_AUTOMATICA.ID_CUSTOM_CURSO" => "ID"]
				],
				[
					"TBL_WEBINARS_CURSOS_INSCRIPCION_AUTOMATICA.ID_CUSTOM_CURSO",
					"TBL_CUSTOM_CURSOS.NOMBRE"
				], 
				["TBL_WEBINARS_CURSOS_INSCRIPCION_AUTOMATICA.ARCHIVADO" => 0, "TBL_WEBINARS_CURSOS_INSCRIPCION_AUTOMATICA.ID_WEBINAR" => $info_webinar["ID"]]);

				foreach($cursos_datos as $curso) {
					if(!$database->get("TBL_WEBINARS_PAGO", "ID", [
						"AND" => [
							"ID_CURSO" => $curso["ID_CUSTOM_CURSO"],
							"ID_INSTANCIA"=>$INSTANCIA,
							"ID_USUARIO"=>$usuario_webinar_id,
							"STATUS" => ["pagada" /*,"creada"*/],
							"ARCHIVADO" => 0
						]
					]
					)) {
						$new_pago_curso = [
							"ID_INSTANCIA" => $INSTANCIA,
							"ID_CURSO"=>$curso["ID_CUSTOM_CURSO"],
							"ID_USUARIO" => $usuario_webinar_id,
							"TIPO_DE_PAGO"=>trim($sheet_data[$i][$i_columnas["TIPO_DE_PAGO"]]),
							"TOTAL"=> 0,
							"STATUS"=>trim($sheet_data[$i][$i_columnas["STATUS"]]),
							"LUGAR_INSCRIPCION" => "panel",
						];
						array_push($insert_pago_cursos, $new_pago_curso);
						array_push($emails_info, [
							"EMAIL" => $sheet_data[$i][$i_columnas["EMAIL"]],
							"VARIABLES" => [
								"NOMBRE_CURSO" => $curso["NOMBRE"]
							]
						]);
					}
	
				}
				if(count($insert_pago_cursos) > 0) {
					$data = $database->insert("TBL_WEBINARS_PAGO", $insert_pago_cursos);
					if ($data->rowCount() !== count($insert_pago_cursos)) {
						array_push($lineas_de_error, ["linea" => $i+1, "message"=> $database->error()[2]]);
					}
				}

				$usuarios_inscritos++;
			} else if (
				strtolower(trim($sheet_data[$i][$i_columnas["TIPO"]])) == "curso" && !$database->get("TBL_WEBINARS_PAGO", "ID", [
					"AND" => [
						"ID_CURSO" => trim($sheet_data[$i][$i_columnas["ID"]]),
						"ID_INSTANCIA"=>$INSTANCIA,
						"ID_USUARIO"=>$usuario_webinar_id,
						"STUATUS" => "PAGADA",
						"ARCHIVADO"=> 0
					]
				])
			) { // Si el usuario no está inscrito se inserta en la tabla TBL_WEBINARS_PAGO
				
				$to_insert = [
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_CURSO"=>trim($sheet_data[$i][$i_columnas["ID"]]),
					"ID_USUARIO" => $usuario_webinar_id,
					"TIPO_DE_PAGO"=>trim($sheet_data[$i][$i_columnas["TIPO_DE_PAGO"]]),
					"CUPON"=>trim($sheet_data[$i][$i_columnas["CUPON"]]),
					"TOTAL"=>trim($sheet_data[$i][$i_columnas["TOTAL"]]),
					"PAGA_CON"=>trim($sheet_data[$i][$i_columnas["PAGA_CON"]]),
					"CAMBIO"=>trim($sheet_data[$i][$i_columnas["CAMBIO"]]),
					"STATUS"=>trim($sheet_data[$i][$i_columnas["STATUS"]])
				];
				$database->insert("TBL_WEBINARS_PAGO", $to_insert);
				$name_curso = $database->get("TBL_CUSTOM_CURSOS", "NOMBRE", ["ID" => trim($sheet_data[$i][$i_columnas["ID"]])]);
				if ( $database->error()[1] > 0) {
					array_push($lineas_de_error, ["linea 1901" => $i+1, "message"=> $database->error()[2]]);
				}

				array_push($emails_info, [
					"EMAIL" => $sheet_data[$i][$i_columnas["EMAIL"]],
					"VARIABLES" => [
						"NOMBRE_CURSO" => $name_curso
					]
				]);

				$usuarios_inscritos++;
			}

		}	

		if(count($lineas_de_error) > 0) {
			$response = ["response"=>"error", 
						"message"=>$lineas_de_error,
						"count"=>count($lineas_de_error)];
			print_r(json_encode($response));
			unlink($inputFileName);
			return false;
		}
	});

	// valida que no existan errores
	if(count($lineas_de_error) == 0) {
		// sendSeveralEmail("bienvenida-curso", $emails_info);
		$response["response"] = "success";
		$response["message"] = "Carga de usuarios exitosa";
		$response["insertados"] = $registros_insertados;
		$response["inscritos"] = $usuarios_inscritos;
		print_r(json_encode($response));
		unlink($inputFileName);	
	}

}, $entidad."_webinars_bulk_cargar-usuarios-excel");

// =============== INSERT USUARIO BULK  ==================

$router->map( 'POST', "$entidad/bulk/inscripcion_usuarios/", function(){
	global $database, $INSTANCIA, $errores, $registros_insertados, $usuarios_inscritos;

	$response = [];
	$errores = [];
	$emails_info = [];

	$database->action(function($database) use (&$emails_info) {
		global $INSTANCIA, $raw_data, $registros_insertados, $usuarios_inscritos, $errores, $USUARIO;
		$response = [];

		$registros_insertados = [];
		$usuarios_inscritos = [];

		$data = file_get_contents("php://input");
		$data = json_decode($data, false);


		foreach($data->usuarios as $i => $usu) {
			$j = 0;
			$usuario_id = $database->get("TBL_WEBSITE_USUARIOS_PUBLICOS", "ID", ["ID_INSTANCIA"=>$INSTANCIA,"EMAIL"=>$usu->EMAIL]);

			// Validaciones del usuario
			$mensajesValidacion = [];
			$emailRex = '/^\S+@\S+\.\S+$/';
			if(empty($usu->NOMBRE)) $mensajesValidacion[] = "El campo nombre no puede estar vacío.";
			if(empty($usu->EMAIL)) $mensajesValidacion[] = "El campo email no puede estar vacío.";
			else if(preg_match($emailRex, $usu->EMAIL) == 0) $mensajesValidacion[] = "El email proporcionado es inválido.";
			if(empty($usu->TIPO_DE_PAGO)) $mensajesValidacion[] = "El tipo de pago no fue seleccionado.";

			if(empty($mensajesValidacion)) {
				// Si no existe el USUARIO en TBL_WEBSITE_USUARIOS_PUBLICOS se debe insertar
				if ( !$usuario_id ) { 

					$database->insert("TBL_WEBSITE_USUARIOS_PUBLICOS", 
					[
						"ID_INSTANCIA"=>$INSTANCIA,
						"NOMBRE"=>$usu->NOMBRE,
						"APELLIDOS" => $usu->APELLIDOS,
						"EMAIL"=>$usu->EMAIL,
						"TELEFONO"=>$usu->TELEFONO
					]);
					if ( $database->error()[1] > 0) {
						$errores[$i][$j] = $database->error()[2];
						$j++;
						continue;
					}
					
					$usuario_id = $database->id();
		
				}

				$usuario_webinar_id = $database->get("TBL_WEBINARS_USUARIOS", "ID", ["ID_INSTANCIA"=>$INSTANCIA,"ID_USUARIO_PUBLICO"=>$usuario_id]);

				// Si no existe el USUARIO en TBL_WEBINARS_CURSOS_DETALLES se debe insertar
				if ( ! $usuario_webinar_id ) { 

					$database->insert("TBL_WEBINARS_USUARIOS", [
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_USUARIO_PUBLICO" => $usuario_id,
						"NOMBRE"=> $usu->NOMBRE,
						"APELLIDO" => $usu->APELLIDOS,
						"EMAIL"=> $usu->EMAIL,
						"TELEFONO"=>$usu->TELEFONO,
						"ACTUALIZADO" => 1
					]);
					if ( $database->error()[1] > 0) {
						//array_push($lineas_de_error, ["usuario" => $i, "linea" => $j, "message"=> $database->error()[2]]);
						$errores[$i][$j] = $database->error()[2];
						$j++;
						continue;
					}

					$usuario_webinar_id = $database->id();
					$registros_insertados[] = $i;

				}

				//$id_webinar = $database->get("TBL_WEBINARS_CURSOS_DETALLES", "ID", ["ID_INSTANCIA"=>$INSTANCIA, "ID_WEBINAR" => $data->ID, "ORDER" => ["ID" => "DESC"]]);

				// Si el usuario no está inscrito se inserta en la tabla TBL_WEBINARS_PAGO; caso de WEBINAR
				if (
					$data->tipo == "webinar" 
					&& !$database->get("TBL_WEBINARS_PAGO", "ID", 
					["ID_WEBINAR"=>$data->ID, "ID_INSTANCIA"=>$INSTANCIA, "ID_USUARIO"=>$usuario_webinar_id, "ARCHIVADO" => 0]
					)
				) { 

					$database->insert("TBL_WEBINARS_PAGO", [
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_WEBINAR" => $data->ID,
						"ID_USUARIO" => $usuario_webinar_id,
						"TIPO_DE_PAGO" => $usu->TIPO_DE_PAGO,
						"CUPON" => $usu->CUPON,
						"TOTAL" => $usu->TOTAL,
						"PAGA_CON" => $usu->PAGA_CON,
						"CAMBIO" => $usu->CAMBIO,
						"TIPO_TARJETA" => $usu->TIPO_TARJETA,
						"FOLIO_BAUCHER" => $usu->FOLIO_BAUCHER,
						"BANCO" => $usu->BANCO,
						"CUENTA" => $usu->CUENTA,
						"REFERENCIA" => $usu->REFERENCIA,
						"FECHA" => $usu->FECHA,
						"HORA" => $usu->HORA, 
						"STATUS" => $usu->STATUS,
						"USUARIO_CREACION" => $USUARIO,
						"LUGAR_INSCRIPCION" => "panel"
					]);
					if ( $database->error()[1] > 0) {
						//array_push($lineas_de_error, ["linea" => $i+1, "message"=> $database->error()[2]]);
						$errores[$i][$j] = $database->error()[2];
						$j++;
						continue;
					}

					$cursos_auto = $database->select("TBL_WEBINARS_CURSOS_DETALLES",
					[
						"[>]TBL_WEBINARS_CURSOS_INSCRIPCION_AUTOMATICA" => ["ID_WEBINAR" => "ID_WEBINAR"],
						"[>]TBL_CUSTOM_CURSOS" => ["TBL_WEBINARS_CURSOS_INSCRIPCION_AUTOMATICA.ID_CUSTOM_CURSO" => "ID"]
					],
					[
						"TBL_CUSTOM_CURSOS.NOMBRE",
						"TBL_WEBINARS_CURSOS_INSCRIPCION_AUTOMATICA.ID_CUSTOM_CURSO"
					]
					,
					[
						"TBL_WEBINARS_CURSOS_INSCRIPCION_AUTOMATICA.ARCHIVADO" => 0,
						"TBL_WEBINARS_CURSOS_DETALLES.ID" => $data->ID
					]
					);

					$insert_pago_cursos = [];	
					foreach($cursos_auto as $curso_auto) {
						if(!$database->has(
							"TBL_WEBINARS_PAGO",
							[
								"ID_INSTANCIA" => $INSTANCIA,
								"ID_CURSO" => $curso_auto["ID_CUSTOM_CURSO"],
								"ID_USUARIO" => $usuario_webinar_id,
								"STATUS" => ["pagada" /*,"creada"*/],
								"ARCHIVADO" => 0
							]
						)) {
							$new_pago_curso = [
								"ID_INSTANCIA" => $INSTANCIA,
								"ID_CURSO"=> $curso_auto["ID_CUSTOM_CURSO"],
								"ID_USUARIO" => $usuario_webinar_id,
								"TIPO_DE_PAGO"=> $usu->TIPO_DE_PAGO,
								"TOTAL"=> 0,
								"STATUS"=>"pagada",
								"LUGAR_INSCRIPCION" => "panel",
							];
							array_push($insert_pago_cursos, $new_pago_curso);
							array_push($emails_info, [
								"EMAIL" => $usu->EMAIL,
								"VARIABLES" => [
									"NOMBRE_CURSO" => $curso_auto["NOMBRE"]
								]
							]);
						}
		
					}

					if(count($insert_pago_cursos) > 0) {						
						$database->insert("TBL_WEBINARS_PAGO", $insert_pago_cursos);
	
						if ($database->error()[1] > 0) {
							$errores[$i][$j] = $database->error()[2];
							$j++;
							continue;
						}
					}

					
					if(!empty($usu->CUPON)) {
						if($database->has("TBL_WEBINARS_CUPONES", ["ID" => $usu->CUPON_ID, "ACTIVO" => 1, "ID_INSTANCIA" => $INSTANCIA, "CONTADOR[<]LIMITE"])) {
							$database->update("TBL_WEBINARS_CUPONES",["CONTADOR[+]" => 1], ["ID" => $usu->CUPON_ID]);
							if ($database->error()[1] > 0) {
								$errores[$i][$j] = $database->error()[2];
								$j++;
								continue;
							}
						}
						else {
							$errores[$i][$j] = "El cupón proporcionado llegó a su límite.";
							$j++;
							continue;
						}
					}
					$usuarios_inscritos[] = $i;
				} 
				// Si el usuario no está inscrito se inserta en la tabla TBL_WEBINARS_PAGO; caso de CURSO
				else if (
					$data->tipo == "curso" 
					&& !$database->get("TBL_WEBINARS_PAGO", "ID",
					["ID_CURSO" => $data->ID, "ID_INSTANCIA"=>$INSTANCIA, "ID_USUARIO"=>$usuario_webinar_id]
					)
				) {
					
					$database->insert("TBL_WEBINARS_PAGO", [
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_CURSO"=> $data->ID,
						"ID_USUARIO" => $usuario_webinar_id,
						"TIPO_DE_PAGO" => $usu->TIPO_DE_PAGO,
						"CUPON" => $usu->CUPON,
						"TOTAL" => $usu->TOTAL,
						"PAGA_CON" => $usu->PAGA_CON,
						"CAMBIO" => $usu->CAMBIO,
						"TIPO_TARJETA" => $usu->TIPO_TARJETA,
						"FOLIO_BAUCHER" => $usu->FOLIO_BAUCHER,
						"BANCO" => $usu->BANCO,
						"CUENTA" => $usu->CUENTA,
						"REFERENCIA" => $usu->REFERENCIA,
						"FECHA" => $usu->FECHA,
						"HORA" => $usu->HORA, 
						"STATUS" => $usu->STATUS
					]);
					if ( $database->error()[1] > 0) {
						//array_push($lineas_de_error, ["linea" => $i+1, "message"=> $database->error()[2]]);
						$errores[$i][0] = $database->error()[2];
						$j++;
						continue;
					}

					if(!empty($usu->CUPON)) {
						if($database->has("TBL_WEBINARS_CUPONES", ["ID" => $usu->CUPON_ID, "ACTIVO" => 1, "ID_INSTANCIA" => $INSTANCIA, "CONTADOR[<]LIMITE"])) {
							$database->update("TBL_WEBINARS_CUPONES",["CONTADOR[+]" => 1], ["ID" => $usu->CUPON_ID]);
							if ($database->error()[1] > 0) {
								$errores[$i][$j] = $database->error()[2];
								$j++;
								continue;
							}
						}
						else {
							$errores[$i][$j] = "El cupón proporcionado llegó a su límite.";
							$j++;
							continue;
						}
					}
					$usuarios_inscritos[] = $i;
				}
			}
			else {
				foreach($mensajesValidacion as $msg) {
					$errores[$i][$j] = $msg;
					$j++;
				}
			}


		}

		//regresa errores, si los hay
		if(!empty($errores)) {
			$response["response"] = "error";
			$response["message"] = $errores;
			print_r(json_encode($response));
			return false;
		}

	});
	
	// valida que no existan errores
	if(empty($errores)) {
		// sendSeveralEmail("bienvenida-curso", $emails_info);

		$response["response"] = "success";
		$response["message"] = "Carga de usuarios exitosa";
		$response["insertados"] = $registros_insertados;
		$response["inscritos"] = $usuarios_inscritos;
		print_r(json_encode($response));
	}
	

}, $entidad."_webinars_bulk_inscripcion_usuarios");


// ================ GET WEBINARS ESTADÍSTICAS ================= 
$router->map( 'GET', "$entidad/estadisticas/", function(){
	global $database, $INSTANCIA;
	$response = [];

	$cursos = [];
	$cursos["CURSOS_EN_LINEA"] = $database->count("TBL_CUSTOM_CURSOS", ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0]);
	$cursos["TALLERES"] = $database->count("TBL_WEBINARS_CURSOS", ["ID_CATEGORIA" => 2, "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0]);
	$cursos["DIPLOMADOS"] = $database->count("TBL_WEBINARS_CURSOS", ["ID_CATEGORIA" => 1, "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0]);

	$usuarios = [];
	$usuarios["TOTAL"] = $database->count("TBL_WEBINARS_USUARIOS", ["ID_INSTANCIA" => $INSTANCIA]);

	$por_webinar_db = $database->select("TBL_WEBINARS_PAGO", 
	[
		"[><]TBL_WEBINARS_CURSOS_DETALLES" => ["TBL_WEBINARS_PAGO.ID_WEBINAR" => "ID"],
		"[><]TBL_WEBINARS_CURSOS" => ["TBL_WEBINARS_CURSOS_DETALLES.ID_WEBINAR" => "ID"]
	],
	["TBL_WEBINARS_CURSOS.ID", "TBL_WEBINARS_CURSOS.NOMBRE"], 
	["TBL_WEBINARS_PAGO.ID_INSTANCIA" => $INSTANCIA, "TBL_WEBINARS_CURSOS.ARCHIVADO" => 0]);

	$usuarios_por_webinar = [];
	// Cuenta los usuarios de todas las fechas de un webinar
	foreach($por_webinar_db as $webinar) {
		if(!isset($usuarios_por_webinar[$webinar["ID"]]["TOTAL"])) {
			$usuarios_por_webinar[$webinar["ID"]]["TOTAL"] = 0;
		}
		$usuarios_por_webinar[$webinar["ID"]]["TOTAL"]++;
		$usuarios_por_webinar[$webinar["ID"]]["NOMBRE"] = $webinar["NOMBRE"];
	}

	$por_curso_db = $database->select("TBL_WEBINARS_PAGO", 
	[
		"[><]TBL_CUSTOM_CURSOS" => ["ID_CURSO" => "ID"]
	],
	["ID_CURSO", "TBL_CUSTOM_CURSOS.NOMBRE"], 
	["TBL_WEBINARS_PAGO.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_CURSOS.ARCHIVADO" => 0]);

	$usuarios_por_curso = [];
	// Cuenta los usuarios por curso en línea
	foreach($por_curso_db as $curso) {
		if(!isset($usuarios_por_curso[$curso["ID_CURSO"]]["TOTAL"])) {
			$usuarios_por_curso[$curso["ID_CURSO"]]["TOTAL"] = 0;
		}
		$usuarios_por_curso[$curso["ID_CURSO"]]["TOTAL"]++;
		$usuarios_por_curso[$curso["ID_CURSO"]]["NOMBRE"] = $curso["NOMBRE"];
	}

	$usuarios["POR_WEBINARS"] = $usuarios_por_webinar; 
	$usuarios["POR_CURSO_EN_LINEA"] = $usuarios_por_curso;

	$data["cursos"] = $cursos;
	$data["usuarios"] = $usuarios;

	$response["data"] = $data;

	print_r(json_encode($response));
}, $entidad."get_webinars_estadisticas");


// ================ HERRAMIENTA DE REVISIÓN DE INTEGRIDAD DE LOS USUARIOS ================= 
$router->map( 'PUT', "$entidad/usuarios/verificar-usuario-publico/", function(){
	global $database, $INSTANCIA;
	$errores = [];
	$response = [];
	//$sin_usu_publico = [];
	//busca los usuarios en TBL_WEBINARS_USUARIOS que no tengan asignado un usuario público
	$invalidos = $database->select("TBL_WEBINARS_USUARIOS", ["[>]TBL_WEBSITE_USUARIOS_PUBLICOS" => ["ID_USUARIO_PUBLICO" => "ID"]],
	[
		"TBL_WEBINARS_USUARIOS.NOMBRE",
		"TBL_WEBINARS_USUARIOS.APELLIDO",
		"TBL_WEBINARS_USUARIOS.EMAIL",
		"TBL_WEBINARS_USUARIOS.TELEFONO"
	],
	["TBL_WEBINARS_USUARIOS.ID_INSTANCIA" => $INSTANCIA, "ID_USUARIO_PUBLICO" => null, "TBL_WEBINARS_USUARIOS.EMAIL[!]" => null]
	);

	$correos_invalidos = [];
	foreach($invalidos as $invalido) {
		$correos_invalidos[] = $invalido["EMAIL"];
	}
	//busca en TBL_WEBSITE_USUARIOS_PUBLICOS si ya existe un usuario con el correo de TBL_WEBINARS_USUARIOS
	$sencillos = $database->select("TBL_WEBSITE_USUARIOS_PUBLICOS", ["ID", "EMAIL"], ["ID_INSTANCIA" => $INSTANCIA, "EMAIL" => $correos_invalidos]);
	$correos_sencillos = [];
	foreach($sencillos as $sencillo) {
		$correos_sencillos[] = $sencillo["EMAIL"];
		//quitalo de los correos invalidos
		$index_inv = array_search($sencillo["EMAIL"], $correos_invalidos);
		unset($correos_invalidos[$index_inv]);

	}

	//actualiza los registros donde solo se necesita asignar el ID_USUARIO_PUBLICO
	foreach($sencillos as $i) {
		$database->update("TBL_WEBINARS_USUARIOS", ["ID_USUARIO_PUBLICO" => $i["ID"]], ["ID_INSTANCIA" => $INSTANCIA, "EMAIL" => $i["EMAIL"]]);
	}
	$validados = [];
	//inserta los demás usuarios
	foreach($invalidos as $i) {
		if(array_search($i["EMAIL"], $correos_invalidos)) {
			$database->insert("TBL_WEBSITE_USUARIOS_PUBLICOS",
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"NOMBRE" => $i["NOMBRE"],
				"APELLIDOS" => $i["APELLIDO"],
				"USUARIO" => "",
				"EMAIL" => $i["EMAIL"],
				"TELEFONO" => !is_null($i["TELEFONO"]) ? $i["TELEFONO"] : ""
			]
			);
			if ($database->error) {
				$errores[] = $database->errorInfo;
			}
			else {
				$database->update("TBL_WEBINARS_USUARIOS", ["ID_USUARIO_PUBLICO" => $database->id()], ["ID_INSTANCIA" => $INSTANCIA, "EMAIL" => $i["EMAIL"]]);
				if ($database->error) {
					$errores[] = $database->errorInfo;
				}
			}
		}
	}

	$response["data"]["usuarios_sin_usuario_publico"] = $correos_invalidos;
	$response["data"]["usuarios_sin_id_publico"] = $correos_sencillos;
	$response["data"]["errores"] = $errores;
	$response["data"]["detalles"] = $invalidos;
	print_r(json_encode($response));
}, $entidad."_verificar_usuario_publico"); 


// ================= GET SALDOS =================
 $router->map( 'GET', "$entidad/saldos/", function(){
 	global $database, $INSTANCIA;
 	$response = ["response" => "success", "message" => "datos obtenidos"];

 	$saldos = $database->select("TBL_WEBINARS_SALDOS", 
 	["[><]TBL_WEBINARS_USUARIOS" => ["ID_USUARIO" => "ID"]],
 	["TBL_WEBINARS_SALDOS.ID", "ID_CURSO", "ID_WEBINAR", "USUARIO" => Medoo\Medoo::raw("CONCAT(<NOMBRE>,' ',<APELLIDO>)"), "EMAIL", "SALDO_TOTAL", "TIPO_DESCUENTO", "CANTIDAD_DESCUENTO", "PLAZOS", "TBL_WEBINARS_SALDOS.FECHA_CREACION"],
 	["TBL_WEBINARS_SALDOS.ID_INSTANCIA" => $INSTANCIA, "TBL_WEBINARS_SALDOS.SALDO_TOTAL" => 0]);

 	foreach($saldos as $key => $reg) {
 		if(!is_null($reg["ID_CURSO"])){
 			$curso = $database->get("TBL_CUSTOM_CURSOS", ["NOMBRE" => Medoo\Medoo::raw("CONCAT(<NOMBRE>,' (curso en línea)')")], ["ID" => $reg["ID_CURSO"]]);
 			$saldos[$key]["NOMBRE_CURSO"] = $curso["NOMBRE"];
 		} else {
 			$webinar = $database->get("TBL_WEBINARS_CURSOS", ["[><]TBL_WEBINARS_CURSOS_DETALLES" => ["ID" => "ID_WEBINAR"]],
 			["NOMBRE" => Medoo\Medoo::raw("CONCAT(<NOMBRE>,' (webinar)')")], ["TBL_WEBINARS_CURSOS_DETALLES.ID" => $reg["ID_WEBINAR"]]);
 			$saldos[$key]["NOMBRE_CURSO"] = $webinar["NOMBRE"];
 		}
 	}

 	$response["data"] = $saldos;
 	//$response["last"] = $database->last();
 	//$response["error"] = $database->error();

 	print_r(json_encode($response));
 }, $entidad."_get_webinars_saldos");

// =============== GET SALDOS ID_USUARIO ===============

 $get_webinars_saldos_usuario = new GetDBOperation("TBL_WEBINARS_SALDOS");
 $get_webinars_saldos_usuario->columns = ["ID", "ID_CURSO", "ID_WEBINAR", "SALDO_TOTAL", "FECHA_CREACION"];
 $get_webinars_saldos_usuario->where = ["ID_USUARIO" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA ,"ARCHIVADO" => 0];
 $router->map( 'GET', "$entidad/saldos/usuario/", function(){
  global $get_webinars_saldos_usuario;
  $response = $get_webinars_saldos_usuario->execute();
  print_r(json_encode($response));
 }, $entidad."_get_webinars_saldos_usuario");


// ================= GET SALDOS ADEUDO =================
 $router->map( 'GET', "$entidad/deuda/", function(){
 	global $database, $INSTANCIA;
 	$response = ["response" => "success", "message" => "datos obtenidos"];

 	$saldos = $database->select("TBL_WEBINARS_SALDOS", 
 	["[><]TBL_WEBINARS_USUARIOS" => ["ID_USUARIO" => "ID"]],
 	["TBL_WEBINARS_SALDOS.ID", "ID_CURSO", "ID_WEBINAR", "USUARIO" => Medoo\Medoo::raw("CONCAT(<NOMBRE>,' ',<APELLIDO>)"), "EMAIL","SALDO_INICIAL", "SALDO_TOTAL", "TIPO_DESCUENTO", "CANTIDAD_DESCUENTO", "PLAZOS", "TBL_WEBINARS_SALDOS.FECHA_CREACION"],
 	["TBL_WEBINARS_SALDOS.ID_INSTANCIA" => $INSTANCIA, "TBL_WEBINARS_SALDOS.ARCHIVADO" => 0, "TBL_WEBINARS_SALDOS.SALDO_TOTAL[<]" => 0]);

 	foreach($saldos as $key => $reg) {
 		if(!is_null($reg["ID_CURSO"])){
 			$curso = $database->get("TBL_CUSTOM_CURSOS", ["NOMBRE" => Medoo\Medoo::raw("CONCAT(<NOMBRE>)")], ["ID" => $reg["ID_CURSO"]]);
 			$saldos[$key]["NOMBRE_CURSO"] = $curso["NOMBRE"];
			//PLAZOS REALES 
			$plazos = $database->query(
				"SELECT count(*) as NUMERO_REGISTROS FROM TBL_WEBINARS_SALDOS_DETALLES
				WHERE ID_SALDO =".$reg["ID"]." AND ARCHIVADO = 0"
			)->fetchAll();
			$saldos[$key]["PLAZOS_REALES"] = $plazos[0][NUMERO_REGISTROS];
			//MONTO SALDO TOTAL PAGADO REAL
			$saldo_totalito = $database->query(
				"SELECT MONTO FROM TBL_WEBINARS_SALDOS_DETALLES
				WHERE PAGO = 'aprobado' AND ID_SALDO =".$reg["ID"]
			)->fetchAll();
			$saldos[$key]["MONTO_PAGADO"] = $saldo_totalito;

			$monto_saldo_totalito = 0;
			for($i=0;$i<=count($saldo_totalito); $i++){
				$monto_saldo_totalito = $monto_saldo_totalito + $saldo_totalito[$i]['MONTO'];
			};
			$monto_adeudado = intval($reg["SALDO_INICIAL"]) + $monto_saldo_totalito;
			$saldos[$key]["MONTO_ADEUDADO_REAL"] = $monto_adeudado;
 		} else {
 			$webinar = $database->get("TBL_WEBINARS_CURSOS", ["[><]TBL_WEBINARS_CURSOS_DETALLES" => ["ID" => "ID_WEBINAR"]],
 			["NOMBRE" => Medoo\Medoo::raw("CONCAT(<NOMBRE>)")], ["TBL_WEBINARS_CURSOS_DETALLES.ID" => $reg["ID_WEBINAR"]]);
 			$saldos[$key]["NOMBRE_CURSO"] = $webinar["NOMBRE"];
			//PLAZOS REALES 
			$plazos = $database->query(
				"SELECT count(*) as NUMERO_REGISTROS FROM TBL_WEBINARS_SALDOS_DETALLES
				WHERE ID_SALDO =".$reg["ID"]." AND ARCHIVADO = 0"
			)->fetchAll();
			$saldos[$key]["PLAZOS_REALES"] = $plazos[0][NUMERO_REGISTROS];
			//MONTO SALDO TOTAL PAGADO REAL
			$saldo_totalito = $database->query(
				"SELECT MONTO FROM TBL_WEBINARS_SALDOS_DETALLES
				WHERE PAGO = 'aprobado' AND ID_SALDO =".$reg["ID"]
			)->fetchAll();
			$saldos[$key]["MONTO_PAGADO"] = $saldo_totalito;

			$monto_saldo_totalito = 0;
			for($i=0;$i<=count($saldo_totalito); $i++){
				$monto_saldo_totalito = $monto_saldo_totalito + $saldo_totalito[$i]['MONTO'];
			};
			$monto_adeudado = intval($reg["SALDO_INICIAL"]) + $monto_saldo_totalito;
			$saldos[$key]["MONTO_ADEUDADO_REAL"] = $monto_adeudado;
 		}
 	}

 	$response["data"] = $saldos;
 	//$response["last"] = $database->last();
 	//$response["error"] = $database->error();

 	print_r(json_encode($response));
 }, $entidad."_get_webinars_deuda");

 // ================= GET SALDOS SALDADO =================
 $router->map( 'GET', "$entidad/saldado/", function(){
	global $database, $INSTANCIA;
	$response = ["response" => "success", "message" => "datos obtenidos hola"];

	$saldos = $database->select("TBL_WEBINARS_SALDOS", 
	["[><]TBL_WEBINARS_USUARIOS" => ["ID_USUARIO" => "ID"]],
	["TBL_WEBINARS_SALDOS.ID", "ID_CURSO", "ID_WEBINAR", "USUARIO" => Medoo\Medoo::raw("CONCAT(<NOMBRE>,' ',<APELLIDO>)"), "EMAIL", "SALDO_TOTAL", "TIPO_DESCUENTO", "CANTIDAD_DESCUENTO", "PLAZOS", "TBL_WEBINARS_SALDOS.FECHA_CREACION"],
	["TBL_WEBINARS_SALDOS.ID_INSTANCIA" => $INSTANCIA, "TBL_WEBINARS_SALDOS.SALDO_TOTAL[==]" => 0]);

	foreach($saldos as $key => $reg) {
		if(!is_null($reg["ID_CURSO"])){
			$curso = $database->get("TBL_CUSTOM_CURSOS", ["NOMBRE" => Medoo\Medoo::raw("CONCAT(<NOMBRE>)")], ["ID" => $reg["ID_CURSO"]]);
			$saldos[$key]["NOMBRE_CURSO"] = $curso["NOMBRE"];
		} else {
			$webinar = $database->get("TBL_WEBINARS_CURSOS", ["[><]TBL_WEBINARS_CURSOS_DETALLES" => ["ID" => "ID_WEBINAR"]],
			["NOMBRE" => Medoo\Medoo::raw("CONCAT(<NOMBRE>)")], ["TBL_WEBINARS_CURSOS_DETALLES.ID" => $reg["ID_WEBINAR"]]);
			$saldos[$key]["NOMBRE_CURSO"] = $webinar["NOMBRE"];
		}
	}

	$response["data"] = $saldos;
	//$response["last"] = $database->last();
	//$response["error"] = $database->error();

	print_r(json_encode($response));
}, $entidad."_get_webinars_saldado");


// ================= GET SALDOS ADELANTO =================
$router->map( 'GET', "$entidad/adelanto/", function(){
	global $database, $INSTANCIA;
	$response = ["response" => "success", "message" => "datos obtenidos"];

	$saldos = $database->select("TBL_WEBINARS_SALDOS", 
	["[><]TBL_WEBINARS_USUARIOS" => ["ID_USUARIO" => "ID"]],
	["TBL_WEBINARS_SALDOS.ID", "ID_CURSO", "ID_WEBINAR", "USUARIO" => Medoo\Medoo::raw("CONCAT(<NOMBRE>,' ',<APELLIDO>)"), "EMAIL", "SALDO_TOTAL", "TIPO_DESCUENTO", "CANTIDAD_DESCUENTO", "PLAZOS", "TBL_WEBINARS_SALDOS.FECHA_CREACION"],
	["TBL_WEBINARS_SALDOS.ID_INSTANCIA" => $INSTANCIA, "TBL_WEBINARS_SALDOS.SALDO_TOTAL[>]" => 0]);

	foreach($saldos as $key => $reg) {
		if(!is_null($reg["ID_CURSO"])){
			$curso = $database->get("TBL_CUSTOM_CURSOS", ["NOMBRE" => Medoo\Medoo::raw("CONCAT(<NOMBRE>)")], ["ID" => $reg["ID_CURSO"]]);
			$saldos[$key]["NOMBRE_CURSO"] = $curso["NOMBRE"];
		} else {
			$webinar = $database->get("TBL_WEBINARS_CURSOS", ["[><]TBL_WEBINARS_CURSOS_DETALLES" => ["ID" => "ID_WEBINAR"]],
			["NOMBRE" => Medoo\Medoo::raw("CONCAT(<NOMBRE>)")], ["TBL_WEBINARS_CURSOS_DETALLES.ID" => $reg["ID_WEBINAR"]]);
			$saldos[$key]["NOMBRE_CURSO"] = $webinar["NOMBRE"];
		}
	}

	$response["data"] = $saldos;
	//$response["last"] = $database->last();
	//$response["error"] = $database->error();

	print_r(json_encode($response));
}, $entidad."_get_webinars_adelanto");

// ================= GET SALDO =================
$router->map( 'GET', "$entidad/saldo/", function(){
	global $database, $INSTANCIA;
	$id = $_REQUEST["id"];
	$response = ["response" => "success", "message" => "datos obtenidos"];

	$saldo = $database->get("TBL_WEBINARS_SALDOS", 
	["[><]TBL_WEBINARS_USUARIOS" => ["ID_USUARIO" => "ID"]],
	["ID_CURSO", "ID_WEBINAR", "ID_USUARIO", "EMAIL", "SALDO_INICIAL", "SALDO_TOTAL", "TIPO_DESCUENTO", "CANTIDAD_DESCUENTO", "PLAZOS", "TBL_WEBINARS_SALDOS.FECHA_CREACION"],
	["TBL_WEBINARS_SALDOS.ID" => $_REQUEST["id"], "TBL_WEBINARS_SALDOS.ID_INSTANCIA" => $INSTANCIA, "TBL_WEBINARS_SALDOS.ARCHIVADO" => 0]);


	if(!is_null($saldo["ID_WEBINAR"])){
		$saldo["ID_WEBINAR_GEN"] = $database->get("TBL_WEBINARS_CURSOS", ["[><]TBL_WEBINARS_CURSOS_DETALLES" => ["ID" => "ID_WEBINAR"]], "TBL_WEBINARS_CURSOS.ID", ["TBL_WEBINARS_CURSOS_DETALLES.ID" => $saldo["ID_WEBINAR"]]);
	};

	$numero_plazos = $database->query(
		"SELECT count(*) as numero_registros FROM TBL_WEBINARS_SALDOS_DETALLES
		WHERE ID_SALDO = :id AND ARCHIVADO = 0",
		[
			":id" => $id
		]
	)->fetchAll();
	
	$saldo_total = $database->query(
		"SELECT * FROM TBL_WEBINARS_SALDOS_DETALLES
		WHERE ID_SALDO = :id AND PAGO = 'aprobado'",
		[
			":id" => $id
		]
	)->fetchAll();

	$monto_saldo_total = 0;
	foreach($saldo_total as $key => $salditos){
		$monto_saldo_total += $salditos["MONTO"];
	};

	$response["data"] = $saldo;
	$response["SALDO"] = $numero_plazos;
	$response["SALDO_TOTAL"] =$saldo_total;
	$response["SALDO_TOTAL_SUMA"] = $monto_saldo_total;
	//$response["last"] = $database->last();
	//$response["error"] = $database->error();

	print_r(json_encode($response));
}, $entidad."_get_webinars_saldo");


// ================= UPDATE SALDO =================
$update_saldo = new UpdateDBOperation("TBL_WEBINARS_SALDOS", ["ID_CURSO", "ID_WEBINAR", "ID_USUARIO", "SALDO_INICIAL", "SALDO_tOTAL", "TIPO_DESCUENTO", "CANTIDAD_DESCUENTO", "PLAZOS"], "ID");
$router->map( 'PUT', "$entidad/saldo/", function(){
	global $update_saldo;
	$response = $update_saldo->execute();
	print_r(json_encode($response));

;
}, $entidad."pudate_webinars_saldo");


// ================= GET SALDO DETALLES =================
$router->map( 'GET', "$entidad/saldo/detalles/", function(){
	global $database, $INSTANCIA;
	$response = ["response" => "success", "message" => "datos obtenidos"];

	$saldo = $database->get("TBL_WEBINARS_SALDOS", 
	["[><]TBL_WEBINARS_USUARIOS" => ["ID_USUARIO" => "ID"]],
	["ID_CURSO", "ID_WEBINAR", "USUARIO" => Medoo\Medoo::raw("CONCAT(<NOMBRE>,' ',<APELLIDO>)"), "EMAIL", "SALDO_TOTAL", "TIPO_DESCUENTO", "CANTIDAD_DESCUENTO", "TBL_WEBINARS_SALDOS.FECHA_CREACION"],
	["TBL_WEBINARS_SALDOS.ID" => $_REQUEST["id"], "TBL_WEBINARS_SALDOS.ID_INSTANCIA" => $INSTANCIA, "TBL_WEBINARS_SALDOS.ARCHIVADO" => 0]);

	if(!is_null($saldo["ID_CURSO"])){
		$curso = $database->get("TBL_CUSTOM_CURSOS", ["NOMBRE" => Medoo\Medoo::raw("CONCAT(<NOMBRE>,' (curso en línea)')")], ["ID" => $saldo["ID_CURSO"]]);
		$saldo["NOMBRE_CURSO"] = $curso["NOMBRE"];
	} else {
		$webinar = $database->get("TBL_WEBINARS_CURSOS", ["[><]TBL_WEBINARS_CURSOS_DETALLES" => ["ID" => "ID_WEBINAR"]],
		["NOMBRE" => Medoo\Medoo::raw("CONCAT(<NOMBRE>,' (webinar)')")], ["TBL_WEBINARS_CURSOS_DETALLES.ID" => $saldo["ID_WEBINAR"]]);
		$saldo["NOMBRE_CURSO"] = $webinar["NOMBRE"];
	}

	$detalles = $database->select("TBL_WEBINARS_SALDOS_DETALLES",
	["ID", "MONTO", "ID_PAGO", "CUENTA", "FECHA_PAGO","PAGO","LUGAR_COBRO", "FECHA_CREACION"],
	["ID_SALDO" => $_REQUEST["id"], "ARCHIVADO" => 0]);

	/* foreach($detalles as $key => $reg) {
		if(!is_null($reg["ID_MP"])){
			$detalles[$key]["TIPO_PAGO"] = "MercadoPago";
			$detalles[$key]["ID_PAGO"] = $reg["ID_MP"];
		} else {
			$detalles[$key]["TIPO_PAGO"] = "Stripe";
			$detalles[$key]["ID_PAGO"] = $reg["ID_STRIPE"];
		}
	} */

	$data = ["SALDO" => $saldo, "DETALLES" => $detalles];
	$response["data"] = $data;
	//$response["last"] = $database->last();
	//$response["error"] = $database->error();

	print_r(json_encode($response));
}, $entidad."_get_webinars_saldo_detalles");

// ======================== GET SALDO DETALLE ==============================
$get_single_balance = new GetDBOperation("TBL_WEBINARS_SALDOS_DETALLES");
$get_single_balance->columns = "*";
$get_single_balance->where = ["ID" => $_REQUEST["id"]];
$router->map( 'GET', "$entidad/detalles/saldo", function(){
  global $get_single_balance;
  $response = $get_single_balance->execute();
  print_r(json_encode($response));
}, $entidad."get_single_balance");

// ====================== INSERT SALDO DETALLE =============================

$router->map( 'POST', "$entidad/detalles/nuevo/saldo", function(){
	global $database, $USUARIO;
	$response = ["response" => "success", "message" => "Datos insertados"];
	$json = file_get_contents("php://input");
	$data = json_decode($json, false);

	$database->action(function($database) use($data, $USUARIO, &$response){
		$database->insert("TBL_WEBINARS_SALDOS_DETALLES",
		[
			"ID_SALDO" => $data->ID_SALDO,
			"MONTO" => $data->MONTO,
			/* "ID_MP" => $data->ID_MP,
			"ID_STRIPE" => $data->ID_STRIPE, */
			"CUENTA" => $data->CUENTA,
			"LUGAR_COBRO" => $data->LUGAR_COBRO,
			"USUARIO_CREACION" => $USUARIO,
			"USUARIO_ACTUALIZACION" => $USUARIO,
			"MONTO" => $data->MONTO,
			/* "ID_STRIPE" => $data->ID_STRIPE, */
			"CUENTA" => $data->CUENTA,
			"LUGAR_COBRO" => $data->LUGAR_COBRO,
			"USUARIO_ACTUALIZACION" => $USUARIO,
			"ID_PAGO" => $data->ID_PAGO,
			"PAGO" => $data->PAGO,
			"FECHA_PAGO" => $data->FECHA_PAGO,
		]);
		if ( $database->error()[1] > 0) {
			$response["response"] = "error";
			$response["message"] = "No se insertó el detalle.";
			$response["error"] = $database->error()[2];
			return false;
		}

		$database->update("TBL_WEBINARS_SALDOS", ["SALDO_TOTAL[+]" => $data->MONTO, "USUARIO_ACTUALIZACION" => $USUARIO], ["ID" => $data->ID_SALDO]);
		if ( $database->error()[1] > 0) {
			$response["response"] = "error";
			$response["message"] = "No se acutalizó el saldo.";
			$response["error"] = $database->error()[2];
			return false;
		}
	});


  	print_r(json_encode($response));
}, $entidad."post_single_balance");

// ====================== UPDATE SALDO DETALLE =============================
$router->map( 'PUT', "$entidad/detalles/editar/saldo", function(){
	global $database, $USUARIO;
	$response = ["response" => "success", "message" => "Datos actualizados"];
	$json = file_get_contents("php://input");
	$data = json_decode($json, false);

	$database->action(function($database) use($data, $USUARIO, &$response){

		$anterior = $database->get("TBL_WEBINARS_SALDOS_DETALLES", "MONTO", ["ID" => $data->ID]);
		$diferencia = $data->MONTO - $anterior;

		$database->update("TBL_WEBINARS_SALDOS_DETALLES",
		[
			"MONTO" => $data->MONTO,
			/* "ID_MP" => $data->ID_MP,
			"ID_STRIPE" => $data->ID_STRIPE, */
			"CUENTA" => $data->CUENTA,
			"LUGAR_COBRO" => $data->LUGAR_COBRO,
			"USUARIO_ACTUALIZACION" => $USUARIO,
			"ID_PAGO" => $data->ID_PAGO,
			"PAGO" => $data->PAGO,
			"FECHA_PAGO" => $data->FECHA_PAGO,

		], ["ID" => $data->ID]);
		if ( $database->error()[1] > 0) {
			$response["response"] = "error";
			$response["message"] = "No se actualizó el detalle.";
			$response["error"] = $database->error()[2];
			return false;
		}

		$database->update("TBL_WEBINARS_SALDOS", ["SALDO_TOTAL[+]" => $diferencia, "USUARIO_ACTUALIZACION" => $USUARIO], ["ID" => $data->ID_SALDO]);
		if ( $database->error()[1] > 0) {
			$response["response"] = "error";
			$response["message"] = "No se acutalizó el saldo.";
			$response["error"] = $database->error()[2];
			return false;
		}
	});
  	print_r(json_encode($response));
}, $entidad."insert_single_balance");

// ====================== DELETE SALDO DETALLE =============================
$update_archived_status = new UpdateDBOperation("TBL_WEBINARS_SALDOS_DETALLES", "ARCHIVADO", "ID");
$update_archived_status->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);
$router->map( 'DELETE', "$entidad/detalles/set/archivar", function(){
	global $database, $USUARIO;
	$response = ["response" => "success", "message" => "Datos archivados"];
	$json = file_get_contents("php://input");
	$data = json_decode($json, false);

	$database->action(function($database) use($data, $USUARIO, &$response){

		if( !$database->has("TBL_WEBINARS_SALDOS_DETALLES", ["ID" => $data->ID, "ARCHIVADO" => 0]) ){
			$response["response"] = "error";
			$response["message"] = "Este detalle ya se encuentra archivado.";
			return false;
		}

		$anterior = $database->get("TBL_WEBINARS_SALDOS_DETALLES", "MONTO", ["ID" => $data->ID]);

		$database->update("TBL_WEBINARS_SALDOS_DETALLES",
		[
			"ARCHIVADO" => 1
		], ["ID" => $data->ID]);
		if ( $database->error()[1] > 0) {
			$response["response"] = "error";
			$response["message"] = "No se archivó el detalle.";
			$response["error"] = $database->error()[2];
			return false;
		}

		$database->update("TBL_WEBINARS_SALDOS", ["SALDO_TOTAL[-]" => $anterior, "USUARIO_ACTUALIZACION" => $USUARIO], ["ID" => $data->ID_SALDO]);
		if ( $database->error()[1] > 0) {
			$response["response"] = "error";
			$response["message"] = "No se acutalizó el saldo.";
			$response["error"] = $database->error()[2];
			return false;
		}
	});
  	print_r(json_encode($response));
}, $entidad."update_archived_status");

// ================ UPDATE CURSO-PLAZOS ================= 
	$update_webinar_plazos = new UpdateDBOperation("TBL_WEBINARS_CURSOS",  ["PLAZOS"], "ID");
	$router->map( 'PUT', "$entidad/webinar/plazos/", function(){
		global $update_webinar_plazos, $database;
		$response = $update_webinar_plazos->execute();
		$response["last"] = $database->last(); 
		print_r(json_encode($response));
	}, $entidad."_update_webinar_plazos");

// ========================= INSERT SALDO INSCRIPCION ========================
	$router->map( 'POST', "$entidad/saldo/inscripcion/", function(){
		global $INSTANCIA, $database;
		$json = file_get_contents("php://input"); 
		$orden = json_decode($json);
		$response = ["response"=>"success", "message"=>"Se ha creado el saldo"];

		$data = $database->select("TBL_WEBINARS_SALDOS", ["ID"], ["ID_INSTANCIA" => $INSTANCIA, "ID_WEBINAR" => $orden->ID_WEBINAR, "ID_USUARIO" => $orden->ID_USUARIO, "ARCHIVADO" => "0"]);
		if(count($data)>0){
			foreach ($data as $key => $value) {
				$database->update("TBL_WEBINARS_SALDOS", ["ARCHIVADO" => "1"], ["ID" => $data[$key]["ID"]]);
			}			
		}

		$database->insert("TBL_WEBINARS_SALDOS", 
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_WEBINAR" => $orden->ID_WEBINAR,
				"ID_USUARIO" => $orden->ID_USUARIO,
				"SALDO_INICIAL" => $orden->SALDO_INICIAL,
				"SALDO_TOTAL" => $orden->SALDO_TOTAL,
				"TIPO_DESCUENTO" => $orden->TIPO_DESCUENTO,
				"CANTIDAD_DESCUENTO" => $orden->CANTIDAD_DESCUENTO,
				"PLAZOS" => $orden->PLAZOS
			]
		);

		$response["id_saldo"] = $database->id();
		print_r(json_encode($response));
	}, $entidad."_insert_saldo_webinar");

// ========================= INSERT SALDOS DETALLE PLAZOS ========================
	$router->map( 'POST', "$entidad/saldo/detalle/plazos/", function(){
		global $database, $INSTANCIA;
		$json = file_get_contents("php://input"); 
		$plazos = json_decode($json);
		$response = ["response"=>"success", "message"=>"Se han creado los detalles de cada plazo"];

		$saldo = $database->select("TBL_WEBINARS_SALDOS", "*", ["ID" => $plazos->PLAZOS[0]->ID_SALDO]);
		$saldoTotal = $saldo[0]["SALDO_TOTAL"];

		foreach ($plazos->PLAZOS as $key => $value) {
			if($key < $plazos->PLAZOS_PAGADOS){
				$saldoTotal = $saldoTotal + $plazos->PLAZOS[$key]->MONTO;
			}
			$database->insert("TBL_WEBINARS_SALDOS_DETALLES", 
				[
					"ID_SALDO" => $plazos->PLAZOS[$key]->ID_SALDO,
					"MONTO" => $plazos->PLAZOS[$key]->MONTO,
					"ID_PAGO" => $plazos->PLAZOS[$key]->ID_PAGO,
					"CUENTA" => $plazos->PLAZOS[$key]->CUENTA,
					"FECHA_PAGO" => $plazos->PLAZOS[$key]->FECHA_PAGO,
					"PAGO" => $plazos->PLAZOS[$key]->PAGO,
					"LUGAR_COBRO" => $plazos->PLAZOS[$key]->LUGAR_COBRO,
					/* "ID_PAGO" => $plazos->PLAZOS[$key]->ID_PAGO,
					"PAGO" => $plazos->PLAZOS[$key]->PAGO,
					"FECHA_PAGO" => $plazos->PLAZOS[$key]->FECHA_PAGO */

				]
			);
			$ids[$key] = $database->id();
		}


		if(count($ids) == count($plazos->PLAZOS)){
			$database->update("TBL_WEBINARS_PAGO",
				[
					"STATUS" => "pagada"
				],
				[
					"ID" => $plazos->ID_PAGO
				]
			);

			//Paga los cursos automaticos relacionados al webinar
			$cursos_data = $database->select("TBL_WEBINARS_PAGO",
			[
				"[>]TBL_WEBINARS_CURSOS_DETALLES" => ["ID_WEBINAR" => "ID"],
				"[>]TBL_WEBINARS_CURSOS_INSCRIPCION_AUTOMATICA" => ["TBL_WEBINARS_CURSOS_DETALLES.ID_WEBINAR" => "ID_WEBINAR"],
				"[>]TBL_CUSTOM_CURSOS" => ["TBL_WEBINARS_CURSOS_INSCRIPCION_AUTOMATICA.ID_CUSTOM_CURSO" => "ID"],
				"[>]TBL_WEBINARS_USUARIOS" => ["TBL_WEBINARS_PAGO.ID_USUARIO" => "ID"]
			],
			[
				"TBL_WEBINARS_PAGO.ID_USUARIO",
				"TBL_WEBINARS_USUARIOS.EMAIL",
				"TBL_WEBINARS_PAGO.TIPO_DE_PAGO",
				"TBL_WEBINARS_CURSOS_INSCRIPCION_AUTOMATICA.ID_CUSTOM_CURSO",
				"TBL_CUSTOM_CURSOS.NOMBRE"
			]
			,
			[
				"TBL_WEBINARS_PAGO.ID" => $plazos->ID_PAGO,
				"TBL_WEBINARS_CURSOS_INSCRIPCION_AUTOMATICA.ARCHIVADO" => 0
			]
			);
	
			foreach($cursos_data as $item) {
				if(!$database->has('TBL_WEBINARS_PAGO', 
					['ID_CURSO' => $item["ID_CUSTOM_CURSO"], 'ID_USUARIO' => $item["ID_USUARIO"], 'ARCHIVADO' => 0]))
				{
					$database->insert("TBL_WEBINARS_PAGO", [
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_CURSO"=> $item["ID_CUSTOM_CURSO"],
						"ID_USUARIO" => $item["ID_USUARIO"],
						"TIPO_DE_PAGO"=> $item["TIPO_DE_PAGO"],
						"TOTAL"=> 0,
						"STATUS"=>"pagada",
						"LUGAR_INSCRIPCION" => "panel"
					]);
					
					// if (!$database->error()[2]) {
					// 	sendEmail("bienvenida-curso", $item["EMAIL"], ['NOMBRE_CURSO' => $item["NOMBRE"]]);
					// }
					
				}
			}
	
			$database->update("TBL_WEBINARS_SALDOS",
				[
					"SALDO_TOTAL" => $saldoTotal
				],
				[
					"ID" => $plazos->PLAZOS[0]->ID_SALDO
				]
			);
		}

		$response["ids"] = $ids;
		print_r(json_encode($response));
	}, $entidad."_insert_saldos_detalle_plazos");


// ===============ARCHIVAR SALDO========
	$archivar_saldo = new UpdateDBOperation("TBL_WEBINARS_SALDOS",  ["ARCHIVADO"],"ID","ARCHIVADO");
	$router->map( 'PUT', "$entidad/archivar-saldo/", function(){
	    global $archivar_saldo, $database;
	    $response = $archivar_saldo->execute();
	    print_r(json_encode($response));
	}, $entidad."_update_archivar_saldo");

// ===============  GET SALDOS CURSO BY USER ==================
  $router->map( 'GET', "$entidad/saldos/user/", function(){
    global $database, $INSTANCIA;
    $response = [	"response" => "success", 
					"message" => "datos obtenidos"];
    
	$id = filter_input(INPUT_GET, "id", FILTER_SANITIZE_NUMBER_INT);

	
    $saldos = $database->select("TBL_WEBINARS_SALDOS",
	[
		"[>]TBL_WEBINARS_USUARIOS" => ["ID_USUARIO" => "ID"],
		"[>]TBL_WEBINARS_CURSOS_DETALLES" => ["ID_WEBINAR" => "ID"],
		"[>]TBL_WEBINARS_CURSOS" => ["TBL_WEBINARS_CURSOS_DETALLES.ID_WEBINAR" => "ID"],
	],
	[
		"TBL_WEBINARS_SALDOS.ID",
		"TBL_WEBINARS_USUARIOS.ID_USUARIO_PUBLICO",
		"TBL_WEBINARS_SALDOS.SALDO_TOTAL",
		"TBL_WEBINARS_SALDOS.SALDO_INICIAL",
		"TBL_WEBINARS_CURSOS_DETALLES.ID_WEBINAR",
		"TBL_WEBINARS_CURSOS.NOMBRE",
		"TBL_WEBINARS_SALDOS.FECHA_ACTUALIZACION"
									
	],
	[
		"AND" =>[
		"TBL_WEBINARS_USUARIOS.ID_USUARIO_PUBLICO" => "$id",
				]
	]);
    $response["data"] = $saldos;
    print_r(json_encode($response));

  }, $entidad."get_saldos_cursos_user");

// GET ESTADOS DE CUENTA BY USUARIO
$router->map( 'GET', "$entidad/estados-cuentas/" , function(){
	global $database , $INSTANCIA;
	$response = [	"response" => "success", 
					"message" => "datos obtenidos"];

	$id = filter_input(INPUT_GET, "id", FILTER_SANITIZE_NUMBER_INT);
	$e_cuenta =  $database->select("TBL_WEBINARS_SALDOS",
	[
		"[>]TBL_WEBINARS_USUARIOS" => ["ID_USUARIO" => "ID"],
		"[>]TBL_WEBINARS_SALDOS_DETALLES" => ["ID" => "ID_SALDO"],
		"[>]TBL_WEBINARS_CURSOS_DETALLES" => ["ID_WEBINAR" => "ID"],
		"[>]TBL_WEBINARS_CURSOS" => ["TBL_WEBINARS_CURSOS_DETALLES.ID_WEBINAR" => "ID"],
		// "[>]TBL_WEBINARS_PAGO" => ["ID_USUARIO" => "ID_USUARIO"]
	],
	[
		"TBL_WEBINARS_SALDOS_DETALLES.ID_SALDO",
		"TBL_WEBINARS_SALDOS_DETALLES.FECHA_PAGO",
		"TBL_WEBINARS_CURSOS.NOMBRE",
		"TBL_WEBINARS_SALDOS_DETALLES.LUGAR_COBRO",
		"TBL_WEBINARS_SALDOS_DETALLES.MONTO",
		"TBL_WEBINARS_SALDOS_DETALLES.PAGO",
		"TBL_WEBINARS_SALDOS.SALDO_TOTAL",	
		"TBL_WEBINARS_SALDOS_DETALLES.FECHA_ACTUALIZACION",	
		// "TBL_WEBINARS_PAGO.TIPO_DE_PAGO"					
	],
	[
		"AND" => [
		"TBL_WEBINARS_USUARIOS.ID_USUARIO_PUBLICO" => "$id",
		"TBL_WEBINARS_SALDOS_DETALLES.PAGO" => "aprobado"
		]
	]);
	//PARA SABER SI EXISTE UN ERROR 
	$error = $database->error();
	if ($error[1]) {
	// hay un error, muestra el mensaje de error
	echo $error[2];
	}	
	 $response["data"] = $e_cuenta;
	 print_r(json_encode($response));
}, $entidad."_get_estados_cuenta");

// ===============ARCHIVAR SALDO POR ID DE SALDO========
// $router->map('PUT', "$entidad/archivar-saldo-id/", function() {
//     global $database;

//     //ID del usuario y del webinar desde el body
//     $json = file_get_contents('php://input');
// 	$data = json_decode($json);
    
//     $id_usuario = $data['ID_USUARIO'];
//     $id_webinar = $data['ID_WEBINAR'];

//     //ID del saldo
//     $get_saldo_id = new GetDBOperation("TBL_WEBINARS_PAGO");
//     $get_saldo_id->columns= "ID";
// 	$get_saldo_id->where = ["ID_USUARIO" => $id_usuario, "ID_WEBINAR" => $id_webinar];
	
// 	$response_saldo = $get_saldo_id->execute();

//     if (!empty($response_saldo)) {
// 		$id_saldo = $response_saldo['ID'];
// 		$archivar_saldo = new UpdateDBOperation("TBL_WEBINARS_PAGO", ["ARCHIVADO" => 1], "ID");
// 		$archivar_saldo->where = ["ID" => $id_saldo];
// 		$response = $archivar_saldo->execute();
// 	} else {
// 		$response = array("error" => "No se encontró saldo para el usuario y el webinar proporcionados");
// 	}	

//     header('Content-Type: application/json');
//     echo json_encode($response);
// }, $entidad . "_update_archivar_saldo-id");

// =============== ARCHIVAR WEBINAR POR USUARIO ==========
$router->map('POST', "$entidad/archivar_webinar/", function(){
	global $database, $USUARIO, $INSTANCIA;

	$json = file_get_contents("php://input");
	$data = json_decode($json);              

    // var_dump($data);
    $id_usuario = $data->ID_USUARIO;
    $id_webinar = $data->ID_WEBINAR;
    $estado = $data->ESTADO;

	$archivar_webinar = $database->update("TBL_WEBINARS_PAGO",
											[
												"ARCHIVADO" => $estado
											],
											[
												"ID_WEBINAR" => $id_webinar,
												"ID_USUARIO" => $id_usuario
											]
										);
	
	if ( $database->error()[1] > 0) {
		$response = ["response"=>"error", "message"=>$database->error()[2]];
	}

	$response["last"] = $database->last();
	$response["response"] = "success";	

	print_r(json_encode($response));
}, $entidad."archivar_webinar");


// ================== GET ALL CLASES WEBINAR =================
	$router->map('GET', "$entidad/cursos/clases/", function(){
	global $get_clases_webinar, $database, $USUARIO, $INSTANCIA;

		$clases = $database->select("TBL_WEBINARS_CURSOS_DETALLES_CLASES",
				[
					"TBL_WEBINARS_CURSOS_DETALLES_CLASES.ID",
					"TBL_WEBINARS_CURSOS_DETALLES_CLASES.TITULO",
					"TBL_WEBINARS_CURSOS_DETALLES_CLASES.DESCRIPCION",
					"TBL_WEBINARS_CURSOS_DETALLES_CLASES.ETIQUETA",
					"TBL_WEBINARS_CURSOS_DETALLES_CLASES.ARCHIVADO",
					"TBL_WEBINARS_CURSOS_DETALLES_CLASES.ORDEN",
					"TBL_WEBINARS_CURSOS_DETALLES_CLASES.FECHA_CLASE"
					
				],
				[
					"AND" => [
						"TBL_WEBINARS_CURSOS_DETALLES_CLASES.ID_WEBINAR_DETALLES" => $_REQUEST["id_curso"],
						"TBL_WEBINARS_CURSOS_DETALLES_CLASES.ID_INSTANCIA" => $INSTANCIA,
						"TBL_WEBINARS_CURSOS_DETALLES_CLASES.ARCHIVADO" => 0
					],
					"ORDER" => ["TBL_WEBINARS_CURSOS_DETALLES_CLASES.FECHA_CLASE" => "ASC"]
				]
		);
		
		$webinar = $database->get("TBL_WEBINARS_CURSOS_DETALLES",
							[
								"[><]TBL_WEBINARS_CURSOS" => ["ID_WEBINAR" => "ID"],
							],
							[
								"TBL_WEBINARS_CURSOS_DETALLES.ID",
								"TBL_WEBINARS_CURSOS.NOMBRE",
								"TBL_WEBINARS_CURSOS_DETALLES.FECHA_INICIO",
								"TBL_WEBINARS_CURSOS_DETALLES.FECHA_FINAL"
								
							],
							[
								"AND" => [
									"TBL_WEBINARS_CURSOS_DETALLES.ID" => $_REQUEST["id_curso"]
								]
							]
		);
		$data_response["last"] = $database->last();
		$data_response["clases"] = $clases;
		$data_response["webinar"] = $webinar;
		$response = array("response"=>"success","data"=>$data_response);
		print_r(json_encode($response));
	},$entidad."get_clases_webinars");
// ================== GET SINGLE CLASE WEBINAR BY ID =================
	$router->map('GET', "$entidad/cursos/clases/clase/", function(){
		global $database, $INSTANCIA, $USUARIO;

		$codigo_error = "";
		$mensaje_error = "";

		$clase = [];    
		$id_clase	= $_REQUEST["id_clase"];

		$respuesta = $database->action(function ($database) use (&$clase, &$id_clase, &$solicitud_sitio, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO)
		{

			$clase = $database->get("TBL_WEBINARS_CURSOS_DETALLES_CLASES",
				[
					"ID",
					"TITULO",
					"DESCRIPCION",
					"ETIQUETA",
					"FECHA_CLASE",
					"ID_WEBINAR_DETALLES",
				],
				[
					"AND" => [
						"ARCHIVADO"=> 0,
						"ID" => $id_clase
					],

				]
			);

			$error_info = $database->error();
					if ($error_info[2])
					{
						$codigo_error = $error_info[1];
						$mensaje_error = $error_info[2];
						return false;
					}

					// Retornar true si la inserción fue exitosa
					return true;
		}, true);

		// Verificar el valor de retorno de la función de acción
		if ($respuesta === true)
		{
			$response["response"] = "success";
			$response["message"] = "Se obtuvo la información de la clase de manera exitosa.";
			$response["data"] = $clase;
		}
		else
		{
			$response["response"] = "error";
			$response["title"] = "Error al obtener la clase.";
			$response["message"] = ["Hubo un problema al intentar insertar la tarea: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
		}

		print_r(json_encode($response));
			
	}, $entidad."get_clase_webinars_by_id");
// ================== INSERT CLASES WEBINAR =================
	$insert_webinars_curso_clase = new InsertDBOperation("TBL_WEBINARS_CURSOS_DETALLES_CLASES", 
	["ID_WEBINAR_DETALLES", "TITULO", "DESCRIPCION", "ETIQUETA", "ARCHIVADO", "FECHA_CLASE"]);
	$insert_webinars_curso_clase->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$router->map('POST', "$entidad/cursos/clases/", function () {

		global $insert_webinars_curso_clase, $database, $INSTANCIA;
		$json = file_get_contents("php://input");
		$clase = json_decode($json, true); // Decodifica el JSON como un array asociativo
		
		$fechas = $database->get("TBL_WEBINARS_CURSOS_DETALLES", [
			"ID",
			"FECHA_INICIO",
			"FECHA_FINAL"
		], [
			"ID" => $clase["ID_WEBINAR_DETALLES"]
		]);

		// Verificar si se encontraron las fechas del webinar
		if ($fechas) {
			// Verificar que la fecha de la clase esté dentro del rango del webinar
			if ($clase["FECHA_CLASE"] < $fechas["FECHA_INICIO"] || $clase["FECHA_CLASE"] > $fechas["FECHA_FINAL"]) {
				$response = ["response" => "warning", "message" => "La fecha para la clase no está en el periodo del webinar, por favor, elija una fecha válida"];
			} else {
				$response = $insert_webinars_curso_clase->execute();
			}
		} else {
			$response = ["response" => "error", "message" => "No se encontraron las fechas de inicio y finalización del webinar"];
		}

		print_r(json_encode($response));
	}, $entidad . "_insert_webinars_curso_clase");
// ================ UPDATE CLASE WEBINAR ================= 
	$update_webinars_clase = new UpdateDBOperation("TBL_WEBINARS_CURSOS_DETALLES_CLASES",  ["TITULO", "DESCRIPCION", "ETIQUETA", "FECHA_CLASE"], "ID");
	$router->map( 'PUT', "$entidad/curso/editar-clase/", function(){
		global $database, $INSTANCIA, $USUARIO, $mailjet, $mailjet_resources;
		$json = file_get_contents("php://input");
		$request_data = json_decode($json, true);
		
		$codigo_error = null;
		$mensaje_error = null;
		$tipo_error = null;
		$datos_anteriores = null;
		$usuarios_inscritos = null;
		$notificaciones_enviadas = 0;
		
		$respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$datos_anteriores, &$usuarios_inscritos, &$notificaciones_enviadas, $request_data, $mailjet, $mailjet_resources)
		{
			$datos_anteriores = $database->get("TBL_WEBINARS_CURSOS_DETALLES_CLASES", [
				"[><]TBL_WEBINARS_CURSOS_DETALLES" => ["ID_WEBINAR_DETALLES" => "ID"],
				"[><]TBL_WEBINARS_CURSOS" => ["TBL_WEBINARS_CURSOS_DETALLES.ID_WEBINAR" => "ID"]
			], 
			[
				"TBL_WEBINARS_CURSOS_DETALLES_CLASES.TITULO",
				"TBL_WEBINARS_CURSOS_DETALLES_CLASES.DESCRIPCION", 
				"TBL_WEBINARS_CURSOS_DETALLES_CLASES.FECHA_CLASE",
				"TBL_WEBINARS_CURSOS.NOMBRE(TITULO_CURSO)",
				"TBL_WEBINARS_CURSOS_DETALLES.ID(ID_CURSO_DETALLE)"
			], 
			[
				"TBL_WEBINARS_CURSOS_DETALLES_CLASES.ID" => $request_data['ID']
			]);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "BD-000000001 | ".$error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

			$fechas = $database->get("TBL_WEBINARS_CURSOS_DETALLES", 
			[
				"ID",
				"FECHA_INICIO", 
				"FECHA_FINAL"
			], 
			[
				"ID" => $datos_anteriores["ID_CURSO_DETALLE"]
			]);

			if (!$fechas) 
			{
				$codigo_error = "BD-000000002";
				$mensaje_error = "No se encontraron las fechas de inicio y finalización del webinar";
				$tipo_error = "VALIDACION";
				return false;
			}

			if ($request_data["FECHA_CLASE"] < $fechas["FECHA_INICIO"] || $request_data["FECHA_CLASE"] > $fechas["FECHA_FINAL"]) {
				$codigo_error = "RANGO-001";
				$mensaje_error = "La fecha para la clase no está en el periodo del webinar, por favor, elija una fecha válida";
				$tipo_error = "VALIDACION";
				return false;
			}

			if (isset($request_data['FECHA_CLASE']) && $request_data['FECHA_CLASE'] !== $datos_anteriores['FECHA_CLASE']) 
			{
				$usuarios_inscritos = $database->select("TBL_WEBINARS_PAGO", 
				[
					"[><]TBL_WEBINARS_USUARIOS" => ["ID_USUARIO" => "ID"]
				], 
				[
					"TBL_WEBINARS_USUARIOS.EMAIL",
					"TBL_WEBINARS_USUARIOS.NOMBRE", 
					"TBL_WEBINARS_USUARIOS.APELLIDO",
					"TBL_WEBINARS_PAGO.ID_WEBINAR"
				], 
				[
					"TBL_WEBINARS_PAGO.ID_WEBINAR" => $datos_anteriores["ID_CURSO_DETALLE"],
					"TBL_WEBINARS_PAGO.ID_INSTANCIA" => $INSTANCIA,
					"TBL_WEBINARS_PAGO.ARCHIVADO" => 0,
					"TBL_WEBINARS_PAGO.STATUS" => ["pagada", "creada"]
				]);

				$error_info = $database->error();
				if ($error_info[2])
				{
					$codigo_error = "BD-000000003 | ".$error_info[1];
					$mensaje_error = $error_info[2];
					$tipo_error = "CONSULTA SQL";
					return false;
				}

				// Enviar emails si hay usuarios inscritos
				if($usuarios_inscritos && count($usuarios_inscritos) > 0)
				{
					$emails_enviados = 0;
					$titulo_curso = $datos_anteriores['TITULO_CURSO'] ?? 'Curso';
					$titulo_clase = $datos_anteriores['TITULO'] ?? 'Clase';
					
					$mensaje_cambio = "La fecha de la clase '{$titulo_clase}' ha cambiado de {$datos_anteriores['FECHA_CLASE']} a {$request_data['FECHA_CLASE']}";
					
					foreach($usuarios_inscritos as $usuario) {
						$email = trim($usuario['EMAIL']);
						$nombre_completo = trim($usuario['NOMBRE'] . ' ' . $usuario['APELLIDO']);
						
						if (!empty($email)) 
							{
							$body = [
								'Messages' => [
									[
										'From' => 
										[
											'Email' => 'noreplay@clevertechnology.com.mx',
											'Name' => 'Food for Life Institute'
										],
										'To' => [
											[
												'Email' => $email,
												'Name' => $nombre_completo
											]
										],
										'TemplateID' => 7301488,
										'TemplateLanguage' => true,
										'Subject' => 'Cambio en la fecha de clase - ' . $titulo_curso,
										'Variables' => [
											'descripcion' => $mensaje_cambio,
											'NOMBRE_CURSO' => $titulo_curso
										]
									]
								]
							];
							
							$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
							$envio_response = $email_result->getData()['Messages'][0];
							
							if($envio_response['Status'] === 'success') {
								$emails_enviados++;
							}
						}
					}
					
					$notificaciones_enviadas = $emails_enviados;
				}
			}

			// Actualizar la clase
			$data = $database->update("TBL_WEBINARS_CURSOS_DETALLES_CLASES",
				[
					"TITULO" => $request_data["TITULO"],
					"DESCRIPCION" => $request_data["DESCRIPCION"],
					"ETIQUETA" => $request_data["ETIQUETA"],
					"FECHA_CLASE" => $request_data["FECHA_CLASE"],
				],		
				[
					"ID" => $request_data["ID"]
				]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "BD-000000004 | ".$error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = "ACTUALIZACION";
				return false;
			}

			return true;
		});

		if(!$mensaje_error)
		{
			$response = [
				"response" => "success",
				"title" => "¡Clase actualizada correctamente!",
				"message" => "Los datos de la clase han sido actualizados exitosamente"
			];
		}
		else
		{
			$response = [
				"response" => "error",
				"title" => "Error al actualizar la clase",
				"message" => $mensaje_error,
				"codigo_error" => $codigo_error,
				"tipo_error" => $tipo_error
			];
		}
		
		$response["last"]= $database->last();
		print_r(json_encode($response));
	}, $entidad."_update_webinars_clase_webinar");
// ================ UPDATE CLASES WEBINAR ORDEN ================= 
	$update_webinars_orden_tema = new UpdateDBOperation("TBL_WEBINARS_CURSOS_DETALLES_CLASES",  ["ORDEN"], "ID");
	$router->map( 'PUT', "$entidad/curso/orden_clase/", function(){
		global $update_webinars_orden_tema, $database;
		$response = $update_webinars_orden_tema->execute();
		print_r(json_encode($response));
	}, $entidad."_update_webinars_clase_orden");
// =================== DELETE CLASE WEBINAR ==========================
	$router->map( 'PUT', "$entidad/cursos/clases/archivar/", function() {
		global $database;
		$id_clase = $_REQUEST["id_clase"];
		$response = array("response"=>"success");
		$data = $database->update("TBL_WEBINARS_CURSOS_DETALLES_CLASES",
			[
				"ARCHIVADO" => 1
			],		
			[
				"ID" => $id_clase
			]
		);
		$response["data"] = $data;
		print_r(json_encode($response));
	}, $entidad."_delete_clase_webinar");
// ================ DUPLICAR FECHA =================
	$router->map('GET', "$entidad/fechas/duplicar/", function(){
		global $database, $INSTANCIA, $USUARIO;

		$codigo_error = "";
		$mensaje_error = "";

		$fecha = [];
		$clases = [];    
		$id_fecha	= $_REQUEST["id_fecha"];

		$respuesta = $database->action(function ($database) use (&$fecha, &$clases, &$id_fecha, &$solicitud_sitio, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO)
		{

			$fecha = $database->get("TBL_WEBINARS_CURSOS_DETALLES",
									[
										"ID_INSTANCIA",
										"ID_WEBINAR",
										"COSTO",
										"DESCRIPCION",
										"FECHA_INICIO",
										"FECHA_FINAL",
										"HORA_INICIO",
										"HORA_FINAL",
										"plazos",
										"BENEFICIOS",
										"PREGUNTAS",
										"TESTIMONIALES"
									],
									[
										"ID_INSTANCIA" => $INSTANCIA,
										"ID" => $id_fecha,
										"ELIMINADO" => 0
									]
			);

			$error_info = $database->error();

			if($error_info[2])
			{
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
			}

			$fecha[DESCRIPCION] = $fecha[DESCRIPCION] . " (Duplicado)";
				

			$clases = $database->select("TBL_WEBINARS_CURSOS_DETALLES_CLASES",
			[
				"ID_INSTANCIA",
				"ID_WEBINAR_DETALLES",
				"TITULO",
				"DESCRIPCION",
				"ORDEN",
				"ARCHIVADO",
				"FECHA_cLASE",
			],
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_WEBINAR_DETALLES" => $id_fecha,
				"ARCHIVADO" => 0
			]);
			
			$error_info = $database->error();
			if($error_info[2])
			{
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
			}

			$database->insert("TBL_WEBINARS_CURSOS_DETALLES", $fecha);
			
			$error_info = $database->error();
			if($error_info[2])
			{
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
			}

			$id = $database->id();

			foreach($clases as $key => $value) {
				$value[ID_WEBINAR_DETALLES] = $id;
				$database->insert("TBL_WEBINARS_CURSOS_DETALLES_CLASES", $value);

				$error_info = $database->error();
				if($error_info[2])
				{
					$codigo_error = $error_info[1];
					$mensaje_error = $error_info[2];
					return false;
				}
				
			}	

			return true;

		}, true);

		if($respuesta)
		{
			$response["response"] = "success";
			$response["message"] = "Se obtuvieron los detalles del sitio de manera exitosa.";
			$response["data"] = $fecha;
		}

		else {
			$response["response"] = "error";
			$response["title"] = "Error al obtener la información del sitio solicitado.";
			$response["message"] = ["Hubo un problema al intentar obtener los detalles del sitio: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
		}

		print_r(json_encode($response));

	}, $entidad."get_duplicar_fecha");
// ================ GET TAREAS BY CLASE =================
	$router->map('GET', "$entidad/cursos/clases/clase/tareas/", function(){
		global $database, $USUARIO, $INSTANCIA;

		$id_clase = $_REQUEST["id_clase"];
		$tareas = [];

		$codigo_error = "";
		$mensaje_error = "";

		$respuesta = $database->action(function ($database) use (&$id_clase, &$tareas,  &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO)
		{
			$tareas = $database->select("TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS",
				[
					"[><]TBL_WEBINARS_CURSOS_DETALLES_CLASES" => ["ID_WEBINAR_CLASE" => "ID"]
				],
				[
					"TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS.ID", 
					"TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS.ID_WEBINAR_CLASE", 
					"TBL_WEBINARS_CURSOS_DETALLES_CLASES.TITULO(TITULO_CLASE)",
					"TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS.TITULO", 
					"TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS.DESCRIPCION", 
					"TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS.FECHA_ENTREGA", 
					"TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS.HORA_ENTREGA",
					"TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS.DOCUMENTO_ADJUNTO"		
				],
				[
					"AND" => [
						"TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS.ID_INSTANCIA" => $INSTANCIA,
						"TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS.ARCHIVADO"=> 0,
						"TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS.ID_WEBINAR_CLASE" => $id_clase
					],
					"ORDER" => ["ID" => "ASC"]
		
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

		// Verificar el valor de retorno de la función de acción
		if ($respuesta === true)
		{
			$response["response"] = "success";
			$response["message"] = "Se obtuvieron las tareas de manera exitosa.";
			$response["data"] = $tareas;
		}
		else
		{
			$response["response"] = "error";
			$response["title"] = "Error al obtener las tareas.";
			$response["message"] = ["Hubo un problema al obtener las tareas: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
		}
			print_r(json_encode($response));		
	}, $entidad."get_clases_webinars_clases_tareas");
// ================ GET SINGLE TAREA BY CLASE =================
	$router->map('GET', "$entidad/cursos/clases/clase/tarea/", function(){
		global $database, $USUARIO, $INSTANCIA;

		$id_tarea = $_REQUEST["id_tarea"];
		$tareas = [];

		$codigo_error = "";
		$mensaje_error = "";

		$respuesta = $database->action(function ($database) use (&$id_tarea, &$tareas,  &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO)
		{
			$tareas = $database->get("TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS",
				["[><]TBL_WEBINARS_CURSOS_DETALLES_CLASES" => ["ID_WEBINAR_CLASE" => "ID"]],
				[
					"TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS.ID", 
					"TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS.ID_WEBINAR_CLASE", 
					"TBL_WEBINARS_CURSOS_DETALLES_CLASES.TITULO(TITULO_CLASE)",
					"TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS.TITULO", 
					"TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS.DESCRIPCION", 
					"TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS.FECHA_ENTREGA", 
					"TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS.HORA_ENTREGA",
					"TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS.DOCUMENTO_ADJUNTO",
					"TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS.CALIFICACION"
				],
				[
					"AND" => [
						"TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS.ID_INSTANCIA" => $INSTANCIA,
						"TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS.ARCHIVADO"=> 0,
						"TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS.ID" => $id_tarea
					],
		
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

		// Verificar el valor de retorno de la función de acción
		if ($respuesta === true)
		{
			$response["response"] = "success";
			$response["message"] = "Se obtuvo la tarea de manera exitosa.";
			$response["data"] = $tareas;
		}
		else
		{
			$response["response"] = "error";
			$response["title"] = "Error al obtener las tareas.";
			$response["message"] = ["Hubo un problema al obtener las tareas: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
		}
			print_r(json_encode($response));		
	}, $entidad."get_single_clases_webinars_clases_tarea");
// ================ POST TAREA =================
	$router->map('POST', "$entidad/cursos/clases/tarea/", function () {

		global $database, $INSTANCIA, $USUARIO;
		$json = file_get_contents("php://input");
		$tarea = json_decode($json, true); 
		
		$tarea["ID_INSTANCIA"] = $INSTANCIA;
		
		$codigo_error = "";
		$mensaje_error = "";
	
	
		$respuesta = $database->action(function ($database) use (&$tarea, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO)
		{
			$database->insert("TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS", $tarea);
			
			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
			}

			// Retornar true si la inserción fue exitosa
			return true;
		}, true);

		// Verificar el valor de retorno de la función de acción
		if ($respuesta === true)
		{
			$response["response"] = "success";
			$response["message"] = "Se Inserto la tarea de la clase de manera exitosa.";
			$response["data"] = $tarea;
		}
		else
		{
			$response["response"] = "error";
			$response["title"] = "Error al insertar la tarea.";
			$response["message"] = ["Hubo un problema al intentar insertar la tarea: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
		}

		print_r(json_encode($response));

	}, $entidad . "_insert_webinars_curso_clase_tarea");
// ================== UPDATE TAREA BY ID =================
	$router->map('PUT', "$entidad/cursos/clases/editar-tarea/", function(){
		global $database, $INSTANCIA, $USUARIO;

		$codigo_error = "";
		$mensaje_error = "";

		$json = file_get_contents("php://input");
		$clase = json_decode($json, true);
		
		$respuesta = $database->action(function ($database) use (&$clase, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO)
		{
			
			$actualizar_tarea = $database->update("TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS",
				[
					"ID_WEBINAR_CLASE" =>$clase["ID_WEBINAR_CLASE"],
					"TITULO" => $clase["TITULO"],
					"DESCRIPCION"=> $clase["DESCRIPCION"],
					"CALIFICACION" => $clase["CALIFICACION"],
					"FECHA_ENTREGA"=> $clase["FECHA_ENTREGA"],
					"HORA_ENTREGA"=> $clase["HORA_ENTREGA"],
					"DOCUMENTO_ADJUNTO"=> $clase["DOCUMENTO_ADJUNTO"],
				],
				[
					"AND" => [
						"ARCHIVADO"=> 0,
						"ID" => $clase["ID"]
					],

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


		if ($respuesta === true)
		{
			$response["response"] = "success";
			$response["message"] = "Se actualizó la tarea de manera exitosa.";
			$response["data"] = $clase;
		}
		else
		{
			$response["response"] = "error";
			$response["title"] = "Error al actualizar la tarea.";
			$response["message"] = ["Hubo un problema al intentar actualizar la tarea: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
		}

		print_r(json_encode($response));
			
	}, $entidad."update_tarea_clase_webinars");
// =================== DELETE CLASE WEBINAR ==========================
	$router->map( 'PUT', "$entidad/cursos/tarea/archivar/", function() {
		global $database;
		$id_tarea = $_REQUEST["id_tarea"];
		$response = array("response"=>"success");
		$data = $database->update(
			"TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS",
			["ARCHIVADO" => 1],
			["ID" => $id_tarea]
		);
		$response["data"] = $data->errorInfo();
		print_r(json_encode($response));
	}, $entidad."_delete_tarea_webinar");

// ================ GET DOCUMENTOS_ADJUNTOS BY CURSO =================
	$router->map('GET', "$entidad/curso/documentos/", function(){
		global $database, $USUARIO, $INSTANCIA;

		$id_curso = $_REQUEST["id_curso"];
		$documentos = [];

		$codigo_error = "";
		$mensaje_error = "";

		$respuesta = $database->action(function ($database) use (&$id_curso, &$documentos,  &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO)
		{
			$documentos = $database->select("TBL_WEBINARS_CURSOS_DETALLES_DOCUMENTOS",
				"*",
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ARCHIVADO" => 0,
					"ID_CURSO" => $id_curso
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

		// Verificar el valor de retorno de la función de acción
		if ($respuesta === true)
		{
			$response["response"] = "success";
			$response["message"] = "Se obtuvieron los documentos adjuntos al curso de manera exitosa.";
			$response["data"] = $documentos;
		}
		else
		{
			$response["response"] = "error";
			$response["title"] = "Error al obtener los documentos.";
			$response["message"] = ["Hubo un problema al obtener los documentos del curso indicado: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
		}
			print_r(json_encode($response));		
	}, $entidad."get_documentos_adjuntos_by_fecha");

// ================ GET DOCUMENTOS_ADJUNTOS BY CURSO =================
$router->map('GET', "$entidad/cursos/clases/clase/documentos/", function(){
	global $database, $USUARIO, $INSTANCIA;

	$id_clase = $_REQUEST["id_clase"];
	$tareas = [];

	$codigo_error = "";
	$mensaje_error = "";

	$respuesta = $database->action(function ($database) use (&$id_clase, &$tareas,  &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO)
	{
		$tareas = $database->select("TBL_WEBINARS_CURSOS_DETALLES_CLASES_DOCUMENTOS_ADJUNTOS",
			[
				"[><]TBL_WEBINARS_CURSOS_DETALLES_CLASES" => ["ID_WEBINAR_CLASE" => "ID"]
			],
			[
				"TBL_WEBINARS_CURSOS_DETALLES_CLASES_DOCUMENTOS_ADJUNTOS.ID", 
				"TBL_WEBINARS_CURSOS_DETALLES_CLASES_DOCUMENTOS_ADJUNTOS.ID_WEBINAR_CLASE", 
				"TBL_WEBINARS_CURSOS_DETALLES_CLASES.TITULO(TITULO_CLASE)",
				"TBL_WEBINARS_CURSOS_DETALLES_CLASES_DOCUMENTOS_ADJUNTOS.TITULO", 
				"TBL_WEBINARS_CURSOS_DETALLES_CLASES_DOCUMENTOS_ADJUNTOS.DESCRIPCION", 
				"TBL_WEBINARS_CURSOS_DETALLES_CLASES_DOCUMENTOS_ADJUNTOS.DOCUMENTO_ADJUNTO",     
			],
			[
				"AND" => [
					"TBL_WEBINARS_CURSOS_DETALLES_CLASES_DOCUMENTOS_ADJUNTOS.ID_INSTANCIA" => $INSTANCIA,
					"TBL_WEBINARS_CURSOS_DETALLES_CLASES_DOCUMENTOS_ADJUNTOS.ARCHIVADO"=> 0,
					"TBL_WEBINARS_CURSOS_DETALLES_CLASES_DOCUMENTOS_ADJUNTOS.ID_WEBINAR_CLASE" => $id_clase
				],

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

	// Verificar el valor de retorno de la función de acción
	if ($respuesta === true)
	{
		$response["response"] = "success";
		$response["message"] = "Se obtuvieron los documentos de manera exitosa.";
		$response["data"] = $tareas;
	}
	else
	{
		$response["response"] = "error";
		$response["title"] = "Error al obtener los documentos.";
		$response["message"] = ["Hubo un problema al obtener los documentos: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
	}
		print_r(json_encode($response));		
    }, $entidad."get_clases_webinars_clases_documentos_adjuntos");

// ================== GET DOCUEMTNO CLASE BY ID ======================
	$router->map('GET', "$entidad/curso/documento/", function(){
		global $database, $USUARIO, $INSTANCIA;

		$id_documento = $_REQUEST["id_documento"];		
		$documento = [];

		$codigo_error = "";
		$mensaje_error = "";

		$respuesta = $database->action(function ($database) use (&$id_documento, &$documento, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO)
		{
			$documento = $database->get("TBL_WEBINARS_CURSOS_DETALLES_DOCUMENTOS",				
				"*",
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID" => $id_documento	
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

		// Verificar el valor de retorno de la función de acción
		if ($respuesta === true)
		{
			$response["response"] = "success";
			$response["message"] = "Se obtuvo la información del documento de manera exitosa.";
			$response["data"] = $documento;
		}
		else
		{
			$response["response"] = "error";
			$response["title"] = "Error al obtener el documento.";
			$response["message"] = ["Hubo un problema al obtener el documento: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
		}
			print_r(json_encode($response));		
		}, $entidad."get_single_documento_curso");

// ================== GET DOCUEMTNO CLASE BY ID ======================
$router->map('GET', "$entidad/cursos/clases/clase/documento/", function(){
	global $database, $USUARIO, $INSTANCIA;

	$id_documento = $_REQUEST["id_documento"];
	$tareas = [];

	$codigo_error = "";
	$mensaje_error = "";

	$respuesta = $database->action(function ($database) use (&$id_documento, &$tareas,  &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO)
	{
		$tareas = $database->get("TBL_WEBINARS_CURSOS_DETALLES_CLASES_DOCUMENTOS_ADJUNTOS",
			[
				"[><]TBL_WEBINARS_CURSOS_DETALLES_CLASES" => ["ID_WEBINAR_CLASE" => "ID"]
			],
			[
				"TBL_WEBINARS_CURSOS_DETALLES_CLASES_DOCUMENTOS_ADJUNTOS.ID", 
				"TBL_WEBINARS_CURSOS_DETALLES_CLASES_DOCUMENTOS_ADJUNTOS.ID_WEBINAR_CLASE", 
				"TBL_WEBINARS_CURSOS_DETALLES_CLASES.TITULO(TITULO_CLASE)",
				"TBL_WEBINARS_CURSOS_DETALLES_CLASES_DOCUMENTOS_ADJUNTOS.TITULO", 
				"TBL_WEBINARS_CURSOS_DETALLES_CLASES_DOCUMENTOS_ADJUNTOS.DESCRIPCION", 
				"TBL_WEBINARS_CURSOS_DETALLES_CLASES_DOCUMENTOS_ADJUNTOS.DOCUMENTO_ADJUNTO",    
			],
			[
				"AND" => [
					"TBL_WEBINARS_CURSOS_DETALLES_CLASES_DOCUMENTOS_ADJUNTOS.ID_INSTANCIA" => $INSTANCIA,
					"TBL_WEBINARS_CURSOS_DETALLES_CLASES_DOCUMENTOS_ADJUNTOS.ARCHIVADO"=> 0,
					"TBL_WEBINARS_CURSOS_DETALLES_CLASES_DOCUMENTOS_ADJUNTOS.ID" => $id_documento
				],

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

	// Verificar el valor de retorno de la función de acción
	if ($respuesta === true)
	{
		$response["response"] = "success";
		$response["message"] = "Se obtuvo la tarea de manera exitosa.";
		$response["data"] = $tareas;
	}
	else
	{
		$response["response"] = "error";
		$response["title"] = "Error al obtener el documento.";
		$response["message"] = ["Hubo un problema al obtener el documento: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
	}
		print_r(json_encode($response));		
	}, $entidad."get_single_clases_webinars_clases_documentos");

		// ================ POST DOCUMENTO ADJUNTO =================
		$router->map('POST', "$entidad/cursos/clases/documento/", function () {

		global $database, $INSTANCIA, $USUARIO;
		$json = file_get_contents("php://input");
		$documento = json_decode($json, true); 
		
		$codigo_error = "";
		$mensaje_error = "";


		$respuesta = $database->action(function ($database) use (&$documento, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO)
		{
			$database->insert("TBL_WEBINARS_CURSOS_DETALLES_CLASES_DOCUMENTOS_ADJUNTOS",
								[
									"ID_INSTANCIA" => $INSTANCIA,
									"ID_WEBINAR_CLASE" => $documento["ID_WEBINAR_CLASE"],
									"TITULO" => $documento["TITULO"],
									"DESCRIPCION" => $documento["DESCRIPCION"],
									"DOCUMENTO_ADJUNTO" => $documento["DOCUMENTO_ADJUNTO"],
									"NOMBRE_DOCUMENTO" => $documento["NOMBRE_DOCUMENTO"]
								]
							);
			
			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
			}

			// Retornar true si la inserción fue exitosa
			return true;
		}, true);

		// Verificar el valor de retorno de la función de acción
		if ($respuesta === true)
		{
			$response["response"] = "success";
			$response["message"] = "Se Inserto el documento adjunto de manera exitosa.";
			$response["data"] = $documento;
		}
		else
		{
			$response["response"] = "error";
			$response["title"] = "Error al insertar el documento adjunto.";
			$response["message"] = ["Hubo un problema al intentar insertar el documento adjunto: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
		}

		print_r(json_encode($response));

	}, $entidad . "_insert_webinars_curso_clase_documento_adjunto");

// ================ POST DOCUMENTO ADJUNTO =================
$router->map('POST', "$entidad/curso/documento/", function () {

	global $database, $INSTANCIA, $USUARIO;
	$json = file_get_contents("php://input");
	$documento = json_decode($json, true); 
	
	$codigo_error = "";
	$mensaje_error = "";


	$respuesta = $database->action(function ($database) use (&$documento, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO)
	{
		$database->insert("TBL_WEBINARS_CURSOS_DETALLES_DOCUMENTOS",
							[
								"ID_INSTANCIA" => $INSTANCIA,
								"ID_CURSO" => $documento["ID_CURSO"],
								"TITULO" => $documento["TITULO"],
								"DESCRIPCION" => $documento["DESCRIPCION"],
								"DOCUMENTO_ADJUNTO" => $documento["DOCUMENTO_ADJUNTO"],
								"NOMBRE_DOCUMENTO" => $documento["NOMBRE_DOCUMENTO"],
								"USUARIO_CREACION" => $USUARIO
							]
						);
		
		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}

		// Retornar true si la inserción fue exitosa
		return true;
	}, true);

	// Verificar el valor de retorno de la función de acción
	if ($respuesta === true)
	{
		$response["response"] = "success";
		$response["message"] = "Se Inserto el documento adjunto de manera exitosa.";
		$response["data"] = $documento;
	}
	else
	{
		$response["response"] = "error";
		$response["title"] = "Error al insertar el documento adjunto.";
		$response["message"] = ["Hubo un problema al intentar insertar el documento adjunto: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
	}

	print_r(json_encode($response));

}, $entidad . "_insert_webinars_curso_documento_adjunto");

// ================== UPDATE DOCUMENTO BY ID =================
	$router->map('PUT', "$entidad/cursos/clases/editar-documento/", function(){
		global $database, $INSTANCIA, $USUARIO;

		$codigo_error = "";
		$mensaje_error = "";

		$json = file_get_contents("php://input");
		$documento = json_decode($json, true);
		
		$respuesta = $database->action(function ($database) use (&$documento, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO)
		{
			
			$actualizar_documento = $database->update("TBL_WEBINARS_CURSOS_DETALLES_CLASES_DOCUMENTOS_ADJUNTOS",
				[
					"ID_WEBINAR_CLASE" =>$documento["ID_WEBINAR_CLASE"],
					"TITULO" => $documento["TITULO"],
					"DESCRIPCION"=> $documento["DESCRIPCION"],
					"DOCUMENTO_ADJUNTO"=> $documento["DOCUMENTO_ADJUNTO"],
				],
				[
					"AND" => [
						"ARCHIVADO"=> 0,
						"ID" => $documento["ID"]
					],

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


		if ($respuesta === true)
		{
			$response["response"] = "success";
			$response["message"] = "Se actualizo el documento de manera exitosa.";
			$response["data"] = $documento;
		}
		else
		{
			$response["response"] = "error";
			$response["title"] = "Error al actualizar el documento.";
			$response["message"] = ["Hubo un problema al intentar actualizar el documento: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
		}

		print_r(json_encode($response));
			
	}, $entidad."update_documento_clase_webinars");

// ================== UPDATE DOCUMENTO CURSO BY ID =================
$router->map('PUT', "$entidad/curso/documento_editar/", function(){
	global $database, $INSTANCIA, $USUARIO;

	$codigo_error = "";
	$mensaje_error = "";

	$json = file_get_contents("php://input");
	$documento = json_decode($json, true);
	
	$respuesta = $database->action(function ($database) use (&$documento, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO)
	{
		
		$actualizar_documento = $database->update("TBL_WEBINARS_CURSOS_DETALLES_DOCUMENTOS",
			[				
				"TITULO" => $documento["TITULO"],
				"DESCRIPCION" => $documento["DESCRIPCION"],
				"DOCUMENTO_ADJUNTO" => $documento["DOCUMENTO_ADJUNTO"],
				"NOMBRE_DOCUMENTO" => $documento["NOMBRE_DOCUMENTO"],
				"USUARIO_ACTUALIZACION" => $USUARIO
			],
			[
				"AND" => [
					"ID_CURSO" => $documento["ID_CURSO"],
					"ID" => $documento["ID"],
					"ID_INSTANCIA" => $INSTANCIA,					
					"ARCHIVADO" => 0
				]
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


	if ($respuesta === true)
	{
		$response["response"] = "success";
		$response["message"] = "Se actualizo el documento de manera exitosa.";
		$response["data"] = $documento;
	}
	else
	{
		$response["response"] = "error";
		$response["title"] = "Error al actualizar el documento.";
		$response["message"] = ["Hubo un problema al intentar actualizar el documento: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
	}

	print_r(json_encode($response));
		
}, $entidad."update_documento_clase_webinars_fecha");
// =================== DELETE CLASE WEBINAR ==========================
	$router->map( 'PUT', "$entidad/cursos/documento/archivar/", function() {
		global $database;
		$id_documento = $_REQUEST["id_documento"];
		$response = array("response"=>"success");
		$data = $database->update(
			"TBL_WEBINARS_CURSOS_DETALLES_CLASES_DOCUMENTOS_ADJUNTOS",
			["ARCHIVADO" => 1],
			["ID" => $id_documento]
		);
		$response["data"] = $data->errorInfo();
		print_r(json_encode($response));
	}, $entidad."_delete_documento_webinar");
// =================== DELETE DOCUMENTO ADJUNTO A FECHA CURSO ==========================
$router->map( 'PUT', "$entidad/curso/documento_delete/", function() {
	global $database, $INSTANCIA;
	$id_documento = $_REQUEST["id_documento"];
	$response = array("response"=>"success");
	$data = $database->update(
		"TBL_WEBINARS_CURSOS_DETALLES_DOCUMENTOS",
		["ARCHIVADO" => 1],
		["ID" => $id_documento, "ID_INSTANCIA" => $INSTANCIA]
	);
	$response["data"] = $data->errorInfo();
	print_r(json_encode($response));
}, $entidad."_delete_documento_webinar_fecha");
// ================ GET FECHAS IMPORTANTES BY CLASE =================
	$router->map('GET', "$entidad/cursos/clases/clase/fechas/", function(){
		global $database, $USUARIO, $INSTANCIA;

		$id_clase = $_REQUEST["id_clase"];
		$fechas = [];

		$codigo_error = "";
		$mensaje_error = "";

		$respuesta = $database->action(function ($database) use (&$id_clase, &$fechas,  &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO)
		{
			$fechas = $database->select("TBL_WEBINARS_CURSOS_DETALLES_FECHAS_IMPORTANTES",
				[
					"[><]TBL_WEBINARS_CURSOS_DETALLES" => ["ID_CURSO_DETALLE" => "ID"]
				],
				[
					"TBL_WEBINARS_CURSOS_DETALLES_FECHAS_IMPORTANTES.ID", 
					"TBL_WEBINARS_CURSOS_DETALLES_FECHAS_IMPORTANTES.ID_CURSO_DETALLE", 
					"TBL_WEBINARS_CURSOS_DETALLES.DESCRIPCION(TITULO_CLASE)",
					"TBL_WEBINARS_CURSOS_DETALLES_FECHAS_IMPORTANTES.FECHA", 
					"TBL_WEBINARS_CURSOS_DETALLES_FECHAS_IMPORTANTES.DESCRIPCION", 
					"TBL_WEBINARS_CURSOS_DETALLES_FECHAS_IMPORTANTES.RELEVANCIA", 	
					"TBL_WEBINARS_CURSOS_DETALLES_FECHAS_IMPORTANTES.ARCHIVADO"
				],
				[
					"AND" => [
						"TBL_WEBINARS_CURSOS_DETALLES_FECHAS_IMPORTANTES.ID_INSTANCIA" => $INSTANCIA,
						"TBL_WEBINARS_CURSOS_DETALLES_FECHAS_IMPORTANTES.ARCHIVADO"=> 0,
						"TBL_WEBINARS_CURSOS_DETALLES_FECHAS_IMPORTANTES.ID_CURSO_DETALLE" => $id_clase
					],
		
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

		// Verificar el valor de retorno de la función de acción
		if ($respuesta === true)
		{
			$response["response"] = "success";
			$response["message"] = "Se obtuvieron las fechas importantes de manera exitosa.";
			$response["data"] = $fechas;
		}
		else
		{
			$response["response"] = "error";
			$response["title"] = "Error al obtener las fechas importantes.";
			$response["message"] = ["Hubo un problema al obtener las fechas importantes: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
		}
			print_r(json_encode($response));		
	}, $entidad."get_clases_webinars_clases_fechas_importantes");
// ================== INSERT FECHA IMPORTANTE =================
	$router->map('POST', "$entidad/cursos/clases/clase/fechas/", function(){
		global $database, $USUARIO, $INSTANCIA;

		$json =	file_get_contents("php://input"); 
		$fecha = json_decode($json); 

		$codigo_error = "";
		$mensaje_error = "";

		$respuesta = $database->action(function ($database) use (&$fecha, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO)
		{
			$fechas = $database->insert("TBL_WEBINARS_CURSOS_DETALLES_FECHAS_IMPORTANTES",
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_CURSO_DETALLE" => $fecha->ID_CURSO_DETALLE,
					"FECHA" => $fecha->FECHA,
					"DESCRIPCION" => $fecha->DESCRIPCION,
					"RELEVANCIA" => $fecha->RELEVANCIA,
					"USUARIO_CREACION" => $USUARIO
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

		// Verificar el valor de retorno de la función de acción
		if ($respuesta === true)
		{
			$response["response"] = "success";
			$response["message"] = "Se inserto de manera exitosa la fecha importante.";		
		}
		else
		{
			$response["response"] = "error";
			$response["title"] = "Error al insertar las fechas importantes.";
			$response["message"] = ["Hubo un problema al insertar las fechas importantes: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
		}
			print_r(json_encode($response));		
	}, $entidad."post_clases_webinars_clases_fechas_importantes");
// ================== UPDATE FECHA IMPORTANTE =================
	$router->map('PUT', "$entidad/cursos/clases/clase/fechas/", function(){
		global $database, $USUARIO, $INSTANCIA;

		$json =	file_get_contents("php://input"); 
		$fecha = json_decode($json); 

		$codigo_error = "";
		$mensaje_error = "";

		$respuesta = $database->action(function ($database) use (&$fecha, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO)
		{
			$fechas = $database->update("TBL_WEBINARS_CURSOS_DETALLES_FECHAS_IMPORTANTES",
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_CURSO_DETALLE" => $fecha->ID_CURSO_DETALLE,
					"FECHA" => $fecha->FECHA,
					"DESCRIPCION" => $fecha->DESCRIPCION,
					"RELEVANCIA" => $fecha->RELEVANCIA,
					"USUARIO_CREACION" => $USUARIO
				],
				[
					"ID" => $fecha->ID,
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_CURSO_DETALLE" => $fecha->ID_CURSO_DETALLE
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

		// Verificar el valor de retorno de la función de acción
		if ($respuesta === true)
		{
			$response["response"] = "success";
			$response["message"] = "Se actualizó de manera exitosa la fecha importante.";		
		}
		else
		{
			$response["response"] = "error";
			$response["title"] = "Error al actualizar las fechas importantes.";
			$response["message"] = ["Hubo un problema al actualizar las fechas importantes: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
		}
			print_r(json_encode($response));		
	}, $entidad."put_clases_webinars_clases_fechas_importantes");
// ================== GET SINGLE FECHA IMPORTANTE BY ID =================
	$router->map('GET', "$entidad/cursos/clases/clase/fecha/", function(){
		global $database, $INSTANCIA, $USUARIO;

		$codigo_error = "";
		$mensaje_error = "";

		$fecha = [];    
		$id_fecha = $_REQUEST["id_fecha"];

		$respuesta = $database->action(function ($database) use (&$fecha, &$id_fecha, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO)
		{

			$fecha = $database->get("TBL_WEBINARS_CURSOS_DETALLES_FECHAS_IMPORTANTES",
				[
					"ID",
					"ID_CURSO_DETALLE",
					"FECHA",
					"DESCRIPCION",
					"RELEVANCIA"				
				],
				[
					"AND" => [
						"ARCHIVADO"=> 0,
						"ID" => $id_fecha
					],

				]
			);

			$error_info = $database->error();
					if ($error_info[2])
					{
						$codigo_error = $error_info[1];
						$mensaje_error = $error_info[2];
						return false;
					}

					// Retornar true si la inserción fue exitosa
					return true;
		}, true);

		// Verificar el valor de retorno de la función de acción
		if ($respuesta === true)
		{
			$response["response"] = "success";
			$response["message"] = "Se obtuvo la información de la fecha de manera exitosa.";
			$response["data"] = $fecha;
			$response["last"] = $database->last();
		}
		else
		{
			$response["response"] = "error";
			$response["title"] = "Error al obtener la fecha.";
			$response["message"] = ["Hubo un problema al intentar obtener información de la fecha: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
		}

		print_r(json_encode($response));
			
	}, $entidad."get_fecha_importante_by_id");
// =================== DELETE FECHA IMPORTANTE WEBINAR ==========================
	$router->map( 'PUT', "$entidad/cursos/clases/fecha/archivar/", function() {
		global $database;
		$id_fecha = $_REQUEST["id_fecha"];
		$response = array("response"=>"success");
		$data = $database->update(
			"TBL_WEBINARS_CURSOS_DETALLES_FECHAS_IMPORTANTES",
			["ARCHIVADO" => 1],
			["ID" => $id_fecha]
		);
		$response["data"] = $data->errorInfo();
		print_r(json_encode($response));
	}, $entidad."_delete_fecha_importante_webinar");
// ================ GET ENTREGAS BY TAREA =================
	$router->map('GET', "$entidad/cursos/clases/entregas_by_tarea/", function(){
		global $database, $USUARIO, $INSTANCIA;

		$id_tarea = $_REQUEST["id_tarea"];
		$entregas = [];
		$calificacion = [];

		$codigo_error = "";
		$mensaje_error = "";

		$respuesta = $database->action(function ($database) use (&$id_tarea, &$entregas,  &$calificacion ,&$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO)
		{
			$entregas = $database->select("TBL_WEBINARS_TAREAS_ENTREGABLES",
				[
					"[><]TBL_WEBINARS_USUARIOS" => ["ID_USUARIO" => "ID"]
				],
				[
					"TBL_WEBINARS_TAREAS_ENTREGABLES.ID", 
					"TBL_WEBINARS_TAREAS_ENTREGABLES.ID_INSTANCIA", 				
					"TBL_WEBINARS_TAREAS_ENTREGABLES.ID_TAREA", 
					"TBL_WEBINARS_TAREAS_ENTREGABLES.ID_USUARIO", 
					"TBL_WEBINARS_TAREAS_ENTREGABLES.CALIFICACION", 
					"TBL_WEBINARS_TAREAS_ENTREGABLES.COMENTARIO", 
					"TBL_WEBINARS_TAREAS_ENTREGABLES.DOCUMENTO_ADJUNTO",
					"TBL_WEBINARS_TAREAS_ENTREGABLES.NOMBRE_DOCUMENTO",
					"TBL_WEBINARS_TAREAS_ENTREGABLES.FECHA_CREACION",
					"TBL_WEBINARS_USUARIOS.NOMBRE",	
					"TBL_WEBINARS_USUARIOS.APELLIDO"
				],
				[
					"AND" => [
						"TBL_WEBINARS_TAREAS_ENTREGABLES.ID_INSTANCIA" => $INSTANCIA,
						"TBL_WEBINARS_TAREAS_ENTREGABLES.ARCHIVADO"=> 0,
						"TBL_WEBINARS_TAREAS_ENTREGABLES.ID_TAREA" => $id_tarea
					],
					"ORDER" => ["ID" => "ASC"]
		
				]
				
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
			}

			foreach($entregas as $key => $entrega){

				$date = new DateTime($entrega["FECHA_CREACION"]);

				$fechaFormateada = $date->format('d') . ' de ' . strftime('%B', $date->getTimestamp()) . ' de ' . $date->format('Y');
				$horaFormateada = $date->format('H:i');
				
				setlocale(LC_TIME, 'es_ES.UTF-8');
				
				$fechaHoraFinal = $fechaFormateada . " a las " . $horaFormateada;

				$entregas[$key]["FECHA_CREACION"] = $fechaHoraFinal;
			}

			$calificacion = $database->get("TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS",["CALIFICACION"],["ID" => $id_tarea]);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
			}

			return true;

		}, true);

		// Verificar el valor de retorno de la función de acción
		if ($respuesta === true)
		{
			$response["response"] = "success";
			$response["message"] = "Se obtuvieron las entregas de manera exitosa.";
			$response["data"] = $entregas;			
			$response["calificacion"] = $calificacion["CALIFICACION"];
		}
		else
		{
			$response["response"] = "error";
			$response["title"] = "Error al obtener las entregas.";
			$response["message"] = ["Hubo un problema al obtener las entregas: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
		}
			print_r(json_encode($response));		
	}, $entidad."get_entregar_by_tarea");
// ================== ASIGNAR CALIFICACION BY ALUMNO =================
	$router->map('PUT', "$entidad/cursos/clases/asignar_calificacion_tarea/", function(){
		global $database, $INSTANCIA, $USUARIO, $mailjet, $mailjet_resources;

		$codigo_error = "";
		$mensaje_error = "";

		$calificacion = $_REQUEST["cal"];
		$comentarios = $_REQUEST["com"];
		$id_tarea = $_REQUEST["id_tarea"];
		
		$respuesta = $database->action(function ($database) use (&$id_tarea, &$calificacion, &$comentarios, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$alumno_info, &$tarea_info, $mailjet, $mailjet_resources)
		{
			// Obtener información del alumno y la tarea
			$entrega_info = $database->get("TBL_WEBINARS_TAREAS_ENTREGABLES",
				[
					"[><]TBL_WEBINARS_USUARIOS" => ["ID_USUARIO" => "ID"],
					"[><]TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS" => ["ID_TAREA" => "ID"]
				],
				[
					"TBL_WEBINARS_USUARIOS.NOMBRE",
					"TBL_WEBINARS_USUARIOS.APELLIDO", 
					"TBL_WEBINARS_USUARIOS.EMAIL",
					"TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS.TITULO(TITULO_TAREA)"
				],
				[
					"TBL_WEBINARS_TAREAS_ENTREGABLES.ID" => $id_tarea,
					"TBL_WEBINARS_TAREAS_ENTREGABLES.ID_INSTANCIA" => $INSTANCIA,
					"TBL_WEBINARS_TAREAS_ENTREGABLES.ARCHIVADO" => 0
				]
			);

			if(!$entrega_info)
			{
				$codigo_error = "ERR-000000000 | Entrega no encontrada";
				$mensaje_error = "No se encontró la entrega especificada";
				return false;
			}

			$alumno_info = $entrega_info;
			$tarea_info = $entrega_info;

			$actualizar_calificacion = $database->update("TBL_WEBINARS_TAREAS_ENTREGABLES",
				[
					"CALIFICACION" => $calificacion,
					"COMENTARIO" => $comentarios,
					"USUARIO_ACTUALIZACION" => $USUARIO
				],
				[
					"AND" => [
						"ID_INSTANCIA" => $INSTANCIA,
						"ARCHIVADO"=> 0,
						"ID" => $id_tarea,
					],

				]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
			}

            $body = [
                'Messages' => [
                    [
                        'From' => [
                            'Email' => 'noreplay@clevertechnology.com.mx',
                            'Name' => "Calificación de tarea " . $tarea_info['TITULO_TAREA']
                        ],
                        'To' => [
                            [
                                'Email' => $alumno_info['EMAIL'],
                            ]
                        ],
                        'TemplateID' => 7301488,
                        'TemplateLanguage' => true,
                        'Subject' => "Calificación de tarea",
                        'Variables' => [
                            "NOMBRE_CURSO" => $tarea_info['TITULO_TAREA'],
                            "descripcion" => "Se te ha calificado la tarea " . $tarea_info['TITULO_TAREA'] . " con una calificación de " . $calificacion . " y un comentario de: " . $comentarios,
                        ]
                    ]
                ]
            ];

            $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
            $envio_response = $email_result->getData()['Messages'][0];

            if($envio_response['Status'] !== 'success')
            {
                $codigo_error = "BDS-000018";
                $mensaje_error = "No se logró enviar un correo a " . $alumno_info["EMAIL"];
                $tipo_error = "ENVIO DE CORREO";
                return false;
            }

			return true;

		}, true);


		if ($respuesta === true)
		{
			$response["response"] = "success";
			$response["message"] = "Se asignó la calificación de manera exitosa y se notificó al alumno.";
			$response["data"] = [
				"calificacion" => $calificacion,
				"comentarios" => $comentarios,
				"alumno" => $alumno_info['NOMBRE'] . ' ' . $alumno_info['APELLIDO']
			];
		}
		else
		{
			$response["response"] = "error";
			$response["title"] = "Error al asignar calificación.";
			$response["message"] = ["Hubo un problema al intentar actualizar la calificación: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
		}

		print_r(json_encode($response));
			
	}, $entidad."update_calificacion_by_tarea");
// ================ GET ENTREGAS BY ALUMNO =================
	$router->map('GET', "$entidad/cursos/clases/entregas_by_alumno/", function(){
		global $database, $USUARIO, $INSTANCIA;

		$id_alumno = $_REQUEST["id_alumno"];
		$entregas = [];	

		$codigo_error = "";
		$mensaje_error = "";

		$respuesta = $database->action(function ($database) use (&$id_alumno, &$entregas ,&$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO)
		{
			$entregas = $database->select("TBL_WEBINARS_TAREAS_ENTREGABLES",
				[
					"[><]TBL_WEBINARS_USUARIOS" => ["ID_USUARIO" => "ID"],
					"[><]TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS" => ["ID_TAREA" => "ID"],
					"[>]TBL_WEBINARS_CURSOS_DETALLES_CLASES" => ["TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS.ID_WEBINAR_CLASE" => "ID"]
				],
				[
					"TBL_WEBINARS_TAREAS_ENTREGABLES.ID", 
					"TBL_WEBINARS_TAREAS_ENTREGABLES.ID_INSTANCIA", 				
					"TBL_WEBINARS_TAREAS_ENTREGABLES.ID_TAREA", 
					"TBL_WEBINARS_TAREAS_ENTREGABLES.ID_USUARIO",
					"TBL_WEBINARS_USUARIOS.ID_USUARIO_PUBLICO", 
					"TBL_WEBINARS_TAREAS_ENTREGABLES.CALIFICACION", 
					"TBL_WEBINARS_TAREAS_ENTREGABLES.DOCUMENTO_ADJUNTO",
					"TBL_WEBINARS_TAREAS_ENTREGABLES.NOMBRE_DOCUMENTO",
					"TBL_WEBINARS_TAREAS_ENTREGABLES.FECHA_CREACION",
					"TBL_WEBINARS_USUARIOS.NOMBRE",	
					"TBL_WEBINARS_USUARIOS.APELLIDO",
					"TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS.TITULO",
					"TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS.DESCRIPCION",
					"TBL_WEBINARS_CURSOS_DETALLES_CLASES.TITULO(CLASE)"
				],
				[
					"AND" => [
						"TBL_WEBINARS_TAREAS_ENTREGABLES.ID_INSTANCIA" => $INSTANCIA,
						"TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS.ARCHIVADO" => 0,
						"TBL_WEBINARS_USUARIOS.ID_USUARIO_PUBLICO" => $id_alumno
					],
					"ORDER" => ["ID" => "ASC"]
		
				]
				
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
			}

			foreach($entregas as $key => $entrega){

				$date = new DateTime($entrega["FECHA_CREACION"]);

				$fechaFormateada = $date->format('d') . ' de ' . strftime('%B', $date->getTimestamp()) . ' de ' . $date->format('Y');
				$horaFormateada = $date->format('H:i');
				
				setlocale(LC_TIME, 'es_ES.UTF-8');
				
				$fechaHoraFinal = $fechaFormateada . " a las " . $horaFormateada;

				$entregas[$key]["FECHA_CREACION"] = $fechaHoraFinal;
			}

			

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
			}

			return true;

		}, true);

		// Verificar el valor de retorno de la función de acción
		if ($respuesta === true)
		{
			$response["response"] = "success";
			$response["message"] = "Se obtuvieron las entregas del alumno de manera exitosa.";
			$response["data"] = $entregas;		
			//$response["last"] = $database->last();
		}
		else
		{
			$response["response"] = "error";
			$response["title"] = "Error al obtener las entregas del alumno.";
			$response["message"] = ["Hubo un problema al obtener las entregas del alumno: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
			//$response["last"] = $database->last();
		}
			print_r(json_encode($response));		
	}, $entidad."get_entregas_by_alumno");
//===================== GET ALUMNOS INSCRITOs BY CURSO =======================
	$router->map('GET', "$entidad/cursos/clases/alumnos/", function (){
		global $database, $INSTANCIA;

		$id_curso = $_REQUEST["id_curso"];	//Se obtiene el id del curso
		$alumnos = [];	//array de respuesta del servicio

		$mensaje_error = "";
		$codigo_error = "";

		$respuesta = $database->action(function ($database) use (&$id_curso, &$alumnos, &$mensaje_error, &$codigo_error, $INSTANCIA)
		{
			$alumnos = $database->select("TBL_WEBINARS_PAGO",
				[
					"[><]TBL_WEBINARS_USUARIOS" => ["ID_USUARIO" => "ID"]	//Inner Join entre la tabla de webinars pago y webinars usuarios para traer nombres y apellidos
				],
				[
					"TBL_WEBINARS_PAGO.ID_USUARIO",
					"TBL_WEBINARS_PAGO.ID_INSTANCIA",
					"TBL_WEBINARS_USUARIOS.NOMBRE",
					"TBL_WEBINARS_USUARIOS.APELLIDO",
					"TBL_WEBINARS_PAGO.ID_WEBINAR"
				],
				[
					"AND" => [
						"TBL_WEBINARS_PAGO.ID_INSTANCIA" => $INSTANCIA,
						"TBL_WEBINARS_PAGO.STATUS" => "pagada",
						"TBL_WEBINARS_PAGO.ID_WEBINAR" => $id_curso,
						"TBL_WEBINARS_PAGO.ARCHIVADO" => 0,
					]
				]
			);

			$error_info = $database->error();
			if ($error_info[2]){
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
			}

			return true;

		}, true);

		//Verificamos que la respuesta sea true
		if ($respuesta === true)
		{
			$response["response"] = "success";
			$response["message"] = "Se obtuvieron los datos de los alumnos inscritos al curso";
			$response["data"] = $alumnos;
			//$response["last"] = $database->last();
		}
		else 
		{
			$response["response"] = "error";
			$response["title"] = "Hubo un error al intentar obtener los datos de los alumnos.";
			$response["message"] = ["Hubo un problema al obtener a los alumnos inscritos al curso: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
			//$response["last"] = $database->last();
		}

		print_r(json_encode($response));
	}, $entidad."_get_alumnos_by_curso");
// ================ GET LISTA DE ASISTENCIA =================
	$router->map('GET', "$entidad/cursos/clases/get_lista_asistencia/", function(){
		global $database, $INSTANCIA;

		$lista_asistencia = [];
		$codigo_error = "";
		$mensaje_error = "";

		$respuesta = $database->action(function ($database) use (&$lista_asistencia,  &$codigo_error, &$mensaje_error, $INSTANCIA)
		{
			$lista_asistencia = $database->select("TBL_WEBINARS_CURSOS_DETALLES_CLASES_ASISTENCIA", [
				"ID",
				"ID_USUARIO",
				"ID_CLASE",
				"ARCHIVADO"
			], [
				"ID_INSTANCIA" => $INSTANCIA
			]);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
			}
			return true;

		}, true);

		// Verificar el valor de retorno de la función de acción
		if ($respuesta === true)
		{
			$response["response"] = "success";
			$response["message"] = "Se obtuvieron las lista de manera exitosa.";
			$response["data"] = $lista_asistencia;
		}
		else
		{
			$response["response"] = "error";
			$response["title"] = "Error al obtener las lista.";
			$response["message"] = ["Hubo un problema al obtener las lista: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
		}
			print_r(json_encode($response));		
	}, $entidad."get_clases_lista_asistencia");
// ================ INSERTAR/ACTUALIZAR LISTA DE ASISTENCIA =================
	$router->map('POST', "$entidad/cursos/clases/lista_asistencia/", function(){
		global $database, $USUARIO, $INSTANCIA;

		$data = json_decode(file_get_contents('php://input'), true);

		if(isset($data['asistencias']) && is_array($data['asistencias'])) {
			$id_instancia = $INSTANCIA; 
			$asistencias = $data['asistencias'];

			foreach($asistencias as $asistencia) {
				$id_usuario = $asistencia['id_usuario'];
				$id_clase = $asistencia['id_clase'];
				$archivado = $asistencia['archivado'];
				// Verifica si la asistencia ya existe
				$existing = $database->get("TBL_WEBINARS_CURSOS_DETALLES_CLASES_ASISTENCIA", "*", [
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_USUARIO" => $id_usuario,
					"ID_CLASE" => $id_clase
				]);

				if($existing) {
					// Si existe, actualiza el registro
					$database->update("TBL_WEBINARS_CURSOS_DETALLES_CLASES_ASISTENCIA", [
						"ARCHIVADO" => $archivado
					], [
						"ID" => $existing["ID"]
					]);
				} else {
					// Si no existe, inserta un nuevo registro
					$database->insert("TBL_WEBINARS_CURSOS_DETALLES_CLASES_ASISTENCIA", [
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_USUARIO" => $id_usuario,
						"ID_CLASE" => $id_clase,
						"ARCHIVADO" => $archivado
					]);
				}
			}
		} else {
			$response["response"] = "error";
			$response["title"] = "Error al guardar lista de asistencia.";
			$response["message"] = ["Hubo un problema al guardar los cambios."];
		}
		$response["response"] = "success";
		$response["message"] = "Se guardo de manera exitosa la lista de asistencia.";	
		print_r(json_encode($response));		
	}, $entidad."post_lista_asistencia");
// ================== GET SINGLE CLASE WEBINAR BY ID =================
	$router->map('GET', "$entidad/cursos/clases/calificacion/", function(){
		global $database, $INSTANCIA, $USUARIO;

		$codigo_error = "";
		$mensaje_error = "";

		$calificacion = [];    
		$id_tarea	= $_REQUEST["id_tarea"];

		$respuesta = $database->action(function ($database) use (&$calificacion, &$id_tarea, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO)
		{

			$calificacion = $database->get("TBL_WEBINARS_TAREAS_ENTREGABLES",
				[
					"ID",
					"ID_TAREA",
					"ID_USUARIO",
					"CALIFICACION",
					"COMENTARIO"
				],
				[
					"AND" => [
						"ARCHIVADO"=> 0,
						"ID" => $id_tarea
					],

				]
			);

			$error_info = $database->error();
					if ($error_info[2])
					{
						$codigo_error = $error_info[1];
						$mensaje_error = $error_info[2];
						return false;
					}

					// Retornar true si la inserción fue exitosa
					return true;
		}, true);

		// Verificar el valor de retorno de la función de acción
		if ($respuesta === true)
		{
			$response["response"] = "success";
			$response["message"] = "Se obtuvo la información de la entrega de manera exitosa.";
			$response["data"] = $calificacion;
		}
		else
		{
			$response["response"] = "error";
			$response["title"] = "Error al obtener la calificación.";
			$response["message"] = ["Hubo un problema al intentar obtener la calificación de la entrega: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
		}

		print_r(json_encode($response));
			
	}, $entidad."get_calificacion_by_tarea");
// =============== OBTENER DOCUMENTOS INDICADOS Y AGREGARLOS A CLASE ==========
	$router->map('POST', "$entidad/cargar_documentos_clases/", function(){
		global $database, $USUARIO, $INSTANCIA;             

		$documentos_adjuntos = $database->query(
			"SELECT 
				TBL_WEBINARS_CURSO_RECURSOS.NOMBRE,
				MIN(TBL_WEBINARS_CURSO_RECURSOS.ID) AS ID_RECURSO,
				MIN(TBL_WEBINARS_CURSO_RECURSOS.DESCRIPCION) AS DESCRIPCION,
				MIN(CASE
					WHEN TBL_WEBINARS_CURSO_RECURSOS.LINK IS NOT NULL AND TBL_WEBINARS_CURSO_RECURSOS.LINK <> '' THEN TBL_WEBINARS_CURSO_RECURSOS.LINK
					ELSE TBL_WEBINARS_CURSO_RECURSOS.ARCHIVO
				END) AS RECURSO
			FROM TBL_WEBINARS_CURSO_RECURSOS
			INNER JOIN TBL_WEBINARS_CURSOS_DETALLES ON TBL_WEBINARS_CURSO_RECURSOS.ID_FECHA = TBL_WEBINARS_CURSOS_DETALLES.ID
			INNER JOIN TBL_WEBINARS_CURSOS ON TBL_WEBINARS_CURSOS_DETALLES.ID_WEBINAR = TBL_WEBINARS_CURSOS.ID
			WHERE TBL_WEBINARS_CURSOS.ID = 15
			AND TBL_WEBINARS_CURSO_RECURSOS.NOMBRE 
			IN (
				'PRESENTACIÓN MODULO 1 \"AYURVEDA, VITALIDAD Y SALUD\" 09 SEPT 2022',
				'PRESENTACIÓN MODULO 2 \"AYURVEDA, VITALIDAD Y SALUD\" 13 SEPT 2022',
				'PRESENTACIÓN MODULO 3 \"AYURVEDA, VITALIDAD Y SALUD\" 13 SEPT 2022',
				'GUÍA GENERAL DE ALIMENTOS POR DOSHAS'
			)
			GROUP BY NOMBRE
			ORDER BY NOMBRE ASC;"
		)->fetchAll();

		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
		}	

		$fechas_curso = $database->query(
			"SELECT * FROM TBL_WEBINARS_CURSOS_DETALLES
			WHERE ID = 53 AND ID_WEBINAR = 15 AND ELIMINADO = 0"
		)->fetchAll();

		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
		}	

		foreach($fechas_curso as $key => $fecha){
			$database->insert("TBL_WEBINARS_CURSOS_DETALLES_CLASES",
								[
									"ID_INSTANCIA" => 21,
									"ID_WEBINAR_DETALLES" => $fecha['ID'],
									"TITULO" => 'Clase Generica',
									"DESCRIPCION" => 'Clase Generica',
									"ORDEN" => 1,
									"FECHA_CLASE" => '2024-07-09'
								]
							);
			if ( $database->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>$database->error()[2]];
			}	
		}

		$clases_curso = $database->query(
			"SELECT TBL_WEBINARS_CURSOS_DETALLES_CLASES.ID
			FROM TBL_WEBINARS_CURSOS_DETALLES_CLASES
			INNER JOIN TBL_WEBINARS_CURSOS_DETALLES 
			ON TBL_WEBINARS_CURSOS_DETALLES_CLASES.ID_WEBINAR_DETALLES = TBL_WEBINARS_CURSOS_DETALLES.ID
			WHERE TBL_WEBINARS_CURSOS_DETALLES.ID_WEBINAR = 15 AND TBL_WEBINARS_CURSOS_DETALLES.ID = 53"
		)->fetchAll();

		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
		}	

		foreach($clases_curso as $key => $clase){
			foreach($documentos_adjuntos as $documento){
				$database->insert("TBL_WEBINARS_CURSOS_DETALLES_CLASES_DOCUMENTOS_ADJUNTOS",
										[
											"ID_INSTANCIA" => 21,
											"ID_WEBINAR_CLASE" => $clases_curso[$key]['ID'],
											"TITULO" => $documento['NOMBRE'],
											"DESCRIPCION" => $documento['DESCRIPCION'],
											"DOCUMENTO_ADJUNTO" => $documento['RECURSO'],
											"NOMBRE_DOCUMENTO" => $documento['NOMBRE']
										]
									);	
			if ( $database->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>$database->error()[2]];
			}	

			}
		}
		
		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
		}
		
		$response["response"] = "success";	
		$response["documentos"] = $documentos_adjuntos;
		$response["fechas_curso"] = $fechas_curso;
		$response["clases_curso"] = $clases_curso;

		print_r(json_encode($response));
	}, $entidad."cargar_documentos_clases");
// ================ GET DISPONIBILIDAD DE CERTIFICADO ===================
	$router->map('GET', "$entidad/curso/certificado/", function(){
		global $database, $USUARIO, $INSTANCIA;

		$codigo_error = "";
		$mensaje_error = "";

		$id_curso = $_REQUEST["id_curso"];
		$certificado = [];

		$respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$id_curso, &$certificado, $INSTANCIA){
			$certificado = $database->get("TBL_WEBINARS_CURSOS_DETALLES",
				[
					"ID",
					"ID_INSTANCIA",
					"ID_WEBINAR",
					"DESCRIPCION",
					"CERTIFICADO"
				],
				[
					"AND" => [
						"ID" => $id_curso,
						"ID_INSTANCIA" => $INSTANCIA,
						"ELIMINADO" => 0
					]
				]
			);

			$error_info = $database->error();
			if($error_info[2]){
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
			}

			return true;

		}, true);

		if($respuesta === true){
			$response["response"] = "success";
			$response["message"] = "¡Se obtuvo la información del certificado de manera exitosa!";
			$response["data"] = $certificado;
			$response["last"] = $database->last();
		}
		else {
			$response["response"] = "error";
			$response["message"] = "Hubo un error al intentar obtener la información del certificado, intente de nuevo.";
			$response["CODIGO"] = $codigo_error;
			$response["MENSAJE"] = $mensaje_error;
			$response["last"] = $database->last();
		}

		print_r(json_encode($response));

	}, $entidad."get_disponibilidad_certificado");
// ========================= GET DISPONIBILIDAD DE CERTIFICADO ========================
	$router->map('PUT', "$entidad/curso/habilitar-certificado/", function(){
		global $database, $INSTANCIA;

		$json =	file_get_contents("php://input"); 
		$certificado = json_decode($json);

		$codigo_error = "";
		$mensaje_error = "";

		$respuesta = $database->action(function ($database) use (&$certificado, &$codigo_error, &$mensaje_error, $INSTANCIA){
			$habilitar = $database->update("TBL_WEBINARS_CURSOS_DETALLES",
				[
					"CERTIFICADO" => $certificado->CERTIFICADO
				],
				[
					"ID" => $certificado->ID,
					"ID_INSTANCIA" => $INSTANCIA,
					"ELIMINADO" => 0
				]
			);

			$error_info = $database->error();
			if($error_info[2]){
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
			}

			return true;

		}, true);

		if($respuesta === true){
			$response["response"] = "success";
			$response["message"] = "¡Se editó la disponibilidad del certficado de manera exitosa!";
			$response["last"] = $database->last();
		}
		else{
			$response["response"] = "error";
			$response["message"] = "Hubo un problema al intentar modificar la disponibilidad del certificado, intente de nuevo.";
			$response["CODIGO"] = $codigo_error;
			$response["MENSAJE"] = $mensaje_error;
			$response["last"] = $database->last();
		}

		print_r(json_encode($response));

	}, $entidad."_habilitar_deshabilitar_certificado");

//=============================== GET DATOS GENERALES FROM TBL_WEBINARS_CURSOS_DETALLES =========================================
	$router->map('GET', "$entidad/curso/clase/datos-generales/", function(){
		global $database, $INSTANCIA;

		$codigo_error = "";
		$mensaje_error = "";
		$id_curso = $_REQUEST["id_curso"];
		$datos_generales = [];

		$respuesta = $database->action(function ($database) use (&$id_curso, &$datos_generales, &$codigo_error, &$mensaje_error, $INSTANCIA){
			$datos_generales = $database->get("TBL_WEBINARS_CURSOS_DETALLES",
				[
					"ID",
					"DESCRIPCION",
					"LINK_WHATSAPP",
					"QR_WHATSAPP",
					"LINK_ZOOM",
					"MANUAL_PDF",
					"PRESENTACION_PDF"
				],
				[
					"AND" => [
						"ID" => $id_curso,
						"ID_INSTANCIA" => $INSTANCIA,
						"ELIMINADO" => 0
					]
				]
			);

			$error_info = $database->error();
			if($error_info[2]){
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
			}
			return true;

		}, true);

		if($respuesta == true){
			$response["response"] = "success";
			$response["message"] = "Se obtuvieron los datos generales de manera exitosa.";
			$response["data"] = $datos_generales;
			//$response["last"] = $database->last();
		}
		else {
			$response["response"] = "error";
			$response["title"] = "Hubo un error al intentar obtener los datos.";
			$response["message"] = "No fue posible obtener los datos generales del curso.";
			$response["CODIGO"] = $codigo_error;
			$response["MENSAJE"] = $mensaje_error;
			//$response["last"] = $database->last();
		}

		print_r(json_encode($response));
	}, $entidad."_get_datos_generales_fecha");

//==================== GUARDAR/PUT DATOS GENERALES ON TBL_WEBINARS_CURSOS_DETALLES ================================

	$router->map('PUT', "$entidad/clase/guardar-datos/", function(){
		global $database, $INSTANCIA;

		$json = file_get_contents("php://input");
		$datos_generales = json_decode($json);

		$codigo_error = "";
		$mensaje_error = "";

		$respuesta = $database->action(function ($database) use(&$datos_generales, &$codigo_error, &$mensaje_error, $INSTANCIA){
			
			$database->update("TBL_WEBINARS_CURSOS_DETALLES",
				[
					"LINK_WHATSAPP" => $datos_generales->LINK_WHATSAPP,
					"QR_WHATSAPP" => $datos_generales->QR_WHATSAPP,
					"LINK_ZOOM" => $datos_generales->LINK_ZOOM,
					"MANUAL_PDF" => $datos_generales->MANUAL_PDF,
					"PRESENTACION_PDF" => $datos_generales->PRESENTACION_PDF
				],
				[
					"AND" => [
						"ID" => $datos_generales->ID_CURSO,
						"ID_INSTANCIA" => $INSTANCIA,
						"ELIMINADO" => 0
					]
				]
			);

			$error_info = $database->error();
			if($error_info[2]){
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
			}
			return true;

		}, true);

		if($respuesta == true){
			$response["response"] = "success";
			$response["message"] = "Se guardaron los datos generales de manera exitosa.";			
		}
		else {
			$response["response"] = "error";
			$response["title"] = "Hubo un error al intentar guardar los datos generales.";
			$response["message"] = "No fue posible guardar los datos generales. Véase la información del error, CODIGO y MENSAJE.";
			$response["CODIGO"] = $codigo_error;
			$response["MENSAJE"] = $mensaje_error;			
		}

		print_r(json_encode($response));
	}, $entidad."_guardar_put_datos_generales");

//==================== POST GUARDAR ENTREGA DE ALUMNO DESDE PANEL ================================

$router->map('POST', "$entidad/clase/entrega_tarea_alumno/", function(){
	global $database, $INSTANCIA, $USUARIO;

	$json = file_get_contents("php://input");
	$entrega_alumno = json_decode($json);

	$codigo_error = "";
	$mensaje_error = "";

	$respuesta = $database->action(function ($database) use(&$entrega_alumno, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO){
		
		$database->insert("TBL_WEBINARS_TAREAS_ENTREGABLES",
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_TAREA" => $entrega_alumno->ID_TAREA,
				"ID_USUARIO" => $entrega_alumno->ID_USUARIO,
				"CALIFICACION" => $entrega_alumno->CALIFICACION,
				"COMENTARIO" => $entrega_alumno->COMENTARIO,
				"DOCUMENTO_ADJUNTO" => $entrega_alumno->DOCUMENTO_ADJUNTO,
				"NOMBRE_DOCUMENTO" => $entrega_alumno->NOMBRE_DOCUMENTO,
				"FECHA_CREACION" => $entrega_alumno->FECHA_ENTREGA
			]
		);

		$error_info = $database->error();
		if($error_info[2]){
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}
		return true;

	}, true);

	if($respuesta == true){
		$response["response"] = "success";
		$response["message"] = "Se cargo la entrega del alumno.";			
	}
	else {
		$response["response"] = "error";
		$response["title"] = "Hubo un error al intentar cargar la entrega del alumno.";
		$response["message"] = "No fue posible guardar la entrega del alumno. Véase la información del error, CODIGO y MENSAJE.";
		$response["CODIGO"] = $codigo_error;
		$response["MENSAJE"] = $mensaje_error;			
	}

	print_r(json_encode($response));
}, $entidad."_guardar_entrega_alumno");

function sendEmail($template_name, $correo, $additional_variables){
	
	global $database, $mailjet, $mailjet_resources, $INSTANCIA, $get_superadmin_configuracion_email;

	$get_superadmin_configuracion_email = new GetDBOperation('TBL_SUPERADMIN_INSTANCIA_CONFIG');

	$get_superadmin_configuracion_email->columns = ['TBL_SUPERADMIN_INSTANCIA_CONFIG.KEY',
	'TBL_SUPERADMIN_INSTANCIA_CONFIG.VALUE', 'TBL_WEBSITE_SITIOS.NOMBRE', 'TBL_WEBSITE_SITIOS.EMAILS'];
	$get_superadmin_configuracion_email->join = ['[><]TBL_WEBSITE_SITIOS' => ['ID_INSTANCIA' => 'ID_INSTANCIA']];
	$get_superadmin_configuracion_email->where = ['TBL_SUPERADMIN_INSTANCIA_CONFIG.ID_INSTANCIA' => $INSTANCIA,
	'TBL_SUPERADMIN_INSTANCIA_CONFIG.KEY' => 'MailjetTemplateId'];
	
	$data_template = $get_superadmin_configuracion_email->execute()['data'][0];
	$data_template['info'] = json_decode($data_template['VALUE'], true)[$template_name];
	
	if(is_null($data_template['info'])) {
		return false;
	}
	// envio de email
	$body = [
		'Messages' => [
			[
				'From' => [
					'Email' => 'noreplay@clevertechnology.com.mx',
					'Name' => $data_template['NOMBRE']
				],
				'To' => [
					[
						'Email' => $correo,
					]
				],
				'TemplateID' => $data_template['info']['template_id'],
				'TemplateLanguage' => true,
				'Subject' => $data_template['info']['asunto'],
				'Variables' => $additional_variables
			]
		]
	];

	$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);

	// end envio de email
	$envio_response = $email_result->getData()['Messages'][0];
	return $envio_response['Status'] === 'success' ? true : false; 
}

function sendSeveralEmail($template_name, $emails_info){
	
	global $database, $mailjet, $mailjet_resources, $INSTANCIA, $get_superadmin_configuracion_email;

	$get_superadmin_configuracion_email = new GetDBOperation('TBL_SUPERADMIN_INSTANCIA_CONFIG');

	$get_superadmin_configuracion_email->columns = ['TBL_SUPERADMIN_INSTANCIA_CONFIG.KEY',
	'TBL_SUPERADMIN_INSTANCIA_CONFIG.VALUE', 'TBL_WEBSITE_SITIOS.NOMBRE', 'TBL_WEBSITE_SITIOS.EMAILS'];
	$get_superadmin_configuracion_email->join = ['[><]TBL_WEBSITE_SITIOS' => ['ID_INSTANCIA' => 'ID_INSTANCIA']];
	$get_superadmin_configuracion_email->where = ['TBL_SUPERADMIN_INSTANCIA_CONFIG.ID_INSTANCIA' => $INSTANCIA,
	'TBL_SUPERADMIN_INSTANCIA_CONFIG.KEY' => 'MailjetTemplateId'];
	
	$data_template = $get_superadmin_configuracion_email->execute()['data'][0];
	$data_template['info'] = json_decode($data_template['VALUE'], true)[$template_name];
	
	if(is_null($data_template['info'])) {
		return;
	}
	// envio de email
	foreach($emails_info as $email_info) {
		$body = [
			'Messages' => [
				[
					'From' => [
						'Email' => 'noreplay@clevertechnology.com.mx',
						'Name' => $data_template['NOMBRE']
					],
					'To' => [
						[
							'Email' => $email_info["EMAIL"],
						]
					],
					'TemplateID' => $data_template['info']['template_id'],
					'TemplateLanguage' => true,
					'Subject' => $data_template['info']['asunto'],
					'Variables' => $email_info["VARIABLES"]
				]
			]
		];
	
		$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
	}
}
// ================ SEARCH WEBINARS (aún sin filtros) ================= 

$router->map( 'GET', "$entidad/buscar/", function(){
	global $database, $INSTANCIA;

	//lo que llega
	$busqueda = $_REQUEST["b"];

	//vars necesarias
	$response = [];
	$data = [];

	//construccion del where para que se devuelvan sólo los de tal pagina
	$where = ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0];
	//$where = ["ID_INSTANCIA" => $INSTANCIA];

	if ($busqueda == "") {
		$data = $database->select("TBL_WEBINARS_CURSOS", "*", $where);
	}
	else{

		$where_match =
			[
				"MATCH" => [
					"columns" => ["NOMBRE", "DESCRIPCION_CORTA", "TERMARIO"],
					"keyword" => $busqueda,
					"mode" => "natural"
				]
			];

		$where = array_merge($where, $where_match);
		// $where = ["AND"=>$where, "ORDER"=>["FECHA_ACTUALIZACION"=>"DESC"]];

		$data = $database->select("TBL_WEBINARS_CURSOS", "*", $where);
		// print($database->last());
	}

	// print( $database->last());

	$response["data"] = $data;
	$response["response"] = "success";
	
	print_r(json_encode($response));
}, $entidad."_buscar_webinars");

// ================== GET ALL CUSTOM_CURSOS ======================
$router->map( 'GET', "$entidad/buscar/custom-cursos/", function(){
	global $database, $INSTANCIA, $USUARIO;

	$codigo_error = "";
	$mensaje_error = "";
	$data=[];

	$respuesta = $database->action(function($database) use (&$codigo_error,&$mensaje_error,&$data,$INSTANCIA){
		$custom_cursos = $database->select('TBL_CUSTOM_CURSOS', 
		[
			'ID', 'IMAGEN','NOMBRE','RESUMEN(DESCRIPCION_CORTA)','COSTO(PAGO_MXN)'
		],
		[
			'AND' =>[
				'ID_INSTANCIA' => $INSTANCIA,
				'ARCHIVADO' => 0
			],
		]
	);
	$error_info = $database->error();
	if($error_info[2]){
		$codigo_error = $error_info[1];
		$mensaje_error = $error_info[2];
		return false;
	}

	$data = $custom_cursos;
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

}, $entidad."_buscar_custom_cursos");

// ================== CREAR UN PAQUETE NUEVO ======================
$router->map( 'POST', "$entidad/paquete/", function(){
	global $database, $INSTANCIA, $USUARIO;

	$codigo_error = "";
	$mensaje_error = "";

	$json =	file_get_contents("php://input"); 
	$json =	json_decode($json); 
	$id_insertado = null;
	$respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $json, &$id_insertado)
	{
		if($json->PAQUETE == null || $json->PAQUETE->NOMBRE == "" || $json->PAQUETE->NOMBRE == null || $json->PAQUETE->PRECIO == "" || $json->PAQUETE->PRECIO == null){
			$codigo_error = "pc";
			$mensaje_error = "No se han enviado los datos del paquete";
			return false;
		}
		$response = $database->insert(
			"TBL_WEBINARS_CURSOS_PAQUETES",
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"NOMBRE" => $json->PAQUETE->NOMBRE,
				"PRECIO" => $json->PAQUETE->PRECIO
			]
			
		);

		
		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}
		$id_insertado = $database->id();
		foreach($json->CURSOS as $curso){

			if($curso->ID_CURSO == null && $curso->ID_WEBINAR == null){
				$codigo_error = "pc";
				$mensaje_error = "No se ha enviado ningun curso/webinar";
				return false;
			}
			$isCourse = $curso->ID_CURSO == null ? false : true;
			$column = $isCourse ? 'ID_CURSO' : 'ID_WEBINAR';
			$id = $isCourse ? $curso->ID_CURSO : $curso->ID_WEBINAR;

			$courseExists = $database->has(
				"TBL_CUSTOM_CURSOS",
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID" => $id,
					"ARCHIVADO" => 0
				]
			);
			if ($isCourse && !$courseExists) {
				$codigo_error = "pc";
				$mensaje_error = "El curso no existe";
				return false;
			}

			if (!$isCourse) {
				$webinar = $database->get(
					"TBL_WEBINARS_CURSOS_DETALLES",
					["ID"], 
					[
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_WEBINAR" => $id,
						"ELIMINADO" => 0,
						"ORDER" => ["FECHA_INICIO" => "DESC"]
					]
				);
				if (!$webinar) {
					$codigo_error = "pc";
					$mensaje_error = "El webinar no existe o no hay una fecha disponible";
					return false;
				}
				$id = $webinar["ID"];
			}

			$response = $database->insert(
				"TBL_WEBINARS_CURSOS_PAQUETES_DETALLES",
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_PAQUETE" => $id_insertado,
					$column => $id
				]
			);
			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
			}
		}

		return true;
	}, true);

if ($respuesta === true)
{
	$response["response"] = "success";
	$response["message"] = "Se creo el paquete con exito. Puedes encontrarlo con el id: $id_insertado";
}
else
{
	$response["response"] = "error";
	$response["title"] = "Error al crear el paquete.";
	$response["message"] = ["Hubo un problema al intentar crear el paquete: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
}

print_r(json_encode($response));
}, $entidad."_crear_paquete_");

// ================== GET ALL PAQUETES ======================
$router->map( 'GET', "$entidad/buscar/bundles/", function(){
	global $database, $INSTANCIA, $USUARIO;

	$codigo_error = "";
	$mensaje_error = "";
	$data=[];

	$respuesta = $database->action(function($database) use (&$codigo_error,&$mensaje_error,&$data,$INSTANCIA){
		$bundles = $database->select('TBL_WEBINARS_CURSOS_PAQUETES', 
		[
			'ID','NOMBRE','PRECIO'
		],
		[
			'AND' =>[
				'ID_INSTANCIA' => $INSTANCIA,
				'ARCHIVADO' => 0
			],
		]
	);
	$error_info = $database->error();
	if($error_info[2]){
		$codigo_error = $error_info[1];
		$mensaje_error = $error_info[2];
		return false;
	}

	$data = $bundles;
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

}, $entidad."_buscar_bundles");

// ================== DELETE PAQUETES ======================
$router->map( 'PUT', "$entidad/bundles/archivar/", function(){
	global $database, $INSTANCIA, $USUARIO;

	$codigo_error = "";
	$mensaje_error = "";

	$json =	file_get_contents("php://input"); 
	$json =	json_decode($json);
	$respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $json)
	{
		if($json->ID == null || $json->ID == ""){
			$codigo_error = "PC";
			$mensaje_error = "No se han enviado los datos del paquete";
			return false;
		}
		$archivar_bundle = $database->update("TBL_WEBINARS_CURSOS_PAQUETES",
											[
												"ARCHIVADO" => 1
											],
											[
												'AND' =>[
													"ID" => $json->ID,
													"ID_INSTANCIA" => $INSTANCIA
													]
											]
										);

		$archivar_paquetes = $database->update("TBL_WEBINARS_CURSOS_PAQUETES_DETALLES",
		[
			"ARCHIVADO" => 1
		],
		[
			"ID_PAQUETE" => $json->ID,
			"ID_INSTANCIA" => $INSTANCIA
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

if ($respuesta === true)
{
	$response["response"] = "success";
	$response["message"] = "Se elimino el paquete con exito";
}
else
{
	$response["response"] = "error";
	$response["title"] = "Error al eliminar el paquete.";
	$response["message"] = ["<p>Hubo un problema al intentar eliminar el paquete:</p> <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
}

print_r(json_encode($response));

}, $entidad."_archivar_bundle");

// ================== GET ALL CURSOS FROM BUNDLE ======================
$router->map( 'GET', "$entidad/buscar/bundle/cursos/", function(){
	global $database, $INSTANCIA, $USUARIO;

	$codigo_error = "";
	$mensaje_error = "";
	$data=[];

	

	$respuesta = $database->action(function($database) use (&$codigo_error,&$mensaje_error,&$data,$INSTANCIA){

		if($_REQUEST["ID"] == null || $_REQUEST["ID"] == "" ){
			$codigo_error = "PC";
				$mensaje_error = "No se han enviado los datos del paquete";
				return false;
		}

		$cursos = $database->select('TBL_WEBINARS_CURSOS_PAQUETES_DETALLES',
		[
			'ID_CURSO', 'ID_WEBINAR'
		],
		[
			'AND' =>[
				'ID_INSTANCIA' => $INSTANCIA,
				'ARCHIVADO' => 0,
				'ID_PAQUETE' =>$_REQUEST["ID"]
			],
		]
	);
	$error_info = $database->error();
	if($error_info[2]){
		$codigo_error = $error_info[1];
		$mensaje_error = $error_info[2];
		return false;
	}
	foreach($cursos as $curso){
		if($curso["ID_CURSO"] != null){
			$selectCurso = $database->get('TBL_CUSTOM_CURSOS',
			[
				'ID', 'NOMBRE','COSTO(PRECIO)', 'RESUMEN', "IMAGEN"
			],
			[
				'AND' =>[
					'ID_INSTANCIA' => $INSTANCIA,
					'ID' => $curso["ID_CURSO"]
				],
			]
		);
		$error_info = $database->error();
		if($error_info[2]){
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}
		$selectCurso["isCourse"] = true;
		$data[] = $selectCurso;

		}else if($curso["ID_WEBINAR"] != null){
			$webinar = $database->get(
				"TBL_WEBINARS_CURSOS_DETALLES",
				["ID_WEBINAR", "COSTO"],
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID" => $curso["ID_WEBINAR"],
					"ELIMINADO" => 0
				]
			);
			$selectWebinar = $database->get('TBL_WEBINARS_CURSOS',
			[
				'ID', 'NOMBRE','DESCRIPCION_CORTA(RESUMEN)', 'PAGO_MXN(PRECIO)', "IMAGEN"
			],
			[
				'AND' =>[
					'ID_INSTANCIA' => $INSTANCIA,
					'ID' => $webinar["ID_WEBINAR"]
				],
			]
		);
		$error_info = $database->error();
		if($error_info[2]){
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}
		$selectWebinar["ID"] = $curso["ID_WEBINAR"];
		$selectWebinar["PRECIO"] = $webinar["COSTO"];
		$selectWebinar["isCourse"] = false;
		$data[] = $selectWebinar;
		}
	}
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

}, $entidad."_buscar_cursos_bundle");

// ==========  INSCRIBIR UN BUNDLE  ==========
$router->map("POST","$entidad/inscribir/bundle/",function() {
	global $database, $INSTANCIA;

	$json =	file_get_contents("php://input"); 
	$data =	json_decode($json);
	$paidStatus = "pagada";
	// invalid bundle id
	if ($data->ID_BUNDLE == null || !is_numeric($data->PAGA_CON)) {
		$response = ["response" => "error", "message" => "ID del bundle inválido"];
		print_r(json_encode($response));
		die();
	}
	// get bundle price
	$bundle = $database->get(
		"TBL_WEBINARS_CURSOS_PAQUETES",
		["PRECIO"],
		[
			"ID_INSTANCIA" => $INSTANCIA,
			"ID" => $data->ID_BUNDLE,
			'ARCHIVADO' => 0
		]
	);
	// bundle doesn't exist
	if (!$bundle) {
		$response = ["response" => "error", "message" => "Bundle inexistente"];
		print_r(json_encode($response));
		die();
	}
	// invalid pay amount
	if ($data->PAGA_CON == null || !is_numeric($data->PAGA_CON) || floatval($data->PAGA_CON) < floatval($bundle["PRECIO"])) {
		$response = ["response" => "error", "message" => "Monto del pago inválido"];
		print_r(json_encode($response));
		die();
	}
	$data->PAGA_CON = floatval($data->PAGA_CON);
	$bundle["PRECIO"] = floatval($bundle["PRECIO"]);
	// get all courses of bundle
	$courses = $database->select(
		'TBL_WEBINARS_CURSOS_PAQUETES_DETALLES',
		['ID_CURSO', 'ID_WEBINAR'],
		['ID_PAQUETE' => $data->ID_BUNDLE]
	);
	// check if user is already enrolled in one course
	$enrolledCourse = false;
	foreach($courses as $c) {
		$isCourse = $c["ID_CURSO"] == null ? false : true;
		$column = $isCourse ? "ID_CURSO" : "ID_WEBINAR";
		$id = $isCourse ? $c["ID_CURSO"] : $c["ID_WEBINAR"];
		$enrolledThis = $database->has(
			"TBL_WEBINARS_PAGO",
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_USUARIO" => $data->ID_USUARIO,
				"STATUS" => $paidStatus,
				$column => $id
			]
		);
		$enrolledCourse = $enrolledCourse || $enrolledThis;
	}
	// user is enrolled in one course
	if ($enrolledCourse) {
		$response = ["response" => "error", "message" => "Este usuario ya está inscrito a uno o varios cursos"];
		print_r(json_encode($response));
		die();
	}
	// enroll all courses
	try {
		$database->pdo->beginTransaction();
		foreach($courses as $c) {
			$isCourse = $c["ID_CURSO"] == null ? false : true;
			$column = $isCourse ? 'ID_CURSO' : 'ID_WEBINAR';
			$id = $isCourse ? $c["ID_CURSO"] : $c["ID_WEBINAR"];
			$date = date("Y-m-d");
			$time = date("H:i:s");
			$result = $database->insert(
				"TBL_WEBINARS_PAGO",
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_WEBINAR" => $isCourse ? null : $id,
					"ID_CURSO" => $isCourse ? $id : null,
					"ID_USUARIO" => $data->ID_USUARIO,
					"TIPO_DE_PAGO" => $data->TIPO_DE_PAGO,
					"CUPON" => null,
					"TOTAL" => $bundle["PRECIO"],
					"PAGA_CON" => $data->PAGA_CON,
					"CAMBIO" => $data->PAGA_CON - $bundle["PRECIO"],
					"TIPO_TARJETA" => $data->TIPO_TARJETA,
					"FOLIO_BAUCHER" => $data->FOLIO_BAUCHER,
					"BANCO" => $data->BANCO,
					"CUENTA" => $data->CUENTA,
					"REFERENCIA" => $data->REFERENCIA,
					"FECHA" => $date,
					"HORA" => $time,
					"STATUS" => $paidStatus,
					"NOTIFICACION" => null,
					"ID_PAGO" => null,
					"LUGAR_INSCRIPCION" => $data->LUGAR_INSCRIPCION
				]
			);
			if ($database->error()[2])
				throw new Exception($database->error()[2]);
		}
		$database->pdo->commit();
		$response["response"] = "success";
		$response["message"] = "Inscripción a los cursos exitosa";
	}
	catch (Exception $e) {
		$database->pdo->rollBack();
		$response["response"] = "error";
		$response["message"] = "Ocurrió un error, no se pudo realizar la inscripción";
		$response["error"] = $e->getMessage();
	}
	print_r(json_encode($response));
}, $entidad."inscribir_bundle");

// ================== GET ALL CURSOS FROM BUNDLE ======================
$router->map( 'GET', "$entidad/usuario_detallado/", function(){
	global $database, $INSTANCIA, $USUARIO;

	$codigo_error = "";
	$mensaje_error = "";
	$data=[];	

	$respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$data, $INSTANCIA, $USUARIO){

		$id = $_REQUEST["id"];

		$data = $database->select('TBL_ELEARNING_USUARIOS_PUBLICOS',
		"*",
		[
			'AND' =>[
				'ID_INSTANCIA' => $INSTANCIA,
				'ARCHIVADO' => 0,
				'ID_USUARIO_PUBLICO' => $id
			],
		]
	);
	$error_info = $database->error();

	if($error_info[2]){
		$codigo_error = $error_info[1];
		$mensaje_error = $error_info[2];
		return false;
	}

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

}, $entidad."_get_usuario_detallado");

// ================== CHECK INSCRIPCION AUTOMÁTICA ======================
$router->map( 'POST', "$entidad/check_inscripcion_automatica/", function(){
	global $database, $INSTANCIA, $USUARIO;

	$codigo_error = "";
	$mensaje_error = "";
	$webinars = [];
	$total_cursos_inscripcion = 0;

	$respuesta = $database->action(function($database) use (&$total_cursos_inscripcion, &$webinars, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO){		

		$webinars = $database->query('SELECT DISTINCT (ID_WEBINAR) FROM TBL_WEBINARS_CURSOS_INSCRIPCION_AUTOMATICA')->fetchAll();

		$error_info = $database->error();
		if($error_info[2]){
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}
		

		foreach($webinars as $key => $webinar){

			$webinars[$key]["CURSOS_ADJUNTOS"] = $database->select("TBL_WEBINARS_CURSOS_INSCRIPCION_AUTOMATICA",
				[
					"ID_CUSTOM_CURSO"
				],
				[
					"ID_WEBINAR" => $webinar["ID_WEBINAR"]
				]
			);

			$total_cursos_inscripcion += count($webinars[$key]["CURSOS_ADJUNTOS"]);		
						
			$inscritos_webinar = $database->select("TBL_WEBINARS_PAGO",
				[
					"[><]TBL_WEBINARS_CURSOS_DETALLES" => ["ID_WEBINAR" => "ID"]
				],
				[
					"TBL_WEBINARS_PAGO.ID_USUARIO"
				],
				[
					"TBL_WEBINARS_CURSOS_DETALLES.ID_WEBINAR" => $webinar["ID_WEBINAR"],
					"TBL_WEBINARS_PAGO.STATUS" => 'pagada'
				]
			);

			$webinars[$key]["INSCRITOS_WEBINAR"] = $inscritos_webinar;

			foreach ($webinars[$key]["INSCRITOS_WEBINAR"] as $key2 => $inscrito) {

				foreach($webinars[$key]["CURSOS_ADJUNTOS"] as $key3 => $curso){

					if(!$database->has("TBL_WEBINARS_PAGO",
							[
								"ID_USUARIO" => $inscrito["ID_USUARIO"], 
								"ARCHIVADO" => 0, 
								"STATUS" => 'pagada', 
								"ID_CURSO" => $curso["ID_CUSTOM_CURSO"]
							]
						)
					){
						$webinars[$key]["INSCRITOS_WEBINAR"][$key2]["SITUACION"][$key3] = $curso["ID_CUSTOM_CURSO"].' PENDIENTE';
						
						$database->insert("TBL_WEBINARS_PAGO", 
							[
								"ID_INSTANCIA" => 21,
								"ID_CURSO" => $curso["ID_CUSTOM_CURSO"],
								"ID_USUARIO" => $inscrito["ID_USUARIO"], 		
								"MODALIDAD_ASISTENCIA" => 'virtual',
								"TIPO_DE_PAGO" => 'promocion',
								"LUGAR_INSCRIPCION" => 'panel',					
								"STATUS" => 'pagada'			
							]
						);
					}
					else{
						$webinars[$key]["INSCRITOS_WEBINAR"][$key2]["SITUACION"][$key3] = $curso["ID_CUSTOM_CURSO"].' INSCRITO';
					}

				}

			}
			
		}


	return true;
	},true);

	if($mensaje_error == ""){
		$response["response"] ="success";
		$response["message"] = "Verificación correcta.";
		$response["TOTAL"] = $total_cursos_inscripcion;
		$response["WEBINARS"] = $webinars;		
	}else{
		$response["response"] ="error";
		$response["message"] = "Error interno. <br> CÓDIGO: $codigo_error <br> MENSAJE: $mensaje_error";
	}

	print_r(json_encode($response));

}, $entidad."_check_inscripcion_automatica");

/////////////

// ================== GET DATOS ALUMNO FOR REPORTE PROGRESO ===============

$router->map('GET', "$entidad/detalle_alumno_y_modulos/", function() {
    global $database, $ID_INSTANCIA;

    $response = [];
    $codigo_error = "";
    $mensaje_error = "";

    $id_alumno = intval($_REQUEST['id_alumno']);

    if (!$id_alumno) {
        echo json_encode([
            "response" => "error",
            "message" => "ID del alumno no proporcionado."
        ]);
        return;
    }

    $usuario_publico = $database->get("TBL_WEBINARS_USUARIOS", "ID_USUARIO_PUBLICO", [
        "ID" => $id_alumno
    ]);

    if (!$usuario_publico) {
        echo json_encode([
            "response" => "error",
            "message" => "No se encontró el usuario público asociado."
        ]);
        return;
    }

    $datos_alumno = $database->get("TBL_ELEARNING_USUARIOS_PUBLICOS", [
        "NOMBRE",
        "EMAIL",
        "TELEFONO",
        "INSTITUTO"
    ], [
        "ID_USUARIO_PUBLICO" => $usuario_publico
    ]);

    if ($database->error()[2]) {
        $codigo_error = $database->error()[1];
        $mensaje_error = $database->error()[2];
    }

    if (!$mensaje_error) {
        $response["response"] = "success";
        $response["data"] = [
            "alumno" => $datos_alumno
        ];
    } else {
        $response["response"] = "error";
        $response["message"] = "Error al consultar datos: " . $mensaje_error;
    }

    echo json_encode($response);
}, "$entidad_detalle_alumno_y_modulos");

// ================== GET DATOS DE PROGRESO EN CURSO BY ALUMNO =================

$router->map('GET', "$entidad/modulos_y_clases/", function() {
    global $database, $INSTANCIA; 

    $response = [];
    $codigo_error = "";
    $mensaje_error = "";

    if (!$INSTANCIA) {
        echo json_encode([
            "response" => "error",
            "message" => "INSTANCIA no está definido."
        ]);
        return;
    }

    try {
        $modulos = $database->select("TBL_CUSTOM_CURSOS_MODULOS", [
            "ID",
            "NOMBRE"
        ], [
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0,
            "ORDER" => ["ORDEN" => "ASC"]
        ]);

        $totalClases = 0;
        $clasesListas = 0;

        foreach ($modulos as &$modulo) {
            $clases = $database->select("TBL_CUSTOM_CURSOS_CLASES", [
                "ID",
                "NOMBRE"
            ], [
                "ID_MODULO" => $modulo["ID"],
                "ARCHIVADO" => 0,
                "ORDER" => ["ORDEN" => "ASC"]
            ]);

            foreach ($clases as &$clase) {
                $visto = $database->has("TBL_CUSTOM_CLASES_USUARIO", [
                    "AND" => [
                        "ID_CLASE" => $clase["ID"],
                        "VISTO" => 1,
                        "ID_USUARIO" => $_REQUEST["id_alumno"]
                    ]
                ]);

                $clase["ESTADO"] = $visto ? "LISTO" : "PENDIENTE";
                $totalClases++;
                if ($visto) {
                    $clasesListas++;
                }
            }

            $modulo["CLASES"] = $clases; 
        }

        $progreso = $totalClases > 0 ? round(($clasesListas / $totalClases) * 100, 2) : 0;

        $response["response"] = "success";
		$response["modulos"] = $modulos ?? [];
		$response["progreso"] = $progreso; // Incluir el progreso calculado
    } catch (Exception $e) {
        $codigo_error = $e->getCode();
        $mensaje_error = $e->getMessage();
        $response["response"] = "error";
        $response["message"] = "Error al obtener módulos y clases: " . $mensaje_error;
    }

    echo json_encode($response);
}, "$entidad_modulos_y_clases");

// ================ GET GRABACIONES (Opcional filtro ID_WEBINAR_CLASE) =================
$router->map('GET', "$entidad/cursos/clases/grabaciones/", function() {
    global $database, $INSTANCIA;

    $id_webinar_clase = isset($_REQUEST["id_webinar_clase"]) ? $_REQUEST["id_webinar_clase"] : null;

    $codigo_error = "NDC-000006";
    $mensaje_error = "";
    $tipo_error = "";
    $grabaciones = [];

    $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, &$grabaciones, $INSTANCIA, $id_webinar_clase) {

		if(!$id_webinar_clase)
		{
            $codigo_error = "NDC-000009";
            $mensaje_error = "No se ha recibido un ID de clase válido.";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $where = [
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0,
            "ID_WEBINAR_CLASE" => $id_webinar_clase
        ];

        $grabaciones = $database->select("TBL_WEBINARS_CURSOS_DETALLES_CLASES_GRABACIONES_CLASES", "*", $where);

        $error_info = $database->error();
        if($error_info[2])
		{
            $codigo_error = "BDC-000017";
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
						"title" => "Grabaciones obtenidas correctamente",
						"message" => "Las grabaciones de la clase han sido recuperadas con éxito.",
						"data" => $grabaciones
					];
    }
	else
	{
        $response = [
						"response" => "error",
						"title" => "Error al obtener grabaciones",
						"message" => "No se pudo obtener la información de las grabaciones. <br><b>CÓDIGO: $codigo_error </b><br><b>MENSAJE: $mensaje_error </b><br><strong>Contacte a su administrador.</strong>"
					];
    }

    print_r(json_encode($response));
}, $entidad . "_get_grabaciones_clases");

// ================ INSERT GRABACION =================
$router->map('POST', "$entidad/cursos/clases/grabaciones/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $json = file_get_contents("php://input");
    $data = json_decode($json, true);

    $codigo_error = "NDC-000006";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, $data, $INSTANCIA, $USUARIO)
	{
        if(empty($data["ID_WEBINAR_CLASE"]) || empty($data["TITULO"]) || empty($data["ENLACE"]))
		{
            $codigo_error = "NDC-000010";
            $mensaje_error = "Los campos ID_WEBINAR_CLASE, TITULO y ENLACE son obligatorios.";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data["ID_INSTANCIA"] = $INSTANCIA;
        $data["USUARIO_CREACION"] = $USUARIO;
        $data["USUARIO_ACTUALIZACION"] = $USUARIO;


        $database->insert("TBL_WEBINARS_CURSOS_DETALLES_CLASES_GRABACIONES_CLASES", $data);

        $error_info = $database->error();
        if($error_info[2])
		{
            $codigo_error = "BDC-000017";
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
						"title" => "Grabación insertada correctamente",
						"message" => "La grabación ha sido agregada con éxito."
					];
    }
	else
	{
        $response = [
						"response" => "error",
						"title" => "Error al insertar la grabación",
						"message" => "No se pudo insertar la grabación. <br><b>CÓDIGO: $codigo_error</b><br><b>MENSAJE: $mensaje_error</b><br><strong>Contacte a su administrador.</strong>"
					];
    }

    print_r(json_encode($response));
}, $entidad."_insert_grabacion_clase");

// ================ UPDATE GRABACION =================
$router->map('PUT', "$entidad/cursos/clases/grabaciones/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $json = file_get_contents("php://input");
    $data = json_decode($json, true);

    $codigo_error = "NDC-000006";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, $data, $INSTANCIA, $USUARIO)
	{
        if(empty($data["ID"]) || empty($data["TITULO"]) || empty($data["ENLACE"]))
		{
            $codigo_error = "NDC-000012";
            $mensaje_error = "Los campos ID, TITULO y ENLACE son obligatorios.";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $id = $data["ID"];
        unset($data["ID"]);
        $data["USUARIO_ACTUALIZACION"] = $USUARIO;

        $database->update("TBL_WEBINARS_CURSOS_DETALLES_CLASES_GRABACIONES_CLASES", $data,
							[
								"ID" => $id,
								"ID_INSTANCIA" => $INSTANCIA
							]
		);

        $error_info = $database->error();
        if($error_info[2])
		{
            $codigo_error = "BDC-000017";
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
						"title" => "Grabación actualizada correctamente",
						"message" => "La grabación ha sido modificada con éxito."
					];
    }
	else
	{
        $response = [
						"response" => "error",
						"title" => "Error al actualizar la grabación",
						"message" => "No se pudo actualizar la grabación. <br><b>CÓDIGO: $codigo_error</b><br><b>MENSAJE: $mensaje_error</b><br><strong>Contacte a su administrador.</strong>"
					];
    }

    print_r(json_encode($response));
}, $entidad."_update_grabacion_clase");

// ================ ARCHIVAR GRABACION (Borrado Lógico) =================
$router->map('PUT', "$entidad/cursos/clases/grabaciones/archivar/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $json = file_get_contents("php://input");
    $data = json_decode($json, true);

    $codigo_error = "NDC-000013";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, $data, $INSTANCIA, $USUARIO)
	{
        if(empty($data["ID"]))
		{
            $codigo_error = "NDC-000014";
            $mensaje_error = "El campo ID es obligatorio.";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $id = $data["ID"];

        $database->update("TBL_WEBINARS_CURSOS_DETALLES_CLASES_GRABACIONES_CLASES",
								[
									"ARCHIVADO" => 1,
									"USUARIO_ACTUALIZACION" => $USUARIO
								],
								[
									"ID" => $id,
									"ID_INSTANCIA" => $INSTANCIA
								]
		);

        $error_info = $database->error();
        if($error_info[2])
		{
            $codigo_error = "BDC-000017";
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
						"title" => "Grabación archivada correctamente",
						"message" => "La grabación ha sido marcada como archivada con éxito."
					];
    }
	else
	{
        $response = [
						"response" => "error",
						"title" => "Error al archivar la grabación",
						"message" => "No se pudo archivar la grabación. <br><b>CÓDIGO: $codigo_error</b><br><b>MENSAJE: $mensaje_error</b><br><strong>Contacte a su administrador.</strong>"
					];
    }

    print_r(json_encode($response));
}, $entidad."_archivar_grabacion_clase");

// ================ OBTENER DATOS POR GRABACION =================
$router->map('GET', "$entidad/cursos/clases/grabaciones/individual/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = "NDC-000006";
    $mensaje_error = "";
    $tipo_error = "";
    $producto = [];

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, &$producto, $INSTANCIA)
	{
        $ide = isset($_REQUEST["ID"]) ? $_REQUEST["ID"] : null;
        if(!$ide)
		{
            $codigo_error = "NDC-000009";
            $mensaje_error = "El campo ID es obligatorio.";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $producto = $database->get("TBL_WEBINARS_CURSOS_DETALLES_CLASES_GRABACIONES_CLASES",
									[
										"ID",
										"ID_WEBINAR_CLASE",
										"TITULO",
										"DESCRIPCION",
										"ENLACE"
									],
									[
										"ID_INSTANCIA" => $INSTANCIA,
										"ARCHIVADO" => 0,
										"ID" => $ide
									]
        );

        $error_info = $database->error();
        if($error_info[2])
		{
            $codigo_error = "BDC-000017";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(!$producto)
		{
            $codigo_error = "NDC-000009";
            $mensaje_error = "No se encontró la grabación con el ID proporcionado.";
            $tipo_error = "VALIDACIÓN DE DATOS OBTENIDOS";
            return false;
        }

        return true;
    }, true);

    if(!$mensaje_error)
	{
        $response = [
						"response" => "success",
						"title" => "Grabación obtenida correctamente",
						"message" => "Los datos de la grabación han sido recuperados con éxito.",
						"data" => $producto
					];
    }
	else
	{
        $response = [
						"response" => "error",
						"title" => "Error al obtener la grabación",
						"message" => "No se pudo obtener la información de la grabación. <br><b>CÓDIGO: $codigo_error</b><br><b>MENSAJE: $mensaje_error</b><br><strong>Contacte a su administrador.</strong>"
					];
    }

    print_r(json_encode($response));
}, $entidad."_obtener_grabacion_por_id");


// ================ OBTENER TODAS LAS GRABACIONES (FILTRADAS) =================
$router->map('GET', "$entidad/cursos/clases/grabaciones/ver2/", function(){
    global $database, $INSTANCIA;

    $id_webinar_clase = isset($_REQUEST["id_webinar_clase"]) ? $_REQUEST["id_webinar_clase"] : null;
    $id_curso = isset($_REQUEST["id_curso"]) ? $_REQUEST["id_curso"] : null;

    $codigo_error = "NDC-000006";
    $mensaje_error = "";
    $tipo_error = "";
    $grabaciones = [];

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, &$grabaciones, $INSTANCIA, $id_curso, $id_webinar_clase)
	{
        if (!$id_curso) {
            $codigo_error = "NDC-000015";
            $mensaje_error = "El parámetro 'id_curso' es obligatorio.";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $where = [
            "G.ID_INSTANCIA" => $INSTANCIA,
            "G.ARCHIVADO" => 0,
            "C.ID_WEBINAR_DETALLES" => $id_curso
        ];

        if($id_webinar_clase)
		{
            $where["G.ID_WEBINAR_CLASE"] = $id_webinar_clase;
        }

        $grabaciones = $database->select("TBL_WEBINARS_CURSOS_DETALLES_CLASES_GRABACIONES_CLASES(G)",
											[
												"[>]TBL_WEBINARS_CURSOS_DETALLES_CLASES(C)" => ["G.ID_WEBINAR_CLASE" => "ID"]
											],
											[
												"G.ID",
												"G.ID_INSTANCIA",
												"G.ID_WEBINAR_CLASE",
												"G.TITULO",
												"G.DESCRIPCION",
												"G.ENLACE",
												"G.ARCHIVADO",
												"G.FECHA_CREACION",
												"G.FECHA_ACTUALIZACION",
												"G.USUARIO_CREACION",
												"G.USUARIO_ACTUALIZACION"
											],
											$where
        );

        $error_info = $database->error();
        if($error_info[2])
		{
            $codigo_error = "BDC-000017";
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
						"title" => "Grabaciones obtenidas correctamente",
						"message" => "Las grabaciones han sido recuperadas con éxito.",
						"data" => $grabaciones
					];
    }
	else
	{
        $response = [
						"response" => "error",
						"title" => "Error al obtener las grabaciones",
						"message" => "No se pudo obtener la información de las grabaciones. <br><b>CÓDIGO: $codigo_error</b><br><b>MENSAJE: $mensaje_error</b><br><strong>Contacte a su administrador.</strong>"
					];
    }

    print_r(json_encode($response));
}, $entidad."_get_grabaciones_clases_ver2");

//================ REPORTE DE ENTREGABLES POR CUPON ================
// ================ GET-ALL-USUARIOS (NO BORRADOS)-IN-WEBINAR CON ARCHIVOS(EVIDENCIAS) =================
$get_webinars_usuarios_no_borrados = new GetDBOperation("TBL_WEBINARS_PAGO");
$cupon = $_REQUEST["cupon"] ?? null;
$get_webinars_usuarios_no_borrados->columns = [
	"TBL_CUSTOM_CURSOS_EVIDENCIAS.ID_USUARIO", "TBL_WEBINARS_USUARIOS.NOMBRE(USUARIO_NOMBRE)",
	"TBL_WEBINARS_USUARIOS.APELLIDO",
	"TBL_CUSTOM_CURSOS_EVIDENCIAS.STATUS EVIDENCIA_STATUS",
    "TBL_WEBINARS_PAGO.CUPON", "TBL_CUSTOM_CURSOS_EVIDENCIAS.ARCHIVO",
	"TBL_CUSTOM_CURSOS_CLASES.NOMBRE(CLASE)",
	"TBL_CUSTOM_CURSOS_MODULOS.NOMBRE(MODULO)",
];
$get_webinars_usuarios_no_borrados->join = [
    "[><]TBL_WEBINARS_USUARIOS" => ["TBL_WEBINARS_PAGO.ID_USUARIO" => "ID"],
    "[><]TBL_CUSTOM_CURSOS_EVIDENCIAS" => ["TBL_WEBINARS_USUARIOS.ID" => "ID_USUARIO"],
	"[><]TBL_CUSTOM_CURSOS_CLASES" => ["TBL_CUSTOM_CURSOS_EVIDENCIAS.ID_CLASE" => "ID"],
    "[><]TBL_CUSTOM_CURSOS_MODULOS" => ["TBL_CUSTOM_CURSOS_CLASES.ID_MODULO" => "ID"]
];
$get_webinars_usuarios_no_borrados->where = [
    "TBL_WEBINARS_PAGO.ID_WEBINAR" => $_REQUEST["id"],
    "TBL_WEBINARS_PAGO.ID_INSTANCIA" => $INSTANCIA,
	"TBL_CUSTOM_CURSOS_EVIDENCIAS.STATUS" => "APROBADA",
    "TBL_WEBINARS_PAGO.ARCHIVADO" => 0,
    "TBL_WEBINARS_PAGO.STATUS" => ["pagada", "creada"],
];
if ($cupon) {
    $get_webinars_usuarios_no_borrados->where["TBL_WEBINARS_PAGO.CUPON[~]"] = $cupon;
}
$router->map('GET', "$entidad/usuarios/no_borrados_con_evidencias/", function() {
    global $get_webinars_usuarios_no_borrados;
    $response = $get_webinars_usuarios_no_borrados->execute();
    print_r(json_encode($response));
}, $entidad."get_webinars_usuarios_no_borrados_con_evidencias");

// ================ GET-ALL-USUARIOS (NO BORRADOS)-IN-WEBINAR CON PREGUNTAS_RESPUESTAS(EVIDENCIAS) ================= -
$router->map('GET', "$entidad/usuarios/get_webinars_preguntas_respuestas_completo/", function() {
    global $database, $INSTANCIA;

	$cupon = $_REQUEST["cupon"] ?? null;

    // Configuración de entorno
    ini_set('memory_limit', '2G');
    ini_set('max_execution_time', 600);

	$whereUsuarios = [
		"TBL_WEBINARS_PAGO.ID_INSTANCIA" => $INSTANCIA,
		"TBL_WEBINARS_PAGO.STATUS" => ["pagada", "creada"],
		"TBL_CUSTOM_CURSOS_EVIDENCIAS.STATUS" => "APROBADA"
	];
	
	if ($cupon) {
		$whereUsuarios["TBL_WEBINARS_PAGO.CUPON[~]"] = $cupon; 
	}
	
	$usuarios = $database->select("TBL_WEBINARS_PAGO", [
		"[><]TBL_WEBINARS_USUARIOS" => ["ID_USUARIO" => "ID"],
		"[><]TBL_CUSTOM_CURSOS_EVIDENCIAS" => ["TBL_WEBINARS_USUARIOS.ID" => "ID_USUARIO"],
		"[><]TBL_CUSTOM_CURSOS_CLASES" => ["TBL_CUSTOM_CURSOS_EVIDENCIAS.ID_CLASE" => "ID"],
		"[><]TBL_CUSTOM_CURSOS_MODULOS" => ["TBL_CUSTOM_CURSOS_CLASES.ID_MODULO" => "ID"]
	], [
		"TBL_CUSTOM_CURSOS_EVIDENCIAS.ID_USUARIO",
		"TBL_WEBINARS_USUARIOS.NOMBRE(USUARIO_NOMBRE)",
		"TBL_WEBINARS_USUARIOS.APELLIDO",
		"TBL_WEBINARS_PAGO.CUPON"
	], $whereUsuarios);


	if ($cupon) {
		$whereUsuarios["TBL_WEBINARS_PAGO.CUPON[~]"] = $cupon; 
	}

	$usuarios_unicos = [];
	foreach ($usuarios as $usuario) {
		$usuarios_unicos[$usuario["ID_USUARIO"]] = $usuario;
	}
	$usuarios = array_values($usuarios_unicos);

    
    if (!$usuarios) {
        echo json_encode(["success" => false, "mensaje" => "No se encontraron usuarios."]);
        return;
    }

    $preguntas_respuestas = $database->select("TBL_CUSTOM_CURSOS_QUIZZES_PREGUNTAS", [
        "[><]TBL_CUSTOM_CURSOS_CLASES" => ["ID_QUIZZ" => "ID"],
        "[><]TBL_CUSTOM_CURSOS_MODULOS" => ["TBL_CUSTOM_CURSOS_CLASES.ID_MODULO" => "ID"]
    ], [
        "TBL_CUSTOM_CURSOS_QUIZZES_PREGUNTAS.ID(ID_PREGUNTA)",
        "TBL_CUSTOM_CURSOS_QUIZZES_PREGUNTAS.PREGUNTA",
        "TBL_CUSTOM_CURSOS_QUIZZES_PREGUNTAS.TIPO",
        "TBL_CUSTOM_CURSOS_QUIZZES_PREGUNTAS.IMAGEN",
        "TBL_CUSTOM_CURSOS_QUIZZES_PREGUNTAS.ID_QUIZZ",
        "TBL_CUSTOM_CURSOS_QUIZZES_PREGUNTAS.ORDEN_PREGUNTA",
        "TBL_CUSTOM_CURSOS_CLASES.NOMBRE(CLASE_NOMBRE)",
        "TBL_CUSTOM_CURSOS_MODULOS.NOMBRE(MODULO_NOMBRE)"
    ], [
        "TBL_CUSTOM_CURSOS_QUIZZES_PREGUNTAS.ID_INSTANCIA" => $INSTANCIA,
        "TBL_CUSTOM_CURSOS_QUIZZES_PREGUNTAS.ARCHIVADO" => 0,
        "ORDER" => ["TBL_CUSTOM_CURSOS_QUIZZES_PREGUNTAS.ID_QUIZZ" => "ASC", "TBL_CUSTOM_CURSOS_QUIZZES_PREGUNTAS.ORDEN_PREGUNTA" => "ASC"]
    ]);

    $usuarios_ids = array_column($usuarios, "ID_USUARIO");
    $respuestas = $database->select("TBL_CUSTOM_CURSOS_EVIDENCIAS", [
        "ID_USUARIO",
        "ID_CLASE",
        "PREGUNTA",
        "RESPUESTA",
        "STATUS"
    ], [
        "ID_USUARIO" => $usuarios_ids,
        "ID_INSTANCIA" => $INSTANCIA,
        "ARCHIVADO" => 0
    ]);

    $respuestas_indexadas = [];
    foreach ($respuestas as $resp) {
        $respuestas_indexadas[$resp['ID_USUARIO']][$resp['ID_CLASE']][$resp['PREGUNTA']] = $resp;
    }

    $preguntas_sortable_ids = [];
    foreach ($preguntas_respuestas as $p) {
        if ($p["TIPO"] === "sortable") {
            $preguntas_sortable_ids[] = $p["ID_PREGUNTA"];
        }
    }

    $opciones_sortable = [];
    if (!empty($preguntas_sortable_ids)) {
        $opciones_raw = $database->select("TBL_CUSTOM_CURSOS_QUIZZES_SORTABLE", [
            "ID_PREGUNTA",
            "OPCION",
            "ORDEN"
        ], [
            "ID_PREGUNTA" => $preguntas_sortable_ids,
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0
        ]);

        foreach ($opciones_raw as $opt) {
            $opciones_sortable[$opt["ID_PREGUNTA"]][$opt["ORDEN"]] = $opt["OPCION"];
        }
    }

    foreach ($usuarios as &$usuario) {
        $id_alumno = $usuario["ID_USUARIO"];
        $usuario["PREGUNTAS_RESPUESTAS"] = [];

        foreach ($preguntas_respuestas as $pregunta) {
            $id_pregunta = $pregunta["ID_PREGUNTA"];
            $id_quizz = $pregunta["ID_QUIZZ"];
            $orden_pregunta = $pregunta["ORDEN_PREGUNTA"];

            $respuesta_usuario = isset($respuestas_indexadas[$id_alumno][$id_quizz][$orden_pregunta])
                ? $respuestas_indexadas[$id_alumno][$id_quizz][$orden_pregunta]
                : null;

            $respuesta_final = isset($respuesta_usuario["RESPUESTA"]) ? $respuesta_usuario["RESPUESTA"] : null;

            if ($pregunta["TIPO"] === 'sortable' && $respuesta_final) {
                $orden = explode(",", $respuesta_final);
                $orden = array_map('trim', $orden);
                $respuestas_ordenadas = [];

                foreach ($orden as $orden_valor) {
                    if (isset($opciones_sortable[$id_pregunta][$orden_valor])) {
                        $respuestas_ordenadas[] = $opciones_sortable[$id_pregunta][$orden_valor];
                    }
                }

                $respuesta_final = implode("\n", $respuestas_ordenadas);
            }

            $usuario["PREGUNTAS_RESPUESTAS"][] = [
                "ID_PREGUNTA" => $id_pregunta,
                "PREGUNTA" => $pregunta["PREGUNTA"],
                "TIPO" => $pregunta["TIPO"],
                "IMAGEN" => isset($pregunta["IMAGEN"]) ? $pregunta["IMAGEN"] : null,
                "RESPUESTA" => $respuesta_final,
                "STATUS" => isset($respuesta_usuario["STATUS"]) ? $respuesta_usuario["STATUS"] : "SIN RESPUESTA",
                "CLASE" => $pregunta["CLASE_NOMBRE"],
                "MODULO" => $pregunta["MODULO_NOMBRE"]
            ];
        }
    }

    echo json_encode(["success" => true, "data" => $usuarios]);
});

// =================== GET MENSAJES CONTACTO ====================
$router->map( 'GET', "$entidad/get_all_data_from_formularies/", function()
{
	global $database, $INSTANCIA;
	$codigo_error = "";
	$mensaje_error = "";
	$tipo_error = "";
	$response = array();
	$pagina_solicitada = intval($_REQUEST['p']);
	$registros_por_pagina = 50;
	$limit = [((($pagina_solicitada - 1) * $registros_por_pagina)), ($registros_por_pagina)];
	$results = [];
	$total = 0;

	$respuesta = $database->action(function($database) use (&$limit, &$INSTANCIA, &$results, &$total,&$codigo_error,&$mensaje_error,&$pagina_solicitada)
	{

		if($pagina_solicitada > 0 )
		{
			$condiciones["LIMIT"] = $limit;
		}

		$results = $database->select("TBL_WEBINARS_CONTACTO_MENSAJES",
									[
										"ID",
										"NOMBRE",
										"EMAIL",
										"TELEFONO",
										"MENSAJE",
										"FECHA_CREACION",
										"ORIGEN"
									],
									[
										"ID_INSTANCIA" => $INSTANCIA,
										"ORDER" => ["FECHA_CREACION" => "DESC"]
									]
		);

		$total = $database->count("TBL_WEBINARS_CONTACTO_MENSAJES",
			"*",
			[
				"ID_INSTANCIA" => $INSTANCIA
			]
		);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = "BDC-000017";
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			return false;
		}
		return true;
	});

	if ($respuesta)
	{
		$response["response"] = "success";
		$response["tittle"] = "Datos obtenidos correctamente";
		$response["message"] = "Datos de los formularios obtenidos correctamente";
		$response["data"] = $results;
		$response["total"] = $total;
	}
	else
	{
		$response["response"] = "error";
		$response["tittle"] = "Error en la obtención de los datos";
		$response["message"] = "No se pudo obtener la información de los datos correctamente<br><b>CÓDIGO: $codigo_error</b><br><b>MENSAJE: $mensaje_error</b><br><strong>";
	}

	print_r(json_encode($response));
}, $entidad . "_get_all_data_from_formularies");

// ================ ENDPOINT PARA ALMACENAR TEMPORALMENTE EL PDF GENERADO EN EL FRONTEND =================

$router->map('POST', "$entidad/usuarios/upload_temp_pdf/", function() {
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
        $cupon = $_POST['cupon'] ?? '';

        if (empty($user_folder) || empty($cupon)) {
            $response = [
                "response" => "error",
                "title" => "Datos faltantes",
                "message" => "Faltan datos requeridos (user_folder, cupon)."
            ];
            print_r(json_encode($response));
            return;
        }

        // Crear directorio temporal si no existe
        $temp_dir = $global_repopath . "/temp/zip_" . preg_replace('/[^a-zA-Z0-9_\-]/', '', $cupon) . "/";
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
    
}, $entidad . "_upload_temp_pdf");

// ================ ENDPOINT MODIFICADO PARA GENERAR ZIP =================
$router->map('POST', "$entidad/usuarios/generar_zip_evidencias_v2/", function() {
    global $database, $INSTANCIA, $USUARIO, $global_repopath;

    $data = json_decode(file_get_contents("php://input"), true);
    
    $cupon = $data["cupon"] ?? null;
    $archivos_pdf = $data["archivos_pdf"] ?? [];
    
    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    // Validaciones iniciales
    if (!$cupon) {
        $response = [
            "response" => "error",
            "title" => "Datos faltantes",
            "message" => "El cupón es obligatorio para generar el ZIP."
        ];
        print_r(json_encode($response));
        return;
    }

    // Configuración de entorno para procesos pesados
    ini_set('memory_limit', '4G');
    ini_set('max_execution_time', 1200); // 20 minutos
    set_time_limit(1200);

    $respuesta = $database->action(function($database) use (&$cupon, &$archivos_pdf, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $global_repopath) {
        
        // ========== OBTENER USUARIOS CON EVIDENCIAS (ARCHIVOS) ==========
        $usuarios_con_evidencias = $database->select("TBL_CUSTOM_CURSOS_EVIDENCIAS", [
            "[><]TBL_WEBINARS_USUARIOS" => ["ID_USUARIO" => "ID"],
            "[><]TBL_WEBINARS_PAGO" => ["TBL_WEBINARS_USUARIOS.ID" => "ID_USUARIO"],
            "[><]TBL_CUSTOM_CURSOS_CLASES" => ["ID_CLASE" => "ID"],
            "[><]TBL_CUSTOM_CURSOS_MODULOS" => ["TBL_CUSTOM_CURSOS_CLASES.ID_MODULO" => "ID"]
        ], [
            "TBL_CUSTOM_CURSOS_EVIDENCIAS.ID_USUARIO",
            "TBL_WEBINARS_USUARIOS.NOMBRE(USUARIO_NOMBRE)",
            "TBL_WEBINARS_USUARIOS.APELLIDO",
            "TBL_CUSTOM_CURSOS_EVIDENCIAS.ARCHIVO",
            "TBL_CUSTOM_CURSOS_EVIDENCIAS.STATUS",
            "TBL_WEBINARS_PAGO.CUPON",
            "TBL_CUSTOM_CURSOS_CLASES.NOMBRE(CLASE)",
            "TBL_CUSTOM_CURSOS_MODULOS.NOMBRE(MODULO)"
        ], [
            "TBL_CUSTOM_CURSOS_EVIDENCIAS.ID_INSTANCIA" => $INSTANCIA,
            "TBL_CUSTOM_CURSOS_EVIDENCIAS.ARCHIVADO" => 0,
            "TBL_CUSTOM_CURSOS_EVIDENCIAS.STATUS" => "APROBADA",
            "TBL_WEBINARS_PAGO.CUPON[~]" => $cupon,
            "TBL_CUSTOM_CURSOS_EVIDENCIAS.ARCHIVO[!]" => null
        ]);

        // ========== GENERAR ZIP CON ARCHIVOS ==========
        
        // Verificar que ZipArchive esté disponible
        if (!class_exists('ZipArchive')) {
            $codigo_error = "ZIP-000001A";
            $mensaje_error = "La extensión ZipArchive no está disponible en el servidor.";
            $tipo_error = "EXTENSION FALTANTE";
            return false;
        }

        $zip = new ZipArchive();
        $zip_filename = "evidencias_" . preg_replace('/[^a-zA-Z0-9_\-]/', '', $cupon) . "_" . date('Y-m-d_H-i-s') . ".zip";
        
        // Crear directorio temp si no existe
        $temp_dir = $global_repopath . "/temp/";
        if (!file_exists($temp_dir)) {
            if (!mkdir($temp_dir, 0755, true)) {
                $codigo_error = "ZIP-000001B";
                $mensaje_error = "No se pudo crear el directorio temporal.";
                $tipo_error = "CREACION DIRECTORIO";
                return false;
            }
        }
        
        $zip_path = $temp_dir . $zip_filename;
        
        $result = $zip->open($zip_path, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        if ($result !== TRUE) {
            $codigo_error = "ZIP-000002";
            $mensaje_error = "No se pudo crear el archivo ZIP. Código de error ZipArchive: " . $result;
            $tipo_error = "CREACION DE ARCHIVO";
            return false;
        }

        $hay_contenido = false;
        $errores_descarga = [];
        $archivos_incluidos = 0;

        // ========== AGREGAR PDFs GENERADOS EN EL FRONTEND ==========
        $temp_pdf_dir = $global_repopath . "/temp/zip_" . preg_replace('/[^a-zA-Z0-9_\-]/', '', $cupon) . "/";
        
        foreach ($archivos_pdf as $archivo_pdf) {
            $pdf_path = $temp_pdf_dir . $archivo_pdf['filename'];
            
            if (file_exists($pdf_path) && is_readable($pdf_path)) {
                $user_folder = $archivo_pdf['user_folder'];
                $pdf_name = $archivo_pdf['original_name'];
                
                $zip_internal_path = $user_folder . "/" . $pdf_name;
                
                $success = $zip->addFile($pdf_path, $zip_internal_path);
                if ($success) {
                    $hay_contenido = true;
                    $archivos_incluidos++;
                } else {
                    $errores_descarga[] = "PDF de usuario " . $archivo_pdf['id_usuario'];
                }
            } else {
                $errores_descarga[] = "PDF de usuario " . $archivo_pdf['id_usuario'] . " (archivo no encontrado)";
            }
        }

        // ========== AGREGAR ARCHIVOS DE EVIDENCIAS ==========
        foreach ($usuarios_con_evidencias as $usuario_evidencia) {
            if (!$usuario_evidencia["ARCHIVO"]) continue;

            try {
                $user_folder_name = $usuario_evidencia["ID_USUARIO"] . "_" . preg_replace('/[^a-zA-Z0-9\s]/', '', $usuario_evidencia["USUARIO_NOMBRE"] . " " . $usuario_evidencia["APELLIDO"]);
                $user_folder_name = preg_replace('/\s+/', '_', trim($user_folder_name));

                $modulo_folder = preg_replace('/[^a-zA-Z0-9ñÑáéíóúÁÉÍÓÚüÜ\s]/u', '', $usuario_evidencia["MODULO"]);
                $modulo_folder = preg_replace('/\s+/', '_', trim($modulo_folder));

                $clase_folder = preg_replace('/[^a-zA-Z0-9ñÑáéíóúÁÉÍÓÚüÜ\s]/u', '', $usuario_evidencia["CLASE"]);
                $clase_folder = preg_replace('/\s+/', '_', trim($clase_folder));

                $file_path = $global_repopath . "/public/" . $usuario_evidencia["ARCHIVO"];
                
                if (file_exists($file_path) && is_readable($file_path)) {
                    $filename = basename($usuario_evidencia["ARCHIVO"]);
                    $filename = preg_replace('/[^a-zA-Z0-9._\-]/', '', $filename);
                    $zip_internal_path = $user_folder_name . "/" . $modulo_folder . "/" . $clase_folder . "/" . $filename;
                    
                    $success = $zip->addFile($file_path, $zip_internal_path);
                    if ($success) {
                        $hay_contenido = true;
                        $archivos_incluidos++;
                    } else {
                        $errores_descarga[] = $usuario_evidencia["USUARIO_NOMBRE"] . " " . $usuario_evidencia["APELLIDO"];
                    }
                } else {
                    $errores_descarga[] = $usuario_evidencia["USUARIO_NOMBRE"] . " " . $usuario_evidencia["APELLIDO"];
                }
            } catch (Exception $e) {
                $errores_descarga[] = $usuario_evidencia["USUARIO_NOMBRE"] . " " . $usuario_evidencia["APELLIDO"];
            }
        }

        if (!$hay_contenido) {
            $zip->close();
            if (file_exists($zip_path)) {
                unlink($zip_path);
            }
            $codigo_error = "ZIP-000003";
            $mensaje_error = "No se encontraron respuestas aprobadas o archivos de evidencia para generar el ZIP.";
            $tipo_error = "VALIDACION DE CONTENIDO";
            return false;
        }

        // CERRAR EL ZIP
        $close_result = $zip->close();
        if (!$close_result) {
            $codigo_error = "ZIP-000004";
            $mensaje_error = "Error al cerrar/finalizar el archivo ZIP.";
            $tipo_error = "FINALIZACION ZIP";
            return false;
        }
        
        // Verificar que el archivo se creó correctamente
        if (!file_exists($zip_path) || filesize($zip_path) == 0) {
            $codigo_error = "ZIP-000005";
            $mensaje_error = "El archivo ZIP no se generó correctamente o está vacío.";
            $tipo_error = "VERIFICACION ARCHIVO";
            return false;
        }

        // ========== LIMPIAR ARCHIVOS PDF TEMPORALES ==========
        foreach ($archivos_pdf as $archivo_pdf) {
            $pdf_path = $temp_pdf_dir . $archivo_pdf['filename'];
            if (file_exists($pdf_path)) {
                unlink($pdf_path);
            }
        }
        
        // Eliminar directorio temporal de PDFs si está vacío
        if (is_dir($temp_pdf_dir) && count(scandir($temp_pdf_dir)) == 2) {
            rmdir($temp_pdf_dir);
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
}, $entidad . "_generar_zip_evidencias_v2");

/*
*
* AQUI EMPIEZA EL CODIGO DE LOS QUIZZES
*
*/

$router->map('POST', "$entidad/insert_pregunta/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $columnas_permitidas = ["ID_QUIZZ", "PREGUNTA", "ES_ABIERTA"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_pregunta = file_get_contents("php://input");
    $insert_pregunta = json_decode($json_pregunta, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$insert_pregunta, &$columnas_permitidas, &$other_returns)
    {
        $keys = array_keys($insert_pregunta);
        if(array_diff($keys, $columnas_permitidas))
        {
            $codigo_error = "ERR-000000000 | Campo(s) no permitidos en el payload";
            $mensaje_error = "Se encontraron campos que no existen o no se permite insertar";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            $other_returns["diff"] = array_diff($keys, $columnas_permitidas);
            return false;
        }

        $insert_pregunta["ID_INSTANCIA"] = $INSTANCIA;
        $insert_pregunta["USUARIO_CREACION"] = $USUARIO;

        $data_insert = $database->insert("TBL_WEBINARS_CURSOS_QUIZZES_PREGUNTAS", $insert_pregunta);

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
        $other_returns["inserted"] = $insert_pregunta;
        $other_returns["id"] = $database->id();

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos insertados correctamente!",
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
                                    "RUTA_SERVICIO" => "POST::/oizm_insert_pregunta/",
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
}, $entidad."_insert_preguntas");

$router->map('POST', "$entidad/insert_respuesta/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $columnas_permitidas = ["ID_PREGUNTA", "RESPUESTA", "ORDEN", "CORRECTA"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_respuestas = file_get_contents("php://input");
    $insert_respuestas = json_decode($json_respuestas, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$insert_respuestas, &$columnas_permitidas, &$other_returns)
    {
        if(!is_array($insert_respuestas))
        {
            $codigo_error = "ERR-000000000 | Formato incorrecto";
            $mensaje_error = "Se esperaba un array de respuestas";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $respuestas_procesadas = 0;
        foreach($insert_respuestas as $respuesta_individual)
        {
            $keys = array_keys($respuesta_individual);
            if(array_diff($keys, $columnas_permitidas))
            {
                $codigo_error = "ERR-000000000 | Campo(s) no permitidos en el payload";
                $mensaje_error = "Se encontraron campos que no existen o no se permite insertar";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                $other_returns["diff"] = array_diff($keys, $columnas_permitidas);
                return false;
            }

            $respuesta_individual["ID_INSTANCIA"] = $INSTANCIA;
            $respuesta_individual["USUARIO_CREACION"] = $USUARIO;

            $data_insert = $database->insert("TBL_WEBINARS_CURSOS_QUIZZES_RESPUESTAS", $respuesta_individual);

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BD-000000000 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                $other_returns["query"] = $database->last();
                return false;
            }
            $respuestas_procesadas++;
        }

        $other_returns["count"] = $respuestas_procesadas;
        $other_returns["inserted"] = $insert_respuestas;

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos insertados correctamente!",
                        "message" => "Se ha(n) insertado ".$other_returns["count"]." respuesta(s)",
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
                                    "RUTA_SERVICIO" => "POST::/insert_respuesta/",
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
}, $entidad."_insert_respuestas");

$router->map('GET', "$entidad/cursos/clases/quizzes/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$quizzes_clases)
    {
        $id_curso = $_REQUEST["id_curso"];
        $id_clase = isset($_REQUEST["id_clase"]) ? $_REQUEST["id_clase"] : null;

		$webinar = $database->get("TBL_WEBINARS_CURSOS_DETALLES", "*",
									[
										"ID_INSTANCIA" => $INSTANCIA,
										"ELIMINADO" => 0,
										"ID" => $id_curso
									]
		);

		if(!$webinar)
		{
			$codigo_error = "ERR-000000000 | Webinar no encontrado";
			$mensaje_error = "No se encontró el webinar";
			$tipo_error = "VALIDACIÓN DE PARÁMETROS";
			return false;
		}

        $where_conditions = [
            "TBL_WEBINARS_CURSOS_CLASES_QUIZZES.ID_INSTANCIA" => $INSTANCIA,
            "TBL_WEBINARS_CURSOS_CLASES_QUIZZES.ID_WEBINAR" => $id_curso,
            "TBL_WEBINARS_CURSOS_CLASES_QUIZZES.ARCHIVADO" => 0
        ];

        if($id_clase && $id_clase != 0)
        {
            $where_conditions["TBL_WEBINARS_CURSOS_CLASES_QUIZZES.ID_CLASE"] = $id_clase;
        }

        $quizzes_clases = $database->select("TBL_WEBINARS_CURSOS_CLASES_QUIZZES",
            [
                "[><]TBL_WEBINARS_CURSOS_QUIZZES" => ["ID_QUIZZ" => "ID"],
                "[><]TBL_WEBINARS_CURSOS_DETALLES_CLASES" => ["ID_CLASE" => "ID"]
            ],
            [
                "TBL_WEBINARS_CURSOS_CLASES_QUIZZES.ID",
                "TBL_WEBINARS_CURSOS_CLASES_QUIZZES.ID_CLASE",
                "TBL_WEBINARS_CURSOS_CLASES_QUIZZES.ID_QUIZZ",
                "TBL_WEBINARS_CURSOS_CLASES_QUIZZES.ORDEN",
                "TBL_WEBINARS_CURSOS_CLASES_QUIZZES.OBLIGATORIO",
                "TBL_WEBINARS_CURSOS_CLASES_QUIZZES.FECHA_INICIO",
                "TBL_WEBINARS_CURSOS_CLASES_QUIZZES.FECHA_FIN",
                "TBL_WEBINARS_CURSOS_QUIZZES.NOMBRE(NOMBRE_QUIZ)",
                "TBL_WEBINARS_CURSOS_DETALLES_CLASES.TITULO(TITULO_CLASE)"
            ],
            $where_conditions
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
                        "data" => $quizzes_clases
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
                                    "RUTA_SERVICIO" => "GET::/cursos/clases/quizzes/",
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
}, $entidad."_get_quizzes_clases");

$router->map('GET', "$entidad/quizzes_disponibles_por_webinar/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$quizzes_disponibles)
    {
        $id_webinar = $_REQUEST["id_webinar"];

		$webinar = $database->get("TBL_WEBINARS_CURSOS_DETALLES", "*",
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ELIMINADO" => 0,
				"ID" => $id_webinar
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

		if(!$webinar)
		{
			$codigo_error = "ERR-000000000 | Webinar no encontrado";
			$mensaje_error = "No se encontró el webinar";
			$tipo_error = "VALIDACIÓN DE PARÁMETROS";
			return false;
		}

        $quizzes_disponibles = $database->select("TBL_WEBINARS_CURSOS_QUIZZES", "*",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" => 0,
                                                    "ID_WEBINAR" => $webinar["ID_WEBINAR"]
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
                        "data" => $quizzes_disponibles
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
                                    "RUTA_SERVICIO" => "GET::/quizzes_disponibles_por_webinar/",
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
}, $entidad."_get_quizzes_disponibles_por_webinar");

$router->map('POST', "$entidad/cursos/clases/quiz/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $columnas_permitidas = ["ID_WEBINAR", "ID_CLASE", "ID_QUIZZ", "ORDEN", "OBLIGATORIO", "FECHA_INICIO", "FECHA_FIN"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_quiz = file_get_contents("php://input");
    $insert_quiz = json_decode($json_quiz, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$insert_quiz, &$columnas_permitidas, &$other_returns)
    {
        $keys = array_keys($insert_quiz);
        if(array_diff($keys, $columnas_permitidas))
        {
            $codigo_error = "ERR-000000000 | Campo(s) no permitidos en el payload";
            $mensaje_error = "Se encontraron campos que no existen o no se permite insertar";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            $other_returns["diff"] = array_diff($keys, $columnas_permitidas);
            return false;
        }

        $relacion_activa = $database->has("TBL_WEBINARS_CURSOS_CLASES_QUIZZES",
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_CLASE" => $insert_quiz["ID_CLASE"],
				"ID_QUIZZ" => $insert_quiz["ID_QUIZZ"],
				"ARCHIVADO" => 0
			]
		);

		if($relacion_activa)
		{
			$codigo_error = "ERR-000000000 | Quiz ya asignado";
			$mensaje_error = "Este quiz ya está asignado activamente a esta clase";
			$tipo_error = "VALIDACIÓN DE PARÁMETROS";
			return false;
		}

		$relacion_archivada = $database->get("TBL_WEBINARS_CURSOS_CLASES_QUIZZES",
			["ID"],
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_CLASE" => $insert_quiz["ID_CLASE"],
				"ID_QUIZZ" => $insert_quiz["ID_QUIZZ"],
				"ARCHIVADO" => 1
			]
		);

		if($relacion_archivada)
		{
			$insert_quiz["ID_INSTANCIA"] = $INSTANCIA;
			$insert_quiz["USUARIO_ACTUALIZACION"] = $USUARIO;
			$insert_quiz["ARCHIVADO"] = 0;

			$data_update = $database->update("TBL_WEBINARS_CURSOS_CLASES_QUIZZES",
				$insert_quiz,
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID" => $relacion_archivada["ID"]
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
		else
		{
			$insert_quiz["ID_INSTANCIA"] = $INSTANCIA;
			$insert_quiz["USUARIO_CREACION"] = $USUARIO;

			$data_insert = $database->insert("TBL_WEBINARS_CURSOS_CLASES_QUIZZES", $insert_quiz);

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

		$other_returns["count"] = 1;
		$other_returns["inserted"] = $insert_quiz;

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos insertados correctamente!",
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
                                    "RUTA_SERVICIO" => "POST::/cursos/clases/quiz/",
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
}, $entidad."_insert_quiz_clase");

$router->map('PUT', "$entidad/cursos/clases/quiz/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $columnas_permitidas = ["ID", "ID_WEBINAR", "ID_CLASE", "ID_QUIZZ", "ORDEN", "OBLIGATORIO", "FECHA_INICIO", "FECHA_FIN"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_quiz = file_get_contents("php://input");
    $update_quiz = json_decode($json_quiz, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$update_quiz, &$columnas_permitidas ,&$other_returns)
    {
        if(!isset($update_quiz["ID"]))
        {
            $codigo_error = "ERR-000000000 | Falta campo ID";
            $mensaje_error = "El endpoint requiere el campo ID para actualizar el registro";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $keys = array_keys($update_quiz);
        if(array_diff($keys, $columnas_permitidas))
        {
            $codigo_error = "ERR-000000000 | Campo(s) no permitidos en el payload";
            $mensaje_error = "Se encontraron campos que no existen o no se permite actualizarlos";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            $other_returns["diff"] = array_diff($keys, $columnas_permitidas);
            return false;
        }

        $existe = $database->has("TBL_WEBINARS_CURSOS_CLASES_QUIZZES",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0,
                                        "ID" => $update_quiz["ID"]
                                    ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe un quiz asignado con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $update_quiz["USUARIO_ACTUALIZACION"] = $USUARIO;

        $data_update = $database->update("TBL_WEBINARS_CURSOS_CLASES_QUIZZES",
                                            $update_quiz,
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ARCHIVADO" => 0,
                                                "ID" => $update_quiz["ID"]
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
        $other_returns["updated"] = $update_quiz;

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
                                    "RUTA_SERVICIO" => "PUT::/cursos/clases/quiz/",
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
}, $entidad."_update_quiz_clase");

$router->map('DELETE', "$entidad/cursos/clases/quiz/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id = $_REQUEST["id"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id, &$other_returns)
    {
        $existe = $database->has("TBL_WEBINARS_CURSOS_CLASES_QUIZZES",
                                       [
                                           "ID_INSTANCIA" => $INSTANCIA,
                                           "ARCHIVADO" => 0,
                                           "ID" => $id
                                       ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe un quiz asignado con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data_update = $database->update("TBL_WEBINARS_CURSOS_CLASES_QUIZZES",
                                            [
                                                "ARCHIVADO" => 1,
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

        $other_returns["count"] = $data_update->rowCount();
        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos archivados correctamente!",
                        "message" => "Se ha(n) archivado ".$other_returns["count"]." registro(s)",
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
                                    "RUTA_SERVICIO" => "DELETE::/cursos/clases/quiz/",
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
}, $entidad."_delete_quiz_clase");

$router->map('GET', "$entidad/cursos/clases/quiz/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$quiz_clase)
    {
        $id_quiz_clase = $_REQUEST["id_quiz_clase"];

        $quiz_clase = $database->get("TBL_WEBINARS_CURSOS_CLASES_QUIZZES",
            [
                "[><]TBL_WEBINARS_CURSOS_QUIZZES" => ["ID_QUIZZ" => "ID"],
                "[><]TBL_WEBINARS_CURSOS_DETALLES_CLASES" => ["ID_CLASE" => "ID"]
            ],
            [
                "TBL_WEBINARS_CURSOS_CLASES_QUIZZES.ID",
                "TBL_WEBINARS_CURSOS_CLASES_QUIZZES.ID_WEBINAR",
                "TBL_WEBINARS_CURSOS_CLASES_QUIZZES.ID_CLASE",
                "TBL_WEBINARS_CURSOS_CLASES_QUIZZES.ID_QUIZZ",
                "TBL_WEBINARS_CURSOS_CLASES_QUIZZES.ORDEN",
                "TBL_WEBINARS_CURSOS_CLASES_QUIZZES.OBLIGATORIO",
                "TBL_WEBINARS_CURSOS_CLASES_QUIZZES.FECHA_INICIO",
                "TBL_WEBINARS_CURSOS_CLASES_QUIZZES.FECHA_FIN",
                "TBL_WEBINARS_CURSOS_QUIZZES.NOMBRE(NOMBRE_QUIZ)",
                "TBL_WEBINARS_CURSOS_DETALLES_CLASES.TITULO(TITULO_CLASE)"
            ],
            [
                "TBL_WEBINARS_CURSOS_CLASES_QUIZZES.ID_INSTANCIA" => $INSTANCIA,
                "TBL_WEBINARS_CURSOS_CLASES_QUIZZES.ARCHIVADO" => 0,
                "TBL_WEBINARS_CURSOS_CLASES_QUIZZES.ID" => $id_quiz_clase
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

        if(!$quiz_clase)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe un quiz asignado con este ID o no está vinculado con la instancia";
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
                        "data" => $quiz_clase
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
                                    "RUTA_SERVICIO" => "GET::/cursos/clases/quiz/",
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
}, $entidad."_get_quiz_clase_individual");
/** endpoint: GET private/quizzes_preguntas/obtener_preguntas_por_quizz
 * params:  sku
 * output:  objeto JSON que describe un producto
 */
$router->map('GET', "$entidad/obtener_preguntas_por_quizz/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$preguntas)
    {
        $ide = $_REQUEST["ID_QUIZZ"];

        $preguntas = $database->select("TBL_WEBINARS_CURSOS_QUIZZES_PREGUNTAS", "*",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" => 0,
                                                    "ID_QUIZZ" => $ide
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
                        "data" => $preguntas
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
                                    "RUTA_SERVICIO" => "GET::/obtener_preguntas_por_quizz/",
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
}, $entidad."_obtener_preguntas_por_quizz");
/** endpoint: POST private/quizzes_preguntas/insert_respuesta/
 * Inserta una o múltiples respuestas a un quizz en particular
 */
$router->map('POST', "$entidad/oizm_insert_respuesta/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $columnas_permitidas = ["ID_PREGUNTA", "RESPUESTA", "ORDEN", "CORRECTA"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_respuestas = file_get_contents("php://input");
    $respuestas = json_decode($json_respuestas, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$respuestas, &$columnas_permitidas, &$other_returns)
    {
        if(!is_array($respuestas))
        {
            $codigo_error = "ERR-000000000 | JSON debe ser un arreglo";
            $mensaje_error = "El JSON enviado debe ser un arreglo";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $results = [];
        foreach($respuestas as $respuesta_item)
        {
            $keys = array_keys($respuesta_item);
            if(array_diff($keys, $columnas_permitidas))
            {
                $codigo_error = "ERR-000000000 | Campo(s) no permitidos en el payload";
                $mensaje_error = "Se encontraron campos que no existen o no se permite insertar";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                $other_returns["diff"] = array_diff($keys, $columnas_permitidas);
                return false;
            }

            $respuesta_item["ID_INSTANCIA"] = $INSTANCIA;
            $respuesta_item["USUARIO_CREACION"] = $USUARIO;

            $data_insert = $database->insert("TBL_WEBINARS_CURSOS_QUIZZES_RESPUESTAS", $respuesta_item);

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BD-000000000 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                $other_returns["query"] = $database->last();
                return false;
            }

            $results[] = [
                "inserted_id" => $database->id(),
                "data" => $respuesta_item
            ];
        }

        $other_returns["count"] = count($results);
        $other_returns["results"] = $results;

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos insertados correctamente!",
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
                                    "RUTA_SERVICIO" => "POST::/oizm_insert_respuesta/",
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
}, $entidad."_oizm_insert_respuesta");
/** endpoint: GET private/quizzes_preguntas/obtener_respuestas por pregunta
 * params:  sku
 * output:  objeto JSON que describe un producto
 */
$router->map('GET', "$entidad/obtener_respuestas_por_pregunta/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$respuestas)
    {
        $ide = $_REQUEST["ID_PREGUNTA"];

        $respuestas = $database->select("TBL_WEBINARS_CURSOS_QUIZZES_RESPUESTAS", "*",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" => 0,
                                                    "ID_PREGUNTA" => $ide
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
                        "data" => $respuestas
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
                                    "RUTA_SERVICIO" => "GET::/obtener_respuestas_por_pregunta/",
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
}, $entidad."_obtener_respuestas_por_pregunta");
//endpoint posteriores primer review
/** endpoint: DELETE private/quizzes_preguntas/eliminar_pregunta/
 * Archiva un producto
 * params:  id
 * output:  objeto JSON con el resultado del intento del borrado lógico
 */
$router->map('DELETE', "$entidad/eliminar_pregunta/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id = $_REQUEST["id"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id, &$other_returns)
    {
        $existe = $database->has("TBL_WEBINARS_CURSOS_QUIZZES_PREGUNTAS",
                                       [
                                           "ID_INSTANCIA" => $INSTANCIA,
                                           "ARCHIVADO" => 0,
                                           "ID" => $id
                                       ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe una pregunta con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data_update = $database->update("TBL_WEBINARS_CURSOS_QUIZZES_PREGUNTAS",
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
                                    "RUTA_SERVICIO" => "DELETE::/eliminar_pregunta/",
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
}, $entidad."_eliminar_pregunta");
/** endpoint: DELETE private/quizzes_preguntas/eliminar_respuestas/
 * Archiva un producto
 * params:  id de la pregunta a la que estan asociadas
 * output:  objeto JSON con el resultado del intento del borrado lógico
 */
$router->map('DELETE', "$entidad/eliminar_respuestas/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id = $_REQUEST["id"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id, &$other_returns)
    {
        $existe = $database->has("TBL_WEBINARS_CURSOS_QUIZZES_RESPUESTAS",
                                       [
                                           "ID_INSTANCIA" => $INSTANCIA,
                                           "ARCHIVADO" => 0,
                                           "ID_PREGUNTA" => $id
                                       ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe una respuesta con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data_update = $database->update("TBL_WEBINARS_CURSOS_QUIZZES_RESPUESTAS",
                                            [
                                                "ARCHIVADO" => 1
                                            ],
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID_PREGUNTA" => $id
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
                                    "RUTA_SERVICIO" => "DELETE::/eliminar_respuestas/",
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
}, $entidad."_eliminar_respuestas");
/**
 * endpoint: PUT private/quizzes_preguntas/update_pregunta/
 * Actualiza una pregunta en particular
 */
$router->map('PUT', "$entidad/update_pregunta/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $columnas_permitidas = ["ID", "PREGUNTA", "ES_ABIERTA"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_pregunta = file_get_contents("php://input");
    $update_pregunta = json_decode($json_pregunta, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$update_pregunta, &$columnas_permitidas ,&$other_returns)
    {
        if(!isset($update_pregunta["ID"]))
        {
            $codigo_error = "ERR-000000000 | Falta campo ID";
            $mensaje_error = "El endpoint requiere el campo ID para actualizar el registro";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $keys = array_keys($update_pregunta);
        if(array_diff($keys, $columnas_permitidas))
        {
            $codigo_error = "ERR-000000000 | Campo(s) no permitidos en el payload";
            $mensaje_error = "Se encontraron campos que no existen o no se permite actualizarlos";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            $other_returns["diff"] = array_diff($keys, $columnas_permitidas);
            return false;
        }

        $existe = $database->has("TBL_WEBINARS_CURSOS_QUIZZES_PREGUNTAS",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0,
                                        "ID" => $update_pregunta["ID"]
                                    ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe una pregunta con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data_update = $database->update("TBL_WEBINARS_CURSOS_QUIZZES_PREGUNTAS",
                                            $update_pregunta,
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ARCHIVADO" => 0,
                                                "ID" => $update_pregunta["ID"]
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
        $other_returns["updated"] = $update_pregunta;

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
                                    "RUTA_SERVICIO" => "PUT::/update_pregunta/",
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
}, $entidad."_update_pregunta");
/** endpoint: POST private/quizzes_preguntas/update_respuestas/
 * Actualiza una o varias respuestas asociadas a una pregunta
 */
$router->map('POST', "$entidad/oizm_update_respuestas/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $columnas_permitidas = ["ID_PREGUNTA", "RESPUESTA", "ORDEN", "CORRECTA"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_respuestas = file_get_contents("php://input");
    $respuestas = json_decode($json_respuestas, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$respuestas, &$columnas_permitidas, &$other_returns)
    {
        if(!is_array($respuestas))
        {
            $codigo_error = "ERR-000000000 | JSON debe ser un arreglo";
            $mensaje_error = "El JSON enviado debe ser un arreglo";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $id_pregunta = $respuestas[0]["ID_PREGUNTA"];
        $existing_responses = $database->select("TBL_WEBINARS_CURSOS_QUIZZES_RESPUESTAS",
                                                ["ID", "ORDEN"],
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" => 0,
                                                    "ID_PREGUNTA" => $id_pregunta,
                                                    "ORDER" => ["ORDEN" => "ASC"]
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

        if(!$existing_responses || count($existing_responses) === 0)
        {
            $codigo_error = "ERR-000000000 | Respuestas no encontradas";
            $mensaje_error = "No se encontraron respuestas existentes para el ID_PREGUNTA proporcionado";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $results = [];
        foreach($respuestas as $index => $respuesta_item)
        {
            $keys = array_keys($respuesta_item);
            if(array_diff($keys, $columnas_permitidas))
            {
                $codigo_error = "ERR-000000000 | Campo(s) no permitidos en el payload";
                $mensaje_error = "Se encontraron campos que no existen o no se permite actualizar";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                $other_returns["diff"] = array_diff($keys, $columnas_permitidas);
                return false;
            }

            if(!isset($existing_responses[$index]))
            {
                $codigo_error = "ERR-000000000 | Índice no válido";
                $mensaje_error = "No hay más registros existentes para actualizar";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }

            $id_respuesta = $existing_responses[$index]["ID"];

            $data_update = $database->update("TBL_WEBINARS_CURSOS_QUIZZES_RESPUESTAS",
                                                [
                                                    "RESPUESTA" => $respuesta_item["RESPUESTA"],
                                                    "ORDEN" => $respuesta_item["ORDEN"],
                                                    "CORRECTA" => $respuesta_item["CORRECTA"],
                                                    "USUARIO_ACTUALIZACION" => $USUARIO
                                                ],
                                                [
                                                    "ID" => $id_respuesta,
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

            $results[] = [
                "updated_id" => $id_respuesta,
                "data" => $respuesta_item
            ];
        }

        $other_returns["count"] = count($results);
        $other_returns["results"] = $results;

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
                                    "RUTA_SERVICIO" => "POST::/oizm_update_respuestas/",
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
}, $entidad."_oizm_update_respuestas");
/** endpoint: GET private/quizzes_preguntas/obtener_pregunta_por_id/
 * params:  sku
 * output:  objeto JSON que describe un producto
 */
$router->map('GET', "$entidad/obtener_pregunta_por_id/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$pregunta)
    {
        $ide = $_REQUEST["ID"];

        $pregunta = $database->get("TBL_WEBINARS_CURSOS_QUIZZES_PREGUNTAS", "*",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" => 0,
                                                    "ID" => $ide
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
                        "data" => $pregunta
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
                                    "RUTA_SERVICIO" => "GET::/obtener_pregunta_por_id/",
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
}, $entidad."_obtener_pregunta_por_id");
$router->map('GET', "$entidad/obtener_pregunta_con_respuestas/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$datos_completos)
    {
        $idPregunta = $_REQUEST['ID_PREGUNTA'];

        $pregunta = $database->get("TBL_WEBINARS_CURSOS_QUIZZES_PREGUNTAS", "*",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" => 0,
                                                    "ID" => $idPregunta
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

        if(!$pregunta)
        {
            $codigo_error = "ERR-000000000 | Pregunta no encontrada";
            $mensaje_error = "La pregunta no existe o ha sido archivada";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $respuestas = $database->select("TBL_WEBINARS_CURSOS_QUIZZES_RESPUESTAS", "*",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" => 0,
                                                    "ID_PREGUNTA" => $idPregunta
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

        $datos_completos = [
            "pregunta" => $pregunta,
            "respuestas" => $respuestas
        ];

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos obtenidos correctamente!",
                        "message" => "Se han obtenido los datos correctamente",
                        "data" => $datos_completos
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
                                    "RUTA_SERVICIO" => "GET::/obtener_pregunta_con_respuestas/",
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
}, $entidad."_obtener_pregunta_con_respuestas");

$router->map('GET', "$entidad/obtener_quizzes_full/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$quizzes_completos)
    {
        $filtro = isset($_GET['filtro']) ? trim($_GET['filtro']) : '';

		$all_quizzes = $database->select("TBL_WEBINARS_CURSOS_QUIZZES",
			[
				"[><]TBL_WEBINARS_CURSOS" => ["ID_WEBINAR" => "ID"]
			],
			[
				"TBL_WEBINARS_CURSOS_QUIZZES.ID",
				"TBL_WEBINARS_CURSOS_QUIZZES.ID_INSTANCIA",
				"TBL_WEBINARS_CURSOS_QUIZZES.ID_WEBINAR",
				"TBL_WEBINARS_CURSOS_QUIZZES.NOMBRE(NOMBRE_QUIZ)",
				"TBL_WEBINARS_CURSOS_QUIZZES.DESCRIPCION(DESCRIPCION_QUIZ)",
				"TBL_WEBINARS_CURSOS.NOMBRE(NOMBRE_CURSO)",
				"TBL_WEBINARS_CURSOS.IMAGEN",
				"TBL_WEBINARS_CURSOS.DESCRIPCION_CORTA(DESCRIPCION_WEBINAR)",
				"TBL_WEBINARS_CURSOS.FECHA_CREACION",
				"TBL_WEBINARS_CURSOS.FECHA_ACTUALIZACION",
				"TBL_WEBINARS_CURSOS.USUARIO_CREACION",
				"TBL_WEBINARS_CURSOS.USUARIO_ACTUALIZACION",
				"TBL_WEBINARS_CURSOS.ARCHIVADO",
				"TBL_WEBINARS_CURSOS.ACTIVO"
			],
			[
				"TBL_WEBINARS_CURSOS_QUIZZES.ID_INSTANCIA" => $INSTANCIA,
				"TBL_WEBINARS_CURSOS_QUIZZES.ARCHIVADO" => 0,
				"TBL_WEBINARS_CURSOS.ARCHIVADO" => 0,
				"TBL_WEBINARS_CURSOS.ACTIVO" => 1
			]
		);

		if(!empty($filtro))
		{
			$all_quizzes = $database->where("NOMBRE", "LIKE", "%" . $filtro . "%");
		}

        $error_info = $database->error();
        if($error_info[2])
        {
           $codigo_error = "BD-000000000 | ".$error_info[1];
           $mensaje_error = $error_info[2];
           $tipo_error = "CONSULTA SQL";
           return false;
        }

        $filtered_quizzes = array_map(function ($quiz) {
            return [
                "ID" => $quiz["ID"],
                "ID_INSTANCIA" => $quiz["ID_INSTANCIA"],
                "ID_WEBINAR" => $quiz["ID_WEBINAR"],
                "NOMBRE_QUIZ" => $quiz["NOMBRE_QUIZ"],
				"DESCRIPCION_QUIZ" => $quiz["DESCRIPCION_QUIZ"],
                "NOMBRE_CURSO" => $quiz["NOMBRE_CURSO"],
                "IMAGEN" => $quiz["IMAGEN"],
                "DESCRIPCION_WEBINAR" => $quiz["DESCRIPCION_CORTA"],
                "FECHA_CREACION" => $quiz["FECHA_CREACION"],
                "FECHA_ACTUALIZACION" => $quiz["FECHA_ACTUALIZACION"],
                "USUARIO_CREACION" => $quiz["USUARIO_CREACION"],
                "USUARIO_ACTUALIZACION" => $quiz["USUARIO_ACTUALIZACION"],
                "ARCHIVADO" => $quiz["ARCHIVADO"],
            ];
        }, $all_quizzes);

        $quizzes_completos = [
            "total" => count($filtered_quizzes),
            "data" => $filtered_quizzes
        ];

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos obtenidos correctamente!",
                        "message" => "Se han obtenido los datos correctamente",
                        "data" => $quizzes_completos["data"],
                        "total" => $quizzes_completos["total"]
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
                                    "RUTA_SERVICIO" => "GET::/obtener_quizzes_full/",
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
}, $entidad."_obtener_quizzes_full");

/** endpoint: POST private/quizzes/insert_quizz/
 * Inserta un producto
 * params:  objeto JSON que describe un quizz con los campos que se requieran actualizar
 * output:  objeto JSON con el resultado del intento de actualización
 */
$router->map('POST', "$entidad/oizm_insert_quizzes/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $columnas_permitidas = ["ID_WEBINAR", "NOMBRE", "DESCRIPCION"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_quizz = file_get_contents("php://input");
    $insert_quizz = json_decode($json_quizz, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$insert_quizz, &$columnas_permitidas, &$other_returns)
    {
        $keys = array_keys($insert_quizz);
        if(array_diff($keys, $columnas_permitidas))
        {
            $codigo_error = "ERR-000000000 | Campo(s) no permitidos en el payload";
            $mensaje_error = "Se encontraron campos que no existen o no se permite insertar";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            $other_returns["diff"] = array_diff($keys, $columnas_permitidas);
            return false;
        }

        $insert_quizz["ID_INSTANCIA"] = $INSTANCIA;
        $insert_quizz["USUARIO_CREACION"] = $USUARIO;

        $data_insert = $database->insert("TBL_WEBINARS_CURSOS_QUIZZES", $insert_quizz);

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
        $other_returns["inserted"] = $insert_quizz;

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos insertados correctamente!",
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
                                    "RUTA_SERVICIO" => "POST::/oizm_insert_quizzes/",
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
}, $entidad."_oizm_insert_quizzes");

/** endpoint: PUT private/quizzes/update_quizz/
 * Actualiza un producto por su ID.
 * params:  objeto JSON que describe un producto con los campos que se requieran actualizar
 * output:  objeto JSON con el resultado del intento de actualización
 */

$router->map('PUT', "$entidad/oizm_update_quizz/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $columnas_permitidas = ["ID", "ID_WEBINAR", "NOMBRE", "DESCRIPCION"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_quizz = file_get_contents("php://input");
    $update_quizz = json_decode($json_quizz, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$update_quizz, &$columnas_permitidas ,&$other_returns)
    {
        if(!isset($update_quizz["ID"]))
        {
            $codigo_error = "ERR-000000000 | Falta campo ID";
            $mensaje_error = "El endpoint requiere el campo ID para actualizar el registro";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $keys = array_keys($update_quizz);
        if(array_diff($keys, $columnas_permitidas))
        {
            $codigo_error = "ERR-000000000 | Campo(s) no permitidos en el payload";
            $mensaje_error = "Se encontraron campos que no existen o no se permite actualizarlos";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            $other_returns["diff"] = array_diff($keys, $columnas_permitidas);
            return false;
        }

        $existe = $database->has("TBL_WEBINARS_CURSOS_QUIZZES",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0,
                                        "ID" => $update_quizz["ID"]
                                    ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe un quiz con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data_update = $database->update("TBL_WEBINARS_CURSOS_QUIZZES",
                                            $update_quizz,
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ARCHIVADO" => 0,
                                                "ID" => $update_quizz["ID"]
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
        $other_returns["updated"] = $update_quizz;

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
                                    "RUTA_SERVICIO" => "PUT::/oizm_update_quizz/",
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
}, $entidad."_oizm_update_quizz");

/** endpoint: GET private/tutorial/obtener_webinar_instancia
 *
 * output:  objeto JSON que describe los detalles de todos los webinar ligados a una instancia
 */

$router->map('GET', "$entidad/obtener_webinar_instancia/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$webinars)
    {
		// inner joins con TBL_WEBINARS_CURSOS_DETALLES id_webinar = id de TBL_WEBINARS_CURSOS
        // $webinars = $database->select("TBL_WEBINARS_CURSOS_DETALLES",
        //                                         [
        //                                             "[><]TBL_WEBINARS_CURSOS" => ["ID_WEBINAR" => "ID"]
        //                                         ],
        //                                         [
        //                                             "TBL_WEBINARS_CURSOS_DETALLES.ID",
        //                                             "TBL_WEBINARS_CURSOS_DETALLES.ID_WEBINAR",
        //                                             "TBL_WEBINARS_CURSOS_DETALLES.FECHA_INICIO",
        //                                             "TBL_WEBINARS_CURSOS_DETALLES.FECHA_FINAL",
        //                                             "TBL_WEBINARS_CURSOS.NOMBRE",
        //                                             "TBL_WEBINARS_CURSOS.DESCRIPCION_CORTA",
        //                                             "TBL_WEBINARS_CURSOS.DESCRIPCION_LARGA"
        //                                         ],
        //                                         [
        //                                             "TBL_WEBINARS_CURSOS_DETALLES.ID_INSTANCIA" => $INSTANCIA,
        //                                             "TBL_WEBINARS_CURSOS_DETALLES.ELIMINADO" => 0,
		// 											"TBL_WEBINARS_CURSOS.ARCHIVADO" => 0
        //                                         ]
        // );

		$webinars = $database->select("TBL_WEBINARS_CURSOS",
			[
				"ID",
				"NOMBRE",
				"DESCRIPCION_CORTA",
				"DESCRIPCION_LARGA",
				"PERMALINK",
				"FECHA_INICIO",
				"FECHA_FIN"
			],
			[
				"TBL_WEBINARS_CURSOS.ID_INSTANCIA" => $INSTANCIA,
				"TBL_WEBINARS_CURSOS.ARCHIVADO" => 0,
				"TBL_WEBINARS_CURSOS.ACTIVO" => 1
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
                        "data" => $webinars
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
                                    "RUTA_SERVICIO" => "GET::/obtener_webinar_instancia/",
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
}, $entidad."_obtener_webinar_instancia");

/*
 * endpoint: DELETE /webinars/delete_quizz/
 * Archiva un quiz.
 * params:  id
 * output:  objeto JSON con el resultado del intento del borrado lógico
*/

$router->map('DELETE', "$entidad/delete_quizz/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id = $_REQUEST["id"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id, &$other_returns)
    {
        $existe = $database->has("TBL_WEBINARS_CURSOS_QUIZZES",
                                       [
                                           "ID_INSTANCIA" => $INSTANCIA,
                                           "ARCHIVADO" => 0,
                                           "ID" => $id
                                       ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe un quiz con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data_update = $database->update("TBL_WEBINARS_CURSOS_QUIZZES",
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
                        "title" => "¡Quiz eliminado correctamente!",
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
                                    "RUTA_SERVICIO" => "DELETE::/delete_quizz/",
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
}, $entidad."_delete_quizz");

/*
 * endpoint: GET /webinars/cursos/clases/entregas_by_quiz/
 * Obtiene las entregas de un quiz específico
 * params:  id_quiz
 * output:  objeto JSON con las entregas del quiz
*/

$router->map('GET', "$entidad/cursos/clases/entregas_by_quiz/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
	$total_preguntas_quiz = null;
	$total_entregas_quiz = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$entregas_quiz, &$quiz_info, &$total_preguntas_quiz, &$total_entregas_quiz)
    {
        $id_quiz = $_REQUEST["id_quiz"];

        $quiz_info = $database->get("TBL_WEBINARS_CURSOS_QUIZZES", 
            ["ID", "NOMBRE", "DESCRIPCION"],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "ID" => $id_quiz
            ]
        );

        if(!$quiz_info)
        {
            $codigo_error = "ERR-000000000 | Quiz no encontrado";
            $mensaje_error = "No existe un quiz con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $total_preguntas_quiz = $database->count("TBL_WEBINARS_CURSOS_QUIZZES_PREGUNTAS",
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_QUIZZ" => $id_quiz,
                "ARCHIVADO" => 0
            ]
        );

        $entregas_quiz = $database->select("TBL_WEBINARS_CURSOS_QUIZZES_CALIFICACIONES",
            [
                "[><]TBL_WEBINARS_USUARIOS" => ["ID_USUARIO" => "ID"]
            ],
            [
                "TBL_WEBINARS_CURSOS_QUIZZES_CALIFICACIONES.ID",
                "TBL_WEBINARS_CURSOS_QUIZZES_CALIFICACIONES.ID_QUIZZ",
                "TBL_WEBINARS_CURSOS_QUIZZES_CALIFICACIONES.ID_USUARIO",
                "TBL_WEBINARS_CURSOS_QUIZZES_CALIFICACIONES.CALIFICACION",
                "TBL_WEBINARS_CURSOS_QUIZZES_CALIFICACIONES.COMENTARIOS",
                "TBL_WEBINARS_CURSOS_QUIZZES_CALIFICACIONES.FECHA_CREACION",
                "TBL_WEBINARS_USUARIOS.NOMBRE",
                "TBL_WEBINARS_USUARIOS.APELLIDO"
            ],
            [
                "TBL_WEBINARS_CURSOS_QUIZZES_CALIFICACIONES.ID_INSTANCIA" => $INSTANCIA,
                "TBL_WEBINARS_CURSOS_QUIZZES_CALIFICACIONES.ARCHIVADO" => 0,
                "TBL_WEBINARS_CURSOS_QUIZZES_CALIFICACIONES.ID_QUIZZ" => $id_quiz,
                "ORDER" => ["TBL_WEBINARS_CURSOS_QUIZZES_CALIFICACIONES.FECHA_CREACION" => "DESC"]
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
                        "message" => "Se han obtenido las entregas del quiz correctamente",
                        "data" => $entregas_quiz,
                        "quiz_info" => $quiz_info,
                        "total_preguntas" => $total_preguntas_quiz,
                        "total_entregas" => count($entregas_quiz)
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
                                    "RUTA_SERVICIO" => "GET::/cursos/clases/entregas_by_quiz/",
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
}, $entidad."_entregas_by_quiz");

/*
 * endpoint: GET /webinars/cursos/clases/respuestas_usuario_quiz/
 * Obtiene las respuestas de un usuario específico en un quiz
 * params:  id_quiz, id_usuario
 * output:  objeto JSON con las respuestas del usuario
*/

$router->map('GET', "$entidad/cursos/clases/respuestas_usuario_quiz/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$respuestas_usuario, &$quiz_info, &$usuario_info, &$calificacion_info)
    {
        $id_quiz = $_REQUEST["id_quiz"];
        $id_usuario = $_REQUEST["id_usuario"];

        $quiz_info = $database->get("TBL_WEBINARS_CURSOS_QUIZZES", 
            ["ID", "NOMBRE", "DESCRIPCION"],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "ID" => $id_quiz
            ]
        );

        if(!$quiz_info)
        {
            $codigo_error = "ERR-000000010 | Quiz no encontrado";
            $mensaje_error = "No existe un quiz con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $usuario_info = $database->get("TBL_WEBINARS_USUARIOS", 
            ["ID", "NOMBRE", "APELLIDO", "EMAIL"],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID" => $id_usuario
            ]
        );

        if(!$usuario_info)
        {
            $codigo_error = "ERR-000000020 | Usuario no encontrado";
            $mensaje_error = "No existe un usuario con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $calificacion_info = $database->get("TBL_WEBINARS_CURSOS_QUIZZES_CALIFICACIONES",
            ["ID", "CALIFICACION", "COMENTARIOS", "FECHA_CREACION"],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_QUIZZ" => $id_quiz,
                "ID_USUARIO" => $id_usuario,
                "ARCHIVADO" => 0
            ]
        );

        $preguntas_quiz = $database->select("TBL_WEBINARS_CURSOS_QUIZZES_PREGUNTAS", "*",
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_QUIZZ" => $id_quiz,
                "ARCHIVADO" => 0,
            ]
        );

        $respuestas_completas = [];
        foreach($preguntas_quiz as $pregunta)
        {
            $opciones_respuesta = $database->select("TBL_WEBINARS_CURSOS_QUIZZES_RESPUESTAS", "*",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_PREGUNTA" => $pregunta["ID"],
                    "ARCHIVADO" => 0,
                    "ORDER" => ["ORDEN" => "ASC"]
                ]
            );

            $respuesta_correcta = $database->get("TBL_WEBINARS_CURSOS_QUIZZES_RESPUESTAS", "*",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_PREGUNTA" => $pregunta["ID"],
                    "CORRECTA" => 1,
                    "ARCHIVADO" => 0
                ]
            );

            $respuesta_usuario = $database->get("TBL_WEBINARS_CURSOS_QUIZZES_RESPUESTAS_USUARIOS", "*",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_USUARIO" => $id_usuario,
                    "ID_PREGUNTA" => $pregunta["ID"],
                    "ARCHIVADO" => 0
                ]
            );

            $respuestas_completas[] = [
                "pregunta" => $pregunta,
                "opciones" => $opciones_respuesta,
                "respuesta_usuario" => $respuesta_usuario,
                "respuesta_correcta" => $respuesta_correcta
            ];
        }

        $respuestas_usuario = $respuestas_completas;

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
                        "message" => "Se han obtenido las respuestas del usuario correctamente",
                        "data" => [
                            "respuestas" => $respuestas_usuario,
                            "quiz_info" => $quiz_info,
                            "usuario_info" => $usuario_info,
                            "calificacion_info" => $calificacion_info
                        ]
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
                                    "RUTA_SERVICIO" => "GET::/cursos/clases/respuestas_usuario_quiz/",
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
}, $entidad."_respuestas_usuario_quiz");

/*
 * endpoint: PUT /webinars/cursos/clases/actualizar_comentario_quiz/
 * Actualiza el comentario de una calificación de quiz
 * params:  id_quiz, id_usuario, comentarios, calificacion (opcional)
 * output:  objeto JSON con el resultado de la operación
*/

$router->map('PUT', "$entidad/cursos/clases/actualizar_comentario_quiz/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_data = file_get_contents("php://input");
    $data = json_decode($json_data, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$data, &$other_returns)
    {
        $id_quiz = $data["id_quiz"];
        $id_usuario = $data["id_usuario"];
        $comentarios = $data["comentarios"];
        $calificacion = isset($data["calificacion"]) ? $data["calificacion"] : null;

        $existe_calificacion = $database->has("TBL_WEBINARS_CURSOS_QUIZZES_CALIFICACIONES",
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_QUIZZ" => $id_quiz,
                "ID_USUARIO" => $id_usuario,
                "ARCHIVADO" => 0
            ]
        );

        $update_data = [
            "COMENTARIOS" => $comentarios,
            "USUARIO_ACTUALIZACION" => $USUARIO
        ];

        if($calificacion !== null)
        {
            $update_data["CALIFICACION"] = $calificacion;
        }

        if($existe_calificacion)
        {
            $data_update = $database->update("TBL_WEBINARS_CURSOS_QUIZZES_CALIFICACIONES",
                $update_data,
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_QUIZZ" => $id_quiz,
                    "ID_USUARIO" => $id_usuario,
                    "ARCHIVADO" => 0
                ]
            );
        }
        else
        {
            $insert_data = array_merge($update_data, [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_QUIZZ" => $id_quiz,
                "ID_USUARIO" => $id_usuario,
                "USUARIO_CREACION" => $USUARIO
            ]);

            $data_update = $database->insert("TBL_WEBINARS_CURSOS_QUIZZES_CALIFICACIONES", $insert_data);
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

        $other_returns["count"] = $data_update->rowCount();
        $other_returns["action"] = $existe_calificacion ? "updated" : "created";

		if(isset($data["correcciones_manuales"]) && is_array($data["correcciones_manuales"]))
		{
			foreach($data["correcciones_manuales"] as $correccion)
			{
				$database->update("TBL_WEBINARS_CURSOS_QUIZZES_RESPUESTAS_USUARIOS",
					[
						"ES_CORRECTA" => $correccion["es_correcta"],
						"FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
					],
					[
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_PREGUNTA" => $correccion["id_pregunta"],
						"ID_USUARIO" => $id_usuario,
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

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Comentario guardado correctamente!",
                        "message" => "Se ha guardado el comentario del quiz",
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
                                    "RUTA_SERVICIO" => "PUT::/cursos/clases/actualizar_comentario_quiz/",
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
                            "title" =>  "No se pudo guardar el comentario",
                            "message" => "No se pudo guardar el comentario <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudo guardar el comentario",
                            "message" => "No se pudo guardar el comentario. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_actualizar_comentario_quiz");
/** endpoint: GET private/tutorial/obtener_quizz_por_id/
 * params:  sku
 * output:  objeto JSON que describe un producto
 */
$router->map('GET', "$entidad/obtener_quizz_por_id/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$quiz)
    {
        $ide = $_REQUEST["ID"];

        $quiz = $database->get("TBL_WEBINARS_CURSOS_QUIZZES",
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
                        "data" => $quiz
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
                                    "RUTA_SERVICIO" => "GET::/obtener_quizz_por_id/",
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
}, $entidad."_obtener_quizz_por_id");
// =============== UPLOAD VIDEO PLANTILLA ====================

$router->map('POST', "$entidad/upload_video_plantilla/", function () {
    global $database, $INSTANCIA, $USUARIO, $global_repopath;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $global_repopath, &$other_returns)
    {
        $output_dir = $global_repopath . "/public/videos_plantillas";
        
        if (!file_exists($output_dir)) {
            mkdir($output_dir, 0755, true);
        }

        if (!isset($_FILES["video"])) {
            $codigo_error = "ERR-000000000 | Archivo no encontrado";
            $mensaje_error = "No se encontró el archivo de video en la petición";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $file = $_FILES["video"];

        if (!is_uploaded_file($file["tmp_name"])) {
            $codigo_error = "ERR-000000000 | Archivo no válido";
            $mensaje_error = "El archivo no fue subido correctamente al servidor temporal";
            $tipo_error = "VALIDACIÓN DE ARCHIVO";
            return false;
        }

        if (is_array($file["name"])) {
            $codigo_error = "ERR-000000000 | Múltiples archivos no permitidos";
            $mensaje_error = "Solo se puede subir un archivo de video a la vez";
            $tipo_error = "VALIDACIÓN DE ARCHIVO";
            return false;
        }

        if ($file["error"] !== UPLOAD_ERR_OK) {
            $codigo_error = "ERR-000000000 | Error en la subida";
            $mensaje_error = "Código de error: " . $file["error"];
            $tipo_error = "ERROR DE SUBIDA";
            return false;
        }

        $nombre_original = $file["name"];
        $ext_permitidas = ["mp4", "avi", "mov", "wmv", "flv", "webm", "mkv"];
        $extension = strtolower(pathinfo($nombre_original, PATHINFO_EXTENSION));

        if (!in_array($extension, $ext_permitidas)) {
            $codigo_error = "ERR-000000000 | Extensión no permitida";
            $mensaje_error = "Solo se permiten archivos de video: MP4, AVI, MOV, WMV, FLV, WEBM, MKV";
            $tipo_error = "VALIDACIÓN DE ARCHIVO";
            return false;
        }

        $peso_maximo = 100 * 1024 * 1024; // 100MB
        if ($file["size"] > $peso_maximo) {
            $codigo_error = "ERR-000000000 | Archivo demasiado grande";
            $mensaje_error = "El archivo no puede superar los 100MB";
            $tipo_error = "VALIDACIÓN DE ARCHIVO";
            return false;
        }

        $nombre_archivo = "video_" . md5(uniqid() . date("YmdHisu")) . "." . $extension;
        $ruta_destino = $output_dir . "/" . $nombre_archivo;

        if (file_exists($ruta_destino)) {
            $codigo_error = "ERR-000000000 | Conflicto de archivo";
            $mensaje_error = "El archivo ya existe. Intenta subirlo nuevamente";
            $tipo_error = "CONFLICTO DE ARCHIVO";
            return false;
        }

        if (!move_uploaded_file($file["tmp_name"], $ruta_destino)) {
            $codigo_error = "ERR-000000000 | Error al guardar archivo";
            $mensaje_error = "No se pudo guardar el archivo en el servidor";
            $tipo_error = "ERROR DE GUARDADO";
            return false;
        }

        $categoria = isset($_POST["categoria"]) ? $_POST["categoria"] : "general";
        $peso_formateado = formatear_peso_archivo($file["size"]);

        $datos_video = [
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVO" => $nombre_archivo,
            "NOMBRE_ARCHIVO" => $nombre_original,
            "PESO_ARCHIVO" => $peso_formateado,
            "CATEGORIA" => $categoria,
			"TIPO_ARCHIVO" => "VIDEO",
            "USUARIO_CREACION" => $USUARIO
        ];

        $resultado_insert = $database->insert("TBL_WEBINARS_PLANTILLAS_ARCHIVOS", $datos_video);

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BD-000000000 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $other_returns["id_video"] = $database->id();
        $other_returns["archivo"] = $nombre_archivo;
        $other_returns["nombre_original"] = $nombre_original;
        $other_returns["peso"] = $peso_formateado;
        $other_returns["categoria"] = $categoria;

        return true;
    }, true);

    if (!$mensaje_error) {
        $response = [
            "response" => "success",
            "title" => "¡Video subido correctamente!",
            "message" => "El video ha sido guardado exitosamente",
            "data" => $other_returns
        ];
    } else {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "POST::/upload_video_plantilla/",
                    "UBICACION_ARCHIVO" => "website.php",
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
                "title" => "No se pudo subir el video",
                "message" => "No se pudo subir el video <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
            ];
        } else {
            $response = [
                "response" => "error",
                "title" => "No se pudo subir el video",
                "message" => "No se pudo subir el video. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        }
    }

    print_r(json_encode($response));
}, $entidad . "_upload_video_plantilla");

// =============== SUBIR PLANTILLA DE IMAGEN ====================

$router->map('POST', "$entidad/upload_imagen_plantilla/", function () {
    global $database, $INSTANCIA, $USUARIO, $global_repopath;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $global_repopath, &$other_returns)
    {
        $output_dir = $global_repopath . "/public/imagenes_plantillas";
        
        if (!file_exists($output_dir)) {
            mkdir($output_dir, 0755, true);
        }

        if (!isset($_FILES["imagen"])) {
            $codigo_error = "ERR-000000000 | Archivo no encontrado";
            $mensaje_error = "No se encontró el archivo de imagen en la petición";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $file = $_FILES["imagen"];

        if (!is_uploaded_file($file["tmp_name"])) {
            $codigo_error = "ERR-000000000 | Archivo no válido";
            $mensaje_error = "El archivo no fue subido correctamente al servidor temporal";
            $tipo_error = "VALIDACIÓN DE ARCHIVO";
            return false;
        }

        if (is_array($file["name"])) {
            $codigo_error = "ERR-000000000 | Múltiples archivos no permitidos";
            $mensaje_error = "Solo se puede subir una imagen a la vez";
            $tipo_error = "VALIDACIÓN DE ARCHIVO";
            return false;
        }

        if ($file["error"] !== UPLOAD_ERR_OK) {
            $codigo_error = "ERR-000000000 | Error en la subida";
            $mensaje_error = "Código de error: " . $file["error"];
            $tipo_error = "ERROR DE SUBIDA";
            return false;
        }

        $nombre_original = $file["name"];
        $ext_permitidas = ["jpg", "jpeg", "png", "gif", "webp", "svg", "bmp"];
        $extension = strtolower(pathinfo($nombre_original, PATHINFO_EXTENSION));

        if (!in_array($extension, $ext_permitidas)) {
            $codigo_error = "ERR-000000000 | Extensión no permitida";
            $mensaje_error = "Solo se permiten archivos de imagen: JPG, JPEG, PNG, GIF, WEBP, SVG, BMP";
            $tipo_error = "VALIDACIÓN DE ARCHIVO";
            return false;
        }

        $peso_maximo = 10 * 1024 * 1024;
        if ($file["size"] > $peso_maximo) {
            $codigo_error = "ERR-000000000 | Archivo demasiado grande";
            $mensaje_error = "La imagen no puede superar los 10MB";
            $tipo_error = "VALIDACIÓN DE ARCHIVO";
            return false;
        }

        $nombre_archivo = "imagen_" . md5(uniqid() . date("YmdHisu")) . "." . $extension;
        $ruta_destino = $output_dir . "/" . $nombre_archivo;

        if (file_exists($ruta_destino)) {
            $codigo_error = "ERR-000000000 | Conflicto de archivo";
            $mensaje_error = "El archivo ya existe. Intenta subirlo nuevamente";
            $tipo_error = "CONFLICTO DE ARCHIVO";
            return false;
        }

        if (!move_uploaded_file($file["tmp_name"], $ruta_destino)) {
            $codigo_error = "ERR-000000000 | Error al guardar archivo";
            $mensaje_error = "No se pudo guardar el archivo en el servidor";
            $tipo_error = "ERROR DE GUARDADO";
            return false;
        }

        $categoria = isset($_POST["categoria"]) ? $_POST["categoria"] : "general";
        $peso_formateado = formatear_peso_archivo($file["size"]);

        $datos_imagen = [
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVO" => $nombre_archivo,
            "NOMBRE_ARCHIVO" => $nombre_original,
            "PESO_ARCHIVO" => $peso_formateado,
            "CATEGORIA" => $categoria,
            "TIPO_ARCHIVO" => "IMAGEN",
            "USUARIO_CREACION" => $USUARIO
        ];

        $resultado_insert = $database->insert("TBL_WEBINARS_PLANTILLAS_ARCHIVOS", $datos_imagen);

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BD-000000000 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $other_returns["id_imagen"] = $database->id();
        $other_returns["archivo"] = $nombre_archivo;
        $other_returns["nombre_original"] = $nombre_original;
        $other_returns["peso"] = $peso_formateado;
        $other_returns["categoria"] = $categoria;

        return true;
    }, true);

    if (!$mensaje_error) {
        $response = [
            "response" => "success",
            "title" => "¡Imagen subida correctamente!",
            "message" => "La imagen ha sido guardada exitosamente",
            "data" => $other_returns
        ];
    } else {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "POST::/upload_imagen_plantilla/",
                    "UBICACION_ARCHIVO" => "webinars.php",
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
                "title" => "No se pudo subir la imagen",
                "message" => "No se pudo subir la imagen <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
            ];
        } else {
            $response = [
                "response" => "error",
                "title" => "No se pudo subir la imagen",
                "message" => "No se pudo subir la imagen. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        }
    }

    print_r(json_encode($response));
}, $entidad . "_upload_imagen_plantilla");

// =============== OBTENER TODAS LAS PLANTILLAS ====================

$router->map('GET', "$entidad/plantillas_obtener_todas/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $tipo_archivo = isset($_REQUEST['tipo_archivo']) ? strtoupper(trim($_REQUEST['tipo_archivo'])) : 'VIDEO';

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$plantillas, $tipo_archivo)
    {
        if(!in_array($tipo_archivo, ['VIDEO', 'IMAGEN']))
        {
            $codigo_error = "ERR-000000000 | Tipo de archivo no válido";
            $mensaje_error = "El tipo de archivo debe ser VIDEO o IMAGEN";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $plantillas = $database->select("TBL_WEBINARS_PLANTILLAS_ARCHIVOS", "*",
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "TIPO_ARCHIVO" => $tipo_archivo,
                "ORDER" => ["FECHA_CREACION" => "DESC"]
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
            "title" => "¡Plantillas obtenidas correctamente!",
            "message" => "Se han obtenido las plantillas correctamente",
            "data" => $plantillas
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
                                    "RUTA_SERVICIO" => "GET::/plantillas_obtener_todas/",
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
                "title" =>  "No se pudo obtener las plantillas",
                "message" => "No se pudo obtener las plantillas <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
            ];
        }
        else
        {
            $response = [
                "response" => "error",
                "title" => "No se pudo obtener las plantillas",
                "message" => "No se pudo obtener las plantillas. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        }
    }

    print_r(json_encode($response));
}, $entidad . "_plantillas_obtener_todas");

// =============== GET VIDEOS PLANTILLA ====================

$router->map('GET', "$entidad/get_videos_plantilla/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$videos) {

        $videos = $database->select("TBL_WEBINARS_PLANTILLAS_ARCHIVOS", "*",
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "TIPO_ARCHIVO" => "VIDEO",
                "ORDER" => ["FECHA_CREACION" => "DESC"]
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
            "title" => "¡Videos obtenidos correctamente!",
            "message" => "Se han obtenido los videos correctamente",
            "data" => $videos
        ];
    } else {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "GET::/get_videos_plantilla/",
                    "UBICACION_ARCHIVO" => "website.php",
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
                "title" => "No se pudieron obtener los videos",
                "message" => "No se pudieron obtener los videos <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
            ];
        } else {
            $response = [
                "response" => "error",
                "title" => "No se pudieron obtener los videos",
                "message" => "No se pudieron obtener los videos. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        }
    }

    print_r(json_encode($response));
}, $entidad . "_get_videos_plantilla");

// =============== DELETE VIDEO PLANTILLA (SOLO ARCHIVADO LÓGICO) ====================
$router->map('DELETE', "$entidad/delete_video_plantilla/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $id_video = $_REQUEST["id"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id_video, &$other_returns) {
    
        $existe = $database->has("TBL_WEBINARS_PLANTILLAS_ARCHIVOS",
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "TIPO_ARCHIVO" => "VIDEO",
                "ID" => $id_video
            ]
        );

        if (!$existe) {
            $codigo_error = "ERR-000000000 | Video no encontrado";
            $mensaje_error = "No existe un video con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $video_info = $database->get("TBL_WEBINARS_PLANTILLAS_ARCHIVOS",
            ["ARCHIVO", "NOMBRE_ARCHIVO"],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "TIPO_ARCHIVO" => "VIDEO",
                "ID" => $id_video
            ]
        );

        $data_update = $database->update("TBL_WEBINARS_PLANTILLAS_ARCHIVOS",
            [
                "ARCHIVADO" => 1,
                "USUARIO_ACTUALIZACION" => $USUARIO
            ],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "TIPO_ARCHIVO" => "VIDEO",
                "ID" => $id_video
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
        $other_returns["video_info"] = $video_info;
        return true;
    }, true);

    if (!$mensaje_error) {
        $response = [
            "response" => "success",
            "title" => "¡Video archivado correctamente!",
            "message" => "Se ha archivado " . $other_returns["count"] . " video(s)",
            "data" => [
                "count" => $other_returns["count"],
                "video_info" => $other_returns["video_info"]
            ]
        ];
    } else {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "DELETE::/delete_video_plantilla/",
                    "UBICACION_ARCHIVO" => "webinars.php",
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
                "title" => "No se pudo archivar el video",
                "message" => "No se pudo archivar el video <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
            ];
        } else {
            $response = [
                "response" => "error",
                "title" => "No se pudo archivar el video",
                "message" => "No se pudo archivar el video. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        }
    }

    print_r(json_encode($response));
}, $entidad . "_delete_video_plantilla");

// =============== ELIMINAR PLANTILLA DE IMAGEN ====================

$router->map('DELETE', "$entidad/delete_imagen_plantilla/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $id_imagen = $_REQUEST["id"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id_imagen, &$other_returns) {
    
        $existe = $database->has("TBL_WEBINARS_PLANTILLAS_ARCHIVOS",
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "TIPO_ARCHIVO" => "IMAGEN",
                "ID" => $id_imagen
            ]
        );

        if (!$existe) {
            $codigo_error = "ERR-000000000 | Imagen no encontrada";
            $mensaje_error = "No existe una imagen con este ID o no está vinculada con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $imagen_info = $database->get("TBL_WEBINARS_PLANTILLAS_ARCHIVOS",
            ["ARCHIVO", "NOMBRE_ARCHIVO"],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "TIPO_ARCHIVO" => "IMAGEN",
                "ID" => $id_imagen
            ]
        );

        $data_update = $database->update("TBL_WEBINARS_PLANTILLAS_ARCHIVOS",
            [
                "ARCHIVADO" => 1,
                "USUARIO_ACTUALIZACION" => $USUARIO
            ],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "TIPO_ARCHIVO" => "IMAGEN",
                "ID" => $id_imagen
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
        $other_returns["imagen_info"] = $imagen_info;
        return true;
    }, true);

    if (!$mensaje_error) {
        $response = [
            "response" => "success",
            "title" => "¡Imagen archivada correctamente!",
            "message" => "Se ha archivado " . $other_returns["count"] . " imagen(es)",
            "data" => [
                "count" => $other_returns["count"],
                "imagen_info" => $other_returns["imagen_info"]
            ]
        ];
    } else {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "DELETE::/delete_imagen_plantilla/",
                    "UBICACION_ARCHIVO" => "webinars.php",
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
                "title" => "No se pudo archivar la imagen",
                "message" => "No se pudo archivar la imagen <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
            ];
        } else {
            $response = [
                "response" => "error",
                "title" => "No se pudo archivar la imagen",
                "message" => "No se pudo archivar la imagen. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        }
    }

    print_r(json_encode($response));
}, $entidad . "_delete_imagen_plantilla");


// Función auxiliar para formatear el peso del archivo
function formatear_peso_archivo($bytes) {
    $unidades = ['B', 'KB', 'MB', 'GB'];
    $bytes = max($bytes, 0);
    $potencia = floor(($bytes ? log($bytes) : 0) / log(1024));
    $potencia = min($potencia, count($unidades) - 1);
    $bytes /= pow(1024, $potencia);
    return round($bytes, 2) . ' ' . $unidades[$potencia];
}


/*
 * endpoint: GET /webinars/get_webinar_usuarios/
 * Obtiene usuarios filtrados por webinars con lógica AND/NOT
 * params:  webinars_incluidos, webinars_excluidos
 * output:  objeto JSON con listado de usuarios
*/
// =================== GET WEBINAR USUARIOS ====================
$router->map('GET', "$entidad/get_webinar_usuarios/", function() {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $usuarios = [];

    $webinars_incluidos = isset($_REQUEST['webinars_incluidos']) ? (array)$_REQUEST['webinars_incluidos'] : [];
	$webinars_excluidos = isset($_REQUEST['webinars_excluidos']) ? (array)$_REQUEST['webinars_excluidos'] : [];
	$incluidos_todos = isset($_REQUEST['incluidos_todos']) ? filter_var($_REQUEST['incluidos_todos'], FILTER_VALIDATE_BOOLEAN) : true;

    $tiene_incluidos = is_array($webinars_incluidos) && count($webinars_incluidos) > 0;
    $tiene_excluidos = is_array($webinars_excluidos) && count($webinars_excluidos) > 0;

    if (!$tiene_incluidos && !$tiene_excluidos) {
        echo json_encode([
            "response" => "info",
            "title" => "Sin filtros seleccionados",
            "message" => "Por favor selecciona al menos un filtro (webinars incluidos o excluidos) para obtener los datos",
            "data" => [],
            "total" => 0
        ]);
        return;
    }

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, &$usuarios, $INSTANCIA, $webinars_incluidos, $webinars_excluidos,$tiene_incluidos,$tiene_excluidos, $incluidos_todos) {
        $params = [':instancia' => $INSTANCIA];

        $sql = "
            SELECT
                TBL_WEBINARS_USUARIOS.ID AS ID_ALUMNO,
                TBL_WEBINARS_USUARIOS.NOMBRE,
                TBL_WEBINARS_USUARIOS.APELLIDO,
                TBL_WEBINARS_USUARIOS.EMAIL,
                TBL_WEBINARS_USUARIOS.TELEFONO,
				TBL_WEBINARS_USUARIOS.FECHA_CREACION,
                COUNT(DISTINCT TBL_WEBINARS_CURSOS.ID) AS TOTAL_CURSADOS
            FROM TBL_WEBINARS_PAGO
            INNER JOIN TBL_WEBINARS_USUARIOS
              ON TBL_WEBINARS_PAGO.ID_USUARIO = TBL_WEBINARS_USUARIOS.ID
            INNER JOIN TBL_WEBINARS_CURSOS_DETALLES
              ON TBL_WEBINARS_PAGO.ID_WEBINAR = TBL_WEBINARS_CURSOS_DETALLES.ID
            INNER JOIN TBL_WEBINARS_CURSOS
              ON TBL_WEBINARS_CURSOS_DETALLES.ID_WEBINAR = TBL_WEBINARS_CURSOS.ID
            WHERE
              TBL_WEBINARS_PAGO.STATUS = 'pagada'
              AND TBL_WEBINARS_PAGO.ID_INSTANCIA = :instancia
        ";

        if ($tiene_incluidos) {
            $placeholders_inc = [];
            foreach ($webinars_incluidos as $i => $id) {
                $key = ":inc_$i";
                $placeholders_inc[] = $key;
                $params[$key] = $id;
            }
            $sql .= " AND TBL_WEBINARS_CURSOS.ID IN (" . implode(',', $placeholders_inc) . ")";
        }

        if ($tiene_excluidos) {
            $placeholders_exc = [];
            foreach ($webinars_excluidos as $i => $id) {
                $key = ":exc_$i";
                $placeholders_exc[] = $key;
                $params[$key] = $id;
            }
            $sql .= "
              AND TBL_WEBINARS_USUARIOS.ID NOT IN (
                SELECT DISTINCT TBL_WEBINARS_PAGO.ID_USUARIO
                FROM TBL_WEBINARS_PAGO
                INNER JOIN TBL_WEBINARS_CURSOS_DETALLES
                  ON TBL_WEBINARS_PAGO.ID_WEBINAR = TBL_WEBINARS_CURSOS_DETALLES.ID
                INNER JOIN TBL_WEBINARS_CURSOS
                  ON TBL_WEBINARS_CURSOS_DETALLES.ID_WEBINAR = TBL_WEBINARS_CURSOS.ID
                WHERE
                  TBL_WEBINARS_PAGO.STATUS = 'pagada'
                  AND TBL_WEBINARS_PAGO.ID_INSTANCIA = :instancia
                  AND TBL_WEBINARS_CURSOS.ID IN (" . implode(',', $placeholders_exc) . ")
              )
            ";
        }

        $sql .= "
            GROUP BY
              TBL_WEBINARS_USUARIOS.ID,
              TBL_WEBINARS_USUARIOS.NOMBRE,
              TBL_WEBINARS_USUARIOS.APELLIDO,
              TBL_WEBINARS_USUARIOS.EMAIL,
              TBL_WEBINARS_USUARIOS.TELEFONO,
			  TBL_WEBINARS_USUARIOS.FECHA_CREACION
        ";

        if ($tiene_incluidos && $incluidos_todos) {
            $sql .= "
              HAVING COUNT(DISTINCT TBL_WEBINARS_CURSOS.ID) = " . count($webinars_incluidos);
        }

        $sql .= " ORDER BY TBL_WEBINARS_USUARIOS.NOMBRE";

        $stmt = $database->pdo->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }

        $stmt->execute();
        $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
        $response = [
            "response" => "success",
            "title" => "¡Datos obtenidos correctamente!",
            "message" => "Se han obtenido los usuarios correctamente.",
            "data" => $usuarios,
            "total" => count($usuarios)
        ];
    } else {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
                "ID_INSTANCIA" => $INSTANCIA,
                "TIPO" => $tipo_error,
                "CODIGO" => $codigo_error,
                "DESCRIPCION" => $mensaje_error,
                "RUTA_SERVICIO" => "GET::/get_webinar_usuarios/",
                "UBICACION_ARCHIVO" => "webinars.php",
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
                "title" => "No se pudo obtener la información",
                "message" => "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento:</u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
            ];
        } else {
            $response = [
                "response" => "error",
                "title" => "Error al obtener los datos",
                "message" => "Error en la consulta. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b>"
            ];
        }
    }

    print_r(json_encode($response));
}, $entidad . "_get_webinar_usuarios");

// =================== ASIGNAR CUPÓN A PAGO ====================

$router->map('POST', "$entidad/asignar_cupon/", function() {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    $nuevo_total = null;
    $cupon_json = null;
    $response_sent = false;
    $id_pago = null;
    $id_cupon = null;

    $input_str = file_get_contents('php://input');

    $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, &$nuevo_total, &$cupon_json, &$response_sent, &$id_pago, &$id_cupon, $input_str, $INSTANCIA, $USUARIO)
    {
        $data = json_decode($input_str, true);

        if(json_last_error() !== JSON_ERROR_NONE)
        {
            $response = [
                            "response" => "error",
                            "title" => "Error en el formato JSON",
                            "message" => "El cuerpo enviado no es JSON válido",
            ];
            print_r(json_encode($response));
            $response_sent = true;
            return false;
        }

        $id_pago  = isset($data["id_pago"]) ? intval($data["id_pago"]) : null;
        $id_cupon = isset($data["id_cupon"]) ? intval($data["id_cupon"]) : null;

        if(!$id_pago)
        {
            $codigo_error = "BDC-000200";
            $mensaje_error = "El parámetro id_pago es requerido.";
            $tipo_error = "VALIDACIÓN PARAMETROS";
            return false;
        }

        // QUITAR CUPÓN
        if(!$id_cupon)
        {
            $database->update("TBL_WEBINARS_PAGO",
                                [
                                    "CUPON" => null,
                                    "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s"),
                                    "USUARIO_ACTUALIZACION" => $USUARIO,
                                ],
                                [
                                    "ID" => $id_pago,
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ARCHIVADO" => 0,
                                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDC-000201 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "UPDATE SQL (CUPON NULL)";
                return false;
            }

            return true;
        }

        $cupon = $database->get("TBL_WEBINARS_CUPONES",
                                [
                                    "CUPON", 
                                    "TIPO", 
                                    "VALOR",
                                ],
                                [
                                    "ID" => $id_cupon,
                                    "ID_INSTANCIA" => $INSTANCIA,
                                ]
        );

        if(!$cupon)
        {
            $codigo_error = "BDC-000210";
            $mensaje_error = "Cupón no válido o inactivo";
            $tipo_error = "VALIDACIÓN";
            return false;
        }

        $pago = $database->get("TBL_WEBINARS_PAGO",
                                [
                                    "TOTAL",
                                ],
                                [
                                    "ID" => $id_pago,
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ARCHIVADO" => 0,
                                ]
        );

        if(!$pago)
        {
            $codigo_error = "BDC-000211";
            $mensaje_error = "Pago no encontrado";
            $tipo_error = "VALIDACIÓN";
            return false;
        }

        $total = floatval($pago["TOTAL"]);

        switch ($cupon["TIPO"])
        {
            case "porcentaje":
                $descuento = $total * (floatval($cupon["VALOR"]) / 100);
                $nuevo_total = $total - $descuento;
                break;

            case "monto":
                $nuevo_total = $total - floatval($cupon["VALOR"]);
                break;

            default:
                $codigo_error = "BDC-000212";
                $mensaje_error = "Tipo de cupón inválido";
                $tipo_error = "VALIDACIÓN";
                return false;
        }

        if($nuevo_total < 0)
        {
            $nuevo_total = 0;
        }

        $cupon_json = json_encode([
                                    "CUPON" => $cupon["CUPON"],
                                    "TIPO"  => $cupon["TIPO"],
                                    "VALOR" => $cupon["VALOR"],
        ]);

        $database->update("TBL_WEBINARS_PAGO",
                            [
                                "CUPON" => $cupon_json,
                                "TOTAL" => $nuevo_total,
                                "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s"),
                                "USUARIO_ACTUALIZACION" => $USUARIO,
                            ],
                            [
                                "ID" => $id_pago,
                                "ID_INSTANCIA" => $INSTANCIA,
                                "ARCHIVADO" => 0,
                            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDC-000213 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "UPDATE SQL";
            return false;
        }

        return true;

    }, true);
    if(!$response_sent)
    {
        if(!$mensaje_error)
        {
            // ARMAR DATA COMO LO PIDE LA API
            if(!$id_cupon)
            {
                $objeto = [
                    "mensaje" => "Cupón removido correctamente del pago."
                ];
            }
            else
            {
                $objeto = [
                    "mensaje"     => "Cupón aplicado correctamente.",
                    "nuevo_total" => $nuevo_total
                ];
            }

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
                                        "RUTA_SERVICIO" => "POST::/asignar_cupon/",
                                        "UBICACION_ARCHIVO" => "kubotix-webinars.php",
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
                                "message" => "No se pudo obtener la información <br><br> 
                                              <b> Contacte a su administrador o soporte y facilite el 
                                              <u>número de seguimiento: </u> 
                                              <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "No se pudo obtener la información",
                                "message" => "No se pudo obtener la información. 
                                              <br> CODIGO: <b>".$codigo_error."</b> 
                                              <br>Mensaje: <b>".$mensaje_error."</b>
                                              <br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                            ];
            }
        } 

        print_r(json_encode($response));     
    }

}, $entidad . "_asignar_cupon");

$router->map('POST', "$entidad/usuarios/generar_zip_encuestas_flat/", function() {
    global $database, $INSTANCIA, $USUARIO, $global_repopath;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    $response_sent = false;
    
    // Variables específicas para el ZIP
    $zip_path_final = null;
    $zip_filename_final = null;

    // Aumentar límites para este proceso pesado
    ini_set('memory_limit', '4G');
    ini_set('max_execution_time', 1200);
    set_time_limit(1200);

    $input_str = file_get_contents('php://input');

    $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, &$response_sent, &$zip_path_final, &$zip_filename_final, $input_str, $INSTANCIA, $USUARIO, $global_repopath)
    {
        $data = json_decode($input_str, true);

        if(json_last_error() !== JSON_ERROR_NONE)
        {
            $response = [
                            "response" => "error",
                            "title" => "Error en el formato JSON",
                            "message" => "El cuerpo enviado no es JSON válido",
            ];
            print_r(json_encode($response));
            $response_sent = true;
            return false;
        }

        $cupon = $data["cupon"] ?? null;
        $archivos_pdf = $data["archivos_pdf"] ?? [];

        // VALIDACIÓN DE PARÁMETROS
        if(!$cupon)
        {
            $codigo_error = "ZIP-000100";
            $mensaje_error = "El parámetro 'cupon' es requerido.";
            $tipo_error = "VALIDACIÓN PARAMETROS";
            return false;
        }

        // VERIFICAR EXTENSIÓN ZIP
        if (!class_exists('ZipArchive')) {
            $codigo_error = "ZIP-000101";
            $mensaje_error = "La extensión ZipArchive no está disponible en el servidor.";
            $tipo_error = "CONFIGURACIÓN SERVIDOR";
            return false;
        }

        // PREPARAR DIRECTORIOS Y NOMBRES
        $zip = new ZipArchive();
        $clean_cupon = preg_replace('/[^a-zA-Z0-9_\-]/', '', $cupon);
        $zip_filename_local = "encuestas_" . $clean_cupon . "_" . date('Y-m-d_H-i-s') . ".zip";
        
        $temp_dir = $global_repopath . "/temp/";
        
        // Crear directorio temporal si no existe
        if (!file_exists($temp_dir)) {
            if(!mkdir($temp_dir, 0755, true)){
                $codigo_error = "ZIP-000102";
                $mensaje_error = "No se pudo crear el directorio temporal.";
                $tipo_error = "FILESYSTEM";
                return false;
            }
        }

        $zip_path_local = $temp_dir . $zip_filename_local;

        // ABRIR ZIP
        $result = $zip->open($zip_path_local, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        if ($result !== TRUE) {
            $codigo_error = "ZIP-000103 | Code: " . $result;
            $mensaje_error = "No se pudo crear el archivo ZIP.";
            $tipo_error = "CREACION ARCHIVO";
            return false;
        }

        $hay_contenido = false;
        $temp_pdf_dir = $global_repopath . "/temp/zip_" . $clean_cupon . "/";

        // PROCESAR PDFS
        foreach ($archivos_pdf as $archivo_pdf) {
            $pdf_filename = $archivo_pdf['filename'] ?? '';
            $pdf_path = $temp_pdf_dir . $pdf_filename;
            $id_usuario = $archivo_pdf['id_usuario'] ?? null;

            // Obtener nombre formateado del usuario
            $user_name = "usuario_" . ($id_usuario ?? "sinid");
            if ($id_usuario) {
                $user = $database->get("TBL_WEBINARS_USUARIOS", ["NOMBRE", "APELLIDO"], ["ID" => $id_usuario]);
                if ($user) {
                    $user_name = trim(($user["NOMBRE"] ?? '') . ' ' . ($user["APELLIDO"] ?? ''));
                }
            }

            // Sanitizar nombre para el archivo dentro del ZIP
            $user_name_sanitized = preg_replace('/[^a-zA-Z0-9_\-\. ]/', '', $user_name);
            $user_name_sanitized = trim($user_name_sanitized) ?: "usuario_{$id_usuario}";
            $zip_internal_name = $id_usuario . "_" . str_replace(' ', '_', $user_name_sanitized) . ".pdf";

            // Agregar al ZIP si existe
            if (file_exists($pdf_path) && is_readable($pdf_path)) {
                if($zip->addFile($pdf_path, $zip_internal_name)){
                    $hay_contenido = true;
                }
            }
        }

        // VALIDAR CONTENIDO
        if (!$hay_contenido) {
            $zip->close();
            if (file_exists($zip_path_local)) unlink($zip_path_local);
            
            $codigo_error = "ZIP-000104";
            $mensaje_error = "No se encontraron archivos PDF válidos para generar el ZIP.";
            $tipo_error = "CONTENIDO VACÍO";
            return false;
        }

        // CERRAR ZIP
        if (!$zip->close()) {
            $codigo_error = "ZIP-000105";
            $mensaje_error = "Error al finalizar la escritura del archivo ZIP.";
            $tipo_error = "IO ERROR";
            return false;
        }

        if (!file_exists($zip_path_local) || filesize($zip_path_local) == 0) {
            $codigo_error = "ZIP-000106";
            $mensaje_error = "El archivo ZIP generado está vacío o corrupto.";
            $tipo_error = "VERIFICACIÓN";
            return false;
        }

        // LIMPIEZA DE ARCHIVOS PDF TEMPORALES (Éxito)
        foreach ($archivos_pdf as $archivo_pdf) {
            $p_path = $temp_pdf_dir . ($archivo_pdf['filename'] ?? '');
            if (file_exists($p_path)) @unlink($p_path);
        }
        if (is_dir($temp_pdf_dir)) @rmdir($temp_pdf_dir);

        // ASIGNAR VARIABLES DE SALIDA
        $zip_path_final = $zip_path_local;
        $zip_filename_final = $zip_filename_local;

        return true;

    }, true);


    if(!$response_sent)
    {
        if(!$mensaje_error && $zip_path_final)
        {
            // =================== ÉXITO: DESCARGAR ARCHIVO ====================
            // Limpiamos buffer de salida para no corromper el binario
            if (ob_get_level()) ob_end_clean();

            header('Content-Type: application/zip');
            header('Content-Disposition: attachment; filename="' . $zip_filename_final . '"');
            header('Content-Length: ' . filesize($zip_path_final));
            header('Cache-Control: no-cache, must-revalidate');
            header('Expires: 0');
            header('Pragma: public');

            readfile($zip_path_final);

            // Borrar el ZIP generado después de enviarlo
            if (file_exists($zip_path_final)) {
                @unlink($zip_path_final);
            }
            
            exit; // Detener ejecución aquí
        }
        else
        {
            // =================== ERROR: REGISTRAR Y RESPONDER JSON ====================
            
            // Si el error ocurrió dentro del catch o validación, aseguramos que el mensaje no esté vacío
            if(empty($mensaje_error)) {
                $mensaje_error = "Error desconocido al procesar el ZIP.";
                $codigo_error = "ZIP-UNKNOWN";
                $tipo_error = "FATAL";
            }

            $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
            {
                $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "TIPO" => $tipo_error,
                                        "CODIGO" => $codigo_error,
                                        "DESCRIPCION" => $mensaje_error,
                                        "RUTA_SERVICIO" => "POST::/usuarios/generar_zip_encuestas_flat/",
                                        "UBICACION_ARCHIVO" => "kubotix-webinars.php", // Ajusta si el nombre del archivo es diferente
                                        "USUARIO_INCIDENCIA" => $USUARIO
                                    ]
                );

                $error_info = $database->error();
                if ($error_info[2])
                {
                    // Si falla el log, actualizamos mensaje para el return
                    $codigo_error .= " | LOG_FAIL: " . $error_info[1];
                    return false;
                }

                $id_error = $database->id();
                return true;
            },true);

            if($respuesta_log_errores)
            {
                $response = [
                                "response" => "error",
                                "title" =>  "No se pudo generar el archivo ZIP",
                                "message" => "Ocurrió un error durante el proceso. <br><br> 
                                              <b> Contacte a su administrador o soporte y facilite el 
                                              <u>número de seguimiento: </u> 
                                              <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "No se pudo generar el archivo ZIP",
                                "message" => "Ocurrió un error crítico. 
                                              <br> CODIGO: <b>".$codigo_error."</b> 
                                              <br>Mensaje: <b>".$mensaje_error."</b>
                                              <br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                            ];
            }
            
            print_r(json_encode($response));
        }
    }

}, $entidad . "_generar_zip_encuestas_flat");


// =================== GET RESUMEN SEGUIMIENTO WEBINAR ====================
$router->map('GET', "$entidad/seguimiento/resumen/", function() {
    global $database, $INSTANCIA, $USUARIO;

    header('Content-Type: application/json; charset=utf-8');

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $id_error = null;
    $data = null;

    $id_webinar = isset($_GET["id"]) ? trim($_GET["id"]) : null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$data, $id_webinar)
    {
        if(!$id_webinar)
        {
            $codigo_error = "NDC-WEB-0001";
            $mensaje_error = "Debe proporcionar el ID del webinar.";
            $tipo_error = "VALIDACION";
            return false;
        }

        if(!is_numeric($id_webinar))
        {
            $codigo_error = "NDC-WEB-0002";
            $mensaje_error = "El ID del webinar no es válido.";
            $tipo_error = "VALIDACION";
            return false;
        }

        $data = $database->get("TBL_WEBINARS_CURSOS",
													[
														"ID",
														"IMAGEN",
														"NOMBRE",
														"DESCRIPCION_CORTA",
														"DESCRIPCION_LARGA",
														"LINK_WHATSAPP"
													],
													[
														"AND" => [
																	"ID" => $id_webinar,
																	"ID_INSTANCIA" => $INSTANCIA,
																	"ARCHIVADO" => 0
																]
													]
							);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDC-WEB-0003 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(!$data)
        {
            $codigo_error = "NDC-WEB-0004";
            $mensaje_error = "No se encontró el webinar solicitado.";
            $tipo_error = "VALIDACION";
            return false;
        }

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
						"response" => "success",
						"title" => "¡Datos obtenidos correctamente!",
						"message" => "Se ha obtenido el resumen del webinar correctamente.",
						"data" => $data
					];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
																[
																	"ID_INSTANCIA" => $INSTANCIA,
																	"TIPO" => $tipo_error,
																	"CODIGO" => $codigo_error,
																	"DESCRIPCION" => $mensaje_error,
																	"RUTA_SERVICIO" => "GET::/webinar/resumen/seguimiento/",
																	"UBICACION_ARCHIVO" => "webinar.php",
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
        }, true);

        if ($respuesta_log_errores)
        {
            $response = [
							"response" => "error",
							"title" => "No se pudo obtener la información",
							"message" => "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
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

    print_r(json_encode($response));
}, $entidad . "_webinar_seguimiento_resumen");

// =================== GET SEGUIMIENTO USUARIOS POR FECHAS ====================
$router->map('GET', "$entidad/seguimiento/usuarios_por_fechas/", function () {
    global $database, $INSTANCIA, $USUARIO;

    header('Content-Type: application/json; charset=utf-8');

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $data = null;

    $id_webinar = isset($_GET['id_webinar']) ? trim($_GET['id_webinar']) : null;
    $id_webinar_fecha = isset($_GET['id_webinar_fecha']) ? trim($_GET['id_webinar_fecha']) : null;

    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 20;

    if ($page <= 0) $page = 1;
    if ($limit <= 0) $limit = 20;
    if ($limit > 200) $limit = 200;

    $offset = ($page - 1) * $limit;

    $formatear_fecha_corta = function ($fecha_datetime)
	{
        if (!$fecha_datetime) return null;

        $ts = strtotime($fecha_datetime);
        if (!$ts) return null;

        $dia = (int)date('j', $ts);
        $mes = (int)date('n', $ts);

        $meses = [
					1 => 'enero', 2 => 'febrero', 3 => 'marzo', 4 => 'abril',
					5 => 'mayo', 6 => 'junio', 7 => 'julio', 8 => 'agosto',
					9 => 'septiembre', 10 => 'octubre', 11 => 'noviembre', 12 => 'diciembre'
				];

        $nombre_mes = isset($meses[$mes]) ? $meses[$mes] : '';
        return $dia . ' ' . $nombre_mes;
    };

    $respuesta = $database->action(function ($database) use ( &$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$data, $id_webinar, $id_webinar_fecha, $page, $limit, $offset, $formatear_fecha_corta ) {

		if(!$id_webinar || !ctype_digit((string)$id_webinar))
		{
            $codigo_error = 'NDC-WEB-0201';
            $mensaje_error = 'Parámetro requerido inválido: id_webinar.';
            $tipo_error = 'VALIDACION';
            return false;
        }

        if($id_webinar_fecha !== null && $id_webinar_fecha !== '' && !ctype_digit((string)$id_webinar_fecha))
		{
            $codigo_error = 'NDC-WEB-0202';
            $mensaje_error = 'Parámetro inválido: id_webinar_fecha.';
            $tipo_error = 'VALIDACION';
            return false;
        }


        $where_fechas = [
							"TBL_WEBINARS_CURSOS_DETALLES.ID_INSTANCIA" => $INSTANCIA,
							"TBL_WEBINARS_CURSOS_DETALLES.ID_WEBINAR" => (int)$id_webinar,
							"GROUP" => "TBL_WEBINARS_CURSOS_DETALLES.ID",
							"ORDER" => [
											"TBL_WEBINARS_CURSOS_DETALLES.FECHA_INICIO" => "ASC"
										]
						];

        if($id_webinar_fecha !== null && $id_webinar_fecha !== '')
		{
            $where_fechas["TBL_WEBINARS_CURSOS_DETALLES.ID"] = (int)$id_webinar_fecha;
        }

        $rows_fechas = $database->select("TBL_WEBINARS_CURSOS_DETALLES", [
																			"[>]TBL_WEBINARS_PAGO" => [
																											"ID" => "ID_WEBINAR"
																										]
																		],
																		[
																			"TBL_WEBINARS_CURSOS_DETALLES.ID(id_webinar_fecha)",
																			"TBL_WEBINARS_CURSOS_DETALLES.FECHA_INICIO(fecha_inicio)",
																			"TBL_WEBINARS_CURSOS_DETALLES.FECHA_FINAL(fecha_fin)",
																			"total_inscritos" => $database->raw("COUNT(TBL_WEBINARS_PAGO.ID)")
																		],
										$where_fechas);

        $error_info = $database->error();
        if($error_info[2])
		{
            $codigo_error = "BDC-WEB-0203 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(!is_array($rows_fechas) || count($rows_fechas) <= 0)
		{
            $data = [
						"id_webinar" => (int)$id_webinar,
						"page" => (int)$page,
						"limit" => (int)$limit,
						"total_general" => 0,
						"fechas" => [],
						"server_time" => date('Y-m-d H:i:s')
					];
            return true;
        }

        $total_general = 0;
        $fechas = [];

        foreach ($rows_fechas as $f)
		{
            $id_fecha = isset($f['id_webinar_fecha']) ? (int)$f['id_webinar_fecha'] : null;
            $total_fecha = isset($f['total_inscritos']) ? (int)$f['total_inscritos'] : 0;

            $total_general += $total_fecha;

			$rows_usuarios = $database->select("TBL_WEBINARS_PAGO", [
																		"[>]TBL_WEBINARS_USUARIOS" => [
																										"ID_USUARIO" => "ID"
																									]
																	],
																	[
																		"TBL_WEBINARS_PAGO.ID(id_pago)",
																		"TBL_WEBINARS_PAGO.FECHA_CREACION(fecha_creacion)",
																		"TBL_WEBINARS_USUARIOS.NOMBRE(nombre)",
																		"TBL_WEBINARS_USUARIOS.APELLIDO(apellido)",
																		"TBL_WEBINARS_USUARIOS.EMAIL(email)",
																		"TBL_WEBINARS_USUARIOS.TELEFONO(telefono)"
																	],
																	[
																		"TBL_WEBINARS_PAGO.ID_WEBINAR" => $id_fecha,
																		"ORDER" => [
																					"TBL_WEBINARS_PAGO.FECHA_CREACION" => "DESC",
																					"TBL_WEBINARS_PAGO.ID" => "DESC"
																				],
																		"LIMIT" => [$offset, $limit]
																	]
												);

            $error_info = $database->error();
            if($error_info[2])
			{
                $codigo_error = "BDC-WEB-0204 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $usuarios = [];
            if(is_array($rows_usuarios))
			{
                foreach ($rows_usuarios as $u)
				{
                    $nombre_completo = trim(($u['nombre'] ?? '') . ' ' . ($u['apellido'] ?? ''));
                    $usuarios[] = [
										"nombre" => $nombre_completo !== '' ? $nombre_completo : null,
										"email" => $u['email'] ?? null,
										"telefono" => $u['telefono'] ?? null,
										"fecha_inscripcion" => $formatear_fecha_corta($u['fecha_creacion'] ?? null),
										"fecha_inscripcion_raw" => $u['fecha_creacion'] ?? null
									];
                }
            }

            $total_pages = $limit > 0 ? (int)ceil($total_fecha / $limit) : 1;

            $fechas[] = [
							"id_webinar_fecha" => $id_fecha,
							"fecha_inicio" => $f['fecha_inicio'] ?? null,
							"fecha_fin" => $f['fecha_fin'] ?? null,
							"total_inscritos" => $total_fecha,
							"page" => (int)$page,
							"limit" => (int)$limit,
							"total_pages" => $total_pages,
							"usuarios" => $usuarios
						];
        }

        $data = [
					"id_webinar" => (int)$id_webinar,
					"page" => (int)$page,
					"limit" => (int)$limit,
					"total_general" => (int)$total_general,
					"fechas" => $fechas,
					"server_time" => date('Y-m-d H:i:s')
				];

        return true;
    }, true);

    if (!$mensaje_error)
	{
        $response = [
						"response" => "success",
						"title" => "¡Datos obtenidos correctamente!",
						"message" => "Se han obtenido los usuarios inscritos por fecha con paginación.",
						"data" => $data
					];
    }
	else
	{
        $id_error = null;

        $respuesta_log_errores = $database->action(function ($database) use ( &$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
																	"ID_INSTANCIA" => $INSTANCIA,
																	"TIPO" => $tipo_error,
																	"CODIGO" => $codigo_error,
																	"DESCRIPCION" => $mensaje_error,
																	"RUTA_SERVICIO" => "GET::/webinars/seguimiento/usuarios_por_fechas/",
																	"UBICACION_ARCHIVO" => "webinars_seguimiento.php",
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
        }, true);

        if($respuesta_log_errores)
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

    print_r(json_encode($response));
}, $entidad . "_webinars_seguimiento_usuarios_por_fechas");

// =================== DESCARGAR CSV INVITADOS ====================
$router->map('GET', "$entidad/seguimiento/descargar_invitados_csv/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $id_webinar = isset($_GET['id_webinar']) ? trim($_GET['id_webinar']) : null;
    $id_webinar_fecha = isset($_GET['id_webinar_fecha']) ? trim($_GET['id_webinar_fecha']) : null;

    $csv_filename = null;
    $csv_content = null;

    $normalizar_filename = function ($texto)
	{
        $texto = (string)$texto;
        $texto = trim($texto);
        if ($texto === '') return 'sin_nombre';

        $texto = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $texto);
        $texto = preg_replace('/[^A-Za-z0-9\-_ ]+/', '', $texto);
        $texto = preg_replace('/\s+/', '_', $texto);
        $texto = trim($texto, '_');

        return $texto !== '' ? strtolower($texto) : 'sin_nombre';
    };

    $formatear_fecha_es_larga = function ($fecha_datetime)
	{
        if (!$fecha_datetime) return null;

        $ts = strtotime($fecha_datetime);
        if (!$ts) return null;

        $dia = (int)date('j', $ts);
        $mes = (int)date('n', $ts);
        $anio = (int)date('Y', $ts);

        $meses = [
					1 => 'enero', 2 => 'febrero', 3 => 'marzo', 4 => 'abril',
					5 => 'mayo', 6 => 'junio', 7 => 'julio', 8 => 'agosto',
					9 => 'septiembre', 10 => 'octubre', 11 => 'noviembre', 12 => 'diciembre'
				];

        $nombre_mes = isset($meses[$mes]) ? $meses[$mes] : '';
        if ($nombre_mes === '') return null;

        return $dia . ' de ' . $nombre_mes . ' del ' . $anio;
    };

    $formatear_rango_filename = function ($fecha_inicio, $fecha_fin)
	{
        if (!$fecha_inicio && !$fecha_fin) return 'sin_fecha';

        $ts_i = $fecha_inicio ? strtotime($fecha_inicio) : null;
        $ts_f = $fecha_fin ? strtotime($fecha_fin) : null;

        if (!$ts_i && !$ts_f) return 'sin_fecha';

        $meses = [
					1 => 'enero', 2 => 'febrero', 3 => 'marzo', 4 => 'abril',
					5 => 'mayo', 6 => 'junio', 7 => 'julio', 8 => 'agosto',
					9 => 'septiembre', 10 => 'octubre', 11 => 'noviembre', 12 => 'diciembre'
				];

        if ($ts_i)
        {
            $anio = (int)date('Y', $ts_i);
            $dia_i = (int)date('j', $ts_i);
            $mes_i = (int)date('n', $ts_i);
            $mes_i_txt = isset($meses[$mes_i]) ? $meses[$mes_i] : '';
        }
        else
        {
            $anio = $ts_f ? (int)date('Y', $ts_f) : null;
            $dia_i = null;
            $mes_i_txt = '';
        }

        if ($ts_f)
        {
            $dia_f = (int)date('j', $ts_f);
            $mes_f = (int)date('n', $ts_f);
            $mes_f_txt = isset($meses[$mes_f]) ? $meses[$mes_f] : '';
        }
        else
        {
            $dia_f = null;
            $mes_f_txt = '';
        }

        if ($anio && $dia_i && $mes_i_txt && $dia_f && $mes_f_txt)
        {
            return $anio . ' ' . $dia_i . ' de ' . $mes_i_txt . ' - ' . $dia_f . ' de ' . $mes_f_txt;
        }

        if ($anio && $dia_i && $mes_i_txt && (!$ts_f))
        {
            return $anio . ' ' . $dia_i . ' de ' . $mes_i_txt;
        }

        if ($anio && $dia_f && $mes_f_txt && (!$ts_i))
        {
            return $anio . ' ' . $dia_f . ' de ' . $mes_f_txt;
        }

        return 'sin_fecha';
    };

    $respuesta = $database->action(function ($database) use ( &$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id_webinar, $id_webinar_fecha, &$csv_filename, &$csv_content, $normalizar_filename, $formatear_fecha_es_larga, $formatear_rango_filename) {
        if (!$id_webinar || !ctype_digit((string)$id_webinar))
        {
            $codigo_error = 'NDC-WEB-CSV-0101';
            $mensaje_error = 'Parámetro requerido inválido: id_webinar.';
            $tipo_error = 'VALIDACION';
            return false;
        }

        if ($id_webinar_fecha !== null && $id_webinar_fecha !== '' && !ctype_digit((string)$id_webinar_fecha))
        {
            $codigo_error = 'NDC-WEB-CSV-0102';
            $mensaje_error = 'Parámetro inválido: id_webinar_fecha.';
            $tipo_error = 'VALIDACION';
            return false;
        }

        $webinar_nombre = $database->get("TBL_WEBINARS_CURSOS", "NOMBRE", [
																			"ID_INSTANCIA" => $INSTANCIA,
																			"ID" => (int)$id_webinar
																		]
										);

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDC-WEB-CSV-0103 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $webinar_nombre = is_string($webinar_nombre) ? trim($webinar_nombre) : '';
        if ($webinar_nombre === '')
        {
            $webinar_nombre = 'Webinar';
        }

        $webinar_nombre_filename = $normalizar_filename($webinar_nombre);

        $where_fechas = [
							"ID_INSTANCIA" => $INSTANCIA,
							"ID_WEBINAR" => (int)$id_webinar,
							"ORDER" => [
											"FECHA_INICIO" => "ASC"
										]
						];

        if ($id_webinar_fecha !== null && $id_webinar_fecha !== '')
        {
            $where_fechas["ID"] = (int)$id_webinar_fecha;
        }

        $rows_fechas = $database->select("TBL_WEBINARS_CURSOS_DETALLES", [
																			"ID(id_webinar_fecha)",
																			"FECHA_INICIO(fecha_inicio)",
																			"FECHA_FINAL(fecha_fin)"
																		], 
										$where_fechas);

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDC-WEB-CSV-0104 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $map_fechas = [];
        $ids_fechas = [];

        if (is_array($rows_fechas))
        {
            foreach ($rows_fechas as $f)
            {
                $id_fecha = isset($f["id_webinar_fecha"]) ? (int)$f["id_webinar_fecha"] : null;
                if (!$id_fecha) continue;

                $map_fechas[$id_fecha] = [
											"fecha_inicio" => $f["fecha_inicio"] ?? null,
											"fecha_fin" => $f["fecha_fin"] ?? null
										];

                $ids_fechas[] = $id_fecha;
            }
        }

        $headers = ["NOMBRE", "EMAIL", "TELÉFONO", "FECHA_INSCRIPCION"];

        if (count($ids_fechas) <= 0)
        {
            $csv_filename = "webinar_" . $webinar_nombre_filename . "_todas_las_fechas_invitados.csv";
            $csv = $webinar_nombre . "\n" . implode(",", $headers) . "\n";
            $csv_content = $csv;
            return true;
        }

        $rows_usuarios = $database->select("TBL_WEBINARS_PAGO", [
																	"[>]TBL_WEBINARS_USUARIOS" => [
																									"ID_USUARIO" => "ID"
																								]
																],
																[
																	"TBL_WEBINARS_PAGO.ID_WEBINAR(id_webinar_fecha)",
																	"TBL_WEBINARS_PAGO.FECHA_CREACION(fecha_creacion)",
																	"TBL_WEBINARS_USUARIOS.NOMBRE(nombre)",
																	"TBL_WEBINARS_USUARIOS.APELLIDO(apellido)",
																	"TBL_WEBINARS_USUARIOS.EMAIL(email)",
																	"TBL_WEBINARS_USUARIOS.TELEFONO(telefono)"
																],
																[
																	"TBL_WEBINARS_PAGO.ID_WEBINAR" => $ids_fechas,
																	"ORDER" => [
																					"TBL_WEBINARS_PAGO.ID_WEBINAR" => "ASC",
																					"TBL_WEBINARS_PAGO.FECHA_CREACION" => "ASC",
																					"TBL_WEBINARS_PAGO.ID" => "ASC"
																				]
																]
											);

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDC-WEB-CSV-0105 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $usuarios_por_fecha = [];
        if (is_array($rows_usuarios))
        {
            foreach ($rows_usuarios as $u)
            {
                $id_fecha = isset($u["id_webinar_fecha"]) ? (int)$u["id_webinar_fecha"] : null;
                if (!$id_fecha) continue;

                if (!isset($usuarios_por_fecha[$id_fecha]))
                {
                    $usuarios_por_fecha[$id_fecha] = [];
                }

                $nombre_completo = trim(($u["nombre"] ?? '') . ' ' . ($u["apellido"] ?? ''));

                $fecha_formateada = '';
                if(!empty($u["fecha_creacion"]))
                {
                    $timestamp = strtotime($u["fecha_creacion"]);
                    if($timestamp !== false)
                    {
                        $fecha_formateada = date('d/m/Y H:i:s', $timestamp);
                    }
                    else
                    {
                        $fecha_formateada = $u["fecha_creacion"];
                    }
                }
                
                if($fecha_formateada !== '')
                {
                    $fecha_formateada = ' ' . $fecha_formateada;
                }

                $telefono_formateado = '';
                if(!empty($u["telefono"]))
                {
                    $telefono_formateado = "\xE2\x80\x8B" . trim($u["telefono"]);
                }

                $usuarios_por_fecha[$id_fecha][] = [
														"nombre" => $nombre_completo !== '' ? $nombre_completo : '',
														"email" => $u["email"] ?? '',
														"telefono" => $telefono_formateado,
														"fecha_inscripcion" => $fecha_formateada
													];
            }
        }

        // 5) Construir CSV con secciones y encabezados
        $csv = $webinar_nombre . "\n";

        $escape_csv = function ($val, $forzar_texto = false) {
            $val = $val !== null ? (string)$val : '';
            
            if($forzar_texto && $val !== '')
            {
                $val = '"' . str_replace('"', '""', $val) . '"';
                return $val;
            }
            
            $val = str_replace('"', '""', $val);

            if (strpos($val, ',') !== false || strpos($val, "\n") !== false || strpos($val, "\r") !== false)
            {
                $val = '"' . $val . '"';
            }

            return $val;
        };

        // Caso: fecha concreta (sin secciones repetidas)
        if ($id_webinar_fecha !== null && $id_webinar_fecha !== '')
        {
            $id_fecha = (int)$id_webinar_fecha;

            $fi = $map_fechas[$id_fecha]["fecha_inicio"] ?? null;
            $ff = $map_fechas[$id_fecha]["fecha_fin"] ?? null;

            $fi_txt = $formatear_fecha_es_larga($fi) ?: '—';
            $ff_txt = $formatear_fecha_es_larga($ff) ?: $fi_txt;

            $csv .= "Invitados del webinar con fecha " . $fi_txt . " al " . $ff_txt . "\n";
            $csv .= implode(",", $headers) . "\n";

            $rows = isset($usuarios_por_fecha[$id_fecha]) ? $usuarios_por_fecha[$id_fecha] : [];
            foreach ($rows as $r)
            {
                $csv .= $escape_csv($r["nombre"]) . ","
                    . $escape_csv($r["email"]) . ","
                    . $escape_csv($r["telefono"]) . ","
                    . $escape_csv($r["fecha_inscripcion"]) . "\n";
            }

            $rango_filename = $formatear_rango_filename($fi, $ff);
            $rango_filename = $normalizar_filename($rango_filename);

            $csv_filename = "webinar_" . $webinar_nombre_filename . "_fecha_" . $rango_filename . "_invitados.csv";
            $csv_content = $csv;
            return true;
        }

        foreach ($ids_fechas as $id_fecha)
        {
            $fi = $map_fechas[$id_fecha]["fecha_inicio"] ?? null;
            $ff = $map_fechas[$id_fecha]["fecha_fin"] ?? null;

            $fi_txt = $formatear_fecha_es_larga($fi) ?: '—';
            $ff_txt = $formatear_fecha_es_larga($ff) ?: $fi_txt;

            $csv .= "Invitados del webinar con fecha " . $fi_txt . " al " . $ff_txt . "\n";
            $csv .= implode(",", $headers) . "\n";

            $rows = isset($usuarios_por_fecha[$id_fecha]) ? $usuarios_por_fecha[$id_fecha] : [];
            foreach ($rows as $r)
            {
                $csv .= $escape_csv($r["nombre"]) . ","
                    . $escape_csv($r["email"]) . ","
                    . $escape_csv($r["telefono"]) . ","
                    . $escape_csv($r["fecha_inscripcion"]) . "\n";
            }

            $csv .= "\n";
        }

        $csv_filename = "webinar_" . $webinar_nombre_filename . "_todas_las_fechas_invitados.csv";
        $csv_content = $csv;

        return true;
    }, true);

    if ($mensaje_error)
    {
        $id_error = null;

        $respuesta_log_errores = $database->action(function ($database) use ( &$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO ) {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
																	"ID_INSTANCIA" => $INSTANCIA,
																	"TIPO" => $tipo_error,
																	"CODIGO" => $codigo_error,
																	"DESCRIPCION" => $mensaje_error,
																	"RUTA_SERVICIO" => "GET::/webinars/seguimiento/descargar_invitados_csv/",
																	"UBICACION_ARCHIVO" => "webinars_seguimiento.php",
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

        header('Content-Type: application/json; charset=utf-8');

        if ($respuesta_log_errores)
        {
            $response = [
							"response" => "error",
							"title" => "No se pudo generar el CSV",
							"message" => "No se pudo generar el CSV <br><br> <b>Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
						];
        }
        else
        {
            $response = [
							"response" => "error",
							"title" => "No se pudo generar el CSV",
							"message" => "No se pudo generar el CSV. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
						];
        }

        print_r(json_encode($response));
        return;
    }

    if (ob_get_level())
    {
        ob_end_clean();
    }

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $csv_filename . '"');
    header('Pragma: no-cache');
    header('Expires: 0');

    $bom = "\xEF\xBB\xBF";
    echo $bom . $csv_content;
    exit;
}, $entidad . "_webinars_seguimiento_descargar_invitados_csv");

// =================== GET RESUMEN INSCRIPCIONES POR FECHA ====================
$router->map('GET', "$entidad/seguimiento/resumen_por_fecha_incripciones/", function () {
    global $database, $INSTANCIA, $USUARIO;

    header('Content-Type: application/json; charset=utf-8');

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $data = null;

    $id_webinar = isset($_GET['id_webinar']) ? trim($_GET['id_webinar']) : null;

    $respuesta = $database->action(function ($database) use ( &$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$data, $id_webinar ) {
        if (!$id_webinar || !ctype_digit((string)$id_webinar)) {
            $codigo_error = 'NDC-WEB-0001';
            $mensaje_error = 'Parámetro requerido inválido: id_webinar.';
            $tipo_error = 'VALIDACION';
            return false;
        }

		$rows = $database->select("TBL_WEBINARS_CURSOS_DETALLES", [
																		"[>]TBL_WEBINARS_PAGO (p)" => [
																										"ID" => "ID_WEBINAR"
																									]
																	],
																	[
																		"TBL_WEBINARS_CURSOS_DETALLES.ID(id_webinar_fecha)",
																		"TBL_WEBINARS_CURSOS_DETALLES.FECHA_INICIO(fecha_inicio)",
																		"TBL_WEBINARS_CURSOS_DETALLES.FECHA_FINAL(fecha_fin)",
																		"total_inscritos" => $database->raw("COUNT(p.ID)")
																	],
																	[
																		"TBL_WEBINARS_CURSOS_DETALLES.ID_INSTANCIA" => $INSTANCIA,
																		"TBL_WEBINARS_CURSOS_DETALLES.ID_WEBINAR" => (int)$id_webinar,
																		"GROUP" => "TBL_WEBINARS_CURSOS_DETALLES.ID",
																		"ORDER" => [
																						"TBL_WEBINARS_CURSOS_DETALLES.FECHA_INICIO" => "DESC"
																					]
																	]
									);

        $error_info = $database->error();
        if ($error_info[2])
		{
            $codigo_error = "BDC-WEB-0002 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $total_general = 0;
        $fechas = [];

        if (is_array($rows))
		{
            foreach ($rows as $r)
			{
                $total = isset($r['total_inscritos']) ? (int)$r['total_inscritos'] : 0;
                $total_general += $total;

                $fechas[] = [
								"id_webinar_fecha" => isset($r['id_webinar_fecha']) ? (int)$r['id_webinar_fecha'] : null,
								"fecha_inicio" => $r['fecha_inicio'] ?? null,
								"fecha_fin" => $r['fecha_fin'] ?? null,
								"total_inscritos" => $total
							];
            }
        }

        $data = [
					"id_webinar" => (int)$id_webinar,
					"total_general" => $total_general,
					"fechas" => $fechas,
					"server_time" => date('Y-m-d H:i:s')
				];

        return true;
    }, true);

    if(!$mensaje_error)
	{
        $response = [
						"response" => "success",
						"title" => "¡Datos obtenidos correctamente!",
						"message" => "Se han obtenido los totales de inscritos por fecha y el total general.",
						"data" => $data
					];
    }
	else
	{
        $id_error = null;

        $respuesta_log_errores = $database->action(function ($database) use ( &$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
																		"ID_INSTANCIA" => $INSTANCIA,
																		"TIPO" => $tipo_error,
																		"CODIGO" => $codigo_error,
																		"DESCRIPCION" => $mensaje_error,
																		"RUTA_SERVICIO" => "GET::/webinars/inscripciones/resumen_por_fecha/",
																		"UBICACION_ARCHIVO" => "webinars_inscripciones.php",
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

        if($respuesta_log_errores)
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

    print_r(json_encode($response));
}, $entidad . "_webinars_inscripciones_resumen_por_fecha");


?>
