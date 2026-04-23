<?php

// =============== RUTA DE SERVICIOS ================== 

use function PHPSTORM_META\map;

$entidad = "public/webinars";

$router->map('GET', "$entidad/cursos_by_categoria/", function(){
	global $database, $INSTANCIA, $USUARIO;

	$codigo_error = null;
	$mensaje_error = null;
	$tipo_error = null;

	$respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$cursos)
	{
		// if(!isset($_REQUEST["cat"]) || $_REQUEST["cat"] == "")
		// {
		// 	$codigo_error = "ERR-000000000 | Falta parámetro cat";
		// 	$mensaje_error = "El endpoint requiere el parámetro cat para obtener los cursos";
		// 	$tipo_error = "VALIDACIÓN DE PARÁMETROS";
		// 	return false;
		// }

		$cursos = $database->select("TBL_WEBINARS_CURSOS", "*",
									[
										"ID_INSTANCIA" => $INSTANCIA,
										"ID_CATEGORIA" => $_REQUEST["cat"],
										"ACTIVO" => 1,
										"ARCHIVADO" => 0,
										"ES_PRIVADO" => 0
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

		foreach ($cursos as $key => $curso)
		{
			$cursos[$key]["PORCENTAJE_DESCUENTO"] = null;
			
			$comprar_fecha_vencida = isset($curso["COMPRA_FECHA_VENCIDA"]) ? (int)$curso["COMPRA_FECHA_VENCIDA"] : 0;
			
			$condiciones_fecha_futura = [
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_WEBINAR" => $curso["ID"],
				"ELIMINADO" => 0,
				"FECHA_INICIO[>=]" => date("Y-m-d"),
				"ORDER" => ["FECHA_INICIO" => "ASC"]
			];
			
			$proxima_fecha = $database->get(
				"TBL_WEBINARS_CURSOS_DETALLES",
				["FECHA_INICIO", "HORA_INICIO", "COSTO", "ID", "PORCENTAJE_DESCUENTO"],
				$condiciones_fecha_futura
			);

			$error_info = $database->error();
			if($error_info[2])
			{
			   $codigo_error = "BD-000000000 | ".$error_info[1];
			   $mensaje_error = $error_info[2];
			   $tipo_error = "CONSULTA SQL";
			   return false;
			}

			if (!$proxima_fecha && $comprar_fecha_vencida == 1)
			{
				$condiciones_fecha_vencida = [
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_WEBINAR" => $curso["ID"],
					"ELIMINADO" => 0,
					"FECHA_INICIO[<]" => date("Y-m-d"),
					"ORDER" => ["FECHA_INICIO" => "DESC"]
				];
				
				$proxima_fecha = $database->get(
					"TBL_WEBINARS_CURSOS_DETALLES",
					["FECHA_INICIO", "HORA_INICIO", "COSTO", "ID", "PORCENTAJE_DESCUENTO"],
					$condiciones_fecha_vencida
				);

				$error_info = $database->error();
				if($error_info[2])
				{
				   $codigo_error = "BD-000000000 | ".$error_info[1];
				   $mensaje_error = $error_info[2];
				   $tipo_error = "CONSULTA SQL";
				   return false;
				}
			}

			if ($proxima_fecha)
			{
				$cursos[$key]["PROXIMA_FECHA"] = $proxima_fecha["FECHA_INICIO"];
				$cursos[$key]["PROXIMA_HORA"] = $proxima_fecha["HORA_INICIO"];
				$cursos[$key]["COSTO"] = $proxima_fecha["COSTO"];
				$cursos[$key]["ID_FECHA"] = $proxima_fecha["ID"];
				$cursos[$key]["PORCENTAJE_DESCUENTO"] = $proxima_fecha["PORCENTAJE_DESCUENTO"];
			}
			else
			{
				$cursos[$key]["PROXIMA_FECHA"] = null;
				$cursos[$key]["PROXIMA_HORA"] = null;
				$cursos[$key]["ID_FECHA"] = null;

				$ultimo_precio = $database->get(
					"TBL_WEBINARS_CURSOS_DETALLES",
					["COSTO", "PORCENTAJE_DESCUENTO"],
					[
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_WEBINAR" => $curso["ID"],
						"ELIMINADO" => 0,
						"ORDER" => ["FECHA_INICIO" => "DESC"]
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

				if ($ultimo_precio && $ultimo_precio["COSTO"] !== null && $ultimo_precio["COSTO"] !== "0.00")
				{
					$cursos[$key]["COSTO"] = $ultimo_precio["COSTO"];
					$cursos[$key]["PRECIO_NO_DISPONIBLE"] = false;
					$cursos[$key]["PORCENTAJE_DESCUENTO"] = $ultimo_precio["PORCENTAJE_DESCUENTO"];
				}
				else
				{
					$cursos[$key]["COSTO"] = null;
					$cursos[$key]["PRECIO_NO_DISPONIBLE"] = true;
				}
			}

			$costo_valor = isset($cursos[$key]["COSTO"]) ? (float)$cursos[$key]["COSTO"] : 0;
			$porcentaje_descuento_valor = isset($cursos[$key]["PORCENTAJE_DESCUENTO"]) ? (float)$cursos[$key]["PORCENTAJE_DESCUENTO"] : 0;
			$precio_original_valor = null;

			if(isset($cursos[$key]["PRECIO_ORIGINAL"]) && $cursos[$key]["PRECIO_ORIGINAL"] !== null && $cursos[$key]["PRECIO_ORIGINAL"] !== "")
			{
				$precio_original_valor = (float)$cursos[$key]["PRECIO_ORIGINAL"];
			}
			elseif($porcentaje_descuento_valor > 0 && $costo_valor > 0)
			{
				$denominador = 1 - ($porcentaje_descuento_valor / 100);
				if($denominador > 0)
				{
					$precio_original_valor = $costo_valor / $denominador;
				}
			}

			if($precio_original_valor !== null && $precio_original_valor > 0)
			{
				$cursos[$key]["PRECIO_ORIGINAL"] = number_format($precio_original_valor, 2, '.', '');
			}
			else
			{
				$cursos[$key]["PRECIO_ORIGINAL"] = null;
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
						"data" => $cursos
					];
	}
	else
	{
		$respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
		{
			$database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
								[
									"ID_INSTANCIA" => $INSTANCIA,
									"TIPO" => $tipo_error,
									"CODIGO" => $codigo_error,
									"DESCRIPCION" => $mensaje_error,
									"RUTA_SERVICIO" => "GET::/cursos_by_categoria/",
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
}, $entidad."_cursos_by_categoria");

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

// ================ GET SINGLE WEBINAR BY PERMALINK OR ID ================= 
	$get_webinars_webinar = new GetByDBOperation("TBL_WEBINARS_CURSOS");
	$get_webinars_webinar->columns = ["ID","ID_INSTANCIA", "IMAGEN", "NOMBRE","ID_CATEGORIA", "DESCRIPCION_CORTA", "DESCRIPCION_LARGA", "QUE_APRENDERAS", "DURACION", "PARA_QUIEN", "PORQUE_TOMARLO","REQUISITOS", "FECHA_ACTUALIZACION","LINK_VIDEO","FORMULARIO_CUSTOM","BROCHURE_PDF", "MODALIDAD_ASISTENCIA", "PLAZOS","HORARIO","PAGO_USD","PAGO_MXN","PLAZO_USD_UNO","PLAZO_MXN_UNO","PLAZO_USD_DOS","PLAZO_MXN_DOS", "FECHA_INICIO", "FECHA_FIN", "FECHA_BIENVENIDA", "DIAS_DE_CLASE", "DOCENTE", "VIDEO", "LINK_WHATSAPP"];

	$get_webinars_webinar->where = ["ID_INSTANCIA"=>$INSTANCIA, "ARCHIVADO" => 0];
	if (is_numeric($_REQUEST["permalink"])) { // Si es "int" buscamos por ID
		//$get_webinars_webinar->where = ["ID" => $_REQUEST["permalink"], "ID_INSTANCIA" => $INSTANCIA];
		$get_webinars_webinar->where = ["ID" => $_REQUEST["permalink"], "ID_INSTANCIA" => $INSTANCIA, "ES_PRIVADO" => 0];
	}
	else { // Por ahora no sirve éste caso hasta que tengamos permalinks
		//$get_webinars_webinar->where = ["PERMALINK" => $_REQUEST["permalink"], "ID_INSTANCIA" => $INSTANCIA];
		$get_webinars_webinar->where = ["PERMALINK" => $_REQUEST["permalink"], "ID_INSTANCIA" => $INSTANCIA, "ES_PRIVADO" => 0];
	}
	$router->map( 'GET', "$entidad/webinar/", function(){
		global $get_webinars_webinar, $database, $INSTANCIA;
		$response = $get_webinars_webinar->execute();
		if($response["response"] == "success"){
			$id = $response["data"]["ID"];
			$response["data"]["ICONOS"] = $database->select("TBL_WEBINARS_CURSO_ICONOS", ["NOMBRE","IMAGEN","DESCRIPCION"], ["ID_INSTANCIA" => $INSTANCIA, "ID_CURSO"=>$id, "NOMBRE[!]" => ["BENEFICIOS", "TESTIMONIOS", "PREGUNTAS"], "ACTIVO" => 1]);
			$response["data"]["BENEFICIOS"] = $database->select("TBL_WEBINARS_CURSO_ICONOS", ["IMAGEN","DESCRIPCION"], ["ID_INSTANCIA" => $INSTANCIA, "ID_CURSO"=>$id, "NOMBRE" => "BENEFICIOS", "ACTIVO" => 1]);
			$response["data"]["TESTIMONIOS"] = $database->select("TBL_WEBINARS_CURSO_ICONOS", ["IMAGEN","DESCRIPCION"], ["ID_INSTANCIA" => $INSTANCIA, "ID_CURSO"=>$id, "NOMBRE" => "TESTIMONIOS", "ACTIVO" => 1]);
			$response["data"]["PREGUNTAS"] = $database->select("TBL_WEBINARS_CURSO_ICONOS", ["ID","PREGUNTA","RESPUESTA"], ["ID_INSTANCIA" => $INSTANCIA, "ID_CURSO"=>$id, "NOMBRE" => "PREGUNTAS", "ACTIVO" => 1]);
			$response["data"]["TEMARIO"] = $database->select("TBL_WEBINARS_CURSO_TEMAS", ["NOMBRE","DESCRIPCION","ORDEN"], ["AND"=>["ID_INSTANCIA" => $INSTANCIA, "ID_CURSO"=>$id], "ACTIVO" => 1, "ORDER"=>["ORDEN"=>"ASC"]]);
			$response["data"]["INSTRUCTORES"] = $database->select("TBL_WEBINARS_CURSO_PROFESORES", ["FOTO","NOMBRE","TITULO_PROFESIONAL","DESCRIPCION"], ["ID_INSTANCIA" => $INSTANCIA, "ID_CURSO"=>$id, "ARCHIVADO" => 0, "ORDER"=>"ORDEN"]);
			$response["data"]["COSTOS"] = $database->select("TBL_WEBINARS_CURSOS_DETALLES", ["COSTO"], ["ID_INSTANCIA" =>$INSTANCIA, "ID_WEBINAR"=>$id]);
			$detalle_precio = $database->get("TBL_WEBINARS_CURSOS_DETALLES", ["COSTO", "PORCENTAJE_DESCUENTO"], ["ID_INSTANCIA" =>$INSTANCIA, "ID_WEBINAR"=>$id, "FECHA_INICIO[>=]" => date("Y-m-d"), "ELIMINADO" => 0]);
			if(!$detalle_precio){
				$detalle_precio = $database->get("TBL_WEBINARS_CURSOS_DETALLES", ["COSTO", "PORCENTAJE_DESCUENTO"], ["ID_INSTANCIA" =>$INSTANCIA, "ID_WEBINAR"=>$id]);
			}
			if($detalle_precio){
				$response["data"]["COSTO"] = ["COSTO" => $detalle_precio["COSTO"]];
				$response["data"]["PORCENTAJE_DESCUENTO"] = $detalle_preccio_porcentaje = $detalle_precio["PORCENTAJE_DESCUENTO"];
				$costo_valor = (float)$detalle_precio["COSTO"];
				$porcentaje_valor = (float)$detalle_preccio_porcentaje;
				$precio_original_valor = null;
				if($porcentaje_valor > 0 && $costo_valor > 0 && $porcentaje_valor < 100)
				{
					$denominador = 1 - ($porcentaje_valor / 100);
					if($denominador > 0)
					{
						$precio_original_valor = $costo_valor / $denominador;
					}
				}
				if($precio_original_valor !== null)
				{
					$response["data"]["PRECIO_ORIGINAL"] = number_format($precio_original_valor, 2, '.', '');
				}
				else
				{
					$response["data"]["PRECIO_ORIGINAL"] = null;
				}
			}else{
				$response["data"]["COSTO"] = null;
				$response["data"]["PORCENTAJE_DESCUENTO"] = null;
				$response["data"]["PRECIO_ORIGINAL"] = null;
			}
			$response["data"]["PROXIMA_FECHA"]= $database->select("TBL_WEBINARS_CURSOS_DETALLES", ["FECHA_INICIO"], ["ID_INSTANCIA" =>$INSTANCIA, "ID_WEBINAR"=>$id, "FECHA_INICIO[>=]" => date("Y-m-d"), "ELIMINADO" => 0]);
		}
		print_r(json_encode($response));
	}, $entidad."_get_webinars_webinar");

// ================ GET ALL DETALLES CURSOS PARA UN USUARIO =================
	$router->map( 'GET', "$entidad/cursos/usuario/", function(){
		global $database, $INSTANCIA;
		$response 	= 	array("response"=>"success");
		$data = $database->select(
			"TBL_WEBINARS_PAGO",
			[
				"[><]TBL_WEBINARS_CURSOS_DETALLES" => ["ID_WEBINAR" => "ID"],
				"[><]TBL_WEBINARS_CURSOS" => ["TBL_WEBINARS_CURSOS_DETALLES.ID_WEBINAR" => "ID"],
				"[>]TBL_WEBINARS_CATEGORIAS" => ["TBL_WEBINARS_CURSOS.ID_CATEGORIA" => "ID"]
			],
			[
				"TBL_WEBINARS_CURSOS.ID",
				"TBL_WEBINARS_CURSOS.NOMBRE",
				"TBL_WEBINARS_CURSOS.ID_CATEGORIA",
				"TBL_WEBINARS_CATEGORIAS.NOMBRE(CATEGORIA)",
				"TBL_WEBINARS_CURSOS_DETALLES.DESCRIPCION",
				"TBL_WEBINARS_CURSOS_DETALLES.FECHA_INICIO",
				"TBL_WEBINARS_CURSOS_DETALLES.FECHA_FINAL",
				"TBL_WEBINARS_CURSOS.IMAGEN",
				"TBL_WEBINARS_CURSOS.PERMALINK",
				"TBL_WEBINARS_CURSOS_DETALLES.ID (ID_FECHA)",
				"TBL_WEBINARS_CURSOS.ETIQUETAS"
			],
			[
				"AND"=>[
					"TBL_WEBINARS_PAGO.ID_USUARIO"=>$_REQUEST["id"],
					"TBL_WEBINARS_PAGO.ID_INSTANCIA" => $INSTANCIA,
					"TBL_WEBINARS_PAGO.ARCHIVADO" => 0,
					"STATUS" => ["pagada", "pagado"],
					"TBL_WEBINARS_CURSOS_DETALLES.ELIMINADO" => 0,
				],
				"ORDER" => ["TBL_WEBINARS_CURSOS_DETALLES.FECHA_FINAL" => "DESC"]		
			]
		);
		$cursos=[];
		foreach ($data as $key => $value) {
			if(!in_array($value[ID], $cursos)){
				$recursos = $database->select(
					"TBL_WEBINARS_CURSO_RECURSOS",
					["ID", "NOMBRE", "DESCRIPCION", "ARCHIVO", "LINK"],
					[
						"ACTIVO" => 1,
						"ID_FECHA" => $value[ID_FECHA],
						"ARCHIVADO" => 0
					]
				);
				array_push(
					$cursos,
					[
						"ID"=>$value[ID],
						"NOMBRE"=>$value[NOMBRE],
						"DESCRIPCION"=>$value[DESCRIPCION],
						"CATEGORIA"=>$value[CATEGORIA],
						"FECHA_INICIO"=>$value[FECHA_INICIO],
						"FECHA_FINAL"=>$value[FECHA_FINAL],
						"ID_FECHA" => $value[ID_FECHA],
						"IMAGEN"=>$value[IMAGEN],
						"PERMALINK"=>$value[PERMALINK],
						"RECURSOS"=>$recursos,
						"ETIQUETAS"=>$value[ETIQUETAS]
					]
				);
			}
		}
		$response["data"] = $cursos;
		$response["last"] = $database->last();
		print_r(json_encode($response));
	}, $entidad."_get_webinars_cursos_usuario");

// ================ GET ALL RECOMENDACIONES WEBINARS PARA UN USUARIO =================
$router->map( 'GET', "$entidad/cursos_reco/usuario/", function(){
	global $database, $INSTANCIA;
	$response 	= 	array("response"=>"success");
		$data = $database->select(
			"TBL_WEBINARS_CURSOS",
			[
				"TBL_WEBINARS_CURSOS.ID",
				"TBL_WEBINARS_CURSOS.NOMBRE",
				"TBL_WEBINARS_CURSOS.IMAGEN",
				"TBL_WEBINARS_CURSOS.PERMALINK",
				"TBL_WEBINARS_CURSOS.ETIQUETAS",
				"TBL_WEBINARS_CURSOS.DESCRIPCION_CORTA"
			],
			[
				"AND"=>[
					"TBL_WEBINARS_CURSOS.ID_INSTANCIA" => $INSTANCIA,
					"TBL_WEBINARS_CURSOS.ACTIVO" => 1,
					"TBL_WEBINARS_CURSOS.ETIQUETAS[~]"=>[$_REQUEST["etiquetaWeb1"],$_REQUEST["etiquetaWeb2"],$_REQUEST["etiquetaWeb3"],$_REQUEST["etiquetaWeb4"]],
					"TBL_WEBINARS_CURSOS.ID[!]"=>[$_REQUEST['idWeb1'],$_REQUEST['idWeb2'],$_REQUEST['idWeb3'],$_REQUEST['idWeb4']]
				]
			]
		);
		$cursosReco=[];
		foreach ($data as $key => $value) {
			if(!in_array($value[ID], $cursosReco)){
				$recursos = $database->select(
					"TBL_WEBINARS_CURSO_RECURSOS",
					["ID", "NOMBRE", "DESCRIPCION", "ARCHIVO", "LINK"],
					[
						"ACTIVO" => 1,
						"ID_FECHA" => $value[ID_FECHA],
					]
				);
				array_push(
					$cursosReco,
					[
						"ID"=>$value[ID],
						"NOMBRE"=>$value[NOMBRE],
						"IMAGEN"=>$value[IMAGEN],
						"PERMALINK"=>$value[PERMALINK],
						"ETIQUETAS"=>$value[ETIQUETAS],
						"DESCRIPCION_CORTA"=>$value[DESCRIPCION_CORTA]
					]
				);
			}
		}
		$response["data"] = $cursosReco;
		print_r(json_encode($response));
}, $entidad."_get_webinars_cursosreco_usuario");

//================= GET ALL DETALLES CURSOS_EN_LINEA PARA UN USUARIO======

	$router->map('GET',"$entidad/cursos_linea/usuario/",function(){
		global $database, $INSTANCIA;
		$data=$database->select("TBL_CUSTOM_CURSOS",["[><]TBL_WEBINARS_PAGO" => ["ID" =>"ID_CURSO"]],["IMAGEN","NOMBRE","RESUMEN","DURACION","TBL_CUSTOM_CURSOS.FECHA_ACTUALIZACION","PERMALINK","HORARIO"],
		["ID_USUARIO" => $_REQUEST["id"]," TBL_WEBINARS_PAGO.ID_INSTANCIA" =>$INSTANCIA, "STATUS" => ["pagada", "pagado"] ]);
		$response=array("response"=>"success","data"=>$data);
		print_r(json_encode($response));
	},$entidad."_get_cursos_linea_usuario");

// ================ GET ALL RECURSOS PARA CURSO =================
	$get_webinars_curso_recursos = new GetDBOperation("TBL_WEBINARS_CURSO_RECURSOS");
	$get_webinars_curso_recursos->columns = ["TBL_WEBINARS_CURSO_RECURSOS.ID_FECHA", "TBL_WEBINARS_CURSO_RECURSOS.NOMBRE", "TBL_WEBINARS_CURSO_RECURSOS.DESCRIPCION", "ARCHIVO", "LINK"];
	$get_webinars_curso_recursos->join = [ "[><]TBL_WEBINARS_CURSOS" => ["TBL_WEBINARS_CURSO_RECURSOS.ID_FECHA" => "ID"] ];
	$get_webinars_curso_recursos->where = ["TBL_WEBINARS_CURSO_RECURSOS.ID_INSTANCIA" => $INSTANCIA, "TBL_WEBINARS_CURSO_RECURSOS.ID_FECHA" => $_REQUEST["curso"]];

	$router->map( 'GET', "$entidad/curso/recursos/", function(){
		global $get_webinars_curso_recursos, $database;
		$response = $get_webinars_curso_recursos->execute();
		print_r(json_encode($response));
	}, $entidad."_get_webinars_curso_recursos");


// ================ GET SINGLE USUARIO BY EMAIL ================= 
	$get_webinars_usuario_by_email = new GetByDBOperation("TBL_WEBINARS_USUARIOS");
	$get_webinars_usuario_by_email->columns = ["ID","ACTUALIZADO"];
	$get_webinars_usuario_by_email->where = ["ID_INSTANCIA" => $INSTANCIA, "EMAIL"=>$_REQUEST["email"]];
	$router->map( 'GET', "$entidad/usuario_by_email/", function(){
		global $get_webinars_usuario_by_email;
		$response = $get_webinars_usuario_by_email->execute();
		print_r(json_encode($response));
	}, $entidad."_get_webinars_usuario_by_email");
	
	// ================ GET SINGLE USUARIO BY EMAIL DATOS (NOMBRE TELEFONO...) ================= 
		$router->map('GET', "$entidad/usuario_by_email_data/", function() {
			global $database, $INSTANCIA, $USUARIO;

			$codigo_error = null;
			$mensaje_error = null;
			$tipo_error = null;
			$objeto = null;

			$respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, &$objeto, $INSTANCIA)
			{
				$email_request = $_REQUEST["usuario"];

				$usuario_webinar = $database->get("TBL_WEBINARS_USUARIOS",
					["[><]TBL_WEBSITE_USUARIOS_PUBLICOS" => ["ID_USUARIO_PUBLICO" => "ID"]],
					[
						"TBL_WEBINARS_USUARIOS.ID", 
						"TBL_WEBINARS_USUARIOS.ID_INSTANCIA", 
						"TBL_WEBINARS_USUARIOS.NOMBRE", 
						"USUARIO", 
						"APELLIDO", 
						"TBL_WEBINARS_USUARIOS.EMAIL", 
						"TBL_WEBINARS_USUARIOS.TELEFONO", 
						"FECHA_NACIMIENTO"
					],
					[
						"TBL_WEBINARS_USUARIOS.ID_INSTANCIA" => $INSTANCIA, 
						"TBL_WEBINARS_USUARIOS.EMAIL" => $email_request
					]
				);

				$error_info = $database->error();
				if($error_info[2]) {
				$codigo_error = "BD-WBN-01 | ".$error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
				}

				if ($usuario_webinar) {
					$objeto = $usuario_webinar;
					return true;
				}

				$usuario_publico = $database->get("TBL_WEBSITE_USUARIOS_PUBLICOS",
					["ID", "NOMBRE"],
					["ID_INSTANCIA" => $INSTANCIA, "EMAIL" => $email_request]
				);

				$error_info = $database->error();
				if($error_info[2]) {
				$codigo_error = "BD-WBN-02 | ".$error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
				}

				if($usuario_publico) {
					$database->insert("TBL_WEBINARS_USUARIOS", [
						"NOMBRE" => $usuario_publico["NOMBRE"],
						"EMAIL" => $email_request,
						"ID_USUARIO_PUBLICO" => $usuario_publico["ID"],
						"ID_INSTANCIA" => $INSTANCIA
					]);

					$error_info = $database->error();
					if($error_info[2]) {
					$codigo_error = "BD-WBN-03 | ".$error_info[1];
					$mensaje_error = $error_info[2];
					$tipo_error = "INSERT SQL";
					return false;
					}

					$objeto = ["ID" => $database->id(), "EMAIL" => $email_request];
					return true;

				} else {
					$codigo_error = "404"; 
					$mensaje_error = "no existe un usuario con este email"; 
					$tipo_error = "VALIDACION DATOS"; 
					return false;
				}

			}, true);

			if(!$mensaje_error)
			{
				$response = $objeto;
			}
			else
			{
				$respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
				{
					$database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
						"ID_INSTANCIA" => $INSTANCIA,
						"TIPO" => $tipo_error,
						"CODIGO" => $codigo_error,
						"DESCRIPCION" => $mensaje_error,
						"RUTA_SERVICIO" => "GET::/usuario_by_email_data/",
						"UBICACION_ARCHIVO" => "webinars_endpoint.php", 
						"USUARIO_INCIDENCIA" => $USUARIO ?? 'SISTEMA'
					]);

					$error_info = $database->error();
					if ($error_info[2]) {
						return false;
					}

					$id_error = $database->id();
					return true;
				}, true);

				if($respuesta_log_errores)
				{
					$response = [
						"status" => "error",
						"message" => ($tipo_error == "VALIDACION DATOS") ? $mensaje_error : "Ocurrió un error. ID Seguimiento: ". $id_error
					];
				}
				else
				{
					$response = [
						"status" => "error",
						"message" => "Error crítico: " . $codigo_error . " " . $mensaje_error
					];
				}
			}

			print_r(json_encode($response));

		}, $entidad."_get_webinars_usuario_by_email_data");

	// ================ GET DATE CURSO ================= 
		$get_webinars_fecha = new GetDBOperation("TBL_WEBINARS_CURSOS_DETALLES");
		$get_webinars_fecha->columns = ["ID", "ID_WEBINAR", "FECHA_INICIO","FECHA_FINAL"];

		$router->map('GET', "$entidad/fecha/", function(){
			global $get_webinars_fecha, $database, $INSTANCIA, $USUARIO;

			$codigo_error = null;
			$mensaje_error = null;
			$tipo_error = null;
			$objeto = null;

			$respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, &$objeto, $INSTANCIA, $get_webinars_fecha)
			{
				$id_webinar = $_REQUEST["id"];

				$webinar = $database->get("TBL_WEBINARS_CURSOS", ["COMPRA_FECHA_VENCIDA", "ARCHIVADO"], [
					"ID_INSTANCIA" => $INSTANCIA,
					"ID" => $id_webinar
				]);

				$error_info = $database->error();
				if($error_info[2]) {
				$codigo_error = "BD-WBN-DATE-01 | ".$error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
				}

				$comprar_fecha_vencida = isset($webinar["COMPRA_FECHA_VENCIDA"]) ? (int)$webinar["COMPRA_FECHA_VENCIDA"] : 0;
				$esta_archivado = isset($webinar["ARCHIVADO"]) ? (int)$webinar["ARCHIVADO"] : 0;

				$get_webinars_fecha->where = [
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_WEBINAR" => $id_webinar,
					"ELIMINADO" => 0
				];

				if($comprar_fecha_vencida == 0)
				{
					$get_webinars_fecha->where["FECHA_INICIO[>=]"] = date("Y-m-d");

					if ($esta_archivado == 1) {
						$objeto = ["data" => []]; 
						return true;
					}
				}

				$get_webinars_fecha->order = ["FECHA_INICIO" => "DESC"];

				$objeto = $get_webinars_fecha->execute();

				$error_info = $database->error();
				if($error_info[2]) {
				$codigo_error = "BD-WBN-DATE-02 | ".$error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL HELPER";
				return false;
				}

				return true;

			}, true);

			if(!$mensaje_error)
			{
				$response = $objeto;
			}
			else
			{
				$respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
				{
					$database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
						"ID_INSTANCIA" => $INSTANCIA,
						"TIPO" => $tipo_error,
						"CODIGO" => $codigo_error,
						"DESCRIPCION" => $mensaje_error,
						"RUTA_SERVICIO" => "GET::/fecha/",
						"UBICACION_ARCHIVO" => "webinars_endpoint.php", 
						"USUARIO_INCIDENCIA" => $USUARIO ?? 'SISTEMA'
					]);

					$error_info = $database->error();
					if ($error_info[2]) {
						return false;
					}

					$id_error = $database->id();
					return true;
				}, true);

				if($respuesta_log_errores)
				{
					$response = [
						"status" => "error",
						"message" => "Ocurrió un error. ID Seguimiento: ". $id_error
					];
				}
				else
				{
					$response = [
						"status" => "error",
						"message" => "Error crítico: " . $codigo_error . " " . $mensaje_error
					];
				}
			}

			print_r(json_encode($response));

		}, $entidad."_get_webinars_fecha");

// ================ GET COSTO ================= 
	$get_webinars_costo = new GetByDBOperation("TBL_WEBINARS_CURSOS_DETALLES");
	$get_webinars_costo->columns = ["ID", "ID_WEBINAR", "FECHA_INICIO","FECHA_FINAL","COSTO", "PORCENTAJE_DESCUENTO"];
	$get_webinars_costo->where = ["ID_INSTANCIA" => $INSTANCIA, "ID" => $_REQUEST["id"]];
	$router->map( 'GET', "$entidad/costo/", function(){
		global $get_webinars_costo;
		$response = $get_webinars_costo->execute();
		print_r(json_encode($response));
	}, $entidad."_get_webinars_costo");

// ======= IF EXIST USUARIO =========
	$router->map( 'GET', "$entidad/usuario_validar/", function(){
		global $database, $INSTANCIA;
		$response = ["response"=>"success", "message"=>"Datos obtenidos", "data" => []];
		$email_param = isset($_REQUEST["email"]) ? trim($_REQUEST["email"]) : "";
		$where = ["ID_INSTANCIA" => $INSTANCIA,"EMAIL" => $email_param];
		$usuarios = $database->select("TBL_WEBINARS_USUARIOS", ["ID", "NOMBRE", "ID_USUARIO_PUBLICO"], $where);
		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r(json_encode($response));
			die();
		}
		$num_usuarios = count($usuarios);

		if($num_usuarios == 0)
		{
			$vista = false;
		}
		else
		{
			$id_usuario_publico = $usuarios[0]["ID_USUARIO_PUBLICO"] ?? null;

			if(is_null($id_usuario_publico) || (int)$id_usuario_publico <= 0)
			{
				$vista = false;
				$response["data"] = $usuarios;
			}
			else
			{
				$vista = true;
				$response["data"] = $usuarios;
			}
		}

		$response["validacion"] = $vista;
		print_r(json_encode($response));
	}, $entidad."_get_webinars_validar_usuario");

// ================ INSERT USUARIO =======
	/*$insert_webinars_cliente = new InsertDBOperation("TBL_WEBINARS_USUARIOS",["NOMBRE", "APELLIDO", "EMAIL", "TELEFONO", "FECHA_NACIMIENTO"]);
	$insert_webinars_cliente->add_external_value("USUARIO_CREACION", $USUARIO);
	$insert_webinars_cliente->add_external_value("ID_INSTANCIA", $INSTANCIA);*/
	
	$router->map("POST","$entidad/cliente/",function() { 
		global $database, $INSTANCIA;
		$response = ["response"=>"success", "message"=>"usuario insertado con exito"];
		$json =	file_get_contents("php://input"); 
		$cliente =	json_decode($json); 


		$usuario_webinar = $database->get("TBL_WEBINARS_USUARIOS",
												[
													"ID",
													"ID_USUARIO_PUBLICO"
												],
												[
													"ID_INSTANCIA" => $INSTANCIA,
													"EMAIL" => $cliente->EMAIL
												]
		);

		if ($database->error()[1] > 0)
		{
			$response = ["response" => "error", "message" => $database->error()[2]];
			print_r(json_encode($response));
			die();
		}

		if($usuario_webinar)
		{
			$id_usuario_webinar = (int)$usuario_webinar["ID"];
			$id_usuario_publico = $usuario_webinar["ID_USUARIO_PUBLICO"];

			if(!is_null($id_usuario_publico) && (int)$id_usuario_publico > 0)
			{
				$response = ["response" => "error", "message" => "Existe un cliente con el mismo correo"];
				print_r(json_encode($response));
				die();
			}

			$database->update("TBL_WEBINARS_USUARIOS", [
															"NOMBRE" => $cliente->NOMBRE,
															"EMAIL" => $cliente->EMAIL,
															"TELEFONO" => $cliente->TELEFONO,
															"APELLIDO" => $cliente->APELLIDOS,
															"FECHA_NACIMIENTO" => $cliente->FECHA_NACIMIENTO,
															"ACTUALIZADO" => 1
														],
														[
															"ID_INSTANCIA" => $INSTANCIA,
															"ID" => $id_usuario_webinar
														]
			);

			if ($database->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>$database->error()[2]];
				print_r(json_encode($response));
				die();
			}
		}
		else
		{
			$database->insert("TBL_WEBINARS_USUARIOS",
								[
									"ID_INSTANCIA" => $INSTANCIA,
									"NOMBRE" => $cliente->NOMBRE,
									"EMAIL" => $cliente->EMAIL,
									"TELEFONO" => $cliente->TELEFONO,
									"APELLIDO" => $cliente->APELLIDOS,
									"FECHA_NACIMIENTO" => $cliente->FECHA_NACIMIENTO,
									"ACTUALIZADO" => 1
								]
			);

			if ($database->error()[1] > 0)
			{
				$response = ["response"=>"error", "message"=>$database->error()[2]];
				print_r(json_encode($response));
				die();
			}

			$id_usuario_webinar = (int)$database->id();
			$response["id"] = $id_usuario_webinar;
		}

		//$response = $insert_webinars_cliente->execute();

		//Inserta usuario público al momento de crear el usuario de webinar
		//antes se insertaba en la pantalla de pago exitoso, y con el cambio de flujo
		//para comprar cursos ya no será necesario
		$a_insertar = [
				"ID_INSTANCIA" => $INSTANCIA,
				"NOMBRE" => $cliente->NOMBRE,
				"USUARIO" => $cliente->NOMBRE . " " . $cliente->APELLIDOS,
				"EMAIL" => $cliente->EMAIL,
				"TELEFONO" => !is_null($cliente->TELEFONO) ? $cliente->TELEFONO : "",
				"APELLIDOS" => !is_null($cliente->APELLIDOS) ? $cliente->APELLIDOS: ""
			];
			//separa el caso de las contraseñas, no pueden ser nulas, pero si no se especifica adquiere el valor por defecto
			if(!is_null($cliente->PASSWORD)){
				$a_insertar["PASSWORD"] = password_hash($cliente->PASSWORD, PASSWORD_DEFAULT);

			}

			if($database->has("TBL_WEBSITE_USUARIOS_PUBLICOS", ["EMAIL" => $cliente->EMAIL, "ID_INSTANCIA" => $INSTANCIA]))
			{
				$idUsuarioPublico = (int)$database->get("TBL_WEBSITE_USUARIOS_PUBLICOS", "ID", ["EMAIL" => $cliente->EMAIL, "ID_INSTANCIA" => $INSTANCIA]);

				$database->update("TBL_WEBINARS_USUARIOS",
									[
										"ID_USUARIO_PUBLICO" => $idUsuarioPublico
									],
									[
										"ID_INSTANCIA" => $INSTANCIA,
										"ID" => $id_usuario_webinar
									]
				);

				print_r(json_encode($response));
				die();
			}

			$database->insert("TBL_WEBSITE_USUARIOS_PUBLICOS", $a_insertar);


		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r(json_encode($response));
			die();
		}

		$idUsuarioPublico = $database->id();

		$database->update("TBL_WEBINARS_USUARIOS",
							[
								"ID_USUARIO_PUBLICO" => $idUsuarioPublico
							],
							[
								"ID_INSTANCIA" => $INSTANCIA,
								"ID" => $id_usuario_webinar
							]
		);

		print_r(json_encode($response));

	}, $entidad."_insert_webinars_cliente");

// ==================== INSERTAR RESPUESTAS ENCUESTA
	$insert_respuestas_ffl = new InsertDBOperation("TBL_ENCUESTAS_RESPUESTAS",["ID_USUARIO","RESPUESTAS","CONTESTADO"]);
	$insert_respuestas_ffl->add_external_value("ID_INSTANCIA", $INSTANCIA);

	$router->map("POST","$entidad/encuesta/",function(){
		global $insert_respuestas_ffl, $database;
		$jsonResp = file_get_contents("php://input");
		$encuesta = json_decode($jsonResp);
		$response = $insert_respuestas_ffl->execute();
		print_r(json_encode($response));
	}, $entidad."insert_webinars_encuesta");
	// ================ UPDATE USUARIO =======
	$router->map( 'PUT', "$entidad/modificar/", function() {
	global  $INSTANCIA, $USUARIO, $database;
	$response = ["response"=>"success", "message"=>"Se ha actualizado el usuario"];

	$json = file_get_contents("php://input"); 
	$usuario = json_decode($json, false);

	/*if ($database->has("TBL_WEBINARS_USUARIOS",["EMAIL"=>$usuario->EMAIL, "ID[!]"=>$usuario->ID])) {
		$response = ["response"=>"error", "message"=>"Este correo ya está registrado"];
		print_r(json_encode($response));
		die();
	}*/
	
	$database->update("TBL_WEBINARS_USUARIOS",
		[
			
			"NOMBRE" => $usuario->NOMBRE,
			//"EMAIL" => $usuario->EMAIL,
			"APELLIDO" => $usuario->APELLIDO,
			"TELEFONO" => $usuario->TELEFONO,
			"FECHA_NACIMIENTO" => $usuario->FECHA_NACIMIENTO,
			"ACTUALIZADO" => $usuario->ACTUALIZADO
		],
		[
			"ID_INSTANCIA"=>$INSTANCIA,
			"ID" => $usuario->ID
		]
	);

	if ( $database->error()[1] > 0) {
		$response = ["response"=>"error", "message"=>$database->error()[2]];
		print_r(json_encode($response));
		die();
	}
	$response['last1']=$database->last();

	$id_usuario_publico = $database->get("TBL_WEBINARS_USUARIOS", "ID_USUARIO_PUBLICO", ["ID" => $usuario->ID]);

	$database->update("TBL_WEBSITE_USUARIOS_PUBLICOS",
		[
			
			"NOMBRE" => $usuario->NOMBRE,
			// "USUARIO" => $usuario->USUARIO,
			//"EMAIL" => $usuario->EMAIL,
			"APELLIDOS" => $usuario->APELLIDO,
			"TELEFONO" => $usuario->TELEFONO
			
		],
		[
			"ID_INSTANCIA" => $INSTANCIA,
			"ID" => $id_usuario_publico
		]


		);
		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r(json_encode($response));
			die();
		}
		$response['last']=$database->last();
	
	print_r(json_encode($response));

}, $entidad."_update_webinars_cliente");

// ================ INSERT PAGO PARA INSCRIPCIÓN =======
/*
 * endpoint: POST /webinars/pago/
 * input:   objeto JSON que describe un pago de inscripción con los campos a insertar
 * output:  objeto JSON con el resultado de la operación
*/

$router->map('POST', "$entidad/pago/", function(){
	global $database, $INSTANCIA, $USUARIO;

	$columnas_permitidas = ["MODALIDAD_ASISTENCIA", "CUPON", "TIPO_DE_PAGO", "ID_WEBINAR", "ID_USUARIO", "TOTAL", "LUGAR_INSCRIPCION", "ID_CURSO", "PRECIO", "FECHA_INICIO", "STATUS", "NOTIFICACION", "ID_PAGO"];

	$codigo_error = null;
	$mensaje_error = null;
	$tipo_error = null;

	$json_objeto = file_get_contents("php://input");
	$insert_objeto = json_decode($json_objeto, true);

	$respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$insert_objeto, &$columnas_permitidas, &$other_returns)
	{
		if($database->has("TBL_WEBINARS_PAGO", ["ID_INSTANCIA" => $INSTANCIA, "ID_WEBINAR" => $insert_objeto["ID_WEBINAR"], "ID_USUARIO" => $insert_objeto["ID_USUARIO"], "STATUS" => "pagada"]))
		{
			$codigo_error = "ERR-000000001 | Usuario ya inscrito";
			$mensaje_error = "Este usuario ya esta inscrito a este curso en esa fecha por favor elije otra";
			$tipo_error = "VALIDACIÓN DE USUARIO";
			$other_returns["webinar"] = $insert_objeto["ID_WEBINAR"];
			return false;
		}

		if($insert_objeto["TIPO_DE_PAGO"] == "")
		{
			$codigo_error = "ERR-000000003 | Método de pago requerido";
			$mensaje_error = "Es necesario que se asigne un método de pago para poder procesar la inscripción";
			$tipo_error = "VALIDACIÓN DE PARÁMETROS";
			return false;
		}

		$insert_objeto["ID_INSTANCIA"] = $INSTANCIA;
		$insert_objeto["STATUS"] = $insert_objeto["PRECIO"] == 0 ? "pagada" : "creada";
		$insert_objeto["NOTIFICACION"] = md5(date("YmdHis") . $insert_objeto["ID"] . "-" . $insert_objeto["ID_WEBINAR"]);

		$data_insert = $database->insert("TBL_WEBINARS_PAGO",
									[
										"ID_INSTANCIA" => $INSTANCIA,
										"ID_WEBINAR" => $insert_objeto["ID_WEBINAR"],
										"ID_USUARIO" => $insert_objeto["ID"],
										"STATUS" => $insert_objeto["STATUS"],
										"NOTIFICACION" => $insert_objeto["NOTIFICACION"],
										"MODALIDAD_ASISTENCIA" => $insert_objeto["MODALIDAD_ASISTENCIA"],
										"CUPON" => $insert_objeto["CUPON"],
										"TIPO_DE_PAGO" => $insert_objeto["TIPO_DE_PAGO"],
										"TOTAL" => $insert_objeto["PRECIO"],
										"LUGAR_INSCRIPCION" => $insert_objeto["LUGAR_INSCRIPCION"],
									]
		);

		$error_info = $database->error();
		if($error_info[2])
		{
			$codigo_error = "BD-000000001 | " . $error_info[1];
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			$other_returns["query"] = $database->last();
			return false;
		}

		$other_returns["count"] = $data_insert->rowCount();
		$other_returns["inserted"] = $insert_objeto;
		$other_returns["id"] = $database->id();
		$other_returns["webinar"] = $insert_objeto["ID_WEBINAR"];

		return true;
	}, true);

	if(!$mensaje_error)
	{
		$response = [
						"response" => "success",
						"title" => "¡Inscripción creada correctamente!",
						"message" => "Se ha(n) insertado ".$other_returns["count"]." registro(s)",
						"data" => $other_returns
					];
	}
	else
	{
		$respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
		{
			$database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
								[
									"ID_INSTANCIA" => $INSTANCIA,
									"TIPO" => $tipo_error,
									"CODIGO" => $codigo_error,
									"DESCRIPCION" => $mensaje_error,
									"RUTA_SERVICIO" => "POST::/webinars/pago/",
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
}, $entidad."_insert_webinar_pago");

// ================ GET ORDEN INSCRIPCION BY ID CON INFO DE USUARIO ================= 
	$get_compra_de_inscripcion = new GetByDBOperation("TBL_WEBINARS_PAGO");
	$get_compra_de_inscripcion->columns = ["TBL_WEBINARS_PAGO.ID", "TBL_WEBINARS_PAGO.NOTIFICACION", "TBL_WEBINARS_USUARIOS.NOMBRE(USUARIO)","TBL_WEBINARS_USUARIOS.APELLIDO","TBL_WEBINARS_USUARIOS.EMAIL", "TBL_WEBINARS_USUARIOS.TELEFONO", "TBL_WEBINARS_PAGO.TOTAL", "TBL_WEBINARS_PAGO.ID_USUARIO", "TBL_WEBINARS_PAGO.ID_WEBINAR", "TBL_WEBINARS_PAGO.MODALIDAD_ASISTENCIA", "TBL_WEBINARS_PAGO.CUPON", "TBL_WEBINARS_CURSOS.NOMBRE","TBL_WEBINARS_CURSOS.IMAGEN", "TBL_WEBINARS_CURSOS.LINK_WHATSAPP", "TBL_WEBINARS_CURSOS.QR_WHATSAPP", "TBL_WEBINARS_CURSOS_DETALLES.FECHA_INICIO","TBL_WEBINARS_CURSOS.PERMALINK", "TBL_WEBINARS_USUARIOS.ID_USUARIO_PUBLICO"];
	$get_compra_de_inscripcion->join=["[><]TBL_WEBINARS_CURSOS_DETALLES" => ["ID_WEBINAR" => "ID"],"[><]TBL_WEBINARS_CURSOS" => ["TBL_WEBINARS_CURSOS_DETALLES.ID_WEBINAR" => "ID"],"[><]TBL_WEBINARS_USUARIOS " => ["TBL_WEBINARS_PAGO.ID_USUARIO" => "ID"] ];
	$get_compra_de_inscripcion->where = ["TBL_WEBINARS_PAGO.ID"=>$_REQUEST["inscripcion"]];
	$router->map( 'GET', "$entidad/inscripcion/usuario/", function(){
		global $get_compra_de_inscripcion, $INSTANCIA, $database;
		$response = $get_compra_de_inscripcion->execute();
		$orden_de_compra = $response["data"];
		$subtotal = 0;
		$subtotal=$orden_de_compra["TOTAL"];
		$total = $subtotal;
		$response["last"] = $database->last();
		$response["data"]["TOTAL"] = $total;
		print_r(json_encode($response));
	}, $entidad."_get_inscripcion_");

// ================ UPDATE GRUPO WHATSAPP INSCRIPCION ================= 
$router->map( 'PUT', "$entidad/inscripcion/grupo_whatsapp/", function(){
	global  $INSTANCIA, $database;
	$json 	= 	file_get_contents("php://input"); 
	$inscripcion 	= 	json_decode($json);
	$response 	= 	array("response"=>"success", "message"=>"Whatsapp actualizado"); 
	$database->update("TBL_WEBINARS_PAGO", 
		[
			"GRUPO_WHATSAPP"=>$inscripcion->GRUPO_WHATSAPP,
		],
		[
			"ID_INSTANCIA"=>$INSTANCIA,
			"ID"=>$inscripcion->ID
		]
	);
	$response = ["response"=>"success", "message"=>"Se ha actualizado  la inscripción"];
	// print($database->last());
	print_r(json_encode($response));
}, $entidad."_update_whatsapp_inscripcion");

// ================ GET SIGLE CUPON BY NAME ================= 
	$get_webinars_cupon_by_name = new GetByDBOperation("TBL_WEBINARS_CUPONES");
	$get_webinars_cupon_by_name->columns = ["ID", "CUPON", "TIPO", "VALOR", "MINIMO_COMPRA"];
	$get_webinars_cupon_by_name->where = ["CUPON" => $_REQUEST["cupon"],"ACTIVO"=>1,"ID_INSTANCIA" => $INSTANCIA];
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

// ================ UPDATE CUPON USE ================= 
	$router->map( 'PUT', "$entidad/cupon_uso/", function() {
		global $database, $INSTANCIA;
		$response = ["response"=>"success", "message"=>"Se ha actualizado usado el cupon"];
		$json 	= 	file_get_contents("php://input");
		$data   =	json_decode($json);
		$database->update("TBL_WEBINARS_CUPONES", 
			[
				"CONTADOR[+]" => 1,
				
			],
			[
				"ID" => $data->ID
			]
		);
		if ($database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			echo (json_encode($response));
			die();
		}
		echo (json_encode($response));
	}, $entidad."_update_webinars_uso_cupon");

// ================ UPDATE STATUS INSCRIPCION ================= 
	$router->map( 'PUT', "$entidad/inscripcion/status/", function(){
		global  $INSTANCIA, $database;
		$json 	= 	file_get_contents("php://input"); 
		$inscripcion 	= 	json_decode($json);
		$response 	= 	array("response"=>"success", "message"=>"Status actualizado"); 

		// Actualizar el status en la tabla de pagos
		$database->update("TBL_WEBINARS_PAGO", 
			[
				"STATUS"=>$inscripcion->STATUS
			],
			[
				"ID_INSTANCIA"=>$INSTANCIA,
				"ID"=>$inscripcion->ID
			]
		);

		$response = ["response"=>"success", "message"=>"Se ha cambiado el status a la inscripción"];
		// print($database->last());
		print_r(json_encode($response));
	}, $entidad."_update_status_inscripcion");

// ================ CREATE USUARIO PUBLICO AND UPDATE WEBINAR USUARIO ================= 
	$router->map('POST', "$entidad/post/usuario_publico_webinar/", function() {
		global $INSTANCIA, $database, $USUARIO;
		$response = ["response" => "success", "message" => "usuario publico insertado con exito"];

		$json = file_get_contents("php://input"); 
		$usuarioWebinar = json_decode($json, false);

		$idUsuarioPublico = '';
		
		$selectUsuarioPublico = $database->get('TBL_WEBSITE_USUARIOS_PUBLICOS', ['ID'],
		['ID_INSTANCIA' => $INSTANCIA, 'EMAIL' => $usuarioWebinar->EMAIL]);

		//hay un usuario publico
		if ($selectUsuarioPublico) {
			$response['message'] = 'Hay usuario publico';
			$idUsuarioPublico = $selectUsuarioPublico['ID'];
		//no hay, insértalo
		} else {
			$a_insertar = [
				"ID_INSTANCIA" => $INSTANCIA,
				"NOMBRE" => $usuarioWebinar->NOMBRE,
				"USUARIO" => !is_null($usuarioWebinar->USUARIO) ? $usuarioWebinar->USUARIO : "",
				"EMAIL" => $usuarioWebinar->EMAIL,
				"TELEFONO" => !is_null($usuarioWebinar->TELEFONO) ? $usuarioWebinar->TELEFONO : "",
				"APELLIDOS" => !is_null($usuarioWebinar->APELLIDOS) ? $usuarioWebinar->APELLIDOS: "",
				"USUARIO_CREACION" => $USUARIO
			];
			//separa el caso de las contraseñas, no pueden ser nulas, pero si no se especifica adquiere el valor por defecto
			if(!is_null($usuarioWebinar->PASSWORD)){
				$a_insertar["PASSWORD"] = password_hash($usuarioWebinar->PASSWORD, PASSWORD_DEFAULT);

			}

			$usuarioDB = $database->insert("TBL_WEBSITE_USUARIOS_PUBLICOS", $a_insertar);

			if ($database->error()[1] > 0) {
				$response = $usuarioDB;
				print_r(json_encode($response));
				die();
			}

			$idUsuarioPublico = $database->id();
		}

		//actualiza el usuario de webinar
		$updateUsuarioWebinar = $database->update('TBL_WEBINARS_USUARIOS', ["ID_USUARIO_PUBLICO" => $idUsuarioPublico],
		["ID_INSTANCIA" =>$INSTANCIA, "EMAIL" => $usuarioWebinar->EMAIL]);

		if ($database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r (json_encode($response));
			die();
		}

		print_r(json_encode($response));


	}, $entidad."_post_usuario_publico_webinar");

// ================ UPDATE INSCRIPCION AL REGRESAR DE REVISIÓN================= 
	$router->map( 'PUT', "$entidad/inscripcion/", function(){
		global  $INSTANCIA, $database;
		$json 	= 	file_get_contents("php://input"); 
		$inscripcion 	= 	json_decode($json);
		$response 	= 	array("response"=>"success", "message"=>"Inscripción actualizado"); 
		// Actualizar el status en la tabla de pagos
		$database->update("TBL_WEBINARS_PAGO", 
			[
				"ID_USUARIO"=>$inscripcion->ID,
				"CUPON"=>$inscripcion->CUPON,
				"TOTAL"=>$inscripcion->PRECIO,
				"TIPO_DE_PAGO" => $inscripcion->TIPO_DE_PAGO,
				"MODALIDAD_ASISTENCIA" => $inscripcion->MODALIDAD_ASISTENCIA
			],
			[
				"ID_INSTANCIA"=>$INSTANCIA,
				"ID"=>$inscripcion->ID_PAGO
			]
		);
		
		if ( $database->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>$database->error()[2]];
				//$response["last"]=$database->last();
				print_r(json_encode($response));
				die();
			}
		$response = ["response"=>"success", "message"=>"Se ha cambiado la inscripción"];
		 
		print_r(json_encode($response));
	}, $entidad."_update_inscripcion");

// ================ UPDATE INSCRIPCION AL PAGAR CON UN CUPON================= 
	$router->map( 'PUT', "$entidad/inscripcion_cupon/", function(){
		global  $INSTANCIA, $database;
		$json 	= 	file_get_contents("php://input"); 
		$inscripcion 	= 	json_decode($json);
		$response 	= 	array("response"=>"success", "message"=>"Inscripción actualizado"); 
		// Actualizar el status en la tabla de pagos
		$database->update("TBL_WEBINARS_PAGO", 
			[
				
				"STATUS" => $inscripcion->STATUS,
				
			],
			[
				"ID_INSTANCIA"=>$INSTANCIA,
				"ID"=>$inscripcion->ID_PAGO
			]
		);
		
		if ( $database->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>$database->error()[2]];
				$response["last"]=$database->last();
				print_r(json_encode($response));
				die();
			}
		$response = ["response"=>"success", "message"=>"Se ha cambiado la inscripción"];
		 
		print_r(json_encode($response));
	}, $entidad."_update_inscripcion_cupon");

// ================ GET ORDEN INSCRIPCION PARA CAMBIAR BY ID CON INFO DE USUARIO ================= 
	$get_inscripcion_cambio = new GetByDBOperation("TBL_WEBINARS_PAGO");
    $get_inscripcion_cambio->columns = ["TBL_WEBINARS_PAGO.ID", "TBL_WEBINARS_USUARIOS.NOMBRE","TBL_WEBINARS_USUARIOS.APELLIDO","TBL_WEBINARS_USUARIOS.EMAIL", "TBL_WEBINARS_USUARIOS.TELEFONO","TBL_WEBINARS_USUARIOS.FECHA_NACIMIENTO", "TBL_WEBINARS_PAGO.TOTAL", "TBL_WEBINARS_PAGO.ID_USUARIO", "TBL_WEBINARS_PAGO.ID_WEBINAR", "TBL_WEBINARS_PAGO.CUPON", "TBL_WEBINARS_CURSOS.FECHA_INICIO","TBL_WEBINARS_CURSOS_DETALLES.COSTO"];
	$get_inscripcion_cambio->join=["[><]TBL_WEBINARS_CURSOS_DETALLES" => ["ID_WEBINAR" => "ID"],"[><]TBL_WEBINARS_CURSOS" => ["TBL_WEBINARS_CURSOS_DETALLES.ID_WEBINAR" => "ID"],"[><]TBL_WEBINARS_USUARIOS " => ["TBL_WEBINARS_PAGO.ID_USUARIO" => "ID"] ];
	$get_inscripcion_cambio->where = ["TBL_WEBINARS_PAGO.ID"=>$_REQUEST["inscripcion"]];
	$router->map( 'GET', "$entidad/inscripcion/", function(){
		global $get_inscripcion_cambio, $INSTANCIA, $database;
		$response = $get_inscripcion_cambio->execute();
		$orden_pago = $response["data"];
		$total=$orden_pago["COSTO"];
		$subtotal=$total;
		$cupon_aplicado = json_decode($orden_pago["CUPON"], true);
		// Cálculo de descuento por cupón aplicado
		if ( !is_null($cupon_aplicado) ) {
		    if ($cupon_aplicado["TIPO"] == "cantidad") {
		        $descuento = $cupon_aplicado["VALOR"];
		        $total = $subtotal - $descuento;
		    }
		    else if ($cupon_aplicado["TIPO"] == "porcentaje"){
		        $descuento = $subtotal * ($cupon_aplicado["VALOR"] / 100);
		        $total = $subtotal - $descuento;
		    }
		}
		$response["data"]["SUBTOTAL"] = $subtotal;
		$response["data"]["DESCUENTO"] = $descuento;
		$response["data"]["TOTAL"] = $total;
		print_r(json_encode($response));
	}, $entidad."_get_inscripcion_cambio");

// ================ VALIDAR INSCRIPCION INSTANCIA-USUARIO-CURSO(FECHA) ================= 
	$router->map( 'GET', "$entidad/validar_compra_repetida/", function() {
		global $database, $INSTANCIA;
		if($database->has("TBL_WEBINARS_PAGO", ["ID_INSTANCIA" => $INSTANCIA, "ID_WEBINAR" => $_REQUEST["webinar"], "ID_USUARIO" => $_REQUEST["usuario"], "OR" => ["STATUS" => ["plazos", "pagada"]]])) {
			$response = ["response" => "success", "message" => "Este usuario ya esta inscrito a este curso en esa fecha por favor elije otra"];
			print_r(json_encode($response));
			die();
		}
		$response = ["response" => "error", "message" => "No se econtraron registros con esos parámetros "];
		print_r(json_encode($response));
	}, $entidad."_get_validar_compra_repetida");
// ================ VALIDAR SI ES WEBINAR O CURSO EN LINEA =================
	$router->map( 'GET', "$entidad/inscripcion/webinar-curso/", function() {
		global $database, $INSTANCIA;
		
		$response = $database->get( "TBL_WEBINARS_PAGO", "*", ["ID_INSTANCIA" => $INSTANCIA, "ID" => $_REQUEST["inscripcion"]]);
		//$response["last"]=$database->last();
		print_r(json_encode($response));
	}, $entidad."_get_validar_webinas_curso");
// ================ GET ORDEN INSCRIPCION BY ID CON INFO DE USUARIO ==========
$router->map( 'GET', "$entidad/inscripcion/curso-datos/", function() {
	global $database, $INSTANCIA;
	$response = [];
	$inscripcion_usuario = $database->get( "TBL_WEBINARS_PAGO",["[><]TBL_WEBINARS_USUARIOS" => ["ID_USUARIO" => "ID"], "[>]TBL_WEBINARS_CURSOS" => ["ID_WEBINAR" => "ID"]],["TBL_WEBINARS_PAGO.ID", "TBL_WEBINARS_USUARIOS.NOMBRE(USUARIO)","TBL_WEBINARS_USUARIOS.APELLIDO","TBL_WEBINARS_USUARIOS.EMAIL", "TBL_WEBINARS_USUARIOS.TELEFONO", "TBL_WEBINARS_PAGO.TOTAL", "TBL_WEBINARS_PAGO.ID_USUARIO", "TBL_WEBINARS_PAGO.ID_CURSO", "TBL_WEBINARS_PAGO.ID_WEBINAR", "TBL_WEBINARS_PAGO.CUPON", "TBL_WEBINARS_USUARIOS.ID_USUARIO_PUBLICO"], ["TBL_WEBINARS_PAGO.ID_INSTANCIA" => $INSTANCIA, "TBL_WEBINARS_PAGO.ID" => $_REQUEST["inscripcion"]]);

	$last1 =$database->last();
	$data1 = $inscripcion_usuario;

	$datos_curso = [];
	if($inscripcion_usuario["ID_CURSO"]){
		$datos_curso = $database->get("TBL_CUSTOM_CURSOS", ["NOMBRE", "IMAGEN", "PERMALINK"], ["ID" =>$inscripcion_usuario["ID_CURSO"]] );
	} else {
		$datos_curso = $database->get("TBL_WEBINARS_CURSOS", ["[><]TBL_WEBINARS_CURSOS_DETALLES" => ["ID" => "ID_WEBINAR"]], ["NOMBRE", "IMAGEN", "PERMALINK"], ["TBL_WEBINARS_CURSOS_DETALLES.ID" =>$inscripcion_usuario["ID_WEBINAR"]] );
	}

	$response = array_merge($datos_curso, $inscripcion_usuario);

	$last2 =$database->last();
	$response["extra"] = [$last1, $data1, $last2];
	print_r(json_encode($response));
}, $entidad."_get_pago_curso_datos");

// ================ GET NOTIFICACIONES ==========
$router->map('GET', "$entidad/notificaciones/", function() {
	global $database, $INSTANCIA;
	$notifications = $database->select(
		'TBL_WEBINARS_CURSOS_NOTIFICACIONES',
		['[><]TBL_WEBINARS_PAGO' => ['ID_WEBINAR']],
		'*',
		[
			'TBL_WEBINARS_PAGO.ID_INSTANCIA' => $INSTANCIA,
			'TBL_WEBINARS_PAGO.ID_USUARIO' => $_REQUEST["user"]
		]
	);
	$response = [
		"response" => "success",
		"data" => $notifications
	];
	echo (json_encode($response));;
}, $entidad."_get_notificaciones");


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


// ============== VERIFICAR SI YA HA ENVIADO CUESTIONARIO ======
$router->map( 'GET',"$entidad/check_contestado_encuesta/",function(){
	global $database, $INSTANCIA;
	if($database->has("TBL_ENCUESTAS_RESPUESTAS",["ID_USUARIO" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA])){
		$response = ["response" => "error", "message" => "Este usuario ya ha contestado la encuesta"];
		print_r(json_encode($response));
		die();
	}
	$response = ["response" => "success", "message" => "Este usuario no ha contestado la encuesta"];
	print_r(json_encode($response));
},$entidad."_check_webinars_contestado_encuesta");


// ================= GET ASIGNACIONES BY TEMA NO BORRADAS =================
	$get_webinars_asignaciones_no_borradas = new GetDBOperation("TBL_WEBINARS_TAREAS_ASIGNACIONES");
	$get_webinars_asignaciones_no_borradas->columns = ["ID", "ID_INSTANCIA", "TITULO", "INSTRUCCIONES", "DOCUMENTOS_ADJUNTOS", "PUNTUACION_MAXIMA", "FECHA_LIMITE"];
	$get_webinars_asignaciones_no_borradas->where = ["ID_INSTANCIA" => $INSTANCIA, "ID_TEMA" => $_REQUEST["tema"], "ARCHIVADO" => 0];
	$router->map( 'GET', "$entidad/asignaciones/", function(){
		global $get_webinars_asignaciones_no_borradas;
		$response = $get_webinars_asignaciones_no_borradas->execute();

		if($response["response"] == "success")
			foreach($response["data"] as $i => $asignacion)
				$response["data"][$i]["DOCUMENTOS_ADJUNTOS"] = json_decode($asignacion["DOCUMENTOS_ADJUNTOS"]);

		print_r(json_encode($response));
	}, $entidad."_get_webinars_asignaciones");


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
	

// ================= INSERT TAREA =================
	$router->map( 'POST', "$entidad/tarea/", function(){
		global $database, $INSTANCIA;

		$data = file_get_contents("php://input");
		$data = json_decode($data, false);

		$documentos = json_encode($data->DOCUMENTOS_ADJUNTOS, 1);

		$response = ["response"=>"success", "message"=>"Se ha insertado la tarea"];

		$database->insert("TBL_WEBINARS_TAREAS_ENTREGADAS",
		[
			"ID_INSTANCIA" => $INSTANCIA,
			"ID_ASIGNACION" => $data->ID_ASIGNACION,
			"ID_USUARIO" => $data->ID_USUARIO,
			"DOCUMENTOS_ADJUNTOS" => $documentos
		]);

		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r(json_encode($response));
			die();
		}

		print_r(json_encode($response));

	}, $entidad."_insert_webinars_tarea");


// ================= UPDATE TAREA =================
	$router->map( 'PUT', "$entidad/tarea/", function(){
		global $database, $INSTANCIA;

		$data = file_get_contents("php://input");
		$data = json_decode($data, false);

		$documentos = json_encode($data->DOCUMENTOS_ADJUNTOS, 1);

		$response = ["response"=>"success", "message"=>"Se ha actualizado la tarea"];

		$database->update("TBL_WEBINARS_TAREAS_ENTREGADAS",
		[
			"DOCUMENTOS_ADJUNTOS" => $documentos,
			"FECHA_ENTREGA" => date('Y-m-d H:i:s')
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

	}, $entidad."_update_webinars_tarea");


// ================= DELETE TAREA =================
	$router->map( 'DELETE', "$entidad/tarea/", function(){
		global $database, $INSTANCIA;

		$response = ["response"=>"success", "message"=>"Se ha eliminado la tarea"];

		$database->update("TBL_WEBINARS_TAREAS_ENTREGADAS",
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
	}, $entidad."_delete_webinars_tarea");


//================= GET FASES CONGRESO ================
$router->map( 'GET', "$entidad/congreso/fases/", function(){
	global $database, $INSTANCIA;

	$response = ["response"=>"success", "message"=>"Datos obtenidos"];

	$id_categoria = $database->get("TBL_WEBINARS_CATEGORIAS", "ID", ["ID_INSTANCIA" => $INSTANCIA, "NOMBRE" => "Congreso"]);
	$id_congreso = $database->get("TBL_WEBINARS_CURSOS", ["ID", "PERMALINK"], ["ID_CATEGORIA" => $id_categoria]);

	$data = $database->select("TBL_WEBINARS_CURSOS_DETALLES", "*", 
	[
		"ID_INSTANCIA" => $INSTANCIA,
		"ID_WEBINAR" => $id_congreso["ID"],
		"ORDER" => "FECHA_INICIO"
	]);

	$response["data"] = ["ID_CATEGORIA" => $id_categoria, "FASES" => $data, "PERMALINK" => $id_congreso["PERMALINK"]];

	print_r(json_encode($response));
}, $entidad."_get_fases_congreso");


//================= COMPROBAR CONGRESO ================
$router->map( 'GET', "$entidad/comprobar_congreso/", function(){
	global $database, $INSTANCIA;

	$id_webinar = $_REQUEST["id"];
	$response = ["response"=>"success", "message"=>"Datos obtenidos"];

	$id_categoria = $database->get("TBL_WEBINARS_CATEGORIAS", "ID", ["ID_INSTANCIA" => $INSTANCIA, "NOMBRE" => "Congreso"]);
	$id_congreso = $database->get("TBL_WEBINARS_CURSOS", ["ID", "PERMALINK"], ["ID_CATEGORIA" => $id_categoria]);

	$fechas = $database->select("TBL_WEBINARS_CURSOS_DETALLES", "*", 
	[
		"ID_INSTANCIA" => $INSTANCIA,
		"ID_WEBINAR" => $id_congreso["ID"],
	]);

	$fechas = array_column($fechas,"ID");
	$data = false;
	if(in_array($id_webinar,$fechas)) $data = true;

	$response["data"] = $data;

	print_r(json_encode($response));
}, $entidad."_get_comprobar_congreso");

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

// ========================= UPDATE SALDO INSCRIPCION ======================== 
	$router->map( 'PUT', "$entidad/saldo/inscripcion/", function(){
		global $INSTANCIA, $database;
		$json = file_get_contents("php://input"); 
		$orden = json_decode($json);
		$response = array("response"=>"success", "message"=>"Saldo actualizado");

		$data = $database->select("TBL_WEBINARS_SALDOS", "*", ["ID" => $orden->ID_SALDO]);
		
		if($data[0]["ID_WEBINAR"] != $orden->ID_WEBINAR || $data[0]["ID_USUARIO"] != $orden->ID_USUARIO){
			$saldos_iguales = $database->select("TBL_WEBINARS_SALDOS", "*", ["ID_INSTANCIA" => $INSTANCIA, "ID_WEBINAR" => $orden->ID_WEBINAR, "ID_USUARIO" => $orden->ID_USUARIO, "ARCHIVADO" => "0"]);
			if(count($saldos_iguales)>0){
				foreach ($saldos_iguales as $key => $value) {
					$database->update("TBL_WEBINARS_SALDOS", ["ARCHIVADO" => "1"], ["ID" => $saldos_iguales[$key]["ID"]]);
				}
			}
			$database->update("TBL_WEBINARS_SALDOS",
				[
					"ID_WEBINAR" => $orden->ID_WEBINAR,
					"ID_USUARIO" => $orden->ID_USUARIO,
					"SALDO_INICIAL" => $orden->SALDO_INICIAL,
					"SALDO_TOTAL" => $orden->SALDO_TOTAL,
					"TIPO_DESCUENTO" => $orden->TIPO_DESCUENTO,
					"CANTIDAD_DESCUENTO" => $orden->CANTIDAD_DESCUENTO,
					"PLAZOS" => $orden->PLAZOS
				],
				[
					"ID" => $orden->ID_SALDO
				]
			);
		}else{
			$database->update("TBL_WEBINARS_SALDOS",
				[
					"SALDO_INICIAL" => $orden->SALDO_INICIAL,
					"SALDO_TOTAL" => $orden->SALDO_TOTAL,
					"TIPO_DESCUENTO" => $orden->TIPO_DESCUENTO,
					"CANTIDAD_DESCUENTO" => $orden->CANTIDAD_DESCUENTO,
					"PLAZOS" => $orden->PLAZOS
				],
				[
					"ID" => $orden->ID_SALDO
				]
			);
		}
		
		if($database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r(json_encode($response));
			die();
		}
		
		print_r(json_encode($response));
	}, $entidad."_update_saldo_webinar");

// ========================= GET SALDO INSCRIPCION ===========================
	$get_saldo_webinar = new GetByDBOperation("TBL_WEBINARS_SALDOS");
	$get_saldo_webinar->columns = "*";
	$get_saldo_webinar->where = ["ID" => $_REQUEST["id_saldo"]];
	$router->map( 'GET', "$entidad/saldo/inscripcion/", function(){
		global $get_saldo_webinar;
		$response = $get_saldo_webinar->execute();
		print_r(json_encode($response));
	}, $entidad."_get_saldo_webinar");

// ========================= INSERT SALDOS DETALLE PLAZOS ========================
	$router->map( 'POST', "$entidad/saldo/detalle/plazos/", function(){
		global $database;
		$json = file_get_contents("php://input"); 
		$plazos = json_decode($json);
		$response = ["response"=>"success", "message"=>"Se han creado los detalles de cada plazo"];

		foreach ($plazos->PLAZOS as $key => $value) {
			$database->insert("TBL_WEBINARS_SALDOS_DETALLES", 
				[
					"ID_SALDO" => $plazos->PLAZOS[$key]->ID_SALDO,
					"MONTO" => $plazos->PLAZOS[$key]->MONTO,
					"CUENTA" => $plazos->PLAZOS[$key]->CUENTA,
					"FECHA_PAGO" => $plazos->PLAZOS[$key]->FECHA_PAGO,
					"PAGO" => $plazos->PLAZOS[$key]->PAGO,
					"LUGAR_COBRO" => $plazos->PLAZOS[$key]->LUGAR_COBRO
				]
			);
			$ids[$key] = $database->id();
		}

		if(count($ids) == count($plazos->PLAZOS)){
			$database->update("TBL_WEBINARS_PAGO",
				[
					"STATUS" => "plazos"
				],
				[
					"ID" => $plazos->ID_PAGO
				]
			);
		}

		$response["ids"] = $ids;
		print_r(json_encode($response));
	}, $entidad."_insert_saldos_detalle_plazos");

// ================== GET INFO DE CURSO POR FECHA ======================
	$router->map( 'GET', "$entidad/cursos/clases/usuario/", function(){
		global $database, $INSTANCIA, $USUARIO;
	
		$codigo_error = "";
		$mensaje_error = "";

		$clases_activas = [];
	
		$curso = [];   

		$fechas_importantes = [];

		$cant_tareas = 0;
		$cant_entregas = 0;

		$id_fecha = $_REQUEST["id_fecha"];
		$id_alumno = $_REQUEST["id_alumno"];
	
		$respuesta = $database->action(function ($database) use (&$fechas_importantes, &$clases_activas, &$curso, &$clases, &$cant_tareas, &$cant_entregas, &$id_fecha, &$id_alumno, &$solicitud_sitio, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO)
		{
			$id_webinar_usuario = $database->get("TBL_WEBINARS_USUARIOS", "*", [
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_USUARIO_PUBLICO" => $id_alumno
			]);
	
	
			if(!$id_webinar_usuario) {	
				$codigo_error = "";
				$mensaje_error = "Usuario no encontrado";		
				return false;
			}	
			
			$curso = $database->get(
				"TBL_WEBINARS_CURSOS_DETALLES",
				[
					"[><]TBL_WEBINARS_CURSOS" => ["ID_WEBINAR" => "ID"],
					"[><]TBL_WEBINARS_CATEGORIAS" => ["TBL_WEBINARS_CURSOS.ID_CATEGORIA" => "ID"],
				],
				[
					"TBL_WEBINARS_CURSOS.ID",
					"TBL_WEBINARS_CURSOS.NOMBRE",
					"TBL_WEBINARS_CATEGORIAS.NOMBRE(CATEGORIA)",
					"TBL_WEBINARS_CURSOS.IMAGEN",
					"TBL_WEBINARS_CURSOS.LINK_WHATSAPP(GENERAL_WHATSAPP)",
					"TBL_WEBINARS_CURSOS.LINK_ZOOM(GENERAL_ZOOM)",
					"TBL_WEBINARS_CURSOS.MANUAL_PDF(GENERAL_MANUAL)",
					"TBL_WEBINARS_CURSOS.PRESENTACION_PDF(GENERAL_PRESENTACION)",
					"TBL_WEBINARS_CURSOS_DETALLES.LINK_WHATSAPP",
					"TBL_WEBINARS_CURSOS_DETALLES.LINK_ZOOM",
					"TBL_WEBINARS_CURSOS_DETALLES.MANUAL_PDF",
					"TBL_WEBINARS_CURSOS_DETALLES.PRESENTACION_PDF",
					"TBL_WEBINARS_CURSOS_DETALLES.FECHA_INICIO",
					"TBL_WEBINARS_CURSOS_DETALLES.FECHA_FINAL",
					"TBL_WEBINARS_CURSOS_DETALLES.HORA_INICIO",
					"TBL_WEBINARS_CURSOS_DETALLES.HORA_FINAL",
					"TBL_WEBINARS_CURSOS_DETALLES.DESCRIPCION",
				],
				[
					"AND"=>[
						"TBL_WEBINARS_CURSOS_DETALLES.ID"=> $id_fecha,
						"TBL_WEBINARS_CURSOS.ID_INSTANCIA" => $INSTANCIA,
						"TBL_WEBINARS_CURSOS.ARCHIVADO" => 0,
						"TBL_WEBINARS_CURSOS_DETALLES.ELIMINADO" => 0,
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

			$clases = $database->select(
				"TBL_WEBINARS_CURSOS_DETALLES_CLASES",
				[
					"ID",
					"TITULO",
					"DESCRIPCION",
					"ETIQUETA",
					"ORDEN",
					"FECHA_CLASE" => Medoo\Medoo::raw("DATE_FORMAT(FECHA_CLASE, '%d-%m-%Y')"),
				],
				[
					"AND"=>[
						"ID_WEBINAR_DETALLES" =>  $id_fecha,
						"ARCHIVADO" => 0,
					],
					"ORDER" => ["TBL_WEBINARS_CURSOS_DETALLES_CLASES.FECHA_CLASE" => "ASC"]
				]
			);

			$clases_activas["last"] = $database->last();

			
			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
			}

			foreach ($clases as $key => $value) {

				$cant_tareas = $database->count(
					"TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS", 
					[
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_WEBINAR_CLASE" => $value[ID],
						"ARCHIVADO" => 0
					] 
				);

				$error_info = $database->error();
				if ($error_info[2])
				{
					$codigo_error = $error_info[1];
					$mensaje_error = $error_info[2];
					return false;
				}

				$clases[$key]["CANT_TAREAS"] = $cant_tareas;

				$cant_entregas = $database->count(
					"TBL_WEBINARS_TAREAS_ENTREGABLES",
					[						
						"[><]TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS" => ["ID_TAREA" => "ID"]
					],
					[
						"ID_USUARIO"
					],
					[
						"TBL_WEBINARS_TAREAS_ENTREGABLES.ID_INSTANCIA" => $INSTANCIA,
						"TBL_WEBINARS_TAREAS_ENTREGABLES.ID_USUARIO" => $id_webinar_usuario,
						"TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS.ID_WEBINAR_CLASE" => $value["ID"]
					]
				);

				$error_info = $database->error();
				if ($error_info[2])
				{
					$codigo_error = $error_info[1];
					$mensaje_error = $error_info[2];
					return false;
				}

				$clases[$key]["CANT_ENTREGAS"] = $cant_entregas;

				
			}

			$fechas_importantes = $database->select("TBL_WEBINARS_CURSOS_DETALLES_FECHAS_IMPORTANTES",
													[
														"ID",
														"ID_CURSO_DETALLE",
														"FECHA" => Medoo\Medoo::raw("DATE_FORMAT(FECHA, '%d-%m-%Y')"),
														"DESCRIPCION",
														"RELEVANCIA",
														"ARCHIVADO"
													],
													[
														"AND"=>[
															"ID_CURSO_DETALLE" =>  $id_fecha,
															"ARCHIVADO" => 0,
														],
														"ORDER" => ["ID" => "DESC"]														
													]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
			}
			


			$clases_activas["clases"] = $clases;
			$clases_activas["curso"] = $curso;
			$clases_activas["fechas"] = $fechas_importantes;

			
			return true;
		}, true);
	
	// Verificar el valor de retorno de la función de acción
	if ($respuesta === true)
	{
		$response["response"] = "success";
		$response["message"] = "Se obtuvo la información de los cursos activos.";
		$response["data"] = $clases_activas;		
	}
	else
	{
		$response["response"] = "error";
		$response["title"] = "Error al obtener los cursos.";
		$response["message"] = ["Hubo un problema al intentar obtener los cursos activos: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
		$response["last"] = $database->last();
	}

	print_r(json_encode($response));
		
	}, $entidad."_get_webinars_cursos_activos_clases_usuario");

// ================== GET TAREAS Y DOCUMENTOS DE CLASE BY ID ======================
$router->map( 'GET', "$entidad/cursos/clases/tareas_documentos/", function(){
	global $database, $INSTANCIA, $USUARIO;

	$codigo_error = "";
	$mensaje_error = "";

	$tareas = [];

	$documentos = [];   

	$info_clase = [];

	$info_curso = [];

	$id_clase = $_REQUEST["id_clase"];
	$id_alumno = $_REQUEST["id_alumno"];

	$respuesta = $database->action(function ($database) use (&$tareas, &$documentos, &$info_clase, &$info_curso, &$id_clase, &$id_alumno, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO)
	{
		$id_webinar_usuario = $database->get("TBL_WEBINARS_USUARIOS", "*", [
			"ID_INSTANCIA" => $INSTANCIA,
			"ID_USUARIO_PUBLICO" => $id_alumno
		]);

		if(!$id_webinar_usuario) {	
			$codigo_error = "";
			$mensaje_error = "Usuario no encontrado";		
			return false;
		}

		$tareas = $database->select(
			"TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS",
			"*",
			[
				"AND"=>[
					"ID_WEBINAR_CLASE" =>  $id_clase,
					"ARCHIVADO" => 0,
				],
			],
			[
				"ORDER" => "ID DESC"
			]
			
		);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}

		foreach($tareas as $key => $tarea){
			
			$fecha_entrega_str = $tarea['FECHA_ENTREGA'] . ' ' . $tarea['HORA_ENTREGA'];			
			$fecha_entrega = new DateTime($fecha_entrega_str);			
			$fecha_actual = new DateTime();


			if ($fecha_entrega > $fecha_actual) {
				$tareas[$key]['EDICION'] = true;
			} else {
				$tareas[$key]['EDICION'] = false;
			}
			
			if($database->has("TBL_WEBINARS_TAREAS_ENTREGABLES",["ID_INSTANCIA" => $INSTANCIA, "ID_TAREA" => $tarea["ID"], "ID_USUARIO" => $id_webinar_usuario, "ARCHIVADO" => 0])){
				$info_entrega = $database->get("TBL_WEBINARS_TAREAS_ENTREGABLES", "*", ["ID_INSTANCIA" => $INSTANCIA, "ID_TAREA" => $tarea["ID"], "ID_USUARIO" => $id_webinar_usuario, "ARCHIVADO" => 0]);
				$tareas[$key]["ENTREGADA"] = true;
				$tareas[$key]["DOCUMENTO_TAREA"] = $info_entrega["DOCUMENTO_ADJUNTO"];
				$tareas[$key]["NOMBRE_DOCUMENTO_TAREA"] = $info_entrega["NOMBRE_DOCUMENTO"];
				$tareas[$key]["CALIFICACION_ASIGNADA"] = $info_entrega["CALIFICACION"];
				$tareas[$key]["COMENTARIOS"] = $info_entrega["COMENTARIO"];

				$date = new DateTime($info_entrega["FECHA_CREACION"]);

				$fechaFormateada = $date->format('d') . ' de ' . strftime('%B', $date->getTimestamp()) . ' de ' . $date->format('Y');
				$horaFormateada = $date->format('H:i');

				setlocale(LC_TIME, 'es_ES.UTF-8');

				$fechaHoraFinal = "✓ Entregada el " . $fechaFormateada . " a las " . $horaFormateada;

				$tareas[$key]["FECHA_DE_ENTREGA"] = $fechaHoraFinal;
			}
			else
			{
			    $tareas[$key]["ENTREGADA"] = false;
			}
			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
			}
		}


		$documentos = $database->select("TBL_WEBINARS_CURSOS_DETALLES_CLASES_DOCUMENTOS_ADJUNTOS",
												"*",
												[
													"AND"=>[
														"ID_WEBINAR_CLASE" =>  $id_clase,
														"ARCHIVADO" => 0,
													],
													"ORDER" => ["ID" => "DESC"]														
												]
		);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}
		
		$info_curso = $database->select(
			"TBL_WEBINARS_CURSOS_DETALLES_CLASES",
			[
				"[><]TBL_WEBINARS_CURSOS_DETALLES" => ["ID_WEBINAR_DETALLES" => "ID"],
				"[><]TBL_WEBINARS_CURSOS" => ["TBL_WEBINARS_CURSOS_DETALLES.ID_WEBINAR" => "ID"],
				"[><]TBL_WEBINARS_CATEGORIAS" => ["TBL_WEBINARS_CURSOS.ID_CATEGORIA" => "ID"]
			],
			[
				"TBL_WEBINARS_CURSOS.NOMBRE(CURSO_NOMBRE)",
				"TBL_WEBINARS_CATEGORIAS.NOMBRE(CATEGORIA)"
			],
			[
				"AND" => [
					"TBL_WEBINARS_CURSOS_DETALLES_CLASES.ID" => $id_clase,
					"TBL_WEBINARS_CURSOS_DETALLES_CLASES.ARCHIVADO" => 0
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

		$info_clase["tareas"] = $tareas;		
		$info_clase["documentos"] = $documentos;
		$info_clase["info_curso"] = $info_curso;

		
		return true;
	}, true);

// Verificar el valor de retorno de la función de acción
if ($respuesta === true)
{
	$response["response"] = "success";
	$response["message"] = "Se obtuvo la información de la clase seleccionada.";
	$response["data"] = $info_clase;		
}
else
{
	$response["response"] = "error";
	$response["title"] = "Error al obtener información de la clase.";
	$response["message"] = ["Hubo un problema al intentar obtener la información de la clase seleccionada: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];	
}

print_r(json_encode($response));
	
}, $entidad."_get_webinars_cursos_activos_tareas_documentos");

// ================== ENTREGAR TAREA CON O SIN DOCUMENTO ADJUNTO ======================
$router->map( 'POST', "$entidad/cursos/clases/post_tarea/", function(){
	global $database, $INSTANCIA, $USUARIO;

	$codigo_error = "";
	$mensaje_error = "";

	$json =	file_get_contents("php://input"); 
	$tarea =	json_decode($json); 
		

	$respuesta = $database->action(function ($database) use (&$tarea, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO)
	{	
		$id_webinar_usuario = $database->get("TBL_WEBINARS_USUARIOS", "*", [
			"ID_INSTANCIA" => $INSTANCIA,
			"ID_USUARIO_PUBLICO" => $tarea->ID_USUARIO
		]);


		if(!$id_webinar_usuario) {	
			$codigo_error = "";
			$mensaje_error = "Usuario no encontrado";		
			return false;
		}

		$entrega_existente = $database->get(
		    "TBL_WEBINARS_TAREAS_ENTREGABLES",
		    "*",
		    [
		        "ID_INSTANCIA" => $INSTANCIA,
		        "ID_TAREA" => $tarea->ID_TAREA,
		        "ID_USUARIO" => $id_webinar_usuario["ID"]
		    ]
		);

		if ($entrega_existente)
		{
		    $database->update(
		        "TBL_WEBINARS_TAREAS_ENTREGABLES",
		        [
		            "DOCUMENTO_ADJUNTO" => $tarea->DOCUMENTO_ADJUNTO,
		            "NOMBRE_DOCUMENTO" => $tarea->NOMBRE_DOCUMENTO,
		            "ARCHIVADO" => 0,
		            "USUARIO_ACTUALIZACION" => $tarea->ID_USUARIO,
		            "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
		        ],
		        [
		            "ID" => $entrega_existente["ID"]
		        ]
		    );
		}
		else
		{
		    $database->insert(
		        "TBL_WEBINARS_TAREAS_ENTREGABLES",
		        [
		            "ID_INSTANCIA" => $INSTANCIA,
		            "ID_TAREA" => $tarea->ID_TAREA,
		            "ID_USUARIO" => $id_webinar_usuario["ID"],
		            "DOCUMENTO_ADJUNTO" => $tarea->DOCUMENTO_ADJUNTO,
		            "NOMBRE_DOCUMENTO" => $tarea->NOMBRE_DOCUMENTO,
		            "ARCHIVADO" => 0,
		            "USUARIO_CREACION" => $tarea->ID_USUARIO,
		            "FECHA_CREACION" => date("Y-m-d H:i:s")
		        ]
		    );
		}
		return true;
	}, true);

// Verificar el valor de retorno de la función de acción
if ($respuesta === true)
{
	$response["response"] = "success";
	$response["message"] = "Se inserto la entrega de la tarea con éxito.";		
}
else
{
	$response["response"] = "error";
	$response["title"] = "Error al entregar la tarea.";
	$response["message"] = ["Hubo un problema al intentar realizar la entrega de la tarea: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];	
}

print_r(json_encode($response));
	
}, $entidad."_post_tarea_clase");
// ================== ELIMINAR ENTREGA DE TAREA ======================
$router->map( 'POST', "$entidad/cursos/clases/eliminar_tarea_entrega/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = "";
    $mensaje_error = "";

    $json = file_get_contents("php://input");
    $tarea = json_decode($json);

    $respuesta = $database->action(function ($database) use (&$tarea, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO)
    {
        $webinar_usuario = $database->get("TBL_WEBINARS_USUARIOS", "*", [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID_USUARIO_PUBLICO" => $tarea->ID_USUARIO
        ]);
        if(!$webinar_usuario)
        {
            $mensaje_error = "Usuario no encontrado";
            return false;
        }
        $entrega = $database->get("TBL_WEBINARS_TAREAS_ENTREGABLES", "*", [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID_TAREA" => $tarea->ID_TAREA,
            "ID_USUARIO" => $webinar_usuario["ID"],
            "ARCHIVADO" => 0
        ]);
        if(!$entrega)
        {
            $mensaje_error = "Entrega no encontrada";
            return false;
        }
        if(!empty($entrega["DOCUMENTO_ADJUNTO"]))
        {
            $ruta = $_SERVER['DOCUMENT_ROOT'] . 
                    '/demo/clevercloud/repo/public/' . 
                    basename($entrega["DOCUMENTO_ADJUNTO"]);

            if(file_exists($ruta))
            {
                unlink($ruta);
            }
        }
        $update = $database->update(
            "TBL_WEBINARS_TAREAS_ENTREGABLES",
            [
				"ARCHIVADO" => 1, // 👈 CLAVE
                "DOCUMENTO_ADJUNTO" => null,
                "NOMBRE_DOCUMENTO" => null,
                "USUARIO_ACTUALIZACION" => $tarea->ID_USUARIO,
                "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
            ],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_TAREA" => $tarea->ID_TAREA,
                "ID_USUARIO" => $webinar_usuario["ID"]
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
        $response["message"] = "La entrega de la tarea fue eliminada correctamente.";
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "Error al eliminar la entrega.";
        $response["message"] = [
            "Hubo un problema al eliminar la entrega:<br>
            CODIGO: <b>".$codigo_error."</b><br>
            Mensaje: <b>".$mensaje_error."</b>"
        ];
    }
    print_r(json_encode($response));

}, $entidad."_eliminar_tarea_entrega");
// ================== OBTENER TAREAS ATRASADAS/PENDIENTES/ATRASADAS ======================
$router->map( 'GET', "$entidad/cursos/tareas/usuario/", function(){
	global $database, $INSTANCIA;

	$response = [];
	$codigo_error = "";
	$mensaje_error = "";
	$tipo_error = "";

	$tareas = [];

	$respuesta = $database->action(function($database) use (&$INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$tareas)
	{
		if (!$_REQUEST["id"])
		{
			$codigo_error = "";
			$mensaje_error = "El id del usuario es requerido";
			return false;
		}


		$todas_las_tareas = $database->select("TBL_WEBINARS_PAGO",
			[
				"[>]TBL_WEBINARS_CURSOS_DETALLES" => ["ID_WEBINAR" => "ID"],
				"[>]TBL_WEBINARS_CURSOS" => ["TBL_WEBINARS_CURSOS_DETALLES.ID_WEBINAR" => "ID"],
				"[>]TBL_WEBINARS_CURSOS_DETALLES_CLASES" => ["TBL_WEBINARS_CURSOS_DETALLES.ID" => "ID_WEBINAR_DETALLES"],
				"[><]TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS" => ["TBL_WEBINARS_CURSOS_DETALLES_CLASES.ID" => "ID_WEBINAR_CLASE"],
			],
			[
				"TBL_WEBINARS_CURSOS_DETALLES.ID (ID_WEBINAR_DETALLE)",
				"TBL_WEBINARS_CURSOS_DETALLES.ID_WEBINAR (ID_WEBINAR)",
				"TBL_WEBINARS_CURSOS.NOMBRE (NOMBRE_WEBINAR)",
				"TBL_WEBINARS_CURSOS_DETALLES_CLASES.TITULO (TITULO_CLASE)",
				"TBL_WEBINARS_CURSOS_DETALLES_CLASES.ID (ID_CLASE)",
				"TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS.ID (ID_TAREA)",
				"TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS.TITULO (TITULO_TAREA)",
				"TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS.DESCRIPCION (DESCRIPCION)",
				"TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS.FECHA_ENTREGA",
				"TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS.HORA_ENTREGA"
			],
			[
				"TBL_WEBINARS_PAGO.ID_INSTANCIA" => $INSTANCIA,
				"TBL_WEBINARS_PAGO.ID_USUARIO" => $_REQUEST["id"],
				"TBL_WEBINARS_PAGO.ID_WEBINAR[!]" => null,
				"TBL_WEBINARS_PAGO.ARCHIVADO" => 0, 
				"TBL_WEBINARS_CURSOS_DETALLES_CLASES.ARCHIVADO" => 0, 
				"TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS.ARCHIVADO" => 0 
			]
		);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}
		foreach ($todas_las_tareas as &$tarea) {
			if($database->has("TBL_WEBINARS_TAREAS_ENTREGABLES", 
				["ARCHIVADO" => 0, "ID_INSTANCIA" => $INSTANCIA, "ID_USUARIO" => $_REQUEST["id"], "ID_TAREA" => $tarea["ID_TAREA"]]
			)) 
			{
				$tarea["ESTADO"] = "ENTREGADA";
				continue;
			}

			$fecha_entrega = $tarea["FECHA_ENTREGA"]. " " .$tarea["HORA_ENTREGA"];
			$current_date = date('Y-m-d H:i:s');

			if($current_date < $fecha_entrega) {
				$tarea["ESTADO"] = "PENDIENTE";
			} else {
				$tarea["ESTADO"] = "ATRASADA";
			}
		}
		unset($valor); 

		$tareas = $todas_las_tareas;

		return true;
	}, true);

	// Verificar el valor de retorno de la función de acción
	if ($respuesta === true)
	{
		$response["response"] = "success";
		$response["message"] = "Se obtuvieron las tareas con éxito.";		
		$response["data"] = $tareas;		
	}
	else
	{
		$response["response"] = "error";
		$response["title"] = "Error al obtener las tarea.";
		$response["message"] = ["Hubo un problema al intentar realizar la entrega de la tarea: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];	
	}

	print_r(json_encode($response));
}, $entidad."_get_tareas_usuario");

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

// ================ GET DISPONIBILIDAD Y CATEGORIA CERTIFICADO/CURSO =================
$router->map('GET', "$entidad/curso/detalles-certificado/", function(){
	global $database, $INSTANCIA;

	$id_curso = $_REQUEST["id_curso"];
	$certificado = [];

	$codigo_error = "";
	$mensaje_error = "";

	$respuesta = $database->action(function ($database) use (&$id_curso, &$certificado, &$codigo_error, &$mensaje_error, $INSTANCIA)
	{
		$certificado = $database->select("TBL_WEBINARS_CURSOS",
			[
				"[><]TBL_WEBINARS_CURSOS_DETALLES" => ["ID" => "ID_WEBINAR"],
				"[><]TBL_WEBINARS_CATEGORIAS" => ["ID_CATEGORIA" => "ID"]
			],
			[
				"TBL_WEBINARS_CURSOS_DETALLES.ID",
				"TBL_WEBINARS_CURSOS_DETALLES.ID_INSTANCIA",
				"TBL_WEBINARS_CURSOS_DETALLES.ID_WEBINAR",
				"TBL_WEBINARS_CURSOS_DETALLES.DESCRIPCION",
				"TBL_WEBINARS_CURSOS_DETALLES.CERTIFICADO",
				"TBL_WEBINARS_CURSOS_DETALLES.FECHA_INICIO",
				"TBL_WEBINARS_CURSOS_DETALLES.FECHA_FINAL",
				"TBL_WEBINARS_CURSOS_DETALLES.HORA_INICIO",
				"TBL_WEBINARS_CURSOS_DETALLES.HORA_FINAL",
				"TBL_WEBINARS_CURSOS.NOMBRE",
				"TBL_WEBINARS_CURSOS.ID_CATEGORIA",
				"TBL_WEBINARS_CATEGORIAS.NOMBRE(CATEGORIA)"
			],
			[
				"AND" => [
					"TBL_WEBINARS_CURSOS_DETALLES.ID" => $id_curso,
					"TBL_WEBINARS_CURSOS_DETALLES.ELIMINADO" => 0,
					"TBL_WEBINARS_CURSOS_DETALLES.ID_INSTANCIA" => $INSTANCIA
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
		$response["message"] = "Se obtuvo la información del certificado de manera correcta";
		$response["data"] = $certificado;
		//$response["last"] = $database->last();
	}
	else {
		$response["response"] = "error";
		$response["title"] = "Hubo un error al intentar obtener la información del certificado.";
		$response["message"] = "No se pudo obtener la información, intenté de nuevo.";
		$response["CODIGO"] = $codigo_error;
		$response["MENSAJE"] = $mensaje_error;
		//$response["last"] = $database->last();
	}

	print_r(json_encode($response));
}, $entidad."get_disponibilidad_categoria_certificado");


// ================ GET Grabacion By Id =================
$router->map('GET', "$entidad/cursos/grabaciones/", function(){
	global $database, $INSTANCIA;
	//Parametro para encontrar los videos dependiendo el id
    $id_webinar_clase = $_REQUEST["id_clase"];

    if (!$id_webinar_clase) {
        $response = ["response" => "error", "message" => "El parámetro 'id_clase' es obligatorio."];
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    };

	$video_por_idclase = $database->select(
		"TBL_WEBINARS_CURSOS_DETALLES_CLASES_GRABACIONES_CLASES",//From
		"*",//Select
		[
			"ID_WEBINAR_CLASE"=>$id_webinar_clase,//Where
			"ARCHIVADO"=>0
		]
	);

	$response = [
		"response" => "success",
		"data" => $video_por_idclase
	];
	echo(json_encode($response));
	//print_r(json_encode($response));
    
}, $entidad."get_grabacion_by_id");

$router->map('GET', "$entidad/contact/sendmail/", function () {
    global $email, $mailjet, $mailjet_resources, $global_clevercloudpath, $database, $email_result, $INSTANCIA, $USUARIO;

    $get_sitio_mail = new GetByDBOperation("TBL_WEBSITE_SITIOS");
    $get_sitio_mail->columns = ["ID", "NOMBRE", "DOMINIO", "EMAILS"];
    $get_sitio_mail->where = ["ID_INSTANCIA" => $INSTANCIA];
    $response = $get_sitio_mail->execute();
    $get_plantilla_correo = new GetByDBOperation("TBL_SUPERADMIN_INSTANCIA_CONFIG");
    $get_plantilla_correo->columns = ["VALUE"];
    $get_plantilla_correo->where = ["ID_INSTANCIA" => $INSTANCIA];
    $response2 = $get_plantilla_correo->execute();
    $plantilla = intval($response2["data"]["VALUE"]);
    $nombre = $_REQUEST["nombre"];
    $apellidos = $_REQUEST["apellidos"];
    $correo = $_REQUEST["correo"];
    $celular = $_REQUEST["celular"];
    $recaptcha = $_REQUEST["recaptcha"];
    $mensaje = $_REQUEST["mensaje"];
    $notas = $_REQUEST["notas"];
    $empresa = $_REQUEST["empresa"];
	$origen = $_REQUEST["origen"];

    if ($plantilla != 0) {
        $TemplateID = $plantilla;
    } else {
        $TemplateID = 4520761;
    }

    if ($response["data"]["EMAILS"] == "" || $response["data"]["EMAILS"] == "null" || is_null($response["data"]["EMAILS"])) {
        $response["response"] = "error";
        $response["message"] = "Tu correo no está configurado";
        print_r(json_encode($response));
    }

    if ($empresa != "") {
        $apellidos = $empresa;
    }

    $additional_variables = [
        "sitio" => $response["data"]["NOMBRE"],
        "name" => $nombre,
        "apellidos" => $apellidos,
        "mail" => $correo,
        "tel" => $celular,
        "mensaje" => $mensaje,
    ];

    $body = [
        'Messages' => [
            [
                'From' => [
                    'Email' => "noreplay@clevercloud.mx",
                    'Name' => "Clever Cloud®️"
                ],
                'To' => [
                    [
                        'Email' => $response["data"]["EMAILS"],
                        'Name' => $response["data"]["NOMBRE"],
                    ]
                ],
                'TemplateID' => $TemplateID,
                'TemplateLanguage' => true,
                'Subject' => "Clever Cloud®️ - Tienes un mensaje desde el sitio web",
                'Variables' => $additional_variables
            ]
        ]
    ];

    $responseRecaptcha = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=6LeHq18aAAAAAC1-VJI7-05g6W5AMK06-fd0OLbO&response={$recaptcha}");
    $responseRecaptcha = json_decode($responseRecaptcha);

    if ((isset($recaptcha) && $responseRecaptcha->success == true && $responseRecaptcha->score > 0.5) || !isset($recaptcha))
    {
       	$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
        $response["response"] = "ok";
        $response["message"] = "Correo enviado";

        if ($response["response"] == "ok")
        {
            if($notas == "")
            {
                $notas = "Nos escribió a través del formulario de contacto del sitio";
            }

            $database->insert("TBL_WEBINARS_CONTACTO_MENSAJES", [
				"ID_INSTANCIA" => $INSTANCIA,
                "NOMBRE" => $nombre . " " . $apellidos,
                "EMAIL" => $correo,
                "TELEFONO" => $celular,
                "MENSAJE" => $mensaje,
				"ORIGEN" => $origen,
            ]);

			$correo_hash = hash('sha256', strtolower(trim($correo)));

            $evento_meta = [
                'data' => [
                    [
                        'event_name' => 'Contact',
                        'event_time' => time(),
                        'action_source' => 'website',
                        'user_data' => [
                            'em' => [$correo_hash],
                            'ph' => [null]
                        ],
                        'attribution_data' => [
                            'attribution_share' => '0.3'
                        ],
						'custom_data' => [
							'content_name' => 'Formulario de contacto',
							'content_category' => 'Leads',
						],
                        'original_event_data' => [
                            'event_name' => 'Purchase',
                            'event_time' => time()
                        ]
                    ]
                ],
            ];

            $pixel_id = '1482148716093261';
            $access_token = 'EAAdM6oYG2wwBO0Yw4QVHu1exVZAmcVfP4X1q2Ks6wAR4gmaK79xLDj0mcPsZA3witBtcWrmBK276lGVEUp9WIST1KMXLXYoEKgMfoYW1C3zGeBV8z6egM7IriZBm4GWqXcvSFFPziUUSxrr74cOlgJG66qCk5ZB623bONOSRc29v5mjhtbNKnQQZCTjHDU7miiQZDZD';
            $meta_url = "https://graph.facebook.com/v18.0/$pixel_id/events?access_token=$access_token";

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $meta_url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($evento_meta));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
            $meta_response = curl_exec($ch);
            curl_close($ch);

        }
		else
		{
            $response["response"] = "error";
            $response["message"] = "No pudimos enviar tu mensaje";
            print_r(json_encode($response));
        }
    }
	else
	{
        $response["response"] = "error";
        $response["message"] = "Ocurrió un error al intentar validar el reCAPTCHA";
        print_r(json_encode($response));
        die();
    }

    print_r(json_encode($response));
}, $entidad . '_contact_sendmail');

$router->map('POST', "$entidad/send_meta_event/", function(){
	global $database, $INSTANCIA, $USUARIO;

	$codigo_error = null;
	$mensaje_error = null;
	$tipo_error = null;

	$pixel_id = '1482148716093261';
    $access_token = 'EAAdM6oYG2wwBO0Yw4QVHu1exVZAmcVfP4X1q2Ks6wAR4gmaK79xLDj0mcPsZA3witBtcWrmBK276lGVEUp9WIST1KMXLXYoEKgMfoYW1C3zGeBV8z6egM7IriZBm4GWqXcvSFFPziUUSxrr74cOlgJG66qCk5ZB623bONOSRc29v5mjhtbNKnQQZCTjHDU7miiQZDZD';
    $meta_url = "https://graph.facebook.com/v18.0/$pixel_id/events?access_token=$access_token";

	$json = file_get_contents("php://input");
	$body = json_decode($json, true);
	$evento_final = null;

	$respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$json, &$body, &$meta_url, &$pixel_id, &$access_token, &$evento_final)
	{

		if(!$json || !is_array($body))
		{
			$codigo_error = "BD-000000000 | JSON malformado o inválido";
			$mensaje_error = "Error: $codigo_error, JSON malformado o inválido";
			$tipo_error = "VALIDACIÓN JSON";
			return false;
		}

	    // --- DATOS BÁSICOS DEL EVENTO ---
		$tipo_evento = isset($body['tipo_evento']) ? strtolower($body['tipo_evento']) : 'lead';
		$event_name = ucfirst($tipo_evento);
		$event_source_url = $body['url_origen'] ?? 'alumnas.foodforlifeinstitute.com';
		$event_id = $tipo_evento . '-event-' . uniqid();
		$action_source = isset($body['action_source']) ? strtolower($body['action_source']) : 'Website';
		$event_time = time();

		// --- DATOS DEL USUARIO ---
		$hashable_fields = [
								'em' => 'email',
								'ph' => 'telefono',
								'fn' => 'nombre',
								'ln' => 'apellido',
								'db' => 'fecha_nacimiento',
								'ge' => 'genero',
								'ct' => 'ciudad',
								'st' => 'estado',
								'zp' => 'codigo_postal',
								'country' => 'pais',
							];

		// --- VALIDAR QUE SE PROPORCIONEN LOS DATOS DEL USUARIO ---
		$user_data = [];
	    $has_valid_hash = false;

		foreach($hashable_fields as $meta_key => $frontend_key)
		{
			if(!empty($body[$frontend_key]))
			{
				$has_valid_hash = true;
				$user_data[$meta_key] = hash('sha256', strtolower(trim($body[$frontend_key])));
			}
		}

		if(!empty($_SERVER['HTTP_USER_AGENT']))
		{
			$user_data['client_user_agent'] = $_SERVER['HTTP_USER_AGENT'];
		}

		if(!$has_valid_hash)
		{
			$codigo_error = "BD-000000001 | No se han proporcionado datos de usuario válidos";
			$mensaje_error = "Error: $codigo_error, No se han proporcionado datos de usuario válidos";
			$tipo_error = "VALIDACIÓN USUARIO";
			return false;
		}

		// --- DATOS PERSONALIZADOS (custom_data básico) ---
		$custom_data = [
							'content_name' => "Formulario de $tipo_evento",
							'content_category' => ucfirst($tipo_evento),
							'value' => 0,
							'currency' => 'MXN'
						];

		if(isset($body['custom_data']) && is_array($body['custom_data']))
		{
			$custom_data = array_merge($custom_data, $body['custom_data']);
		}

		// --- CONSTRUIR EVENTO FINAL ---
		$event = [
					'event_name' => $event_name,
					'event_time' => $event_time,
					'action_source' => $action_source,
					'event_source_url' => $event_source_url,
					'event_id' => $event_id,
					'user_data' => $user_data,
					'custom_data' => $custom_data
				];

		// --- CONSTRUIR PAYLOAD FINAL ---
		$payload = ['data' => [$event]];

		// Si se pasó un test_event_code, úsalo. Si no, no pongas "test_event_code" en el payload.
		if(isset($body['test_event_code']) && !empty($body['test_event_code']))
		{
			$payload['test_event_code'] = $body['test_event_code'];
		}
		else
		{
			unset($payload['test_event_code']);
		}

		// --- ENVIAR A META ---
		$ch = curl_init($meta_url);
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
		curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		$response = curl_exec($ch);
		$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		curl_close($ch);

		$evento_final = [
							'status' => 'ok',
							'event_type' => $event_name,
							'sent_payload' => $payload,
							'meta_response' => json_decode($response, true),
							'http_code' => $httpCode
						];

		if($httpCode != 200)
		{
			$codigo_error = "BD-000000002 | Error al enviar el evento a Meta";
			$mensaje_error = "Error: $codigo_error, Error al enviar el evento a Meta";
			$tipo_error = "ENVÍO A META";
			return false;
		}

		return true;
	}, true);

	if(!$mensaje_error)
	{
		$response = [
						"response" => "success",
						"title" => "¡Datos enviados a meta correctamente!",
						"message" => "Se han enviado los datos a meta correctamente.",
						"data" => $evento_final,
					];
	}
	else
	{
		$respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error,$tipo_error, $INSTANCIA, $USUARIO)
		{
			$database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
								[
									"ID_INSTANCIA" => $INSTANCIA,
									"TIPO" => $tipo_error,
									"CODIGO" => $codigo_error,
									"DESCRIPCION" => $mensaje_error,
									"RUTA_SERVICIO" => "POST::/send_meta_event/",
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
							"title" =>  "No se pudo enviar la información",
							"message" => "No se pudo enviar la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
						];
		}
		else
		{
			$response = [
							"response" => "error",
							"title" => "No se pudo enviar la información",
							"message" => "No se pudo enviar la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
						];
		}
	}

	print_r(json_encode($response));
}, $entidad."_post_food_for_life_evento_meta");

$router->map('GET', "$entidad/get_data_user_by_id/", function(){
	global $database, $INSTANCIA, $USUARIO;

	$codigo_error = null;
	$mensaje_error = null;
	$tipo_error = null;

	$id = isset($_GET['id']) ? trim($_GET['id']) : null;
	$email = isset($_GET['email']) ? trim($_GET['email']) : null;
	$objeto = null;

	$respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$objeto, &$id, &$email)
	{
		if(!$email && $id)
		{
			$objeto = $database->select("TBL_WEBINARS_USUARIOS", "*",
									[
										"ID_INSTANCIA" => $INSTANCIA,
										"ID" => $id,
									]
			);
		}
		else if($email && !$id)
		{
			$objeto = $database->select("TBL_WEBINARS_USUARIOS", "*",
									[
										"ID_INSTANCIA" => $INSTANCIA,
										"EMAIL" => $email,
									]
			);
		}
		else
		{
			$codigo_error = "BD-000000000 | ID o EMAIL requerido";
			$mensaje_error = "Error: $codigo_error, ID o EMAIL requerido";
			return false;
		}

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = "BD-000000000 | " . $error_info[1];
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
						"data" => $objeto,
					];
	}
	else
	{
		$respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
		{
			$database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
				"ID_INSTANCIA" => $INSTANCIA,
				"TIPO" => $tipo_error,
				"CODIGO" => $codigo_error,
				"DESCRIPCION" => $mensaje_error,
				"RUTA_SERVICIO" => "GET::/get_food_for_life_data_user/?id=",
				"UBICACION_ARCHIVO" => "nombre_archivo.php",
				"USUARIO_INCIDENCIA" => $USUARIO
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
}, $entidad."_get_data_user_by_id");


//=====UPDATE INSCRIPCION PAGO RECHAZADO=====
$router->map('PUT', "$entidad/inscripcion/pago_rechazado/", function(){
	global $database, $INSTANCIA;
	
	$codigo_error = "";
	$mensaje_error = "";
	$tipo_error = "";

	$data = json_decode(file_get_contents("php://input"), true);

	$respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, &$INSTANCIA, &$data)
	{
		//Validacion de ID de pago
		if(!isset($data["ID_PAGO"]) || empty($data["ID_PAGO"]))
		{
			$codigo_error = "PAY-000008";
			$mensaje_error = "Se requiere el ID del pago para actualizar el pago";
			$tipo_error = "VALIDACIÓN DE PARAMETROS";
			return false;
		}

		//Validacion de ID de orden o inscripcion
		if(!isset($data["ID"]) || empty($data["ID"]))
		{
			$codigo_error = "PAY-000009";
			$mensaje_error = "Se requiere el ID para actualizar el pago";
			$tipo_error = "VALIDACIÓN DE PARAMETROS";
			return false;
		}

		//Validacion de estatus de la orden o inscripcion
		if(!isset($data["STATUS"]) || empty($data["STATUS"]))
		{
			$codigo_error = "PAY-000010";
			$mensaje_error = "Se requiere el estatus para actualizar el pago";
			$tipo_error = "VALIDACIÓN DE PARAMETROS";
			return false;
		}

		//Actualizacion de la orden o inscripcion
		$database->update("TBL_WEBINARS_PAGO", ["STATUS" => $data["STATUS"], "ARCHIVADO" => 1, "ID_PAGO" => $data["ID_PAGO"]], 
											   ["ID" => $data["ID"], "ID_INSTANCIA" => $INSTANCIA]
						 );

		$error_info = $database->error();
		if($database->error()[2])
		{
			$codigo_error = "BD-00009";
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			return false;
		}

		return true;

	});

	if(respuesta)
	{
		//Respuesta de exito
		$response = [
			"response" => "success",
			"title" => "¡Pago actualizado correctamente!",
			"message" => "Se ha actualizado el pago correctamente",
			"data" => $data
		];
	}
	else
	{
		//Log de errores
		$respuesta_log_errores = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO)
		{
			$database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
				"ID_INSTANCIA" => $INSTANCIA,
				"TIPO" => $tipo_error,
				"CODIGO" => $codigo_error,
				"DESCRIPCION" => $mensaje_error,
				"RUTA_SERVICIO" => "PUT::/inscripcion/pago_rechazado/",
				"UBICACION_ARCHIVO" => "__FILE__"
			]);
		}, true);
	}

	//Respuesta de errores
	if($respuesta_log_errores)
	{
		$response = [
			"response" => "error",
			"title" => "No se pudo actualizar el pago",
			"message" => "No se pudo actualizar el pago. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
		];
	}
	else
	{
		$response = [
			"response" => "error",
			"title" => "No se pudo actualizar el pago",
			"message" => "No se pudo actualizar el pago. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
		];
	}

	print_r(json_encode($response));

}, $entidad."_update_inscripcion_pago_rechazado");

$router->map('POST', "$entidad/correo_bienvenida_congreso/", function(){
	global $database, $INSTANCIA, $USUARIO, $mailjet, $mailjet_resources, $email_result;

	$codigo_error = null;
	$mensaje_error = null;
	$tipo_error = null;

	$id_curso = $_REQUEST["id"];

	$respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id_curso, &$config_correos, &$template_data, &$pago_data, &$usuario_data, $mailjet, $mailjet_resources, &$email_result)
	{
		if(!$id_curso)
		{
			$codigo_error = "ERR-000000000 | ID de curso requerido";
			$mensaje_error = "El ID del curso es requerido";
			$tipo_error = "VALIDACIÓN DE PARÁMETROS";
			return false;
		}

		$pago_data = $database->get("TBL_WEBINARS_PAGO",
			[
				"[><]TBL_WEBINARS_USUARIOS" => ["ID_USUARIO" => "ID"]
			],
			[
				"TBL_WEBINARS_PAGO.ID",
				"TBL_WEBINARS_PAGO.ID_WEBINAR",
				"TBL_WEBINARS_PAGO.ID_USUARIO",
				"TBL_WEBINARS_PAGO.STATUS",
				"TBL_WEBINARS_PAGO.TOTAL",
				"TBL_WEBINARS_USUARIOS.NOMBRE",
				"TBL_WEBINARS_USUARIOS.APELLIDO",
				"TBL_WEBINARS_USUARIOS.EMAIL",
				"TBL_WEBINARS_USUARIOS.TELEFONO"
			],
			[
				"TBL_WEBINARS_PAGO.ID" => $id_curso,
				"TBL_WEBINARS_PAGO.ID_INSTANCIA" => $INSTANCIA,
				"TBL_WEBINARS_PAGO.STATUS" => "pagada",
				"TBL_WEBINARS_PAGO.ARCHIVADO" => 0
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

		if(!$pago_data)
		{
			$codigo_error = "ERR-000000001 | Pago no encontrado";
			$mensaje_error = "No se encontró un pago válido para el curso ".$id_curso;
			$tipo_error = "VALIDACIÓN DE PARÁMETROS";
			return false;
		}

		$config_correos = $database->get("TBL_SUPERADMIN_INSTANCIA_CONFIG", "VALUE",
										[
											"ID_INSTANCIA" => $INSTANCIA,
											"KEY" => "MailjetTemplateId"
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

		if(!$config_correos)
		{
			$codigo_error = "ERR-000000002 | Configuración de correos no encontrada";
			$mensaje_error = "No se encontró la configuración de templates de correo para esta instancia";
			$tipo_error = "VALIDACIÓN DE PARÁMETROS";
			return false;
		}

		$templates_config = json_decode($config_correos, true);
		if(!$templates_config || !isset($templates_config["bienvenida-cuarto-congreso"]))
		{
			$codigo_error = "ERR-000000003 | Template bienvenida-cuarto-congreso no encontrado";
			$mensaje_error = "No se encontró la configuración del template bienvenida-cuarto-congreso";
			$tipo_error = "VALIDACIÓN DE PARÁMETROS";
			return false;
		}

		$template_data = $templates_config["bienvenida-cuarto-congreso"];
		if(!isset($template_data["id_congreso"]) || $template_data["id_congreso"] != $pago_data["ID_WEBINAR"])
		{
			$codigo_error = "ERR-000000004 | ID de congreso no coincide";
			$mensaje_error = "El ID del webinar ".$pago_data["ID_WEBINAR"]." no coincide con la configuración del congreso ".$template_data["id_congreso"];
			$tipo_error = "VALIDACIÓN DE PARÁMETROS";
			return false;
		}

		$nombre_completo = trim($pago_data["NOMBRE"] . " " . $pago_data["APELLIDO"]);

		$body = [
			'Messages' => [
				[
					'From' => [
						'Email' => 'noreplay@clevertechnology.com.mx',
						'Name' => 'Food for Life Institute'
					],
					'To' => [
						[
							'Email' => $pago_data["EMAIL"],
							'Name' => $nombre_completo
						]
					],
					'TemplateID' => $template_data['template_id'],
					'TemplateLanguage' => true,
					'Subject' => $template_data['asunto'],
					'Variables' => [
						"nombre" => $nombre_completo,
						"id_congreso" => $pago_data["ID_WEBINAR"]
					]
				]
			]
		];

		$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
		$envio_response = $email_result->getData()['Messages'][0];

		if($envio_response['Status'] !== 'success')
		{
			$codigo_error = "BDS-000018 | Error al enviar correo";
			$mensaje_error = "No se logró enviar el correo a " . $pago_data["EMAIL"];
			$tipo_error = "ENVIO DE CORREO";
			return false;
		}

		return true;
	}, true);

	if(!$mensaje_error)
	{
		$response = [
						"response" => "success",
						"title" => "¡Correo enviado correctamente!",
						"message" => "Se ha enviado el correo de bienvenida al congreso.",
					];
	}
	else
	{
		$respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
		{
			$database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
								[
									"ID_INSTANCIA" => $INSTANCIA,
									"TIPO" => $tipo_error,
									"CODIGO" => $codigo_error,
									"DESCRIPCION" => $mensaje_error,
									"RUTA_SERVICIO" => "POST::/correo_bienvenida_congreso/",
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
							"title" =>  "No se pudo enviar el correo",
							"message" => "No se pudo enviar el correo de bienvenida <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
						];
		}
		else
		{
			$response = [
							"response" => "error",
							"title" => "No se pudo enviar el correo",
							"message" => "No se pudo obtener la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
						];
		}
	}

	print_r(json_encode($response));
}, $entidad."_correo_congreso_obtener_objeto");

/* 
 * endpoint: GET /webinars/descargar_calendario/{id}
 * output: archivo .ics con calendario del curso
 */
$router->map('GET', "$entidad/descargar_calendario/", function(){
	global $database, $INSTANCIA, $USUARIO;
	
	$id_curso = $_REQUEST['id'] ?? $_REQUEST['id_curso'] ?? null;
	
	if (!$id_curso) {
		$response = [
			"response" => "error",
			"title" => "Parámetro faltante",
			"message" => "Se requiere el ID del curso"
		];
		print_r(json_encode($response));
		return;
	}

	$codigo_error = null;
	$mensaje_error = null;
	$tipo_error = null;
	$curso = null;
	$clases = null;
	$ics_content = null;
	$filename = null;

	$respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$curso, &$clases, &$ics_content, &$filename, $id_curso)
	{
		$curso_detalle = $database->get("TBL_WEBINARS_CURSOS_DETALLES", 
		[
			"[><]TBL_WEBINARS_CURSOS" => ["ID_WEBINAR" => "ID"]
		], 
		[
			"TBL_WEBINARS_CURSOS.NOMBRE",
			"TBL_WEBINARS_CURSOS_DETALLES.DESCRIPCION", 
			"TBL_WEBINARS_CURSOS_DETALLES.FECHA_INICIO",
			"TBL_WEBINARS_CURSOS_DETALLES.FECHA_FINAL",
			"TBL_WEBINARS_CURSOS_DETALLES.HORA_INICIO",
			"TBL_WEBINARS_CURSOS_DETALLES.HORA_FINAL",
			"TBL_WEBINARS_CURSOS_DETALLES.ID_WEBINAR"
		], 
		[
			"TBL_WEBINARS_CURSOS_DETALLES.ID" => $id_curso,
			"TBL_WEBINARS_CURSOS_DETALLES.ID_INSTANCIA" => $INSTANCIA,
			"TBL_WEBINARS_CURSOS_DETALLES.ELIMINADO" => 0
		]);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = "BD-000000001 | ".$error_info[1];
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			return false;
		}

		if (!$curso_detalle) 
		{
			$codigo_error = "CURSO-404";
			$mensaje_error = "Curso no encontrado con ID: " . $id_curso;
			$tipo_error = "VALIDACION";
			return false;
		}

		$curso = $curso_detalle;

		$clases = $database->select("TBL_WEBINARS_CURSOS_DETALLES_CLASES",
		[
			"TITULO",
			"DESCRIPCION", 
			"FECHA_CLASE"
		], 
		[
			"ID_WEBINAR_DETALLES" => $id_curso,
			"ORDER" => ["FECHA_CLASE" => "ASC"]
		]);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = "BD-000000002 | ".$error_info[1];
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			return false;
		}

		// --- Helpers ICS ---
		function ics_escape($s) {
		$s = str_replace('\\', '\\\\', $s);
		$s = str_replace(',', '\,', $s);
		$s = str_replace(';', '\;', $s);
		$s = str_replace(["\r\n", "\n", "\r"], '\n', $s);
		return $s;
		}

		function ics_fold($text) {
		$lines = explode("\r\n", $text);
		$out = [];
		foreach ($lines as $line) {
			while (strlen($line) > 75) {
			$out[] = substr($line, 0, 75);
			$line = ' ' . substr($line, 75);
			}
			$out[] = $line;
		}
		return implode("\r\n", $out);
		}

		$curso_nombre = iconv('UTF-8', 'ASCII//TRANSLIT', $curso['NOMBRE'] ?: 'Curso');
		
		$ics_lines = [];
		$ics_lines[] = "BEGIN:VCALENDAR";
		$ics_lines[] = "VERSION:2.0";
		$ics_lines[] = "PRODID:-//FoodForLife//Calendario v1//ES";
		$ics_lines[] = "CALSCALE:GREGORIAN";
		$ics_lines[] = "METHOD:PUBLISH";

		$dtstamp = gmdate('Ymd\THis\Z');

		if (count($clases) > 0) {
			foreach ($clases as $clase) 
			{
				$fecha_clase = $clase['FECHA_CLASE'];
				$hora_inicio = $curso['HORA_INICIO'] ?: '09:00:00';
				$hora_final = $curso['HORA_FINAL'] ?: '10:00:00';
				
				$datetime_inicio = new DateTime($fecha_clase . ' ' . $hora_inicio, new DateTimeZone('America/Mexico_City'));
				$datetime_final = new DateTime($fecha_clase . ' ' . $hora_final, new DateTimeZone('America/Mexico_City'));
				
				$datetime_inicio->setTimezone(new DateTimeZone('UTC'));
				$datetime_final->setTimezone(new DateTimeZone('UTC'));
				
				$uid = 'webinar-' . $id_curso . '-' . md5($fecha_clase . $hora_inicio) . '@foodforlifeinstituteweb.com';
				
				$summary = ics_escape($clase['TITULO'] ?: $curso_nombre);
    			$desc    = $clase['DESCRIPCION'] ? ics_escape($clase['DESCRIPCION']) : null;

				$ics_lines[] = "BEGIN:VEVENT";
				$ics_lines[] = "UID:$uid";
    			$ics_lines[] = "DTSTAMP:$dtstamp";
				$ics_lines[] = "DTSTART:" . $datetime_inicio->format('Ymd\THis\Z');
				$ics_lines[] = "DTEND:" . $datetime_final->format('Ymd\THis\Z');
				$ics_lines[] = "SUMMARY:$summary";
				
				if ($desc !== null) $ics_lines[] = "DESCRIPTION:$desc";
				$ics_lines[] = "STATUS:CONFIRMED";
				$ics_lines[] = "END:VEVENT";
			}
		} else {
			$fecha_inicio = $curso['FECHA_INICIO'];
			$hora_inicio = $curso['HORA_INICIO'] ?: '09:00:00';
			$hora_final = $curso['HORA_FINAL'] ?: '10:00:00';
			
			$datetime_inicio = new DateTime($fecha_inicio . ' ' . $hora_inicio, new DateTimeZone('America/Mexico_City'));
			$datetime_final = new DateTime($fecha_inicio . ' ' . $hora_final, new DateTimeZone('America/Mexico_City'));
			
			$datetime_inicio->setTimezone(new DateTimeZone('UTC'));
			$datetime_final->setTimezone(new DateTimeZone('UTC'));
			
			$uid = 'webinar-curso-' . $id_curso . '-' . md5($fecha_inicio . $hora_inicio) . '@foodforlifeinstituteweb.com';
			 $summary = ics_escape($curso_nombre);

			$ics_lines[] = "BEGIN:VEVENT";
			$ics_lines[] = "UID:" . $uid;
			$ics_lines[] = "DTSTAMP:$dtstamp";
			$ics_lines[] = "DTSTART:" . $datetime_inicio->format('Ymd\THis\Z');
			$ics_lines[] = "DTEND:" . $datetime_final->format('Ymd\THis\Z');
			$ics_lines[] = "SUMMARY:$summary";
			$ics_lines[] = "STATUS:CONFIRMED";
			$ics_lines[] = "END:VEVENT";
		}

		$ics_lines[] = "END:VCALENDAR";
		$ics_content = implode("\r\n", $ics_lines);

		$ics_content = ics_fold($ics_content);

		$filename = 'calendario_' . preg_replace('/[^a-zA-Z0-9_-]/', '_', $curso['NOMBRE'] ?: 'curso') . '.ics';

		if (function_exists('ob_get_length') && ob_get_length()) { @ob_clean(); }
		// Configurar headers estándar para cualquier calendario
		header('Content-Type: text/calendar; charset=UTF-8');
		header('Content-Disposition: attachment; filename="' . $filename . '"');
		header('Content-Length: ' . strlen($ics_content));
		
		echo $ics_content;
		return true;
	}, true);

	if(!$mensaje_error)
	{
		exit;
	}
	else
	{
		$respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
		{
			$database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
								[
									"ID_INSTANCIA" => $INSTANCIA,
									"TIPO" => $tipo_error,
									"CODIGO" => $codigo_error,
									"DESCRIPCION" => $mensaje_error,
									"RUTA_SERVICIO" => "GET::/webinars/descargar_calendario/",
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
				"title" =>  "No se pudo generar el calendario",
				"message" => "No se pudo generar el calendario <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
			];
		}
		else
		{
			$response = [
				"response" => "error",
				"title" => "No se pudo generar el calendario",
				"message" => "No se pudo generar el calendario. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
			];
		}

		print_r(json_encode($response));
	}
}, $entidad."_descargar_calendario");

/* 
 * endpoint: GET /webinars/descargar_fechas_importantes/{id}
 * output: archivo .ics con calendario de las fechas importantes
 */
$router->map('GET', "$entidad/descargar_fechas_importantes/", function(){
	global $database, $INSTANCIA, $USUARIO;

	$codigo_error   = null;
	$mensaje_error  = null;
	$tipo_error     = null;
	$ics_content    = null;
	$filename       = null;

	$respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$ics_content, &$filename)
	{
		$id_curso = $_REQUEST['id'] ?? $_REQUEST['id_curso'] ?? null;
		if (!$id_curso)
		{
			$codigo_error  = "FI-400";
			$mensaje_error = "Se requiere el ID del curso";
			$tipo_error    = "VALIDACION";
			return false;
		}

		//Necesario para dar el formato correcto
		if (!function_exists('ics_escape'))
		{
			function ics_escape($s)
			{
				$s = str_replace('\\', '\\\\', $s);
				$s = str_replace(',',  '\,',   $s);
				$s = str_replace(';',  '\;',   $s);
				return str_replace(["\r\n", "\n", "\r"], '\n', $s);
			}
		}
		if (!function_exists('ics_fold'))
		{
			function ics_fold($text)
			{
				$lines = explode("\r\n", $text);
				$out   = [];
				foreach ($lines as $line)
				{
					while (strlen($line) > 75)
					{
						$out[] = substr($line, 0, 75);
						$line  = ' ' . substr($line, 75);
					}
					$out[] = $line;
				}
				return implode("\r\n", $out);
			}
		}

		$curso = $database->get("TBL_WEBINARS_CURSOS_DETALLES",
								[
									"[><]TBL_WEBINARS_CURSOS" => ["ID_WEBINAR" => "ID"]
								],
								[
									"TBL_WEBINARS_CURSOS.NOMBRE"
								],
								[
									"TBL_WEBINARS_CURSOS_DETALLES.ID"           => $id_curso,
									"TBL_WEBINARS_CURSOS_DETALLES.ID_INSTANCIA" => $INSTANCIA,
									"TBL_WEBINARS_CURSOS_DETALLES.ELIMINADO"    => 0
								]
		);

		$error_info = $database->error();
		if ($error_info[2])
		{
		   $codigo_error  = "BD-FI-01 | " . $error_info[1];
		   $mensaje_error = $error_info[2];
		   $tipo_error    = "CONSULTA SQL";
		   return false;
		}

		if (!$curso)
		{
			$codigo_error  = "FI-404";
			$mensaje_error = "Curso no encontrado con ID: " . $id_curso;
			$tipo_error    = "VALIDACION";
			return false;
		}

		$fechas = $database->select("TBL_WEBINARS_CURSOS_DETALLES_FECHAS_IMPORTANTES",
									[
										"ID",
										"FECHA",
										"DESCRIPCION"
									],
									[
										"ID_INSTANCIA"       => $INSTANCIA,
										"ID_CURSO_DETALLE"   => $id_curso,
										"ARCHIVADO"          => 0,
										"ORDER"              => ["FECHA" => "ASC", "ID" => "ASC"]
									]
		);

		$error_info = $database->error();
		if ($error_info[2])
		{
		   $codigo_error  = "BD-FI-02 | " . $error_info[1];
		   $mensaje_error = $error_info[2];
		   $tipo_error    = "CONSULTA SQL";
		   return false;
		}

		if (!$fechas || !count($fechas))
		{
			$codigo_error  = "FI-204";
			$mensaje_error = "El curso no tiene fechas importantes.";
			$tipo_error    = "VALIDACION";
			return false;
		}

		// -------- Construcción ICS programada para todo el dia --------
		$dtstamp  = gmdate('Ymd\THis\Z');
		$ics      = [];
		$ics[]    = "BEGIN:VCALENDAR";
		$ics[]    = "VERSION:2.0";
		$ics[]    = "PRODID:-//FoodForLife//FechasImportantes v1//ES";
		$ics[]    = "CALSCALE:GREGORIAN";
		$ics[]    = "METHOD:PUBLISH";

		foreach ($fechas as $fila)
		{
			$f_str = trim($fila['FECHA']);
			$d_ini = DateTime::createFromFormat('Y-m-d', substr($f_str, 0, 10), new DateTimeZone('UTC'));
			if (!$d_ini) { continue; }

			$d_fin   = (clone $d_ini)->modify('+1 day');
			$dtstart = $d_ini->format('Ymd');
			$dtend   = $d_fin->format('Ymd');

			$uid     = "fi-{$id_curso}-{$fila['ID']}@foodforlifeinstituteweb.com";
			$summary = ics_escape($fila['DESCRIPCION'] ?: 'Fecha importante');

			$ics[] = "BEGIN:VEVENT";
			$ics[] = "UID:" . $uid;
			$ics[] = "DTSTAMP:" . $dtstamp;
			$ics[] = "DTSTART;VALUE=DATE:" . $dtstart;
			$ics[] = "DTEND;VALUE=DATE:"   . $dtend;
			$ics[] = "SUMMARY:" . $summary;
			$ics[] = "STATUS:CONFIRMED";
			$ics[] = "END:VEVENT";
		}

		$ics[]       = "END:VCALENDAR";
		$ics_content = implode("\r\n", $ics) . "\r\n";
		$ics_content = ics_fold($ics_content);

		$filename = 'fechas_importantes_' . preg_replace('/[^a-zA-Z0-9_-]/', '_', ($curso['NOMBRE'] ?: 'curso')) . '.ics';

		// -------- Salida --------
		if (function_exists('ob_get_length') && ob_get_length()) { @ob_clean(); }
		header('Content-Type: text/calendar; charset=UTF-8');
		header('Content-Disposition: attachment; filename="' . $filename . '"');
		header('Content-Length: ' . strlen($ics_content));
		echo $ics_content;

		return true;
	}, true);

	if(!$mensaje_error)
	{
		exit;
	}
	else
	{
		$respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
		{
			$database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
								[
									"ID_INSTANCIA"     => $INSTANCIA,
									"TIPO"             => $tipo_error,
									"CODIGO"           => $codigo_error,
									"DESCRIPCION"      => $mensaje_error,
									"RUTA_SERVICIO"    => "GET::/webinars/descargar_fechas_importantes/",
									"UBICACION_ARCHIVO"=> "webinars.php",
									"USUARIO_INCIDENCIA"=> $USUARIO
								]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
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
							"title"    => "No se pudo generar el calendario",
							"message"  => "No se pudo generar el calendario de fechas importantes <br><br> <b>Contacte a su administrador y facilite el <u>número de seguimiento:</u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
						];
		}
		else
		{
			$response = [
							"response" => "error",
							"title"    => "No se pudo generar el calendario",
							"message"  => "No se pudo generar el calendario. <br> CÓDIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador y envíe una captura del error </strong>"
						];
		}

		print_r(json_encode($response));
	}
}, $entidad."_descargar_fechas_importantes");

// ================== GET QUIZZES ======================

$router->map('GET', "$entidad/cursos/clases/quizzes_por_clase/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$quizzes_clase)
    {
        $id_webinar = $_REQUEST["id_webinar"];
        $id_clase = $_REQUEST["id_clase"];
        $id_usuario = $_REQUEST["id_usuario"];

        if(!$id_webinar || !$id_clase || !$id_usuario)
        {
            $codigo_error = "ERR-000000000 | Parámetros requeridos";
            $mensaje_error = "Se requieren id_webinar, id_clase e id_usuario";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

		$usuario_webinar = $database->get("TBL_WEBINARS_USUARIOS", 
			"*", 
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_USUARIO_PUBLICO" => $id_usuario
			]
		);

		if(!$usuario_webinar)
		{
			$codigo_error = "ERR-000000000 | Usuario webinar no encontrado";
			$mensaje_error = "No se encontró el usuario webinar correspondiente";
			$tipo_error = "VALIDACIÓN DE PARÁMETROS";
			return false;
		}

        $quizzes_clase = $database->select("TBL_WEBINARS_CURSOS_CLASES_QUIZZES",
            [
                "[><]TBL_WEBINARS_CURSOS_QUIZZES" => ["ID_QUIZZ" => "ID"],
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
                "TBL_WEBINARS_CURSOS_QUIZZES.DESCRIPCION",
            ],
            [
                "TBL_WEBINARS_CURSOS_CLASES_QUIZZES.ID_INSTANCIA" => $INSTANCIA,
                "TBL_WEBINARS_CURSOS_CLASES_QUIZZES.ID_WEBINAR" => $id_webinar,
                "TBL_WEBINARS_CURSOS_CLASES_QUIZZES.ID_CLASE" => $id_clase,
                "TBL_WEBINARS_CURSOS_CLASES_QUIZZES.ARCHIVADO" => 0,
                "TBL_WEBINARS_CURSOS_QUIZZES.ARCHIVADO" => 0,
                "ORDER" => ["TBL_WEBINARS_CURSOS_CLASES_QUIZZES.ORDEN" => "ASC"]
            ]
        );

        // Procesar los resultados para determinar si está entregado
        foreach($quizzes_clase as &$quiz)
        {
            // Verificar si existe una calificación para este usuario y quiz
            $calificacion_existe = $database->has("TBL_WEBINARS_CURSOS_QUIZZES_CALIFICACIONES",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_QUIZZ" => $quiz["ID_QUIZZ"],
                    "ID_USUARIO" => $usuario_webinar["ID"],
                    "ARCHIVADO" => 0
                ]
            );
            
            $quiz["ENTREGADO"] = $calificacion_existe ? 1 : 0;
            
            // Si está entregado, obtener la información de la calificación
            if($calificacion_existe)
            {
                $calificacion_info = $database->get("TBL_WEBINARS_CURSOS_QUIZZES_CALIFICACIONES",
                    ["CALIFICACION", "COMENTARIOS", "FECHA_CREACION"],
                    [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_QUIZZ" => $quiz["ID_QUIZZ"],
                        "ID_USUARIO" => $usuario_webinar["ID"],
                        "ARCHIVADO" => 0
                    ]
                );
                
                if($calificacion_info)
                {
                    $quiz["CALIFICACION"] = $calificacion_info["CALIFICACION"];
                    $quiz["COMENTARIOS"] = $calificacion_info["COMENTARIOS"];
                    $quiz["FECHA_ENTREGA"] = $calificacion_info["FECHA_CREACION"];
                }
            }
        }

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
                        "message" => "Se han obtenido los quizzes de la clase correctamente",
                        "data" => $quizzes_clase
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
                                    "RUTA_SERVICIO" => "GET::/cursos/clases/quizzes_por_clase/",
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
}, $entidad."_get_quizzes_por_clase");

$router->map('GET', "$entidad/cursos/clases/quiz_preguntas/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$preguntas_quiz)
    {
        $id_quiz = $_REQUEST["id_quiz"];

        if(!$id_quiz)
        {
            $codigo_error = "ERR-000000000 | Parámetro requerido";
            $mensaje_error = "Se requiere id_quiz";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // Verificar que el quiz existe
        $quiz_existe = $database->has("TBL_WEBINARS_CURSOS_QUIZZES",
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID" => $id_quiz,
                "ARCHIVADO" => 0
            ]
        );

        if(!$quiz_existe)
        {
            $codigo_error = "ERR-000000000 | Quiz no encontrado";
            $mensaje_error = "No existe un quiz con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // Obtener las preguntas del quiz
        $preguntas = $database->select("TBL_WEBINARS_CURSOS_QUIZZES_PREGUNTAS", "*",
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_QUIZZ" => $id_quiz,
				"ARCHIVADO" => 0,
				"ORDER" => ["ID" => "ASC"]
			]
		);

		$preguntas_quiz = [];
		foreach($preguntas as $pregunta)
		{
			// Determinar el tipo de pregunta basado en el campo ES_ABIERTA
			if($pregunta["ES_ABIERTA"] == 1)
			{
				$pregunta["TIPO"] = "abierta";
				// Para preguntas abiertas, obtener las respuestas correctas
				$respuestas_correctas = $database->select("TBL_WEBINARS_CURSOS_QUIZZES_RESPUESTAS", "*",
					[
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_PREGUNTA" => $pregunta["ID"],
						"ARCHIVADO" => 0,
						"ORDER" => ["ID" => "ASC"]
					]
				);
				$pregunta["RESPUESTAS"] = $respuestas_correctas;
			}
			else
			{
				$pregunta["TIPO"] = "opcion_multiple";
				// Obtener las respuestas para preguntas de opción múltiple
				$respuestas = $database->select("TBL_WEBINARS_CURSOS_QUIZZES_RESPUESTAS", "*",
					[
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_PREGUNTA" => $pregunta["ID"],
						"ARCHIVADO" => 0,
						"ORDER" => ["ID" => "ASC"]
					]
				);
				$pregunta["RESPUESTAS"] = $respuestas;
			}

			$preguntas_quiz[] = $pregunta;
		}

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
                        "message" => "Se han obtenido las preguntas del quiz correctamente",
                        "data" => $preguntas_quiz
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
                                    "RUTA_SERVICIO" => "GET::/cursos/clases/quiz_preguntas/",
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
}, $entidad."_get_quiz_preguntas");

$router->map('POST', "$entidad/cursos/clases/quiz_respuestas/", function(){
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
        $respuestas = $data["respuestas"]; // Array de respuestas

        if(!$id_quiz || !$id_usuario || !$respuestas)
        {
            $codigo_error = "ERR-000000000 | Parámetros requeridos";
            $mensaje_error = "Se requieren id_quiz, id_usuario y respuestas";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if(!is_array($respuestas))
        {
            $codigo_error = "ERR-000000000 | Formato incorrecto";
            $mensaje_error = "Las respuestas deben ser un array";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

		$usuario_webinar = $database->get("TBL_WEBINARS_USUARIOS", 
			"*", 
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_USUARIO_PUBLICO" => $id_usuario
			]
		);

		if(!$usuario_webinar)
		{
			$codigo_error = "ERR-000000000 | Usuario webinar no encontrado";
			$mensaje_error = "No se encontró el usuario webinar correspondiente";
			$tipo_error = "VALIDACIÓN DE PARÁMETROS";
			return false;
		}

        // Verificar que el quiz existe
        $quiz_existe = $database->has("TBL_WEBINARS_CURSOS_QUIZZES",
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID" => $id_quiz,
                "ARCHIVADO" => 0
            ]
        );

        if(!$quiz_existe)
        {
            $codigo_error = "ERR-000000000 | Quiz no encontrado";
            $mensaje_error = "No existe un quiz con este ID";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $respuestas_procesadas = 0;
        $respuestas_correctas = 0;
        $total_preguntas = count($respuestas);

		function normalizar_texto($texto) 
		{
			$texto = strtolower($texto);

			$texto = str_replace(
				['á', 'é', 'í', 'ó', 'ú', 'ñ', 'ü', 'ç'],
				['a', 'e', 'i', 'o', 'u', 'n', 'u', 'c'],
				$texto
			);

			$texto = preg_replace('/[^a-z0-9\s]/', '', $texto);
			$texto = preg_replace('/\s+/', ' ', $texto);
			$texto = trim($texto);

			return $texto;
		}

                // Procesar cada respuesta
                foreach($respuestas as $respuesta_data)
                {
                    $id_pregunta = $respuesta_data["id_pregunta"];
                    $respuesta_texto = $respuesta_data["respuesta"];
                    $id_respuesta_seleccionada = isset($respuesta_data["id_respuesta"]) ? $respuesta_data["id_respuesta"] : null;

                    // Verificar que la pregunta existe
                    $pregunta_existe = $database->has("TBL_WEBINARS_CURSOS_QUIZZES_PREGUNTAS",
                        [
                            "ID_INSTANCIA" => $INSTANCIA,
                            "ID" => $id_pregunta,
                            "ID_QUIZZ" => $id_quiz,
                            "ARCHIVADO" => 0
                        ]
                    );

                    if(!$pregunta_existe)
                    {
                        $codigo_error = "ERR-000000000 | Pregunta no encontrada";
                        $mensaje_error = "La pregunta ID $id_pregunta no existe en este quiz";
                        $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                        return false;
                    }

                    // Obtener información de la pregunta para determinar si es abierta
                    $pregunta_info = $database->get("TBL_WEBINARS_CURSOS_QUIZZES_PREGUNTAS",
                        ["ES_ABIERTA"],
                        [
                            "ID_INSTANCIA" => $INSTANCIA,
                            "ID" => $id_pregunta,
                            "ID_QUIZZ" => $id_quiz,
                            "ARCHIVADO" => 0
                        ]
                    );

                    // Determinar si la respuesta es correcta
                    $es_correcta = 0;
                    if($pregunta_info && $pregunta_info["ES_ABIERTA"] == 1)
                    {
                        // Es una pregunta abierta - verifica si la respuesta del usuario coincide con la respuesta correcta
                        if(!empty($respuesta_texto))
                        {
                            $respuesta_correcta_db = $database->get("TBL_WEBINARS_CURSOS_QUIZZES_RESPUESTAS",
								["RESPUESTA"],
								[
									"ID_INSTANCIA" => $INSTANCIA,
									"ID_PREGUNTA" => $id_pregunta,
									"CORRECTA" => 1,
									"ARCHIVADO" => 0
								]
							);

							$error_info = $database->error();
							if($error_info[2])
							{
								$codigo_error = "BD-000000010 | " . $error_info[1];
								$mensaje_error = $error_info[2];
								$tipo_error = "CONSULTA SQL";
								return false;
							}

							if($respuesta_correcta_db)
							{
								$respuesta_correcta_texto = trim($respuesta_correcta_db["RESPUESTA"]);
								$respuesta_usuario_texto = trim($respuesta_texto);
								
								$respuesta_correcta_normalizada = normalizar_texto($respuesta_correcta_texto);
								$respuesta_usuario_normalizada = normalizar_texto($respuesta_usuario_texto);

								if(strpos($respuesta_correcta_normalizada, $respuesta_usuario_normalizada) !== false ||
								strpos($respuesta_usuario_normalizada, $respuesta_correcta_normalizada) !== false)
								{
									$es_correcta = 1;
									$respuestas_correctas++;
								}
							}
                        }
                    }
                    else
                    {
                        // Es una pregunta de opción múltiple
                        if($id_respuesta_seleccionada)
                        {
                            $respuesta_correcta = $database->get("TBL_WEBINARS_CURSOS_QUIZZES_RESPUESTAS",
                                ["CORRECTA"],
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID" => $id_respuesta_seleccionada,
                                    "ARCHIVADO" => 0
                                ]
                            );

							$error_info = $database->error();
							if($error_info[2])
							{
								$codigo_error = "BD-000000011 | " . $error_info[1];
								$mensaje_error = $error_info[2];
								$tipo_error = "CONSULTA SQL";
								return false;
							}

                            if($respuesta_correcta && $respuesta_correcta["CORRECTA"] == 1)
                            {
                                $es_correcta = 1;
                                $respuestas_correctas++;
                            }
                        }
                    }

            // Eliminar respuesta anterior si existe
            $database->update("TBL_WEBINARS_CURSOS_QUIZZES_RESPUESTAS_USUARIOS",
                ["ARCHIVADO" => 1],
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_USUARIO" => $usuario_webinar["ID"],
                    "ID_PREGUNTA" => $id_pregunta,
                    "ARCHIVADO" => 0
                ]
            );

			$error_info = $database->error();
			if($error_info[2])
			{
				$codigo_error = "BD-000000012 | " . $error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

            // Insertar nueva respuesta
            $database->insert("TBL_WEBINARS_CURSOS_QUIZZES_RESPUESTAS_USUARIOS",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_USUARIO" => $usuario_webinar["ID"],
                    "ID_PREGUNTA" => $id_pregunta,
                    "RESPUESTA" => $respuesta_texto,
                    "ES_CORRECTA" => $es_correcta
                ]
            );

			$error_info = $database->error();
			if($error_info[2])
			{
				$codigo_error = "BD-000000013 | " . $error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

            $respuestas_procesadas++;
        }

        // Calcular calificación
        $calificacion = $total_preguntas > 0 ? round(($respuestas_correctas / $total_preguntas) * 100) : 0;

        // Eliminar calificación anterior si existe
        $database->update("TBL_WEBINARS_CURSOS_QUIZZES_CALIFICACIONES",
            ["ARCHIVADO" => 1],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_QUIZZ" => $id_quiz,
                "ID_USUARIO" => $usuario_webinar["ID"],
                "ARCHIVADO" => 0
            ]
        );

        // Insertar nueva calificación
        $database->insert("TBL_WEBINARS_CURSOS_QUIZZES_CALIFICACIONES",
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_QUIZZ" => $id_quiz,
                "ID_USUARIO" => $usuario_webinar["ID"],
                "CALIFICACION" => $respuestas_correctas,
                "COMENTARIOS" => "Quiz completado correctamente"
            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000000 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $other_returns["respuestas_procesadas"] = $respuestas_procesadas;
        $other_returns["respuestas_correctas"] = $respuestas_correctas;
        $other_returns["total_preguntas"] = $total_preguntas;
        $other_returns["calificacion"] = $calificacion;

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Quiz completado exitosamente!",
                        "message" => "Se ha guardado tu quiz con una calificación de ".$other_returns["calificacion"]."%",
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
                                    "RUTA_SERVICIO" => "POST::/cursos/clases/quiz_respuestas/",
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
                            "title" =>  "No se pudo guardar el quiz",
                            "message" => "No se pudo guardar el quiz <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudo guardar el quiz",
                            "message" => "No se pudo guardar el quiz. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_post_quiz_respuestas");

$router->map('GET', "$entidad/cursos/quizzes_curso/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id_webinar = $_REQUEST["id_webinar"];
    $id_usuario = $_REQUEST["id_usuario"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$quizzes_curso, $id_webinar, $id_usuario)
    {
		$usuario_webinar = $database->get("TBL_WEBINARS_USUARIOS", 
			"*", 
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_USUARIO_PUBLICO" => $id_usuario
			]
		);

		if(!$usuario_webinar)
		{
			$codigo_error = "ERR-000000000 | Usuario webinar no encontrado";
			$mensaje_error = "No se encontró el usuario webinar correspondiente";
			$tipo_error = "VALIDACIÓN DE PARÁMETROS";
			return false;
		}

        // Obtener todos los quizzes del curso con información de las clases
        $quizzes_data = $database->select("TBL_WEBINARS_CURSOS_CLASES_QUIZZES",
            [
                "[><]TBL_WEBINARS_CURSOS_QUIZZES" => ["ID_QUIZZ" => "ID"],
                "[><]TBL_WEBINARS_CURSOS_DETALLES_CLASES" => ["TBL_WEBINARS_CURSOS_CLASES_QUIZZES.ID_CLASE" => "ID"]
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
                "TBL_WEBINARS_CURSOS_QUIZZES.DESCRIPCION",
                "TBL_WEBINARS_CURSOS_DETALLES_CLASES.TITULO(CLASE_TITULO)",
                "TBL_WEBINARS_CURSOS_DETALLES_CLASES.ID(CLASE_ID)"
            ],
            [
                "TBL_WEBINARS_CURSOS_CLASES_QUIZZES.ID_INSTANCIA" => $INSTANCIA,
                "TBL_WEBINARS_CURSOS_CLASES_QUIZZES.ID_WEBINAR" => $id_webinar,
                "TBL_WEBINARS_CURSOS_CLASES_QUIZZES.ARCHIVADO" => 0,
                "TBL_WEBINARS_CURSOS_QUIZZES.ARCHIVADO" => 0,
                "TBL_WEBINARS_CURSOS_DETALLES_CLASES.ARCHIVADO" => 0,
                "ORDER" => ["TBL_WEBINARS_CURSOS_CLASES_QUIZZES.ORDEN" => "ASC"]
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

        // Agrupar por quiz y recopilar clases
        $quizzes_agrupados = [];
        foreach($quizzes_data as $quiz_data)
        {
            $quiz_id = $quiz_data["ID_QUIZZ"];
            
            if(!isset($quizzes_agrupados[$quiz_id]))
            {
                $quizzes_agrupados[$quiz_id] = [
                    "ID_QUIZZ" => $quiz_data["ID_QUIZZ"],
                    "NOMBRE_QUIZ" => $quiz_data["NOMBRE_QUIZ"],
                    "DESCRIPCION" => $quiz_data["DESCRIPCION"],
                    "FECHA_INICIO" => $quiz_data["FECHA_INICIO"],
                    "FECHA_FIN" => $quiz_data["FECHA_FIN"],
                    "OBLIGATORIO" => $quiz_data["OBLIGATORIO"],
                    "ORDEN" => $quiz_data["ORDEN"],
                    "CLASES" => []
                ];
            }
            
            // Agregar clase a este quiz
            $quizzes_agrupados[$quiz_id]["CLASES"][] = [
                "ID_CLASE" => $quiz_data["ID_CLASE"],
                "CLASE_ID" => $quiz_data["CLASE_ID"],
                "CLASE_TITULO" => $quiz_data["CLASE_TITULO"]
            ];
        }

        // Convertir a array indexado y agregar información de calificación
        $quizzes_curso = [];
        foreach($quizzes_agrupados as $quiz_id => $quiz_info)
        {
            // Verificar si existe una calificación para este usuario y quiz
            $calificacion_existe = $database->has("TBL_WEBINARS_CURSOS_QUIZZES_CALIFICACIONES",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_USUARIO" => $usuario_webinar["ID"],
                    "ID_QUIZZ" => $quiz_id
                ]
            );

            $quiz_info["ENTREGADO"] = $calificacion_existe ? 1 : 0;

            if($calificacion_existe)
            {
                $calificacion_info = $database->get("TBL_WEBINARS_CURSOS_QUIZZES_CALIFICACIONES",
                    ["CALIFICACION", "COMENTARIOS", "FECHA_CREACION"],
                    [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_USUARIO" => $usuario_webinar["ID"],
                        "ID_QUIZZ" => $quiz_id
                    ]
                );

                if($calificacion_info)
                {
                    $quiz_info["CALIFICACION"] = $calificacion_info["CALIFICACION"];
                    $quiz_info["COMENTARIOS"] = $calificacion_info["COMENTARIOS"];
                    $quiz_info["FECHA_ENTREGA"] = $calificacion_info["FECHA_CREACION"];
                }
            }

            // Formatear fechas
            if($quiz_info["FECHA_FIN"])
            {
                $quiz_info["FECHA_FIN_FORMATEADA"] = date('d/m/Y', strtotime($quiz_info["FECHA_FIN"]));
            }

            $quizzes_curso[] = $quiz_info;
        }

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Quizzes obtenidos correctamente!",
                        "message" => "Se han obtenido los quizzes del curso correctamente",
                        "data" => $quizzes_curso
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
                                    "RUTA_SERVICIO" => "GET::/cursos/quizzes_curso/",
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
}, $entidad."_get_quizzes_curso");

$router->map('GET', "$entidad/cursos/clases/quiz_respuestas_usuario/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id_quiz = $_REQUEST["id_quiz"];
    $id_usuario = $_REQUEST["id_usuario"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$respuestas_usuario, $id_quiz, $id_usuario)
    {
		$usuario_webinar = $database->get("TBL_WEBINARS_USUARIOS", 
			"*", 
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_USUARIO_PUBLICO" => $id_usuario
			]
		);

		if(!$usuario_webinar)
		{
			$codigo_error = "ERR-000000000 | Usuario webinar no encontrado";
			$mensaje_error = "No se encontró el usuario webinar correspondiente";
			$tipo_error = "VALIDACIÓN DE PARÁMETROS";
			return false;
		}

        // Obtener las respuestas del usuario para este quiz
        $respuestas_data = $database->select("TBL_WEBINARS_CURSOS_QUIZZES_RESPUESTAS_USUARIOS",
            [
                "ID_PREGUNTA",
                "RESPUESTA",
                "ES_CORRECTA"
            ],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_USUARIO" => $usuario_webinar["ID"],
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

        // Filtrar solo las respuestas de este quiz específico
        $respuestas_usuario = [];
        foreach($respuestas_data as $respuesta_data)
        {
            // Verificar que la pregunta pertenece a este quiz
            $pregunta_quiz = $database->get("TBL_WEBINARS_CURSOS_QUIZZES_PREGUNTAS",
                ["ID_QUIZZ"],
                [
                    "ID" => $respuesta_data["ID_PREGUNTA"],
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ARCHIVADO" => 0
                ]
            );

            if($pregunta_quiz && $pregunta_quiz["ID_QUIZZ"] == $id_quiz)
            {
                $respuestas_usuario[$respuesta_data["ID_PREGUNTA"]] = [
                    "id_pregunta" => $respuesta_data["ID_PREGUNTA"],
                    "respuesta" => $respuesta_data["RESPUESTA"],
                    "es_correcta" => $respuesta_data["ES_CORRECTA"]
                ];
            }
        }

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Respuestas obtenidas correctamente!",
                        "message" => "Se han obtenido las respuestas del usuario correctamente",
                        "data" => $respuestas_usuario
                    ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO, &$id_usuario)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/cursos/clases/quiz_respuestas_usuario/",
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
}, $entidad."_get_quiz_respuestas_usuario");


//Webinar gratuito

$router->map('POST', "$entidad/inscripcion_webinar_gratis/", function ()
{
    global $database, $INSTANCIA, $USUARIO, $mailjet, $mailjet_resources;

    header('Content-Type: application/json; charset=utf-8');

    $respuesta = false;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $error_info = null;
    $id_error = null;

    $data = null;

    $json = file_get_contents('php://input');
    $body = json_decode($json, true);

    $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, &$error_info, &$data, $INSTANCIA, $body, $mailjet, $mailjet_resources)
    {
        $email = isset($body['email']) ? trim($body['email']) : '';
        $id_webinar = isset($body['id_webinar']) ? (int)$body['id_webinar'] : 0;

        $nombre = isset($body['nombre']) ? trim($body['nombre']) : '';
        $apellido = isset($body['apellido']) ? trim($body['apellido']) : '';
        $telefono = isset($body['telefono']) ? trim($body['telefono']) : '';

        $global_reposerver = isset($body['global_reposerver']) ? trim($body['global_reposerver']) : '';

        $modalidad_asistencia = isset($body['modalidad_asistencia']) ? trim($body['modalidad_asistencia']) : '';
        $lugar_inscripcion = isset($body['lugar_inscripcion']) ? trim($body['lugar_inscripcion']) : 'sitio';
        $tipo_de_pago = isset($body['tipo_de_pago']) ? trim($body['tipo_de_pago']) : 'cupon';
        $cupon = array_key_exists('cupon', $body) ? $body['cupon'] : null;

        if($email === '')
        {
            $codigo_error = 'NDC-2001';
            $mensaje_error = 'Parámetro requerido: email.';
            $tipo_error = 'VALIDACIÓN DE PARÁMETROS';
            return false;
        }

        if($id_webinar <= 0)
        {
            $codigo_error = 'NDC-2002';
            $mensaje_error = 'Parámetro requerido: id_webinar válido.';
            $tipo_error = 'VALIDACIÓN DE PARÁMETROS';
            return false;
        }

        if(mb_strlen($email) > 50)
        {
            $codigo_error = 'NDC-2109';
            $mensaje_error = 'El email no debe exceder 50 caracteres.';
            $tipo_error = 'VALIDACIÓN DE PARÁMETROS';
            return false;
        }

        $detalle = $database->get("TBL_WEBINARS_CURSOS_DETALLES", [
                                                                        "ID",
                                                                        "ID_WEBINAR",
                                                                        "COSTO"
                                                                    ], [
                                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                                        "ID" => $id_webinar
                                                                    ]);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = 'BDC-2201';
            $mensaje_error = $error_info[2];
            $tipo_error = 'CONSULTA SQL';
            return false;
        }

        if(!$detalle)
        {
            $codigo_error = 'NDC-2202';
            $mensaje_error = 'La fecha seleccionada no existe.';
            $tipo_error = 'VALIDACIÓN DE NEGOCIO';
            return false;
        }

        if((float)$detalle['COSTO'] > 0)
        {
            $codigo_error = 'NDC-2203';
            $mensaje_error = 'Este curso no es gratuito.';
            $tipo_error = 'VALIDACIÓN DE NEGOCIO';
            return false;
        }

        $id_curso = isset($detalle["ID_WEBINAR"]) ? (int)$detalle["ID_WEBINAR"] : 0;

        $usuario = $database->get("TBL_WEBINARS_USUARIOS", [
                                                                "ID",
                                                                "NOMBRE",
                                                                "APELLIDO",
                                                                "EMAIL",
                                                                "TELEFONO"
                                                            ], [
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "EMAIL" => $email
                                                            ]);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = 'BDC-2003';
            $mensaje_error = $error_info[2];
            $tipo_error = 'CONSULTA SQL';
            return false;
        }

        if(!$usuario || !isset($usuario["ID"]))
        {
            if($nombre === '')
            {
                $codigo_error = 'NDC-2101';
                $mensaje_error = 'Parámetro requerido: nombre.';
                $tipo_error = 'VALIDACIÓN DE PARÁMETROS';
                return false;
            }

            if($apellido === '')
            {
                $codigo_error = 'NDC-2102';
                $mensaje_error = 'Parámetro requerido: apellido.';
                $tipo_error = 'VALIDACIÓN DE PARÁMETROS';
                return false;
            }

            if($telefono === '')
            {
                $codigo_error = 'NDC-2103';
                $mensaje_error = 'Parámetro requerido: telefono.';
                $tipo_error = 'VALIDACIÓN DE PARÁMETROS';
                return false;
            }

            if(mb_strlen($nombre) > 50)
            {
                $codigo_error = 'NDC-2106';
                $mensaje_error = 'El nombre no debe exceder 50 caracteres.';
                $tipo_error = 'VALIDACIÓN DE PARÁMETROS';
                return false;
            }

            if(mb_strlen($apellido) > 50)
            {
                $codigo_error = 'NDC-2107';
                $mensaje_error = 'El apellido no debe exceder 50 caracteres.';
                $tipo_error = 'VALIDACIÓN DE PARÁMETROS';
                return false;
            }

            if(mb_strlen($telefono) > 20)
            {
                $codigo_error = 'NDC-2108';
                $mensaje_error = 'El teléfono no debe exceder 20 caracteres.';
                $tipo_error = 'VALIDACIÓN DE PARÁMETROS';
                return false;
            }

            $database->insert("TBL_WEBINARS_USUARIOS", [
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "NOMBRE" => $nombre,
                                                            "APELLIDO" => $apellido,
                                                            "TELEFONO" => $telefono,
                                                            "EMAIL" => $email
                                                        ]);

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = 'BDC-2111';
                $mensaje_error = $error_info[2];
                $tipo_error = 'CONSULTA SQL';
                return false;
            }

            $id_usuario = (int)$database->id();

            $usuario = [
                            "ID" => $id_usuario,
                            "NOMBRE" => $nombre,
                            "APELLIDO" => $apellido,
                            "EMAIL" => $email,
                            "TELEFONO" => $telefono
                        ];
        }
        else
        {
            $id_usuario = (int)$usuario["ID"];
        }

        $ya_inscrito = $database->has("TBL_WEBINARS_PAGO", [
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ID_WEBINAR" => $id_webinar,
                                                                "ID_USUARIO" => $id_usuario,
                                                                "OR" => [
                                                                            "STATUS" => [
                                                                                            "plazos",
                                                                                            "pagada"
                                                                                        ]
                                                                        ]
                                                            ]);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = 'BDC-2005';
            $mensaje_error = $error_info[2];
            $tipo_error = 'CONSULTA SQL';
            return false;
        }

        if($ya_inscrito)
        {
            $codigo_error = 'NDC-2006';
            $mensaje_error = 'Ya estas inscrito a esta fecha, revisa tu correo para obtener mas informacino.';
            $tipo_error = 'VALIDACIÓN DE USUARIO';
            return false;
        }

        $notificacion = md5(date('YmdHis') . '-' . $id_webinar . '-' . $id_usuario);

        $database->insert("TBL_WEBINARS_PAGO", [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID_WEBINAR" => $id_webinar,
                                                    "ID_USUARIO" => $id_usuario,
                                                    "STATUS" => "pagada",
                                                    "NOTIFICACION" => $notificacion,
                                                    "MODALIDAD_ASISTENCIA" => $modalidad_asistencia,
                                                    "CUPON" => $cupon,
                                                    "TIPO_DE_PAGO" => $tipo_de_pago,
                                                    "TOTAL" => 0,
                                                    "LUGAR_INSCRIPCION" => $lugar_inscripcion
                                                ]);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = 'BDC-2007';
            $mensaje_error = $error_info[2];
            $tipo_error = 'CONSULTA SQL';
            return false;
        }

        $id_pago = (int)$database->id();

        $curso = $database->get("TBL_WEBINARS_CURSOS", [
                                                            "ID",
                                                            "NOMBRE",
                                                            "IMAGEN",
                                                            "LINK_WHATSAPP"
                                                        ], [
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ID" => $id_curso
                                                        ]);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = 'BDC-3205';
            $mensaje_error = $error_info[2];
            $tipo_error = 'CONSULTA SQL';
            return false;
        }

        if(!$curso)
        {
            $codigo_error = 'NDC-3206';
            $mensaje_error = 'No se encontró la información del curso.';
            $tipo_error = 'VALIDACIÓN DE NEGOCIO';
            return false;
        }

        $img = !empty($curso["IMAGEN"]) ? $curso["IMAGEN"] : '';
        $imagen_curso = ($global_reposerver !== '' && $img !== '') ? rtrim($global_reposerver, '/') . "/public/" . ltrim($img, '/') : '';

        $template_id = 7621654;
        $subject = "Bienvenido a tu nuevo webinar gratuito";

        $vars = [
                    "grupo_wa" => $curso["LINK_WHATSAPP"] ? $curso["LINK_WHATSAPP"] : "",
                    "imagen_curso" => $imagen_curso,
                    "nombre_webinar" => $curso["NOMBRE"] ? $curso["NOMBRE"] : ""
                ];

        $nombre_dest = trim(($usuario["NOMBRE"] ?? '') . ' ' . ($usuario["APELLIDO"] ?? ''));
        if($nombre_dest === '')
        {
            $nombre_dest = $email;
        }

        $mj_body = [
                        "Messages" => [
                                        [
                                            "From" => [
                                                        "Email" => "noreplay@clevercloud.mx",
                                                        "Name" => "Food for Life"
                                                    ],
                                            "To" => [
                                                        [
                                                            "Email" => $email,
                                                            "Name" => $nombre_dest
                                                        ]
                                                    ],
                                            "TemplateID" => $template_id,
                                            "TemplateLanguage" => true,
                                            "Subject" => $subject,
                                            "Variables" => $vars
                                        ]
                                    ]
                    ];

        $email_result = $mailjet->post($mailjet_resources::$Email, ["body" => $mj_body]);
        $mj_data = $email_result ? $email_result->getData() : null;

        $status = $mj_data["Messages"][0]["Status"] ?? null;

        if($status !== "success")
        {
            $codigo_error = 'SOP-3207';
            $mensaje_error = 'Mailjet no confirmó envío exitoso.';
            $tipo_error = 'ENVIO DE CORREO';
            return false;
        }

        $data = [
                    "id_pago" => $id_pago,
                    "id_webinar" => $id_webinar,
                    "id_usuario" => $id_usuario,
                    "email" => $usuario["EMAIL"],
                    "usuario" => $nombre_dest,
                    "status" => "pagada",
                    "mailjet" => [
                                    "template_id" => $template_id,
                                    "variables" => $vars
                                ]
                ];

        return true;

    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Inscripción creada correctamente!",
                        "message" => "La inscripción se creó correctamente.",
                        "data" => $data
                    ];
    }
    else
    {
        $respuesta_log = $database->action(function ($database) use (&$id_error, &$error_info, $INSTANCIA, $USUARIO, $tipo_error, $codigo_error, $mensaje_error)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
                                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                                    "TIPO" => $tipo_error,
                                                                    "CODIGO" => $codigo_error,
                                                                    "DESCRIPCION" => $mensaje_error,
                                                                    "RUTA_SERVICIO" => "POST::/webinars/inscripcion_webinar_gratis/",
                                                                    "UBICACION_ARCHIVO" => "webinars.php",
                                                                    "USUARIO_INCIDENCIA" => $USUARIO
                                                                ]);

            $error_info = $database->error();
            if($error_info[2])
            {
                return false;
            }

            $id_error = (int)$database->id();
            return true;
        }, true);

        $mensaje_front = $mensaje_error;

        $response = [
                        "response" => "error",
                        "title" => "No se pudo completar la inscripción",
                        "message" => $mensaje_front,
                        "data" => [
                                    "code" => $codigo_error,
                                    "logged" => $respuesta_log ? 1 : 0,
                                    "id_error" => $id_error
                                ]
                    ];
    }

    print_r(json_encode($response));
}, $entidad . "_post_webinars_inscripcion_webinar_gratis");

?>