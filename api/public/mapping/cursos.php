<?php

// =============== RUTA DE SERVICIOS ==================

$entidad = "public/cursos";

// AQUÍ DEBEN DEJARSE LOS ÚLTIMOS CÓDIGOS DE ERROR USADOS. SERÁ UN NÚMERO ÚNICO POR ARCHIVO DE API

// FCV-000001 -- Para validaciones generales
// BDF-000001 -- Para problemas en la BD, nos ayudará a detectar el punto exacto donde está el problema

//================= GET ALL DETALLES CURSOS_EN_LINEA PARA UN USUARIO======

	$router->map('GET',"$entidad/cursos_linea/usuario/",function(){
		global $database, $INSTANCIA;
		//$data=$database->select("TBL_CUSTOM_CURSOS",["[><]TBL_WEBINARS_PAGO" => ["ID" =>"ID_CURSO"]],["IMAGEN","NOMBRE","RESUMEN","DURACION","TBL_CUSTOM_CURSOS.FECHA_ACTUALIZACION","PERMALINK"],["ID_USUARIO" => $_REQUEST["id"]," TBL_WEBINARS_PAGO.ID_INSTANCIA" =>$INSTANCIA]);
		$data=$database->select("TBL_CUSTOM_CURSOS",["[><]TBL_WEBINARS_PAGO" => ["ID" =>"ID_CURSO"]],["IMAGEN","NOMBRE","RESUMEN","DURACION","TBL_CUSTOM_CURSOS.FECHA_ACTUALIZACION","TBL_CUSTOM_CURSOS.ID","PERMALINK","ETIQUETAS"],
		["ID_USUARIO" => $_REQUEST["id"]," TBL_WEBINARS_PAGO.ID_INSTANCIA" =>$INSTANCIA, "TBL_CUSTOM_CURSOS.ARCHIVADO" => 0, "TBL_WEBINARS_PAGO.ARCHIVADO" => 0, "STATUS" => ["pagada", "pagado"] ]);
		$response=array("response"=>"success","data"=>$data);
		print_r(json_encode($response));
	},$entidad."_get_cursos_linea_usuario");

//================= GET CURSOS QUE COINCIDAN CON SU ETIQUETA (RECOMENDACIONES)
	$router->map('GET',"$entidad/cursos_linea/recomendaciones/",function(){
		global $database, $INSTANCIA;
		$data = $database->select("TBL_CUSTOM_CURSOS",["IMAGEN","NOMBRE","RESUMEN","DURACION","TBL_CUSTOM_CURSOS.FECHA_ACTUALIZACION","PERMALINK","ETIQUETAS"],["ID_INSTANCIA" =>$INSTANCIA, "ACTIVO" => 1, "ARCHIVADO" => 0, "PERMALINK[!]" => [$_REQUEST["permalink1"],$_REQUEST["permalink2"],$_REQUEST["permalink3"],$_REQUEST["permalink4"]], "ETIQUETAS[~]" => [$_REQUEST["etiqueta1"],$_REQUEST["etiqueta2"],$_REQUEST["etiqueta3"],$_REQUEST["etiqueta4"]]]);
		$response=array("response"=>"success","data"=>$data);
		print_r(json_encode($response));
	},$entidad."_get_cursos_linea_recomendaciones");

// ================ GET SINGLE CURSO BY PERMALINK OR ID ================= 
	$get_cursos_linea = new GetByDBOperation("TBL_CUSTOM_CURSOS");
	$get_cursos_linea->columns ="*";
	$get_cursos_linea->where = ["ID_INSTANCIA"=>$INSTANCIA];
	if (is_numeric($_REQUEST["permalink"])) { // Si es "int" buscamos por ID
		//$get_cursos_linea->where = ["ID" => $_REQUEST["permalink"], "ID_INSTANCIA" => $INSTANCIA];
		$get_cursos_linea->where = ["ID" => $_REQUEST["permalink"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0];
	}
	else { // Si es "string" buscamos por permalink
		//$get_cursos_linea->where = ["PERMALINK" => $_REQUEST["permalink"], "ID_INSTANCIA" => $INSTANCIA];
		$get_cursos_linea->where = ["PERMALINK" => $_REQUEST["permalink"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0];
	}
	$router->map( 'GET', "$entidad/curso_by_permalink/", function(){
		global $get_cursos_linea, $database, $INSTANCIA;
		$response = $get_cursos_linea->execute();

		print_r(json_encode($response));
	}, $entidad."_get_cursos_linea");

// ============= GET ALL MODULOS SINGLE CURSO BY ID CURSO =====================
	$get_modulos_curso = new GetDBOperation("TBL_CUSTOM_CURSOS_MODULOS");
	$get_modulos_curso->columns ="*";
	$get_modulos_curso->where = ["ID_CURSO" => $_REQUEST["id_curso"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0];
	$router->map( 'GET', "$entidad/modulos_curso/", function(){
		global $get_modulos_curso, $database, $INSTANCIA;
		$data = $get_modulos_curso->execute();
		$modulos = $data["data"];
		$porcentaje_completado = 0;
		foreach ($modulos as $key => $value) {
			$clases=$database -> get("TBL_CUSTOM_CURSOS_CLASES",["[><]TBL_CUSTOM_CLASES_USUARIO" => ["ID" =>"ID_CLASE"]],"*",["TBL_CUSTOM_CURSOS_CLASES.ID_MODULO" =>$value["ID"]  ,"TBL_CUSTOM_CURSOS_CLASES.ID_INSTANCIA" =>$INSTANCIA ,"TBL_CUSTOM_CLASES_USUARIO.ID_USUARIO" => $_REQUEST["id_usuario"], "TBL_CUSTOM_CURSOS_CLASES.ARCHIVADO" => 0,
			"ORDER" => ["TBL_CUSTOM_CLASES_USUARIO.FECHA_ACTUALIZACION" => "DESC",]    ]);
			if(!$clases){
				$clases = $database->get("TBL_CUSTOM_CURSOS_CLASES",
					[
						"ID(ID_CLASE)",
						"ID_INSTANCIA",
						"ID_MODULO",
						"NOMBRE",
						"CATEGORIA",
						"ID_BLOG",
						"LINK",
						"NOMBRE_YOUTUBE",
						"YOUTUBE",
						"NOMBRE_DOCUMENTO",
						"DOCUMENTO",
						"INSTRUCCIONES",
						"ORDEN",
						"ARCHIVADO",
						"FECHA_ACTUALIZACION",
						"FECHA_CREACION",
						"USUARIO_CREACION",
						"USUARIO_ACTUALIZACION",
						"TAREA",
						"ID_QUIZZ",
						"PREGUNTAS"
					],
					[
						"ID_MODULO" => $value["ID"]
					]
				);				
			}
			$modulos[$key]["CLASES"]=$clases;
			$contar_clases_vistas = $database->count("TBL_CUSTOM_CURSOS_CLASES",["[><]TBL_CUSTOM_CLASES_USUARIO" => ["ID" =>"ID_CLASE"]],"*",["TBL_CUSTOM_CURSOS_CLASES.ID_MODULO" =>$value["ID"]  ,"TBL_CUSTOM_CURSOS_CLASES.ID_INSTANCIA" =>$INSTANCIA, "TBL_CUSTOM_CLASES_USUARIO.ID_USUARIO" => $_REQUEST["id_usuario"], "TBL_CUSTOM_CURSOS_CLASES.ARCHIVADO" => 0]);
			$contar_clasess= $database->count("TBL_CUSTOM_CURSOS_CLASES","*",["ID_MODULO" => $value["ID"], "ARCHIVADO" => 0]);
			$modulos[$key]["porcentaje"] = round(($contar_clases_vistas/$contar_clasess)*100);
			$porcentaje_completado = $porcentaje_completado + $modulos[$key]["porcentaje"];
		}
		$porcentaje_completado= (int)$porcentaje_completado / ($key+1);
		//$porcentaje_completado = 10/2;
		$response = array("response"=>"success","data"=>$modulos);
		$response["total"] = $porcentaje_completado;
		print_r(json_encode($response));
	}, $entidad."_get_modulos_curso");

//===== GET ALL CLASES SINGLE CURSO ALL MODULOS ====

$router->map( 'GET', "$entidad/clases_all/", function(){
	global $database, $INSTANCIA;
	$id=$_REQUEST["id_curso"];
	$id_curso = $database->get("TBL_CUSTOM_CURSOS_CLASES",["[><]TBL_CUSTOM_CURSOS_MODULOS" => ["ID_MODULO" =>"ID"]],"*",["TBL_CUSTOM_CURSOS_CLASES.ID" => $id,"TBL_CUSTOM_CURSOS_MODULOS.ID_INSTANCIA" =>$INSTANCIA]);
	$data = $database->query('select ID,NOMBRE from TBL_CUSTOM_CURSOS_MODULOS where ID_CURSO ='. $id_curso["ID_CURSO"] . ' and ARCHIVADO = 0 order by ORDEN ASC')->fetchAll();
	//var_dump($data);
	$response = array();
	foreach ($data as $key => $value) {
			$clases = $database -> select("TBL_CUSTOM_CURSOS_CLASES","*",["ID_MODULO" => $value["ID"], "ARCHIVADO" => 0, "ORDER" => ["TBL_CUSTOM_CURSOS_CLASES.ORDEN" => "ASC"]]);
			$response[$key]["MODULO"] = $value;
			$response[$key]["MODULO"]["CLASES"] = $clases;
		foreach($clases as $k => $v){
			$clases_usuario = $database -> get("TBL_CUSTOM_CLASES_USUARIO","*",["ID_CLASE" => $v["ID"],"ID_USUARIO" => $_REQUEST["id_usuario"]]);
			if ($clases_usuario) {
				$response[$key]["MODULO"]["CLASES"][$k]["VISTO"] = $clases_usuario["VISTO"];
			}else {
				$response[$key]["MODULO"]["CLASES"][$k]["VISTO"] = 0;
			}
		}
	}
	//$response["last"] = $database->last();
	print_r(json_encode($response));
}, $entidad."_get_all_clases");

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

//=====GET SINGLE CLASE ID ====
$router->map( 'GET', "$entidad/clase_by_id/", function(){
	global $database, $INSTANCIA;
	$id=$_REQUEST["id_clase"];
	$data = $database->get("TBL_CUSTOM_CURSOS_CLASES","*",["TBL_CUSTOM_CURSOS_CLASES.ID" => $id,"ID_INSTANCIA" =>$INSTANCIA]);
	$response =$data;
	$link = $data["LINK"];
	//$link="https://vimeo.com/380886323";
	$video_id = explode("?v=",$link);
	$video_id = $video_id[1];
	//var_dump($video_id);
	$response["ID_VIDEO"] = $video_id;
	$response["TIPO"] ="YOUTUBE";
	if($video_id == NULL){
		$response["TIPO"]="VIMEO";
		$vimeo = (int) substr(parse_url($link, PHP_URL_PATH), 1);
		$response["ID_VIDEO"] = $vimeo;
	}
	//var_dump($database->last());
	print_r(json_encode($response));
}, $entidad."_get_single_clases");

// ============= UPDATE CLASE_USUARIO ===============
$router->map( 'GET', "$entidad/clase_vista/", function(){
	global $database, $INSTANCIA;
	$id=$_REQUEST["id_clase"];
	$id_usuario = $_REQUEST["id_usuario"];
	$data = $database->get("TBL_CUSTOM_CLASES_USUARIO","*",["ID_CLASE" => $id,"ID_USUARIO" => $id_usuario,"ID_INSTANCIA" =>$INSTANCIA,"VISTO" => 1]);
	$response =$data;
	//var_dump($data);
	if(!$data){
		$database->insert("TBL_CUSTOM_CLASES_USUARIO",["ID_CLASE" => $id,"ID_USUARIO" => $id_usuario,"ID_INSTANCIA" =>$INSTANCIA,"VISTO" => 1]);
		$response =array("response"=>"success"); 
		//var_dump($database->last());
	}
	print_r(json_encode($response));
}, $entidad."_clase_usuario");

// ============= GET ALL DOCUMENTOS ===============
$router->map( 'GET', "$entidad/documentos/", function(){
	global $database, $INSTANCIA;
	$id=$_REQUEST["id_modulo"];
	$data = $database->select("TBL_CUSTOM_CURSOS_ARCHIVOS","*",["ID_MODULO" => $id,"ID_INSTANCIA" =>$INSTANCIA, "ARCHIVADO" => 0]);
	$response =$data;
	print_r(json_encode($response));
}, $entidad."_get_documentos");

// ============= GET  PERMALINK===============
$router->map( 'GET', "$entidad/permalink/", function(){
	global $database, $INSTANCIA;
	$id=$_REQUEST["id_modulo"];
	$data = $database->get("TBL_CUSTOM_CURSOS_MODULOS",["[><]TBL_CUSTOM_CURSOS" => ["ID_CURSO" =>"ID"]],"*",["TBL_CUSTOM_CURSOS_MODULOS.ID" => $id,"TBL_CUSTOM_CURSOS_MODULOS.ID_INSTANCIA" =>$INSTANCIA]);
	$response = $response = array("response"=>"success","data"=>$data);
	print_r(json_encode($response));
}, $entidad."_get_permalink");

// =============== GET ALL CURSOS ================
$router->map( 'GET', "$entidad/cursos/", function(){
	global $database, $INSTANCIA;
	$data = $database->select("TBL_CUSTOM_CURSOS","*",["ID_INSTANCIA" =>$INSTANCIA, "ACTIVO" => 1, "ARCHIVADO" => 0]);
	if(is_array($data) && !empty($data))
	{
		foreach($data as $index => $curso)
		{
			$costo_descuento = isset($curso["COSTO"]) ? floatval($curso["COSTO"]) : 0;
			$porcentaje_descuento = isset($curso["PORCENTAJE_DESCUENTO"]) ? floatval($curso["PORCENTAJE_DESCUENTO"]) : 0;

			if($costo_descuento > 0 && $porcentaje_descuento > 0 && $porcentaje_descuento < 100)
			{
				$precio_original = $costo_descuento / (1 - ($porcentaje_descuento / 100));
				$precio_formateado = number_format($precio_original, 2, '.', '');
			}
			else
			{
				$precio_formateado = number_format($costo_descuento, 2, '.', '');
			}
			$nuevo_curso = [];
			foreach($curso as $clave => $valor)
			{
				$nuevo_curso[$clave] = $valor;
				if($clave === "PORCENTAJE_DESCUENTO")
				{
					$nuevo_curso["PRECIO_ORIGINAL"] = $precio_formateado;
				}
			}
			$data[$index] = $nuevo_curso;
		}
	}
	$response =$data;
	print_r(json_encode($response));
}, $entidad."_get_cursos");

// ================ GET SINGLE CURSO BY PERMALINK OR ID WITH TEMARIO ================= 
$get_curso_linea_temario = new GetByDBOperation("TBL_CUSTOM_CURSOS");
$get_curso_linea_temario->columns ="*";
$get_curso_linea_temario->where = ["ID_INSTANCIA"=>$INSTANCIA];
if (is_numeric($_REQUEST["permalink"])) { // Si es "int" buscamos por ID
	//$get_curso_linea_temario->where = ["ID" => $_REQUEST["permalink"], "ID_INSTANCIA" => $INSTANCIA];
	$get_curso_linea_temario->where = ["ID" => $_REQUEST["permalink"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0];
}
else { // Si es "string" buscamos por permalink
	//$get_curso_linea_temario->where = ["PERMALINK" => $_REQUEST["permalink"], "ID_INSTANCIA" => $INSTANCIA];
	$get_curso_linea_temario->where = ["PERMALINK" => $_REQUEST["permalink"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0];
}
$router->map( 'GET', "$entidad/curso_permalink_temario/", function(){
	global $get_curso_linea_temario, $database, $INSTANCIA;
	$response = $get_curso_linea_temario->execute();
	if ($response["response"] == "success") {
		$id=$response["data"]["ID"];
		$response = $response["data"];
		$response["TEMARIO"] = $database->select("TBL_CUSTOM_CURSOS_MODULOS", "*", ["ID_INSTANCIA" => $INSTANCIA, "ID_CURSO"=>$id]);
	}

	print_r(json_encode($response));
}, $entidad."_get_curso_linea_temario");
//===================== GET VALIDAR COMPRA-VALIDAR =====================
$router->map( 'GET', "$entidad/compra_repetida/", function() {
	global $database, $INSTANCIA;
	if($database->has("TBL_WEBINARS_PAGO", ["ID_INSTANCIA" => $INSTANCIA, "ID_CURSO" => $_REQUEST["curso"], "ID_USUARIO" => $_REQUEST["usuario"], "STATUS" => "pagada"])) {
		$response = ["response" => "success", "message" => "Este usuario ya esta inscrito a este curso"];
		print_r(json_encode($response));
		die();
	}
	$response = ["response" => "error", "message" => "No se econtraron registros con esos parámetros "];
	print_r(json_encode($response));
}, $entidad."_get_validar_compra_repetida");

// ================ INSERT PAGO PARA INSCRIPCIÓN =======
$router->map( 'POST', "$entidad/pago/", function(){
	global  $INSTANCIA, $database;
	$json 	= 	file_get_contents("php://input"); 
	$orden 	= 	json_decode($json);
	//$carrito = json_decode($orden->PRODUCTOS, 1);
	$response = ["response"=>"success", "message"=>"Se ha creado la inscripción"];
	// ---- Validaciones
		if($database->has("TBL_WEBINARS_PAGO", ["ID_INSTANCIA" => $INSTANCIA, "ID_CURSO" => $orden->ID_CURSO, "ID_USUARIO" => $orden->ID, "STATUS" => "pagada"])) 
		{
			// Obtener el tipo de curso del pago existente
			$pago_existente = $database->get("TBL_WEBINARS_PAGO", "TIPO_CURSO", [
				"ID_INSTANCIA" => $INSTANCIA, 
				"ID_CURSO" => $orden->ID_CURSO, 
				"ID_USUARIO" => $orden->ID, 
				"STATUS" => "pagada"
			]);
			
			// Si el pago existente es null o completo, no permitir ningún nuevo pago
			if($pago_existente == null || $pago_existente == "completo") 
			{
				$response = ["response" => "warning", "message" => "Este usuario ya esta inscrito a este curso"];
				print_r(json_encode($response));
				die();
			}
			
			// Si el pago existente es teórico, solo permitir upgrade a completo
			if($pago_existente == "teorico" && (!isset($orden->TIPO_CURSO) || $orden->TIPO_CURSO != "completo")) 
			{
				$response = ["response" => "warning", "message" => "Este usuario ya esta inscrito a este curso"];
				print_r(json_encode($response));
				die();
			}
		}
		
		if ($orden->CURSO == "") {
			$response["response"] = "error";
			$response["message"] = "El curso no puede estar vacío para procesar la inscripción";
			print_r(json_encode($response));
			die();
		}

		if(isset($orden->TIPO_CURSO) && $orden->TIPO_CURSO != "") 
		{
			if(!in_array($orden->TIPO_CURSO, ["teorico", "completo"])) {
				$response = ["response" => "error", "message" => "Tipo de curso no válido. Debe ser 'teorico' o 'completo'"];
				print_r(json_encode($response));
				die();
			}
		}

	$notificacion = md5( date("YmdHmis") . $orden->ID . "-" . $orden->WEBINAR . "-" . $INSTANCIA . "-" . $orden->ID_CURSO);

	// insertar inscripcion a webinar
	$database->insert("TBL_WEBINARS_PAGO", 
		[
			"CUPON"=>$orden->CUPON,
			"TIPO_DE_PAGO"=>$orden->TIPO_DE_PAGO,
			"TIPO_CURSO"=>isset($orden->TIPO_CURSO) ? $orden->TIPO_CURSO : null,
			"ID_INSTANCIA"=>$INSTANCIA,
			"ID_CURSO"=>$orden->ID_CURSO,
			"ID_USUARIO"=>$orden->ID,
			"STATUS"=>"creada",
			"NOTIFICACION" => $notificacion,
			"TOTAL"=>$orden->PRECIO,
			"LUGAR_INSCRIPCION"=>$orden->LUGAR_INSCRIPCION
		]
	);
	$response["id"] = $database->id();
	$response["curso"] = $orden->curso;
	$response["notificacion"] = $notificacion;

	print_r(json_encode($response));

}, $entidad."_insert_webinar_pago");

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

// ================ UPDATE INSCRIPCION status=================

$router->map( 'PUT', "$entidad/inscripcion/status/", function()
{
	global  $INSTANCIA, $database;
	$json 	= 	file_get_contents("php://input");
	$inscripcion 	= 	json_decode($json);
	$response 	= 	array("response"=>"success", "message"=>"Inscripción actualizado");

	$database->update("TBL_WEBINARS_PAGO",
		[
			"STATUS" => $inscripcion->STATUS,
			"TIPO_DE_PAGO" => $inscripcion->TIPO_DE_PAGO,
			"ID_PAGO" => $inscripcion->ID_PAGO
		],
		[
			"ID_INSTANCIA"=>$INSTANCIA,
			"ID"=>$inscripcion->ID
		]
	);

	$log = $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
		[
			"ID_INSTANCIA" => $INSTANCIA,
			"API" => "PUBLICA",
			"TIPO" => "GENERAL",
			"CODIGO" => $inscripcion->ID_PAGO,
			"DESCRIPCION" => $inscripcion->STATUS,
			"STATUS" => "CREADO",
			"RUTA_SERVICIO" => "PUT::/cursos/inscripcion/status/",
			"UBICACION_ARCHIVO" => "cursos.php",
			"PRIORITARIO" => 0,
			"USUARIO_INCIDENCIA" => "sys",
			"FECHA_CREACION" => date("Y-m-d H:i:s"),
			"FECHA_ACTUALIZACION" => date("Y-m-d H:i:s"),
			"USUARIO_CREACION" => "sys",
			"USUARIO_ACTUALIZACION" => "sys",
			"ARCHIVADO" => 0
		]
	);

	$error_info = $database->error();
	if($error_info[2])
	{
		$response = ["response"=>"error", "message"=>$error_info[2]];
		print_r(json_encode($response));
		die();
	}




	if($database->error()[1] > 0)
	{
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			//$response["last"]=$database->last();
			print_r(json_encode($response));
			die();
	}

	$response = ["response"=>"success", "message"=>"Se ha cambiado la inscripción"];
	print_r(json_encode($response));
}, $entidad."_update_inscripcion_status");

// ================ GET ORDEN INSCRIPCION BY ID CON INFO DE USUARIO ================= 
$get_compra_curso_en_linea = new GetByDBOperation("TBL_WEBINARS_PAGO");
$get_compra_curso_en_linea->columns = ["TBL_WEBINARS_PAGO.ID",  "TBL_WEBINARS_PAGO.NOTIFICACION", "TBL_WEBINARS_USUARIOS.NOMBRE(USUARIO)","TBL_WEBINARS_USUARIOS.APELLIDO","TBL_WEBINARS_USUARIOS.EMAIL", "TBL_WEBINARS_USUARIOS.TELEFONO", "TBL_WEBINARS_PAGO.TOTAL", "TBL_WEBINARS_PAGO.ID_USUARIO", "TBL_WEBINARS_PAGO.ID_CURSO", "TBL_WEBINARS_PAGO.STATUS", "TBL_WEBINARS_PAGO.CUPON", "TBL_CUSTOM_CURSOS.NOMBRE","TBL_CUSTOM_CURSOS.IMAGEN","TBL_CUSTOM_CURSOS.PERMALINK", "TBL_WEBINARS_USUARIOS.ID_USUARIO_PUBLICO"];
$get_compra_curso_en_linea->join=["[><]TBL_CUSTOM_CURSOS" => ["ID_CURSO" => "ID"],"[><]TBL_WEBINARS_USUARIOS " => ["TBL_WEBINARS_PAGO.ID_USUARIO" => "ID"] ];
$get_compra_curso_en_linea->where = ["TBL_WEBINARS_PAGO.ID"=>$_REQUEST["inscripcion"]];
$router->map( 'GET', "$entidad/inscripcion/usuario/", function(){
	global $get_compra_curso_en_linea, $INSTANCIA, $database;
	$response = $get_compra_curso_en_linea->execute();
	$orden_de_compra = $response["data"];
	$subtotal = 0;
	$subtotal=$orden_de_compra["TOTAL"];
	$total = $subtotal;
	$response["data"]["TOTAL"] = $total;
	$response["last"]=$database->last();
	print_r(json_encode($response));
}, $entidad."_get_inscripcion_");

// ================ GET ORDEN INSCRIPCION PARA CAMBIAR BY ID CON INFO DE USUARIO ================= 
$get_curso_inscripcion_cambio = new GetByDBOperation("TBL_WEBINARS_PAGO");
$get_curso_inscripcion_cambio->columns = ["TBL_WEBINARS_PAGO.ID", "TBL_WEBINARS_USUARIOS.NOMBRE","TBL_WEBINARS_USUARIOS.APELLIDO","TBL_WEBINARS_USUARIOS.EMAIL", "TBL_WEBINARS_USUARIOS.TELEFONO","TBL_WEBINARS_USUARIOS.FECHA_NACIMIENTO", "TBL_WEBINARS_PAGO.TOTAL", "TBL_WEBINARS_PAGO.ID_USUARIO", "TBL_WEBINARS_PAGO.ID_WEBINAR", "TBL_WEBINARS_PAGO.CUPON","TBL_CUSTOM_CURSOS.COSTO"];
$get_curso_inscripcion_cambio->join=["[><]TBL_CUSTOM_CURSOS" => ["ID_CURSO" => "ID"],"[><]TBL_WEBINARS_USUARIOS " => ["TBL_WEBINARS_PAGO.ID_USUARIO" => "ID"] ];
$get_curso_inscripcion_cambio->where = ["TBL_WEBINARS_PAGO.ID"=>$_REQUEST["inscripcion"]];
$router->map( 'GET', "$entidad/inscripcion/", function(){
	global $get_curso_inscripcion_cambio, $INSTANCIA, $database;
	$response = $get_curso_inscripcion_cambio->execute();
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
	$response["last"]=$database->last();
	print_r(json_encode($response));
}, $entidad."_get_curso_inscripcion_cambio");

	$router->map('GET', "$entidad/pago-confirmacion/", function(){
		global $database, $INSTANCIA;
		$external_reference = $_REQUEST["external_reference"];
		// cortar para solo tener el numero de inscripcion
		$inscripcion = explode("-", $external_reference);
		$inscripcion = $inscripcion[1];
		$response = $database->get("TBL_WEBINARS_PAGO", "*", ["ID" => $inscripcion]);
		print_r(json_encode($response));
	}, $entidad . "_get_inscripcion_status");

	// ================== INSERT EVIDENCIA ==================
	$router->map('POST', "$entidad/evidencia/", function () {
		global $database, $INSTANCIA, $USUARIO;

		$evidencia = file_get_contents('php://input');
		$evidencia = json_decode($evidencia, true);

		$response = [];
		$codigo_error = "";
		$mensaje_error = "";
		$tipo_error = "";

		$respuesta = $database->action(function ($database) use (&$INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$evidencia, &$USUARIO)
		{

			// ================= VALIDACIÓN DE DATOS ==================
			if(empty($evidencia['ID_USUARIO']))
			{
				$codigo_error = "FCV-000001";
				$mensaje_error = "El ID de usuario no puede estar vacío.";
				$tipo_error = "VALIDACIÓN";
				return false;
			}

			if(empty($evidencia['ARCHIVO']))
			{
				$codigo_error = "FCV-000002";
				$mensaje_error = "Debes de subir un archivo.";
				$tipo_error = "VALIDACIÓN";
				return false;
			}

			if(empty($evidencia['ID_CLASE']))
			{
				$codigo_error = "FCV-000003";
				$mensaje_error = "El ID de la clase no puede estar vacío.";
				$tipo_error = "VALIDACIÓN";
				return false;
			}

			// ================== INSERTAR EVIDENCIA ==================
			$database->insert("TBL_CUSTOM_CURSOS_EVIDENCIAS",
								[
									"ID_USUARIO" => $evidencia['ID_USUARIO'],
									"ARCHIVO" => $evidencia['ARCHIVO'],
									"NOMBRE_ARCHIVO" => $evidencia['NOMBRE_ARCHIVO'],
									"ID_CLASE" => $evidencia['ID_CLASE'],
									"ID_INSTANCIA" => $INSTANCIA,
									"USUARIO_CREACION" => $USUARIO
								]
			);

			$error_info = $database->error();
			if($error_info[2])
			{
				$codigo_error = "BDF-000002";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

			return true;
		}, true);

		if ($respuesta)
		{
			$response = [
							"response" => "success",
							"title" => "Evidencia insertada.",
							"message" => "La evidencia ha sido insertada exitosamente."
						];
		}
		else
		{
			$response = [
							"response" => "error",
							"title" => "Error al insertar evidencia.",
							"message" => $mensaje_error,
						];
		}

		print_r(json_encode($response));
	}, $entidad . "_insert_clase_evidencia");

	// ============= GET  EVIDENCIA===============
$router->map( 'GET', "$entidad/obterner_evidencia/", function(){
	global $database, $INSTANCIA;
	$id_usuario=$_REQUEST["id_usuario"];
	$id_clase=$_REQUEST["id_clase"];
	$data = $database->select("TBL_CUSTOM_CURSOS_EVIDENCIAS","*",["ID_USUARIO" => $id_usuario,"ID_CLASE" =>$id_clase]);
	$response = $response = array("response"=>"success","data"=>$data);
	print_r(json_encode($response));
}, $entidad."_get_evidencia");

	// ============= GET  EVIDENCIAS===============
	$router->map( 'GET', "$entidad/obterner_evidencias/", function(){
	global $database, $INSTANCIA;
	$id_clase=$_REQUEST["id_clase"];
	$data = $database->select(
		"TBL_CUSTOM_CURSOS_EVIDENCIAS",
		[
			"[><]TBL_WEBINARS_USUARIOS" => ["ID_USUARIO" => "ID"],
		],
		"*",
		["ID_CLASE" =>$id_clase]
	);
	$response = $response = array("response"=>"success","data"=>$data);
	print_r(json_encode($response));
}, $entidad."_get_evidenciaS");

// =============== GET EVIDENCIAS PERMITIDAS ================
$router->map('GET', "$entidad/evidencias_permitidas/", function () {
	global $database, $INSTANCIA;
	$data = $database->query("SELECT C.EVIDENCIAS FROM TBL_CUSTOM_CURSOS C INNER JOIN TBL_CUSTOM_CURSOS_MODULOS M ON M.ID_CURSO = C.ID INNER JOIN TBL_CUSTOM_CURSOS_CLASES L ON L.ID_MODULO = M.ID WHERE L.ID = " . $_REQUEST["clase"] . " AND C.ID_INSTANCIA = " . $INSTANCIA)->fetchAll();
	$response["data"] = $data;
	echo json_encode($response);
}, $entidad . "_get_evidencias_permitidas_");

	// ============= GET  EVIDENCIAS DIFF===============
	$router->map( 'GET', "$entidad/obtener_evidencias/", function(){
		global $database, $INSTANCIA;
		$id_clase=$_REQUEST["id_clase"];
		$data = $database->select(
			"TBL_CUSTOM_CURSOS_EVIDENCIAS",
			[
				"[><]TBL_WEBINARS_USUARIOS" => ["ID_USUARIO" => "ID"],
			],
			[
				"TBL_WEBINARS_USUARIOS.ID",
				"TBL_WEBINARS_USUARIOS.ID_INSTANCIA", 
				"TBL_CUSTOM_CURSOS_EVIDENCIAS.ID_USUARIO", 
				"TBL_CUSTOM_CURSOS_EVIDENCIAS.ID_CLASE", 
				"TBL_CUSTOM_CURSOS_EVIDENCIAS.ARCHIVO", 
				"TBL_CUSTOM_CURSOS_EVIDENCIAS.PREGUNTA", 
				"TBL_CUSTOM_CURSOS_EVIDENCIAS.RESPUESTA", 
				"TBL_CUSTOM_CURSOS_EVIDENCIAS.ARCHIVADO", 
				"TBL_CUSTOM_CURSOS_EVIDENCIAS.FECHA_CREACION", 
				"TBL_CUSTOM_CURSOS_EVIDENCIAS.FECHA_ACTUALIZACION", 
				"TBL_CUSTOM_CURSOS_EVIDENCIAS.USUARIO_CREACION", 
				"TBL_CUSTOM_CURSOS_EVIDENCIAS.USUARIO_ACTUALIZACION", 
				"TBL_WEBINARS_USUARIOS.ID_USUARIO_PUBLICO", 
				"TBL_WEBINARS_USUARIOS.NOMBRE", 
				"TBL_WEBINARS_USUARIOS.APELLIDO", 
				"TBL_WEBINARS_USUARIOS.EMAIL", 
				"TBL_WEBINARS_USUARIOS.TELEFONO", 
				"TBL_WEBINARS_USUARIOS.ACTUALIZADO", 
				"TBL_WEBINARS_USUARIOS.FECHA_NACIMIENTO"
			],
			[
				"ID_CLASE" =>$id_clase
			]
		);
		$response = $response = array("response"=>"success","data"=>$data);
		print_r(json_encode($response));
	}, $entidad."_get_evidencias_fecha_corregida");

// =============== GET CURSOS Y WEBINARS DEL USUARIO ================
$router->map('GET', "$entidad/obtener_cursos_webinars_usuario/", function(){
	global $database, $INSTANCIA, $USUARIO;

	$codigo_error = null;
	$mensaje_error = null;
	$tipo_error = null;
	$id_usuario = isset($_GET['id_usuario']) ? trim($_GET['id_usuario']) : null;

	$respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$cursos, $id_usuario)
	{
		if(!$id_usuario || empty($id_usuario))
		{
			$codigo_error = "FCV-000004";
			$mensaje_error = "No se ha recibido el id del usuario";
			$tipo_error = "VALIDACIÓN DE PARÁMETROS";
			return false;
		}

		$cursos["WEBINARS"] = $database->select("TBL_WEBINARS_PAGO",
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
													"TBL_WEBINARS_PAGO.ID_USUARIO"=>$id_usuario,
													"TBL_WEBINARS_PAGO.ID_INSTANCIA" => $INSTANCIA,
													"TBL_WEBINARS_PAGO.ARCHIVADO" => 0,
													"STATUS" => ["pagada", "pagado"],
													"TBL_WEBINARS_CURSOS_DETALLES.ELIMINADO" => 0,
												],
												"ORDER" => ["TBL_WEBINARS_CURSOS_DETALLES.FECHA_FINAL" => "DESC"]
											]
		);

		$error_info = $database->error();
		if ($error_info[2])
		{
		   $codigo_error = "BDF-000003 | ".$error_info[1];
		   $mensaje_error = $error_info[2];
		   $tipo_error = "CONSULTA SQL";
		   return false;
		}

		$webinars_procesados = [];
		foreach ($cursos["WEBINARS"] as $key => $value)
		{
			if(!in_array($value["ID"], $webinars_procesados)){
				$recursos = $database->select("TBL_WEBINARS_CURSO_RECURSOS",
										[
											"ID", 
											"NOMBRE", 
											"DESCRIPCION", 
											"ARCHIVO", 
											"LINK"
										],
										[
											"ACTIVO" => 1,
											"ID_FECHA" => $value["ID_FECHA"],
											"ARCHIVADO" => 0
										]
				);

				$error_info = $database->error();
				if ($error_info[2])
				{
					$codigo_error = "BDF-000004 | ".$error_info[1];
					$mensaje_error = $error_info[2];
					$tipo_error = "CONSULTA SQL";
					return false;
				}

				$webinars_procesados[] = $value["ID"];
				$cursos["WEBINARS"][$key]["RECURSOS"] = $recursos;
			}
		}

		$cursos["CURSOS"] = $database->select("TBL_CUSTOM_CURSOS",
										[
											"[><]TBL_WEBINARS_PAGO" => ["ID" => "ID_CURSO"]
										],
										[
											"IMAGEN",
											"NOMBRE",
											"RESUMEN",
											"DURACION",
											"TBL_CUSTOM_CURSOS.FECHA_ACTUALIZACION",
											"TBL_CUSTOM_CURSOS.ID",
											"PERMALINK",
											"ETIQUETAS"
										],
										[
											"AND" => [
												"ID_USUARIO" => $id_usuario,
												"TBL_WEBINARS_PAGO.ID_INSTANCIA" => $INSTANCIA,
												"TBL_CUSTOM_CURSOS.ARCHIVADO" => 0,
												"TBL_WEBINARS_PAGO.ARCHIVADO" => 0,
												"STATUS" => ["pagada", "pagado"]
											]
										]
		);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = "BDF-000005 | ".$error_info[1];
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			return false;
		}

		//Unifica Cursos Resumen y Descripcion a solo Descripcion
		foreach($cursos["CURSOS"] as $key => $value)
		{
			$cursos["CURSOS"][$key]["CATEGORIA"] = "Curso";
			$cursos["CURSOS"][$key]["DESCRIPCION"] = $cursos["CURSOS"][$key]["RESUMEN"];
			unset($cursos["CURSOS"][$key]["RESUMEN"]);
		}

		foreach($cursos["CURSOS"] as $key => $value)
		{
			$porcentaje_completado = 0;
			$num_modulos = 0; 
			
			$modulos = $database->select("TBL_CUSTOM_CURSOS_MODULOS",
									[
										"[><]TBL_CUSTOM_CURSOS_CLASES" => ["ID" => "ID_MODULO"]
									],
									[
										"TBL_CUSTOM_CURSOS_MODULOS.ID",
										"TBL_CUSTOM_CURSOS_MODULOS.NOMBRE",
										"TBL_CUSTOM_CURSOS_MODULOS.ORDEN",
										"TBL_CUSTOM_CURSOS_MODULOS.ID_CURSO",
										"TBL_CUSTOM_CURSOS_MODULOS.ARCHIVADO"
									], [
										"GROUP" => [
											"TBL_CUSTOM_CURSOS_MODULOS.ID",
											"TBL_CUSTOM_CURSOS_MODULOS.NOMBRE",
											"TBL_CUSTOM_CURSOS_MODULOS.ORDEN",
											"TBL_CUSTOM_CURSOS_MODULOS.ID_CURSO",
											"TBL_CUSTOM_CURSOS_MODULOS.ARCHIVADO"
										],
										"AND" => [
											"TBL_CUSTOM_CURSOS_MODULOS.ID_CURSO" => $value["ID"],
											"TBL_CUSTOM_CURSOS_MODULOS.ID_INSTANCIA" => $INSTANCIA,
											"TBL_CUSTOM_CURSOS_MODULOS.ARCHIVADO" => 0
										]
									]
			);

			$error_info = $database->error();
			if($error_info[2])
			{
				$codigo_error = "BDF-000006 | ".$error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

			if($modulos)
			{
				$porcentaje_completado = 0;
				foreach($modulos as $modulo)
				{ 
					if($modulo["ARCHIVADO"] == 0)
					{
						$num_modulos++;
						$clases_vistas = $database->count("TBL_CUSTOM_CURSOS_CLASES", 
													[
														"[><]TBL_CUSTOM_CLASES_USUARIO" => ["ID" => "ID_CLASE"]
													], 
													"*", 
													[
														"TBL_CUSTOM_CURSOS_CLASES.ID_MODULO" => $modulo["ID"],
														"TBL_CUSTOM_CURSOS_CLASES.ID_INSTANCIA" => $INSTANCIA,
														"TBL_CUSTOM_CLASES_USUARIO.ID_USUARIO" => $id_usuario,
														"TBL_CUSTOM_CURSOS_CLASES.ARCHIVADO" => 0
													]
						);

						if($clases_vistas > 0)
						{
							$total_clases = $database->count("TBL_CUSTOM_CURSOS_CLASES", 
														"*", 
														[
															"ID_MODULO" => $modulo["ID"],
															"ARCHIVADO" => 0
														]
							);	
							if($total_clases > 0)
							{
								$porcentaje_modulo = round(($clases_vistas / $total_clases) * 100);
								$porcentaje_completado += $porcentaje_modulo;
							}
						}
					}
				}
			}
			
			// Calcular progreso solo si hay módulos
			if($num_modulos > 0)
			{
				$cursos["CURSOS"][$key]["PROGRESO"] = round($porcentaje_completado / $num_modulos);
			}
			else
			{
				$cursos["CURSOS"][$key]["PROGRESO"] = 0;
			}
		}

		return true;
	}, true);

	if(!$mensaje_error)
	{
		$response = [
						"response" => "success",
						"title" => "¡Datos obtenidos correctamente!",
						"message" => "Se han obtenido los cursos y webinars correctamente",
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
									"RUTA_SERVICIO" => "GET::/obtener_cursos_webinars_usuario/",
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
}, $entidad."_obtener_cursos_webinars_usuario");

//==POST REGISTRO Y AUTOLOGIN DE USUARIO===
$router->map('POST', "$entidad/sin_login/registro_usuario/", function(){
	global $database, $INSTANCIA, $USUARIO;

	$data = json_decode(file_get_contents("php://input"), true);
	$codigo_error = "";
	$mensaje_error = "";
	$tipo_error = "";
	$id_usuario_webinar = "";

	$respuesta = $database->action(function($database) use (&$INSTANCIA, &$USUARIO, &$codigo_error, &$mensaje_error, &$tipo_error, &$data, &$id_usuario_webinar) 
	{
		//Normalizacion de email
		$email = strtolower(trim($data["EMAIL"]));

		//Normalizacion del registro apellido
		$nombre_completo = trim($data["NOMBRE"]);
		$apellido_webinar = trim($data["APELLIDO"]);

		//Validacion de campos
		if(empty($data["NOMBRE"]) || empty($data["EMAIL"]) || empty($data["PASSWORD"]))
		{
			$codigo_error = "BD-000035";
			$mensaje_error = "Faltan datos obligatorios: NOMBRE, EMAIL o CONTRASEÑA";
			$tipo_error = "VALIDACION DE PARAMETROS";
			return false;
		}

		//Validacion de existencia de usuario webinar
		$existe_usuario_webinar = $database->has("TBL_WEBINARS_USUARIOS", ["EMAIL" => $email, "ID_INSTANCIA" => $INSTANCIA]);
		if ($existe_usuario_webinar) 
		{
            $codigo_error = "BD-000036";
            $mensaje_error = "Ya existe un usuario con ese correo electrónico";
            $tipo_error = "USUARIO EXISTENTE";
            return false;
        }

		//Validacion de existencia de usuario publico
		$existe_usuario_webinar = $database->has("TBL_WEBSITE_USUARIOS_PUBLICOS", ["EMAIL" => $email, "ID_INSTANCIA" => $INSTANCIA]);
		if ($existe_usuario_webinar) 
		{
			$codigo_error = "BD-000037";
			$mensaje_error = "El email ya está registrado en usuarios públicos.";
			$tipo_error = "USUARIO EXISTENTE";
			return false;
		}

		$insert_webinar = [
            "ID_INSTANCIA" => $INSTANCIA,
            "NOMBRE" => $nombre_completo,
            "EMAIL" => $data["EMAIL"],
            "ACTUALIZADO" => 1
        ];
		
		if (!empty($apellido_webinar))  //Si el campo de apellido no es vacio
		{
            $insert_webinar["APELLIDO"] = $apellido_webinar;
        }
		
		if (!empty($data["TELEFONO"]))  //Si el campo de telefono no es vacio
		{
            $insert_webinar["TELEFONO"] = $data["TELEFONO"];
        }

		if (!empty($data["FECHA_NACIMIENTO"])) //Si el campo de fecha de nacimiento no es vacio
		{
    		$insert_webinar["FECHA_NACIMIENTO"] = $data["FECHA_NACIMIENTO"];
		}

		$database->insert("TBL_WEBINARS_USUARIOS", $insert_webinar);
		$error_info = $database->error();
		if ($error_info[2]) 
		{
			$codigo_error = "BD-000038";
			$mensaje_error = $error_info[2];
			$tipo_error = "INSERCION SQL";
			return false;
    	}

		$id_webinar_usuario = $database->id(); //Obtener id para webinars
		$id_usuario_webinar = $id_webinar_usuario;

		$usuario_publico = [
            "ID_INSTANCIA" => $INSTANCIA,
            "NOMBRE" => $nombre_completo,
            "EMAIL" => $data["EMAIL"],
			"TELEFONO" => $data["TELEFONO"],
            "PASSWORD" => password_hash($data["PASSWORD"], PASSWORD_DEFAULT),
            "FECHA_CREACION" => Medoo\Medoo::raw("NOW()"),
        ];
		
		if (!empty($apellido_webinar))
		{
            $usuario_publico["APELLIDOS"] = $apellido_webinar;
            $usuario_publico["USUARIO"] = $nombre_completo . " " . $apellido_webinar;
        }
        else
        {
            $usuario_publico["USUARIO"] = $nombre_completo;
        }

		$database->insert("TBL_WEBSITE_USUARIOS_PUBLICOS", $usuario_publico);
		$error_info = $database->error();
		if ($error_info[2]) 
		{
			$codigo_error = "BD-000038";
			$mensaje_error = $error_info[2];
			$tipo_error = "INSERCION SQL";
			return false;
    	}

		$id_usuario_publico = $database->id();

		$database->update("TBL_WEBINARS_USUARIOS", ["ID_USUARIO_PUBLICO" => $id_usuario_publico], ["ID" => $id_webinar_usuario]);
        $error_info = $database->error();
		if ($error_info[2]) 
		{
			$codigo_error = "BD-000039";
			$mensaje_error = $error_info[2];
			$tipo_error = "ACTUALIZACION SQL";
			return false;
    	}

		if(session_status() !== PHP_SESSION_ACTIVE) 
		{
			session_start();
			$_SESSION["logged_in"] = true;
			$_SESSION["id_usuario"] = $id_usuario_publico;
		}

		$usuario_completo = $database->get("TBL_WEBINARS_USUARIOS", "*", ["ID" => $id_webinar_usuario]);

		$usuario_final = [
			"ID" => $id_usuario_publico,
			"ID_WEBINAR_USUARIO" => $id_webinar_usuario,
			"EMAIL" => $usuario_completo["EMAIL"],
			"NOMBRE" => $usuario_completo["NOMBRE"],
			"APELLIDO" => $usuario_completo["APELLIDO"],
			"TELEFONO" => $usuario_completo["TELEFONO"] ?? null,
			"FECHA_NACIMIENTO" => $usuario_completo["FECHA_NACIMIENTO"] ?? null
		];
		$_SESSION["logged_in"] = true;
		$_SESSION["usuario"] = $usuario_final;

		$hash = md5(date("YmdHis") . $id_usuario_publico); // Generar identificador único para la sesion

		$database->insert("TBL_WEBSITE_SESIONES_PUBLICAS", [
			"ID_USUARIO" => $id_usuario_publico,
			"ACTIVA" => 1,
			"HASH" => $hash
		]);
		$error_info = $database->error();
		if ($error_info[2]) 
		{
			$codigo_error = "BD-000039";
			$mensaje_error = $error_info[2];
			$tipo_error = "INSERCION SQL";
			return false;
    	}

		$usuario_final["HASH"] = $hash;

        return $usuario_final;
	},true);

	if (!$respuesta) 
	{
        $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES", [
            "ID_INSTANCIA" => $INSTANCIA,
            "TIPO" => $tipo_error,
            "CODIGO" => $codigo_error,
            "DESCRIPCION" => $mensaje_error,
            "RUTA_SERVICIO" => "POST::/public/webinars/sin_login/registro_usuario/",
            "UBICACION_ARCHIVO" => __FILE__,
            "USUARIO_INCIDENCIA" => $USUARIO
        ]);
        $id_error = $database->id();

        $response = [
            "response" => "error",
            "title" => "Error al crear usuario",
            "message" => "No se pudo crear el usuario. $mensaje_error"
        ];
    } else {
        $response = [
            "response" => "success",
            "title" => "Usuario creado",
            "message" => "Usuario registrado correctamente.",
			"id_usuario" => $id_usuario_webinar,
			"usuario" => $respuesta,
			"token" => $respuesta["HASH"]
        ];
    }

    header('Content-Type: application/json');
	echo json_encode($response);

}, $entidad."_post_sinlogin_registro");

//===POST VALIDAR SESION====
$router->map('POST', "$entidad/sin_login/validar_sesion/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $data = json_decode(file_get_contents("php://input"), true);
    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use (&$INSTANCIA, &$USUARIO, &$codigo_error, &$mensaje_error, &$tipo_error, &$data)
    {
        if (empty($data["hash"])) {
            $codigo_error = "BD-000040";
            $mensaje_error = "Falta el parámetro hash";
            $tipo_error = "VALIDACION DE PARAMETROS";
            return false;
        }

        // Buscar sesión activa con ese hash
        $sesion = $database->get("TBL_WEBSITE_SESIONES_PUBLICAS", "*", [
            "HASH" => $data["hash"],
            "ACTIVA" => 1
        ]);
        if (!$sesion) {
            $codigo_error = "BD-000042";
            $mensaje_error = "Sesión no válida o expirada";
            $tipo_error = "SESION INVALIDA";
            return false;
        }

        // Obtener datos del usuario público
        $usuario_publico = $database->get("TBL_WEBSITE_USUARIOS_PUBLICOS", [
            "ID",
            "NOMBRE",
            "APELLIDOS",
            "EMAIL",
            "TELEFONO",
            "FECHA_CREACION",
        ], [
            "ID" => $sesion["ID_USUARIO"],
            "ID_INSTANCIA" => $INSTANCIA
        ]);
        if (!$usuario_publico) {
            $codigo_error = "BD-000044";
            $mensaje_error = "Usuario no encontrado para la sesión";
            $tipo_error = "USUARIO NO ENCONTRADO";
            return false;
        }

        /// Buscar datos del usuario desde TBL_WEBINARS_USUARIOS usando ID_USUARIO de la sesión
		$usuario_webinar = $database->get("TBL_WEBINARS_USUARIOS", "*", [
			"ID_USUARIO_PUBLICO" => $sesion["ID_USUARIO"],
			"ID_INSTANCIA" => $INSTANCIA
		]);

		if (!$usuario_webinar) {
			$codigo_error = "BD-000044";
			$mensaje_error = "Usuario no encontrado en TBL_WEBINARS_USUARIOS";
			$tipo_error = "USUARIO NO ENCONTRADO";
			return false;
		}

		// Armar el objeto de sesión como en login normal
		$usuario_sesion = [
			"ID" => $sesion["ID_USUARIO"],
			"ID_WEBINAR_USUARIO" => $usuario_webinar["ID"],
			"EMAIL" => $usuario_webinar["EMAIL"],
			"NOMBRE" => $usuario_webinar["NOMBRE"],
			"APELLIDO" => $usuario_webinar["APELLIDO"] ?? null,
			"TELEFONO" => $usuario_webinar["TELEFONO"] ?? null,
			"FECHA_NACIMIENTO" => $usuario_webinar["FECHA_NACIMIENTO"] ?? null,
			"HASH" => $sesion["HASH"]
		];

		// Guardar en sesión
		if(session_status() !== PHP_SESSION_ACTIVE) {
			session_start();
		}
		$_SESSION['usuario'] = $usuario_sesion;
		$_SESSION['logged_in'] = true;

		return $usuario_sesion;

    }, true);

    if (!$respuesta) {
        $response = [
            "response" => "error",
            "title" => "Error al validar sesión",
            "message" => $mensaje_error
        ];
    } else {
        $response = [
            "response" => "success",
            "title" => "Sesión válida",
            "message" => "Sesión activa encontrada",
            "usuario" => $respuesta
        ];
    }

    header('Content-Type: application/json');
    echo json_encode($response);
}, $entidad."_post_sin_login_validar_sesion");

$router->map('POST', "$entidad/sin_login/validar_sesion_webinar/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $data = json_decode(file_get_contents("php://input"), true);
    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
	$usuario_sesion = [];

    $respuesta = $database->action(function($database) use (&$INSTANCIA, &$USUARIO, &$codigo_error, &$mensaje_error, &$tipo_error, &$data, &$usuario_sesion)
    {
        if (empty($data["GLOBAL_ID"])) {
            $codigo_error = "BD-000040";
            $mensaje_error = "Falta el parámetro GLOBAL_ID";
            $tipo_error = "VALIDACION DE PARAMETROS";
            return false;
        }

        $datos_usuario = $database->get("TBL_WEBSITE_USUARIOS_PUBLICOS", "*",
		[
            "ID" => $data["GLOBAL_ID"],
            "ID_INSTANCIA" => $INSTANCIA
        ]);

        $usuario_publico = $database->get("TBL_WEBINARS_USUARIOS", "*",
					[
						"ID_USUARIO_PUBLICO" => $datos_usuario["ID"],
						"ID_INSTANCIA" => $INSTANCIA
					]
		);

        if(!$usuario_publico)
		{
            $codigo_error = "BD-000044";
            $mensaje_error = "Usuario no encontrado para la sesión";
            $tipo_error = "USUARIO NO ENCONTRADO";
            return false;
        }

		$usuario_sesion = array_merge($datos_usuario, $usuario_publico);

		if(session_status() !== PHP_SESSION_ACTIVE)
		{
			session_start();
		}

		$_SESSION['usuario'] = $usuario_sesion;
		$_SESSION['logged_in'] = true;

		return $usuario_sesion;

    }, true);

    if (!$respuesta)
	{
        $response = [
						"response" => "error",
						"title" => "Error al validar sesión",
						"message" => $mensaje_error
					];
    }
	else
	{
        $response = [
						"response" => "success",
						"title" => "Sesión válida",
						"message" => "Sesión activa encontrada",
						"usuario" => $usuario_sesion
					];
    }

    header('Content-Type: application/json');
    echo json_encode($response);
}, $entidad."_post_sin_login_validar_sesion_webinar");

// ================ GET STATUS ACTUAL DE INSCRIPCION ================= 
$router->map('GET', "$entidad/inscripcion/status_actual/", function(){
    global $database, $INSTANCIA;

    $external_reference = isset($_REQUEST["external_reference"]) ? $_REQUEST["external_reference"] : null;
    $inscripcion = isset($_REQUEST["inscripcion"]) ? $_REQUEST["inscripcion"] : null;

    if(!$inscripcion && $external_reference){
        $partes = explode("-", $external_reference);
        $inscripcion = end($partes);
    }

    if(!$inscripcion){
        $response = ["response" => "error", "message" => "Falta parámetro inscripcion o external_reference"];
        print_r(json_encode($response));
        die();
    }

    $pago = $database->get("TBL_WEBINARS_PAGO", ["STATUS"], ["ID" => $inscripcion]);

    if(!$pago){
        $response = ["response" => "error", "message" => "Inscripción no encontrada"];
        print_r(json_encode($response));
        die();
    }

    $status_db = strtolower(trim($pago["STATUS"]));
    $status = "pendiente";

    if(in_array($status_db, ["pagada", "pagado", "approved", "completado", "completada"])){
        $status = "pagada";
    }
    else if(in_array($status_db, ["pago rechazado", "rechazado", "rejected", "cancelada", "cancelado", "failure", "failed"])){
        $status = "rechazado";
    }
    else if(in_array($status_db, ["creada", "creado", "pendiente", "created", "in_process"])){
        $status = "pendiente";
    }

    $response = ["response" => "success", "status" => $status, "status_original" => $pago["STATUS"]];
    print_r(json_encode($response));
}, $entidad."_get_inscripcion_status_actual");

//===POST ACTUALIZAR TIPO_DE_PAGO ===
$router->map('POST', "$entidad/actualizar_metodo_pago/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $data = json_decode(file_get_contents("php://input"), true);
    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use (&$INSTANCIA, &$USUARIO, &$codigo_error, &$mensaje_error, &$tipo_error, &$data) {

        if (empty($data["id_orden"]) || empty($data["nuevo_metodo_pago"])) {
            $codigo_error = "BD-000040";
            $mensaje_error = "Faltan datos obligatorios: id_orden o nuevo_metodo_pago";
            $tipo_error = "VALIDACION DE PARAMETROS";
            return false;
        }

        $id_orden = intval($data["id_orden"]);
        $nuevo_metodo_pago = trim($data["nuevo_metodo_pago"]);

        // Verificar que la orden existe y obtener instancia para seguridad
        $orden = $database->get("TBL_WEBINARS_PAGO", ["ID_INSTANCIA", "STATUS"], ["ID" => $id_orden]);
        if (!$orden) {
            $codigo_error = "BD-000041";
            $mensaje_error = "No se encontró la orden con ID: $id_orden";
            $tipo_error = "VALIDACION BD";
            return false;
        }

        $INSTANCIA = $orden["ID_INSTANCIA"];

        // Solo permitir cambiar método si la orden está en estado "pendiente"
        if ($orden["STATUS"] !== "creada") {
            $codigo_error = "BD-000042";
            $mensaje_error = "Solo se puede actualizar el método de pago para órdenes en estado 'creada'";
            $tipo_error = "VALIDACION NEGOCIO";
            return false;
        }

        // Actualizar el método de pago
        $database->update("TBL_WEBINARS_PAGO", [
            "TIPO_DE_PAGO" => $nuevo_metodo_pago,
            "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')
        ], ["ID" => $id_orden]);

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BD-000043";
            $mensaje_error = $error_info[2];
            $tipo_error = "ACTUALIZACION SQL";
            return false;
        }

        return ["id_orden" => $id_orden, "nuevo_metodo_pago" => $nuevo_metodo_pago];
    }, true);

    if (!$respuesta) {
        $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES", [
            "ID_INSTANCIA" => $INSTANCIA,
            "TIPO" => $tipo_error,
            "CODIGO" => $codigo_error,
            "DESCRIPCION" => $mensaje_error,
            "RUTA_SERVICIO" => "POST::/public/cursos/actualizar_metodo_pago/",
            "UBICACION_ARCHIVO" => __FILE__,
            "USUARIO_INCIDENCIA" => $USUARIO
        ]);
        $id_error = $database->id();

        $response = [
            "response" => "error",
            "title" => "Error al actualizar método de pago",
            "message" => "No se pudo actualizar el método de pago. $mensaje_error"
        ];
    } else {
        $response = [
            "response" => "success",
            "title" => "Método de pago actualizado",
            "message" => "El método de pago ha sido actualizado correctamente.",
            "datos" => $respuesta
        ];
    }

    header('Content-Type: application/json');
    echo json_encode($response);

}, $entidad . "_post_actualizar_metodo_pago");

// ================ GET ENTREGAS CURSOS Y WEBINARS DEL USUARIO ================
$router->map('GET', "$entidad/obtener_cursos_webinars_entregas_usuario/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $id_usuario = isset($_GET['id_usuario']) ? trim($_GET['id_usuario']) : null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$cursos, $id_usuario)
    {
        if(!$id_usuario || empty($id_usuario))
        {
            $codigo_error = "FCV-000005";
            $mensaje_error = "No se ha recibido el id del usuario";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }
		
		$cursos["WEBINARS"] = $database->select("TBL_WEBINARS_PAGO",
										[
											"[><]TBL_WEBINARS_CURSOS_DETALLES" => ["ID_WEBINAR" => "ID"],
											"[><]TBL_WEBINARS_CURSOS" => ["TBL_WEBINARS_CURSOS_DETALLES.ID_WEBINAR" => "ID"],
											"[>]TBL_WEBINARS_CATEGORIAS" => ["TBL_WEBINARS_CURSOS.ID_CATEGORIA" => "ID"]
										],
										[
											"TBL_WEBINARS_CURSOS.ID",
											"TBL_WEBINARS_CURSOS.NOMBRE",
											"TBL_WEBINARS_CATEGORIAS.NOMBRE(CATEGORIA)",
											"TBL_WEBINARS_CURSOS_DETALLES.DESCRIPCION",
											"TBL_WEBINARS_CURSOS_DETALLES.FECHA_INICIO",
											"TBL_WEBINARS_CURSOS_DETALLES.FECHA_FINAL",
											"TBL_WEBINARS_CURSOS.IMAGEN",
											"TBL_WEBINARS_CURSOS.PERMALINK",
											"TBL_WEBINARS_CURSOS_DETALLES.ID (ID_FECHA)"
										],
										[
											"AND"=>[
												"TBL_WEBINARS_PAGO.ID_USUARIO"=>$id_usuario,
												"TBL_WEBINARS_PAGO.ID_INSTANCIA" => $INSTANCIA,
												"TBL_WEBINARS_PAGO.ARCHIVADO" => 0,
												"STATUS" => ["pagada", "pagado"],
												"TBL_WEBINARS_CURSOS_DETALLES.ELIMINADO" => 0,
											],
											"ORDER" => ["TBL_WEBINARS_CURSOS_DETALLES.FECHA_FINAL" => "DESC"]
										]
		);

		$error_info = $database->error();
		if($error_info[2])
		{
		   $codigo_error = "BDF-000007 | ".$error_info[1];
		   $mensaje_error = $error_info[2];
		   $tipo_error = "CONSULTA SQL";
		   return false;
		}

		foreach($cursos["WEBINARS"] as $key_clases => $value_clase) 
		{
			$id_fecha = $value_clase["ID_FECHA"];
    		$total_tareas_curso = 0;
    		$total_tareas_entregadas_curso = 0;
			$clases= $database->select("TBL_WEBINARS_CURSOS_DETALLES_CLASES",
								[
									"ID",
									"TITULO(NOMBRE)",
									"DESCRIPCION",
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

			// Asegurarnos que CLASES siempre sea un arreglo
			if(!$clases) 
			{
				$clases = []; // Si no hay clases
			} 
			else 
			{
				// Si devuelve un solo objeto en vez de un arreglo indexado
				if(array_keys($clases) !== range(0, count($clases) - 1)) 
				{
					$clases = [$clases];
				}
			}

			$cursos["WEBINARS"][$key_clases]["CLASES"] = $clases;

			foreach ($cursos["WEBINARS"][$key_clases]["CLASES"] as $key_tareas => $value_tareas) 
			{
				$id_clase = $value_tareas["ID"];
				$total_tareas_curso = 0;
				$total_tareas_entregadas_curso = 0;
				$tareas = $database->select("TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS",
										[
											"ID",
											"TITULO(NOMBRE)",
											"DESCRIPCION",
											"CALIFICACION",
											"FECHA_ENTREGA",
											"HORA_ENTREGA"
										],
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
				if($error_info[2])
				{
					$codigo_error = "BDF-000008 | ".$error_info[1];
					$mensaje_error = $error_info[2];
					$tipo_error = "CONSULTA SQL";
					return false;
				}
				$total_tareas = count($tareas);
				$tareas_entregadas_count = 0;

				foreach($tareas as &$tarea) 
				{
					$entrega_existe = $database->has("TBL_WEBINARS_TAREAS_ENTREGABLES", 
												[
													"ID_INSTANCIA" => $INSTANCIA,
													"ID_TAREA" => $tarea["ID"],
													"ID_USUARIO" => $id_usuario,
													"ARCHIVADO" => 0
												]
					);

					if($entrega_existe) 
					{
						$tarea["ESTADO"] = "Entregado";
						$tareas_entregadas_count++;
					} 
					else 
					{
						$fecha_actual = new DateTime();
						$fecha_entrega = new DateTime($tarea["FECHA_ENTREGA"] . " " . $tarea["HORA_ENTREGA"]);
						
						if($fecha_actual > $fecha_entrega) 
						{
							$tarea["ESTADO"] = "Atrasado";
						} 
						else 
						{
							$tarea["ESTADO"] = "Pendiente";
						}
					}
					
					// Agregar campos de redirección para webinars
					$tarea["ID_CLASE"] = $id_clase;
					$tarea["ID_WEBINAR_DETALLE"] = $id_fecha;
					$tarea["TITULO_CLASE"] = $value_tareas["NOMBRE"];
				}

				$total_tareas_curso += $total_tareas;
				$total_tareas_entregadas_curso += $tareas_entregadas_count;
				$cursos["WEBINARS"][$key_clases]["CLASES"][$key_tareas]["TAREAS"] = $tareas;
				$cursos["WEBINARS"][$key_clases]["CLASES"][$key_tareas]["TOTAL_TAREAS"] = $total_tareas_curso;
				$cursos["WEBINARS"][$key_clases]["CLASES"][$key_tareas]["TOTAL_TAREAS_ENTREGADAS"] = $total_tareas_entregadas_curso;
				
			};
		};
		
        $cursos["CURSOS"] = $database->select("TBL_CUSTOM_CURSOS",
										[
											"[><]TBL_WEBINARS_PAGO" => ["ID" => "ID_CURSO"]
										],
										[
											"IMAGEN",
											"NOMBRE",
											"RESUMEN",
											"DURACION",
											"TBL_CUSTOM_CURSOS.FECHA_ACTUALIZACION",
											"TBL_CUSTOM_CURSOS.ID",
											"PERMALINK",
											"ETIQUETAS"
										],
										[
											"AND" => [
												"ID_USUARIO" => $id_usuario,
												"TBL_WEBINARS_PAGO.ID_INSTANCIA" => $INSTANCIA,
												"TBL_CUSTOM_CURSOS.ARCHIVADO" => 0,
												"TBL_WEBINARS_PAGO.ARCHIVADO" => 0,
												"STATUS" => ["pagada", "pagado"]
											]
										]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDF-000009 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        foreach($cursos["CURSOS"] as $key => $curso)
		{
			$cursos["CURSOS"][$key]["CATEGORIA"] = "Curso";
			$cursos["CURSOS"][$key]["DESCRIPCION"] = $curso["RESUMEN"];
			unset($cursos["CURSOS"][$key]["RESUMEN"]);
			$total_tareas_curso = 0;
			$total_tareas_entregadas_curso = 0;

			$clases = $database->select("TBL_CUSTOM_CURSOS_MODULOS",
								[
									"[><]TBL_CUSTOM_CURSOS_CLASES" => ["ID" => "ID_MODULO"]
								],
								[
									"TBL_CUSTOM_CURSOS_MODULOS.ID",
									"TBL_CUSTOM_CURSOS_MODULOS.NOMBRE",
									"TBL_CUSTOM_CURSOS_MODULOS.ORDEN"
								], [
									"GROUP" => [
										"TBL_CUSTOM_CURSOS_MODULOS.ID",
										"TBL_CUSTOM_CURSOS_MODULOS.NOMBRE",
										"TBL_CUSTOM_CURSOS_MODULOS.ORDEN",
										"TBL_CUSTOM_CURSOS_MODULOS.ID_CURSO",
										"TBL_CUSTOM_CURSOS_MODULOS.ARCHIVADO"
									],
									"AND" => [
										"TBL_CUSTOM_CURSOS_MODULOS.ID_CURSO" => $curso["ID"],
										"TBL_CUSTOM_CURSOS_MODULOS.ID_INSTANCIA" => $INSTANCIA,
										"TBL_CUSTOM_CURSOS_MODULOS.ARCHIVADO" => 0
									]
								]
			);

			$error_info = $database->error();
        	if($error_info[2])
        	{
            	$codigo_error = "BDF-000010 | ".$error_info[1];
            	$mensaje_error = $error_info[2];
            	$tipo_error = "CONSULTA SQL";
            	return false;
        	}
			$num_clases = 0;
			$porcentaje_completado = 0;

			if($clases) 
			{
				foreach($clases as $c_key => $clase)
				{
					if($clase["ARCHIVADO"] == 0)
					{
						$num_clases++;
						$tareas = $database->select("TBL_CUSTOM_CURSOS_CLASES", 
											[
												"ID",
												"ID_MODULO",
												"NOMBRE",
												"CATEGORIA",
												"TAREA", 
												"ORDEN"
											], 
											[
												"ID_MODULO" => $clase["ID"],
												"ARCHIVADO" => 0
											]
						);
						$error_info = $database->error();
        				if($error_info[2])
						{
							$codigo_error = "BDF-000011 | ".$error_info[1];
							$mensaje_error = $error_info[2];
							$tipo_error = "CONSULTA SQL";
							return false;
						}

						$tareas_entregadas_count = 0;
						$tareas_con_estado = [];

						foreach($tareas as $tarea) 
						{
							$evidencias = $database->select("TBL_CUSTOM_CURSOS_EVIDENCIAS",
														"*",
														[
															"ID_CLASE" => $tarea["ID"],
															"ID_USUARIO" => $id_usuario,
															"ID_INSTANCIA" => $INSTANCIA,
															"ARCHIVADO" => 0,
															"ORDER" => ["FECHA_ACTUALIZACION" => "DESC"]
														]
							);
							
							$error_info = $database->error();
        					if($error_info[2])
							{
								$codigo_error = "BDF-000012 | ".$error_info[1];
								$mensaje_error = $error_info[2];
								$tipo_error = "CONSULTA SQL";
								return false;
							}
							
							$estado = "Pendiente";
							$fecha_entrega = null;
							if($evidencias && count($evidencias) > 0) 
							{
								$estado = "Entregado";
								$fecha_entrega = $evidencias[0]["FECHA_ACTUALIZACION"];
								$tareas_entregadas_count++;
							} 
							else 
							{
								if(isset($tarea["FECHA_ENTREGA"]) && $tarea["FECHA_ENTREGA"]) 
								{
									$fecha_actual = new DateTime();
									$fecha_limite = new DateTime($tarea["FECHA_ENTREGA"]);
									
									if($fecha_actual > $fecha_limite) 
									{
										$estado = "Atrasado";
									} 
									else 
									{
										$estado = "Pendiente";
									}
								}
							}
							$tarea["ESTADO"] = $estado;
							$tarea["FECHA_ENTREGA"] = $fecha_entrega;
							$tareas_con_estado[] = $tarea;
						}
						
						$total_tareas = count($tareas);
						$total_tareas_curso += $total_tareas;
        				$total_tareas_entregadas_curso += $tareas_entregadas_count;
						$porcentaje_clase = ($total_tareas > 0) ? round(($tareas_entregadas_count / $total_tareas) * 100) : 0;
						$porcentaje_completado += $porcentaje_clase;
						$clases[$c_key]["TAREAS"] = $tareas_con_estado;
						$clases[$c_key]["TOTAL_TAREAS_ENTREGADAS"] = $tareas_entregadas_count;
						$clases[$c_key]["TOTAL_TAREAS"] = $total_tareas;
						
						if($tareas_entregadas_count === $total_tareas && $total_tareas > 0) 
						{
							$clases[$c_key]["ESTADO"] = "Entregado";
						} 
						else 
						{
							$tareas_atrasadas = 0;
							foreach($tareas_con_estado as $tarea_estado) 
							{
								if($tarea_estado["ESTADO"] === "Atrasado") 
								{
									$tareas_atrasadas++;
								}
							}
							
							if($tareas_atrasadas > 0) {
								$clases[$c_key]["ESTADO"] = "Atrasado";
							} 
							else 
							{
								$clases[$c_key]["ESTADO"] = "Pendiente";
							}
						}
					}
        		}
    		}
			$cursos["CURSOS"][$key]["CLASES"] = $clases;
			$total_tareas_atrasadas_curso = 0;
			
			foreach ($clases as $clase) {
				if(isset($clase["TAREAS"])) 
				{
					foreach($clase["TAREAS"] as $tarea) 
					{
						if($tarea["ESTADO"] === "Atrasado") 
						{
							$total_tareas_atrasadas_curso++;
						}
					}
				}
			}
			
			$cursos["CURSOS"][$key]["TOTAL_TAREAS"] = $total_tareas_curso;
			$cursos["CURSOS"][$key]["TOTAL_TAREAS_ENTREGADAS"] = $total_tareas_entregadas_curso;
			$cursos["CURSOS"][$key]["TOTAL_TAREAS_ATRASADAS"] = $total_tareas_atrasadas_curso;
			$cursos["CURSOS"][$key]["PROGRESO"] = ($num_clases > 0) ? round($porcentaje_completado / $num_clases) : 0;
		}
		

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos obtenidos correctamente!",
                        "message" => "Se han obtenido los cursos y webinars con detalles correctamente",
                        "data" => $cursos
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
                                    "RUTA_SERVICIO" => "GET::/obtener_cursos_webinars_entregas_usuario/",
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
}, $entidad."_obtener_cursos_webinars_entregas_usuario");

//================= GET TAREAS PENDIENTES Y ATRASADAS DEL USUARIO ====================
$router->map('GET', "$entidad/obtener_tareas_pendientes_atrasadas/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $id_usuario = isset($_GET['id_usuario']) ? trim($_GET['id_usuario']) : null;
    $tipo = isset($_GET['tipo']) ? trim($_GET['tipo']) : 'ambas';

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$tareas_data, $id_usuario, $tipo)
    {
        if(!$id_usuario || empty($id_usuario))
        {
            $codigo_error = "FCV-000006";
            $mensaje_error = "No se ha recibido el id del usuario";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $tareas_data = [
            "TAREAS_ATRASADAS" => [],
            "TAREAS_PENDIENTES" => [],
            "RESUMEN" => [
                "TOTAL_ATRASADAS" => 0,
                "TOTAL_PENDIENTES" => 0
            ]
        ];

        // ==================== TAREAS DE WEBINARS ====================
        $webinars_tareas = $database->select("TBL_WEBINARS_PAGO",
										[
											"[><]TBL_WEBINARS_CURSOS_DETALLES" => ["ID_WEBINAR" => "ID"],
											"[><]TBL_WEBINARS_CURSOS" => ["TBL_WEBINARS_CURSOS_DETALLES.ID_WEBINAR" => "ID"],
											"[><]TBL_WEBINARS_CURSOS_DETALLES_CLASES" => ["TBL_WEBINARS_CURSOS_DETALLES.ID" => "ID_WEBINAR_DETALLES"],
											"[><]TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS" => ["TBL_WEBINARS_CURSOS_DETALLES_CLASES.ID" => "ID_WEBINAR_CLASE"]
										],
										[
											"TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS.ID",
											"TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS.TITULO(NOMBRE_TAREA)",
											"TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS.FECHA_ENTREGA",
											"TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS.HORA_ENTREGA",
											"TBL_WEBINARS_CURSOS_DETALLES_CLASES.TITULO(CLASE)",
											"TBL_WEBINARS_CURSOS_DETALLES_CLASES.ID(ID_CLASE)",
											"TBL_WEBINARS_CURSOS_DETALLES.ID(ID_WEBINAR_DETALLE)",
											"TBL_WEBINARS_CURSOS.NOMBRE(NOMBRE_CURSO)"
										],
										[
											"AND" => [
												"TBL_WEBINARS_PAGO.ID_USUARIO" => $id_usuario,
												"TBL_WEBINARS_PAGO.ID_INSTANCIA" => $INSTANCIA,
												"TBL_WEBINARS_PAGO.ARCHIVADO" => 0,
												"TBL_WEBINARS_PAGO.STATUS" => ["pagada", "pagado"],
												"TBL_WEBINARS_CURSOS_DETALLES.ELIMINADO" => 0,
												"TBL_WEBINARS_CURSOS_DETALLES_CLASES.ARCHIVADO" => 0,
												"TBL_WEBINARS_CURSOS_DETALLES_CLASES_TAREAS.ARCHIVADO" => 0
											]
										]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDF-000013 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        foreach($webinars_tareas as $tarea) 
        {
			$info_entrega = $database->get(
			    "TBL_WEBINARS_TAREAS_ENTREGABLES",
			    "DOCUMENTO_ADJUNTO",
			    [
			        "ID_INSTANCIA" => $INSTANCIA,
			        "ID_TAREA" => $tarea["ID"],
			        "ID_USUARIO" => $id_usuario,
			        "ARCHIVADO" => 0
			    ]
			);
			if ($info_entrega && !empty($info_entrega))
			{
			    continue;
			}
            $fecha_actual = new DateTime();
            $fecha_limite = new DateTime($tarea["FECHA_ENTREGA"] . " " . $tarea["HORA_ENTREGA"]);
            
            $estado = "Pendiente";
            if($fecha_actual > $fecha_limite) 
            {
                $estado = "Atrasado";
            }
            
            $tarea_obj = [
                "ID" => $tarea["ID"],
                "NOMBRE_TAREA" => $tarea["NOMBRE_TAREA"],
                "NOMBRE_CURSO" => $tarea["NOMBRE_CURSO"],
                "CLASE" => $tarea["CLASE"],
                "FECHA_ENTREGA" => $tarea["FECHA_ENTREGA"] . " " . $tarea["HORA_ENTREGA"],
                "TIPO_CURSO" => "Webinar",
                "ESTADO" => $estado,
                "ID_CLASE" => $tarea["ID_CLASE"],
                "ID_WEBINAR_DETALLE" => $tarea["ID_WEBINAR_DETALLE"],
                "TITULO_CLASE" => $tarea["CLASE"]
            ];

            if($estado === "Atrasado") 
            {
                $dias_atraso = $fecha_limite->diff($fecha_actual)->days;
                $tarea_obj["DIAS_ATRASO"] = $dias_atraso;
                
                if($tipo === 'ambas' || $tipo === 'atrasadas') 
                {
                    $tareas_data["TAREAS_ATRASADAS"][] = $tarea_obj;
                    $tareas_data["RESUMEN"]["TOTAL_ATRASADAS"]++;
                }
            } 
            else 
            {
                if($tipo === 'ambas' || $tipo === 'pendientes') 
                {
                    $tareas_data["TAREAS_PENDIENTES"][] = $tarea_obj;
                    $tareas_data["RESUMEN"]["TOTAL_PENDIENTES"]++;
                }
            }
        }

        // ==================== TAREAS DE CURSOS PERSONALIZADOS ====================
        $cursos = $database->select("TBL_CUSTOM_CURSOS",
							[
								"[><]TBL_WEBINARS_PAGO" => ["ID" => "ID_CURSO"]
							],
							[
								"TBL_CUSTOM_CURSOS.ID",
								"TBL_CUSTOM_CURSOS.NOMBRE(NOMBRE_CURSO)"
							],
							[
								"AND" => [
									"ID_USUARIO" => $id_usuario,
									"TBL_WEBINARS_PAGO.ID_INSTANCIA" => $INSTANCIA,
									"TBL_CUSTOM_CURSOS.ARCHIVADO" => 0,
									"TBL_WEBINARS_PAGO.ARCHIVADO" => 0,
									"STATUS" => ["pagada", "pagado"]
								]
							]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDF-000014 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        foreach($cursos as $curso) 
        {
            $clases = $database->select("TBL_CUSTOM_CURSOS_MODULOS",
								[
									"[><]TBL_CUSTOM_CURSOS_CLASES" => ["ID" => "ID_MODULO"]
								],
								[
									"TBL_CUSTOM_CURSOS_MODULOS.ID",
									"TBL_CUSTOM_CURSOS_MODULOS.NOMBRE(CLASE)"
								], [
									"GROUP" => [
										"TBL_CUSTOM_CURSOS_MODULOS.ID",
										"TBL_CUSTOM_CURSOS_MODULOS.NOMBRE"
									],
									"AND" => [
										"TBL_CUSTOM_CURSOS_MODULOS.ID_CURSO" => $curso["ID"],
										"TBL_CUSTOM_CURSOS_MODULOS.ID_INSTANCIA" => $INSTANCIA,
										"TBL_CUSTOM_CURSOS_MODULOS.ARCHIVADO" => 0
									]
								]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDF-000015 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if($clases) 
            {
                foreach($clases as $clase) 
                {
                    $tareas = $database->select("TBL_CUSTOM_CURSOS_CLASES", 
										[
											"ID",
											"NOMBRE(NOMBRE_TAREA)"
										], [
											"ID_MODULO" => $clase["ID"],
											"ARCHIVADO" => 0
										]
					);
                    
                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = "BDF-000016 | ".$error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }

                    foreach($tareas as $tarea) 
                    {
                        $evidencias = $database->select("TBL_CUSTOM_CURSOS_EVIDENCIAS",
												"*",
												[
													"ID_CLASE" => $tarea["ID"],
													"ID_USUARIO" => $id_usuario,
													"ID_INSTANCIA" => $INSTANCIA,
													"ARCHIVADO" => 0
												]
                        );
                        
                        $error_info = $database->error();
                        if($error_info[2])
                        {
                            $codigo_error = "BDF-000017 | ".$error_info[1];
                            $mensaje_error = $error_info[2];
                            $tipo_error = "CONSULTA SQL";
                            return false;
                        }

                        if($evidencias && count($evidencias) > 0) 
                        {
                            continue;
                        }

                        $tarea_obj = [
                            "ID" => $tarea["ID"],
                            "NOMBRE_TAREA" => $tarea["NOMBRE_TAREA"],
                            "NOMBRE_CURSO" => $curso["NOMBRE_CURSO"],
                            "CLASE" => $clase["CLASE"],
                            "FECHA_ENTREGA" => null,
                            "TIPO_CURSO" => "Curso",
                            "ESTADO" => "Pendiente"
                        ];

                        if($tipo === 'ambas' || $tipo === 'pendientes') 
                        {
                            $tareas_data["TAREAS_PENDIENTES"][] = $tarea_obj;
                            $tareas_data["RESUMEN"]["TOTAL_PENDIENTES"]++;
                        }
                    }
                }
            }
        }

        // Ordenar tareas atrasadas por días de atraso (más atrasadas primero)
        usort($tareas_data["TAREAS_ATRASADAS"], function($a, $b) {
            return $b["DIAS_ATRASO"] - $a["DIAS_ATRASO"];
        });

        // Ordenar tareas pendientes por fecha límite (más próximas primero)
        usort($tareas_data["TAREAS_PENDIENTES"], function($a, $b) {
            if($a["FECHA_ENTREGA"] && $b["FECHA_ENTREGA"])
			{
                return strtotime($a["FECHA_ENTREGA"]) - strtotime($b["FECHA_ENTREGA"]);
            }
            return 0;
        });

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Tareas obtenidas correctamente!",
                        "message" => "Se han obtenido las tareas pendientes y atrasadas",
                        "data" => $tareas_data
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
                                    "RUTA_SERVICIO" => "GET::/obtener_tareas_pendientes_atrasadas/",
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
}, $entidad."_obtener_tareas_pendientes_atrasadas");

?>
