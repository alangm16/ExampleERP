<?php

// =============== RUTA DE SERVICIOS ==================

$entidad = "private/creadorsitios";

// ================ GET ALL DOCTORES ================= 
	$get_creador_sitios_doctores = new GetDBOperation("TBL_CUSTOM_CREADOR_SITIOS_DOCTORES");
	$get_creador_sitios_doctores->columns = "*";
	$get_creador_sitios_doctores->where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1];
	$router->map( 'GET', "$entidad/doctores/", function() {
		global $get_creador_sitios_doctores;
		$response = $get_creador_sitios_doctores->execute();
		print_r(json_encode($response));
	}, $entidad."_get_creador_sitios_doctores");

// ================ GET DOCTOR ================= 
	$get_creador_sitios_doctor = new GetByDBOperation("TBL_CUSTOM_CREADOR_SITIOS_DOCTORES");
	$get_creador_sitios_doctor->join = ["[>]TBL_CUSTOM_CREADOR_SITIOS_TEMPLATES" => ["ID_TEMPLATE" => "ID"]];
	$get_creador_sitios_doctor->columns = ["TBL_CUSTOM_CREADOR_SITIOS_DOCTORES.ID", "TBL_CUSTOM_CREADOR_SITIOS_DOCTORES.ID_INSTANCIA", "ID_TEMPLATE", "SITIO", "DOMINIO", "NOMBRE", "FOTO_DOCTOR", "LOGO_SITIO", "SLOGAN_FOOTER", "ESPECIALIDAD", "CEDULA_PROFESIONAL", "NOMBRE_ENFERMEDADES", "ENFERMEDADES_TRATADAS", "HORARIO_CITAS", "COSTO_CONSULTA", "UBICACION_CONSULTORIO", "UBICACION_IFRAME", "CENTRO_MEDICO", "NUMERO_CONSULTORIO", "EMAIL", "TELEFONO", "WHATSAPP", "ASEGURADORAS_RECIBIDAS", "SOBRE_EL_DOCTOR", "FORMACION", "COLOR_HEADER", "COLOR_PAGE", "ACTIVO", "KEY"];
	$get_creador_sitios_doctor->where = ["TBL_CUSTOM_CREADOR_SITIOS_DOCTORES.ID" => $_REQUEST["doctor"], "TBL_CUSTOM_CREADOR_SITIOS_DOCTORES.ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1];
	$router->map( 'GET', "$entidad/doctor/", function() {
		global $get_creador_sitios_doctor;
		$response = $get_creador_sitios_doctor->execute();
		print_r(json_encode($response));
	}, $entidad."_get_creador_sitios_doctor");

// ================ INSERT DOCTOR ================= 
	$insert_creador_sitios_doctor = new InsertDBOperation("TBL_CUSTOM_CREADOR_SITIOS_DOCTORES", ["ID_TEMPLATE", "SITIO", "DOMINIO", "NOMBRE", "FOTO_DOCTOR", "LOGO_SITIO", "SLOGAN_FOOTER", "ESPECIALIDAD", "CEDULA_PROFESIONAL", "NOMBRE_ENFERMEDADES", "ENFERMEDADES_TRATADAS", "HORARIO_CITAS", "COSTO_CONSULTA", "UBICACION_CONSULTORIO", "UBICACION_IFRAME", "NUMERO_CONSULTORIO", "EMAIL", "TELEFONO", "ASEGURADORAS_RECIBIDAS", "SOBRE_EL_DOCTOR", "FORMACION", "COLOR_HEADER", "COLOR_PAGE", "CENTRO_MEDICO", "WHATSAPP"]);
	$insert_creador_sitios_doctor->add_external_value("ID_INSTANCIA", $INSTANCIA);
    $insert_creador_sitios_doctor->add_external_value("USUARIO_CREACION", $USUARIO);
	$router->map( 'POST', "$entidad/doctor/", function() {
		global $insert_creador_sitios_doctor, $database, $INSTANCIA;
		$json = file_get_contents("php://input"); 
		$doctor = json_decode($json);
		if($database->has("TBL_CUSTOM_CREADOR_SITIOS_DOCTORES", ["SITIO" => $doctor->SITIO, "ID_INSTANCIA" => $INSTANCIA, "ID[!]" => $doctor->ID, "ACTIVO" => 1])) {
			$response = ["response"=>"warning", "message"=>"Ya existe un doctor con ese Sitio", "id"=>0];
			print_r(json_encode($response));
			die();
		}
		if($database->has("TBL_CUSTOM_CREADOR_SITIOS_DOCTORES", ["DOMINIO" => $doctor->DOMINIO, "ID_INSTANCIA" => $INSTANCIA, "ID[!]" => $doctor->ID, "ACTIVO" => 1])) {
			$response = ["response"=>"warning", "message"=>"Ya existe un doctor con ese Dominio", "id"=>0];
			print_r(json_encode($response));
			die();
		}
		if($database->has("TBL_CUSTOM_CREADOR_SITIOS_DOCTORES", ["EMAIL" => $doctor->EMAIL, "ID_INSTANCIA" => $INSTANCIA, "ID[!]" => $doctor->ID, "ACTIVO" => 1])) {
			$response = ["response"=>"warning", "message"=>"Ya existe un doctor con ese Email", "id"=>0];
			print_r(json_encode($response));
			die();
		}
		$response = $insert_creador_sitios_doctor->execute();
		print_r(json_encode($response));
	}, $entidad."_insert_creador_sitios_doctor");

// ================ UPDATE DOCTOR ================= 
	$update_creador_sitios_doctor = new UpdateDBOperation("TBL_CUSTOM_CREADOR_SITIOS_DOCTORES", ["ID_TEMPLATE", "SITIO", "DOMINIO", "NOMBRE", "FOTO_DOCTOR", "LOGO_SITIO", "SLOGAN_FOOTER", "ESPECIALIDAD", "CEDULA_PROFESIONAL", "NOMBRE_ENFERMEDADES", "ENFERMEDADES_TRATADAS", "HORARIO_CITAS", "COSTO_CONSULTA", "UBICACION_CONSULTORIO", "UBICACION_IFRAME", "NUMERO_CONSULTORIO", "EMAIL", "TELEFONO", "ASEGURADORAS_RECIBIDAS", "SOBRE_EL_DOCTOR", "FORMACION", "COLOR_HEADER", "COLOR_PAGE", "CENTRO_MEDICO", "WHATSAPP"], "ID");
	$update_creador_sitios_doctor->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);
	$router->map( 'PUT', "$entidad/doctor/", function() {
		global $update_creador_sitios_doctor, $database, $INSTANCIA;
		$json = file_get_contents("php://input"); 
		$doctor = json_decode($json);
		if($doctor->SITIO && $database->has("TBL_CUSTOM_CREADOR_SITIOS_DOCTORES", ["SITIO" => $doctor->SITIO, "ID_INSTANCIA" => $INSTANCIA, "ID[!]" => $doctor->ID, "ACTIVO" => 1])) {
			$response = ["response"=>"warning", "message"=>"Ya existe un doctor con ese Sitio", "id"=>0];
			print_r(json_encode($response));
			die();
		}
		if($doctor->DOMINIO && $database->has("TBL_CUSTOM_CREADOR_SITIOS_DOCTORES", ["DOMINIO" => $doctor->DOMINIO, "ID_INSTANCIA" => $INSTANCIA, "ID[!]" => $doctor->ID, "ACTIVO" => 1])) {
			$response = ["response"=>"warning", "message"=>"Ya existe un doctor con ese Dominio", "id"=>0];
			print_r(json_encode($response));
			die();
		}
		if($doctor->EMAIL && $database->has("TBL_CUSTOM_CREADOR_SITIOS_DOCTORES", ["EMAIL" => $doctor->EMAIL, "ID_INSTANCIA" => $INSTANCIA, "ID[!]" => $doctor->ID, "ACTIVO" => 1])) {
			$response = ["response"=>"warning", "message"=>"Ya existe un doctor con ese Email", "id"=>0];
			print_r(json_encode($response));
			die();
		}
		$response = $update_creador_sitios_doctor->execute();
		print_r(json_encode($response));
	}, $entidad."_update_creador_sitios_doctor");

// ================ DELETE DOCTOR ================= 
	$router->map( 'DELETE', "$entidad/doctor/", function() {
		global $database, $USUARIO, $INSTANCIA;
		$response = ["response"=>"success", "message"=>"Registro(s) Actualizado(s)"];
		$database->update("TBL_CUSTOM_CREADOR_SITIOS_DOCTORES", 
			[
				"ACTIVO" => 0,
				"USUARIO_ACTUALIZACION" => $USUARIO
			],
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID" => $_REQUEST["doctor"]
			]);
		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message" => "No se actualizaron registro(s)", "error"=>$database->error()[2]];
		}
		print_r(json_encode($response));
	}, $entidad."_delete_creador_sitios_doctor");

// ================ GET SINGLE SECCION ================= 
	$get_creador_sitios_seccion = new GetByDBOperation("TBL_CUSTOM_CREADOR_SITIOS_SECCIONES");
	$get_creador_sitios_seccion->columns = ["ID", "TITULO", "IMAGEN", "VALUE"];
	$get_creador_sitios_seccion->where = ["ID_INSTANCIA" => $INSTANCIA, "ID" => $_REQUEST["seccion"]];
	$router->map( 'GET', "$entidad/doctor/seccion/", function() {
		global $get_creador_sitios_seccion;
		$response = $get_creador_sitios_seccion->execute();
		print_r(json_encode($response));
	}, $entidad."_get_creador_sitios_seccion");

// ================ GET ALL SECCIONES BY DOCTOR & TIPO ================= 
	$get_creador_sitios_secciones_by_doc_tip = new GetDBOperation("TBL_CUSTOM_CREADOR_SITIOS_SECCIONES");
	$get_creador_sitios_secciones_by_doc_tip->columns = ["ID", "TITULO", "IMAGEN", "VALUE"];
	$get_creador_sitios_secciones_by_doc_tip->where = ["ID_INSTANCIA" => $INSTANCIA, "ID_DOCTOR" => $_REQUEST["doctor"], "TIPO" => $_REQUEST["tipo"]];
	$router->map( 'GET', "$entidad/doctor/secciones/tipo/", function() {
		global $get_creador_sitios_secciones_by_doc_tip;
		$response = $get_creador_sitios_secciones_by_doc_tip->execute();
		print_r(json_encode($response));
	}, $entidad."_get_creador_sitios_secciones_by_doc_tip");

// ================ INSERT SECCION ================= 
	$insert_creador_sitios_seccion = new InsertDBOperation("TBL_CUSTOM_CREADOR_SITIOS_SECCIONES", []);
	$insert_creador_sitios_seccion->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$insert_creador_sitios_seccion->add_external_value("USUARIO_CREACION", $USUARIO);
	$router->map( 'POST', "$entidad/doctor/seccion/", function() {
		global $insert_creador_sitios_seccion;
		$response = $insert_creador_sitios_seccion->execute();
		print_r(json_encode($response));
	}, $entidad."_insert_creador_sitios_seccion");

// ================ UPDATE SECCION ================= 
	$update_creador_sitios_seccion = new UpdateDBOperation("TBL_CUSTOM_CREADOR_SITIOS_SECCIONES", ["IMAGEN", "TITULO"], "ID");
	$update_creador_sitios_seccion->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);
	$router->map( 'PUT', "$entidad/doctor/seccion/", function() {
		global $update_creador_sitios_seccion;
		$response = $update_creador_sitios_seccion->execute();
		print_r(json_encode($response));
	}, $entidad."_update_creador_sitios_seccion");

// ================ DELETE SECCION ================= 
	$router->map( 'DELETE', "$entidad/doctor/seccion/", function() {
		global $database, $INSTANCIA;
		$response = ["response"=>"success", "message"=>"Registro Eliminado"];
		$database->delete("TBL_CUSTOM_CREADOR_SITIOS_SECCIONES", ["ID_INSTANCIA" => $INSTANCIA, "ID" => $_REQUEST["seccion"]]);
		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message" => "No se eliminaros registro(s)", "error"=>$database->error()[2]];
		}
		print_r(json_encode($response));
	}, $entidad."_delete_creador_sitios_seccion");

// ================ GET ALL TEMPLATES ================= 
	$get_creador_sitios_templates = new GetDBOperation("TBL_CUSTOM_CREADOR_SITIOS_TEMPLATES");
	$get_creador_sitios_templates->columns = ["ID", "KEY"];
	$get_creador_sitios_templates->where = ["ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/templates/", function() {
		global $get_creador_sitios_templates;
		$response = $get_creador_sitios_templates->execute();
		print_r(json_encode($response));
	}, $entidad."_get_creador_sitios_templates");

// ================ UPLOAD FOTOS A SITIO DOCTOR ================= 
	$router->map( 'POST', "$entidad/doctor/fotos/upload/", function(){
		global $database, $TOKEN, $INSTANCIA, $global_repopath;

		$output_dir = $global_repopath."/public";

		if (!file_exists($output_dir)) {
			mkdir($output_dir, 0755, true);
		}
		
		if(!empty($_FILES))
		{
			$ret = array();
			$response= array();
			
			
			$error =$_FILES["file"]["error"];
			//You need to handle  both cases
			//If Any browser does not support serializing of multiple files using FormData() 
			if(!is_array($_FILES["file"]["name"])) //single file
			{
				$ext = pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION);
				$fileName = md5(date("YmdHis") . $_FILES["file"]["name"]).".".$ext;
				$moved = move_uploaded_file($_FILES["file"]["tmp_name"],$output_dir."/".$fileName);
				// $orden_max = $database->max("TBL_CUSTOM_TORTILLA_PROYECTO_FOTOS", "ORDEN",
				// 						["ID_INSTANCIA"=>$INSTANCIA, 
				// 						"ID_PROYECTO"=>$_POST["id_proyecto"]]
				// 					);
				if ($moved) {

					print_r($_POST["padre"]);
					$insert_carpeta_archivo = new InsertDBOperation("TBL_CUSTOM_CREADOR_SITIOS_SECCIONES", []);
					$insert_carpeta_archivo->add_external_value("ID_DOCTOR", $_POST["id_doctor"]);
					$insert_carpeta_archivo->add_external_value("ID_INSTANCIA", $INSTANCIA);
					$insert_carpeta_archivo->add_external_value("IMAGEN", $fileName);
					$insert_carpeta_archivo->add_external_value("TIPO", $_POST["tipo"]);
					//$insert_carpeta_archivo->add_external_value("ORDEN", $orden_max+1);
					
					$response = $insert_carpeta_archivo->execute();

					$response["response"] = "ok";
					$response["message"] = "El archivo se ha guardado correctamente";
					$response["filename"] = $fileName;
					echo json_encode($response);
				}
				else{
					$response["response"] = "error";
					$response["message"] = "No se guardó el archivo";
					$response["error"] = $error;
					echo json_encode($response);
				}
			}
			else  //Multiple files, file[]
			{
				$response["response"] = "error";
				$response["message"] = "No se aceptan multiples archivos";
				$response["error"] = $error;
				echo json_encode($response);
				die();
			
			}
		
		}
	}, $entidad."upload_creador_sitios_fotos_galeria_doctor");
?>