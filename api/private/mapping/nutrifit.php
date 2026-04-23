<?php

// =============== RUTA DE PROYECTOS ==================

$entidad = "private/nutrifit";

// =================== GET ALL INSTRUCTORES =================== 
$get_nutrifit_instructores = new GetDBOperation("TBL_CUSTOM_NUTRIFIT_ENTRENADORES");
$get_nutrifit_instructores->columns = ["ID", "NOMBRE", "EMAIL", "FOTO", "INFORMACION", "FECHA_CREACION"];
$get_nutrifit_instructores->where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1];
$router->map('GET', "$entidad/all_instructores/", function () {
	global $get_nutrifit_instructores;
	$response = $get_nutrifit_instructores->execute();
	print_r(json_encode($response));
}, $entidad . "_get_nutrifit_instructores");

// =================== GET INSTRUCTOR BY ID =================== 
$get_nutrifit_instructor = new GetDBOperation("TBL_CUSTOM_NUTRIFIT_ENTRENADORES");
$get_nutrifit_instructor->columns = "*";
$get_nutrifit_instructor->where = ["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1];
$router->map('GET', "$entidad/instructor/", function () {
	global $get_nutrifit_instructor;
	$response = $get_nutrifit_instructor->execute();
	print_r(json_encode($response));
}, $entidad . "_get_nutrifit_instructor");

// =================== INSERT INSTRUCTOR ===================
$insert_instructor = new InsertDBOperation("TBL_CUSTOM_NUTRIFIT_ENTRENADORES", ["NOMBRE", "EMAIL", "FOTO", "INFORMACION", "COSTO_CITA"]);
$insert_instructor->add_external_value("ID_INSTANCIA", $INSTANCIA);
$router->map('POST', "$entidad/instructor/", function () {
	global $insert_instructor, $database, $response, $INSTANCIA, $instructor, $USUARIO;
	$bitacora = new VndOperationLog("POST /instructor/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$response = ["response" => "success", "message" => "Dato(s) Insertado(s)"];
	$json = file_get_contents("php://input");
	$instructor = json_decode($json);
  $HORARIOS_DISPONIBLES = "[]";
  $FECHAS_DESHABILITADAS = "[]";
	// Validaciones
	if ($database->has("TBL_CUSTOM_NUTRIFIT_ENTRENADORES", ["EMAIL" => $instructor->EMAIL, "ID_INSTANCIA" => $INSTANCIA, "ID[!]" => $instructor->ID])) {
		$response = ["response" => "warning", "message" => "Ya existe un registro con ese Email", "id" => 0];
		print_r(json_encode($response));
		die();
	}
  	$database->insert(
		"TBL_CUSTOM_NUTRIFIT_ENTRENADORES",
		[
			"NOMBRE" => $instructor->NOMBRE,
			"EMAIL" => $instructor->EMAIL,
			"FOTO" => $instructor->FOTO,
			"INFORMACION" => $instructor->INFORMACION,
			"COSTO_CITA" => $instructor->COSTO_CITA,
			"HORARIOS_DISPONIBLES" => $HORARIOS_DISPONIBLES,
			"FECHAS_DESHABILITADAS" => $FECHAS_DESHABILITADAS,
			"ID_INSTANCIA" => $INSTANCIA,
		]
	);
	print_r(json_encode($response));
}, $entidad . "_insert_instructor");


// =================== UPDATE INSTRUCTOR =================== 
$update_instructor = new UpdateDBOperation("TBL_CUSTOM_NUTRIFIT_ENTRENADORES", ["NOMBRE", "EMAIL", "FOTO", "INFORMACION", "COSTO_CITA"], "ID");
$router->map('PUT', "$entidad/update_instructor/", function () {
	global $update_instructor, $database, $response, $INSTANCIA, $instructor, $USUARIO;
	$bitacora = new VndOperationLog("PUT /update_instructor/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();

	$response = ["response" => "success", "message" => "Dato(s) Actualizado(s)"];
	$json = file_get_contents("php://input");
	$instructor = json_decode($json);
	// Validaciones
	if ($instructor->EMAIL && $database->has("TBL_CUSTOM_NUTRIFIT_ENTRENADORES", ["EMAIL" => $instructor->EMAIL, "ID_INSTANCIA" => $INSTANCIA, "ID[!]" => $instructor->ID])) {
		$response = ["response" => "warning", "message" => "Ya existe un registro con ese Email", "id" => 0];
		print_r(json_encode($response));
		die();
	}
	$database->action(function ($database) {
		global $update_instructor, $response, $INSTANCIA, $instructor;
		$old_email = $database->get("TBL_CUSTOM_NUTRIFIT_ENTRENADORES", "EMAIL", ["ID_INSTANCIA" => $INSTANCIA, "ID" => $instructor->ID]);
		$response = $update_instructor->execute();
		if ($response["response"] != "success") {
			return false;
		}
	});
	print_r(json_encode($response));
}, $entidad . "_update_instructor");

// =================== UPDATE DELETE INSTRUCTOR ACTIVO =========================

$router->map('PUT', "$entidad/instructor/activo/", function () {
	$id_instructor = $_REQUEST["id"];
	global $database, $USUARIO, $INSTANCIA;
	$bitacora = new VndOperationLog("PUT /instructor/activo/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();
	$response = array("response" => "success");
	$data = $database->update(
		"TBL_CUSTOM_NUTRIFIT_ENTRENADORES",
		[
			"ACTIVO" => 0
		],
		[
			"ID" => $id_instructor
		]
	);
	//$response["data"] = $data->errorInfo();
	print_r(json_encode($response));
}, $entidad . "instructor_activo_update");


// =================== UPDATE HORARIOS INSTRUCTOR =================== 
// FALTA USUARIO ACTUALIZACIÓN
$horarios_instructor = new UpdateDBOperation("TBL_CUSTOM_NUTRIFIT_ENTRENADORES", ["HORARIOS_DISPONIBLES", "FECHAS_DESHABILITADAS", "DURACION_CITAS"], "ID");
$router->map('PUT', "$entidad/horarios_instructor/", function () {
	global $horarios_instructor, $database, $response, $INSTANCIA, $instructor, $USUARIO;
	$bitacora = new VndOperationLog("PUT /horarios_instructor/", $INSTANCIA, $USUARIO, true);
	$bitacora->execute();

	$response = ["response" => "success", "message" => "Dato(s) Actualizado(s)"];
	$json = file_get_contents("php://input");
	$instructor = json_decode($json);
	$database->action(function ($database) {
		global $horarios_instructor, $response, $INSTANCIA, $instructor;
		$old_email = $database->get("TBL_CUSTOM_NUTRIFIT_ENTRENADORES", ["ID_INSTANCIA" => $INSTANCIA, "ID" => $instructor->ID]);
		$response = $horarios_instructor->execute();
		if ($response["response"] != "success") {
			return false;
		}
	});
	print_r(json_encode($response));
}, $entidad . "_horarios_instructor");
