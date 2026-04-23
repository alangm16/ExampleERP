<?php

// =============== RUTA DE SERVICIOS ==================

$entidad = "public/pearo";

// =============== GET PERMISOS  ==================
$router->map( 'GET', "$entidad/permisos_usuario/", function() {
   global $database;
    $permisos =$database -> get("TBL_CUSTOM_PEARO_EMPLEADOS","PERMISOS",["ID_USUARIO_PUBLICO"=>$_REQUEST["ID_EMPLEADO"]]);
    print_r(json_encode($permisos));
}, $entidad."_get_permisos_usuario");
// ==================GET ID CLIENTE POR USUARIO PUBLICO======================
$router->map('GET', "$entidad/id_empleado/", function(){
    global $database;
    $response = $database->get("TBL_CUSTOM_PEARO_EMPLEADOS","ID",["ID_USUARIO_PUBLICO"=>$_REQUEST["id_usuario_publico"]]);
    print(json_encode($response));
}, $entidad."_id_empleado");
// // ==================GET ID EMPRESA POR ID DE CLIENTE======================
$router->map('GET', "$entidad/id_empresa/", function(){
    global $database;
    $response = $database->get("TBL_CUSTOM_PEARO_EMPLEADOS_EMPRESAS","ID_EMPRESA",["ID_EMPLEADO"=>$_REQUEST["id_cliente"]]);
    print(json_encode($response));
}, $entidad."_id_empresa");
// ============= GET EMPLEADOS POR ID DE LA EMPRESA========================================
$get_empleados = new GetDBOperation("TBL_CUSTOM_PEARO_EMPLEADOS");
$get_empleados->join=["[><]TBL_CUSTOM_PEARO_EMPLEADOS_EMPRESAS" => ["ID"=>"ID_EMPLEADO" ,"ID_INSTANCIA"=>"ID_INSTANCIA"]];
$get_empleados->columns=["TBL_CUSTOM_PEARO_EMPLEADOS.ID","ID_EMPRESA","ID_USUARIO_PUBLICO","NOMBRE","PERMISOS","EMAIL","TELEFONO","FECHA_NACIMIENTO"];
$get_empleados->where=["ID_EMPRESA" => $_REQUEST["id_empresa"]];
$router->map('GET',"$entidad/empleados/", function(){
    global $get_empleados, $INSTANCIA;
    $response = $get_empleados->execute();
    print_r(json_encode($response));
}, $entidad."_get_empleado");
// ======================= GET INFO EMPRESA CON ID =====================================
$get_empresa_data = new GetDBOperation("TBL_CUSTOM_PEARO_EMPRESAS");
$get_empresa_data->columns = "*";
$get_empresa_data->where = ["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA, "ACTIVO" =>1];
$router->map( 'GET', "$entidad/empresa_data/", function(){
    global $get_empresa_data;
    $response = $get_empresa_data->execute();
    print_r(json_encode($response));
}, $entidad."_get_empresa_data");
// ====================== GET SERVICIOS DE EMPRESA CON ID ===================
$get_servicios_empresas = new GetDBOperation("TBL_CUSTOM_PEARO_SERVICIOS_EMPRESAS");
$get_servicios_empresas->join = ["[><]TBL_CUSTOM_PEARO_SERVICIOS" => ["ID_SERVICIO" => "ID"]];
$get_servicios_empresas->columns = ["TBL_CUSTOM_PEARO_SERVICIOS.NOMBRE","TBL_CUSTOM_PEARO_SERVICIOS.ID"];
$get_servicios_empresas->where = ["TBL_CUSTOM_PEARO_SERVICIOS_EMPRESAS.ID_EMPRESA" => $_REQUEST["id_empresa"], "TBL_CUSTOM_PEARO_SERVICIOS_EMPRESAS.ACTIVO" => 1, "TBL_CUSTOM_PEARO_SERVICIOS_EMPRESAS.ID_INSTANCIA" => $INSTANCIA];
$router->map( 'GET', "$entidad/obtener_servicios_empresa/", function(){
    global $get_servicios_empresas, $database, $INSTANCIA;
    $response = $get_servicios_empresas->execute();
    print_r(json_encode($response));
}, $entidad."obtener_servicios_empresas");
// ===================== GET SERVICIOS NO CONTRATADOS EMPRESA ========================
$get_not_servicios_empresa = new GetDBOperation("TBL_CUSTOM_PEARO_SERVICIOS");
$get_not_servicios_empresa->columns = ["ID","NOMBRE"];
$get_not_servicios_empresa->where = ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0, "ID[!]" => explode(',',$_REQUEST['ids'])];
$router->map('GET', "$entidad/get_servicios_no_contratados_empresa/", function(){
    global $get_not_servicios_empresa, $database, $INSTANCIA;
    $response = $get_not_servicios_empresa->execute();
    print_r(json_encode($response));
}, $entidad."get_servicios_no_contratados_empresa");

// =================== UPDATE EMPRESA BY ID ==========================================
$update_empresa_pearo = new UpdateDBOperation("TBL_CUSTOM_PEARO_EMPRESAS", ["NOMBRE","RAZON_SOCIAL","NOMBRE_EMPRESA","GIRO_EMPRESA","TAMANO_EMPRESA","DIRECCION_EMPRESA","NOMBRE_CONTACTO","PUESTO_CONTACTO","EMAIL_CONTACTO","TELEFONO_CONTACTO","ACTIVO"], "ID");
$router->map('PUT', "$entidad/update_empresa/", function(){
    global $update_empresa_pearo, $database;
    $response = $update_empresa_pearo->execute();
    print_r(json_encode($response));
}, $entidad."update_empresa_pearo");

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
$update_empleado_pearo = new UpdateDBOperation("TBL_CUSTOM_PEARO_EMPLEADOS", ["NOMBRE","PERMISOS","EMAIL","TELEFONO","FECHA_NACIMIENTO","STATUS","PUESTO","FECHA_INGRESO","RESUMEN", "FOTO"
,"SUELDO","BENEFICIOS","NSS","CURP","RFC","AREA","JEFE_DIRECTO","ACTIVOS_ASIGNADOS","PAIS","DIRECCION","CUENTA_BANCARIA","CLAVE", "BANCO"], "ID");
$router->map( 'PUT', "$entidad/empleado/", function(){
        global $update_empleado_pearo, $database;
        $response = $update_empleado_pearo->execute();
        print_r(json_encode($response));
}, $entidad."_update_empleado_pearo");

// ======================= GET EMPLEADO PEARO BY ID================
$get_empleado = new GetDBOperation("TBL_CUSTOM_PEARO_EMPLEADOS");
$get_empleado->columns = "*";
$get_empleado->where = ["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" =>0];
$router->map( 'GET', "$entidad/empleado/id/", function(){
        global $get_empleado, $database;
        $response = $get_empleado->execute();
        $jefe_directo = $response["data"][0]["JEFE_DIRECTO"];
        $response["nombre_jefe"] = $database->get("TBL_CUSTOM_PEARO_EMPLEADOS","NOMBRE",["ID" => $jefe_directo]);
        print_r(json_encode($response));
}, $entidad."_get_empleado_id");

// ======================= GET INFO DE APLICANTES DE UNA VACANTE================
$router->map( 'GET', "$entidad/aplicantes/vacante/", function(){
	global $database, $INSTANCIA, $response, $activo;
	$response = ["response" => "success", "message" => "Aplicantes encontrados"];
	$vacante = $_REQUEST["id_vacante"];
    $nombre = "";
    $correo = "";
    if(isset($_REQUEST["nombre"]))
        $nombre = $_REQUEST["nombre"];
    if(isset($_REQUEST["correo"]))
        $correo = $_REQUEST["correo"];
    if($vacante == "" || $vacante == null){
        $response = ["response"=>"error", "message"=>"No se ha seleciconado una vacante.", "empleados" => []];
		print_r(json_encode($response));
		die();
    }
	if(!$database->has("TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES", "ID_EMPLEADO", ["ID_INSTANCIA" => $INSTANCIA, "ID_VACANTE" => $vacante, "ARCHIVADO" => 0])){
		$response = ["response"=>"error", "message"=>"No hay aplicantes para esta vacante."];
		print_r(json_encode($response));
		die();
	}
    $empleados = $database->select("TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES", 
    ["[><]TBL_CUSTOM_PEARO_EMPLEADOS"=>["ID_EMPLEADO"=> "ID"]],
    "ID_EMPLEADO", 
    ["TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES.ID_INSTANCIA" => $INSTANCIA, "ID_VACANTE" => $vacante, 
    "TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES.ARCHIVADO" => 0, "TBL_CUSTOM_PEARO_EMPLEADOS.ARCHIVADO" => 0,
    "TBL_CUSTOM_PEARO_EMPLEADOS.NOMBRE[~]" => $nombre, "EMAIL[~]" =>$correo]);
    foreach($empleados as $key => $empleado){
        $info_empleados[$empleado] = $database->select("TBL_CUSTOM_PEARO_EMPLEADOS", ["NOMBRE", "ID", "PAIS", "DIRECCION", "EMAIL"], ["ID_INSTANCIA" => $INSTANCIA, "ID" => $empleado]);
        if($database->count("TBL_CUSTOM_PEARO_DOCUMENTOS_EMPLEADOS", "ID", ["ID_INSTANCIA" => $INSTANCIA, "ID_EMPLEADO" => $empleado, "ARCHIVADO" => 0, "NOMBRE[~]" => ["CV", "Carta de presentación"]]) > 0){
            $documentos_empleados[$empleado] = $database->select("TBL_CUSTOM_PEARO_DOCUMENTOS_EMPLEADOS", ["NOMBRE", "ID", "ARCHIVO", "FECHA_CREACION"], ["ID_INSTANCIA" => $INSTANCIA, "ID_EMPLEADO" => $empleado, "ARCHIVADO" => 0, "NOMBRE[~]" => ["CV", "Carta de presentación"]]);
        } else {
            $documentos_empleados[$empleado] = "Sin archivos asignados";
        }
    }
    $response=["empleados" => $empleados, "info" => $info_empleados, "documentos"=>$documentos_empleados];
	print_r(json_encode($response));
}, $entidad."_get_info_aplicantes_de_vacante");

// ==================GET NOMBRE EMPLEADO PEARO BY ID======================
$router->map('GET', "$entidad/empleado/id/nombre/", function(){
    global $database;
    $response = $database->get("TBL_CUSTOM_PEARO_EMPLEADOS","NOMBRE",["ID" => $_REQUEST["id"]]);
    print(json_encode($response));
}, $entidad."_get_empleado_id_nombre");

// ================ GET ALL DOCUMENTOS BY EMPLEADO ================= 
$get_documentos = new GetDBOperation("TBL_CUSTOM_PEARO_DOCUMENTOS_EMPLEADOS");
$get_documentos->columns = ["ID", "ARCHIVO", "NOMBRE", "FECHA_CREACION"];
$get_documentos->where = ["ID_EMPLEADO" => $_REQUEST["id_empleado"], "ARCHIVADO" => 0];
$router->map( 'GET', "$entidad/empleados/documentos/", function() {
    global $get_documentos;
    $response = $get_documentos->execute();
    print_r(json_encode($response));
}, $entidad."get_documentos_empleados");

// ================ GET SINGLE DOCUMENTO BY EMPLEADO ================= 
$get_single_doc_empleado = new GetDBOperation("TBL_CUSTOM_PEARO_DOCUMENTOS_EMPLEADOS");
$get_single_doc_empleado->columns = ["ID", "ARCHIVO", "NOMBRE", "FECHA_CREACION"];
$get_single_doc_empleado->where = ["ID_EMPLEADO" => $_REQUEST["id_user"], "ARCHIVADO" => 0];
$router->map( 'GET', "$entidad/empleado/documento_de_empleado/", function() {
    global $get_single_doc_empleado;
    $response = $get_single_doc_empleado->execute();
    print_r(json_encode($response));
}, $entidad."get_documento_de_empleado");

// ================ INSERT DOCUMENTO DE EMPLEADO ================= 
$insert_doc = new InsertDBOperation("TBL_CUSTOM_PEARO_DOCUMENTOS_EMPLEADOS", ["ID_EMPLEADO", "ARCHIVO", "NOMBRE"]);
$insert_doc->add_external_value("ID_INSTANCIA", $INSTANCIA);
//$insert_doc->add_external_value("USUARIO_CREACION", $USUARIO);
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
    global $database, $USUARIO;
    $response = ["response"=>"success", "message"=>"Registro(s) Actualizado(s)"];
    $database->update("TBL_CUSTOM_PEARO_DOCUMENTOS_EMPLEADOS", 
        [
            //"USUARIO_ACTUALIZACION" => $USUARIO,
            "ARCHIVADO" => 1
        ],
        [
            //"ID_INSTANCIA" => $INSTANCIA,
            "ID" => $_REQUEST["id_documento"]
        ]);
    if ( $database->error()[1] > 0) {
        $response = ["response"=>"error", "message" => "No se actualizaron registro(s)", "error"=>$database->error()[2]];
    }
    print_r(json_encode($response));
}, $entidad."delete_documento_empleado");

// ================ GET ALL ACTIVOS EMPRESA SIN ASIGNAR =================
$router->map( 'GET', "$entidad/activos_no_asignados/empresa/", function() {
	global $database, $INSTANCIA;
    $empleado_dummy = $database->get("TBL_CUSTOM_PEARO_EMPLEADOS", "ID", ["NOMBRE" => "Usuario dummy", "EMAIL" => "dummy@mail.com"]);
	$empresa = "";
	if(isset($_REQUEST["empresa"]))
		$empresa = $_REQUEST["empresa"];

    $response = ["response" => "success", "message" => "Dato(s) Obtenido(s)"];
    $activos = $database->select("TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS",
    ["TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS.ID", "TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS.NOMBRE","CATEGORIA", "NUMERO_SERIE","FECHA_ASIGNACION"],
    ["TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS.ID_INSTANCIA" => $INSTANCIA, "ID_EMPRESA" => $empresa, "TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS.ACTIVO" => 1, "TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS.ARCHIVADO" => 0, 
    "TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS.ID_EMPLEADO" => $empleado_dummy]);
    
    $response["data"] = $activos;

    if ( $database->error()[1] > 0) {
        $response["error"] = $database->error()[2];
    }
	
	$response["last"] = $database->last();
	print_r(json_encode($response));
}, $entidad."get_activos_no_asignados_empresa");

// ================ INSERT ACTIVO ASIGNADO ================= 
$router->map( 'POST', "$entidad/insertar_activo/", function() {
	global $database, $INSTANCIA, $response, $activo;
	$response = ["response" => "success", "message" => "Activo Insertado"];
	$json = file_get_contents("php://input"); 
	$activo = json_decode($json);
	// VALIDACION
	if($database->has("TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS", ["ID_INSTANCIA" => $INSTANCIA, "ID_EMPLEADO" => $activo->ID_EMPLEADO, "NOMBRE" => $activo->NOMBRE, "ARCHIVADO" => 0])) {
		$response = ["response"=>"error", "message"=>"Este empleado ya tiene un activo con esa descripción"];
		print_r(json_encode($response));
		die();
	}
    if($database->has("TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS", ["ID_INSTANCIA" => $INSTANCIA, "ID_EMPLEADO" => $activo->ID_EMPLEADO, "NUMERO_SERIE" => $activo->NUMERO_SERIE, "ARCHIVADO" => 0])) {
        $response = ["response"=>"error", "message"=>"Este empleado ya tiene un activo con ese número de serie"];
        print_r(json_encode($response));
        die();
    }
	if(!($activo->ID_EMPRESA)){
	$response = ["response"=>"error", "message"=>"Este empleado no está asignado a una empresa"];
		print_r(json_encode($response));
		die();
	}
	$database->action(function($database) {
		global $INSTANCIA, $response, $activo, $USUARIO;
			$database->insert("TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS", 
				[
					"ID_EMPRESA" => $activo->ID_EMPRESA,
					"ID_EMPLEADO" => $activo->ID_EMPLEADO,
					"NOMBRE" => $activo->NOMBRE,
                    "CATEGORIA" =>$activo->CATEGORIA,
                    "NUMERO_SERIE" =>$activo->NUMERO_SERIE,
                    "FECHA_ASIGNACION" => $activo2->FECHA_ASIGNACION,                    
                    "FECHA_ADQUISICION" => $activo->FECHA_ADQUISICION,                    
					"ID_INSTANCIA" => $INSTANCIA
				]
			);

			if ($database->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>"No se insertó el activo", "error"=>$database->error()[2]];
				return false;
			}
	});


	print_r(json_encode($response));
}, $entidad."_insert_activo_asignado");

// ================ UPDATE ACTIVO ASIGNADO ================= 
$router->map( 'PUT', "$entidad/actualizar_activo/", function() {
	global $database, $response, $activo2;
	$response = ["response" => "success", "message" => "Activo Actualizado"];
	$json = file_get_contents("php://input"); 
	$activo2 = json_decode($json);
	// VALIDACION
	/*if($database->has("TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS", ["ID_EMPLEADO" => $activo2->ID_EMPLEADO, "NOMBRE" => $activo2->NOMBRE, "ARCHIVADO" => 0])) {
		$response = ["response"=>"error", "message"=>"Este empleado ya tiene un activo con esta descripción"];
		print_r(json_encode($response));
		die();
	}
    if($database->has("TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS", ["ID_EMPLEADO" => $activo2->ID_EMPLEADO, "NUMERO_SERIE" => $activo2->NUMERO_SERIE, "ARCHIVADO" => 0])) {
        $response = ["response"=>"error", "message"=>"Este empleado ya tiene un activo con ese numero de serie"];
        print_r(json_encode($response));
        die();
    }*/
	$database->action(function($database) {
		global $response, $activo2;
			$database->update("TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS", 
				[
					"NOMBRE" => $activo2->NOMBRE,
                    "CATEGORIA" =>$activo2->CATEGORIA,
                    "NUMERO_SERIE" =>$activo2->NUMERO_SERIE,
                    "FECHA_ASIGNACION" => $activo2->FECHA_ASIGNACION,
                    "FECHA_ADQUISICION" => $activo2 ->FECHA_ADQUISICION,
					"FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
				],
				[
					"ID" => $activo2->ID_ACTIVO,
				]
			);
			if ($database->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>"No se actualizó el activo", "error"=>$database->error()[2]];
				return false;
			}
	});
	print_r(json_encode($response));
}, $entidad."_update_activo_asignado");

// ================ GET SINGLE ACTIVO ASIGNADO =================
$get_single_activo_asignado = new GetDBOperation("TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS");
$get_single_activo_asignado->columns = ["NOMBRE","CATEGORIA","NUMERO_SERIE","FECHA_ASIGNACION", "ID_EMPLEADO"];
$get_single_activo_asignado->where = ["ID" => $_REQUEST["id"]];
$router->map( 'GET', "$entidad/activo_asignado/", function() {
	global $get_single_activo_asignado;
	$response = $get_single_activo_asignado->execute();
	print_r(json_encode($response));
}, $entidad."get_single_activo_asignado");

// =============== ELIMINAR ACTIVO ASIGNADO=============== 
$delete_activo_asignado = new UpdateDBOperation("TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS", ["ARCHIVADO"], "ID");
//$delete_activo_asignado->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);
$delete_activo_asignado->add_external_value("FECHA_ACTUALIZACION", date("Y-m-d H:i:s"));
$router->map( 'PUT', "$entidad/activo_asignado_eliminar/", function(){
	global $delete_activo_asignado, $database;
	$response = $delete_activo_asignado->execute();
	print_r(json_encode($response));
}, $entidad."delete_activo_asignado");

// ================ ASIGNAR ACTIVO EXISTNTE ================= 
$router->map( 'PUT', "$entidad/activo_asignar/", function() {
	global $database, $INSTANCIA, $response, $activo,  $empleado_devolv, $activo_devolv, $nombre_devolv, $fecha_asig_devolv;
	$response = ["response" => "success", "message" => "Activo Asignado"];
	$json = file_get_contents("php://input"); 
	$activo = json_decode($json);
	$activo_devolv = $activo->ID_ACTIVO;
	$empleado_devolv = $activo->ID_EMPLEADO;
	$nombre_devolv = $database->get("TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS", "NOMBRE",["ID_INSTANCIA" => $INSTANCIA, "ID" => $activo_devolv]);
	$fecha_asig_devolv = $database->get("TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS", "FECHA_ASIGNACION",["ID_INSTANCIA" => $INSTANCIA, "ID" => $activo_devolv]);
	$database->action(function($database) use (&$response, $INSTANCIA, $activo_devolv, $empleado_devolv, $nombre_devolv){
		//global 
        $database->insert("TBL_CUSTOM_PEARO_BITACORA_ACTIVOS", 
            [
                "ID_EMPLEADO" => $empleado_devolv,
                "NOMBRE_ACTIVO" => $nombre_devolv,
                "ID_ACTIVO" => $activo_devolv,
                "OBSERVACIONES" => "Asignado desde el sitio",
                //"USUARIO_CREACION" => $USUARIO,
                "ID_INSTANCIA" => $INSTANCIA,
            ]
        );
        if ($database->error()[1] > 0) {
            $response = ["response"=>"error", "message"=>"No se asignó el activo", "error"=>$database->error()[2]];
            return false;
        }else{
            $database->update("TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS", ["ID_EMPLEADO" => $empleado_devolv],["ID" => $activo_devolv]);
            if ($database->error()[1] > 0) {
                $response = ["response"=>"error", "message"=>"No se asignó el activo", "error"=>$database->error()[2]];
                return false;
            }
        }
	});
	print_r(json_encode($response));
}, $entidad."_activo_asignar");

// ================ DEVOLVER ACTIVO ASIGNADO ================= 
$router->map( 'POST', "$entidad/activo_asignado_devolver/", function() {
	global $database, $INSTANCIA, $response, $activo2, $USUARIO, $empleado_devolv, $activo_devolv, $nombre_devolv, $fecha_asig_devolv, $idBitacora, $idDummy;
	$response = ["response" => "success", "message" => "Activo Devuelto"];
	$json = file_get_contents("php://input"); 
	$activo2 = json_decode($json);
	$activo_devolv = $activo2->ID_ACTIVO;
	$empleado_devolv = strval($activo2->ID_EMPLEADO);
	$nombre_devolv = $database->get("TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS", "NOMBRE",["ID_INSTANCIA" => $INSTANCIA, "ID" => $activo_devolv]);
	$fecha_asig_devolv = $database->get("TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS", "FECHA_ASIGNACION",["ID_INSTANCIA" => $INSTANCIA, "ID" => $activo_devolv]);
    //TRAER REGISTRO DE BITACORA_ACTIVOS
    $idBitacora = $database->get("TBL_CUSTOM_PEARO_BITACORA_ACTIVOS",["ID"],["ID_ACTIVO" => $activo_devolv, "ID_EMPLEADO" => $empleado_devolv, "ORDER" => "ID", "LIMIT" => 1]);
    //TRAER ID USUARIO DUMMY
    $idDummy = $database->get("TBL_CUSTOM_PEARO_EMPLEADOS",["ID"],["EMAIL" => "dummy@mail.com"]);
    //SI NO ESTA EL REGISTRO EN LA TABLA DE ACTIVOS
    if(!$idBitacora){
        $database->action(function($database) {
		global $INSTANCIA, $response, $activo2, $USUARIO, $nombre, $empleado_devolv, $activo_devolv, $nombre_devolv, $fecha_asig_devolv, $idBitacora, $idDummy;
			$database->insert("TBL_CUSTOM_PEARO_BITACORA_ACTIVOS", 
				[
					"ID_EMPLEADO" => $idDummy["ID"],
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
				$database->update("TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS", ["ID_EMPLEADO" => $idDummy["ID"],],["ID" => $activo_devolv]
			);
			}
	    });
    }else{//SI YA ESTA EL REGISTRO EN LA TABLA DE BITACORA
        $database->action(function($database) {
            global $INSTANCIA, $response, $activo2, $USUARIO, $nombre, $empleado_devolv, $activo_devolv, $nombre_devolv, $fecha_asig_devolv, $idBitacora, $idDummy;
                $database->update("TBL_CUSTOM_PEARO_BITACORA_ACTIVOS", 
                    [
                        "FECHA_DEVOLUCION" => $activo2->FECHA_DEVOLUCION,
                        "OBSERVACIONES" => $activo2->OBSERVACIONES,
                        "ID_EMPLEADO" => $idDummy["ID"]
                    ],
                    [
                        "ID" => $idBitacora["ID"]
                    ]
                );
                if ($database->error()[1] > 0) {
                    $response = ["response"=>"error", "message"=>"No se devolvió el activo", "error"=>$database->error()[2]];
                    return false;
                }else{
                    $database->update("TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS", ["ID_EMPLEADO" => $idDummy["ID"],],["ID" => $activo_devolv]
                );
                }
            });
    }
	print_r(json_encode($response));
}, $entidad."_devolver_activo_asignado");

// ================ GET ALL EMPLEADOS FILTRADO ================= 
$router->map( 'GET', "$entidad/empleados/filtrado/", function(){
    global  $database;
    $status=$_REQUEST["filter_tab"];
    $filtro=$_REQUEST["filter_name"];
    $filtro2=$_REQUEST["filter_email"];
    $empresa=$_REQUEST["e"];

    if($status == "activos") {
    $empleados = $database->select("TBL_CUSTOM_PEARO_EMPLEADOS",
    ["[><]TBL_CUSTOM_PEARO_EMPLEADOS_EMPRESAS"=>["TBL_CUSTOM_PEARO_EMPLEADOS.ID"=> "ID_EMPLEADO"]], 
    ["NOMBRE", "TBL_CUSTOM_PEARO_EMPLEADOS.ID", "EMAIL", "TELEFONO", "PERMISOS", "PAIS", "DIRECCION","AREA","JEFE_DIRECTO"], 
    ["STATUS" => "1", "TBL_CUSTOM_PEARO_EMPLEADOS_EMPRESAS.ID_EMPRESA" => $empresa, "NOMBRE[~]" => $filtro, "EMAIL[~]" => $filtro2], 
    ["ORDER" => "TBL_CUSTOM_PEARO_EMPLEADOS.ID"]);
    }
    if($_REQUEST["status"] == "inactivos") {
    $empleados = $database->select("TBL_CUSTOM_PEARO_EMPLEADOS",
    ["[><]TBL_CUSTOM_PEARO_EMPLEADOS_EMPRESAS"=>["TBL_CUSTOM_PEARO_EMPLEADOS.ID"=> "ID_EMPLEADO"]], 
    ["NOMBRE", "TBL_CUSTOM_PEARO_EMPLEADOS.ID", "EMAIL", "TELEFONO", "PERMISOS", "PAIS", "DIRECCION","AREA","JEFE_DIRECTO"], 
    ["STATUS" => "0", "TBL_CUSTOM_PEARO_EMPLEADOS_EMPRESAS.ID_EMPRESA" => $empresa, "NOMBRE[~]" => $filtro, "EMAIL[~]" => $filtro2], 
    ["ORDER" => "TBL_CUSTOM_PEARO_EMPLEADOS.ID"]);
    } //se tienen que dejar estos 2 de arriba para que funcionen los 3 de abajo, 
    //los últimos 2 son copias del primero siguiente cambiando o eliminando lo de STATUS.
    if($_REQUEST["status"] == "todos") {
    $empleados = $database->select("TBL_CUSTOM_PEARO_EMPLEADOS",
    ["[><]TBL_CUSTOM_PEARO_EMPLEADOS_EMPRESAS"=>["TBL_CUSTOM_PEARO_EMPLEADOS.ID"=> "ID_EMPLEADO"]], 
    ["NOMBRE", "TBL_CUSTOM_PEARO_EMPLEADOS.ID", "EMAIL", "TELEFONO", "PERMISOS", "PAIS", "DIRECCION","AREA","JEFE_DIRECTO"], 
    ["TBL_CUSTOM_PEARO_EMPLEADOS_EMPRESAS.ID_EMPRESA" => $empresa, "NOMBRE[~]" => $filtro, "EMAIL[~]" => $filtro2],
    ["ORDER" => "TBL_CUSTOM_PEARO_EMPLEADOS.ID"]);
    }
    if($status == "inactivos") {
        $empleados = $database->select("TBL_CUSTOM_PEARO_EMPLEADOS",
        ["[><]TBL_CUSTOM_PEARO_EMPLEADOS_EMPRESAS"=>["TBL_CUSTOM_PEARO_EMPLEADOS.ID"=> "ID_EMPLEADO"]], 
        ["NOMBRE", "TBL_CUSTOM_PEARO_EMPLEADOS.ID", "EMAIL", "TELEFONO", "PERMISOS", "PAIS", "DIRECCION","AREA","JEFE_DIRECTO"], 
        ["STATUS" => "0", "TBL_CUSTOM_PEARO_EMPLEADOS_EMPRESAS.ID_EMPRESA" => $empresa, "NOMBRE[~]" => $filtro, "EMAIL[~]" => $filtro2], 
        ["ORDER" => "TBL_CUSTOM_PEARO_EMPLEADOS.ID"]);
    }
    if($status == "todos") {
        $empleados = $database->select("TBL_CUSTOM_PEARO_EMPLEADOS",
        ["[><]TBL_CUSTOM_PEARO_EMPLEADOS_EMPRESAS"=>["TBL_CUSTOM_PEARO_EMPLEADOS.ID"=> "ID_EMPLEADO"]], 
        ["NOMBRE", "TBL_CUSTOM_PEARO_EMPLEADOS.ID", "EMAIL", "TELEFONO", "PERMISOS", "PAIS", "DIRECCION","AREA","JEFE_DIRECTO"], 
        ["TBL_CUSTOM_PEARO_EMPLEADOS_EMPRESAS.ID_EMPRESA" => $empresa, "NOMBRE[~]" => $filtro, "EMAIL[~]" => $filtro2], 
        ["ORDER" => "TBL_CUSTOM_PEARO_EMPLEADOS.ID"]);
        }
    foreach ($empleados as $key => $empleado){	
        $empleado["NOMBRE"]=$empleado["NOMBRE"];		
        $empleado["EMAIL"]=$empleado["EMAIL"];
        $empleado["TELEFONO"]=$empleado["TELEFONO"];
        $empleado["PERMISOS"]=$empleado["PERMISOS"];
        $empleado["PAIS"]=$empleado["PAIS"];
        $empleado["DIRECCION"]=$empleado["DIRECCION"];
        $empleado["AREA"]=$empleado["AREA"];
        $empleado["JEFE_DIRECTO_ID"] = $empleado["JEFE_DIRECTO"];
        $empleado["JEFE_DIRECTO"] = $database->get("TBL_CUSTOM_PEARO_EMPLEADOS","NOMBRE",["ID" => $empleado["JEFE_DIRECTO"]]);
        $empleado["ID"]=$empleado["ID"];
        $empleados[$key]= $empleado;
    }
    $response["data"] = $empleados;
    print_r(json_encode($response));
}, $entidad."_empleados_filtrado");

// ================ GET ALL ACTIVOS ================= 
$router->map( 'GET', "$entidad/activos_asignados/", function(){
    global  $database;
    $idd=$_REQUEST["id"];

    $activos = $database->select("TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS",
    ["NOMBRE","NUMERO_SERIE","CATEGORIA","FECHA_ASIGNACION", "ID"], 
    ["ARCHIVADO" => "0", "ID_EMPLEADO" => $idd, "ACTIVO" => 1], 
    ["ORDER" => "ID"]);

    
    /*foreach ($activos as $key => $activo){	
        $activo["NUMERO_SERIE"]=$activo["NUMERO_SERIE"];
        $activo["CATEGORIA"]=$activo["CATEGORIA"];
        $activo["FECHA_ASIGNACION"]=$activo["FECHA_ASIGNACION"];
        $activo["NOMBRE"]=$activo["NOMBRE"];
        $activo["ID"]=$activo["ID"];
        $activos[$key]= $activo;
    }*/
    $response["data"] = $activos;
    print_r(json_encode($response));
}, $entidad."get_activos_asignados");
//=============== GET PERMISOS EMPLEADO ===========
$router->map('GET', "$entidad/permisos_empleado/", function(){
    global $database;
    $response = $database->get("TBL_CUSTOM_PEARO_EMPLEADOS","PERMISOS",["ID"=>$_REQUEST["id_cliente"]]);
    print(json_encode($response));
}, $entidad."get_permisos_empleado");
// ============== GET ALL EMPLEADOS BY EMPRESA =======================
    $router->map( 'GET', "$entidad/obtener_empleados/", function(){
        global $database;
        $response = $database->select("TBL_CUSTOM_PEARO_EMPLEADOS",["ID", "NOMBRE"],["ARCHIVADO" => "0"]);
        print(json_encode($response));
    }, $entidad."get_empleados_clientes");
// ============== GET VACANTE BY PERMALINK =======================
    $router->map( 'GET', "$entidad/obtener_vacante/", function(){
        global $database;
        $response = $database->select("TBL_CUSTOM_PEARO_VACANTES","*",["ARCHIVADO" => "0", "PERMALINK" => $_REQUEST["vacante_permalink"]]);
        print(json_encode($response));
    }, $entidad."get_vacante_id");
//============= INSERT SOLICITUD VACANTE ================
    $router->map( 'POST', "$entidad/insertar_vacante/", function(){
        global $database, $INSTANCIA, $response, $empleado, $USUARIO;
        $response = ["response" => "success", "message" => "Dato(s) Insertado(s)"];
        $json = file_get_contents("php://input"); 
        $empleado = json_decode($json);
        
        // VALIDACION
        if($database->has("TBL_CUSTOM_PEARO_EMPLEADOS", ["ID_INSTANCIA" => $INSTANCIA, "EMAIL" => $empleado->EMAIL])) {
            $response = ["response"=>"error", "message"=>"Ya existe un registro con ese email", "op" => "1"];
            print_r(json_encode($response));
            die();
        }
        
        $database->action(function($database) {
            global $INSTANCIA, $response, $empleado, $USUARIO;
            //encriptar contraseña
            /*$password = password_hash($empleado->PASSWORD, PASSWORD_DEFAULT);
            var_dump($password);
            $database->insert("TBL_WEBSITE_USUARIOS_PUBLICOS", 
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "NOMBRE" => $empleado->NOMBRE,
                    "EMAIL" => $empleado->EMAIL,
                    "TELEFONO" => $empleado->TELEFONO
                    "PASSWORD" => $password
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
            $id_usuario_publico = $database->id();*/
            $database->insert("TBL_CUSTOM_PEARO_EMPLEADOS", 
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_USUARIO_PUBLICO" => null,
                    "NOMBRE" => $empleado->NOMBRE,
                    "PERMISOS" => "empleado",
                    "EMAIL" => $empleado->EMAIL,
                    "TELEFONO" => $empleado->TELEFONO,
                    "FECHA_NACIMIENTO" => $empleado->FECHA_NACIMIENTO,
                    "FOTO"=>$empleado->FOTO,
                    "PAIS" => $empleado->PAIS,
                    "DIRECCION" => $empleado->DIRECCION,
                ],
                [
                    "EMAIL" => $empleado->EMAIL,
                    "ID_INSTANCIA" => $INSTANCIA,
                ]
            );
            if ($database->error()[1] > 0) {
                $response = ["response"=>"error", "message"=>"No se insertaron registro(s)", "error"=>$database->error()[2]];
                return false;
            }//corregir como el ejemplo de medoo
            $id_empleado = $database->id();
            $database->insert("TBL_CUSTOM_PEARO_DOCUMENTOS_EMPLEADOS",[
                    [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_EMPLEADO" => $id_empleado,
                        "ARCHIVO" => $empleado->CARTA_PRESENTACION,
                        "NOMBRE" => "Carta de presentación"
                    ],
                    [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_EMPLEADO" => $id_empleado,
                        "ARCHIVO" => $empleado->CV,
                        "NOMBRE" => "CV"
                    ]
                ]);
            if ($database->error()[1] > 0) {
                $response = ["response"=>"error", "message"=>"No se insertaron registro(s)", "error"=>$database->error()[2]];
                return false;
            }
            $database->insert("TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES", 
                    [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_VACANTE" => $empleado->ID_VACANTE,
                        "ID_STATUS" => "1",
                        "ID_EMPLEADO" => $id_empleado,
                        "ID_FASE" => 8,
                    ]
                );
            if ($database->error()[1] > 0) {
                $response = ["response"=>"error", "message"=>"No se insertaron registro(s)", "error"=>$database->error()[2]];
                return false;
            }
        });
        print_r(json_encode($response));
    }, $entidad."post_insertar_vacante");
// ======================= GET ALL VACANTES =======================
    $router->map( 'GET', "$entidad/obtener_vacantes/", function(){
        global $database;
        $response = $database->query("
            SELECT
                <v.ID>,
                <v.TITULO>,
                <v.FECHA_CREACION>,
                COUNT(<vs.ID_VACANTE>) as <NUM_CANDIDATOS>,
                <v.STATUS>,
                <v.PERMALINK>
            FROM <TBL_CUSTOM_PEARO_VACANTES> <v>
            LEFT JOIN <TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES> <vs> on <v.ID> = <vs.ID_VACANTE>
            WHERE <v.ARCHIVADO> = 0
            GROUP BY <v.ID>
            ")->fetchAll(PDO::FETCH_ASSOC);
        print(json_encode($response));
    }, $entidad."get_all_vacante");

// ============== GET SINGLE VACANTE BY ID =======================
$router->map( 'GET', "$entidad/obtener_vacante/id/", function(){
    global $database;
    $response = $database->select("TBL_CUSTOM_PEARO_VACANTES",["TITULO", "DESCRIPCION", "REQUISITOS","ID"],["ARCHIVADO" => "0", "ID" => $_REQUEST["id_vacante"]]);
    print(json_encode($response));
}, $entidad."get_single_vacante_id");
    // ======================= INSERT VACANTE =======================
    $router->map( 'POST', "$entidad/insert_vacante/", function(){
        global $database, $INSTANCIA, $response, $vacante, $USUARIO,$permalink;
        $response = ["response" => "success", "message" => "Dato(s) Insertado(s)"];
        $json = file_get_contents("php://input"); 
        $vacante = json_decode($json);
        //se crea un permalink
        $permalink = strtolower(str_replace(" ", "_", $vacante->TITULO));
        // VALIDACION
        if($database->has("TBL_CUSTOM_PEARO_VACANTES", ["ID_INSTANCIA" => $INSTANCIA, "PERMALINK" => $permalink])) {
            $response = ["response"=>"error", "message"=>"Ya existe un registro con este nombre", "op" => "1"];
            print_r(json_encode($response));
            die();
        }
        $database->action(function($database) {
            global $INSTANCIA, $response, $vacante, $USUARIO, $permalink;
            var_dump($vacante);
            var_dump($permalink);
            $database->insert("TBL_CUSTOM_PEARO_VACANTES", 
                        [
                            "ID_INSTANCIA" => $INSTANCIA,
                            "ID_EMPRESA" => $vacante->EMPRESA,
                            "PERMALINK" => $permalink,
                            "TITULO" => $vacante->TITULO,
                            "DESCRIPCION" => $vacante->DESCRIPCION,
                            "REQUISITOS" => $vacante->REQUISITOS,
                            "USUARIO_CREACION" => $vacante->USUARIO_CREACION
                        ]
                    );
                if ($database->error()[1] > 0) {
                    $response = ["response"=>"error", "message"=>"No se insertaron registro(s)", "error"=>$database->error()[2]];
                    return false;
                }
        });
        print(json_encode($response));
    }, $entidad."insert_new_vacante");

    // ================ INSERT VACANTE V2 =================
    $router->map('POST',"$entidad/insert_vacante_V2/", function() {
        $response = ["response" => "success", "message" => "Dato(s) Insertado(s)"];
        $json = file_get_contents("php://input"); 
        $vacante = json_decode($json);
        global $INSTANCIA, $database;
        $permalink = strtolower(str_replace(" ", "_", $vacante->TITULO));
        // VALIDACION
        if($database->has("TBL_CUSTOM_PEARO_VACANTES", ["ID_INSTANCIA" => $INSTANCIA, "PERMALINK" => $permalink])) {
            $response = ["response"=>"error", "message"=>"Ya existe un registro con este nombre", "op" => "1"];
            print_r(json_encode($response));
            die();
        }
        $database->insert("TBL_CUSTOM_PEARO_VACANTES", 
                [   "ID_INSTANCIA" => $INSTANCIA,
                    "ID_EMPRESA" => $vacante->ID_EMPRESA,
                    "PERMALINK" => $permalink,
                    "TITULO" => $vacante->TITULO,
                    "NUMERO_POSICIONES" => $vacante->NUMERO_POSICIONES,
                    "JOB_LOCATION" => $vacante->JOB_LOCATION,
                    "JOB_DETAILS" => $vacante->JOB_DETAILS,
                    "OBJETIVO_PUESTO" => $vacante->OBJETIVO_PUESTO,
                    "ACTIVIDADES_PUESTO" => $vacante->ACTIVIDADES_PUESTO,
                    "PUESTO_A_REPORTAR" => $vacante->PUESTO_A_REPORTAR,
                    "DIAS_TRABAJO" => $vacante->DIAS_TRABAJO,
                    "HORARIO_LABORAL" => $vacante->HORARIO_LABORAL,
                    "LUGAR_TRABAJO" => $vacante->LUGAR_TRABAJO,
                    "RANGO_EDAD" => $vacante->RANGO_EDAD,
                    "SEXO" => $vacante->SEXO,
                    "ESTADO_CIVIL" => $vacante->ESTADO_CIVIL,
                    "GENTE_A_CARGO" => $vacante->GENTE_A_CARGO,
                    "PERIODO_PAGO" => $vacante->PERIODO_PAGO,
                    "ACTORES_EXTERNOS" => $vacante->ACTORES_EXTERNOS,
                    "SIGUIENTE_POSICION" => $vacante->SIGUIENTE_POSICION,
                    "ESCOLARIDAD" => $vacante->ESCOLARIDAD,
                    "EXPERIENCIA_REQUERIDA" => $vacante->EXPERIENCIA_REQUERIDA,
                    "COMPETENCIAS_REQUERIDAS" => $vacante->COMPETENCIAS_REQUERIDAS,
                    "RESPONSABILIDADES_CLAVE" => $vacante->RESPONSABILIDADES_CLAVE,
                    "CONOCIMIENTOS" => $vacante->CONOCIMIENTOS,
                    "SUELDO_MENSUAL" => $vacante->SUELDO_MENSUAL,
                    "RESPONSABILIDADES_COMPARTIDAS" => $vacante->RESPONSABILIDADES_COMPARTIDAS,
                    "ALCANCE_POSICION" => $vacante->ALCANCE_POSICION,
                    "FUNCION_PAQUETERIA" => $vacante->FUNCION_PAQUETERIA,
                    "SOFTWARE_ADICIONAL" => $vacante->SOFTWARE_ADICIONAL,
                    "FUNCION_SOFTWARE" => $vacante->FUNCION_SOFTWARE,
                    "HERRAMIENTAS" => $vacante->HERRAMIENTAS,
                    "IDIOMAS" => $vacante->IDIOMAS,
                    "ACTORES_INTERNOS" => $vacante->ACTORES_INTERNOS,
                    "HIRING_PROCESS_PHASES" => $vacante->HIRING_PROCESS_PHASES,
                    "PRESTACIONES" => $vacante->PRESTACIONES,
                    "PARTICULARIDAD_OBSERVAR" => $vacante->PARTICULARIDAD_OBSERVAR,
                    "ESTUDIO_SOCIOECONOMICO" => $vacante->ESTUDIO_SOCIOECONOMICO,
                    "METRICAS_VENTA" => $vacante->METRICAS_VENTA,
                    "NUMERO_ENTREVISTAS" => $vacante->NUMERO_ENTREVISTAS,
                    "ENTREVISTADOR" => $vacante->ENTREVISTADOR,
                    "ENTREVISTADOR_SUSTITUTO" => $vacante->ENTREVISTADOR_SUSTITUTO,
                    "PRUEBA_PSICOMETRICA" => $vacante->PRUEBA_PSICOMETRICA,
                    "PAQUETERIA_OFFICE" => $vacante->PAQUETERIA_OFFICE,
                    "COMISION_VENTA" => $vacante->COMISION_VENTA,
                    "TIPO_CONTRATO" => $vacante->TIPO_CONTRATO,
                    "APPLICATION_FORM" => $vacante->APPLICATION_FORM,
                    "CUSTOM_APPLICATION_QUESTION" => $vacante->CUSTOM_APPLICATION_QUESTION,
                    "MOTIVOS_RECHASO" => $vacante->MOTIVOS_RECHASO,
                    "CONTRATACION_DIRECTA" => $vacante->CONTRATACION_DIRECTA,
                    "CONTRACTOR" => $vacante->CONTRACTOR,
                    "TERCERIZADO" => $vacante->TERCERIZADO,
                    "GANANCIA_PROMEDIO" => $vacante->GANANCIA_PROMEDIO
                ]
            );
            if ($database->error()[1] > 0) {
                $response = ["response"=>"error", "message"=>"No se insertaron registro(s)", "error"=>$database->error()[2]];
                die();
            }
        print_r(json_encode($response));
    }, $entidad."_insert_vacante_v2");

// ============== GET TODOS LOS ACTIVOS PARA UNA EMPRESA ===================
$router->map('GET', "$entidad/get_all_activos/empresa/", function(){
    global $database, $INSTANCIA;
    $response["response"] = "success";
    $activos = $database->select("TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS",["ID","NOMBRE","CATEGORIA","NUMERO_SERIE","FECHA_ASIGNACION"],["ID_INSTANCIA" => $INSTANCIA, "ID_EMPRESA" => $_REQUEST["empresa"], "ARCHIVADO" => 0, "ACTIVO" => 1]);
    $response["data"] = $activos;
    if ($database->error()[1] > 0) {
        $response = ["response"=>"error", "message"=>"No se encontraron registro(s)", "error"=>$database->error()[2]];
    }
    print_r(json_encode($response));
}, $entidad."get_all_activos_empresa");

// =========== GET TODOS LOS ACTIVOS ASIGNADOS PARA UNA EMPRESA ============
$router->map('GET', "$entidad/get_all_activos/asignados_empresa/", function(){
    global $database, $INSTANCIA;
    $response["response"] = "success";
    //TRAER ID USUARIO DUMMY PARA DESCARTAR ESOS ACTIVOS
    $idDummy = $database->get("TBL_CUSTOM_PEARO_EMPLEADOS",["ID"],["EMAIL" => "dummy@mail.com"]);
    //GET DATA DE ACTIVOS ASIGNADOS
    $activos = $database->select("TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS",["[><]TBL_CUSTOM_PEARO_EMPLEADOS" => ["ID_EMPLEADO" => "ID"]],["TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS.ID","TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS.NOMBRE","TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS.CATEGORIA","NUMERO_SERIE","FECHA_ASIGNACION","TBL_CUSTOM_PEARO_EMPLEADOS.ID(ID_EMPLEADO)","TBL_CUSTOM_PEARO_EMPLEADOS.NOMBRE(EMPLEADO)"],["TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS.ID_INSTANCIA" => $INSTANCIA, "ID_EMPRESA" => $_REQUEST["empresa"], "TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS.ARCHIVADO" => 0, "TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS.ACTIVO" => 1, "TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS.ID_EMPLEADO[!]" => $idDummy["ID"]]);
    $response["data"] = $activos;
    if ($database->error()[1] > 0) {
        $response = ["response"=>"error", "message"=>"No se encontraron registro(s)", "error"=>$database->error()[2]];
    }
    print_r(json_encode($response));
}, $entidad."get_all_activos_asignados_empresa");

// =========== GET TODOS LOS ACTIVOS SIN ASIGNAR PARA UNA EMPRESA ==========
$router->map('GET', "$entidad/get_all_activos/sin_asignar_empresa/", function(){
    global $database, $INSTANCIA;
    $response["response"] = "success";
    //TRAER ID USUARIO DUMMY PARA DESCARTAR ESOS ACTIVOS
    $idDummy = $database->get("TBL_CUSTOM_PEARO_EMPLEADOS",["ID"],["EMAIL" => "dummy@mail.com"]);
    //GET DATA DE ACTIVOS ASIGNADOS
    $activos = $database->select("TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS",["[><]TBL_CUSTOM_PEARO_EMPLEADOS" => ["ID_EMPLEADO" => "ID"]],["TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS.ID","TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS.NOMBRE","TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS.CATEGORIA","NUMERO_SERIE","FECHA_ASIGNACION","TBL_CUSTOM_PEARO_EMPLEADOS.ID(ID_EMPLEADO)","TBL_CUSTOM_PEARO_EMPLEADOS.NOMBRE(EMPLEADO)"],["TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS.ID_INSTANCIA" => $INSTANCIA, "ID_EMPRESA" => $_REQUEST["empresa"], "TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS.ACTIVO" => 1, "TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS.ID_EMPLEADO" => $idDummy["ID"]]);
    $response["data"] = $activos;
    if ($database->error()[1] > 0) {
        $response = ["response"=>"error", "message"=>"No se encontraron registro(s)", "error"=>$database->error()[2]];
    }
    print_r(json_encode($response));
}, $entidad."get_all_activos_sin_asignar_empresa");

// ============= GET EMPLEADOS DE UNA EMPRESA ====================
$router->map('GET', "$entidad/get_all_empleados/empresa/", function(){
    global $database, $INSTANCIA;
    $response["response"] = "success";
    $empleados = $database->select("TBL_CUSTOM_PEARO_EMPLEADOS_EMPRESAS",["[><]TBL_CUSTOM_PEARO_EMPLEADOS" => ["ID_EMPLEADO" => "ID", "ID_INSTANCIA" => "ID_INSTANCIA"]],["TBL_CUSTOM_PEARO_EMPLEADOS.ID","TBL_CUSTOM_PEARO_EMPLEADOS.NOMBRE"],["TBL_CUSTOM_PEARO_EMPLEADOS.ID_INSTANCIA" => $INSTANCIA, 
	"TBL_CUSTOM_PEARO_EMPLEADOS.ARCHIVADO" => 0, "TBL_CUSTOM_PEARO_EMPLEADOS_EMPRESAS.ARCHIVADO" => 0, "ID_EMPRESA"=> $_REQUEST["id_empresa"]]);
    $response["data"] = $empleados;
    if ($database->error()[1] > 0) {
        $response = ["response"=>"error", "message"=>"No se encontraron registro(s)", "error"=>$database->error()[2]];
    }
    print_r(json_encode($response));
}, $entidad."get_all_empleados_empresa");

// ================== INSERT ACTIVO EMPRESA SIN EMPLEADO ASIGNADO ==============
$router->map('POST', "$entidad/insert_activo/empresa_sin_asignar/", function(){
    global $database, $INSTANCIA;
    $json = file_get_contents("php://input"); 
	$nuevo = json_decode($json);
    $response = ["response" => "success", "message" => "Activo insertado"];
    $idDummy = $database->get("TBL_CUSTOM_PEARO_EMPLEADOS",["ID"],["EMAIL" => "dummy@mail.com"]);
    $database->insert("TBL_CUSTOM_PEARO_ACTIVOS_ASIGNADOS",
    [
        "ID_INSTANCIA" => $INSTANCIA,
        "ID_EMPLEADO" => $idDummy["ID"],
        "ID_EMPRESA" => $nuevo->EMPRESA,
        "NOMBRE" => $nuevo->NOMBRE,
        "CATEGORIA" => $nuevo->CATEGORIA,
        "NUMERO_SERIE" => $nuevo->NUMERO_SERIE,
        "FECHA_ASIGNACION" => $nuevo->FECHA_ASIGNACION
    ]);
    if ($database->error()[1] > 0) {
        $response = ["response"=>"error", "message"=>"No se insertaron registro(s)", "error"=>$database->error()[2]];
    }
    print_r(json_encode($response));
}, $entidad."insert_activo_empresa_sin_asignar");

// ================ OBTENER SOLICITUDES DE EMPLEADO EN ESPECIFICO ================
$router->map('GET', "$entidad/obtener/solicitudes/all/vacantes/empleado/", function(){
    $id_emp = $_REQUEST["id"];
    global $database, $INSTANCIA;
    $response["response"] = "success";
    $solicitudes = $database->select("TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES",
    ["[><]TBL_CUSTOM_PEARO_VACANTES" => ["ID_VACANTE" => "ID"], "[>]TBL_CUSTOM_PEARO_FASES" => ["ID_FASE" => "ID"]],
    ["TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES.ID_VACANTE","TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES.FASE","TBL_CUSTOM_PEARO_VACANTES.TITULO","TBL_CUSTOM_PEARO_FASES.NOMBRE"],
    ["TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES.ID_EMPLEADO" => $id_emp, "TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES.ARCHIVADO" => 0]);
    //$response["last"] = $database->last();
    if ($database->error()[1] > 0) {
        $response = ["response"=>"error", "message"=>"No se encontraron registro(s)", "error"=>$database->error()[2]];
    }
    foreach($solicitudes as $key => $solic){
        $empresa = $database->select("TBL_CUSTOM_PEARO_VACANTES",["[><]TBL_CUSTOM_PEARO_EMPRESAS" => ["ID_EMPRESA" => "ID"]],["TBL_CUSTOM_PEARO_EMPRESAS.NOMBRE"],["TBL_CUSTOM_PEARO_VACANTES.ID" => $solic["ID_VACANTE"]]);
        $solicitudes[$key]["EMPRESA"] = $empresa[0]["NOMBRE"];

        //Obtener pasos vacante para progreso
        $stepCandidato = $database->select("TBL_CUSTOM_PEARO_FASES",["ID_FASE" => Medoo\Medoo::raw("'0'"), "NOMBRE", "ID_VACANTE" => Medoo\Medoo::raw(":id_vacante",[":id_vacante" => $solic["ID_VACANTE"]])], ["ID" => 8]);
        $stepsVacante = $database->select("TBL_CUSTOM_PEARO_VACANTES_FASES",["[><]TBL_CUSTOM_PEARO_FASES" => ["ID_FASE" => "ID"]],["TBL_CUSTOM_PEARO_VACANTES_FASES.ID_FASE", "TBL_CUSTOM_PEARO_FASES.NOMBRE", "TBL_CUSTOM_PEARO_VACANTES_FASES.ID_VACANTE"],["TBL_CUSTOM_PEARO_VACANTES_FASES.ID_VACANTE" => $solic["ID_VACANTE"], "TBL_CUSTOM_PEARO_VACANTES_FASES.ACTIVO" => 1, "ORDER" => "TBL_CUSTOM_PEARO_VACANTES_FASES.ORDEN"]);
        $fases_nombre = $database->select("TBL_CUSTOM_PEARO_VACANTES_FASES",["[><]TBL_CUSTOM_PEARO_FASES" => ["ID_FASE" => "ID"]],["TBL_CUSTOM_PEARO_FASES.NOMBRE"],["TBL_CUSTOM_PEARO_VACANTES_FASES.ID_VACANTE" => $solic["ID_VACANTE"], "ORDER" => "TBL_CUSTOM_PEARO_VACANTES_FASES.ORDEN"]);
        $array_nombre_fases=[];
		foreach($fases_nombre as $key1 => $nombre){
			array_push($array_nombre_fases, $nombre["NOMBRE"]);
		}
        $fases_adicionales = $database->get("TBL_CUSTOM_PEARO_VACANTES",["HIRING_PROCESS_PHASES"],["ID" => $solic["ID_VACANTE"]]);
		$array_fases_adicionales = explode(',', $fases_adicionales["HIRING_PROCESS_PHASES"]);
		$fases_adicionales_con_datos = [];
		$resultado = array_diff($array_fases_adicionales,$array_nombre_fases);
		if(count($resultado)>0) {
			foreach ($resultado as $val) {
				array_push($fases_adicionales_con_datos, array('ID_FASE' => -1, 'NOMBRE' => $val, 'ID_VACANTE' => 0, 'PERMALINK' => strtr($val, " ", "_")));
			}	
			$steps = array_merge($fases_adicionales_con_datos, $stepCandidato, $stepsVacante);	  
		}
        $solicitudes[$key]["PASOS"] = $steps;
    }
    $response["data"] = $solicitudes;
    print_r(json_encode($response));
}, $entidad."obtener_solicitudes_all_vacantes_empleado");

// ================== VERIFICAR SI UN EMPLEADO TIENE BACKGROUND CHECK BY ID ====================
$router->map('GET', "$entidad/has_background_check/empleado_id/", function(){
    global $database;
    $response["response"] = "success";
    if($database->has("TBL_CUSTOM_PEARO_BACKGROUND_CHECKS",["ID_EMPLEADO" => $_REQUEST["id"]])){
        $info = $database->get("TBL_CUSTOM_PEARO_BACKGROUND_CHECKS",["ID","ID_EMPLEADO","FECHA_SOLICITUD","PUESTO_VACANTE","STATUS"],["ID_EMPLEADO" => $_REQUEST["id"], "ARCHIVADO" => 0]);
        $response = ["data" => $info, "message" => "Background check encontrado", "response" => "success"];
    }else{
        $response = ["response" => "warning", "message" => "Este empleado aún no tiene background check"];
    }
    print_r(json_encode($response));
}, $entidad."_has_background_check_empleado_id_");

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

// ================= OBTENER INFORMACIÓN EMPLEADO PARA ALTA BACKGROUND CHECK ==================
$router->map('GET',"$entidad/obtener_info_empleado/alta_background_check/",function(){
    global $database;
    $response["response"] = "success";
    $info_empleado = $database->get("TBL_CUSTOM_PEARO_EMPLEADOS_EMPRESAS",["[><]TBL_CUSTOM_PEARO_EMPLEADOS" => ["ID_EMPLEADO" => "ID"], "[><]TBL_CUSTOM_PEARO_EMPRESAS" => ["ID_EMPRESA" => "ID"]],["TBL_CUSTOM_PEARO_EMPLEADOS.ID","TBL_CUSTOM_PEARO_EMPLEADOS.NOMBRE","TBL_CUSTOM_PEARO_EMPLEADOS.EMAIL","TBL_CUSTOM_PEARO_EMPLEADOS.TELEFONO","TBL_CUSTOM_PEARO_EMPLEADOS.FECHA_NACIMIENTO","TBL_CUSTOM_PEARO_EMPRESAS.NOMBRE(NOMBRE_EMPRESA)"],["TBL_CUSTOM_PEARO_EMPLEADOS_EMPRESAS.ID_EMPLEADO" => $_REQUEST["id"], "TBL_CUSTOM_PEARO_EMPLEADOS.STATUS" => 1]);
    //$response["last"] = $database->last();
    if ($database->error()[1] > 0) {
        $response = ["response"=>"error", "message"=>"No se encontraron registro(s)", "error"=>$database->error()[2]];
    }
    $response["data"] = $info_empleado;
    print_r(json_encode($response));
}, $entidad."_obtener_info_empleado_alta_background_check_");

// =================================== GET NEW HIRE PICKET====================================
$get_hire = new GetDBOperation("TBL_CUSTOM_PEARO_NEW_HIRE");
$get_hire->columns = ["MENSAJE_BIENVENIDA", "DOCUMENTOS_REQUERIDOS","ACTIVIDADES_TODO"];
$get_hire->where = ["ID_EMPLEADO" => $_REQUEST["id_empleado"]];
$router->map( 'GET', "$entidad/obtener_hire/", function(){
	global $get_hire;
	$response = $get_hire->execute();
    $response["response"] = "success";
	// $response = $hire["data"][0];
	print_r(json_encode($response));
}, $entidad."obtener_hire_");

?>