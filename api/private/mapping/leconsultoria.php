<?php

// =============== RUTA DE PROYECTOS ==================

$entidad = "private/leconsultoria";

// LEP-000005 Validaciones generales
// BDL-000009 Errores de base de datos

// ====================Get lista clientes ============================
	$get_vindgroup_clientess = new GetDBOperation("TBL_CUSTOM_LECONSULTORIA_CLIENTES");
	$get_vindgroup_clientess->columns = "*";
	$get_vindgroup_clientess->where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO"=>1,"ORDER"=>"ID"];
	$router->map( 'GET', "$entidad/clientes-prueba/", function(){
		global $get_vindgroup_clientess;
		$response = $get_vindgroup_clientess->execute();
		print_r(json_encode($response));
	}, $entidad."_get_vindgroup_clientess");
// ====================Get vista editar cliente===========================
	$get_vindgroup_clientesss = new GetDBOperation("TBL_CUSTOM_LECONSULTORIA_CLIENTES");
	$get_vindgroup_clientesss->columns = "*";
	$get_vindgroup_clientesss->where = ["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1];
	$router->map( 'GET', "$entidad/clientes-pruebas/", function(){
		global $get_vindgroup_clientesss;
		$response = $get_vindgroup_clientesss->execute();
		print_r(json_encode($response));
	}, $entidad."_get_vindgroup_clientesss");
// ====================PUT lista proyectos ============================
	$router->map( 'PUT', "$entidad/clientes-pruebas/", function(){
		global $database, $INSTANCIA,$result_array;
		$json = file_get_contents("php://input"); 
		$cliente = json_decode($json);
		$id_cliente = $cliente->ID;	
		$response = [];
		$response["response"] = "success";
			$database->update("TBL_CUSTOM_LECONSULTORIA_CLIENTES", 
			[
				"ACTIVO" =>0 
			], 
			["ID" =>$id_cliente]);
		/* $database->update("TBL_CUSTOM_LECONSULTORIA_CLIENTES", 
			[
				"ACTIVO" =>0 
			], 
			["ID" =>$id_cliente]);*/
		
			//$response["data"]=$ids;

			print_r(json_encode($response));
		}, $entidad."_update_clientess"); 
// ====================POST lista CLIENTES EDITAR ============================
	$router->map( 'PUT', "$entidad/clientes-editar/", function(){
		global $database, $INSTANCIA,$result_array;
		$json = file_get_contents("php://input"); 
		$cliente = json_decode($json);
		$id_cliente = $cliente->ID;	
		$response = [];
		$response["response"] = "success";
		$database->update("TBL_CUSTOM_LECONSULTORIA_CLIENTES", 
		[
			"NOMBRE" => $cliente->NOMBRE,
			"TELEFONO" => $cliente->TELEFONO,
			"EMAIL" => $cliente->EMAIL,
			"COLONIA" => $cliente->COLONIA,
			"MUNICIPIO" => $cliente->MUNICIPIO,
			"ESTADO" => $cliente->ESTADO,
			"CP" => $cliente->CP,
			"POBLADO" => $cliente->POBLADO,
			"DELEGACION_MUNICIAL" => $cliente->DELEGACION_MUNICIAL,
			"FUNCIONALIDAD" => $cliente->FUNCIONALIDAD,
			"ESPECIFICACIONES" => $cliente->ESPECIFICACIONES,
			
		], 
		["ID"=>$cliente->ID]);
		
			//$response["data"]=$ids;
	
			print_r(json_encode($response));
		}, $entidad."edit_clientes"); 

	// ====================POST lista CLIENTES ============================
	$router->map('POST', "$entidad/clientes-prueba/", function() {
		global $database, $INSTANCIA;

		$json_data = file_get_contents('php://input');
		$data_recibido = json_decode($json_data, true);

		$mensaje_error = "";
		$codigo_error = "";
		$tipo_error = "";

		$respuesta = $database->action(function($database) use ($INSTANCIA, &$mensaje_error, &$codigo_error, &$tipo_error, $data_recibido)
		{

			$database->insert("TBL_WEBSITE_USUARIOS_PUBLICOS",
								[
									"ID_INSTANCIA" => $INSTANCIA,
									"NOMBRE" => $data_recibido["NOMBRE"],
									"APELLIDOS" => "",
									"USUARIO" => $data_recibido["NOMBRE"],
									"EMAIL" => $data_recibido["EMAIL"],
									"TELEFONO" => $data_recibido["TELEFONO"],
									"ACTIVO" => 1
								]
			);


			$error_info = $database->error();
			if($error_info[2])
			{
				if(strpos($error_info[2], 'Duplicate entry') !== false)
				{
					$codigo_error = "LEP-000001";
					$mensaje_error = "Este correo electrónico ya está en uso. Por favor, intenta con otro.";
					$tipo_error = "VALIDACIÓN";
				}
				else
				{
					$codigo_error = "BDL-000002 | " . $error_info[1];
					$mensaje_error = $error_info[2];
					$tipo_error = "CONSULTA SQL";
				}
				return false;
			}

			$id_cliente_publico = $database->id();

			$database->insert("TBL_CUSTOM_LECONSULTORIA_CLIENTES",
								[
									"NOMBRE" => $data_recibido["NOMBRE"],
									"ID_USUARIO_PUBLICO" => $id_cliente_publico,
									"ID_INSTANCIA" => $INSTANCIA,
									"TELEFONO" => $data_recibido["TELEFONO"],
									"EMAIL" => $data_recibido["EMAIL"],
									"COLONIA" => $data_recibido["COLONIA"],
									"MUNICIPIO" => $data_recibido["MUNICIPIO"],
									"ESTADO" => $data_recibido["ESTADO"],
									"CP" => $data_recibido["CP"],
									"POBLADO" => $data_recibido["POBLADO"],
									"DELEGACION_MUNICIAL" => $data_recibido["DELEGACION_MUNICIAL"],
									"FUNCIONALIDAD" => $data_recibido["FUNCIONALIDAD"],
									"ESPECIFICACIONES" => $data_recibido["ESPECIFICACIONES"],
									"ACTIVO" => 1,
									"USUARIO_CREACION" => "NOW()",
									"USUARIO_ACTUALIZACION" => "NOW"
						]
			);

			$error_info_clientes = $database->error();
			if($error_info_clientes[2])
			{
				$codigo_error = "BDL-000003 | " . $error_info_clientes[1];
				$mensaje_error = $error_info_clientes[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

			return true;
		}, true);

		if(!$mensaje_error)
		{
			$response["response"] = "success";
			$response["title"] = "Cliente insertado correctamente";
			$response["data"] = "Dato(s) Insertado(s)";
		}
		else
		{
			$response = [
				"response" => "error",
				"title" => "Error en la creación de cliente",
				"message" => "No se pudo crear el cliente. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
			];
		}

		print_r(json_encode($response));
	}, $entidad."_insert_clientess");

// ====================POST USUARIO PUBLICO ============================
	$router->map( 'PUT', "$entidad/clientes-usuarios/", function(){
		global $database, $INSTANCIA;
		$json = file_get_contents("php://input"); 
		$cliente = json_decode($json);	
		$response = [];
		$response = ["response" => "success", "message" => "Dato(s) Insertado(s)"];
		
		$dataToUpdate = [
					"NOMBRE" => $cliente->NOMBRE,
					"USUARIO" => $cliente->NOMBRE,
					"EMAIL" => $cliente->EMAIL,
					"TELEFONO" => $cliente->TELEFONO,
					
		];
	
		$database->update("TBL_WEBSITE_USUARIOS_PUBLICOS", $dataToUpdate,["ID" => $cliente->ID_USUARIO_PUBLICO,]);	

		print_r(json_encode($response));
	}, $entidad."_edit_usuarioss");
// ================ GET PROYECTOS ================= 
	$router->map( 'GET', "$entidad/proyectos/", function(){
		global $database, $INSTANCIA, $proyectos, $response;
		$status = $_REQUEST["status"];
		if ($status != "") {
			$proyectos = $database-> query("SELECT `TBL_CUSTOM_LECONSULTORIA_PROYECTOS`.*, `TBL_CUSTOM_LECONSULTORIA_CLIENTES`.`NOMBRE` AS `CLIENTE`,`TBL_CUSTOM_LECONSULTORIA_CLASIFICACION_LEY`.`SUJETOS_OBLIGADOS` FROM `TBL_CUSTOM_LECONSULTORIA_PROYECTOS` LEFT JOIN `TBL_CUSTOM_LECONSULTORIA_CLIENTES` ON `TBL_CUSTOM_LECONSULTORIA_PROYECTOS`.`ID_CLIENTES` = `TBL_CUSTOM_LECONSULTORIA_CLIENTES`.`ID`LEFT JOIN `TBL_CUSTOM_LECONSULTORIA_CLASIFICACION_LEY` ON `TBL_CUSTOM_LECONSULTORIA_PROYECTOS`.`ID_CLASIFICACION_LEY` = `TBL_CUSTOM_LECONSULTORIA_CLASIFICACION_LEY`.`ID` WHERE `TBL_CUSTOM_LECONSULTORIA_PROYECTOS`.`ACTIVO` = 1 AND `TBL_CUSTOM_LECONSULTORIA_PROYECTOS`.`STATUS` = '$status' ORDER BY `ID` DESC")->fetchAll();
			$response["response"] = "success";
			
			$response["data"] = $proyectos;
		}else {
			$proyectos = $database-> query("SELECT `TBL_CUSTOM_LECONSULTORIA_PROYECTOS`.*, `TBL_CUSTOM_LECONSULTORIA_CLIENTES`.`NOMBRE` AS `CLIENTE`,`TBL_CUSTOM_LECONSULTORIA_CLASIFICACION_LEY`.`SUJETOS_OBLIGADOS` FROM `TBL_CUSTOM_LECONSULTORIA_PROYECTOS` LEFT JOIN `TBL_CUSTOM_LECONSULTORIA_CLIENTES` ON `TBL_CUSTOM_LECONSULTORIA_PROYECTOS`.`ID_CLIENTES` = `TBL_CUSTOM_LECONSULTORIA_CLIENTES`.`ID`LEFT JOIN `TBL_CUSTOM_LECONSULTORIA_CLASIFICACION_LEY` ON `TBL_CUSTOM_LECONSULTORIA_PROYECTOS`.`ID_CLASIFICACION_LEY` = `TBL_CUSTOM_LECONSULTORIA_CLASIFICACION_LEY`.`ID` WHERE `TBL_CUSTOM_LECONSULTORIA_PROYECTOS`.`ACTIVO` = 1 ORDER BY `ID` DESC")->fetchAll();
			$response["response"] = "success";
			$response["data"] = $proyectos;
		}
		print_r(json_encode($response));
	}, $entidad."_get_proyectos");
	
// ================ GET BY PROYECTO ================= 
	$router->map( 'GET', "$entidad/proyecto/", function(){
		global $datos,$database, $INSTANCIA;
		$id_proyecto = $_REQUEST["id"];
		$proyectos = $database-> query("SELECT * FROM `TBL_CUSTOM_LECONSULTORIA_PROYECTOS` WHERE `ID` = $id_proyecto")->fetchAll();
		$coordinador = $database-> query("SELECT `COORDINADOR` FROM `TBL_CUSTOM_LECONSULTORIA_ACTA` WHERE `ID_PROYECTO` = $id_proyecto")->fetchColumn();	
		$id_acta = $database-> query("SELECT `ID` FROM `TBL_CUSTOM_LECONSULTORIA_ACTA` WHERE `ID_PROYECTO` = $id_proyecto")->fetchColumn();	
		$req_actas = $database->select("TBL_CUSTOM_LECONSULTORIA_CAMPOS_ACTIVOS_ACTA", [
			"RESPONSABLE_ACTIVO (RESPONSABLE)",
			"R_SUPLENTE_ACTIVO (R_SUPLENTE)",
			"COORDINADOR_ACTIVO (COORDINADOR)",
			"C_SUPLENTE_ACTIVO (C_SUPLENTE)",
			"JEFE_EDIFICIO_ACTIVO (JEFE_EDIFICIO)",
			"J_E_SUPLENTE_ACTIVO (J_E_SUPLENTE)",
			"JEFE_PISO_ACTIVO (JEFE_PISO)",
			"J_P_SUPLENTE_ACTIVO (J_P_SUPLENTE)",
			"JEFE_AUXILIOS_ACTIVO (JEFE_AUXILIOS)",
			"J_A_SUPLENTE_ACTIVO (J_A_SUPLENTE)",
			"JEFE_PREVENCION_ACTIVO (JEFE_PREVENCION)",
			"PREVENCION_SUPLENTE_ACTIVO (PREVENCION_SUPLENTE)",
			"JEFE_EVACUACION_ACTIVO (JEFE_EVACUACION)",
			"EVACUACION_SUPLENTE_ACTIVO (EVACUACION_SUPLENTE)",
			"JEFE_BUSQUEDA_ACTIVO (JEFE_BUSQUEDA)",
			"J_B_SUPLENTE_ACTIVO (J_B_SUPLENTE)",
			"JEFE_MATERIALES_P_ACTIVO (JEFE_MATERIALES_P)",
			"J_MAT_SUPLENTE_ACTIVO (J_MAT_SUPLENTE)",
			"JEFE_MULTI_ACTIVO (JEFE_MULTI)",
			"J_M_SUPLENTE_ACTIVO (J_M_SUPLENTE)"
		], ["ID_ACTA" => $id_acta]);
		
		foreach ($req_actas as $key => $value) {
			foreach ($value as $key => $value1) {
				if ($value1 == 1 || $value1 != "0" ) {
					$datos[$key] = true;
				}else if($value1 == 0){
					$datos[$key]= false;
				}
			}
		}
		$response["response"] = "success";
		$response["data"] = $proyectos;
		$response["acta"] = $datos;
		$response["coordinador"] = $coordinador;
		print_r(json_encode($response));
	}, $entidad."_get_proyecto");

// =================== GET ALL CLIENTES =================== 
	$router->map( 'GET', "$entidad/clientes/actas/", function(){
		global $database, $INSTANCIA;
		$response["data"] = $database-> query("SELECT `ID`,`NOMBRE` FROM `TBL_CUSTOM_LECONSULTORIA_CLIENTES` WHERE `ACTIVO` = '1' ")->fetchAll();
		$response["acta"] = $database-> query("SELECT `ID`,`TIPO_ACTA` FROM `TBL_CUSTOM_LECONSULTORIA_TIPO_ACTA`")->fetchAll();
		$response["response"] = "success";
		print_r(json_encode($response));
	}, $entidad."_get_leconsultoria_clientes");

// =================== UPDATE PROYECTOS =================== 
	$router->map( 'PUT', "$entidad/proyectos/", function(){
		global $database, $INSTANCIA,$result_array;
		$json = file_get_contents("php://input"); 
		$cliente = json_decode($json);
		$id_cliente = $cliente->ID;	
		$response = [];
		$proyectos = $database-> query("SELECT `ACTIVO` FROM `TBL_CUSTOM_LECONSULTORIA_PROYECTOS` WHERE `ID` = $id_cliente AND `ACTIVO` = '1'")->fetchAll();
		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r(json_encode($response)); 
			die();
		}
		if ($proyectos) {
			$response["response"] = "success";	
			$archivado=$database->update("TBL_CUSTOM_LECONSULTORIA_PROYECTOS", 
			[
			"ACTIVO"=>0
			],
			[
			"ID"=>$id_cliente,
			]
			);
			if ( $database->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>$database->error()[2]];
				print_r(json_encode($response)); 
				die();
			}
		}else {
			$response["response"] = "warning";
			$response["message"] = "El proyecto ya fue eliminado";
		}
			print_r(json_encode($response));
		}, $entidad."_update_proyecto"); 

// ================ UPDATE PROYECTO ================= 
	$router->map( 'PUT', "$entidad/proyecto/", function(){
		global $proyecto, $database, $INSTANCIA, $USUARIO;
		$json = file_get_contents("php://input"); 
		$proyecto = json_decode($json);
		$response = ["response" => "success", "message" => "Dato(s) Actualizado(s)"];
		//Actualizar proyecto
		$database->update("TBL_CUSTOM_LECONSULTORIA_PROYECTOS",
			  [
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_CLIENTES" => $proyecto->ID_CLIENTE ,
				"ID_CLASIFICACION_LEY" => $proyecto->ID_CLASIFICACION_LEY,
				"ID_TIPO_ACTA_CONSTITUTIVA" => $proyecto->ID_TIPO_ACTA_CONSTITUTIVA,
				"NOMBRE" => $proyecto->NOMBRE,
				"POBLACION_FIJA" => $proyecto->POBLACION_FIJA,
				"POBLACION_FLOTANTE" => $proyecto->POBLACION_FLOTANTE,
				"STATUS"=> $proyecto->STATUS,
				"NUM_EDIFICIOS" => $proyecto->NUM_EDIFICIOS,
				"NUM_EDIFICIOS_NIVELES" => $proyecto->NUM_EDIFICIOS_NIVELES,
				"CONSULTOR_NOMBRE" => $proyecto->CONSULTOR_NOMBRE,
				"CONSULTOR_CORREO" => $proyecto->CONSULTOR_CORREO,
				"NUM_REGISTRO" => $proyecto->NUM_REGISTRO,
				"FECHA_INICIO" => $proyecto->FECHA_INICIO,
				"USUARIO_ACTUALIZACION"=> $USUARIO
			  ], 
			  ["ID"=>$proyecto->ID]);
			
        	$acta = $database->get("TBL_CUSTOM_LECONSULTORIA_ACTA", "ID", ["ID_PROYECTO" => $proyecto->ID]);

			$database->update("TBL_CUSTOM_LECONSULTORIA_CAMPOS_ACTIVOS_ACTA",
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"RESPONSABLE_ACTIVO" => $proyecto->RESPONSABLE,
					"R_SUPLENTE_ACTIVO" => $proyecto->R_SUPLENTE,
					"COORDINADOR_ACTIVO" => $proyecto->COORDINADOR,
					"C_SUPLENTE_ACTIVO" => $proyecto->C_SUPLENTE,
					"JEFE_EDIFICIO_ACTIVO" => $proyecto->JEFE_EDIFICIO,
					"J_E_SUPLENTE_ACTIVO"=> $proyecto->J_E_SUPLENTE,
					"JEFE_PISO_ACTIVO" => $proyecto->JEFE_PISO,
					"J_P_SUPLENTE_ACTIVO" => $proyecto->J_P_SUPLENTE,
					"JEFE_AUXILIOS_ACTIVO" => $proyecto->JEFE_AUXILIOS,
					"J_A_SUPLENTE_ACTIVO" => $proyecto->J_A_SUPLENTE,
					"JEFE_PREVENCION_ACTIVO" => $proyecto->JEFE_PREVENCION,
					"PREVENCION_SUPLENTE_ACTIVO" => $proyecto->PREVENCION_SUPLENTE,
					"JEFE_EVACUACION_ACTIVO"=> $proyecto->JEFE_EVACUACION,
					"EVACUACION_SUPLENTE_ACTIVO"=> $proyecto->EVACUACION_SUPLENTE,
					"JEFE_BUSQUEDA_ACTIVO"=> $proyecto->JEFE_BUSQUEDA,
					"J_B_SUPLENTE_ACTIVO"=> $proyecto->J_B_SUPLENTE,
					"JEFE_MATERIALES_P_ACTIVO"=> $proyecto->JEFE_MATERIALES_P,
					"J_MAT_SUPLENTE_ACTIVO"=>$proyecto->J_MAT_SUPLENTE,
					"JEFE_MULTI_ACTIVO"=> $proyecto->JEFE_MULTI,
					"J_M_SUPLENTE_ACTIVO"=> $proyecto->J_M_SUPLENTE,
					"USUARIO_ACTUALIZACION" => $USUARIO
				],["ID_ACTA" => $acta]);

        $response["last"]=$database->last();
		print_r(json_encode($response));
	}, $entidad."_update_leconsultoria_proyecto");

// ================ INSERT PROYECTO ================= 
	$router->map( 'POST', "$entidad/proyecto/", function(){
		global  $database, $INSTANCIA, $USUARIO;
		$proyectoNuevo = $_REQUEST["nuevo"];
		$json = file_get_contents("php://input"); 
		$proyec = json_decode($json);
		$multiple= 0;

		$cargos = array(
			"RESPONSABLE" => "Responsable",
			"R_SUPLENTE" => "Suplente del Responsable",
			"COORDINADOR" => "Coordinador Operativo",
			"JEFE_EDIFICIO" => "Jefe de Edificio",
			"J_E_SUPLENTE" => "Suplente del Jefe de Edificio",
			"JEFE_PISO" => "Jefe de Piso",
			"J_P_SUPLENTE" => "Suplente del Jefe de Piso",
			"JEFE_AUXILIOS" => "Jefe de la Brigada de Primeros Auxilios",
			"J_A_SUPLENTE" => "Suplente del Jefe de la Brigada de Primeros Auxilios",
			"JEFE_PREVENCION" => "Jefe de la Brigada de Prevención de Incendios",
			"PREVENCION_SUPLENTE" => "Suplente del Jefe de la Brigada de Prevención de Incendios",
			"JEFE_EVACUACION" => "Jefe de la Brigada de Evacuación",
			"EVACUACION_SUPLENTE" => "Suplente del Jefe de la Brigada de Evacuación",
			"JEFE_BUSQUEDA" => "Jefe de la Brigada de Búsqueda y Rescate",
			"J_B_SUPLENTE" => "Suplente del Jefe de la Brigada de Búsqueda y Rescate",
			"JEFE_MATERIALES_P" => "Jefe de la Brigada de Materiales Peligrosos",
			"J_MAT_SUPLENTE" => "Suplente de Jefe de la Brigada de Materiales Peligrosos",
			"JEFE_MULTI" => "Jefe de la Brigada Multifuncional",
			"J_M_SUPLENTE" => "Suplente del Jefe de la Brigada Multifuncional"
		);

		if ($proyectoNuevo == "true") {

			$response = ["response" => "success", "message" => "Dato(s) Incertado(s)"];
			//Insertar Proyecto
			$database->insert("TBL_CUSTOM_LECONSULTORIA_PROYECTOS",
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_CLIENTES" => $proyec->ID_CLIENTE ,
					"ID_CLASIFICACION_LEY" => $proyec->ID_CLASIFICACION_LEY,
					"ID_TIPO_ACTA_CONSTITUTIVA" => $proyec->ID_TIPO_ACTA_CONSTITUTIVA,
					"NOMBRE" => $proyec->NOMBRE,
					"POBLACION_FIJA" => $proyec->POBLACION_FIJA,
					"POBLACION_FLOTANTE" => $proyec->POBLACION_FLOTANTE,
					"STATUS"=> $proyec->STATUS,
					"NUM_EDIFICIOS" => $proyec->NUM_EDIFICIOS,
					"NUM_EDIFICIOS_NIVELES" => $proyec->NUM_EDIFICIOS_NIVELES,
					"CONSULTOR_NOMBRE" => $proyec->CONSULTOR_NOMBRE,
					"CONSULTOR_CORREO" => $proyec->CONSULTOR_CORREO,
					"NUM_REGISTRO" => $proyec->NUM_REGISTRO,
					"FECHA_INICIO" => $proyec->FECHA_INICIO,
					"USUARIO_CREACION"=> $USUARIO
				]
			);
			if ($database->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>"Registro no guardado", "error"=>$database->error()[2]];
			}
			// Obtener el id del proyecto
			$id_proyec= $database->id();
			//Insertar Actas
			$database->insert("TBL_CUSTOM_LECONSULTORIA_ACTA",
				[
					"ID_PROYECTO" => $id_proyec,
					"FECHA" => date('Y-m-d'),
					"RESPONSABLE" => $proyec->RESPONSABLE,
					"R_SUPLENTE" => $proyec->R_SUPLENTE,
					"COORDINADOR" => $proyec->COORDINADOR,
					"C_SUPLENTE" => $proyec->C_SUPLENTE,
					"JEFE_EDIFICIO" => $proyec->JEFE_EDIFICIO,
					"J_E_SUPLENTE"=> $proyec->J_E_SUPLENTE,
					"JEFE_PISO" => $proyec->JEFE_PISO,
					"J_P_SUPLENTE" => $proyec->J_P_SUPLENTE,
					"JEFE_AUXILIOS" => $proyec->JEFE_AUXILIOS,
					"J_A_SUPLENTE" => $proyec->J_A_SUPLENTE,
					"JEFE_PREVENCION" => $proyec->JEFE_PREVENCION,
					"PREVENCION_SUPLENTE" => $proyec->PREVENCION_SUPLENTE,
					"JEFE_EVACUACION"=> $proyec->JEFE_EVACUACION,
					"EVACUACION_SUPLENTE"=> $proyec->EVACUACION_SUPLENTE,
					"JEFE_BUSQUEDA"=> $proyec->JEFE_BUSQUEDA,
					"J_B_SUPLENTE"=> $proyec->J_B_SUPLENTE,
					"JEFE_MATERIALES_P"=> $proyec->JEFE_MATERIALES_P,
					"J_MAT_SUPLENTE"=>$proyec->J_MAT_SUPLENTE,
					"JEFE_MULTI"=> $proyec->JEFE_MULTI,
					"J_M_SUPLENTE"=> $proyec->J_M_SUPLENTE,
				]
			);		
			if ($database->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>"Registro no guardado", "error"=>$database->error()[2]];
			}
			//Obtener el numero de checbox seleccionados
			$id_acta= $database->id();

			$database->insert("TBL_CUSTOM_LECONSULTORIA_CAMPOS_ACTIVOS_ACTA",
				[
					"ID_ACTA" => $id_acta,
					"ID_INSTANCIA" => $INSTANCIA,
					"RESPONSABLE_ACTIVO" => $proyec->RESPONSABLE,
					"R_SUPLENTE_ACTIVO" => $proyec->R_SUPLENTE,
					"COORDINADOR_ACTIVO" => $proyec->COORDINADOR,
					"C_SUPLENTE_ACTIVO" => $proyec->C_SUPLENTE,
					"JEFE_EDIFICIO_ACTIVO" => $proyec->JEFE_EDIFICIO,
					"J_E_SUPLENTE_ACTIVO"=> $proyec->J_E_SUPLENTE,
					"JEFE_PISO_ACTIVO" => $proyec->JEFE_PISO,
					"J_P_SUPLENTE_ACTIVO" => $proyec->J_P_SUPLENTE,
					"JEFE_AUXILIOS_ACTIVO" => $proyec->JEFE_AUXILIOS,
					"J_A_SUPLENTE_ACTIVO" => $proyec->J_A_SUPLENTE,
					"JEFE_PREVENCION_ACTIVO" => $proyec->JEFE_PREVENCION,
					"PREVENCION_SUPLENTE_ACTIVO" => $proyec->PREVENCION_SUPLENTE,
					"JEFE_EVACUACION_ACTIVO"=> $proyec->JEFE_EVACUACION,
					"EVACUACION_SUPLENTE_ACTIVO"=> $proyec->EVACUACION_SUPLENTE,
					"JEFE_BUSQUEDA_ACTIVO"=> $proyec->JEFE_BUSQUEDA,
					"J_B_SUPLENTE_ACTIVO"=> $proyec->J_B_SUPLENTE,
					"JEFE_MATERIALES_P_ACTIVO"=> $proyec->JEFE_MATERIALES_P,
					"J_MAT_SUPLENTE_ACTIVO"=>$proyec->J_MAT_SUPLENTE,
					"JEFE_MULTI_ACTIVO"=> $proyec->JEFE_MULTI,
					"J_M_SUPLENTE_ACTIVO"=> $proyec->J_M_SUPLENTE,
					"USUARIO_CREACION" => $USUARIO,
					"USUARIO_ACTUALIZACION" => $USUARIO
				]
			);	

		 	$acta = $database->select("TBL_CUSTOM_LECONSULTORIA_ACTA",
				[
					"RESPONSABLE","R_SUPLENTE","COORDINADOR",
					"C_SUPLENTE" ,"JEFE_EDIFICIO","J_E_SUPLENTE",
					"JEFE_PISO" ,"J_P_SUPLENTE","JEFE_AUXILIOS",
					"J_A_SUPLENTE","JEFE_PREVENCION","PREVENCION_SUPLENTE",
					"JEFE_EVACUACION","EVACUACION_SUPLENTE","JEFE_BUSQUEDA",
					"J_B_SUPLENTE","JEFE_MULTI","J_M_SUPLENTE"
				],
				[
					"ID" =>  $id_acta
				]
			);
			if ($database->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>"Registro no guardado", "error"=>$database->error()[2]];
			}
			foreach ($acta as $key => $value) {
				foreach ($value as $key1 => $value1) {
					if ($value1 == true) {
						$multiple++;
						
						$database->insert("TBL_CUSTOM_LECONSULTORIA_ORGANIGRAMA",
							[
								"ID_ACTA" => $id_acta,
								"CARGO_ORGANIGRAMA" => $cargos[$key],
								"NOMBRE_PERSONAL" => "",
								"APELLIDOS" => "",
								"EMAIL" => "",
								"TELEFONO" => "",
							]
						);

						if ($database->error()[1] > 0) {
							$response = ["response"=>"error", "message"=>"Registro no guardado", "error"=>$database->error()[2]];
						}

					}
				}
			}
			// Verificar si es multifuncional
			$preguntas["check"]= $database->select("TBL_CUSTOM_LECONSULTORIA_PROYECTOS",
				[
					"[><]TBL_CUSTOM_LECONSULTORIA_TIPO_ACTA" => ["ID_TIPO_ACTA_CONSTITUTIVA" => "ID"]
				],
				[
					"TBL_CUSTOM_LECONSULTORIA_TIPO_ACTA.TIPO_ACTA"
				],
				[
					"TBL_CUSTOM_LECONSULTORIA_PROYECTOS.ID"=> $id_proyec,
					"TBL_CUSTOM_LECONSULTORIA_PROYECTOS.ACTIVO"=> 1
				]
			);
			if ($preguntas["check"][0]["TIPO_ACTA"]=="1.1 ACTA CONSTITUTIVA de la UIPC") {

				$preguntas["cuestionarios"] = $database->select("TBL_CUSTOM_LECONSULTORIA_KARDEX_CUESTIONARIO","*",["ACTIVO"=> 1, "TIPO"=>["Default","Normal"]]);

				if ($database->error()[1] > 0) {
					$response = ["response"=>"error", "message"=>"Registro no guardado", "error"=>$database->error()[2]];
				}

			}
			elseif ($preguntas["check"][0]["TIPO_ACTA"]=="1.1.1 ACTA CONSTITUTIVA de la UIPC (con brigada multifuncional)") {

				$preguntas["cuestionarios"] = $database->select("TBL_CUSTOM_LECONSULTORIA_KARDEX_CUESTIONARIO","*",["ACTIVO"=> 1, "TIPO"=>["Default", "Multifuncional"]]);

				if ($database->error()[1] > 0) {
					$response = ["response"=>"error", "message"=>"Registro no guardado", "error"=>$database->error()[2]];
				}

			}
			foreach ($preguntas["cuestionarios"] as $key => $cuestion) {
				if($cuestion["NOMBRE_CUESTIONARIO"] == '5.4.1 ANALISIS RIESGOS INTERNOS (Deficiencias Instalciones Servicio)' || $cuestion["NOMBRE_CUESTIONARIO"] == '5.4.2 ANÁLISIS RIESGOS INTERNOS (Identificación y Análisis de Vulnerabilidad al Interior o exterior del inmueble)' || $cuestion["NOMBRE_CUESTIONARIO"] == '5.4.3 ANALISIS RIESGOS INTERNOS_V003 (MaterialesPeligrosos)'){					
					intval($proyec->NUM_EDIFICIOS);
					for ($i = 1; $i <= $proyec->NUM_EDIFICIOS; $i++) {
						//Insert cuestionarios
						$database->insert("TBL_CUSTOM_LECONSULTORIA_CUESTIONARIOS", [
							"ID_INSTANCIA" => $INSTANCIA,
							"ID_PROYECTO" => $id_proyec,
							"ID_KARDEX_CUESTION" => $cuestion["ID"],
							"NOMBRE" => $cuestion["NOMBRE_CUESTIONARIO"],
							"ORDEN" => $cuestion["ORDEN"],
							"USUARIO_CREACION" => $USUARIO
						]);
						if ($database->error()[1] > 0) {
							$response = ["response"=>"error", "message"=>"Registro no guardado", "error"=>$database->error()[2]];
						}
						$id_cuestionario= $database->id();
	
						$preguntas["secciones"] = $database->select("TBL_CUSTOM_LECONSULTORIA_KARDEX_SECCIONES","*",["ID_KARDEX_CUESTIONARIO"=> $cuestion["ID"]]);
	
						foreach ($preguntas["secciones"] as $key => $seccion) {
							//Insert secciones
							$database->insert("TBL_CUSTOM_LECONSULTORIA_SECCIONES", [
								"ID_CUESTIONARIO" => $id_cuestionario,
								"NOMBRE" => $seccion["NOMBRE_SECCION"],
								"ORDEN" => $seccion["ORDEN"],
								"TIPO" => $seccion["TIPO"],
								"USUARIO_CREACION" => $USUARIO
							]);
							if ($database->error()[1] > 0) {
								$response = ["response"=>"error", "message"=>"Registro no guardado", "error"=>$database->error()[2]];
							}
	
							$id_seccion= $database->id();
	
							$preguntas["preguntas"] = $database->select("TBL_CUSTOM_LECONSULTORIA_KARDEX_PREGUNTAS","*",["ID_KARDEX_SECCION"=> $seccion["ID"]]);
	
							if ($seccion["TIPO"] == "simple" || $seccion["TIPO"] == "title") {
								foreach ($preguntas["preguntas"] as $key => $preguntas) {
									//Insert preguntas simples
									$database->insert("TBL_CUSTOM_LECONSULTORIA_PREGUNTAS", [
										"ID_SECCIONES" => $id_seccion,
										"CONCEPTO" => $preguntas["CONCEPTO"],
										"PREGUNTA" => $preguntas["PREGUNTAS"],
										"TIPO" => $preguntas["TIPO"],
										"OPCIONES" => $preguntas["OPCIONES"],
										"ORDEN" => $preguntas["ORDEN"],
										"USUARIO_CREACION" => $USUARIO
									]);
									if ($database->error()[1] > 0) {
										$response = ["response"=>"error", "message"=>"Registro no guardado", "error"=>$database->error()[2]];
									}
									
								}
								if($cuestion["NOMBRE_CUESTIONARIO"] == "9.1 DIFUSIÓN" || ($cuestion["NOMBRE_CUESTIONARIO"] == "8.2 BITÁCORA DE MANTENIMIENTO" && $key == 0)){
									$database->insert("TBL_CUSTOM_LECONSULTORIA_PREGUNTAS", [
										"ID_SECCIONES" => $id_seccion,
										"CONCEPTO" => "FIRMA",
										"PREGUNTA" => "FIRMA",
										"TIPO" => "Input",
										"OPCIONES" => "",
										"ORDEN" => "1",
										"USUARIO_CREACION" => $USUARIO
									]);
									if ($database->error()[1] > 0) {
										$response = ["response"=>"error", "message"=>"Registro no guardado", "error"=>$database->error()[2]];
									}
								}
							}
elseif ($seccion["TIPO"] == "multiple") {

    // Si es la sección del Directorio de la UIPC, insertamos 18 registros
    $multiple = (stripos($seccion["NOMBRE"], "DIRECTORIO DE LA UNIDAD INTERNA") !== false) ? 18 : 1;

    foreach ($preguntas["preguntas"] as $key => $preguntas) {
        for ($i = 0; $i < $multiple; $i++) {
            $num = $i + 1;
            $database->insert("TBL_CUSTOM_LECONSULTORIA_PREGUNTAS", [
                "ID_SECCIONES" => $id_seccion,
                "CONCEPTO" => $preguntas["CONCEPTO"] . " " . $num,
                "PREGUNTA" => $preguntas["PREGUNTAS"],
                "TIPO" => $preguntas["TIPO"],
                "OPCIONES" => $preguntas["OPCIONES"],
                "ORDEN" => $preguntas["ORDEN"],
                "USUARIO_CREACION" => $USUARIO
            ]);
            if ($database->error()[1] > 0) {
                $response = ["response"=>"error", "message"=>"Registro no guardado", "error"=>$database->error()[2]];
            }
        }
    }

    if($cuestion["NOMBRE_CUESTIONARIO"] == "9.1 DIFUSIÓN" || ($cuestion["NOMBRE_CUESTIONARIO"] == "8.2 BITÁCORA DE MANTENIMIENTO" && $key == 0)){
        $database->insert("TBL_CUSTOM_LECONSULTORIA_PREGUNTAS", [
            "ID_SECCIONES" => $id_seccion,
            "CONCEPTO" => "FIRMA",
            "PREGUNTA" => "FIRMA",
            "TIPO" => "Input",
            "OPCIONES" => "",
            "ORDEN" => "1",
            "USUARIO_CREACION" => $USUARIO
        ]);
        if ($database->error()[1] > 0) {
            $response = ["response"=>"error", "message"=>"Registro no guardado", "error"=>$database->error()[2]];
        }
    }
}

												
						}
					}
				}
				else{
					//Insert cuestionarios
					$database->insert("TBL_CUSTOM_LECONSULTORIA_CUESTIONARIOS", [
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_PROYECTO" => $id_proyec,
						"ID_KARDEX_CUESTION" => $cuestion["ID"],
						"NOMBRE" => $cuestion["NOMBRE_CUESTIONARIO"],
						"ORDEN" => $cuestion["ORDEN"],
						"USUARIO_CREACION" => $USUARIO
					]);
					if ($database->error()[1] > 0) {
						$response = ["response"=>"error", "message"=>"Registro no guardado", "error"=>$database->error()[2]];
					}
					$id_cuestionario= $database->id();

					$preguntas["secciones"] = $database->select("TBL_CUSTOM_LECONSULTORIA_KARDEX_SECCIONES","*",["ID_KARDEX_CUESTIONARIO"=> $cuestion["ID"]]);

					foreach ($preguntas["secciones"] as $key => $seccion) {
						//Insert secciones
						$database->insert("TBL_CUSTOM_LECONSULTORIA_SECCIONES", [
							"ID_CUESTIONARIO" => $id_cuestionario,
							"NOMBRE" => $seccion["NOMBRE_SECCION"],
							"ORDEN" => $seccion["ORDEN"],
							"TIPO" => $seccion["TIPO"],
							"USUARIO_CREACION" => $USUARIO
						]);
						if ($database->error()[1] > 0) {
							$response = ["response"=>"error", "message"=>"Registro no guardado", "error"=>$database->error()[2]];
						}

						$id_seccion= $database->id();

						$preguntas["preguntas"] = $database->select("TBL_CUSTOM_LECONSULTORIA_KARDEX_PREGUNTAS","*",["ID_KARDEX_SECCION"=> $seccion["ID"]]);

						if ($seccion["TIPO"] == "simple" || $seccion["TIPO"] == "title") {
							foreach ($preguntas["preguntas"] as $key => $preguntas) {
								//Insert preguntas simples
								$database->insert("TBL_CUSTOM_LECONSULTORIA_PREGUNTAS", [
									"ID_SECCIONES" => $id_seccion,
									"CONCEPTO" => $preguntas["CONCEPTO"],
									"PREGUNTA" => $preguntas["PREGUNTAS"],
									"TIPO" => $preguntas["TIPO"],
									"OPCIONES" => $preguntas["OPCIONES"],
									"ORDEN" => $preguntas["ORDEN"],
									"USUARIO_CREACION" => $USUARIO
								]);
								if ($database->error()[1] > 0) {
									$response = ["response"=>"error", "message"=>"Registro no guardado", "error"=>$database->error()[2]];
								}
								
							}
							if($cuestion["NOMBRE_CUESTIONARIO"] == "9.1 DIFUSIÓN" || ($cuestion["NOMBRE_CUESTIONARIO"] == "8.2 BITÁCORA DE MANTENIMIENTO" && $key == 0)){
								$database->insert("TBL_CUSTOM_LECONSULTORIA_PREGUNTAS", [
									"ID_SECCIONES" => $id_seccion,
									"CONCEPTO" => "FIRMA",
									"PREGUNTA" => "FIRMA",
									"TIPO" => "Input",
									"OPCIONES" => "",
									"ORDEN" => "1",
									"USUARIO_CREACION" => $USUARIO
								]);
								if ($database->error()[1] > 0) {
									$response = ["response"=>"error", "message"=>"Registro no guardado", "error"=>$database->error()[2]];
								}
							}
						}
						elseif ($seccion["TIPO"] == "multiple") {
							foreach ($preguntas["preguntas"] as $key => $preguntas) {
								
								for ($i=0; $i < $multiple; $i++) { 
									$num = $i + 1;
									//Insert preguntas multiples
									$database->insert("TBL_CUSTOM_LECONSULTORIA_PREGUNTAS", [
										"ID_SECCIONES" => $id_seccion,
										"CONCEPTO" => $preguntas["CONCEPTO"]." ".$num,
										"PREGUNTA" => $preguntas["PREGUNTAS"],
										"TIPO" => $preguntas["TIPO"],
										"OPCIONES" => $preguntas["OPCIONES"],
										"ORDEN" => $preguntas["ORDEN"],
										"USUARIO_CREACION" => $USUARIO
									]);
									if ($database->error()[1] > 0) {
										$response = ["response"=>"error", "message"=>"Registro no guardado", "error"=>$database->error()[2]];
									}
								}
							}
							if($cuestion["NOMBRE_CUESTIONARIO"] == "9.1 DIFUSIÓN"|| ($cuestion["NOMBRE_CUESTIONARIO"] == "8.2 BITÁCORA DE MANTENIMIENTO" && $key == 0)){
								$database->insert("TBL_CUSTOM_LECONSULTORIA_PREGUNTAS", [
									"ID_SECCIONES" => $id_seccion,
									"CONCEPTO" => "FIRMA",
									"PREGUNTA" => "FIRMA",
									"TIPO" => "Input",
									"OPCIONES" => "",
									"ORDEN" => "1",
									"USUARIO_CREACION" => $USUARIO
								]);
								if ($database->error()[1] > 0) {
									$response = ["response"=>"error", "message"=>"Registro no guardado", "error"=>$database->error()[2]];
								}
							}
						}
											
					}
				}

		}
		//Dejar acta vacia
		foreach ($acta as $key => $value) {
			foreach ($value as $key => $value) {
				if ($value == "1") {
					$nuevo["acta"][$key] = "";
				}elseif ($value == "0") {
					$nuevo["acta"][$key] = $value;
				}else {
					$nuevo["acta"][$key] = $value;
				}
				
			}
		}

		$database->update("TBL_CUSTOM_LECONSULTORIA_ACTA",
			[
				"RESPONSABLE" => $nuevo["acta"]["RESPONSABLE"] ,
				"R_SUPLENTE" => $nuevo["acta"]["R_SUPLENTE"] ,
				"COORDINADOR" => $nuevo["acta"]["COORDINADOR"] ,
				"C_SUPLENTE" => $nuevo["acta"]["C_SUPLENTE"] ,
				"JEFE_EDIFICIO" => $nuevo["acta"]["JEFE_EDIFICIO"] ,
				"J_E_SUPLENTE"=> $nuevo["acta"]["J_E_SUPLENTE"] ,
				"JEFE_PISO" => $nuevo["acta"]["JEFE_PISO"] ,
				"J_P_SUPLENTE" =>  $nuevo["acta"]["J_P_SUPLENTE"],
				"JEFE_AUXILIOS" => $nuevo["acta"]["JEFE_AUXILIOS"] ,
				"J_A_SUPLENTE" => $nuevo["acta"]["J_A_SUPLENTE"] ,
				"JEFE_PREVENCION" => $nuevo["acta"]["JEFE_PREVENCION"] ,
				"PREVENCION_SUPLENTE" => $nuevo["acta"]["PREVENCION_SUPLENTE"] ,
				"JEFE_EVACUACION"=> $nuevo["acta"]["JEFE_EVACUACION"] ,
				"EVACUACION_SUPLENTE"=> $nuevo["acta"]["EVACUACION_SUPLENTE"] ,
				"JEFE_BUSQUEDA"=> $nuevo["acta"]["JEFE_BUSQUEDA"] ,
				"J_B_SUPLENTE"=> $nuevo["acta"]["J_B_SUPLENTE"] ,
				"JEFE_MATERIALES_P"=>$nuevo["acta"]["JEFE_MATERIALES_P"],
				"J_MAT_SUPLENTE"=>$nuevo["acta"]["J_MAT_SUPLENTE"],
				"JEFE_MULTI"=> $nuevo["acta"]["JEFE_MULTI"] ,
				"J_M_SUPLENTE"=> $nuevo["acta"]["J_M_SUPLENTE"] ,
			], 
			[
				"ID"=> $id_acta
			]
		);

		if ($database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>"Registro no guardado", "error"=>$database->error()[2]];
		}
	}
		print_r(json_encode($response));
	}, $entidad."_insert_leconsultoria_proyecto");

// ===================== GET KARDEX_CUESTIONARIO ===========================
$router->map( 'GET', "$entidad/formulario/", function() {
    global $database,$INSTANCIA;

	$response = ["response" => "success", "message" => "Dato(s) Obtenido(s)"];

	$id_proyecto = $_REQUEST["id"];

	$responses["acta"] = $database->select("TBL_CUSTOM_LECONSULTORIA_ACTA",
                                           [
											"ID(ID)"
										   ],
										   [
											"ID_PROYECTO"=> $id_proyecto
										   ]
										   );
										   
	$preguntas["chec"]= $database->select("TBL_CUSTOM_LECONSULTORIA_PROYECTOS",
	                                 		[
												"[><]TBL_CUSTOM_LECONSULTORIA_TIPO_ACTA" => ["ID_TIPO_ACTA_CONSTITUTIVA" => "ID"]
											],
											[
												"TBL_CUSTOM_LECONSULTORIA_TIPO_ACTA.TIPO_ACTA"
											],
											[
												"TBL_CUSTOM_LECONSULTORIA_PROYECTOS.ID"=> $id_proyecto,
												"TBL_CUSTOM_LECONSULTORIA_PROYECTOS.ACTIVO"=> 1
											]
										  );
	
	if ($database->error()[1] > 0) {
		$response = ["response"=>"error", "message"=>"Registro no guardado", "error"=>$database->error()[2]];
	}

	foreach ($responses["acta"] as $value1) {

		$responses["cuestionarios"]= $database->select("TBL_CUSTOM_LECONSULTORIA_CUESTIONARIOS",
														[
															"[><]TBL_CUSTOM_LECONSULTORIA_PROYECTOS"  => ["ID_PROYECTO" => "ID"]
														],
														[
															"TBL_CUSTOM_LECONSULTORIA_CUESTIONARIOS.ID",
															"TBL_CUSTOM_LECONSULTORIA_CUESTIONARIOS.NOMBRE(CUESTIONARIOS)",
															"TBL_CUSTOM_LECONSULTORIA_PROYECTOS.NOMBRE(PROYECTO)"
														],
														[
															"TBL_CUSTOM_LECONSULTORIA_CUESTIONARIOS.ACTIVO"=> 1,
															"TBL_CUSTOM_LECONSULTORIA_CUESTIONARIOS.ID_PROYECTO"=> $id_proyecto, 
															"ORDER"=>["TBL_CUSTOM_LECONSULTORIA_CUESTIONARIOS.ORDEN" => "ASC"]
														]
														);
		$proyecto ="";

		foreach ($responses["cuestionarios"] as $key => $value) {
			$response["data"][$key]["ID"] = $value["ID"];
			$response["data"][$key]["CUESTIONARIOS"] = $value["CUESTIONARIOS"];
			$response["data"][$key]["PROYECTO"] = $value["PROYECTO"];
			$proyecto = $value["PROYECTO"];
		}

		// Agregar la acta constitutiva al principio de arreglo sin afectar los demas
		array_unshift($response["data"], array("ID" => $value1["ID"], "CUESTIONARIOS" => $preguntas["chec"][0]["TIPO_ACTA"], "PROYECTO" => $proyecto));
	}
	
    //  $response["last"]=$database->last();
    print_r(json_encode($response));
},$entidad."_get_formulario");

// ===================== UPDATE KARDEX_PREGUNTAS ===========================
$router->map('POST', "$entidad/update/kardex-preguntas", function (){
	global $database;
	$json = file_get_contents("php://input");
	$nuevo = json_decode($json);


});
// ===================== GET ALL KARDEX_CUESTIONARIO ===========================
$router->map('GET', "$entidad/formatos/", function(){
	global $database;
	$response = $database->select("TBL_CUSTOM_LECONSULTORIA_KARDEX_CUESTIONARIO", "*",
		[
			"ACTIVO" => 1,
			"ORDER" => ["ORDEN" => "ASC"]
		]
	);
	print_r(json_encode($response));

}, $entidad."_get_leconsultoria_formatos");


// ===================== DELETE KARDEX_CUESTIONARIO ===========================
$router->map("delete", "$entidad/destroy/cuestionario_kardex", function() {
	global $database;
	$json = file_get_contents("php://input");
	$nuevo = json_decode($json);
	$id = $nuevo->ID;
	$response["response"] = $id;;
	$database->delete("TBL_CUSTOM_LECONSULTORIA_KARDEX_CUESTIONARIO", ["ID" => $id]);
	if ($database->error()[1] > 0) {
		$response = ["response"=>"error", "message"=>"Registro no eliminado", "error"=>$database->error()[2]];
	}
	print_r(json_encode($response));
}, $entidad."_delete_leconsultoria_cuestionario" );


// ==================== INSERT KARDEX_CUESTIONARIO ===========================
$router->map( 'POST', "$entidad/create/cuestionario-kardex/", function() {
	global $database, $INSTANCIA;
	$json = file_get_contents("php://input");
	$nuevo = json_decode($json);

	$database->insert("TBL_CUSTOM_LECONSULTORIA_KARDEX_CUESTIONARIO", [
		"ID_INSTANCIA"	=> $INSTANCIA,
		"NOMBRE_CUESTIONARIO" => $nuevo->NOMBRE_CUESTIONARIO,
		"TIPO" => $nuevo->TIPO,
		"ORDEN" => $nuevo->ORDEN,
		"ACTIVO" => $nuevo->ACTIVO,
	]);

	if ($database->error()[1] > 0) {
		$response = ["response"=>"error", "message"=>"Registro no guardado", "error"=>$database->error()[2]];
	} else {
		$response = ["response"=>"success", "message"=>"Registro guardado", "id"=>$database->id()];
	}

	print_r(json_encode($response));
}, $entidad."_create_leconsultoria_cuestionarios_kardex");


// ===================== INSERT KARDEX_SECCIONES ========================
$router->map('POST', "$entidad/create/secciones-kardex/", function(){
	global $database;
	$json = file_get_contents("php://input");
	$nuevo = json_decode($json);
	$database->insert("TBL_CUSTOM_LECONSULTORIA_KARDEX_SECCIONES", [
		"ID_KARDEX_CUESTIONARIO" => $nuevo->ID_CUESTIONARIO,
		"NOMBRE_SECCION" => $nuevo->NUEVA_SECCION->nombre,
		"ORDEN" => $nuevo->NUEVA_SECCION->orden,
		"TIPO" => $nuevo->NUEVA_SECCION->tipo,
	]);

	
	if ($database->error()[1] > 0) {
		$response = ["response"=>"error", "message"=>"Registro no guardado", "error"=>$database->error()[2]];
	} else {
		$response = ["response"=>"success", "message"=>"Registro guardado", "id"=>$database->id()];
	}

	print_r(json_encode($response));

}, $entidad."_create_leconsultoria_secciones_kardex");

// ===================== GET KARDEX_SECCIONES ===========================
$router->map('GET', "$entidad/proyecto/secciones-kardex/", function() {
	global $database;
	$id_cuestionario = $_REQUEST["id"];
	
	$response['SECCIONES'] = $database->select("TBL_CUSTOM_LECONSULTORIA_KARDEX_SECCIONES",
		"*", ["ID_KARDEX_CUESTIONARIO" => $id_cuestionario]
	);

	foreach ($response['SECCIONES'] as $key => $value) {
		$response['SECCIONES'][$key]["PREGUNTAS"] = $database->select("TBL_CUSTOM_LECONSULTORIA_KARDEX_PREGUNTAS",
		[
			"[>]TBL_CUSTOM_LECONSULTORIA_KARDEX_SECCIONES" => ["ID_KARDEX_SECCION" => "ID"]
		],
		[
			"TBL_CUSTOM_LECONSULTORIA_KARDEX_PREGUNTAS.CONCEPTO",
			"TBL_CUSTOM_LECONSULTORIA_KARDEX_PREGUNTAS.PREGUNTAS",
			"TBL_CUSTOM_LECONSULTORIA_KARDEX_PREGUNTAS.ID",
			"TBL_CUSTOM_LECONSULTORIA_KARDEX_PREGUNTAS.TIPO as TIPO_PREGUNTA",
			"TBL_CUSTOM_LECONSULTORIA_KARDEX_PREGUNTAS.ORDEN",
			"TBL_CUSTOM_LECONSULTORIA_KARDEX_PREGUNTAS.ID_KARDEX_SECCION",
			"TBL_CUSTOM_LECONSULTORIA_KARDEX_SECCIONES.NOMBRE_SECCION",
			"TBL_CUSTOM_LECONSULTORIA_KARDEX_SECCIONES.ORDEN",

		], 
		["ID_KARDEX_SECCION" => $value["ID"]]
		);
	}
	

	print_r(json_encode($response));
}, $entidad."_get_leconsultoria_secciones_kardex");

	//==================ACTUALIZAR ACTA=============================
	$router->map('PUT', "$entidad/actas/", function () {
		global $database;
		$json = file_get_contents("php://input");
		error_log($json);
		$actaData = json_decode($json);
		print("Echo");
		$database->update("TBL_CUSTOM_LECONSULTORIA_ACTA", [
			"ID_PROYECTO" => $actaData -> ACTA -> ID_PROYECTO,
	 		"FECHA" => $actaData -> ACTA -> FECHA,
			"VIGENTE" => $actaData -> ACTA -> VIGENTE,
			"RESPONSABLE" => $actaData -> ACTA -> RESPONSABLE,
			"R_SUPLENTE" => $actaData -> ACTA -> R_SUPLENTE,
			"COORDINADOR" => $actaData -> ACTA -> COORDINADOR,
			"C_SUPLENTE" => $actaData -> ACTA -> C_SUPLENTE,
			"JEFE_EDIFICIO" => $actaData -> ACTA -> JEFE_EDIFICIO,
			"J_E_SUPLENTE" => $actaData -> ACTA -> J_E_SUPLENTE,
			"JEFE_PISO" => $actaData -> ACTA -> JEFE_PISO,
			"J_P_SUPLENTE" => $actaData -> ACTA -> J_P_SUPLENTE,
			"JEFE_AUXILIOS" => $actaData -> ACTA -> JEFE_AUXILIOS,
			"J_A_SUPLENTE" => $actaData -> ACTA -> J_A_SUPLENTE,
			"JEFE_PREVENCION" => $actaData -> ACTA -> JEFE_PREVENCION,
			"PREVENCION_SUPLENTE" => $actaData -> ACTA -> PREVENCION_SUPLENTE,
			"JEFE_EVACUACION" => $actaData -> ACTA -> JEFE_EVACUACION,
			"EVACUACION_SUPLENTE" => $actaData-> ACTA -> EVACUACION_SUPLENTE,
			"JEFE_BUSQUEDA" => $actaData -> ACTA -> JEFE_BUSQUEDA,
			"J_B_SUPLENTE" => $actaData -> ACTA -> J_B_SUPLENTE,
			"JEFE_MATERIALES_P" => $actaData -> ACTA -> JEFE_MATERIALES_P,
			"J_MAT_SUPLENTE" => $actaData -> ACTA -> J_MAT_SUPLENTE,
			"JEFE_MULTI" => $actaData -> ACTA -> JEFE_MULTI,
			"J_M_SUPLENTE" => $actaData -> ACTA -> J_M_SUPLENTE,
			"BRIGADISTAS_AUX" => $actaData -> ACTA -> BRIGADISTAS_AUX,
			"BRIGADISTAS_INCEN" => $actaData -> ACTA -> BRIGADISTAS_INCEN,
			"BRIGADISTAS_EVAC" => $actaData -> ACTA -> BRIGADISTAS_EVAC,
			"BRIGADISTAS_B_Y_R" => $actaData -> ACTA -> BRIGADISTAS_B_Y_R,
			"BRIGADISTAS_MAT" => $actaData -> ACTA -> BRIGADISTAS_MAT,
			"BRIGADISTAS_MULTI" => $actaData -> ACTA -> BRIGADISTAS_MULTI,
			"ID_ORGANIGRAMA" => $actaData -> ACTA ->ID_ORGANIGRAMA,
		], [
			"ID_PROYECTO" => $actaData->ACTA->ID_PROYECTO
		]);
		print $database->last_query();
		if ($database->error()[1] > 0) {
			$response = ["response" => "error", "message" => $database->error()[2]];
		} else {
			print $database->last_query();
			$response = ["response" => "success", "message" => $actaData];
		}

		print_r(json_encode($response));
	}, $entidad."_update_acta");

// ===================== UPDATE KARDEX_SECCIONES ===========================
$router->map('PUT', "$entidad/update/secciones-kardex/", function (){

	global $database;
	$json = file_get_contents("php://input");
	$nuevo = json_decode($json);
	$seccionId = $nuevo->ID;

	$database->update("TBL_CUSTOM_LECONSULTORIA_KARDEX_SECCIONES", [
		"NOMBRE_SECCION" => $nuevo->NOMBRE_SECCION,
		"ORDEN" => $nuevo->ORDEN,
		"TIPO" => $nuevo->TIPO,
		"FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
	], ["ID" => $seccionId]);
});

// ===================== UPDATE KARDEX_CUESTIONARIO ===========================
$router->map('PUT', "$entidad/update/cuestionario-kardex/", function (){
	global $database;

	$json = file_get_contents("php://input"); 
	$data = json_decode($json);
	$cuestionarioId = $data->ID;

	$database->update("TBL_CUSTOM_LECONSULTORIA_KARDEX_CUESTIONARIO", [
		"NOMBRE_CUESTIONARIO" => $data->NOMBRE_CUESTIONARIO,
		"TIPO" => $data->TIPO,
		"ORDEN" => $data->ORDEN,
		"ACTIVO" => $data->ACTIVO,
		"FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
	], ["ID" => $cuestionarioId]);
	
}, $entidad."_update_leconsultoria_cuestionario_kardex");

// ===================== DELETE KARDEX_PREGUNTAS ===========================
$router->map('POST', "$entidad/delete/preguntas-kardex/", function(){
	global $database;
	$json = file_get_contents("php://input");
	$data = json_decode($json);
	$id = $data->ID;

	$database->delete("TBL_CUSTOM_LECONSULTORIA_KARDEX_PREGUNTAS", ["ID" => $id]);

	if ($database->error()[1] > 0) {
		$response = ["response"=>"error", "message"=>"Registro no eliminado", "error"=>$database->error()[2]];
	} else {
		$response = ["response"=>"success", "message"=>"Registro eliminado"];
	}

	print_r(json_encode($response));
}, $entidad."_delete_leconsultoria_preguntas_kardex");
// ===================== INSERT KARDEX_PREGUNTAS ===========================
$router->map('POST', "$entidad/create/preguntas-kardex/", function (){
	global $database;
	$json = file_get_contents("php://input");
	$data = json_decode($json);

	if(isset($data->NUEVAS_PREGUNTAS)){
		foreach ($data->NUEVAS_PREGUNTAS as $key => $value) {
			$database->insert("TBL_CUSTOM_LECONSULTORIA_KARDEX_PREGUNTAS", [
				"ID_KARDEX_SECCION" => $value->seccion,
				"CONCEPTO" => $value->concepto,
				"PREGUNTAS" => $value->pregunta,
				"TIPO" => $value->tipo,
				"FECHA_CREACION" => date("Y-m-d H:i:s")
			]);
		}
	}

	foreach($data->SECCIONES as $key => $value){
		$database->update("TBL_CUSTOM_LECONSULTORIA_KARDEX_PREGUNTAS", [
			"ID_KARDEX_SECCION" => $value->PREGUNTAS[$key]->ID_KARDEX_SECCION,
			"CONCEPTO" => $value->PREGUNTAS[$key]->CONCEPTO,
			"PREGUNTAS" => $value->PREGUNTAS[$key]->PREGUNTAS,
			"TIPO" => $value->PREGUNTAS[$key]->TIPO,
			"ORDEN" => $value->PREGUNTAS[$key]->ORDEN
		], ["ID" => $value->PREGUNTAS[$key]->ID]);
	}

	
	
	
	if ($database->error()[1] > 0) {
		
		$response = ["response"=>"error", "message"=>"Registro no guardado", "error"=>$database->error()[2]];
	} else {
		$response = ["response"=>"success", "message"=>"Registro guardado"];
	}

	print_r(json_encode($response));
	
}, $entidad."_update_leconsultoria_preguntas_kardex");

// ===================== GET PROYECTO SECCIONES ===========================

// ===================== GET PROYECTO SECCIONES ===========================
$router->map('GET', "$entidad/proyecto/secciones/", function() {
    global $database, $INSTANCIA;

    $id_cuestionario = $_REQUEST["id"];

    // Obtener secciones
    $response["SECCIONES"] = $database->select("TBL_CUSTOM_LECONSULTORIA_SECCIONES", "*", [
        "ID_CUESTIONARIO" => $id_cuestionario
    ]);

    // Insertar registros base si faltan (para 4.1 y 3.1.1)
    foreach ($response["SECCIONES"] as &$seccion) {
        $nombre = strtoupper($seccion["NOMBRE"]);

        if (strpos($nombre, "DIRECTORIO DE LA UNIDAD INTERNA DE PROTECCIÓN") !== false) {
            $concepto_prefix = "REGISTRO ";
            $campos = ["NOMBRE", "PUESTO EN LA UIPC", "ÁREA DE TRABAJO", "TELÉFONO PERSONAL", "CORREO ELECTRÓNICO"];
            $max = 18;
        } elseif (strpos($nombre, "RELACIÓN DE PERSONAL CAPACITADO") !== false) {
            $concepto_prefix = "REGISTRO DE PERSONAL ";
            $campos = ["NOMBRE", "PUESTO DENTRO DE LA UIPC", "USO Y MANEJO DE EXTINTORES", "PRIMEROS AUXILIOS", "EVALUACIÓN Y RESGUARDO", "BÚSQUEDA Y RESCATE"];
            $max = 18;
        } else {
            continue;
        }

        $conceptos_existentes = $database->query(
            "SELECT DISTINCT CONCEPTO FROM TBL_CUSTOM_LECONSULTORIA_PREGUNTAS WHERE ID_SECCIONES = {$seccion['ID']}"
        )->fetchAll(PDO::FETCH_COLUMN);

        for ($i = 1; $i <= $max; $i++) {
            $concepto = $concepto_prefix . $i;
            if (!in_array($concepto, $conceptos_existentes)) {
                foreach ($campos as $orden => $campo) {
                    $tipo = ($campo === "CORREO ELECTRÓNICO") ? "Email" : (($campo === "TELÉFONO PERSONAL") ? "Number" : "Input");
                    $database->insert("TBL_CUSTOM_LECONSULTORIA_PREGUNTAS", [
                        "ID_SECCIONES" => $seccion["ID"],
                        "CONCEPTO" => $concepto,
                        "PREGUNTA" => $campo,
                        "TIPO" => $tipo,
                        "OPCIONES" => "",
                        "ORDEN" => $orden + 1,
                        "USUARIO_CREACION" => "sys"
                    ]);
                }
            }
        }
    }	

    // Recargar secciones ya con preguntas completas
    $response["SECCIONES"] = $database->select("TBL_CUSTOM_LECONSULTORIA_SECCIONES", "*", [
        "ID_CUESTIONARIO" => $id_cuestionario
    ]);

	foreach ($response["SECCIONES"] as $key => $seccion) {
		$nombre_seccion = strtoupper($seccion["NOMBRE"]);

		if (strpos($nombre_seccion, "RELACIÓN DE PERSONAL CAPACITADO") !== false) {
			// 1. Cargar todas las preguntas de la sección
			$preguntas = $database->select("TBL_CUSTOM_LECONSULTORIA_PREGUNTAS", "*", [
			"ID_SECCIONES" => $seccion["ID"],
			"PREGUNTA[!]" => "MANEJO DE EXTINTORES CURSO DEL PROVEEDOR"
			]);


			// 2. Filtrar solo las del 1 al 18
			$preguntas_filtradas = array_filter($preguntas, function ($p) {
				if (preg_match('/REGISTRO DE PERSONAL (\d+)$/', strtoupper($p["CONCEPTO"]), $match)) {
					$num = (int)$match[1];
					return $num >= 1 && $num <= 18;
				}
				return false;
			});

			// 3. Agrupar por CONCEPTO
			// 3. Agrupar por CONCEPTO y evitar duplicados de la misma pregunta
			$grupos = [];
			foreach ($preguntas_filtradas as $p) {
				$concepto = $p["CONCEPTO"];
				$pregunta = $p["PREGUNTA"];

				if (!isset($grupos[$concepto])) {
					$grupos[$concepto] = [];
				}

				$ya_existe = false;
				foreach ($grupos[$concepto] as $existente) {
					if (trim($existente["PREGUNTA"]) === trim($pregunta)) {
						$ya_existe = true;
						break;
					}
				}

				if (!$ya_existe) {
					$grupos[$concepto][] = $p;
				}
			}


			// 4. Ordenar por número
			uksort($grupos, function($a, $b) {
				return (int)filter_var($a, FILTER_SANITIZE_NUMBER_INT) - (int)filter_var($b, FILTER_SANITIZE_NUMBER_INT);
			});

			// 5. Agregar respuestas
			$response["SECCIONES"][$key]["CATEGORIAS"] = array_keys($grupos);
			$response["SECCIONES"][$key]["PREGUNTAS"] = [];

			foreach ($grupos as $concepto => $grupo) {
				foreach ($grupo as &$pregunta) {
					$respuesta = $database->get("TBL_CUSTOM_LECONSULTORIA_RESPUESTAS", "RESPUESTA", [
						"ID_PREGUNTA" => $pregunta["ID"]
					]);
					$pregunta["RESPUESTA"] = $respuesta ?: "dd/mm/aaaa";
				}
				$response["SECCIONES"][$key]["PREGUNTAS"][] = $grupo;
			}

        	continue; // Saltar bloque general
    	}

    	// 👇 Bloque original para el resto de las secciones
    	$aux = $database->query("SELECT DISTINCT CONCEPTO FROM TBL_CUSTOM_LECONSULTORIA_PREGUNTAS WHERE ID_SECCIONES = {$seccion['ID']}")->fetchAll();

		foreach ($aux as $key2 => $value) {
			$response["SECCIONES"][$key]["CATEGORIAS"][$key2] = $value["CONCEPTO"];
			$response["SECCIONES"][$key]["PREGUNTAS"][$key2] = $database->select("TBL_CUSTOM_LECONSULTORIA_PREGUNTAS", "*", [
				"ID_SECCIONES" => $seccion["ID"],
				"CONCEPTO" => $value["CONCEPTO"]
			]);

			foreach ($response["SECCIONES"][$key]["PREGUNTAS"][$key2] as $key3 => $pregunta) {
				$respuesta = $database->get("TBL_CUSTOM_LECONSULTORIA_RESPUESTAS", "RESPUESTA", [
					"ID_PREGUNTA" => $pregunta["ID"]
				]);
				$response["SECCIONES"][$key]["PREGUNTAS"][$key2][$key3]["RESPUESTA"] = $respuesta ?: "";
			}
		}
	}

    // Inyección desde acta
    $cuestionario = $database->get("TBL_CUSTOM_LECONSULTORIA_CUESTIONARIOS", ["NOMBRE", "ID_PROYECTO"], [
        "ID" => $id_cuestionario
    ]);

    $nombre_trim = trim($cuestionario["NOMBRE"]);
    $mapas_por_nombre = [
        "4.1 DIRECTORIO DE LA UNIDAD INTERNA DE PROTECCIÓN CIVIL" => [
            "campo_nombre" => "NOMBRE",
            "campo_puesto" => "PUESTO EN LA UIPC"
        ],
        "3.1.1 RELACIÓN DE PERSONAL CAPACITADO" => [
            "campo_nombre" => "NOMBRE",
            "campo_puesto" => "PUESTO DENTRO DE LA UIPC"
        ]
    ];

	if (isset($mapas_por_nombre[$nombre_trim])) {
        $acta = $database->get("TBL_CUSTOM_LECONSULTORIA_ACTA", "*", [
			"ID_PROYECTO" => $cuestionario["ID_PROYECTO"]
		]);

		$campos_activos = $database->get("TBL_CUSTOM_LECONSULTORIA_CAMPOS_ACTIVOS_ACTA", "*", [
			"ID_ACTA" => $acta["ID"]
		]);

		if ($acta && $campos_activos) {
			$map = [];
			$prefix = $nombre_trim === "3.1.1 RELACIÓN DE PERSONAL CAPACITADO" ? "REGISTRO DE PERSONAL " : "REGISTRO ";

			$acta_keys = [
				1 => "RESPONSABLE", 2 => "R_SUPLENTE", 3 => "COORDINADOR", 4 => "C_SUPLENTE",
				5 => "JEFE_EDIFICIO", 6 => "J_E_SUPLENTE", 7 => "JEFE_PISO", 8 => "J_P_SUPLENTE",
				9 => "JEFE_AUXILIOS", 10 => "J_A_SUPLENTE", 11 => "JEFE_PREVENCION", 12 => "PREVENCION_SUPLENTE",
				13 => "JEFE_EVACUACION", 14 => "EVACUACION_SUPLENTE", 15 => "JEFE_BUSQUEDA", 16 => "J_B_SUPLENTE",
				17 => "JEFE_MULTI", 18 => "J_M_SUPLENTE"
			];

			$nombres = [
				1 => "Responsable del Inmueble", 2 => "Suplente del Responsable del Inmueble",
				3 => "Coordinador Operativo", 4 => "Suplente del Coordinador Operativo",
				5 => "Jefe de Edificio", 6 => "Suplente del Jefe de Edificio",
				7 => "Jefe de Piso", 8 => "Suplente del Jefe de Piso",
				9 => "Jefe de la Brigada de Primeros Auxilios", 10 => "Suplente del Jefe de Brigada de Primeros Auxilios",
				11 => "Jefe de la Brigada de Prevención de Incendios", 12 => "Suplente del Jefe de la Brigada de Prevención de Incendios",
				13 => "Jefe de la Brigada de Evacuación", 14 => "Suplente del Jefe de la Brigada de Evacuación",
				15 => "Jefe de la Brigada de Búsqueda y Rescate", 16 => "Suplente del Jefe de la Brigada de Búsqueda y Rescate",
				17 => "Jefe de la Brigada Multifuncional", 18 => "Suplente del Jefe de Brigada Multifuncional"
			];

			// Construir solo registros activos
			for ($i = 1; $i <= 18; $i++) {
				$acta_key = $acta_keys[$i];
				$activo_key = $acta_key . "_ACTIVO";

				if (!empty($campos_activos[$activo_key]) && $campos_activos[$activo_key] == 1) {
					$key = $prefix . $i;
					$map[$key] = [
						"NOMBRE" => $acta[$acta_key] ?? "",
						"PUESTO" => $nombres[$i]
					];
				}
			}

			$campo_nombre = $mapas_por_nombre[$nombre_trim]["campo_nombre"];
			$campo_puesto = $mapas_por_nombre[$nombre_trim]["campo_puesto"];

			// Filtrar completamente las secciones
			foreach ($response["SECCIONES"] as $seccion_key => &$seccion) {
				$categorias_activas = [];

				foreach ($seccion["PREGUNTAS"] as $grupo_key => &$grupo) {
					$preguntas_filtradas = [];
					
					foreach ($grupo as $pregunta) {
						$concepto = trim($pregunta["CONCEPTO"] ?? "");
						
						// Solo incluir preguntas de conceptos activos
						if (isset($map[$concepto])) {
							$campo = trim($pregunta["PREGUNTA"] ?? "");
							
							if ($campo === $campo_nombre || $campo === $campo_puesto) {
								$valor = $campo === $campo_nombre ? $map[$concepto]["NOMBRE"] : $map[$concepto]["PUESTO"];

								if ($campo === $campo_nombre) {
        							$pregunta["RESPUESTA"] = $valor;
								} else {
									// Para las demás preguntas, mantener la lógica original
									$ya_hay = $database->get("TBL_CUSTOM_LECONSULTORIA_RESPUESTAS", "RESPUESTA", [
										"ID_PREGUNTA" => $pregunta["ID"]
									]);

									if (!$ya_hay) {
										$pregunta["RESPUESTA"] = $valor;
									}
								}
							}
							
							$preguntas_filtradas[] = $pregunta;

							// Agregar la categoría a las activas si aún no está
							if (!in_array($concepto, $categorias_activas)) {
								$categorias_activas[] = $concepto;
							}
						}
					}
					
					$grupo = $preguntas_filtradas;
				}

				// Filtrar arrays vacíos
				$seccion["PREGUNTAS"] = array_filter($seccion["PREGUNTAS"], function($grupo) {
					return !empty($grupo);
				});
				
				// Reindexar para mantener índices consecutivos
				$seccion["PREGUNTAS"] = array_values($seccion["PREGUNTAS"]);

				usort($categorias_activas, function($a, $b) {
					$num_a = (int)filter_var($a, FILTER_SANITIZE_NUMBER_INT);
					$num_b = (int)filter_var($b, FILTER_SANITIZE_NUMBER_INT);
					return $num_a - $num_b;
				});

				$categorias_reindexadas = [];
				foreach ($categorias_activas as $index => $categoria) {
					// Extraer el prefijo (ej: "REGISTRO " o "REGISTRO DE PERSONAL ")
					if (preg_match('/^(.+?)(\d+)$/', $categoria, $matches)) {
						$prefijo = $matches[1];
						$nuevo_numero = $index + 1;
						$categorias_reindexadas[] = $prefijo . $nuevo_numero;
					}
				}
				
				$seccion["CATEGORIAS"] = $categorias_reindexadas;
			}

			// NUEVO: Filtrar secciones completamente vacías
			$response["SECCIONES"] = array_filter($response["SECCIONES"], function($seccion) {
				return !empty($seccion["PREGUNTAS"]);
			});

			// Reindexar secciones
			$response["SECCIONES"] = array_values($response["SECCIONES"]);
		}
	}

    $response["last"] = $database->last();
    print_r(json_encode($response));
}, $entidad . "_get_proyecto_secciones");

// ===================== GET PROYECTO SECCIONES ===========================
$router->map( 'GET', "$entidad/actas/", function() {
    global $database,$INSTANCIA;
    $id_actas = $_REQUEST["id"];
	if($database->has("TBL_CUSTOM_LECONSULTORIA_ACTA",["ID"=> $id_actas])){
		$response["data"] = ["existe" => true];
	}else {
		$response["data"] = ["existe" => false];
	}
	$response["idproyecto"] = $database->get("TBL_CUSTOM_LECONSULTORIA_ACTA",["ID_PROYECTO"],["ID"=>$_REQUEST["id"]]);

    $response["last"]=$database->last();
    print_r(json_encode($response));
},$entidad."_get_actas");
// ===================== GET ORGANIGRAMA ===========================
$router->map( 'GET', "$entidad/organigrama/", function() {
    global $database,$INSTANCIA;
    $id_proyecto = $_REQUEST["id_proyecto"];
	$id_acta = $database->get("TBL_CUSTOM_LECONSULTORIA_ACTA","ID",["ID_PROYECTO"=>$id_proyecto]);

	if($database->has("TBL_CUSTOM_LECONSULTORIA_ORGANIGRAMA",["ID_ACTA"=> $id_acta])){
		$response["data"] = $database->select("TBL_CUSTOM_LECONSULTORIA_ORGANIGRAMA", [
			"[><]TBL_CUSTOM_LECONSULTORIA_CURSOS" => ["ID" => "ID_ORGANIGRAMA"]
		], [
			"TBL_CUSTOM_LECONSULTORIA_ORGANIGRAMA.ID",
			"TBL_CUSTOM_LECONSULTORIA_ORGANIGRAMA.ID_ACTA",
			"TBL_CUSTOM_LECONSULTORIA_ORGANIGRAMA.CARGO_ORGANIGRAMA",
			"TBL_CUSTOM_LECONSULTORIA_ORGANIGRAMA.NOMBRE_PERSONAL",
			"TBL_CUSTOM_LECONSULTORIA_ORGANIGRAMA.APELLIDOS",
			"TBL_CUSTOM_LECONSULTORIA_ORGANIGRAMA.EMAIL",
			"TBL_CUSTOM_LECONSULTORIA_ORGANIGRAMA.TELEFONO",
			"MANEJO_EXTINTORES",
			"PRIMEROS_AUXILIOS",
			"EVACUACION_RESGUARDO",
			"BUSQUEDA_RESCATE",
		], [
			"TBL_CUSTOM_LECONSULTORIA_ORGANIGRAMA.ID_ACTA" => $id_acta,
		]);
		
	}
    print_r(json_encode($response));
},$entidad."_get_organigrama");
// ===================== UPDATE ORGANIGRAMA ===========================
$router->map( 'POST', "$entidad/update/organigrama/", function() {
    global $database,$INSTANCIA;
    $json = file_get_contents("php://input"); 
    $respuestas = json_decode($json);
	
	foreach($respuestas->ORGANIGRAMA as $key => $value){
		$database->update("TBL_CUSTOM_LECONSULTORIA_ORGANIGRAMA",
		[
			"CARGO_ORGANIGRAMA" => $value->CARGO_ORGANIGRAMA,
			"NOMBRE_PERSONAL" => $value->NOMBRE_PERSONAL,
			"APELLIDOS" => $value->APELLIDOS,
			"EMAIL" => $value->EMAIL,
			"TELEFONO" => $value->TELEFONO
		],["ID"=>$value->ID]);

		if($database->has("TBL_CUSTOM_LECONSULTORIA_CURSOS",["ID_ORGANIGRAMA"=>$value->ID]))
		{
			$database->update("TBL_CUSTOM_LECONSULTORIA_CURSOS",[
				"MANEJO_EXTINTORES" => $value->MANEJO_EXTINTORES,
				"PRIMEROS_AUXILIOS" => $value->PRIMEROS_AUXILIOS,
				"EVACUACION_RESGUARDO" => $value->EVACUACION_RESGUARDO,
				"BUSQUEDA_RESCATE" => $value->BUSQUEDA_RESCATE,
			],["ID_ORGANIGRAMA"=>$value->ID]);
		}else {
			$database->insert("TBL_CUSTOM_LECONSULTORIA_CURSOS",[
				"ID_ORGANIGRAMA" => $value->ID,
				"MANEJO_EXTINTORES" => $value->MANEJO_EXTINTORES,
				"PRIMEROS_AUXILIOS" => $value->PRIMEROS_AUXILIOS,
				"EVACUACION_RESGUARDO" => $value->EVACUACION_RESGUARDO,
				"BUSQUEDA_RESCATE" => $value->BUSQUEDA_RESCATE,
			]);
		}

	}
	
	

    if($database->error()[0] != 0){
        $response["error"] = $database->error()[2];
    }else{
        $response["success"] = "Se ha actualizado correctamente";
    }
	
    print_r(json_encode($response));
},$entidad."_update_organigrama");

// ===================== INSERT CARGO ORGANIGRAMA ===========================
$router->map( 'PUT', "$entidad/insert/cargo/organigrama/", function() {
    global $database,$INSTANCIA;
    $json = file_get_contents("php://input"); 
    $respuestas = json_decode($json);
	$id_acta = $database->get("TBL_CUSTOM_LECONSULTORIA_ACTA","ID",["ID_PROYECTO"=>$respuestas->post_data->ID_PROYECTO]);
	foreach($respuestas->post_data->NUEVO_CARGO as $key => $value){
		if (!empty($value->cargo_nuevo) && !empty($value->personal_nuevo)) {
			$database->insert("TBL_CUSTOM_LECONSULTORIA_ORGANIGRAMA",[
				"ID_ACTA" => $id_acta,
				"CARGO_ORGANIGRAMA" => $value->cargo_nuevo,
				"NOMBRE_PERSONAL" => $value->personal_nuevo,
				"APELLIDOS" => $value->apellidos,
				"EMAIL" => $value->email,
				"TELEFONO" => $value->telefono,
			]);
		}
	}
	

    if($database->error()[0] != 0){
        $response["error"] = $database->error()[2];
    }else{
        $response["success"] = "Se ha agregado correctamente";
    }
	
    print_r(json_encode($response));
},$entidad."_insert_cargo_organigrama");

// ============== GET PROYECTO =========================
$router->map('GET', "$entidad/proyecto_le/", function() {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    $id_error = null;

    $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, &$response, &$id_error)
	{

        $proyec = $database->get("TBL_CUSTOM_LECONSULTORIA_ACTA",
                                [
                                    "ID_PROYECTO"
                                ],
                                [
                                    "ID" => $_REQUEST["id"]
                                ]
        );

        $error_info = $database->error();
        if($error_info[2])
		{
            $codigo_error = "BDL-000005 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(!$proyec)
		{
            $codigo_error = "LEP-000003";
            $mensaje_error = "Proyecto no encontrado";
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $response["PROYECTO"] = $database->get("TBL_CUSTOM_LECONSULTORIA_PROYECTOS",
                                            "*",
                                            [
                                                "ID" => $proyec["ID_PROYECTO"]
                                            ]
        );

        $error_info = $database->error();
        if($error_info[2])
		{
            $codigo_error = "BDL-000006 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(!$response["PROYECTO"])
		{
            $codigo_error = "LEP-000004";
            $mensaje_error = "No se pudo obtener la información del proyecto";
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $response["CLIENTE"] = $database->get("TBL_CUSTOM_LECONSULTORIA_CLIENTES",
                                            "*",
                                            [
                                                "ID" => $response["PROYECTO"]["ID_CLIENTES"]
                                            ]
        );

        $error_info = $database->error();
        if($error_info[2])
		{
            $codigo_error = "BDL-000007 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if($response["CLIENTE"])
		{
            $response["CLIENTE"]["CIUDAD"] = $database->get("TBL_SUPERADMIN_CODIGOS_POSTALES", "CIUDAD",
                                                        [
                                                            "CODIGO_POSTAL" => $response["CLIENTE"]["CP"]
                                                        ]
            );
        }

        $acta_data = $database->get("TBL_CUSTOM_LECONSULTORIA_ACTA", "*", [
			"ID_PROYECTO" => $proyec["ID_PROYECTO"]
		]);

		$error_info = $database->error();
        if($error_info[2])
		{
            $codigo_error = "BDL-000008 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

		if (!$acta_data) {
			return false;
		}

		$campos_activos = $database->get("TBL_CUSTOM_LECONSULTORIA_CAMPOS_ACTIVOS_ACTA", "*", [
			"ID_ACTA" => $acta_data["ID"]
		]);

		$error_info = $database->error();
        if($error_info[2])
		{
            $codigo_error = "BDL-000009 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

		$acta = [
			"ID" => $acta_data["ID"],
			"ID_PROYECTO" => $acta_data["ID_PROYECTO"],
			"VIGENTE" => $acta_data["VIGENTE"],
			"FECHA" => $acta_data["FECHA"]
		];

		$campos_mapeo = [
			"RESPONSABLE_ACTIVO" => "RESPONSABLE",
			"R_SUPLENTE_ACTIVO" => "R_SUPLENTE",
			"COORDINADOR_ACTIVO" => "COORDINADOR",
			"C_SUPLENTE_ACTIVO" => "C_SUPLENTE",
			"JEFE_EDIFICIO_ACTIVO" => "JEFE_EDIFICIO",
			"J_E_SUPLENTE_ACTIVO" => "J_E_SUPLENTE",
			"JEFE_PISO_ACTIVO" => "JEFE_PISO",
			"J_P_SUPLENTE_ACTIVO" => "J_P_SUPLENTE",
			"JEFE_AUXILIOS_ACTIVO" => "JEFE_AUXILIOS",
			"J_A_SUPLENTE_ACTIVO" => "J_A_SUPLENTE",
			"JEFE_PREVENCION_ACTIVO" => "JEFE_PREVENCION",
			"PREVENCION_SUPLENTE_ACTIVO" => "PREVENCION_SUPLENTE",
			"JEFE_EVACUACION_ACTIVO" => "JEFE_EVACUACION",
			"EVACUACION_SUPLENTE_ACTIVO" => "EVACUACION_SUPLENTE",
			"JEFE_BUSQUEDA_ACTIVO" => "JEFE_BUSQUEDA",
			"J_B_SUPLENTE_ACTIVO" => "J_B_SUPLENTE",
			"JEFE_MATERIALES_P_ACTIVO" => "JEFE_MATERIALES_P",
			"J_MAT_SUPLENTE_ACTIVO" => "J_MAT_SUPLENTE",
			"JEFE_MULTI_ACTIVO" => "JEFE_MULTI",
			"J_M_SUPLENTE_ACTIVO" => "J_M_SUPLENTE"
		];

		foreach ($campos_mapeo as $campo_activo => $campo_original) {
			if ($campos_activos[$campo_activo] == 1) {
				$acta[$campo_original] = $acta_data[$campo_original];
			} else {
				$acta[$campo_original] = null;
			}
		}

    
        if($acta)
		{
            $response["ACTA"] = $acta;
            $response["ACTIVOS"] = [];

            foreach($acta as $key => $value)
			{
				// Campos fijos siempre se incluyen
				if(in_array($key, ["ID", "ID_PROYECTO", "FECHA"])) {
					$response["ACTIVOS"][$key] = $value;
				}
				// Para otros campos, verificar si están activos (independiente del valor)
				else {
					$campo_activo = $key . "_ACTIVO";
					if(isset($campos_activos[$campo_activo]) && $campos_activos[$campo_activo] == 1) {
						$response["ACTIVOS"][$key] = $value; // Incluye valores null, vacíos, etc.
					}
				}
			}
        }
		
        $response["proyec"] = $proyec;

        return true;
    }, true);

    if($respuesta)
	{
        echo json_encode($response, JSON_PRETTY_PRINT);
    }
	else
	{
        echo json_encode([
									"error" => true,
									"codigo" => $codigo_error,
									"mensaje" => $mensaje_error,
									"tipo" => $tipo_error
								], JSON_PRETTY_PRINT);
    }
}, $entidad . "_proyecto_le");

/// ============== POST RESPUESTAS CUESTIONARIOS PROYECTO ===========================
$router->map('POST', "$entidad/proyecto/respuestas/", function() {
    global $database, $INSTANCIA;

    $json = file_get_contents("php://input"); 
    $respuestas = json_decode($json);
    $id_proyecto = $respuestas->ID_PROYECTO;
    $preguntas = $respuestas->RESPUESTAS;
    $imagenes = $respuestas->IMAGENES;

foreach ($preguntas as $value) {
  $aux = $value->PREGUNTAS;

  foreach ($aux as $grupo) {
    foreach ($grupo as $pregunta) {
      $id = property_exists($pregunta, 'ID') ? $pregunta->ID : null;
      $respuesta = $pregunta->RESPUESTA ?? "";

      if ($id) {
        $existe = $database->has("TBL_CUSTOM_LECONSULTORIA_RESPUESTAS", [
          "ID_PREGUNTA" => $id
        ]);

        if ($existe) {
          $database->update("TBL_CUSTOM_LECONSULTORIA_RESPUESTAS", [
            "RESPUESTA" => $respuesta
          ], [
            "ID_PREGUNTA" => $id
          ]);
        } else {
          $database->insert("TBL_CUSTOM_LECONSULTORIA_RESPUESTAS", [
            "ID_PREGUNTA" => $id,
            "RESPUESTA" => $respuesta
          ]);
        }
      } else {
        // Inserta pregunta nueva si no hay ID
        if (
          isset($pregunta->ID_SECCIONES) &&
          isset($pregunta->CONCEPTO) &&
          isset($pregunta->PREGUNTA)
        ) {
          $id_pregunta_nueva = $database->insert("TBL_CUSTOM_LECONSULTORIA_PREGUNTAS", [
            "ID_SECCIONES" => $pregunta->ID_SECCIONES,
            "CONCEPTO" => $pregunta->CONCEPTO,
            "PREGUNTA" => $pregunta->PREGUNTA,
            "TIPO" => $pregunta->TIPO ?? "Input",
            "ORDEN" => $pregunta->ORDEN ?? 1,
            "USUARIO_CREACION" => "sys"
          ]);

          if ($id_pregunta_nueva) {
            $database->insert("TBL_CUSTOM_LECONSULTORIA_RESPUESTAS", [
              "ID_PREGUNTA" => $id_pregunta_nueva,
              "RESPUESTA" => $respuesta
            ]);
          }
        }
      }
    }
  }
}



    foreach ($imagenes as $key => $imagen) {
        $database->insert("TBL_CUSTOM_LECONSULTORIA_RESPUESTAS_EVIDENCIA", [
            "IMAGEN" => $imagen,
            "ID_PREGUNTA" => 1
        ]);
    }

    if ($database->error()[0] != 0) {
        $response["error"] = $database->error()[2];
    } else {
        $response["success"] = "OK";
    }

    print_r(json_encode($response));
}, $entidad . "post_agregar_respuestas");

// =============== UPLOAD FILE ORGANIGRAMA  ==================
$router->map( 'POST', "$entidad/upload/organigrama/file/", function(){
	global $database, $TOKEN, $INSTANCIA, $global_repopath;
	$id = $_REQUEST["id"];

	$output_dir = $global_repopath . '/public';
	if(isset($_FILES["myFile"]))
	{
		$ret = array();
		$response = array();
		$error = $_FILES["myFile"]["error"];
	
		if(!is_array($_FILES["myFile"]["name"])) //single file
		{
			$ext = pathinfo($_FILES["myFile"]["name"], PATHINFO_EXTENSION);
			$fileName = date('YmdHis')."-".$TOKEN.".".$ext;
		 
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

				if($database->has("TBL_CUSTOM_LECONSULTORIA_ORGANIGRAMAS_ARCHIVOS",["ID_PROYECTO"=>$id])){
					$database->update("TBL_CUSTOM_LECONSULTORIA_ORGANIGRAMAS_ARCHIVOS",
						[
							"ARCHIVADO" => 1
						],
						[
							"ID_PROYECTO"=>$id,
							"ID_INSTANCIA" => $INSTANCIA
						]
					);
				}

				$database->insert("TBL_CUSTOM_LECONSULTORIA_ORGANIGRAMAS_ARCHIVOS",[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_PROYECTO" => $id,
					"NOMBRE_ORGANIGRAMA" => $fileName,
				]);
				

				if ( $database->error()[1] > 0) {
					$response = ["response"=>"error", "message"=>$database->error()[2]];
					print_r(json_encode($response)); 
					die();
				}

				$response["id"] = $id;
				$response["last"] = $database->last();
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
}, $entidad."_upload_ogranigrama_file");


//===================== INSERT NUEVO FORMATO A PROYECTO =======================
$router->map('POST', "$entidad/proyecto/nuevo_formato/", function (){
	global $database, $INSTANCIA, $USUARIO;

	$nombre_cuestionario = $_REQUEST["cuestionario"];	//Se obtiene el id del curso
	$id_proyecto = $_REQUEST["id_proyecto"];	

	$mensaje_error = "";
	$codigo_error = "";

	$respuesta = $database->action(function ($database) use (&$id_proyecto, &$nombre_cuestionario, &$mensaje_error, &$codigo_error, $INSTANCIA, $USUARIO)
	{
		$info_cuestionario = $database->select("TBL_CUSTOM_LECONSULTORIA_KARDEX_CUESTIONARIO",
			"*",
			[				
				"ID_INSTANCIA" => $INSTANCIA,
				"ACTIVO" => 1,
				"NOMBRE_CUESTIONARIO" => $nombre_cuestionario
			]
		);

		$error_info = $database->error();
		if ($error_info[2]){
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}

		$info_proyecto = $database->select("TBL_CUSTOM_LECONSULTORIA_PROYECTOS",
			"*",
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID" => $id_proyecto,
				"STATUS" => 'Activo'
			]
		);

		$error_info = $database->error();
		if ($error_info[2]){
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}
				
		//Insert cuestionarios
		$database->insert("TBL_CUSTOM_LECONSULTORIA_CUESTIONARIOS", [
			"ID_INSTANCIA" => $INSTANCIA,
			"ID_PROYECTO" => $id_proyecto,
			"ID_KARDEX_CUESTION" => $info_cuestionario[0]["ID"],
			"NOMBRE" => $info_cuestionario[0]["NOMBRE_CUESTIONARIO"],
			"ORDEN" => $info_cuestionario[0]["ORDEN"],
			"USUARIO_CREACION" => $USUARIO
		]);

		$error_info = $database->error();
		if ($error_info[2]){
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}

		$id_cuestionario= $database->id();

		$preguntas["secciones"] = $database->select("TBL_CUSTOM_LECONSULTORIA_KARDEX_SECCIONES","*",["ID_KARDEX_CUESTIONARIO"=> $info_cuestionario[0]["ID"]]);

		foreach ($preguntas["secciones"] as $key => $seccion) {
			//Insert secciones
			$database->insert("TBL_CUSTOM_LECONSULTORIA_SECCIONES", [
				"ID_CUESTIONARIO" => $id_cuestionario,
				"NOMBRE" => $seccion["NOMBRE_SECCION"],
				"ORDEN" => $seccion["ORDEN"],
				"TIPO" => $seccion["TIPO"],
				"USUARIO_CREACION" => $USUARIO
			]);

			$error_info = $database->error();
			if ($error_info[2]){
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
			}
	
			$id_seccion= $database->id();

			$preguntas["preguntas"] = $database->select("TBL_CUSTOM_LECONSULTORIA_KARDEX_PREGUNTAS","*",["ID_KARDEX_SECCION"=> $seccion["ID"]]);

			if ($seccion["TIPO"] == "simple" || $seccion["TIPO"] == "title") {
				foreach ($preguntas["preguntas"] as $key => $preguntas) {
					//Insert preguntas simples
					$database->insert("TBL_CUSTOM_LECONSULTORIA_PREGUNTAS", [
						"ID_SECCIONES" => $id_seccion,
						"CONCEPTO" => $preguntas["CONCEPTO"],
						"PREGUNTA" => $preguntas["PREGUNTAS"],
						"TIPO" => $preguntas["TIPO"],
						"OPCIONES" => $preguntas["OPCIONES"],
						"ORDEN" => $preguntas["ORDEN"],
						"USUARIO_CREACION" => $USUARIO
					]);

					$error_info = $database->error();
					if ($error_info[2]){
						$codigo_error = $error_info[1];
						$mensaje_error = $error_info[2];
						return false;
					}
					
				}
				if($cuestion["NOMBRE_CUESTIONARIO"] == "9.1 DIFUSIÓN" || ($cuestion["NOMBRE_CUESTIONARIO"] == "8.2 BITÁCORA DE MANTENIMIENTO" && $key == 0)){
					$database->insert("TBL_CUSTOM_LECONSULTORIA_PREGUNTAS", [
						"ID_SECCIONES" => $id_seccion,
						"CONCEPTO" => "FIRMA",
						"PREGUNTA" => "FIRMA",
						"TIPO" => "Input",
						"OPCIONES" => "",
						"ORDEN" => "1",
						"USUARIO_CREACION" => $USUARIO
					]);

					$error_info = $database->error();
					if ($error_info[2]){
						$codigo_error = $error_info[1];
						$mensaje_error = $error_info[2];
						return false;
					}
				}
			}
			elseif ($seccion["TIPO"] == "multiple") {
				foreach ($preguntas["preguntas"] as $key => $preguntas) {
					
					for ($i=0; $i < $multiple; $i++) { 
						$num = $i + 1;
						//Insert preguntas multiples
						$database->insert("TBL_CUSTOM_LECONSULTORIA_PREGUNTAS", [
							"ID_SECCIONES" => $id_seccion,
							"CONCEPTO" => $preguntas["CONCEPTO"]." ".$num,
							"PREGUNTA" => $preguntas["PREGUNTAS"],
							"TIPO" => $preguntas["TIPO"],
							"OPCIONES" => $preguntas["OPCIONES"],
							"ORDEN" => $preguntas["ORDEN"],
							"USUARIO_CREACION" => $USUARIO
						]);

						$error_info = $database->error();
						if ($error_info[2]){
							$codigo_error = $error_info[1];
							$mensaje_error = $error_info[2];
							return false;
						}
					}
				}
				if($cuestion["NOMBRE_CUESTIONARIO"] == "9.1 DIFUSIÓN"|| ($cuestion["NOMBRE_CUESTIONARIO"] == "8.2 BITÁCORA DE MANTENIMIENTO" && $key == 0)){
					$database->insert("TBL_CUSTOM_LECONSULTORIA_PREGUNTAS", [
						"ID_SECCIONES" => $id_seccion,
						"CONCEPTO" => "FIRMA",
						"PREGUNTA" => "FIRMA",
						"TIPO" => "Input",
						"OPCIONES" => "",
						"ORDEN" => "1",
						"USUARIO_CREACION" => $USUARIO
					]);
					$error_info = $database->error();
					if ($error_info[2]){
						$codigo_error = $error_info[1];
						$mensaje_error = $error_info[2];
						return false;
					}
				}
			}
								
		}	

		return true;

	}, true);

	//Verificamos que la respuesta sea true
	if ($respuesta === true)
	{
		$response["response"] = "success";
		$response["title"] = "¡Excelente!";
		$response["message"] = "Se adjunto el nuevo formato al proyecto.";

	}
	else 
	{
		$response["response"] = "error";
		$response["title"] = "Hubo un error al intentar adjuntar el formato al proyecto.";
		$response["message"] = ["Hubo un problema al intentar crear el formato debido a: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];		
	}

	print_r(json_encode($response));
}, $entidad."_post_nuevo_formato_proyecto");


//===================== GET ORGANIGRAMA PROYECTO =======================
$router->map('GET', "$entidad/proyecto/organigrama/", function (){
	global $database, $INSTANCIA, $USUARIO;
	
	$id_proyecto = $_REQUEST["id_proyecto"];	

	$mensaje_error = "";
	$codigo_error = "";

	$organigrama = [];

	$respuesta = $database->action(function ($database) use (&$id_proyecto, &$organigrama, &$mensaje_error, &$codigo_error, $INSTANCIA, $USUARIO)
	{
		$organigrama = $database->get("TBL_CUSTOM_LECONSULTORIA_ORGANIGRAMAS_ARCHIVOS",
			"*",
			[				
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_PROYECTO" => $id_proyecto,
				"ARCHIVADO" => 0	
			]
		);

		$error_info = $database->error();
		if ($error_info[2]){
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}	

		if(!$organigrama){
			$codigo_error = 'Organigrama no encontrado';
			$mensaje_error = 'No se encontro el organigrama del proyecto';
			return false;
		}

		return true;

	}, true);

	//Verificamos que la respuesta sea true
	if ($respuesta === true)
	{
		$response["response"] = "success";
		$response["data"] = $organigrama;
		$response["last"] = $database->last();
		$response["title"] = "¡Excelente!";
		$response["message"] = "Se obtuvo el organigrama el proyecto.";

	}
	else 
	{
		$response["response"] = "error";
		$response["title"] = "Hubo un error al intentar obtener el organigrama del proyecto.";
		$response["message"] = ["Hubo un problema al intentar obtener el organigrama del proyecto: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];		
	}

	print_r(json_encode($response));
}, $entidad."_get_organigrama_proyecto");