<?php 

$entidad = "private/pearo";

// ================================ GET CLIENTES PEARO========================
	$clientes = new GetDBOperation("TBL_CUSTOM_PEARO_EMPRESAS");
	$clientes->columns = ["ID","NOMBRE", "RAZON_SOCIAL","NOMBRE_EMPRESA"
									,"GIRO_EMPRESA","DIRECCION_EMPRESA","NOMBRE_CONTACTO","PUESTO_CONTACTO","EMAIL_CONTACTO",
									"TELEFONO_CONTACTO","TAMANO_EMPRESA"];
	$clientes->where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1];
	$router->map( 'GET', "$entidad/clientes/", function(){
		global $clientes;
		$response = $clientes->execute();
		print_r(json_encode($response));
	}, $entidad."_clientes");

// ======================= GET CLIENTE PEARO BY ID================
	$get_cliente = new GetDBOperation("TBL_CUSTOM_PEARO_EMPRESAS");
	$get_cliente->columns = "*";
	$get_cliente->where = ["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA, "ACTIVO" =>1];
	$router->map( 'GET', "$entidad/cliente/", function(){
		global $get_cliente;
		$response = $get_cliente->execute();
		print_r(json_encode($response));
	}, $entidad."_get_cliente");

// =============================UPDATE CLIENTE PEARO BY ID==========================
	$update_cliente_pearo = new UpdateDBOperation("TBL_CUSTOM_PEARO_EMPRESAS", ["NOMBRE","RAZON_SOCIAL","NOMBRE_EMPRESA","GIRO_EMPRESA","TAMANO_EMPRESA","DIRECCION_EMPRESA","NOMBRE_CONTACTO","PUESTO_CONTACTO","EMAIL_CONTACTO","TELEFONO_CONTACTO","ACTIVO"], "ID");
	$router->map( 'PUT', "$entidad/cliente/", function(){
		global $update_cliente_pearo, $database;
		$response = $update_cliente_pearo->execute();
		print_r(json_encode($response));
	}, $entidad."_update_cliente_pearo"); 

// ===========================INSERT CLIENTE PEARO================
	$insert_cliente_pearo = new InsertDBOperation("TBL_CUSTOM_PEARO_EMPRESAS",["NOMBRE","RAZON_SOCIAL","NOMBRE_EMPRESA","GIRO_EMPRESA","TAMANO_EMPRESA","DIRECCION_EMPRESA","NOMBRE_CONTACTO","PUESTO_CONTACTO","EMAIL_CONTACTO","TELEFONO_CONTACTO"]);
	$insert_cliente_pearo->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$router->map( 'POST', "$entidad/cliente/", function(){
		global $insert_cliente_pearo, $database, $INSTANCIA;
		$response = $insert_cliente_pearo->execute();
		$response["ID"] = $database->id();
		print_r(json_encode($response));
	}, $entidad."_insert_cliente_pearo");

//======================DELETE CLIENTE PEARO============================
	$router->map( 'DELETE', "$entidad/cliente/", function(){

		global $database;

		$id_cliente_pearo	= $_REQUEST["cliente"];
		$response = array("response"=>"success"); 
		$data = $database->delete(
			"TBL_CUSTOM_VINDGROUP_CLIENTES", 
			["ID"=>$id_cliente_pearo] 
		);
		$response["data"] = $data->errorInfo();
		print_r(json_encode($response));

	}, $entidad."_delete_cliente_pearo");

//======================DELETE DOCUMENTACION PEARO============================
$router->map( 'POST', "$entidad/delete_documentacion/", function(){

	global $database;

	$id	= $_REQUEST["id"];
	$response = array("response"=>"success"); 
	$data = $database->update(
		"TBL_CUSTOM_PEARO_BACKGROUND_CHECKS_ARCHIVOS", 
		["ARCHIVADO"=>1],
		["ID"=>$id] 
	);
	$response["data"] = $data->errorInfo();
	print_r(json_encode($response));

}, $entidad."_delete_documentacion_pearo");



// =============== GET TODAS LAS EMPRESAS ===============
	$get_empresas = new GetDBOperation("TBL_CUSTOM_PEARO_EMPRESAS");
	$get_empresas->columns = ["ID", "NOMBRE_EMPRESA","NOMBRE"];
	$get_empresas->where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO"=> 1];
	$router->map( 'GET', "$entidad/empresas/", function(){
		global $get_empresas;
		$response = ["response" => "success", "message" => "Dato(s) Obtenido(s)"];
		$response = $get_empresas->execute();
		print_r(json_encode($response));
	}, $entidad."get_empresas");

// =============== GET UNA VACANTE TODOS LOS DATOS=============== 
	$get_una_vacante = new GetByDBOperation("TBL_CUSTOM_PEARO_VACANTES");
	$get_una_vacante->columns = "*";
	$get_una_vacante->where = ["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/vacante/todos_datos/", function(){
	    global $get_una_vacante;
	    $response = $get_una_vacante->execute();
	    print_r(json_encode($response));
	}, $entidad."get_una_vacante_todos_datos");

// ======================= GET INFO EMPRESA CON ID =====================================
	$get_empresa_data = new GetDBOperation("TBL_CUSTOM_PEARO_EMPRESAS");
	$get_empresa_data->columns = "*";
	$get_empresa_data->where = ["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA, "ACTIVO" =>1];
	$router->map( 'GET', "$entidad/empresa_data/", function(){
		global $get_empresa_data;
		$response = $get_empresa_data->execute();
		print_r(json_encode($response));
	}, $entidad."_get_empresa_data");

// ================ GET VACANTE POR NOMBRE  ================= 
	$router->map( 'GET', "$entidad/vacante/nombre/", function(){
		global  $database, $INSTANCIA;
		$nombre=$_REQUEST["nombre"];
		$empresa=$_REQUEST["id_empresa"];
		$id = "";
		if(isset($_REQUEST["id"]))
			$id = $_REQUEST["id"];
		if($database->has("TBL_CUSTOM_PEARO_VACANTES", ["ID_INSTANCIA" => $INSTANCIA, "TITULO[~]" => $nombre, "ID[!]" => $id, "ID_EMPRESA" => $empresa])) {
			$response = ["response"=>"error", "message"=>"Ya existe una vacante con este nombre en esta empresa."];
		} else $response = ["response"=>"success"];
		print_r(json_encode($response));
	}, $entidad."get_una_vacante_por_nombre");

// =============== INSERT VACANTE =============== 
	$insert_vacante = new InsertDBOperation("TBL_CUSTOM_PEARO_VACANTES", 
	["ID_EMPRESA", "TITULO", 
	"PERMALINK, PERMALINK", "NUMERO_POSICIONES", "JOB_LOCATION", "JOB_DETAILS", "OBJETIVO_PUESTO", "ACTIVIDADES_PUESTO", "PUESTO_A_REPORTAR", "DIAS_TRABAJO",
	"HORARIO_LABORAL", "LUGAR_TRABAJO", "RANGO_EDAD", "SEXO", "ESTADO_CIVIL", "GENTE_A_CARGO", "ACTORES_INTERNOS", "ACTORES_EXTERNOS", "SIGUIENTE_POSICION",

	"ESCOLARIDAD", "EXPERIENCIA_REQUERIDA", "COMPETENCIAS_REQUERIDAS", "CONOCIMIENTOS", "RESPONSABILIDADES_CLAVE", "RESPONSABILIDADES_COMPARTIDAS",
	"ALCANCE_POSICION", "PAQUETERIA_OFFICE", "FUNCION_PAQUETERIA", "SOFTWARE_ADICIONAL", "FUNCION_SOFTWARE", "HERRAMIENTAS", "IDIOMAS",

	"SUELDO_MENSUAL", "PERIODO_PAGO", "PRESTACIONES", "COMISION_VENTA", "GANANCIA_PROMEDIO", "METRICAS_VENTA",

	"NUMERO_ENTREVISTAS", "ENTREVISTADOR", "ENTREVISTADOR_SUSTITUTO", "PRUEBA_PSICOMETRICA", "ESTUDIO_SOCIOECONOMICO",
	"PARTICULARIDAD_OBSERVAR", "APPLICATION_FORM", "HIRING_PROCESS_PHASES", "CUSTOM_APPLICATION_QUESTION", "MOTIVOS_RECHASO",

	"CONTRATACION_DIRECTA", "CONTRACTOR",  "TERCERIZADO", "TIPO_CONTRATO", "BACKGROUND_CH_REQ", "FASE_BACKGROUND_CH"
	]);
	$insert_vacante->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$router->map( 'POST', "$entidad/vacante/", function(){
	    global $insert_vacante, $database, $INSTANCIA;
		$json = file_get_contents("php://input"); 
		$datosVacante = json_decode($json);
		$steps = explode(",", $datosVacante->HIRING_PROCESS_PHASES);
		$allPasos = $database->select("TBL_CUSTOM_PEARO_FASES",["NOMBRE"]);
		$allPasosArr = [];
		foreach($allPasos as $key => $paso){
			array_push($allPasosArr, $paso["NOMBRE"]);
		}
	    $response = $insert_vacante->execute();
		$idVacante = $database->id();
		//Insertar pasos en TBL_CUSTOM_PEARO_VACANTES_FASES
		foreach($allPasosArr as $key => $fase){
			$id = $database->get("TBL_CUSTOM_PEARO_FASES",["ID"],["NOMBRE" => $fase]);
			if(in_array($fase, $steps)){
				$database->insert("TBL_CUSTOM_PEARO_VACANTES_FASES",
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_VACANTE" => $idVacante,
					"ID_FASE" => $id["ID"],
					"ORDEN" => ($key + 1),
					"ACTIVO" => 1
				]);
			}else{
				$database->insert("TBL_CUSTOM_PEARO_VACANTES_FASES",
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_VACANTE" => $idVacante,
					"ID_FASE" => $id["ID"],
					"ORDEN" => ($key + 1),
					"ACTIVO" => 0
				]);
			}
			if ($database->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>"No se insertaron paso(s)", "error"=>$database->error()[2]];
				return false;
			}
		}
	    print_r(json_encode($response));
	}, $entidad."insert_vacante");

// =============== UPDATE VACANTE =============== 
	$update_vacante = new UpdateDBOperation("TBL_CUSTOM_PEARO_VACANTES", 
	["TITULO", 
	"PERMALINK, PERMALINK", "NUMERO_POSICIONES", "JOB_LOCATION", "JOB_DETAILS", "OBJETIVO_PUESTO", "ACTIVIDADES_PUESTO", "PUESTO_A_REPORTAR", "DIAS_TRABAJO",
	"HORARIO_LABORAL", "LUGAR_TRABAJO", "RANGO_EDAD", "SEXO", "ESTADO_CIVIL", "GENTE_A_CARGO", "ACTORES_INTERNOS", "ACTORES_EXTERNOS", "SIGUIENTE_POSICION",

	"ESCOLARIDAD", "EXPERIENCIA_REQUERIDA", "COMPETENCIAS_REQUERIDAS", "CONOCIMIENTOS", "RESPONSABILIDADES_CLAVE", "RESPONSABILIDADES_COMPARTIDAS",
	"ALCANCE_POSICION", "PAQUETERIA_OFFICE", "FUNCION_PAQUETERIA", "SOFTWARE_ADICIONAL", "FUNCION_SOFTWARE", "HERRAMIENTAS", "IDIOMAS",

	"SUELDO_MENSUAL", "PERIODO_PAGO", "PRESTACIONES", "COMISION_VENTA", "GANANCIA_PROMEDIO", "METRICAS_VENTA",

	"NUMERO_ENTREVISTAS", "ENTREVISTADOR", "ENTREVISTADOR_SUSTITUTO", "PRUEBA_PSICOMETRICA", "ESTUDIO_SOCIOECONOMICO",
	"PARTICULARIDAD_OBSERVAR", "APPLICATION_FORM", "HIRING_PROCESS_PHASES", "CUSTOM_APPLICATION_QUESTION", "MOTIVOS_RECHASO",

	"CONTRATACION_DIRECTA", "CONTRACTOR",  "TERCERIZADO", "TIPO_CONTRATO", "BACKGROUND_CH_REQ", "FASE_BACKGROUND_CH"],
	"ID");
	$update_vacante->add_external_value("FECHA_ACTUALIZACION", date("Y-m-d H:i:s"));
	$router->map( 'PUT', "$entidad/vacante/", function(){
	    global $update_vacante, $database, $INSTANCIA;
		$json = file_get_contents("php://input"); 
		$datosVacante = json_decode($json);
		$steps = explode(",", $datosVacante->HIRING_PROCESS_PHASES);
		$allPasos = $database->select("TBL_CUSTOM_PEARO_FASES",["NOMBRE"]);
		$allPasosArr = [];
		foreach($allPasos as $key => $paso){
			array_push($allPasosArr, $paso["NOMBRE"]);
		}
	    $response = $update_vacante->execute();
	    $response["last"]= $database->last();
		//Insertar pasos en TBL_CUSTOM_PEARO_VACANTES_FASES
		if($database->get("TBL_CUSTOM_PEARO_VACANTES_FASES",["ID"], ["ID_VACANTE" => $datosVacante->ID])){
			foreach($allPasosArr as $key => $fase){
				$idFaseV = $database->get("TBL_CUSTOM_PEARO_VACANTES_FASES",["[><]TBL_CUSTOM_PEARO_FASES" => ["ID_FASE" => "ID"]],["TBL_CUSTOM_PEARO_VACANTES_FASES.ID"],["ID_VACANTE" => $datosVacante->ID, "TBL_CUSTOM_PEARO_FASES.NOMBRE" => $fase]);
				if(in_array($fase, $steps)){
					$dataUpdate = $database->update("TBL_CUSTOM_PEARO_VACANTES_FASES",
					[
						"ORDEN" => ($key + 1),
						"ACTIVO" => 1
					],
					[
						"TBL_CUSTOM_PEARO_VACANTES_FASES.ID" => $idFaseV["ID"]
					]);
					$lastDb[$key]= $database->last();
				}else{
					$dataUpdate = $database->update("TBL_CUSTOM_PEARO_VACANTES_FASES",
					[
						"ORDEN" => ($key + 1),
						"ACTIVO" => 0
					],
					[
						"TBL_CUSTOM_PEARO_VACANTES_FASES.ID" => $idFaseV["ID"]
					]);
					$lastDb[$key]= $database->last();
				}
				if ($database->error()[1] > 0) {
					$response = ["response"=>"error", "message"=>"No se insertaron paso(s)", "error"=>$database->error()[2]];
					return false;
				}
			}
		}else{
			foreach($allPasosArr as $key => $fase){
				$id = $database->get("TBL_CUSTOM_PEARO_FASES",["ID"],["NOMBRE" => $fase]);
				if(in_array($fase, $steps)){
					$database->insert("TBL_CUSTOM_PEARO_VACANTES_FASES",
					[
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_VACANTE" => $datosVacante->ID,
						"ID_FASE" => $id["ID"],
						"ORDEN" => ($key + 1),
						"ACTIVO" => 1
					]);
					$lastDb[$key]= $database->last();
				}else{
					$database->insert("TBL_CUSTOM_PEARO_VACANTES_FASES",
					[
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_VACANTE" => $datosVacante->ID,
						"ID_FASE" => $id["ID"],
						"ORDEN" => ($key + 1),
						"ACTIVO" => 0
					]);
					$lastDb[$key]= $database->last();
				}
				if ($database->error()[1] > 0) {
					$response = ["response"=>"error", "message"=>"No se insertaron paso(s)", "error"=>$database->error()[2]];
					return false;
				}
			}
		}
		$response["last1"] = $lastDb;
	    print_r(json_encode($response));
	}, $entidad."update_vacante");

// =============== ELIMINAR VACANTE =============== 
	$delete_vacante = new UpdateDBOperation("TBL_CUSTOM_PEARO_VACANTES", ["ARCHIVADO"], "ID");
	$router->map( 'PUT', "$entidad/vacante_eliminar/", function(){
		global $delete_vacante, $database;
		$response = $delete_vacante->execute();
		print_r(json_encode($response));
	}, $entidad."delete_vacante");
// ================ GET TODAS LAS VACANTES DE UNA EMPRESA================= 
$router->map( 'GET', "$entidad/vacantes_by_empresa/", function(){
	global  $database, $INSTANCIA;
	$id=$_REQUEST["id"];
	$where="";
	if ($id) {
		$where="AND TBL_CUSTOM_PEARO_VACANTES.ID_EMPRESA = $id";
	}else{
		$where="";
	}

	$vacantes = $database->query("
	SELECT TBL_CUSTOM_PEARO_VACANTES.ID, TBL_CUSTOM_PEARO_VACANTES.FECHA_CREACION, JOB_DETAILS,
	TITULO, NUMERO_POSICIONES, PERMALINK, COUNT(TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES.ID_VACANTE) AS NUM_CANDIDATOS, BACKGROUND_CH_REQ AS BACKGROUND,TBL_CUSTOM_PEARO_EMPRESAS.ID AS ID_EMPRESA 
	FROM TBL_CUSTOM_PEARO_VACANTES 
	INNER JOIN TBL_CUSTOM_PEARO_EMPRESAS ON TBL_CUSTOM_PEARO_VACANTES.ID_EMPRESA = TBL_CUSTOM_PEARO_EMPRESAS.ID
	LEFT JOIN TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES ON TBL_CUSTOM_PEARO_VACANTES.ID = TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES.ID_VACANTE
	WHERE TBL_CUSTOM_PEARO_VACANTES.ID_INSTANCIA = $INSTANCIA 
	AND TBL_CUSTOM_PEARO_VACANTES.ARCHIVADO = 0 
	$where
	GROUP BY TBL_CUSTOM_PEARO_VACANTES.ID
            ")->fetchAll(PDO::FETCH_ASSOC);
	
	foreach ($vacantes as $key => $vacante){
		$vacante["TITULO"]=['TITULO' => $vacante["TITULO"],'ID' => $vacante["ID"]];
		$vacante["ID"]=$vacante["ID"];
		$vacante["JOB_DETAILS"]=$vacante["JOB_DETAILS"];
		$vacante["NUMERO_POSICIONES"]=$vacante["NUMERO_POSICIONES"];
		$vacante["PERMALINK"]=$vacante["PERMALINK"];
		$vacante["NUM_CANDIDATOS"]=['NUM_CANDIDATOS' => $vacante["NUM_CANDIDATOS"],'ID' => $vacante["ID"]];
		$vacantes[$key]= $vacante;
	}
	//$response["last"] = $database->last();
	$response["data"] = $vacantes;
	print_r(json_encode($response));
}, $entidad."get_vacantes_by_empresa");
// ================ GET ALL EMPLEADOS NOT IN VACANTE (NO LA HAN SOCICITADO) ================= 
	$router->map( 'GET', "$entidad/empleados/no_registrados_vacante/", function() {
		global $database, $INSTANCIA;
		$response = ["response" => "success", "message" => "Dato(s) Obtenido(s)"];
		$prospectos_empleados = $database->select("TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES","ID_EMPLEADO",["ID_INSTANCIA" => $INSTANCIA, "ID_VACANTE" => $_REQUEST["vacante"]]);
		$where = count($prospectos_empleados) > 0 ? ["ID[!]" => $prospectos_empleados, "ID_INSTANCIA" => $INSTANCIA] : ["ID_INSTANCIA" => $INSTANCIA];
		$empleados = $database->select("TBL_CUSTOM_PEARO_EMPLEADOS", ["ID", "NOMBRE", "EMAIL"], $where);
		$response['data'] = $empleados;
		print_r(json_encode($response));
	}, $entidad."_get_poera_empleados_not_in_vacante");

// ================ INSERT EMPLEADO ================= 
	$router->map( 'POST', "$entidad/empleado/", function() {
		global $database, $INSTANCIA, $response, $empleado, $USUARIO;
		$response = ["response" => "success", "message" => "Dato(s) Insertado(s)"];
		$json = file_get_contents("php://input"); 
		$empleado = json_decode($json);
		
		// VALIDACION
		if($database->has("TBL_CUSTOM_PEARO_EMPLEADOS", ["ID_INSTANCIA" => $INSTANCIA, "EMAIL" => $empleado->EMAIL, "ARCHIVADO" => 0])) {
			$response = ["response"=>"error", "message"=>"Ya existe un registro con ese email"];
			die();
		}
		
		$database->action(function($database) {
			global $INSTANCIA, $response, $empleado, $USUARIO;
			$database->insert("TBL_WEBSITE_USUARIOS_PUBLICOS", 
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"NOMBRE" => $empleado->NOMBRE,
					"EMAIL" => $empleado->EMAIL,
					"TELEFONO" => $empleado->TELEFONO
				],
				[
					"EMAIL" => $empleado->EMAIL,
					"ID_INSTANCIA" => $INSTANCIA,
				]
			);
			if ($database->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>"No se insertaron registro(s)", "error"=>$database->error()[2]];
				return false;
			}
			$id_usuario_publico = $database->id();
			$database->insert("TBL_CUSTOM_PEARO_EMPLEADOS", 
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_USUARIO_PUBLICO" => $id_usuario_publico,
					"NOMBRE" => $empleado->NOMBRE,
					"PERMISOS" => $empleado->PERMISOS,
					"EMAIL" => $empleado->EMAIL,
					"TELEFONO" => $empleado->TELEFONO,
					"FECHA_NACIMIENTO" => $empleado->FECHA_NACIMIENTO,
					"STATUS" => $empleado->STATUS,
					"PUESTO" => $empleado->PUESTO,
					"FECHA_INGRESO"=>$empleado->FECHA_INGRESO,
					"FOTO"=>$empleado->FOTO,
					"RESUMEN"=>$empleado->RESUMEN,
					"SUELDO"=>$empleado->SUELDO,
					"BENEFICIOS"=>$empleado->BENEFICIOS,
					"NSS"=>$empleado->NSS,
					"CURP"=>$empleado->CURP,
					"RFC"=>$empleado->RFC,
					"AREA"=>$empleado->AREA,
					"JEFE_DIRECTO"=>$empleado->JEFE_DIRECTO,
					"ACTIVOS_ASIGNADOS"=>$empleado->ACTIVOS_ASIGNADOS,
					"PAIS" => $empleado->PAIS,
					"DIRECCION" => $empleado->DIRECCION,
					"CUENTA_BANCARIA" => $empleado->CUENTA_BANCARIA,
					"CLAVE" => $empleado->CLAVE,
					"BANCO" => $empleado->BANCO
				],
				[
					"EMAIL" => $empleado->EMAIL,
					"ID_INSTANCIA" => $INSTANCIA,
				]
			);
			$id_empleado = $database->id();

			if($_REQUEST['id_empresa']){
				$database->insert("TBL_CUSTOM_PEARO_EMPLEADOS_EMPRESAS", 
					[
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_EMPRESA" => $_REQUEST['id_empresa'],
						"ID_EMPLEADO" => $id_empleado,
					]
				);
				$response['last'] = $database->last();
			}
			if ($database->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>"No se insertaron registro(s)", "error"=>$database->error()[2]];
				return false;
			}
		});

		print_r(json_encode($response));
	}, $entidad."_insert_poera_empleado");

// =============== GET SINGLE SOLICITUD ===============
	$get_poera_solicitud = new GetByDBOperation("TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES");
	$get_poera_solicitud->columns = ["ID", "ID_VACANTE", "ID_EMPLEADO", "ID_STATUS", "COMENTARIOS", "ULTIMO_CONTACTO"];
	$get_poera_solicitud->where = ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO"=> 0, "ID" => $_REQUEST['solicitud']];
	$router->map( 'GET', "$entidad/solicitud/", function() {
		global $get_poera_solicitud;
		$response = $get_poera_solicitud->execute();
		print_r(json_encode($response));
	}, $entidad."_get_poera_solicitud");

// ================ INSERT SOLICITUD ================= 
	$router->map( 'POST', "$entidad/solicitud/", function() {
		global $database, $INSTANCIA, $response, $solicitud, $USUARIO;
		$response = ["response" => "success", "message" => "Dato(s) Insertado(s)"];
		$json = file_get_contents("php://input"); 
		$solicitud = json_decode($json);
		// VALIDACION
		if($database->has("TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES", ["ID_INSTANCIA" => $INSTANCIA, "ID_VACANTE" => $solicitud->ID_VACANTE, "ID_EMPLEADO" => $solicitud->ID_EMPLEADO, "ARCHIVADO" => 0])) {
			$response = ["response"=>"error", "message"=>"Este usuario ya ha aplicado a esta vacante"];
			die();
		}
		$database->action(function($database) {
			global $INSTANCIA, $response, $solicitud, $USUARIO;
			$id_empleado = $solicitud->ID_EMPLEADO;
			if(is_null($solicitud->ID_EMPLEADO)) {
				$database->insert("TBL_WEBSITE_USUARIOS_PUBLICOS", 
					[
						"ID_INSTANCIA" => $INSTANCIA,
						"NOMBRE" => $solicitud->NOMBRE_E,
						"EMAIL" => $solicitud->EMAIL_E,
						"TELEFONO" => $solicitud->TELEFONO_E
					],
					[
						"EMAIL" => $solicitud->EMAIL_E,
						"ID_INSTANCIA" => $INSTANCIA,
					]
				);
				if ($database->error()[1] > 0) {
					$response = ["response"=>"error", "message"=>"No se insertaron registro(s) 1", "error"=>$database->error()[2]];
					return false;
				}
				$id_usuario_publico = $database->id();
				$database->insert("TBL_CUSTOM_PEARO_EMPLEADOS", 
					[
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_USUARIO_PUBLICO" => $id_usuario_publico,
						"NOMBRE" => $solicitud->NOMBRE_E,
						"EMAIL" => $solicitud->EMAIL_E,
						"TELEFONO" => $solicitud->TELEFONO_E,
						"FECHA_NACIMIENTO" => $solicitud->FECHA_NACIMIENTO_E,
						"USUARIO_CREACION" => $USUARIO
					]
				);
				$id_empleado = $database->id();
				if ($database->error()[1] > 0) {
					$response = ["response"=>"error", "message"=>"No se insertaron registro(s)", "error"=>$database->error()[2]];
					return false;
				}
			}
			$database->insert("TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES", 
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_VACANTE" => $solicitud->ID_VACANTE,
					"ID_STATUS" => $solicitud->ID_STATUS,
					"ID_EMPLEADO" => $id_empleado,
					"COMENTARIOS" => $solicitud->COMENTARIOS,
					"USUARIO_CREACION" => $USUARIO
				]
			);
			if ($database->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>"No se insertaron registro(s)", "error"=>$database->error()[2]];
				return false;
			}
		});
		print_r(json_encode($response));
	}, $entidad."_insert_poera_solicitud");

// =============== UPDATE SOLICITUD ===============
	$update_poera_solicitud = new UpdateDBOperation("TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES", ["ID_STATUS", "COMENTARIOS", "ULTIMO_CONTACTO"], "ID");
	$update_poera_solicitud->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);
	$router->map( 'PUT', "$entidad/solicitud/", function() {
		global $update_poera_solicitud;
		$response = $update_poera_solicitud->execute();
		print_r(json_encode($response));
	}, $entidad."_update_poera_solicitud");

// ================ DELETE SOLICITUD ================= 
	$router->map( 'DELETE', "$entidad/solicitud/", function() {
		global $database, $USUARIO, $INSTANCIA;
		$response = ["response"=>"success", "message"=>"Registro(s) Actualizado(s)"];
		$database->update("TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES", 
			["ARCHIVADO" => 1, "USUARIO_ACTUALIZACION" => $USUARIO],
			["ID_INSTANCIA" => $INSTANCIA, "ID" => $_REQUEST["solicitud"]]);
		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message" => "No se actualizaron registro(s)", "error"=>$database->error()[2]];
		}
		print_r(json_encode($response));
	}, $entidad."_delete_poera_solicitud");

// =============== GET SOLICITUDES BY VACANTE ===============		
	$router->map( 'GET', "$entidad/solicitudes_by_vacante/", function() {
		global $get_pearo_solicitudes_by_vacante, $get_pearo_solicitudes_by_vacante2, $database, $INSTANCIA;
		$pt1 = $database->select("TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES",[
		"[><]TBL_CUSTOM_PEARO_STATUS_SOLICITUDES" => ["ID_STATUS" => "ID", "ID_INSTANCIA" => "ID_INSTANCIA"],
		"[><]TBL_CUSTOM_PEARO_EMPLEADOS" => ["ID_EMPLEADO" => "ID", "ID_INSTANCIA" => "ID_INSTANCIA"],
		"[><]TBL_CUSTOM_PEARO_VACANTES" => ["ID_VACANTE" => "ID", "ID_INSTANCIA" => "ID_INSTANCIA"],
		"[><]TBL_CUSTOM_PEARO_FASES" => ["ID_FASE" => "ID"],
		], [
		"TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES.ID(ID_SOLICITUD)", 
		"COMENTARIOS", 
		"ID_STATUS", 
		"TBL_CUSTOM_PEARO_FASES.NOMBRE(FASE)",
		"TBL_CUSTOM_PEARO_FASES.ID(PROGRESO)",
		"TBL_CUSTOM_PEARO_STATUS_SOLICITUDES.STATUS(STATUS_SOLICITUD)",
		"TBL_CUSTOM_PEARO_VACANTES.PERMALINK",
		"TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES.ID_EMPLEADO",
		"TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES.ULTIMO_CONTACTO",
		"EMPLEADO" => Medoo\Medoo::raw("CONCAT(TBL_CUSTOM_PEARO_EMPLEADOS.NOMBRE, ' (', TBL_CUSTOM_PEARO_EMPLEADOS.EMAIL, ')')"), 
		"PAIS", "DIRECCION", "ID_EMPLEADO","TBL_CUSTOM_PEARO_EMPLEADOS.TELEFONO","TBL_CUSTOM_PEARO_EMPLEADOS.FECHA_INGRESO",
		// "FECHA_CREACION" => Medoo\Medoo::raw("DATE_FORMAT(<TBL_CUSTOM_PEARO_STATUS_SOLICITUDES.FECHA_CREACION>,'%d-%m-%Y %H:%i:%s')")
		"FECHA_CREACION" => Medoo\Medoo::raw("DATE_FORMAT(<TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES.FECHA_CREACION>,'%d-%m-%Y %H:%i:%s')")
		], [
		"TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES.ID_INSTANCIA" => $INSTANCIA, 
		"ID_VACANTE" => $_REQUEST['vacante'],
		"TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES.ARCHIVADO" => 0
		]);		
		$pt2 = $database->select("TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES",[
		"[><]TBL_CUSTOM_PEARO_STATUS_SOLICITUDES" => ["ID_STATUS" => "ID", "ID_INSTANCIA" => "ID_INSTANCIA"],
		"[><]TBL_CUSTOM_PEARO_EMPLEADOS" => ["ID_EMPLEADO" => "ID", "ID_INSTANCIA" => "ID_INSTANCIA"],
		"[><]TBL_CUSTOM_PEARO_VACANTES" => ["ID_VACANTE" => "ID", "ID_INSTANCIA" => "ID_INSTANCIA"],		
		], [
		"TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES.ID(ID_SOLICITUD)", 
		"COMENTARIOS", 
		"ID_STATUS", 
		"TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES.FASE",	
		"TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES.ID_FASE(PROGRESO)",
		"TBL_CUSTOM_PEARO_STATUS_SOLICITUDES.STATUS(STATUS_SOLICITUD)",
		"TBL_CUSTOM_PEARO_VACANTES.PERMALINK",
		"TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES.ID_EMPLEADO",
		"TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES.ULTIMO_CONTACTO",
		"EMPLEADO" => Medoo\Medoo::raw("CONCAT(TBL_CUSTOM_PEARO_EMPLEADOS.NOMBRE, ' (', TBL_CUSTOM_PEARO_EMPLEADOS.EMAIL, ')')"), 
		"PAIS", "DIRECCION", "ID_EMPLEADO","TBL_CUSTOM_PEARO_EMPLEADOS.TELEFONO","TBL_CUSTOM_PEARO_EMPLEADOS.FECHA_INGRESO",
		// "FECHA_CREACION" => Medoo\Medoo::raw("DATE_FORMAT(<TBL_CUSTOM_PEARO_STATUS_SOLICITUDES.FECHA_CREACION>,'%d-%m-%Y %H:%i:%s')")
		"FECHA_CREACION" => Medoo\Medoo::raw("DATE_FORMAT(<TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES.FECHA_CREACION>,'%d-%m-%Y %H:%i:%s')")
		], [
		"TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES.ID_INSTANCIA" => $INSTANCIA, 
		"ID_VACANTE" => $_REQUEST['vacante'],
		"TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES.ARCHIVADO" => 0,
		"TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES.ID_FASE" => null
		]);
		if (empty($pt2)) {
			$response["data"] = $pt1;
		} else {
			$response["data"] = array_merge($pt1, $pt2);			
		}		
		print_r(json_encode($response));
	}, $entidad."_get_pearo_solicitudes_by_vacante");

// =============== GET DOCUMENTOS DE APLICANATE ===============
	$get_pearo_documentos_aplicante = new GetDBOperation("TBL_CUSTOM_PEARO_DOCUMENTOS_EMPLEADOS");
	$get_pearo_documentos_aplicante->columns = ["ID", "NOMBRE", "ARCHIVO", "FECHA_CREACION"];
	$get_pearo_documentos_aplicante->where = ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO"=> 0, 
	"ID_EMPLEADO" => $_REQUEST["id_empleado"], "NOMBRE[~]" => ["CV", "Carta de presentación"]];
	$router->map( 'GET', "$entidad/documentos/aplicante/", function() {
		global $get_pearo_documentos_aplicante;
		$response = $get_pearo_documentos_aplicante->execute();
		print_r(json_encode($response));
	}, $entidad."_get_documentos_de_aplicante");

// =============== GET ALL STATUS DE SOLICITUDES ===============
	$get_poera_solicitudes_status = new GetDBOperation("TBL_CUSTOM_PEARO_STATUS_SOLICITUDES");
	$get_poera_solicitudes_status->columns = ["ID", "STATUS"];
	$get_poera_solicitudes_status->where = ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO"=> 0];
	$router->map( 'GET', "$entidad/solicitudes/status/", function() {
		global $get_poera_solicitudes_status;
		$response = $get_poera_solicitudes_status->execute();
		print_r(json_encode($response));
	}, $entidad."_get_poera_solicitudes_status");

// ================================ GET EMPLEADOS PEARO========================
	$router->map( 'GET',"$entidad/empleados/", function(){
		global $database, $INSTANCIA;
		$id = $_REQUEST["id"];
		$response = ['response' => 'success', 'message' => 'Datos Obtenido(s)'];
		if ($id) {
			$response["data"]= $database->query("SELECT TBL_CUSTOM_PEARO_EMPLEADOS.ID, NOMBRE,PERMISOS, EMAIL, TELEFONO, FECHA_NACIMIENTO,PAIS,DIRECCION FROM TBL_CUSTOM_PEARO_EMPLEADOS INNER JOIN TBL_CUSTOM_PEARO_EMPLEADOS_EMPRESAS ON TBL_CUSTOM_PEARO_EMPLEADOS_EMPRESAS.ID_EMPLEADO = TBL_CUSTOM_PEARO_EMPLEADOS.ID WHERE ID_EMPRESA = $id AND TBL_CUSTOM_PEARO_EMPLEADOS.ARCHIVADO = 0" )->fetchAll(PDO::FETCH_ASSOC);
			$response["last"]= $database->last();
		}else {
			$response["data"] = $database->select("TBL_CUSTOM_PEARO_EMPLEADOS", [
				"ID", "NOMBRE", "PERMISOS", "EMAIL", "TELEFONO", "FECHA_NACIMIENTO", "PAIS", "DIRECCION"
			], [
				"ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0
			]);
			$response["last"]= $database->last();		
		}
		print_r(json_encode($response));
	}, $entidad."_get_empleados");

// ================================ GET EMPLEADOS PEARO DE UNA EMPRESA ========================
	$get_empleados_empresa = new GetDBOperation("TBL_CUSTOM_PEARO_EMPLEADOS_EMPRESAS");
	$get_empleados_empresa->join = ["[><]TBL_CUSTOM_PEARO_EMPLEADOS" => ["ID_EMPLEADO" => "ID", "ID_INSTANCIA" => "ID_INSTANCIA"]];
	$get_empleados_empresa->columns = ["TBL_CUSTOM_PEARO_EMPLEADOS.ID","TBL_CUSTOM_PEARO_EMPLEADOS.NOMBRE"];
	$get_empleados_empresa->where = ["TBL_CUSTOM_PEARO_EMPLEADOS.ID_INSTANCIA" => $INSTANCIA, 
	"TBL_CUSTOM_PEARO_EMPLEADOS.ARCHIVADO" => 0, "TBL_CUSTOM_PEARO_EMPLEADOS_EMPRESAS.ARCHIVADO" => 0, "ID_EMPRESA"=> $_REQUEST["id_empresa"]];
	$router->map( 'GET',"$entidad/empleados/empresa/", function(){
		global $get_empleados_empresa, $database;
		$response = $get_empleados_empresa->execute();	
		//$response = $database->last();
		print_r(json_encode($response));
	}, $entidad."_get_empleados_empresa");

// ===================DELETE EMPLEADO PEARO===================
	$router->map( 'PUT', "$entidad/empleado_borrado/", function() {
		global $database;
		$json = file_get_contents("php://input"); 
		$empleado_pearo = json_decode($json);		
		$response = ['response' => 'success', 'message' => 'Datos eliminado(s)'];
		$database->update("TBL_CUSTOM_PEARO_EMPLEADOS",
			["ARCHIVADO" => 1], 
			["ID" => $empleado_pearo->ID]
		);
		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message" => "No se actualizaron registro(s)", "error"=>$database->error()[2]];
		}
		print_r(json_encode($response));
	}, $entidad."_put_empleado_borrado");

// ======================= GET EMPLEADO PEARO BY ID================
	$get_empleado = new GetDBOperation("TBL_CUSTOM_PEARO_EMPLEADOS");
	$get_empleado->columns = "*";
	$get_empleado->where = ["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" =>0];
	$router->map( 'GET', "$entidad/empleado/", function(){
		global $get_empleado;
		$response = $get_empleado->execute();
		print_r(json_encode($response));
	}, $entidad."_get_empleado");

	// ======================= GET EMPRESA BY EMPLEADO================
	$get_empresa = new GetDBOperation("TBL_CUSTOM_PEARO_EMPLEADOS_EMPRESAS");
	$get_empresa->join = ["[><]TBL_CUSTOM_PEARO_EMPRESAS" => ["ID_EMPRESA" => "ID", "ID_INSTANCIA" => "ID_INSTANCIA"]];
	$get_empresa->columns = ["TBL_CUSTOM_PEARO_EMPRESAS.ID", "TBL_CUSTOM_PEARO_EMPRESAS.NOMBRE"];
	$get_empresa->where = ["TBL_CUSTOM_PEARO_EMPRESAS.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_PEARO_EMPLEADOS_EMPRESAS.ID_EMPLEADO" => $_REQUEST["id"]];
	$router->map( 'GET', "$entidad/empresa_empleado/", function(){
		global $get_empresa;
		$response = $get_empresa->execute();
		print_r(json_encode($response));
	}, $entidad."get_empresa_by_empleado");

// =============================UPDATE EMPLEADO PEARO BY ID==========================
	$router->map( 'PUT', "$entidad/empleado/", function(){
		$update_empleado_pearo = new UpdateDBOperation("TBL_CUSTOM_PEARO_EMPLEADOS", ["NOMBRE","PERMISOS","EMAIL","TELEFONO","FECHA_NACIMIENTO","STATUS","PUESTO","FECHA_INGRESO","FOTO","RESUMEN"
	,"SUELDO","BENEFICIOS","NSS","CURP","RFC","AREA","JEFE_DIRECTO","ACTIVOS_ASIGNADOS","PAIS","DIRECCION","CUENTA_BANCARIA","CLAVE","BANCO"], "ID");
		global  $database;
		$json = file_get_contents("php://input");
		$empleado_pearo = json_decode($json);
		$response["data"] = $database->update("TBL_CUSTOM_PEARO_EMPLEADOS", [
			"NOMBRE" => $empleado_pearo->NOMBRE,
			"PERMISOS" => $empleado_pearo->PERMISOS,
			"EMAIL" => $empleado_pearo->EMAIL,
			"TELEFONO" => $empleado_pearo->TELEFONO,
			"FECHA_NACIMIENTO" => $empleado_pearo->FECHA_NACIMIENTO,
			"STATUS" => $empleado_pearo->STATUS,
			"PUESTO" => $empleado_pearo->PUESTO,
			"FECHA_INGRESO" => $empleado_pearo->FECHA_INGRESO,
			"FOTO" => $empleado_pearo->FOTO,
			"RESUMEN" => $empleado_pearo->RESUMEN,
			"SUELDO" => $empleado_pearo->SUELDO,
			"BENEFICIOS" => $empleado_pearo->BENEFICIOS,
			"NSS" => $empleado_pearo->NSS,
			"CURP" => $empleado_pearo->CURP,
			"RFC" => $empleado_pearo->RFC,
			"AREA" => $empleado_pearo->AREA,
			"JEFE_DIRECTO" => $empleado_pearo->JEFE_DIRECTO,
			"ACTIVOS_ASIGNADOS" => $empleado_pearo->ACTIVOS_ASIGNADOS,
			"PAIS" => $empleado_pearo->PAIS,
			"DIRECCION" => $empleado_pearo->DIRECCION,
			"CUENTA_BANCARIA" => $empleado_pearo->CUENTA_BANCARIA,
			"CLAVE" => $empleado_pearo->CLAVE,
			"BANCO" => $empleado_pearo->BANCO
		], ["ID" => $empleado_pearo->ID]);

		$response["data"] = $database->update("TBL_CUSTOM_PEARO_EMPLEADOS_EMPRESAS", 
			["ID_EMPRESA" => $empleado_pearo->ID_EMPRESA], 
			["ID_EMPLEADO" => $empleado_pearo->ID]
		);
		$response["last"] = $database->last();
		print_r(json_encode($response));
	}, $entidad."_update_empleado_pearo");

// ================================ GET SERVICIOS PEARO========================
	$get_servicios = new GetDBOperation("TBL_CUSTOM_PEARO_SERVICIOS");
	$get_servicios->columns = ["ID","NOMBRE","DESCRIPCION"];
	$get_servicios->where = ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0];
	$router->map( 'GET',"$entidad/servicios/", function(){
		global $get_servicios, $database;
		$response = $get_servicios->execute();		
		print_r(json_encode($response));
	}, $entidad."_get_servicios");

// ===================DELETE SERVICIO PEARO===================
	$router->map( 'PUT', "$entidad/servicio_borrado/", function() {
		global $database;
		$json = file_get_contents("php://input"); 
		$servicio_pearo = json_decode($json);		
		$response = ['response' => 'success', 'message' => 'Datos eliminado(s)'];
		$database->update("TBL_CUSTOM_PEARO_SERVICIOS",
			["ARCHIVADO" => 1], 
			["ID" => $servicio_pearo->ID]
		);
		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message" => "No se actualizaron registro(s)", "error"=>$database->error()[2]];
		}
		print_r(json_encode($response));
	}, $entidad."_put_servicio_borrado");

// ======================= GET SERVICIO PEARO BY ID================
	$get_servicio = new GetDBOperation("TBL_CUSTOM_PEARO_SERVICIOS");
	$get_servicio->columns = "*";
	$get_servicio->where = ["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" =>0];
	$router->map( 'GET', "$entidad/servicio/", function(){
		global $get_servicio;
		$response = $get_servicio->execute();
		print_r(json_encode($response));
	}, $entidad."_get_servicio");

// =============================UPDATE SERVICIO PEARO BY ID==========================
	$update_servicio_pearo = new UpdateDBOperation("TBL_CUSTOM_PEARO_SERVICIOS", ["NOMBRE","DESCRIPCION"], "ID");
	$router->map( 'PUT', "$entidad/servicio/", function(){
		global $update_servicio_pearo, $database;
		$response = $update_servicio_pearo->execute();
		print_r(json_encode($response));
	}, $entidad."_update_servicio_pearo");

// ===========================INSERT SERVICIO PEARO================
	$insert_servicio_pearo = new InsertDBOperation("TBL_CUSTOM_PEARO_SERVICIOS",["NOMBRE","DESCRIPCION"]);
	$insert_servicio_pearo->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$router->map( 'POST', "$entidad/servicio/", function(){
		global $insert_servicio_pearo, $database, $INSTANCIA;
		$response = $insert_servicio_pearo->execute();
		print_r(json_encode($response));
	}, $entidad."_insert_servicio_pearo");


// =============== GET ALL SERVICES WITH CLIENTE ===============
	$get_servicios_cliente = new GetDBOperation("TBL_CUSTOM_PEARO_SERVICIOS");
	$get_servicios_cliente->columns = "*";
	$get_servicios_cliente->where = ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0];
	$router->map( 'GET', "$entidad/obtener_servicios/", function(){
		global $get_servicios_cliente, $database, $INSTANCIA;
		$servicios= $get_servicios_cliente->execute();
		$servicios_cliente=[] ;
		foreach ($servicios['data'] as $key => $servicio) {
			$cliente= $database->get("TBL_CUSTOM_PEARO_SERVICIOS_EMPRESAS", ["ID_EMPRESA","ID_SERVICIO","ACTIVO[Int]"], ["ID_SERVICIO" => $servicio["ID"], "ID_INSTANCIA" => $INSTANCIA, "ID_EMPRESA" => $_REQUEST["id_empresa"]]);
			$servicios['data'][$key]['ID_EMPRESA'] = $cliente['ID_EMPRESA']; 
			$servicios['data'][$key]['ID_SERVICIO'] = $cliente['ID_SERVICIO'];
			$servicios['data'][$key]['ACTIVO'] = $cliente['ACTIVO'];
		}
		print_r(json_encode($servicios));
	}, $entidad."get_vacantes_clientes");

// =============== INSERT/UPDATE ALL SERVICES BY CLIENTE ============
	$router->map( 'POST', "$entidad/cliente_servicios/", function(){
		global $database, $INSTANCIA;
		$json = file_get_contents("php://input"); 
		$servicios_cliente = json_decode($json);
		$empresa =$_REQUEST["id_empresa"];
		foreach ($servicios_cliente as $key => $value) {
			if($value->ID_EMPRESA){
				$database->update("TBL_CUSTOM_PEARO_SERVICIOS_EMPRESAS",
					["ACTIVO" => $value->ACTIVO], 
					["ID_EMPRESA" => $empresa, "ID_SERVICIO" => $value->ID, "ID_INSTANCIA" => $INSTANCIA]
				);
			}else{
				if($value->ACTIVO){
					$database->insert("TBL_CUSTOM_PEARO_SERVICIOS_EMPRESAS",
						["ID_EMPRESA" => $empresa, "ID_SERVICIO" => $value->ID, "ID_INSTANCIA" => $INSTANCIA]
					);
					var_dump($database->last());
				}
				
			}
		}
		$response = ['response' => 'success', 'message' => 'Datos actualizados'];
	
	print_r(json_encode($response));
	}, $entidad."_cliente_servicios");
// ============== GET ALL EMPLEADOS BY EMPRESA =======================
	$router->map( 'GET', "$entidad/obtener_empleados/", function(){
		global $database, $INSTANCIA;
		$empleados = $database->select("TBL_CUSTOM_PEARO_EMPLEADOS", ["[><]TBL_CUSTOM_PEARO_EMPLEADOS_EMPRESAS" => ["ID" => "ID_EMPLEADO"]],"*", ["ID_EMPRESA" => $_REQUEST["id_empresa"], "TBL_CUSTOM_PEARO_EMPLEADOS_EMPRESAS.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_PEARO_EMPLEADOS_EMPRESAS.ARCHIVADO" => 0]);
		$response = ['response' => 'success', 'data' => $empleados];
		print_r(json_encode($response));
	}, $entidad."get_empleados_clientes");

// =============== ELIMINAR VACANTE =============== 
	$delete_empleado = new UpdateDBOperation("TBL_CUSTOM_PEARO_EMPLEADOS", ["ARCHIVADO"], "ID");
	$router->map( 'PUT', "$entidad/empleado_eliminar/", function(){
		global $delete_empleado, $database;
		$response = $delete_empleado->execute();
		print_r(json_encode($response));
	}, $entidad."delete_empleado");

// =============== UPLOAD EXCEL PEARO EMPLEADOS  ==================

$router->map( 'POST', "$entidad/upload/bulk/empleados/", function(){
	global $database, $TOKEN, $INSTANCIA, $global_repopath;

	$output_dir = $global_repopath . '/bulk_insert/pearo/clientes';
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
			$fileName = $TOKEN.".".$ext;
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
	 
}, $entidad."_upload__bulk_clientes");

// ================ CARGA MASIVA DE EMPLEADOS DESDE EXCEL CON OPCIONES DE CARGA ================= 

$router->map( 'POST', "$entidad/bulk/empleados/", function(){

	global $global_repopath, $database, $INSTANCIA, $USUARIO;
	global $inputFileName, $sheet_data, $i_columnas, $registros_insertados, $empleadooo, $lineas_de_error, $correos_repetidos, $correos_repetidos_arreglo, $lineas_info_faltante;
	$response = [];
	$json = file_get_contents("php://input"); 
	$empleadooo =	json_decode($json);

	$inputFileType = 'Xlsx';
	$inputFileName = $global_repopath . '/bulk_insert/pearo/clientes/'.$empleadooo->FILE;
	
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

	$columnas_requeridas = ["NOMBRE", "PERMISOS", "EMAIL", "TELEFONO", "FECHA_NACIMIENTO"];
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

	$registros_insertados = 0;
	$lineas_de_error = [];
	$lineas_info_faltante = 0;
	$correos_repetidos = 0;
	$correos_repetidos_arreglo = [];
	// Crea un rollback, en caso de algun error no inserta los datos
	$database->action(function($database) {
		// se acceden a las variables del scope

		global $INSTANCIA, $USUARIO, $inputFileName, $sheet_data, $i_columnas, $registros_insertados, $empleadooo, $lineas_de_error, $correos_repetidos, $correos_repetidos_arreglo, $lineas_info_faltante;
		for ($i=1; $i < count($sheet_data); $i++) {
			if ( is_null($sheet_data[$i][0]) ) {
				break;
			}
			
			//verifica que no exista otro empleado con ese correo
			if($database->has("TBL_CUSTOM_PEARO_EMPLEADOS", ["ID_INSTANCIA" => $INSTANCIA, "EMAIL" => trim($sheet_data[$i][$i_columnas["EMAIL"]]), "ARCHIVADO" => 0])) {
				$correos_repetidos++;
				array_push($correos_repetidos_arreglo, trim($sheet_data[$i][$i_columnas["EMAIL"]]));
			} else if(trim($sheet_data[$i][$i_columnas["NOMBRE"]]) != "" && trim($sheet_data[$i][$i_columnas["EMAIL"]]) != ""){
				//el nombre y el correo no están vacíos, por lo que asumimos que toda la fila tiene información
				$database->insert("TBL_WEBSITE_USUARIOS_PUBLICOS", 
					[
						"ID_INSTANCIA" => $INSTANCIA,
						"NOMBRE" => trim($sheet_data[$i][$i_columnas["NOMBRE"]]),
						"EMAIL" => trim($sheet_data[$i][$i_columnas["EMAIL"]]),
						"TELEFONO" => trim($sheet_data[$i][$i_columnas["TELEFONO"]]),
						"USUARIO_CREACION" => $USUARIO
					]
				);
				if ($database->error()[1] > 0) {
					array_push($lineas_de_error, ["linea" => $i+1, "message"=> $database->error()[2]]);
				}
				$id_usuario_publico = $database->id();
				$database->insert("TBL_CUSTOM_PEARO_EMPLEADOS", 
					[
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_USUARIO_PUBLICO" => $id_usuario_publico,
						"NOMBRE" => trim($sheet_data[$i][$i_columnas["NOMBRE"]]),
						"PERMISOS" => trim($sheet_data[$i][$i_columnas["PERMISOS"]]),
						"EMAIL" => trim($sheet_data[$i][$i_columnas["EMAIL"]]),
						"TELEFONO" => trim($sheet_data[$i][$i_columnas["TELEFONO"]]),
						"FECHA_NACIMIENTO" => trim($sheet_data[$i][$i_columnas["FECHA_NACIMIENTO"]]),
						"USUARIO_CREACION" => $USUARIO
					]
				);
				if ($database->error()[1] > 0) {
					array_push($lineas_de_error, ["linea" => $i+1, "message"=> $database->error()[2]]);
				}
				$id_empleado = $database->id();
				
				$database->insert("TBL_CUSTOM_PEARO_EMPLEADOS_EMPRESAS", 
					[
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_EMPRESA" => $empleadooo->EMPRESA,
						"ID_EMPLEADO" => $id_empleado,
						"USUARIO_CREACION" => $USUARIO
					]
				);

				if ($database->error()[1] > 0) {
					array_push($lineas_de_error, ["linea" => $i+1, "message"=> $database->error()[2]]);
				}
				$registros_insertados++;
			} else {
				$lineas_info_faltante++;
			}
		}
		if(count($lineas_de_error) > 0) {
			$response = ["response"=>"error", 
						"message"=>(object) $lineas_de_error,
						"count"=>count($lineas_de_error)];
			print_r(json_encode($response));
			unlink($inputFileName);
			return false;
		}
	});
	if(count($lineas_de_error) == 0) {
		$response["response"] = "success";
		$response["message"] = "Carga de empleados exitosa";
		$response["insertados"] = $registros_insertados;
		$response["repetidos"] = $correos_repetidos;
		$response["info_faltante"] = $lineas_info_faltante;
		if(!empty($correos_repetidos_arreglo))
				$response["correos"] = implode(", \n",$correos_repetidos_arreglo);
		else
			$response["correos"] = "";
		print_r(json_encode($response));
		unlink($inputFileName);	
	}

}, $entidad."_pearo_bulk_empleados");

// ================ GET ALL DOCUMENTOS BY EMPLEADO ================= 
	$get_documentos = new GetDBOperation("TBL_CUSTOM_PEARO_DOCUMENTOS_EMPLEADOS");
	$get_documentos->columns = ["ID", "ARCHIVO", "NOMBRE"];
	$get_documentos->where = ["ID_INSTANCIA" => $INSTANCIA, "ID_EMPLEADO" => $_REQUEST["id_empleado"], "ARCHIVADO" => 0];
	$router->map( 'GET', "$entidad/empleados/documentos/", function() {
		global $get_documentos;
		$response = $get_documentos->execute();
		print_r(json_encode($response));
	}, $entidad."get_documentos_empleados");

// ================ GET SINGLE DOCUMENTO BY EMPLEADO ================= 
	$get_single_doc_empleado = new GetDBOperation("TBL_CUSTOM_PEARO_DOCUMENTOS_EMPLEADOS");
	$get_single_doc_empleado->columns = ["ID", "ARCHIVO", "NOMBRE"];
	$get_single_doc_empleado->where = ["ID_INSTANCIA" => $INSTANCIA, "ID" => $_REQUEST["id_documento"], "ARCHIVADO" => 0];
	$router->map( 'GET', "$entidad/empleado/documento_de_empleado/", function() {
		global $get_single_doc_empleado;
		$response = $get_single_doc_empleado->execute();
		print_r(json_encode($response));
	}, $entidad."get_documento_de_empleado");

// ================ INSERT DOCUMENTO DE EMPLEADO ================= 
	$insert_doc = new InsertDBOperation("TBL_CUSTOM_PEARO_DOCUMENTOS_EMPLEADOS", ["ID_EMPLEADO", "ARCHIVO", "NOMBRE"]);
	$insert_doc->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$insert_doc->add_external_value("USUARIO_CREACION", $USUARIO);
	$router->map( 'POST', "$entidad/empleado/documento/", function() {
		global $insert_doc;
		$response = $insert_doc->execute();
		print_r(json_encode($response));
	}, $entidad."insert_documeto_empleado");

// ================ UPDATE DOCUMENTO BY ID ================= 
	$update_empleado_documento = new UpdateDBOperation("TBL_CUSTOM_PEARO_DOCUMENTOS_EMPLEADOS", ["ARCHIVO", "NOMBRE"], "ID");
	$update_empleado_documento->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);
	$router->map( 'PUT', "$entidad/empleado/update_documento/", function() {
		global $update_empleado_documento;
		$response = $update_empleado_documento->execute();
		print_r(json_encode($response));
	}, $entidad."update_documento_empleado");

// ================ DELETE DOCUMENTO DE EMPLEADO ================= 
	$router->map( 'DELETE', "$entidad/documento/empleado/", function() {
		global $database, $USUARIO, $INSTANCIA;
		$response = ["response"=>"success", "message"=>"Registro(s) Actualizado(s)"];
		$database->update("TBL_CUSTOM_PEARO_DOCUMENTOS_EMPLEADOS", 
			[
				"USUARIO_ACTUALIZACION" => $USUARIO,
				"ARCHIVADO" => 1
			],
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID" => $_REQUEST["id_documento"]
			]);
		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message" => "No se actualizaron registro(s)", "error"=>$database->error()[2]];
		}
		print_r(json_encode($response));
	}, $entidad."delete_documento_empleado");

//=========================================ACTIVAR INACTIVAR UN EMPLEADO===============
$update_empleado_activo = new UpdateDBOperation("TBL_CUSTOM_PEARO_EMPLEADOS",  ["STATUS"], "ID");
	$router->map( 'PUT', "$entidad/empleado/activo/", function(){
		global $update_empleado_activo, $database;
		$response = $update_empleado_activo->execute();
		print_r(json_encode($response));
	}, $entidad."_update_empleado_activo");

// ================  GET EMPLEADOS FILTRADO (ACTIVOS, INACTIVOS, TODOS) ================= 
	$router->map( 'GET', "$entidad/empleados/filtrado/", function() {
		global  $database;
		$empresa=$_REQUEST["empresa"];
		$status=$_REQUEST["status"];		
		if($_REQUEST["status"] == "activos") {
			$where_activos=" STATUS = 1";
			$where=$where_activos;
		}if($_REQUEST["status"] == "inactivos") {
			$where_inactivos=" STATUS = 0";
			$where.=$where_inactivos;
		}
		if($_REQUEST["status"] == "todos") {
			$where_todos="(status =1 OR status=0)";
		 	$where .=$where_todos;
		}
		$consulta = $database->query("SELECT STATUS, NOMBRE, EMAIL, TELEFONO, PERMISOS, ID_EMPLEADO FROM TBL_CUSTOM_PEARO_EMPLEADOS INNER JOIN TBL_CUSTOM_PEARO_EMPLEADOS_EMPRESAS ON TBL_CUSTOM_PEARO_EMPLEADOS_EMPRESAS.ID_EMPLEADO = TBL_CUSTOM_PEARO_EMPLEADOS.ID WHERE ID_EMPRESA = $empresa AND TBL_CUSTOM_PEARO_EMPLEADOS.ARCHIVADO = 0 AND $where" )->fetchAll(PDO::FETCH_ASSOC);
		$response = ["response"=>"exito", "message"=>"Datos obtenidos", "data" => $consulta];
		print_r(json_encode($response)); 
	}, $entidad."_empleados_filtrado");

// =================== INSERTAR ACTIVO =================
	$router->map('POST', "$entidad/insertar_activo/", function(){

		$json = file_get_contents("php://input");
        $activo = json_decode($json);
		global $database, $INSTANCIA;
		$response = [ "response" => "success" ];

		if ($database->has("TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS", ["NUMERO_SERIE" => $activo->NUMERO_SERIE])) {
			
			$response = ["response"=>"error", "message"=>"El registro ya existe"];
			print_r(json_encode($response));

		} else {

			$database->insert("TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS",
			[
				"ID_INSTANCIA"=>$INSTANCIA,
				"NOMBRE"=>$activo->NOMBRE,
				"CATEGORIA"=>$activo->CATEGORIA,
				"NUMERO_SERIE"=>$activo->NUMERO_SERIE,
				"FECHA_ADQUISICION"=>$activo->FECHA_ASIGNACION,
				"FECHA_ASIGNACION"=>$activo->FECHA_ASIGNACION,
				"ID_EMPRESA"=>$activo->ID_EMPRESA,
				"ID_EMPLEADO"=>$activo->ID_EMPLEADO
			]);

			if ($database->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>"No se insertaron registro(s)", "error"=>$database->error()[2]];
            }
			
			print_r(json_encode($response));
		}

	}, $entidad."_insert_activo");

// ================ UPDATE ACTIVO ASIGNADO ================= 
$router->map( 'PUT', "$entidad/actualizar_activo/", function() {
	global $database, $INSTANCIA, $response, $activo2, $USUARIO;
	$response = ["response" => "success", "message" => "Activo Actualizado"];
	$json = file_get_contents("php://input"); 
	$activo2 = json_decode($json);
	// VALIDACION
	if($database->has("TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS", ["ID_INSTANCIA" => $INSTANCIA, "ID_EMPRESA" => $activo2->ID_EMPRESA, "NOMBRE" => $activo2->NOMBRE, "ARCHIVADO" => 0])) {
		$response = ["response"=>"error", "message"=>"Esta empresa ya tiene un activo con ese nombre"];
		print_r(json_encode($response));
		die();
	}
	$database->action(function($database) {
		global $INSTANCIA, $response, $activo2, $USUARIO;
			$database->update("TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS", 
				[
					"NOMBRE" => $activo2->NOMBRE,
					"CATEGORIA" => $activo2->CATEGORIA,
					"NUMERO_SERIE" => $activo2->NUMERO_SERIE,
					"FECHA_ASIGNACION" => $activo2->FECHA_ASIGNACION,
					"FECHA_ADQUISICION" => $activo2 ->FECHA_ADQUISICION,
					"USUARIO_ACTUALIZACION" => $USUARIO,
					"FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
				],
				[
					"ID" => $activo2->ID,
					]
				);
				if ($database->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>"No se actualizó el activo", "error"=>$database->error()[2]];
				return false;
			}
	});
	print_r(json_encode($response));
}, $entidad."_update_activo_asignado");
// ================ UPDATE DOCUMENTO ASIGNADO ================= 
$router->map( 'PUT', "$entidad/actualizar_documento/", function() {
	global $database, $response;
	$response = ["response" => "success", "message" => "Activo Actualizado"];
	$database->action(function($database) {
			$id = $_REQUEST["id"];
			$nombre = $_REQUEST["nombre"];
			$comentarios = $_REQUEST["comentarios"];
			$archivo = $_REQUEST["archivo"];
		global  $response;
			$database->update("TBL_CUSTOM_PEARO_BACKGROUND_CHECKS_ARCHIVOS", 
				[
					"NOMBRE_DOCUMENTO" => $nombre,
					"COMENTARIOS" => $comentarios,
					"ARCHIVO" => $archivo,
					"FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
				],
				[
					"ID" => $id,
					]
				);
			$response["last"] = $database->last(); 
			if ($database->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>"No se actualizó el activo", "error"=>$database->error()[2]];
				return false;
			}
	});
	print_r(json_encode($response));
}, $entidad."_update_documento_asignado");

// ================ GET ALL ACTIVOS ASIGNADOS A UN EMPLEADO=================
$get_activos_asignados = new GetDBOperation("TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS");
$get_activos_asignados->columns = ["ID", "NOMBRE","CATEGORIA", "NUMERO_SERIE","FECHA_ASIGNACION"];
$get_activos_asignados->where = ["ID_INSTANCIA" => $INSTANCIA, "ID_EMPLEADO" => $_REQUEST["id"], "ARCHIVADO" => 0, "ACTIVO" =>1];
$router->map( 'GET', "$entidad/activos_asignados/", function() {
	global $get_activos_asignados;
	$response = $get_activos_asignados->execute();
	print_r(json_encode($response));
}, $entidad."get_activos_asignados");

// ================ GET ALL ACTIVOS ASIGNADOS A UNA EMPRESA=================
$router->map( 'GET', "$entidad/activos_asignados/empresa/", function() {
	global $database, $INSTANCIA, $response, $activo2;
	$nombre = "";
	if(isset($_REQUEST["buscar"]))
		$nombre = $_REQUEST["buscar"];
	$empresa = "";
	if(isset($_REQUEST["empresa"]))
		$empresa = $_REQUEST["empresa"];
	$categoria = "";
	if(isset($_REQUEST["categoria"]))
		$categoria = $_REQUEST["categoria"];
	$status = "";
	if(isset($_REQUEST["status"]))
		$status = $_REQUEST["status"];
		$empleado_dummy = $database->get("TBL_CUSTOM_PEARO_EMPLEADOS", "ID", ["NOMBRE" => "Usuario dummy", "EMAIL" => "dummy@mail.com"]);
		if ($empresa) {
			if($status != '1' && $status != ''){
				$response = ["response" => "success", "message" => "Dato(s) Obtenido(s) hola alberto"];
				$response["data"] = $database->select("TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS", 
				["ID", "NOMBRE","CATEGORIA", "NUMERO_SERIE","FECHA_ASIGNACION"],
				["ID_INSTANCIA" => $INSTANCIA, "ID_EMPRESA" => $empresa, "ARCHIVADO" => 0, "ACTIVO" => 1,
				"NOMBRE[~]" =>$nombre, "CATEGORIA[~]" =>$categoria, "ID_EMPLEADO" => $empleado_dummy]);
				$response["last"] = $database->last();
			} 
			else if($status != '' && $status != '0'){
				$response = ["response" => "success", "message" => "Dato(s) Obtenido(s) hola tanya"];
				$activos = $database->select("TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS", 
				["[><]TBL_CUSTOM_PEARO_EMPLEADOS" => ["ID_EMPLEADO" => "ID", "ID_INSTANCIA" => "ID_INSTANCIA"]],
				["TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS.ID", "TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS.NOMBRE","CATEGORIA", "NUMERO_SERIE","FECHA_ADQUISICION", "TBL_CUSTOM_PEARO_EMPLEADOS.NOMBRE(EMPLEADO)", "TBL_CUSTOM_PEARO_EMPLEADOS.ID(ID_EMP)"],
				["TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS.ID_INSTANCIA" => $INSTANCIA, "ID_EMPRESA" => $empresa, "TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS.ARCHIVADO" => 0, "TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS.ACTIVO" => 1,
				"TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS.NOMBRE[~]" =>$nombre, "CATEGORIA[~]" =>$categoria, "ID_EMPLEADO[!]" => $empleado_dummy]);
				$response["last"] = $database->last();
				foreach ($activos as $key => $activo){
					$activo["NOMBRE"]=$activo["NOMBRE"];
					$activo["CATEGORIA"]=$activo["CATEGORIA"];
					$activo["NUMERO_SERIE"]=$activo["NUMERO_SERIE"];
					$activo["FECHA_ASIGNACION"]=$activo["FECHA_ASIGNACION"];
					$activo["EMPLEADO"]=$activo["EMPLEADO"];
					$activo["ID"]=['ID' => $activo["ID"], 'ID_EMP' => $activo["ID_EMP"]];
					$activos[$key]= $activo;
				}
				$response["data"] = $activos;
		
			}
			else {
				
				$response = ["response" => "success", "message" => "Dato(s) Obtenido(s) hola a todos"];
				$activos = $database->select("TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS", 
				["[><]TBL_CUSTOM_PEARO_EMPLEADOS" => ["ID_EMPLEADO" => "ID", "ID_INSTANCIA" => "ID_INSTANCIA"]],
				["TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS.ID", "TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS.NOMBRE","CATEGORIA", "NUMERO_SERIE","FECHA_ADQUISICION", "TBL_CUSTOM_PEARO_EMPLEADOS.NOMBRE(EMPLEADO)", "TBL_CUSTOM_PEARO_EMPLEADOS.ID(ID_EMP)"],
				["TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS.ID_INSTANCIA" => $INSTANCIA,"ID_EMPRESA" => $empresa, "TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS.ARCHIVADO" => 0, "TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS.ACTIVO" => 1,
				"TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS.NOMBRE[~]" =>$nombre, "CATEGORIA[~]" =>$categoria]);
				$response["last"] = $database->last();
				$id_dummy = $database->get("TBL_CUSTOM_PEARO_EMPLEADOS",["TBL_CUSTOM_PEARO_EMPLEADOS.ID(ID_DUMMY)"],["EMAIL"=>'dummy@mail.com']);
				
				foreach ($activos as $key => $activo){
					$activo["NOMBRE"]=$activo["NOMBRE"];
					$activo["CATEGORIA"]=$activo["CATEGORIA"];
					$activo["NUMERO_SERIE"]=$activo["NUMERO_SERIE"];
					$activo["FECHA_ASIGNACION"]=$activo["FECHA_ASIGNACION"];
					$activo["EMPLEADO"]=$activo["EMPLEADO"];
					$activo["ID"]=['ID' => $activo["ID"], 'ID_EMP' => $activo["ID_EMP"], "ID_DUMMY" => $id_dummy["ID_DUMMY"]];
					$activos[$key]= $activo;
				}
				$response["data"] = $activos;
			}
		}else{

	if($status != '1' && $status != ''){
		$response = ["response" => "success", "message" => "Dato(s) Obtenido(s) hola alberto"];
		$response["data"] = $database->select("TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS", 
		["ID", "NOMBRE","CATEGORIA", "NUMERO_SERIE","FECHA_ASIGNACION"],
		["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0, "ACTIVO" => 1,
		"NOMBRE[~]" =>$nombre, "CATEGORIA[~]" =>$categoria, "ID_EMPLEADO" => $empleado_dummy]);
		$response["last"] = $database->last();
	} 
	else if($status != '' && $status != '0'){
		$response = ["response" => "success", "message" => "Dato(s) Obtenido(s) hola tanya"];
		$activos = $database->select("TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS", 
		["[><]TBL_CUSTOM_PEARO_EMPLEADOS" => ["ID_EMPLEADO" => "ID", "ID_INSTANCIA" => "ID_INSTANCIA"]],
		["TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS.ID", "TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS.NOMBRE","CATEGORIA", "NUMERO_SERIE","FECHA_ADQUISICION", "TBL_CUSTOM_PEARO_EMPLEADOS.NOMBRE(EMPLEADO)", "TBL_CUSTOM_PEARO_EMPLEADOS.ID(ID_EMP)"],
		["TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS.ARCHIVADO" => 0, "TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS.ACTIVO" => 1,
		"TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS.NOMBRE[~]" =>$nombre, "CATEGORIA[~]" =>$categoria, "ID_EMPLEADO[!]" => $empleado_dummy]);
		$response["last"] = $database->last();
		foreach ($activos as $key => $activo){
			$activo["NOMBRE"]=$activo["NOMBRE"];
			$activo["CATEGORIA"]=$activo["CATEGORIA"];
			$activo["NUMERO_SERIE"]=$activo["NUMERO_SERIE"];
			$activo["FECHA_ASIGNACION"]=$activo["FECHA_ASIGNACION"];
			$activo["EMPLEADO"]=$activo["EMPLEADO"];
			$activo["ID"]=['ID' => $activo["ID"], 'ID_EMP' => $activo["ID_EMP"]];
			$activos[$key]= $activo;
		}
		$response["data"] = $activos;

	}
	else {
		
		$response = ["response" => "success", "message" => "Dato(s) Obtenido(s) hola a todos"];
		$activos = $database->select("TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS", 
		["[><]TBL_CUSTOM_PEARO_EMPLEADOS" => ["ID_EMPLEADO" => "ID", "ID_INSTANCIA" => "ID_INSTANCIA"]],
		["TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS.ID", "TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS.NOMBRE","CATEGORIA", "NUMERO_SERIE","FECHA_ADQUISICION", "TBL_CUSTOM_PEARO_EMPLEADOS.NOMBRE(EMPLEADO)", "TBL_CUSTOM_PEARO_EMPLEADOS.ID(ID_EMP)"],
		["TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS.ARCHIVADO" => 0, "TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS.ACTIVO" => 1,
		"TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS.NOMBRE[~]" =>$nombre, "CATEGORIA[~]" =>$categoria]);
		$response["last"] = $database->last();
		$id_dummy = $database->get("TBL_CUSTOM_PEARO_EMPLEADOS",["TBL_CUSTOM_PEARO_EMPLEADOS.ID(ID_DUMMY)"],["EMAIL"=>'dummy@mail.com']);
		
		foreach ($activos as $key => $activo){
			$activo["NOMBRE"]=$activo["NOMBRE"];
			$activo["CATEGORIA"]=$activo["CATEGORIA"];
			$activo["NUMERO_SERIE"]=$activo["NUMERO_SERIE"];
			$activo["FECHA_ASIGNACION"]=$activo["FECHA_ASIGNACION"];
			$activo["EMPLEADO"]=$activo["EMPLEADO"];
			$activo["ID"]=['ID' => $activo["ID"], 'ID_EMP' => $activo["ID_EMP"], "ID_DUMMY" => $id_dummy["ID_DUMMY"]];
			$activos[$key]= $activo;
		}
		$response["data"] = $activos;
	}
		}

	
	
	print_r(json_encode($response));
}, $entidad."get_activos_asignados_empresa");

// ================ GET SINGLE ACTIVO ASIGNADO =================
$get_single_activo_asignado = new GetDBOperation("TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS");
$get_single_activo_asignado->columns = ["NOMBRE","CATEGORIA", "NUMERO_SERIE","FECHA_ASIGNACION","FECHA_ADQUISICION"];
$get_single_activo_asignado->where = ["ID_INSTANCIA" => $INSTANCIA, "ID" => $_REQUEST["id"]];
$router->map( 'GET', "$entidad/activo_asignado/", function() {
	global $get_single_activo_asignado;
	$response = $get_single_activo_asignado->execute();
	print_r(json_encode($response));
}, $entidad."get_single_activo_asignado");

// ================ GET SINGLE DOCUMENTO =================
$get_single_documento = new GetDBOperation("TBL_CUSTOM_PEARO_BACKGROUND_CHECKS_ARCHIVOS");
$get_single_documento->columns = ["NOMBRE_DOCUMENTO","COMENTARIOS"];
$get_single_documento->where = ["ID" => $_REQUEST["id"]];
$router->map( 'GET', "$entidad/documento_asignado/", function() {
	global $get_single_documento;
	$response = $get_single_documento->execute();
	print_r(json_encode($response));
}, $entidad."get_single_documento_asignado");

// =============== ELIMINAR ACTIVO ASIGNADO=============== 
$delete_activo_asignado = new UpdateDBOperation("TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS", ["ARCHIVADO"], "ID");
$delete_activo_asignado->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);
$delete_activo_asignado->add_external_value("FECHA_ACTUALIZACION", date("Y-m-d H:i:s"));
$router->map( 'PUT', "$entidad/activo_asignado_eliminar/", function(){
	global $delete_activo_asignado, $database;
	$response = $delete_activo_asignado->execute();
	print_r(json_encode($response));
}, $entidad."delete_activo_asignado");

// ================ ASIGNAR ACTIVO ================= 
$asignar_activo = new UpdateDBOperation("TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS", ["ID_EMPLEADO", "FECHA_ASIGNACION"], "ID");
$asignar_activo->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);
$asignar_activo->add_external_value("FECHA_ACTUALIZACION", date("Y-m-d H:i:s"));
$router->map( 'PUT', "$entidad/asignar_activo_asignado/", function() {
	global $asignar_activo;
	$response = $asignar_activo->execute();
	print_r(json_encode($response));
}, $entidad."_asignar_activo");

// ================ DEVOLVER ACTIVO ASIGNADO ================= 
$router->map( 'POST', "$entidad/activo_asignado_devolver/", function() {
	global $database, $INSTANCIA, $response, $activo2, $USUARIO, $empleado_devolv, $activo_devolv, $nombre_devolv, $fecha_asig_devolv;
	$response = ["response" => "success", "message" => "Activo Devuelto"];
	$json = file_get_contents("php://input"); 
	$activo2 = json_decode($json);
	$activo_devolv = $activo2->ID_ACTIVO;
	$empleado_devolv = strval($activo2->ID_EMPLEADO);
	$nombre_devolv = $database->get("TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS", "NOMBRE",["ID_INSTANCIA" => $INSTANCIA, "ID" => $activo_devolv]);
	$fecha_asig_devolv = $database->get("TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS", "FECHA_ASIGNACION",["ID_INSTANCIA" => $INSTANCIA, "ID" => $activo_devolv]);
	//$response = ["response"=>"error", "act"=>$nombre_devolv, "emp"=>$fecha_asig_devolv];
	//print_r(json_encode($response));
	//die();
	$database->action(function($database) {
		global $INSTANCIA, $response, $activo2, $USUARIO, $nombre, $empleado_devolv, $activo_devolv, $nombre_devolv, $fecha_asig_devolv;
			$database->insert("TBL_CUSTOM_PEARO_BITACORA_ACTIVOS", 
				[
					"ID_EMPLEADO" => $empleado_devolv,
					"NOMBRE_ACTIVO" => $nombre_devolv,
					"ID_ACTIVO" => $activo_devolv,
					"FECHA_ASIGNACION" => $fecha_asig_devolv,
					"FECHA_DEVOLUCION" => $activo2->FECHA_DEVOLUCION,
					"OBSERVACIONES" => $activo2->OBSERVACIONES,
					//"USUARIO_CREACION" => $USUARIO,
					"ID_INSTANCIA" => $INSTANCIA,
				]
			);
			if ($database->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>"No se devolvió el activo", "error"=>$database->error()[2]];
				return false;
			}else{
				$empleado_dummy = $database->get("TBL_CUSTOM_PEARO_EMPLEADOS", "ID", ["NOMBRE" => "Usuario dummy", "EMAIL" => "dummy@mail.com"]);
				$database->update("TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS", ["ID_EMPLEADO" => $empleado_dummy],["ID" => $activo_devolv]
			);
			}
	});
	print_r(json_encode($response));
}, $entidad."_devolver_activo_asignado");
// ============== GET ALL EMPLEADOS =======================
    $router->map( 'GET', "$entidad/obtener_todos_empleados/", function(){
        global $database;
        $response = $database->select("TBL_CUSTOM_PEARO_EMPLEADOS",["ID", "NOMBRE"],["ARCHIVADO" => "0"]);
        print(json_encode($response));
    }, $entidad."get_empleados_todos_empleados");

// ======================= GET LINK PEARO================
	$get_link = new GetByDBOperation("TBL_WEBSITE_SITIOS");
	$get_link->columns = "LINK_HOME";
	$get_link->where = ["ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/link/instancia/", function(){
		global $get_link;
		$response = $get_link->execute();
		print_r(json_encode($response));
	}, $entidad."_get_link_instancia_");

// ============== GET FASES CONTRATACIÓN VACANTE =========
	$router->map('GET', "$entidad/obtener/pasos_contratacion/vacante/", function(){
		global $database;
		$fases = $database->select("TBL_CUSTOM_PEARO_VACANTES_FASES",["[><]TBL_CUSTOM_PEARO_FASES" => ["ID_FASE" => "ID"]],["TBL_CUSTOM_PEARO_VACANTES_FASES.ID","ID_VACANTE","TBL_CUSTOM_PEARO_FASES.NOMBRE","TBL_CUSTOM_PEARO_VACANTES_FASES.ACTIVO"],["TBL_CUSTOM_PEARO_VACANTES_FASES.ID_VACANTE" => $_REQUEST["id"], "ORDER" => "TBL_CUSTOM_PEARO_VACANTES_FASES.ORDEN"]);
		$fases_nombre = $database->select("TBL_CUSTOM_PEARO_VACANTES_FASES",["[><]TBL_CUSTOM_PEARO_FASES" => ["ID_FASE" => "ID"]],["TBL_CUSTOM_PEARO_FASES.NOMBRE"],["TBL_CUSTOM_PEARO_VACANTES_FASES.ID_VACANTE" => $_REQUEST["id"], "ORDER" => "TBL_CUSTOM_PEARO_VACANTES_FASES.ORDEN"]);	
		$array_nombre_fases=[];
		foreach($fases_nombre as $key => $nombre){
			array_push($array_nombre_fases, $nombre["NOMBRE"]);
		}
		$fases_adicionales = $database->get("TBL_CUSTOM_PEARO_VACANTES",["HIRING_PROCESS_PHASES"],["ID" => $_REQUEST["id"]]);
		$array_fases_adicionales = explode(',', $fases_adicionales["HIRING_PROCESS_PHASES"]);
		$fases_adicionales_con_datos = [];
		$resultado = array_diff($array_fases_adicionales,$array_nombre_fases);
		if(count($resultado)>0) {
			foreach ($resultado as $val) {
				array_push($fases_adicionales_con_datos, array('ID' => 0, 'ID_VACANTE' => 0, 'NOMBRE' => $val, 'ACTIVO' => 1));
			}	
			$fases = array_merge( $fases, $fases_adicionales_con_datos);	   
		}
		$response = ["response" => "success", "data" => $fases];
		print_r(json_encode($response));
	}, $entidad."obtener_pasos_contratacion_vacante");

// ============= UPDATE FASES CONTRATACION DESDE MODAL ==============
	$router->map('PUT', "$entidad/update/pasos_constratacion/vacante_modal/", function(){
		global $database;
		$json = file_get_contents("php://input"); 
		$datosSteps = json_decode($json);
		$listaPasos = $datosSteps->STEPS;
		$database->update("TBL_CUSTOM_PEARO_VACANTES",
		[
			"HIRING_PROCESS_PHASES" => $datosSteps->PASOS_CADENA
		],
		[
			"ID" => $datosSteps->ID_VACANTE
		]);
		if ($database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>"No se insertaron paso(s)", "error"=>$database->error()[2]];
			return false;
		}
		foreach($listaPasos as $key => $step){
			$database->update("TBL_CUSTOM_PEARO_VACANTES_FASES",
			[
				"ACTIVO" => $step->ACTIVO
			],
			[
				"ID" => $step->ID
			]);
			if ($database->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>"No se insertaron paso(s)", "error"=>$database->error()[2]];
				return false;
			}
		}
		$response["response"] = "success";
		print_r(json_encode($response));
	}, $entidad."update_pasos_contratacion_vacante_modal");

// ====================== GET ALL PASOS CONTRATACIÓN ===================
	$router->map('GET', "$entidad/obtener_todos/pasos_contratacion/", function(){
		global $database, $INSTANCIA;
		$pasos = $database->select("TBL_CUSTOM_PEARO_FASES",["NOMBRE"],["ID_INSTANCIA" => $INSTANCIA]);
		$response = ["response" => "success", "data" => $pasos];
		print_r(json_encode($response));
	}, $entidad."obtener_todos_pasos_contratacion");

// ==================== GET PASOS CONTRATACION VACANTE SELECCIONADOS ===================
	$router->map('GET', "$entidad/get_pasos/contratacion_seleccionados/vacante/", function(){
		global $database, $INSTANCIA;
		//$stepCandidato = $database->query("SELECT 0 as ID_FASE, NOMBRE, :id_vacante as ID_VACANTE FROM TBL_CUSTOM_PEARO_FASES", [":id_vacante" => $_REQUEST["id"]])->fetchAll();
		$stepCandidato = $database->select("TBL_CUSTOM_PEARO_FASES", ["ID_FASE" => Medoo\Medoo::raw("'0'"), "NOMBRE", "ID_VACANTE" => Medoo\Medoo::raw(":id_vacante", [":id_vacante" => $_REQUEST["id"]])], ["ID" => 8]);
		$stepsVacante = $database->select("TBL_CUSTOM_PEARO_VACANTES_FASES",["[><]TBL_CUSTOM_PEARO_FASES" => ["ID_FASE" => "ID"]],["TBL_CUSTOM_PEARO_VACANTES_FASES.ID_FASE", "TBL_CUSTOM_PEARO_FASES.NOMBRE", "TBL_CUSTOM_PEARO_VACANTES_FASES.ID_VACANTE"],["TBL_CUSTOM_PEARO_VACANTES_FASES.ID_VACANTE" => $_REQUEST["id"], "TBL_CUSTOM_PEARO_VACANTES_FASES.ACTIVO" => 1, "ORDER" => "TBL_CUSTOM_PEARO_VACANTES_FASES.ORDEN"]);
		$fases_nombre = $database->select("TBL_CUSTOM_PEARO_VACANTES_FASES",["[><]TBL_CUSTOM_PEARO_FASES" => ["ID_FASE" => "ID"]],["TBL_CUSTOM_PEARO_FASES.NOMBRE"],["TBL_CUSTOM_PEARO_VACANTES_FASES.ID_VACANTE" => $_REQUEST["id"], "ORDER" => "TBL_CUSTOM_PEARO_VACANTES_FASES.ORDEN"]);	
		$array_nombre_fases=[];
		foreach($fases_nombre as $key => $nombre){
			array_push($array_nombre_fases, $nombre["NOMBRE"]);
		}
		$fases_adicionales = $database->get("TBL_CUSTOM_PEARO_VACANTES",["HIRING_PROCESS_PHASES"],["ID" => $_REQUEST["id"]]);
		$array_fases_adicionales = explode(',', $fases_adicionales["HIRING_PROCESS_PHASES"]);
		$fases_adicionales_con_datos = [];
		$resultado = array_diff($array_fases_adicionales,$array_nombre_fases);
		if(count($resultado)>0) {
			foreach ($resultado as $val) {
				array_push($fases_adicionales_con_datos, array('ID_FASE' => -1, 'NOMBRE' => $val, 'ID_VACANTE' => 0, 'PERMALINK' => strtr($val, " ", "_")));
			}	
			$steps = array_merge($fases_adicionales_con_datos, $stepCandidato, $stepsVacante);	  
		}else{
			$steps = array_merge($stepCandidato, $stepsVacante);	
		}
		$response = ["response" => "success", "data" => $steps];
		print_r(json_encode($response));
	}, $entidad."get_pasos_contratacion_seleccionados_vacante");

// ========================== GET FASE DE SOLICITUD ===============================
	$router->map('GET', "$entidad/get_fase_single/solicitud/", function(){
		global $database, $INSTANCIA;
		$fase = $database->select("TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES",["[><]TBL_CUSTOM_PEARO_VACANTES" => ["ID_VACANTE" => "ID"]],["TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES.ID","TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES.ID_VACANTE","ID_EMPLEADO","ID_FASE", "TBL_CUSTOM_PEARO_VACANTES.TITULO"],["TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES.ID" => $_REQUEST["id"], "TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES.ARCHIVADO" => 0, "TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES.ID_INSTANCIA" => $INSTANCIA]);
		$response = ["response" => "success", "data" => $fase];
		print_r(json_encode($response));
	}, $entidad."get_fase_single_solicitud");

// ========================= UPDATE FASE SOLICITUD VACANTE =======================
	$router->map('PUT', "$entidad/update/fase_solicitud/vacante/", function(){
		global $database, $INSTANCIA;
		$response = ["response" => "success"];
		//Obtener ID_VACANTE en base ID solicitud
		$vacante = $database->get("TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES",["ID_VACANTE", "ID_EMPLEADO"],["ID" => $_REQUEST["id"]]);
		//Verificar si esta vacante requiere background check
		$bcReq = $database->get("TBL_CUSTOM_PEARO_VACANTES",["ID", "BACKGROUND_CH_REQ", "FASE_BACKGROUND_CH", "TITULO"],["ID" => $vacante["ID_VACANTE"]]);
		if(is_numeric($_REQUEST["step"])){
		$database->update("TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES",
		[
			"ID_FASE" => $_REQUEST["step"],
			"FASE" => NULL
		],
		[
			"ID" => $_REQUEST["id"]
		]);
		//Si la vacante requiere background check
		if($bcReq["BACKGROUND_CH_REQ"] == 1){
			$nameFaseAct = $database->get("TBL_CUSTOM_PEARO_FASES",["NOMBRE"],["ID" => $_REQUEST["step"]]);
			if($bcReq["FASE_BACKGROUND_CH"] == $nameFaseAct["NOMBRE"]){
				if($database->has("TBL_CUSTOM_PEARO_BACKGROUND_CHECKS",["ID_EMPLEADO" => $vacante["ID_EMPLEADO"], "ID_PUESTO_VACANTE" => $bcReq["ID"]])){
					$response = ["response" => "success", "statusBC" => "errorB", "message" => "Este aplicante ya está dado de alta para background check"];
				}else{
					$database->insert("TBL_CUSTOM_PEARO_BACKGROUND_CHECKS",
					[
						"ID_EMPLEADO" => $vacante["ID_EMPLEADO"],
						"PUESTO_VACANTE" => $bcReq["TITULO"],
						"ID_PUESTO_VACANTE" => $bcReq["ID"],
						"STATUS" => "Pendiente por comenzar",
						"TIPO_EMPLEADO" => "A"
					]);
					if ($database->error()[1] > 0) {
						$response = ["response"=>"error", "message"=>"Error al insertar background", "error"=>$database->error()[2]];
						return false;
					}
				}
			}else{
				$response = ["response" => "success", "statusBC" => "none"];
			}
		}
		}else{
		$database->update("TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES",
		[
			"ID_FASE" => NULL,
			"FASE" => $_REQUEST["step"]
		],
		[
			"ID" => $_REQUEST["id"]
		]);	
		//Si la vacante requiere background check
		if($bcReq["BACKGROUND_CH_REQ"] == 1){
			if($_REQUEST["step"] == $bcReq["FASE_BACKGROUND_CH"]){
				if($database->has("TBL_CUSTOM_PEARO_BACKGROUND_CHECKS",["ID_EMPLEADO" => $vacante["ID_EMPLEADO"], "ID_PUESTO_VACANTE" => $bcReq["ID"]])){
					$response = ["response" => "success", "statusBC" => "errorB", "message" => "Este aplicante ya está dado de alta para background check"];
				}else{
					$database->insert("TBL_CUSTOM_PEARO_BACKGROUND_CHECKS",
					[
						"ID_EMPLEADO" => $vacante["ID_EMPLEADO"],
						"PUESTO_VACANTE" => $bcReq["TITULO"],
						"ID_PUESTO_VACANTE" => $bcReq["ID"],
						"STATUS" => "Pendiente por comenzar",
						"TIPO_EMPLEADO" => "A"
					]);
					if ($database->error()[1] > 0) {
						$response = ["response"=>"error", "message"=>"Error al insertar background", "error"=>$database->error()[2]];
						return false;
					}
					$response = ["response" => "success", "statusBC" => "success"];
				}
			}else{
				$response = ["response" => "success", "statusBC" => "none"];
			}
		}
		}
		if ($database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>"Error al insertar pasos", "error"=>$database->error()[2]];
			return false;
		}
		print_r(json_encode($response));
	}, $entidad."update_fase_solicitud_vacante");

// ========================= UPDATE FASE SOLICITUD VACANTE VARIOS EMPLEADOS=======================
	$router->map('PUT', "$entidad/update/fase_solicitud/vacante/empleados/", function(){
		global $database, $INSTANCIA;
		$response = ["response" => "success"];
		$request = json_decode( file_get_contents("php://input") );
		$empleados = $request->empleados;

		foreach ($empleados as $empleado){
			//Obtener ID_VACANTE en base ID solicitud
			$vacante = $database->get("TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES",["ID_VACANTE", "ID_EMPLEADO"],["ID" => $empleado]);
			//Verificar si esta vacante requiere background check
			$bcReq = $database->get("TBL_CUSTOM_PEARO_VACANTES",["ID", "BACKGROUND_CH_REQ", "FASE_BACKGROUND_CH", "TITULO"],["ID" => $vacante["ID_VACANTE"]]);
			if(is_numeric($_REQUEST["step"])){
		$database->update("TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES",
		[
			"ID_FASE" => $_REQUEST["step"],
			"FASE" => NULL
		],
		[
			"ID" => $empleado
		]);
			//Si la vacante requiere background check
			if($bcReq["BACKGROUND_CH_REQ"] == 1){
				$nameFaseAct = $database->get("TBL_CUSTOM_PEARO_FASES",["NOMBRE"],["ID" => $_REQUEST["step"]]);
				if($bcReq["FASE_BACKGROUND_CH"] == $nameFaseAct["NOMBRE"]){
					if($database->has("TBL_CUSTOM_PEARO_BACKGROUND_CHECKS",["ID_EMPLEADO" => $vacante["ID_EMPLEADO"], "ID_PUESTO_VACANTE" => $bcReq["ID"]])){

					}else{
						$database->insert("TBL_CUSTOM_PEARO_BACKGROUND_CHECKS",
						[
							"ID_EMPLEADO" => $vacante["ID_EMPLEADO"],
							"PUESTO_VACANTE" => $bcReq["TITULO"],
							"ID_PUESTO_VACANTE" => $bcReq["ID"],
							"STATUS" => "Pendiente por comenzar",
							"TIPO_EMPLEADO" => "A"
						]);
						if ($database->error()[1] > 0) {
							$response = ["response"=>"error", "message"=>"Error al insertar background", "error"=>$database->error()[2]];
							return false;
						}
					}
				}
			}
		}else{
		$database->update("TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES",
		[
			"ID_FASE" => NULL,
			"FASE" => $_REQUEST["step"]
		],
		[
			"ID" => $empleado
		]);	
			//Si la vacante requiere background check
			if($bcReq["BACKGROUND_CH_REQ"] == 1){
				if($_REQUEST["step"] == $bcReq["FASE_BACKGROUND_CH"]){
					if($database->has("TBL_CUSTOM_PEARO_BACKGROUND_CHECKS",["ID_EMPLEADO" => $vacante["ID_EMPLEADO"], "ID_PUESTO_VACANTE" => $bcReq["ID"]])){

					}else{
						$database->insert("TBL_CUSTOM_PEARO_BACKGROUND_CHECKS",
						[
							"ID_EMPLEADO" => $vacante["ID_EMPLEADO"],
							"PUESTO_VACANTE" => $bcReq["TITULO"],
							"ID_PUESTO_VACANTE" => $bcReq["ID"],
							"STATUS" => "Pendiente por comenzar",
							"TIPO_EMPLEADO" => "A"
						]);
						if ($database->error()[1] > 0) {
							$response = ["response"=>"error", "message"=>"Error al insertar background", "error"=>$database->error()[2]];
							return false;
						}
					}
				}
			}		
		}
		}
		if ($database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>"Error al insertar pasos", "error"=>$database->error()[2]];
			return false;
		}
		print_r(json_encode($response));
	}, $entidad."update_fase_solicitud_vacante_empleados");
	
// =============== GET SOLICITUDES BY VACANTE ===============
	$get_pearo_solicitudes_by_vacante_fase = new GetDBOperation("TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES");
	$get_pearo_solicitudes_by_vacante_fase->join = [
		"[><]TBL_CUSTOM_PEARO_STATUS_SOLICITUDES" => ["ID_STATUS" => "ID", "ID_INSTANCIA" => "ID_INSTANCIA"],
		"[><]TBL_CUSTOM_PEARO_EMPLEADOS" => ["ID_EMPLEADO" => "ID", "ID_INSTANCIA" => "ID_INSTANCIA"],
	];
	$get_pearo_solicitudes_by_vacante_fase->columns = [
		"TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES.ID(ID_SOLICITUD)", 
		"COMENTARIOS", 
		"ID_STATUS", 
		"TBL_CUSTOM_PEARO_EMPLEADOS.TELEFONO(TELEFONO)",
		"TBL_CUSTOM_PEARO_EMPLEADOS.FECHA_INGRESO(FECHA_INGRESO)",
		"TBL_CUSTOM_PEARO_STATUS_SOLICITUDES.STATUS(STATUS_SOLICITUD)",
		"TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES.ID_EMPLEADO",
		"TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES.ULTIMO_CONTACTO",
		"EMPLEADO" => Medoo\Medoo::raw("CONCAT(TBL_CUSTOM_PEARO_EMPLEADOS.NOMBRE, ' (', TBL_CUSTOM_PEARO_EMPLEADOS.EMAIL, ')')"), 
		"PAIS", "DIRECCION", "ID_EMPLEADO",
		// "FECHA_CREACION" => Medoo\Medoo::raw("DATE_FORMAT(<TBL_CUSTOM_PEARO_STATUS_SOLICITUDES.FECHA_CREACION>,'%d-%m-%Y %H:%i:%s')")
		"FECHA_CREACION" => Medoo\Medoo::raw("DATE_FORMAT(<TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES.FECHA_CREACION>,'%d-%m-%Y %H:%i:%s')")
	];
	if(is_numeric($_REQUEST["fase"])){
	$get_pearo_solicitudes_by_vacante_fase->where = [
		"TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES.ID_INSTANCIA" => $INSTANCIA, 
		"ID_VACANTE" => $_REQUEST['vacante'],
		"TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES.ARCHIVADO" => 0, "ID_FASE" => $_REQUEST["fase"]
	];
	} else{
	$get_pearo_solicitudes_by_vacante_fase->where = [
		"TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES.ID_INSTANCIA" => $INSTANCIA, 
		"ID_VACANTE" => $_REQUEST['vacante'],
		"TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES.ARCHIVADO" => 0, "FASE" => $_REQUEST["fase"]
	];		
	}
	$router->map( 'GET', "$entidad/solicitudes_by_vacante_fase/", function() {
		global $get_pearo_solicitudes_by_vacante_fase;
		$response = $get_pearo_solicitudes_by_vacante_fase->execute();
		print_r(json_encode($response));
	}, $entidad."_get_pearo_solicitudes_by_vacante_fase");

// ======================= GET EMPLEADO BY ID PARA OFERTA ======================
$router->map('GET', "$entidad/empleados_oferta/", function(){
	global $database;
	$response = ["response" => "success"];
	$empleado = $database->select("TBL_CUSTOM_PEARO_EMPLEADOS",["ID","NOMBRE"],["ID" => $_REQUEST["id"]]);
	if ( $database->error()[1] > 0) {
		$response = ["response"=>"error", "message" => "No se encontraron registros", "error"=>$database->error()[2]];
	}
	$response["data"] = $empleado;
	$oferta = $database->select("TBL_CUSTOM_PEARO_OFERTAS_SOLICITUDES",["ID","TIPO_OFERTA","OFERTA","ACTIVO"],["ID_VACANTE_SOLICITUD" => $_REQUEST["id_soli"], "ACTIVO" => 1,"LIMIT" => 1]);
	$response["data"]["OFERTA"] = $oferta;
	print_r(json_encode($response));
}, $entidad."get_empleado_oferta");

// ================== INSERT OFERTA LABORAL A SOLICITUD EN FASE OFERTA =================
$router->map('POST', "$entidad/insertar_oferta_laboral/solicitud/", function(){
	global $database, $INSTANCIA, $USUARIO;
	$response = ["response" => "success", "message" => "Oferta insertada correctamente"];
	$json = file_get_contents("php://input"); 
	$infOferta = json_decode($json);
	//Si id_oferta es nulo indica que esa solicitud no tiene una oferta almacenada en la BD, por lo que inserta una nueva
	if($_REQUEST["id_oferta"] == "null"){
		$database->insert("TBL_CUSTOM_PEARO_OFERTAS_SOLICITUDES",
		[
			"ID_INSTANCIA" => $INSTANCIA,
			"ID_VACANTE_SOLICITUD" => $infOferta->ID_VACANTE_SOLICITUD,
			"TIPO_OFERTA" => $infOferta->TIPO_OFERTA,
			"OFERTA" => $infOferta->OFERTA,
			"USUARIO_CREACION" => $USUARIO,
			"USUARIO_ACTUALIZACION" => $USUARIO
		]);
		if ($database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>"No se insertó la oferta", "error"=>$database->error()[2]];
			return false;
		}
		$response["id"] = $database->id();
	}else{//Si ya se tiene una oferta almacenada en la BD solo actualiza el registro
		$database->update("TBL_CUSTOM_PEARO_OFERTAS_SOLICITUDES",[
			"TIPO_OFERTA" => $infOferta->TIPO_OFERTA,
			"OFERTA" => $infOferta->OFERTA,
		],
		[
			"ID" => $_REQUEST["id_oferta"]
		]);
		if ($database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>"No se actualizó la oferta", "error"=>$database->error()[2]];
			return false;
		}
		$response["id"] = $database->id();
	}
	print_r(json_encode($response));
}, $entidad."insertar_oferta_laboral_solicitud");

// ================================ GET BACKGROUND CHECKS ========================
$get_background_checks = new GetDBOperation("TBL_CUSTOM_PEARO_BACKGROUND_CHECKS");
$get_background_checks->join = [		
		"[><]TBL_CUSTOM_PEARO_EMPLEADOS" => ["ID_EMPLEADO" => "ID"],		
	];
$get_background_checks->columns = ["TBL_CUSTOM_PEARO_EMPLEADOS.NOMBRE(NOMBRE_EMPLEADO)","TBL_CUSTOM_PEARO_BACKGROUND_CHECKS.ID_EMPLEADO","TBL_CUSTOM_PEARO_BACKGROUND_CHECKS.ID","TBL_CUSTOM_PEARO_BACKGROUND_CHECKS.FECHA_SOLICITUD","TBL_CUSTOM_PEARO_BACKGROUND_CHECKS.FECHA_TERMINACION","TBL_CUSTOM_PEARO_BACKGROUND_CHECKS.STATUS","TBL_CUSTOM_PEARO_BACKGROUND_CHECKS.TIPO_EMPLEADO","TBL_CUSTOM_PEARO_BACKGROUND_CHECKS.PUESTO_VACANTE","TBL_CUSTOM_PEARO_BACKGROUND_CHECKS.ID_PUESTO_VACANTE"];
$get_background_checks->where = ["TBL_CUSTOM_PEARO_BACKGROUND_CHECKS.ARCHIVADO" => 0];
$router->map( 'GET',"$entidad/background_checks/", function(){
	global $get_background_checks, $database;
	$background = $get_background_checks->execute();		
	$backgrounds = $background["data"];	
	foreach ($backgrounds as $key => $value) {
		if ($backgrounds[$key]["TIPO_EMPLEADO"]=="A") {			
			$where = ["TBL_CUSTOM_PEARO_VACANTES.ID" =>$backgrounds[$key]["ID_PUESTO_VACANTE"]];
			$join = ["[><]TBL_CUSTOM_PEARO_EMPRESAS" => ["TBL_CUSTOM_PEARO_VACANTES.ID_EMPRESA" => "ID"]];
			$columns = ["TBL_CUSTOM_PEARO_EMPRESAS.NOMBRE"];
			$nombreEmpresa=$database->select("TBL_CUSTOM_PEARO_VACANTES", $join, $columns, $where);
			$backgrounds[$key]["NOMBRE_EMPRESA"]=$nombreEmpresa[0]["NOMBRE"];
		} else {
			$where = ["TBL_CUSTOM_PEARO_EMPLEADOS_EMPRESAS.ID_EMPLEADO" =>$backgrounds[$key]["ID_EMPLEADO"]];
			$join = ["[><]TBL_CUSTOM_PEARO_EMPRESAS" => ["TBL_CUSTOM_PEARO_EMPLEADOS_EMPRESAS.ID_EMPRESA" => "ID"]];
			$columns = ["TBL_CUSTOM_PEARO_EMPRESAS.NOMBRE"];
			$nombreEmpresa=$database->select("TBL_CUSTOM_PEARO_EMPLEADOS_EMPRESAS", $join, $columns, $where);
			$backgrounds[$key]["NOMBRE_EMPRESA"]=$nombreEmpresa[0]["NOMBRE"];
		}
		$where = ["TBL_CUSTOM_PEARO_BACKGROUND_CHECKS_NOTAS.ARCHIVADO" => 0, "TBL_CUSTOM_PEARO_BACKGROUND_CHECKS_NOTAS.ID_BACKGROUND_CHECK" => $backgrounds[$key]["ID"]];
		$join = ["[><]TBL_SUPERADMIN_USUARIOS" => ["ID_USUARIO" => "ID"]];
		$columns = ["TBL_CUSTOM_PEARO_BACKGROUND_CHECKS_NOTAS.FECHA","TBL_CUSTOM_PEARO_BACKGROUND_CHECKS_NOTAS.NOTA","TBL_SUPERADMIN_USUARIOS.NOMBRE(USUARIO)"];
		$notasBack=$database->select("TBL_CUSTOM_PEARO_BACKGROUND_CHECKS_NOTAS", $join, $columns, $where);
		$backgrounds[$key]["NOTAS"]=$notasBack;
	}
	$response = $backgrounds;
	print_r(json_encode($response));
}, $entidad."background_checks_");

// ================================ GET BACKGROUND CHECK BY ID ========================
$get_background_check_id_emp = new GetDBOperation("TBL_CUSTOM_PEARO_BACKGROUND_CHECKS");
$get_background_check_id_emp->join = [		
		"[><]TBL_CUSTOM_PEARO_EMPLEADOS" => ["ID_EMPLEADO" => "ID"],		
	];
$get_background_check_id_emp->columns = ["TBL_CUSTOM_PEARO_EMPLEADOS.NOMBRE(NOMBRE_EMPLEADO)","@TBL_CUSTOM_PEARO_BACKGROUND_CHECKS.ID_EMPLEADO","TBL_CUSTOM_PEARO_BACKGROUND_CHECKS.ID(ID_BACK)","TBL_CUSTOM_PEARO_BACKGROUND_CHECKS.FECHA_SOLICITUD","TBL_CUSTOM_PEARO_BACKGROUND_CHECKS.FECHA_TERMINACION","TBL_CUSTOM_PEARO_BACKGROUND_CHECKS.STATUS","TBL_CUSTOM_PEARO_BACKGROUND_CHECKS.TIPO_EMPLEADO","TBL_CUSTOM_PEARO_BACKGROUND_CHECKS.PUESTO_VACANTE","TBL_CUSTOM_PEARO_BACKGROUND_CHECKS.ID_PUESTO_VACANTE"];
$get_background_check_id_emp->where = ["TBL_CUSTOM_PEARO_BACKGROUND_CHECKS.ARCHIVADO" => 0, "TBL_CUSTOM_PEARO_BACKGROUND_CHECKS.ID" => $_REQUEST["id"]];
$router->map( 'GET',"$entidad/background_check_id/", function(){
	global $get_background_check_id_emp, $database;
	$background = $get_background_check_id_emp->execute();		
	$backgrounds = $background["data"][0];	
	if ($backgrounds["TIPO_EMPLEADO"]=="A") {			
			$where = ["TBL_CUSTOM_PEARO_VACANTES.ID" =>$backgrounds["ID_PUESTO_VACANTE"]];
			$join = ["[><]TBL_CUSTOM_PEARO_EMPRESAS" => ["TBL_CUSTOM_PEARO_VACANTES.ID_EMPRESA" => "ID"]];
			$columns = ["TBL_CUSTOM_PEARO_EMPRESAS.NOMBRE"];
			$nombreEmpresa=$database->select("TBL_CUSTOM_PEARO_VACANTES", $join, $columns, $where);
			$backgrounds["NOMBRE_EMPRESA"]=$nombreEmpresa[0]["NOMBRE"];
		} else {
			$where = ["TBL_CUSTOM_PEARO_EMPLEADOS_EMPRESAS.ID_EMPLEADO" =>$backgrounds["ID_EMPLEADO"]];
			$join = ["[><]TBL_CUSTOM_PEARO_EMPRESAS" => ["TBL_CUSTOM_PEARO_EMPLEADOS_EMPRESAS.ID_EMPRESA" => "ID"]];
			$columns = ["TBL_CUSTOM_PEARO_EMPRESAS.NOMBRE"];
			$nombreEmpresa=$database->select("TBL_CUSTOM_PEARO_EMPLEADOS_EMPRESAS", $join, $columns, $where);
			$backgrounds["NOMBRE_EMPRESA"]=$nombreEmpresa[0]["NOMBRE"];
		}
	$response = $backgrounds;
	print_r(json_encode($response));
}, $entidad."background_check_id_");

// ================================ GET BACKGROUND CHECKS ARCHIVOS ========================
$get_background_check_archivos = new GetDBOperation("TBL_CUSTOM_PEARO_BACKGROUND_CHECKS_ARCHIVOS");
$get_background_check_archivos->join = [		
		"[><]TBL_SUPERADMIN_USUARIOS" => ["ID_USUARIO" => "ID"],		
	];
$get_background_check_archivos->columns = ["TBL_CUSTOM_PEARO_BACKGROUND_CHECKS_ARCHIVOS.ID","TBL_CUSTOM_PEARO_BACKGROUND_CHECKS_ARCHIVOS.NOMBRE_DOCUMENTO","TBL_CUSTOM_PEARO_BACKGROUND_CHECKS_ARCHIVOS.FECHA","TBL_SUPERADMIN_USUARIOS.NOMBRE(NOMBRE_USUARIO)","TBL_CUSTOM_PEARO_BACKGROUND_CHECKS_ARCHIVOS.ARCHIVO","TBL_CUSTOM_PEARO_BACKGROUND_CHECKS_ARCHIVOS.COMENTARIOS"];
$get_background_check_archivos->where = ["TBL_CUSTOM_PEARO_BACKGROUND_CHECKS_ARCHIVOS.ARCHIVADO" => 0, "TBL_CUSTOM_PEARO_BACKGROUND_CHECKS_ARCHIVOS.ID_BACKGROUND_CHECK" => $_REQUEST["id"]];
$router->map( 'GET',"$entidad/background_check_archivos/", function(){
	global $get_background_check_archivos, $database;
	$response = $get_background_check_archivos->execute();			
	print_r(json_encode($response));
}, $entidad."background_check_archivos_");

// ================================ GET BACKGROUND CHECKS NOTAS ========================
$get_background_check_notas = new GetDBOperation("TBL_CUSTOM_PEARO_BACKGROUND_CHECKS_NOTAS");
$get_background_check_notas->join = [		
		"[><]TBL_SUPERADMIN_USUARIOS" => ["ID_USUARIO" => "ID"],		
	];
$get_background_check_notas->columns = ["TBL_CUSTOM_PEARO_BACKGROUND_CHECKS_NOTAS.FECHA","TBL_CUSTOM_PEARO_BACKGROUND_CHECKS_NOTAS.NOTA","TBL_SUPERADMIN_USUARIOS.NOMBRE(NOMBRE_USUARIO)"];
$get_background_check_notas->where = ["TBL_CUSTOM_PEARO_BACKGROUND_CHECKS_NOTAS.ARCHIVADO" => 0, "TBL_CUSTOM_PEARO_BACKGROUND_CHECKS_NOTAS.ID_BACKGROUND_CHECK" => $_REQUEST["id"], "ORDER" => "TBL_CUSTOM_PEARO_BACKGROUND_CHECKS_NOTAS.FECHA"];
$router->map( 'GET',"$entidad/background_check_notas/", function(){
	global $get_background_check_notas, $database;
	$response = $get_background_check_notas->execute();			
	print_r(json_encode($response));
}, $entidad."background_check_notas_");

// =================== INSERT ARCHIVO BACKGROUND CHECK =========================

	$router->map('POST', "$entidad/guardar_archivo_background/", function(){
		global $database, $INSTANCIA, $USUARIO;
		$json = file_get_contents("php://input");
		$adjunto = json_decode($json);
		$response=[	"response"=>"success"];
		$database->insert("TBL_CUSTOM_PEARO_BACKGROUND_CHECKS_ARCHIVOS",
			[
				"ID_BACKGROUND_CHECK"=>$adjunto->ID_BACKGROUND_CHECK,				
				"ID_USUARIO"=>$USUARIO,				
				"ARCHIVO"=>$adjunto->ARCHIVO,
				"NOMBRE_DOCUMENTO"=>$adjunto->NOMBRE_DOCUMENTO,
				"COMENTARIOS"=>$adjunto->COMENTARIOS,
								
			]
		);
		if ($database->error()[1] > 0) {
            $response = ["response"=>"error", "message"=>"No se insertaron registro(s)", "error"=>$database->error()[2]];
        }
        print_r(json_encode($response));
	}, $entidad."guardar_archivo_background_");

// =================== INSERT NOTA BACKGROUND CHECK =========================

	$router->map('POST', "$entidad/guardar_nota_background/", function(){
		global $database, $INSTANCIA, $USUARIO;
		$json = file_get_contents("php://input");
		$nota = json_decode($json);
		$response=[	"response"=>"success"];
		$database->insert("TBL_CUSTOM_PEARO_BACKGROUND_CHECKS_NOTAS",
			[
				"ID_BACKGROUND_CHECK"=>$nota->ID_BACKGROUND_CHECK,				
				"ID_USUARIO"=>$USUARIO,				
				"NOTA"=>$nota->NOTA				
			]
		);
		if ($database->error()[1] > 0) {
            $response = ["response"=>"error", "message"=>"No se insertaron registro(s)", "error"=>$database->error()[2]];
        }
        print_r(json_encode($response));
	}, $entidad."guardar_nota_background_");

// ========== DAR DE ALTA APLICANTE PARA BACKGROUND CHECK ============
$router->map('POST', "$entidad/insertar/aplicante/background_check/single/", function(){
	global $database;
	$response = ["response" => "success"];
	$json = file_get_contents("php://input"); 
	$infoAplicante = json_decode($json);
	//Verificar si ese empleado ya tiene background check
	if($database->has("TBL_CUSTOM_PEARO_BACKGROUND_CHECKS",["ID_EMPLEADO" => $infoAplicante->ID_EMPLEADO, "ID_PUESTO_VACANTE" => $infoAplicante->ID_PUESTO_VACANTE])){
		$response = ["response" => "error" ,"error" => "Este empleado ya tiene background check"];
	}else{
		$database->insert("TBL_CUSTOM_PEARO_BACKGROUND_CHECKS",
		[
			"ID_EMPLEADO" => $infoAplicante->ID_EMPLEADO,
			"PUESTO_VACANTE" => $infoAplicante->PUESTO_VACANTE,
			"ID_PUESTO_VACANTE" => $infoAplicante->ID_PUESTO_VACANTE,
			"STATUS" => $infoAplicante->STATUS,
			"TIPO_EMPLEADO" => $infoAplicante->TIPO_EMPLEADO
		]);
		if ($database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>"Error al insertar background", "error"=>$database->error()[2]];
			return false;
		}
		$response["message"] = "Aplicante agregado correctamente a background check";
	}
	print_r(json_encode($response));
}, $entidad."_insertar_aplicante_background_check_single");

//============ INSERT BACKGROUND CHECK =================
$router->map('POST', "$entidad/empleado_background/", function(){
	global $database, $INSTANCIA;
	$vacante = $database->get("TBL_CUSTOM_PEARO_EMPLEADOS",["PUESTO"],["ID" => $_REQUEST["ID_EMPLEADO"]]);
	//Validar 
	if($database->has("TBL_CUSTOM_PEARO_BACKGROUND_CHECKS", ["ID_EMPLEADO" => $_REQUEST["ID_EMPLEADO"]] )){
		$response = ["response"=>"warning", "message"=>"Ya existe este empleado en el background check", "id"=>0];
		print_r(json_encode($response));
		die();
	}
	$database->insert("TBL_CUSTOM_PEARO_BACKGROUND_CHECKS",
	[
		"ID_EMPLEADO" => $_REQUEST["ID_EMPLEADO"],
		"PUESTO_VACANTE" => $vacante["PUESTO"],
		"STATUS" => "Pendiente por comenzar",
		"TIPO_EMPLEADO" => "E"
	]
	);
}, $entidad. "_insert_empleado_background");

//============ INSERT RESPUESTAS DATOS GENERALES BACKGROUND CHECK =================
$router->map('POST', "$entidad/guardar_datos_generales_background/", function(){
	global $database;
	$json = file_get_contents("php://input");
	$request = json_decode($json);
	$respuestas = $request->respuestas;
	$response=[	"response"=>"success"];		
	foreach ($respuestas as $respuesta){
		$comprobacion = $database->query("SELECT COUNT(ID) FROM TBL_CUSTOM_PEARO_BACKGROUND_CHECK_RESPUESTAS WHERE ACTIVO = 1 AND ID_BACKGROUND_CHECK =".$respuesta->idBackground." AND ID_PREGUNTA =".$respuesta->idPregunta."")->fetchAll()[0]['COUNT(ID)'];		
		if ((int)$comprobacion>0) {
			$database->update("TBL_CUSTOM_PEARO_BACKGROUND_CHECK_RESPUESTAS",
			[							
				"RESPUESTA"=>$respuesta->respuesta,								
			],
			[
				"ID_BACKGROUND_CHECK"=>$respuesta->idBackground,
				"ID_PREGUNTA"=>$respuesta->idPregunta				
			]
			);
			if ($database->error()[1] > 0) {
	        	$response = ["response"=>"error", "message"=>"No se insertaron registro(s)", "error"=>$database->error()[2]];
	    	}
		} else {
			$database->insert("TBL_CUSTOM_PEARO_BACKGROUND_CHECK_RESPUESTAS",
			[
				"ID_BACKGROUND_CHECK"=>$respuesta->idBackground,				
				"ID_PREGUNTA"=>$respuesta->idPregunta,				
				"RESPUESTA"=>$respuesta->respuesta					
			]
			);
			if ($database->error()[1] > 0) {
		        $response = ["response"=>"error", "message"=>"No se insertaron registro(s)", "error"=>$database->error()[2]];
		    }	
		}
	}
    print_r(json_encode($response));
}, $entidad."guardar_datos_generales_background_");

// ================================ GET RESPUESTAS DATOS GENERALES BACKGROUND CHECK ========================
$get_background_check_datos_generales_resp = new GetDBOperation("TBL_CUSTOM_PEARO_BACKGROUND_CHECK_RESPUESTAS");
$get_background_check_datos_generales_resp->columns = ["ID", "ID_BACKGROUND_CHECK" ,"ID_PREGUNTA", "RESPUESTA"];
$get_background_check_datos_generales_resp->where = ["ACTIVO" => 1, "ID_BACKGROUND_CHECK" => $_REQUEST["id"], "ID_PREGUNTA[<>]" => [15,41], "ORDER" => "ID_PREGUNTA"];
$router->map( 'GET',"$entidad/background_check_respuestas_datos_generales/", function(){
	global $get_background_check_datos_generales_resp, $database;
	$response = $get_background_check_datos_generales_resp->execute();			
	print_r(json_encode($response));
}, $entidad."background_check_respuestas_datos_generales_");

// ========== INSERT BACKGROUND CHECK RESPUESTAS ASPECTOS GENERALES ============
$router->map('POST', "$entidad/guardar_respuestas_aspectos_generales/", function(){
	global $database;
	$json = file_get_contents("php://input");
	$request = json_decode($json);
	$respuestas = $request->respuestas;
	$response = ["response" => "success"];
	//var_dump($respuestas);
	foreach ($respuestas as $respuesta){
		$comprobacion = $database->query("SELECT COUNT(ID) FROM TBL_CUSTOM_PEARO_BACKGROUND_CHECK_RESPUESTAS WHERE ACTIVO = 1 AND ID_BACKGROUND_CHECK =".$respuesta->idBackground." AND ID_PREGUNTA =".$respuesta->idPregunta."")->fetchAll()[0]['COUNT(ID)'];		
		if ((int)$comprobacion>0) {
			$database->update("TBL_CUSTOM_PEARO_BACKGROUND_CHECK_RESPUESTAS",
			[							
				"RESPUESTA"=>$respuesta->respuesta,								
			],
			[
				"ID_BACKGROUND_CHECK"=>$respuesta->idBackground,
				"ID_PREGUNTA"=>$respuesta->idPregunta				
			]
			);
			if ($database->error()[1] > 0) {
	        	$response = ["response"=>"error", "message"=>"No se insertaron registro(s)", "error"=>$database->error()[2]];
	    	}
		} 
		else {
			$database->insert("TBL_CUSTOM_PEARO_BACKGROUND_CHECK_RESPUESTAS",
			[
				"ID_BACKGROUND_CHECK"=>$respuesta->idBackground,				
				"ID_PREGUNTA"=>$respuesta->idPregunta,				
				"RESPUESTA"=>$respuesta->respuesta					
			]
			);
			if ($database->error()[1] > 0) {
		        $response = ["response"=>"error", "message"=>"No se insertaron registro(s)", "error"=>$database->error()[2]];
		    }	
		}
	}
	print_r(json_encode($response));
},$entidad."guardar_respuestas_aspectos_generales_");

// ========== GET BACKGROUND CHECK RESPUESTAS ASPECTOS GENERALES ============
$get_background_check_aspectos_generales_resp = new GetDBOperation("TBL_CUSTOM_PEARO_BACKGROUND_CHECK_RESPUESTAS");
$get_background_check_aspectos_generales_resp->columns = ["ID", "ID_BACKGROUND_CHECK", "ID_PREGUNTA", "RESPUESTA"];
$get_background_check_aspectos_generales_resp->where = ["ACTIVO" => 1, "ID_BACKGROUND_CHECK" => $_REQUEST["id"],
	"ID_PREGUNTA" =>  [1,2,3,4,6,7,8,9,10,11,12,109,110,111,112,113,114,115,116,117,118,119], "ORDER" => "ID_PREGUNTA"];
$router->map('GET', "$entidad/background_check_respuestas_aspectos_generales/", function(){
	global $get_background_check_aspectos_generales_resp, $database;
	$response = $get_background_check_aspectos_generales_resp->execute();
	print_r(json_encode($response));
}, $entidad."background_check_respuestas_aspectos_generales_");

//============ INSERT RESPUESTAS ESTRUCTURA FAMILIAR =================
$router->map('POST', "$entidad/estructura_familiar/", function(){
	global $database;
	$json = file_get_contents("php://input");
	$request = json_decode($json);
	$respuestas = $request->respuestas;
	$response=[	"response"=>"success"];		
	foreach ($respuestas as $respuesta){
		$comprobacion = $database->query("SELECT COUNT(ID) FROM TBL_CUSTOM_PEARO_BACKGROUND_CHECK_RESPUESTAS WHERE ACTIVO = 1 AND ID_BACKGROUND_CHECK =".$respuesta->idBackground." AND ID_PREGUNTA =".$respuesta->idPregunta."")->fetchAll()[0]['COUNT(ID)'];		
		if ((int)$comprobacion>0) {
			$database->update("TBL_CUSTOM_PEARO_BACKGROUND_CHECK_RESPUESTAS",
			[											
				"RESPUESTA"=>$respuesta->respuesta,								
			],
			[
				"ID_BACKGROUND_CHECK"=>$respuesta->idBackground,
				"ID_PREGUNTA"=>$respuesta->idPregunta				
			]
			);
			if ($database->error()[1] > 0) {
	        	$response = ["response"=>"error", "message"=>"No se insertaron registro(s)", "error"=>$database->error()[2]];
	    	}
		} else {
			$database->insert("TBL_CUSTOM_PEARO_BACKGROUND_CHECK_RESPUESTAS",
			[
				"ID_BACKGROUND_CHECK"=>$respuesta->idBackground,				
				"ID_PREGUNTA"=>$respuesta->idPregunta,				
				"RESPUESTA"=>$respuesta->respuesta					
			]
			);
			if ($database->error()[1] > 0) {
		        $response = ["response"=>"error", "message"=>"No se insertaron registro(s)", "error"=>$database->error()[2]];
		    }	
		}
	}
    print_r(json_encode($response));
}, $entidad."estructura_familiar");

//============ GUARDAR RESPUESTAS ASPECTOS CULTURALES =================
$router->map('POST', "$entidad/respuestas_aspectos_cultrales/", function(){
    global $database;
    $json = file_get_contents("php://input");
    $request = json_decode($json);
	$re = $request->re;
    $response = ["response" => "success"];
    //var_dump($respuestas);	
    foreach ($re as $resp){     
        if ($database->has("TBL_CUSTOM_PEARO_BACKGROUND_CHECK_RESPUESTAS", ["ID_BACKGROUND_CHECK"=>$resp->idBack, "ID_PREGUNTA"=>$resp->idPreg])) {
            $database->update("TBL_CUSTOM_PEARO_BACKGROUND_CHECK_RESPUESTAS",
            [                           
                "RESPUESTA"=>$resp->resp,                             
            ],
            [
                "ID_BACKGROUND_CHECK"=>$resp->idBack,
                "ID_PREGUNTA"=>$resp->idPreg              
            ]
             );
            if ($database->error()[1] > 0) {
                $response = ["response"=>"error", "message"=>"No se actualizaron registro(s)", "error"=>$database->error()[2]];
            }
			
        } 
        else {
            $database->insert("TBL_CUSTOM_PEARO_BACKGROUND_CHECK_RESPUESTAS",
			
            [
                "ID_BACKGROUND_CHECK"=>$resp->idBack,                
                "ID_PREGUNTA"=>$resp->idPreg,              
                "RESPUESTA"=>$resp->resp               
            ]
            );
            if ($database->error()[1] > 0) {
                $response = ["response"=>"error", "message"=>"No se insertaron registro(s)", "error"=>$database->error()[2]];
            }  
			
        }
    }
    print_r(json_encode($response));
},$entidad."respuestas_aspectos_culturales");

//============ CARGAR RESPUESTAS ASPECTOS CULTURALES =================
$router->map('GET', "$entidad/respuestas_aspectos_cultrales/", function(){
global $database;
$response["data"]=$database->select("TBL_CUSTOM_PEARO_BACKGROUND_CHECK_RESPUESTAS",["ID_PREGUNTA","RESPUESTA"], ["ID_BACKGROUND_CHECK"=>$_REQUEST["id"]]);

print_r(json_encode($response));

},$entidad."cargar_aspectos_culturales");

//============ INSERT FOTOS BACKGROUND CHECK =================
$router->map('POST', "$entidad/guardar_fotos_background/", function(){
	global $database;
	$json = file_get_contents("php://input");
	$request = json_decode($json);
	$fotos = $request->fotos;
	$response=[	"response"=>"success"];	
	foreach ($fotos as $foto){
		$comprobacion = $database->query("SELECT COUNT(ID) FROM TBL_CUSTOM_PEARO_BACKGROUND_CHECKS_IMAGENES WHERE ID_BACKGROUND_CHECK =".$foto->ID_BACK." AND ID_EMPLEADO =".$foto->ID_EMP." AND TITULO='".$foto->Titulo."'")->fetchAll()[0]['COUNT(ID)'];		
		if ((int)$comprobacion>0) {
			$database->update("TBL_CUSTOM_PEARO_BACKGROUND_CHECKS_IMAGENES",
			[							
				"ARCHIVO"=>$foto->Archivo,								
			],
			[
				"ID_BACKGROUND_CHECK"=>$foto->ID_BACK,
				"ID_EMPLEADO"=>$foto->ID_EMP,				
				"TITULO"=>$foto->Titulo,
			]
			);
			if ($database->error()[1] > 0) {
	        	$response = ["response"=>"error", "message"=>"No se insertaron registro(s)", "error"=>$database->error()[2]];
	    	}
		} else {
			$database->insert("TBL_CUSTOM_PEARO_BACKGROUND_CHECKS_IMAGENES",
			[
				"ID_BACKGROUND_CHECK"=>$foto->ID_BACK,				
				"ID_EMPLEADO"=>$foto->ID_EMP,				
				"ARCHIVO"=>$foto->Archivo,				
				"TITULO"=>$foto->Titulo,			
			]
			);
			if ($database->error()[1] > 0) {
		        $response = ["response"=>"error", "message"=>"No se insertaron registro(s)", "error"=>$database->error()[2]];
		    }	
		}
	}	
    print_r(json_encode($response));
}, $entidad."guardar_fotos_background_");

// ================================ GET BACKGROUND CHECKS FOTOS ========================
$get_background_check_fotos = new GetDBOperation("TBL_CUSTOM_PEARO_BACKGROUND_CHECKS_IMAGENES");
$get_background_check_fotos->columns = ["ID", "ID_BACKGROUND_CHECK" ,"ID_EMPLEADO", "ARCHIVO", "TITULO"];
$get_background_check_fotos->where = ["ARCHIVADO" => 0, "ID_BACKGROUND_CHECK" => $_REQUEST["id"], "ID_EMPLEADO" => $_REQUEST["idEmp"]];
$router->map( 'GET',"$entidad/background_check_fotos/", function(){
	global $get_background_check_fotos, $database;
	$response = $get_background_check_fotos->execute();			
	print_r(json_encode($response));
}, $entidad."background_check_fotos_");

// ================================ GET RESPUESTAS DATOS GENERALES BACKGROUND CHECK ========================
$get_estructura_familiar = new GetDBOperation("TBL_CUSTOM_PEARO_BACKGROUND_CHECK_RESPUESTAS");
$get_estructura_familiar->columns = ["ID", "ID_BACKGROUND_CHECK" ,"ID_PREGUNTA", "RESPUESTA"];
$get_estructura_familiar->where = ["ACTIVO" => 1, "ID_BACKGROUND_CHECK" => $_REQUEST["id"], "ID_PREGUNTA[<>]" => [42,108], "ORDER" => "ID_PREGUNTA"];
$router->map( 'GET',"$entidad/mostrar_estructura_familiar/", function(){
	global $get_estructura_familiar, $database;
	$response = $get_estructura_familiar->execute();			
	print_r(json_encode($response));
}, $entidad."mostrar_estructura_familiar");

//=================== OBTENER PREGUNTAS Y RESPUESTAS DE BACKGROUND CHECK PARA PDF ===================
$router->map('GET', "$entidad/obtencion_preguntas_respuestas/background_check_to_pdf/", function(){
	global $database;
	$idBackground = $_REQUEST["id"];
	$response["response"] = "success";
	$datosGeneralesAplicante = $database->query("SELECT DISTINCT(TBL_CUSTOM_PEARO_BACKGROUND_CHECK_PREGUNTAS.ID) AS ID_PREGUNTA, TBL_CUSTOM_PEARO_BACKGROUND_CHECK_PREGUNTAS.TIPO_PREGUNTA, TBL_CUSTOM_PEARO_BACKGROUND_CHECK_PREGUNTAS.PREGUNTA,
	TBL_CUSTOM_PEARO_BACKGROUND_CHECK_PREGUNTAS.FASE, TBL_CUSTOM_PEARO_BACKGROUND_CHECK_RESPUESTAS.RESPUESTA FROM TBL_CUSTOM_PEARO_BACKGROUND_CHECK_RESPUESTAS
	INNER JOIN TBL_CUSTOM_PEARO_BACKGROUND_CHECK_PREGUNTAS ON TBL_CUSTOM_PEARO_BACKGROUND_CHECK_PREGUNTAS.ID = TBL_CUSTOM_PEARO_BACKGROUND_CHECK_RESPUESTAS.ID_PREGUNTA
	WHERE ID_BACKGROUND_CHECK = :idBackground AND TBL_CUSTOM_PEARO_BACKGROUND_CHECK_RESPUESTAS.ACTIVO = 1 AND FASE = 'Datos generales del aplicante' ORDER BY ID_PREGUNTA",
	[
		":idBackground" => $idBackground
	])->fetchAll();
	if ( $database->error()[1] > 0) {
		$response = ["response"=>"error", "message" => "No se encontraron registros", "error"=>$database->error()[2]];
	}
	$estructuraFam = $database->query("SELECT DISTINCT(TBL_CUSTOM_PEARO_BACKGROUND_CHECK_PREGUNTAS.ID) AS ID_PREGUNTA, TBL_CUSTOM_PEARO_BACKGROUND_CHECK_PREGUNTAS.TIPO_PREGUNTA, TBL_CUSTOM_PEARO_BACKGROUND_CHECK_PREGUNTAS.PREGUNTA,
	TBL_CUSTOM_PEARO_BACKGROUND_CHECK_PREGUNTAS.FASE, TBL_CUSTOM_PEARO_BACKGROUND_CHECK_RESPUESTAS.RESPUESTA FROM TBL_CUSTOM_PEARO_BACKGROUND_CHECK_RESPUESTAS
	INNER JOIN TBL_CUSTOM_PEARO_BACKGROUND_CHECK_PREGUNTAS ON TBL_CUSTOM_PEARO_BACKGROUND_CHECK_PREGUNTAS.ID = TBL_CUSTOM_PEARO_BACKGROUND_CHECK_RESPUESTAS.ID_PREGUNTA
	WHERE ID_BACKGROUND_CHECK = :idBackground AND TBL_CUSTOM_PEARO_BACKGROUND_CHECK_RESPUESTAS.ACTIVO = 1 AND FASE = 'Estructura Familiar' ORDER BY ID_PREGUNTA",
	[
		":idBackground" => $idBackground
	])->fetchAll();
	if ( $database->error()[1] > 0) {
		$response = ["response"=>"error", "message" => "No se encontraron registros", "error"=>$database->error()[2]];
	}
	$aspectosCulturales = $database->query("SELECT DISTINCT(TBL_CUSTOM_PEARO_BACKGROUND_CHECK_PREGUNTAS.ID) AS ID_PREGUNTA, TBL_CUSTOM_PEARO_BACKGROUND_CHECK_PREGUNTAS.TIPO_PREGUNTA, TBL_CUSTOM_PEARO_BACKGROUND_CHECK_PREGUNTAS.PREGUNTA,
	TBL_CUSTOM_PEARO_BACKGROUND_CHECK_PREGUNTAS.FASE, TBL_CUSTOM_PEARO_BACKGROUND_CHECK_RESPUESTAS.RESPUESTA FROM TBL_CUSTOM_PEARO_BACKGROUND_CHECK_RESPUESTAS
	INNER JOIN TBL_CUSTOM_PEARO_BACKGROUND_CHECK_PREGUNTAS ON TBL_CUSTOM_PEARO_BACKGROUND_CHECK_PREGUNTAS.ID = TBL_CUSTOM_PEARO_BACKGROUND_CHECK_RESPUESTAS.ID_PREGUNTA
	WHERE ID_BACKGROUND_CHECK = :idBackground AND TBL_CUSTOM_PEARO_BACKGROUND_CHECK_RESPUESTAS.ACTIVO = 1 AND FASE = 'Aspectos culturales' ORDER BY ID_PREGUNTA",
	[
		":idBackground" => $idBackground
	])->fetchAll();
	if ( $database->error()[1] > 0) {
		$response = ["response"=>"error", "message" => "No se encontraron registros", "error"=>$database->error()[2]];
	}
	$aspectosGenerales = $database->query("SELECT DISTINCT(TBL_CUSTOM_PEARO_BACKGROUND_CHECK_PREGUNTAS.ID) AS ID_PREGUNTA, TBL_CUSTOM_PEARO_BACKGROUND_CHECK_PREGUNTAS.TIPO_PREGUNTA, TBL_CUSTOM_PEARO_BACKGROUND_CHECK_PREGUNTAS.PREGUNTA,
	TBL_CUSTOM_PEARO_BACKGROUND_CHECK_PREGUNTAS.FASE, TBL_CUSTOM_PEARO_BACKGROUND_CHECK_RESPUESTAS.RESPUESTA FROM TBL_CUSTOM_PEARO_BACKGROUND_CHECK_RESPUESTAS
	INNER JOIN TBL_CUSTOM_PEARO_BACKGROUND_CHECK_PREGUNTAS ON TBL_CUSTOM_PEARO_BACKGROUND_CHECK_PREGUNTAS.ID = TBL_CUSTOM_PEARO_BACKGROUND_CHECK_RESPUESTAS.ID_PREGUNTA
	WHERE ID_BACKGROUND_CHECK = :idBackground AND TBL_CUSTOM_PEARO_BACKGROUND_CHECK_RESPUESTAS.ACTIVO = 1 AND FASE = 'Aspectos Generales' ORDER BY ID_PREGUNTA",
	[
		":idBackground" => $idBackground
	])->fetchAll();
	if ( $database->error()[1] > 0) {
		$response = ["response"=>"error", "message" => "No se encontraron registros", "error"=>$database->error()[2]];
	}
	$fotos = $database->select("TBL_CUSTOM_PEARO_BACKGROUND_CHECKS_IMAGENES",["ID","ID_BACKGROUND_CHECK","ARCHIVO","TITULO"],["ID_BACKGROUND_CHECK" => $idBackground, "ARCHIVADO" => 0]);
	$response["data"]["DATOS_GENERALES_APLICANTE"] = $datosGeneralesAplicante;
	$response["data"]["ESTRUCTURA_FAMILIAR"] = $estructuraFam;
	$response["data"]["ASPECTOS_CULTURALES"] = $aspectosCulturales;
	$response["data"]["ASPECTOS_GENERALES"] = $aspectosGenerales;
	$response["data"]["IMAGENES"] = $fotos;
	print_r(json_encode($response));
}, $entidad."_obtencion_preguntas_respuestas_background_check_to_pdf_");

//=================================== INSERT NEW HIRE PICKET ===================================
$router->map('POST', "$entidad/hire/", function(){
	global $database;
	$json = file_get_contents("php://input");
	$informacion = json_decode($json);
	$response=[	"response"=>"success"];			
	if ($database->has("TBL_CUSTOM_PEARO_NEW_HIRE", ["ID_EMPLEADO"=>$informacion->id_empleado])){
		$database->update("TBL_CUSTOM_PEARO_NEW_HIRE",
		[							
			"MENSAJE_BIENVENIDA"=>$informacion->msnjeBnven,
			"DOCUMENTOS_REQUERIDOS"=>json_encode($informacion->documentos),
			"ACTIVIDADES_TODO"=>$informacion->actividades,

		],
		[
			"ID_EMPLEADO"=>$informacion->id_empleado,				
		]
		);
		if ($database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>"No se insertaron registro(s)", "error"=>$database->error()[2]];
		}
	} else {
		$database->insert("TBL_CUSTOM_PEARO_NEW_HIRE",
		[
			"MENSAJE_BIENVENIDA"=>$informacion->msnjeBnven,
			"DOCUMENTOS_REQUERIDOS"=>json_encode($informacion->documentos),
			"ACTIVIDADES_TODO"=>$informacion->actividades,
			"ID_EMPLEADO"=>$informacion->id_empleado		
		]
		);
		if ($database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>"No se insertaron registro(s)", "error"=>$database->error()[2]];
		}	
	}

    print_r(json_encode($response));
}, $entidad."hire_");

//=================================== GET NEW HIRE PICKET ===================================
$get_hire = new GetDBOperation("TBL_CUSTOM_PEARO_NEW_HIRE");
$get_hire->columns = ["MENSAJE_BIENVENIDA", "DOCUMENTOS_REQUERIDOS","ACTIVIDADES_TODO"];
$get_hire->where = ["ID_EMPLEADO" => $_REQUEST["id_empleado"]];
$router->map( 'GET', "$entidad/obtener_hire/", function(){
	global $get_hire;
	$hire = $get_hire->execute();
	$response = $hire["data"][0];
	print_r(json_encode($response));
}, $entidad."obtener_hire_");

?>