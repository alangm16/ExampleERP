<?php

// =============== RUTA DE PROYECTOS ==================

$entidad = "private/vindgroup";

// =================== GET ALL CLIENTES =================== 
$get_vindgroup_clientes = new GetDBOperation("TBL_CUSTOM_VINDGROUP_CLIENTES");
$get_vindgroup_clientes->columns = "*";
$get_vindgroup_clientes->where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1, "ORDER" => "NOMBRE_CONTACTO"];
$router->map('GET', "$entidad/clientes/", function () {
	global $get_vindgroup_clientes;
	$response = $get_vindgroup_clientes->execute();
	print_r(json_encode($response));
}, $entidad . "_get_vindgroup_clientes");

// =================== GET ALL MATERIALES =================== 
$get_vindgroup_materiales = new GetDBOperation("TBL_CUSTOM_VINDGROUP_MATERIALES");
$get_vindgroup_materiales->columns = "*";
$get_vindgroup_materiales->where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1];
$router->map('GET', "$entidad/materiales/", function () {
	global $get_vindgroup_materiales;
	$response = $get_vindgroup_materiales->execute();
	print_r(json_encode($response));
}, $entidad . "_get_vindgroup_materiales");

// =================== GET ALL PROYECTOS =================== 
$router->map('GET', "$entidad/proyectos/", function () {

	global $database, $INSTANCIA;

	$response = [];
	$data = [];
	$cat = $_REQUEST["cat"];
	$status = $_REQUEST["status"];
	$where_cat = [];
	$where_status = [];

	if ($cat != "") {
		$where_cat = ["TBL_CUSTOM_VINDGROUP_SERVICIOS.CATEGORIA" => $cat];
	}
	if ($status != "") {
		$where_status = ["TBL_CUSTOM_VINDGROUP_PROYECTOS.STATUS" => $status];
	}
	$where = ["TBL_CUSTOM_VINDGROUP_PROYECTOS.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_VINDGROUP_PROYECTOS.ACTIVO" => 1];
	$where = array_merge($where, $where_cat);
	$where = array_merge($where, $where_status);
	$join = ["[><]TBL_CUSTOM_VINDGROUP_CLIENTES" => ["ID_CLIENTE" => "ID"], "[><]TBL_CUSTOM_VINDGROUP_PARQUES" => ["ID_PARQUE" => "ID"], "[>]TBL_CUSTOM_VINDGROUP_SERVICIOS" => ["ID_SERVICIO" => "ID"]];
	$columns = [
		"TBL_CUSTOM_VINDGROUP_PROYECTOS.ID", "TBL_CUSTOM_VINDGROUP_PROYECTOS.CODIGO",
		"TBL_CUSTOM_VINDGROUP_PROYECTOS.NOMBRE", "TBL_CUSTOM_VINDGROUP_CLIENTES.NOMBRE_CONTACTO (CLIENTE)",
		"ID_CLIENTE", "TBL_CUSTOM_VINDGROUP_PARQUES.PARQUE", "ID_PARQUE", "TBL_CUSTOM_VINDGROUP_SERVICIOS.NOMBRE (SERVICIO)",
		"ID_SERVICIO", "CATEGORIA", "TBL_CUSTOM_VINDGROUP_PROYECTOS.FECHA_CREACION", "FECHA_INICIO", "FECHA_FIN", "WTGS", "TBL_CUSTOM_VINDGROUP_PROYECTOS.STATUS", "ENCARGADO_NOMBRE", "ENCARGADO_TELEFONO", "ENCARGADO_CORREO", "ENCARGADO_PUESTO", "ETAPA"
	];
	$proyectos = $database->select("TBL_CUSTOM_VINDGROUP_PROYECTOS", $join, $columns, $where);
	//$response["last"]= $database->last();

	foreach ($proyectos as $key => $value) {
		$where = ["TBL_CUSTOM_VINDGROUP_PROYECTO_MATERIALES.ID_PROYECTO" => $value["ID"]];
		$join = ["[><]TBL_CUSTOM_VINDGROUP_MATERIALES" => ["ID_MATERIAL" => "ID"]];
		$columns = ["TBL_CUSTOM_VINDGROUP_MATERIALES.NOMBRE (MATERIAL)"];
		$materiales = $database->select("TBL_CUSTOM_VINDGROUP_PROYECTO_MATERIALES", $join, $columns, $where);
		$proyectos[$key]["MATERIALES"] = "";
		foreach ($materiales as $key2 => $value2) {
			$proyectos[$key]["MATERIALES"] = $value2["MATERIAL"] . ", " . $proyectos[$key]["MATERIALES"];
		}
		$id_servicio = $value["ID_SERVICIO"];
		$proyectos[$key]["CHECKLIST"]["COMP"] = $database->count("TBL_CUSTOM_VINDGROUP_CHECKLISTS", ["ID_SERVICIO" => $id_servicio]);
		$proyectos[$key]["CHECKLIST"]["HECHOS"] = $database->count("TBL_CUSTOM_VINDGROUP_CHECKLISTS", ["ID_SERVICIO" => $id_servicio, "ACTIVO" => 1]);

		$wtgs_datos = $database->select(
			"TBL_CUSTOM_VINDGROUP_AEROGENERADORES",
			["[><]TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES" => ["ID" => "ID_AEROGENERADOR"], "[><]TBL_CUSTOM_VINDGROUP_PROYECTOS" => ["TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES.ID_PROYECTO" => "ID"]],
			["TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ID"],
			Medoo\Medoo::raw("WHERE TBL_CUSTOM_VINDGROUP_PROYECTOS.ID = " . $value["ID"] . " AND TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ID_INSTANCIA = " . $INSTANCIA . " AND TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ACTIVO = 1 AND TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ID IN (SELECT DISTINCT ID_AEROGENERADOR FROM TBL_CUSTOM_VINDGROUP_ACTIVIDADES WHERE ID_PROYECTO = " . $value["ID"] . " AND FECHA IS NOT NULL AND ACTIVO = 1 AND ARCHIVADO = 0)")
		);

		$progreso = 0;
		foreach ($wtgs_datos as $key2 => $value2) {
			$aeros_activ_total = $database->count(
				"TBL_CUSTOM_VINDGROUP_ACTIVIDADES",
				["TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1, "TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID_AEROGENERADOR" => $value2["ID"], "ARCHIVADO" => 0]
			);

			$aeros_activ_completas = $database->get(
				"TBL_CUSTOM_VINDGROUP_ACTIVIDADES",
				["[><]TBL_CUSTOM_VINDGROUP_REPORTES_FIRMA" => ["FECHA", "ID_PROYECTO"]],
				["completas" => Medoo\Medoo::raw("COUNT(DISTINCT <TBL_CUSTOM_VINDGROUP_ACTIVIDADES.FECHA>, <TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ACTIVIDAD>)")],
				["TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1, "TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID_AEROGENERADOR" => $value2["ID"], "HORA_INICIO[!]" => "00:00:00", "ARCHIVADO" => 0]
			);

			$progreso += $aeros_activ_completas["completas"] * 100 / $aeros_activ_total;
		}
		if (count($wtgs_datos) == 0) {
			$progreso = 0;
		} else {
			$progreso /= count($wtgs_datos);
		}
		$proyectos[$key]["PROGRESO"] = $progreso;

		$wtg_actuales = $database->query("SELECT COUNT(TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ID) as cantidad FROM TBL_CUSTOM_VINDGROUP_AEROGENERADORES INNER JOIN TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES ON TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ID = TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES.ID_AEROGENERADOR INNER JOIN TBL_CUSTOM_VINDGROUP_PROYECTOS ON TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES.ID_PROYECTO = TBL_CUSTOM_VINDGROUP_PROYECTOS.ID 
			WHERE TBL_CUSTOM_VINDGROUP_PROYECTOS.ID = " . $value['ID'] . " AND TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ID_INSTANCIA = 47 AND TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ACTIVO = 1 
			AND TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ID IN (SELECT DISTINCT ID_AEROGENERADOR FROM TBL_CUSTOM_VINDGROUP_ACTIVIDADES WHERE ID_PROYECTO = " . $value['ID'] . " AND FECHA IS NOT NULL AND ACTIVO = 1 AND ARCHIVADO = 0);")->fetchAll(\PDO::FETCH_ASSOC);
		$proyectos[$key]["WTGSS"]["ACTUALES"] = floatval($wtg_actuales[0]["cantidad"]);
		$proyectos[$key]["WTGSS"]["TOTALES"] = intval($value["WTGS"]);

		$proyectos[$key]["HORAS"]["ACTIVIDADES_HORAS"] = $database->select(
			"TBL_CUSTOM_VINDGROUP_ACTIVIDADES",
			["ID", "HORA_INICIO", "HORA_FIN", "FECHA"],
			["ID_PROYECTO" => $value["ID"], "FECHA[!]" => NULL]
		);
		$proyectos[$key]["HORAS"]["ACTIVIDADES_BITACORA_HORAS"] = $database->select(
			"TBL_CUSTOM_VINDGROUP_ACTIVIDADES_DIARIAS_BITACORA",
			["ID", "HORA_INICIO", "HORA_FIN", "FECHA"],
			["ID_PROYECTO" => $value["ID"], "FECHA[!]" => NULL, "HORA_INICIO[!]" => NULL, "HORA_FIN[!]" => NULL]
		);
		$proyectos[$key]["HORAS"]["HORAS_NO_TRABAJADAS"] = $database->select(
			"TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS",
			["ID", "HORA_INICIO", "HORA_FIN", "FECHA", "MOTIVO"],
			["ID_PROYECTO" => $value["ID"], "FECHA[!]" => NULL, "HORA_INICIO[!]" => NULL, "HORA_FIN[!]" => NULL]
		);
	}
	foreach ($proyectos as $key => $value) {
		$where = ["TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS.ID_PROYECTO" => $value["ID"]];
		$join = ["[><]TBL_CUSTOM_VINDGROUP_TECNICOS" => ["ID_TECNICO" => "ID"]];
		$columns = ["TBL_CUSTOM_VINDGROUP_TECNICOS.NOMBRE (TECNICO)"];
		$tecnicos = $database->select("TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS", $join, $columns, $where);
		$proyectos[$key]["TECNICOS"] = "";
		foreach ($tecnicos as $key2 => $value2) {
			$proyectos[$key]["TECNICOS"] = $value2["TECNICO"] . ", " . $proyectos[$key]["TECNICOS"];
		}
	}

	$response["response"] = "success";
	$response["data"] = $proyectos;

	print_r(json_encode($response));
}, $entidad . "_get_vindgroup_proyectos");

// =================== GET ALL PROYECTOS BY TECNICO =================== 
$router->map('GET', "$entidad/proyectos_by_tecnico/", function () {

	global $database, $INSTANCIA, $USUARIO;

	$response = [];
	$data = [];
	$cat = $_REQUEST["cat"];
	$status = $_REQUEST["status"];
	$where_cat = [];
	$where_status = [];


	if ($cat != "") {
		$where_cat = ["TBL_CUSTOM_VINDGROUP_SERVICIOS.CATEGORIA" => $cat];
	}
	if ($status != "") {
		$where_status = ["TBL_CUSTOM_VINDGROUP_PROYECTOS.STATUS" => $status];
	}

	$correo_tecnico = $database->get("TBL_SUPERADMIN_USUARIOS",["EMAIL"],["ID" => $USUARIO]);
	$correo_tecnico = $correo_tecnico["EMAIL"];
	$proyectos_tecnico = $database->query("SELECT ID_PROYECTO
											FROM TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS
											INNER JOIN TBL_CUSTOM_VINDGROUP_TECNICOS ON TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS.ID_TECNICO = TBL_CUSTOM_VINDGROUP_TECNICOS.ID
											WHERE TBL_CUSTOM_VINDGROUP_TECNICOS.EMAIL = '$correo_tecnico'"
										)->fetchAll();
										
	$proyectos = [];
	foreach($proyectos_tecnico as $key => $proyecto){
		array_push($proyectos, $proyecto["ID_PROYECTO"]);
	}  

	$where = ["TBL_CUSTOM_VINDGROUP_PROYECTOS.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_VINDGROUP_PROYECTOS.ACTIVO" => 1 ,"AND" => ["TBL_CUSTOM_VINDGROUP_PROYECTOS.ID" => $proyectos]];

	$where = array_merge($where, $where_cat);
	$where = array_merge($where, $where_status);

	$join = ["[><]TBL_CUSTOM_VINDGROUP_CLIENTES" => ["ID_CLIENTE" => "ID"], "[><]TBL_CUSTOM_VINDGROUP_PARQUES" => ["ID_PARQUE" => "ID"], "[>]TBL_CUSTOM_VINDGROUP_SERVICIOS" => ["ID_SERVICIO" => "ID"]];

	$columns = [
		"TBL_CUSTOM_VINDGROUP_PROYECTOS.ID", "TBL_CUSTOM_VINDGROUP_PROYECTOS.CODIGO","TBL_CUSTOM_VINDGROUP_PROYECTOS.NOMBRE", "TBL_CUSTOM_VINDGROUP_CLIENTES.NOMBRE_CONTACTO (CLIENTE)","ID_CLIENTE", "TBL_CUSTOM_VINDGROUP_PARQUES.PARQUE", "ID_PARQUE", "TBL_CUSTOM_VINDGROUP_SERVICIOS.NOMBRE (SERVICIO)","ID_SERVICIO", "CATEGORIA", "TBL_CUSTOM_VINDGROUP_PROYECTOS.FECHA_CREACION", "FECHA_INICIO", "FECHA_FIN", "WTGS", "TBL_CUSTOM_VINDGROUP_PROYECTOS.STATUS", "ENCARGADO_NOMBRE", "ENCARGADO_TELEFONO", "ENCARGADO_CORREO", "ENCARGADO_PUESTO", "ETAPA"
	];	

	$proyectos = $database->select("TBL_CUSTOM_VINDGROUP_PROYECTOS", $join, $columns, $where);	

	// $response["last"]= $database->last();
	// $response["proyectos_tecnico"] = $proyectos_tecnico;
	$response["response"] = "success";
	$response["data"] = $proyectos;

	print_r(json_encode($response));
}, $entidad . "_get_vindgroup_proyectos_by_tecnico");

// =================== GET ALL PROYECTOS BY PARQUE ===================
$get_vindgroup_proyectos_by_parque = new GetDBOperation("TBL_CUSTOM_VINDGROUP_PROYECTOS");
$get_vindgroup_proyectos_by_parque->columns = "*";
$get_vindgroup_proyectos_by_parque->where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1, "ID_PARQUE" => $_REQUEST["parque"]];
$router->map('GET', "$entidad/proyectos_by_parque/", function () {
	global $get_vindgroup_proyectos_by_parque;
	$response = $get_vindgroup_proyectos_by_parque->execute();
	print_r(json_encode($response));
}, $entidad . "_get_vindgroup_proyectos_by_parque");


// =================== GET ALL TECNICOS =================== 
$get_vindgroup_tecnicos = new GetDBOperation("TBL_CUSTOM_VINDGROUP_TECNICOS");
$get_vindgroup_tecnicos->columns = "*";
$get_vindgroup_tecnicos->where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1];
$router->map('GET', "$entidad/tecnicos/", function () {
	global $get_vindgroup_tecnicos;
	$response = $get_vindgroup_tecnicos->execute();
	print_r(json_encode($response));
}, $entidad . "_get_vindgroup_tecnicos");

// =================== GET ALL SERVICIOS =================== 
$get_vindgroup_servicios = new GetDBOperation("TBL_CUSTOM_VINDGROUP_SERVICIOS");
$get_vindgroup_servicios->columns = "*";
$get_vindgroup_servicios->where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1];
$router->map('GET', "$entidad/servicios/", function () {
	global $get_vindgroup_servicios;
	$response = $get_vindgroup_servicios->execute();
	print_r(json_encode($response));
}, $entidad . "_get_vindgroup_servicios");

// =================== GET ALL PARQUES =================== 
$get_vindgroup_parques = new GetDBOperation("TBL_CUSTOM_VINDGROUP_PARQUES");
$get_vindgroup_parques->columns = "*";
$get_vindgroup_parques->where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1, "ORDER" => "PARQUE"];
$router->map('GET', "$entidad/parques/", function () {
	global $get_vindgroup_parques;
	$response = $get_vindgroup_parques->execute();
	print_r(json_encode($response));
}, $entidad . "_get_vindgroup_parques");

// =================== GET ALL BITACORA-ACTIVIDAD =================== 
$get_vindgroup_act_bd = new GetDBOperation("TBL_CUSTOM_VINDGROUP_BITACORA_OPERACIONES_BD");
$get_vindgroup_act_bd->columns = ["ID_TECNICO", "ID_USUARIO", "DATOS", "PARAMETROS", "FECHA"];
$get_vindgroup_act_bd->where = [
	"ID_INSTANCIA" => $INSTANCIA,
	"ORDER" => ["FECHA" => "DESC"],
	"OR" => ["ID_USUARIO[!]" => NULL, "ID_TECNICO[!]" => NULL]
];
$router->map('GET', "$entidad/actividad_/", function () {
	global $get_vindgroup_act_bd, $database, $INSTANCIA;
	$response = $get_vindgroup_act_bd->execute();
	foreach ($response["data"] as $key => $value) {
		if ($value["ID_USUARIO"] != NULL) {
			$response["data"][$key]["USUARIO"] = "Backoffice: " . $database->get("TBL_SUPERADMIN_USUARIOS", "NOMBRE", ["ID" => $value["ID_USUARIO"]]);
		} else {
			$response["data"][$key]["USUARIO"] = "Técnico: " . $database->get("TBL_CUSTOM_VINDGROUP_TECNICOS", "NOMBRE", ["ID" => $value["ID_TECNICO"]]);
		}
		$response["data"][$key]["PARAMETROS"] = json_decode($value["PARAMETROS"], true);
		$response["data"][$key]["DATOS"] = json_decode($value["DATOS"], true);
	}
	print_r(json_encode($response));
}, $entidad . "_get_vindgroup_act_bd");

// =================== GET ALL PREGUNTAS IN PROYECTO =================== 
$get_vindgroup_preguntas_in_project = new GetDBOperation("TBL_CUSTOM_VINDGROUP_PREGUNTAS");
$get_vindgroup_preguntas_in_project->columns = "*";
$get_vindgroup_preguntas_in_project->where = ["ID_PROYECTO" => $_REQUEST["proyecto"], "ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1, "ORDER" => "ORDEN"];
$router->map('GET', "$entidad/preguntas_in_project/", function () {
	global $get_vindgroup_preguntas_in_project;
	$response = $get_vindgroup_preguntas_in_project->execute();
	print_r(json_encode($response));
}, $entidad . "_get_vindgroup_preguntas_in_project");

// =================== GET CHECKLIST BY SERVICIO =================== 
$get_vindgroup_checklist = new GetDBOperation("TBL_CUSTOM_VINDGROUP_CHECKLISTS");
$get_vindgroup_checklist->columns = "*";
$get_vindgroup_checklist->where = ["ID_SERVICIO" => $_REQUEST["servicio"], "ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1, "ORDER" => "ORDEN", "ARCHIVADO" => 0];
$router->map('GET', "$entidad/checklist/", function () {
	global $get_vindgroup_checklist;
	$response = $get_vindgroup_checklist->execute();
	print_r(json_encode($response));
}, $entidad . "_get_vindgroup_checklist");

// =================== GET ACTIVIDADES BY SERVICIO =================== 
$get_vindgroup_actividades = new GetDBOperation("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_CATALOGO");
$get_vindgroup_actividades->columns = "*";
$get_vindgroup_actividades->where = ["ID_SERVICIO" => $_REQUEST["servicio"], "ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1, "ORDER" => "ORDEN", "ARCHIVADO" => 0];
$router->map('GET', "$entidad/actividades/", function () {
	global $get_vindgroup_actividades;
	$response = $get_vindgroup_actividades->execute();
	print_r(json_encode($response));
}, $entidad . "_get_vindgroup_actividades");

// =================== GET ALL PROVEEDORES =================== 
$get_vindgroup_proveedores = new GetDBOperation("TBL_CUSTOM_VINDGROUP_COTIZACIONES_REQUISICIONES_PROVEEDORES");
$get_vindgroup_proveedores->columns = "*";
$get_vindgroup_proveedores->where = ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0];
$router->map('GET', "$entidad/proveedores/", function () {
	global $get_vindgroup_proveedores;
	$response = $get_vindgroup_proveedores->execute();
	print_r(json_encode($response));
}, $entidad . "_get_vindgroup_proveedores");

// =================== DELETE PARQUE ===================
$router->map('PUT', "$entidad/parque_eliminar/", function () {
	global $database, $INSTANCIA, $USUARIO;
	$id = $_REQUEST["id"];
	$bitacora = new VndOperationLog("PUT /parque_eliminar/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$validar = $database->has("TBL_CUSTOM_VINDGROUP_PROYECTOS", ["ID_PARQUE" => $id]);
	if ($validar) {
		$response["response"] = "existe";
	} else {
		$database->update("TBL_CUSTOM_VINDGROUP_PARQUES", ["ACTIVO" => 0], ["ID" => $id]);
		$response["response"] = "success";
	}
	print_r(json_encode($response));
}, $entidad . "_parque_eliminar");

// =================== GET ALL USUARIOS BY CLIENTE =================== 
$get_vindgroup_usuarios_cliente = new GetDBOperation("TBL_CUSTOM_VINDGROUP_CLIENTES_USUARIOS");
$get_vindgroup_usuarios_cliente->columns = "*";
$get_vindgroup_usuarios_cliente->where = ["ID_CLIENTE" => $_REQUEST["cliente"], "ACTIVO" => 1];
$router->map('GET', "$entidad/usuarios/cliente/", function () {
	global $get_vindgroup_usuarios_cliente, $INSTANCIA;
	$response = $get_vindgroup_usuarios_cliente->execute();
	print_r(json_encode($response));
}, $entidad . "_get_vindgroup_usuarios_cliente_");

// =================== GET DATOS USUARIO CLIENTE BY ID USUARIO =================== 
$get_vindgroup_usuarios_datos_by_id = new GetDBOperation("TBL_CUSTOM_VINDGROUP_CLIENTES_USUARIOS");
$get_vindgroup_usuarios_datos_by_id->columns = "*";
$get_vindgroup_usuarios_datos_by_id->where = ["ID" => $_REQUEST["id"], "ACTIVO" => 1];
$router->map('GET', "$entidad/usuarios/datos/id/", function () {
	global $get_vindgroup_usuarios_datos_by_id, $INSTANCIA;
	$response = $get_vindgroup_usuarios_datos_by_id->execute();
	print_r(json_encode($response));
}, $entidad . "_get_vindgroup_usuarios_datos_by_id_");

// =================== UPDATE DATOS USUARIO CLIENTE BY ID USUARIO =================== 
$router->map('PUT', "$entidad/update/usuario/", function () {
	global $database, $INSTANCIA, $USUARIO;
	$bitacora = new VndOperationLog("PUT /update/usuario/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$json = file_get_contents("php://input");
	$usuario = json_decode($json);
	$id_publico = $database->get("TBL_CUSTOM_VINDGROUP_CLIENTES_USUARIOS", "ID_USUARIO_PUBLICO", ["ID" => $usuario->ID]);
	$database->update(
		"TBL_CUSTOM_VINDGROUP_CLIENTES_USUARIOS",
		[
			"NOMBRE" => $usuario->NOMBRE,
			"APELLIDOS" => $usuario->APELLIDOS,
			"TELEFONO" => $usuario->TELEFONO,
			"EMAIL" => $usuario->EMAIL,
			"PUESTO" => $usuario->PUESTO,
			"ACTIVO" => 1,
		],
		[
			"ID_INSTANCIA" => $INSTANCIA,
			"ID" => $usuario->ID,
		]
	);
	$database->update(
		"TBL_WEBSITE_USUARIOS_PUBLICOS",
		[
			"NOMBRE" => $usuario->NOMBRE,
			"APELLIDOS" => $usuario->APELLIDOS,
			"TELEFONO" => $usuario->TELEFONO,
			"EMAIL" => $usuario->EMAIL,
			"ACTIVO" => 1,
		],
		[
			"ID_INSTANCIA" => $INSTANCIA,
			"ID" => $id_publico
		]
	);
	$response = ["response" => "success", "message" => "Datos actualizados correctamente", "data" => $id_publico];
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "No se registraron los datos", "error" => $database->error()[2]];
	}
	print_r(json_encode($response));
}, $entidad . "_update_usuario_cliente_");

// =================== INSERT USUARIO CLIENTE ===================
$router->map('POST', "$entidad/insert/usuario/cliente/", function () {
	global $database, $INSTANCIA, $USUARIO;
	$bitacora = new VndOperationLog("POST /insert/usuario/cliente/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$json = file_get_contents("php://input");
	$usuario = json_decode($json);
	$check_comprobacion = false;
	$check_comprobacion2 = false;
	$check = $usuario->CHECK;
	$comprobacion = $database->get("TBL_CUSTOM_VINDGROUP_CLIENTES_USUARIOS", "*", ["EMAIL" => $usuario->EMAIL]);
	
	if ($comprobacion) {
		// verificar si comprobacion esta activo 
		if ($comprobacion["ACTIVO"] == 1) {
			$check_comprobacion = true ;
		} 	
	}
	$comprobacion2 = $database->get("TBL_WEBSITE_USUARIOS_PUBLICOS", "*", ["EMAIL" => $usuario->EMAIL]);
		if ($comprobacion2) {
			// verificar si comprobacion esta activo 
			if ($comprobacion2["ACTIVO"] == 1) {
				$check_comprobacion2 = true ;
			} 
		}
	if ($comprobacion == false && $comprobacion2 == true){
		if($check){
			if(!$check_comprobacion2){
				$database->update(
					"TBL_WEBSITE_USUARIOS_PUBLICOS",
					[
						"ACTIVO" => 1,
					],
					[
						"ID_INSTANCIA" => $INSTANCIA,
						"EMAIL" => $usuario->EMAIL,
					]
				);
			}
			$database->insert(
					"TBL_CUSTOM_VINDGROUP_CLIENTES_USUARIOS",
					[
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_CLIENTE" => $usuario->ID_CLIENTE,
						"ID_USUARIO_PUBLICO" => $comprobacion2["ID"],
						"NOMBRE" => $usuario->NOMBRE,
						"APELLIDOS" => $usuario->APELLIDOS,
						"TELEFONO" => $usuario->TELEFONO,
						"EMAIL" => $usuario->EMAIL,
						"PUESTO" => $usuario->PUESTO,
						"ACTIVO" => 1,
					]
				);
				$response = ["response" => "success", "message" => "Usuario registrado correctamente"];
		}else{
			//agregar en el mensaje el email que se esta intentando registrar
			$response = ["response" => "warning", "message" => "El email ya tiene acceso al sitio web deseas vincularlo con el registro que acabas de crear?", "data" => $comprobacion2];
		}
	}else if ($comprobacion == true && $comprobacion2 == false){
			$database-> insert(
				"TBL_WEBSITE_USUARIOS_PUBLICOS",
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"NOMBRE" => $usuario->NOMBRE,
					"APELLIDOS" => $usuario->APELLIDOS,
					"TELEFONO" => $usuario->TELEFONO,
					"EMAIL" => $usuario->EMAIL,
					"ACTIVO" => 1,
				]
			);
			$id_publico = $database->id();
			if(!$check_comprobacion){
				$database->update(
					"TBL_CUSTOM_VINDGROUP_CLIENTES_USUARIOS",
					[
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_CLIENTE" => $usuario->ID_CLIENTE,
						"ID_USUARIO_PUBLICO" => $id_publico,
						"NOMBRE" => $usuario->NOMBRE,
						"APELLIDOS" => $usuario->APELLIDOS,
						"TELEFONO" => $usuario->TELEFONO,
						"EMAIL" => $usuario->EMAIL,
						"PUESTO" => $usuario->PUESTO,
						"ACTIVO" => 1,
					],
					[
						"ID_INSTANCIA" => $INSTANCIA,
						"EMAIL" => $usuario->EMAIL,
					]
				);
			}
				$response = ["response" => "success", "message" => "Usuario registrado correctamente"];
		
	}else if ($comprobacion == true && $comprobacion2 == true){
			if(!$check_comprobacion && !$check_comprobacion2){
				$database->update(
					"TBL_CUSTOM_VINDGROUP_CLIENTES_USUARIOS",
					[
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_CLIENTE" => $usuario->ID_CLIENTE,
						"ID_USUARIO_PUBLICO" => $comprobacion2["ID"],
						"NOMBRE" => $usuario->NOMBRE,
						"APELLIDOS" => $usuario->APELLIDOS,
						"TELEFONO" => $usuario->TELEFONO,
						"EMAIL" => $usuario->EMAIL,
						"PUESTO" => $usuario->PUESTO,
						"ACTIVO" => 1,
					],
					[
						"ID_INSTANCIA" => $INSTANCIA,
						"EMAIL" => $usuario->EMAIL,
					]
				);
				$database->update(
					"TBL_WEBSITE_USUARIOS_PUBLICOS",
					[
						"ID_INSTANCIA" => $INSTANCIA,
						"NOMBRE" => $usuario->NOMBRE,
						"APELLIDOS" => $usuario->APELLIDOS,
						"TELEFONO" => $usuario->TELEFONO,
						"EMAIL" => $usuario->EMAIL,
						"PASSWORD" => $database::raw ("DEFAULT"),
						"ACTIVO" => 1,
					],
					[
						"ID_INSTANCIA" => $INSTANCIA,
						"EMAIL" => $usuario->EMAIL,
					]
				);
				$response = ["response" => "success", "message" => "Usuario registrado correctamente"];
			}else if($check_comprobacion && !$check_comprobacion2){
				$database->update(
					"TBL_WEBSITE_USUARIOS_PUBLICOS",
					[
						"ID_INSTANCIA" => $INSTANCIA,
						"NOMBRE" => $usuario->NOMBRE,
						"APELLIDOS" => $usuario->APELLIDOS,
						"TELEFONO" => $usuario->TELEFONO,
						"EMAIL" => $usuario->EMAIL,
						"PASSWORD" => $database::raw ("DEFAULT"),
						"ACTIVO" => 1,
					],
					[
						"ID_INSTANCIA" => $INSTANCIA,
						"EMAIL" => $usuario->EMAIL,
					]
				);
				
				$response = ["response" => "success", "message" => "Usuario registrado correctamente2"];
			}else if(!$check_comprobacion && $check_comprobacion2){
$database->update(
					"TBL_CUSTOM_VINDGROUP_CLIENTES_USUARIOS",
					[
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_CLIENTE" => $usuario->ID_CLIENTE,
						"NOMBRE" => $usuario->NOMBRE,
						"APELLIDOS" => $usuario->APELLIDOS,
						"TELEFONO" => $usuario->TELEFONO,
						"EMAIL" => $usuario->EMAIL,
						"PUESTO" => $usuario->PUESTO,
						"ACTIVO" => 1,
					],
					[
						"ID_INSTANCIA" => $INSTANCIA,
						"EMAIL" => $usuario->EMAIL,
					]
				);
				$response = ["response" => "success", "message" => "Usuario registrado correctamente3"];
			}
			else{
				$response = ["response" => "error", "message" => "El usuario email ya existe"];
			}
	}else{
		$database->insert(
			"TBL_WEBSITE_USUARIOS_PUBLICOS",
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"NOMBRE" => $usuario->NOMBRE,
				"APELLIDOS" => $usuario->APELLIDOS,
				"TELEFONO" => $usuario->TELEFONO,
				"EMAIL" => $usuario->EMAIL,
				"ACTIVO" => 1,
			]
		);
		$id_publico = $database->id();
		$database->insert(
			"TBL_CUSTOM_VINDGROUP_CLIENTES_USUARIOS",
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_USUARIO_PUBLICO" => $id_publico,
				"ID_CLIENTE" => $usuario->ID_CLIENTE,
				"NOMBRE" => $usuario->NOMBRE,
				"APELLIDOS" => $usuario->APELLIDOS,
				"TELEFONO" => $usuario->TELEFONO,
				"EMAIL" => $usuario->EMAIL,
				"PUESTO" => $usuario->PUESTO,
				"ACTIVO" => 1,
			]
		);
		$response = ["response" => "success", "message" => "Usuario registrado correctamente"];
		if ($database->error()[1] > 0) {
			$response = ["response" => "error", "message" => "No se registraron los datos", "error" => $database->error()[2]];
		}
	}
	print_r(json_encode($response));
}, $entidad . "_insert_usuario_cliente_");

// =================== DELETE USUARIO CLIENTE =================== 
$delete_usuario_cliente = new UpdateDBOperation("TBL_CUSTOM_VINDGROUP_CLIENTES_USUARIOS", ["ACTIVO"], "ID");
$router->map('PUT', "$entidad/delete/usuario/", function () {
	global $delete_usuario_cliente, $INSTANCIA, $USUARIO;
	$bitacora = new VndOperationLog("PUT /delete/usuario/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$response = $delete_usuario_cliente->execute();
	print_r(json_encode($response));
}, $entidad . "_delete_usuario_cliente_");

// =================== GET ACTIVIDADES BY PROYECTO =================== 
$get_vindgroup_actividades_proyecto = new GetDBOperation("TBL_CUSTOM_VINDGROUP_ACTIVIDADES");
$get_vindgroup_actividades_proyecto->columns = ["TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID", "ACTIVIDAD", "FECHA", "ID_PROYECTO", "ID_AEROGENERADOR", "FECHA", "HORA_INICIO", "HORA_FIN", "NOMBRE", "COMENTARIOS"];
$get_vindgroup_actividades_proyecto->join = ["[><]TBL_CUSTOM_VINDGROUP_AEROGENERADORES" => ["ID_AEROGENERADOR" => "ID"]];
$get_vindgroup_actividades_proyecto->where = ["ID_PROYECTO" => $_REQUEST["id"], "TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ARCHIVADO" => 0, "TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ACTIVO" => 1, "TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ACTIVO" => 1, "FECHA" => $_REQUEST["fecha"], "HORA_INICIO[!]" => "00:00:00", "ORDER" => "HORA_INICIO"];
$router->map('GET', "$entidad/actividades_proy/", function () {
	global $get_vindgroup_actividades_proyecto, $database;
	$response = $get_vindgroup_actividades_proyecto->execute();
	if ($response["data"] == null) {
		$response["data"] = [];
		$response["last"] = "entro";
	}
	$horas = [];
	$horas_stand_by = $database->select("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS", ["ID", "CONCEPTO (ACTIVIDAD)", "HORA_INICIO", "HORA_FIN", "MOTIVO", "ID", "ACTIVO"],  ["ID_PROYECTO" => $_REQUEST["id"], "FECHA" => $_REQUEST["fecha"], "HORA_INICIO[!]" => "00:00:00", "ARCHIVADO" => 0, "ACTIVO" => 1]);
	$horas = array_merge($horas, $horas_stand_by);
	foreach ($horas as $key => $value) {
		$horas[$key]["NOMBRE"] = "Stand By";
		$horas[$key]["HORA_STAND"] = true;
	}
	foreach ($response['data'] as $key => $value) {
		$horas_stand_by = $database->select("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS", ["ID", "CONCEPTO (ACTIVIDAD)", "HORA_INICIO", "HORA_FIN", "MOTIVO", "ACTIVO"],  ["ID_ACTIVIDAD" => $value["ID"], "HORA_INICIO[!]" => "00:00:00", "ARCHIVADO" => 0]);
		//var_dump($database->last());
		foreach ($horas_stand_by as $key_stand_by => $value_stand_by) {
			$horas_stand_by[$key_stand_by]["NOMBRE"] = $value["NOMBRE"];
			$horas_stand_by[$key_stand_by]["HORA_STAND"] = true;
		}
		//$response['data'][$key]["HORA_FIN_COMPUESTA"]=['HORA_FIN'=>$value["HORA_FIN"]]; 

		$horas = array_merge($horas, $horas_stand_by);
	}
	$actividades_bitacora = $database->select("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_DIARIAS_BITACORA", ["ID", "ACTIVIDAD", "HORA_INICIO", "HORA_FIN", "COMENTARIOS"],  ["ID_PROYECTO" => $_REQUEST["id"], "FECHA" => $_REQUEST["fecha"], "HORA_INICIO[!]" => NULL, "HORA_INICIO[!]" => "00:00:00", "ACTIVO" => 1]);
	foreach ($actividades_bitacora as $key => $value) {
		$actividades_bitacora[$key]["NOMBRE"] = "";
	}
	$archivo_firma = $database->select("TBL_CUSTOM_VINDGROUP_REPORTES_FIRMA", ["ID", "ARCHIVADO", "ARCHIVO"],  ["ID_PROYECTO" => $_REQUEST["id"], "FECHA" => $_REQUEST["fecha"], "ARCHIVADO" => 0]);

	//$response["last"] = $database->last();
	$response['data'] = array_merge($response['data'], $actividades_bitacora);
	$response["data"] = array_merge($response["data"], $horas);
	$arreglo = $response['data'];
	usort($arreglo, function ($a, $b) {
		return strcmp($a["HORA_INICIO"], $b["HORA_INICIO"]);
	});
	$response["data"] = $arreglo;
	$response["firma"] = $archivo_firma;
	$response["num_actividades"] = count($arreglo);
	print_r(json_encode($response));
}, $entidad . "_get_vindgroup_actividades_proyecto");

// ================ GET ACTIVIDADES BY PROYECTO BY DATE RANGE  =================
$get_vindgroup_actividades_semanales_by_date_range = new GetDBOperation("TBL_CUSTOM_VINDGROUP_ACTIVIDADES");
$get_vindgroup_actividades_semanales_by_date_range->columns = ["TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID", "ACTIVIDAD", "FECHA", "ID_PROYECTO", "ID_AEROGENERADOR", "FECHA", "HORA_INICIO", "HORA_FIN", "NOMBRE", "COMENTARIOS"];
$get_vindgroup_actividades_semanales_by_date_range->join = ["[><]TBL_CUSTOM_VINDGROUP_AEROGENERADORES" => ["ID_AEROGENERADOR" => "ID"]];
$fecha_i = $_REQUEST["fi"];
$fecha_f = $_REQUEST["ff"];
$get_vindgroup_actividades_semanales_by_date_range->where = ["ID_PROYECTO" => $_REQUEST["id"], "TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ARCHIVADO" => 0, "TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ACTIVO" => 1, "TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ACTIVO" => 1, "FECHA[<>]" => [$fecha_i, $fecha_f], "HORA_INICIO[!]" => "00:00:00", "ORDER" => "HORA_INICIO"];
$router->map('GET', "$entidad/actividades_semanales_by_date_range/", function () {
	global $get_vindgroup_actividades_semanales_by_date_range, $database, $fecha_i, $fecha_f;
	$response = $get_vindgroup_actividades_semanales_by_date_range->execute();
	$horas = [];
	foreach ($response['data'] as $key => $value) {
		$horas_stand_by = $database->select("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS", ["CONCEPTO (ACTIVIDAD)", "HORA_INICIO", "HORA_FIN", "MOTIVO", "FECHA"],  ["ID_ACTIVIDAD" => $value["ID"], "HORA_INICIO[!]" => "00:00:00", "ARCHIVADO" => 0]);
		//var_dump($database->last());
		foreach ($horas_stand_by as $key_stand_by => $value_stand_by) {
			$horas_stand_by[$key_stand_by]["NOMBRE"] = $value["NOMBRE"];
			$horas_stand_by[$key_stand_by]["FECHA"] = $value["FECHA"];
			$horas_stand_by[$key_stand_by]["HORA_STAND"] = true;
			$horas_stand_by[$key_stand_by]["COMENTARIOS"] = "";
		}
		$horas = array_merge($horas, $horas_stand_by);
	}
	//HORAS POR PROYECTO
	$horas_stand_by_proyecto = $database->select("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS", ["CONCEPTO (ACTIVIDAD)", "HORA_INICIO", "HORA_FIN", "MOTIVO", "FECHA"], ["ID_PROYECTO" => $_REQUEST["id"], "HORA_INICIO[!]" => "00:00:00", "ARCHIVADO" => 0, "FECHA[<>]" => [$fecha_i, $fecha_f], "ACTIVO" => 1]);
	foreach ($horas_stand_by_proyecto as $key_stand_by => $value_stand_by) {
		$horas_stand_by_proyecto[$key_stand_by]["NOMBRE"] = "";
		$horas_stand_by_proyecto[$key_stand_by]["FECHA"] = $value_stand_by["FECHA"];
		$horas_stand_by_proyecto[$key_stand_by]["HORA_STAND"] = true;
		$horas_stand_by_proyecto[$key_stand_by]["COMENTARIOS"] = "";
	}
	$horas = array_merge($horas, $horas_stand_by_proyecto);
	//HORAS POR PROYECTO BITACORA
	$horas_stand_by_bitacora = $database->select("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_DIARIAS_BITACORA", ["ACTIVIDAD", "HORA_INICIO", "HORA_FIN", "FECHA", "COMENTARIOS"], ["ID_PROYECTO" => $_REQUEST["id"], "FECHA[<>]" => [$fecha_i, $fecha_f], "HORA_INICIO[!]" => NULL, "HORA_INICIO[!]" => "00:00:00", "ACTIVO" => 1]);
	foreach ($horas_stand_by_bitacora as $key_stand_by => $value_stand_by) {
		$horas_stand_by_bitacora[$key_stand_by]["NOMBRE"] = "";
		$horas_stand_by_bitacora[$key_stand_by]["HORA_INICIO"] = $value_stand_by["HORA_INICIO"];
		$horas_stand_by_bitacora[$key_stand_by]["HORA_STAND"] = "";
		$horas_stand_by_bitacora[$key_stand_by]["COMENTARIOS"] = "";
	}
	$horas = array_merge($horas, $horas_stand_by_bitacora);
	$reporte_semanal_firma = $database->select("TBL_CUSTOM_VINDGROUP_REPORTES_CHECK", ["CHECK"], ["ID_PROYECTO" => $_REQUEST["id"], "FECHA_INICIO" => $_REQUEST["fi"], "FECHA_FIN" => $_REQUEST["ff"]]);
	$response["data"] = array_merge($response["data"], $horas);
	if ($response["data"] == NULL) {
		$arreglo = $horas;
	} else {
		$arreglo = $response["data"];
	}
	usort($arreglo, function ($a, $b) {
		return strcmp($a["HORA_INICIO"], $b["HORA_INICIO"]);
	});
	$n_wtgs = $database->query("SELECT COUNT(DISTINCT NOMBRE) FROM TBL_CUSTOM_VINDGROUP_AEROGENERADORES INNER JOIN TBL_CUSTOM_VINDGROUP_ACTIVIDADES ON TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ID=TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID_AEROGENERADOR WHERE TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID_PROYECTO=" . $_REQUEST["id"] . " AND TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ARCHIVADO=0 AND TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ACTIVO=1  AND FECHA BETWEEN '$fecha_i' AND '$fecha_f' AND HORA_INICIO != '00:00:00'")->fetchAll()[0]['COUNT(DISTINCT NOMBRE)'];
	$response['NUMWTGS'] = $n_wtgs;
	$response["data"] = $arreglo;
	$response["firmasemanal"] = $reporte_semanal_firma;
	print_r(json_encode($response));
}, $entidad . "_get_vindgroup_actividades_semanales_by_date_range");



// =================== GET ALL MATERIALES IN PROYECTO =================== 
$get_vindgroup_materiales_in_project = new GetDBOperation("TBL_CUSTOM_VINDGROUP_MATERIALES");
$get_vindgroup_materiales_in_project->columns = "*";
$get_vindgroup_materiales_in_project->join = ["[><]TBL_CUSTOM_VINDGROUP_PROYECTO_MATERIALES" => ["ID" => "ID_MATERIAL"]];
$get_vindgroup_materiales_in_project->where = ["ID_PROYECTO" => $_REQUEST["proyecto"], "ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1];
$router->map('GET', "$entidad/materiales_in_project/", function () {
	global $get_vindgroup_materiales_in_project;
	$response = $get_vindgroup_materiales_in_project->execute();
	print_r(json_encode($response));
}, $entidad . "_get_vindgroup_materiales_in_project");

// =================== GET ALL MATERIALES NOT IN PROYECTO =================== 
$router->map('GET', "$entidad/materiales_not_in_project/", function () {

	global $database, $INSTANCIA;

	$response = [];
	$data = [];

	$where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1];
	$all_materiales = $database->select("TBL_CUSTOM_VINDGROUP_MATERIALES", "ID", $where);

	$where = ["ID_PROYECTO" => $_REQUEST["proyecto"], "ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1];
	$join = ["[><]TBL_CUSTOM_VINDGROUP_PROYECTO_MATERIALES" => ["ID" => "ID_MATERIAL"]];

	$materiales_in_project = $database->select("TBL_CUSTOM_VINDGROUP_MATERIALES", $join, "ID", $where);

	$materiales_not_in_project = array_diff($all_materiales, $materiales_in_project);
	$data = [];
	foreach ($materiales_not_in_project as $key => $value) {
		array_push($data, $database->select("TBL_CUSTOM_VINDGROUP_MATERIALES", "*", ["ID" => $value])[0]);
	}

	$response["response"] = "success";
	$response["data"] = $data;
	print_r(json_encode($response));
}, $entidad . "_materiales_not_in_project");

// =================== GET ALL TECNICOS IN PROYECTO =================== 
$get_vindgroup_tecnicos_in_project = new GetDBOperation("TBL_CUSTOM_VINDGROUP_TECNICOS");
$get_vindgroup_tecnicos_in_project->columns = ["ID", "ID_INSTANCIA", "NOMBRE", "ESPECIALIDAD", "PUESTO", "TELEFONO", "EMAIL", "ACTIVO", "TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS.SUPERVISOR", "TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS.TLIDER", "TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS.TACREDITADO", "TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS.ID_TECNICO"];
$get_vindgroup_tecnicos_in_project->join = ["[><]TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS" => ["ID" => "ID_TECNICO"]];
$get_vindgroup_tecnicos_in_project->where = ["ID_PROYECTO" => $_REQUEST["proyecto"], "ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1, "ARCHIVADO" => 0];
$router->map('GET', "$entidad/tecnicos_in_project/", function () {
	global $get_vindgroup_tecnicos_in_project;
	$response = $get_vindgroup_tecnicos_in_project->execute();
	$tecnicos = $response["data"];
	foreach ($tecnicos as $key => $tecnico) {
		$tecnicos[$key]["ID"] = $tecnico["ID"];
		$tecnicos[$key]["ID_INSTANCIA"] = $tecnico["ID_INSTANCIA"];
		$tecnicos[$key]["NOMBRE"] = $tecnico["NOMBRE"];
		$tecnicos[$key]["ESPECIALIDAD"] = $tecnico["ESPECIALIDAD"];
		$tecnicos[$key]["PUESTO"] = $tecnico["PUESTO"];
		$tecnicos[$key]["TELEFONO"] = $tecnico["TELEFONO"];
		$tecnicos[$key]["EMAIL"] = $tecnico["EMAIL"];
		$tecnicos[$key]["ACTIVO"] = $tecnico["ACTIVO"];
		$tecnicos[$key]["SUPERVISOR"] = ['SUPERVISOR' => $tecnico["SUPERVISOR"], 'ID_TECNICO' => $tecnico["ID"]];
		$tecnicos[$key]["TLIDER"] = ['TLIDER' => $tecnico["TLIDER"], 'ID_TECNICO' => $tecnico["ID"]];
		$tecnicos[$key]["TACREDITADO"] = ['TACREDITADO' => $tecnico["TACREDITADO"], 'ID_TECNICO' => $tecnico["ID"]];
	}
	$response["data"]  = $tecnicos;
	print_r(json_encode($response));
}, $entidad . "_get_vindgroup_tecnicos_in_project");

// =================== GET ALL TECNICOS IN PROYECTO PRUEBA 1 =================== 
$get_vindgroup_tecnicos_in_project_actividad_dia = new GetDBOperation("TBL_CUSTOM_VINDGROUP_TECNICOS");
$get_vindgroup_tecnicos_in_project_actividad_dia->columns = ["TBL_CUSTOM_VINDGROUP_TECNICOS.ID", "NOMBRE", "ACTIVO", "TBL_CUSTOM_VINDGROUP_PROYECTO_DIAS_TECNICOS.DISPONIBLE", "TBL_CUSTOM_VINDGROUP_PROYECTO_DIAS_TECNICOS.ARCHIVADO", "TBL_CUSTOM_VINDGROUP_PROYECTO_DIAS_TECNICOS.ID_TECNICO"];
$get_vindgroup_tecnicos_in_project_actividad_dia->join = ["[><]TBL_CUSTOM_VINDGROUP_PROYECTO_DIAS_TECNICOS" => ["ID" => "ID_TECNICO"]];
$get_vindgroup_tecnicos_in_project_actividad_dia->where = ["ID_PROYECTO" => $_REQUEST["proyecto"], "ACTIVO" => 1, "ARCHIVADO" => 0, "DISPONIBLE" => 0, "FECHA" => $_REQUEST["fecha"]];
$router->map('GET', "$entidad/tecnicos_in_project_con_actividad_dia/", function () {
	global $get_vindgroup_tecnicos_in_project_actividad_dia;
	$response = $get_vindgroup_tecnicos_in_project_actividad_dia->execute();
	$tecnicos = $response["data"];
	foreach ($tecnicos as $key => $tecnico) {
		$tecnicos[$key]["ID"] = $tecnico["ID"];
		$tecnicos[$key]["NOMBRE"] = $tecnico["NOMBRE"];
		$tecnicos[$key]["ACTIVO"] = $tecnico["ACTIVO"];
		$tecnicos[$key]["SUPERVISOR"] = ['DISPONIBLE' => $tecnico["DISPONIBLE"], 'ID_TECNICO' => $tecnico["ID"]];
	}
	$response["data"]  = $tecnicos;
	print_r(json_encode($response));
}, $entidad . "_get_vindgroup_tecnicos_in_project_con_actividad_dia");

// =================== GET ALL TECNICOS IN PROYECTO PRUEBA 2=================== 

$router->map('GET', "$entidad/tecnicos_in_project_con_actividad_dia2/", function () {
	global $database;
	$tecnicos = $database->select("TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS", ["ID_TECNICO"], ["ID_PROYECTO" => $_REQUEST["proyecto"], "ARCHIVADO" => 0]);
	foreach ($tecnicos as $key => $tec) {
		$actividad = $database->has("TBL_CUSTOM_VINDGROUP_PROYECTO_DIAS_TECNICOS", ["ID_PROYECTO" => $_REQUEST["proyecto"], "FECHA" => $_REQUEST["fecha"], "ID_TECNICO" => $tec, "DISPONIBLE" => 0]);
		$tecnicos[$key]["FECHA"] = $_REQUEST["fecha"];
		if ($actividad) {
			$tecnicos[$key]["ACTIVO"] = 0;
		} else {
			$tecnicos[$key]["ACTIVO"] = 1;
		}
		$infotec = $database->select("TBL_CUSTOM_VINDGROUP_TECNICOS", ["NOMBRE", "ID", "ESPECIALIDAD", "TELEFONO"], ["ID" => $tec]);
		foreach ($infotec as $key1 => $info) {
			$tecnicos[$key]["NOMBRE"] = $info["NOMBRE"];
			$tecnicos[$key]["ID"] = $info["ID"];
			$tecnicos[$key]["ESPECIALIDAD"] = $info["ESPECIALIDAD"];
			$tecnicos[$key]["TELEFONO"] = $info["TELEFONO"];
		}
	}
	$response["data"]  = $tecnicos;
	print_r(json_encode($response));
}, $entidad . "_get_vindgroup_tecnicos_in_project_con_actividad_dia2");

// =================== GET ALL TECNICOS IN PROYECTO PRUEBA 2=================== 

$router->map('POST', "$entidad/change_tecnico_status/", function () {
	global $database;
	$situacion = $database->has("TBL_CUSTOM_VINDGROUP_PROYECTO_DIAS_TECNICOS", ["ID_PROYECTO" => $_REQUEST["proyecto"], "FECHA" => $_REQUEST["fecha"], "ID_TECNICO" => $_REQUEST["tecnico"]]);
	if ($situacion) {
		$disponible = $database->get("TBL_CUSTOM_VINDGROUP_PROYECTO_DIAS_TECNICOS", ["DISPONIBLE"], ["ID_PROYECTO" => $_REQUEST["proyecto"], "FECHA" => $_REQUEST["fecha"], "ID_TECNICO" => $_REQUEST["tecnico"]]);
		if ($disponible["DISPONIBLE"] == 0) {
			$tecnico_actividad = $database->update("TBL_CUSTOM_VINDGROUP_PROYECTO_DIAS_TECNICOS", ["DISPONIBLE" => 1], ["ID_PROYECTO" => $_REQUEST["proyecto"], "FECHA" => $_REQUEST["fecha"], "ID_TECNICO" => $_REQUEST["tecnico"]]);
		} else if ($disponible["DISPONIBLE"] == 1) {
			$tecnico_actividad = $database->update("TBL_CUSTOM_VINDGROUP_PROYECTO_DIAS_TECNICOS", ["DISPONIBLE" => 0], ["ID_PROYECTO" => $_REQUEST["proyecto"], "FECHA" => $_REQUEST["fecha"], "ID_TECNICO" => $_REQUEST["tecnico"]]);
		}
	} else {
		$tecnico_actividad = $database->insert("TBL_CUSTOM_VINDGROUP_PROYECTO_DIAS_TECNICOS", ["ID_PROYECTO" => $_REQUEST["proyecto"], "FECHA" => $_REQUEST["fecha"], "ID_TECNICO" => $_REQUEST["tecnico"]]);
	}
	// $tecnico_ingreso = $database->insert("TBL_CUSTOM_VINDGROUP_PROYECTO_DIAS_TECNICOS", ["ID_PROYECTO"=>$_REQUEST["proyecto"], "FECHA"=>$_REQUEST["fecha"], "ID_TECNICO"=>$_REQUEST["tecnico"]]);
	$response["DISPONIBLE"] = $disponible;
	$response["NUEVA ACTIVIDAD TECNICO"] = $tecnico_actividad;
	$response["SITUACION"]  = $situacion;
	print_r(json_encode($response));
}, $entidad . "_change_tecnico_status");



// =================== GET ALL TECNICOS IN PROYECTO ACTIVIDADES POR DIA=================== 
$get_vindgroup_tecnicos_actividades_dias = new GetDBOperation("TBL_CUSTOM_VIND-PROYECTO_DIAS_TECNICOS");
$get_vindgroup_tecnicos_actividades_dias->columns = ["ID"];
$get_vindgroup_tecnicos_actividades_dias->where = ["ID_PROYECTO" => $_REQUEST["proyecto"], "DISPONIBLE" => 0, "ARCHIVADO" => 0, "ID_TECNICO" => $_REQUEST["tecnico"], "FECHA" => $_REQUEST["fecha"]];
$router->map('GET', "$entidad/tecnicos_con_actividades/", function () {
	global $get_vindgroup_tecnicos_actividades_dias, $database;
	$response = $get_vindgroup_tecnicos_actividades_dias->execute();
	$actividades = $response["data"];
	$response["last"] = $database->last();
	$response["data"]  = $actividades;
	print_r(json_encode($response));
}, $entidad . "_get_vindgroup_tecnicos_con_actividades");

// =================== GET ALL TECNICOS NOT IN PROYECTO =================== 
$router->map('GET', "$entidad/tecnicos_not_in_project/", function () {

	global $database, $INSTANCIA;

	$response = [];
	$data = [];

	$where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1];
	$all_tecnicos = $database->select("TBL_CUSTOM_VINDGROUP_TECNICOS", "ID", $where);

	$where = ["ID_PROYECTO" => $_REQUEST["proyecto"], "ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1, "ARCHIVADO" => 0];
	$join = ["[><]TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS" => ["ID" => "ID_TECNICO"]];

	$tecnicos_in_project = $database->select("TBL_CUSTOM_VINDGROUP_TECNICOS", $join, "ID", $where);

	$tecnicos_not_in_project = array_diff($all_tecnicos, $tecnicos_in_project);
	$data = [];
	foreach ($tecnicos_not_in_project as $key => $value) {
		array_push($data, $database->select("TBL_CUSTOM_VINDGROUP_TECNICOS", "*", ["ID" => $value])[0]);
	}

	$response["response"] = "success";
	$response["data"] = $data;
	print_r(json_encode($response));
}, $entidad . "_tecnicos_not_in_project");

// =================== GET ALL CATEGORIAS =================== 
$router->map('GET', "$entidad/categorias/", function () {

	global $database, $INSTANCIA;

	$response = [];
	$data = [];

	$all_categorias = $database->select("TBL_CUSTOM_VINDGROUP_SERVICIOS", "CATEGORIA");
	$categorias = [];
	foreach ($all_categorias as $key => $value) {
		if (!in_array($value, $categorias)) {
			array_push($categorias, $value);
		}
	}

	$response["response"] = "success";
	$response["data"] = $categorias;
	print_r(json_encode($response));
}, $entidad . "_categorias");

// =================== GET ALL ACTIVIDADES BY PROYECTO =================== 
$get_vindgroup_actividades_in_project = new GetDBOperation("TBL_CUSTOM_VINDGROUP_ACTIVIDADES");
$get_vindgroup_actividades_in_project->columns = ["TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID", "TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID_INSTANCIA", "ID_PROYECTO", "ID_TECNICO", "TBL_CUSTOM_VINDGROUP_TECNICOS.NOMBRE (TECNICO)", "TBL_CUSTOM_VINDGROUP_AEROGENERADORES.NOMBRE (WTG)", "ACTIVIDAD", "FECHA", "HORA_INICIO", "HORA_FIN", "DISPONIBLE" => Medoo\Medoo::raw("CASE WHEN (HORA_INICIO <= '" . date("H:i:s") . "') THEN '1' else '0' END"), "FINALIZADA_EN_TIEMPO", "HORA_INICIO_REAL", "HORA_FIN_REAL", "COMENTARIOS"];

$get_vindgroup_actividades_in_project->join = ["[><]TBL_CUSTOM_VINDGROUP_TECNICOS" => ["ID_TECNICO" => "ID"], "[><]TBL_CUSTOM_VINDGROUP_AEROGENERADORES" => ["ID_AEROGENERADOR" => "ID"]];
$get_vindgroup_actividades_in_project->where = ["TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ACTIVO" => 1, "ID_PROYECTO" => $_REQUEST["proyecto"]];
$router->map('GET', "$entidad/actividades_in_project/", function () {
	global $get_vindgroup_actividades_in_project;
	$response = $get_vindgroup_actividades_in_project->execute();
	print_r(json_encode($response));
}, $entidad . "_get_vindgroup_actividades_in_project");


// =================== GET ALL ACTIVIDADES BY PROYECTO para reporte =================== 
$get_vindgroup_actividades_in_project_reporte = new GetDBOperation("TBL_CUSTOM_VINDGROUP_ACTIVIDADES");
$get_vindgroup_actividades_in_project_reporte->columns = [
	"ACTIVIDAD (title)",
	"TBL_CUSTOM_VINDGROUP_AEROGENERADORES.NOMBRE (WTG)", "TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID_TECNICO (TECNICO)", "TBL_CUSTOM_VINDGROUP_ACTIVIDADES.COMENTARIOS (comentarios)", "TBL_CUSTOM_VINDGROUP_ACTIVIDADES.HORA_INICIO", "TBL_CUSTOM_VINDGROUP_ACTIVIDADES.HORA_FIN",
	"start" => Medoo\Medoo::raw("concat(<TBL_CUSTOM_VINDGROUP_ACTIVIDADES.FECHA>, 'T', <HORA_INICIO>)"),
	"end" => Medoo\Medoo::raw("CONCAT(<TBL_CUSTOM_VINDGROUP_ACTIVIDADES.FECHA>, 'T', <HORA_FIN>)"),
	"className" => Medoo\Medoo::raw("CASE WHEN (FINALIZADA_EN_TIEMPO = 'T') THEN 'fc-event-success' else 'fc-event-danger' END"),
	"description" => Medoo\Medoo::raw("CONCAT('Nombre WTG: ',<TBL_CUSTOM_VINDGROUP_AEROGENERADORES.NOMBRE>)")
];

$get_vindgroup_actividades_in_project_reporte->join = ["[><]TBL_CUSTOM_VINDGROUP_PROYECTOS" => ["ID_PROYECTO" => "ID"], "[><]TBL_CUSTOM_VINDGROUP_AEROGENERADORES" => ["ID_AEROGENERADOR" => "ID"]];
$get_vindgroup_actividades_in_project_reporte->where = [
	"ID_PROYECTO" => $_REQUEST["id"],
	"TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ARCHIVADO" => 0, "ORDER" => ["TBL_CUSTOM_VINDGROUP_ACTIVIDADES.FECHA" => "ASC", "HORA_INICIO" => "ASC"]
];
$router->map('GET', "$entidad/actividades_in_project/reporte/", function () {
	global $get_vindgroup_actividades_in_project_reporte, $database;
	$response = $get_vindgroup_actividades_in_project_reporte->execute();
	print_r(json_encode($response));
}, $entidad . "get_vindgroup_actividades_in_project_reporte");

// =================== GET ALL AEROGENERADORES BY PROYECTO =================== 
$get_vindgroup_wtgs_in_project = new GetDBOperation("TBL_CUSTOM_VINDGROUP_AEROGENERADORES");
$get_vindgroup_wtgs_in_project->columns = ["TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ID", "TBL_CUSTOM_VINDGROUP_AEROGENERADORES.NOMBRE", "TBL_CUSTOM_VINDGROUP_PROYECTOS.CONTRATISTA", "TBL_CUSTOM_VINDGROUP_PROYECTOS.FABRICANTE", "TBL_CUSTOM_VINDGROUP_AEROGENERADORES.NUMERO_SERIE"];
$get_vindgroup_wtgs_in_project->join = ["[><]TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES" => ["ID" => "ID_AEROGENERADOR"], "[><]TBL_CUSTOM_VINDGROUP_PROYECTOS" => ["TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES.ID_PROYECTO" => "ID"]];
$get_vindgroup_wtgs_in_project->where = Medoo\Medoo::raw("WHERE TBL_CUSTOM_VINDGROUP_PROYECTOS.ID = " . $_REQUEST["proyecto"] . " AND TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ID_INSTANCIA = " . $INSTANCIA . " AND TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ACTIVO = 1 AND TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ID IN (SELECT DISTINCT ID_AEROGENERADOR FROM TBL_CUSTOM_VINDGROUP_ACTIVIDADES WHERE ID_PROYECTO = " . $_REQUEST["proyecto"] . " AND FECHA IS NOT NULL AND ACTIVO = 1 AND ARCHIVADO = 0)");
$router->map('GET', "$entidad/wtgs_in_project/", function () {
	global $get_vindgroup_wtgs_in_project, $database, $INSTANCIA;
	$response = $get_vindgroup_wtgs_in_project->execute();
	//$response["last"] = $database -> last();
	foreach ($response["data"] as $key => $value) {
		$aeros_activ_total = $database->count(
			"TBL_CUSTOM_VINDGROUP_ACTIVIDADES",
			["TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1, "TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID_AEROGENERADOR" => $value["ID"], "ARCHIVADO" => 0]
		);

		$aeros_activ_completas = $database->get(
			"TBL_CUSTOM_VINDGROUP_ACTIVIDADES",
			["[><]TBL_CUSTOM_VINDGROUP_REPORTES_FIRMA" => ["FECHA", "ID_PROYECTO"]],
			["completas" => Medoo\Medoo::raw("COUNT(DISTINCT <TBL_CUSTOM_VINDGROUP_ACTIVIDADES.FECHA>, <TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ACTIVIDAD>)")],
			["TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1, "TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID_AEROGENERADOR" => $value["ID"], "HORA_INICIO[!]" => "00:00:00", "ARCHIVADO" => 0]
		);

		$valor123 = $aeros_activ_completas["completas"] * 100 / $aeros_activ_total;
		$response["data"][$key]["progreso"] = round(floatval($valor123), 2);
		$aux = ($database->count("TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES", ["[><]TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES" => ["ID" => "ID_PREGUNTA"]], "*", ["AND" => ["ID_AEROGENERADOR" => $value["ID"], "TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0, "ID_PROYECTO" => $_REQUEST["proyecto"]]]));
		if ($aux == 0) {
			$response["data"][$key]["progreso_a"] = 0;
		} else {
			$valor123 = ($database->count("TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES", ["[><]TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES" => ["ID" => "ID_PREGUNTA"]], "*", ["AND" => ["ID_AEROGENERADOR" => $value["ID"], "TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0, "ID_PROYECTO" => $_REQUEST["proyecto"]]])) * 100 / $database->count("TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES", ["AND" => ["ID_AEROGENERADOR" => $value["ID"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0, "ID_PROYECTO" => $_REQUEST["proyecto"]]]);
			$response["data"][$key]["progreso_a"] = round(floatval($valor123), 2);
		}
		
		$revisionCoord = $database->has(
			"TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES",
			["ID_AEROGENERADOR" => $value["ID"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0, "ID_PROYECTO" => $_REQUEST["proyecto"], "REVISION_COORDINACION" => 1]
		);
		
		$revisionCoord = $revisionCoord ? 1 : 0;
		$response["data"][$key]["revisionCoordinacion"] = $revisionCoord;

		$revisionCalidad = $database->has(
			"TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES",
			["ID_AEROGENERADOR" => $value["ID"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0, "ID_PROYECTO" => $_REQUEST["proyecto"], "REVISION_CALIDAD" => 1]
		);

		$revisionCalidad = $revisionCalidad ? 1 : 0;
		$response["data"][$key]["revisionCalidad"] = $revisionCalidad;

		$response["data"][$key]["last"] = $database->last();
	}
	print_r(json_encode($response));
}, $entidad . "_get_vindgroup_wtgs_in_project");

// =================== GET ACTIVIDAD BY ID =================== 
$get_vindgroup_actividad = new GetDBOperation("TBL_CUSTOM_VINDGROUP_ACTIVIDADES");
$get_vindgroup_actividad->columns = "*";
$get_vindgroup_actividad->where = ["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1];
$router->map('GET', "$entidad/actividad/", function () {
	global $get_vindgroup_actividad;
	$response = $get_vindgroup_actividad->execute();
	print_r(json_encode($response));
}, $entidad . "_get_vindgroup_actividad");

// =================== GET CLIENTE BY ID =================== 
$get_vindgroup_cliente = new GetDBOperation("TBL_CUSTOM_VINDGROUP_CLIENTES");
$get_vindgroup_cliente->columns = "*";
$get_vindgroup_cliente->where = ["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1];
$router->map('GET', "$entidad/cliente/", function () {
	global $get_vindgroup_cliente;
	$response = $get_vindgroup_cliente->execute();
	print_r(json_encode($response));
}, $entidad . "_get_vindgroup_cliente");

// =================== GET MATERIAL BY ID =================== 
$get_vindgroup_material = new GetDBOperation("TBL_CUSTOM_VINDGROUP_MATERIALES");
$get_vindgroup_material->columns = "*";
$get_vindgroup_material->where = ["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1];
$router->map('GET', "$entidad/material/", function () {
	global $get_vindgroup_material;
	$response = $get_vindgroup_material->execute();
	print_r(json_encode($response));
}, $entidad . "_get_vindgroup_material");

// =================== GET TECNICO BY ID =================== 
$get_vindgroup_tecnico = new GetDBOperation("TBL_CUSTOM_VINDGROUP_TECNICOS");
$get_vindgroup_tecnico->columns = "*";
$get_vindgroup_tecnico->where = ["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1];
$router->map('GET', "$entidad/tecnico/", function () {
	global $get_vindgroup_tecnico;
	$response = $get_vindgroup_tecnico->execute();
	print_r(json_encode($response));
}, $entidad . "_get_vindgroup_tecnico");

// =================== GET PROYECTO BY ID =================== 
$get_vindgroup_proyecto = new GetDBOperation("TBL_CUSTOM_VINDGROUP_PROYECTOS");
$get_vindgroup_proyecto->columns = ["TBL_CUSTOM_VINDGROUP_PROYECTOS.ID", "TBL_CUSTOM_VINDGROUP_PROYECTOS.NOMBRE", "TBL_CUSTOM_VINDGROUP_PROYECTOS.CODIGO", "TBL_CUSTOM_VINDGROUP_CLIENTES.NOMBRE_CONTACTO (CLIENTE)", "ID_CLIENTE", "AEROGENERADORES[Int]", "TBL_CUSTOM_VINDGROUP_PARQUES.PARQUE", "ID_PARQUE", "TBL_CUSTOM_VINDGROUP_SERVICIOS.NOMBRE (SERVICIO)", "ID_SERVICIO", "TBL_CUSTOM_VINDGROUP_SERVICIOS.ACRONIMO (ACROM_SERVICIO)", "TBL_CUSTOM_VINDGROUP_PARQUES.ACRONIMO (ACROM_PARQUE)", "FECHA_INICIO", "FECHA_FIN", "WTGS", "TBL_CUSTOM_VINDGROUP_PROYECTOS.STATUS", "ENCARGADO_NOMBRE", "ENCARGADO_TELEFONO", "ENCARGADO_CORREO", "ENCARGADO_PUESTO", "ETAPA", "CATEGORIA", "TECNICO_NOMBRE", "TECNICO_CORREO", "TECNICO_TELEFONO", "TBL_CUSTOM_VINDGROUP_PROYECTOS.FABRICANTE", "CONTRATISTA", "TBL_CUSTOM_VINDGROUP_PARQUES.UBICACION", "SUPERVISOR_NOMBRE"];
$get_vindgroup_proyecto->join = ["[><]TBL_CUSTOM_VINDGROUP_CLIENTES" => ["ID_CLIENTE" => "ID"], "[><]TBL_CUSTOM_VINDGROUP_PARQUES" => ["ID_PARQUE" => "ID"], "[>]TBL_CUSTOM_VINDGROUP_SERVICIOS" => ["ID_SERVICIO" => "ID"]];
$get_vindgroup_proyecto->where = ["TBL_CUSTOM_VINDGROUP_PROYECTOS.ID" => $_REQUEST["id"], "TBL_CUSTOM_VINDGROUP_PROYECTOS.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_VINDGROUP_PROYECTOS.ACTIVO" => 1];
$router->map('GET', "$entidad/proyecto/", function () {
	global $get_vindgroup_proyecto, $database;
	$response = $get_vindgroup_proyecto->execute();
	$n_tecnicos = $database->count("TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS", ["[><]TBL_CUSTOM_VINDGROUP_TECNICOS" => ["ID_TECNICO" => "ID"]], "ID_TECNICO", ["ID_PROYECTO" => $_REQUEST["id"], "ARCHIVADO" => 0, "TBL_CUSTOM_VINDGROUP_TECNICOS.ACTIVO" => 1]);
	$tecnicos = $database->select("TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS", ["[><]TBL_CUSTOM_VINDGROUP_TECNICOS" => ["ID_TECNICO" => "ID"]], "NOMBRE", ["ID_PROYECTO" => $_REQUEST["id"], "ARCHIVADO" => 0, "TBL_CUSTOM_VINDGROUP_TECNICOS.ACTIVO" => 1]);
	$tsupervisor = $database->get("TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS", ["[><]TBL_CUSTOM_VINDGROUP_TECNICOS" => ["ID_TECNICO" => "ID"]], "*", ["ID_PROYECTO" => $_REQUEST["id"], "TLIDER" => 1]);
	$tacreditado = $database->get("TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS", ["[><]TBL_CUSTOM_VINDGROUP_TECNICOS" => ["ID_TECNICO" => "ID"]], "*", ["ID_PROYECTO" => $_REQUEST["id"], "TLIDER" => 1]);
	$tlider = $database->get("TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS", ["[><]TBL_CUSTOM_VINDGROUP_TECNICOS" => ["ID_TECNICO" => "ID"]], "*", ["ID_PROYECTO" => $_REQUEST["id"], "TLIDER" => 1]);
	$id_parquenum = $database->get("TBL_CUSTOM_VINDGROUP_PROYECTOS", ["TBL_CUSTOM_VINDGROUP_PROYECTOS.ID_PARQUE"], ["ID" => $_REQUEST["id"]]);
	$contratista = '';
	if($response["data"][0]["CONTRATISTA"] == 'Vind Group'){
		$contratista = 'Vindgroup';
	}else {
		$contratista = $response["data"][0]["CONTRATISTA"];
	}
	$logo = $database->get("TBL_CUSTOM_VINDGROUP_EMPRESAS", ["LOGO"], ["NOMBRE" => $contratista]);

	$response["ID_PARQUE"] = $id_parquenum;
	$response["TECNICOS_N"] = $tecnicos;
	$response['TECNICOS'] = $n_tecnicos;
	$response['SUPERVISOR'] = $tsupervisor;
	$response['ACREDITADO'] = $tacreditado;
	$response['LIDER'] = $tlider;
	$response['LOGO'] = $logo['LOGO'];
	print_r(json_encode($response));
}, $entidad . "_get_vindgroup_proyecto");

// =================== GET FABRICANTE BY PARQUE ===================
$get_vindgroup_fabricante = new GetByDBOperation("TBL_CUSTOM_VINDGROUP_PARQUES");
$get_vindgroup_fabricante->columns = ["FABRICANTE", "ESTADO"];
$get_vindgroup_fabricante->where = ["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1];
$router->map('GET', "$entidad/fabricante/", function () {
	global $get_vindgroup_fabricante;
	$response = $get_vindgroup_fabricante->execute();
	print_r(json_encode($response));
}, $entidad . "_get_vindgroup_fabricante");

// =================== GET SERVICIO BY ID =================== 
$get_vindgroup_servicio = new GetDBOperation("TBL_CUSTOM_VINDGROUP_SERVICIOS");
$get_vindgroup_servicio->columns = "*";
$get_vindgroup_servicio->where = ["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1];
$router->map('GET', "$entidad/servicio/", function () {
	global $get_vindgroup_servicio;
	$response = $get_vindgroup_servicio->execute();
	print_r(json_encode($response));
}, $entidad . "_get_vindgroup_servicio");

// =================== GET PARQUE BY ID =================== 
$get_vindgroup_parque = new GetDBOperation("TBL_CUSTOM_VINDGROUP_PARQUES");
$get_vindgroup_parque->columns = "*";
$get_vindgroup_parque->where = ["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1];
$router->map('GET', "$entidad/parque/", function () {
	global $get_vindgroup_parque;
	$response = $get_vindgroup_parque->execute();
	print_r(json_encode($response));
}, $entidad . "_get_vindgroup_parque");

// =================== GET ALL AEROGENERADORES =================== 
$get_vindgroup_aerogeneradores = new GetDBOperation("TBL_CUSTOM_VINDGROUP_AEROGENERADORES");
$get_vindgroup_aerogeneradores->columns = ["TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ID", "TBL_CUSTOM_VINDGROUP_AEROGENERADORES.NOMBRE", "TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ID_PARQUE", "TBL_CUSTOM_VINDGROUP_AEROGENERADORES.FABRICANTE", "TBL_CUSTOM_VINDGROUP_AEROGENERADORES.CONTRATISTA", "TBL_CUSTOM_VINDGROUP_AEROGENERADORES.UBICACION", "USUARIOS_ELEVADOR", "TBL_CUSTOM_VINDGROUP_PARQUES.PARQUE", "NUMERO_SERIE", "TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ULTIMA_INSPECCION", "PROXIMA_INSPECCION"];
$get_vindgroup_aerogeneradores->join = ["[><]TBL_CUSTOM_VINDGROUP_PARQUES" => ["ID_PARQUE" => "ID"]];
$router->map('GET', "$entidad/aerogeneradores/", function () {
	global $get_vindgroup_aerogeneradores;
	$response = $get_vindgroup_aerogeneradores->execute();
	print_r(json_encode($response));
}, $entidad . "_get_vindgroup_aerogeneradores");

// =================== GET AEROGENERADOR BY ID =================== 
$get_vindgroup_wtg = new GetDBOperation("TBL_CUSTOM_VINDGROUP_AEROGENERADORES");
$get_vindgroup_wtg->columns = "*";
$get_vindgroup_wtg->where = ["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1];
$router->map('GET', "$entidad/wtg/", function () {
	global $get_vindgroup_wtg, $database;
	$response = $get_vindgroup_wtg->execute();
	$response["last"] = $database->last();
	print_r(json_encode($response));
}, $entidad . "_get_vindgroup_wtg");

// =================== GET ALL ACTIVIDADES BY WTG =================== 
$router->map('GET', "$entidad/actividades_wtg/", function () {
	global $database, $INSTANCIA;
	$response = [];
	$data = [];

	$validadas = isset($_REQUEST["validadas"]);
	$tabla = "TBL_CUSTOM_VINDGROUP_ACTIVIDADES.";
	$join = ["[><]TBL_CUSTOM_VINDGROUP_REPORTES_FIRMA" => ["FECHA", "ID_PROYECTO"]];

	$where = [$tabla . "ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1, $tabla . "ID_AEROGENERADOR" => $_REQUEST["wtg"], "ORDER" => "ORDEN", "ARCHIVADO" => 0];
	if ($_REQUEST["filtro"] == "todos") {
		$where_filtro = "";
	}
	if ($_REQUEST["filtro"] == "contestadas") {
		$where_filtro = ["HORA_INICIO[!]" => "00:00:00"];
		$where = array_merge($where, $where_filtro);
	}
	if ($_REQUEST["filtro"] == "faltantes") {
		$where_filtro = ["HORA_INICIO" => "00:00:00"];
		$where = array_merge($where, $where_filtro);
	}
	if ($_REQUEST["filtro"] == "evidencia") {
		$where_filtro = "";
	}

	$columns = [$tabla . "ID", "ACTIVIDAD", $tabla . "FECHA", "HORA_INICIO", "HORA_FIN", "FINALIZADA_EN_TIEMPO", "HORA_INICIO_REAL", "HORA_FIN_REAL", "COMENTARIOS", "APROBADA_VND[Int]", "COMENTARIOS_PARA_TECNICO", "APROBADA_CLIENTE[Int]", "COMENTARIOS_DE_CLIENTE"];

	if ($validadas) {
		//si hay mas de una firma pueden existir duplicados
		$actividades_prev = $database->select("TBL_CUSTOM_VINDGROUP_ACTIVIDADES", $join, $columns, $where);
		//remover duplicados
		$actividades = [];
		foreach ($actividades_prev as $key => $actividad) {
			$clave = $actividad["FECHA"] . "-" . $actividad["ACTIVIDAD"];
			$actividades_prev[$key]["CLAVE_DUPLI"] = $clave;
			if (!in_array($clave, array_column($actividades, "CLAVE_DUPLI"))) {
				array_push($actividades, $actividades_prev[$key]);
			}
		}
	} else {
		$actividades = $database->select("TBL_CUSTOM_VINDGROUP_ACTIVIDADES", $columns, $where);
	}

	foreach ($actividades as $key => $value) {
		$evidencias = $database->select("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_EVIDENCIAS", ["EVIDENCIA"], ["ID_ACTIVIDAD" => $value["ID"]]);
		$actividades[$key]["EVIDENCIAS"] = $evidencias;
		$horas = $database->select("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS", "*", ["ID_ACTIVIDAD" => $value["ID"]]);
		$actividades[$key]["HORAS_STAND_BY"] = $horas;
		$actividades[$key]["last"] = $database->last();
		//remover clave usada para duplicados
		if ($validadas) unset($actividades[$key]["CLAVE_DUPLI"]);
	}

	$response["response"] = "success";
	$response["data"] = $actividades;
	print_r(json_encode($response));
}, $entidad . "_get_vindgroup_actividades_wtg");

// =================== PATCH ACTIVIDADES BY ID =================== 
$update_vindgroup_aerogenerador_actividad = new UpdateDBOperation("TBL_CUSTOM_VINDGROUP_ACTIVIDADES", ["APROBADA_VND", "COMENTARIOS_PARA_TECNICO"], "ID");
$router->map('PATCH', "$entidad/aerogenerador/actividad/", function () {
	global $update_vindgroup_aerogenerador_actividad, $INSTANCIA, $USUARIO;
	$bitacora = new VndOperationLog("PATCH /aerogenerador/actividad/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$response = $update_vindgroup_aerogenerador_actividad->execute();
	print_r(json_encode($response));
}, $entidad . "_update_vindgroup_aerogenerador_actividad");

// =================== GET ALL CHECKLIST BY WTG =================== 
$router->map('GET', "$entidad/checklist_wtg/", function () {
	global $database, $INSTANCIA;
	$response = [];
	$data = [];
	$where = ["TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.ACTIVO" => 1, "TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.ARCHIVADO" => 0, "ID_AEROGENERADOR" => $_REQUEST["wtg"], "ORDER" => "ORDEN"];

	if ($_REQUEST["filtro"] == "todos") {
		$where_filtro = "";
	}
	if ($_REQUEST["filtro"] == "contestadas") {
		$where_filtro = ["TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES.RESPUESTA[!]" => "", "TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES.RESPUESTA[!]" => null];
		$where = array_merge($where, $where_filtro);
	}
	if ($_REQUEST["filtro"] == "faltantes") {
		$where_filtro = ["TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES.ID" => null];
		$where = array_merge($where, $where_filtro);
	}
	if ($_REQUEST["filtro"] == "evidencia") {
		$where_filtro = "";
	}

	$columns = ["TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES.ID (ID_RES)", "TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES.ID (ID_PREG)", "TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.PREGUNTA", "TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES.RESPUESTA", "TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES.COMENTARIOS", "TBL_CUSTOM_VINDGROUP_PARTES.NOMBRE (PARTE)", "TBL_CUSTOM_VINDGROUP_PARTES.ID (ID_PARTE)", "TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.ID(ID_PRE)[Int]", "TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.APROBADA_VND[Int]", "TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.COMENTARIOS_PARA_TECNICO", "TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.APROBADA_CALIDAD[Int]", "TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.COMENTARIOS_PARA_COORDINACION", "TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.APROBADA_CLIENTE[Int]", "TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.COMENTARIOS_DE_CLIENTE", "TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.REVISION_COORDINACION", "TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.REVISION_CALIDAD", "TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.FECHA_ACTUALIZACION (FECHA_INCIDENCIA)", "TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES.FECHA_CREACION (FECHA_RESPUESTA)"];
	$join = ["[>]TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES" => ["ID" => "ID_PREGUNTA"], "[>]TBL_CUSTOM_VINDGROUP_PARTES" => ["TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES.ID_PARTE" => "ID"]];

	$checklist = $database->select("TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES", $join, $columns, $where);
	foreach ($checklist as $key => $value) {
		$evidencias = $database->select("TBL_CUSTOM_VINDGROUP_RES_AEROGENERADORES_EVIDENCIAS", ["EVIDENCIA"], [
			"ID_RESPUESTA_AEROGENERADOR" => $value["ID_RES"],
			"ARCHIVADO[!]" => "1",
		]);
		$checklist[$key]["EVIDENCIAS"] = $evidencias;
	}
	foreach ($checklist as $key => $value) {
		$pregunta = $value["PREGUNTA"];
		$porciones = explode("-", $pregunta);
		$checklist[$key]["CATEGORIA"] = $porciones[0];
		$checklist[$key]["pregunta"] = $porciones[1];
		$checklist[$key]["pregunta2"] = $porciones[2];
		$checklist[$key]["pregunta3"] = $porciones[3];
	}
	//obtener la fecha mas reciente de la ultima actualizacion de la pregunta
	$fecha = $database->select("TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES", ["FECHA_ACTUALIZACION"], ["ID_INSTANCIA" => $INSTANCIA, "ID_AEROGENERADOR" => $_REQUEST["wtg"], "ORDER" => ["FECHA_ACTUALIZACION" => "DESC"], "LIMIT" => 1]);

	$response["response"] = "success";
	$response["data"] = $checklist;
	$response["fecha"] = $fecha[0]["FECHA_ACTUALIZACION"];
	print_r(json_encode($response));
}, $entidad . "_get_vindgroup_checklist_wtg");

// =================== PATCH PREGUNTA COORDINACION BY ID =================== 
$update_vindgroup_aerogenerador_pregunta = new UpdateDBOperation("TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES", ["APROBADA_VND", "COMENTARIOS_PARA_TECNICO", "APROBADA_CALIDAD"], "ID");
$router->map('PATCH', "$entidad/aerogenerador/pregunta/", function () {
	global $update_vindgroup_aerogenerador_pregunta, $INSTANCIA, $USUARIO;
	$bitacora = new VndOperationLog("PATCH /aerogenerador/pregunta/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$response = $update_vindgroup_aerogenerador_pregunta->execute();
	print_r(json_encode($response));
}, $entidad . "_update_vindgroup_aerogenerador_pregunta");

// =================== PATCH PREGUNTA CALIDAD BY ID =================== 
$update_vindgroup_aerogenerador_pregunta_calidad = new UpdateDBOperation("TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES", ["APROBADA_CALIDAD", "COMENTARIOS_PARA_COORDINACION"], "ID");
$router->map('PATCH', "$entidad/aerogenerador/pregunta_calidad/", function () {
	global $update_vindgroup_aerogenerador_pregunta_calidad, $INSTANCIA, $USUARIO;
	$bitacora = new VndOperationLog("PATCH /aerogenerador/pregunta_calidad/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$response = $update_vindgroup_aerogenerador_pregunta_calidad->execute();
	print_r(json_encode($response));
}, $entidad . "_update_vindgroup_aerogenerador_pregunta_calidad");

// =================== UPDATE ALL PREGUNTAS CHECKLIST BY ID (APROBAR CHECKLIST COORDINACION) ===================
$router->map('PUT', "$entidad/aprobar_checklist/", function () {
	global $database, $INSTANCIA, $USUARIO;
	$data = json_decode(file_get_contents('php://input'), true);

	foreach ($data as $key => $value) {
		$database->update("TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES", [
			"APROBADA_VND" => "1",
		], [
			"ID" => $value,
		]);
	}

	$response["response"] = "success";
	
	print_r(json_encode($response));
}, $entidad . "_update_vindgroup_pregunta_checklist");

// =================== UPDATE ALL PREGUNTAS CHECKLIST BY ID (APROBAR CHECKLIST CALIDAD) ===================
$router->map('PUT', "$entidad/aprobar_checklist_calidad/", function () {
	global $database, $INSTANCIA, $USUARIO;
	$data = json_decode(file_get_contents('php://input'), true);

	foreach ($data as $key => $value) {
		$database->update("TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES", [
			"APROBADA_CALIDAD" => "1",
		], [
			"ID" => $value,
		]);
	}

	$response["response"] = "success";
	
	print_r(json_encode($response));
}, $entidad . "_update_vindgroup_pregunta_checklist_calidad");

// =================== UPDATE ALL PREGUNTAS CHECKLIST BY ID (TERMINAR REVISIÓN CHECKLIST COORDINACIÓN) ===================
$router->map('PUT', "$entidad/terminar_revision_coordinacion/", function () {
	global $database, $INSTANCIA, $USUARIO;
	$data = json_decode(file_get_contents('php://input'), true);
	$revisionCoord = 1;

	if($data['rechazada']){
		$revisionCoord = 0;
	}
	foreach ($data['ids'] as $key => $value) {
		$database->update("TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES", [
			"REVISION_COORDINACION" => $revisionCoord,
		], [
			"ID" => $value,
		]);
	}

	$response["response"] = "success";
	
	print_r(json_encode($response));
}, $entidad . "_update_vindgroup_terminar_revision_coordinacion");

// =================== UPDATE ALL PREGUNTAS CHECKLIST BY ID (TERMINAR REVISIÓN CHECKLIST CALIDAD) ===================
$router->map('PUT', "$entidad/terminar_revision_calidad/", function () {
	global $database, $INSTANCIA, $USUARIO;
	$data = json_decode(file_get_contents('php://input'), true);
	$revisionCoord = 1;
	$revisionCalidad = 1;

	if($data['rechazada']){
		$revisionCoord = 0;
		$revisionCalidad = 0;
	}
	foreach ($data['ids'] as $key => $value) {
		$database->update("TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES", [
			"REVISION_COORDINACION" => $revisionCoord,
			"REVISION_CALIDAD" => $revisionCalidad,
		], [
			"ID" => $value,
		]);
	}

	$response["response"] = "success";
	
	print_r(json_encode($response));
}, $entidad . "_update_vindgroup_terminar_revision_calidad");

// =================== INSERT CLIENTE ===================
$router->map('POST', "$entidad/cliente/", function () {
	global $database, $INSTANCIA, $USUARIO;
	$bitacora = new VndOperationLog("POST /cliente/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$json = file_get_contents("php://input");
	$cliente = json_decode($json);
	$response = [];
	$response = ["response" => "success", "message" => "Dato(s) Insertado(s)"];

	$database->insert(
		"TBL_WEBSITE_USUARIOS_PUBLICOS",
		[
			"ID_INSTANCIA" => $INSTANCIA,
			"NOMBRE" => $cliente->NOMBRE_EMPRESA,
			"USUARIO" => $cliente->NOMBRE_CONTACTO,
			"EMAIL" => $cliente->EMAIL_CONTACTO,
			"TELEFONO" => $cliente->TELEFONO_CONTACTO,
			"ACTIVO" => 1
		]
	);
	$id_usuario_publico = $database->id();
	$database->insert(
		"TBL_CUSTOM_VINDGROUP_CLIENTES",
		[
			"ID_USUARIO_PUBLICO" => $id_usuario_publico,
			"NOMBRE_CONTACTO" => $cliente->NOMBRE_CONTACTO,
			"NOMBRE_EMPRESA" => $cliente->NOMBRE_EMPRESA,
			"RAZON_SOCIAL" => $cliente->RAZON_SOCIAL,
			"DIRECCION_EMPRESA" => $cliente->DIRECCION_EMPRESA,
			"TELEFONO_CONTACTO" => $cliente->TELEFONO_CONTACTO,
			"EMAIL_CONTACTO" => $cliente->EMAIL_CONTACTO,
			"RFC" => $cliente->RFC,
			"ID_INSTANCIA" => $INSTANCIA,
		]
	);

	$id_cliente = $database->id();
	$ids = $cliente->ID_PARQUE;
	for ($i = 0; $i <= count($ids); $i++) {
		$database->insert(
			"TBL_CUSTOM_VINDGROUP_PARQUES_CLIENTES",
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_CLIENTE" => $id_cliente,
				"ID_PARQUE" => $ids[$i],
			]
		);
	}
	print_r(json_encode($response));
}, $entidad . "_insert_cliente");

// =================== INSERT MATERIAL ===================
$insert_material = new InsertDBOperation("TBL_CUSTOM_VINDGROUP_MATERIALES", ["NOMBRE", "UBICACION", "COSTO", "SKU"]);
$insert_material->add_external_value("ID_INSTANCIA", $INSTANCIA);
$router->map('POST', "$entidad/material/", function () {
	global $insert_material, $database, $INSTANCIA, $USUARIO;
	$bitacora = new VndOperationLog("POST /material/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$response = $insert_material->execute();
	print_r(json_encode($response));
}, $entidad . "_insert_material");

// =================== INSERT PROYECTO ===================
$router->map('POST', "$entidad/proyecto/", function () {
	global $database, $INSTANCIA, $USUARIO;
	$bitacora = new VndOperationLog("POST /proyecto/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$proyectoNuevo = $_REQUEST["nuevo"];
	$json = file_get_contents("php://input");
	$proyecto = json_decode($json);
	$response = [];
	$response["response"] = "success";
	if ($proyectoNuevo == "true") {
		if ($database->has("TBL_WEBSITE_USUARIOS_PUBLICOS", ["ID_INSTANCIA" => $INSTANCIA, "EMAIL" => $proyecto->ENCARGADO_CORREO])) {
			$idPublicoEx = $database->get("TBL_WEBSITE_USUARIOS_PUBLICOS", ["ID"], ["ID_INSTANCIA" => $INSTANCIA, "EMAIL" => $proyecto->ENCARGADO_CORREO]);
			$idPublico = $idPublicoEx["ID"];
			$database->update(
				"TBL_WEBSITE_USUARIOS_PUBLICOS",
				[
					"ACTIVO" => 0
				],
				[
					"ID" => $idPublico,
					"ID_INSTANCIA" => $INSTANCIA
				]
			);
		} else {
			$database->insert(
				"TBL_WEBSITE_USUARIOS_PUBLICOS",
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"NOMBRE" => $proyecto->ENCARGADO_NOMBRE,
					"USUARIO" => $proyecto->ENCARGADO_NOMBRE,
					"EMAIL" => $proyecto->ENCARGADO_CORREO,
					"TELEFONO" => $proyecto->ENCARGADO_TELEFONO
				]
			);
			if ($database->error()[1] > 0) {
				$response = ["response" => "error", "message" => "No se insertaron registro(s)", "error" => $database->error()[2]];
			}
			$idPublico = $database->id();
		}
		if ($database->has("TBL_CUSTOM_VINDGROUP_ENCARGADOS", ["EMAIL" => $proyecto->ENCARGADO_CORREO])) {
			$idEncargadoEx = $database->get("TBL_CUSTOM_VINDGROUP_ENCARGADOS", ["ID"], ["EMAIL" => $proyecto->ENCARGADO_CORREO]);
			$idEncargado = $idEncargadoEx["ID"];
		} else {
			$database->insert(
				"TBL_CUSTOM_VINDGROUP_ENCARGADOS",
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_USUARIO_PUBLICO" => $idPublico,
					"NOMBRE" => $proyecto->ENCARGADO_NOMBRE,
					"PUESTO" => $proyecto->ENCARGADO_PUESTO,
					"EMAIL" => $proyecto->ENCARGADO_CORREO,
					"TELEFONO" => $proyecto->ENCARGADO_TELEFONO
				]
			);
			$idEncargado = $database->id();
		}
		$database->insert(
			"TBL_CUSTOM_VINDGROUP_PROYECTOS",
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_CLIENTE" => $proyecto->ID_CLIENTE,
				"NOMBRE" => $proyecto->NOMBRE,
				"CODIGO" => $proyecto->CODIGO,
				"ID_PARQUE" => $proyecto->ID_PARQUE,
				"ID_SERVICIO" => $proyecto->ID_SERVICIO,
				"FECHA_INICIO" => $proyecto->FECHA_INICIO,
				"FECHA_FIN" => $proyecto->FECHA_FIN,
				"WTGS" => $proyecto->WTGS,
				"STATUS" => $proyecto->STATUS,
				"ENCARGADO_NOMBRE" => $proyecto->ENCARGADO_NOMBRE,
				"ENCARGADO_TELEFONO" => $proyecto->ENCARGADO_TELEFONO,
				"ENCARGADO_CORREO" => $proyecto->ENCARGADO_CORREO,
				"ENCARGADO_PUESTO" => $proyecto->ENCARGADO_PUESTO,
				"ETAPA" => $proyecto->ETAPA,
				"TECNICO_NOMBRE" => $proyecto->TECNICO_NOMBRE,
				"TECNICO_TELEFONO" => $proyecto->TECNICO_TELEFONO,
				"TECNICO_CORREO" => $proyecto->TECNICO_CORREO,
				"FABRICANTE" => $proyecto->FABRICANTE,
				"CONTRATISTA" => $proyecto->CONTRATISTA,
				"SUPERVISOR_NOMBRE" => $proyecto->SUPERVISOR_NOMBRE,
				"ID_ENCARGADO" => $idEncargado
			]
		);
		if ($database->error()[1] > 0) {
			$response = ["response" => "error", "message" => "No se insertaron registro(s)", "error" => $database->error()[2]];
		}
		$response['ID_PROYECTO'] = $database->id();
	} else {

		$idEncargadoEx = $database->get("TBL_CUSTOM_VINDGROUP_ENCARGADOS", ["ID"], ["EMAIL" => $proyecto->ENCARGADO_CORREO]);
		$database->insert(
			"TBL_CUSTOM_VINDGROUP_PROYECTOS",
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_CLIENTE" => $proyecto->ID_CLIENTE,
				"NOMBRE" => $proyecto->NOMBRE,
				"CODIGO" => $proyecto->CODIGO,
				"ID_PARQUE" => $proyecto->ID_PARQUE,
				"ID_SERVICIO" => $proyecto->ID_SERVICIO,
				"FECHA_INICIO" => $proyecto->FECHA_INICIO,
				"FECHA_FIN" => $proyecto->FECHA_FIN,
				"WTGS" => $proyecto->WTGS,
				"STATUS" => $proyecto->STATUS,
				"ENCARGADO_NOMBRE" => $proyecto->ENCARGADO_NOMBRE,
				"ENCARGADO_TELEFONO" => $proyecto->ENCARGADO_TELEFONO,
				"ENCARGADO_CORREO" => $proyecto->ENCARGADO_CORREO,
				"ENCARGADO_PUESTO" => $proyecto->ENCARGADO_PUESTO,
				"ETAPA" => $proyecto->ETAPA,
				"TECNICO_NOMBRE" => $proyecto->TECNICO_NOMBRE,
				"TECNICO_TELEFONO" => $proyecto->TECNICO_TELEFONO,
				"TECNICO_CORREO" => $proyecto->TECNICO_CORREO,
				"FABRICANTE" => $proyecto->FABRICANTE,
				"CONTRATISTA" => $proyecto->CONTRATISTA,
				"SUPERVISOR_NOMBRE" => $proyecto->SUPERVISOR_NOMBRE,
				"ID_ENCARGADO" => $idEncargadoEx["ID"]
			]
		);
		if ($database->error()[1] > 0) {
			$response = ["response" => "error", "message" => "No se insertaron registro(s)", "error" => $database->error()[2]];
		}
		$response['ID_PROYECTO'] = $database->id();
	}
	print_r(json_encode($response));
}, $entidad . "_insert_proyeto");

// =================== INSERT TECNICO ===================
$insert_tecnico = new InsertDBOperation("TBL_CUSTOM_VINDGROUP_TECNICOS", ["NOMBRE", "ESPECIALIDAD", "PUESTO", "TELEFONO", "EMAIL"]);
$insert_tecnico->add_external_value("ID_INSTANCIA", $INSTANCIA);
$router->map('POST', "$entidad/tecnico/", function () {
	global $insert_tecnico, $database, $response, $INSTANCIA, $tecnico, $USUARIO;
	$bitacora = new VndOperationLog("POST /tecnico/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$response = ["response" => "success", "message" => "Dato(s) Insertado(s)"];
	$json = file_get_contents("php://input");
	$tecnico = json_decode($json);
	// Validaciones
	if ($database->has("TBL_CUSTOM_VINDGROUP_TECNICOS", ["EMAIL" => $tecnico->EMAIL, "ID_INSTANCIA" => $INSTANCIA, "ID[!]" => $tecnico->ID])) {
		$response = ["response" => "warning", "message" => "Ya existe un registro con ese Email", "id" => 0];
		print_r(json_encode($response));
		die();
	}
	$database->action(function ($database) {
		global $insert_tecnico, $response, $INSTANCIA, $tecnico;
		$response = $insert_tecnico->execute();
		if ($response["response"] != "success") {
			return false;
		}
		$database->insert(
			"TBL_WEBSITE_USUARIOS_PUBLICOS",
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"NOMBRE" => $tecnico->NOMBRE,
				"EMAIL" => $tecnico->EMAIL,
				"TELEFONO" => $tecnico->TELEFONO
			],
			[
				"EMAIL" => $tecnico->EMAIL,
				"ID_INSTANCIA" => $INSTANCIA,
			]
		);
		if ($database->error()[1] > 0) {
			$response = ["response" => "error", "message" => "No se insertaron registro(s)", "error" => $database->error()[2]];
			return false;
		}
	});
	print_r(json_encode($response));
}, $entidad . "_insert_tecnico");

// =================== INSERT SERVICIO ===================
$insert_servicio = new InsertDBOperation("TBL_CUSTOM_VINDGROUP_SERVICIOS", ["NOMBRE", "CATEGORIA", "TIEMPO_ESTIMADO"]);
$insert_servicio->add_external_value("ID_INSTANCIA", $INSTANCIA);
$router->map('POST', "$entidad/servicio/", function () {
	global $insert_servicio, $database, $INSTANCIA, $USUARIO;
	$bitacora = new VndOperationLog("POST /servicio/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$response = $insert_servicio->execute();
	print_r(json_encode($response));
}, $entidad . "_insert_servicio");

// =================== INSERT MATERIAL IN PROYECTO ===================
$insert_material_in_project = new InsertDBOperation("TBL_CUSTOM_VINDGROUP_PROYECTO_MATERIALES", ["ID_PROYECTO", "ID_MATERIAL"]);
$router->map('POST', "$entidad/mat_in_project/", function () {
	global $insert_material_in_project, $INSTANCIA, $USUARIO;
	$bitacora = new VndOperationLog("POST /mat_in_project/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$response = $insert_material_in_project->execute();
	print_r(json_encode($response));
}, $entidad . "_insert_material_in_project");

// =================== INSERT TECNICO IN PROYECTO ===================
$router->map('POST', "$entidad/tec_in_project/", function () {
	global $database, $INSTANCIA, $USUARIO;
	$bitacora = new VndOperationLog("POST /tec_in_project/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$json = file_get_contents("php://input");
	$datos_json = json_decode($json);
	$datos = $database->get("TBL_CUSTOM_VINDGROUP_PROYECTOS", ["FECHA_INICIO", "FECHA_FIN", "ID_PARQUE"], ["ID" => $datos_json->ID_PROYECTO]);
	$fecha_i = $datos["FECHA_INICIO"];
	$fecha_f = $datos["FECHA_FIN"];
	$parque = $datos["ID_PARQUE"];
	$response = ["response" => "error", "message" => "No se agregó técnico", "error" => "Hubo un error al asignar técnico"];
	// $asignaciones_inicio = $database->query("SELECT DISTINCT NOMBRE FROM TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS INNER JOIN TBL_CUSTOM_VINDGROUP_PROYECTOS ON TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS.ID_PROYECTO=TBL_CUSTOM_VINDGROUP_PROYECTOS.ID WHERE TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS.ID_TECNICO=".$datos_json->ID_TECNICO." AND TBL_CUSTOM_VINDGROUP_PROYECTOS.ID_PARQUE!='$parque' AND TBL_CUSTOM_VINDGROUP_PROYECTOS.ACTIVO=1 AND TBL_CUSTOM_VINDGROUP_PROYECTOS.FECHA_INICIO BETWEEN '$fecha_i' AND '$fecha_f'")->fetchAll()[0]['NOMBRE'];
	// $asignaciones_fin = $database->query("SELECT DISTINCT NOMBRE FROM TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS INNER JOIN TBL_CUSTOM_VINDGROUP_PROYECTOS ON TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS.ID_PROYECTO=TBL_CUSTOM_VINDGROUP_PROYECTOS.ID WHERE TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS.ID_TECNICO=".$datos_json->ID_TECNICO." AND TBL_CUSTOM_VINDGROUP_PROYECTOS.ID_PARQUE!='$parque' AND TBL_CUSTOM_VINDGROUP_PROYECTOS.ACTIVO=1 AND TBL_CUSTOM_VINDGROUP_PROYECTOS.FECHA_FIN BETWEEN '$fecha_i' AND '$fecha_f'")->fetchAll()[0]['NOMBRE'];
	// if($asignaciones_inicio!="" || $asignaciones_fin!=""){
	// 	if($asignaciones_inicio!=""){
	// 		$ids_coincidencias_fechas = $asignaciones_inicio." , ".$asignaciones_fin;
	// 	}else{
	// 		$ids_coincidencias_fechas = $asignaciones_fin;
	// 	}
	// $response = ["response"=>"error", "message"=>"No se agregó técnico", "error"=>"El técnico ya tiene un proyecto asignado en otro parque en este rango de fechas, proyecto(s): ".$ids_coincidencias_fechas];
	// }else{
	$comprobacion = $database->query("SELECT COUNT(DISTINCT ID_TECNICO) FROM TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS WHERE ID_TECNICO=" . $datos_json->ID_TECNICO . " AND ID_PROYECTO=" . $datos_json->ID_PROYECTO . "")->fetchAll()[0]['COUNT(DISTINCT ID_TECNICO)'];
	if ((int)$comprobacion > 0) {
		$actualizacion = $database->update("TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS", ["ARCHIVADO" => 0], ["ID_PROYECTO" => $datos_json->ID_PROYECTO, "ID_TECNICO" => $datos_json->ID_TECNICO]);
		//var_dump($database->last());
		$response = ["response" => "success", "message" => "Se agregó técnico correctamente", "op" => "update"];
	} else {
		$insercion = $database->insert(
			"TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS",
			[
				"ID_PROYECTO" => $datos_json->ID_PROYECTO,
				"ID_TECNICO" => $datos_json->ID_TECNICO,
			]
		);
		$response = ["response" => "success", "message" => "Se agregó técnico correctamente", "op" => "insert"];
		/* if ( $database->error()[1] > 0) {
					$response["error"] = $database->error()[2];
					$response["last"] = $database->last();
				} */
	}
	$response = ["response" => "success", "message" => "Se agregó técnico correctamente", "data" => $asignaciones_fin];
	// }	
	$response["last"] = $database->last();
	print_r(json_encode($response));
}, $entidad . "_insert_tecnico_in_project");

// =================== INSERT ACTIVIDAD IN PROYECTO ===================
$router->map( 'POST', "$entidad/actividad_in_project/", function(){
    global $database, $INSTANCIA, $USUARIO;
	$json = file_get_contents('php://input');
	$actividad = json_decode($json);

	$mensaje_error = "";
	$codigo_error = "";

	$respuesta = $database->action (function($database) use ($actividad, &$mensaje_error, &$codigo_error, $INSTANCIA, $USUARIO) 
	{

		// Insertar la actividad
		$database->insert("TBL_CUSTOM_VINDGROUP_ACTIVIDADES", [
			"ID_AEROGENERADOR" => $actividad->ID_AEROGENERADOR,
			"ID_TECNICO" => $actividad->ID_TECNICO,
			"ID_PROYECTO" => $actividad->ID_PROYECTO,
			"ACTIVIDAD" => $actividad->ACTIVIDAD,
			"FECHA" => $actividad->FECHA,
			"HORA_INICIO" => $actividad->HORA_INICIO,
			"HORA_FIN" => $actividad->HORA_FIN,
			"EVIDENCIA" => $actividad->EVIDENCIA,
			"ORDEN" => $actividad->ORDEN,
			"COMENTARIOS" => $actividad->COMENTARIOS,
			"ID_INSTANCIA" => $INSTANCIA,
			"USUARIO_CREACION" => $USUARIO
		]);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}

		$checklist = $database->select("TBL_CUSTOM_VINDGROUP_CHECKLISTS","*",
										[
											"ID_SERVICIO" => $actividad->ID_SERVICIO,
											"ID_INSTANCIA" => $INSTANCIA,
											"ARCHIVADO" => 0,
											"ORDER" => ["ORDEN" => "ASC"],
										]
		);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}

		//verificar si ya existe el checklist
		foreach ($checklist as $key => $value) 
		{
			$existe = $database->has("TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES", 
											[
												"PREGUNTA" => $value["PREGUNTA"],
												"ID_AEROGENERADOR" => $actividad->ID_AEROGENERADOR,
												"ID_INSTANCIA" => $INSTANCIA,
												"ID_PROYECTO" => $actividad->ID_PROYECTO,
											]
			);
			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
			}

			if(!$existe)
			{
				$database->insert("TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES", 
									[
										"ID_INSTANCIA" => $INSTANCIA,
										"ID_PROYECTO" => $actividad->ID_PROYECTO,
										"ID_AEROGENERADOR" => $actividad->ID_AEROGENERADOR,
										"PREGUNTA" => $value["PREGUNTA"],
										"EVIDENCIA" => $value["EVIDENCIA"],
										"ORDEN" => $value["ORDEN"],
										"ACTIVO" => $value["ACTIVO"],
										"TIPO_EVIDENCIA" => $value["TIPO_EVIDENCIA"],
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
		}

		// Insertar las palas al aerogenerador
		$nombre_palas = ["A", "B", "C"];
		foreach ($nombre_palas as $key => $value) 
		{
			// Verificar si ya existe antes de insertar
			if (!$database->has("TBL_CUSTOM_VINDGROUP_AEROGENERADORES_COMPONENTES", ["[><]TBL_CUSTOM_VINDGROUP_COMPONENTES" => ["ID_COMPONENTE" => "ID"],], ["ID_AEROGENERADOR" => $actividad->ID_AEROGENERADOR, "NOMBRE" => $value, "TBL_CUSTOM_VINDGROUP_AEROGENERADORES_COMPONENTES.ID_INSTANCIA" => $INSTANCIA]))
			{
				$error_info = $database->error();
				if ($error_info[2])
				{
					$codigo_error = $error_info[1];
					$mensaje_error = $error_info[2];
					return false;
				}
				// Insertar
				$database->insert("TBL_CUSTOM_VINDGROUP_COMPONENTES", [
					"NOMBRE" => $value,
					"ID_INSTANCIA" => $INSTANCIA,
				]);

				$error_info = $database->error();
				if ($error_info[2])
				{
					$codigo_error = $error_info[1];
					$mensaje_error = $error_info[2];
					return false;
				}

				$id_componente = $database->id();

				$database->insert("TBL_CUSTOM_VINDGROUP_AEROGENERADORES_COMPONENTES", [
					"ID_AEROGENERADOR" => $actividad->ID_AEROGENERADOR,
					"ID_COMPONENTE" => $id_componente,
					"ID_INSTANCIA" => $INSTANCIA,
				]);

				$error_info = $database->error();
				if ($error_info[2])
				{
					$codigo_error = $error_info[1];
					$mensaje_error = $error_info[2];
					return false;
				}
			}
		}
		return true;
	});

	if($respuesta)
    {
		$response = [
                        "response"=>"success", 
                        "title" => "¡Actividad registrada!",
						"message"=>"La actividad se ha registrado correctamente."
                    ];
    }
    else
    {
        $response = [
                        "response"=>"error",
                        "title" => "¡No se pudo registrar la actividad!", 
                        "message"=>"No se pudo registrar la actividad diaria.<br> Código de error: <strong>".
                                    $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                    " <br><strong>Intente recargar la página y si esto no soluciona el error, contacte con su administrador de servicios.</strong>"
                    ];
    }

    print_r(json_encode($response));

}, $entidad."_insert_actividad_in_project");

// =================== INSERT ACTIVIDAD DIARIA IN PROYECTO ===================
$insert_actividad_diaria_in_project = new InsertDBOperation("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_DIARIAS_BITACORA", ["ID_PROYECTO", "ID_TECNICO", "ACTIVIDAD", "FECHA", "HORA_INICIO", "HORA_FIN", "COMENTARIOS", "ORDEN"]);
$insert_actividad_diaria_in_project->add_external_value("ID_INSTANCIA", $INSTANCIA);
$insert_actividad_diaria_in_project->add_external_value("USUARIO_CREACION", $USUARIO);
$router->map('POST', "$entidad/actividad_diaria_in_project/", function () {
	global $insert_actividad_diaria_in_project, $database, $INSTANCIA, $USUARIO;
	$bitacora = new VndOperationLog("POST /actividad_diaria_in_project/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$response = $insert_actividad_diaria_in_project->execute();
	$response["LAST"] = $database->last();
	print_r(json_encode($response));
}, $entidad . "_insert_actividad_diaria_in_project");

// =================== INSERT STAND BY IN PROYECTO ===================
$insert_standby_in_project = new InsertDBOperation("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS", ["ID_PROYECTO", "CONCEPTO", "FECHA", "HORA_INICIO", "HORA_FIN", "MOTIVO"]);
$insert_standby_in_project->add_external_value("USUARIO_CREACION", $USUARIO);
$router->map('POST', "$entidad/standby_in_project/", function () {
	global $insert_standby_in_project, $database, $INSTANCIA, $USUARIO;
	$bitacora = new VndOperationLog("POST /standby_in_project/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$response = $insert_standby_in_project->execute();
	$response["LAST"] = $database->last();
	print_r(json_encode($response));
}, $entidad . "_insert_standby_in_project");

// =================== INSERT PREGUNTA IN PROYECTO ===================
$insert_pregunta = new InsertDBOperation("TBL_CUSTOM_VINDGROUP_PREGUNTAS", ["ID_PROYECTO", "PREGUNTA", "EVIDENCIA", "ORDEN"]);
$insert_pregunta->add_external_value("ID_INSTANCIA", $INSTANCIA);
$router->map('POST', "$entidad/pregunta/", function () {
	global $insert_pregunta, $database, $INSTANCIA, $USUARIO;
	$bitacora = new VndOperationLog("POST /pregunta/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$response = $insert_pregunta->execute();
	print_r(json_encode($response));
}, $entidad . "_insert_pregunta");

// =================== INSERT PREGUNTA CHECKLIST ===================
$insert_pregunta_checklist = new InsertDBOperation("TBL_CUSTOM_VINDGROUP_CHECKLISTS", ["ID_SERVICIO", "PREGUNTA", "EVIDENCIA", "ORDEN", "TIPO_EVIDENCIA"]);
$insert_pregunta_checklist->add_external_value("ID_INSTANCIA", $INSTANCIA);
$router->map('POST', "$entidad/pregunta_checklist/", function () {
	global $insert_pregunta_checklist, $database, $INSTANCIA, $USUARIO;
	$bitacora = new VndOperationLog("POST /pregunta_checklist/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$response = $insert_pregunta_checklist->execute();
	print_r(json_encode($response));
}, $entidad . "_insert_pregunta_checklist");

// =================== INSERT PREGUNTA CHECKLIST AEROGENERADOR ===================
$insert_pregunta_checklist_wtg = new InsertDBOperation("TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES", ["ID_PROYECTO", "ID_AEROGENERADOR", "PREGUNTA", "EVIDENCIA", "ORDEN"]);
$insert_pregunta_checklist_wtg->add_external_value("ID_INSTANCIA", $INSTANCIA);
$router->map('POST', "$entidad/pregunta_checklist_wtg/", function () {
	global $insert_pregunta_checklist_wtg, $database, $INSTANCIA, $USUARIO;
	$bitacora = new VndOperationLog("POST /pregunta_checklist_wtg/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$response = $insert_pregunta_checklist_wtg->execute();
	print_r(json_encode($response));
}, $entidad . "_insert_pregunta_checklist_wtg");

// =================== INSERT ACTIVIDAD EN AEROGENERADOR ===================
$insert_actividad_wtg = new InsertDBOperation("TBL_CUSTOM_VINDGROUP_ACTIVIDADES", ["ID_PROYECTO", "ID_AEROGENERADOR", "ACTIVIDAD", "EVIDENCIA", "ORDEN"]);
$insert_actividad_wtg->add_external_value("ID_INSTANCIA", $INSTANCIA);
$router->map('POST', "$entidad/actividad_wtg/", function () {
	global $insert_actividad_wtg, $database, $INSTANCIA, $USUARIO;
	$bitacora = new VndOperationLog("POST /actividad_wtg/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$response = $insert_actividad_wtg->execute();
	print_r(json_encode($response));
}, $entidad . "_insert_actividad_wtg");

// =================== INSERT ACTIVIDAD CATALOGO SERVICIO ==================
$insert_actividad_servicio = new InsertDBOperation("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_CATALOGO", ["ID_SERVICIO", "ACTIVIDAD", "EVIDENCIA", "ORDEN"]);
$insert_actividad_servicio->add_external_value("ID_INSTANCIA", $INSTANCIA);
$router->map('POST', "$entidad/actividad_servicio/", function () {
	global $insert_actividad_servicio, $database, $INSTANCIA, $USUARIO;
	$bitacora = new VndOperationLog("POST /actividad_servicio/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$response = $insert_actividad_servicio->execute();
	print_r(json_encode($response));
}, $entidad . "_insert_actividad_servicio");

// =================== INSERT PARQUE ===================
$router->map('POST', "$entidad/parque/", function () {
	global $database, $INSTANCIA, $USUARIO;
	$bitacora = new VndOperationLog("POST /parque/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$json = file_get_contents("php://input");
	$parque = json_decode($json);
	$response = [];
	$response["response"] = "success";
	$database->insert(
		"TBL_CUSTOM_VINDGROUP_PARQUES",
		[
			"PARQUE" => $parque->PARQUE,
			"MODALIDAD" => $parque->MODALIDAD,
			"UBICACION" => $parque->UBICACION,
			"DESARROLLADOR_INVERSIONISTA" => $parque->DESARROLLADOR_INVERSIONISTA,
			"FABRICANTE" => $parque->FABRICANTE,
			"MODELO_DE_TURBINA" => $parque->MODELO_DE_TURBINA,
			"CONSTRUCCION" => $parque->CONSTRUCCION,
			"COD" => $parque->COD,
			"ESTADO" => $parque->ESTADO,
			"CAPACIDAD_MW" => $parque->CAPACIDAD_MW,
			"AEROGENERADORES" => $parque->AEROGENERADORES,
			"STATUS" => $parque->STATUS,
			"ACRONIMO" => $parque->ACRONIMO,
			"ID_INSTANCIA" => $INSTANCIA,
		]
	);
	$id_parque = $database->id();
	$ids = $parque->ID_CLIENTE;
	for ($i = 0; $i <= count($ids); $i++) {
		$insercion = $database->insert(
			"TBL_CUSTOM_VINDGROUP_PARQUES_CLIENTES",
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_CLIENTE" => $ids[$i],
				"ID_PARQUE" => $id_parque,
			]
		);
	}
	print_r(json_encode($response));
}, $entidad . "_insert_parque");

// =================== INSERT AEROGENERADOR ===================
$insert_aerogenerador = new InsertDBOperation("TBL_CUSTOM_VINDGROUP_AEROGENERADORES", ["ID_PARQUE", "NOMBRE", "FABRICANTE", "CONTRATISTA", "UBICACION", "USUARIOS_ELEVADOR", "NUMERO_SERIE", "ULTIMA_INSPECCION", "PROXIMA_INSPECCION"]);
$insert_aerogenerador->add_external_value("ID_INSTANCIA", $INSTANCIA);
$router->map('POST', "$entidad/aerogenerador/", function () {
	global $insert_aerogenerador, $database, $INSTANCIA, $USUARIO;
	$bitacora = new VndOperationLog("POST /aerogenerador/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$response = $insert_aerogenerador->execute();
	print_r(json_encode($response));
}, $entidad . "_insert_aerogenerador");

// =================== INSERT AEROGENERADOR IN PROYECTO ===================
$insert_aerogenerador_in_proyecto = new InsertDBOperation("TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES", ["ID_PROYECTO", "ID_AEROGENERADOR"]);
$router->map('POST', "$entidad/aerogenerador_in_proyecto/", function () {
	global $insert_aerogenerador_in_proyecto, $database, $INSTANCIA, $USUARIO;
	$bitacora = new VndOperationLog("POST /aerogenerador_in_proyecto/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$response = $insert_aerogenerador_in_proyecto->execute();
	print_r(json_encode($response));
}, $entidad . "_insert_aerogenerador_in_proyecto");

// ================ CREAR WTGS IN PROYECTO ================= 
$router->map('POST', "$entidad/crear_wtgs/", function () {
	global $database, $INSTANCIA, $USUARIO;
	$bitacora = new VndOperationLog("POST /crear_wtgs/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$wtgs_agregar = $_REQUEST["wtgs"];
	$parque = $_REQUEST["parque"];
	$proyecto = $_REQUEST["proyecto"];
	$ids = [];

	for ($i = 0; $i < $wtgs_agregar; $i++) {
		$database->insert(
			"TBL_CUSTOM_VINDGROUP_AEROGENERADORES",
			[
				"NOMBRE" => "WTG" . $i,
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_PARQUE" => $parque
			]
		);
		array_push($ids, $database->id());
		$database->insert(
			"TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES",
			[
				"ID_AEROGENERADOR" => $database->id(),
				"ID_PROYECTO" => $proyecto
			]
		);
	}

	print_r(json_encode($ids));
}, $entidad . "_crear_wtgs");

// =================== UPDATE WTG - NOMBRE =================== 
$update_nombre_wtg = new UpdateDBOperation("TBL_CUSTOM_VINDGROUP_AEROGENERADORES", ["NOMBRE", " NUMERO_SERIE"], "ID");
$router->map('PUT', "$entidad/wtg_nombre/", function () {
	global $update_nombre_wtg, $database, $INSTANCIA, $USUARIO;
	$bitacora = new VndOperationLog("PUT /wtg_nombre/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$response = $update_nombre_wtg->execute();
	print_r(json_encode($response));
}, $entidad . "_update_nombre_wtg");

// =================== UPDATE CLIENTE =================== 
$router->map('PUT', "$entidad/cliente/", function () {
	global $database, $result_array, $INSTANCIA, $USUARIO;
	$bitacora = new VndOperationLog("PUT /cliente/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$json = file_get_contents("php://input");
	$cliente = json_decode($json);
	$id_cliente = $cliente->ID;
	$response = [];
	$response["response"] = "success";
	$ids_form = $cliente->ID_PARQUE;
	$ids = $database->select("TBL_CUSTOM_VINDGROUP_PARQUES", ["[><]TBL_CUSTOM_VINDGROUP_PARQUES_CLIENTES" => ["ID" => "ID_PARQUE"]], ["ID"], ["TBL_CUSTOM_VINDGROUP_PARQUES_CLIENTES.ID_CLIENTE" => $id_cliente, "TBL_CUSTOM_VINDGROUP_PARQUES.ACTIVO" => 1, "TBL_CUSTOM_VINDGROUP_PARQUES_CLIENTES.ACTIVO" => 1, "TBL_CUSTOM_VINDGROUP_PARQUES.ID[!]" => $ids_form]);

	if ($ids) {
		foreach ($ids as $key => $idbd) {
			$archivado = $database->update(
				"TBL_CUSTOM_VINDGROUP_PARQUES_CLIENTES",
				[
					"ACTIVO" => 0
				],
				[
					"ID_PARQUE" => $idbd["ID"],
					"ID_CLIENTE" => $id_cliente,
				]
			);
		}
	}

	foreach ($ids_form as $key => $id) {

		$existencia = $database->select("TBL_CUSTOM_VINDGROUP_PARQUES", ["[><]TBL_CUSTOM_VINDGROUP_PARQUES_CLIENTES" => ["ID" => "ID_PARQUE"]], ["ID"], ["TBL_CUSTOM_VINDGROUP_PARQUES_CLIENTES.ID_CLIENTE" => $id_cliente, "TBL_CUSTOM_VINDGROUP_PARQUES.ACTIVO" => 1, "TBL_CUSTOM_VINDGROUP_PARQUES_CLIENTES.ACTIVO" => 1, "TBL_CUSTOM_VINDGROUP_PARQUES.ID" => $id]);

		if ($existencia) {
			$result_array = "Existe";
		} else {
			$exarchivado = $database->select("TBL_CUSTOM_VINDGROUP_PARQUES", ["[><]TBL_CUSTOM_VINDGROUP_PARQUES_CLIENTES" => ["ID" => "ID_PARQUE"]], ["ID"], ["TBL_CUSTOM_VINDGROUP_PARQUES_CLIENTES.ID_CLIENTE" => $id_cliente, "TBL_CUSTOM_VINDGROUP_PARQUES.ACTIVO" => 1, "TBL_CUSTOM_VINDGROUP_PARQUES_CLIENTES.ACTIVO" => 0, "TBL_CUSTOM_VINDGROUP_PARQUES.ID" => $id]);
			if ($exarchivado) {
				$desarchivado = $database->update(
					"TBL_CUSTOM_VINDGROUP_PARQUES_CLIENTES",
					[
						"ACTIVO" => 1
					],
					[
						"ID_PARQUE" => $id,
						"ID_CLIENTE" => $id_cliente,
					]
				);
			} else {
				$insercion = $database->insert(
					"TBL_CUSTOM_VINDGROUP_PARQUES_CLIENTES",
					[
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_CLIENTE" => $id_cliente,
						"ID_PARQUE" => $id,
					]
				);
			}
		}
	}

	$database->update(
		"TBL_CUSTOM_VINDGROUP_CLIENTES",
		[
			"NOMBRE_CONTACTO" => $cliente->NOMBRE_CONTACTO,
			"NOMBRE_EMPRESA" => $cliente->NOMBRE_EMPRESA,
			"RAZON_SOCIAL" => $cliente->RAZON_SOCIAL,
			"DIRECCION_EMPRESA" => $cliente->DIRECCION_EMPRESA,
			"TELEFONO_CONTACTO" => $cliente->TELEFONO_CONTACTO,
			"EMAIL_CONTACTO" => $cliente->EMAIL_CONTACTO,
			"RFC" => $cliente->RFC,
		],
		["ID" => $cliente->ID]
	);

	//$response["data"]=$ids;

	print_r(json_encode($response));
}, $entidad . "_update_cliente");

// =================== UPDATE MATERIAL =================== 
$update_material = new UpdateDBOperation("TBL_CUSTOM_VINDGROUP_MATERIALES", ["NOMBRE", "UBICACION", "COSTO", "SKU", "ACTIVO"], "ID");
$router->map('PUT', "$entidad/material/", function () {
	global $update_material, $database, $INSTANCIA, $USUARIO;
	$bitacora = new VndOperationLog("PUT /material/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$response = $update_material->execute();
	print_r(json_encode($response));
}, $entidad . "_update_material");

// =================== UPDATE PROYECTO =================== 
$update_proyecto = new UpdateDBOperation("TBL_CUSTOM_VINDGROUP_PROYECTOS", ["ID_CLIENTE", "NOMBRE", "CODIGO", "ACTIVO", "ID_PARQUE", "ID_SERVICIO", "FECHA_INICIO", "FECHA_FIN", "WTGS", "STATUS", "ENCARGADO_NOMBRE", "ENCARGADO_TELEFONO", "ENCARGADO_CORREO", "ENCARGADO_PUESTO", "ETAPA", "ACTIVO"], "ID");
$router->map('PUT', "$entidad/proyecto/", function () {
	global $update_proyecto, $database, $response, $INSTANCIA, $proyecto, $USUARIO;
	$bitacora = new VndOperationLog("PUT /poyecto/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();

	$response = ["response" => "success", "message" => "Dato(s) Actualizado(s)"];
	$json = file_get_contents("php://input");
	$proyecto = json_decode($json);

	$database->action(function ($database) {
		global $update_proyecto, $response, $INSTANCIA, $proyecto;

		$v_servicios = $database->get("TBL_CUSTOM_VINDGROUP_PROYECTOS", "ID_SERVICIO", ["ID_INSTANCIA" => $INSTANCIA, "ID" => $proyecto->ID]);
		if ($v_servicios == $proyecto->ID_SERVICIO) {
			$response = $update_proyecto->execute();
			if ($response["response"] != "success") {
				return false;
			}
		} else {
			$aerogenerador_act = $database->select("TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES", "ID_AEROGENERADOR", ["ID_PROYECTO" => $proyecto->ID]);
			$actividades_serv = $database->select("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_CATALOGO", "*", ["ID_SERVICIO" => $proyecto->ID_SERVICIO]);
			$checklist_serv = $database->select("TBL_CUSTOM_VINDGROUP_CHECKLISTS", "*", ["ID_SERVICIO" => $proyecto->ID_SERVICIO]);

			$id_wtg = "";

			foreach ($aerogenerador_act as $key => $value) {
				$database->update("TBL_CUSTOM_VINDGROUP_ACTIVIDADES", ["ARCHIVADO" => 1], ["ID_AEROGENERADOR" => $value, "ID_PROYECTO" => $proyecto->ID]);
				$database->update("TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES", ["ARCHIVADO" => 1], ["ID_AEROGENERADOR" => $value, "ID_PROYECTO" => $proyecto->ID]);
				$id_wtg = $value;

				foreach ($actividades_serv as $key => $value) {
					$database->insert(
						"TBL_CUSTOM_VINDGROUP_ACTIVIDADES",
						[
							"ID_INSTANCIA" => $INSTANCIA,
							"ID_PROYECTO" => $proyecto->ID,
							"ID_AEROGENERADOR" => $id_wtg,
							"ACTIVIDAD" => $value["ACTIVIDAD"],
							"EVIDENCIA" => $value["EVIDENCIA"],
							"ORDEN" => $value["ORDEN"]
						]
					);
				}
				foreach ($checklist_serv as $key => $value) {
					$database->insert(
						"TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES",
						[
							"ID_INSTANCIA" => $INSTANCIA,
							"ID_PROYECTO" => $proyecto->ID,
							"ID_AEROGENERADOR" => $id_wtg,
							"PREGUNTA" => $value["PREGUNTA"],
							"EVIDENCIA" => $value["EVIDENCIA"],
							"ORDEN" => $value["ORDEN"],
							"TIPO_EVIDENCIA" => $value["TIPO_EVIDENCIA"]
						]
					);
					//var_dump($database->last());
				}
			}

			$response = $update_proyecto->execute();
			if ($response["response"] != "success") {
				return false;
			}
		}


		// VALIDAR SI EXISTE EL USUARIO EN LA TABLA DE USUARIOS PUBLICOS
		if ($database->has("TBL_WEBSITE_USUARIOS_PUBLICOS", ["ID_INSTANCIA" => $INSTANCIA, "EMAIL" => $proyecto->ENCARGADO_CORREO])) {
			$idPublicoEx = $database->get("TBL_WEBSITE_USUARIOS_PUBLICOS", ["ID"], ["ID_INSTANCIA" => $INSTANCIA, "EMAIL" => $proyecto->ENCARGADO_CORREO]);
			$idPublico = $idPublicoEx["ID"];
			$database->update(
				"TBL_WEBSITE_USUARIOS_PUBLICOS",
				[
					// Actualiza los datos del usuario si se han modificado en la vista
					"NOMBRE" => $proyecto->ENCARGADO_NOMBRE,
					"USUARIO" => $proyecto->ENCARGADO_NOMBRE,
					"TELEFONO" => $proyecto->ENCARGADO_TELEFONO,
				],
				[
					"ID" => $idPublico,
					"ID_INSTANCIA" => $INSTANCIA
				]
			);
		} else {
			$database->insert(
				"TBL_WEBSITE_USUARIOS_PUBLICOS",
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"NOMBRE" => $proyecto->ENCARGADO_NOMBRE,
					"USUARIO" => $proyecto->ENCARGADO_NOMBRE,
					"EMAIL" => $proyecto->ENCARGADO_CORREO,
					"TELEFONO" => $proyecto->ENCARGADO_TELEFONO,
					"ACTIVO" => 1,
				]
			);
			if ($database->error()[1] > 0) {
				$response = ["response" => "error", "message" => "No se insertaron registro(s)", "error" => $database->error()[2]];
			}
			$idPublico = $database->id();
		}

		// VALIDAR SI EXISTE EL USUARIO EN LA TABLA DE ENCARGADOS
		if ($database->has("TBL_CUSTOM_VINDGROUP_ENCARGADOS", ["EMAIL" => $proyecto->ENCARGADO_CORREO])) {
			$idEncargadoEx = $database->get("TBL_CUSTOM_VINDGROUP_ENCARGADOS", ["ID"], ["EMAIL" => $proyecto->ENCARGADO_CORREO]);
			$idEncargado = $idEncargadoEx["ID"];
			$database->update(
				"TBL_CUSTOM_VINDGROUP_ENCARGADOS",
				[
					// Actualiza los datos del usuario si se han modificado en la vista
					"NOMBRE" => $proyecto->ENCARGADO_NOMBRE,
					"PUESTO" => $proyecto->ENCARGADO_PUESTO,
					"TELEFONO" => $proyecto->ENCARGADO_TELEFONO,
				],
				[
					"ID" => $idEncargado,
					"ID_INSTANCIA" => $INSTANCIA
				]
			);
		} else {
			$database->insert(
				"TBL_CUSTOM_VINDGROUP_ENCARGADOS",
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_USUARIO_PUBLICO" => $idPublico,
					"NOMBRE" => $proyecto->ENCARGADO_NOMBRE,
					"PUESTO" => $proyecto->ENCARGADO_PUESTO,
					"EMAIL" => $proyecto->ENCARGADO_CORREO,
					"TELEFONO" => $proyecto->ENCARGADO_TELEFONO,
					"ACTIVO" => 1,
				]
			);
			$idEncargado = $database->id();
		}
	});


	print_r(json_encode($response));
}, $entidad . "_update_proyecto");

// =================== UPDATE TECNICO =================== 
$update_tecnico = new UpdateDBOperation("TBL_CUSTOM_VINDGROUP_TECNICOS", ["NOMBRE", "ESPECIALIDAD", "PUESTO", "TELEFONO", "EMAIL", "ACTIVO"], "ID");
$router->map('PUT', "$entidad/tecnico/", function () {
	global $update_tecnico, $database, $response, $INSTANCIA, $tecnico, $USUARIO;
	$bitacora = new VndOperationLog("PUT /tecnico/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();

	$response = ["response" => "success", "message" => "Dato(s) Actualizado(s)"];
	$json = file_get_contents("php://input");
	$tecnico = json_decode($json);
	// Validaciones
	if ($tecnico->EMAIL && $database->has("TBL_CUSTOM_VINDGROUP_TECNICOS", ["EMAIL" => $tecnico->EMAIL, "ID_INSTANCIA" => $INSTANCIA, "ID[!]" => $tecnico->ID])) {
		$response = ["response" => "warning", "message" => "Ya existe un registro con ese Email", "id" => 0];
		print_r(json_encode($response));
		die();
	}
	$database->action(function ($database) {
		global $update_tecnico, $response, $INSTANCIA, $tecnico;
		$old_email = $database->get("TBL_CUSTOM_VINDGROUP_TECNICOS", "EMAIL", ["ID_INSTANCIA" => $INSTANCIA, "ID" => $tecnico->ID]);
		$response = $update_tecnico->execute();
		if ($response["response"] != "success") {
			return false;
		}
		$put_data = [];
		if (isset($tecnico->ACTIVO)) {
			$put_data = [
				"ACTIVO" => $tecnico->ACTIVO
			];
		} else {
			$put_data = [
				"NOMBRE" => $tecnico->NOMBRE,
				"EMAIL" => $tecnico->EMAIL,
				"TELEFONO" => $tecnico->TELEFONO
			];
		}
		$database->update(
			"TBL_WEBSITE_USUARIOS_PUBLICOS",
			$put_data,
			[
				"EMAIL" => $old_email,
				"ID_INSTANCIA" => $INSTANCIA,
			]
		);
		if ($database->error()[1] > 0) {
			$response = ["response" => "error", "message" => "No se actualizon registro(s)", "error" => $database->error()[2]];
			return false;
		}
	});
	print_r(json_encode($response));
}, $entidad . "_update_tecnico");

// =================== UPDATE SERVICIO =================== 
$update_servicio = new UpdateDBOperation("TBL_CUSTOM_VINDGROUP_SERVICIOS", ["NOMBRE", "CATEGORIA", "ACTIVO", "TIEMPO_ESTIMADO", "COSTO_WTGS"], "ID");
$router->map('PUT', "$entidad/servicio/", function () {
	global $update_servicio, $database, $INSTANCIA, $USUARIO;
	$bitacora = new VndOperationLog("PUT /servicio/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$response = $update_servicio->execute();
	print_r(json_encode($response));
}, $entidad . "_update_servicio");

// =================== UPDATE ACTIVIDAD IN PROYECTO ===================
$update_actividad_in_project = new UpdateDBOperation("TBL_CUSTOM_VINDGROUP_ACTIVIDADES", ["ID_PROYECTO", "ID_TECNICO", "ID_AEROGENERADOR", "ACTIVIDAD", "FECHA", "HORA_INICIO", "HORA_FIN", "COMENTARIOS"], "ID");
$update_actividad_in_project->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);
$router->map('PUT', "$entidad/actividad_in_project/", function () {
	global $update_actividad_in_project, $INSTANCIA, $USUARIO, $database;
	$bitacora = new VndOperationLog("PUT /actividad_in_project/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$response = $update_actividad_in_project->execute();
	$response["LAST"] = $database->last();
	print_r(json_encode($response));
}, $entidad . "_update_actividad_in_project");

// =================== UPDATE ACTIVIDAD DIARIA IN PROYECTO ===================
$update_actividad_diaria_in_project = new UpdateDBOperation("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_DIARIAS_BITACORA", ["ID_PROYECTO", "ID_TECNICO", "ACTIVIDAD", "FECHA", "HORA_INICIO", "HORA_FIN", "COMENTARIOS"], "ID");
$update_actividad_diaria_in_project->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);
$router->map('PUT', "$entidad/actividad_diaria_in_project/", function () {
	global $update_actividad_diaria_in_project, $USUARIO, $INSTANCIA, $database;
	$bitacora = new VndOperationLog("PUT /actividad_diaria_in_project/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$response = $update_actividad_diaria_in_project->execute();
	$response["LAST"] = $database->last();
	print_r(json_encode($response));
}, $entidad . "_update_actividad_diaria_in_project");

// =================== UPDATE STAND BY IN PROYECTO ===================
$update_standby_in_project = new UpdateDBOperation("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS", ["ID_PROYECTO", "CONCEPTO", "FECHA", "HORA_INICIO", "HORA_FIN", "MOTIVO"], "ID");
$update_standby_in_project->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);
$router->map('PUT', "$entidad/standby_in_project/", function () {
	global $update_standby_in_project, $USUARIO, $INSTANCIA, $database;
	$bitacora = new VndOperationLog("PUT /standby_in_project/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$response = $update_standby_in_project->execute();
	$response["LAST"] = $database->last();
	print_r(json_encode($response));
}, $entidad . "_update_standby_in_project");

// =================== UPDATE PREGUNTA IN PROYECTO ===================
$update_pregunta = new UpdateDBOperation("TBL_CUSTOM_VINDGROUP_PREGUNTAS", ["ID_PROYECTO", "PREGUNTA", "EVIDENCIA", "ORDEN"], "ID");
$router->map('PUT', "$entidad/pregunta/", function () {
	global $update_pregunta, $INSTANCIA, $USUARIO;
	$bitacora = new VndOperationLog("PUT /pregunta/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$response = $update_pregunta->execute();
	print_r(json_encode($response));
}, $entidad . "_update_pregunta");

// =================== UPDATE PREGUNTA CHECKLIST ===================
$update_pregunta_checklist = new UpdateDBOperation("TBL_CUSTOM_VINDGROUP_CHECKLISTS", ["ID_SERVICIO", "PREGUNTA", "EVIDENCIA", "TIPO_EVIDENCIA", "ORDEN"], "ID");
$router->map('PUT', "$entidad/pregunta_checklist/", function () {
	global $update_pregunta_checklist, $INSTANCIA, $USUARIO;
	$bitacora = new VndOperationLog("PUT /pregunta_checklist/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$response = $update_pregunta_checklist->execute();
	print_r(json_encode($response));
}, $entidad . "_update_pregunta_checklist");

// =================== UPDATE ACTIVIDAD CATALOGO SERVICIO ===================
$update_actividad_servicio = new UpdateDBOperation("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_CATALOGO", ["ID_SERVICIO", "ACTIVIDAD", "EVIDENCIA", "ORDEN"], "ID");
$router->map('PUT', "$entidad/actividad_servicio/", function () {
	global $update_actividad_servicio, $USUARIO, $INSTANCIA;
	$bitacora = new VndOperationLog("PUT /actividad_servicio/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$response = $update_actividad_servicio->execute();
	print_r(json_encode($response));
}, $entidad . "_update_actividad_servicio");

// =================== UPDATE PARQUE =================== 
$router->map('PUT', "$entidad/parque/", function () {
	global $database, $INSTANCIA, $result_array, $USUARIO;
	$bitacora = new VndOperationLog("PUT /parque/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$json = file_get_contents("php://input");
	$parque = json_decode($json);
	$id_parque = $parque->ID;
	$response = [];
	$response["response"] = "success";
	$ids_form = $parque->ID_CLIENTE;
	$ids = $database->select("TBL_CUSTOM_VINDGROUP_CLIENTES", ["[><]TBL_CUSTOM_VINDGROUP_PARQUES_CLIENTES" => ["ID" => "ID_CLIENTE"]], ["ID"], ["TBL_CUSTOM_VINDGROUP_PARQUES_CLIENTES.ID_PARQUE" => $id_parque, "TBL_CUSTOM_VINDGROUP_CLIENTES.ACTIVO" => 1, "TBL_CUSTOM_VINDGROUP_PARQUES_CLIENTES.ACTIVO" => 1, "TBL_CUSTOM_VINDGROUP_CLIENTES.ID[!]" => $ids_form]);

	if ($ids) {
		foreach ($ids as $key => $idbd) {
			$archivado = $database->update(
				"TBL_CUSTOM_VINDGROUP_PARQUES_CLIENTES",
				[
					"ACTIVO" => 0
				],
				[
					"ID_PARQUE" => $id_parque,
					"ID_CLIENTE" => $idbd["ID"],
				]
			);
		}
	}

	foreach ($ids_form as $key => $id) {

		$existencia = $database->select("TBL_CUSTOM_VINDGROUP_CLIENTES", ["[><]TBL_CUSTOM_VINDGROUP_PARQUES_CLIENTES" => ["ID" => "ID_CLIENTE"]], ["ID"], ["TBL_CUSTOM_VINDGROUP_PARQUES_CLIENTES.ID_PARQUE" => $id_parque, "TBL_CUSTOM_VINDGROUP_CLIENTES.ACTIVO" => 1, "TBL_CUSTOM_VINDGROUP_PARQUES_CLIENTES.ACTIVO" => 1, "TBL_CUSTOM_VINDGROUP_CLIENTES.ID" => $id]);

		if ($existencia) {
			$result_array = "Existe";
		} else {
			$exarchivado = $database->select("TBL_CUSTOM_VINDGROUP_CLIENTES", ["[><]TBL_CUSTOM_VINDGROUP_PARQUES_CLIENTES" => ["ID" => "ID_CLIENTE"]], ["ID"], ["TBL_CUSTOM_VINDGROUP_PARQUES_CLIENTES.ID_PARQUE" => $id_parque, "TBL_CUSTOM_VINDGROUP_CLIENTES.ACTIVO" => 1, "TBL_CUSTOM_VINDGROUP_PARQUES_CLIENTES.ACTIVO" => 0, "TBL_CUSTOM_VINDGROUP_CLIENTES.ID" => $id]);
			if ($exarchivado) {
				$desarchivado = $database->update(
					"TBL_CUSTOM_VINDGROUP_PARQUES_CLIENTES",
					[
						"ACTIVO" => 1
					],
					[
						"ID_PARQUE" => $id_parque,
						"ID_CLIENTE" => $id,
					]
				);
			} else {
				$insercion = $database->insert(
					"TBL_CUSTOM_VINDGROUP_PARQUES_CLIENTES",
					[
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_CLIENTE" => $id,
						"ID_PARQUE" => $id_parque,
					]
				);
			}
		}
	}

	$database->update(
		"TBL_CUSTOM_VINDGROUP_PARQUES",
		[
			"PARQUE" => $parque->PARQUE,
			"MODALIDAD" => $parque->MODALIDAD,
			"UBICACION" => $parque->UBICACION,
			"DESARROLLADOR_INVERSIONISTA" => $parque->DESARROLLADOR_INVERSIONISTA,
			"FABRICANTE" => $parque->FABRICANTE,
			"CONSTRUCCION" => $parque->CONSTRUCCION,
			"COD" => $parque->COD,
			"ESTADO" => $parque->ESTADO,
			"CAPACIDAD_MW" => $parque->CAPACIDAD_MW,
			"AEROGENERADORES" => $parque->AEROGENERADORES,
			"STATUS" => $parque->STATU,
			"ACRONIMO" => $parque->ACRONIMO,
			"MODELO_DE_TURBINA" => $parque->MODELO_DE_TURBINA,
		],
		["ID" => $parque->ID]
	);

	//$response["data"]=$ids;

	print_r(json_encode($response));
}, $entidad . "_update_parque");

// =================== UPDATE AEROGENERADOR =================== 
$update_aerogenerador = new UpdateDBOperation("TBL_CUSTOM_VINDGROUP_AEROGENERADORES", ["ID_PARQUE", "NOMBRE", "FABRICANTE", "CONTRATISTA", "UBICACION", "USUARIOS_ELEVADOR", "NUMERO_SERIE", "ULTIMA_INSPECCION", "PROXIMA_INSPECCION"], "ID");
$router->map('PUT', "$entidad/aerogenerador/", function () {
	global $update_aerogenerador, $database, $USUARIO, $INSTANCIA;
	$bitacora = new VndOperationLog("PUT /aerogenerador/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$response = $update_aerogenerador->execute();
	print_r(json_encode($response));
}, $entidad . "_update_aerogenerador");

// ================ MOVER PREGUNTA DE CHECKLIST DE SERVICIO ================= 
$router->map('PUT', "$entidad/mover_pregunta/", function () {
	global $database, $INSTANCIA, $USUARIO;
	$bitacora = new VndOperationLog("PUT /mover_pregunta/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();

	$registro_actual = $database->get("TBL_CUSTOM_VINDGROUP_CHECKLISTS", "*", ["ID" => $_REQUEST["pregunta"]]);
	$orden_min = 1;
	$orden_max = $database->max(
		"TBL_CUSTOM_VINDGROUP_CHECKLISTS",
		"ORDEN",
		[
			"ID_INSTANCIA" => $registro_actual["ID_INSTANCIA"],
			"ID_SERVICIO" => $registro_actual["ID_SERVICIO"]
		]
	);
	if ($_REQUEST["pos"] == "arriba") {
		$database->update("TBL_CUSTOM_VINDGROUP_CHECKLISTS", ["ORDEN" => $registro_actual["ORDEN"]], ["ID_SERVICIO" => $registro_actual["ID_SERVICIO"], "ORDEN" => $registro_actual["ORDEN"] - 1]);
		$database->update("TBL_CUSTOM_VINDGROUP_CHECKLISTS", ["ORDEN" => $registro_actual["ORDEN"] - 1], ["ID_SERVICIO" => $registro_actual["ID_SERVICIO"], "ID" => $registro_actual["ID"]]);
	}

	if ($_REQUEST["pos"] == "abajo") {
		$database->update("TBL_CUSTOM_VINDGROUP_CHECKLISTS", ["ORDEN" => $registro_actual["ORDEN"]], ["ID_SERVICIO" => $registro_actual["ID_SERVICIO"], "ORDEN" => $registro_actual["ORDEN"] + 1]);
		$database->update("TBL_CUSTOM_VINDGROUP_CHECKLISTS", ["ORDEN" => $registro_actual["ORDEN"] + 1], ["ID_SERVICIO" => $registro_actual["ID_SERVICIO"], "ID" => $registro_actual["ID"]]);
	}

	print_r(json_encode($registro_actual));
}, $entidad . "_mover_pregunta");

// ================ MOVER ACTIVIDAD DE SERVICIO ================= 
$router->map('PUT', "$entidad/mover_actividad/", function () {
	global $database, $INSTANCIA, $USUARIO;
	$bitacora = new VndOperationLog("PUT /mover_actividad/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();

	$registro_actual = $database->get("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_CATALOGO", "*", ["ID" => $_REQUEST["actividad"]]);
	$orden_min = 1;
	$orden_max = $database->max(
		"TBL_CUSTOM_VINDGROUP_ACTIVIDADES_CATALOGO",
		"ORDEN",
		[
			"ID_INSTANCIA" => $registro_actual["ID_INSTANCIA"],
			"ID_SERVICIO" => $registro_actual["ID_SERVICIO"]
		]
	);
	if ($_REQUEST["pos"] == "arriba") {
		$database->update("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_CATALOGO", ["ORDEN" => $registro_actual["ORDEN"]], ["ID_SERVICIO" => $registro_actual["ID_SERVICIO"], "ORDEN" => $registro_actual["ORDEN"] - 1]);
		$database->update("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_CATALOGO", ["ORDEN" => $registro_actual["ORDEN"] - 1], ["ID_SERVICIO" => $registro_actual["ID_SERVICIO"], "ID" => $registro_actual["ID"]]);
	}

	if ($_REQUEST["pos"] == "abajo") {
		$database->update("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_CATALOGO", ["ORDEN" => $registro_actual["ORDEN"]], ["ID_SERVICIO" => $registro_actual["ID_SERVICIO"], "ORDEN" => $registro_actual["ORDEN"] + 1]);
		$database->update("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_CATALOGO", ["ORDEN" => $registro_actual["ORDEN"] + 1], ["ID_SERVICIO" => $registro_actual["ID_SERVICIO"], "ID" => $registro_actual["ID"]]);
	}

	print_r(json_encode($registro_actual));
}, $entidad . "_mover_actividad");

// ================ QUITAR WTGS IN PROYECTO ================= 
$router->map('PUT', "$entidad/quitar_wtgs/", function () {
	global $database, $INSTANCIA, $USUARIO;
	$bitacora = new VndOperationLog("PUT /quitar_wtgs/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();

	$wtgs_quitar = $_REQUEST["wtgs"];
	$parque = $_REQUEST["parque"];
	$proyecto = $_REQUEST["proyecto"];
	$response = array("response" => "success");

	$ids = $database->select("TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES", "ID_AEROGENERADOR", ["ID_PROYECTO" => $proyecto]);

	for ($i = count($ids); $i >= count($ids) - $wtgs_quitar; $i--) {
		$data = $database->delete(
			"TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES", // FROM
			["ID_AEROGENERADOR" => $ids[$i]] //WHERE
		);
		$response["data"] = $data->errorInfo();
	}

	print_r(json_encode($response));
}, $entidad . "_quitar_wtgs");

// =================== DELETE CLIENTE =================== 
$router->map('DELETE', "$entidad/cliente/", function () {

	global $database, $USUARIO, $INSTANCIA;
	$bitacora = new VndOperationLog("DELETE /cliente/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();

	$id_cliente	= $_REQUEST["cliente"];
	$response = array("response" => "success");
	$data = $database->delete(
		"TBL_CUSTOM_VINDGROUP_CLIENTES", // FROM
		["ID" => $id_cliente] //WHERE
	);
	$response["data"] = $data->errorInfo();
	print_r(json_encode($response));
}, $entidad . "_delete_cliente");

// =================== DELETE MATERIAL =================== 
$router->map('DELETE', "$entidad/material/", function () {

	global $database, $USUARIO, $INSTANCIA;
	$bitacora = new VndOperationLog("DELETE /material/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$id_material	= $_REQUEST["material"];
	$response = array("response" => "success");
	$data = $database->delete(
		"TBL_CUSTOM_VINDGROUP_MATERIALES", // FROM
		["ID" => $id_material] //WHERE
	);
	$response["data"] = $data->errorInfo();
	print_r(json_encode($response));
}, $entidad . "_delete_material");

// =================== DELETE PROYECTO =================== 
$router->map('DELETE', "$entidad/proyecto/", function () {

	global $database, $USUARIO, $INSTANCIA;
	$bitacora = new VndOperationLog("DELETE /proyecto/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$id_proyecto = $_REQUEST["proyecto"];
	$response = array("response" => "success");
	$data = $database->delete(
		"TBL_CUSTOM_VINDGROUP_PROYECTOS", // FROM
		["ID" => $id_proyecto] //WHERE
	);
	$response["data"] = $data->errorInfo();
	print_r(json_encode($response));
}, $entidad . "_delete_proyecto");

// =================== DELETE TECNICO =================== 
$router->map('DELETE', "$entidad/tecnico/", function () {

	global $database, $USUARIO, $INSTANCIA;
	$bitacora = new VndOperationLog("DELETE /tecnico/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();

	$id_tecnico = $_REQUEST["tecnico"];
	$response = array("response" => "success");
	$data = $database->delete(
		"TBL_CUSTOM_VINDGROUP_TECNICOS", // FROM
		["ID" => $id_tecnico] //WHERE
	);
	$response["data"] = $data->errorInfo();
	print_r(json_encode($response));
}, $entidad . "_delete_tecnico");

// =================== UPDATE DELETE TECNICO ACTIVO =========================

$router->map('PUT', "$entidad/tecnico/activo/", function () {
	$id_tecnico = $_REQUEST["id"];
	global $database, $USUARIO, $INSTANCIA;
	$bitacora = new VndOperationLog("PUT /tecnico/activo/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$response = array("response" => "success");
	$data = $database->update(
		"TBL_CUSTOM_VINDGROUP_TECNICOS",
		[
			"ACTIVO" => 0
		],
		[
			"ID" => $id_tecnico
		]
	);
	//$response["data"] = $data->errorInfo();
	print_r(json_encode($response));
}, $entidad . "tecnico_activo_update");

// =================== GET TECNICOS IN PROYECTO =========================
$router->map('GET', "$entidad/tecnico/inproject/", function () {
	$id_tecnico = $_REQUEST["id"];
	$response = array("response" => "success");
	global /*$get_vindgroup_tecnicos_in_project*/ $database;

	$get_project_in_tecnicos = $database->query("SELECT TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS.ID_TECNICO,TBL_CUSTOM_VINDGROUP_PROYECTOS.NOMBRE FROM TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS INNER JOIN TBL_CUSTOM_VINDGROUP_TECNICOS ON TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS.ID_TECNICO = TBL_CUSTOM_VINDGROUP_TECNICOS.ID INNER JOIN TBL_CUSTOM_VINDGROUP_PROYECTOS ON TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS.ID_PROYECTO = TBL_CUSTOM_VINDGROUP_PROYECTOS.ID WHERE (TBL_CUSTOM_VINDGROUP_TECNICOS.ID = TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS.ID_TECNICO AND TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS.ID_PROYECTO = TBL_CUSTOM_VINDGROUP_PROYECTOS.ID ) AND TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS.ID_TECNICO = $id_tecnico ")->fetchAll();

	$response["data"] = $get_project_in_tecnicos;
	print_r(json_encode($response));
}, $entidad . "get_vindgroup_tecnicos_in_project");

// =================== GET TECNICOS IN PROYECTO =========================
$router->map('GET', "$entidad/tecnicos/actividades_dia/", function () {
	$id_proyecto = $_REQUEST["id_proyecto"];
	$fecha = $_REQUEST["fecha"];
	$response = array("response" => "success");
	global $database;

	$get_tecnicos_in_days = $database->select(
		"TBL_CUSTOM_VINDGROUP_PROYECTO_DIAS_TECNICOS",
		["[><]TBL_CUSTOM_VINDGROUP_TECNICOS" => ["ID_TECNICO" => "ID"]],
		["ID_TECNICO", "NOMBRE"],
		["FECHA" => $fecha, "ID_PROYECTO" => $id_proyecto, "DISPONIBLE" => 0, "ARCHIVADO" => 0]
	);
	$tecnicos = count($get_tecnicos_in_days);

	$response["data"] = $tecnicos;
	$response["tecnicos"] = $get_tecnicos_in_days;
	print_r(json_encode($response));
}, $entidad . "get_vindgroup_tecnicos_actividades_dia");

// =================== GET COMENTARIOS =========================	
$router->map('GET', "$entidad/comentarios/cotizacion/", function () {

	global $database;
	$id_comentario = $_REQUEST["id"];
	$cotizacion = $database->select(
		"TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION",
		[
			"[><]TBL_CUSTOM_VINDGROUP_EMPRESAS" => ["ID_EMPRESA" => "ID"],
		],
		[
			"TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.ID",
			"TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.NOMBRE",
			"TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.FECHA_CREACION",
			"TBL_CUSTOM_VINDGROUP_EMPRESAS.NOMBRE(EMPRESA)",
			"TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.CODIGO",

		],
		["TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.ID" => $id_comentario]
	);
	$comentarios = $database->select(
		"TBL_CUSTOM_VINDGROUP_COTIZACION_COMENTARIOS",
		"*",
		["ID_COTIZACION" => $id_comentario]
	);
	
	$response["response"] = "success";
	$response["COMENTARIOS"] = $comentarios;
	$response["COTIZACION"] = $cotizacion;

	print_r(json_encode($response));
}, $entidad . "_get_comentario");

// =================== DELETE SERVICIO =================== 
$router->map('DELETE', "$entidad/servicio/", function () {

	global $database, $USUARIO, $INSTANCIA;
	$bitacora = new VndOperationLog("DELETE /servicio/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();

	$id_servicio	= $_REQUEST["servicio"];
	$response = array("response" => "success");
	$data = $database->delete(
		"TBL_CUSTOM_VINDGROUP_SERVICIOS", // FROM
		["ID" => $id_servicio] //WHERE
	);
	$response["data"] = $data->errorInfo();
	print_r(json_encode($response));
}, $entidad . "_delete_servicio");

// =================== DELETE MATERIAL IN PROYECTO =================== 
$router->map('DELETE', "$entidad/material_in_project/", function () {

	global $database, $USUARIO, $INSTANCIA;
	$bitacora = new VndOperationLog("DELETE /material_in_project/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();

	$id_proyecto = $_REQUEST["proyecto"];
	$id_material = $_REQUEST["material"];
	$response = array("response" => "success");
	$data = $database->delete(
		"TBL_CUSTOM_VINDGROUP_PROYECTO_MATERIALES", // FROM
		["ID_PROYECTO" => $id_proyecto, "ID_MATERIAL" => $id_material] //WHERE
	);
	$response["data"] = $data->errorInfo();
	print_r(json_encode($response));
}, $entidad . "_delete_material_in_project");

// =================== DELETE TECNICO IN PROYECTO =================== 
$router->map('PUT', "$entidad/tecnico_in_project/", function () {

	global $database, $USUARIO, $INSTANCIA;
	$bitacora = new VndOperationLog("PUT /tecnico_in_project/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();

	$id_proyecto = $_REQUEST["proyecto"];
	$id_tecnico = $_REQUEST["tecnico"];
	$response = array("response" => "success");
	$data = $database->update("TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS", ["ARCHIVADO" => 1], ["ID_PROYECTO" => $id_proyecto, "ID_TECNICO" => $id_tecnico]);
	$response["data"] = $data;
	print_r(json_encode($response));
}, $entidad . "_delete_tecnico_in_project");

// =================== DELETE ACTIVIDAD IN PROYECTO =================== 
$router->map('DELETE', "$entidad/actividad_in_project/", function () {

	global $database, $USUARIO, $INSTANCIA;
	$bitacora = new VndOperationLog("DELETE /actividad_in_project/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();

	$id_actividad	= $_REQUEST["actividad"];
	$response = array("response" => "success");
	$data = $database->delete(
		"TBL_CUSTOM_VINDGROUP_ACTIVIDADES", // FROM
		["ID" => $id_actividad] //WHERE
	);
	$response["data"] = $data->errorInfo();
	print_r(json_encode($response));
}, $entidad . "_delete_actividad_in_project");

// =================== DELETE AEROGENERADOR =================== 
$router->map('DELETE', "$entidad/aerogenerador/", function () {

	global $database, $INSTANCIA, $USUARIO;
	$bitacora = new VndOperationLog("DELETE /aerogenerador/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$id_aerogenerador = $_REQUEST["aerogenerador"];
	$id_proyecto = $_REQUEST["proyecto"];
	$response = array("response" => "success");

	//eliminar la relacion del aerogenerador con el proyecto para que no se muestre
	$data = $database->delete(
		"TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES", // FROM
		["ID_AEROGENERADOR" => $id_aerogenerador] //WHERE
	);

	//quitar un aerogenerador al proyecto
	$data2 = $database->update("TBL_CUSTOM_VINDGROUP_PROYECTOS", [
		"WTGS[-]" => 1
	], [
		"ID" => $id_proyecto
	]);

	//pruebas para debbuguear los  errores de las tablas

	$response["data"] = $data->errorInfo();
	print_r(json_encode($response));
}, $entidad . "_delete_aerogenerador");

// ================ GET REPORTES DIARIOS ================= 
$router->map('GET', "$entidad/reportes_diarios/", function () {
	global  $database, $INSTANCIA;

	$reps = $database->select(
		"TBL_CUSTOM_VINDGROUP_REPORTES_DIARIOS",
		[
			"ID", "NOMBRE_PROYECTO", "FECHA_ACTIVIDADES", "FECHA_INICIO_PROYECTO", "NOMBRE_PARQUE",
			"TIPO_SERVICIO", "EQUIPO_DE_TRABAJO", "TIPO_AEROGENERADOR", "CANTIDAD_TECNICOS", "ACTIVIDADES"
		],
		["ID_INSTANCIA" => $INSTANCIA, "ORDER" => "FECHA_ACTIVIDADES"]
	);

	foreach ($reps as $key => $reporte) {
		$reporte["NOMBRE_PROYECTO"] = ['NOMBRE_PROYECTO' => $reporte["NOMBRE_PROYECTO"], 'ID' => $reporte["ID"]];
		$reporte["FECHA_ACTIVIDADES"] = $reporte["FECHA_ACTIVIDADES"];
		$reporte["FECHA_INICIO_PROYECTO"] = $reporte["FECHA_INICIO_PROYECTO"];
		$reporte["NOMBRE_PARQUE"] = $reporte["NOMBRE_PARQUE"];
		$reporte["TIPO_SERVICIO"] = $reporte["TIPO_SERVICIO"];
		$reporte["EQUIPO_DE_TRABAJO"] = $reporte["EQUIPO_DE_TRABAJO"];
		$reporte["TIPO_AEROGENERADOR"] = $reporte["TIPO_AEROGENERADOR"];
		$reporte["CANTIDAD_TECNICOS"] = $reporte["CANTIDAD_TECNICOS"];
		$reporte["ACTIVIDADES"] = $reporte["ACTIVIDADES"];
		$reps[$key] = $reporte;
	}
	$response["data"] = $reps;
	print_r(json_encode($response));
}, $entidad . "_get_reportes_diarios");

// ================ GET REPORTES DIARIOS BY WEEK (DATE RANGE) =================
$get_reportes_diarios_by_week = new GetDBOperation("TBL_CUSTOM_VINDGROUP_REPORTES_DIARIOS");
$get_reportes_diarios_by_week->columns = "*";
$get_reportes_diarios_by_weeK->where = ["ID_INSTANCIA" => $INSTANCIA, "FECHA_ACTIVIDADES[<>]" => [$_REQUEST["fi"], $_REQUEST["ff"]], "ORDER" => "FECHA_ACTIVIDADES"];
$router->map('GET', "$entidad/reportes_diarios_by_week/", function () {
	global $get_reportes_diarios_by_week;
	$response = $get_reportes_diarios_by_week->execute();
	print_r(json_encode($response));
}, $entidad . "_get_reportes_diarios_by_week");

// ================ GET REPORTES SEMANALES BY DATE RANGE  =================
$router->map('GET', "$entidad/reportes_semanales_by_date_range/", function () {
	global $database, $INSTANCIA;
	$response = ["response" => "success", "message" => "Datos Obtenidos", "data" => []];
	$semanas = [];

	$fecha_inicial = date_create($_REQUEST["fi"]);
	$fecha_final = date_create($_REQUEST["ff"]);
	$diff = date_diff($fecha_inicial, $fecha_final);
	$semanas_diff = intval($diff->format("%a") / 7);

	$codigo = "F5-P25-VND";

	for ($i = 0; $i <= $semanas_diff; $i++) {
		$semana = new stdClass();
		$fecha_i = date('Y-m-d', strtotime($_REQUEST["fi"] . ' + ' . $i . ' week'));
		$fecha_f = date('Y-m-d', strtotime($fecha_i . ' + 6 days'));
		$semana->FECHA_INICIO = $fecha_i;
		$semana->FECHA_FINAL = $fecha_f;
		$semana->CODIGO = $codigo;
		if ($database->has("TBL_CUSTOM_VINDGROUP_REPORTES_DIARIOS", ["ID_INSTANCIA" => $INSTANCIA, "FECHA_ACTIVIDADES[<>]" => [$fecha_i, $fecha_f]])) {
			$semana->REPORTES_DIARIOS = true;
		} else {
			$semana->REPORTES_DIARIOS = false;
		}
		array_push($semanas, $semana);
	}

	$response["data"] = $semanas;
	print_r(json_encode($response));
}, $entidad . "get_reportes_semanales_by_date_range");


// =================== GET ALL EVIDENCIAS BY ACTIVIDAD =================== 
$get_vindgroup_evidencias_by_actividad = new GetDBOperation("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_EVIDENCIAS");
$get_vindgroup_evidencias_by_actividad->columns = ["ID", "EVIDENCIA"];
$get_vindgroup_evidencias_by_actividad->where = ["ID_INSTANCIA" => $INSTANCIA, "ID_ACTIVIDAD " => $_REQUEST["actividad"]];
$router->map('GET', "$entidad/evidencias_by_actividad/", function () {
	global $get_vindgroup_evidencias_by_actividad;
	$response = $get_vindgroup_evidencias_by_actividad->execute();
	print_r(json_encode($response));
}, $entidad . "_get_vindgroup_evidencias_by_actividad");

// =================== GET ALL PREGUNTAS JOIN RESPUESTAS BY PROYECTO-TECNICO =================== 
$get_vindgroup_preguntas_by_proyecto = new GetDBOperation("TBL_CUSTOM_VINDGROUP_PREGUNTAS");
$get_vindgroup_preguntas_by_proyecto->columns = ["TBL_CUSTOM_VINDGROUP_PREGUNTAS.ID(ID_PREGUNTA)", "TBL_CUSTOM_VINDGROUP_PREGUNTAS.PREGUNTA", "TBL_CUSTOM_VINDGROUP_PREGUNTAS.EVIDENCIA"];
$get_vindgroup_preguntas_by_proyecto->where = ["TBL_CUSTOM_VINDGROUP_PREGUNTAS.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_VINDGROUP_PREGUNTAS.ID_PROYECTO" => $_REQUEST["proyecto"], "TBL_CUSTOM_VINDGROUP_PREGUNTAS.ACTIVO" => 1, "ORDER" => "ORDEN"];
$router->map('GET', "$entidad/preguntas_by_proyecto_tecnico/", function () {
	global $get_vindgroup_preguntas_by_proyecto, $database, $INSTANCIA;
	$response = $get_vindgroup_preguntas_by_proyecto->execute();
	$preguntas = $response["response"] === "success" ? $response["data"] : [];
	foreach ($preguntas as $key => $p) {
		$respuesta = $database->get("TBL_CUSTOM_VINDGROUP_RESPUESTAS", ["ID(ID_RESPUESTA)", "RESPUESTA", "EVIDENCIA(EVIDENCIA_RESPUESTA)"], ["ID_INSTANCIA" => $INSTANCIA, "ID_PREGUNTA" => $p["ID_PREGUNTA"], "ID_TECNICO" => $_REQUEST["tecnico"]]);
		if ($respuesta) {
			$preguntas[$key]["ID_RESPUESTA"] = $respuesta["ID_RESPUESTA"];
			$preguntas[$key]["RESPUESTA"] = $respuesta["RESPUESTA"];
			$preguntas[$key]["EVIDENCIA_RESPUESTA"] = $respuesta["EVIDENCIA_RESPUESTA"];
		} else {
			$preguntas[$key]["ID_RESPUESTA"] = null;
			$preguntas[$key]["RESPUESTA"] = '';
			$preguntas[$key]["EVIDENCIA_RESPUESTA"] = null;
		}
	}
	if (count($preguntas) > 0) $response["data"] = $preguntas;
	print_r(json_encode($response));
}, $entidad . "_get_vindgroup_preguntas_by_proyecto");

// =================== INSERT PROYECTO_WGTS ===================
$router->map('POST', "$entidad/proyecto_wgts/", function () {
	global $database, $INSTANCIA, $USUARIO;
	$bitacora = new VndOperationLog("POST /proyecto_wgts/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();

	$json = file_get_contents("php://input");
	$proyecto = json_decode($json);
	$response = [];

	$id_proyecto = $proyecto->ID_PROYECTO;
	$data_proyecto = $database->get("TBL_CUSTOM_VINDGROUP_PROYECTOS", "*", ["ID" => $proyecto->ID_PROYECTO, "ID_INSTANCIA" => $INSTANCIA]);
	$WTGS = $data_proyecto["WTGS"] + $proyecto->WTGS;
	$id_aerogenerador = $database->get("TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES", "ID_AEROGENERADOR", ["ID_PROYECTO" => $id_proyecto]);
	$actividades_serv = $database->select("TBL_CUSTOM_VINDGROUP_ACTIVIDADES", "*", ["ID_AEROGENERADOR" => $id_aerogenerador, "ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1, "ARCHIVADO" => 0]);
	$checklist_serv = $database->select("TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES", "*", ["ID_AEROGENERADOR" => $id_aerogenerador, "ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1, "ARCHIVADO" => 0]);
	$database->update("TBL_CUSTOM_VINDGROUP_PROYECTOS", ["WTGS" => $WTGS], ["ID" => $proyecto->ID_PROYECTO, "ID_INSTANCIA" => $INSTANCIA]);
	//var_dump($database->last());
	$ids_wtgs = [];
	for ($i = 0; $i < $proyecto->WTGS; $i++) {
		$indice_nombre = $data_proyecto["WTGS"] + $i;
		$database->insert(
			"TBL_CUSTOM_VINDGROUP_AEROGENERADORES",
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_PARQUE" => $data_proyecto["ID_PARQUE"],
				"NOMBRE" => "WTG" . $id_proyecto . $indice_nombre
			]
		);

		$id_wtg = $database->id();
		array_push($ids_wtgs, $id_wtg);
		$database->insert(
			"TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES",
			[
				"ID_PROYECTO" => $id_proyecto,
				"ID_AEROGENERADOR" => $id_wtg
			]
		);
		//var_dump($database->last());
		foreach ($actividades_serv as $key => $value) {
			$database->insert(
				"TBL_CUSTOM_VINDGROUP_ACTIVIDADES",
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_PROYECTO" => $id_proyecto,
					"ID_AEROGENERADOR" => $id_wtg,
					"ACTIVIDAD" => $value["ACTIVIDAD"],
					"EVIDENCIA" => $value["EVIDENCIA"],
					"ORDEN" => $value["ORDEN"]
				]

			);

			$data = $database->last();
		}
		foreach ($checklist_serv as $key => $value) {
			$database->insert(
				"TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES",
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_PROYECTO" => $id_proyecto,
					"ID_AEROGENERADOR" => $id_wtg,
					"PREGUNTA" => $value["PREGUNTA"],
					"EVIDENCIA" => $value["EVIDENCIA"],
					"ORDEN" => $value["ORDEN"]
				]
			);
		}
	}
	$response = ["response" => "success", "message" => "Datos agregados", "data" => $data];
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "No se insertaron registro(s)", "error" => $database->error()[2]];
	}
	print_r(json_encode($response));
}, $entidad . "_insert_proyecto_wgts");

//================= GET PREGUNTAS IF EXIST (AEROGENERADOR BY PROYECT) ==================
$router->map('GET', "$entidad/aerogenerador_by_proyecto/", function () {
	global $database, $INSTANCIA;
	$id_servicio = $database->get("TBL_CUSTOM_VINDGROUP_PROYECTOS", "ID_SERVICIO", ["ID" => $_REQUEST["id_proyecto"], "ID_SERVICIO[!]" => null]);
	if ($id_servicio) {
		$id_aerogenerador = $database->get("TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES", "ID_AEROGENERADOR", ["ID_PROYECTO" => $_REQUEST["id_proyecto"]]);
		$actividades = $database->select("TBL_CUSTOM_VINDGROUP_ACTIVIDADES", ["ID", "ID_INSTANCIA", "ID_PROYECTO", "ID_AEROGENERADOR", "ACTIVIDAD", "ORDEN", "ACTIVO[Int]"], ["ID_AEROGENERADOR" => $id_aerogenerador, "ARCHIVADO" => 0]);
		//var_dump($database->last());
		$preguntas = $database->select("TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES", ["ID", "ID_INSTANCIA", "ID_PROYECTO", "PREGUNTA", "ORDEN", "ACTIVO[Int]"], ["ID_AEROGENERADOR" => $id_aerogenerador, "ARCHIVADO" => 0]);
		$response = ["response" => "success"];
		if ($preguntas || $actividades) {
			$response = ["response" => "success", "message" => "Datos obtenidos", "data" => ["actividades" => $actividades, "preguntas" => $preguntas, "id_aerogenerador" => $id_aerogenerador, "id_servicio" => $id_servicio]];
			$response["data"]["servicio"] = $database->get("TBL_CUSTOM_VINDGROUP_SERVICIOS", "NOMBRE", ["ID" => $id_servicio]);
		}
	} else {
		$response = ["response" => "error", "message" => "No se encontraron registros", "data" => []];
	}

	print_r(json_encode($response));
}, $entidad . "_aerogenerador_by_proyecto");

//================= PUT ACTULIZAR SERVICIO ==================
$router->map('PUT', "$entidad/actulizar_servicio/", function () {
	global $database, $INSTANCIA, $USUARIO;
	$bitacora = new VndOperationLog("PUT /actulizar_servicio/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$json = file_get_contents("php://input");
	$proyecto = json_decode($json);
	$preguntas = $proyecto->PREGUNTAS;
	$id_proyecto = $proyecto->ID;
	$actividades = $proyecto->ACTIVIDADES;
	foreach ($preguntas as $key => $value) {
		$orden = $value->ORDEN;
		$activo = $value->ACTIVO;
		//Si es una pregunta existente actualizar info solamente
		if ($database->has("TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES", ["ID_INSTANCIA" => $INSTANCIA, "ID_PROYECTO" => $id_proyecto, "ORDEN" => $orden, "ARCHIVADO" => 0])) {
			$database->update(
				"TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES",
				[
					"ACTIVO" => $activo,
					"TIPO_EVIDENCIA" => $value->TIPO_EVIDENCIA,
					"EVIDENCIA" => $value->EVIDENCIA
				],
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_PROYECTO" => $id_proyecto,
					"ORDEN" => $orden,
					"ARCHIVADO" => 0
				]
			);
		} else { //Si es pregunta nueva insertarla
			$idAeros = $database->query(
				"SELECT DISTINCT(ID_AEROGENERADOR) FROM TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES WHERE ID_PROYECTO = :id_proyecto",
				[
					":id_proyecto" => $id_proyecto
				]
			)->fetchAll();
			foreach ($idAeros as $key1 => $aero) {
				$id_aero = $aero["ID_AEROGENERADOR"];
				$database->insert(
					"TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES",
					[
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_PROYECTO" => $id_proyecto,
						"ID_AEROGENERADOR" => $id_aero,
						"PREGUNTA" => $value->PREGUNTA,
						"EVIDENCIA" => $value->EVIDENCIA,
						"ORDEN" => $orden,
						"ACTIVO" => $activo,
						"TIPO_EVIDENCIA" => $value->TIPO_EVIDENCIA
					]
				);
			}
		}
	}
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "No se actualizaron registro(s)", "error" => $database->error()[2]];
	}
	foreach ($actividades as $key => $value) {
		$orden = $value->ORDEN;
		$activo = $value->ACTIVO;
		$database->update(
			"TBL_CUSTOM_VINDGROUP_ACTIVIDADES",
			[
				"ACTIVO" => $activo
			],
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_PROYECTO" => $id_proyecto,
				"ORDEN" => $orden,
				"ARCHIVADO" => 0
			]
		);
	}
	$response = ["response" => "success", "message" => "Datos actualizados", "data" => []];
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "No se actualizaron registro(s)", "error" => $database->error()[2]];
	}
	print_r(json_encode($response));
}, $entidad . "_actulizar_servicioo");
//================= INSERTAR AEROGENERADORES ==================
$router->map('POST', "$entidad/insertar_aerogeneradores/", function () {
	global $database, $INSTANCIA, $USUARIO;
	$bitacora = new VndOperationLog("POST /insertar_aerogeneradores/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$json = file_get_contents("php://input");
	$proyecto = json_decode($json);
	/* var_dump($proyecto); */
	$id_proyecto = $proyecto->PROYECTO;
	$data_proyecto = $database->get("TBL_CUSTOM_VINDGROUP_PROYECTOS", "*", ["ID" => $id_proyecto]);
	$N_aerogeneredores = $data_proyecto['WTGS'];
	$actividades_serv = $proyecto->ACTIVIDADES;
	$checklist_serv = $proyecto->PREGUNTAS;
	$id_servicio = $proyecto->SERVICIO;
	$codigo = $proyecto->CODIGO;
	$response = ["response" => "success", "message" => "Datos obtenidos", "data" => []];

	for ($i = 0; $i < $N_aerogeneredores; $i++) {
		$database->insert(
			"TBL_CUSTOM_VINDGROUP_AEROGENERADORES",
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_PARQUE" => $data_proyecto["ID_PARQUE"],
				"NOMBRE" => "WTG" . $id_proyecto . $i
			]
		);
		if ($database->error()[1] > 0) {
			$response = ["response" => "error", "message" => "No se pudo insertar registro(s)", "error" => $database->error()[2]];
		}
		$id_wtg = $database->id();
		//array_push($ids_wtgs, $id_wtg);
		$database->insert(
			"TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES",
			[
				"ID_PROYECTO" => $id_proyecto,
				"ID_AEROGENERADOR" => $id_wtg
			]
		);
		foreach ($actividades_serv as $key => $value) {
			$database->insert(
				"TBL_CUSTOM_VINDGROUP_ACTIVIDADES",
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_PROYECTO" => $id_proyecto,
					"ID_AEROGENERADOR" => $id_wtg,
					"ACTIVIDAD" => $value->ACTIVIDAD,
					"EVIDENCIA" => $value->EVIDENCIA,
					"ORDEN" => $value->ORDEN,
					"ACTIVO" => $value->ACTIVO
				]
			);
			/* var_dump($value->ACTIVIDAD); */
		}
		foreach ($checklist_serv as $key => $value) {
			$database->insert(
				"TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES",
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_PROYECTO" => $id_proyecto,
					"ID_AEROGENERADOR" => $id_wtg,
					"PREGUNTA" => $value->PREGUNTA,
					"EVIDENCIA" => $value->EVIDENCIA,
					"ORDEN" => $value->ORDEN,
					"ACTIVO" => $value->ACTIVO,
					"TIPO_EVIDENCIA" => $value->TIPO_EVIDENCIA
				]
			);
		}
	}
	//update servicio in proyecto
	$database->update(
		"TBL_CUSTOM_VINDGROUP_PROYECTOS",
		[
			"ID_SERVICIO" => $id_servicio,
			"CODIGO" => $codigo
		],
		[
			"ID" => $id_proyecto
		]
	);

	//Agregar palas a los aerogeneradores
	$respuesta = $database->action(function($database) use ($id_proyecto,&$lista_aerogeneradores, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO)
	{
		$nombre_palas = ["A", "B", "C"];
		$lista_aerogeneradores = $database->select("TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES",
														[
															"[><]TBL_CUSTOM_VINDGROUP_PROYECTOS" => ["ID_PROYECTO" => "ID"],
														],
														[
															"TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES.ID_AEROGENERADOR",
															"TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES.ID_PROYECTO",
															"TBL_CUSTOM_VINDGROUP_PROYECTOS.NOMBRE"
														],
														[
															"TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES.ID_PROYECTO" => $id_proyecto,
															"TBL_CUSTOM_VINDGROUP_PROYECTOS.ACTIVO" => 1,

														]);
		// Obtener información del error
		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}
		
		foreach ($lista_aerogeneradores as $key => $value) {
			foreach ($nombre_palas as $key1 => $value1) 
			{
				//comprobar si ya tienen palas los aerogeneradores
				$palas = $database->has("TBL_CUSTOM_VINDGROUP_AEROGENERADORES_COMPONENTES",
											[
												"[><]TBL_CUSTOM_VINDGROUP_COMPONENTES" => ["ID_COMPONENTE" => "ID"],
											], 
											[
												"TBL_CUSTOM_VINDGROUP_COMPONENTES.NOMBRE" => $value1,
												"TBL_CUSTOM_VINDGROUP_AEROGENERADORES_COMPONENTES.ID_AEROGENERADOR" => $value["ID_AEROGENERADOR"],
											]
				);
				// Obtener información del error
				$error_info = $database->error();
				if ($error_info[2])
				{
					$codigo_error = $error_info[1];
					$mensaje_error = $error_info[2];
					return false;
				}

				if (!$palas) 
				{
					//insertar palas
					$database->insert("TBL_CUSTOM_VINDGROUP_COMPONENTES", 
										[
											"ID_INSTANCIA" => $INSTANCIA,
											"NOMBRE" => $value1,
											"TIPO" => "PALAS"
										]
					);
					// Obtener información del error
					$error_info = $database->error(); 
					if ($error_info[2])
					{
						$codigo_error = $error_info[1];
						$mensaje_error = $error_info[2];
						return false;
					}
					$id_pala = $database->id();
					$database->insert("TBL_CUSTOM_VINDGROUP_AEROGENERADORES_COMPONENTES", 
										[
											"ID_INSTANCIA" => $INSTANCIA,
											"ID_AEROGENERADOR" => $value["ID_AEROGENERADOR"],
											"ID_COMPONENTE" => $id_pala,
										]
					);
					// Obtener información del error
					$error_info = $database->error();
					if ($error_info[2])
					{
						$codigo_error = $error_info[1];
						$mensaje_error = $error_info[2];
						return false;
					}
				}
			}
				
		}
		return true;	
	},true);


	if($respuesta)
	{
		$response["response"] = "success";
		$response["title"] = "¡Datos actualizados!";
		$response["message"] = "Se han actualizado los datos del proyecto correctamente.";
	}
	else
	{
		$response["response"] = "error";
		$response["title"] = "!No logramos obtener los aerogeneradores!";
		$response["message"] = "Hubo problemas internos al intentar obtener los aerogeneradores del proyecto. <br> Código de error: <strong>". 
								$codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
								" <br><strong>Contacte a su administrador y envie una captura del error.</strong>";
	}
	print_r(json_encode($response));
}, $entidad . "_insertar_aerogeneradores");
//================= GET SINGLE PROYECTO ==================
$router->map('GET', "$entidad/get_proyecto/", function () {
	global $database, $INSTANCIA, $USUARIO;

	$bitacora = new VndOperationLog("GET /get_proyecto/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();

	$data = $database->get("TBL_CUSTOM_VINDGROUP_PROYECTOS", "*", ["ID" => $_REQUEST["id"]]);
	$response = ["response" => "success", "message" => "Datos obtenidos", "data" => $data];
	print_r(json_encode($response));
}, $entidad . "_get_proyecto");
//================= UPDATE SERVICIO PROYECTO ==================
$router->map('PUT', "$entidad/update_servicio_proyecto/", function () {
	global $database, $INSTANCIA, $USUARIO;
	$bitacora = new VndOperationLog("PUT /update_servicio_proyecto/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$json = file_get_contents("php://input");
	$proyecto = json_decode($json);
	$id_proyecto = $proyecto->PROYECTO;
	$data_proyecto = $database->get("TBL_CUSTOM_VINDGROUP_PROYECTOS", "*", ["ID" => $id_proyecto]);
	$N_aerogeneredores = $data_proyecto['WTGS'];
	$actividades_serv = $proyecto->ACTIVIDADES;
	$checklist_serv = $proyecto->PREGUNTAS;
	$id_servicio = $proyecto->SERVICIO;
	$codigo = $proyecto->CODIGO;
	$aerogeneradores = $database->select("TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES", "ID_AEROGENERADOR", ["ID_PROYECTO" => $id_proyecto]);
	//archivar actividades
	$database->update(
		"TBL_CUSTOM_VINDGROUP_ACTIVIDADES",
		[
			"ARCHIVADO" => 1
		],
		[
			"ID_AEROGENERADOR" => $aerogeneradores,
			"ID_PROYECTO" => $id_proyecto
		]
	);
	$database->update(
		"TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES",
		[
			"ARCHIVADO" => 1
		],
		[
			"ID_AEROGENERADOR" => $aerogeneradores,
			"ID_PROYECTO" => $id_proyecto
		]
	);
	//var_dump($database->last());
	//archivar preguntas
	foreach ($aerogeneradores as $key => $value) {
		$id_wtg = $value;
		//array_push($ids_wtgs, $id_wtg);
		foreach ($actividades_serv as $key => $value) {
			$database->insert(
				"TBL_CUSTOM_VINDGROUP_ACTIVIDADES",
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_PROYECTO" => $id_proyecto,
					"ID_AEROGENERADOR" => $id_wtg,
					"ACTIVIDAD" => $value->ACTIVIDAD,
					"EVIDENCIA" => $value->EVIDENCIA,
					"ORDEN" => $value->ORDEN,
					"ACTIVO" => $value->ACTIVO
				]
			);
			/* var_dump($value->ACTIVIDAD); */
		}
		foreach ($checklist_serv as $key => $value) {
			$database->insert(
				"TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES",
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_PROYECTO" => $id_proyecto,
					"ID_AEROGENERADOR" => $id_wtg,
					"PREGUNTA" => $value->PREGUNTA,
					"EVIDENCIA" => $value->EVIDENCIA,
					"ORDEN" => $value->ORDEN,
					"ACTIVO" => $value->ACTIVO,
					"TIPO_EVIDENCIA" => $value->TIPO_EVIDENCIA
				]
			);
		}
	}
	$database->update(
		"TBL_CUSTOM_VINDGROUP_PROYECTOS",
		[
			"ID_SERVICIO" => $id_servicio,
			"CODIGO" => $codigo
		],
		[
			"ID" => $id_proyecto
		]
	);


	//actualizar servicio

	$response = ["response" => "success", "message" => "Datos actualizados", "data" => []];
	print_r(json_encode($response));
}, $entidad . "_update_servicio_proyecto");


//===================== DELETE ACTIVIDAD =====================================
$router->map('DELETE', "$entidad/actividad-servicio/", function () {
	global $response, $database, $INSTANCIA, $USUARIO;
	$bitacora = new VndOperationLog("DELETE /actividad-servicio/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$response = ["response" => "success", "message" => "Dato(s) Actualizado(s)"];

	$database->action(function ($database) {
		global $response, $INSTANCIA;
		$errores = false;
		$id_actividad	= $_REQUEST["actividad"];

		$database->update("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_CATALOGO", ["ARCHIVADO" => 1], ["ID_INSTANCIA" => $INSTANCIA, "ID" => $id_actividad]);
		if ($database->error()[2]) { //error en db
			$response = ["response" => "error", "message" => $database->error()[2]];
			return false;
		}
		$id_servicio = $_REQUEST["id"];

		$actividades2 = $database->select("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_CATALOGO", ["ID"], ["ID_INSTANCIA" => $INSTANCIA, "ID_SERVICIO" => $id_servicio, "ARCHIVADO" => 0, "ORDER" => "ORDEN"]);
		// Reestablecer orden
		foreach ($actividades2 as $key => $value) {
			$orden = $key + 1;
			$database->update("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_CATALOGO", ["ORDEN" => $orden], ["ID" => $value, "ID_INSTANCIA" => $INSTANCIA]);
			if ($database->error()[1] > 0) {
				$response = ["response" => "error", "message" => $database->error()[2]];
				$error = true;
				break;
			}
		}
		if ($errores) {
			return false;
		}
	});
	print_r(json_encode($response));
}, $entidad . "_delete_act");

//===================== DELETE PREGUNTA =====================================
$router->map('DELETE', "$entidad/pregunta-servicio/", function () {
	global $response, $database, $INSTANCIA, $USUARIO;
	$bitacora = new VndOperationLog("DELETE /pregunta-serviciopregunta-servicio/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$response = ["response" => "success", "message" => "Dato(s) Actualizado(s)"];

	$database->action(function ($database) {
		global $response, $INSTANCIA;
		$errores = false;
		$id_pregunta	= $_REQUEST["pregunta"];

		$database->update("TBL_CUSTOM_VINDGROUP_CHECKLISTS", ["ARCHIVADO" => 1], ["ID_INSTANCIA" => $INSTANCIA, "ID" => $id_pregunta]);
		if ($database->error()[2]) { //error en db
			$response = ["response" => "error", "message" => $database->error()[2]];
			return false;
		}
		$id_servicio = $_REQUEST["id"];

		$preguntas = $database->select("TBL_CUSTOM_VINDGROUP_CHECKLISTS", ["ID"], ["ID_INSTANCIA" => $INSTANCIA, "ID_SERVICIO" => $id_servicio, "ARCHIVADO" => 0, "ORDER" => "ORDEN"]);
		// Reestablecer orden
		foreach ($preguntas as $key => $value) {
			$orden = $key + 1;
			$database->update("TBL_CUSTOM_VINDGROUP_CHECKLISTS", ["ORDEN" => $orden], ["ID" => $value, "ID_INSTANCIA" => $INSTANCIA]);
			if ($database->error()[1] > 0) {
				$response = ["response" => "error", "message" => $database->error()[2]];
				$error = true;
				break;
			}
		}
		if ($errores) {
			return false;
		}
	});
	print_r(json_encode($response));
}, $entidad . "_delete_preg");

// =============== UPLOAD EXCEL WTGS ==================

$router->map('POST', "$entidad/upload/bulk/aerogeneradores/", function () {
	global $database, $TOKEN, $INSTANCIA, $global_repopath, $USUARIO;
	$bitacora = new VndOperationLog("POST /upload/bulk/aerogeneradores/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();

	$output_dir = $global_repopath . '/bulk_insert/vindgroup/aerogeneradores';
	//$output_dir = $global_repopath . '/bulk_insert/vindgroup/aerogeneradores';;
	//print_r(scandir($output_dir));
	//print($output_dir);
	//print($_FILES["myFile"]);
	if (isset($_FILES["myFile"])) {
		$ret = array();

		$response = array();

		$error = $_FILES["myFile"]["error"];

		if (!is_array($_FILES["myFile"]["name"])) //single file
		{
			$ext = pathinfo($_FILES["myFile"]["name"], PATHINFO_EXTENSION);
			$fileName = $TOKEN . "." . $ext;
			$fileExists = $output_dir . "/" . $fileName;

			if (file_exists($fileExists)) {
				$response["response"] = "error";
				$response["message"] = "Hay un archivo en proceso";
				echo json_encode($response);
				die();
			}
			$moved = move_uploaded_file($_FILES["myFile"]["tmp_name"], $output_dir . "/" . $fileName);
			if ($moved) {
				$response["response"] = "success";
				$response["message"] = "El archivo se ha guardado correctamente";
				$response["filename"] = $fileName;
				echo json_encode($response);
			} else {
				$response["response"] = "error";
				$response["message"] = "No se ha podido cargar el archivo";
				echo json_encode($response);
			}
		} else  //Multiple files, file[]
		{
			$response["response"] = "error";
			$response["message"] = "No se aceptan multiples archivos";
			echo json_encode($response);
			die();
		}
	}
}, $entidad . "_upload__bulk_aerogeneradores");

// ================ CARGA MASIVA DE WGTS DESDE EXCEL  ================= 
$router->map('POST', "$entidad/bulk/aerogeneradores/", function () {

	global $global_repopath, $database, $INSTANCIA, $USUARIO;
	$bitacora = new VndOperationLog("POST /bulk/aerogeneradores/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	global $inputFileName, $sheet_data, $i_columnas, $columnas_adicionales, $registros_insertados, $registros_actualizados, $lineas_de_error, $wtg;
	$response = [];
	$json = file_get_contents("php://input");
	$wtg =	json_decode($json);
	$inputFileType = 'Xlsx';
	$inputFileName = $global_repopath . '/bulk_insert/vindgroup/aerogeneradores/' . $wtg->FILE;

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

	$columnas_requeridas = ["NOMBRE", "PARQUE"];
	$columnas_opcionales = ["FABRICANTE", "CONTRATISTA", "UBICACION", "USUARIOS_ELEVADOR", "NUMERO_SERIE", "ULTIMA_INSPECCION", "PROXIMA_INSPECCION"];
	$columnas_adicionales = [];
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
		if (!in_array($columnas[$i], $columnas_opcionales) && !in_array($columnas[$i], $columnas_requeridas) && $columnas[$i] != "") {
			array_push($columnas_adicionales, $columnas[$i]); // Obtener columnas no requeridas ni opcionales
		}
	}

	$registros_insertados = 0;
	$registros_actualizados = 0;
	$lineas_de_error = [];
	// Crea un rollback, en caso de algun error no inserta o actualiza los datos
	$database->action(function ($database) {
		// se acceden a las variables del scope
		global $INSTANCIA, $USUARIO, $inputFileName, $sheet_data, $i_columnas, $columnas_adicionales, $registros_insertados, $registros_actualizados, $lineas_de_error, $wtg;
		for ($i = 1; $i < count($sheet_data); $i++) {
			if (is_null($sheet_data[$i][0])) {
				break;
			}
			$id_parque = $database->get("TBL_CUSTOM_VINDGROUP_PARQUES", "ID", ["PARQUE" => $sheet_data[$i][$i_columnas["PARQUE"]]]);

			if ($id_parque) {
				$id_aerogenerador = $database->get("TBL_CUSTOM_VINDGROUP_AEROGENERADORES", "ID", ["NOMBRE" => $sheet_data[$i][$i_columnas["NOMBRE"]]]);
				if (!$id_aerogenerador) {
					$to_insert = [
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_PARQUE" => $id_parque,
						"NOMBRE" => $sheet_data[$i][$i_columnas["NOMBRE"]],
						"FABRICANTE" => $sheet_data[$i][$i_columnas["FABRICANTE"]],
						"CONTRATISTA" => $sheet_data[$i][$i_columnas["CONTRATISTA"]],
						"UBICACION" => $sheet_data[$i][$i_columnas["UBICACION"]],
						"USUARIOS_ELEVADOR" => $sheet_data[$i][$i_columnas["USUARIOS_ELEVADOR"]],
						"NUMERO_SERIE" => $sheet_data[$i][$i_columnas["NUMERO_SERIE"]],
						"ULTIMA_INSPECCION" => $sheet_data[$i][$i_columnas["ULTIMA_INSPECCION"]],
						"PROXIMA_INSPECCION" => $sheet_data[$i][$i_columnas["PROXIMA_INSPECCION"]],
					];
					$database->insert("TBL_CUSTOM_VINDGROUP_AEROGENERADORES", $to_insert);
					$registros_insertados++;
					if ($database->error()[1] > 0) {
						array_push($lineas_de_error, ["linea" => $i + 1, "message" => $database->error()[2]]);
					}
				} else if ($wtg->METODO_EXISTENCIAS) {
					$to_update = [
						"ID_PARQUE" => $id_parque,
						"FABRICANTE" => $sheet_data[$i][$i_columnas["FABRICANTE"]],
						"CONTRATISTA" => $sheet_data[$i][$i_columnas["CONTRATISTA"]],
						"UBICACION" => $sheet_data[$i][$i_columnas["UBICACION"]],
						"USUARIOS_ELEVADOR" => $sheet_data[$i][$i_columnas["USUARIOS_ELEVADOR"]],
						"NUMERO_SERIE" => $sheet_data[$i][$i_columnas["NUMERO_SERIE"]],
						"ULTIMA_INSPECCION" => $sheet_data[$i][$i_columnas["ULTIMA_INSPECCION"]],
						"PROXIMA_INSPECCION" => $sheet_data[$i][$i_columnas["PROXIMA_INSPECCION"]],
					];
					$database->update("TBL_CUSTOM_VINDGROUP_AEROGENERADORES", $to_update, ["ID" => $id_aerogenerador]);
					$registros_actualizados++;
				} else {
					array_push($lineas_de_error, ["linea" => ($i + 1) . " El aerogenerador ya existe", "message" => "El aerogenerador ya existe"]);
				}
			} else {

				array_push($lineas_de_error, ["linea" => ($i + 1) . " El parque no existe", "message" => "El parque no existe"]);
			}
		}
		if (count($lineas_de_error) > 0) {
			$response = [
				"response" => "error",
				"message" => (object) $lineas_de_error,
				"count" => count($lineas_de_error)
			];
			print_r(json_encode($response));
			unlink($inputFileName);
			return false;
		}
		if (count($sku_duplicados) > 0) {
			$response["response"] = "error";
			$response["message"] = "El archivo contine SKU duplicado(s): " . implode(",", $sku_duplicados);
			print_r(json_encode($response));
			unlink($inputFileName);
			return false;
		}
	});
	// valida que no existan errores
	if (count($lineas_de_error) == 0 && $sku_cantidad == 0) {
		$response["response"] = "success";
		$response["message"] = "Carga de productos exitosa";
		$response["insertados"] = $registros_insertados;
		$response["actualizados"] = $registros_actualizados;
		print_r(json_encode($response));
		unlink($inputFileName);
	}
}, $entidad . "_inventario_bulk_productos");

// =================== GET ALL PROYECTOS-COTIZADOR =================== 
$router->map('GET', "$entidad/proyectos-cotizador/", function () {

	global $database, $INSTANCIA;

	$response = [];
	$data = [];
	$cat = $_REQUEST["cat"];
	$where_cat = [];
	$fecha_ini = $_REQUEST["fecha_ini"];
	$fecha_fin = $_REQUEST["fecha_fin"];
	$where = ["TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.ACTIVO" => 1, "ORDER" => ["TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.FECHA_CREACION" => "DESC"]];
	if ($cat != "") {
		$where_cat = ["TBL_CUSTOM_VINDGROUP_SERVICIOS.CATEGORIA" => $cat];
		$where = array_merge($where, $where_cat);
	}
	if ($fecha_ini != "" && $fecha_fin != "") {
		$where_cat = ["TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.FECHA_CREACION[<>]" => [$fecha_ini . " 00:00:00", $fecha_fin . " 23:59:59"]];
		$where = array_merge($where, $where_cat);
	}


	$join = ["[><]TBL_CUSTOM_VINDGROUP_CLIENTES" => ["ID_CLIENTE" => "ID"], "[><]TBL_CUSTOM_VINDGROUP_PARQUES" => ["ID_PARQUE" => "ID"], "[>]TBL_CUSTOM_VINDGROUP_SERVICIOS" => ["ID_SERVICIO" => "ID"], "[>]TBL_CUSTOM_VINDGROUP_ENCARGADOS" => ["ID_ENCARGADO" => "ID"]];
	$columns = ["COSTO_WTGS[Int]", "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.ID", "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.CODIGO", "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.NOMBRE", "TBL_CUSTOM_VINDGROUP_ENCARGADOS.NOMBRE (ENCARGADO)", "TBL_CUSTOM_VINDGROUP_CLIENTES.NOMBRE_CONTACTO (CLIENTE)", "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.ID_CLIENTE", "TBL_CUSTOM_VINDGROUP_PARQUES.PARQUE", "ID_PARQUE", "TBL_CUSTOM_VINDGROUP_SERVICIOS.NOMBRE (SERVICIO)", "ID_SERVICIO", "CATEGORIA", "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.FECHA_CREACION", "WTGS", "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.STATUS", "ENCARGADO_NOMBRE", "ENCARGADO_TELEFONO", "ENCARGADO_CORREO", "ENCARGADO_PUESTO", "SUBTOTAL"];
	$proyectos = $database->select("TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION", $join, $columns, $where);
	$response["last"] = $database->last();

	foreach ($proyectos as $key => $value) {
		$where = ["TBL_CUSTOM_VINDGROUP_PROYECTO_MATERIALES.ID_PROYECTO" => $value["ID"]];
		$join = ["[><]TBL_CUSTOM_VINDGROUP_MATERIALES" => ["ID_MATERIAL" => "ID"]];
		$columns = ["TBL_CUSTOM_VINDGROUP_MATERIALES.NOMBRE (MATERIAL)"];
		$materiales = $database->select("TBL_CUSTOM_VINDGROUP_PROYECTO_MATERIALES", $join, $columns, $where);
		$proyectos[$key]["MATERIALES"] = "";
		foreach ($materiales as $key2 => $value2) {
			$proyectos[$key]["MATERIALES"] = $value2["MATERIAL"] . ", " . $proyectos[$key]["MATERIALES"];
		}
	}
	foreach ($proyectos as $key => $value) {
		$where = ["TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS.ID_PROYECTO" => $value["ID"]];
		$join = ["[><]TBL_CUSTOM_VINDGROUP_TECNICOS" => ["ID_TECNICO" => "ID"]];
		$columns = ["TBL_CUSTOM_VINDGROUP_TECNICOS.NOMBRE (TECNICO)"];
		$tecnicos = $database->select("TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS", $join, $columns, $where);
		$proyectos[$key]["TECNICOS"] = "";
		foreach ($tecnicos as $key2 => $value2) {
			$proyectos[$key]["TECNICOS"] = $value2["TECNICO"] . ", " . $proyectos[$key]["TECNICOS"];
		}
	}
	foreach ($proyectos as $key => $value) {
		$costo = $database->sum("TBL_CUSTOM_VINDGROUP_COSTOS_PARTICULARES", "COSTO", ["ID_PROYECTO_COTIZACION" => $value["ID"], "ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1]);
		// SUMAR A COSTO DE PROYECTO
		//$proyectos[$key]["COSTO_WTGS"] = $proyectos[$key]["COSTO_WTGS"] + $costo * $value["WTGS"];
		$proyectos[$key]["COSTO_WTGS"] = $proyectos[$key]["SUBTOTAL"] + $costo;
		//CONTAR COSTOS EXTRAS TOTAL
		$costosExtras_total = $database->count("TBL_CUSTOM_VINDGROUP_COSTOS_PARTICULARES", "COSTO", ["ID_PROYECTO_COTIZACION" => $value["ID"], "ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1]);
		$proyectos[$key]["COSTOS_EXTRAS_TOTAL"] = $costosExtras_total;
		//CONTAR COSTOS COTIZADOS
		$costosExtras_Cot = $database->count("TBL_CUSTOM_VINDGROUP_COSTOS_PARTICULARES", "COSTO", ["ID_PROYECTO_COTIZACION" => $value["ID"], "ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1, "COSTO[!]" => 0]);
		$proyectos[$key]["COSTOS_EXTRAS_COT"] = $costosExtras_Cot;
		//CALCULAR PORCENTAJE
		if ($costosExtras_Cot != 0 || $costosExtras_total != 0) {
			$porcentaje = ($costosExtras_Cot / $costosExtras_total) * 100;
			$proyectos[$key]["PORCENTAJE_AVANCE"] = $porcentaje;
		} else {
			$proyectos[$key]["PORCENTAJE_AVANCE"] = 0;
		}
	}

	$response["response"] = "success";
	$response["data"] = $proyectos;

	print_r(json_encode($response));
}, $entidad . "_get_vindgroup_proyectos-cotizador");

// =================== INSERT PROYECTO ===================
$router->map('POST', "$entidad/proyecto-cotizacion/", function () {
	global $database, $INSTANCIA, $USUARIO;
	$bitacora = new VndOperationLog("POST /proyecto-cotizacion/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$proyectoNuevo = $_REQUEST["nuevo"];
	$variosServicios = $_REQUEST["varias"];
	$json = file_get_contents("php://input");
	$proyecto = json_decode($json);
	$response = [];
	$response["response"] = "success";
	$id = $proyecto->ID_PROYECTO_COTIZACION;
	if ($proyectoNuevo == "true") { //Encargado nuevo
		if ($variosServicios == "true") { //Si son varios servicios
			$codigoStatic = explode("-", $proyecto->CODIGO); //Para crear clave única a cada servicio
			$ultimoNum = end($codigoStatic);
			$servicios = $proyecto->ID_SERVICIO;
			foreach ($servicios as $key => $servicio) {
				$codigoFinal = "";
				for ($i = 0; $i < count($codigoStatic) - 1; $i++) { //Para cambiar último número
					$codigoFinal .= $codigoStatic[$i] . "-";
				}
				$codigoFinal .= $ultimoNum;
				$ultimoNum++;
				$idEncargadoEx = $database->get("TBL_CUSTOM_VINDGROUP_ENCARGADOS", ["ID"], ["EMAIL" => $proyecto->ENCARGADO_CORREO]);
				$database->insert(
					"TBL_WEBSITE_USUARIOS_PUBLICOS",
					[
						"ID_INSTANCIA" => $INSTANCIA,
						"NOMBRE" => $proyecto->ENCARGADO_NOMBRE,
						"USUARIO" => $proyecto->ENCARGADO_NOMBRE,
						"EMAIL" => $proyecto->ENCARGADO_CORREO,
						"TELEFONO" => $proyecto->ENCARGADO_TELEFONO
					]
				);
				$idPublico = $database->id();
				if (!$idEncargadoEx) {
					$database->insert(
						"TBL_CUSTOM_VINDGROUP_ENCARGADOS",
						[
							"ID_INSTANCIA" => $INSTANCIA,
							"ID_USUARIO_PUBLICO" => $idPublico,
							"NOMBRE" => $proyecto->ENCARGADO_NOMBRE,
							"PUESTO" => $proyecto->ENCARGADO_PUESTO,
							"EMAIL" => $proyecto->ENCARGADO_CORREO,
							"TELEFONO" => $proyecto->ENCARGADO_TELEFONO
						]
					);
					$idEncargado = $database->id();
				} else {
					$idEncargado = $idEncargadoEx["ID"];
				}
				$idEmpresa = $database->get("TBL_CUSTOM_VINDGROUP_EMPRESAS", ["ID"], ["NOMBRE" => $proyecto->EMPRESA]);
				$database->insert(
					"TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION",
					[
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_PROYECTO" => $id,
						"ID_CLIENTE" => $proyecto->ID_CLIENTE,
						"NOMBRE" => $proyecto->NOMBRE,
						"CODIGO" => $codigoFinal,
						"ID_PARQUE" => $proyecto->ID_PARQUE,
						"ID_SERVICIO" => $servicio,
						"WTGS" => $proyecto->WTGS,
						"STATUS" => $proyecto->STATUS,
						"ENCARGADO_NOMBRE" => $proyecto->ENCARGADO_NOMBRE,
						"ENCARGADO_TELEFONO" => $proyecto->ENCARGADO_TELEFONO,
						"ENCARGADO_CORREO" => $proyecto->ENCARGADO_CORREO,
						"ENCARGADO_PUESTO" => $proyecto->ENCARGADO_PUESTO,
						"COTIZACION" => $proyecto->COTIZACION,
						"COSTO_WTG" => $proyecto->COSTO_WTG,
						"COSTO_HORA" => $proyecto->COSTO_HORA,
						"NUM_TECNICOS" => $proyecto->NUM_TECNICOS,
						"SUBTOTAL" => $proyecto->SUBTOTAL,
						"MARGEN" => $proyecto->MARGEN,
						"EMPRESA" => $proyecto->EMPRESA,
						"ID_EMPRESA" => $idEmpresa["ID"],
						"FECHA_INICIO" => $proyecto->FECHA_INICIO,
						"FECHA_FIN" => $proyecto->FECHA_FIN,
						"COTIZACION_INVERSA" => $proyecto->COTIZACION_INVERSA,
						"ID_ENCARGADO" => $idEncargado,
						"CURRENCY" => $proyecto->CURRENCY,
						"JORNADA_HORAS" => $proyecto->JORNADA_HORAS,
						"DIAS_LABORALES" => $proyecto->DIAS_LABORALES,
						"MOBDEMOB_INCLUIDO" => $proyecto->MOBDEMOB_INCLUIDO,
						"COSTO_MOBDEMOB" => $proyecto->COSTO_MOBDEMOB,
						"TEXTO_NOMBRE_REDACTOR" => $proyecto->NOMBRE_REDACTOR,
						"TEXTO_PUESTO_REDACTOR" => $proyecto->PUESTO_REDACTOR,
						"FOTO_PORTADA" => $proyecto->FOTO_PORTADA
					]
				);
				//$response["last"] = $database->last();
				if ($database->error()[1] > 0) {
					$response = ["response" => "error", "message" => "No se insertaron registro(s)", "error" => $database->error()[2]];
				}
				$response['ID_PROYECTO'] = $database->id();
			}
		} else { //Si solo es un servicio
			$idEncargadoEx = $database->get("TBL_CUSTOM_VINDGROUP_ENCARGADOS", ["ID"], ["EMAIL" => $proyecto->ENCARGADO_CORREO]);
			if (!$idEncargadoEx) {
				$database->insert(
					"TBL_WEBSITE_USUARIOS_PUBLICOS",
					[
						"ID_INSTANCIA" => $INSTANCIA,
						"NOMBRE" => $proyecto->ENCARGADO_NOMBRE,
						"USUARIO" => $proyecto->ENCARGADO_NOMBRE,
						"EMAIL" => $proyecto->ENCARGADO_CORREO,
						"TELEFONO" => $proyecto->ENCARGADO_TELEFONO
					]
				);
				$idPublico = $database->id();
				$database->insert(
					"TBL_CUSTOM_VINDGROUP_ENCARGADOS",
					[
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_USUARIO_PUBLICO" => $idPublico,
						"NOMBRE" => $proyecto->ENCARGADO_NOMBRE,
						"PUESTO" => $proyecto->ENCARGADO_PUESTO,
						"EMAIL" => $proyecto->ENCARGADO_CORREO,
						"TELEFONO" => $proyecto->ENCARGADO_TELEFONO
					]
				);
				$idEncargado = $database->id();
			} else {
				$idEncargado = $idEncargadoEx["ID"];
			}
			$idEmpresa = $database->get("TBL_CUSTOM_VINDGROUP_EMPRESAS", ["ID"], ["NOMBRE" => $proyecto->EMPRESA]);
			$response["idEncargado"] = $idEncargado;
			$database->insert(
				"TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION",
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_PROYECTO" => $id,
					"ID_CLIENTE" => $proyecto->ID_CLIENTE,
					"NOMBRE" => $proyecto->NOMBRE,
					"CODIGO" => $proyecto->CODIGO,
					"ID_PARQUE" => $proyecto->ID_PARQUE,
					"ID_SERVICIO" => $proyecto->ID_SERVICIO,
					"WTGS" => $proyecto->WTGS,
					"STATUS" => $proyecto->STATUS,
					"ENCARGADO_NOMBRE" => $proyecto->ENCARGADO_NOMBRE,
					"ENCARGADO_TELEFONO" => $proyecto->ENCARGADO_TELEFONO,
					"ENCARGADO_CORREO" => $proyecto->ENCARGADO_CORREO,
					"ENCARGADO_PUESTO" => $proyecto->ENCARGADO_PUESTO,
					"COTIZACION" => $proyecto->COTIZACION,
					"COSTO_WTG" => $proyecto->COSTO_WTG,
					"COSTO_HORA" => $proyecto->COSTO_HORA,
					"NUM_TECNICOS" => $proyecto->NUM_TECNICOS,
					"SUBTOTAL" => $proyecto->SUBTOTAL,
					"MARGEN" => $proyecto->MARGEN,
					"EMPRESA" => $proyecto->EMPRESA,
					"ID_EMPRESA" => $idEmpresa["ID"],
					"FECHA_INICIO" => $proyecto->FECHA_INICIO,
					"FECHA_FIN" => $proyecto->FECHA_FIN,
					"COTIZACION_INVERSA" => $proyecto->COTIZACION_INVERSA,
					"ID_ENCARGADO" => $idEncargado,
					"CURRENCY" => $proyecto->CURRENCY,
					"JORNADA_HORAS" => $proyecto->JORNADA_HORAS,
					"DIAS_LABORALES" => $proyecto->DIAS_LABORALES,
					"MOBDEMOB_INCLUIDO" => $proyecto->MOBDEMOB_INCLUIDO,
					"COSTO_MOBDEMOB" => $proyecto->COSTO_MOBDEMOB,
					"TEXTO_NOMBRE_REDACTOR" => $proyecto->NOMBRE_REDACTOR,
					"TEXTO_PUESTO_REDACTOR" => $proyecto->PUESTO_REDACTOR,
					"FOTO_PORTADA" => $proyecto->FOTO_PORTADA
				]
			);
			//$response["last"] = $database->last();
			if ($database->error()[1] > 0) {
				$response = ["response" => "error", "message" => "No se insertaron registro(s)", "error" => $database->error()[2]];
			}
			$response['ID_PROYECTO'] = $database->id();
		}
	} else {
		if ($variosServicios == "true") { //Si son varios servicios
			$codigoStatic = explode("-", $proyecto->CODIGO); //Para crear clave única a cada servicio
			$ultimoNum = end($codigoStatic);
			$servicios = $proyecto->ID_SERVICIO;
			foreach ($servicios as $key => $servicio) {
				$codigoFinal = "";
				for ($i = 0; $i < count($codigoStatic) - 1; $i++) { //Para cambiar último número
					$codigoFinal .= $codigoStatic[$i] . "-";
				}
				$codigoFinal .= $ultimoNum;
				$ultimoNum++;
				$idEncargadoEx = $database->get("TBL_CUSTOM_VINDGROUP_ENCARGADOS", ["ID"], ["EMAIL" => $proyecto->ENCARGADO_CORREO]);
				$idEmpresa = $database->get("TBL_CUSTOM_VINDGROUP_EMPRESAS", ["ID"], ["NOMBRE" => $proyecto->EMPRESA]);
				$database->insert(
					"TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION",
					[
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_PROYECTO" => $id,
						"ID_CLIENTE" => $proyecto->ID_CLIENTE,
						"NOMBRE" => $proyecto->NOMBRE,
						"CODIGO" => $codigoFinal,
						"ID_PARQUE" => $proyecto->ID_PARQUE,
						"ID_SERVICIO" => $servicio,
						"WTGS" => $proyecto->WTGS,
						"STATUS" => $proyecto->STATUS,
						"ENCARGADO_NOMBRE" => $proyecto->ENCARGADO_NOMBRE,
						"ENCARGADO_TELEFONO" => $proyecto->ENCARGADO_TELEFONO,
						"ENCARGADO_CORREO" => $proyecto->ENCARGADO_CORREO,
						"ENCARGADO_PUESTO" => $proyecto->ENCARGADO_PUESTO,
						"COTIZACION" => $proyecto->COTIZACION,
						"COSTO_WTG" => $proyecto->COSTO_WTG,
						"COSTO_HORA" => $proyecto->COSTO_HORA,
						"NUM_TECNICOS" => $proyecto->NUM_TECNICOS,
						"SUBTOTAL" => $proyecto->SUBTOTAL,
						"MARGEN" => $proyecto->MARGEN,
						"EMPRESA" => $proyecto->EMPRESA,
						"ID_EMPRESA" => $idEmpresa["ID"],
						"FECHA_INICIO" => $proyecto->FECHA_INICIO,
						"FECHA_FIN" => $proyecto->FECHA_FIN,
						"COTIZACION_INVERSA" => $proyecto->COTIZACION_INVERSA,
						"ID_ENCARGADO" => $idEncargadoEx["ID"],
						"CURRENCY" => $proyecto->CURRENCY,
						"JORNADA_HORAS" => $proyecto->JORNADA_HORAS,
						"DIAS_LABORALES" => $proyecto->DIAS_LABORALES,
						"MOBDEMOB_INCLUIDO" => $proyecto->MOBDEMOB_INCLUIDO,
						"COSTO_MOBDEMOB" => $proyecto->COSTO_MOBDEMOB,
						"TEXTO_NOMBRE_REDACTOR" => $proyecto->NOMBRE_REDACTOR,
						"TEXTO_PUESTO_REDACTOR" => $proyecto->PUESTO_REDACTOR,
						"FOTO_PORTADA" => $proyecto->FOTO_PORTADA
					]
				);
				$response["last"] = $database->last();
				if ($database->error()[1] > 0) {
					$response = ["response" => "error", "message" => "No se insertaron registro(s)", "error" => $database->error()[2]];
				}
				$response['ID_PROYECTO'] = $database->id();
			}
		} else { //Si solo es un servicio
			$idEncargadoEx = $database->get("TBL_CUSTOM_VINDGROUP_ENCARGADOS", ["ID"], ["EMAIL" => $proyecto->ENCARGADO_CORREO]);
			$idEmpresa = $database->get("TBL_CUSTOM_VINDGROUP_EMPRESAS", ["ID"], ["NOMBRE" => $proyecto->EMPRESA]);
			$database->insert(
				"TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION",
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_PROYECTO" => $id,
					"ID_CLIENTE" => $proyecto->ID_CLIENTE,
					"NOMBRE" => $proyecto->NOMBRE,
					"CODIGO" => $proyecto->CODIGO,
					"ID_PARQUE" => $proyecto->ID_PARQUE,
					"ID_SERVICIO" => $proyecto->ID_SERVICIO,
					"WTGS" => $proyecto->WTGS,
					"STATUS" => $proyecto->STATUS,
					"ENCARGADO_NOMBRE" => $proyecto->ENCARGADO_NOMBRE,
					"ENCARGADO_TELEFONO" => $proyecto->ENCARGADO_TELEFONO,
					"ENCARGADO_CORREO" => $proyecto->ENCARGADO_CORREO,
					"ENCARGADO_PUESTO" => $proyecto->ENCARGADO_PUESTO,
					"COTIZACION" => $proyecto->COTIZACION,
					"COSTO_WTG" => $proyecto->COSTO_WTG,
					"COSTO_HORA" => $proyecto->COSTO_HORA,
					"NUM_TECNICOS" => $proyecto->NUM_TECNICOS,
					"SUBTOTAL" => $proyecto->SUBTOTAL,
					"MARGEN" => $proyecto->MARGEN,
					"EMPRESA" => $proyecto->EMPRESA,
					"ID_EMPRESA" => $idEmpresa["ID"],
					"FECHA_INICIO" => $proyecto->FECHA_INICIO,
					"FECHA_FIN" => $proyecto->FECHA_FIN,
					"COTIZACION_INVERSA" => $proyecto->COTIZACION_INVERSA,
					"ID_ENCARGADO" => $idEncargadoEx["ID"],
					"CURRENCY" => $proyecto->CURRENCY,
					"JORNADA_HORAS" => $proyecto->JORNADA_HORAS,
					"DIAS_LABORALES" => $proyecto->DIAS_LABORALES,
					"MOBDEMOB_INCLUIDO" => $proyecto->MOBDEMOB_INCLUIDO,
					"COSTO_MOBDEMOB" => $proyecto->COSTO_MOBDEMOB,
					"TEXTO_NOMBRE_REDACTOR" => $proyecto->NOMBRE_REDACTOR,
					"TEXTO_PUESTO_REDACTOR" => $proyecto->PUESTO_REDACTOR,
					"FOTO_PORTADA" => $proyecto->FOTO_PORTADA
				]
			);
			$response["last"] = $database->last();
			if ($database->error()[1] > 0) {
				$response = ["response" => "error", "message" => "No se insertaron registro(s)", "error" => $database->error()[2]];
			}
			$response['ID_PROYECTO'] = $database->id();
		}
	}
	print_r(json_encode($response));
}, $entidad . "_insert_proyeto_cotizador");

// =================== UPDATE MATERIAL =================== 
$update_cotizador_proyecto = new UpdateDBOperation("TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION", ["ACTIVO"], "ID");
$router->map('PUT', "$entidad/cotizador-activo/", function () {
	global $update_cotizador_proyecto, $database, $USUARIO, $INSTANCIA;
	$bitacora = new VndOperationLog("PUT /cotizador-activo/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$response = $update_cotizador_proyecto->execute();
	print_r(json_encode($response));
}, $entidad . "_update_cotizador_proyecto");
// =================== GET PROYECTO cotizacion BY ID =================== 
	$get_vindgroup_cotizador = new GetDBOperation("TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION");
	$get_vindgroup_cotizador->columns = ["TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.ID", "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.NOMBRE","TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.ID_SOLICITANTE","TBL_CUSTOM_VINDGROUP_CLIENTES_USUARIOS.NOMBRE(NOMBRE_SOLICITANTE)","TBL_CUSTOM_VINDGROUP_CLIENTES_USUARIOS.APELLIDOS(APELLIDOS_SOLICITANTE)","TBL_CUSTOM_VINDGROUP_CLIENTES_USUARIOS.PUESTO(PUESTO_SOLICITANTE)","TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.ID_EMPRESA","TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.ID_ENCARGADO","TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.CURRENCY" ,"TBL_CUSTOM_VINDGROUP_EMPRESAS.NOMBRE (EMPRESA)","TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.NOMBRE_DEL_CONTACTO","TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.TEXTO_PUESTO_REDACTOR","TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.TEXTO_NOMBRE_REDACTOR" ,"TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.NUMERO_DEL_CONTACTO", "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.CORREO_DEL_CONTACTO", "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.CODIGO", "TBL_CUSTOM_VINDGROUP_CLIENTES.NOMBRE_CONTACTO (CLIENTE)", "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.ID_CLIENTE", "TBL_CUSTOM_VINDGROUP_PARQUES.PARQUE", "ID_PARQUE", "TBL_CUSTOM_VINDGROUP_SERVICIOS.NOMBRE (SERVICIO)", "ID_SERVICIO", "TBL_CUSTOM_VINDGROUP_SERVICIOS.ACRONIMO (ACROM_SERVICIO)", "TBL_CUSTOM_VINDGROUP_PARQUES.ACRONIMO (ACROM_PARQUE)", "WTGS", "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.STATUS", "ENCARGADO_NOMBRE", "ENCARGADO_TELEFONO", "ENCARGADO_CORREO", "ENCARGADO_PUESTO", "CATEGORIA","TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.FECHA_INICIO","TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.FECHA_FIN", "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.COTIZACION_INVERSA", "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.STATUS_EMAIL", "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.TEXTO_NOMBRE_REDACTOR (NOMBRE_REDACTOR)", "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.TEXTO_PUESTO_REDACTOR (PUESTO_REDACTOR)"
	];
	$get_vindgroup_cotizador->join = ["[><]TBL_CUSTOM_VINDGROUP_CLIENTES" => ["ID_CLIENTE" => "ID"], "[>]TBL_CUSTOM_VINDGROUP_CLIENTES_USUARIOS" => ["ID_SOLICITANTE" => "ID"], "[><]TBL_CUSTOM_VINDGROUP_PARQUES" => ["ID_PARQUE" => "ID"], "[>]TBL_CUSTOM_VINDGROUP_SERVICIOS" => ["ID_SERVICIO" => "ID"], "[>]TBL_CUSTOM_VINDGROUP_EMPRESAS" => ["ID_EMPRESA" => "ID"]];
	$get_vindgroup_cotizador->where = ["TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.ID" => $_REQUEST["id"], "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.ACTIVO" => 1];
	$router->map( 'GET', "$entidad/proyecto-cotizador/", function(){
		global $get_vindgroup_cotizador;
		$response = $get_vindgroup_cotizador->execute();
		print_r(json_encode($response));
	}, $entidad."_get_vindgroup_proyecto-cotizador");
// =================== UPDATE PROYECTO =================== 

$router->map('PUT', "$entidad/proyecto-cotizador/", function () {
	global $database, $INSTANCIA, $USUARIO;
	// $bitacora = new VndOperationLog("PUT /proyecto-cotizador/", $INSTANCIA, $USUARIO, true);
	// $bitacora->execute();

	$json = file_get_contents("php://input");
	$proyecto = json_decode($json);
	$response = [];
	$response["response"] = "success";
	// $id = $proyecto -> ID_PROYECTO_COTIZACION;
	// $idEncargadoEx = $database->get("TBL_CUSTOM_VINDGROUP_ENCARGADOS",["ID"],["EMAIL" => $proyecto->ENCARGADO_CORREO]);
	// if ($proyecto-> STATUS == 'Aprobada' && $proyecto-> ID_PROYECTO == null) {
	// 	$database -> insert("TBL_CUSTOM_VINDGROUP_PROYECTOS", 
	// 	[
	// 		"ID_INSTANCIA"=>$INSTANCIA,
	// 		"ID_CLIENTE"=>$proyecto->ID_CLIENTE,
	// 		"NOMBRE"=>$proyecto->NOMBRE,
	// 		"CODIGO"=>$proyecto->CODIGO,
	// 		"ID_PARQUE"=>$proyecto->ID_PARQUE,
	// 		"ID_SERVICIO"=>$proyecto->ID_SERVICIO,
	// 		"WTGS"=>$proyecto->WTGS,
	// 		"STATUS"=> "Activo",
	// 		"ENCARGADO_NOMBRE"=>$proyecto->ENCARGADO_NOMBRE,
	// 		"ENCARGADO_TELEFONO"=>$proyecto->ENCARGADO_TELEFONO,
	// 		"ENCARGADO_CORREO"=>$proyecto->ENCARGADO_CORREO,
	// 		"ENCARGADO_PUESTO"=>$proyecto->ENCARGADO_PUESTO,
	// 		"FECHA_INICIO"=>$proyecto->FECHA_INICIO,	
	// 		"FECHA_FIN"=>$proyecto->FECHA_FIN,	
	// 		"ID_ENCARGADO"=>$idEncargadoEx["ID"]		
	// 	]);
	// 	$id = $database -> id();
	// }

	$database->update(
		"TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION",
		[
			"ID_CLIENTE" => $proyecto->id_cliente,
			"ID_SERVICIO" => $proyecto->id_servicio,
			"ID_PARQUE" => $proyecto->id_parque,
			"ID_ENCARGADO" => $proyecto->id_encargado,
			"ID_SOLICITANTE" => $proyecto->id_solicitante,
			"CODIGO" => $proyecto->codigo,
			"NOMBRE" => $proyecto->nombre,
			"STATUS" => $proyecto->etapa,
			"FECHA_INICIO" => $proyecto->fecha_inicio,
			"FECHA_FIN" => $proyecto->fecha_fin,
			"NOMBRE_DEL_CONTACTO" => $proyecto->nombre_solicitante,
			"NUMERO_DEL_CONTACTO" => $proyecto->telefono_solicitante,
			"CORREO_DEL_CONTACTO" => $proyecto->correo_solicitante,
			"ID_EMPRESA" => $proyecto->id_empresa,
			"TEXTO_NOMBRE_REDACTOR" => $proyecto->nombre_redactor,
			"TEXTO_PUESTO_REDACTOR" => $proyecto->puesto_redactor,
			"CURRENCY" => $proyecto->moneda,
			"WTGS" => $proyecto->wtg,
			/* "STATUS_EMAIL" => $proyecto->status_email */
		],
		["ID" => $proyecto->ID, "ID_INSTANCIA" => "47"]
	);

	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "No se insertaron registro(s)", "error" => $database->error()[2]];
	}
	$response["last"] = $database->last();
	// $response['ID_PROYECTO'] = $database->id();	
	print_r(json_encode($response));
}, $entidad . "_update_proyecto_cotizador");


// =================== INSERT COTIZACIPON===================
$router->map('POST', "$entidad/cotizacion/", function () {
	global $database, $INSTANCIA, $USUARIO;
	$bitacora = new VndOperationLog("POST /cotizacion/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();

	$json = file_get_contents("php://input");
	$cotizacion = json_decode($json);
	$response = [];
	$response["response"] = "success";

	$database->insert(
		"TBL_CUSTOM_VINDGROUP_COSTOS_PARTICULARES",
		[
			"ID_INSTANCIA" => $INSTANCIA,
			"ID_PROYECTO_COTIZACION" => $_REQUEST["id"],
			"CONCEPTO" => $cotizacion->CONCEPTO,
			"DESCRIPCION" => $cotizacion->DESCRIPCION,
			"COSTO" => $cotizacion->COSTO,
		]
	);

	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "No se insertaron registro(s)", "error" => $database->error()[2]];
	}
	//$response["last"] = $database->last();
	//$response['ID_PROYECTO'] = $database->id();	
	print_r(json_encode($response));
}, $entidad . "_insert_cotizacion");
// =================== UPDATE COTIZACIPON===================
$router->map('PUT', "$entidad/cotizacion/", function () {
	global $database, $INSTANCIA, $USUARIO;
	$bitacora = new VndOperationLog("PUT /cotizacion/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();

	$json = file_get_contents("php://input");
	$cotizacion = json_decode($json);
	$response = [];
	$response["response"] = "success";

	$database->update(
		"TBL_CUSTOM_VINDGROUP_COSTOS_PARTICULARES",
		[
			"ID_INSTANCIA" => $INSTANCIA,
			"CONCEPTO" => $cotizacion->CONCEPTO,
			"DESCRIPCION" => $cotizacion->DESCRIPCION,
			"COSTO" => $cotizacion->COSTO,
		],
		[
			"ID" => $cotizacion->ID
		]
	);

	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "No se insertaron registro(s)", "error" => $database->error()[2]];
	}
	/* $response["last"] = $database->last();
		$response['ID_PROYECTO'] = $database->id();	 */
	print_r(json_encode($response));
}, $entidad . "_update_cotizacion");
// =================== GET ALL COTIZACIONES =================== 
$get_vindgrop_cotizador = new GetDBOperation("TBL_CUSTOM_VINDGROUP_COSTOS_PARTICULARES");
$get_vindgrop_cotizador->columns = "*";
$get_vindgrop_cotizador->where = ["ID_PROYECTO_COTIZACION" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1];
$router->map('GET', "$entidad/obtener_cotizaciones/", function () {
	global $get_vindgrop_cotizador, $database;
	$response = $get_vindgrop_cotizador->execute();
	print_r(json_encode($response));
}, $entidad . "_get_vindgroup_cotizador");
// =================== GET  SINGLE COTIZACION ===================
$get_vindgrop_cotizador_single = new GetDBOperation("TBL_CUSTOM_VINDGROUP_COSTOS_PARTICULARES");
$get_vindgrop_cotizador_single->columns = "*";
$get_vindgrop_cotizador_single->where = ["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1];
$router->map('GET', "$entidad/cotizacion/", function () {
	global $get_vindgrop_cotizador_single;
	$response = $get_vindgrop_cotizador_single->execute();
	print_r(json_encode($response));
}, $entidad . "_get_vindgroup_cotizador_single");
// =================== GET ALL COTIZACIONES =================== 

$router->map('GET', "$entidad/obtener_total/", function () {
	global $database, $INSTANCIA;
	$where = ["TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.ACTIVO" => 1, "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.ID" => $_REQUEST["id"]];
	$join = ["[><]TBL_CUSTOM_VINDGROUP_CLIENTES" => ["ID_CLIENTE" => "ID"], "[><]TBL_CUSTOM_VINDGROUP_PARQUES" => ["ID_PARQUE" => "ID"], "[>]TBL_CUSTOM_VINDGROUP_SERVICIOS" => ["ID_SERVICIO" => "ID"]];
	$columns = ["COSTO_WTGS[Int]", "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.ID", "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.CODIGO", "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.NOMBRE", "TBL_CUSTOM_VINDGROUP_CLIENTES.NOMBRE_CONTACTO (CLIENTE)", "ID_CLIENTE", "TBL_CUSTOM_VINDGROUP_PARQUES.PARQUE", "ID_PARQUE", "TBL_CUSTOM_VINDGROUP_SERVICIOS.NOMBRE (SERVICIO)", "ID_SERVICIO", "CATEGORIA", "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.FECHA_CREACION", "WTGS", "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.STATUS", "ENCARGADO_NOMBRE", "ENCARGADO_TELEFONO", "ENCARGADO_CORREO", "ENCARGADO_PUESTO", "SUBTOTAL"];
	$proyectos = $database->select("TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION", $join, $columns, $where);
	//var_dump($database->last());
	foreach ($proyectos as $key => $value) {
		$costo = $database->sum("TBL_CUSTOM_VINDGROUP_COSTOS_PARTICULARES", "COSTO", ["ID_PROYECTO_COTIZACION" => $value["ID"], "ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1]);
		// SUMAR A COSTO DE PROYECTO
		//$proyectos[$key]["COSTO_WTGS"] = $proyectos[$key]["COSTO_WTGS"] + $costo * $value["WTGS"];
		$proyectos[$key]["COSTO_WTGS"] = $proyectos[$key]["SUBTOTAL"] + $costo;
	}
	$response = ["response" => "success", "data" => $proyectos];
	print_r(json_encode($response));
}, $entidad . "_get_vindgroup_total");

//================= UPDATE TLIDER O TACREDITADO O SUPERVISOR EN PROYECTO_TECNICOS ==================
$router->map('PUT', "$entidad/update_tecnico_supervisor/", function () {
	global $database, $USUARIO, $INSTANCIA;
	$bitacora = new VndOperationLog("PUT /update_tecnico_supervisor/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	//$id_proyecto= $_REQUEST["id"];
	//$id_tecnico= $_REQUEST["id_tec"];
	//$campo_actualizar= $_REQUEST["opcion"];
	$comprobacion = $database->get("TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS", "*", ["ID_PROYECTO" => $_REQUEST["id"], $_REQUEST["opcion"] => 1]);
	var_dump($comprobacion);
	if ($comprobacion["ID_TECNICO"] > 0) {
		$database->update("TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS", [$_REQUEST["opcion"] => 0], ["ID_PROYECTO" => $_REQUEST["id"], "ID_TECNICO" => $comprobacion["ID_TECNICO"]]);

		$database->update("TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS", [$_REQUEST["opcion"] => 1], ["ID_PROYECTO" => $_REQUEST["id"], "ID_TECNICO" => $_REQUEST["id_tec"]]);
	} else {
		$database->update("TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS", [$_REQUEST["opcion"] => 1], ["ID_PROYECTO" => $_REQUEST["id"], "ID_TECNICO" => $_REQUEST["id_tec"]]);
	}
	print_r(json_encode($comprobacion));
}, $entidad . "_update_tecnico_supervisor");

// =================== GET CLIENTES BY ID PARQUE=================== 
$get_vindgroup_clientes_id = new GetDBOperation("TBL_CUSTOM_VINDGROUP_CLIENTES");
$get_vindgroup_clientes_id->columns = "ID";
$get_vindgroup_clientes_id->join = ["[><]TBL_CUSTOM_VINDGROUP_PARQUES_CLIENTES" => ["ID" => "ID_CLIENTE"]];
$get_vindgroup_clientes_id->where = ["TBL_CUSTOM_VINDGROUP_PARQUES_CLIENTES.ID_PARQUE" => $_REQUEST["id"], "TBL_CUSTOM_VINDGROUP_PARQUES_CLIENTES.ACTIVO" => 1,];
$router->map('GET', "$entidad/clientes/id_parque/", function () {
	global $get_vindgroup_clientes_id;
	$response = $get_vindgroup_clientes_id->execute();
	print_r(json_encode($response));
}, $entidad . "_get_vindgroup_clientes_id_parque");

// =================== GET PARQUES BY ID CLIENTE=================== 
$get_vindgroup_parques_id = new GetDBOperation("TBL_CUSTOM_VINDGROUP_PARQUES");
$get_vindgroup_parques_id->columns = "*";
$get_vindgroup_parques_id->join = ["[><]TBL_CUSTOM_VINDGROUP_PARQUES_CLIENTES" => ["ID" => "ID_PARQUE"]];
$get_vindgroup_parques_id->where = ["TBL_CUSTOM_VINDGROUP_PARQUES_CLIENTES.ID_CLIENTE" => $_REQUEST["id"], "TBL_CUSTOM_VINDGROUP_PARQUES.ACTIVO" => 1];
$router->map('GET', "$entidad/parques/id_cliente/", function () {
	global $get_vindgroup_parques_id;
	$response = $get_vindgroup_parques_id->execute();
	print_r(json_encode($response));
}, $entidad . "_get_vindgroup_parques_id_cliente");

// =================== GET PARQUES BY ID CLIENTE MAS INFO=================== 
$get_vindgroup_parques_info = new GetDBOperation("TBL_CUSTOM_VINDGROUP_PARQUES");
$get_vindgroup_parques_info->columns = "*";
$get_vindgroup_parques_info->join = ["[><]TBL_CUSTOM_VINDGROUP_PARQUES_CLIENTES" => ["ID" => "ID_PARQUE"]];
$get_vindgroup_parques_info->where = ["TBL_CUSTOM_VINDGROUP_PARQUES_CLIENTES.ID_CLIENTE" => $_REQUEST["id"], "TBL_CUSTOM_VINDGROUP_PARQUES_CLIENTES.ACTIVO" => 1];
$router->map('GET', "$entidad/parques/id_cliente/info/", function () {
	global $get_vindgroup_parques_info;
	$response = $get_vindgroup_parques_info->execute();
	print_r(json_encode($response));
}, $entidad . "_get_vindgroup_parques_info");

// =================== GET PARQUES BY ID CLIENTE OR ID PARQUE=================== 

$router->map('GET', "$entidad/parques/id_cliente/id_parque/", function () {
	//global $get_vindgroup_parques_id_or_parque;
	global $database;
	$parques_cliente = $database->select(
		"TBL_CUSTOM_VINDGROUP_PARQUES",
		["[><]TBL_CUSTOM_VINDGROUP_PARQUES_CLIENTES" => ["ID" => "ID_PARQUE"]],
		"*",
		["TBL_CUSTOM_VINDGROUP_PARQUES_CLIENTES.ID_CLIENTE" => $_REQUEST["id"], "TBL_CUSTOM_VINDGROUP_PARQUES.ACTIVO" => 1]
	);

	print_r(json_encode(["response" => "success", "data" => $parques_cliente]));
}, $entidad . "_get_vindgroup_parques_id_cliente_id_parque");

// =================== GET ACTIVIDAD HORAS NO TRABAJADAS BY ID =================== 
$get_vindgroup_actividad_horas_no = new GetDBOperation("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS");
$get_vindgroup_actividad_horas_no->columns = "*";
$get_vindgroup_actividad_horas_no->where = ["ID" => $_REQUEST["id"]];
$router->map('GET', "$entidad/actividad/horas/no/", function () {
	global $get_vindgroup_actividad_horas_no;
	$response = $get_vindgroup_actividad_horas_no->execute();
	print_r(json_encode($response));
}, $entidad . "_get_vindgroup_actividad_horas_no");

// =================== UPDATE ACTIVIDAD HORAS NO TRABAJADAS =================== 
$update_actividad_horas_no = new UpdateDBOperation("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS", ["CONCEPTO", "HORA_INICIO", "HORA_FIN", "MOTIVO"], "ID");
$update_actividad_horas_no->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);
$router->map('PUT', "$entidad/actividad/horas/no/actualizar/", function () {
	global $update_actividad_horas_no, $database, $USUARIO, $INSTANCIA;
	$bitacora = new VndOperationLog("PUT /actividad/horas/no/actualizar/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$response = $update_actividad_horas_no->execute();
	$response["LAST"] = $database->last();
	print_r(json_encode($response));
}, $entidad . "_update_actividad_horas_no");

// =================== ELIMINAR ACTIVIDAD HORAS NO TRABAJADAS =================== 
$delete_actividad_horas_no = new UpdateDBOperation("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS", ["ACTIVO", "ARCHIVADO"], "ID");
$router->map('PUT', "$entidad/actividad/horas/no/eliminar/", function () {
	global $delete_actividad_horas_no, $database, $USUARIO, $INSTANCIA;
	$bitacora = new VndOperationLog("PUT /actividad/horas/no/eliminar/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$response = $delete_actividad_horas_no->execute();
	print_r(json_encode($response));
}, $entidad . "_delete_actividad_horas_no");

// =============== GET ACTIVIDAD BY TECNICO ===============
$router->map('GET', "$entidad/tecnico/actividades/", function () {
	global $database, $INSTANCIA;

	// Tecnicos
	$tecnicos = $database->select("TBL_CUSTOM_VINDGROUP_TECNICOS", "*");
	$sesiones = [];
	foreach ($tecnicos as $key => $tecnico) {
		$aux = $database->get("TBL_CUSTOM_VINDGROUP_VERSION", "*", ["ID_TECNICO" => $tecnico["ID"], "ORDER" => ["FECHA_CREACION" => "DESC"]]);
		if ($aux) {
			$aux["NOMBRE"] = $database->get("TBL_CUSTOM_VINDGROUP_TECNICOS", "NOMBRE", ["ID" => $tecnico["ID"]]);
			$aux["EMAIL"] = $database->get("TBL_CUSTOM_VINDGROUP_TECNICOS", "EMAIL", ["ID" => $tecnico["ID"]]);
			array_push($sesiones, $aux);
		}
	}
	$response["data"] = $sesiones;
	print_r(json_encode($response));
	//var_dump($database->last());
	/* 	var_dump($database->last());
		var_dump($usuaios_publicos); */
}, $entidad . "_get_actividades_by_tecnico_");
// =============== GET ACTIVIDAD BY TECNICO ===============
$router->map('GET', "$entidad/tecnico/actividades_by_tecnico/", function () {
	global $database, $INSTANCIA;
	$id_tecnico = $_REQUEST["id"];
	$tecnico = $database->get("TBL_CUSTOM_VINDGROUP_TECNICOS", "*", ["ID" => $id_tecnico]);
	$email_tecnico  = $database->get("TBL_CUSTOM_VINDGROUP_TECNICOS", "EMAIL", ["ID" => $id_tecnico]);
	$id_usuario_publico = $database->get("TBL_WEBSITE_USUARIOS_PUBLICOS", "ID", ["EMAIL" => $email_tecnico]);
	$seciones_version = $database->select("TBL_CUSTOM_VINDGROUP_VERSION", "*", ["ID_TECNICO" => $id_tecnico, "ORDER" => ["FECHA_CREACION" => "DESC"]]);
	$sesion_publica = $database->select("TBL_WEBSITE_SESIONES_PUBLICAS", "*", ["ID_USUARIO" => $id_usuario_publico]);
	foreach ($seciones_version as $key => $secion) {
		$seciones_version[$key]["ACTIVIDAD"] = "Obtencion de datos";
		//id_tecnico 
		$seciones_version[$key]["ID_TECNICO"] = $id_tecnico;
	}
	foreach ($sesion_publica as $key => $sesion) {
		$sesion_publica[$key]["ACTIVIDAD"] = "Inicio de sesion";
		$sesion_publica[$key]["MODELO"] = "";
		$sesion_publica[$key]["ANDROID"] = "";
		$sesion_publica[$key]["VERSION"] = "";
	}
	$data = array_merge($seciones_version, $sesion_publica);
	//ordenar por fecha de creacion descendente
	usort($data, function ($a, $b) {
		return strtotime($b['FECHA_CREACION']) - strtotime($a['FECHA_CREACION']);
	});


	$response["data"] = $data;
	$response["tecnico"] = $tecnico;
	print_r(json_encode($response));
	//var_dump($database->last());
	/* 	var_dump($database->last());
		var_dump($usuaios_publicos); */
}, $entidad . "_get_actividades_by_tecnico_1");

// =============== GET PROYECTOS BY TECNICO ===============
$get_vindgroup_proyectos_by_tecnico = new GetDBOperation("TBL_CUSTOM_VINDGROUP_PROYECTOS");
$get_vindgroup_proyectos_by_tecnico->columns = ["TBL_CUSTOM_VINDGROUP_PROYECTOS.ID (ID_PROY)", "TBL_CUSTOM_VINDGROUP_PROYECTOS.NOMBRE", "TBL_CUSTOM_VINDGROUP_SERVICIOS.NOMBRE (SERVICIO)", "TBL_CUSTOM_VINDGROUP_PARQUES.PARQUE (PARQUE)", "TBL_CUSTOM_VINDGROUP_PROYECTOS.FECHA_INICIO", "TBL_CUSTOM_VINDGROUP_PROYECTOS.FECHA_FIN"];
$get_vindgroup_proyectos_by_tecnico->join = ["[><]TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS" => ["ID" => "ID_PROYECTO"], "[><]TBL_CUSTOM_VINDGROUP_PARQUES" => ["ID_PARQUE" => "ID"], "[>]TBL_CUSTOM_VINDGROUP_SERVICIOS" => ["ID_SERVICIO" => "ID"]];
$get_vindgroup_proyectos_by_tecnico->where = ["TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS.ID_TECNICO" => $_REQUEST["id"], "TBL_CUSTOM_VINDGROUP_PROYECTOS.ACTIVO" => 1, "TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS.ARCHIVADO" => 0];
$router->map('GET', "$entidad/tecnico/proyectos_by_tecnico/", function () {
	global $database, $INSTANCIA, $get_vindgroup_proyectos_by_tecnico;
	$id_tecnico = $_REQUEST["id"];
	$tecnico = $database->get("TBL_CUSTOM_VINDGROUP_TECNICOS", "*", ["ID" => $id_tecnico]);

	$response["data"] = $get_vindgroup_proyectos_by_tecnico->execute();
	$response["tecnico"] = $tecnico;
	print_r(json_encode($response));
	//var_dump($database->last());
	/* 	var_dump($database->last());
		var_dump($usuaios_publicos); */
}, $entidad . "_get_proyectos_by_tecnico");

// =================== OBTENER ACTIVIDADES PROYECTO PARA RETROACTIVIDAD =========
$router->map('GET', "$entidad/get_actividades_proyecto/retroactividad/", function () {
	global $database, $INSTANCIA;
	$id_servicio = $database->get("TBL_CUSTOM_VINDGROUP_PROYECTOS", "ID_SERVICIO", ["ID" => $_REQUEST["id_proyecto"], "ID_SERVICIO[!]" => null]);
	if ($id_servicio) {
		$id_aerogenerador = $database->get("TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES", "ID_AEROGENERADOR", ["ID_PROYECTO" => $_REQUEST["id_proyecto"]]);
		$actividadesPr = $database->select("TBL_CUSTOM_VINDGROUP_ACTIVIDADES", ["ID", "ID_PROYECTO", "ACTIVIDAD", "ID_AEROGENERADOR", "ACTIVO[Int]", "ORDEN"], ["ID_AEROGENERADOR" => $id_aerogenerador, "ARCHIVADO" => 0, "ACTIVO" => 1, "ORDEN[!]" => null, "ORDER" => "ORDEN ASC"]);
		if (count($actividadesPr) == 0) {
			$actividadesPr = $database->select("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_CATALOGO", "*", ["ID_SERVICIO" => $id_servicio, "ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1, "ORDER" => "ORDEN", "ARCHIVADO" => 0]);
		}
		$actividadesDiar = $database->select("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_DIARIAS", ["ID", "ACTIVIDAD"], ["ID_INSTANCIA" => $INSTANCIA]);
		$response = ["response" => "success"];
		$actividades = array_merge($actividadesDiar, $actividadesPr);
		if ($actividades) {
			$response = ["response" => "success", "message" => "Datos obtenidos", "data" => ["actividades" => $actividades, "id_servicio" => $id_servicio]];
			$response["data"]["servicio"] = $database->get("TBL_CUSTOM_VINDGROUP_SERVICIOS", "NOMBRE", ["ID" => $id_servicio]);
		}
	} else {
		$response = ["response" => "error", "message" => "No se encontraron registros", "data" => []];
	}

	print_r(json_encode($response));
}, $entidad . "get_actividades_proyecto_retroactividad");

// =================== OBTENER AEROGENERADORES POR PROYECTO RETROACTIVIDAD ===
$router->map('GET', "$entidad/get_aerogeneradores_retroactividad/", function () {
	global $database;
	$aeros = $database->select("TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES", ["[><]TBL_CUSTOM_VINDGROUP_AEROGENERADORES" => ["ID_AEROGENERADOR" => "ID"]], ["TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES.ID_AEROGENERADOR", "TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ID_PARQUE", "TBL_CUSTOM_VINDGROUP_AEROGENERADORES.NOMBRE"], ["TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES.ID_PROYECTO" => $_REQUEST["proyecto"], "TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ACTIVO" => 1]);
	$response = ["response" => "success", "data" => $aeros];
	print_r(json_encode($response));
}, $entidad . "get_aerogeneradores_retroactividad");

// =================== OBTENER AEROGENERADORES POR PROYECTO NUMERACIÓN ===
$router->map('GET', "$entidad/get_aerogeneradores_numeracion/", function () {
	global $database, $INSTANCIA;

	$aerosnumeracion = $database->get("TBL_CUSTOM_VINDGROUP_PARQUES", ["TBL_CUSTOM_VINDGROUP_PARQUES.ID", "AEROGENERADORES", "TBL_CUSTOM_VINDGROUP_PARQUES.PARQUE", "TBL_CUSTOM_VINDGROUP_PARQUES.NUMEROS_AEROGENERADORES"], ["TBL_CUSTOM_VINDGROUP_PARQUES.ID" => $_REQUEST["id_parque"], "TBL_CUSTOM_VINDGROUP_PARQUES.ACTIVO" => 1]);
	$response["Numeración"] = $aerosnumeracion;

	$id_proyecto = $_REQUEST["id_proyecto"];
	//$wtgs = $aerosnumeracion;
	$wtgs_orig = [];
	if (empty(trim($aerosnumeracion["NUMEROS_AEROGENERADORES"]))) {
		for ($i = 1; $i <= $aerosnumeracion["AEROGENERADORES"]; $i++) {
			$wtgs_orig[$i] = $i;
		}
	} else {
		$wtgs_orig = explode(",", $aerosnumeracion["NUMEROS_AEROGENERADORES"]);
	}

	//$wtgs = [];
	$database->has("TBL_CUSTOM_VINDGROUP_AEROGENERADORES", ["[><]TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES" => ["ID" => "ID_AEROGENERADOR"]], ["NOMBRE" => $wtgs_orig[0], "ID_PROYECTO" => $id_proyecto]);



	foreach ($wtgs_orig as $wtg) {
		if ($database->has("TBL_CUSTOM_VINDGROUP_AEROGENERADORES", ["[><]TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES" => ["ID" => "ID_AEROGENERADOR"]], ["NOMBRE" => $wtg, "ID_PROYECTO" => $id_proyecto])) {
			$id = $database->get(
				"TBL_CUSTOM_VINDGROUP_AEROGENERADORES",
				["[><]TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES" => ["ID" => "ID_AEROGENERADOR"]],
				"ID",
				["NOMBRE" => $wtg, "ID_PROYECTO" => $id_proyecto]
			);

			$database->update("TBL_CUSTOM_VINDGROUP_AEROGENERADORES", ["DUMMY" => 0], ["ID" => $id]);
			$ids_aeros[] = $id;
			$wtgs[] = ["ID" => $id, "NOMBRE" => $wtg];
		} else {
			$id = $database->get(
				"TBL_CUSTOM_VINDGROUP_AEROGENERADORES",
				["[><]TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES" => ["ID" => "ID_AEROGENERADOR"]],
				"ID",
				["ID_PARQUE" => $_REQUEST["id_parque"], "ID_PROYECTO" => $id_proyecto, "DUMMY" => 1]
			);
			if ($id) {
				$database->update(
					"TBL_CUSTOM_VINDGROUP_AEROGENERADORES",
					[
						"NOMBRE" => $wtg,
						"DUMMY" => 0,
					],
					["ID" => $id]
				);
			} else {
				$database->insert(
					"TBL_CUSTOM_VINDGROUP_AEROGENERADORES",
					[
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_PARQUE" => $_REQUEST["id_parque"],
						"NOMBRE" => $wtg,
						"DUMMY" => 0,
					]
				);
				$id = $database->id();
				$database->insert(
					"TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES",
					[
						"ID_PROYECTO" => $id_proyecto,
						"ID_AEROGENERADOR" => $id,
					]
				);
			}
			$ids_aeros[] = $id;
			$wtgs[] = ["ID" => $id, "NOMBRE" => $wtg];
		}
	}
	foreach ($ids_aeros as $ids) {
		$actividades = array_unique($database->select("TBL_CUSTOM_VINDGROUP_ACTIVIDADES", "ACTIVIDAD", ["ID_AEROGENERADOR" => $ids, "ID_PROYECTO" => $id_proyecto, "ACTIVO" => 1, "ARCHIVADO" => 0, "ID_INSTANCIA" => $INSTANCIA]));
		$act_actividades = [];
		$i = 1;
		if ($actividades) {
			$response["Actividades del Aerogenerador"][$ids] = $actividades;
		} else {
			$act_actividades = $database->select("TBL_CUSTOM_VINDGROUP_ACTIVIDADES", "ACTIVIDAD", ["ID_PROYECTO" => $id_proyecto]);
			$act_actividades = array_unique($act_actividades);
			foreach ($act_actividades as $act) {
				$database->insert("TBL_CUSTOM_VINDGROUP_ACTIVIDADES", [
					"ACTIVIDAD" => $act, "HORA_INICIO" => "00:00:00", "HORA_FIN" => "00:00:00",
					"ID_INSTANCIA" => $INSTANCIA, "ID_PROYECTO" => $id_proyecto, "ID_AEROGENERADOR" => $ids, "ID_INSTANCIA" => $INSTANCIA, "ORDEN" => $i
				]);
				$i++;
			}
			$response["Actividades del Proyecto"][$ids] = $act_actividades;
		}
	}
	$response["IDS AEROS"] = $ids_aeros;
	$response["data"] = $wtgs;
	print_r(json_encode($response));
}, $entidad . "get_aerogeneradores_numeracion");

// =================== GET ACTIVIDAD TBL_ACTIVIDADES RETROACTIVIDAD ============
$get_vindgroup_actividad_actividades = new GetDBOperation("TBL_CUSTOM_VINDGROUP_ACTIVIDADES");
$get_vindgroup_actividad_actividades->columns = ["TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID", "TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID_AEROGENERADOR", "TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ACTIVIDAD", "TBL_CUSTOM_VINDGROUP_ACTIVIDADES.HORA_INICIO", "TBL_CUSTOM_VINDGROUP_ACTIVIDADES.HORA_FIN", "TBL_CUSTOM_VINDGROUP_ACTIVIDADES.COMENTARIOS", "TBL_CUSTOM_VINDGROUP_AEROGENERADORES.NOMBRE"];
$get_vindgroup_actividad_actividades->join = ["[><]TBL_CUSTOM_VINDGROUP_AEROGENERADORES" => ["TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID_AEROGENERADOR" => "ID"]];
$get_vindgroup_actividad_actividades->where = ["TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID" => $_REQUEST["id"]];
$router->map('GET', "$entidad/get_actividad_single/actividades/", function () {
	global $get_vindgroup_actividad_actividades;
	$response = $get_vindgroup_actividad_actividades->execute();
	print_r(json_encode($response));
}, $entidad . "get_actividad_single_actividades");

// =================== GET ACTIVIDAD TBL_ACTIVIDADES_BITACORA RETROACTIVIDAD ============
$get_vindgroup_actividad_actividades_bitacora = new GetDBOperation("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_DIARIAS_BITACORA");
$get_vindgroup_actividad_actividades_bitacora->columns = "*";
$get_vindgroup_actividad_actividades_bitacora->where = ["ID" => $_REQUEST["id"]];
$router->map('GET', "$entidad/get_actividad_single/actividades_bitacora/", function () {
	global $get_vindgroup_actividad_actividades_bitacora;
	$response = $get_vindgroup_actividad_actividades_bitacora->execute();
	print_r(json_encode($response));
}, $entidad . "get_actividad_single_actividades_bitacora");

// ============================= ELIMINAR ACTIVIDAD ACTIVIDAD =========================
$delete_actividad_actividad = new UpdateDBOperation("TBL_CUSTOM_VINDGROUP_ACTIVIDADES", ["ACTIVO"], "ID");
$router->map('PUT', "$entidad/actividad_eliminar_actividad/", function () {
	global $delete_actividad_actividad, $database, $USUARIO, $INSTANCIA;
	$bitacora = new VndOperationLog("PUT /actividad_eliminar_actividad/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$response = $delete_actividad_actividad->execute();
	print_r(json_encode($response));
});

// ============================= ELIMINAR ACTIVIDAD ACTIVIDAD =========================
$delete_actividad_actividad_bitacora = new UpdateDBOperation("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_DIARIAS_BITACORA", ["ACTIVO"], "ID");
$router->map('PUT', "$entidad/actividad_eliminar_actividad_bitacora/", function () {
	global $delete_actividad_actividad_bitacora, $database, $INSTANCIA, $USUARIO;
	$bitacora = new VndOperationLog("PUT /actividad_eliminar_actividad_bitacora/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$response = $delete_actividad_actividad_bitacora->execute();
	print_r(json_encode($response));
});

// =================== UPDATE PARQUE NUMERACION  =================== 
$update_parque_numeracion = new UpdateDBOperation("TBL_CUSTOM_VINDGROUP_PARQUES", ["CONCEPTO", "NUMEROS_AEORGENERADORES"], "ID");
$router->map('PUT', "$entidad/parque/numeracion/", function () {
	global $update_parque_numeracion, $database, $USUARIO, $INSTANCIA;
	$bitacora = new VndOperationLog("PUT /parque/numeracion/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$response = $update_parque_numeracion->execute();
	print_r(json_encode($response));
}, $entidad . "_update_parque_numeracion");

// ============= MIGRAR ENCARGADOS DE PROYECTOS A TBL ENCARGADOS ========
$router->map('GET', "$entidad/migrar/encargados/to/tbl_encargados/crear_usuario_publico/", function () {
	global $database, $INSTANCIA;
	$correos = $database->query(
		"SELECT DISTINCT ENCARGADO_CORREO FROM TBL_CUSTOM_VINDGROUP_PROYECTOS WHERE ACTIVO = 1 AND ENCARGADO_CORREO IS NOT NULL AND ENCARGADO_CORREO != '';"
	)->fetchAll();
	foreach ($correos as $key => $correo) {
		$correoEncargado = $correo["ENCARGADO_CORREO"];
		$infoEncargado = $database->query(
			"SELECT ID, ENCARGADO_NOMBRE, ENCARGADO_PUESTO, ENCARGADO_TELEFONO, ENCARGADO_CORREO FROM TBL_CUSTOM_VINDGROUP_PROYECTOS WHERE ACTIVO = 1 
				AND ENCARGADO_CORREO = :correoInd ORDER BY ID DESC LIMIT 1
				",
			[
				":correoInd" => $correoEncargado
			]
		)->fetchAll();
		$database->insert("TBL_CUSTOM_VINDGROUP_ENCARGADOS", [
			"ID_INSTANCIA" => $INSTANCIA,
			"NOMBRE" => $infoEncargado[0]["ENCARGADO_NOMBRE"],
			"PUESTO" => $infoEncargado[0]["ENCARGADO_PUESTO"],
			"TELEFONO" => $infoEncargado[0]["ENCARGADO_TELEFONO"],
			"EMAIL" => $infoEncargado[0]["ENCARGADO_CORREO"],
		]);
		if ($database->error()[1] > 0) {
			$response = ["response" => "error", "message" => "No se insertaron registro(s)", "error" => $database->error()[2]];
		}
		$response['ID_ENCARGADO'] = $database->id();
		$correos[$key]["INFORMACION"] = $infoEncargado[0]["ENCARGADO_NOMBRE"];
	}
	$response["data"]["CORREOS"] = $correos;
	print_r(json_encode($response));
}, $entidad . "migrar_encargados_to_tbl_encargados");

// ================= CREAR USUARIOS PUBLICOS WEBSITE Y ACTUALIZAR TBL ENCARGADOS CON SU ID USUARIO PUBLICO =============
$router->map('GET', "$entidad/crear_usuarios_publicos/actualizar_id_usuario_publico/encargados/", function () {
	global $database, $INSTANCIA;
	$encargados = $database->select("TBL_CUSTOM_VINDGROUP_ENCARGADOS", ["ID", "NOMBRE", "TELEFONO", "EMAIL"]);
	foreach ($encargados as $key => $encargado) {
		$emailEncargado = $encargado["EMAIL"];
		$idEncargado = $encargado["ID"];
		if ($database->has("TBL_WEBSITE_USUARIOS_PUBLICOS", ["ID_INSTANCIA" => $INSTANCIA, "EMAIL" => $emailEncargado])) {
			$idUsuarioPublico = $database->get("TBL_WEBSITE_USUARIOS_PUBLICOS", "ID", ["ID_INSTANCIA" => $INSTANCIA, "EMAIL" => $emailEncargado]);
			$database->update("TBL_CUSTOM_VINDGROUP_ENCARGADOS", [
				"ID_USUARIO_PUBLICO" => $idUsuarioPublico
			], [
				"ID" => $idEncargado
			]);
			if ($database->error()[1] > 0) {
				$response = ["response" => "error", "message" => "No se insertaron registro(s)", "error" => $database->error()[2]];
			}
		} else {
			$database->insert("TBL_WEBSITE_USUARIOS_PUBLICOS", [
				"ID_INSTANCIA" => $INSTANCIA,
				"NOMBRE" => $encargado["NOMBRE"],
				"USUARIO" => $encargado["NOMBRE"],
				"EMAIL" => $encargado["EMAIL"],
				"TELEFONO" => $encargado["TELEFONO"]
			]);
			if ($database->error()[1] > 0) {
				$response = ["response" => "error", "message" => "No se insertaron registro(s)", "error" => $database->error()[2]];
			}
			$idUsuarioPublico = $database->id();
			$database->update("TBL_CUSTOM_VINDGROUP_ENCARGADOS", [
				"ID_USUARIO_PUBLICO" => $idUsuarioPublico
			], [
				"ID" => $idEncargado
			]);
			if ($database->error()[1] > 0) {
				$response = ["response" => "error", "message" => "No se insertaron registro(s)", "error" => $database->error()[2]];
			}
		}
	}
	$response["data"]["ENCARGADOS"] = $encargados;
	print_r(json_encode($response));
}, $entidad . "crear_usuarios_publicos/actualizar/id_usuario_publico_encargados");

// ==================== GET ALL ENCARGADOS DE PROYECTOS ======================
$router->map('GET', "$entidad/obtener/todos/encargados/proyectos/", function () {
	global $database;
	$encargados = $database->select("TBL_CUSTOM_VINDGROUP_ENCARGADOS", ["ID", "NOMBRE", "PUESTO", "TELEFONO", "EMAIL"], ["ACTIVO" => 0]);
	$response = ["response" => "success", "data" => $encargados];
	print_r(json_encode($response));
}, $entidad . "obtener_todos_encargados_proyectos");

// ================== GET INFO ENCARGADO ESPECIFICO ========================
$router->map('GET', "$entidad/obtener/encargado_info/espec/", function () {
	$idEncargado = $_REQUEST["id"];
	global $database;
	$info = $database->select("TBL_CUSTOM_VINDGROUP_ENCARGADOS", ["ID","ID_CLIENTE", "NOMBRE", "PUESTO", "TELEFONO", "EMAIL"], ["ID" => $idEncargado]);
	$response = ["response" => "success", "data" => $info];
	print_r(json_encode($response));
}, $entidad . "obtener_encargado_info_espec");

// ============== UPDATE ENCARGADO INFORMACION =====================
$router->map('PUT', "$entidad/update/encargado/info/", function () {
	global $database;
	$json = file_get_contents("php://input");
	$usuarioData = json_decode($json);
	$response = [];
	$response["response"] = "success";

	$database->update(
		"TBL_CUSTOM_VINDGROUP_ENCARGADOS",
		[
			"NOMBRE" => $usuarioData->NOMBRE,
			"PUESTO" => $usuarioData->PUESTO,
			"TELEFONO" => $usuarioData->TELEFONO,
			"EMAIL" => $usuarioData->EMAIL,
			"ID_CLIENTE" => $usuarioData->ID_CLIENTE
		],
		[
			"ID" => $usuarioData->ID
		]
	);
	print_r(json_encode($response));
}, $entidad . "update_encargado_info");

// ================ ELIMINAR ENCARGADO =================
$router->map('PUT', "$entidad/delete/encargado/", function () {
	$idEncargado = $_REQUEST["id"];
	global $database;
	$response["response"] = "success";
	$database->update(
		"TBL_CUSTOM_VINDGROUP_ENCARGADOS",
		[
			"ACTIVO" => 1
		],
		[
			"ID" => $idEncargado
		]
	);
	print_r(json_encode($response));
}, $entidad . "delete_encargado");

// ================= GET INFORMACION DE PROYECTO COTIZACION =======================
$router->map('GET', "$entidad/get/informacion/proyecto_cotizacion/", function () {
	$id = $_REQUEST["id"];
	global $database;
	$informacion = $database->select("TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION", ["ID", "CODIGO", "NOMBRE", "WTGS", "COTIZACION", "COSTO_WTG", "COSTO_HORA", "SUBTOTAL", "NUM_TECNICOS", "MARGEN", "EMPRESA", "CURRENCY", "JORNADA_HORAS", "DIAS_LABORALES", "MOBDEMOB_INCLUIDO", "COSTO_MOBDEMOB"], ["ID" => $id, "ACTIVO" => 1]);
	$response = ["response" => "success", "data" => $informacion];

	print_r(json_encode($response));
}, $entidad . "get_informacion_proyecto_cotizacion");

// =================== GET DASHBOARD =========================
$router->map('GET', "$entidad/dashboard/", function () {
	global  $database, $INSTANCIA;
	$fecha_ini = $_REQUEST["fecha_ini"];
	$fecha_fin = $_REQUEST["fecha_fin"];
	$rango = $_REQUEST["rango"];
	$response["proyectos"] = $database->count("TBL_CUSTOM_VINDGROUP_PROYECTOS", ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1, "STATUS" => "Activo"]);
	$response["parques"] = $database->count("TBL_CUSTOM_VINDGROUP_PARQUES", ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1]);
	$response["tecnicos"] = $database->count("TBL_CUSTOM_VINDGROUP_TECNICOS", ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1]);
	$response["response"] = "success";
	$response["aerogeneradores"] = $database->sum("TBL_CUSTOM_VINDGROUP_PARQUES", "AEROGENERADORES", ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1]);
	$horas = $database->query("SELECT (SELECT SUM(TIME_TO_SEC( TIMEDIFF(HORA_FIN,HORA_INICIO)) )FROM TBL_CUSTOM_VINDGROUP_ACTIVIDADES_DIARIAS_BITACORA WHERE ID_PROYECTO IN (SELECT ID FROM TBL_CUSTOM_VINDGROUP_PROYECTOS WHERE ACTIVO = 1) AND  ACTIVO = 1 AND ACTIVIDAD != 'Hora de comida' AND  TIMEDIFF(HORA_FIN,HORA_INICIO) > '00:00:00') + (SELECT SUM(TIME_TO_SEC( TIMEDIFF(HORA_FIN,HORA_INICIO  )))FROM TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS WHERE ARCHIVADO = 0 AND TIMEDIFF(HORA_FIN,HORA_INICIO) > 0  AND ID_PROYECTO IN (SELECT ID FROM TBL_CUSTOM_VINDGROUP_PROYECTOS WHERE ACTIVO = 1) OR  ID_ACTIVIDAD  IN (SELECT ID FROM TBL_CUSTOM_VINDGROUP_ACTIVIDADES WHERE ID_PROYECTO IN (SELECT ID FROM TBL_CUSTOM_VINDGROUP_PROYECTOS WHERE ACTIVO = 1)  AND ACTIVO =1 AND ARCHIVADO  = 0 )) + (SELECT SUM(TIME_TO_SEC(TIMEDIFF(HORA_FIN,HORA_INICIO  ))) FROM TBL_CUSTOM_VINDGROUP_ACTIVIDADES WHERE ARCHIVADO = 0  AND ACTIVO = 1 AND  TIMEDIFF(HORA_FIN,HORA_INICIO ) > 0 AND ID_PROYECTO IN (SELECT ID FROM TBL_CUSTOM_VINDGROUP_PROYECTOS WHERE ACTIVO = 1)) AS SEGUNDOS")->fetchAll()[0]["SEGUNDOS"];
	//converti los segundos a  horas, minutos
	$horas = $horas / 3600;
	$horas = floor($horas);
	/* $minutos = ($horas - floor($horas)) * 60;
		$minutos = floor($minutos);
		$segundos = ($minutos - floor($minutos)) * 60;
		$segundos = floor($segundos); */
	$response["horas"] = $horas;
	/* .":".$minutos.":".$segundos; */
	if ($rango == "m") {
		$horas_actividades_diarias = $database->query("SELECT SUM(TIME_TO_SEC( TIMEDIFF(HORA_FIN,HORA_INICIO))) AS SEGUNDOS , MONTH( FECHA) AS MES FROM TBL_CUSTOM_VINDGROUP_ACTIVIDADES_DIARIAS_BITACORA WHERE ID_PROYECTO IN (SELECT ID FROM TBL_CUSTOM_VINDGROUP_PROYECTOS WHERE ACTIVO = 1) AND  ACTIVO = 1 AND ACTIVIDAD != 'Hora de comida' AND  TIMEDIFF(HORA_FIN,HORA_INICIO) > '00:00:00' AND FECHA BETWEEN '$fecha_ini' AND '$fecha_fin' GROUP BY MONTH(FECHA)")->fetchAll();
		$response["horas_actividades_diarias"] = $horas_actividades_diarias;

		$horas_actividades = $database->query("SELECT SUM(TIME_TO_SEC( TIMEDIFF(HORA_FIN,HORA_INICIO))) AS SEGUNDOS , MONTH( FECHA) AS MES FROM TBL_CUSTOM_VINDGROUP_ACTIVIDADES WHERE ID_PROYECTO IN (SELECT ID FROM TBL_CUSTOM_VINDGROUP_PROYECTOS WHERE ACTIVO = 1) AND  ACTIVO = 1  AND ARCHIVADO = 0 AND TIMEDIFF(HORA_FIN,HORA_INICIO) > '00:00:00' AND   MONTH( FECHA) IS NOT NULL AND FECHA BETWEEN '$fecha_ini' AND '$fecha_fin' GROUP BY MONTH(FECHA)")->fetchAll();
		$response["horas_actividades"] = $horas_actividades;
		$horas_notrabajadas_actividades = $database->query("SELECT SUM(TIME_TO_SEC( TIMEDIFF(TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS.HORA_FIN,TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS.HORA_INICIO  ))) AS SEGUNDOS ,MONTH( TBL_CUSTOM_VINDGROUP_ACTIVIDADES.FECHA) AS MES FROM TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS, TBL_CUSTOM_VINDGROUP_ACTIVIDADES WHERE TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS.ID_ACTIVIDAD  =   TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID AND TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ACTIVO = 1 AND TBL_CUSTOM_VINDGROUP_ACTIVIDADES.FECHA IS NOT NULL AND TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS.ACTIVO = 1 AND TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS.ARCHIVADO = 0  AND TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ARCHIVADO = 0  AND  TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID_PROYECTO IN (SELECT ID FROM TBL_CUSTOM_VINDGROUP_PROYECTOS WHERE ACTIVO = 1 ) AND TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS.FECHA BETWEEN '$fecha_ini' AND '$fecha_fin' GROUP BY MONTH(TBL_CUSTOM_VINDGROUP_ACTIVIDADES.FECHA)")->fetchAll();
		$response["horas_notrabajadas_actividades"] = $horas_notrabajadas_actividades;

		$horas_notrabajadas_proyecto = $database->query("SELECT SUM(TIME_TO_SEC( TIMEDIFF(HORA_FIN,HORA_INICIO))) AS SEGUNDOS , MONTH( FECHA) AS MES FROM TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS WHERE ACTIVO = 1  AND ARCHIVADO = 0 AND ID_PROYECTO IN (SELECT ID FROM  TBL_CUSTOM_VINDGROUP_PROYECTOS  WHERE ACTIVO = 1 ) AND FECHA BETWEEN '$fecha_ini' AND '$fecha_fin' GROUP BY MONTH(FECHA)")->fetchAll();
	} else if ($rango == "s") {
		$horas_actividades_diarias = $database->query("SELECT SUM(TIME_TO_SEC( TIMEDIFF(HORA_FIN,HORA_INICIO))) AS SEGUNDOS , WEEK( FECHA) AS MES FROM TBL_CUSTOM_VINDGROUP_ACTIVIDADES_DIARIAS_BITACORA WHERE ID_PROYECTO IN (SELECT ID FROM TBL_CUSTOM_VINDGROUP_PROYECTOS WHERE ACTIVO = 1) AND  ACTIVO = 1 AND ACTIVIDAD != 'Hora de comida' AND  TIMEDIFF(HORA_FIN,HORA_INICIO) > '00:00:00' AND FECHA BETWEEN '$fecha_ini' AND '$fecha_fin' GROUP BY WEEK(FECHA)")->fetchAll();
		$response["horas_actividades_diarias"] = $horas_actividades_diarias;

		$horas_actividades = $database->query("SELECT SUM(TIME_TO_SEC( TIMEDIFF(HORA_FIN,HORA_INICIO))) AS SEGUNDOS , WEEK( FECHA) AS MES FROM TBL_CUSTOM_VINDGROUP_ACTIVIDADES WHERE ID_PROYECTO IN (SELECT ID FROM TBL_CUSTOM_VINDGROUP_PROYECTOS WHERE ACTIVO = 1) AND  ACTIVO = 1  AND ARCHIVADO = 0 AND TIMEDIFF(HORA_FIN,HORA_INICIO) > '00:00:00' AND   WEEK( FECHA) IS NOT NULL AND FECHA BETWEEN '$fecha_ini' AND '$fecha_fin' GROUP BY WEEK(FECHA)")->fetchAll();
		$response["horas_actividades"] = $horas_actividades;
		$horas_notrabajadas_actividades = $database->query("SELECT SUM(TIME_TO_SEC( TIMEDIFF(TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS.HORA_FIN,TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS.HORA_INICIO  ))) AS SEGUNDOS ,WEEK( TBL_CUSTOM_VINDGROUP_ACTIVIDADES.FECHA) AS MES FROM TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS, TBL_CUSTOM_VINDGROUP_ACTIVIDADES WHERE TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS.ID_ACTIVIDAD  =   TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID AND TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ACTIVO = 1 AND TBL_CUSTOM_VINDGROUP_ACTIVIDADES.FECHA IS NOT NULL AND TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS.ACTIVO = 1 AND TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS.ARCHIVADO = 0  AND TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ARCHIVADO = 0  AND  TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID_PROYECTO IN (SELECT ID FROM TBL_CUSTOM_VINDGROUP_PROYECTOS WHERE ACTIVO = 1 ) AND TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS.FECHA BETWEEN '$fecha_ini' AND '$fecha_fin' GROUP BY WEEK(TBL_CUSTOM_VINDGROUP_ACTIVIDADES.FECHA)")->fetchAll();
		$response["horas_notrabajadas_actividades"] = $horas_notrabajadas_actividades;

		$horas_notrabajadas_proyecto = $database->query("SELECT SUM(TIME_TO_SEC( TIMEDIFF(HORA_FIN,HORA_INICIO))) AS SEGUNDOS , WEEK( FECHA) AS MES FROM TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS WHERE ACTIVO = 1  AND ARCHIVADO = 0 AND ID_PROYECTO IN (SELECT ID FROM  TBL_CUSTOM_VINDGROUP_PROYECTOS  WHERE ACTIVO = 1 ) AND FECHA BETWEEN '$fecha_ini' AND '$fecha_fin' GROUP BY WEEK(FECHA)")->fetchAll();
	} else if ($rango == 'd') {
		$horas_actividades_diarias = $database->query("SELECT SUM(TIME_TO_SEC( TIMEDIFF(HORA_FIN,HORA_INICIO))) AS SEGUNDOS , FECHA AS MES FROM TBL_CUSTOM_VINDGROUP_ACTIVIDADES_DIARIAS_BITACORA WHERE ID_PROYECTO IN (SELECT ID FROM TBL_CUSTOM_VINDGROUP_PROYECTOS WHERE ACTIVO = 1) AND  ACTIVO = 1 AND ACTIVIDAD != 'Hora de comida' AND  TIMEDIFF(HORA_FIN,HORA_INICIO) > '00:00:00' AND FECHA BETWEEN '$fecha_ini' AND '$fecha_fin' GROUP BY FECHA")->fetchAll();
		$response["horas_actividades_diarias"] = $horas_actividades_diarias;

		$horas_actividades = $database->query("SELECT SUM(TIME_TO_SEC( TIMEDIFF(HORA_FIN,HORA_INICIO))) AS SEGUNDOS , FECHA AS MES FROM TBL_CUSTOM_VINDGROUP_ACTIVIDADES WHERE ID_PROYECTO IN (SELECT ID FROM TBL_CUSTOM_VINDGROUP_PROYECTOS WHERE ACTIVO = 1) AND  ACTIVO = 1  AND ARCHIVADO = 0 AND TIMEDIFF(HORA_FIN,HORA_INICIO) > '00:00:00' AND   FECHA IS NOT NULL AND FECHA BETWEEN '$fecha_ini' AND '$fecha_fin' GROUP BY FECHA")->fetchAll();
		$response["horas_actividades"] = $horas_actividades;
		$horas_notrabajadas_actividades = $database->query("SELECT SUM(TIME_TO_SEC( TIMEDIFF(TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS.HORA_FIN,TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS.HORA_INICIO  ))) AS SEGUNDOS ,TBL_CUSTOM_VINDGROUP_ACTIVIDADES.FECHA AS MES FROM TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS, TBL_CUSTOM_VINDGROUP_ACTIVIDADES WHERE TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS.ID_ACTIVIDAD  =   TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID AND TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ACTIVO = 1 AND TBL_CUSTOM_VINDGROUP_ACTIVIDADES.FECHA IS NOT NULL AND TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS.ACTIVO = 1 AND TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS.ARCHIVADO = 0  AND TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ARCHIVADO = 0  AND  TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID_PROYECTO IN (SELECT ID FROM TBL_CUSTOM_VINDGROUP_PROYECTOS WHERE ACTIVO = 1 ) AND TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS.FECHA BETWEEN '$fecha_ini' AND '$fecha_fin' GROUP BY TBL_CUSTOM_VINDGROUP_ACTIVIDADES.FECHA")->fetchAll();
		$response["horas_notrabajadas_actividades"] = $horas_notrabajadas_actividades;

		$horas_notrabajadas_proyecto = $database->query("SELECT SUM(TIME_TO_SEC( TIMEDIFF(HORA_FIN,HORA_INICIO))) AS SEGUNDOS , FECHA AS MES FROM TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS WHERE ACTIVO = 1  AND ARCHIVADO = 0 AND ID_PROYECTO IN (SELECT ID FROM  TBL_CUSTOM_VINDGROUP_PROYECTOS  WHERE ACTIVO = 1 ) AND FECHA BETWEEN '$fecha_ini' AND '$fecha_fin' GROUP BY FECHA")->fetchAll();
	}
	$segundos = [];
	foreach ($horas_actividades_diarias as $key => $value) {
		$segundos[$value["MES"]] = $value["SEGUNDOS"];
	}
	foreach ($horas_actividades as $key => $value) {
		$segundos[$value["MES"]] += $value["SEGUNDOS"];
	}
	foreach ($horas_notrabajadas_actividades as $key => $value) {
		$segundos[$value["MES"]] += $value["SEGUNDOS"];
	}
	foreach ($horas_notrabajadas_proyecto as $key => $value) {
		$segundos[$value["MES"]] += $value["SEGUNDOS"];
	}
	//sumar horas 
	//converti los segundos a  horas, minutos
	$horas = 0;
	foreach ($segundos as $key => $value) {
		$horas = $value / 3600;
		// 2 decimales
		$horas = round($horas, 2);
		//var_dump($horas);
		/* $minutos = ($horas - floor($horas)) * 60;
			$minutos = floor($minutos); */
		$segundos[$key] = $horas;
	}
	//ordernar el array
	ksort($segundos);

	$response["segundos"] = $segundos;
	print_r(json_encode($response));
}, $entidad . "_get_dashboard");

// =================== GET DASHBOARD PROYECTO =========================
$router->map('GET', "$entidad/dashboard_proyecto/", function () {
	global  $database, $INSTANCIA;
	$fecha_ini = $_REQUEST["fecha_ini"];
	$fecha_fin = $_REQUEST["fecha_fin"];
	$rango = $_REQUEST["rango"];
	$id_proyecto = $_REQUEST["id_proyecto"];

	$wtgs_datos = $database->select(
		"TBL_CUSTOM_VINDGROUP_AEROGENERADORES",
		["[><]TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES" => ["ID" => "ID_AEROGENERADOR"], "[><]TBL_CUSTOM_VINDGROUP_PROYECTOS" => ["TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES.ID_PROYECTO" => "ID"]],
		["TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ID"],
		Medoo\Medoo::raw("WHERE TBL_CUSTOM_VINDGROUP_PROYECTOS.ID = " . $_REQUEST["id_proyecto"] . " AND TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ID_INSTANCIA = " . $INSTANCIA . " AND TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ACTIVO = 1 AND TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ID IN (SELECT DISTINCT ID_AEROGENERADOR FROM TBL_CUSTOM_VINDGROUP_ACTIVIDADES WHERE ID_PROYECTO = " . $_REQUEST["id_proyecto"] . " AND FECHA IS NOT NULL AND ACTIVO = 1 AND ARCHIVADO = 0)")
	);

	$aeros_completos = 0;
	foreach ($wtgs_datos as $key => $value) {
		$aeros_activ_total = $database->count(
			"TBL_CUSTOM_VINDGROUP_ACTIVIDADES",
			["TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1, "TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID_AEROGENERADOR" => $value["ID"], "ARCHIVADO" => 0]
		);		

		$aeros_activ_completas = $database->get(
			"TBL_CUSTOM_VINDGROUP_ACTIVIDADES",
			["[><]TBL_CUSTOM_VINDGROUP_REPORTES_FIRMA" => ["FECHA", "ID_PROYECTO"]],
			["completas" => Medoo\Medoo::raw("COUNT(DISTINCT <TBL_CUSTOM_VINDGROUP_ACTIVIDADES.FECHA>, <TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ACTIVIDAD>)")],
			["TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1, "TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID_AEROGENERADOR" => $value["ID"], "HORA_INICIO[!]" => "00:00:00", "TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ARCHIVADO" => 0]
		);	

		if ($aeros_activ_completas["completas"] / $aeros_activ_total == 1) $aeros_completos++;
	}
	
	$response["nombre"] = $database->get("TBL_CUSTOM_VINDGROUP_PROYECTOS", "NOMBRE", ["ID" => $id_proyecto]);
	$response["tecnicos"] = $database->count("TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS", ["ID_PROYECTO" => $id_proyecto]);
	$response["response"] = "success";
	$response["aerogeneradores"] = $database->get("TBL_CUSTOM_VINDGROUP_PROYECTOS", "WTGS", ["ID" => $id_proyecto]);
	$response["aerogeneradores_completos"] = $aeros_completos;
	$segundos = $database->query("SELECT (SELECT SUM(TIME_TO_SEC( TIMEDIFF(HORA_FIN,HORA_INICIO)) )FROM TBL_CUSTOM_VINDGROUP_ACTIVIDADES_DIARIAS_BITACORA WHERE ID_PROYECTO = $id_proyecto AND  ACTIVO = 1 AND ACTIVIDAD != 'Hora de comida' AND  TIMEDIFF(HORA_FIN,HORA_INICIO) > '00:00:00') + (SELECT SUM(TIME_TO_SEC(TIMEDIFF(HORA_FIN,HORA_INICIO  ))) FROM TBL_CUSTOM_VINDGROUP_ACTIVIDADES WHERE ARCHIVADO = 0  AND ACTIVO = 1 AND  TIMEDIFF(HORA_FIN,HORA_INICIO ) > 0 AND ID_PROYECTO = $id_proyecto) AS SEGUNDOS_TRABAJADOS, 
			(SELECT IF( (SELECT SUM(TIME_TO_SEC( TIMEDIFF(HORA_FIN,HORA_INICIO ))) FROM TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS WHERE ARCHIVADO = 0 AND TIMEDIFF(HORA_FIN,HORA_INICIO) > 0  AND ID_PROYECTO = $id_proyecto OR  ID_ACTIVIDAD  IN (SELECT ID FROM TBL_CUSTOM_VINDGROUP_ACTIVIDADES WHERE ID_PROYECTO = $id_proyecto)  AND ACTIVO = 1 AND ARCHIVADO  = 0), (SELECT SUM(TIME_TO_SEC( TIMEDIFF(HORA_FIN,HORA_INICIO  ) )) FROM TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS WHERE ARCHIVADO = 0 AND TIMEDIFF(HORA_FIN,HORA_INICIO) > 0  AND ID_PROYECTO = $id_proyecto OR  ID_ACTIVIDAD  IN (SELECT ID FROM TBL_CUSTOM_VINDGROUP_ACTIVIDADES WHERE ID_PROYECTO = $id_proyecto)  AND ACTIVO = 1 AND ARCHIVADO  = 0),'0')) AS SEGUNDOS_NO_TRABAJADOS")->fetchAll()[0];


	//converti los segundos a  horas, minutos
	$horas = $segundos["SEGUNDOS_TRABAJADOS"] / 3600;
	//$horas = floor($horas);

	$horas_stand_by = $segundos["SEGUNDOS_NO_TRABAJADOS"] / 3600;
	/* $minutos = ($horas - floor($horas)) * 60;
		$minutos = floor($minutos);
		$segundos = ($minutos - floor($minutos)) * 60;
		$segundos = floor($segundos); */
	$response["horas"] = $horas;
	$response["horas_stand_by"] = $horas_stand_by;
	/* .":".$minutos.":".$segundos; */
	if ($rango == "m") {
		$horas_actividades_diarias = $database->query("SELECT SUM(TIME_TO_SEC( TIMEDIFF(HORA_FIN,HORA_INICIO))) AS SEGUNDOS , MONTH( FECHA) AS MES FROM TBL_CUSTOM_VINDGROUP_ACTIVIDADES_DIARIAS_BITACORA WHERE ID_PROYECTO = $id_proyecto AND  ACTIVO = 1 AND ACTIVIDAD != 'Hora de comida' AND  TIMEDIFF(HORA_FIN,HORA_INICIO) > '00:00:00' AND FECHA BETWEEN '$fecha_ini' AND '$fecha_fin' GROUP BY MONTH(FECHA)")->fetchAll();
		$response["horas_actividades_diarias"] = $horas_actividades_diarias;

		$horas_actividades = $database->query("SELECT SUM(TIME_TO_SEC( TIMEDIFF(HORA_FIN,HORA_INICIO))) AS SEGUNDOS , MONTH( FECHA) AS MES FROM TBL_CUSTOM_VINDGROUP_ACTIVIDADES WHERE ID_PROYECTO = $id_proyecto AND  ACTIVO = 1  AND ARCHIVADO = 0 AND TIMEDIFF(HORA_FIN,HORA_INICIO) > '00:00:00' AND   MONTH( FECHA) IS NOT NULL AND FECHA BETWEEN '$fecha_ini' AND '$fecha_fin' GROUP BY MONTH(FECHA)")->fetchAll();
		$response["horas_actividades"] = $horas_actividades;
		$horas_notrabajadas_actividades = $database->query("SELECT SUM(TIME_TO_SEC( TIMEDIFF(TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS.HORA_FIN,TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS.HORA_INICIO))) AS SEGUNDOS , MONTH(TBL_CUSTOM_VINDGROUP_ACTIVIDADES.FECHA) AS MES FROM TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS LEFT JOIN TBL_CUSTOM_VINDGROUP_ACTIVIDADES ON TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS.ID_ACTIVIDAD = TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID WHERE TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS.ID_ACTIVIDAD IS NOT NULL AND ID_ACTIVIDAD IN(SELECT ID FROM TBL_CUSTOM_VINDGROUP_ACTIVIDADES WHERE ID_PROYECTO = $id_proyecto AND ACTIVO = 1 AND ARCHIVADO  = 0) AND TBL_CUSTOM_VINDGROUP_ACTIVIDADES.FECHA BETWEEN '$fecha_ini' AND '$fecha_fin' AND TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ACTIVO = 1 AND TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ARCHIVADO  = 0 GROUP BY MONTH(TBL_CUSTOM_VINDGROUP_ACTIVIDADES.FECHA)")->fetchAll();
		$response["horas_notrabajadas_actividades"] = $horas_notrabajadas_actividades;

		$horas_notrabajadas_proyecto = $database->query("SELECT SUM(TIME_TO_SEC( TIMEDIFF(HORA_FIN,HORA_INICIO))) AS SEGUNDOS , MONTH( FECHA) AS MES FROM TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS WHERE ACTIVO = 1  AND ARCHIVADO = 0 AND ID_PROYECTO = $id_proyecto AND FECHA BETWEEN '$fecha_ini' AND '$fecha_fin' GROUP BY MONTH(FECHA)")->fetchAll();
		$response["horas_notrabajadas_proyecto"] = $horas_notrabajadas_proyecto;
	} else if ($rango == "s") {
		$horas_actividades_diarias = $database->query("SELECT SUM(TIME_TO_SEC( TIMEDIFF(HORA_FIN,HORA_INICIO))) AS SEGUNDOS , WEEK( FECHA) AS MES FROM TBL_CUSTOM_VINDGROUP_ACTIVIDADES_DIARIAS_BITACORA WHERE ID_PROYECTO = $id_proyecto AND  ACTIVO = 1 AND ACTIVIDAD != 'Hora de comida' AND  TIMEDIFF(HORA_FIN,HORA_INICIO) > '00:00:00' AND FECHA BETWEEN '$fecha_ini' AND '$fecha_fin' GROUP BY WEEK(FECHA)")->fetchAll();
		$response["horas_actividades_diarias"] = $horas_actividades_diarias;

		$horas_actividades = $database->query("SELECT SUM(TIME_TO_SEC( TIMEDIFF(HORA_FIN,HORA_INICIO))) AS SEGUNDOS , WEEK( FECHA) AS MES FROM TBL_CUSTOM_VINDGROUP_ACTIVIDADES WHERE ID_PROYECTO = $id_proyecto AND  ACTIVO = 1  AND ARCHIVADO = 0 AND TIMEDIFF(HORA_FIN,HORA_INICIO) > '00:00:00' AND   WEEK( FECHA) IS NOT NULL AND FECHA BETWEEN '$fecha_ini' AND '$fecha_fin' GROUP BY WEEK(FECHA)")->fetchAll();
		$response["horas_actividades"] = $horas_actividades;
		$horas_notrabajadas_actividades = $database->query("SELECT SUM(TIME_TO_SEC( TIMEDIFF(TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS.HORA_FIN,TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS.HORA_INICIO))) AS SEGUNDOS , WEEK(TBL_CUSTOM_VINDGROUP_ACTIVIDADES.FECHA) AS MES FROM TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS LEFT JOIN TBL_CUSTOM_VINDGROUP_ACTIVIDADES ON TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS.ID_ACTIVIDAD = TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID WHERE TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS.ID_ACTIVIDAD IS NOT NULL AND ID_ACTIVIDAD IN(SELECT ID FROM TBL_CUSTOM_VINDGROUP_ACTIVIDADES WHERE ID_PROYECTO = $id_proyecto AND ACTIVO = 1 AND ARCHIVADO  = 0) AND TBL_CUSTOM_VINDGROUP_ACTIVIDADES.FECHA BETWEEN '$fecha_ini' AND '$fecha_fin' AND TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ACTIVO = 1 AND TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ARCHIVADO  = 0 GROUP BY WEEK(TBL_CUSTOM_VINDGROUP_ACTIVIDADES.FECHA)")->fetchAll();
		$response["horas_notrabajadas_actividades"] = $horas_notrabajadas_actividades;

		$horas_notrabajadas_proyecto = $database->query("SELECT SUM(TIME_TO_SEC( TIMEDIFF(HORA_FIN,HORA_INICIO))) AS SEGUNDOS , WEEK( FECHA) AS MES FROM TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS WHERE ACTIVO = 1  AND ARCHIVADO = 0 AND ID_PROYECTO = $id_proyecto AND FECHA BETWEEN '$fecha_ini' AND '$fecha_fin' GROUP BY WEEK(FECHA)")->fetchAll();
		$response["horas_notrabajadas_proyecto"] = $horas_notrabajadas_proyecto;
	} else if ($rango == 'd') {
		$horas_actividades_diarias = $database->query("SELECT SUM(TIME_TO_SEC( TIMEDIFF(HORA_FIN,HORA_INICIO))) AS SEGUNDOS , FECHA AS MES FROM TBL_CUSTOM_VINDGROUP_ACTIVIDADES_DIARIAS_BITACORA WHERE ID_PROYECTO = $id_proyecto AND  ACTIVO = 1 AND ACTIVIDAD != 'Hora de comida' AND  TIMEDIFF(HORA_FIN,HORA_INICIO) > '00:00:00' AND FECHA BETWEEN '$fecha_ini' AND '$fecha_fin' GROUP BY FECHA")->fetchAll();
		$response["horas_actividades_diarias"] = $horas_actividades_diarias;

		$horas_actividades = $database->query("SELECT SUM(TIME_TO_SEC( TIMEDIFF(HORA_FIN,HORA_INICIO))) AS SEGUNDOS , FECHA AS MES FROM TBL_CUSTOM_VINDGROUP_ACTIVIDADES WHERE ID_PROYECTO = $id_proyecto AND  ACTIVO = 1  AND ARCHIVADO = 0 AND TIMEDIFF(HORA_FIN,HORA_INICIO) > '00:00:00' AND   FECHA IS NOT NULL AND FECHA BETWEEN '$fecha_ini' AND '$fecha_fin' GROUP BY FECHA")->fetchAll();
		$response["horas_actividades"] = $horas_actividades;
		$horas_notrabajadas_actividades = $database->query("SELECT SUM(TIME_TO_SEC( TIMEDIFF(TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS.HORA_FIN,TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS.HORA_INICIO))) AS SEGUNDOS , TBL_CUSTOM_VINDGROUP_ACTIVIDADES.FECHA AS MES FROM TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS LEFT JOIN TBL_CUSTOM_VINDGROUP_ACTIVIDADES ON TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS.ID_ACTIVIDAD = TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID WHERE TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS.ID_ACTIVIDAD IS NOT NULL AND ID_ACTIVIDAD IN(SELECT ID FROM TBL_CUSTOM_VINDGROUP_ACTIVIDADES WHERE ID_PROYECTO = $id_proyecto AND ACTIVO = 1 AND ARCHIVADO  = 0) AND TBL_CUSTOM_VINDGROUP_ACTIVIDADES.FECHA BETWEEN '$fecha_ini' AND '$fecha_fin' AND TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ACTIVO = 1 AND TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ARCHIVADO  = 0 GROUP BY TBL_CUSTOM_VINDGROUP_ACTIVIDADES.FECHA")->fetchAll();
		$response["horas_notrabajadas_actividades"] = $horas_notrabajadas_actividades;

		$horas_notrabajadas_proyecto = $database->query("SELECT SUM(TIME_TO_SEC( TIMEDIFF(HORA_FIN,HORA_INICIO))) AS SEGUNDOS , FECHA AS MES FROM TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS WHERE ACTIVO = 1  AND ARCHIVADO = 0 AND ID_PROYECTO = $id_proyecto AND FECHA BETWEEN '$fecha_ini' AND '$fecha_fin' GROUP BY FECHA")->fetchAll();
		$response["horas_notrabajadas_proyecto"] = $horas_notrabajadas_proyecto;
	}
	$segundos = [];
	$segundos_standby = [];
	foreach ($horas_actividades_diarias as $key => $value) {
		$segundos[$value["MES"]] = $value["SEGUNDOS"];
		$segundos_standby[$value["MES"]] = 0;
	}
	foreach ($horas_actividades as $key => $value) {
		$segundos[$value["MES"]] += $value["SEGUNDOS"];
		$segundos_standby[$value["MES"]] += 0;
	}
	foreach ($horas_notrabajadas_actividades as $key => $value) {
		$segundos[$value["MES"]] += 0;
		$segundos_standby[$value["MES"]] += $value["SEGUNDOS"];
	}
	foreach ($horas_notrabajadas_proyecto as $key => $value) {
		$segundos[$value["MES"]] += 0;
		$segundos_standby[$value["MES"]] += $value["SEGUNDOS"];
	}
	//sumar horas 
	//converti los segundos a  horas, minutos
	$horas = 0;
	foreach ($segundos as $key => $value) {
		$horas = $value / 3600;
		// 2 decimales
		$horas = round($horas, 2);
		//var_dump($horas);
		/* $minutos = ($horas - floor($horas)) * 60;
			$minutos = floor($minutos); */
		$segundos[$key] = $horas;
	}
	foreach ($segundos_standby as $key => $value) {
		$horas = $value / 3600;
		$horas = round($horas, 2);
		$segundos_standby[$key] = $horas;
	}
	//ordernar el array
	ksort($segundos);
	ksort($segundos_standby);

	$response["segundos_trabajados"] = $segundos;
	$response["segundos_no_trabajados"] = $segundos_standby;
	print_r(json_encode($response));
}, $entidad . "_get_dashboard_by_project");

// ========== RELACIONAR ENCARGADOS DE PROYECTO Y PROYECTO COTIZACION CON TBL ENCARGADOS ============
$router->map('GET', "$entidad/relacionar_encargados/encargados_proyecto/", function () {
	global $database, $INSTANCIA;
	//RELACIONAR CON TBL_CUSTOM_VINDGROUP_PROYECTOS
	$proyectos = $database->select("TBL_CUSTOM_VINDGROUP_PROYECTOS", ["ID", "ENCARGADO_NOMBRE", "ENCARGADO_PUESTO", "ENCARGADO_TELEFONO", "ENCARGADO_CORREO"]);
	foreach ($proyectos as $key => $proyecto) {
		$emailEncarg = $proyecto["ENCARGADO_CORREO"];
		$idProyecto = $proyecto["ID"];
		$idEncargado = $database->get("TBL_CUSTOM_VINDGROUP_ENCARGADOS", ["ID"], ["EMAIL" => $emailEncarg]);
		if (!$idEncargado) {
			$database->insert("TBL_CUSTOM_VINDGROUP_ENCARGADOS", [
				"ID_INSTANCIA" => $INSTANCIA,
				"NOMBRE" => $proyecto["ENCARGADO_NOMBRE"],
				"PUESTO" => $proyecto["ENCARGADO_PUESTO"],
				"TELEFONO" => $proyecto["ENCARGADO_TELEFONO"],
				"EMAIL" => $proyecto["ENCARGADO_CORREO"],
			]);
			if ($database->error()[1] > 0) {
				$response = ["response" => "error", "message" => "No se insertaron registro(s)", "error" => $database->error()[2]];
			}
			$id_encargado = $database->id();
			$database->update(
				"TBL_CUSTOM_VINDGROUP_PROYECTOS",
				[
					"ID_ENCARGADO" => $id_encargado
				],
				[
					"ID" => $idProyecto
				]
			);
			if ($database->error()[1] > 0) {
				$response = ["response" => "error", "message" => "No se actualizaron registro(s)", "error" => $database->error()[2]];
			}
		} else {
			$database->update(
				"TBL_CUSTOM_VINDGROUP_PROYECTOS",
				[
					"ID_ENCARGADO" => $idEncargado["ID"]
				],
				[
					"ID" => $idProyecto
				]
			);
			if ($database->error()[1] > 0) {
				$response = ["response" => "error", "message" => "No se actualizaron registro(s)", "error" => $database->error()[2]];
			}
		}
	}
	$proyectosCotizacion = $database->select("TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION", ["ID", "ENCARGADO_NOMBRE", "ENCARGADO_PUESTO", "ENCARGADO_TELEFONO", "ENCARGADO_CORREO"]);
	foreach ($proyectosCotizacion as $key1 => $proyectoC) {
		$emailEncargC = $proyectoC["ENCARGADO_CORREO"];
		$idProyectoC = $proyectoC["ID"];
		$idEncargadoC = $database->get("TBL_CUSTOM_VINDGROUP_ENCARGADOS", ["ID"], ["EMAIL" => $emailEncargC]);
		if (!$idEncargadoC) {
			$database->insert("TBL_CUSTOM_VINDGROUP_ENCARGADOS", [
				"ID_INSTANCIA" => $INSTANCIA,
				"NOMBRE" => $proyectoC["ENCARGADO_NOMBRE"],
				"PUESTO" => $proyectoC["ENCARGADO_PUESTO"],
				"TELEFONO" => $proyectoC["ENCARGADO_TELEFONO"],
				"EMAIL" => $proyectoC["ENCARGADO_CORREO"],
			]);
			if ($database->error()[1] > 0) {
				$response = ["response" => "error", "message" => "No se insertaron registro(s)", "error" => $database->error()[2]];
			}
			$id_encargadoC = $database->id();
			$database->update(
				"TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION",
				[
					"ID_ENCARGADO" => $id_encargadoC
				],
				[
					"ID" => $idProyectoC
				]
			);
			if ($database->error()[1] > 0) {
				$response = ["response" => "error", "message" => "No se actualizaron registro(s)", "error" => $database->error()[2]];
			}
		} else {
			$database->update(
				"TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION",
				[
					"ID_ENCARGADO" => $idEncargadoC["ID"]
				],
				[
					"ID" => $idProyectoC
				]
			);
			if ($database->error()[1] > 0) {
				$response = ["response" => "error", "message" => "No se actualizaron registro(s)", "error" => $database->error()[2]];
			}
		}
	}
	$response["data"] = $proyectosCotizacion;
	print_r(json_encode($response));
}, $entidad . "relacionar_encargados_encargados_proyecto");

// =================== DESCARTAR FIRMA =========================
$router->map("PUT", "$entidad/descartar_firma_reporte/", function () {
	global $database;
	$response = ["response" => "success"];
	$database->update(
		"TBL_CUSTOM_VINDGROUP_REPORTES_FIRMA",
		[
			"ARCHIVADO" => 1
		],
		[
			"ARCHIVO" => $_REQUEST["firma"]
		]
	);
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "No se actualizaron registro(s)", "error" => $database->error()[2]];
	}
	print_r(json_encode($response));
}, $entidad . "descartar_firma_reporte_");

// =================== RELACIONAR EMPRESA CON SU ID (COTIZACION)=========================
$router->map("GET", "$entidad/relacionar_empresa_id/", function () {
	global $database;
	$response = ["response" => "success"];
	$proyectosCotizacion = $database->select("TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION", ["ID", "EMPRESA"]);
	foreach ($proyectosCotizacion as $key => $cotizacion) {
		if ($cotizacion["EMPRESA"] == NULL) {
			$database->update(
				"TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION",
				[
					"ID_EMPRESA" => 1
				],
				[
					"ID" => $cotizacion["ID"]
				]
			);
			if ($database->error()[1] > 0) {
				$response = ["response" => "error", "message" => "No se actualizaron registro(s)", "error" => $database->error()[2]];
			}
		} else {
			$idEmpresa = $database->get("TBL_CUSTOM_VINDGROUP_EMPRESAS", ["ID"], ["NOMBRE" => $cotizacion["EMPRESA"]]);
			$database->update(
				"TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION",
				[
					"ID_EMPRESA" => $idEmpresa["ID"]
				],
				[
					"ID" => $cotizacion["ID"]
				]
			);
			if ($database->error()[1] > 0) {
				$response = ["response" => "error", "message" => "No se actualizaron registro(s)", "error" => $database->error()[2]];
			}
			if ($cotizacion["EMPRESA"] == "Salvación") {
				$database->update(
					"TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION",
					[
						"ID_EMPRESA" => 4,
						"EMPRESA" => "Salvacon"
					],
					[
						"ID" => $cotizacion["ID"]
					]
				);
				if ($database->error()[1] > 0) {
					$response = ["response" => "error", "message" => "No se actualizaron registro(s)", "error" => $database->error()[2]];
				}
			}
		}
	}
	print_r(json_encode($response));
}, $entidad . "relacionar_empresa_id_");

// =================== OBTENER IMAGEN EMPRESA =========================
$router->map("GET", "$entidad/obtener_imagen_empresa/", function () {
	global $database;
	$response = ["response" => "success"];
	$imagen = $database->select("TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION", ["[><]TBL_CUSTOM_VINDGROUP_EMPRESAS" => ["ID_EMPRESA" => "ID"]], ["TBL_CUSTOM_VINDGROUP_EMPRESAS.LOGO", "TBL_CUSTOM_VINDGROUP_EMPRESAS.ID"], ["TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.ID_PROYECTO" => $_REQUEST["id"]]);
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "No se encontraron registro(s)", "error" => $database->error()[2]];
	}
	$response["data"] = $imagen;
	print_r(json_encode($response));
}, $entidad . "obtener_imagen_empresa_");

// =================== OBTENER IMAGEN EMPRESA BY CONTRATISTA =========================
$router->map("GET", "$entidad/obtener_imagen_empresa_contratista/", function () {
	global $database;
	$response = ["response" => "success"];
	$imagen = $database->select("TBL_CUSTOM_VINDGROUP_EMPRESAS", ["LOGO"], ["ID" => $_REQUEST["id"]]);
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "No se encontraron registro(s)", "error" => $database->error()[2]];
	}
	$response["data"] = $imagen;
	print_r(json_encode($response));
}, $entidad . "obtener_imagen_empresa_contratista");

// ================ OBTENER TODOS PUESTOS DE RRHH ==================
$router->map('GET', "$entidad/obtener_todos_puestos_recursos_humanos/", function () {
	global $database;
	$response["response"] = "success";
	$puestos = $database->select("TBL_CUSTOM_VINDGROUP_RH_PUESTOS", ["ID", "PUESTO", "EMPRESA"], ["ACTIVO" => 1]);
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "No se encontraron registros", "error" => $database->error()[2]];
	}
	$response["data"] = $puestos;
	print_r(json_encode($response));
}, $entidad . "obtener_todos_puestos_recursos_humanos");

// ======================== OBTENER INFO PUESTO POR ID =========================
$router->map('GET', "$entidad/obtener_puesto/especifico_editar/", function () {
	global $database;
	$puesto = $database->get('TBL_CUSTOM_VINDGROUP_RH_PUESTOS', ["ID", "PUESTO", "EMPRESA"], ["ID" => $_REQUEST["id"]]);
	$response = ["response" => "success", "data" => $puesto];
	print_r(json_encode($response));
}, $entidad . "_obtener_puesto_especifico_editar_");

// ======================== ACTUALIZAR PUESTO RRHH SALVACON =========================
$router->map('PUT', "$entidad/update_puesto/salvacon_rrhh/", function () {
	global $database;
	$json = file_get_contents("php://input");
	$infoPuesto = json_decode($json);
	$response = ["response" => "success", "message" => "Puesto actualizado correctamente"];
	$database->update(
		'TBL_CUSTOM_VINDGROUP_RH_PUESTOS',
		[
			"PUESTO" => $infoPuesto->PUESTO,
			"EMPRESA" => $infoPuesto->EMPRESA
		],
		[
			"ID" => $infoPuesto->ID
		]
	);
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "No se han actualizado los datos", "error" => $database->error()[2]];
	}
	print_r(json_encode($response));
}, $entidad . "_update_puesto_salvacon_rrhh_");

// ===================== INSERTAR PUESTO NUEVO RRHH SALVACON ===========================
$router->map('POST', "$entidad/insert_puesto_nuevo/salvacon_rrhh/", function () {
	global $database;
	$json = file_get_contents("php://input");
	$infoPuesto = json_decode($json);
	$response = ["response" => "success", "message" => "Puesto agreado correctamente"];
	$database->insert(
		'TBL_CUSTOM_VINDGROUP_RH_PUESTOS',
		[
			"PUESTO" => $infoPuesto->PUESTO,
			"EMPRESA" => $infoPuesto->EMPRESA
		]
	);
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "No se ha insertado el puesto", "error" => $database->error()[2]];
	}
	print_r(json_encode($response));
}, $entidad . "_insert_puesto_nuevo_salvacon_rrhh_");

// ==================== ELIMINAR PUESTO RRHH SALVACON =========================
$router->map('PUT', "$entidad/delete/puesto_salvacon_rrhh/", function () {
	global $database;
	$response = ["response" => "success", "message" => "Puesto eliminado correctamente"];
	$database->update(
		'TBL_CUSTOM_VINDGROUP_RH_PUESTOS',
		[
			"ACTIVO" => 0
		],
		[
			"ID" => $_REQUEST["id"]
		]
	);
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "No se han actualizado los datos", "error" => $database->error()[2]];
	}
	print_r(json_encode($response));
}, $entidad . "_delete_puesto_salvacon_rrhh_");

// ================== OBTENER COLABORADORES RRHH SALVACON ================
$router->map('GET', "$entidad/obtener_colaboradores_salvacon_rrhh/", function () {
	global $database;
	$response["response"] = "success";
	$puesto = $_REQUEST["puesto"];
	$area = $_REQUEST["area"];
	$empresa = $_REQUEST["empresa"];
	//Filtros
	$where = ["TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.ACTIVO" => 1];
	if ($puesto != "null" && $area != "null" && $empresa != "null") {
		$where = array_merge($where, ["TBL_CUSTOM_VINDGROUP_RH_PUESTOS.PUESTO" => $puesto, "TBL_CUSTOM_VINDGROUP_RH_PUESTOS.EMPRESA" => $empresa, "TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.AREA" => $area]);
	} else if ($puesto != "null" && $area != "null") {
		$where = array_merge($where, ["TBL_CUSTOM_VINDGROUP_RH_PUESTOS.PUESTO" => $puesto, "TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.AREA" => $area]);
	} else if ($puesto != "null" && $empresa != "null") {
		$where = array_merge($where, ["TBL_CUSTOM_VINDGROUP_RH_PUESTOS.PUESTO" => $puesto, "TBL_CUSTOM_VINDGROUP_RH_PUESTOS.EMPRESA" => $empresa]);
	} else if ($area != "null" && $empresa != "null") {
		$where = array_merge($where, ["TBL_CUSTOM_VINDGROUP_RH_PUESTOS.EMPRESA" => $empresa, "TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.AREA" => $area]);
	} else if ($puesto != "null") {
		$where = array_merge($where, ["TBL_CUSTOM_VINDGROUP_RH_PUESTOS.PUESTO" => $puesto]);
	} else if ($area != "null") {
		$where = array_merge($where, ["TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.AREA" => $area]);
	} else if ($empresa != "null") {
		$where = array_merge($where, ["TBL_CUSTOM_VINDGROUP_RH_PUESTOS.EMPRESA" => $empresa]);
	}
	$colaboradores = $database->select("TBL_CUSTOM_VINDGROUP_RH_COLABORADORES", ["[><]TBL_CUSTOM_VINDGROUP_RH_PUESTOS" => ["ID_PUESTO" => "ID"]], ["TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.ID", "FECHA_CONTRATACION", "NOMBRE" => Medoo\Medoo::raw("CONCAT(<NOMBRE>,' ',<APELLIDO_PATERNO>,' ',<APELLIDO_MATERNO>)"), "NIVEL_ESTUDIOS", "NOMBRE_CARRERA", "FECHA_NACIMIENTO", "CURP", "NSS", "RFC", "LUGAR_RESIDENCIA", "TIPO_SANGRE", "TELEFONO_PERSONAL", "TELEFONO_CASA", "TELEFONO_EMPRESA", "RESTRICCIONES_SALUD", "EMAIL_EMPRESARIAL", "EMAIL_PERSONAL", "GENERO", "ESTADO_CIVIL", "N_HIJOS", "NOMBRE_FAMILIAR", "CURP_FAMILIAR", "RELACION_FAMILIAR", "TELEFONO_FAMILIAR", "REGISTRO_PATRONAL", "TIPO_CARGO", "DEPARTAMENTO", "TIPO_TURNO", "TIPO_CONTRATO", "FECHA_VENCIMIENTO_CONTRATO", "PERFIL_PUESTO", "AREA", "PRIMA_RIESGO", "TBL_CUSTOM_VINDGROUP_RH_PUESTOS.PUESTO", "TBL_CUSTOM_VINDGROUP_RH_PUESTOS.EMPRESA"], $where);
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "No se encontraron registros", "error" => $database->error()[2]];
	}
	$response["data"] = $colaboradores;
	print_r(json_encode($response));
}, $entidad . "_obtener_colaboradores_salvacon_rrhh_");

// ============ OBTENER ALL PUESTOS Y EMPRESAS PARA FILTROS COLABORADORES ================
$router->map('GET', "$entidad/puestos_empresas/all_filtros_busqueda/", function () {
	global $database;
	$response["response"] = "success";
	$puestos = $database->query("SELECT DISTINCT(PUESTO), ID FROM TBL_CUSTOM_VINDGROUP_RH_PUESTOS WHERE ACTIVO = 1 ORDER BY PUESTO")->fetchAll();
	$empresas = $database->query("SELECT DISTINCT(EMPRESA) FROM TBL_CUSTOM_VINDGROUP_RH_PUESTOS WHERE ACTIVO = 1 ORDER BY EMPRESA")->fetchAll();
	$response["data"]["PUESTOS"] = $puestos;
	$response["data"]["EMPRESAS"] = $empresas;
	print_r(json_encode($response));
}, $entidad . "_puestos_empresas_all_filtros_busqueda_");

// ============== OBTENER INFO COLABORADOR EN ESPECIFICO PARA EDICION SALVACON ================
$router->map('GET', "$entidad/obtener_info/colaborador_especifco/edicion_salvacon_rrhh/", function () {
	global $database;
	$response["response"] = "success";
	$colaborador = $database->select("TBL_CUSTOM_VINDGROUP_RH_COLABORADORES", ["[><]TBL_CUSTOM_VINDGROUP_RH_PUESTOS" => ["ID_PUESTO" => "ID"]], ["TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.ID", "FECHA_CONTRATACION", "NOMBRE", "APELLIDO_PATERNO", "APELLIDO_MATERNO", "NIVEL_ESTUDIOS", "NOMBRE_CARRERA", "FECHA_NACIMIENTO", "CURP", "NSS", "RFC", "LUGAR_RESIDENCIA", "TIPO_SANGRE", "TELEFONO_PERSONAL", "TELEFONO_CASA", "TELEFONO_EMPRESA", "RESTRICCIONES_SALUD", "EMAIL_EMPRESARIAL", "EMAIL_PERSONAL", "GENERO", "ESTADO_CIVIL", "N_HIJOS", "NOMBRE_FAMILIAR", "CURP_FAMILIAR", "RELACION_FAMILIAR", "TELEFONO_FAMILIAR", "REGISTRO_PATRONAL", "TIPO_CARGO", "DEPARTAMENTO", "TIPO_TURNO", "TIPO_CONTRATO", "FECHA_VENCIMIENTO_CONTRATO", "PERFIL_PUESTO", "AREA", "PRIMA_RIESGO", "ID_JEFE", "TBL_CUSTOM_VINDGROUP_RH_PUESTOS.PUESTO", "TBL_CUSTOM_VINDGROUP_RH_PUESTOS.EMPRESA"], ["TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.ID" => $_REQUEST["id"]]);
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "No se encontraron registros", "error" => $database->error()[2]];
	}
	$response["data"] = $colaborador;
	print_r(json_encode($response));
}, $entidad . "_obtener_info_colaborador_especifico_edicion_salvacon_rrhh_");

// ================== ACTUALIZAR COLABORADOR SALVACON RRHH ====================
$router->map('PUT', "$entidad/update/colaborador_info/salvacon_rrhh/", function () {
	global $database;
	$json = file_get_contents("php://input");
	$infoColaborador = json_decode($json);
	$response = ["response" => "success", "message" => "Colaborador actualizado correctamente"];

if (empty($infoColaborador->ID_PUESTO)) {
    $existingPuesto = $database->get('TBL_CUSTOM_VINDGROUP_RH_COLABORADORES', 'ID_PUESTO', ['ID' => $infoColaborador->ID]);
    if ($existingPuesto) {
        $infoColaborador->ID_PUESTO = $existingPuesto;
    } else {
        $infoColaborador->ID_PUESTO = 0;
    }
}

	$database->update(
		'TBL_CUSTOM_VINDGROUP_RH_COLABORADORES',
		[
			"FECHA_CONTRATACION" => $infoColaborador->FECHA_CONTRATACION,
			"NOMBRE" => $infoColaborador->NOMBRE,
			"APELLIDO_PATERNO" => $infoColaborador->APELLIDO_PATERNO,
			"APELLIDO_MATERNO" => $infoColaborador->APELLIDO_MATERNO,
			"NIVEL_ESTUDIOS" => $infoColaborador->NIVEL_ESTUDIOS,
			"NOMBRE_CARRERA" => $infoColaborador->NOMBRE_CARRERA,
			"FECHA_NACIMIENTO" => $infoColaborador->FECHA_NACIMIENTO,
			"CURP" => $infoColaborador->CURP,
			"NSS" => $infoColaborador->NSS,
			"RFC" => $infoColaborador->RFC,
			"LUGAR_RESIDENCIA" => $infoColaborador->LUGAR_RESIDENCIA,
			"TIPO_SANGRE" => $infoColaborador->TIPO_SANGRE,
			"TELEFONO_PERSONAL" => $infoColaborador->TELEFONO_PERSONAL,
			"TELEFONO_CASA" => $infoColaborador->TELEFONO_CASA,
			"TELEFONO_EMPRESA" => $infoColaborador->TELEFONO_EMPRESA,
			"RESTRICCIONES_SALUD" => $infoColaborador->RESTRICCIONES_SALUD,
			"EMAIL_EMPRESARIAL" => $infoColaborador->EMAIL_EMPRESARIAL,
			"EMAIL_PERSONAL" => $infoColaborador->EMAIL_PERSONAL,
			"GENERO" => $infoColaborador->GENERO,
			"ESTADO_CIVIL" => $infoColaborador->ESTADO_CIVIL,
			"N_HIJOS" => $infoColaborador->N_HIJOS,
			"NOMBRE_FAMILIAR" => $infoColaborador->NOMBRE_FAMILIAR,
			"CURP_FAMILIAR" => $infoColaborador->CURP_FAMILIAR,
			"RELACION_FAMILIAR" => $infoColaborador->RELACION_FAMILIAR,
			"TELEFONO_FAMILIAR" => $infoColaborador->TELEFONO_FAMILIAR,
			"REGISTRO_PATRONAL" => $infoColaborador->REGISTRO_PATRONAL,
			"TIPO_CARGO" => $infoColaborador->TIPO_CARGO,
			"TIPO_CONTRATO" => $infoColaborador->TIPO_CONTRATO,
			"FECHA_VENCIMIENTO_CONTRATO" => $infoColaborador->FECHA_VENCIMIENTO_CONTRATO,
			"PERFIL_PUESTO" => $infoColaborador->PERFIL_PUESTO,
			"AREA" => $infoColaborador->AREA,
			"PRIMA_RIESGO" => $infoColaborador->PRIMA_RIESGO,
			"ID_JEFE" => $infoColaborador->ID_JEFE,
			"ID_PUESTO" => $infoColaborador->ID_PUESTO
		],
		[
			"ID" => $infoColaborador->ID
		]
	);
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "No se han actualizado los datos", "error" => $database->error()[2]];
	}
	print_r(json_encode($response));
}, $entidad . "_update_colaborador_info_salvacon_rrhh_");

// ====================== GET ALL PUESTOS PARA PUESTO COLABORADOR NUEVO =======================
$router->map('GET', "$entidad/get_all_puestos/salvacon_rrhh/", function () {
	global $database;
	$response["response"] = "success";
	$puestos = $database->select("TBL_CUSTOM_VINDGROUP_RH_PUESTOS", ["ID", "PUESTO", "EMPRESA"], ["ACTIVO" => 1]);
	$response["data"] = $puestos;
	print_r(json_encode($response));
}, $entidad . "_get_all_puestos_salvacon_rrhh_");

// ======================= INSERTAR COLABORADOR NUEVO SALVACON RRHH ==========================
$router->map('POST', "$entidad/agregar/colaborador_nuevo/salvacon_rrhh/", function () {
	global $database;
	$json = file_get_contents("php://input");
	$infoColaborador = json_decode($json);
	$response = ["response" => "success", "message" => "Colaborador actualizado correctamente"];
	$database->insert(
		"TBL_CUSTOM_VINDGROUP_RH_COLABORADORES",
		[
			"ID_PUESTO" => $infoColaborador->ID_PUESTO,
			"FECHA_CONTRATACION" => $infoColaborador->FECHA_CONTRATACION,
			"NOMBRE" => $infoColaborador->NOMBRE,
			"APELLIDO_PATERNO" => $infoColaborador->APELLIDO_PATERNO,
			"APELLIDO_MATERNO" => $infoColaborador->APELLIDO_MATERNO,
			"NIVEL_ESTUDIOS" => $infoColaborador->NIVEL_ESTUDIOS,
			"NOMBRE_CARRERA" => $infoColaborador->NOMBRE_CARRERA,
			"FECHA_NACIMIENTO" => $infoColaborador->FECHA_NACIMIENTO,
			"CURP" => $infoColaborador->CURP,
			"NSS" => $infoColaborador->NSS,
			"RFC" => $infoColaborador->RFC,
			"LUGAR_RESIDENCIA" => $infoColaborador->LUGAR_RESIDENCIA,
			"TIPO_SANGRE" => $infoColaborador->TIPO_SANGRE,
			"TELEFONO_PERSONAL" => $infoColaborador->TELEFONO_PERSONAL,
			"TELEFONO_CASA" => $infoColaborador->TELEFONO_CASA,
			"TELEFONO_EMPRESA" => $infoColaborador->TELEFONO_EMPRESA,
			"RESTRICCIONES_SALUD" => $infoColaborador->RESTRICCIONES_SALUD,
			"EMAIL_EMPRESARIAL" => $infoColaborador->EMAIL_EMPRESARIAL,
			"EMAIL_PERSONAL" => $infoColaborador->EMAIL_PERSONAL,
			"GENERO" => $infoColaborador->GENERO,
			"ESTADO_CIVIL" => $infoColaborador->ESTADO_CIVIL,
			"N_HIJOS" => $infoColaborador->N_HIJOS,
			"NOMBRE_FAMILIAR" => $infoColaborador->NOMBRE_FAMILIAR,
			"CURP_FAMILIAR" => $infoColaborador->CURP_FAMILIAR,
			"RELACION_FAMILIAR" => $infoColaborador->RELACION_FAMILIAR,
			"TELEFONO_FAMILIAR" => $infoColaborador->TELEFONO_FAMILIAR,
			"REGISTRO_PATRONAL" => $infoColaborador->REGISTRO_PATRONAL,
			"TIPO_CARGO" => $infoColaborador->TIPO_CARGO,
			"TIPO_CONTRATO" => $infoColaborador->TIPO_CONTRATO,
			"FECHA_VENCIMIENTO_CONTRATO" => $infoColaborador->FECHA_VENCIMIENTO_CONTRATO,
			"PERFIL_PUESTO" => $infoColaborador->PERFIL_PUESTO,
			"AREA" => $infoColaborador->AREA,
			"PRIMA_RIESGO" => $infoColaborador->PRIMA_RIESGO,
			"DEPARTAMENTO" => $infoColaborador->DEPARTAMENTO,
			"TIPO_TURNO" => $infoColaborador->TIPO_TURNO
		]
	);
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "No se ha insertado el puesto", "error" => $database->error()[2]];
	}
	print_r(json_encode($response));
}, $entidad . "_agregar_colaborador_nuevo_salvacon_rrhh_");

// =================== DELETE COLABORADOR SALVACON RRHH =============================
$router->map('PUT', "$entidad/delete_colaborador_salvacon_rrhh/", function () {
	global $database;
	$response = ["response" => "success", "message" => "Colaborador eliminado correctamente"];
	$database->update(
		"TBL_CUSTOM_VINDGROUP_RH_COLABORADORES",
		[
			"ACTIVO" => 0
		],
		[
			"ID" => $_REQUEST["id"]
		]
	);
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "No se han actualizado los datos", "error" => $database->error()[2]];
	}
	print_r(json_encode($response));
}, $entidad . "_delete_colaborador_salvacon_rrhh_");

// ================ OBTENER INFO EMPLEADO Y JEFE DE ÁREA PARA REQUISICIONES ================
$router->map('GET', "$entidad/get_info_empleado/requisiciones/", function () {
	global $database;
	$email = $_REQUEST["mail"];
	$response["response"] = "success";
	//OBTENER INFORMACIÓN DEL EMPLEADO
	$empleado = $database->get("TBL_CUSTOM_VINDGROUP_RH_COLABORADORES", ["[><]TBL_CUSTOM_VINDGROUP_RH_PUESTOS" => ["ID_PUESTO" => "ID"]], ["TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.ID", "TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.ID_PUESTO", "TBL_CUSTOM_VINDGROUP_RH_PUESTOS.PUESTO", "ID_JEFE", "SOLICITANTE" => Medoo\Medoo::raw("concat(<NOMBRE>, ' ', <APELLIDO_PATERNO>, ' ',<APELLIDO_MATERNO>)"), "DEPARTAMENTO", "TBL_CUSTOM_VINDGROUP_RH_PUESTOS.EMPRESA", "AREA"], ["OR" => ["EMAIL_EMPRESARIAL" => $email, "EMAIL_PERSONAL" => $email], "TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.ACTIVO" => 1]);
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "No se encontraron registros", "error" => $database->error()[2]];
	}
	//OBTENER INFORMACIÓN DEL JEFE
	$jefeDirector = $database->get("TBL_CUSTOM_VINDGROUP_RH_COLABORADORES", ["[><]TBL_CUSTOM_VINDGROUP_RH_PUESTOS" => ["ID_PUESTO" => "ID"]], ["TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.ID", "TBL_CUSTOM_VINDGROUP_RH_PUESTOS.PUESTO", "JEFE" => Medoo\Medoo::raw("concat(<NOMBRE>, ' ', <APELLIDO_PATERNO>, ' ',<APELLIDO_MATERNO>)"), "DEPARTAMENTO", "TBL_CUSTOM_VINDGROUP_RH_PUESTOS.EMPRESA", "EMAIL_EMPRESARIAL"], ["AREA" => $empleado["AREA"], "DEPARTAMENTO" => $empleado["DEPARTAMENTO"], "PUESTO[~]" => "DIREC"]);
	$jefeAutoriza = $database->get("TBL_CUSTOM_VINDGROUP_RH_COLABORADORES", ["ID", "EMAIL_EMPRESARIAL", "JEFE" => Medoo\Medoo::raw("concat(<NOMBRE>, ' ', <APELLIDO_PATERNO>, ' ',<APELLIDO_MATERNO>)")], ["ID" => $empleado["ID_JEFE"]]);
	//$response["last"] = $database->last();
	if (!$jefeDirector) {
		$jefeDirector = $database->get("TBL_CUSTOM_VINDGROUP_RH_COLABORADORES", ["[><]TBL_CUSTOM_VINDGROUP_RH_PUESTOS" => ["ID_PUESTO" => "ID"]], ["TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.ID", "TBL_CUSTOM_VINDGROUP_RH_PUESTOS.PUESTO", "JEFE" => Medoo\Medoo::raw("concat(<NOMBRE>, ' ', <APELLIDO_PATERNO>, ' ',<APELLIDO_MATERNO>)"), "DEPARTAMENTO", "TBL_CUSTOM_VINDGROUP_RH_PUESTOS.EMPRESA", "EMAIL_EMPRESARIAL"], ["AREA" => $empleado["AREA"], "PUESTO" => "ADMINISTRADORA DE RECURSOS HUMANOS"]);
	}
	//OBTENER ÚLTIMO FOLIO PARA REQUISICION
	switch ($empleado["EMPRESA"]) {
		case "SALVACON":
			$max = $database->get("TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES", ["FOLIO"], ["FOLIO[~]" => "-SAL-", "ORDER" => ["ID" => "DESC"]]);
			if (!$max) {
				$max = ["FOLIO" => "000-SAL-00"];
			}
			break;
		case "VND GROUP":
			$max = $database->get("TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES", ["FOLIO"], ["FOLIO[~]" => "-VND-", "ORDER" => ["ID" => "DESC"]]);
			if (!$max) {
				$max = ["FOLIO" => "000-VND-00"];
			}
			break;
		case "ZONA EPI":
			$max = $database->get("TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES", ["FOLIO"], ["FOLIO[~]" => "-ZE-", "ORDER" => ["ID" => "DESC"]]);
			if (!$max) {
				$max = ["FOLIO" => "000-ZE-00"];
			}
			break;
		case "VISUS":
			$max = $database->get("TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES", ["FOLIO"], ["FOLIO[~]" => "-VS-", "ORDER" => ["ID" => "DESC"]]);
			if (!$max) {
				$max = ["FOLIO" => "000-VS-00"];
			}
			break;
	}
	$response["data"]["JEFE"] = $jefeDirector;
	$response["data"]["AUTORIZA"] = $jefeAutoriza;
	$response["data"]["SOLICITANTE"] = $empleado;
	$response["data"]["FOLIO"] = $max;
	print_r(json_encode($response));
}, $entidad . "_get_info_empleado_requisiciones_");

// ======================= INSERTAR NUEVA REQUISICIÓN PARA REVISIÓN COMPRAS SALVACON ===========================
$router->map('POST', "$entidad/agregar_requisicion/compras_salvacon/", function () {
	global $database;
	$json = file_get_contents("php://input");
	$requi = json_decode($json);
	$mensaje_error = "Proceso completado correctamente";
	$response["response"] = "success";
	$items = $requi->ITEMS;
	// var_dump($requi);
	// var_dump(count($items));
	$database->insert(
		"TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES",
		[
			"ID_SOLICITANTE" => $requi->ID_SOLICITANTE,
			"ID_JEFE" => $requi->ID_JEFE,
			"FECHA_REQ" => $requi->FECHA_REQ,
			"FOLIO" => $requi->FOLIO,
			"FECHA_LIMITE" => $requi->FECHA_LIMITE,
			"ID_EMPRESA" => $requi->EMPRESA,
			"DESCRIPCION" => $requi->DESCRIPCION,
			"CATEGORIA_COMPRA" => $requi->CATEGORIA_COMPRA,
			"CANTIDAD" => $requi->CANTIDAD,
			"UNIDAD" => $requi->UNIDAD,
			// "OBSERVACIONES" => $requi->OBSERVACIONES,
			"CRITERIOS_ACEPTACION" => $requi->CRITERIOS_ACEPTACION,
			"CRITICO" => $requi->CRITICO,
			"ID_PROYECTO" => $requi->ID_PROYECTO,
			"ITEM" => count($items),
		]
	);
	if ($database->error()[1] > 0) {
		$mensaje_error = registrar_error_soporte("CONSULTA SQL", $database->error()[1], $database->error()[2], "POST::/agregar_requisicion/compras_salvacon/", "vindgroup.php");
		$response = ["response" => "error", "message" => "No se ha insertado la requisición <br>".$mensaje_error, "error" => $database->error()[2]];

	}
	$id = $database->id();
	//INSERTAR EN STATUS
	$database->insert(
		"TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS",
		[
			"ID_REQUI" => $id
		]
	);
	if ($database->error()[1] > 0) {
		$mensaje_error = registrar_error_soporte("CONSULTA SQL", $database->error()[1], $database->error()[2], "POST::/agregar_requisicion/compras_salvacon/", "vindgroup.php");
		$response = ["response" => "error", "message" => "No se ha insertado la requisición <br>".$mensaje_error, "error" => $database->error()[2]];
	}
	//INSERTAR ITEMS DE LA REQUISICION
	foreach ($items as $key => $item) {
		$database->insert(
			"TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES_ITEMS",
			[
				"ID_REQUISION" => $id,
				"DESCRIPCION" => $item->DESCRIPCION,
				"CATEGORIA_COMPRA" => $item->CATEGORIA_COMPRA,
				"CANTIDAD" => $item->CANTIDAD,
				"UNIDAD" => $item->UNIDAD,
				"CRITERIOS_ACEPTACION" => $item->CRITERIOS_ACEPTACION,
				"CRITICO" => $item->CRITICO,
				// "NUEVO" => $item->NUEVO,
				// "RUBRO_GASTO" => $item->RUBRO_GASTO,
				"ACTIVIDAD" => $item->ACTIVIDAD,
				"CODIGO" => $item->CODIGO,
				"PRECIO_UNITARIO" => $item->PRECIO,
				"IMPORTE" => $item->IMPORTE
			]
		);
		if ($database->error()[1] > 0) {
			$mensaje_error = registrar_error_soporte("CONSULTA SQL", $database->error()[1], $database->error()[2], "POST::/agregar_requisicion/compras_salvacon/", "vindgroup.php");
			$response = ["response" => "error", "message" => "No se ha insertado el ítem <br>".$mensaje_error, "error" => $database->error()[2]];
		}
		$id_Item = $database->id();
		//INSERTAR ARCHIVOS EN EL CASO DE QUE SE HAYAN SUBIDO
		if ($item->HASFILES == true || $item->HASFILES == "true") {
			foreach ($item->ARCHIVOS as $key => $archivo) {
				$database->insert(
					"TBL_CUSTOM_VINDGROUP_COMPRAS_REQUIS_ARCHIVOS",
					[
						"ID_ITEM" => $id_Item,
						"NOMBRE" => $archivo->NAME,
						"ARCHIVO" => $archivo->FILENAME
					]
				);
			}
		}
	}

	print_r(json_encode($response));
}, $entidad . "_agregar_requisicion_compras_salvacon_");

// ========================= OBTENER INFO DE JEFE REQUISICIONES SALVACON ==============================
$router->map('GET', "$entidad/obtener_info_jefe/requisiciones_salvacon/", function () {
	global $database;
	$email = $_REQUEST["mail"];
	$response["response"] = "success";
	$jefe = $database->get("TBL_CUSTOM_VINDGROUP_RH_COLABORADORES", ["[><]TBL_CUSTOM_VINDGROUP_RH_PUESTOS" => ["ID_PUESTO" => "ID"]], ["TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.ID", "TBL_CUSTOM_VINDGROUP_RH_PUESTOS.PUESTO", "SOLICITANTE" => Medoo\Medoo::raw("concat(<NOMBRE>, ' ', <APELLIDO_PATERNO>, ' ',<APELLIDO_MATERNO>)"), "DEPARTAMENTO", "TBL_CUSTOM_VINDGROUP_RH_PUESTOS.EMPRESA", "AREA"], ["OR" => ["EMAIL_EMPRESARIAL" => $email, "EMAIL_PERSONAL" => $email]]);
	$response["data"] = $jefe;
	print_r(json_encode($response));
}, $entidad . "_obtener_info_jefe_requisiciones_salvacon_");

// ========================= OBTENER INFO DE JEFE REQUISICIONES SALVACON ==============================
$router->map('GET', "$entidad/obtener_info_especialista_compras/requisiciones_salvacon/", function () {
	global $database;
	$email = $_REQUEST["mail"];
	$response["response"] = "success";
	$especialista = $database->get("TBL_CUSTOM_VINDGROUP_RH_COLABORADORES", ["[><]TBL_CUSTOM_VINDGROUP_RH_PUESTOS" => ["ID_PUESTO" => "ID"]], ["TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.ID", "TBL_CUSTOM_VINDGROUP_RH_PUESTOS.PUESTO", "SOLICITANTE" => Medoo\Medoo::raw("concat(<NOMBRE>, ' ', <APELLIDO_PATERNO>, ' ',<APELLIDO_MATERNO>)"), "DEPARTAMENTO", "TBL_CUSTOM_VINDGROUP_RH_PUESTOS.EMPRESA", "AREA"], ["OR" => ["EMAIL_EMPRESARIAL" => $email, "EMAIL_PERSONAL" => $email]]);
	$response["data"] = $especialista;
	print_r(json_encode($response));
}, $entidad . "_obtener_info_especialista_compras_requisiciones_salvacon_");

// ===================== OBTENER REQUISICIONES ASIGNADAS A UN JEFE COMRPAS SALVACON ========================
$router->map('GET', "$entidad/obtener_requisiones/jefe_area_departamento/", function () {
	global $database;
	$area = $_REQUEST["area"];
	$id = $_REQUEST["id"];
	$status = $_REQUEST["status"];
	$folio = $_REQUEST["folio"];
	$casoReq = $_REQUEST["case"];
	$response["response"] = "success";

	if ($casoReq == 0) {
		$requisiciones = $database->query(
			"SELECT DISTINCT(TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.FOLIO), TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID AS ID_REQUI FROM TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES INNER JOIN TBL_CUSTOM_VINDGROUP_RH_COLABORADORES ON TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.ID = TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID_SOLICITANTE INNER JOIN
		TBL_CUSTOM_VINDGROUP_RH_PUESTOS ON TBL_CUSTOM_VINDGROUP_RH_PUESTOS.ID = TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.ID_PUESTO WHERE TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ACTIVO = 1 AND 
		TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID_JEFE = :id ORDER BY TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.FECHA_REQ DESC",
			[
				":id" => $id
			]
		)->fetchAll();
	} else {
		$requisiciones = $database->select(
			"TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES",
			["[><]TBL_CUSTOM_VINDGROUP_RH_COLABORADORES" => ["ID_SOLICITANTE" => "ID"], "[>]TBL_CUSTOM_VINDGROUP_PROYECTOS" => ["ID_PROYECTO" => "ID"]],
			["@TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.FOLIO", "TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID(ID_REQUI)",],
			Medoo\Medoo::raw("WHERE (TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.FOLIO LIKE '%$folio%' OR TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.DESCRIPCION LIKE '%$folio%' OR TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.FECHA_REQ LIKE '%$folio%' OR TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.NOMBRE LIKE '%$folio%' OR TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.DEPARTAMENTO LIKE '%$folio%' OR TBL_CUSTOM_VINDGROUP_PROYECTOS.NOMBRE LIKE '%$folio%')
		AND TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ACTIVO = 1 AND TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID_JEFE = $id")
		);
	}

	$response["prueba alberto"] = $requisiciones;
	$response["last"] = $database->last();
	//Iteración para obtener información de cada folio
	foreach ($requisiciones as $key => $requi) {
		$infoGReq = $database->query(
			"SELECT TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.FOLIO, TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID AS ID_REQUI, TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.FECHA_REQ, TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.FECHA_LIMITE,	TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID_EMPRESA AS NOMBRE_EMPRESA,	TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID_JEFE,		
			TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.OBSERVACIONES,	CONCAT(TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.NOMBRE,' ',TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.APELLIDO_PATERNO,' ',TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.APELLIDO_MATERNO)
			AS SOLICITANTE, TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.DEPARTAMENTO, TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.AREA, TBL_CUSTOM_VINDGROUP_RH_PUESTOS.PUESTO, TBL_CUSTOM_VINDGROUP_RH_PUESTOS.EMPRESA, TBL_CUSTOM_VINDGROUP_PROYECTOS.NOMBRE AS PROYECTO_NOMBRE
			FROM TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES INNER JOIN TBL_CUSTOM_VINDGROUP_RH_COLABORADORES ON TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.ID = TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID_SOLICITANTE INNER JOIN TBL_CUSTOM_VINDGROUP_RH_PUESTOS ON TBL_CUSTOM_VINDGROUP_RH_PUESTOS.ID = TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.ID_PUESTO LEFT JOIN TBL_CUSTOM_VINDGROUP_PROYECTOS ON TBL_CUSTOM_VINDGROUP_PROYECTOS.ID = TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID_PROYECTO WHERE TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID = :id ORDER BY TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.FECHA_REQ DESC",
			[
				":id" => $requi["ID_REQUI"]
			]
		)->fetchAll();
		$requisiciones[$key] = $infoGReq[0];
		//Obtención del último status de la requi
		$status = $database->get("TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS", ["STATUS", "ID"], ["ID_REQUI" => $requi["ID_REQUI"], "ACTIVO" => 1, "ORDER" => ["FECHA_ACTUALIZACION" => "DESC"]]);
		$requisiciones[$key]["STATUS"] = $status["STATUS"];
		$requisiciones[$key]["ID"] = $status["ID"];
		//Obtención de todos los comentarios de la requi
		$comentarios = $database->select("TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS", ["COMENTARIO", "FECHA_CREACION"], ["ID_REQUI" => $requi["ID_REQUI"], "ACTIVO" => 1, "ORDER" => ["FECHA_ACTUALIZACION" => "DESC"]]);
		$requisiciones[$key]["COMENTARIOS"] = $comentarios;
		//Obtención de los items
		// $items = $database->select("TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES_ITEMS",["ID","ID_REQUISION","DESCRIPCION","CRITICO","CATEGORIA_COMPRA","CANTIDAD","UNIDAD","CRITERIOS_ACEPTACION"],["ID_REQUISION" => $requi["ID_REQUI"], "ARCHIVADO" => 0]);
		$items = $database->select("TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES_ITEMS", ["ID", "ID_REQUISION", "DESCRIPCION", "ACTIVIDAD", "CRITICO", "CATEGORIA_COMPRA", "CANTIDAD", "UNIDAD", "CRITERIOS_ACEPTACION", "RUBRO_GASTO", "CODIGO", "PRECIO_UNITARIO", "IMPORTE", "NUEVO"], ["ID_REQUISION" => $requi["ID_REQUI"], "ARCHIVADO" => 0]);
		foreach ($items as $key2 => $item) {
			$files = $database->select("TBL_CUSTOM_VINDGROUP_COMPRAS_REQUIS_ARCHIVOS", ["ID", "ID_ITEM", "NOMBRE", "ARCHIVO"], ["ID_ITEM" => $item["ID"], "ACTIVO" => 1]);
			$items[$key2]["ARCHIVOS"] = $files;
		}
		$requisiciones[$key]["ITEMS"] = $items;
	}
	foreach ($requisiciones as $key => $req) {
		$requisiciones[$key]["AUTORIZA"] = $database->get("TBL_CUSTOM_VINDGROUP_RH_COLABORADORES", ["NOMBRE", "APELLIDO_PATERNO", "APELLIDO_MATERNO"], ["ID" => $req["ID_JEFE"]]);
	}
	$response["data"] = $requisiciones;
	print_r(json_encode($response));
}, $entidad . "_obtener_requisiciones_jefe_area_departamento_");

// ===================== OBTENER REQUISICION POR ID ========================
$router->map('GET', "$entidad/obtener_info_requisicion/", function () {
	global $database;
	$id = $_REQUEST["id"];
	$response["response"] = "success";
	$infoGReq = $database->query(
		"SELECT TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.FOLIO, TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID AS ID_REQUI, TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.FECHA_REQ, TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.FECHA_LIMITE,	TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID_EMPRESA AS NOMBRE_EMPRESA,			
		TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.OBSERVACIONES,	CONCAT(TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.NOMBRE,' ',TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.APELLIDO_PATERNO,' ',TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.APELLIDO_MATERNO)
		AS SOLICITANTE, TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.DEPARTAMENTO, TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.AREA, TBL_CUSTOM_VINDGROUP_RH_PUESTOS.PUESTO, TBL_CUSTOM_VINDGROUP_RH_PUESTOS.EMPRESA
		FROM TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES INNER JOIN TBL_CUSTOM_VINDGROUP_RH_COLABORADORES ON TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.ID = TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID_SOLICITANTE INNER JOIN TBL_CUSTOM_VINDGROUP_RH_PUESTOS ON TBL_CUSTOM_VINDGROUP_RH_PUESTOS.ID = TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.ID_PUESTO WHERE TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID = :id ORDER BY TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.FECHA_REQ DESC",
		[
			":id" => $id
		]
	)->fetchAll();
	$requisicion = $infoGReq[0];
	$jefe = $database->get("TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES", ["[><]TBL_CUSTOM_VINDGROUP_RH_COLABORADORES" => ["TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID_JEFE" => "ID"]], ["TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID_JEFE", "TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.NOMBRE"], ["TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID" => $id]);
	// $response["last"]=$database->last();
	$requisicion["JEFE"] = $jefe["NOMBRE"];
	//Obtención del último status de la requi
	$status = $database->get("TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS", ["STATUS", "ID"], ["ID_REQUI" => $id, "ACTIVO" => 1, "ORDER" => ["FECHA_ACTUALIZACION" => "DESC"]]);
	$requisicion["STATUS"] = $status["STATUS"];
	$requisicion["ID"] = $status["ID"];
	//Obtención de todos los comentarios de la requi
	$comentarios = $database->select("TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS", ["COMENTARIO", "FECHA_CREACION"], ["ID_REQUI" => $id, "ACTIVO" => 1]);
	$requisicion["COMENTARIOS"] = $comentarios;
	//Obtención de los items
	// $items = $database->select("TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES_ITEMS",["ID","ID_REQUISION","DESCRIPCION","CRITICO","CATEGORIA_COMPRA","CANTIDAD","UNIDAD","CRITERIOS_ACEPTACION"],["ID_REQUISION" => $requi["ID_REQUI"], "ARCHIVADO" => 0]);
	$items = $database->select("TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES_ITEMS", ["ID", "ID_REQUISION", "DESCRIPCION", "ACTIVIDAD", "CRITICO", "CATEGORIA_COMPRA", "CANTIDAD", "UNIDAD", "CRITERIOS_ACEPTACION", "RUBRO_GASTO", "CODIGO", "PRECIO_UNITARIO", "IMPORTE", "NUEVO"], ["ID_REQUISION" => $id, "ARCHIVADO" => 0]);
	foreach ($items as $key2 => $item) {
		$files = $database->select("TBL_CUSTOM_VINDGROUP_COMPRAS_REQUIS_ARCHIVOS", ["ID", "ID_ITEM", "NOMBRE", "ARCHIVO"], ["ID_ITEM" => $item["ID"], "ACTIVO" => 1]);
		$items[$key2]["ARCHIVOS"] = $files;
	}
	$requisicion["ITEMS"] = $items;
	$response["data"] = $requisicion;
	print_r(json_encode($response));
}, $entidad . "obtener_info_requisicion_");

// ============== OBTENER INFO GENERAL REQUISICION VALIDACION COMPRAS SALVACON ===============
$router->map('GET', "$entidad/obtener_info_general/requisicion_validar/", function () {
	global $database;
	$id = $_REQUEST["id"];
	$response["response"] = "success";
	$info = $database->query(
		"SELECT TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS.ID, TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS.STATUS, TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS.ID_REQUI, TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.DESCRIPCION, TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.FOLIO,TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID_EMPRESA, TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.EMAIL_EMPRESARIAL, TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.EMAIL_PERSONAL, TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS.COMENTARIO
		FROM TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS INNER JOIN TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES ON TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS.ID_REQUI = TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID
		INNER JOIN TBL_CUSTOM_VINDGROUP_RH_COLABORADORES ON TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.ID = TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID_SOLICITANTE WHERE
		TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS.ID = :id",
		[
			":id" => $id
		]
	)->fetchAll();
	$response["data"] = $info;
	print_r(json_encode($response));
}, $entidad . "_obtener_info_general_requisicon_validar_");

// ============== OBTENER COMENTARIOS REQUISICION VALIDACION COMPRAS SALVACON ===============
$router->map('GET', "$entidad/obtener_comentarios/requisicion_validar/", function () {
	global $database;
	$id = $_REQUEST["id"];
	$response["response"] = "success";
	$info = $database->query(
		"SELECT TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS.COMENTARIO, TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS.FECHA_CREACION, TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS.ID_COLABORADOR
		FROM TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS
		WHERE TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS.ID_REQUI = :id AND TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS.ACTIVO = 1 ORDER BY FECHA_CREACION",
		[
			":id" => $id
		]
	)->fetchAll();
	foreach ($info as $key2 => $inf) {
		$autor = $database->select("TBL_CUSTOM_VINDGROUP_RH_COLABORADORES", ["ID", "ID_PUESTO", "EMAIL_EMPRESARIAL", "NOMBRE" => Medoo\Medoo::raw("concat(<NOMBRE>, ' ', <APELLIDO_PATERNO>, ' ',<APELLIDO_MATERNO>)")], ["ID" => $inf["ID_COLABORADOR"], "ACTIVO" => 1]);
		$info[$key2]["AUTOR"] = $autor;
	}
	foreach ($info as $key1 => $inf) {
		$imagen = $database->get("TBL_SUPERADMIN_USUARIOS", ["ID", "NOMBRE", "USUARIO", "IMAGEN"], ["EMAIL" => $info[$key1]["AUTOR"][0]["EMAIL_EMPRESARIAL"]]);
		$info[$key1]["IMAGEN"] = $imagen;
	}
	$response["data"] = $info;
	print_r(json_encode($response));
}, $entidad . "_obtener_comentarios_requisicon_validar_");

// ================== CAMBIAR STATUS REQUISICION COMPRAS SALVACON ======================
$router->map('PUT', "$entidad/cambiar_estado/requisicion_compras/", function () {
	global $database;
	$response = ["response" => "success", "message" => "Requisición actualizada correctamente"];
	$database->insert(
		"TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS",
		[
			"STATUS" => $_REQUEST["estado"],
			"COMENTARIO" => $_REQUEST["comentario"],
			"ID_REQUI" => $_REQUEST["id"],
			"ID_COLABORADOR" => $_REQUEST["id_colaborador"]
		]
	);
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "No se han actualizado los datos", "error" => $database->error()[2]];
	}
	//$response["last"] = $database->last();
	print_r(json_encode($response));
}, $entidad . "_cambiar_estado_requisicion_compras_");

// ================== AGREGAR COMENTARIO REQUISICION COMPRAS SALVACON ======================
$router->map('PUT', "$entidad/agregar_comentario/requisicion_compras/", function () {
	global $database;
	$response = ["response" => "success", "message" => "Requisición actualizada correctamente"];
	$database->insert(
		"TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS",
		[
			"STATUS" => $_REQUEST["estado"],
			"COMENTARIO" => $_REQUEST["comentario"],
			"ID_REQUI" => $_REQUEST["id"],
			"ID_COLABORADOR" => $_REQUEST["id_colaborador"]
		]
	);
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "No se han actualizado los datos", "error" => $database->error()[2]];
	}
	//$response["last"] = $database->last();
	print_r(json_encode($response));
}, $entidad . "_agregar_comentario_requisicion_compras_");


// ===================== OBTENER REQUISICIONES ASIGNADAS A UN JEFE COMRPAS SALVACON ========================
$router->map('GET', "$entidad/obtener_requisiones/aceptadas_compras_salvacon/", function () {
	global $database;
	$response["response"] = "success";
	$email = $_REQUEST["mail"];
	$caseFolio = $_REQUEST["case"];
	$folio = $_REQUEST["folio"];
	//Obtención de folios únicos
	$usuario = $database->get("TBL_CUSTOM_VINDGROUP_RH_COLABORADORES", ["ID", "NOMBRE", "APELLIDO_PATERNO", "APELLIDO_MATERNO"], ["EMAIL_EMPRESARIAL" => $email]);
	$usuarioId = $usuario["ID"];
	if ($caseFolio == 0) {
		$requisiciones = $database->query(
			"SELECT DISTINCT(TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.FOLIO), TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID AS ID_REQUI FROM TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES INNER JOIN TBL_CUSTOM_VINDGROUP_RH_COLABORADORES ON TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.ID = TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID_SOLICITANTE INNER JOIN
		TBL_CUSTOM_VINDGROUP_RH_PUESTOS ON TBL_CUSTOM_VINDGROUP_RH_PUESTOS.ID = TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.ID_PUESTO WHERE TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ACTIVO = 1 AND TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.EMAIL_EMPRESARIAL = :correo ORDER BY TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.FECHA_REQ DESC",
			[
				":correo" => $email
			]
		)->fetchAll();
	} else {
		$requisiciones = $database->select(
			"TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES",
			["[><]TBL_CUSTOM_VINDGROUP_RH_COLABORADORES" => ["ID_SOLICITANTE" => "ID"], "[>]TBL_CUSTOM_VINDGROUP_PROYECTOS" => ["ID_PROYECTO" => "ID"]],
			["@TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.FOLIO", "TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID(ID_REQUI)",],
			Medoo\Medoo::raw("WHERE (TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.FOLIO LIKE '%$folio%' OR TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.DESCRIPCION LIKE '%$folio%' OR TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.FECHA_REQ LIKE '%$folio%' OR TBL_CUSTOM_VINDGROUP_PROYECTOS.NOMBRE LIKE '%$folio%')
		AND TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ACTIVO = 1 AND TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID_SOLICITANTE = $usuarioId")
		);
	}
	$response["last"] = $database->last();
	$response["requisiciones"] = $requisiciones;

	//Iteración para obtener información de cada folio
	foreach ($requisiciones as $key => $requi) {
		$infoGReq = $database->query(
			"SELECT TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.FOLIO, TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID AS ID_REQUI, TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.FECHA_REQ, TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.FECHA_LIMITE,
			TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.DESCRIPCION, TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.CATEGORIA_COMPRA, TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.CANTIDAD, TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.CRITICO,TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID_EMPRESA, TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID_JEFE,
			TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.UNIDAD, TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.OBSERVACIONES, TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.CRITERIOS_ACEPTACION,
			CONCAT(TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.NOMBRE,' ',TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.APELLIDO_PATERNO,' ',TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.APELLIDO_MATERNO)
			AS SOLICITANTE, TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.DEPARTAMENTO, TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.AREA, TBL_CUSTOM_VINDGROUP_RH_PUESTOS.PUESTO, TBL_CUSTOM_VINDGROUP_RH_PUESTOS.EMPRESA, TBL_CUSTOM_VINDGROUP_PROYECTOS.NOMBRE AS PROYECTO_NOMBRE
			FROM TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES INNER JOIN TBL_CUSTOM_VINDGROUP_RH_COLABORADORES ON TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.ID = TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID_SOLICITANTE INNER JOIN TBL_CUSTOM_VINDGROUP_RH_PUESTOS ON TBL_CUSTOM_VINDGROUP_RH_PUESTOS.ID = TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.ID_PUESTO LEFT JOIN TBL_CUSTOM_VINDGROUP_PROYECTOS ON TBL_CUSTOM_VINDGROUP_PROYECTOS.ID = TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID_PROYECTO WHERE TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID = :id ORDER BY TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.FECHA_REQ DESC",
			[
				":id" => $requi["ID_REQUI"]
			]
		)->fetchAll();
		$requisiciones[$key] = $infoGReq[0];
		$items = $database->select("TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES_ITEMS", ["ID", "ID_REQUISION", "DESCRIPCION", "ACTIVIDAD", "CRITICO", "CATEGORIA_COMPRA", "CANTIDAD", "UNIDAD", "CRITERIOS_ACEPTACION", "RUBRO_GASTO", "CODIGO", "PRECIO_UNITARIO", "IMPORTE", "NUEVO"], ["ID_REQUISION" => $requi["ID_REQUI"], "ARCHIVADO" => 0]);

		foreach ($items as $key1 => $item) {
			$files = $database->select("TBL_CUSTOM_VINDGROUP_COMPRAS_REQUIS_ARCHIVOS", ["ID", "ID_ITEM", "NOMBRE", "ARCHIVO"], ["ID_ITEM" => $item["ID"], "ACTIVO" => 1]);
			$items[$key1]["ARCHIVOS"] = $files;
		}
		$requisiciones[$key]["ITEMS"] = $items;
		//Obtención del último status de la requi
		$status = $database->get("TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS", ["STATUS", "ID"], ["ID_REQUI" => $requi["ID_REQUI"], "ACTIVO" => 1, "ORDER" => ["FECHA_ACTUALIZACION" => "DESC"]]);
		$requisiciones[$key]["STATUS"] = $status["STATUS"];
		$requisiciones[$key]["ID"] = $status["ID"];
		//Obtención de todos los comentarios de la requi
		$comentarios = $database->select("TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS", ["COMENTARIO", "FECHA_CREACION"], ["ID_REQUI" => $requi["ID_REQUI"], "ACTIVO" => 1, "ORDER" => ["FECHA_CREACION" => "DESC"]]);
		$requisiciones[$key]["COMENTARIOS"] = $comentarios;
		//Obtención de archivos

	}
	foreach ($requisiciones as $key => $req) {
		$requisiciones[$key]["AUTORIZA"] = $database->get("TBL_CUSTOM_VINDGROUP_RH_COLABORADORES", ["NOMBRE", "APELLIDO_PATERNO", "APELLIDO_MATERNO"], ["ID" => $req["ID_JEFE"]]);
	}
	$response["usuario"] = $usuario;
	$response["data"] = $requisiciones;
	print_r(json_encode($response));
}, $entidad . "_obtener_requisiciones_aceptadas_compras_salvacon_");

// ======================== UPLOAD ARCHIVOS SOLICITAR REQUISICION SALVACON ============================
$router->map('POST', "$entidad/upload_archivos_requisicion/nueva_salvacon/", function () {
	global $global_repopath;
	$output_dir = $global_repopath . "/public";
	if (isset($_FILES["myfile"])) {
		$ret = array();
		$response = array();
		$error = $_FILES["myfile"]["error"];
		if (!is_array($_FILES["myfile"]["name"])) //single file
		{
			$ext = pathinfo($_FILES["myfile"]["name"], PATHINFO_EXTENSION);
			$fileName = date('YmdHis') . md5(date("YmdHisu") . uniqid()) . "." . $ext;
			$fileExists = $output_dir . "/" . $fileName;

			if (file_exists($fileExists)) {
				$response["response"] = "error";
				$response["message"] = "Hay un archivo en proceso";
				echo json_encode($response);
				die();
			}
			$moved = move_uploaded_file($_FILES["myfile"]["tmp_name"], $output_dir . "/" . $fileName);
			if ($moved) {
				$response["response"] = "success";
				$response["message"] = "El archivo se ha guardado correctamente";
				$response["filename"] = $fileName;
				$response["name"] = $_FILES["myfile"]["name"];
				$response["moved"] = $output_dir . "/" . $fileName;
				echo json_encode($response);
			} else {
				$response["response"] = "error";
				$response["message"] = "No se ha podido cargar el archivo";
				echo json_encode($response);
			}
		} else {
			$response["response"] = "error";
			$response["message"] = "No se aceptan multiples archivos";
			echo json_encode($response);
			die();
		}
	}
}, $entidad . "_upload_archivos_requisicion_nueva_salvacon_");

// ===================== OBTENER REQUISICION POR FOLIO========================
$router->map('GET', "$entidad/obtener_requision_folio/", function () {
	global $database;
	$response["response"] = "success";
	$folio = $_REQUEST["folio"];

	$requisiciones = $database->query(
		"SELECT TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS.ID,
		TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID AS ID_REQUI,TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.FECHA_REQ, TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.FOLIO, TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.FECHA_LIMITE,
		TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.DESCRIPCION, TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.CATEGORIA_COMPRA, TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.CANTIDAD,
		TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.UNIDAD, TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID_JEFE, TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ITEM, TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID_PROYECTO, TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.OBSERVACIONES, TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.CRITERIOS_ACEPTACION,TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID_EMPRESA AS NOMBRE_EMPRESA,
		TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS.STATUS, TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS.COMENTARIO, CONCAT(TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.NOMBRE,' ',TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.APELLIDO_PATERNO,' ',TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.APELLIDO_MATERNO)
		AS SOLICITANTE, TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.DEPARTAMENTO, TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.AREA, TBL_CUSTOM_VINDGROUP_RH_PUESTOS.PUESTO, TBL_CUSTOM_VINDGROUP_RH_PUESTOS.EMPRESA
		FROM TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES INNER JOIN TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS ON TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID = TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS.ID_REQUI
		INNER JOIN TBL_CUSTOM_VINDGROUP_RH_COLABORADORES ON TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.ID = TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID_SOLICITANTE INNER JOIN
		TBL_CUSTOM_VINDGROUP_RH_PUESTOS ON TBL_CUSTOM_VINDGROUP_RH_PUESTOS.ID = TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.ID_PUESTO WHERE 
		TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ACTIVO = 1 AND 
		TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS.ACTIVO = 1 AND TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.FOLIO = :folio ORDER BY TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.FECHA_REQ DESC",
		[
			":folio" => $folio
		]
	)->fetchAll();

	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "No se encontraron registros", "error" => $database->error()[2]];
	}

	//OBTENER INFO ITEMS
	foreach ($requisiciones as $key1 => $requi) {
		$item = $database->select("TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES_ITEMS", "*", ["ID_REQUISION" => $requi["ID_REQUI"], "ARCHIVADO" => 0]);
		foreach ($item as $key2 => $it) {
			$archivo = $database->select("TBL_CUSTOM_VINDGROUP_COMPRAS_REQUIS_ARCHIVOS", "*", ["ID_ITEM" => $it["ID"], "ACTIVO" => 1]);
			$item[$key2]["ARCHIVO"] = $archivo;
		}
		$requisiciones[$key1]["ITEMS"] = $item;
	}

	//OBTENER ARCHIVOS
	foreach ($requisiciones as $key => $requi) {
		$files = $database->select("TBL_CUSTOM_VINDGROUP_COMPRAS_REQUIS_ARCHIVOS", ["ID", "ID_REQUISICION", "NOMBRE", "ARCHIVO"], ["ID_REQUISICION" => $requi["ID_REQUI"], "ACTIVO" => 1]);
		$requisiciones[$key]["ARCHIVOS"] = $files;
		//$response[$key]["data"] = $database->last();
	}
	$response["data"] = $requisiciones;
	print_r(json_encode($response));
}, $entidad . "_obtener_requisicion_folio_");

// ===================== UPDATE REQUISICION BY FOLIO========================
$router->map('PUT', "$entidad/update_requisicion_folio/", function () {
	global $database;
	$json = file_get_contents("php://input");
	$requi = json_decode($json);
	$response["response"] = "success";

	$id_requi = $database->get("TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES", ["ID"], ["FOLIO" => $requi->FOLIO]);
	$database->update("TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES", [
		// "OBSERVACIONES" => $requi->OBSERVACIONES,
		// "CRITERIOS_ACEPTACION" => $requi->CRITERIOS_ACEPTACION,
		"ID_JEFE" => $requi->ID_JEFE,
		"ID_EMPRESA" => $requi->EMPRESA,
		"FECHA_LIMITE" => $requi->FECHA_LIMITE,
		"ID_PROYECTO" => $requi->ID_PROYECTO,
		"ID_EMPRESA" => $requi->EMPRESA,
		"FOLIO" => $requi->FOLIO_REQ,
		"FECHA_ACTUALIZACION" => Medoo\Medoo::raw('NOW()')
	], ["ID" => $requi->ID_REQUI]);
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "No se encontraron registros", "error" => $database->error()[2]];
	}

	//INSERTAR ARCHIVOS EN EL CASO DE QUE SE HAYAN SUBIDO
	if ($requi->HASFILES == true || $requi->HASFILES == "true") {
		foreach ($requi->ARCHIVOS as $key => $archivo) {
			$database->insert(
				"TBL_CUSTOM_VINDGROUP_COMPRAS_REQUIS_ARCHIVOS",
				[
					"ID_REQUISICION" => $id_requi["ID"],
					"NOMBRE" => $archivo->NAME,
					"ARCHIVO" => $archivo->FILENAME
				]
			);
		}
	}
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "No se encontraron registros", "error" => $database->error()[2]];
	}
	
	//CAMBIAR STATUS DE LA REQUISICION SI ESTABA RECHAZADA O ACEPTADA A PENDIENTE
    if($requi->STATUS == 0 || $requi->STATUS == 1){
        $database->insert("TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS", [
            "ID_REQUI" => $id_requi["ID"],
            "STATUS" => 2,
        ]);
    }
    if ($database->error()[1] > 0) {
        $response = ["response" => "error", "message" => "No se encontraron registros", "error" => $database->error()[2]];
    }
	
	$response["status"] = "Requisición actualizada correctamente";
	print_r(json_encode($response));
}, $entidad . "_update_requisicion_folio_");

// ================= UPDATE ITEMS REQUISICION =========================
$router->map('PUT', "$entidad/update_items_requisicion/", function () {
	global $database;
	$json = file_get_contents("php://input");
	$items = json_decode($json);

	foreach ($items as $key => $item) {
		if ($item->ID != "") {
			$database->update(
				"TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES_ITEMS",
				[
					"DESCRIPCION" => $item->DESCRIPCION,
					"ACTIVIDAD" => $item->ACTIVIDAD,
					"CRITICO" => $item->CRITICO,
					"NUEVO" => $item->NUEVO,
					"CATEGORIA_COMPRA" => $item->CATEGORIA_COMPRA,
					"RUBRO_GASTO" => $item->RUBRO_GASTO,
					"CANTIDAD" => $item->CANTIDAD,
					"CODIGO" => $item->CODIGO,
					"UNIDAD" => $item->UNIDAD,
					"PRECIO_UNITARIO" => $item->PRECIO_UNITARIO,
					"IMPORTE" => $item->IMPORTE,
					"CRITERIOS_ACEPTACION" => $item->CRITERIOS_ACEPTACION
				],
				[
					"ID" => $item->ID
				]
			);
			foreach ($item->ARCHIVOS as $key2 => $archivo) {
				$database->insert(
					"TBL_CUSTOM_VINDGROUP_COMPRAS_REQUIS_ARCHIVOS",
					[
						"ID_ITEM" => $item->ID,
						"NOMBRE" => $archivo->NAME,
						"ARCHIVO" => $archivo->FILENAME
					]
				);
			}
		} else {
			$database->insert("TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES_ITEMS", [
				"DESCRIPCION" => $item->DESCRIPCION,
				"ACTIVIDAD" => $item->ACTIVIDAD,
				"CRITICO" => $item->CRITICO,
				"NUEVO" => $item->NUEVO,
				"CATEGORIA_COMPRA" => $item->CATEGORIA_COMPRA,
				"RUBRO_GASTO" => $item->RUBRO_GASTO,
				"CANTIDAD" => $item->CANTIDAD,
				"CODIGO" => $item->CODIGO,
				"UNIDAD" => $item->UNIDAD,
				"PRECIO_UNITARIO" => $item->PRECIO_UNITARIO,
				"IMPORTE" => $item->IMPORTE,
				"CRITERIOS_ACEPTACION" => $item->CRITERIOS_ACEPTACION,
				"ID_REQUISION" => $item->ID_REQUISICION
			]);
			if ($database->error()[1] > 0) {
				$response = ["response" => "error", "message" => "No se ha insertado el ítem", "error" => $database->error()[2]];
			}
			$id_Item = $database->id();
			foreach ($item->ARCHIVOS as $key2 => $archivo) {
				$database->insert(
					"TBL_CUSTOM_VINDGROUP_COMPRAS_REQUIS_ARCHIVOS",
					[
						"ID_ITEM" => $id_Item,
						"NOMBRE" => $archivo->NAME,
						"ARCHIVO" => $archivo->FILENAME
					]
				);
			}
		}
	}
	// foreach($items as $key1 => $item){
	// 	foreach($item->ARCHIVOS as $key2 => $archivo){
	// 		$database->insert("TBL_CUSTOM_VINDGROUP_COMPRAS_REQUIS_ARCHIVOS",
	// 		[
	// 			"ID_ITEM" => $item->ID,
	// 			"NOMBRE" => $archivo->NAME,
	// 			"ARCHIVO" => $archivo->FILENAME
	// 		]
	// 		);
	// 	}
	// 	$id_Item = $database->id();
	// }
	$response["response"] = "success";
	$response["update"] = $database->last();
	print_r(json_encode($response));
}, $entidad . "_update_items_requisicion");

// ==================== DELETE ITEMS REQUISICION ===================
$router->map('PUT', "$entidad/delete_item_requisicion/", function () {
	global $database;
	$item = $_REQUEST["item"];
	$delete = $database->update(
		"TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES_ITEMS",
		[
			"ARCHIVADO" => 1
		],
		[
			"ID" => $item
		]
	);
	$response["response"] = "success";
	$response["delete"] = $delete;
	print_r(json_encode($response));
}, $entidad . "_delete_item_requisicion");

// =============== DELETE ARCHIVOS ITEMS REQUISICION ===================
$router->map('PUT', "$entidad/delete_archivo_item_requisicion/", function () {
	global $database;
	$archivo = $_REQUEST["archivo"];
	$delete = $database->update(
		"TBL_CUSTOM_VINDGROUP_COMPRAS_REQUIS_ARCHIVOS",
		[
			"ACTIVO" => 0
		],
		[
			"ID" => $archivo
		]
	);

	$response["response"] = "success";
	$response["delete"] = $delete;
	print_r(json_encode($response));
}, $entidad, "_delete_archivo_item_requisicion");

// ================= BORRAR TODOS LOS ARCHIVOS ASOCIADOS A UNA REQUISICION =================
$router->map('PUT', "$entidad/delete_all_files/attach_requi/", function () {
	global $database;
	$folio = $_REQUEST["folio"];
	$response = ["response" => "success", "status" => "Archivos eliminados correctamente"];
	//Get ID de la requi por folio
	$req = $database->get("TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES", ["ID"], ["FOLIO" => $folio]);
	//Borrado lógico de todos los archivos
	$database->update(
		"TBL_CUSTOM_VINDGROUP_COMPRAS_REQUIS_ARCHIVOS",
		[
			"ACTIVO" => 0
		],
		[
			"ID_REQUISICION" => $req["ID"]
		]
	);
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "No se actualizon registro(s)", "error" => $database->error()[2]];
	}
	print_r(json_encode($response));
}, $entidad . "_delete_all_files_attach_requi_");

// =============================== GET ALL PARQUES ACTIVOS ======================================
$router->map('GET', "$entidad/get_all_parques/activos/", function () {
	global $database;
	$response["response"] = "success";
	$parques = $database->select("TBL_CUSTOM_VINDGROUP_PARQUES", ["ID", "ID_INSTANCIA", "PARQUE", "MODALIDAD", "UBICACION", "DESARROLLADOR_INVERSIONISTA", "FABRICANTE"], ["ACTIVO" => 1]);
	$response["data"] = $parques;
	print_r(json_encode($response));
}, $entidad . "_get_all_parques_activos_");

// ======================= GET FOTOS AEROS PARQUES ======================
$router->map('GET', "$entidad/get_fotos_aeros_parque/", function () {
	global $database, $INSTANCIA, $USUARIO, $global_repopath, $TOKEN;
	ini_set('memory_limit', '1024M');
	$temp_output_dir = $global_repopath . "/visus_fotos/temp";
	$files = glob($temp_output_dir . '/*.{jpg,JPG}', GLOB_BRACE);
	$fileNombres = array();
	foreach ($files as $file) {
		array_push($fileNombres, basename($file));
	}
	$response["files"] = $fileNombres;
	$response["response"] = "success";
	print_r(json_encode($response));
}, $entidad . "get_fotos_aeros_parque_");

// ========================= GUARDAR IMAGEN SUBIDA WTGS ALIMENTAR IA =============================
$router->map('POST', "$entidad/insert_imagen_aero/subida_ia/", function () {
	$parque = empty($_REQUEST['parque']) ? NULL : $_REQUEST['parque'];
	$proyecto = empty($_REQUEST['proyecto']) ? NULL : $_REQUEST['proyecto'];
	$wtg = empty($_REQUEST['wtg']) ? NULL : $_REQUEST['wtg'];
	global $database, $INSTANCIA, $global_repopath;
	$output_dir = $global_repopath . "/visus_fotos";
	$temp_output_dir = $global_repopath . "/visus_fotos/temp";
	$response = ["response" => "success"];
	$files = glob($temp_output_dir . '/*.{jpg,JPG}', GLOB_BRACE);
	// var_dump($files);
	$imgs = array();
	foreach ($files as $file) {
		array_push($imgs, basename($file));
		rename($file, $output_dir . "/" . basename($file));
	}
	// var_dump($imgs);
	foreach ($imgs as $key => $file) {
		$database->insert(
			"TBL_CUSTOM_VINDGROUP_FOTOS_WTGS",
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_PARQUE" => $parque,
				"ID_PROYECTO" => $proyecto,
				"ID_AEROGENERADOR" => $wtg,
				"ARCHIVO" => $file
			]
		);
		if ($database->error()[1] > 0) {
			$response = ["response" => "error", "message" => "No se insertaron registro(s)", "error" => $database->error()[2]];
		}
	}
	print_r(json_encode($response));
}, $entidad . "_insert_imagen_aero_subida_ia_");

// ================ GET ALL WTG FOTOS CLASIFICADAS================= 
$get_fotos_de_wtg = new GetDBOperation("TBL_CUSTOM_VINDGROUP_FOTOS_WTGS");
$get_fotos_de_wtg->columns = ["ID", "ID_PARQUE", "ARCHIVO"];
$get_fotos_de_wtg->where = ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0];
$router->map('GET', "$entidad/wtg/fotos/", function () {
	global $database, $get_fotos_de_wtg;
	$response = $get_fotos_de_wtg->execute();
	$situaciones = $database->query("SELECT DISTINCT (SITUACION) FROM TBL_CUSTOM_VINDGROUP_FOTOS_WTGS WHERE SITUACION IS NOT NULL")->fetchAll();
	$response["situaciones"] = $situaciones;
	print_r(json_encode($response));
}, $entidad . "get_fotos_de_producto");

// ================ GET WTG FOTO DATOS================= 

$get_data_de_wtg = new GetDBOperation("TBL_CUSTOM_VINDGROUP_FOTOS_WTGS");
$get_data_de_wtg->columns = "*";
$get_data_de_wtg->where = ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0, "ID" => $_REQUEST["id"]];
$router->map('GET', "$entidad/wtg/fotos/info/", function () {
	global $database, $get_data_de_wtg;
	$response = $get_data_de_wtg->execute();
	print_r(json_encode($response));
}, $entidad . "get_foto_de_WTG");

// ================== DELETE FOTO_WTG =======================
$router->map('DELETE', "$entidad/wtg/foto/elimiar/", function () {

	global $database, $TOKEN, $INSTANCIA, $SESION_HASH, $SESION_ID;

	$id_foto	= 	$_REQUEST["foto"];
	$response 	= 	array("response" => "success");

	$data = $database->update(
		"TBL_CUSTOM_VINDGROUP_FOTOS_WTGS", // FROM
		[
			"ARCHIVADO" => 1
		],
		["AND" => ["ID_INSTANCIA" => $INSTANCIA, "ID" => $id_foto]] //WHERE
	);

	$response["data"] = $data->errorInfo();
	print_r(json_encode($response));
}, $entidad . "_delete_foto_wtg");

// ================== EDITAR FOTO_WTG =======================
$router->map('POST', "$entidad/wtg/foto/editar/", function () {

	global $database, $TOKEN, $INSTANCIA, $SESION_HASH, $SESION_ID;

	$id_foto	= 	$_REQUEST["foto"];
	$detalle = $_REQUEST["detalle"];
	$componente = $_REQUEST["componente"];
	$situacion = $_REQUEST["situacion"];

	$response 	= 	array("response" => "success");

	$data = $database->update(
		"TBL_CUSTOM_VINDGROUP_FOTOS_WTGS", // FROM
		[
			"TIPO_COMPONENTE" => $componente,
			"DETALLE" => $detalle,
			"SITUACION" => $situacion
		],
		["AND" => ["ID_INSTANCIA" => $INSTANCIA, "ID" => $id_foto]] //WHERE
	);

	$response["data"] = $data->errorInfo();
	print_r(json_encode($response));
}, $entidad . "_editar_foto_wtg");

// ===================== OBTENER REQUISICIONES PENDIENTES ========================
$router->map('GET', "$entidad/obtener_requisiones_pendientes/", function () {
	global $database;
	$response["response"] = "success";
	$folio = $_REQUEST["folio"];
	$empresa = $_REQUEST["empresa"];
	$case = $_REQUEST["case"];
	if ($case == 0) {
		if ($empresa == 4) {
			$requisiciones = $database->query(
				"SELECT TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS.ID AS ID_STATUS, TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID, TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.FECHA_REQ, TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.FOLIO, TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.FECHA_LIMITE, TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID_EMPRESA AS EMPRESA_NOMBRE,		
				TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.OBSERVACIONES, TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID_JEFE, TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS.STATUS, CONCAT(TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.NOMBRE,' ',TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.APELLIDO_PATERNO,' ',TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.APELLIDO_MATERNO)
				AS SOLICITANTE, TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.DEPARTAMENTO, TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.AREA, TBL_CUSTOM_VINDGROUP_RH_PUESTOS.PUESTO, TBL_CUSTOM_VINDGROUP_RH_PUESTOS.EMPRESA, TBL_CUSTOM_VINDGROUP_PROYECTOS.NOMBRE AS PROYECTO_NOMBRE
				FROM TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES INNER JOIN TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS ON TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID = TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS.ID_REQUI
				INNER JOIN TBL_CUSTOM_VINDGROUP_RH_COLABORADORES ON TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.ID = TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID_SOLICITANTE INNER JOIN
				TBL_CUSTOM_VINDGROUP_RH_PUESTOS ON TBL_CUSTOM_VINDGROUP_RH_PUESTOS.ID = TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.ID_PUESTO LEFT JOIN TBL_CUSTOM_VINDGROUP_PROYECTOS ON TBL_CUSTOM_VINDGROUP_PROYECTOS.ID = TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID_PROYECTO 
				WHERE (TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID_EMPRESA = 4 OR TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID_EMPRESA = 2)  AND TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ACTIVO = 1 AND 
				TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS.ACTIVO = 1 AND TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS.STATUS = 1 ORDER BY TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID DESC"
			)->fetchAll();
			$response["last"] = $database->last();
			foreach ($requisiciones as $key => $req) {
				$requisiciones[$key]["A"] = 0;
				$requisiciones[$key]["AUTORIZA"] = $database->get("TBL_CUSTOM_VINDGROUP_RH_COLABORADORES", ["NOMBRE", "APELLIDO_PATERNO", "APELLIDO_MATERNO"], ["ID" => $req["ID_JEFE"]]);
				$requisiciones[$key]["ATENDIDA"] = $database->has("TBL_CUSTOM_VINDGROUP_ORDENES_COMPRA", ["ID_REQUISICION" => $req["ID"]]);
			}
		} else {
			$requisiciones = $database->query(
				"SELECT TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS.ID AS ID_STATUS, TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID, TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.FECHA_REQ, TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.FOLIO, TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.FECHA_LIMITE, TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID_EMPRESA AS EMPRESA_NOMBRE,		
				TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.OBSERVACIONES,TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID_JEFE, TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS.STATUS, CONCAT(TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.NOMBRE,' ',TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.APELLIDO_PATERNO,' ',TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.APELLIDO_MATERNO)
				AS SOLICITANTE, TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.DEPARTAMENTO, TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.AREA, TBL_CUSTOM_VINDGROUP_RH_PUESTOS.PUESTO, TBL_CUSTOM_VINDGROUP_RH_PUESTOS.EMPRESA, TBL_CUSTOM_VINDGROUP_PROYECTOS.NOMBRE AS PROYECTO_NOMBRE
				FROM TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES INNER JOIN TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS ON TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID = TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS.ID_REQUI
				INNER JOIN TBL_CUSTOM_VINDGROUP_RH_COLABORADORES ON TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.ID = TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID_SOLICITANTE INNER JOIN
				TBL_CUSTOM_VINDGROUP_RH_PUESTOS ON TBL_CUSTOM_VINDGROUP_RH_PUESTOS.ID = TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.ID_PUESTO LEFT JOIN TBL_CUSTOM_VINDGROUP_PROYECTOS ON TBL_CUSTOM_VINDGROUP_PROYECTOS.ID = TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID_PROYECTO WHERE TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ACTIVO = 1 AND TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID_EMPRESA = :empresa AND
				TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS.ACTIVO = 1 AND TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS.STATUS = 1 ORDER BY TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID DESC",
				[
					":empresa" => $_REQUEST["empresa"]
				]
			)->fetchAll();
			$response["last"] = $database->last();
			foreach ($requisiciones as $key => $req) {
				$requisiciones[$key]["A"] = 0;
				$requisiciones[$key]["AUTORIZA"] = $database->get("TBL_CUSTOM_VINDGROUP_RH_COLABORADORES", ["NOMBRE", "APELLIDO_PATERNO", "APELLIDO_MATERNO"], ["ID" => $req["ID_JEFE"]]);
				$requisiciones[$key]["ATENDIDA"] = $database->has("TBL_CUSTOM_VINDGROUP_ORDENES_COMPRA", ["ID_REQUISICION" => $req["ID"]]);
			}
		}
	}
	else{
		if ($empresa != 4){
			$requisiciones = $database->select("TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES", 
			["[><]TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS" => ["ID" => "ID_REQUI"],
			"[><]TBL_CUSTOM_VINDGROUP_RH_COLABORADORES" => ["ID_SOLICITANTE" => "ID"],
			"[><]TBL_CUSTOM_VINDGROUP_EMPRESAS" => ["ID_EMPRESA" => "ID"],
			"[>]TBL_CUSTOM_VINDGROUP_PROYECTOS" => ["ID_PROYECTO" => "ID"]], 
			["TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS.ID(ID_STATUS)", "TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID", "TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.FECHA_REQ","TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.FOLIO", "TBL_CUSTOM_VINDGROUP_PROYECTOS.NOMBRE(PROYECTO_NOMBRE)", "TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.FECHA_LIMITE", "TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID_EMPRESA(EMPRESA_NOMBRE)", "TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.OBSERVACIONES", "TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID_JEFE", "TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS.STATUS", "TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.ID_PUESTO", "TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.DEPARTAMENTO", "TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.AREA", "SOLICITANTE" => Medoo\Medoo::raw("concat(<TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.NOMBRE>, ' ', <TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.APELLIDO_PATERNO>, ' ',<TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.APELLIDO_MATERNO>)")],
			Medoo\Medoo::raw( "WHERE (TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.FOLIO LIKE '%$folio%' OR TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.DESCRIPCION LIKE '%$folio%' OR TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.FECHA_REQ LIKE '%$folio%' OR TBL_CUSTOM_VINDGROUP_EMPRESAS.NOMBRE LIKE '%$folio%' OR TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.NOMBRE LIKE '%$folio%' OR TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.DEPARTAMENTO LIKE '%$folio%' OR TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.DEPARTAMENTO LIKE '%$folio%' OR TBL_CUSTOM_VINDGROUP_PROYECTOS.NOMBRE LIKE '%$folio%')
			AND TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ACTIVO = 1 AND TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS.STATUS = 1 AND TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS.ACTIVO = 1 AND TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID_EMPRESA = $empresa")
			);
			$response["last"] = $database->last();
			foreach($requisiciones as $key => $req){
				$requisiciones[$key]["PUESTO"] = $database->get("TBL_CUSTOM_VINDGROUP_RH_PUESTOS",["PUESTO"],["ID" => $req["ID_PUESTO"]]);
				$requisiciones[$key]["A"] = 1;	
				$requisiciones[$key]["AUTORIZA"] = $database->get("TBL_CUSTOM_VINDGROUP_RH_COLABORADORES",["NOMBRE", "APELLIDO_PATERNO", "APELLIDO_MATERNO"], ["ID" => $req["ID_JEFE"]]);
				$requisiciones[$key]["ATENDIDA"] = $database->has("TBL_CUSTOM_VINDGROUP_ORDENES_COMPRA", ["ID_REQUISICION" => $req["ID"]]);
			}
		}
		else{
			$requisiciones = $database->select("TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES", 
			["[><]TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS" => ["ID" => "ID_REQUI"],
			"[><]TBL_CUSTOM_VINDGROUP_RH_COLABORADORES" => ["ID_SOLICITANTE" => "ID"],
			"[><]TBL_CUSTOM_VINDGROUP_EMPRESAS" => ["ID_EMPRESA" => "ID"],
			"[>]TBL_CUSTOM_VINDGROUP_PROYECTOS" => ["ID_PROYECTO" => "ID"]], 
			["TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS.ID(ID_STATUS)", "TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID", "TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.FECHA_REQ","TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.FOLIO", "TBL_CUSTOM_VINDGROUP_PROYECTOS.NOMBRE(PROYECTO_NOMBRE)", "TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.FECHA_LIMITE", "TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID_EMPRESA(EMPRESA_NOMBRE)", "TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.OBSERVACIONES", "TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID_JEFE", "TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS.STATUS", "TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.ID_PUESTO", "TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.DEPARTAMENTO", "TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.AREA", "SOLICITANTE" => Medoo\Medoo::raw("concat(<TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.NOMBRE>, ' ', <TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.APELLIDO_PATERNO>, ' ',<TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.APELLIDO_MATERNO>)")],
			Medoo\Medoo::raw( "WHERE (TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.FOLIO LIKE '%$folio%' OR TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.DESCRIPCION LIKE '%$folio%' OR TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.FECHA_REQ LIKE '%$folio%' OR TBL_CUSTOM_VINDGROUP_EMPRESAS.NOMBRE LIKE '%$folio%' OR TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.NOMBRE LIKE '%$folio%' OR TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.DEPARTAMENTO LIKE '%$folio%' OR TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.DEPARTAMENTO LIKE '%$folio%' OR TBL_CUSTOM_VINDGROUP_PROYECTOS.NOMBRE LIKE '%$folio%')
			AND TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ACTIVO = 1 AND TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS.STATUS = 1 AND TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS.ACTIVO = 1 AND (TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID_EMPRESA = 4 OR TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID_EMPRESA = 2)")
			);
			$response["last"] = $database->last();
			foreach($requisiciones as $key => $req){
				$requisiciones[$key]["PUESTO"] = $database->get("TBL_CUSTOM_VINDGROUP_RH_PUESTOS",["PUESTO"],["ID" => $req["ID_PUESTO"]]);
				$requisiciones[$key]["A"] = 1;	
				$requisiciones[$key]["AUTORIZA"] = $database->get("TBL_CUSTOM_VINDGROUP_RH_COLABORADORES",["NOMBRE", "APELLIDO_PATERNO", "APELLIDO_MATERNO"], ["ID" => $req["ID_JEFE"]]);
				$requisiciones[$key]["ATENDIDA"] = $database->has("TBL_CUSTOM_VINDGROUP_ORDENES_COMPRA", ["ID_REQUISICION" => $req["ID"]]);
			}
		}

	}
	
	$response["requis"] = $requisiciones;

	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "No se encontraron registros", "error" => $database->error()[2]];
	}
	foreach ($requisiciones as $key => $requi) {
		// var_dump($requi);
		$comentarios = $database->select("TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS", ["COMENTARIO", "FECHA_CREACION"], ["ID_REQUI" => $requi["ID"], "ACTIVO" => 1]);
		$requisiciones[$key]["COMENTARIOS"] = $comentarios;
		//Obtención de los items
		// $items = $database->select("TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES_ITEMS",["ID","ID_REQUISION","DESCRIPCION","CRITICO","CATEGORIA_COMPRA","CANTIDAD","UNIDAD","CRITERIOS_ACEPTACION"],["ID_REQUISION" => $requi["ID"], "ARCHIVADO" => 0]);
		$items = $database->select("TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES_ITEMS", ["ID", "ID_REQUISION", "DESCRIPCION", "ACTIVIDAD", "CRITICO", "CATEGORIA_COMPRA", "CANTIDAD", "UNIDAD", "CRITERIOS_ACEPTACION", "RUBRO_GASTO", "CODIGO", "PRECIO_UNITARIO", "IMPORTE", "NUEVO"], ["ID_REQUISION" => $requi["ID"], "ARCHIVADO" => 0]);
		foreach ($items as $key2 => $item) {
			$files = $database->select("TBL_CUSTOM_VINDGROUP_COMPRAS_REQUIS_ARCHIVOS", ["ID", "ID_ITEM", "NOMBRE", "ARCHIVO"], ["ID_ITEM" => $item["ID"], "ACTIVO" => 1]);
			$items[$key2]["ARCHIVOS"] = $files;
		}
		$requisiciones[$key]["ITEMS"] = $items;
	}
	
	$response["data"] = $requisiciones;
	print_r(json_encode($response));
}, $entidad . "obtener_requisiones_pendientes_");

// ===================== OBTENER COTIZACIONES REQUISICIONES PENDIENTES ========================
$router->map('GET', "$entidad/obtener_cotizaciones_requisiones/", function () {
	global $database;
	$response["response"] = "success";
	$cotizaciones = $database->query(
		"SELECT TBL_CUSTOM_VINDGROUP_COTIZACIONES_REQUISICIONES.ID, ID_REQUISICIONES, MONEDA, TBL_CUSTOM_VINDGROUP_COTIZACIONES_REQUISICIONES_PROVEEDORES.RAZON_SOCIAL AS PROVEEDOR, ID_PROVEEDOR, PRECIO, FECHA_ESTIMADA_ENTREGA, LOGISTICA
		FROM TBL_CUSTOM_VINDGROUP_COTIZACIONES_REQUISICIONES 
		INNER JOIN TBL_CUSTOM_VINDGROUP_COTIZACIONES_REQUISICIONES_PROVEEDORES ON TBL_CUSTOM_VINDGROUP_COTIZACIONES_REQUISICIONES.ID_PROVEEDOR = TBL_CUSTOM_VINDGROUP_COTIZACIONES_REQUISICIONES_PROVEEDORES.ID		
		WHERE ID_REQUISICIONES = :id_req AND ACTIVO = 1 ORDER BY TBL_CUSTOM_VINDGROUP_COTIZACIONES_REQUISICIONES.FECHA_CREACION",
		[
			":id_req" => $_REQUEST["idReq"]
		]
	)->fetchAll();
	foreach ($cotizaciones as $key => $cot) {
		$items = $database->select("TBL_CUSTOM_VINDGROUP_COMPRAS_COTIZACIONES_ITEMS", ["ID_ITEM", "PRECIO_UNITARIO", "ARCHIVADO"], ["ID_COTIZACION" => $cot["ID"]]);
		$cotizaciones[$key]["ITEMS"] = $items;
	}
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "No se encontraron registros", "error" => $database->error()[2]];
	}
	$response["data"] = $cotizaciones;
	print_r(json_encode($response));
}, $entidad . "obtener_cotizaciones_requisiones_");

// ===================== OBTENER COTIZACION POR ID REQUISICIONES PENDIENTES ========================
$router->map('GET', "$entidad/obtener_cotizacion_requisiones/", function () {
	global $database;
	$response["response"] = "success";
	$cotizacion = $database->query(
		"SELECT ID, ID_REQUISICIONES, ID_PROVEEDOR AS PROVEEDOR, PRECIO, FECHA_ESTIMADA_ENTREGA, LOGISTICA, MONEDA
		FROM TBL_CUSTOM_VINDGROUP_COTIZACIONES_REQUISICIONES 		
		WHERE ID = :idCot AND ACTIVO = 1",
		[
			":idCot" => $_REQUEST["id"]
		]
	)->fetchAll();
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "No se encontraron registros", "error" => $database->error()[2]];
	}
	$cotiItems = $database->query(
		"SELECT ID_COTIZACION, ID_ITEM, ARCHIVADO, PRECIO_UNITARIO
		FROM TBL_CUSTOM_VINDGROUP_COMPRAS_COTIZACIONES_ITEMS 		
		WHERE ID_COTIZACION = :idCot",
		[
			":idCot" => $_REQUEST["id"]
		]
	)->fetchAll();
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "No se encontraron registros", "error" => $database->error()[2]];
	}
	$response["ITEMS"] = $cotiItems;
	$response["data"] = $cotizacion;
	print_r(json_encode($response));
}, $entidad . "obtener_cotizacion_requisiones_");

// =================== UPDATE COTIZACION REQUISICION =================== 	
$router->map('PUT', "$entidad/update_cotizacion_requisicion/", function () {
	global $update_cotizacion, $database;
	$response["response"] = "success";
	$json = file_get_contents("php://input");
	$cotizacion = json_decode($json);
	$items = $cotizacion->ITEMS;
	$database->update(
		"TBL_CUSTOM_VINDGROUP_COTIZACIONES_REQUISICIONES",
		[
			"ID_PROVEEDOR" => $cotizacion->ID_PROVEEDOR,
			"PRECIO" => $cotizacion->PRECIO,
			"FECHA_ESTIMADA_ENTREGA" => $cotizacion->FECHA_ESTIMADA_ENTREGA,
			"LOGISTICA" => $cotizacion->LOGISTICA,
			"MONEDA" => $cotizacion->MONEDA
		],
		[
			"ID" => $cotizacion->ID,
		]
	);
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "No se insertaron registros", "error" => $database->error()[2]];
	}
	// var_dump($items);		
	foreach ($items as $key => $item) {
		// var_dump($item);		
		$database->update(
			"TBL_CUSTOM_VINDGROUP_COMPRAS_COTIZACIONES_ITEMS",
			[
				"ARCHIVADO" => $item->ESTADO,
				"PRECIO_UNITARIO" => $item->PRECIO
			],
			[
				"ID_COTIZACION" => $cotizacion->ID,
				"ID_ITEM" => $item->ID_ITEM
			]
		);
		if ($database->error()[1] > 0) {
			$response = ["response" => "error", "message" => "No se insertaron registros", "error" => $database->error()[2]];
		}
	}
	$response["last"] = $database->last();
	print_r(json_encode($response));
}, $entidad . "update_cotizacion_requisicion_");

// =================== INSERT COTIZACION REQUISICION ===================	
$router->map('POST', "$entidad/insert_cotizacion_requisicion/", function () {
	global $database;
	$response["response"] = "success";
	$json = file_get_contents("php://input");
	$cotizacion = json_decode($json);
	$items = $cotizacion->ITEMS;
	// var_dump($items);
	$data = $database->insert(
		"TBL_CUSTOM_VINDGROUP_COTIZACIONES_REQUISICIONES",
		[
			"ID_REQUISICIONES" => $cotizacion->ID_REQUISICION,
			"ID_PROVEEDOR" => $cotizacion->ID_PROVEEDOR,
			"PRECIO" => $cotizacion->PRECIO,
			"FECHA_ESTIMADA_ENTREGA" => $cotizacion->FECHA_ESTIMADA_ENTREGA,
			"LOGISTICA" => $cotizacion->LOGISTICA,
			"MONEDA" => $cotizacion->MONEDA
		]
	);
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "No se insertaron registros", "error" => $database->error()[2]];
	}
	$id_coti = $database->id();
	foreach ($items as $key => $item) {
		$database->insert(
			"TBL_CUSTOM_VINDGROUP_COMPRAS_COTIZACIONES_ITEMS",
			[
				"ID_COTIZACION" => $id_coti,
				"ID_ITEM" => $item->ID_ITEM,
				"ARCHIVADO" => $item->ESTADO,
				"PRECIO_UNITARIO" => $item->PRECIO
			]
		);
		if ($database->error()[1] > 0) {
			$response = ["response" => "error", "message" => "No se insertaron registros", "error" => $database->error()[2]];
		}
	}
	$response["id_coti"] = $id_coti;
	$response["last"] = $database->last();
	print_r(json_encode($response));
}, $entidad . "insert_cotizacion_requisicion_");

// =================== DELETE COTIZACION REQUISICION =================== 
$router->map('PUT', "$entidad/delete_cotizacion_requisicion/", function () {
	global $database;
	$idCotizacion = $_REQUEST["id"];
	$response["response"] = "success";
	$data = $database->update(
		"TBL_CUSTOM_VINDGROUP_COTIZACIONES_REQUISICIONES",
		[
			"ACTIVO" => 0
		],
		["ID" => $idCotizacion] //WHERE
	);
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "No se eliminaron registros", "error" => $database->error()[2]];
	}
	print_r(json_encode($response));
}, $entidad . "delete_cotizacion_requisicion_");

// ===================== OBTENER DATOS REQUISICION PENDIENTE ========================
$router->map('GET', "$entidad/obtener_datos_requision_pendiente/", function () {
	global $database;
	$response["response"] = "success";
	//var_dump($_REQUEST["id"]);
	$requisicion = $database->query(
		"SELECT TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS.ID AS ID_REQUI, TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.FECHA_REQ, TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.FOLIO, TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.FECHA_LIMITE,
		TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.OBSERVACIONES, TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS.STATUS, CONCAT(TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.NOMBRE,' ',TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.APELLIDO_PATERNO,' ',TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.APELLIDO_MATERNO)
		AS SOLICITANTE, TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.DEPARTAMENTO, TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.AREA, TBL_CUSTOM_VINDGROUP_RH_PUESTOS.PUESTO, TBL_CUSTOM_VINDGROUP_RH_PUESTOS.EMPRESA
		FROM TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES INNER JOIN TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS ON TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID = TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS.ID_REQUI
		INNER JOIN TBL_CUSTOM_VINDGROUP_RH_COLABORADORES ON TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.ID = TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID_SOLICITANTE INNER JOIN
		TBL_CUSTOM_VINDGROUP_RH_PUESTOS ON TBL_CUSTOM_VINDGROUP_RH_PUESTOS.ID = TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.ID_PUESTO WHERE TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ACTIVO = 1 AND 
		TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS.ACTIVO = 1 AND TBL_CUSTOM_VINDGROUP_COMPRAS_REQ_STATUS.STATUS = 1 AND TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID = :idReq",
		[
			":idReq" => $_REQUEST["id"]
		]
	)->fetchAll();
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "No se encontraron registros", "error" => $database->error()[2]];
	}
	$items = $database->select("TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES_ITEMS", ["ID", "ID_REQUISION", "DESCRIPCION", "CRITICO", "CATEGORIA_COMPRA", "NUEVO", "RUBRO_GASTO", "ACTIVIDAD", "CODIGO", "PRECIO_UNITARIO", "CANTIDAD", "UNIDAD", "CRITERIOS_ACEPTACION"], ["ID_REQUISION" => $_REQUEST["id"], "ARCHIVADO" => 0]);

	foreach ($items as $key2 => $item) {
		$files = $database->select("TBL_CUSTOM_VINDGROUP_COMPRAS_REQUIS_ARCHIVOS", ["ID", "ID_ITEM", "NOMBRE", "ARCHIVO"], ["ID_ITEM" => $item["ID"], "ACTIVO" => 1]);
		$items[$key2]["ARCHIVOS"] = $files;
	}
	$requisicion["ITEMS"] = $items;
	$response["data"] = $requisicion;
	print_r(json_encode($response));
}, $entidad . "obtener_datos_requision_pendiente_");

// ================== OBTENER PROVEEDORES PARA COTIZACIONES DE UNA REQUISICION ====================
$router->map('GET', "$entidad/obtener_proveedores_requisiciones/", function () {
	global $database;
	$response["response"] = "success";
	$idsProveedores = $database->query(
		"SELECT ID, RAZON_SOCIAL FROM TBL_CUSTOM_VINDGROUP_COTIZACIONES_REQUISICIONES_PROVEEDORES ORDER BY ID"
	)->fetchAll();
	$response["PROVEEDORES"] = $idsProveedores;
	print_r(json_encode($response));
}, $entidad . "obtener_proveedores_requisiciones_");

// ================ GET ALL SECCIONES DE UNA COTIZACION ================= 
$get_secciones_de_cotizacion_vnd = new GetDBOperation("TBL_CUSTOM_VINDGROUP_COTIZACION_SECCIONES");
$get_secciones_de_cotizacion_vnd->columns = ["ID", "TIPO", "VALUE", "GRUPO", "ORDEN"];
$get_secciones_de_cotizacion_vnd->where = [
	"AND" => ["ID_INSTANCIA" => $INSTANCIA, "ID_COTIZACION" => $_REQUEST["cotizacion"], "ACTIVO" => 1],
	"ORDER" => "ORDEN"
];
$router->map('GET', "$entidad/cotizacion/secciones/", function () {
	global $get_secciones_de_cotizacion_vnd, $database, $INSTANCIA;
	$response = $get_secciones_de_cotizacion_vnd->execute();
	print_r(json_encode($response));
}, $entidad . "get_secciones_de_cotizacion");

// ================ MOVER SECCION DE COTIZACION ================= 
$router->map('PUT', "$entidad/cotizacion/seccion/mover/", function () {
	global $database, $INSTANCIA;


	$registro_actual = $database->get("TBL_CUSTOM_VINDGROUP_COTIZACION_SECCIONES", "*", ["ID" => $_REQUEST["seccion"]]);
	$orden_min = 1;
	$orden_max = $database->max(
		"TBL_CUSTOM_VINDGROUP_COTIZACION_SECCIONES",
		"ORDEN",
		[
			"ID_INSTANCIA" => $registro_actual["ID_INSTANCIA"],
			"ID_COTIZACION" => $registro_actual["ID_COTIZACION"]
		]
	);

	// var_dump($registro_actual);

	if ($_REQUEST["pos"] == "arriba" && $registro_actual["ORDEN"] > $orden_min) {
		$database->update("TBL_CUSTOM_VINDGROUP_COTIZACION_SECCIONES", ["ORDEN" => $registro_actual["ORDEN"]], ["ORDEN" => $registro_actual["ORDEN"] - 1]);
		$database->update("TBL_CUSTOM_VINDGROUP_COTIZACION_SECCIONES", ["ORDEN" => $registro_actual["ORDEN"] - 1], ["ID" => $registro_actual["ID"]]);
	}

	if ($_REQUEST["pos"] == "abajo" && $registro_actual["ORDEN"] < $orden_max) {
		$database->update("TBL_CUSTOM_VINDGROUP_COTIZACION_SECCIONES", ["ORDEN" => $registro_actual["ORDEN"]], ["ORDEN" => $registro_actual["ORDEN"] + 1]);
		$database->update("TBL_CUSTOM_VINDGROUP_COTIZACION_SECCIONES", ["ORDEN" => $registro_actual["ORDEN"] + 1], ["ID" => $registro_actual["ID"]]);
	}

	print_r(json_encode($registro_actual));
}, $entidad . "_mover_vindgroup_cotizacion_seccion");

// ================ PRIMERA INSERSION DE SECCION DE COTIZACION ================= 
$router->map('POST', "$entidad/insertar_primera_seccion/", function () {
	global $database, $INSTANCIA;
	$database->insert(
		"TBL_CUSTOM_VINDGROUP_COTIZACION_SECCIONES",
		[
			"ID_INSTANCIA" => $INSTANCIA,
			"ID_COTIZACION" => $_REQUEST["cotizacion"],
			"TIPO" => "texto",
			"VALUE" => "",
			"ORDEN" => 1,
		]
	);
	$response["last"] = $database->last();
	print_r(json_encode($response));
}, $entidad . "insertar_primera_seccion_");

// ================ DELETE SECCION DE COTIZACION ================= 
$router->map('DELETE', "$entidad/cotizacion/seccion/", function () {

	global $database, $INSTANCIA;

	$id_seccion	= 	$_REQUEST["seccion"];
	$response 	= 	array("response" => "success");

	$data = $database->update(
		"TBL_CUSTOM_VINDGROUP_COTIZACION_SECCIONES", // FROM
		["ACTIVO" => 0], // SET
		["AND" => ["ID_INSTANCIA" => $INSTANCIA, "ID" => $id_seccion]] //WHERE
	);

	$response["data"] = $data->errorInfo();
	print_r(json_encode($response));
}, $entidad . "_delete_articulo_seccion");

// ================ INSERTAR SECCION DE COTIZACION ================= 
$router->map('POST', "$entidad/cotizacion/seccion/", function () {
	global $database, $INSTANCIA;
	$registro_select = $database->get("TBL_CUSTOM_VINDGROUP_COTIZACION_SECCIONES", "*", ["ID" => $_REQUEST["seccion"]]);

	// Recorrer +1 el ORDEN de todos los registros posteriores al registro seleccionado
	$database->update(
		"TBL_CUSTOM_VINDGROUP_COTIZACION_SECCIONES",
		["ORDEN[+]" => 1],
		["ORDEN[>]" => $registro_select["ORDEN"],  "ID_COTIZACION" => $registro_select["ID_COTIZACION"]]
	);

	$database->insert(
		"TBL_CUSTOM_VINDGROUP_COTIZACION_SECCIONES",
		[
			"ID_INSTANCIA" => $INSTANCIA,
			"ID_COTIZACION" => $registro_select["ID_COTIZACION"],
			"TIPO" => $_REQUEST["tipo"],
			"VALUE" => "",
			"ORDEN" => $registro_select["ORDEN"] + 1,
		]
	);

	print_r(json_encode($registro_select));
}, $entidad . "_insert_blog_articulo_seccion");

// ================ UPDATE SECCION DE COTIZACION ================= 
$update_seccion_cotizacion_vnd = new UpdateDBOperation("TBL_CUSTOM_VINDGROUP_COTIZACION_SECCIONES",  ["VALUE"], "ID");
$router->map('PUT', "$entidad/cotizacion/seccion/", function () {
	global $update_seccion_cotizacion_vnd;
	$response = $update_seccion_cotizacion_vnd->execute();
	print_r(json_encode($response));
}, $entidad . "_update_seccion_cotizacion_vnd");

//======== GET WTG FOTOS CLASIFICADAS ========
$router->map('GET', "$entidad/filtro/clasificadas/", function () {
	global  $database;
	$tipo = $_REQUEST["tipo"];
	$situacion = $_REQUEST["situacion"];
	$response = ["response" => "success", "message" => "Datos obtenidos"];
	$where = ["ARCHIVADO" => 1, "SITUACION[!]" => NULL, "SITUACION[!]" => 'null'];
	if ($tipo != "" && $situacion != "") {
		$where = array_merge($where, ["TIPO_COMPONENTE" => $tipo, "SITUACION" => $situacion]);
	} else if ($tipo != "") {
		$where = array_merge($where, ["TIPO_COMPONENTE" => $tipo]);
	} else if ($situacion != "") {
		$where = array_merge($where, ["SITUACION" => $situacion]);
	}
	$fotos = $database->select("TBL_CUSTOM_VINDGROUP_FOTOS_WTGS", ["ID", "ID_PARQUE", "ARCHIVO"], $where);
	$response["fotos"] = $fotos;
	print_r(json_encode($response));
}, $entidad . "get_fotos_clasificadas");

// ================ GET ALL WTG FOTOS SIN CLASIFICAR================= 
$get_fotos_sin_clasificar = new GetDBOperation("TBL_CUSTOM_VINDGROUP_FOTOS_WTGS");
$get_fotos_sin_clasificar->columns = ["ID", "ID_PARQUE", "ARCHIVO"];
$get_fotos_sin_clasificar->where = ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 1, "SITUACION" => NULL];
$router->map('GET', "$entidad/wtg/fotos/sin_clasificar/", function () {
	global $database, $get_fotos_sin_clasificar;
	$response = $get_fotos_sin_clasificar->execute();
	$situaciones = $database->query("SELECT DISTINCT (SITUACION) FROM TBL_CUSTOM_VINDGROUP_FOTOS_WTGS WHERE SITUACION IS NOT NULL")->fetchAll();
	$response["situaciones"] = $situaciones;
	print_r(json_encode($response));
}, $entidad . "get_fotos_sin_clasificar");

// ===================== GET FILTRO TIPO COMPONENTE ===================
$router->map('GET', "$entidad/filtro/tipo/componente/", function () {
	global $database;
	$response = $database->query("SELECT DISTINCT (TIPO_COMPONENTE) FROM TBL_CUSTOM_VINDGROUP_FOTOS_WTGS WHERE TIPO_COMPONENTE IS NOT NULL AND TIPO_COMPONENTE !='null' AND ARCHIVADO=1")->fetchAll();
	print_r(json_encode($response));
}, $entidad . "get_tipo_componente_filtro");

// ===================== GET FILTRO SITUACION ===================
$router->map('GET', "$entidad/filtro/situacion/", function () {
	global $database;
	$response = $database->query("SELECT DISTINCT (SITUACION) FROM TBL_CUSTOM_VINDGROUP_FOTOS_WTGS WHERE SITUACION IS NOT NULL AND SITUACION !='null' AND ARCHIVADO=1")->fetchAll();
	print_r(json_encode($response));
}, $entidad . "get_situacion_filtro");

// ================ GET ALL WTG FOTOS CLASIFICADAS ================= 
$get_fotos_de_wtg_condition_clasificadas = new GetDBOperation("TBL_CUSTOM_VINDGROUP_FOTOS_WTGS");
$get_fotos_de_wtg_condition_clasificadas->columns = "*";
$get_fotos_de_wtg_condition_clasificadas->where = ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0, "ID_PROYECTO[!]" => null, "ID_PARQUE[!]" => null, "ID_AEROGENERADOR[!]" => null, "TIPO_COMPONENTE[!]" => null, "SITUACION[!]" => null, "DETALLE[!]" => null, "UBICACION_PALA[!]" => null];
$router->map('GET', "$entidad/wtg/fotos/condicion/calsificadas/", function () {
	global $database, $get_fotos_de_wtg_condition_clasificadas;
	$response = $get_fotos_de_wtg_condition_clasificadas->execute();
	print_r(json_encode($response));
}, $entidad . "_get_fotos_de_wtg_condition_clasificadas_");

// ================ GET ALL WTG FOTOS NO CLASIFICADAS ================= 
$get_fotos_de_wtg_condition_no_clasificadas = new GetDBOperation("TBL_CUSTOM_VINDGROUP_FOTOS_WTGS");
$get_fotos_de_wtg_condition_no_clasificadas->columns = "*";
$get_fotos_de_wtg_condition_no_clasificadas->where = ["AND" => ["OR" => ["ID_PROYECTO" => null, "ID_PARQUE" => null, "ID_AEROGENERADOR" => null, "TIPO_COMPONENTE" => null, "SITUACION" => null, "DETALLE" => null, "UBICACION_PALA" => null], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0]];
$router->map('GET', "$entidad/wtg/fotos/condicion/no/calsificadas/", function () {
	global $database, $get_fotos_de_wtg_condition_no_clasificadas;
	$response = $get_fotos_de_wtg_condition_no_clasificadas->execute();
	print_r(json_encode($response));
}, $entidad . "_get_fotos_de_wtg_condition_no_clasificadas_");

// ================== EDITAR DATOS FOTO_WTG =======================
$router->map('POST', "$entidad/wtg/fotos/datos/editar/", function () {
	global $database, $INSTANCIA;
	$json = file_get_contents("php://input");
	$datos = json_decode($json);

	$data = $database->update(
		"TBL_CUSTOM_VINDGROUP_FOTOS_WTGS", // FROM
		[
			"ID_PARQUE" => $datos->parque,
			"ID_PROYECTO" => $datos->proyecto,
			"ID_AEROGENERADOR" => $datos->aero,
			"TIPO_COMPONENTE" => $datos->componente,
			"DETALLE" => $datos->detalle,
			"SITUACION" => $datos->situacion,
			"TIPO_DAÑO" => $datos->daño,
			"UBICACION_PALA" => $datos->ubicacion,
			"CATEGORIA_DAÑO" => $datos->categoria,
			"RADIO" => $datos->radio,
			"RECOMENDACION_DAÑO" => $datos->recomendacion,
		],
		["AND" => ["ID_INSTANCIA" => $INSTANCIA, "ID" => $datos->foto]] //WHERE
	);

	$response = ["response" => "success", "message" => "Datos actualizados correctamente"];
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "No se actualizaron los datos", "error" => $database->error()[2]];
	}
	print_r(json_encode($response));
}, $entidad . "_editar_fotos_datos_wtg");

// ================== EDITAR DATOS DE FOTOS WTG POR LOTE =======================
$router->map('POST', "$entidad/editar_fotos_lote_wtg/", function () {
	global $database, $INSTANCIA;
	$json = file_get_contents("php://input");
	$datos = json_decode($json);

	$id_fotos = $datos->fotos;
	$id_parque = $datos->parque;
	$id_proyecto = $datos->proyecto;
	$id_aero = $datos->aero;
	$componente = $datos->componente;
	$detalle = $datos->detalle;
	$situacion = $datos->situacion;
	$daño = $datos->daño;
	$ubicacion = $datos->ubicacion;
	$categoria = $datos->categoria;
	$radio = $datos->radio;
	$recomendacion = $datos->recomendacion;

	foreach($id_fotos as $foto){
		$data = $database->update(
			"TBL_CUSTOM_VINDGROUP_FOTOS_WTGS", // FROM
			[
				"ID_PARQUE" => $id_parque,
				"ID_PROYECTO" => $id_proyecto,
				"ID_AEROGENERADOR" => $id_aero,
				"TIPO_COMPONENTE" => $componente,
				"DETALLE" => $detalle,
				"SITUACION" => $situacion,
				"TIPO_DAÑO" => $daño,
				"UBICACION_PALA" => $ubicacion,
				"CATEGORIA_DAÑO" => $categoria,
				"RADIO" => $radio,
				"RECOMENDACION_DAÑO" => $recomendacion,
			],
			["AND" => ["ID_INSTANCIA" => $INSTANCIA, "ID" => $foto]] //WHERE
		);
	}

	$response = ["response" => "success", "message" => "Datos actualizados correctamente"];
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "No se actualizaron los datos", "error" => $database->error()[2]];
	}
	print_r(json_encode($response));
}, $entidad . "_editar_fotos_lote_wtg");

// ============= GET PROYECTOS FILTRADO REQUISICION ===============

$router->map('GET', "$entidad/proyectos_filtrados/requisicion/", function () {
	global $database, $INSTANCIA;

	$response = $database->select("TBL_CUSTOM_VINDGROUP_PROYECTOS", ["ID", "NOMBRE"], ["STATUS" => "Activo", "ACTIVO" => 1]);

	print_r(json_encode($response));
}, $entidad . "_proyectos_filtrados_para_requisicion");

// =================== INSERT ORDEN COMPRA ===================	
$router->map('POST', "$entidad/insert_orden_compra/", function () {
	global $database;
	$response["response"] = "success";
	$json = file_get_contents("php://input");
	$ordenCompra = json_decode($json);
	//var_dump($cotizacion);
	$data = $database->insert(
		"TBL_CUSTOM_VINDGROUP_ORDENES_COMPRA",
		[
			"FOLIO" => $ordenCompra->FOLIO,
			"ID_PROVEEDOR" => $ordenCompra->ID_PROVEEDOR,
			"ID_COTIZACION" => $ordenCompra->ID_COTIZACION,
			"ID_REQUISICION" => $ordenCompra->ID_REQUISICION,
			"FECHA" => $ordenCompra->FECHA,
		]
	);
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "No se eliminaron registros", "error" => $database->error()[2]];
	}

	print_r(json_encode($response));
}, $entidad . "insert_orden_compra_");

// =================== UPDATE ORDEN COMPRA ===================	
$router->map('PUT', "$entidad/update_orden_compra/", function () {
	global $database;
	$response["response"] = "success";
	$json = file_get_contents("php://input");
	$ordenCompra = json_decode($json);
	//var_dump($cotizacion);
	$data = $database->update(
		"TBL_CUSTOM_VINDGROUP_ORDENES_COMPRA",
		[
			"FECHA" => $ordenCompra->FECHA,
		],
		[
			"ID" => $ordenCompra->ID
		]
	);
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "No se eliminaron registros", "error" => $database->error()[2]];
	}
	print_r(json_encode($response));
}, $entidad . "update_orden_compra_");

// ===================== OBTENER ORDENENES DE COMPRA ========================
$router->map('GET', "$entidad/obtener_ordenes_compra/", function () {
	global $database;
	$response["response"] = "success";
	$ordenesCompra = $database->query(
		"SELECT TBL_CUSTOM_VINDGROUP_ORDENES_COMPRA.ID,TBL_CUSTOM_VINDGROUP_ORDENES_COMPRA.FOLIO, TBL_CUSTOM_VINDGROUP_ORDENES_COMPRA.FECHA, TBL_CUSTOM_VINDGROUP_COTIZACIONES_REQUISICIONES_PROVEEDORES.RAZON_SOCIAL,
		TBL_CUSTOM_VINDGROUP_COTIZACIONES_REQUISICIONES_PROVEEDORES.RFC, TBL_CUSTOM_VINDGROUP_COTIZACIONES_REQUISICIONES_PROVEEDORES.TELEFONO, TBL_CUSTOM_VINDGROUP_COTIZACIONES_REQUISICIONES_PROVEEDORES.DOMICILIO
		, TBL_CUSTOM_VINDGROUP_COTIZACIONES_REQUISICIONES_PROVEEDORES.LOCALIDAD, TBL_CUSTOM_VINDGROUP_COTIZACIONES_REQUISICIONES_PROVEEDORES.COLONIA, TBL_CUSTOM_VINDGROUP_COTIZACIONES_REQUISICIONES_PROVEEDORES.ESTADO, TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.FOLIO
		, TBL_CUSTOM_VINDGROUP_COTIZACIONES_REQUISICIONES_PROVEEDORES.CP, TBL_CUSTOM_VINDGROUP_COTIZACIONES_REQUISICIONES_PROVEEDORES.PAIS
		FROM TBL_CUSTOM_VINDGROUP_ORDENES_COMPRA 
		INNER JOIN TBL_CUSTOM_VINDGROUP_COTIZACIONES_REQUISICIONES_PROVEEDORES ON TBL_CUSTOM_VINDGROUP_ORDENES_COMPRA.ID_PROVEEDOR = TBL_CUSTOM_VINDGROUP_COTIZACIONES_REQUISICIONES_PROVEEDORES.ID INNER JOIN TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES ON TBL_CUSTOM_VINDGROUP_ORDENES_COMPRA.ID_REQUISICION = TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES.ID
		WHERE TBL_CUSTOM_VINDGROUP_ORDENES_COMPRA.ACTIVO = 1 ORDER BY TBL_CUSTOM_VINDGROUP_ORDENES_COMPRA.FECHA DESC"
	)->fetchAll();
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "No se encontraron registros", "error" => $database->error()[2]];
	}
	$response["data"] = $ordenesCompra;
	print_r(json_encode($response));
}, $entidad . "obtener_ordenes_compra_");

// ===================== OBTENER ORDEN DE COMPRA ========================
$router->map('GET', "$entidad/obtener_orden_compra/", function () {
	global $database;
	$response["response"] = "success";
	$ordenCompra = $database->query(
		"SELECT TBL_CUSTOM_VINDGROUP_ORDENES_COMPRA.ID,TBL_CUSTOM_VINDGROUP_ORDENES_COMPRA.FOLIO,TBL_CUSTOM_VINDGROUP_ORDENES_COMPRA.ID_COTIZACION, TBL_CUSTOM_VINDGROUP_ORDENES_COMPRA.FECHA, TBL_CUSTOM_VINDGROUP_COTIZACIONES_REQUISICIONES_PROVEEDORES.RAZON_SOCIAL,
		TBL_CUSTOM_VINDGROUP_COTIZACIONES_REQUISICIONES_PROVEEDORES.RFC, TBL_CUSTOM_VINDGROUP_COTIZACIONES_REQUISICIONES_PROVEEDORES.TELEFONO, TBL_CUSTOM_VINDGROUP_COTIZACIONES_REQUISICIONES_PROVEEDORES.DOMICILIO
		, TBL_CUSTOM_VINDGROUP_COTIZACIONES_REQUISICIONES_PROVEEDORES.LOCALIDAD, TBL_CUSTOM_VINDGROUP_COTIZACIONES_REQUISICIONES_PROVEEDORES.COLONIA, TBL_CUSTOM_VINDGROUP_COTIZACIONES_REQUISICIONES_PROVEEDORES.ESTADO
		, TBL_CUSTOM_VINDGROUP_COTIZACIONES_REQUISICIONES_PROVEEDORES.CP, TBL_CUSTOM_VINDGROUP_COTIZACIONES_REQUISICIONES_PROVEEDORES.PAIS,TBL_CUSTOM_VINDGROUP_COTIZACIONES_REQUISICIONES.PRECIO
		FROM TBL_CUSTOM_VINDGROUP_ORDENES_COMPRA 
		INNER JOIN TBL_CUSTOM_VINDGROUP_COTIZACIONES_REQUISICIONES_PROVEEDORES ON TBL_CUSTOM_VINDGROUP_ORDENES_COMPRA.ID_PROVEEDOR = TBL_CUSTOM_VINDGROUP_COTIZACIONES_REQUISICIONES_PROVEEDORES.ID 
		INNER JOIN TBL_CUSTOM_VINDGROUP_COTIZACIONES_REQUISICIONES ON TBL_CUSTOM_VINDGROUP_ORDENES_COMPRA.ID_COTIZACION = TBL_CUSTOM_VINDGROUP_COTIZACIONES_REQUISICIONES.ID
		WHERE TBL_CUSTOM_VINDGROUP_ORDENES_COMPRA.ACTIVO = 1 AND TBL_CUSTOM_VINDGROUP_ORDENES_COMPRA.ID = :idOrden",
		[
			":idOrden" => $_REQUEST["id"]
		]
	)->fetchAll();
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "No se encontraron registros", "error" => $database->error()[2]];
	}
	$items = $database->select(
		"TBL_CUSTOM_VINDGROUP_COMPRAS_COTIZACIONES_ITEMS",
		["[><]TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES_ITEMS" => ["ID_ITEM" => "ID"]],
		["ID_ITEM", "CANTIDAD", "UNIDAD", "DESCRIPCION", "TBL_CUSTOM_VINDGROUP_COMPRAS_COTIZACIONES_ITEMS.PRECIO_UNITARIO"],
		["ID_COTIZACION" => $ordenCompra[0]["ID_COTIZACION"]]
	);
	// var_dump($items);
	$ordenCompra[0]["ITEMS"] = $items;
	$response["data"] = $ordenCompra;
	print_r(json_encode($response));
}, $entidad . "obtener_orden_compra_");

// =================== DELETE COTIZACION REQUISICION =================== 
$router->map('PUT', "$entidad/delete_orden_compra/", function () {
	global $database;
	$idOrden = $_REQUEST["id"];
	$response["response"] = "success";
	$data = $database->update(
		"TBL_CUSTOM_VINDGROUP_ORDENES_COMPRA",
		[
			"ACTIVO" => 0
		],
		["ID" => $idOrden] //WHERE
	);
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "No se eliminaron registros", "error" => $database->error()[2]];
	}
	print_r(json_encode($response));
}, $entidad . "delete_orden_compra_");

// ============================= MAPEO PROYECTOS DIAS TECNICOS =================================
$router->map('GET', "$entidad/mapeo_proyectos_dias_tecnicos/", function () {
	global $database, $USUARIO;
	$proyectos = $database->select("TBL_CUSTOM_VINDGROUP_PROYECTOS", ["ID"], ["ACTIVO" => 1]);
	foreach ($proyectos as $key => $proy) {
		$tecnicos = $database->select("TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS", ["ID_TECNICO"], ["ID_PROYECTO" => $proy["ID"]]);
		$fecha = $database->query(
			"SELECT DISTINCT(FECHA) FROM TBL_CUSTOM_VINDGROUP_ACTIVIDADES_DIARIAS_BITACORA WHERE (HORA_INICIO != NULL OR HORA_INICIO != '00:00:00') AND (HORA_FIN != NULL OR HORA_FIN != '00:00:00') AND ID_PROYECTO = :proyecto",
			[
				":proyecto" => $proy["ID"]
			]
		)->fetchAll();
		foreach ($tecnicos as $key1 => $tec) {
			foreach ($fecha as $key2 => $fec) {
				$database->insert(
					"TBL_CUSTOM_VIND-PROYECTO_DIAS_TECNICOS",
					[
						"ID_PROYECTO" => $proy["ID"],
						"ID_TECNICO" => $tec["ID_TECNICO"],
						"FECHA" => $fec["FECHA"],
						"USUARIO_CREACION" => $USUARIO,
						"USUARIO_ACTUALIZACION" => $USUARIO
					]
				);
				if ($database->error()[1] > 0) {
					$response = ["response" => "error", "message" => "No se registraron los datos", "error" => $database->error()[2]];
				}
			}
		}
	}
	$response["proyectos"] = $proyectos;
	$response["response"] = "success";
	print_r(json_encode($response));
}, $entidad . "_mapeo_proyectos_dias_tecnicos_");

// ============= GET NUEVO FOLIO PARA REQUISION ===============

$router->map('GET', "$entidad/nuevo_folio_requision/", function () {
	global $database, $INSTANCIA;

	$response = $database->select("TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES", ["ID", "FOLIO"], ["ACTIVO" => 1]);

	print_r(json_encode($response));
}, $entidad . "_nuevo_folio_requision");

// ============= GET EMPRESAS GRUPO SALVACON ===============

$router->map('GET', "$entidad/empresas_salvacon/", function () {
	global $database, $INSTANCIA;

	$response = $database->select("TBL_CUSTOM_VINDGROUP_EMPRESAS", ["NOMBRE", "ID"], ["ACTIVO" => 1]);

	print_r(json_encode($response));
}, $entidad . "_empresas_salvacon");
// =================== BUSCAR ID RESPUESTA ===================
$router->map('GET', "$entidad/id_respuesta_checklist/", function () {
	global $database, $INSTANCIA, $USUARIO;
	$id_bd = $database->get("TBL_CUSTOM_VINDGROUP_RES_AEROGENERADORES_EVIDENCIAS", ["ID"], ["EVIDENCIA" => $_REQUEST["evidencia"], "ID_RESPUESTA_AEROGENERADOR" => $_REQUEST["id_respuesta"], "ARCHIVADO" => 0]);
	$borrar_imagen = $database->update("TBL_CUSTOM_VINDGROUP_RES_AEROGENERADORES_EVIDENCIAS", ["ARCHIVADO" => 1], ["ID" => $id_bd["ID"]]);
	$response["borrado"] = $borrar_imagen;
	$response["id"] = $id_bd["ID"];
	print_r(json_encode($response));
}, $entidad . "_id_respuesta_checklist");

// =========== INSERTAR EVIDENCIA CHECKLIST ========================
$router->map('POST', "$entidad/insertar_evidencia_checklist/", function () {
	global $database, $INSTANCIA;
	$evidencia = $database->insert("TBL_CUSTOM_VINDGROUP_RES_AEROGENERADORES_EVIDENCIAS", ["ID_INSTANCIA" => $INSTANCIA, "ID_RESPUESTA_AEROGENERADOR" => $_REQUEST["id"], "EVIDENCIA" => $_REQUEST["evidencia"]]);
	$response["last"] = $database->last();
	print_r(json_encode($response));
}, $entidad . "_insertar_evidencia_checklist");

// ============= GET SECCIONES EDITABLES ===============
$router->map('GET', "$entidad/secciones_editables/", function () {
	global $database, $INSTANCIA;

	$id_cotizacion = $_REQUEST["id_cotizacion"];
	// obtener los grupos de secciones de cotizacion
	$grupos = $database->select("TBL_CUSTOM_VINDGROUP_COTIZACION_SECCIONES_PAG", [ "ID","GRUPO"], [ "ID_COTIZACION" => $id_cotizacion, "ACTIVO" => 1, "ORDER" => ["ORDEN" => "ASC"]]);
	//Agregar un orden a cada grupo
	foreach ($grupos as $key => $value) {
		$grupos[$key]["ORDEN"] = $key + 1;
	}
	// obtener secciones de cotizacion dependiendo del ID de grupo
	foreach ($grupos as $key => $value) {
		$secciones = $database->select("TBL_CUSTOM_VINDGROUP_COTIZACION_SECCIONES",
		"*",
		["ID_INSTANCIA"=> $INSTANCIA,"ID_COTIZACION_PAG" => $value["ID"] ,"TIPO[!]" =>"TABLA_FI", "ACTIVO" => 1, "ORDER" => ["ORDEN" => "ASC", "ORDEN_GRUPO" => "ASC"]]);
		// modificar el tipo tabla y agruparlos
		foreach ($secciones as $key1 => $value1) {
			//Acomodar las tablas por el tipo TABLA_EN y las filas en TABLA_FI
			if ($value1["TIPO"] == "TABLA_EN") {
				$secciones[$key1]["TABLAS"]["TABLA_EN"] = $value1["VALUE"];
				$tablas_filas = $database->select("TBL_CUSTOM_VINDGROUP_COTIZACION_SECCIONES", "*", ["ID_INSTANCIA" => $INSTANCIA, "ID_COTIZACION_PAG" => $value["ID"], "TIPO" => "TABLA_FI", "ACTIVO" => 1, "GRUPO" => $value1["GRUPO"], "ORDEN_GRUPO" => $value1["ORDEN_GRUPO"]]);
				$secciones[$key1]["TABLAS"]["TABLA_FI"] = $tablas_filas;
			}
		}
		$grupos[$key]["SECCIONES"] = $secciones;
	}
	// retornar grupos con secciones

	$response["response"] = "success";
	$response["data"] = $grupos;

	print_r(json_encode($response));
}, $entidad . "GET_secciones_editables");

// ============= PUT ===============
$router->map('PUT', "$entidad/secciones_editables/", function () {
	global $database, $INSTANCIA;
	$json = file_get_contents("php://input");
	$secciones = json_decode($json);
	$response["response"] = "success";
	foreach ($secciones as $key => $value) {
		foreach ($value->SECCIONES as $key1 => $value1) {
			$database->update(
				"TBL_CUSTOM_VINDGROUP_COTIZACION_SECCIONES",
				[
					"VALUE" => $value1->VALUE
				],
				[
					"ID" => $value1->ID
				]
			);
			if ($database->error()[1] > 0) {
				$response = ["response" => "error", "message" => "No se registraron los datos", "error" => $database->error()[2]];
			}
			if ($value1->TIPO == "TABLA_EN") {
				foreach ($value1->TABLAS->TABLA_FI as $key2 => $value2) {
					//Verificar si tienen id 
					if ($value2->ID == "") {
						//Si no tienen id, insertar
						$database->insert(
							"TBL_CUSTOM_VINDGROUP_COTIZACION_SECCIONES",
							[
								"ID_INSTANCIA" => $INSTANCIA,
								"ID_COTIZACION" =>  $value2->ID_COTIZACION,
								"ID_COTIZACION_PAG" =>  $value2->ID_COTIZACION_PAG,
								"KEY" =>  $value2->KEY,
								"GRUPO" =>  $value2->GRUPO,
								"ORDEN_GRUPO" =>  $value2->ORDEN_GRUPO,
								"ORDEN" =>  $value2->ORDEN,
								"TIPO" => "TABLA_FI",
								"VALUE" => $value2->VALUE,
								"ACTIVO" => 1
							]
						);
						if ($database->error()[1] > 0) {
							$response = ["response" => "error", "message" => "No se registraron los datos", "error" => $database->error()[2]];
						}
					} else {
						//Si tienen id, actualizar
						$database->update(
							"TBL_CUSTOM_VINDGROUP_COTIZACION_SECCIONES",
							[
								"VALUE" => $value2->VALUE, "ACTIVO" => $value2->ACTIVO
							],
							[
								"ID" => $value2->ID
							]
						);
						if ($database->error()[1] > 0) {
							$response = ["response" => "error", "message" => "No se registraron los datos", "error" => $database->error()[2]];
						}
					}
					if ($database->error()[1] > 0) {
						$response = ["response" => "error", "message" => "No se registraron los datos", "error" => $database->error()[2]];
					}
				}
			}
		}
	}
	/// $database->update(
	///	"TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION",
	///	[
	///		"STATUS_EMAIL" => 0,
	///	],
	///	["ID" => $value2->ID_COTIZACION, "ID_INSTANCIA" => $INSTANCIA]
	///);
	print_r(json_encode($response));
}, $entidad . "PUT_secciones_editables");

// ========================= GUARDAR ARCHIVOS COTIZACIONES =============================
$router->map('POST', "$entidad/insert_archivos_cotizacion/", function () {
	global $database, $INSTANCIA;
	$archivo = $_REQUEST["archivo"];
	$idcot = $_REQUEST["id"];
	$nombre = $_REQUEST["nombre"];
	$database->insert(
		"TBL_CUSTOM_VINDGROUP_COTIZACIONES_REQUISICIONES_ARCHIVOS",
		[
			"ID_COTIZACION" => $idcot,
			"ID_INSTANCIA" => $INSTANCIA,
			"ARCHIVO" => $archivo,
			"ARCHIVADO" => 0,
			"NOMBRE_ARCHIVO" => $nombre
		]
	);
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "No se insertaron registro(s)", "error" => $database->error()[2]];
	}
	$response["last"] = $database->last();
	print_r(json_encode($response));
}, $entidad . "_insert_archivos_cotizacion");

// ============= GET EMPRESAS GRUPO SALVACON ===============

$router->map('GET', "$entidad/archivos_cotizaciones/", function () {
	global $database, $INSTANCIA;

	$response = $database->select("TBL_CUSTOM_VINDGROUP_COTIZACIONES_REQUISICIONES_ARCHIVOS", ["ARCHIVO", "NOMBRE_ARCHIVO"], ["ARCHIVADO" => 0, "ID_INSTANCIA" => $INSTANCIA, "ID_COTIZACION" => $_REQUEST["idcot"]]);


	print_r(json_encode($response));
}, $entidad . "_archivos_cotizaciones");

// ============= GET JEFA VIRIDIANA ===============

$router->map('GET', "$entidad/jefa_viridiana/", function () {
	global $database, $INSTANCIA;

	$response["JEFA"] = $database->select("TBL_CUSTOM_VINDGROUP_RH_COLABORADORES", ["ID", "ID_PUESTO", "ID_EMPLEADO_VND", "EMAIL_EMPRESARIAL", "JEFA" => Medoo\Medoo::raw("concat(<NOMBRE>, ' ', <APELLIDO_PATERNO>, ' ',<APELLIDO_MATERNO>)")], ["ACTIVO" => 1, "NOMBRE" => "VIRIDIANA", "APELLIDO_PATERNO" => "CASTILLO"]);
	$response["SUPERVISOR"] = $database->select("TBL_CUSTOM_VINDGROUP_RH_COLABORADORES", ["ID", "ID_PUESTO", "ID_EMPLEADO_VND", "JEFA" => Medoo\Medoo::raw("concat(<NOMBRE>, ' ', <APELLIDO_PATERNO>, ' ',<APELLIDO_MATERNO>)")], ["ACTIVO" => 1, "ID_PUESTO" => 36]);


	print_r(json_encode($response));
}, $entidad . "_jefa_viridiana");

// ============= GET COLABORADORES BY EMPRESA ===============

$router->map('GET', "$entidad/colaboradores_by_empresa/", function () {
	global $database, $INSTANCIA;

	$response = $database->select("TBL_CUSTOM_VINDGROUP_RH_COLABORADORES", ["[><]TBL_CUSTOM_VINDGROUP_RH_PUESTOS" => ["ID_PUESTO" => "ID"]], ["TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.ID", "TBL_CUSTOM_VINDGROUP_RH_PUESTOS.PUESTO", "JEFE" => Medoo\Medoo::raw("concat(<NOMBRE>, ' ', <APELLIDO_PATERNO>, ' ',<APELLIDO_MATERNO>)"), "DEPARTAMENTO", "TBL_CUSTOM_VINDGROUP_RH_PUESTOS.EMPRESA", "EMAIL_EMPRESARIAL"]);
	// $response["num_colaboradores"] = count($response);

	print_r(json_encode($response));
}, $entidad . "_colaboradores_by_empresa");

// ============= POST AGREGAR COTIZACION ===============
$router->map('PUT', "$entidad/nueva_cotizacion/", function () {
	global $database, $INSTANCIA, $USUARIO;
	$json = file_get_contents('php://input');
	$obj = json_decode($json);
	//OBTENER EL NOMBRE DE LA EMPRESA
	$empresa = $database->get("TBL_CUSTOM_VINDGROUP_EMPRESAS", "NOMBRE", ["ID" => $obj->id_empresa]);
	//INSERTAR COTIZACION
	$database->insert("TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION", [
			"ID_INSTANCIA" => $INSTANCIA,
			"ID_CLIENTE" => $obj->id_cliente,
			"ID_SERVICIO" => $obj->id_servicio,
			"ID_PARQUE" => $obj->id_parque,
			"ID_ENCARGADO" => $obj->id_encargado,
			"ID_SOLICITANTE" => $obj->id_solicitante,
			"CODIGO" => $obj->codigo,
			"NOMBRE" => $obj->nombre,
			"STATUS" => $obj->etapa,
			"FECHA_INICIO" => $obj->fecha_inicio,
			"FECHA_FIN" => $obj->fecha_fin,
			"NOMBRE_DEL_CONTACTO" => $obj->nombre_solicitante,
			"NUMERO_DEL_CONTACTO" => $obj->telefono_solicitante,
			"CORREO_DEL_CONTACTO" => $obj->correo_solicitante,
			"ID_EMPRESA" => $obj->id_empresa,
			"TEXTO_NOMBRE_REDACTOR" => $obj->nombre_redactor,
			"TEXTO_PUESTO_REDACTOR" => $obj->puesto_redactor,
			"CURRENCY" => $obj->moneda,
			"WTGS" => $obj->wtg,
			"USUARIO_CREACION" => $USUARIO,
]);
	//OBTENER ID DE LA COTIZACION
	$id_cotizacion = $database->id();
	//OBTENER LAS SECCIONES DE TBL_CUSTOM_VINDGROUP_KARDEX_COTIZACION_SECCIONES

	$secciones_pag = $database->select("TBL_CUSTOM_VINDGROUP_KARDEX_COTIZACION_PAG",
	"*",
	[
		"EMPRESA"=> $empresa,
		"ID_INSTANCIA"=> $INSTANCIA ,
		"ACTIVO" => 1, 
		"ORDER" => ["ORDEN" => "ASC"]
		
	]);
	//Agregar a cada seccion_pag las secciones
	foreach ($secciones_pag as $key => $value) {
		$secciones = $database->select("TBL_CUSTOM_VINDGROUP_KARDEX_COTIZACION_SECCIONES",
		"*",
		[
			"ID_COTIZACION_PAG"=> $value["ID"] ,
			"ACTIVO" => 1, 
			"ORDER" => ["ORDEN" => "ASC"]
		]);
		$secciones_pag[$key]["SECCIONES"] = $secciones;
	}
	// INSERTAR LAS SECCIONES EN LA TABLA DE TBL_CUSTOM_VINDGROUP_COTIZACION_SECCIONES_PAG
	foreach ($secciones_pag as $key => $value) {
		$database->insert("TBL_CUSTOM_VINDGROUP_COTIZACION_SECCIONES_PAG", [
			"ID_COTIZACION" => $id_cotizacion,
			"GRUPO" => $value["GRUPO"],
			"ORDEN" => $value["ORDEN"],
			"USUARIO_CREACION" => $USUARIO
		]);
		$id_cotizacion_pag = $database->id();
		//INSERTAR LAS SECCIONES EN LA TABLA DE COTIZACIONES
		foreach ($value["SECCIONES"] as $key1 => $value1) {
			$database->insert("TBL_CUSTOM_VINDGROUP_COTIZACION_SECCIONES", [
				"ID_COTIZACION" => $id_cotizacion,
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_COTIZACION_PAG" => $id_cotizacion_pag,
				"TIPO" => $value1["TIPO"],
				"KEY" => $value1["KEY"],
				"VALUE" => $value1["VALUE"],
				"GRUPO" => $value1["GRUPO"],
				"ORDEN_GRUPO" => $value1["ORDEN_GRUPO"],
				"ORDEN" => $value1["ORDEN"],
				"TAMAÑO" => $value1["TAMAÑO"],
				"USUARIO_CREACION" => $USUARIO
			]);
		}
	}
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "No se registraron los datos", "error" => $database->error()[2]];
		$response["last"] = $database->last();
	} else {
		$response = ["response" => "success", "message" => "Se registraron los datos correctamente"];
	}
	$response["data"] = $response;
	print_r(json_encode($response));
}, $entidad . "_post_agregar_cotizaciones");

// ============= GET OBTENER EMPRESAS ===============
$router->map('GET', "$entidad/empresas/", function () {
	global $database, $INSTANCIA;
	$response["data"] = $database->select("TBL_CUSTOM_VINDGROUP_EMPRESAS", ["ID", "NOMBRE"]);
	$response = ["response" => "success", "message" => "Se obtuvieron los datos correctamente", "data" => $response["data"]];
	//verificar que no haya error
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "No se obtuvieron los datos", "error" => $database->error()[2]];
		$response["last"] = $database->last();
	}
	print_r(json_encode($response));
}, $entidad . "_get_empresas");

// ============= PUT AGREGAR ENCARGADO ===============
$router->map('PUT', "$entidad/encargados_insert/", function () {
	global $database, $INSTANCIA;
	$json = file_get_contents('php://input');
	$obj = json_decode($json);
	//INSERTAR ENCARGADO
	$database->insert("TBL_CUSTOM_VINDGROUP_ENCARGADOS", [
		"ID_INSTANCIA" => $INSTANCIA,
		"ID_CLIENTE"=> $obj->id_cliente,
		"NOMBRE" => $obj->nombre,
		"PUESTO" => $obj->puesto,
		"TELEFONO" => $obj->telefono,
		"EMAIL" => $obj->correo,
	]);
	$response = ["response" => "success", "message" => "Se registraron los datos correctamente"];

	print_r(json_encode($response));
}, $entidad . "_put_encargados_insert");


// ============= GET SECCIONES AGRUPADAS ===============
$get_secciones_agrupadas_vnd = new GetDBOperation("TBL_CUSTOM_VINDGROUP_COTIZACION_SECCIONES");
$get_secciones_agrupadas_vnd->columns = ["ID", "TIPO", "KEY", "VALUE", "GRUPO", "ORDEN"];
$get_secciones_agrupadas_vnd->where = [
	"AND" => ["ID_INSTANCIA" => $INSTANCIA, "ID_COTIZACION" => $_REQUEST["cotizacion"], "ACTIVO" => 1],
	"ORDER" => "ORDEN"
];
$router->map('GET', "$entidad/secciones_agrupadas/", function () {
	global $get_secciones_agrupadas_vnd, $database, $INSTANCIA;
	$response = $get_secciones_agrupadas_vnd->execute();
	print_r(json_encode($response));
}, $entidad . "get_secciones_agrupadas");

// $get_secciones_de_cotizacion_vnd = new GetDBOperation("TBL_CUSTOM_VINDGROUP_COTIZACION_SECCIONES");
// $get_secciones_de_cotizacion_vnd->columns = ["ID", "TIPO", "VALUE", "GRUPO", "ORDEN"];
// $get_secciones_de_cotizacion_vnd->where = [
// 	"AND" => ["ID_INSTANCIA" => $INSTANCIA, "ID_COTIZACION" => $_REQUEST["cotizacion"], "ACTIVO" => 1],
// 	"ORDER" => "ORDEN"
// ];
// $router->map('GET', "$entidad/cotizacion/secciones/", function () {
// 	global $get_secciones_de_cotizacion_vnd, $database, $INSTANCIA;
// 	$response = $get_secciones_de_cotizacion_vnd->execute();
// 	print_r(json_encode($response));
// }, $entidad . "get_secciones_de_cotizacion");

// ============= GET ENVIO DE CORREO ===============
$router->map('GET', "$entidad/enviar_correo/", function(){
	global $email, $mailjet, $mailjet_resources, $global_clevercloudpath, $database, $email_result,$INSTANCIA;
		$id_cotizacion = $_REQUEST["id_cotizacion"];
		// comprobar si existe la cotizacion
		$cotizacion = $database->get("TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION",[
			"[><]TBL_CUSTOM_VINDGROUP_EMPRESAS" => ["ID_EMPRESA" => "ID"],
			"[><]TBL_CUSTOM_VINDGROUP_CLIENTES_USUARIOS" => ["ID_SOLICITANTE" => "ID"],
		],[
			"TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.ID",
			"TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.NOMBRE",
			"TBL_CUSTOM_VINDGROUP_EMPRESAS.NOMBRE(nombre_empresa)",
			"TBL_CUSTOM_VINDGROUP_EMPRESAS.LOGO(logo_empresa)",
			"TBL_CUSTOM_VINDGROUP_CLIENTES_USUARIOS.NOMBRE(nombre_solicitante)",
			"TBL_CUSTOM_VINDGROUP_CLIENTES_USUARIOS.APELLIDOS(apellido_solicitante)",
			"TBL_CUSTOM_VINDGROUP_CLIENTES_USUARIOS.EMAIL(email_solicitante)",
		],
		[
			"TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.ID" => $id_cotizacion,
			"TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.ID_INSTANCIA" => $INSTANCIA
		]);
		$last = $database->last();
		 
		
		$database->update("TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION", [
			"STATUS_EMAIL" => 1
		],[
			"ID" => $id_cotizacion,
			"ID_INSTANCIA" => $INSTANCIA
		]);
		$email = $cotizacion["email_solicitante"];
		// quitar espacios de nombre de empresa
		$nombre_empresa = str_replace(" ", "", $cotizacion["nombre_empresa"]);
		$key= ["NotifCotiza".$nombre_empresa, "AccessLoginLink"];
		// obtener el id template de mailjet
		$template = $database->select("TBL_SUPERADMIN_INSTANCIA_CONFIG",[
			"KEY",
			"VALUE"
		],
		[
			"OR" => [
				"KEY" => $key,
			],
			"ID_INSTANCIA" => $INSTANCIA
		]);
		$Id_template = 0;
		$id_link = "";
		// obtener el id del template de mailjet
		foreach ($template as $key => $value) {
			if($value["KEY"] == "NotifCotiza".$nombre_empresa){
				$Id_template = intval($value["VALUE"]);
			}
			if($value["KEY"] == "AccessLoginLink"){
				$id_link = $value["VALUE"];
			}
		}

		$additional_variables = [
			"nombre" => $cotizacion["nombre_solicitante"]." ".$cotizacion["apellido_solicitante"],
			"email" => $cotizacion["email_solicitante"],
			"contraseña" => "clever",
			"link" => $id_link
		];
			$body = [
				'Messages' => [
				[
					'From' => [
					'Email' =>'no-responder@clevercloudapp.com',
					'Name' => $cotizacion["nombre_empresa"]
					],
					'To' => [
					[
						'Email' => $email,
						'Name' => 'Usuario'
					]
					],
					'TemplateID' => $Id_template,
					'Subject' => 'Cotización enviada',
					'CustomID' => "AppGettingStartedTest",
					'Variables' => $additional_variables,
					'TemplateLanguage'=> true,
					
					//'TextPart' => 'Buen día se envían las cotizaciones del proyecto',
					//'HTMLPart' => '<a>Fecha límite: $fecha_limite</a><br/><a>$mensaje</a>'	        
				]
				]
			];		
			$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
			$mail_response = $email_result->getData();
			$response["email"] = $cotizacion["email_solicitante"];
			$response["last"] = $last;
		$response["response"] = "success";
		$response["message"] = "Correo enviado";
		$response["mailjet"] = $mail_response;
		print_r(json_encode($response)); 

}, $entidad."_get_enviar_correo");

// ================ INSERT COMENTARIO =================
$router->map('POST',"$entidad/cotizacion/comentario/", function() {
    global $database, $USUARIO, $INSTANCIA;
    $json = file_get_contents('php://input');
	$obj = json_decode($json);
	// OBTENER NOMBRE DE USUARIO
	$usuario = $database->get("TBL_SUPERADMIN_USUARIOS", "NOMBRE", ["ID" => $USUARIO]);
    $database->insert("TBL_CUSTOM_VINDGROUP_COTIZACION_COMENTARIOS", [
        "ID_COTIZACION" => $obj->ID_COTIZACION,
        "COMENTARIO" => $obj->COMENTARIO,
        "USUARIO" => $usuario,
    ]);
    $response = ["response" => "success", "message" => "Dato(s) Insertado(s)"];
    print_r(json_encode($response));
}, $entidad."_insert_comentario");


// ============== INSERT PROVEEDOR SALVACON =================
$router->map('POST', "$entidad/insert_nuevo_proveedor/", function () {
	global $database, $INSTANCIA, $USUARIO;
	$json = file_get_contents('php://input');
	$proveedor = json_decode($json);

	$nuevoproveedor = $database->insert("TBL_CUSTOM_VINDGROUP_COTIZACIONES_REQUISICIONES_PROVEEDORES", [
		"ID_INSTANCIA" => $INSTANCIA,
		"RAZON_SOCIAL" => $proveedor->RAZON_SOCIAL,
		"RFC" => $proveedor->RFC,
		"ORIGEN" => $proveedor->ORIGEN,
		"TIPO_PROVEEDOR" => $proveedor->TIPO,
		"TELEFONO" => $proveedor->TELEFONO,
		"EMAIL" => $proveedor->EMAIL,
		"CONTACTO" => $proveedor->CONTACTO,
		"CREDITO" => $proveedor->CREDITO,
		"DIAS_CREDITO" => $proveedor->DIAS_CREDITO,
		"CATEGORIZACION_COMPRA" => $proveedor->CATEGORIA,
		"DESCRIPCION_COMPRA" => $proveedor->DESCRIPCION,
		"MARCAS" => $proveedor->MARCAS
	]);
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "No se obtuvieron los datos", "error" => $database->error()[2]];
		$response["last"] = $database->last();
	} else {
		$response = ["response" => "success", "message" => "Se obtuvieron los datos correctamente", "data" => $response["data"]];
	}

	// $response = $nuevoproveedor;
	print_r(json_encode($response));
}, $entidad . "insert_nuevo_proveedor");

// =================== OBTENER IMAGEN EMPRESA =========================
$router->map("GET", "$entidad/obtener_imagen_empresa__by_id/", function () {
	global $database;
	$response = ["response" => "success"];
	$imagen = $database->get("TBL_CUSTOM_VINDGROUP_EMPRESAS", ["LOGO"], ["ID" => $_REQUEST["id"]]);
	$especialista = $database->get("TBL_CUSTOM_VINDGROUP_RH_COLABORADORES", ["[><]TBL_CUSTOM_VINDGROUP_RH_PUESTOS" => ["ID_PUESTO" => "ID"]], "*", ["TBL_CUSTOM_VINDGROUP_RH_PUESTOS.PUESTO" => "ESPECIALISTA DE COMPRAS", "TBL_CUSTOM_VINDGROUP_RH_PUESTOS.EMPRESA" => $_REQUEST["empresa"]]);
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "No se encontraron registro(s)", "error" => $database->error()[2]];
	}
	$response["last"] = $database->last();
	$response["especialista"] = $especialista;
	$response["data"] = $imagen;
	print_r(json_encode($response));
}, $entidad . "obtener_imagen_empresa_by_id");

// =================== OBTENER ENCARGADO POR CLIENTE =========================
$router->map("GET", "$entidad/obtener_encargado_by_cliente/", function () {
	global $database;
	$response = ["response" => "success"];
	$encargados = $database->select("TBL_CUSTOM_VINDGROUP_ENCARGADOS", "*", ["ID_CLIENTE" => $_REQUEST["id"]]);
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "No se encontraron registro(s)", "error" => $database->error()[2]];
	}
	$response["last"] = $database->last();
	$response["data"] = $encargados;
	print_r(json_encode($response));
}, $entidad . "obtener_encargado_by_cliente");

// =================== OBTENER IFNORMACION DEL USUARIO =========================
$router->map("GET", "$entidad/get/usuario/", function () {
	global $database, $USUARIO;
	$response = ["response" => "success"];
	$usuario = $database->get("TBL_SUPERADMIN_USUARIOS", "*", ["ID" => $USUARIO]);
	$info_usuario = $database->get("TBL_CUSTOM_VINDGROUP_RH_COLABORADORES", 
	["[><]TBL_CUSTOM_VINDGROUP_RH_PUESTOS" => ["ID_PUESTO" => "ID"]],
	 [
		"TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.ID",
		"TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.ID_PUESTO",
		"TBL_CUSTOM_VINDGROUP_RH_PUESTOS.PUESTO",
		"TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.NOMBRE",
		"TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.APELLIDO_PATERNO",
		"TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.APELLIDO_MATERNO",
		"TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.EMAIL_EMPRESARIAL",
		"TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.TELEFONO_EMPRESA",
		"TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.TELEFONO_PERSONAL",
	 ], 
	 ["TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.EMAIL_EMPRESARIAL" => $usuario["EMAIL"]]);
	$response["last"] = $database->last();
	$response["data"] = $info_usuario;
	print_r(json_encode($response));
}, $entidad . "obtener_usuario_by_id");


// ================ UPDATE ITEM COMPRAS =================
$router->map('POST',"$entidad/compras/update_item/", function() {
    global $database, $USUARIO, $INSTANCIA;
	$json = file_get_contents('php://input');
	$itemReq = json_decode($json);	
	$item = $database->update("TBL_CUSTOM_VINDGROUP_COMPRAS_REQUISIONES_ITEMS",["NUEVO" => $itemReq->NUEVO, "RUBRO_GASTO" => $itemReq->RUBRO],["ID" => $itemReq->ID]);
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "No se encontraron registro(s)", "error" => $database->error()[2]];
	}
    $response = ["response" => "success", "message" => "Dato(s) Insertado(s)"];
	$response["last"] = $database->last();
    print_r(json_encode($response));
}, $entidad."_update_item");

// =================== GET ALL CHECKLIST BY WTG CON EVIDENCIAS BORRADAS=================== 
$router->map('GET', "$entidad/checklist_wtg_con_evidencias_borradas/", function () {
	global $database, $INSTANCIA;
	$response = [];
	$data = [];
	$where = ["TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.ACTIVO" => 1, "TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.ARCHIVADO" => 0, "ID_AEROGENERADOR" => $_REQUEST["wtg"], "ORDER" => "ORDEN"];

	if ($_REQUEST["filtro"] == "todos") {
		$where_filtro = "";
	}
	if ($_REQUEST["filtro"] == "contestadas") {
		$where_filtro = ["TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES.RESPUESTA[!]" => "", "TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES.RESPUESTA[!]" => null];
		$where = array_merge($where, $where_filtro);
	}
	if ($_REQUEST["filtro"] == "faltantes") {
		$where_filtro = ["TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES.ID" => null];
		$where = array_merge($where, $where_filtro);
	}
	if ($_REQUEST["filtro"] == "evidencia") {
		$where_filtro = "";
	}

	$columns = ["TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES.ID (ID_RES)", "TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES.ID (ID_PREG)", "TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.PREGUNTA", "TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES.RESPUESTA", "TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES.COMENTARIOS", "TBL_CUSTOM_VINDGROUP_PARTES.NOMBRE (PARTE)", "TBL_CUSTOM_VINDGROUP_PARTES.ID (ID_PARTE)", "TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.ID(ID_PRE)[Int]", "TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.APROBADA_VND[Int]", "TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.COMENTARIOS_PARA_TECNICO", "TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.APROBADA_CLIENTE[Int]", "TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.COMENTARIOS_DE_CLIENTE"];
	$join = ["[>]TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES" => ["ID" => "ID_PREGUNTA"], "[>]TBL_CUSTOM_VINDGROUP_PARTES" => ["TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES.ID_PARTE" => "ID"]];

	$checklist = $database->select("TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES", $join, $columns, $where);
	foreach ($checklist as $key => $value) {
		$evidencias = $database->select("TBL_CUSTOM_VINDGROUP_RES_AEROGENERADORES_EVIDENCIAS", ["EVIDENCIA"], [
			"ID_RESPUESTA_AEROGENERADOR" => $value["ID_RES"],
			"ARCHIVADO[!]" => "0",
		]);
		$checklist[$key]["EVIDENCIAS"] = $evidencias;
	}
	foreach ($checklist as $key => $value) {
		$pregunta = $value["PREGUNTA"];
		$porciones = explode("-", $pregunta);
		$checklist[$key]["CATEGORIA"] = $porciones[0];
		$checklist[$key]["pregunta"] = $porciones[1];
		$checklist[$key]["pregunta2"] = $porciones[2];
		$checklist[$key]["pregunta3"] = $porciones[3];
	}

	$response["response"] = "success";
	$response["data"] = $checklist;
	print_r(json_encode($response));
}, $entidad . "_get_vindgroup_checklist_wtg_con_evidencias_borradas");

// =================== ACTUALIZAR EVIDENCIAS ===================
$router->map('GET', "$entidad/actualizar_evidencias_checklist/", function () {
	global $database, $INSTANCIA, $USUARIO;
	$id_bd = $database->get("TBL_CUSTOM_VINDGROUP_RES_AEROGENERADORES_EVIDENCIAS", ["ID"], ["EVIDENCIA" => $_REQUEST["evidencia"], "ID_RESPUESTA_AEROGENERADOR" => $_REQUEST["id_respuesta"]]);
	$borrar_imagen = $database->update("TBL_CUSTOM_VINDGROUP_RES_AEROGENERADORES_EVIDENCIAS", ["ARCHIVADO" => $_REQUEST["ARCHIVADO"]], ["ID" => $id_bd["ID"]]);
	$response["borrado"] = $borrar_imagen;
	$response["id"] = $id_bd["ID"];
	print_r(json_encode($response));
}, $entidad . "actualizar_evidencias_checklist");

// ============== OBTENER INFO COLABORADOR A PARTIR DE CORREO ================
$router->map('GET', "$entidad/obtener_info/colaborador_especifco/", function () {
	global $database;
	$response["response"] = "success";
	$colaborador = $database->select("TBL_CUSTOM_VINDGROUP_RH_COLABORADORES", ["[><]TBL_CUSTOM_VINDGROUP_RH_PUESTOS" => ["ID_PUESTO" => "ID"]], ["TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.ID", "FECHA_CONTRATACION", "NOMBRE", "APELLIDO_PATERNO", "APELLIDO_MATERNO", "NIVEL_ESTUDIOS", "NOMBRE_CARRERA", "FECHA_NACIMIENTO", "CURP", "NSS", "RFC", "LUGAR_RESIDENCIA", "TIPO_SANGRE", "TELEFONO_PERSONAL", "TELEFONO_CASA", "TELEFONO_EMPRESA", "RESTRICCIONES_SALUD", "EMAIL_EMPRESARIAL", "EMAIL_PERSONAL", "GENERO", "ESTADO_CIVIL", "N_HIJOS", "NOMBRE_FAMILIAR", "CURP_FAMILIAR", "RELACION_FAMILIAR", "TELEFONO_FAMILIAR", "REGISTRO_PATRONAL", "TIPO_CARGO", "DEPARTAMENTO", "TIPO_TURNO", "TIPO_CONTRATO", "FECHA_VENCIMIENTO_CONTRATO", "PERFIL_PUESTO", "AREA", "PRIMA_RIESGO", "ID_JEFE", "TBL_CUSTOM_VINDGROUP_RH_PUESTOS.PUESTO", "TBL_CUSTOM_VINDGROUP_RH_PUESTOS.EMPRESA"], [
		"OR" => [
			"TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.EMAIL_PERSONAL" => $_REQUEST["correo"],
			"TBL_CUSTOM_VINDGROUP_RH_COLABORADORES.EMAIL_EMPRESARIAL" => $_REQUEST["correo"]
		]
	]);
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "No se encontraron registros", "error" => $database->error()[2]];
	}
	$response["data"] = $colaborador;
	print_r(json_encode($response));
}, $entidad . "_obtener_info_colaborador_especifico");


// ============== OBTENER AEROGNERADORES BY ID_PROYECTO ================
$router->map('GET', "$entidad/aerogenerador/id_proyecto/", function () {
	global $database, $INSTANCIA;
	$id_proyecto = $_REQUEST["id_proyecto"];
	$busqueda = $_REQUEST["busqueda"];

	// Lectura de página actual
	$pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];
	$where = "";
	if ($busqueda != null && $busqueda != "")
	{
		$where .= "AND TBL_CUSTOM_VINDGROUP_AEROGENERADORES.NOMBRE LIKE '%$busqueda%'";

	}
	$limit = "";
	if($pagina &&  $registros_pagina && $pagina != 'null' && $registros_pagina != 'null' ) {
		$limit .= ("LIMIT ".(($pagina - 1) * $registros_pagina).", ".$registros_pagina);
	}

	$respuesta = $database->action(function($database) use ($id_proyecto, $where, $limit,&$lista_aerogeneradores, &$codigo_error, &$mensaje_error, $INSTANCIA)
	{
		$proyecto = $database->has('TBL_CUSTOM_VINDGROUP_PROYECTOS', [
										'ID' => $id_proyecto,
										'ID_INSTANCIA' => $INSTANCIA
		]);
		// Obtener información del error
		$error_info = $database->error(); 
		if ($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}

		if (!$proyecto)
		{
			$codigo_error = "INT-001";
			$mensaje_error = "El proyecto no existe";
			return false;
		}
    
		$lista_aerogeneradores = $database->query("SELECT 
														DISTINCT TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID_AEROGENERADOR, 
														TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID_PROYECTO,														
														TBL_CUSTOM_VINDGROUP_AEROGENERADORES.NOMBRE,
														GROUP_CONCAT(DISTINCT TBL_CUSTOM_VINDGROUP_AEROGENERADORES_COMPONENTES.ID ORDER BY TBL_CUSTOM_VINDGROUP_AEROGENERADORES_COMPONENTES.ID ASC) AS ID_PALAS,
														GROUP_CONCAT(DISTINCT TBL_CUSTOM_VINDGROUP_COMPONENTES.NOMBRE ORDER BY TBL_CUSTOM_VINDGROUP_COMPONENTES.ID ASC) AS NOMBRE_PALAS,
														COUNT(DISTINCT TBL_CUSTOM_VINDGROUP_AEROGENERADORES_COMPONENTES.ID) AS NO_PALAS,
														1 AS SERVICIO,
														MAX(subquery.FECHA_ACTUALIZACION_MAX) AS FECHA_ACTUALIZACION_MAX,
														COALESCE(ROUND(AVG(subquery.PROGRESO), 2), 0) AS PROGRESO,
														COALESCE(subquery.NO_REPARACIONES,0) AS NO_REPARACIONES
													FROM 
														TBL_CUSTOM_VINDGROUP_ACTIVIDADES
													LEFT JOIN 
														TBL_CUSTOM_VINDGROUP_AEROGENERADORES ON TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID_AEROGENERADOR = TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ID
													LEFT JOIN 
														TBL_CUSTOM_VINDGROUP_AEROGENERADORES_COMPONENTES ON TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID_AEROGENERADOR = TBL_CUSTOM_VINDGROUP_AEROGENERADORES_COMPONENTES.ID_AEROGENERADOR
													LEFT JOIN 
														TBL_CUSTOM_VINDGROUP_COMPONENTES ON TBL_CUSTOM_VINDGROUP_AEROGENERADORES_COMPONENTES.ID_COMPONENTE = TBL_CUSTOM_VINDGROUP_COMPONENTES.ID
													LEFT JOIN 
														(
															SELECT 
																TBL_CUSTOM_VINDGROUP_AEROGENERADORES_COMPONENTES.ID_AEROGENERADOR,
																COUNT(TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.ID) AS NO_REPARACIONES,
																MAX(TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.FECHA_ACTUALIZACION) AS FECHA_ACTUALIZACION_MAX,
																COALESCE(AVG((DANIO_COMPLETADO + HERRAMIENTAS_COMPLETADO + INSUMOS_COMPLETADO + MATERIA_COMPLETADO) / (4 * 3.0) * 100), 0) AS PROGRESO
															FROM 
																TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS
															LEFT JOIN 
																TBL_CUSTOM_VINDGROUP_AEROGENERADORES_COMPONENTES ON TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.ID_COMPONENTE_AEROGENERADOR = TBL_CUSTOM_VINDGROUP_AEROGENERADORES_COMPONENTES.ID
															WHERE 
																TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.ARCHIVADO = 0
															GROUP BY 
																TBL_CUSTOM_VINDGROUP_AEROGENERADORES_COMPONENTES.ID_AEROGENERADOR
														) AS subquery ON TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ID = subquery.ID_AEROGENERADOR
													WHERE 
														TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID_PROYECTO = ".$database->quote($id_proyecto)." 
														AND TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID_TECNICO IS NOT NULL
														" . $where . "
													GROUP BY 
														TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID_AEROGENERADOR, TBL_CUSTOM_VINDGROUP_AEROGENERADORES.NOMBRE, subquery.NO_REPARACIONES
													ORDER BY 
														FECHA_ACTUALIZACION_MAX DESC, TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID_AEROGENERADOR ASC
														". $limit .""
		)->fetchAll( PDO::FETCH_ASSOC );	
			

		// Obtener información del error
		$error_info = $database->error(); 
		if ($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}
		//validar si existen id_palas

		foreach ($lista_aerogeneradores as $key => $value){
			$id_agravios = $database->select("TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES",
												[
													"[>]TBL_CUSTOM_VINDGROUP_AEROGENERADORES_COMPONENTES" => ["TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES.ID_AEROGENERADOR" => "ID_AEROGENERADOR"],
													"[><]TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS" => ["TBL_CUSTOM_VINDGROUP_AEROGENERADORES_COMPONENTES.ID" => "ID_COMPONENTE_AEROGENERADOR"]
												],
												[
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.ID (ID_REPARACION)",
												], 
												[
													"TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES.ID_AEROGENERADOR" => $value["ID_AEROGENERADOR"],
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.ARCHIVADO" => "0",
												]
			);
			// Obtener información del error
			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
			}

			$procesos = $database ->select("TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_PROCESOS", 
												[
													"TABLA_PROCESO"
												], 
												[
													"ID_INSTANCIA" => $INSTANCIA,
													"ARCHIVADO" => "0"

												]
			);
			// Obtener información del error
			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
			}
			//consultar cada tabla de procesos y obtener el numero de completado
			$promedio_completado = 0;

			if (count($id_agravios) > 0) {
				foreach ($id_agravios as $key2 => $id_agravio) {
					$num_procesos_completados = 0;  // Inicializar el contador para cada id_agravio
					$promedio_general = 0;  // Inicializar el promedio para cada id_agravio
			
					foreach ($procesos as $key1 => $proceso) {
						$completados = $database->get($proceso["TABLA_PROCESO"],
							["COMPLETADO"],
							[
								"ID_AGRAVIO" => $id_agravio["ID_REPARACION"],
								"ARCHIVADO" => "0"
							]
						);
			
						// Obtener información del error
						$error_info = $database->error();
						if ($error_info[2]) {
							$codigo_error = $error_info[1];
							$mensaje_error = $error_info[2];
							return false;
						}
			
						// Por cada proceso obtener completado obtener el promedio
						if ($completados) {
							$num_procesos_completados++;
							// Obtener el promedio de completado
							$promedio_general += floatval($completados["COMPLETADO"]);
						}
					}
			
					// Calcular el promedio general correctamente para cada id_agravio
					$promedio_general = $num_procesos_completados > 0 ? ($promedio_general / ($num_procesos_completados * 3)) * 100 : 0;
			
					// Haz algo con $promedio_general aquí, ya que este es el promedio por id_agravio
					$promedio_completado += $promedio_general / count($id_agravios);
				}
			}
			
			
			
			//redondear a 2 decimales
			$lista_aerogeneradores[$key]["PROGRESO"] = round(($promedio_completado + floatval($value["PROGRESO"])) / 2);

			//Dividir las cadenas de id_palas y nombre_palas en arreglos
			$id_palas = explode(",", $value["ID_PALAS"]);
			$nombre_palas = explode(",", $value["NOMBRE_PALAS"]);

			//Asignar los valores de los arreglos a un arreglo de objetos
			$lista_palas = [];
			for ($i=0; $i < count($id_palas); $i++) { 

				// validar si existen reparaciones en proceso, si existen agregar un campo status con valor 1 y si no agregar un campo status con valor 0
				$reparaciones = $database->has('TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS', [
					'ID_COMPONENTE_AEROGENERADOR' => $id_palas[$i],
					'ID_INSTANCIA' => $INSTANCIA,
					"STATUS" => "EN PROCESO",
					"ARCHIVADO" => "0"
				]);
				// Obtener información del error
				$error_info = $database->error();
				if ($error_info[2])
				{
					$codigo_error = $error_info[1];
					$mensaje_error = $error_info[2];
					return false;
				}
				//obtener el numero de reparaciones por cada pala
				$numero_reparaciones = $database->count('TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS', [
					'ID_COMPONENTE_AEROGENERADOR' => $id_palas[$i],
					'ID_INSTANCIA' => $INSTANCIA,
					'ARCHIVADO' => '0'
				]);
				// Obtener información del error
				$error_info = $database->error();
				if ($error_info[2])
				{
					$codigo_error = $error_info[1];
					$mensaje_error = $error_info[2];
					return false;
				}
				if ($reparaciones) {
					$lista_palas[] = ["ID" => $id_palas[$i], "NOMBRE" => $nombre_palas[$i], "STATUS" => 1 , "NUMERO_REPARACIONES" => $numero_reparaciones];
				}else{
					$lista_palas[] = ["ID" => $id_palas[$i], "NOMBRE" => $nombre_palas[$i], "STATUS" => 0 , "NUMERO_REPARACIONES" => $numero_reparaciones];
				}
				
			}
			$lista_aerogeneradores[$key]["PALAS"] = $lista_palas;
			unset($lista_aerogeneradores[$key]["ID_PALAS"]);
			unset($lista_aerogeneradores[$key]["NOMBRE_PALAS"]);
		}

		// Obtener información del error
		$error_info = $database->error(); 
		if ($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}

	return true;	
	},true);

	if($respuesta)
	{
		$response["response"] = "success";
		$response["data"] = $lista_aerogeneradores;		
	}
	else
	{
		$response["response"] = "error";
		$response["title"] = "¡No logramos obtener los aerogeneradores!";
		$response["message"] = "Hubo problemas internos al intentar obtener los aerogeneradores del proyecto. <br> Código de error: <strong>". 
								$codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
								" <br><strong>Contacte a su administrador y envie una captura del error.</strong>";
	}

	
	print_r(json_encode($response));
}, $entidad . "_aerogenerador_id_proyecto");

// ============== Agregar palas al aerogenerador ================
$router->map('POST', "$entidad/aerogenerador/agregar_palas/", function () {
	global $database, $INSTANCIA, $USUARIO;
	$id_proyecto = $_REQUEST["id_proyecto"];

	$respuesta = $database->action(function($database) use ($id_proyecto,&$lista_aerogeneradores, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO)
	{
		$nombre_palas = ["A", "B", "C"];
		$lista_aerogeneradores = $database->select("TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES",
														[
															"[><]TBL_CUSTOM_VINDGROUP_PROYECTOS" => ["ID_PROYECTO" => "ID"],
														],
														[
															"TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES.ID_AEROGENERADOR",
															"TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES.ID_PROYECTO",
															"TBL_CUSTOM_VINDGROUP_PROYECTOS.NOMBRE"
														],
														Medoo\Medoo::raw("WHERE TBL_CUSTOM_VINDGROUP_PROYECTOS.ACTIVO IS NOT NULL")
													);
		// Obtener información del error
		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}
		
		foreach ($lista_aerogeneradores as $key => $value) {
			foreach ($nombre_palas as $key1 => $value1) 
			{
				//comprobar si ya tienen palas los aerogeneradores
				$palas = $database->has("TBL_CUSTOM_VINDGROUP_AEROGENERADORES_COMPONENTES",
											[
												"[><]TBL_CUSTOM_VINDGROUP_COMPONENTES" => ["ID_COMPONENTE" => "ID"],
											], 
											[
												"TBL_CUSTOM_VINDGROUP_COMPONENTES.NOMBRE" => $value1,
												"TBL_CUSTOM_VINDGROUP_AEROGENERADORES_COMPONENTES.ID_AEROGENERADOR" => $value["ID_AEROGENERADOR"],
											]
				);
				// Obtener información del error
				$error_info = $database->error();
				if ($error_info[2])
				{
					$codigo_error = $error_info[1];
					$mensaje_error = $error_info[2];
					return false;
				}

				if (!$palas) 
				{
					//insertar palas
					$database->insert("TBL_CUSTOM_VINDGROUP_COMPONENTES", 
										[
											"ID_INSTANCIA" => $INSTANCIA,
											"NOMBRE" => $value1,
											"TIPO" => "PALAS"
										]
					);
					// Obtener información del error
					$error_info = $database->error(); 
					if ($error_info[2])
					{
						$codigo_error = $error_info[1];
						$mensaje_error = $error_info[2];
						return false;
					}
					$id_pala = $database->id();
					$database->insert("TBL_CUSTOM_VINDGROUP_AEROGENERADORES_COMPONENTES", 
										[
											"ID_INSTANCIA" => $INSTANCIA,
											"ID_AEROGENERADOR" => $value["ID_AEROGENERADOR"],
											"ID_COMPONENTE" => $id_pala,
										]
					);
					// Obtener información del error
					$error_info = $database->error();
					if ($error_info[2])
					{
						$codigo_error = $error_info[1];
						$mensaje_error = $error_info[2];
						return false;
					}
				}
			}
				
		}
		return true;	
	},true);

	if($respuesta)
	{
		$response["response"] = "success";
		$response["data"] = $lista_aerogeneradores;
		$response["TOTAL"] = count($lista_aerogeneradores);
	}
	else
	{
		$response["response"] = "error";
		$response["title"] = "!No logramos obtener los aerogeneradores!";
		$response["message"] = "Hubo problemas internos al intentar obtener los aerogeneradores del proyecto. <br> Código de error: <strong>". 
								$codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
								" <br><strong>Contacte a su administrador y envie una captura del error.</strong>";
	}

	
	print_r(json_encode($response));
}, $entidad . "_aerogenerador_agregar_palas");

/* ***************************************************************************************************
********************************************** REPARACIONES ******************************************
*************************************************************************************************** */

//GET CATALOGO DE CATEGORIZACION DE DAÑOS EN PALAS
$router->map( 'GET', "$entidad/reparaciones/palas/catalogo_categorizaciones/", function(){
    global $database, $INSTANCIA;


    $lista_categorizaciones = 	[
									[ 'DESCRIPCION' => '1', 'VALOR' => '1', "COLOR" => '#1CA34D'],
									[ 'DESCRIPCION' => '2', 'VALOR' => '2', "COLOR" => '#92E82A'],
									[ 'DESCRIPCION' => '3', 'VALOR' => '3', "COLOR" => '#FFF654'],
									[ 'DESCRIPCION' => '4', 'VALOR' => '4', "COLOR" => '#F08B18'],
									[ 'DESCRIPCION' => '5', 'VALOR' => '5', "COLOR" => '#F01818'],
								];
    $response["response"] = "success";
    $response["data"] = $lista_categorizaciones;

    print_r(json_encode($response));

}, $entidad."_get_reparaciones_palas_catalogo_categorizaciones");

//GET CATALOGO DE TELAS PARA REPARACIONES DE PALAS
$router->map( 'GET', "$entidad/reparaciones/palas/catalogo_telas/", function(){
    global $database, $INSTANCIA;

	$codigo_error = "";
    $mensaje_error = "";
	$lista_telas = null;
	$num_resultados = 0;

	$respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $INSTANCIA, &$lista_telas, &$num_resultados) 
    {
		$lista_telas = $database->select(  "TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_TELAS", "*",
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
												"ARCHIVADO" => "0",
                                            ]
		);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}

		$num_resultados = count($lista_telas);
		if(!$num_resultados  || $num_resultados == 0)
		{
			$codigo_error = "VND-RPC-0001";
			$mensaje_error = "No se encontró la lista de telas";
			return false;
		}

		$lista_telas = array_map( 	function ($elemento){
											$elemento['SELECTED'] = false;
											return $elemento;
									},
									$lista_telas
							);

		foreach ($lista_telas as $key => $value) {
			$lista_telas[$key]["MEDIDA_ARREGLO"] = explode(', ', $lista_telas[$key]["MEDIDA"]);
		}

		return true;
    }, true);
   
	if($mensaje_error == "")
    {
		$response = [
                        "response"=>"success", 
                        "data" => $lista_telas,
                        "NUM_RESULTADOS" => $num_resultados
                    ];
    }
    else
    {
        $response = [
                        "response"=>"error",
                        "title" => "¡No se pudieron obtener los datos!", 
                        "message"=>"No se pudo obtener la lista de telas disponibles para el reporte de reparación de palas.<br> Código de error: <strong>".
                                    $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                    " <br><strong>Intente recargar la página y si esto no soluciona el error, contacte con su administrador de servicios.</strong>"
                    ];
    }

    print_r(json_encode($response));

}, $entidad."_get_reparaciones_palas_catalogo_telas");

//GET CATALOGO DE SUSTANCIAS PARA REPARACIONES DE PALAS
$router->map( 'GET', "$entidad/reparaciones/palas/catalogo_sustancias/", function(){
    global $database, $INSTANCIA;

	$codigo_error = "";
    $mensaje_error = "";
	$lista_sustancias = null;
	$num_resultados = 0;

	$respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $INSTANCIA, &$lista_sustancias, &$num_resultados) 
    {
		$lista_sustancias = $database->select(  "TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_SUSTANCIAS", "*",
												[
													"ID_INSTANCIA" => $INSTANCIA,
													"ARCHIVADO" => "0",
												]
		);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}

		$num_resultados = count($lista_sustancias);
		if(!$num_resultados  || $num_resultados == 0)
		{
			$codigo_error = "VND-RPC-0002";
			$mensaje_error = "No se encontró la lista de sustancias";
			return false;
		}

		$lista_sustancias = array_map( 	function ($elemento){
											$elemento['SELECTED'] = false;
											return $elemento;
										},
										$lista_sustancias
							);

		foreach ($lista_sustancias as $key => $value) {
			$lista_sustancias[$key]["MARCAS_ARREGLO"] = explode(', ', $lista_sustancias[$key]["MARCAS"]);
		}

		return true;
    }, true);
   
	if($mensaje_error == "")
    {
		$response = [
                        "response"=>"success", 
                        "data" => $lista_sustancias,
                        "NUM_RESULTADOS" => $num_resultados
                    ];
    }
    else
    {
        $response = [
                        "response"=>"error",
                        "title" => "¡No se pudieron obtener los datos!", 
                        "message"=>"No se pudo obtener la lista de sustancias disponibles para el reporte de reparación de palas.<br> Código de error: <strong>".
                                    $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                    " <br><strong>Intente recargar la página y si esto no soluciona el error, contacte con su administrador de servicios.</strong>"
                    ];
    }

    print_r(json_encode($response));

}, $entidad."_get_reparaciones_palas_catalogo_sustancias");

//GET CATALOGO DE HERRAMIENTAS PARA REPARACIONES DE PALAS
$router->map( 'GET', "$entidad/reparaciones/palas/catalogo_herramientas/", function(){
    global $database, $INSTANCIA;

	$codigo_error = "";
    $mensaje_error = "";
	$lista_herramientas = null;
	$num_resultados = 0;

	$respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $INSTANCIA, &$lista_herramientas, &$num_resultados) 
    {
		$lista_herramientas = $database->select(  "TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_HERRAMIENTAS", "*",
													[
														"ID_INSTANCIA" => $INSTANCIA,
														"ARCHIVADO" => "0",
													]
		);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}

		$num_resultados = count($lista_herramientas);
		if(!$num_resultados  || $num_resultados == 0)
		{
			$codigo_error = "VND-RPC-0003";
			$mensaje_error = "No se encontró la lista de herramientas";
			return false;
		}

		$lista_herramientas = array_map( 	function ($elemento){
												$elemento['SELECTED'] = false;
												return $elemento;
											},
											$lista_herramientas
								);
		return true;
    }, true);
   
	if($mensaje_error == "")
    {
		$response = [
                        "response"=>"success", 
                        "data" => $lista_herramientas,
                        "NUM_RESULTADOS" => $num_resultados
                    ];
    }
    else
    {
        $response = [
                        "response"=>"error",
                        "title" => "¡No se pudieron obtener los datos!", 
                        "message"=>"No se pudo obtener la lista de herramientas disponibles para el reporte de reparación de palas.<br> Código de error: <strong>".
                                    $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                    " <br><strong>Intente recargar la página y si esto no soluciona el error, contacte con su administrador de servicios.</strong>"
                    ];
    }

    print_r(json_encode($response));

}, $entidad."_get_reparaciones_palas_catalogo_herramientas");

//GET CATALOGO DE PROCESOS PARA REPARACIONES DE PALAS
$router->map( 'GET', "$entidad/reparaciones/palas/catalogo_procesos/", function(){
    global $database, $INSTANCIA;

	$codigo_error = "";
    $mensaje_error = "";
	$lista_procesos = null;
	$imagenes = null;
	$num_resultados = 0;
	$id_proyecto = $_REQUEST["id_proyecto"];
	$id_componente = $_REQUEST["id_componente"];

	$respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $INSTANCIA, &$lista_procesos, &$imagenes, &$num_resultados, $id_proyecto, $id_componente)
    {
		$lista_procesos = $database->select(  "TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_PROCESOS", "*",
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
																								"ARCHIVADO" => "0",
                                            ]
		);

		$error_info = $database->error();

		if ($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}

		foreach($lista_procesos as $key => $proceso){

			$lista_procesos[$key]["EVIDENCIA_FOTOGRAFICA"] = $database->select("TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_EVIDENCIA_FOTOGRAFICA","*",["ARCHIVADO" => 0]);

			foreach($lista_procesos[$key]["EVIDENCIA_FOTOGRAFICA"] as $key1 => $evidencia){

				$lista_procesos[$key]["EVIDENCIA_FOTOGRAFICA"][$key1]["IMAGENES"] = [];

			}

		}

		$id_aerogenerador = $database->get("TBL_CUSTOM_VINDGROUP_AEROGENERADORES_COMPONENTES",
					[
						"ID_AEROGENERADOR",
					],
					[
						"TBL_CUSTOM_VINDGROUP_AEROGENERADORES_COMPONENTES.ID" => $id_componente
					]
		);

		$error_info = $database->error();

		if ($error_info[2])
		{
		$codigo_error = $error_info[1];
		$mensaje_error = $error_info[2];
		return false;
		}

		if($id_aerogenerador){
			$id_aerogenerador = $id_aerogenerador["ID_AEROGENERADOR"];				
		}			
		else
		{
		$codigo_error = "VND-RPC-0004";
		$mensaje_error = "No se encontró el daño";
		return false;
		}		

		

		$imagenes = $database->select(
			"TBL_CUSTOM_VINDGROUP_RES_AEROGENERADORES_EVIDENCIAS",
			[
				"[><]TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES" => ["ID_RESPUESTA_AEROGENERADOR" => "ID"],
				"[><]TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES" => ["TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES.ID_PREGUNTA" => "ID"],
			],
			[
				"TBL_CUSTOM_VINDGROUP_RES_AEROGENERADORES_EVIDENCIAS.ID",
				"TBL_CUSTOM_VINDGROUP_RES_AEROGENERADORES_EVIDENCIAS.ID_INSTANCIA",
				"TBL_CUSTOM_VINDGROUP_RES_AEROGENERADORES_EVIDENCIAS.ID_RESPUESTA_AEROGENERADOR",
				"TBL_CUSTOM_VINDGROUP_RES_AEROGENERADORES_EVIDENCIAS.EVIDENCIA",
				"TBL_CUSTOM_VINDGROUP_RES_AEROGENERADORES_EVIDENCIAS.ARCHIVADO",
				"TBL_CUSTOM_VINDGROUP_RES_AEROGENERADORES_EVIDENCIAS.FECHA_CREACION",
				"TBL_CUSTOM_VINDGROUP_RES_AEROGENERADORES_EVIDENCIAS.USUARIO_CREACION",
				'PRINCIPAL' => Medoo\Medoo::raw(0)
			],
			
				Medoo\Medoo::raw("WHERE TBL_CUSTOM_VINDGROUP_RES_AEROGENERADORES_EVIDENCIAS.ARCHIVADO = 0 AND TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.ID_PROYECTO = $id_proyecto AND TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.ID_AEROGENERADOR = $id_aerogenerador AND `TBL_CUSTOM_VINDGROUP_RES_AEROGENERADORES_EVIDENCIAS`.`EVIDENCIA` NOT LIKE '%.mp4'")
			
		);									

		$error_info = $database->error();

		if ($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}

		$num_resultados = count($lista_procesos);
		if(!$num_resultados  || $num_resultados == 0)
		{
			$codigo_error = "VND-RPC-0001";
			$mensaje_error = "No se encontró la lista de procesos";
			return false;
		}

		$lista_procesos = array_map( 	function ($elemento){
			$elemento['SELECTED'] = false;
			$elemento['COMPLETADO'] = 0;
			return $elemento;
		},$lista_procesos);


		return true;
    }, true);
   
	if($mensaje_error == "")
    {
		$response = [
                        "response"=>"success", 
                        "data" => $lista_procesos,
						"imagenes" => $imagenes,									
                        "NUM_RESULTADOS" => $num_resultados
                    ];
    }
    else
    {
        $response = [
                        "response"=>"error",
                        "title" => "¡No se pudieron obtener los datos!", 
                        "message"=>"No se pudo obtener la lista de procesos disponibles para el reporte de reparación de palas.<br> Código de error: <strong>".
                                    $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                    " <br><strong>Intente recargar la página y si esto no soluciona el error, contacte con su administrador de servicios.</strong>",
						"last"=>$database->last()
                    ];
    }

    print_r(json_encode($response));

}, $entidad."_get_reparaciones_palas_catalogo_procesos");

//GET CATALOGO DE CONSUMIBLES PARA REPARACIONES DE PALAS
$router->map( 'GET', "$entidad/reparaciones/palas/catalogo_consumibles/", function(){
    global $database, $INSTANCIA;

	$codigo_error = "";
    $mensaje_error = "";
	$lista_consumibles = null;
	$num_resultados = 0;

	$respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $INSTANCIA, &$lista_consumibles, &$num_resultados) 
    {
		$lista_consumibles = $database->select( "TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_CONSUMIBLES", "*",
												[
													"ID_INSTANCIA" => $INSTANCIA,
													"ARCHIVADO" => "0",
												]
		);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}

		$num_resultados = count($lista_consumibles);
		if(!$num_resultados  || $num_resultados == 0)
		{
			$codigo_error = "VND-RPC-0004";
			$mensaje_error = "No se encontró la lista de consumibles";
			return false;
		}

		$lista_consumibles = array_map( 	function ($elemento){
												$elemento['SELECTED'] = false;
												$elemento['NUMERO_SERIE'] = "";
												$elemento['NUMERO_LOTE'] = "";
												$elemento['FECHA_CADUCIDAD'] = date("Y-m-d");
												$elemento['CANTIDAD_UTILIZADA'] = "0";
												return $elemento;
											},
											$lista_consumibles
								);
		return true;
    }, true);
   
	if($mensaje_error == "")
    {
		$response = [
                        "response"=>"success", 
                        "data" => $lista_consumibles,
                        "NUM_RESULTADOS" => $num_resultados
                    ];
    }
    else
    {
        $response = [
                        "response"=>"error",
                        "title" => "¡No se pudieron obtener los datos!", 
                        "message"=>"No se pudo obtener la lista de consumibles disponibles para el reporte de reparación de palas.<br> Código de error: <strong>".
                                    $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                    " <br><strong>Intente recargar la página y si esto no soluciona el error, contacte con su administrador de servicios.</strong>"
                    ];
    }

    print_r(json_encode($response));

}, $entidad."_get_reparaciones_palas_catalogo_consumibles");

//GET LISTA DE DAÑOS/AGRAVIOS EN UN COMPONENTE DE AEROGENERADOR EN DETERMINADO PROYECTO
$router->map( 'GET', "$entidad/reparaciones/palas/all_agravios/", function(){
    global $database, $INSTANCIA;

	$codigo_error = "";
    $mensaje_error = "";
	$lista_agravios = null;
	$num_resultados = 0;

	$respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $INSTANCIA, &$lista_agravios, &$num_resultados) 
    {
		$lista_agravios = $database->select( "TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS", "*",
												[
													"ID_INSTANCIA" => $INSTANCIA,
													"ID_COMPONENTE_AEROGENERADOR" => $_REQUEST["ID_COMPONENTE_AEROGENERADOR"],
													"ID_PROYECTO" => $_REQUEST["ID_PROYECTO"],
													"ARCHIVADO" => "0",
													"ORDER" => [
														"STATUS" => "ASC",
														"FECHA_ACTUALIZACION" => "DESC",
														]

												]
		);
		foreach($lista_agravios as $key => $agravio){

			if($database->has("TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS",
								[
									"ID" => $agravio["ID"],
									"ID_INSTANCIA" => $INSTANCIA,
									"ID_COMPONENTE_AEROGENERADOR" => $_REQUEST["ID_COMPONENTE_AEROGENERADOR"],
									"ID_PROYECTO" => $_REQUEST["ID_PROYECTO"],
									"DANIO_COMPLETADO" => 3,
									"HERRAMIENTAS_COMPLETADO" => 3,
									"MATERIA_COMPLETADO" => 3,
									"INSUMOS_COMPLETADO" => 3,
									"PROCESOS_COMPLETADO" => 3,
									"ARCHIVADO" => "0",
								]
							)
			){
				$lista_agravios[$key]["COMPLETADO"] = true;
			}
			else{
				$lista_agravios[$key]["COMPLETADO"] = false;
			}

		}		

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}

		$num_resultados = count($lista_agravios);
		if(!$num_resultados)
		{
			$codigo_error = "VND-RPC-0009";
			$mensaje_error = "No hay una lista de daños para este componente";
			return false;
		}

		return true;
    }, true);
   
	if($mensaje_error == "")
    {
		$response = [
                        "response"=>"success", 
                        "data" => $lista_agravios,
                        "NUM_RESULTADOS" => $num_resultados,
						"last" => $database->last()
                    ];
    }
    else
    {
        $response = [
                        "response"=>"error",
                        "title" => "¡No se pudieron obtener los datos!", 
                        "message"=>"No se pudo obtener la lista de daños en la pala.<br> Código de error: <strong>".
                                    $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                    " <br><strong>Intente recargar la página y si esto no soluciona el error, contacte con su administrador de servicios.</strong>"
                    ];
    }

    print_r(json_encode($response));

}, $entidad."_get_reparaciones_palas_all_agravios");

//INSERT: REGISTRAR DAÑO/AGRAVIO DE UN COMPONENTE (TIPO PALA POR AHORA)
$router->map( 'POST', "$entidad/reparaciones/palas/agravio/", function(){
    global $database, $INSTANCIA, $USUARIO;

	$data = file_get_contents('php://input');
	$data = json_decode($data, true);

	$codigo_error = "";
    $mensaje_error = "";
	$id_agravio = null;

	$respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $INSTANCIA, &$data, &$num_resultados, $USUARIO, &$id_agravio) 
    {
		$data_general = $data["DATA_GENERAL"];
		$data_agravio = $data["DATA_AGRAVIO"];

		//verificar si el daño/agravio esta en revisión por calidad
		$check_calidad_agra = 0;
		if($data_agravio["DANIO_COMPLETADO"] !=0 || $data_agravio["HERRAMIENTAS_COMPLETADO"] !=0 || $data_agravio["INSUMOS_COMPLETADO"] !=0 || $data_agravio["MATERIA_COMPLETADO"] !=0)
		{
			$check_calidad_agra = 1;
		}

		$proce = $data["PROCESOS"];
		$check_calidad_pro = 0; // Establece inicialmente a 0

		foreach ($proce as $proceso) {
			if ($proceso["SELECTED"] === true && $proceso["COMPLETADO"] != 0) {
				$check_calidad_pro = 1; // Si encuentra un proceso seleccionado, establece a 1
				break; // Sal del bucle tan pronto como encuentres uno seleccionado
			}
		}

		// Luego, verifica si $check_calidad_pro y $check_calidad_agra son ambos 1
		$check_calidad = 0;
		if ($check_calidad_pro == 1 || $check_calidad_agra == 1) {
			$check_calidad = 1;
		}
		//Inserción de los datos generales de un daño/agravio
		$database -> insert ( 	"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS",
								[
									"ID_INSTANCIA" => $INSTANCIA,

									"CONTROL_CALIDAD" => $check_calidad,
									"DANIO_COMPLETADO" => $data_agravio["DANIO_COMPLETADO"],
									"HERRAMIENTAS_COMPLETADO" => $data_agravio["HERRAMIENTAS_COMPLETADO"],
									"INSUMOS_COMPLETADO" => $data_agravio["INSUMOS_COMPLETADO"],
									"MATERIA_COMPLETADO" => $data_agravio["MATERIA_COMPLETADO"],
									"ID_COMPONENTE_AEROGENERADOR" => $data_general["ID_COMPONENTE_AEROGENERADOR"],
									"ID_PROYECTO" => $data_general["ID_PROYECTO"],
									"SERIE" => $data_agravio["SERIE"],
									"TIPO_REPARACION" => $data_agravio["TIPO_REPARACION"],
									"HUMEDAD_RELATIVA" => $data_agravio["HUMEDAD_RELATIVA"],
									"TEMPERATURA_AMBIENTE" => $data_agravio["TEMPERATURA_AMBIENTE"],
									"CATEGORIZACION_DANIOS" => $data_agravio["CATEGORIZACION_DANIOS"],
									"FECHA_INSPECCION" => $data_agravio["FECHA_INSPECCION"],
									"DESCRIPCION" => "Daño gravisimo.",
									"PROFUNDIDAD" => $data_agravio["PROFUNDIDAD"],
									"POSICION" => $data_agravio["POSICION"],
									"RADIO_INICIO" => $data_agravio["RADIO_INICIO"],
									"RADIO_FIN" => $data_agravio["RADIO_FIN"],
									"DIMENSIONES" => $data_agravio["DIMENSIONES"],
									"BORDE" => $data_agravio["BORDE"],
									"MODELO_AEROGENERADOR" => $data_agravio["MODELO_AEROGENERADOR"],
									"MODELO_PALA" => $data_agravio["MODELO_PALA"],
									"ALTURA_AERO" => $data_agravio["ALTURA_AERO"],
									"LONGITUD_AERO" => $data_agravio["LONGITUD_AERO"],
									"FABRICANTE_AERO" => $data_agravio["FABRICANTE_AERO"],
									"COMPONENTE_AERO" => $data_agravio["COMPONENTE_AERO"],

									"USUARIO_CREACION" => $USUARIO,
								]
		);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}

		$id_agravio = $database -> id();

		//Inserción de herramientas utilizadas
		$data_herramientas = $data["DATA_HERRAMIENTAS"];
		if(!$data_herramientas)
		{
			$codigo_error = "VND-RPC-0005";
			$mensaje_error = "Hubo un problema con el envío de herramientas utilizadas";
			return false;
		}

		foreach ($data_herramientas as $herramienta)
		{
			if(filter_var($herramienta["SELECTED"], FILTER_VALIDATE_BOOLEAN))
			{
				$database -> insert ( 	"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_HERRAMIENTAS",
										[
											"ID_INSTANCIA" => $INSTANCIA,
											"ID_AGRAVIO" => $id_agravio,
											"ID_HERRAMIENTA" => $herramienta["ID"],
											"USUARIO_CREACION" => $USUARIO,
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
		}

		//Inserción de insumos (sustancias químicas) utilizados
		$data_sustancias = $data["DATA_SUSTANCIAS"];

		if(!$data_sustancias)
		{
			$codigo_error = "VND-RPC-0006";
			$mensaje_error = "Hubo un problema con el envío de sustancias utilizadas";
			return false;
		}

		foreach ($data_sustancias as $sustancia)
		{
			if(filter_var($sustancia["SELECTED"], FILTER_VALIDATE_BOOLEAN))
			{
				$database -> insert ( 	"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_SUSTANCIAS",
										[
											"ID_INSTANCIA" => $INSTANCIA,
											"ID_AGRAVIO" => $id_agravio,
											"ID_SUSTANCIA" => $sustancia["ID"],
											"MARCA" => $sustancia["MARCAS_SELECTED"],
											"USUARIO_CREACION" => $USUARIO,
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
		}

		//Inserción de insumos (telas) utilizados
		$data_telas = $data["DATA_TELAS"];

		if(!$data_telas)
		{
			$codigo_error = "VND-RPC-0007";
			$mensaje_error = "Hubo un problema con el envío de telas utilizadas";
			return false;
		}

		foreach ($data_telas as $tela)
		{
			if(filter_var($tela["SELECTED"], FILTER_VALIDATE_BOOLEAN))
			{
				if(!$tela["MEDIDA_SELECTED"]){
					$tela["MEDIDA_SELECTED"] = '';
				}
				if(!$tela["UNIDAD_MEDIDA_SELECTED"]){
					$tela["UNIDAD_MEDIDA_SELECTED"] = '';
				}

				$database -> insert ( 	"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_TELAS",
										[
											"ID_INSTANCIA" => $INSTANCIA,
											"ID_AGRAVIO" => $id_agravio,
											"ID_TELA" => $tela["ID"],
											"MEDIDA" => $tela["MEDIDA_SELECTED"],
											"UNIDAD_MEDIDA" => $tela["UNIDAD_MEDIDA_SELECTED"],
											"USUARIO_CREACION" => $USUARIO,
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
		}

		//Inserción de materiales/consumibles utilizados
		$data_consumibles = $data["DATA_CONSUMIBLES"];

		if(!$data_consumibles)
		{
			$codigo_error = "VND-RPC-0008";
			$mensaje_error = "Hubo un problema con el envío de materiales consumibles utilizados";
			return false;
		}

		foreach ($data_consumibles as $consumible)
		{
			if(filter_var($consumible["SELECTED"], FILTER_VALIDATE_BOOLEAN))
			{
				$database -> insert ( 	"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_CONSUMIBLES",
										[
											"ID_INSTANCIA" => $INSTANCIA,
											"ID_AGRAVIO" => $id_agravio,
											"ID_CONSUMIBLE" => $consumible["ID"],
											"NUMERO_SERIE" => $consumible["NUMERO_SERIE"],
											"NUMERO_LOTE" => $consumible["NUMERO_LOTE"],
											"FECHA_CADUCIDAD" => $consumible["FECHA_CADUCIDAD"],
											"CANTIDAD_UTILIZADA" => $consumible["CANTIDAD_UTILIZADA"],	
											"USUARIO_CREACION" => $USUARIO,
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
		}

		//Inserción de procesos de reparación empleados
		$procesos_reparacion = $data["PROCESOS"];

		if(!$procesos_reparacion){
			$codigo_error = "VND-RPC-0009";
			$mensaje_error = "Hubo un problema con el envío de procesos de reparación empleados";
			return false;
		}

		foreach($procesos_reparacion as $proceso){

			if(filter_var($proceso["SELECTED"], FILTER_VALIDATE_BOOLEAN)){

				if($proceso["NOMBRE"] == "EVALUACIÓN PREVIA DE LA REPARACIÓN"){

					$database->insert("TBL_CUSTOM_VINDGROUP_REPARACIONES_PROCESOS_EPDR",
									[
										"ID_INSTANCIA" => $INSTANCIA,
										"ID_AGRAVIO" => $id_agravio,
										"COMPLETADO" => $proceso["COMPLETADO"],
										"FECHA" => $proceso["FECHA"],
										"EXTRACCION_MAXIMA_CW" => $proceso["EXTRACCION_MAXIMA_CW"],
										"EXTRACCION_MINIMA_SW" => $proceso["EXTRACCION_MINIMA_SW"],
										"HUMEDAD_RELATIVA" => $proceso["HUMEDAD_RELATIVA"],
										"TEMPERATURA_AMBIENTE_INICIO" => $proceso["TEMPERATURA_AMBIENTE_INICIO"],
										"PROFUNDIDAD" => $proceso["PROFUNDIDAD"],
										"POSICION" => $proceso["POSICION"],
										"COMENTARIOS" => $proceso["COMENTARIOS"],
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
					
				}

				if($proceso["NOMBRE"] == "ELIMINACIÓN DEL GEL COAT"){

					$database->insert("TBL_CUSTOM_VINDGROUP_REPARACIONES_PROCESOS_EGCL",
									[
										"ID_INSTANCIA" => $INSTANCIA,
										"ID_AGRAVIO" => $id_agravio,
										"COMPLETADO" => $proceso["COMPLETADO"],
										"FECHA" => $proceso["FECHA"],
										"EXTRACCION_MAXIMA_CW" => $proceso["EXTRACCION_MAXIMA_CW"],
										"EXTRACCION_MINIMA_SW" => $proceso["EXTRACCION_MINIMA_SW"],
										"COMENTARIOS" => $proceso["COMENTARIOS"],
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
					
				}
	
				if($proceso["NOMBRE"] == "ELIMINACIÓN DE LAMINADO"){
	
					$database->insert("TBL_CUSTOM_VINDGROUP_REPARACIONES_PROCESOS_EL",
									[
										"ID_INSTANCIA" => $INSTANCIA,
										"ID_AGRAVIO" => $id_agravio,
										"FECHA" => $proceso["FECHA"],
										"COMPLETADO" => $proceso["COMPLETADO"],
										"EXTRACCION_MAXIMA_CW" => $proceso["EXTRACCION_MAXIMA_CW"],
										"EXTRACCION_MINIMA_SW" => $proceso["EXTRACCION_MINIMA_SW"],
										"COMENTARIOS" => $proceso["COMENTARIOS"],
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
					
				}

				if($proceso["NOMBRE"] == "REMPLAZO DE NUCLEO"){
	
					$database->insert("TBL_CUSTOM_VINDGROUP_REPARACIONES_PROCESOS_RN",
									[
										"ID_INSTANCIA" => $INSTANCIA,
										"ID_AGRAVIO" => $id_agravio,
										"FECHA" => $proceso["FECHA"],
										"COMPLETADO" => $proceso["COMPLETADO"],
										"EXTRACCION_MAXIMA_CW" => $proceso["EXTRACCION_MAXIMA_CW"],
										"EXTRACCION_MINIMA_SW" => $proceso["EXTRACCION_MINIMA_SW"],
										"ESPESOR_NUCLEO" => $proceso["ESPESOR_NUCLEO"],
										"TEMPERATURA_AMBIENTE_INICIO" => $proceso["TEMPERATURA_AMBIENTE_INICIO"],
										"HUMEDAD_RELATIVA" => $proceso["HUMEDAD_RELATIVA"],
										"TIPO_RESINA" => $proceso["TIPO_RESINA"],
										"TEMPERATURA_SUPERFICIE" => $proceso["TEMPERATURA_SUPERFICIE"],
										"CW_MAX" => $proceso["CW_MAX"],
										"SW_MAX" => $proceso["SW_MAX"],
										"TIPO_NUCLEO" => $proceso["TIPO_NUCLEO"],
										"TIPO_ENDURECEDOR" => $proceso["TIPO_ENDURECEDOR"],
										"NUMERO_LOTE_RESINA" => $proceso["NUMERO_LOTE_RESINA"],
										"NUMERO_LOTE_NUCLEO" => $proceso["NUMERO_LOTE_NUCLEO"],
										"CADUCIDAD_ENDURECEDOR" => $proceso["CADUCIDAD_ENDURECEDOR"],
										"NUMERO_LOTE_ENDURECEDOR" => $proceso["NUMERO_LOTE_ENDURECEDOR"],
										"TIEMPO_CURADO" => $proceso["TIEMPO_CURADO"],
										"CADUCIDAD_RESINA" => $proceso["CADUCIDAD_RESINA"],
										"COMENTARIOS" => $proceso["COMENTARIOS"],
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
					
				}
	
				if($proceso["NOMBRE"] == "ELIMINACIÓN DEL NUCLEO"){
	
					$database->insert("TBL_CUSTOM_VINDGROUP_REPARACIONES_PROCESOS_EN",
									[
										"ID_INSTANCIA" => $INSTANCIA,
										"ID_AGRAVIO" => $id_agravio,
										"FECHA" => $proceso["FECHA"],
										"COMPLETADO" => $proceso["COMPLETADO"],
										"EXTRACCION_MAXIMA_CW" => $proceso["EXTRACCION_MAXIMA_CW"],
										"EXTRACCION_MINIMA_SW" => $proceso["EXTRACCION_MINIMA_SW"],
										"COMENTARIOS" => $proceso["COMENTARIOS"],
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
					
				}

				if($proceso["NOMBRE"] == "LAMINACIÓN DE FIBRA DE VIDRIO"){
	
					$database->insert("TBL_CUSTOM_VINDGROUP_REPARACIONES_PROCESOS_LFV",
									[
										"ID_INSTANCIA" => $INSTANCIA,
										"ID_AGRAVIO" => $id_agravio,
										"FECHA" => $proceso["FECHA"],
										"COMPLETADO" => $proceso["COMPLETADO"],
										"EXTRACCION_MAXIMA_CW" => $proceso["EXTRACCION_MAXIMA_CW"],
										"EXTRACCION_MINIMA_SW" => $proceso["EXTRACCION_MINIMA_SW"],
										"COMENTARIOS" => $proceso["COMENTARIOS"],
										"TEMPERATURA_AMBIENTE_INICIO" => $proceso["TEMPERATURA_AMBIENTE_INICIO"],
										"HUMEDAD_RELATIVA" => $proceso["HUMEDAD_RELATIVA"],
										"NUMERO_LOTE_RESINA" => $proceso["NUMERO_LOTE_RESINA"],
										"TEMPERATURA_SUPERFICIE" => $proceso["TEMPERATURA_SUPERFICIE"],																																		
										"CW_MAX" => $proceso["CW_MAX"],
										"SW_MAX" => $proceso["SW_MAX"],
										"PROVEEDOR_FIBRA" => $proceso["PROVEEDOR_FIBRA"],
										"NUMERO_LOTE_FIBRAS" => $proceso["NUMERO_LOTE_FIBRAS"],
										"NUMERO_CAPAS" => $proceso["NUMERO_CAPAS"],
										"DESCRIPCION_CAPAS" => $proceso["DESCRIPCION_CAPAS"],
										"TIPO_ENDURECEDOR" => $proceso["TIPO_ENDURECEDOR"],
										"TIPO_RESINA" => $proceso["TIPO_RESINA"],
										"NUMERO_LOTE_ENDURECEDOR" => $proceso["NUMERO_LOTE_ENDURECEDOR"],
										"CADUCIDAD_ENDURECEDOR" => $proceso["CADUCIDAD_ENDURECEDOR"],
										"TIEMPO_CURADO" => $proceso["TIEMPO_CURADO"],
										"INICIO_TEMPERATURA_CURADO" => $proceso["INICIO_TEMPERATURA_CURADO"],
										"TEMPERATURA_MEDIA_CURADO" => $proceso["TEMPERATURA_MEDIA_CURADO"],
										"TEMPERATURA_FIN_CURADO" => $proceso["TEMPERATURA_FIN_CURADO"],
										"CADUCIDAD_RESINA" => $proceso["CADUCIDAD_RESINA"],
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
					
				}

				if($proceso["NOMBRE"] == "LAMINACIÓN DE FIBRA DE VIDRIO Y NÚCLEO"){
	
					$database->insert("TBL_CUSTOM_VINDGROUP_REPARACIONES_PROCESOS_LFVN",
									[
										"ID_INSTANCIA" => $INSTANCIA,
										"ID_AGRAVIO" => $id_agravio,
										"FECHA" => $proceso["FECHA"],
										"COMPLETADO" => $proceso["COMPLETADO"],
										"EXTRACCION_MAXIMA_CW" => $proceso["EXTRACCION_MAXIMA_CW"],
										"EXTRACCION_MINIMA_SW" => $proceso["EXTRACCION_MINIMA_SW"],
										"COMENTARIOS" => $proceso["COMENTARIOS"],
										"TEMPERATURA_AMBIENTE_INICIO" => $proceso["TEMPERATURA_AMBIENTE_INICIO"],
										"HUMEDAD_RELATIVA" => $proceso["HUMEDAD_RELATIVA"],
										"NUMERO_LOTE_RESINA" => $proceso["NUMERO_LOTE_RESINA"],
										"TEMPERATURA_SUPERFICIE" => $proceso["TEMPERATURA_SUPERFICIE"],	
										"CW_MAX" => $proceso["CW_MAX"],
										"SW_MAX" => $proceso["SW_MAX"],
										"NUCLEO_CW" => $proceso["NUCLEO_CW"],
										"NUCLEO_SW" => $proceso["NUCLEO_SW"],
										"PROVEEDOR_FIBRA" => $proceso["PROVEEDOR_FIBRA"],
										"NUMERO_LOTE_FIBRAS" => $proceso["NUMERO_LOTE_FIBRAS"],
										"NUMERO_CAPAS" => $proceso["NUMERO_CAPAS"],										
										"DESCRIPCION_CAPAS" => $proceso["DESCRIPCION_CAPAS"],
										"TIPO_NUCLEO" => $proceso["TIPO_NUCLEO"],
										"TIPO_ENDURECEDOR" => $proceso["TIPO_ENDURECEDOR"],
										"TIPO_RESINA" => $proceso["TIPO_RESINA"],
										"NUMERO_LOTE_ENDURECEDOR" => $proceso["NUMERO_LOTE_ENDURECEDOR"],
										"NUMERO_LOTE_NUCLEO" => $proceso["NUMERO_LOTE_NUCLEO"],
										"CADUCIDAD_ENDURECEDOR" => $proceso["CADUCIDAD_ENDURECEDOR"],
										"TIEMPO_CURADO" => $proceso["TIEMPO_CURADO"],
										"INICIO_TEMPERATURA_CURADO" => $proceso["INICIO_TEMPERATURA_CURADO"],
										"TEMPERATURA_MEDIA_CURADO" => $proceso["TEMPERATURA_MEDIA_CURADO"],
										"TEMPERATURA_FIN_CURADO" => $proceso["TEMPERATURA_FIN_CURADO"],
										"CADUCIDAD_RESINA" => $proceso["CADUCIDAD_RESINA"],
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
					
				}

				if($proceso["NOMBRE"] == "CURADO DE LAMINACIÓN"){
	
					$database->insert("TBL_CUSTOM_VINDGROUP_REPARACIONES_PROCESOS_CL",
									[
										"ID_INSTANCIA" => $INSTANCIA,
										"ID_AGRAVIO" => $id_agravio,
										"FECHA" => $proceso["FECHA"],
										"COMPLETADO" => $proceso["COMPLETADO"],
										"EXTRACCION_MAXIMA_CW" => $proceso["EXTRACCION_MAXIMA_CW"],
										"EXTRACCION_MINIMA_SW" => $proceso["EXTRACCION_MINIMA_SW"],
										"COMENTARIOS" => $proceso["COMENTARIOS"],
										"TEMPERATURA_AMBIENTE_INICIO" => $proceso["TEMPERATURA_AMBIENTE_INICIO"],
										"HUMEDAD_RELATIVA" => $proceso["HUMEDAD_RELATIVA"],			
										"CANTIDAD_UTILIZADA" => $proceso["CANTIDAD_UTILIZADA"],											
										"TEMPERATURA_SUPERFICIE" => $proceso["TEMPERATURA_SUPERFICIE"],					
										"LAMINADO_UTILIZADO" => $proceso["LAMINADO_UTILIZADO"],
										"TEMPERATURA_CURADO" => $proceso["TEMPERATURA_CURADO"],
										"RESINA_UTILIZADA" => $proceso["RESINA_UTILIZADA"],
										"TIEMPO_CURADO" => $proceso["TIEMPO_CURADO"],	
										"VACIO" => $proceso["VACIO"],													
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
					
				}

				if($proceso["NOMBRE"] == "CURADO ADHESIVO"){
	
					$database->insert("TBL_CUSTOM_VINDGROUP_REPARACIONES_PROCESOS_CA",
									[
										"ID_INSTANCIA" => $INSTANCIA,
										"ID_AGRAVIO" => $id_agravio,
										"FECHA" => $proceso["FECHA"],
										"COMPLETADO" => $proceso["COMPLETADO"],
										"EXTRACCION_MAXIMA_CW" => $proceso["EXTRACCION_MAXIMA_CW"],
										"EXTRACCION_MINIMA_SW" => $proceso["EXTRACCION_MINIMA_SW"],
										"COMENTARIOS" => $proceso["COMENTARIOS"],
										"TEMPERATURA_AMBIENTE_INICIO" => $proceso["TEMPERATURA_AMBIENTE_INICIO"],
										"HUMEDAD_RELATIVA" => $proceso["HUMEDAD_RELATIVA"],												
										"TEMPERATURA_SUPERFICIE" => $proceso["TEMPERATURA_SUPERFICIE"],					
										"ADHESIVO_UTILIZADO" => $proceso["ADHESIVO_UTILIZADO"],
										"CANTIDAD_UTILIZADA" => $proceso["CANTIDAD_UTILIZADA"],
										"NUMERO_LOTE_ADHESIVO" => $proceso["NUMERO_LOTE_ADHESIVO"],										
										"CADUCIDAD_ADHESIVO" => $proceso["CADUCIDAD_ADHESIVO"],									
										"TEMPERATURA_CURADO" => $proceso["TEMPERATURA_CURADO"],
										"TIEMPO_CURADO" => $proceso["TIEMPO_CURADO"],													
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
					
				}

				if($proceso["NOMBRE"] == "APLICACIÓN DE RELLENO"){
	
					$database->insert("TBL_CUSTOM_VINDGROUP_REPARACIONES_PROCESOS_AR",
									[
										"ID_INSTANCIA" => $INSTANCIA,
										"ID_AGRAVIO" => $id_agravio,
										"FECHA" => $proceso["FECHA"],
										"COMPLETADO" => $proceso["COMPLETADO"],
										"EXTRACCION_MAXIMA_CW" => $proceso["EXTRACCION_MAXIMA_CW"],
										"EXTRACCION_MINIMA_SW" => $proceso["EXTRACCION_MINIMA_SW"],
										"COMENTARIOS" => $proceso["COMENTARIOS"],
										"TEMPERATURA_AMBIENTE_INICIO" => $proceso["TEMPERATURA_AMBIENTE_INICIO"],
										"HUMEDAD_RELATIVA" => $proceso["HUMEDAD_RELATIVA"],		
										"NUMERO_LOTE" => $proceso["NUMERO_LOTE"],
										"TEMPERATURA_SUPERFICIE" => $proceso["TEMPERATURA_SUPERFICIE"],	
										"SISTEMA_PINTURA" => $proceso["SISTEMA_PINTURA"],									
										"TEMPERATURA_CURADO" => $proceso["TEMPERATURA_CURADO"],											
										"CANTIDAD_UTILIZADA" => $proceso["CANTIDAD_UTILIZADA"],				
										"TIEMPO_CURADO" => $proceso["TIEMPO_CURADO"],														
										"FECHA_CADUCIDAD" => $proceso["FECHA_CADUCIDAD"],												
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
					
				}

				if($proceso["NOMBRE"] == "APLICACIÓN DE SELLADOR DE BORDE"){
	
					$database->insert("TBL_CUSTOM_VINDGROUP_REPARACIONES_PROCESOS_ASB",
									[
										"ID_INSTANCIA" => $INSTANCIA,
										"ID_AGRAVIO" => $id_agravio,
										"FECHA" => $proceso["FECHA"],
										"COMPLETADO" => $proceso["COMPLETADO"],
										"EXTRACCION_MAXIMA_CW" => $proceso["EXTRACCION_MAXIMA_CW"],
										"EXTRACCION_MINIMA_SW" => $proceso["EXTRACCION_MINIMA_SW"],
										"COMENTARIOS" => $proceso["COMENTARIOS"],
										"TEMPERATURA_AMBIENTE_INICIO" => $proceso["TEMPERATURA_AMBIENTE_INICIO"],
										"HUMEDAD_RELATIVA" => $proceso["HUMEDAD_RELATIVA"],		
										"NUMERO_LOTE" => $proceso["NUMERO_LOTE"],
										"TEMPERATURA_SUPERFICIE" => $proceso["TEMPERATURA_SUPERFICIE"],	
										"SELLADOR_BORDE" => $proceso["SELLADOR_BORDE"],									
										"TEMPERATURA_CURADO" => $proceso["TEMPERATURA_CURADO"],											
										"CANTIDAD_UTILIZADA" => $proceso["CANTIDAD_UTILIZADA"],				
										"TIEMPO_CURADO" => $proceso["TIEMPO_CURADO"],														
										"FECHA_CADUCIDAD" => $proceso["FECHA_CADUCIDAD"],												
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
					
				}

				if($proceso["NOMBRE"] == "APLICACIÓN DE PINTURA"){
	
					$database->insert("TBL_CUSTOM_VINDGROUP_REPARACIONES_PROCESOS_AP",
									[
										"ID_INSTANCIA" => $INSTANCIA,
										"ID_AGRAVIO" => $id_agravio,
										"FECHA" => $proceso["FECHA"],
										"COMPLETADO" => $proceso["COMPLETADO"],
										"EXTRACCION_MAXIMA_CW" => $proceso["EXTRACCION_MAXIMA_CW"],
										"EXTRACCION_MINIMA_SW" => $proceso["EXTRACCION_MINIMA_SW"],
										"COMENTARIOS" => $proceso["COMENTARIOS"],
										"TEMPERATURA_AMBIENTE_INICIO" => $proceso["TEMPERATURA_AMBIENTE_INICIO"],
										"HUMEDAD_RELATIVA" => $proceso["HUMEDAD_RELATIVA"],		
										"NUMERO_LOTE" => $proceso["NUMERO_LOTE"],
										"TEMPERATURA_SUPERFICIE" => $proceso["TEMPERATURA_SUPERFICIE"],	
										"TIPO_PINTADO" => $proceso["TIPO_PINTADO"],									
										"TEMPERATURA_CURADO" => $proceso["TEMPERATURA_CURADO"],											
										"CANTIDAD_UTILIZADA" => $proceso["CANTIDAD_UTILIZADA"],				
										"TIEMPO_CURADO" => $proceso["TIEMPO_CURADO"],														
										"FECHA_CADUCIDAD" => $proceso["FECHA_CADUCIDAD"],												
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
					
				}

			}

		}

		// Verificación de todos los procesos completados	

		foreach($procesos_reparacion as $proceso){

			if(filter_var($proceso["SELECTED"], FILTER_VALIDATE_BOOLEAN)){

				if($database->has($proceso["TABLA_PROCESO"],["ARCHIVADO" => 0, "COMPLETADO" => 0, "ID_AGRAVIO" => $id_agravio])){

					$completado = false;
					break;

				}	
				else{

					$completado = true;

				}

			}	

		}

		if($completado){
			$valor_completado = 1;
		}
		else{
			$valor_completado = 0;			
		}
		
		$database -> update( 	"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS",
									[
										"PROCESOS_COMPLETADO" => $valor_completado											
									],
									[
										"ID" => $id_agravio,
										"ID_INSTANCIA" => $INSTANCIA,
										"ID_COMPONENTE_AEROGENERADOR" => $data_general["ID_COMPONENTE_AEROGENERADOR"],
										"ID_PROYECTO" => $data_general["ID_PROYECTO"],
									]
							);	
		
		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}

		//Inserción de imagenes adjuntos en los procesos de reparación 
		foreach($procesos_reparacion as $proceso){

			if(filter_var($proceso["SELECTED"], FILTER_VALIDATE_BOOLEAN)){

				foreach($proceso["EVIDENCIA_FOTOGRAFICA"] as $evidencia){

					if(count($evidencia["IMAGENES"]) > 0){

						foreach($evidencia["IMAGENES"] as $imagen){

							if($imagen["ARCHIVADO"] == 0){

								$database->insert("TBL_CUSTOM_VINDGROUP_REPARACIONES_EVIDENCIA_FOTOGRAFICA",
								[
									"ID_INSTANCIA" => $INSTANCIA,
									"ID_AGRAVIO" => $id_agravio,
									"ID_PROCESO" => $imagen["ID_PROCESO"],
									"ID_EVIDENCIA" => $imagen["ID_EVIDENCIA"],
									"EVIDENCIA" => $imagen["EVIDENCIA"],
									"PRINCIPAL" => $imagen["PRINCIPAL"]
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

						}

					}

				}
			
			}

		}		

		// ANAÑDIR EL ORDEN DE LOS PROCESOS A LA BASE DE DATOS
		$nuevosProcesos = $data["NUEVO_ORDEN"];

			foreach ($nuevosProcesos as $proceso)
			{
					$database->insert("TBL_CUSTOM_VINDGROUP_ORDEN_PROCESOS",
					[
							"ID_INSTANCIA" => $proceso["ID_INSTANCIA"],
							"ID_PROYECTO" => $proceso["ID_PROYECTO"],
							"ID_COMPONENTE_AEROGENERADOR" => $proceso["ID_COMPONENTE_AEROGENERADOR"],
							"ID_DANIO" => $id_agravio,
							"ID_PROCESO" => $proceso["ID_PROCESO"],
							"ORDEN" => $proceso["ORDEN"],
							"PROCESOS" => $proceso["PROCESOS"]
					]);

					if($database->error()[2])
					{
							$codigo_error = $database->error()[1];
							$mensaje_error = $database->error()[2];
							return false;
					}
			}

		return true;
    }, true);
   
	if($mensaje_error == "")
    {
		$response = [
                        "response"=>"success", 
                        "title" => "¡Daño registrado exitosamente!", 
                        "message" => "El daño fue registrado correctamente con el identificador único en el sistema: <b> $id_agravio </b>"						
                    ];
    }
    else
    {
        $response = [
                        "response"=>"error",
                        "title" => "¡Registro no completado!", 
                        "message"=>"No se pudo realizar el registro del daño en pala.<br> Código de error: <strong>".
                                    $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                    " <br><strong>Intente recargar la página para llevar a cabo el proceso nuevamente y si esto no soluciona el error, contacte con su administrador de servicios.</strong>"
                    ];
    }

    print_r(json_encode($response));

}, $entidad."_post_reparaciones_palas_agravio");

//GET: OBTENER TODA LA INFORMACIÓN DE UN DAÑO/AGRAVIO DE UN COMPONENTE (TIPO PALA POR AHORA)
$router->map( 'GET', "$entidad/reparaciones/palas/agravio/", function(){
    global $database, $INSTANCIA, $USUARIO;

	$data["ID_PROYECTO"] = $_REQUEST["ID_PROYECTO"];
	$data["ID_COMPONENTE_AEROGENERADOR"] = $_REQUEST["ID_COMPONENTE_AEROGENERADOR"];
	$data["ID_DANIO"] = $_REQUEST["ID_DANIO"];

	$codigo_error = "";
    $mensaje_error = "";
	$info_agravio = array();

	$respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $INSTANCIA, &$data, &$num_resultados, $USUARIO, &$info_agravio) 
    {
		$id_proyecto = $data["ID_PROYECTO"];
		$id_componente_aerogenerador = $data["ID_COMPONENTE_AEROGENERADOR"];
		$id_danio = $data["ID_DANIO"];		

		if(!$id_proyecto || !$id_componente_aerogenerador || !$id_danio || $id_proyecto == 'null' || $id_componente_aerogenerador == 'null' || $id_danio == 'null')
		{
			$codigo_error = "VND-RPC-0010";
			$mensaje_error = "Error de parámetros recibidos para la consulta:";
			return false;
		}
		//Obtención de la relación aerogenerador/componente
		$aerogenerador_componente = $database -> get ( 	"TBL_CUSTOM_VINDGROUP_AEROGENERADORES_COMPONENTES", "*",
																		[
																			"ID" => $id_componente_aerogenerador,
																		]
		);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}

		//Obtención de los datos generales del proyecto (barra izquierda)
		$info_proyecto = $database->query("	SELECT 
										TBL_CUSTOM_VINDGROUP_PROYECTOS.ID AS ID_PROYECTO,
										TBL_CUSTOM_VINDGROUP_CLIENTES.NOMBRE_CONTACTO AS CLIENTE,
									
										-- POR REVISAR NOMBRE DE LA EMPRESA --
										TBL_CUSTOM_VINDGROUP_PROYECTOS.CONTRATISTA AS EMPRESA,
										TBL_CUSTOM_VINDGROUP_PROYECTOS.NOMBRE AS NOMBRE_PROYECTO,
										TBL_CUSTOM_VINDGROUP_AEROGENERADORES.NOMBRE AS NOMBRE_AERO,
										'-Por definir-' AS ALTURA,
									
										-- VERIFICAR SI ES EL MODELO
										TBL_CUSTOM_VINDGROUP_PARQUES.MODELO_DE_TURBINA AS MODELO,
										'-Por definir-' AS COMPONENTE,
										TBL_CUSTOM_VINDGROUP_AEROGENERADORES.NUMERO_SERIE,
									
										-- EXISTEN 3 FABRICANTES CUÁL PONER --
										TBL_CUSTOM_VINDGROUP_PROYECTOS.FABRICANTE AS FABRICANTE_1,
										TBL_CUSTOM_VINDGROUP_PARQUES.FABRICANTE AS FABRICANTE_2,
										TBL_CUSTOM_VINDGROUP_AEROGENERADORES.FABRICANTE AS FABRICANTE_3,
										'-Por definir-' AS LONGITUD,
									
										-- Cuál de las dos ocupar
										TBL_CUSTOM_VINDGROUP_SERVICIOS.NOMBRE AS TIPO_SERVICIO_1,
										TBL_CUSTOM_VINDGROUP_SERVICIOS.CATEGORIA AS TIPO_SERVICIO_2,
									
										-- Cual de las 2 ocupar
										TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ULTIMA_INSPECCION AS FECHA_INSPECCION_1,
										TBL_CUSTOM_VINDGROUP_AEROGENERADORES.PROXIMA_INSPECCION AS FECHA_INSPECCION_2,
									
										-- DEFINIR QUIEN ES EL RESPONSABLE EL ENCARGADO, TÉCNICO, SUPERVISOR
										TBL_CUSTOM_VINDGROUP_PROYECTOS.ENCARGADO_NOMBRE,
										TBL_CUSTOM_VINDGROUP_PROYECTOS.TECNICO_NOMBRE,
										TBL_CUSTOM_VINDGROUP_PROYECTOS.SUPERVISOR_NOMBRE,
										TBL_CUSTOM_VINDGROUP_REPORTES_FIRMA.ID AS ID_FIRMA,
										TBL_CUSTOM_VINDGROUP_REPORTES_FIRMA.ARCHIVO
									
									FROM TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES
									LEFT JOIN TBL_CUSTOM_VINDGROUP_AEROGENERADORES ON TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ID = TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES.ID_AEROGENERADOR
									LEFT JOIN TBL_CUSTOM_VINDGROUP_PROYECTOS ON TBL_CUSTOM_VINDGROUP_PROYECTOS.ID = TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES.ID_PROYECTO
									LEFT JOIN TBL_CUSTOM_VINDGROUP_CLIENTES ON TBL_CUSTOM_VINDGROUP_PROYECTOS.ID_CLIENTE = TBL_CUSTOM_VINDGROUP_CLIENTES.ID
									LEFT JOIN TBL_CUSTOM_VINDGROUP_PARQUES ON TBL_CUSTOM_VINDGROUP_PROYECTOS.ID_PARQUE = TBL_CUSTOM_VINDGROUP_PARQUES.ID
									LEFT JOIN TBL_CUSTOM_VINDGROUP_SERVICIOS ON TBL_CUSTOM_VINDGROUP_PROYECTOS.ID_SERVICIO = TBL_CUSTOM_VINDGROUP_SERVICIOS.ID
									LEFT JOIN TBL_CUSTOM_VINDGROUP_REPORTES_FIRMA ON TBL_CUSTOM_VINDGROUP_REPORTES_FIRMA.ID_PROYECTO = TBL_CUSTOM_VINDGROUP_PROYECTOS.ID
									
									WHERE TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES.ID_AEROGENERADOR = " . $aerogenerador_componente["ID_AEROGENERADOR"] ."
										AND TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES.ID_PROYECTO = ".$database->quote($id_proyecto)." 
										AND TBL_CUSTOM_VINDGROUP_PROYECTOS.ID_INSTANCIA = $INSTANCIA
										AND TBL_CUSTOM_VINDGROUP_PROYECTOS.ACTIVO = 1
	
		")->fetchAll(PDO::FETCH_ASSOC);

		$info_agravio["INFO_PROYECTO"] = $info_proyecto;

		//Obtención de los datos generales de un daño/agravio
		$detalle_agravio = $database -> get ( 	"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS",
												[
													"[><]TBL_CUSTOM_VINDGROUP_AEROGENERADORES_COMPONENTES " => ["ID_COMPONENTE_AEROGENERADOR" => "ID"],
													"[><]TBL_CUSTOM_VINDGROUP_COMPONENTES" => ["TBL_CUSTOM_VINDGROUP_AEROGENERADORES_COMPONENTES.ID_COMPONENTE" => "ID"],
													"[>]TBL_SUPERADMIN_USUARIOS" => ["TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.FIRMA_CALIDAD" => "ID"]
												],
												[
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.ID",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.ID_COMPONENTE_AEROGENERADOR",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.ID_PROYECTO",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.DANIO_COMPLETADO",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.COMENTARIOS_DANIO",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.HERRAMIENTAS_COMPLETADO",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.COMENTARIOS_HERRAMIENTAS",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.MATERIA_COMPLETADO",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.COMENTARIOS_MATERIA",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.INSUMOS_COMPLETADO",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.COMENTARIOS_INSUMOS",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.PROCESOS_COMPLETADO",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.SERIE",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.TIPO_REPARACION",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.HUMEDAD_RELATIVA",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.TEMPERATURA_AMBIENTE",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.CATEGORIZACION_DANIOS",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.PROFUNDIDAD",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.POSICION",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.RADIO_INICIO",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.RADIO_FIN",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.DIMENSIONES",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.BORDE",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.MODELO_AEROGENERADOR",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.MODELO_PALA",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.ALTURA_AERO",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.LONGITUD_AERO",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.FABRICANTE_AERO",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.COMPONENTE_AERO",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.FECHA_INSPECCION",
													"TBL_CUSTOM_VINDGROUP_COMPONENTES.NOMBRE (PALA)",
													"TBL_SUPERADMIN_USUARIOS.NOMBRE (FIRMA_CALIDAD)",
													
													
												],
												[
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.ID_INSTANCIA" => $INSTANCIA,
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.ID_COMPONENTE_AEROGENERADOR" => $id_componente_aerogenerador,
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.ID_PROYECTO" => $id_proyecto,
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.ARCHIVADO" => "0",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.ID" => $id_danio,
												]
		);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}
		//Obtener el nombre del usuario que esta trabajando en el daño Y agregarlo al detalle del daño
		$usuario = $database -> get ( 	"TBL_SUPERADMIN_USUARIOS",
										[
											"NOMBRE"
										],
										[
											"ID" => $USUARIO
										]
		);
		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}
		$detalle_agravio["USUARIO"] = $usuario["NOMBRE"];
		$info_agravio["GENERALES"] = $detalle_agravio;

		//Obtención de herramientas utilizadas
		$lista_herramientas = $database -> query ("	SELECT 
														TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_HERRAMIENTAS.ID,
														TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_HERRAMIENTAS.NOMBRE,
														CASE WHEN TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_HERRAMIENTAS.ID_AGRAVIO IS NOT NULL THEN TRUE ELSE FALSE END AS SELECTED

													FROM TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_HERRAMIENTAS 
													LEFT JOIN TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_HERRAMIENTAS 
														ON TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_HERRAMIENTAS.ID = TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_HERRAMIENTAS.ID_HERRAMIENTA 
														AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_HERRAMIENTAS.ARCHIVADO = 0
														AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_HERRAMIENTAS.ID_AGRAVIO = ".$database->quote($id_danio)." 

													WHERE TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_HERRAMIENTAS.ARCHIVADO = 0 
														AND TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_HERRAMIENTAS.ID_INSTANCIA = $INSTANCIA 
		")->fetchAll(PDO::FETCH_ASSOC);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}

		$lista_herramientas = array_map(function($elemento){
			$elemento["SELECTED"] = ($elemento["SELECTED"] == 1);
			return $elemento;
		}, $lista_herramientas);

		$info_agravio["HERRAMIENTAS"] = $lista_herramientas;

		//Obtención de insumos (sustancias químicas) utilizados
		$lista_sustancias = $database -> query ("	SELECT 
														TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_SUSTANCIAS.ID,
														TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_SUSTANCIAS.NOMBRE_SUSTANCIA,
														TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_SUSTANCIAS.DESCRIPCION,
                                                        TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_SUSTANCIAS.MARCAS AS MARCAS_SUSTANCIAS,
                                                        TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_SUSTANCIAS.MARCA AS MARCAS_SELECTED,
														CASE WHEN TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_SUSTANCIAS.ID_AGRAVIO IS NOT NULL THEN TRUE ELSE FALSE END AS SELECTED

													FROM TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_SUSTANCIAS 
													LEFT JOIN TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_SUSTANCIAS 
														ON TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_SUSTANCIAS.ID = TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_SUSTANCIAS.ID_SUSTANCIA 
														AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_SUSTANCIAS.ARCHIVADO = 0
														AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_SUSTANCIAS.ID_AGRAVIO = ".$database->quote($id_danio)." 

													WHERE TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_SUSTANCIAS.ARCHIVADO = 0 
														AND TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_SUSTANCIAS.ID_INSTANCIA = $INSTANCIA 
		")->fetchAll(PDO::FETCH_ASSOC);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}

		$lista_sustancias = array_map(function($elemento){
			$elemento["SELECTED"] = ($elemento["SELECTED"] == 1);
			return $elemento;
		}, $lista_sustancias);

		foreach ($lista_sustancias as $key => $value) {
            $lista_sustancias[$key]["MARCAS_ARREGLO"] = explode(', ', $lista_sustancias[$key]["MARCAS_SUSTANCIAS"]);
        }

		$info_agravio["SUSTANCIAS"] = $lista_sustancias;

		//Obtención de insumos (telas) utilizados
		$lista_telas = $database -> query ("	SELECT 
													TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_TELAS.ID,
													TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_TELAS.NOMBRE,
													TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_TELAS.DESCRIPCION,
                                                    TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_TELAS.MEDIDA AS MEDIDAS_TELA,
                                                    TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_TELAS.MEDIDA AS MEDIDA_SELECTED,
                                                    TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_TELAS.UNIDAD_MEDIDA,
													TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_TELAS.UNIDAD_MEDIDA AS UNIDAD_MEDIDA_SELECTED,
													CASE WHEN TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_TELAS.ID_AGRAVIO IS NOT NULL THEN TRUE ELSE FALSE END AS SELECTED

												FROM TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_TELAS 
												LEFT JOIN TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_TELAS 
													ON TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_TELAS.ID = TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_TELAS.ID_TELA 
													AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_TELAS.ARCHIVADO = 0 
													AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_TELAS.ID_AGRAVIO = ".$database->quote($id_danio)."

												WHERE TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_TELAS.ARCHIVADO = 0 
													AND TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_TELAS.ID_INSTANCIA = $INSTANCIA 
		")->fetchAll(PDO::FETCH_ASSOC);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}

		$lista_telas = array_map(function($elemento){
			$elemento["SELECTED"] = ($elemento["SELECTED"] == 1);
			return $elemento;
		}, $lista_telas);

		foreach ($lista_telas as $key => $value) {
            $lista_telas[$key]["MEDIDA_ARREGLO"] = explode(', ', $lista_telas[$key]["MEDIDAS_TELA"]);
        }

		$info_agravio["TELAS"] = $lista_telas;

		//Obtención de materiales/consumibles utilizados
		$lista_consumibles = $database -> query ("	SELECT 
														TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_CONSUMIBLES.ID,
														TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_CONSUMIBLES.NOMBRE_CONSUMIBLE,
														TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_CONSUMIBLES.NUMERO_SERIE,
														TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_CONSUMIBLES.NUMERO_LOTE,
														TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_CONSUMIBLES.FECHA_CADUCIDAD,
														TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_CONSUMIBLES.CANTIDAD_UTILIZADA,
														CASE WHEN TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_CONSUMIBLES.ID_AGRAVIO IS NOT NULL THEN TRUE ELSE FALSE END AS SELECTED

													FROM TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_CONSUMIBLES 
													LEFT JOIN TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_CONSUMIBLES 
														ON TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_CONSUMIBLES.ID = TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_CONSUMIBLES.ID_CONSUMIBLE 
														AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_CONSUMIBLES.ARCHIVADO = 0
														AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_CONSUMIBLES.ID_AGRAVIO = ".$database->quote($id_danio)." 

													WHERE TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_CONSUMIBLES.ARCHIVADO = 0 
														AND TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_CONSUMIBLES.ID_INSTANCIA = $INSTANCIA 
		")->fetchAll(PDO::FETCH_ASSOC);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}

		$lista_consumibles = array_map(function($elemento){
			$elemento["SELECTED"] = ($elemento["SELECTED"] == 1);
			return $elemento;
		}, $lista_consumibles);

		$info_agravio["CONSUMIBLES"] = $lista_consumibles;

		// OBTENER EL NOMBRE DE LOS PROCESOS EN ORDEN
		$orden_procesos = $database->select("TBL_CUSTOM_VINDGROUP_ORDEN_PROCESOS",
				["PROCESOS"],
				[
						"ID_PROYECTO" => $data["ID_PROYECTO"],
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_COMPONENTE_AEROGENERADOR" => $data["ID_COMPONENTE_AEROGENERADOR"],
						"ID_DANIO" => $data["ID_DANIO"],
						"ORDER" => ["ORDEN" => "ASC"]
				]);

		$procesos_nombres = array_column($orden_procesos, 'PROCESOS');

		if(!empty($procesos_nombres))
		{
				$lista_procesos = [];
				foreach ($procesos_nombres as $nombre_proceso)
				{
						$proceso_info = $database->select("TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_PROCESOS", "*",
							[
								"NOMBRE" => $nombre_proceso,
								"ARCHIVADO" => 0
							]
						);
						if(!empty($proceso_info))
						{
							$lista_procesos = array_merge($lista_procesos, $proceso_info);
						}
				}
		}
		else
		{
			$lista_procesos = $database->select("TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_PROCESOS", "*",
				[
					"ARCHIVADO" => 0
				]
			);
		}

		$error_info = $database->error();
		if($error_info[2])
		{
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
		}

		foreach($lista_procesos as $key => $proceso){

			$lista_procesos[$key]["EVIDENCIA_FOTOGRAFICA"] = $database->select("TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_EVIDENCIA_FOTOGRAFICA","*",["ARCHIVADO" => 0]);

			$error_info = $database->error();

			if ($error_info[2])
			{
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
			}

			foreach($lista_procesos[$key]["EVIDENCIA_FOTOGRAFICA"] as $key1 => $evidencia){

				$lista_procesos[$key]["EVIDENCIA_FOTOGRAFICA"][$key1]["IMAGENES"] = $database->select("TBL_CUSTOM_VINDGROUP_REPARACIONES_EVIDENCIA_FOTOGRAFICA","*",["ARCHIVADO" => 0, "ID_AGRAVIO" => $id_danio, "ID_PROCESO" => $proceso["ID_PROCESO"], "ID_EVIDENCIA" => $evidencia["ID"]]);

				$error_info = $database->error();

				if ($error_info[2])
				{
					$codigo_error = $error_info[1];
					$mensaje_error = $error_info[2];
					return false;
				}

			}
		}

		foreach($lista_procesos as $index => $proceso){

			$existe = $database->has($proceso["TABLA_PROCESO"], ["ARCHIVADO" => 0, "ID_AGRAVIO" => $id_danio]);
			
			$error_info = $database->error();

			if ($error_info[2])
			{
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
			}

			$lista_procesos[$index]["SELECTED"] = $existe;

			$lista_procesos[$index]["COMPLETADO"] = 0;

			if($existe){
				$arr1 = $database->get($proceso["TABLA_PROCESO"],"*",["ARCHIVADO" => 0, "ID_AGRAVIO" => $id_danio]);
				$lista_procesos[$index] = array_merge($lista_procesos[$index], $arr1);
			}

		}

		$info_agravio["PROCESOS"] = $lista_procesos;

		// Falta definir aquí la parte de imágenes
		
		return true;
    }, true);
   
	if($mensaje_error == "")
    {
		$response = [
                        "response"=>"success", 
                        "data" => $info_agravio
                    ];
    }
    else
    {
        $response = [
						"response"=>"error",
						"title" => "¡No se pudieron obtener los datos!", 
						"message"=>"No se pudo obtener los datos del daño/agravio del componente.<br> Código de error: <strong>".
						$codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
						" <br><strong>Intente recargar la página y si esto no soluciona el error, contacte con su administrador de servicios.</strong>"
                    ];
    }

    print_r(json_encode($response));

}, $entidad."_get_reparaciones_palas_agravio");

//GET: OBTENER TODA LA INFORMACIÓN DE UN DAÑO/AGRAVIO DE UN COMPONENTE (INFORMACIÓN DEL PROYECTO) (TIPO PALA POR AHORA)
$router->map( 'GET', "$entidad/reparaciones/palas/agravio/info_proyecto/", function(){
    global $database, $INSTANCIA, $USUARIO;

	$data["ID_PROYECTO"] = $_REQUEST["ID_PROYECTO"];
	$data["ID_COMPONENTE_AEROGENERADOR"] = $_REQUEST["ID_COMPONENTE_AEROGENERADOR"];

	$codigo_error = "";
    $mensaje_error = "";
	$info_proyecto = null;

	$respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $INSTANCIA, &$data, &$num_resultados, &$info_proyecto) 
    {
		$id_proyecto = $data["ID_PROYECTO"];
		$id_componente_aerogenerador = $data["ID_COMPONENTE_AEROGENERADOR"];

		if(!$id_proyecto || !$id_componente_aerogenerador || $id_proyecto == 'null' || $id_componente_aerogenerador == 'null')
		{
			$codigo_error = "VND-RPC-0011";
			$mensaje_error = "Error de parámetros recibidos para la consulta:";
			return false;
		}
		//Obtención de la relación aerogenerador/componente
		$aerogenerador_componente = $database -> get ( 	"TBL_CUSTOM_VINDGROUP_AEROGENERADORES_COMPONENTES", "*",
														[
															"ID" => $id_componente_aerogenerador,
														]
		);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}
		//Obtención de los datos generales del proyecto (barra izquierda)
		$info_proyecto = $database->query("	SELECT 
											TBL_CUSTOM_VINDGROUP_PROYECTOS.ID AS ID_PROYECTO,
											TBL_CUSTOM_VINDGROUP_CLIENTES.NOMBRE_CONTACTO AS CLIENTE,
										
											-- POR REVISAR NOMBRE DE LA EMPRESA --
											TBL_CUSTOM_VINDGROUP_PROYECTOS.CONTRATISTA AS EMPRESA,
											TBL_CUSTOM_VINDGROUP_PROYECTOS.NOMBRE AS NOMBRE_PROYECTO,
											TBL_CUSTOM_VINDGROUP_AEROGENERADORES.NOMBRE AS NOMBRE_AERO,
											'-Por definir-' AS ALTURA,
										
											-- VERIFICAR SI ES EL MODELO
											TBL_CUSTOM_VINDGROUP_PARQUES.MODELO_DE_TURBINA AS MODELO,
											'-Por definir-' AS COMPONENTE,
											TBL_CUSTOM_VINDGROUP_AEROGENERADORES.NUMERO_SERIE,
										
											-- EXISTEN 3 FABRICANTES CUÁL PONER --
											TBL_CUSTOM_VINDGROUP_PROYECTOS.FABRICANTE AS FABRICANTE_1,
											TBL_CUSTOM_VINDGROUP_PARQUES.FABRICANTE AS FABRICANTE_2,
											TBL_CUSTOM_VINDGROUP_AEROGENERADORES.FABRICANTE AS FABRICANTE_3,
											'-Por definir-' AS LONGITUD,
										
											-- Cuál de las dos ocupar
											TBL_CUSTOM_VINDGROUP_SERVICIOS.NOMBRE AS TIPO_SERVICIO_1,
											TBL_CUSTOM_VINDGROUP_SERVICIOS.CATEGORIA AS TIPO_SERVICIO_2,
										
											-- Cual de las 2 ocupar
											TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ULTIMA_INSPECCION AS FECHA_INSPECCION_1,
											TBL_CUSTOM_VINDGROUP_AEROGENERADORES.PROXIMA_INSPECCION AS FECHA_INSPECCION_2,
										
											-- DEFINIR QUIEN ES EL RESPONSABLE EL ENCARGADO, TÉCNICO, SUPERVISOR
											TBL_CUSTOM_VINDGROUP_PROYECTOS.ENCARGADO_NOMBRE,
											TBL_CUSTOM_VINDGROUP_PROYECTOS.TECNICO_NOMBRE,
											TBL_CUSTOM_VINDGROUP_PROYECTOS.SUPERVISOR_NOMBRE,
											TBL_CUSTOM_VINDGROUP_REPORTES_FIRMA.ID AS ID_FIRMA,
											TBL_CUSTOM_VINDGROUP_REPORTES_FIRMA.ARCHIVO
										
										FROM TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES
										LEFT JOIN TBL_CUSTOM_VINDGROUP_AEROGENERADORES ON TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ID = TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES.ID_AEROGENERADOR
										LEFT JOIN TBL_CUSTOM_VINDGROUP_PROYECTOS ON TBL_CUSTOM_VINDGROUP_PROYECTOS.ID = TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES.ID_PROYECTO
										LEFT JOIN TBL_CUSTOM_VINDGROUP_CLIENTES ON TBL_CUSTOM_VINDGROUP_PROYECTOS.ID_CLIENTE = TBL_CUSTOM_VINDGROUP_CLIENTES.ID
										LEFT JOIN TBL_CUSTOM_VINDGROUP_PARQUES ON TBL_CUSTOM_VINDGROUP_PROYECTOS.ID_PARQUE = TBL_CUSTOM_VINDGROUP_PARQUES.ID
										LEFT JOIN TBL_CUSTOM_VINDGROUP_SERVICIOS ON TBL_CUSTOM_VINDGROUP_PROYECTOS.ID_SERVICIO = TBL_CUSTOM_VINDGROUP_SERVICIOS.ID
										LEFT JOIN TBL_CUSTOM_VINDGROUP_REPORTES_FIRMA ON TBL_CUSTOM_VINDGROUP_REPORTES_FIRMA.ID_PROYECTO = TBL_CUSTOM_VINDGROUP_PROYECTOS.ID
										
										WHERE TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES.ID_AEROGENERADOR = " . $aerogenerador_componente["ID_AEROGENERADOR"] ." 
											AND TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES.ID_PROYECTO = ".$database->quote($id_proyecto)." 
											AND TBL_CUSTOM_VINDGROUP_PROYECTOS.ID_INSTANCIA = $INSTANCIA
											AND TBL_CUSTOM_VINDGROUP_PROYECTOS.ACTIVO = 1
	
		")->fetchAll(PDO::FETCH_ASSOC);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}

	}, true);
   
	if($mensaje_error == "")
    {
		$response = [
                        "response"=>"success", 
                        "data" => $info_proyecto						
                    ];
    }
    else
    {
        $response = [
						"response"=>"error",
						"title" => "¡No se pudieron obtener los datos!", 
						"message"=>"No se pudieron obtener los datos del proyecto y aerogenerador.<br> Código de error: <strong>".
						$codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
						" <br><strong>Intente recargar la página y si esto no soluciona el error, contacte con su administrador de servicios.</strong>"
                    ];
    }

    print_r(json_encode($response));

}, $entidad."_get_reparaciones_palas_agravio_info_proyecto");

//UPDATE: REGISTRAR DAÑO/AGRAVIO DE UN COMPONENTE (TIPO PALA POR AHORA)
$router->map( 'PUT', "$entidad/reparaciones/palas/agravio/", function(){
    global $database, $INSTANCIA, $USUARIO;

	$data = file_get_contents('php://input');
	$data = json_decode($data, true);

	$codigo_error = "";
    $mensaje_error = "";
	$id_agravio = null;
	$completado = false;

	$respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $INSTANCIA, &$data, &$completado, &$num_resultados, $USUARIO, &$id_agravio) 
    {
		$data_general = $data["DATA_GENERAL"];
		$data_agravio = $data["DATA_AGRAVIO"];
		$id_agravio = $data_general["ID"];
		//verificar si el daño/agravio esta en revisión por calidad
		$check_calidad_agra = 0;
		if($data_agravio["DANIO_COMPLETADO"] !=0 || $data_agravio["HERRAMIENTAS_COMPLETADO"] !=0 || $data_agravio["INSUMOS_COMPLETADO"] !=0 || $data_agravio["MATERIA_COMPLETADO"] !=0)
		{
			$check_calidad_agra = 1;
		}

		$proce = $data["PROCESOS"];
		$check_calidad_pro = 0; // Establece inicialmente a 0

		foreach ($proce as $proceso) {
			if ($proceso["SELECTED"] === true && $proceso["COMPLETADO"] != 0) {
				$check_calidad_pro = 1; // Si encuentra un proceso seleccionado, establece a 1
				break; // Sal del bucle tan pronto como encuentres uno seleccionado
			}
		}

		// Luego, verifica si $check_calidad_pro y $check_calidad_agra son ambos 1
		$check_calidad = 0;
		if ($check_calidad_pro == 1 || $check_calidad_agra == 1) {
			$check_calidad = 1;
		}
		//Actualización de los datos generales del daño/agravio
		$database -> update( 	"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS",
								[
									"CONTROL_CALIDAD" => $check_calidad,
									"DANIO_COMPLETADO" => $data_agravio["DANIO_COMPLETADO"],
									"HERRAMIENTAS_COMPLETADO" => $data_agravio["HERRAMIENTAS_COMPLETADO"],
									"INSUMOS_COMPLETADO" => $data_agravio["INSUMOS_COMPLETADO"],
									"MATERIA_COMPLETADO" => $data_agravio["MATERIA_COMPLETADO"],
									"COMENTARIOS_DANIO" => $data_agravio["COMENTARIOS_DANIO"],
									"COMENTARIOS_HERRAMIENTAS" => $data_agravio["COMENTARIOS_HERRAMIENTAS"],
									"COMENTARIOS_MATERIA" => $data_agravio["COMENTARIOS_MATERIA"],
									"COMENTARIOS_INSUMOS" => $data_agravio["COMENTARIOS_INSUMOS"],
									"SERIE" => $data_agravio["SERIE"],
									"TIPO_REPARACION" => $data_agravio["TIPO_REPARACION"],
									"HUMEDAD_RELATIVA" => $data_agravio["HUMEDAD_RELATIVA"],
									"TEMPERATURA_AMBIENTE" => $data_agravio["TEMPERATURA_AMBIENTE"],
									"CATEGORIZACION_DANIOS" => $data_agravio["CATEGORIZACION_DANIOS"],
									"FECHA_INSPECCION" => $data_agravio["FECHA_INSPECCION"],
									"DESCRIPCION" => "Daño en pala",
									"PROFUNDIDAD" => $data_agravio["PROFUNDIDAD"],
									"POSICION" => $data_agravio["POSICION"],
									"RADIO_INICIO" => $data_agravio["RADIO_INICIO"],
									"RADIO_FIN" => $data_agravio["RADIO_FIN"],
									"DIMENSIONES" => $data_agravio["DIMENSIONES"],
									"BORDE" => $data_agravio["BORDE"],
									"MODELO_AEROGENERADOR" => $data_agravio["MODELO_AEROGENERADOR"],
									"MODELO_PALA" => $data_agravio["MODELO_PALA"],
									"ALTURA_AERO" => $data_agravio["ALTURA_AERO"],
									"LONGITUD_AERO" => $data_agravio["LONGITUD_AERO"],
									"FABRICANTE_AERO" => $data_agravio["FABRICANTE_AERO"],
									"COMPONENTE_AERO" => $data_agravio["COMPONENTE_AERO"],
									"USUARIO_ACTUALIZACION" => $USUARIO,
								],
								[
									"ID" => $id_agravio,
									"ID_INSTANCIA" => $INSTANCIA,
									"ID_COMPONENTE_AEROGENERADOR" => $data_general["ID_COMPONENTE_AEROGENERADOR"],
									"ID_PROYECTO" => $data_general["ID_PROYECTO"],
								]
		);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}

		//Inserción de herramientas utilizadas
		$data_herramientas = $data["DATA_HERRAMIENTAS"];
		if(!$data_herramientas)
		{
			$codigo_error = "VND-RPC-0012";
			$mensaje_error = "Hubo un problema con el envío de herramientas utilizadas";
			return false;
		}

		foreach ($data_herramientas as $herramienta)
		{
			$herramienta_bd = $database->get( "TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_HERRAMIENTAS", "*",
												[
													"ID_INSTANCIA" => $INSTANCIA,
													"ID_AGRAVIO" => $id_agravio,
													"ID_HERRAMIENTA" => $herramienta["ID"],
												]
			);
			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
			}

			if($herramienta_bd)
			{
				$columnas_x_actualizar = [];
				if(filter_var($herramienta["SELECTED"], FILTER_VALIDATE_BOOLEAN))
				{
					if($herramienta_bd["ARCHIVADO"] == 0)
						$columnas_x_actualizar = 	[
														"USUARIO_ACTUALIZACION" => $USUARIO,
													];
					else
						$columnas_x_actualizar = 	[
														"ARCHIVADO" => "0",
														"FECHA_CREACION" => Medoo\Medoo::raw('NOW()'),
														"USUARIO_CREACION" => $USUARIO,
														"USUARIO_ACTUALIZACION" => "sys",
													];
				}
				else
				{
					$columnas_x_actualizar = 	[
													"ARCHIVADO" => "1",
													"USUARIO_ACTUALIZACION" => $USUARIO,
												];
				}

				$database -> update ( 	"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_HERRAMIENTAS",
										$columnas_x_actualizar,
										[
											"ID_INSTANCIA" => $INSTANCIA,
											"ID_AGRAVIO" => $id_agravio,
											"ID_HERRAMIENTA" => $herramienta["ID"]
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
			else
			{
				if(filter_var($herramienta["SELECTED"], FILTER_VALIDATE_BOOLEAN))
				{
					$database -> insert ( 	"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_HERRAMIENTAS",
											[
												"ID_INSTANCIA" => $INSTANCIA,
												"ID_AGRAVIO" => $id_agravio,
												"ID_HERRAMIENTA" => $herramienta["ID"],
												"USUARIO_CREACION" => $USUARIO,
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
			}
		}

   	// VERIFICAR Y ACTUALIZAR EL ORDEN DE LOS PROCESOS
    $procesos = $data['NUEVO_ORDEN'];

    foreach($procesos as $proceso)
    {
    	// Verificar si el proceso ya existe en la base de datos
      $proceso_existente = $database->get("TBL_CUSTOM_VINDGROUP_ORDEN_PROCESOS", "*",
      	[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_PROYECTO" => $data_general["ID_PROYECTO"],
					"ID_COMPONENTE_AEROGENERADOR" => $data_general["ID_COMPONENTE_AEROGENERADOR"],
					"ID_PROCESO" => $proceso["ID_PROCESO"],
					"ID_DANIO" => $id_agravio
        ]
      );

      $error_info = $database->error();
      if($error_info[2])
      {
      	$codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
        return false;
      }

      if($proceso_existente)
      {
      	// Si el proceso existe, actualizarlo
        $actualizado = $database->update("TBL_CUSTOM_VINDGROUP_ORDEN_PROCESOS",
        [
        	"ORDEN" => $proceso["ORDEN"],
          "PROCESOS" => $proceso["PROCESOS"],
        ],
        [
        	"ID_INSTANCIA" => $INSTANCIA,
          "ID_PROYECTO" => $data_general["ID_PROYECTO"],
          "ID_COMPONENTE_AEROGENERADOR" => $data_general["ID_COMPONENTE_AEROGENERADOR"],
          "ID_PROCESO" => $proceso["ID_PROCESO"],
          "ID_DANIO" => $id_agravio
        ]);

        if(!$actualizado)
        {
        	$error_info = $database->error();
          $codigo_error = $error_info[1];
          $mensaje_error = $error_info[2];
          return false;
        }
      }
      else
      {
      	// Si el proceso no existe, insertarlo
      	$database->insert("TBL_CUSTOM_VINDGROUP_ORDEN_PROCESOS",
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_PROYECTO" => $data_general["ID_PROYECTO"],
					"ID_COMPONENTE_AEROGENERADOR" => $data_general["ID_COMPONENTE_AEROGENERADOR"],
					"ID_DANIO" => $id_agravio,
					"ID_PROCESO" => $proceso["ID_PROCESO"],
					"ORDEN" => $proceso["ORDEN"],
					"PROCESOS" => $proceso["PROCESOS"]
      	]);

				$error_info = $database->error();

				if($error_info[2])
				{
					$codigo_error = $error_info[1];
					$mensaje_error = $error_info[2];
					return false;
				}
    	}
  	}

		//Inserción de insumos (sustancias químicas) utilizados
		$data_sustancias = $data["DATA_SUSTANCIAS"];

		if(!$data_sustancias)
		{
			$codigo_error = "VND-RPC-0013";
			$mensaje_error = "Hubo un problema con el envío de sustancias utilizadas";
			return false;
		}

		foreach ($data_sustancias as $sustancia)
		{
			$sustancia_bd = $database->get( "TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_SUSTANCIAS", "*",
												[
													"ID_INSTANCIA" => $INSTANCIA,
													"ID_AGRAVIO" => $id_agravio,
													"ID_SUSTANCIA" => $sustancia["ID"],
												]
			);
			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
			}

			if($sustancia_bd)
			{
				$columnas_x_actualizar = [];
				if(filter_var($sustancia["SELECTED"], FILTER_VALIDATE_BOOLEAN))
				{
					if($sustancia_bd["ARCHIVADO"] == 0)
					{
						$columnas_x_actualizar = 	[
														"MARCA" => $sustancia["MARCAS_SELECTED"] ? $sustancia["MARCAS_SELECTED"] : null,
														"USUARIO_ACTUALIZACION" => $USUARIO,
														
													];
						if($sustancia["MARCAS_SELECTED"] == $sustancia_bd["MARCA"])
							unset($columnas_x_actualizar["MARCA"]);
					}
					else
						$columnas_x_actualizar = 	[
														"MARCA" => $sustancia["MARCAS_SELECTED"],
														"ARCHIVADO" => "0",
														"FECHA_CREACION" => Medoo\Medoo::raw('NOW()'),
														"USUARIO_CREACION" => $USUARIO,
														"USUARIO_ACTUALIZACION" => "sys",
													];
				}
				else
				{
					$columnas_x_actualizar = 	[
													"ARCHIVADO" => "1",
													"USUARIO_ACTUALIZACION" => $USUARIO,
												];
				}

				$database -> update ( 	"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_SUSTANCIAS",
										$columnas_x_actualizar,
										[
											"ID_INSTANCIA" => $INSTANCIA,
											"ID_AGRAVIO" => $id_agravio,
											"ID_SUSTANCIA" => $sustancia["ID"]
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
			else
			{
				if(filter_var($sustancia["SELECTED"], FILTER_VALIDATE_BOOLEAN))
				{
					$database -> insert ( 	"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_SUSTANCIAS",
											[
												"ID_INSTANCIA" => $INSTANCIA,
												"ID_AGRAVIO" => $id_agravio,
												"ID_SUSTANCIA" => $sustancia["ID"],
												"MARCA" => $sustancia["MARCAS_SELECTED"] != null ? $sustancia["MARCAS_SELECTED"] : "",
												"USUARIO_CREACION" => $USUARIO,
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
			}
		}

		//Inserción de insumos (telas) utilizados
		$data_telas = $data["DATA_TELAS"];

		if(!$data_telas)
		{
			$codigo_error = "VND-RPC-0014";
			$mensaje_error = "Hubo un problema con el envío de telas utilizadas";
			return false;
		}

		foreach ($data_telas as $tela)
		{
			$tela_bd = $database->get( "TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_TELAS", "*",
												[
													"ID_INSTANCIA" => $INSTANCIA,
													"ID_AGRAVIO" => $id_agravio,
													"ID_TELA" => $tela["ID"],
												]
			);
			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
			}

			if($tela_bd)
			{
				$columnas_x_actualizar = [];
				if(filter_var($tela["SELECTED"], FILTER_VALIDATE_BOOLEAN))
				{
					if($tela_bd["ARCHIVADO"] == 0)
					{
						$columnas_x_actualizar = 	[
														"UNIDAD_MEDIDA" => $tela["UNIDAD_MEDIDA_SELECTED"],
														"MEDIDA" => $tela["MEDIDA_SELECTED"],
														"USUARIO_ACTUALIZACION" => $USUARIO,
													];
						if($tela["MEDIDA_SELECTED"] == $tela_bd["MEDIDA"])
							unset($columnas_x_actualizar["MEDIDA"]);
						if($tela["UNIDAD_MEDIDA_SELECTED"] == $tela_bd["UNIDAD_MEDIDA"])
							unset($columnas_x_actualizar["UNIDAD_MEDIDA"]);
					}
					else
						$columnas_x_actualizar = 	[
														"UNIDAD_MEDIDA" => $tela["UNIDAD_MEDIDA_SELECTED"],
														"MEDIDA" => $tela["UNIDAD_MEDIDA_SELECTED"],
														"ARCHIVADO" => "0",
														"FECHA_CREACION" => Medoo\Medoo::raw('NOW()'),
														"USUARIO_CREACION" => $USUARIO,
														"USUARIO_ACTUALIZACION" => "sys",
													];
				}
				else
				{
					$columnas_x_actualizar = 	[
													"ARCHIVADO" => "1",
													"USUARIO_ACTUALIZACION" => $USUARIO,
												];
				}

				$database -> update ( 	"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_TELAS",
										$columnas_x_actualizar,
										[
											"ID_INSTANCIA" => $INSTANCIA,
											"ID_AGRAVIO" => $id_agravio,
											"ID_TELA" => $tela["ID"]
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
			else
			{
				if(filter_var($tela["SELECTED"], FILTER_VALIDATE_BOOLEAN))
				{
					if(!$tela["MEDIDA_SELECTED"]){
						$tela["MEDIDA_SELECTED"] = '';
					}
					
					$database -> insert ( 	"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_TELAS",
											[
												"ID_INSTANCIA" => $INSTANCIA,
												"ID_AGRAVIO" => $id_agravio,
												"ID_TELA" => $tela["ID"],
												"MEDIDA" => $tela["MEDIDA_SELECTED"] != null ? $tela["MEDIDA_SELECTED"] : "",
												"UNIDAD_MEDIDA" => $tela["UNIDAD_MEDIDA_SELECTED"] != null ? $tela["UNIDAD_MEDIDA_SELECTED"] : "",
												"USUARIO_CREACION" => $USUARIO,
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
			}
		}

		//Inserción de materiales/consumibles utilizados
		$data_consumibles = $data["DATA_CONSUMIBLES"];

		if(!$data_consumibles)
		{
			$codigo_error = "VND-RPC-0015";
			$mensaje_error = "Hubo un problema con el envío de materiales consumibles utilizados";
			return false;
		}

		foreach ($data_consumibles as $consumible)
		{
			$consumible_bd = $database->get( "TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_CONSUMIBLES", "*",
												[
													"ID_INSTANCIA" => $INSTANCIA,
													"ID_AGRAVIO" => $id_agravio,
													"ID_CONSUMIBLE" => $consumible["ID"],
												]
			);
			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
			}

			if($consumible_bd)
			{
				$columnas_x_actualizar = [];
				if(filter_var($consumible["SELECTED"], FILTER_VALIDATE_BOOLEAN))
				{
					if($consumible_bd["ARCHIVADO"] == 0)
						$columnas_x_actualizar = 	[
														"NUMERO_SERIE" => $consumible["NUMERO_SERIE"],
														"NUMERO_LOTE" => $consumible["NUMERO_LOTE"],
														"FECHA_CADUCIDAD" => $consumible["FECHA_CADUCIDAD"],
														"CANTIDAD_UTILIZADA" => $consumible["CANTIDAD_UTILIZADA"],	
														"USUARIO_ACTUALIZACION" => $USUARIO,
													];
					else
						$columnas_x_actualizar = 	[
														"NUMERO_SERIE" => $consumible["NUMERO_SERIE"],
														"NUMERO_LOTE" => $consumible["NUMERO_LOTE"],
														"FECHA_CADUCIDAD" => $consumible["FECHA_CADUCIDAD"],
														"CANTIDAD_UTILIZADA" => $consumible["CANTIDAD_UTILIZADA"],	
														"ARCHIVADO" => "0",
														"FECHA_CREACION" => Medoo\Medoo::raw('NOW()'),
														"USUARIO_CREACION" => $USUARIO,
														"USUARIO_ACTUALIZACION" => "sys",
													];
				}
				else
				{
					$columnas_x_actualizar = 	[
													"ARCHIVADO" => "1",
													"USUARIO_ACTUALIZACION" => $USUARIO,
												];
				}

				$database -> update ( 	"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_CONSUMIBLES",
										$columnas_x_actualizar,
										[
											"ID_INSTANCIA" => $INSTANCIA,
											"ID_AGRAVIO" => $id_agravio,
											"ID_CONSUMIBLE" => $consumible["ID"]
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
			else
			{
				if(filter_var($consumible["SELECTED"], FILTER_VALIDATE_BOOLEAN))
				{
					$database -> insert ( 	"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_CONSUMIBLES",
											[
												"ID_INSTANCIA" => $INSTANCIA,
												"ID_AGRAVIO" => $id_agravio,
												"ID_CONSUMIBLE" => $consumible["ID"],
												"NUMERO_SERIE" => $consumible["NUMERO_SERIE"],
												"NUMERO_LOTE" => $consumible["NUMERO_LOTE"],
												"FECHA_CADUCIDAD" => $consumible["FECHA_CADUCIDAD"],
												"CANTIDAD_UTILIZADA" => $consumible["CANTIDAD_UTILIZADA"],	
												"USUARIO_CREACION" => $USUARIO,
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
			}
		}

		//Inserción de procesos de reparación
		$procesos_reparacion = $data["PROCESOS"];

		if(!$procesos_reparacion){
			$codigo_error = "VND-RPC-0009";
			$mensaje_error = "Hubo un problema con el envío de procesos de reparación empleados";
			return false;
		}

		foreach($procesos_reparacion as $proceso){
			
			$proceso_bd = $database->get($proceso["TABLA_PROCESO"], "*", 
										[
											"ID_AGRAVIO" => $id_agravio, 
											"ARCHIVADO" => 0, 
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

			if($proceso_bd){

				$columnas_x_actualizar = [];

				if(filter_var($proceso["SELECTED"], FILTER_VALIDATE_BOOLEAN))
				{

					if($proceso["NOMBRE"] == "EVALUACIÓN PREVIA DE LA REPARACIÓN"){
		
						$columnas_x_actualizar = 	[
														"COMPLETADO" => $proceso["COMPLETADO"],
														"COMENTARIOS_CALIDAD" => $proceso["COMENTARIOS_CALIDAD"],
														"FECHA" => $proceso["FECHA"],
														"EXTRACCION_MAXIMA_CW" => $proceso["EXTRACCION_MAXIMA_CW"],
														"EXTRACCION_MINIMA_SW" => $proceso["EXTRACCION_MINIMA_SW"],
														"HUMEDAD_RELATIVA" => $proceso["HUMEDAD_RELATIVA"],
														"TEMPERATURA_AMBIENTE_INICIO" => $proceso["TEMPERATURA_AMBIENTE_INICIO"],
														"PROFUNDIDAD" => $proceso["PROFUNDIDAD"],
														"POSICION" => $proceso["POSICION"],
														"COMENTARIOS" => $proceso["COMENTARIOS"],
														"USUARIO_ACTUALIZACION" => $USUARIO									
													];	
						
					}
					
					if($proceso["NOMBRE"] == "ELIMINACIÓN DEL GEL COAT"){
							
							$columnas_x_actualizar = 	[
															"FECHA" => $proceso["FECHA"],
															"COMPLETADO" => $proceso["COMPLETADO"],
															"COMENTARIOS_CALIDAD" => $proceso["COMENTARIOS_CALIDAD"],
															"EXTRACCION_MAXIMA_CW" => $proceso["EXTRACCION_MAXIMA_CW"],
															"EXTRACCION_MINIMA_SW" => $proceso["EXTRACCION_MINIMA_SW"],
															"COMENTARIOS" => $proceso["COMENTARIOS"],
															"USUARIO_ACTUALIZACION" => $USUARIO									
														];					
						
					}
		
					if($proceso["NOMBRE"] == "ELIMINACIÓN DE LAMINADO"){
								
						$columnas_x_actualizar =	[
														"FECHA" => $proceso["FECHA"],
														"COMPLETADO" => $proceso["COMPLETADO"],
														"COMENTARIOS_CALIDAD" => $proceso["COMENTARIOS_CALIDAD"],
														"EXTRACCION_MAXIMA_CW" => $proceso["EXTRACCION_MAXIMA_CW"],
														"EXTRACCION_MINIMA_SW" => $proceso["EXTRACCION_MINIMA_SW"],
														"COMENTARIOS" => $proceso["COMENTARIOS"],
														"USUARIO_ACTUALIZACION" => $USUARIO									
													];
						
					}
					if($proceso["NOMBRE"] == "REMPLAZO DE NUCLEO"){
		
						$columnas_x_actualizar =[
													"FECHA" => $proceso["FECHA"],
													"COMPLETADO" => $proceso["COMPLETADO"],
													"COMENTARIOS_CALIDAD" => $proceso["COMENTARIOS_CALIDAD"],
													"EXTRACCION_MAXIMA_CW" => $proceso["EXTRACCION_MAXIMA_CW"],
													"EXTRACCION_MINIMA_SW" => $proceso["EXTRACCION_MINIMA_SW"],
													"ESPESOR_NUCLEO" => $proceso["ESPESOR_NUCLEO"],
													"TEMPERATURA_AMBIENTE_INICIO" => $proceso["TEMPERATURA_AMBIENTE_INICIO"],
													"HUMEDAD_RELATIVA" => $proceso["HUMEDAD_RELATIVA"],
													"TIPO_RESINA" => $proceso["TIPO_RESINA"],
													"TEMPERATURA_SUPERFICIE" => $proceso["TEMPERATURA_SUPERFICIE"],
													"CW_MAX" => $proceso["CW_MAX"],
													"SW_MAX" => $proceso["SW_MAX"],
													"TIPO_NUCLEO" => $proceso["TIPO_NUCLEO"],
													"TIPO_ENDURECEDOR" => $proceso["TIPO_ENDURECEDOR"],
													"NUMERO_LOTE_RESINA" => $proceso["NUMERO_LOTE_RESINA"],
													"NUMERO_LOTE_NUCLEO" => $proceso["NUMERO_LOTE_NUCLEO"],
													"CADUCIDAD_ENDURECEDOR" => $proceso["CADUCIDAD_ENDURECEDOR"],
													"NUMERO_LOTE_ENDURECEDOR" => $proceso["NUMERO_LOTE_ENDURECEDOR"],
													"TIEMPO_CURADO" => $proceso["TIEMPO_CURADO"],
													"CADUCIDAD_RESINA" => $proceso["CADUCIDAD_RESINA"],
													"COMENTARIOS" => $proceso["COMENTARIOS"],
													"USUARIO_ACTUALIZACION" => $USUARIO									
												];
						
					}
					if($proceso["NOMBRE"] == "ELIMINACIÓN DEL NUCLEO"){
		
						$columnas_x_actualizar =[
													"FECHA" => $proceso["FECHA"],
													"COMPLETADO" => $proceso["COMPLETADO"],
													"COMENTARIOS_CALIDAD" => $proceso["COMENTARIOS_CALIDAD"],
													"EXTRACCION_MAXIMA_CW" => $proceso["EXTRACCION_MAXIMA_CW"],
													"EXTRACCION_MINIMA_SW" => $proceso["EXTRACCION_MINIMA_SW"],
													"COMENTARIOS" => $proceso["COMENTARIOS"],
													"USUARIO_ACTUALIZACION" => $USUARIO									
												];
						
					}
	
					if($proceso["NOMBRE"] == "LAMINACIÓN DE FIBRA DE VIDRIO"){

						$columnas_x_actualizar = [
													"FECHA" => $proceso["FECHA"],
													"COMPLETADO" => $proceso["COMPLETADO"],
													"COMENTARIOS_CALIDAD" => $proceso["COMENTARIOS_CALIDAD"],
													"EXTRACCION_MAXIMA_CW" => $proceso["EXTRACCION_MAXIMA_CW"],
													"EXTRACCION_MINIMA_SW" => $proceso["EXTRACCION_MINIMA_SW"],
													"COMENTARIOS" => $proceso["COMENTARIOS"],
													"TEMPERATURA_AMBIENTE_INICIO" => $proceso["TEMPERATURA_AMBIENTE_INICIO"],
													"HUMEDAD_RELATIVA" => $proceso["HUMEDAD_RELATIVA"],
													"NUMERO_LOTE_RESINA" => $proceso["NUMERO_LOTE_RESINA"],
													"TEMPERATURA_SUPERFICIE" => $proceso["TEMPERATURA_SUPERFICIE"],																																		
													"CW_MAX" => $proceso["CW_MAX"],
													"SW_MAX" => $proceso["SW_MAX"],
													"PROVEEDOR_FIBRA" => $proceso["PROVEEDOR_FIBRA"],
													"NUMERO_LOTE_FIBRAS" => $proceso["NUMERO_LOTE_FIBRAS"],
													"NUMERO_CAPAS" => $proceso["NUMERO_CAPAS"],
													"DESCRIPCION_CAPAS" => $proceso["DESCRIPCION_CAPAS"],
													"TIPO_ENDURECEDOR" => $proceso["TIPO_ENDURECEDOR"],
													"TIPO_RESINA" => $proceso["TIPO_RESINA"],
													"NUMERO_LOTE_ENDURECEDOR" => $proceso["NUMERO_LOTE_ENDURECEDOR"],
													"CADUCIDAD_ENDURECEDOR" => $proceso["CADUCIDAD_ENDURECEDOR"],
													"TIEMPO_CURADO" => $proceso["TIEMPO_CURADO"],
													"INICIO_TEMPERATURA_CURADO" => $proceso["INICIO_TEMPERATURA_CURADO"],
													"TEMPERATURA_MEDIA_CURADO" => $proceso["TEMPERATURA_MEDIA_CURADO"],
													"TEMPERATURA_FIN_CURADO" => $proceso["TEMPERATURA_FIN_CURADO"],
													"CADUCIDAD_RESINA" => $proceso["CADUCIDAD_RESINA"],
													"USUARIO_ACTUALIZACION" => $USUARIO									
												];
						
					}
	
					if($proceso["NOMBRE"] == "LAMINACIÓN DE FIBRA DE VIDRIO Y NÚCLEO"){

						$columnas_x_actualizar = [
												"FECHA" => $proceso["FECHA"],
												"COMPLETADO" => $proceso["COMPLETADO"],
												"COMENTARIOS_CALIDAD" => $proceso["COMENTARIOS_CALIDAD"],
												"EXTRACCION_MAXIMA_CW" => $proceso["EXTRACCION_MAXIMA_CW"],
												"EXTRACCION_MINIMA_SW" => $proceso["EXTRACCION_MINIMA_SW"],
												"COMENTARIOS" => $proceso["COMENTARIOS"],
												"TEMPERATURA_AMBIENTE_INICIO" => $proceso["TEMPERATURA_AMBIENTE_INICIO"],
												"HUMEDAD_RELATIVA" => $proceso["HUMEDAD_RELATIVA"],
												"NUMERO_LOTE_RESINA" => $proceso["NUMERO_LOTE_RESINA"],
												"TEMPERATURA_SUPERFICIE" => $proceso["TEMPERATURA_SUPERFICIE"],	
												"CW_MAX" => $proceso["CW_MAX"],
												"SW_MAX" => $proceso["SW_MAX"],
												"NUCLEO_CW" => $proceso["NUCLEO_CW"],
												"NUCLEO_SW" => $proceso["NUCLEO_SW"],
												"PROVEEDOR_FIBRA" => $proceso["PROVEEDOR_FIBRA"],
												"NUMERO_LOTE_FIBRAS" => $proceso["NUMERO_LOTE_FIBRAS"],
												"NUMERO_CAPAS" => $proceso["NUMERO_CAPAS"],										
												"DESCRIPCION_CAPAS" => $proceso["DESCRIPCION_CAPAS"],
												"TIPO_NUCLEO" => $proceso["TIPO_NUCLEO"],
												"TIPO_ENDURECEDOR" => $proceso["TIPO_ENDURECEDOR"],
												"TIPO_RESINA" => $proceso["TIPO_RESINA"],
												"NUMERO_LOTE_ENDURECEDOR" => $proceso["NUMERO_LOTE_ENDURECEDOR"],
												"NUMERO_LOTE_NUCLEO" => $proceso["NUMERO_LOTE_NUCLEO"],
												"CADUCIDAD_ENDURECEDOR" => $proceso["CADUCIDAD_ENDURECEDOR"],
												"TIEMPO_CURADO" => $proceso["TIEMPO_CURADO"],
												"INICIO_TEMPERATURA_CURADO" => $proceso["INICIO_TEMPERATURA_CURADO"],
												"TEMPERATURA_MEDIA_CURADO" => $proceso["TEMPERATURA_MEDIA_CURADO"],
												"TEMPERATURA_FIN_CURADO" => $proceso["TEMPERATURA_FIN_CURADO"],
												"CADUCIDAD_RESINA" => $proceso["CADUCIDAD_RESINA"],
												"USUARIO_ACTUALIZACION" => $USUARIO									
											];
						
					}
	
					if($proceso["NOMBRE"] == "CURADO DE LAMINACIÓN"){
		
						$columnas_x_actualizar = [
													"FECHA" => $proceso["FECHA"],
													"COMPLETADO" => $proceso["COMPLETADO"],
													"COMENTARIOS_CALIDAD" => $proceso["COMENTARIOS_CALIDAD"],
													"EXTRACCION_MAXIMA_CW" => $proceso["EXTRACCION_MAXIMA_CW"],
													"EXTRACCION_MINIMA_SW" => $proceso["EXTRACCION_MINIMA_SW"],
													"COMENTARIOS" => $proceso["COMENTARIOS"],
													"TEMPERATURA_AMBIENTE_INICIO" => $proceso["TEMPERATURA_AMBIENTE_INICIO"],
													"HUMEDAD_RELATIVA" => $proceso["HUMEDAD_RELATIVA"],			
													"CANTIDAD_UTILIZADA" => $proceso["CANTIDAD_UTILIZADA"],											
													"TEMPERATURA_SUPERFICIE" => $proceso["TEMPERATURA_SUPERFICIE"],					
													"LAMINADO_UTILIZADO" => $proceso["LAMINADO_UTILIZADO"],
													"TEMPERATURA_CURADO" => $proceso["TEMPERATURA_CURADO"],
													"RESINA_UTILIZADA" => $proceso["RESINA_UTILIZADA"],
													"TIEMPO_CURADO" => $proceso["TIEMPO_CURADO"],	
													"VACIO" => $proceso["VACIO"],													
													"USUARIO_ACTUALIZACION" => $USUARIO									
												];
						
					}
	
					if($proceso["NOMBRE"] == "CURADO ADHESIVO"){

						$columnas_x_actualizar = [
													"FECHA" => $proceso["FECHA"],
													"COMPLETADO" => $proceso["COMPLETADO"],
													"COMENTARIOS_CALIDAD" => $proceso["COMENTARIOS_CALIDAD"],
													"EXTRACCION_MAXIMA_CW" => $proceso["EXTRACCION_MAXIMA_CW"],
													"EXTRACCION_MINIMA_SW" => $proceso["EXTRACCION_MINIMA_SW"],
													"COMENTARIOS" => $proceso["COMENTARIOS"],
													"TEMPERATURA_AMBIENTE_INICIO" => $proceso["TEMPERATURA_AMBIENTE_INICIO"],
													"HUMEDAD_RELATIVA" => $proceso["HUMEDAD_RELATIVA"],												
													"TEMPERATURA_SUPERFICIE" => $proceso["TEMPERATURA_SUPERFICIE"],					
													"ADHESIVO_UTILIZADO" => $proceso["ADHESIVO_UTILIZADO"],
													"CANTIDAD_UTILIZADA" => $proceso["CANTIDAD_UTILIZADA"],
													"NUMERO_LOTE_ADHESIVO" => $proceso["NUMERO_LOTE_ADHESIVO"],										
													"CADUCIDAD_ADHESIVO" => $proceso["CADUCIDAD_ADHESIVO"],									
													"TEMPERATURA_CURADO" => $proceso["TEMPERATURA_CURADO"],
													"TIEMPO_CURADO" => $proceso["TIEMPO_CURADO"],													
													"USUARIO_ACTUALIZACION" => $USUARIO									
												];
						
					}
	
					if($proceso["NOMBRE"] == "APLICACIÓN DE RELLENO"){
								
						$columnas_x_actualizar = [
													"FECHA" => $proceso["FECHA"],
													"COMPLETADO" => $proceso["COMPLETADO"],
													"COMENTARIOS_CALIDAD" => $proceso["COMENTARIOS_CALIDAD"],
													"EXTRACCION_MAXIMA_CW" => $proceso["EXTRACCION_MAXIMA_CW"],
													"EXTRACCION_MINIMA_SW" => $proceso["EXTRACCION_MINIMA_SW"],
													"COMENTARIOS" => $proceso["COMENTARIOS"],
													"TEMPERATURA_AMBIENTE_INICIO" => $proceso["TEMPERATURA_AMBIENTE_INICIO"],
													"HUMEDAD_RELATIVA" => $proceso["HUMEDAD_RELATIVA"],		
													"NUMERO_LOTE" => $proceso["NUMERO_LOTE"],
													"TEMPERATURA_SUPERFICIE" => $proceso["TEMPERATURA_SUPERFICIE"],	
													"SISTEMA_PINTURA" => $proceso["SISTEMA_PINTURA"],									
													"TEMPERATURA_CURADO" => $proceso["TEMPERATURA_CURADO"],											
													"CANTIDAD_UTILIZADA" => $proceso["CANTIDAD_UTILIZADA"],				
													"TIEMPO_CURADO" => $proceso["TIEMPO_CURADO"],														
													"FECHA_CADUCIDAD" => $proceso["FECHA_CADUCIDAD"],												
													"USUARIO_ACTUALIZACION" => $USUARIO									
												];
						
					}
	
					if($proceso["NOMBRE"] == "APLICACIÓN DE SELLADOR DE BORDE"){
								
						$columnas_x_actualizar	= [
													"FECHA" => $proceso["FECHA"],
													"COMPLETADO" => $proceso["COMPLETADO"],
													"COMENTARIOS_CALIDAD" => $proceso["COMENTARIOS_CALIDAD"],
													"EXTRACCION_MAXIMA_CW" => $proceso["EXTRACCION_MAXIMA_CW"],
													"EXTRACCION_MINIMA_SW" => $proceso["EXTRACCION_MINIMA_SW"],
													"COMENTARIOS" => $proceso["COMENTARIOS"],
													"TEMPERATURA_AMBIENTE_INICIO" => $proceso["TEMPERATURA_AMBIENTE_INICIO"],
													"HUMEDAD_RELATIVA" => $proceso["HUMEDAD_RELATIVA"],		
													"NUMERO_LOTE" => $proceso["NUMERO_LOTE"],
													"TEMPERATURA_SUPERFICIE" => $proceso["TEMPERATURA_SUPERFICIE"],	
													"SELLADOR_BORDE" => $proceso["SELLADOR_BORDE"],									
													"TEMPERATURA_CURADO" => $proceso["TEMPERATURA_CURADO"],											
													"CANTIDAD_UTILIZADA" => $proceso["CANTIDAD_UTILIZADA"],				
													"TIEMPO_CURADO" => $proceso["TIEMPO_CURADO"],														
													"FECHA_CADUCIDAD" => $proceso["FECHA_CADUCIDAD"],												
													"USUARIO_ACTUALIZACION" => $USUARIO									
												];
						
					}
	
					if($proceso["NOMBRE"] == "APLICACIÓN DE PINTURA"){
								
						$columnas_x_actualizar = [
													"ID_INSTANCIA" => $INSTANCIA,
													"ID_AGRAVIO" => $id_agravio,
													"FECHA" => $proceso["FECHA"],
													"COMPLETADO" => $proceso["COMPLETADO"],
													"COMENTARIOS_CALIDAD" => $proceso["COMENTARIOS_CALIDAD"],
													"EXTRACCION_MAXIMA_CW" => $proceso["EXTRACCION_MAXIMA_CW"],
													"EXTRACCION_MINIMA_SW" => $proceso["EXTRACCION_MINIMA_SW"],
													"COMENTARIOS" => $proceso["COMENTARIOS"],
													"TEMPERATURA_AMBIENTE_INICIO" => $proceso["TEMPERATURA_AMBIENTE_INICIO"],
													"HUMEDAD_RELATIVA" => $proceso["HUMEDAD_RELATIVA"],		
													"NUMERO_LOTE" => $proceso["NUMERO_LOTE"],
													"TEMPERATURA_SUPERFICIE" => $proceso["TEMPERATURA_SUPERFICIE"],	
													"TIPO_PINTADO" => $proceso["TIPO_PINTADO"],									
													"TEMPERATURA_CURADO" => $proceso["TEMPERATURA_CURADO"],											
													"CANTIDAD_UTILIZADA" => $proceso["CANTIDAD_UTILIZADA"],				
													"TIEMPO_CURADO" => $proceso["TIEMPO_CURADO"],														
													"FECHA_CADUCIDAD" => $proceso["FECHA_CADUCIDAD"],												
													"USUARIO_ACTUALIZACION" => $USUARIO									
												];
						
					}
				}
				else
				{
					$columnas_x_actualizar = 	[
													"ARCHIVADO" => "1",
													"USUARIO_ACTUALIZACION" => $USUARIO,
												];
				}

				$database -> update ( 	$proceso["TABLA_PROCESO"],
										$columnas_x_actualizar,
										[
											"ID_INSTANCIA" => $INSTANCIA,
											"ID_AGRAVIO" => $id_agravio,
											"ID" => $proceso["ID"]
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
			else{

				if(filter_var($proceso["SELECTED"], FILTER_VALIDATE_BOOLEAN)){
					
					if($proceso["NOMBRE"] == "EVALUACIÓN PREVIA DE LA REPARACIÓN"){

						$database->insert("TBL_CUSTOM_VINDGROUP_REPARACIONES_PROCESOS_EPDR",
										[
											"ID_INSTANCIA" => $INSTANCIA,
											"ID_AGRAVIO" => $id_agravio,
											"COMPLETADO" => $proceso["COMPLETADO"],
											"FECHA" => $proceso["FECHA"],
											"EXTRACCION_MAXIMA_CW" => $proceso["EXTRACCION_MAXIMA_CW"],
											"EXTRACCION_MINIMA_SW" => $proceso["EXTRACCION_MINIMA_SW"],
											"HUMEDAD_RELATIVA" => $proceso["HUMEDAD_RELATIVA"],
											"TEMPERATURA_AMBIENTE_INICIO" => $proceso["TEMPERATURA_AMBIENTE_INICIO"],
											"PROFUNDIDAD" => $proceso["PROFUNDIDAD"],
											"POSICION" => $proceso["POSICION"],
											"COMENTARIOS" => $proceso["COMENTARIOS"],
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
						
					}

					if($proceso["NOMBRE"] == "ELIMINACIÓN DEL GEL COAT"){
	
						$database->insert("TBL_CUSTOM_VINDGROUP_REPARACIONES_PROCESOS_EGCL",
										[
											"ID_INSTANCIA" => $INSTANCIA,
											"ID_AGRAVIO" => $id_agravio,
											"FECHA" => $proceso["FECHA"],
											"COMPLETADO" => $proceso["COMPLETADO"],
											"EXTRACCION_MAXIMA_CW" => $proceso["EXTRACCION_MAXIMA_CW"],
											"EXTRACCION_MINIMA_SW" => $proceso["EXTRACCION_MINIMA_SW"],
											"COMENTARIOS" => $proceso["COMENTARIOS"],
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
						
					}
		
					if($proceso["NOMBRE"] == "ELIMINACIÓN DE LAMINADO"){
		
						$database->insert("TBL_CUSTOM_VINDGROUP_REPARACIONES_PROCESOS_EL",
										[
											"ID_INSTANCIA" => $INSTANCIA,
											"ID_AGRAVIO" => $id_agravio,
											"FECHA" => $proceso["FECHA"],
											"COMPLETADO" => $proceso["COMPLETADO"],
											"EXTRACCION_MAXIMA_CW" => $proceso["EXTRACCION_MAXIMA_CW"],
											"EXTRACCION_MINIMA_SW" => $proceso["EXTRACCION_MINIMA_SW"],
											"COMENTARIOS" => $proceso["COMENTARIOS"],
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
						
					}
					if($proceso["NOMBRE"] == "REMPLAZO DE NUCLEO"){
		
						$database->insert("TBL_CUSTOM_VINDGROUP_REPARACIONES_PROCESOS_RN",
										[
											"ID_INSTANCIA" => $INSTANCIA,
											"ID_AGRAVIO" => $id_agravio,
											"FECHA" => $proceso["FECHA"],
											"COMPLETADO" => $proceso["COMPLETADO"],
											"EXTRACCION_MAXIMA_CW" => $proceso["EXTRACCION_MAXIMA_CW"],
											"EXTRACCION_MINIMA_SW" => $proceso["EXTRACCION_MINIMA_SW"],
											"ESPESOR_NUCLEO" => $proceso["ESPESOR_NUCLEO"],
											"TEMPERATURA_AMBIENTE_INICIO" => $proceso["TEMPERATURA_AMBIENTE_INICIO"],
											"HUMEDAD_RELATIVA" => $proceso["HUMEDAD_RELATIVA"],
											"TIPO_RESINA" => $proceso["TIPO_RESINA"],
											"TEMPERATURA_SUPERFICIE" => $proceso["TEMPERATURA_SUPERFICIE"],
											"CW_MAX" => $proceso["CW_MAX"],
											"SW_MAX" => $proceso["SW_MAX"],
											"TIPO_NUCLEO" => $proceso["TIPO_NUCLEO"],
											"TIPO_ENDURECEDOR" => $proceso["TIPO_ENDURECEDOR"],
											"NUMERO_LOTE_RESINA" => $proceso["NUMERO_LOTE_RESINA"],
											"NUMERO_LOTE_NUCLEO" => $proceso["NUMERO_LOTE_NUCLEO"],
											"CADUCIDAD_ENDURECEDOR" => $proceso["CADUCIDAD_ENDURECEDOR"],
											"NUMERO_LOTE_ENDURECEDOR" => $proceso["NUMERO_LOTE_ENDURECEDOR"],
											"TIEMPO_CURADO" => $proceso["TIEMPO_CURADO"],
											"CADUCIDAD_RESINA" => $proceso["CADUCIDAD_RESINA"],
											"COMENTARIOS" => $proceso["COMENTARIOS"],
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
						
					}
		
					if($proceso["NOMBRE"] == "ELIMINACIÓN DEL NUCLEO"){
		
						$database->insert("TBL_CUSTOM_VINDGROUP_REPARACIONES_PROCESOS_EN",
										[
											"ID_INSTANCIA" => $INSTANCIA,
											"ID_AGRAVIO" => $id_agravio,
											"FECHA" => $proceso["FECHA"],
											"COMPLETADO" => $proceso["COMPLETADO"],
											"EXTRACCION_MAXIMA_CW" => $proceso["EXTRACCION_MAXIMA_CW"],
											"EXTRACCION_MINIMA_SW" => $proceso["EXTRACCION_MINIMA_SW"],
											"COMENTARIOS" => $proceso["COMENTARIOS"],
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
						
					}
	
					if($proceso["NOMBRE"] == "LAMINACIÓN DE FIBRA DE VIDRIO"){
		
						$database->insert("TBL_CUSTOM_VINDGROUP_REPARACIONES_PROCESOS_LFV",
										[
											"ID_INSTANCIA" => $INSTANCIA,
											"ID_AGRAVIO" => $id_agravio,
											"FECHA" => $proceso["FECHA"],
											"COMPLETADO" => $proceso["COMPLETADO"],
											"EXTRACCION_MAXIMA_CW" => $proceso["EXTRACCION_MAXIMA_CW"],
											"EXTRACCION_MINIMA_SW" => $proceso["EXTRACCION_MINIMA_SW"],
											"COMENTARIOS" => $proceso["COMENTARIOS"],
											"TEMPERATURA_AMBIENTE_INICIO" => $proceso["TEMPERATURA_AMBIENTE_INICIO"],
											"HUMEDAD_RELATIVA" => $proceso["HUMEDAD_RELATIVA"],
											"NUMERO_LOTE_RESINA" => $proceso["NUMERO_LOTE_RESINA"],
											"TEMPERATURA_SUPERFICIE" => $proceso["TEMPERATURA_SUPERFICIE"],																																		
											"CW_MAX" => $proceso["CW_MAX"],
											"SW_MAX" => $proceso["SW_MAX"],
											"PROVEEDOR_FIBRA" => $proceso["PROVEEDOR_FIBRA"],
											"NUMERO_LOTE_FIBRAS" => $proceso["NUMERO_LOTE_FIBRAS"],
											"NUMERO_CAPAS" => $proceso["NUMERO_CAPAS"],
											"DESCRIPCION_CAPAS" => $proceso["DESCRIPCION_CAPAS"],
											"TIPO_ENDURECEDOR" => $proceso["TIPO_ENDURECEDOR"],
											"TIPO_RESINA" => $proceso["TIPO_RESINA"],
											"NUMERO_LOTE_ENDURECEDOR" => $proceso["NUMERO_LOTE_ENDURECEDOR"],
											"CADUCIDAD_ENDURECEDOR" => $proceso["CADUCIDAD_ENDURECEDOR"],
											"TIEMPO_CURADO" => $proceso["TIEMPO_CURADO"],
											"INICIO_TEMPERATURA_CURADO" => $proceso["INICIO_TEMPERATURA_CURADO"],
											"TEMPERATURA_MEDIA_CURADO" => $proceso["TEMPERATURA_MEDIA_CURADO"],
											"TEMPERATURA_FIN_CURADO" => $proceso["TEMPERATURA_FIN_CURADO"],
											"CADUCIDAD_RESINA" => $proceso["CADUCIDAD_RESINA"],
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
						
					}
	
					if($proceso["NOMBRE"] == "LAMINACIÓN DE FIBRA DE VIDRIO Y NÚCLEO"){
		
						$database->insert("TBL_CUSTOM_VINDGROUP_REPARACIONES_PROCESOS_LFVN",
										[
											"ID_INSTANCIA" => $INSTANCIA,
											"ID_AGRAVIO" => $id_agravio,
											"FECHA" => $proceso["FECHA"],
											"COMPLETADO" => $proceso["COMPLETADO"],
											"EXTRACCION_MAXIMA_CW" => $proceso["EXTRACCION_MAXIMA_CW"],
											"EXTRACCION_MINIMA_SW" => $proceso["EXTRACCION_MINIMA_SW"],
											"COMENTARIOS" => $proceso["COMENTARIOS"],
											"TEMPERATURA_AMBIENTE_INICIO" => $proceso["TEMPERATURA_AMBIENTE_INICIO"],
											"HUMEDAD_RELATIVA" => $proceso["HUMEDAD_RELATIVA"],
											"NUMERO_LOTE_RESINA" => $proceso["NUMERO_LOTE_RESINA"],
											"TEMPERATURA_SUPERFICIE" => $proceso["TEMPERATURA_SUPERFICIE"],	
											"CW_MAX" => $proceso["CW_MAX"],
											"SW_MAX" => $proceso["SW_MAX"],
											"PROVEEDOR_FIBRA" => $proceso["PROVEEDOR_FIBRA"],
											"NUMERO_LOTE_FIBRAS" => $proceso["NUMERO_LOTE_FIBRAS"],
											"NUMERO_CAPAS" => $proceso["NUMERO_CAPAS"],										
											"DESCRIPCION_CAPAS" => $proceso["DESCRIPCION_CAPAS"],
											"TIPO_NUCLEO" => $proceso["TIPO_NUCLEO"],
											"TIPO_ENDURECEDOR" => $proceso["TIPO_ENDURECEDOR"],
											"TIPO_RESINA" => $proceso["TIPO_RESINA"],
											"NUMERO_LOTE_ENDURECEDOR" => $proceso["NUMERO_LOTE_ENDURECEDOR"],
											"NUMERO_LOTE_NUCLEO" => $proceso["NUMERO_LOTE_NUCLEO"],
											"CADUCIDAD_ENDURECEDOR" => $proceso["CADUCIDAD_ENDURECEDOR"],
											"TIEMPO_CURADO" => $proceso["TIEMPO_CURADO"],
											"INICIO_TEMPERATURA_CURADO" => $proceso["INICIO_TEMPERATURA_CURADO"],
											"TEMPERATURA_MEDIA_CURADO" => $proceso["TEMPERATURA_MEDIA_CURADO"],
											"TEMPERATURA_FIN_CURADO" => $proceso["TEMPERATURA_FIN_CURADO"],
											"CADUCIDAD_RESINA" => $proceso["CADUCIDAD_RESINA"],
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
						
					}
	
					if($proceso["NOMBRE"] == "CURADO DE LAMINACIÓN"){
		
						$database->insert("TBL_CUSTOM_VINDGROUP_REPARACIONES_PROCESOS_CL",
										[
											"ID_INSTANCIA" => $INSTANCIA,
											"ID_AGRAVIO" => $id_agravio,
											"FECHA" => $proceso["FECHA"],
											"COMPLETADO" => $proceso["COMPLETADO"],
											"EXTRACCION_MAXIMA_CW" => $proceso["EXTRACCION_MAXIMA_CW"],
											"EXTRACCION_MINIMA_SW" => $proceso["EXTRACCION_MINIMA_SW"],
											"COMENTARIOS" => $proceso["COMENTARIOS"],
											"TEMPERATURA_AMBIENTE_INICIO" => $proceso["TEMPERATURA_AMBIENTE_INICIO"],
											"HUMEDAD_RELATIVA" => $proceso["HUMEDAD_RELATIVA"],			
											"CANTIDAD_UTILIZADA" => $proceso["CANTIDAD_UTILIZADA"],											
											"TEMPERATURA_SUPERFICIE" => $proceso["TEMPERATURA_SUPERFICIE"],					
											"LAMINADO_UTILIZADO" => $proceso["LAMINADO_UTILIZADO"],
											"TEMPERATURA_CURADO" => $proceso["TEMPERATURA_CURADO"],
											"RESINA_UTILIZADA" => $proceso["RESINA_UTILIZADA"],
											"TIEMPO_CURADO" => $proceso["TIEMPO_CURADO"],	
											"VACIO" => $proceso["VACIO"],													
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
						
					}
	
					if($proceso["NOMBRE"] == "CURADO ADHESIVO"){
		
						$database->insert("TBL_CUSTOM_VINDGROUP_REPARACIONES_PROCESOS_CA",
										[
											"ID_INSTANCIA" => $INSTANCIA,
											"ID_AGRAVIO" => $id_agravio,
											"FECHA" => $proceso["FECHA"],
											"COMPLETADO" => $proceso["COMPLETADO"],
											"EXTRACCION_MAXIMA_CW" => $proceso["EXTRACCION_MAXIMA_CW"],
											"EXTRACCION_MINIMA_SW" => $proceso["EXTRACCION_MINIMA_SW"],
											"COMENTARIOS" => $proceso["COMENTARIOS"],
											"TEMPERATURA_AMBIENTE_INICIO" => $proceso["TEMPERATURA_AMBIENTE_INICIO"],
											"HUMEDAD_RELATIVA" => $proceso["HUMEDAD_RELATIVA"],												
											"TEMPERATURA_SUPERFICIE" => $proceso["TEMPERATURA_SUPERFICIE"],					
											"ADHESIVO_UTILIZADO" => $proceso["ADHESIVO_UTILIZADO"],
											"CANTIDAD_UTILIZADA" => $proceso["CANTIDAD_UTILIZADA"],
											"NUMERO_LOTE_ADHESIVO" => $proceso["NUMERO_LOTE_ADHESIVO"],										
											"CADUCIDAD_ADHESIVO" => $proceso["CADUCIDAD_ADHESIVO"],									
											"TEMPERATURA_CURADO" => $proceso["TEMPERATURA_CURADO"],
											"TIEMPO_CURADO" => $proceso["TIEMPO_CURADO"],													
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
						
					}
	
					if($proceso["NOMBRE"] == "APLICACIÓN DE RELLENO"){
		
						$database->insert("TBL_CUSTOM_VINDGROUP_REPARACIONES_PROCESOS_AR",
										[
											"ID_INSTANCIA" => $INSTANCIA,
											"ID_AGRAVIO" => $id_agravio,
											"FECHA" => $proceso["FECHA"],
											"COMPLETADO" => $proceso["COMPLETADO"],
											"EXTRACCION_MAXIMA_CW" => $proceso["EXTRACCION_MAXIMA_CW"],
											"EXTRACCION_MINIMA_SW" => $proceso["EXTRACCION_MINIMA_SW"],
											"COMENTARIOS" => $proceso["COMENTARIOS"],
											"TEMPERATURA_AMBIENTE_INICIO" => $proceso["TEMPERATURA_AMBIENTE_INICIO"],
											"HUMEDAD_RELATIVA" => $proceso["HUMEDAD_RELATIVA"],		
											"NUMERO_LOTE" => $proceso["NUMERO_LOTE"],
											"TEMPERATURA_SUPERFICIE" => $proceso["TEMPERATURA_SUPERFICIE"],	
											"SISTEMA_PINTURA" => $proceso["SISTEMA_PINTURA"],									
											"TEMPERATURA_CURADO" => $proceso["TEMPERATURA_CURADO"],											
											"CANTIDAD_UTILIZADA" => $proceso["CANTIDAD_UTILIZADA"],				
											"TIEMPO_CURADO" => $proceso["TIEMPO_CURADO"],														
											"FECHA_CADUCIDAD" => $proceso["FECHA_CADUCIDAD"],												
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
						
					}
	
					if($proceso["NOMBRE"] == "APLICACIÓN DE SELLADOR DE BORDE"){
		
						$database->insert("TBL_CUSTOM_VINDGROUP_REPARACIONES_PROCESOS_ASB",
										[
											"ID_INSTANCIA" => $INSTANCIA,
											"ID_AGRAVIO" => $id_agravio,
											"FECHA" => $proceso["FECHA"],
											"COMPLETADO" => $proceso["COMPLETADO"],
											"EXTRACCION_MAXIMA_CW" => $proceso["EXTRACCION_MAXIMA_CW"],
											"EXTRACCION_MINIMA_SW" => $proceso["EXTRACCION_MINIMA_SW"],
											"COMENTARIOS" => $proceso["COMENTARIOS"],
											"TEMPERATURA_AMBIENTE_INICIO" => $proceso["TEMPERATURA_AMBIENTE_INICIO"],
											"HUMEDAD_RELATIVA" => $proceso["HUMEDAD_RELATIVA"],		
											"NUMERO_LOTE" => $proceso["NUMERO_LOTE"],
											"TEMPERATURA_SUPERFICIE" => $proceso["TEMPERATURA_SUPERFICIE"],	
											"SELLADOR_BORDE" => $proceso["SELLADOR_BORDE"],									
											"TEMPERATURA_CURADO" => $proceso["TEMPERATURA_CURADO"],											
											"CANTIDAD_UTILIZADA" => $proceso["CANTIDAD_UTILIZADA"],				
											"TIEMPO_CURADO" => $proceso["TIEMPO_CURADO"],														
											"FECHA_CADUCIDAD" => $proceso["FECHA_CADUCIDAD"],												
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
						
					}
	
					if($proceso["NOMBRE"] == "APLICACIÓN DE PINTURA"){
		
						$database->insert("TBL_CUSTOM_VINDGROUP_REPARACIONES_PROCESOS_AP",
										[
											"ID_INSTANCIA" => $INSTANCIA,
											"ID_AGRAVIO" => $id_agravio,
											"FECHA" => $proceso["FECHA"],
											"COMPLETADO" => $proceso["COMPLETADO"],
											"EXTRACCION_MAXIMA_CW" => $proceso["EXTRACCION_MAXIMA_CW"],
											"EXTRACCION_MINIMA_SW" => $proceso["EXTRACCION_MINIMA_SW"],
											"COMENTARIOS" => $proceso["COMENTARIOS"],
											"TEMPERATURA_AMBIENTE_INICIO" => $proceso["TEMPERATURA_AMBIENTE_INICIO"],
											"HUMEDAD_RELATIVA" => $proceso["HUMEDAD_RELATIVA"],		
											"NUMERO_LOTE" => $proceso["NUMERO_LOTE"],
											"TEMPERATURA_SUPERFICIE" => $proceso["TEMPERATURA_SUPERFICIE"],	
											"TIPO_PINTADO" => $proceso["TIPO_PINTADO"],									
											"TEMPERATURA_CURADO" => $proceso["TEMPERATURA_CURADO"],											
											"CANTIDAD_UTILIZADA" => $proceso["CANTIDAD_UTILIZADA"],				
											"TIEMPO_CURADO" => $proceso["TIEMPO_CURADO"],														
											"FECHA_CADUCIDAD" => $proceso["FECHA_CADUCIDAD"],												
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
						
					}
	
				}

			}			

		}

		// Verificación de todos los procesos completados	

		foreach($procesos_reparacion as $proceso){

			if(filter_var($proceso["SELECTED"], FILTER_VALIDATE_BOOLEAN)){

				if($database->has($proceso["TABLA_PROCESO"],["ARCHIVADO" => 0, "COMPLETADO" => 3, "ID_AGRAVIO" => $id_agravio])){

					$completado = true;

				}	
				else{

					$completado = false;
					break;					

				}

			}	

		}

		if($completado){
			$valor_completado = 3;
		}
		else{
			$valor_completado = 0;			
		}
		
		$database -> update( 	"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS",
									[
										"PROCESOS_COMPLETADO" => $valor_completado											
									],
									[
										"ID" => $id_agravio,
										"ID_INSTANCIA" => $INSTANCIA,
										"ID_COMPONENTE_AEROGENERADOR" => $data_general["ID_COMPONENTE_AEROGENERADOR"],
										"ID_PROYECTO" => $data_general["ID_PROYECTO"],
									]
							);	
		
		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}


		//Inserción de nuevas imagenes

		foreach($procesos_reparacion as $proceso){

			if(filter_var($proceso["SELECTED"], FILTER_VALIDATE_BOOLEAN)){

				foreach($proceso["EVIDENCIA_FOTOGRAFICA"] as $evidencia){					

						if(count($evidencia["IMAGENES"]) > 0){							

								foreach($evidencia["IMAGENES"] as $imagen){

									if(!$imagen["ID_AGRAVIO"] && $imagen["ARCHIVADO"] == 0){
										//validar que no exista una imagen principal para el mismo proceso siempre y cuando se vaya a insertar una imagen principal
										if($imagen["PRINCIPAL"] == 1){

											$imagen_principal = $database->get("TBL_CUSTOM_VINDGROUP_REPARACIONES_EVIDENCIA_FOTOGRAFICA",
																						"*",
																						[
																							"AND" => [
																										"ID_INSTANCIA" => $INSTANCIA,
																										"ID_AGRAVIO" => $id_agravio,
																										"ID_PROCESO" => $imagen["ID_PROCESO"],
																										"ID_EVIDENCIA" => $imagen["ID_EVIDENCIA"],
																										"PRINCIPAL" => 1,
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

											//Si existe una imagen principal, se actualiza a no principal y se inserta la nueva imagen principal
											if($imagen_principal){

												$database->update("TBL_CUSTOM_VINDGROUP_REPARACIONES_EVIDENCIA_FOTOGRAFICA",
																	[
																		"PRINCIPAL" => 0
																	],
																	[
																		"ID" => $imagen_principal["ID"]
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

										}

										$database->insert("TBL_CUSTOM_VINDGROUP_REPARACIONES_EVIDENCIA_FOTOGRAFICA",
															[
																"ID_INSTANCIA" => $INSTANCIA,
																"ID_AGRAVIO" => $id_agravio,
																"ID_PROCESO" => $imagen["ID_PROCESO"],
																"ID_EVIDENCIA" => $imagen["ID_EVIDENCIA"],
																"EVIDENCIA" => $imagen["EVIDENCIA"],
																"PRINCIPAL" => $imagen["PRINCIPAL"],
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

									else{
										
										$database->update("TBL_CUSTOM_VINDGROUP_REPARACIONES_EVIDENCIA_FOTOGRAFICA",
															[
																"PRINCIPAL" => $imagen["PRINCIPAL"],
																"ARCHIVADO" => $imagen["ARCHIVADO"]															
															],
															[
																"ID" => $imagen["ID"]
															]
										);

									}
										
								}
							
	
						}					

				}
			
			}
			else
			{
				//si el proceso no esta seleccionado, se archivan todas las imagenes asociadas a ese proceso
				foreach($proceso["EVIDENCIA_FOTOGRAFICA"] as $evidencia)
				{					
					if(count($evidencia["IMAGENES"]) > 0){							

							foreach($evidencia["IMAGENES"] as $imagen)
							{
								$database->update("TBL_CUSTOM_VINDGROUP_REPARACIONES_EVIDENCIA_FOTOGRAFICA",
													[
														"ARCHIVADO" => 1
													],
													[
														"ID" => $imagen["ID"],
														"ID_AGRAVIO" => $imagen["ID_AGRAVIO"],
														"ID_PROCESO" => $imagen["ID_PROCESO"],
														"ID_EVIDENCIA" => $imagen["ID_EVIDENCIA"]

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
							

					}					

				}
			}

		}

		return true;
    }, true);
   
	if($respuesta)
    {
		$response = [
                        "response"=>"success", 
                        "title" => "¡Daño actualizado exitosamente!", 
                        "message" => "El daño fue actualizado y guardado correctamente con el identificador único en el sistema: <b> $id_agravio </b>",						
                    ];
    }
    else
    {
        $response = [
                        "response"=>"error",
                        "title" => "Actualización no completada!", 
                        "message"=>"No se pudo realizar la actualización del daño en pala.<br> Código de error: <strong>".
                                    $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                    " <br><strong>Intente recargar la página para llevar a cabo el proceso nuevamente y si esto no soluciona el error, contacte con su administrador de servicios.</strong>"						
                    ];
    }

    print_r(json_encode($response));

		
}, $entidad."_put_reparaciones_palas_agravio");

//GET: OBTENER TODA LA INFORMACIÓN DE UN DAÑO/AGRAVIO DE UN COMPONENTE (TIPO PALA POR AHORA) PARA UN REPORTE PDF
$router->map( 'GET', "$entidad/reparaciones/palas/agravio/pdf/", function(){
    global $database, $INSTANCIA, $USUARIO;

	$data["ID_PROYECTO"] = $_REQUEST["ID_PROYECTO"];
	$data["ID_COMPONENTE_AEROGENERADOR"] = $_REQUEST["ID_COMPONENTE_AEROGENERADOR"];
	$data["ID_DANIO"] = $_REQUEST["ID_DANIO"];

	$codigo_error = "";
    $mensaje_error = "";
	$info_agravio = array();

	$respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $INSTANCIA, &$data, &$num_resultados, $USUARIO, &$info_agravio) 
    {
		$id_proyecto = $data["ID_PROYECTO"];
		$id_componente_aerogenerador = $data["ID_COMPONENTE_AEROGENERADOR"];
		$id_danio = $data["ID_DANIO"];		

		if(!$id_proyecto || !$id_componente_aerogenerador || !$id_danio || $id_proyecto == 'null' || $id_componente_aerogenerador == 'null' || $id_danio == 'null')
		{
			$codigo_error = "VND-RPC-0010";
			$mensaje_error = "Error de parámetros recibidos para la consulta:";
			return false;
		}
		//Obtención de la relación aerogenerador/componente
		$aerogenerador_componente = $database -> get ( 	"TBL_CUSTOM_VINDGROUP_AEROGENERADORES_COMPONENTES", "*",
																		[
																			"ID" => $id_componente_aerogenerador,
																		]
		);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}

		$info_proyecto = $database->select("TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES",
											[
												"[>]TBL_CUSTOM_VINDGROUP_AEROGENERADORES" => ["ID_AEROGENERADOR" => "ID"],
												"[>]TBL_CUSTOM_VINDGROUP_PROYECTOS" => ["ID_PROYECTO" => "ID"],
												"[>]TBL_CUSTOM_VINDGROUP_CLIENTES" => ["TBL_CUSTOM_VINDGROUP_PROYECTOS.ID_CLIENTE" => "ID"],
												"[>]TBL_CUSTOM_VINDGROUP_PARQUES" => ["TBL_CUSTOM_VINDGROUP_PROYECTOS.ID_PARQUE" => "ID"],
												"[>]TBL_CUSTOM_VINDGROUP_SERVICIOS" => ["TBL_CUSTOM_VINDGROUP_PROYECTOS.ID_SERVICIO" => "ID"],
												"[>]TBL_CUSTOM_VINDGROUP_REPORTES_FIRMA" => ["TBL_CUSTOM_VINDGROUP_PROYECTOS.ID" => "ID_PROYECTO"]
											],
											[
												"TBL_CUSTOM_VINDGROUP_PROYECTOS.ID(ID_PROYECTO)",
												"TBL_CUSTOM_VINDGROUP_CLIENTES.NOMBRE_CONTACTO(CLIENTE)",
												"TBL_CUSTOM_VINDGROUP_PROYECTOS.CONTRATISTA(EMPRESA)",
												"TBL_CUSTOM_VINDGROUP_PROYECTOS.NOMBRE(NOMBRE_PROYECTO)",
												"TBL_CUSTOM_VINDGROUP_AEROGENERADORES.NOMBRE(NOMBRE_AERO)",
												"TBL_CUSTOM_VINDGROUP_PARQUES.PARQUE",
												"ALTURA" => "",
												"TBL_CUSTOM_VINDGROUP_PARQUES.MODELO_DE_TURBINA(MODELO)",
												"COMPONENTE" => null,
												"TBL_CUSTOM_VINDGROUP_AEROGENERADORES.NUMERO_SERIE",
												"TBL_CUSTOM_VINDGROUP_PROYECTOS.FABRICANTE",
												"TBL_CUSTOM_VINDGROUP_SERVICIOS.NOMBRE(TIPO_SERVICIO)",
												"TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ULTIMA_INSPECCION(FECHA_INSPECCION)",
												"TBL_CUSTOM_VINDGROUP_PROYECTOS.ENCARGADO_NOMBRE",
												"TBL_CUSTOM_VINDGROUP_PROYECTOS.TECNICO_NOMBRE",
												"TBL_CUSTOM_VINDGROUP_PROYECTOS.SUPERVISOR_NOMBRE",
												"TBL_CUSTOM_VINDGROUP_REPORTES_FIRMA.ID(ID_FIRMA)",
												"TBL_CUSTOM_VINDGROUP_REPORTES_FIRMA.ARCHIVO"
											],
											[
												"TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES.ID_AEROGENERADOR" => $aerogenerador_componente["ID_AEROGENERADOR"],
												"TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES.ID_PROYECTO" => $id_proyecto,
												"TBL_CUSTOM_VINDGROUP_PROYECTOS.ID_INSTANCIA" => $INSTANCIA,
												"TBL_CUSTOM_VINDGROUP_PROYECTOS.ACTIVO" => 1
											]
		);
		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}

		$info_agravio["INFO_PROYECTO"] = $info_proyecto;

		//Obtención de los datos generales de un daño/agravio
		$detalle_agravio = $database -> get ( 	"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS",
												[
													"[>]TBL_CUSTOM_VINDGROUP_AEROGENERADORES_COMPONENTES" => ["ID_COMPONENTE_AEROGENERADOR" => "ID"],
													"[>]TBL_CUSTOM_VINDGROUP_COMPONENTES" => ["TBL_CUSTOM_VINDGROUP_AEROGENERADORES_COMPONENTES.ID_COMPONENTE" => "ID"],
												],
												[
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.ID(ID_DANIO)",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.NO_REPARACION",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.SERIE",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.TIPO_REPARACION",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.HUMEDAD_RELATIVA",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.TEMPERATURA_AMBIENTE",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.CATEGORIZACION_DANIOS",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.FECHA_INSPECCION",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.ALTURA_AERO",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.LONGITUD_AERO",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.FABRICANTE_AERO",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.COMPONENTE_AERO",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.DESCRIPCION",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.PROFUNDIDAD",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.POSICION",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.RADIO_INICIO",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.RADIO_FIN",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.DIMENSIONES",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.BORDE",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.MODELO_AEROGENERADOR",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.MODELO_PALA",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.FIRMA_CALIDAD",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.FIRMA_TECNICO",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.FIRMA_CLIENTE",
													"FECHA_ACTUALIZACION" => Medoo\Medoo::raw("DATE_FORMAT(TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.FECHA_ACTUALIZACION, '%d/%m/%Y')"),
													"TBL_CUSTOM_VINDGROUP_COMPONENTES.NOMBRE(NOMBRE_PALA)",
												],
												[
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.ID_INSTANCIA" => $INSTANCIA,
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.ID_COMPONENTE_AEROGENERADOR" => $id_componente_aerogenerador,
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.ID_PROYECTO" => $id_proyecto,
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.ARCHIVADO" => "0",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.ID" => $id_danio,
												]
		);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}
			
		if($detalle_agravio["FIRMA_CALIDAD"] != "")
		{
			$info_firma_calidad = $database->get("TBL_SUPERADMIN_USUARIOS", "*", ["ID" => $detalle_agravio["FIRMA_CALIDAD"]]);
			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
			}
			$detalle_agravio["INFO_FIRMA_CALIDAD"] = $info_firma_calidad;
			
		}
		if($detalle_agravio["FIRMA_TECNICO"] != null)
		{
			$info_firma_tecnico = $database->get("TBL_SUPERADMIN_USUARIOS", "*", ["ID" => $detalle_agravio["FIRMA_TECNICO"]]);
			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
			}
			$detalle_agravio["INFO_FIRMA_TECNICO"] = $info_firma_tecnico;
		}
		if($detalle_agravio["FIRMA_CLIENTE"] != null)
        {
            $info_firma_cliente = $database->get("TBL_CUSTOM_VINDGROUP_CLIENTES_USUARIOS", ["NOMBRE","APELLIDOS","PUESTO"], ["ID" => $detalle_agravio["FIRMA_CLIENTE"]]);
            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
            $detalle_agravio["INFO_FIRMA_CLIENTE"] = $info_firma_cliente;
        }
		$info_agravio["GENERALES"] = $detalle_agravio;

		//Obtención de herramientas utilizadas
		$lista_herramientas = $database -> query ("	SELECT 
														TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_HERRAMIENTAS.ID,
														TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_HERRAMIENTAS.NOMBRE,
														CASE WHEN TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_HERRAMIENTAS.ID_AGRAVIO IS NOT NULL THEN TRUE ELSE FALSE END AS SELECTED

													FROM TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_HERRAMIENTAS 
													LEFT JOIN TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_HERRAMIENTAS 
														ON TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_HERRAMIENTAS.ID = TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_HERRAMIENTAS.ID_HERRAMIENTA 
														AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_HERRAMIENTAS.ARCHIVADO = 0
														AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_HERRAMIENTAS.ID_AGRAVIO = ".$database->quote($id_danio)." 

													WHERE TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_HERRAMIENTAS.ARCHIVADO = 0 
														AND TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_HERRAMIENTAS.ID_INSTANCIA = $INSTANCIA 
		")->fetchAll(PDO::FETCH_ASSOC);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}

		$lista_herramientas = array_map(function($elemento){
			$elemento["SELECTED"] = ($elemento["SELECTED"] == 1);
			return $elemento;
		}, $lista_herramientas);

		$info_agravio["HERRAMIENTAS"] = $lista_herramientas;

		//Obtención de insumos (sustancias químicas) utilizados
		$lista_sustancias = $database -> query ("	SELECT 
														TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_SUSTANCIAS.ID,
														TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_SUSTANCIAS.NOMBRE_SUSTANCIA,
														TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_SUSTANCIAS.DESCRIPCION,
														CASE WHEN TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_SUSTANCIAS.MARCA IS NOT NULL THEN TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_SUSTANCIAS.MARCA ELSE '' END AS MARCA,
														CASE WHEN TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_SUSTANCIAS.ID_AGRAVIO IS NOT NULL THEN TRUE ELSE FALSE END AS SELECTED

													FROM TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_SUSTANCIAS 
													LEFT JOIN TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_SUSTANCIAS 
														ON TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_SUSTANCIAS.ID = TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_SUSTANCIAS.ID_SUSTANCIA 
														AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_SUSTANCIAS.ARCHIVADO = 0
														AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_SUSTANCIAS.ID_AGRAVIO = ".$database->quote($id_danio)." 

													WHERE TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_SUSTANCIAS.ARCHIVADO = 0 
														AND TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_SUSTANCIAS.ID_INSTANCIA = $INSTANCIA 
		")->fetchAll(PDO::FETCH_ASSOC);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}

		$lista_sustancias = array_map(function($elemento){
			$elemento["SELECTED"] = ($elemento["SELECTED"] == 1);
			return $elemento;
		}, $lista_sustancias);		

		$info_agravio["SUSTANCIAS"] = $lista_sustancias;

		//Obtención de insumos (telas) utilizados
		$lista_telas = $database -> query ("	SELECT 
													TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_TELAS.ID,
													TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_TELAS.NOMBRE,
													TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_TELAS.DESCRIPCION,
                                                    TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_TELAS.MEDIDA,
													CASE WHEN TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_TELAS.MEDIDA IS NOT NULL THEN TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_TELAS.MEDIDA ELSE '' END AS MEDIDA,
													CASE WHEN TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_TELAS.UNIDAD_MEDIDA IS NOT NULL THEN TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_TELAS.UNIDAD_MEDIDA ELSE '' END AS UNIDAD_MEDIDA,
													CASE WHEN TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_TELAS.ID_AGRAVIO IS NOT NULL THEN TRUE ELSE FALSE END AS SELECTED

												FROM TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_TELAS 
												LEFT JOIN TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_TELAS 
													ON TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_TELAS.ID = TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_TELAS.ID_TELA 
													AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_TELAS.ARCHIVADO = 0 
													AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_TELAS.ID_AGRAVIO = ".$database->quote($id_danio)."

												WHERE TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_TELAS.ARCHIVADO = 0 
													AND TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_TELAS.ID_INSTANCIA = $INSTANCIA 
		")->fetchAll(PDO::FETCH_ASSOC);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}

		$lista_telas = array_map(function($elemento){
			$elemento["SELECTED"] = ($elemento["SELECTED"] == 1);
			return $elemento;
		}, $lista_telas);

		$info_agravio["TELAS"] = $lista_telas;

		//Obtención de materiales/consumibles utilizados
		$lista_consumibles = $database -> query ("	SELECT 
														TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_CONSUMIBLES.ID,
														TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_CONSUMIBLES.NOMBRE_CONSUMIBLE,
														TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_CONSUMIBLES.NUMERO_SERIE,
														TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_CONSUMIBLES.NUMERO_LOTE,
														DATE_FORMAT(TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_CONSUMIBLES.FECHA_CADUCIDAD, '%d/%m/%Y') AS FECHA_CADUCIDAD,
														TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_CONSUMIBLES.CANTIDAD_UTILIZADA

													FROM TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_CONSUMIBLES 
													LEFT JOIN TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_CONSUMIBLES 
														ON TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_CONSUMIBLES.ID = TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_CONSUMIBLES.ID_CONSUMIBLE 
														AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_CONSUMIBLES.ARCHIVADO = 0
														AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_CONSUMIBLES.ID_AGRAVIO = ".$database->quote($id_danio)." 

													WHERE TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_CONSUMIBLES.ARCHIVADO = 0 
														AND TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_CONSUMIBLES.ID_INSTANCIA = $INSTANCIA
														AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS_CONSUMIBLES.ARCHIVADO = 0
		")->fetchAll(PDO::FETCH_ASSOC);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}

		$info_agravio["CONSUMIBLES"] = $lista_consumibles;

		//Obtención de los procesios de reparación utilizados
		$orden_procesos = $database->select("TBL_CUSTOM_VINDGROUP_ORDEN_PROCESOS",
				["PROCESOS"],
				[
						"ID_PROYECTO" => $data["ID_PROYECTO"],
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_COMPONENTE_AEROGENERADOR" => $data["ID_COMPONENTE_AEROGENERADOR"],
						"ID_DANIO" => $data["ID_DANIO"],
						"ORDER" => ["ORDEN" => "ASC"]
				]);

		$procesos_nombres = array_column($orden_procesos, 'PROCESOS');

		if(!empty($procesos_nombres))
		{
				$lista_procesos = [];
				foreach ($procesos_nombres as $nombre_proceso)
				{
						$proceso_info = $database->select("TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_PROCESOS", "*",
							[
								"NOMBRE" => $nombre_proceso,
								"ARCHIVADO" => 0
							]
						);
						if(!empty($proceso_info))
						{
							$lista_procesos = array_merge($lista_procesos, $proceso_info);
						}
				}
		}
		else
		{
			$lista_procesos = $database->select("TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_PROCESOS", "*",
				[
					"ARCHIVADO" => 0
				]
			);
		}

		$error_info = $database->error();
		if($error_info[2])
		{
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
		}

		foreach($lista_procesos as $key => $proceso){

			$lista_proce = $database->select("TBL_CUSTOM_VINDGROUP_REPARACIONES_EVIDENCIA_FOTOGRAFICA",
												[
													"[><]TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_EVIDENCIA_FOTOGRAFICA " => ["ID_EVIDENCIA" => "ID"]
												],
												[
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_EVIDENCIA_FOTOGRAFICA.ID",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_EVIDENCIA_FOTOGRAFICA.EVIDENCIA",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_EVIDENCIA_FOTOGRAFICA.NOMBRE_EVIDENCIA",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_EVIDENCIA_FOTOGRAFICA.ORDEN",

												],
												[
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_EVIDENCIA_FOTOGRAFICA.ID_INSTANCIA" => $INSTANCIA,
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_EVIDENCIA_FOTOGRAFICA.ID_AGRAVIO" => $id_danio,
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_EVIDENCIA_FOTOGRAFICA.ID_PROCESO" => $proceso["ID_PROCESO"],
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_EVIDENCIA_FOTOGRAFICA.ARCHIVADO" => 0,
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_EVIDENCIA_FOTOGRAFICA.EVALUACION_PREVIA" => 0,
													"ORDER" => 
														[
															"TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_EVIDENCIA_FOTOGRAFICA.ORDEN" => "ASC",
															"TBL_CUSTOM_VINDGROUP_REPARACIONES_EVIDENCIA_FOTOGRAFICA.FECHA_ACTUALIZACION" => "ASC",
															"TBL_CUSTOM_VINDGROUP_REPARACIONES_EVIDENCIA_FOTOGRAFICA.ID" => "ASC"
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

			if(count($lista_proce) > 0)
				$lista_procesos[$key]["EVIDENCIA_FOTOGRAFICA"] = $lista_proce;
			
			else
				$lista_procesos[$key]["EVIDENCIA_FOTOGRAFICA"] = [];
			
		}
		foreach($lista_procesos as $index => $proceso){

			$existe = $database->has($proceso["TABLA_PROCESO"], ["ARCHIVADO" => 0, "ID_AGRAVIO" => $id_danio]);
			
			$error_info = $database->error();

			if ($error_info[2])
			{
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
			}

			$lista_procesos[$index]["SELECTED"] = $existe;
			$lista_procesos[$index]["COMPLETADO"] = 0;

			if($existe){
				$arr1 = $database->get($proceso["TABLA_PROCESO"],"*",["ARCHIVADO" => 0, "ID_AGRAVIO" => $id_danio]);
				$lista_procesos[$index] = array_merge($lista_procesos[$index], $arr1);
			}
		}

		$info_agravio["PROCESOS"] = $lista_procesos;

		// Falta definir aquí la parte de imágenes
		
		return true;
    }, true);
	if($mensaje_error == "")
    {
		$response = [
                        "response"=>"success", 
                        "data" => $info_agravio
                    ];
    }
    else
    {
        $response = [
						"response"=>"error",
						"title" => "¡No se pudieron obtener los datos!", 
						"message"=>"No se pudo obtener los datos del daño/agravio del componente.<br> Código de error: <strong>".
						$codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
						" <br><strong>Intente recargar la página y si esto no soluciona el error, contacte con su administrador de servicios.</strong>"
                    ];
    }

    print_r(json_encode($response));

}, $entidad."_get_reparaciones_palas_agravio_pdf");

// =================== GET ALL PROYECTOS CONTROL DE CALIDAD =================== 
$router->map('GET', "$entidad/control_calidad/proyectos/", function () {

	global $database, $INSTANCIA, $USUARIO;

	$codigo_error = "";
    $mensaje_error = "";

	$id_agravios = [];
	$id_proyectos = [];
	$proyectos = [];

	$cat = $_REQUEST["cat"];
	$status = $_REQUEST["status"];
	$where = "";

	if ($cat != "") {		
		$where .= "AND TBL_CUSTOM_VINDGROUP_SERVICIOS.CATEGORIA = '$cat'" ;
	}
	if ($status != "") {		
		$where .= "AND TBL_CUSTOM_VINDGROUP_PROYECTOS.STATUS = '$status'";
	}

	$respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $INSTANCIA, &$id_proyectos, &$id_agravios,&$where, &$proyectos, $USUARIO) 
    {
		$procesos = $database->select("TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_PROCESOS","*",["ARCHIVADO" => 0]);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}		

		$agravios_completos = $database->select('TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS',
													[
														'ID_PROYECTO'
													], 
													Medoo\Medoo::raw('WHERE TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.ID_INSTANCIA = '.$INSTANCIA.'
													AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.ARCHIVADO = 0 
													AND (        TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.DANIO_COMPLETADO <> 0 
													OR TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.HERRAMIENTAS_COMPLETADO <> 0 
													OR TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.INSUMOS_COMPLETADO <> 0 
													OR TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.MATERIA_COMPLETADO <> 0) 
													GROUP BY TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.ID_PROYECTO')
														
													
		);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}	
		foreach($agravios_completos as $agravio){								

			array_push($id_proyectos, $agravio["ID_PROYECTO"]);

		}

		foreach($procesos as $proceso){

			$proceso_completo = $database->select($proceso["TABLA_PROCESO"],
												[
													"[><]TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS" => ["ID_AGRAVIO" => "ID"]
												],
												[
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.ID_PROYECTO"
												],
												[
													$proceso["TABLA_PROCESO"].".COMPLETADO[!]" => 0
												]
												);
												
			foreach($proceso_completo as $pro){

				array_push($id_proyectos, $pro["ID_PROYECTO"]);

			}

		}

		$proyectos = $database->select("TBL_CUSTOM_VINDGROUP_PROYECTOS",
										[
											"[><]TBL_CUSTOM_VINDGROUP_CLIENTES" => ["ID_CLIENTE" => "ID"],
											"[><]TBL_CUSTOM_VINDGROUP_PARQUES" => ["ID_PARQUE" => "ID"],
											"[>]TBL_CUSTOM_VINDGROUP_SERVICIOS" => ["ID_SERVICIO" => "ID"]

										],
										[
											"TBL_CUSTOM_VINDGROUP_PROYECTOS.ID", 
											"TBL_CUSTOM_VINDGROUP_PROYECTOS.CODIGO",
											"TBL_CUSTOM_VINDGROUP_PROYECTOS.NOMBRE", 
											"TBL_CUSTOM_VINDGROUP_CLIENTES.NOMBRE_CONTACTO (CLIENTE)",
											"ID_CLIENTE", 
											"TBL_CUSTOM_VINDGROUP_PARQUES.PARQUE", 
											"ID_PARQUE", 
											"TBL_CUSTOM_VINDGROUP_SERVICIOS.NOMBRE (SERVICIO)",
											"ID_SERVICIO", 
											"CATEGORIA", 
											"TBL_CUSTOM_VINDGROUP_PROYECTOS.FECHA_CREACION", 
											"FECHA_INICIO", 
											"FECHA_FIN", 
											"WTGS", 
											"TBL_CUSTOM_VINDGROUP_PROYECTOS.STATUS", 
											"ENCARGADO_NOMBRE", 
											"ENCARGADO_TELEFONO", 
											"ENCARGADO_CORREO", 
											"ENCARGADO_PUESTO", 
											"ETAPA"
										],
										Medoo\Medoo::raw("WHERE TBL_CUSTOM_VINDGROUP_PROYECTOS.ACTIVO = 1 AND TBL_CUSTOM_VINDGROUP_PROYECTOS.ID IN (" . implode(',', $id_proyectos) . ") $where")
										);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}		

		$columns = [

		];	
	
		
		
		return true;
    }, true);
   
	if($mensaje_error == "")
    {
		$response = [
                        "response"=>"success",	 
                        "data" => $proyectos,
						"ids_proyectos" => $id_proyectos
                    ];
    }
    else
    {
        $response = [
						"response"=>"error",
						"title" => "¡No se pudieron obtener los datos!", 
						"message"=>"No se pudo obtener la información de los proyectos.<br> Código de error: <strong>".
						$codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
						" <br><strong>Intente recargar la página y si esto no soluciona el error, contacte con su administrador de servicios.</strong>",
						"last" => $database->last()
                    ];
    }

    print_r(json_encode($response));

}, $entidad . "_get_proyectos_control_calidad");

// ============== OBTENER AEROGNERADORES BY ID_PROYECTO ================
$router->map('GET', "$entidad/control_calidad/agravios/", function () {
	global $database, $INSTANCIA;
	$id_proyecto = $_REQUEST["id_proyecto"];
	$busqueda = $_REQUEST["busqueda"];

	// Lectura de página actual
	$pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];
	$where = "";
	if ($busqueda != null && $busqueda != "")
	{
		$where .= "AND TBL_CUSTOM_VINDGROUP_AEROGENERADORES.NOMBRE LIKE '%$busqueda%'";

	}
	$limit = "";
	if($pagina &&  $registros_pagina && $pagina != 'null' && $registros_pagina != 'null' ) {
		$limit .= ("LIMIT ".(($pagina - 1) * $registros_pagina).", ".$registros_pagina);
	}

	$codigo_error = "";
    $mensaje_error = "";

	$lista_agravios = [];

	$respuesta = $database->action(function($database) use ($id_proyecto, &$aerogeneradores, &$codigo_error, &$mensaje_error, $INSTANCIA, $where, $limit)
	{

		$aerogeneradores= $database->query("SELECT 

												TBL_CUSTOM_VINDGROUP_AEROGENERADORES_COMPONENTES.ID_AEROGENERADOR,
												TBL_CUSTOM_VINDGROUP_AEROGENERADORES.NOMBRE,
												GROUP_CONCAT(DISTINCT TBL_CUSTOM_VINDGROUP_AEROGENERADORES_COMPONENTES.ID ORDER BY TBL_CUSTOM_VINDGROUP_COMPONENTES.NOMBRE ASC) AS ID_PALAS,
												GROUP_CONCAT(DISTINCT TBL_CUSTOM_VINDGROUP_COMPONENTES.NOMBRE ORDER BY TBL_CUSTOM_VINDGROUP_COMPONENTES.NOMBRE ASC) AS NOMBRE_PALAS,
												MAX(TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.FECHA_ACTUALIZACION) AS FECHA_ACTUALIZACION_MAX,
												COUNT(DISTINCT TBL_CUSTOM_VINDGROUP_AEROGENERADORES_COMPONENTES.ID) AS NO_PALAS,
												COALESCE(ROUND(AVG((DANIO_COMPLETADO + HERRAMIENTAS_COMPLETADO + INSUMOS_COMPLETADO + MATERIA_COMPLETADO) / (4 * 3.0) * 100), 2), 0) AS PROGRESO,
												COUNT(TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.ID) AS NO_REPARACIONES
											
											FROM TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS
											INNER JOIN TBL_CUSTOM_VINDGROUP_AEROGENERADORES_COMPONENTES ON TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.ID_COMPONENTE_AEROGENERADOR = TBL_CUSTOM_VINDGROUP_AEROGENERADORES_COMPONENTES.ID
											INNER JOIN TBL_CUSTOM_VINDGROUP_COMPONENTES ON TBL_CUSTOM_VINDGROUP_AEROGENERADORES_COMPONENTES.ID_COMPONENTE = TBL_CUSTOM_VINDGROUP_COMPONENTES.ID
											INNER JOIN TBL_CUSTOM_VINDGROUP_AEROGENERADORES ON TBL_CUSTOM_VINDGROUP_AEROGENERADORES_COMPONENTES.ID_AEROGENERADOR = TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ID
											WHERE TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.ID_PROYECTO = ".$database->quote($id_proyecto)."
											 AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.CONTROL_CALIDAD = 1
											AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.ARCHIVADO = 0
											".$where."
											
											GROUP BY 
												TBL_CUSTOM_VINDGROUP_AEROGENERADORES_COMPONENTES.ID_AEROGENERADOR, TBL_CUSTOM_VINDGROUP_AEROGENERADORES.NOMBRE
											ORDER BY 
												FECHA_ACTUALIZACION_MAX DESC
											".$limit."
	
		")->fetchAll(PDO::FETCH_ASSOC);
		// Obtener información del error
		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}


		//Dividir las cadenas de id_palas y nombre_palas en arreglos
		foreach($aerogeneradores as $key => $aero){
			$id_agravios = $database->select("TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES",
												[
													"[>]TBL_CUSTOM_VINDGROUP_AEROGENERADORES_COMPONENTES" => ["TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES.ID_AEROGENERADOR" => "ID_AEROGENERADOR"],
													"[><]TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS" => ["TBL_CUSTOM_VINDGROUP_AEROGENERADORES_COMPONENTES.ID" => "ID_COMPONENTE_AEROGENERADOR"]
												],
												[
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.ID (ID_REPARACION)",
												], 
												[
													"TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES.ID_AEROGENERADOR" => $aero["ID_AEROGENERADOR"],
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.ARCHIVADO" => "0",
													"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.CONTROL_CALIDAD" => "1",
												]
			);
			// Obtener información del error
			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
			}
			$procesos = $database ->select("TBL_CUSTOM_VINDGROUP_REPARACIONES_CATALOGO_PROCESOS", 
												[
													"TABLA_PROCESO"
												], 
												[
													"ID_INSTANCIA" => $INSTANCIA,
													"ARCHIVADO" => "0"

												]
			);
			// Obtener información del error
			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
			}
			//consultar cada tabla de procesos y obtener el numero de completado
			$promedio_completado = 0;

			if (count($id_agravios) > 0) {
				foreach ($id_agravios as $key2 => $id_agravio) {
					$num_procesos_completados = 0;  // Inicializar el contador para cada id_agravio
					$promedio_general = 0;  // Inicializar el promedio para cada id_agravio
			
					foreach ($procesos as $key1 => $proceso) {
						$completados = $database->get($proceso["TABLA_PROCESO"],
							["COMPLETADO"],
							[
								"ID_AGRAVIO" => $id_agravio["ID_REPARACION"],
								"ARCHIVADO" => "0"
							]
						);
			
						// Obtener información del error
						$error_info = $database->error();
						if ($error_info[2]) {
							$codigo_error = $error_info[1];
							$mensaje_error = $error_info[2];
							return false;
						}
			
						// Por cada proceso obtener completado obtener el promedio
						if ($completados) {
							$num_procesos_completados++;
							// Obtener el promedio de completado
							$promedio_general += floatval($completados["COMPLETADO"]);
						}
					}
			
					// Calcular el promedio general correctamente para cada id_agravio
					$promedio_general = $num_procesos_completados > 0 ? ($promedio_general / ($num_procesos_completados * 3)) * 100 : 0;
			
					// Haz algo con $promedio_general aquí, ya que este es el promedio por id_agravio
					$promedio_completado += $promedio_general / count($id_agravios);
				}
			}

			$aerogeneradores[$key]["PROGRESO"] = round(($promedio_completado + floatval($aero["PROGRESO"])) / 2, 2);



			$id_palas = explode(",", $aero["ID_PALAS"]);
			$nombre_palas = explode(",", $aero["NOMBRE_PALAS"]);
			
			$lista_palas = [];
			for($i = 0; $i < count($id_palas); $i++){
				// validar si existen reparaciones en proceso, si existen agregar un campo status con valor 1 y si no agregar un campo status con valor 0
				$reparaciones = $database->has('TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS', [
					'ID_COMPONENTE_AEROGENERADOR' => $id_palas[$i],
					'ID_INSTANCIA' => $INSTANCIA,
					"STATUS" => "EN PROCESO",
					"CONTROL_CALIDAD" => "1",
					"ARCHIVADO" => "0"
				]);
				// Obtener información del error
				$error_info = $database->error();
				if ($error_info[2])
				{
					$codigo_error = $error_info[1];
					$mensaje_error = $error_info[2];
					return false;
				}
				//obtener el numero de reparaciones por cada pala
				$numero_reparaciones = $database->count('TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS', [
					'ID_COMPONENTE_AEROGENERADOR' => $id_palas[$i],
					'ID_INSTANCIA' => $INSTANCIA,
					'ARCHIVADO' => '0'
				]);
				// Obtener información del error
				$error_info = $database->error();
				if ($error_info[2])
				{
					$codigo_error = $error_info[1];
					$mensaje_error = $error_info[2];
					return false;
				}
				//agregar el numero de reparaciones y el status a la lista de palas
				if($reparaciones){
					$lista_palas[] = ["ID" => $id_palas[$i], "NOMBRE" => $nombre_palas[$i], "STATUS" => 1, "NUMERO_REPARACIONES" => $numero_reparaciones];
				}else{
					$lista_palas[] = ["ID" => $id_palas[$i], "NOMBRE" => $nombre_palas[$i], "STATUS" => 0, "NUMERO_REPARACIONES" => $numero_reparaciones];
				}
			}
			$aerogeneradores[$key]["PALAS"] = $lista_palas;
			unset($aerogeneradores[$key]["ID_PALAS"]);
			unset($aerogeneradores[$key]["NOMBRE_PALAS"]);
		}

	return true;	
	},true);

	if($respuesta)
	{	
		$response["response"] = "success";
		$response["data"] = $aerogeneradores;			
	}
	else
	{
		$response["response"] = "error";
		$response["title"] = "¡No logramos obtener los procesos!";
		$response["message"] = "Hubo problemas internos al intentar obtener los procesos del proyecto. <br> Código de error: <strong>". 
								$codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
								" <br><strong>Contacte a su administrador y envie una captura del error.</strong>";
	}

	
	print_r(json_encode($response));
}, $entidad . "get_agravios_control_calidad");

//UPDATE: APROBAR/RECHAZAR PESTAÑA DE DANIO
$router->map( 'PUT', "$entidad/reparaciones/aprobar_rechazar/agravio/", function(){
    global $database, $INSTANCIA, $USUARIO;

	$data = file_get_contents('php://input');
	$data = json_decode($data, true);

	$codigo_error = "";
    $mensaje_error = "";


	$respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $INSTANCIA, &$data, $USUARIO) 
    {
		$data_general = $data["DATA_GENERAL"];

		$status = $data["STATUS"];
		$proceso = $data["PESTANIA"];
	
		if($proceso == 0){
			$columnas_x_actualizar = "DANIO_COMPLETADO";
		}
		elseif($proceso == 1){
			$columnas_x_actualizar = "HERRAMIENTAS_COMPLETADO";
		}
		elseif($proceso == 2){
			$columnas_x_actualizar = "INSUMOS_COMPLETADO";
		}
		elseif($proceso == 3){
			$columnas_x_actualizar = "MATERIA_COMPLETADO";
		}

		//Inserción de los datos generales de un daño/agravio
		$database -> update( 	"TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS",
								[
									$columnas_x_actualizar => $status
								],
								[
									"ID" => $data_general["ID"],
									"ID_INSTANCIA" => $INSTANCIA,
									"ID_COMPONENTE_AEROGENERADOR" => $data_general["ID_COMPONENTE_AEROGENERADOR"],
									"ID_PROYECTO" => $data_general["ID_PROYECTO"],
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
   
	if($mensaje_error == "")
    {
		$response = [
                        "response"=>"success", 
                        "title" => "¡Aprobado existosamente!", 
                        "message" => "El proceso fue aprobado/rechazado de manera correcta.",
						"last" => $database->last(),

                    ];
    }
    else
    {
        $response = [
                        "response"=>"error",
                        "title" => "Actualización no completada!", 
                        "message"=>"No se pudo realizar la aprobación/rechazo del proceso.<br> Código de error: <strong>".
                                    $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                    " <br><strong>Intente recargar la página para llevar a cabo el proceso nuevamente y si esto no soluciona el error, contacte con su administrador de servicios.</strong>",
									"last" => $database->last()										
                    ];
    }

    print_r(json_encode($response));

}, $entidad."_put_aprobar_rechazar_agravio");

//UPDATE: FIRMAR COMPLETADO DANIO
$router->map( 'PUT', "$entidad/reparaciones/firmar_completado/agravio/", function(){
    global $database, $INSTANCIA, $USUARIO;

	$codigo_error = "";
    $mensaje_error = "";

	$id_danio = $_REQUEST["ID_DANIO"];
	$id_componente_aerogenerador = $_REQUEST["ID_COMPONENTE_AEROGENERADOR"];
	$id_proyecto = $_REQUEST["ID_PROYECTO"];
	$per_usuario = $_REQUEST["usuario"];

	$respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$id_danio, &$id_componente_aerogenerador, &$id_proyecto, $per_usuario, $INSTANCIA, $USUARIO) 
    {
		$columna_x_actualizar = [];
		
		if($per_usuario == 1){
			$columna_x_actualizar = "FIRMA_TECNICO";
		}
		else if ($per_usuario == 2){
			$columna_x_actualizar = "FIRMA_CALIDAD"; 
		}

		$firma = $database->update("TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS",
									[
										$columna_x_actualizar => $USUARIO
									],
									[
										"ID" => $id_danio,
										"ID_INSTANCIA" => $INSTANCIA,
										"ID_COMPONENTE_AEROGENERADOR" => $id_componente_aerogenerador,
										"ID_PROYECTO" => $id_proyecto
									]
								);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}

		if($database->has("TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS",
							[
								"ID" => $id_danio,
								"ID_INSTANCIA" => $INSTANCIA,
								"ID_COMPONENTE_AEROGENERADOR" => $id_componente_aerogenerador,
								"ID_PROYECTO" => $id_proyecto,
								"FIRMA_CALIDAD[!]" => null,
								"FIRMA_TECNICO[!]" => null
							]	
						)
		){
			$agravio_completado = $database->update("TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS",
													[
														"STATUS" => "FINALIZADO"
													],
													[
														"ID" => $id_danio,
														"ID_INSTANCIA" => $INSTANCIA,
														"ID_COMPONENTE_AEROGENERADOR" => $id_componente_aerogenerador,
														"ID_PROYECTO" => $id_proyecto
													]
						);
		}


		return true;
    }, true);
   
	if($mensaje_error == "")
    {
		$response = [
                        "response"=>"success", 
                        "title" => "¡Firmado existosamente!", 
                        "message" => "El agravio fue firmado de manera correcta."						

                    ];
    }
    else
    {
        $response = [
                        "response"=>"error",
                        "title" => "¡No se firmo el agravio!", 
                        "message"=>"No se pudo realizar la firma del agravio.<br> Código de error: <strong>".
                                    $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                    " <br><strong>Intente recargar la página para llevar a cabo el proceso nuevamente y si esto no soluciona el error, contacte con su administrador de servicios.</strong>"						
                    ];
    }

    print_r(json_encode($response));

}, $entidad."_put_firma_completo_agravio");

//GET LISTA DE DAÑOS/AGRAVIOS EN UN COMPONENTE DE AEROGENERADOR EN DETERMINADO PROYECTO CONTROL DE CALIDAD
$router->map( 'GET', "$entidad/reparaciones/palas/all_agravios/contorl_calidad/", function(){
    global $database, $INSTANCIA;

	$codigo_error = "";
    $mensaje_error = "";
	$lista_agravios = null;
	$num_resultados = 0;

	$respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $INSTANCIA, &$lista_agravios, &$num_resultados) 
    {
		$lista_agravios = $database->select( "TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS", "*",
												[
													"ID_INSTANCIA" => $INSTANCIA,
													"ID_COMPONENTE_AEROGENERADOR" => $_REQUEST["ID_COMPONENTE_AEROGENERADOR"],
													"ID_PROYECTO" => $_REQUEST["ID_PROYECTO"],
													"ARCHIVADO" => "0",
													"CONTROL_CALIDAD" => "1",
													"ORDER" => [
														"STATUS" => "ASC",
														"FECHA_ACTUALIZACION" => "DESC",
														]

												]
		);
		foreach($lista_agravios as $key => $agravio){

			if($database->has("TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS",
								[
									"ID" => $agravio["ID"],
									"ID_INSTANCIA" => $INSTANCIA,
									"ID_COMPONENTE_AEROGENERADOR" => $_REQUEST["ID_COMPONENTE_AEROGENERADOR"],
									"ID_PROYECTO" => $_REQUEST["ID_PROYECTO"],
									"DANIO_COMPLETADO" => 3,
									"HERRAMIENTAS_COMPLETADO" => 3,
									"MATERIA_COMPLETADO" => 3,
									"INSUMOS_COMPLETADO" => 3,
									"PROCESOS_COMPLETADO" => 3,
									"ARCHIVADO" => "0",
								]
							)
			){
				$lista_agravios[$key]["COMPLETADO"] = true;
			}
			else{
				$lista_agravios[$key]["COMPLETADO"] = false;
			}

		}		

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}

		$num_resultados = count($lista_agravios);
		if(!$num_resultados)
		{
			$codigo_error = "VND-RPC-0009";
			$mensaje_error = "No hay una lista de daños para este componente";
			return false;
		}

		return true;
    }, true);
   
	if($mensaje_error == "")
    {
		$response = [
                        "response"=>"success", 
                        "data" => $lista_agravios,
                        "NUM_RESULTADOS" => $num_resultados,
						"last" => $database->last()
                    ];
    }
    else
    {
        $response = [
                        "response"=>"error",
                        "title" => "¡No se pudieron obtener los datos!", 
                        "message"=>"No se pudo obtener la lista de daños en la pala.<br> Código de error: <strong>".
                                    $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                    " <br><strong>Intente recargar la página y si esto no soluciona el error, contacte con su administrador de servicios.</strong>"
                    ];
    }

    print_r(json_encode($response));

}, $entidad."_get_reparaciones_palas_all_agravios_control_calidad");

//GET CATALOGO DE PREGUNTAS CHECKLIST BY ID_PROYECTO Y ID_AEROGENERADOR
$router->map( 'GET', "$entidad/reparaciones/palas/catalogo_checklist/", function(){
    global $database, $INSTANCIA;

	$id_proyecto = $_REQUEST["ID_PROYECTO"];
	$id_aerogenerador = $_REQUEST["ID_AEROGENERADOR"];

	$codigo_error = "";
    $mensaje_error = "";
	$lista_consumibles = null;
	$num_resultados = 0;

	$respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $INSTANCIA, &$lista_consumibles, &$num_resultados, $id_proyecto, $id_aerogenerador)
    {
		$lista_consumibles = $database->select( "TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES", 
												[
													"ID",
													"PREGUNTA",
													"ORDEN",
												],
												[
													"ID_INSTANCIA" => $INSTANCIA,
													"ID_PROYECTO" => $id_proyecto,
													"ID_AEROGENERADOR" => $id_aerogenerador,
													"ARCHIVADO" => "0",
													"ORDER" => [
														"ORDEN" => "ASC"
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

		$num_resultados = count($lista_consumibles);
		
		return true;
    }, true);
   
	if($mensaje_error == "")
    {
		$response = [
                        "response"=>"success", 
                        "data" => $lista_consumibles,
                        "NUM_RESULTADOS" => $num_resultados
                    ];
    }
    else
    {
        $response = [
                        "response"=>"error",
                        "title" => "¡No se pudieron obtener los datos!", 
                        "message"=>"No se pudo obtener la lista de preguntas del checklist disponibles para el reporte de reparación de palas.<br> Código de error: <strong>".
                                    $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                    " <br><strong>Intente recargar la página y si esto no soluciona el error, contacte con su administrador de servicios.</strong>"
                    ];
    }

    print_r(json_encode($response));

}, $entidad."_get_reparaciones_palas_catalogo_checklist");

//GET OBTENER IMAGENES POR AEROGENERADOR
$router->map( 'GET', "$entidad/reparaciones/evidencias/procesos/", function(){
    global $database, $INSTANCIA;

	$id_pregunta = $_REQUEST["ID_PREGUNTA"];

	$codigo_error = "";
    $mensaje_error = "";
	$lista_img = null;
	$num_resultados = 0;

	$respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $INSTANCIA, &$lista_img, &$num_resultados, $id_pregunta)
    {
		$lista_img = $database->select("TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES", 
											[
												"[>]TBL_CUSTOM_VINDGROUP_RES_AEROGENERADORES_EVIDENCIAS" => ["ID" => "ID_RESPUESTA_AEROGENERADOR"]
											], 
											[
												"TBL_CUSTOM_VINDGROUP_RES_AEROGENERADORES_EVIDENCIAS.ID",
												"TBL_CUSTOM_VINDGROUP_RES_AEROGENERADORES_EVIDENCIAS.ID_RESPUESTA_AEROGENERADOR",
												"TBL_CUSTOM_VINDGROUP_RES_AEROGENERADORES_EVIDENCIAS.EVIDENCIA",
												"TBL_CUSTOM_VINDGROUP_RES_AEROGENERADORES_EVIDENCIAS.ARCHIVADO"
											], 
											Medoo\Medoo::raw("WHERE `ID_PREGUNTA` = ".$database->quote($id_pregunta)."
																AND TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES.ID_INSTANCIA = ".$INSTANCIA."
																AND TBL_CUSTOM_VINDGROUP_RES_AEROGENERADORES_EVIDENCIAS.ARCHIVADO = 0 
																AND TBL_CUSTOM_VINDGROUP_RES_AEROGENERADORES_EVIDENCIAS.EVIDENCIA NOT LIKE '%.mp4'
																ORDER BY TBL_CUSTOM_VINDGROUP_RES_AEROGENERADORES_EVIDENCIAS.FECHA_ACTUALIZACION ASC,
																TBL_CUSTOM_VINDGROUP_RES_AEROGENERADORES_EVIDENCIAS.ID ASC
																")
		);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}

		$num_resultados = count($lista_img);
		
		return true;
    }, true);
   
	if($mensaje_error == "")
    {
		$response = [
                        "response"=>"success", 
                        "data" => $lista_img,
                        "NUM_RESULTADOS" => $num_resultados
                    ];
    }
    else
    {
        $response = [
                        "response"=>"error",
                        "title" => "¡No se pudieron obtener los datos!", 
                        "message"=>"No se pudo obtener la lista de preguntas del checklist disponibles para el reporte de reparación de palas.<br> Código de error: <strong>".
                                    $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                    " <br><strong>Intente recargar la página y si esto no soluciona el error, contacte con su administrador de servicios.</strong>"
                    ];
    }

    print_r(json_encode($response));

}, $entidad."_get_reparaciones_palas_evidencias_procesos");


// =========== INSERTAR EVIDENCIA CHECKLIST NUEVO ========================
$router->map('POST', "$entidad/reparaciones/insertar/evidencia/checklist/", function () {
	global $database, $INSTANCIA, $USUARIO;

	$id_pregunta = $_REQUEST["ID_PREGUNTA"];
	$id_proyecto = $_REQUEST["ID_PROYECTO"];
	$evidencia= $_REQUEST["EVIDENCIA"];


	$respuesta = $database->action(function($database) use ($id_pregunta, $id_proyecto, $INSTANCIA, $USUARIO, $evidencia, &$codigo_error, &$mensaje_error)
	{
		//verificar si la pregunta ya tiene una respuesta y si no insertarla en blanco
		$respuesta_aero = $database->get("TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES", 
									[
										"ID"
									], 
									[
										"ID_PREGUNTA" => $_REQUEST["ID_PREGUNTA"],
										"ID_INSTANCIA" => $INSTANCIA
									]
		);
		if(!$respuesta_aero)
		{
			// obtener al tecnico que esta realizando la reparacion
			$correo_usuario = $database->get("TBL_SUPERADMIN_USUARIOS",["EMAIL"],["ID" => $USUARIO]);
			$error_info = $database->error();
			if($error_info[2])
			{
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
			}
			$correo_usuario = $correo_usuario["EMAIL"];
			$tecnico = $database->get("TBL_CUSTOM_VINDGROUP_TECNICOS",["ID"],["EMAIL" => $correo_usuario]);
			$error_info = $database->error();
			if($error_info[2])
			{
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
			}
			if(!$tecnico){
				$codigo_error = "VND-RPC-0001";
				$mensaje_error = "No estas registrado como tecnico";
				return false;
			}
			//validar si el tecnico esta asignado a la reparacion
			$tecnico_asignado = $database->has("TBL_CUSTOM_VINDGROUP_PROYECTOS", 
												[
													"[>]TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS" => ["ID" => "ID_PROYECTO"]
												],
												[
													"AND" => [
														"TBL_CUSTOM_VINDGROUP_PROYECTOS.ID" => $id_proyecto,
														"TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS.ID_TECNICO" => $tecnico["ID"]
													]
												]
			);
			
			if(!$tecnico_asignado)
			{
				$codigo_error = "VND-RPC-0002";
				$mensaje_error = "No estas asignado a la reparacion como tecnico";
				return false;
			}

			$database->insert("TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES", 
									[
										"ID_PREGUNTA" => $_REQUEST["ID_PREGUNTA"],
										"ID_INSTANCIA" => $INSTANCIA,
										"ID_TECNICO" => $tecnico["ID"]
									]
			);
			$error_info = $database->error();
			if($error_info[2])
			{
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
			}
			$id_respuesta = $database->id();

			$database->insert("TBL_CUSTOM_VINDGROUP_RES_AEROGENERADORES_EVIDENCIAS", 
											[
												"ID_INSTANCIA" => $INSTANCIA,
												"ID_RESPUESTA_AEROGENERADOR" => $id_respuesta,
												"EVIDENCIA" => $evidencia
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
		else
		{
			$id_respuesta = $respuesta_aero["ID"];
			$database->insert("TBL_CUSTOM_VINDGROUP_RES_AEROGENERADORES_EVIDENCIAS", 
											[
												"ID_INSTANCIA" => $INSTANCIA,
												"ID_RESPUESTA_AEROGENERADOR" => $id_respuesta,
												"EVIDENCIA" => $evidencia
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
		//$evidencia = $database->insert("TBL_CUSTOM_VINDGROUP_RES_AEROGENERADORES_EVIDENCIAS", ["ID_INSTANCIA" => $INSTANCIA, "ID_RESPUESTA_AEROGENERADOR" => $_REQUEST["id"], "EVIDENCIA" => $_REQUEST["evidencia"]]);
		
	} , true);

	if($respuesta)
	{
		$response = [
			"response"=>"success", 
			"title" => "¡Evidencia insertada existosamente!", 
			"message" => "La evidencia fue insertada de manera correcta."
		];
	}
	else
	{
		$response = [
			"response"=>"error",
			"title" => "¡No se inserto la evidencia!", 
			"message"=>"No se pudo insertar la evidencia.<br> Código de error: <strong>".
						$codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
						" <br><strong>Intente recargar la página y si esto no soluciona el error, contacte con su administrador de servicios.</strong>"
		];
	}
	print_r(json_encode($response));
}, $entidad . "_post_insertar_evidencia_checklist");


//GET OBTENER IMAGENES POR DAÑO, PROCESO Y EVIDENCIA
$router->map( 'GET', "$entidad/reparaciones/evidencias/procesos/select/", function(){
    global $database, $INSTANCIA;

	$id_danio = $_REQUEST["ID_DANIO"];
	$id_proceso = $_REQUEST["ID_PROCESO"];
	$id_evidencia = $_REQUEST["ID_EVIDENCIA"];

	$nom_evi = $_REQUEST["IMAGENES"];
	$nom_evi = json_decode($nom_evi, true);

	$codigo_error = "";
    $mensaje_error = "";
	$lista_img = null;
	$num_resultados = 0;

	$respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $INSTANCIA, &$lista_img, &$num_resultados, $id_danio, $id_proceso, $id_evidencia, $nom_evi)
    {
		$lista_img = $database->select("TBL_CUSTOM_VINDGROUP_REPARACIONES_EVIDENCIA_FOTOGRAFICA", 
											"*",
											[
												"ID_INSTANCIA" => $INSTANCIA,
												"ID_AGRAVIO" => $id_danio,
												"ID_PROCESO" => $id_proceso,
												"ID_EVIDENCIA" => $id_evidencia,
												"EVIDENCIA" => $nom_evi,
												"ARCHIVADO" => "0"
											]
		);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}

		$num_resultados = count($lista_img);
		
		return true;
    }, true);
   
	if($mensaje_error == "")
    {
		$response = [
                        "response"=>"success", 
                        "data" => $lista_img,
                        "NUM_RESULTADOS" => $num_resultados
                    ];
    }
    else
    {
        $response = [
                        "response"=>"error",
                        "title" => "¡No se pudieron obtener los datos!", 
                        "message"=>"No se pudo obtener la lista de preguntas del checklist disponibles para el reporte de reparación de palas.<br> Código de error: <strong>".
                                    $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                    " <br><strong>Intente recargar la página y si esto no soluciona el error, contacte con su administrador de servicios.</strong>"
                    ];
    }

    print_r(json_encode($response));

}, $entidad."_get_reparaciones_palas_evidencias_procesos_select");


// =========== INSERTAR EVIDENCIA SELECTED DEL DAÑO ========================
$router->map('POST', "$entidad/reparaciones/insertar/evidencia/selected/", function () {
	global $database, $INSTANCIA, $USUARIO;

	$id_danio = $_REQUEST["ID_DANIO"];
	$id_proceso = $_REQUEST["ID_PROCESO"];
	$id_evidencia = $_REQUEST["ID_EVIDENCIA"];
	$evidencia = $_REQUEST["EVIDENCIA"];


	$respuesta = $database->action(function($database) use ($id_danio, $id_proceso, $id_evidencia, $evidencia, $INSTANCIA, $USUARIO, &$codigo_error, &$mensaje_error)
	{
		$evidencia = $database->insert("TBL_CUSTOM_VINDGROUP_REPARACIONES_EVIDENCIA_FOTOGRAFICA", 
										[
											"ID_INSTANCIA" => $INSTANCIA,
											"ID_AGRAVIO" => $id_danio,
											"ID_PROCESO" => $id_proceso,
											"ID_EVIDENCIA" => $id_evidencia,
											"EVIDENCIA" => $evidencia,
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
	} , true);

	if($respuesta)
	{
		$response = [
			"response"=>"success", 
			"title" => "¡Evidencia insertada existosamente!", 
			"message" => "La evidencia fue insertada de manera correcta."
		];
	}
	else
	{
		$response = [
			"response"=>"error",
			"title" => "¡No se inserto la evidencia!", 
			"message"=>"No se pudo insertar la evidencia.<br> Código de error: <strong>".
						$codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
						" <br><strong>Intente recargar la página y si esto no soluciona el error, contacte con su administrador de servicios.</strong>"
		];
	}
	print_r(json_encode($response));
}, $entidad . "_post_insertar_evidencia_selected");