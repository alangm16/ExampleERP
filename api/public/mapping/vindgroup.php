<?php
$entidad = "public/vindgroup";

// ================ INSERT REPORTE DIARIO =================
    $insert_reporte_diario = new InsertDBOperation("TBL_CUSTOM_VINDGROUP_REPORTES_DIARIOS", ["FECHA_INICIO_PROYECTO","FECHA_FIN_PROYECTO","NOMBRE_PROYECTO","NOMBRE_PARQUE","TIPO_SERVICIO","CANTIDAD_AEREO","TIPO_AEROGENERADOR","CANTIDAD_TECNICOS", "EQUIPO_DE_TRABAJO","FECHA_ACTIVIDADES","ACTIVIDADES"]);
    $insert_reporte_diario->add_external_value("ID_INSTANCIA", $INSTANCIA);
    $router->map('POST',"$entidad/registro_diario/", function() {
        global $insert_reporte_diario, $database;
        $response = $insert_reporte_diario->execute();
        print_r(json_encode($response));
    }, $entidad."_insert_reporte_diario");


// =================== GET TECNICOS IN PROYECTO =========================
$router->map( 'GET', "$entidad/tecnicos/actividades_dia/", function(){
    $id_proyecto = $_REQUEST["id_proyecto"];
    $fecha = $_REQUEST["fecha"];
    $response = array("response" => "success");
        global $database;

        $get_tecnicos_in_days = $database->select("TBL_CUSTOM_VINDGROUP_PROYECTO_DIAS_TECNICOS",
				["[><]TBL_CUSTOM_VINDGROUP_TECNICOS"=>["ID_TECNICO" => "ID"]],
				["ID_TECNICO", "NOMBRE"],
				["FECHA"=>$fecha,"ID_PROYECTO"=>$id_proyecto,"DISPONIBLE"=>0,"ARCHIVADO"=>0]
			);	
        $tecnicos = count($get_tecnicos_in_days);
        
        $response["data"] = $tecnicos;
        $response["tecnicos"] = $get_tecnicos_in_days;
        print_r(json_encode($response));
    }, $entidad."get_vindgroup_tecnicos_actividades_dia");
    
// ============== GET ID CLIENTE OR ENCARGADO ==============
    $router->map('GET',"$entidad/get_id_cliente_or_encargado/", function(){        
        global $database;
        if($database->has("TBL_CUSTOM_VINDGROUP_ENCARGADOS", ["EMAIL" => $_REQUEST["correo"]])){
            $id_cliente_or_encargado = $database->get("TBL_CUSTOM_VINDGROUP_ENCARGADOS","ID",["TBL_CUSTOM_VINDGROUP_ENCARGADOS.EMAIL" => $_REQUEST["correo"]]); 
            $response["ID"] = $id_cliente_or_encargado;
            $response["ENCARGADO"] = true;        
        }
        else if($database->has("TBL_CUSTOM_VINDGROUP_CLIENTES_USUARIOS", ["EMAIL" => $_REQUEST["correo"]])){
            $id_cliente_or_encargado = $database->get("TBL_CUSTOM_VINDGROUP_CLIENTES_USUARIOS","ID",["TBL_CUSTOM_VINDGROUP_CLIENTES_USUARIOS.EMAIL" => $_REQUEST["correo"]]); 
            $response["ID"] = $id_cliente_or_encargado; 
            $response["ENCARGADO"] = false;   
        }        
        print_r(json_encode($response));        
    }, $entidad."_get_id_cliente_or_encargado");
    
// =================== GET REPORTES VISTOS =================== 
        $router->map( 'GET', "$entidad/reportes_semanales_vistos_encargado/", function() {
                global $database;
                $reportes_vistos_encargado = $database->select("TBL_CUSTOM_VINDGROUP_USUARIOS_REPORTE",["FECHA"],["ID_ENCARGADO"=> $_REQUEST["id"], "ID_PROYECTO" => $_REQUEST["id_proyecto"]]);
                $response = $reportes_vistos_encargado;
                print_r(json_encode($response));
        }, $entidad."_reportes_semanales_vistos_encargado");

        $router->map( 'GET', "$entidad/reportes_semanales_vistos_cliente/", function() {
                global $database;
                $reportes_vistos_cliente = $database->select("TBL_CUSTOM_VINDGROUP_USUARIOS_REPORTE",["FECHA"],["ID_CLIENTE_USUARIO"=> $_REQUEST["id"], "ID_PROYECTO" => $_REQUEST["id_proyecto"]]);
                $response = $reportes_vistos_cliente;
                print_r(json_encode($response));
         }, $entidad."_reportes_semanales_vistos_clientes");

// ============================= POST REPORTE VISTO ====================================
$router->map( 'POST', "$entidad/reporte_semanal_visto_encargado/", function(){    
    global $database;
    $reporte_ya_visto = $database->insert("TBL_CUSTOM_VINDGROUP_USUARIOS_REPORTE",["ID_ENCARGADO"=>$_REQUEST["id"],"ID_PROYECTO"=>$_REQUEST["id_proyecto"],"FECHA"=>$_REQUEST["fecha"]]);
    if($database->error()[1]){
        $response = ["response" => "error", "message" => $database->error()[2]]; 
        $response["last"] = $database->last(); 
        print_r(json_encode($response));        
        die();
    }
    $response = ["response" => "success", "message" => "Dato(s) Actualizado(s)"];
    print_r(json_encode($response));
}, $entidad."_reporte_semanal_visto_encargado");

$router->map( 'POST', "$entidad/reporte_semanal_visto_cliente/", function(){
    global $database;
    $reporte_ya_visto = $database->insert("TBL_CUSTOM_VINDGROUP_USUARIOS_REPORTE",["ID_CLIENTE"=>$_REQUEST["id"],"ID_PROYECTO"=>$_REQUEST["id_proyecto"],"FECHA"=>$_REQUEST["fecha"]]);
    $response = ["response" => "success", "message" => "Dato(s) Actualizado(s)"];
    print_r(json_encode($response));
}, $entidad."_reporte_semanal_visto_cliente");

// ============== REPORTE SEMANAL VISTO O NO VISTO ===========
$router->map('GET',"$entidad/reporte_semanal_visto_no_visto/", function(){
    global $database;
    $reporte_visto = false;
    if($database->has("TBL_CUSTOM_VINDGROUP_USUARIOS_REPORTE",["ID_CLIENTE_USUARIO"=>$_REQUEST["id"],"ID_PROYECTO"=>$_REQUEST["id_proyecto"],"FECHA[<>]" => [$_REQUEST["fi"], $_REQUEST["ff"]]])){
        $reporte_visto = true;
    }
    else if ($database->has("TBL_CUSTOM_VINDGROUP_USUARIOS_REPORTE",["ID_ENCARGADO"=>$_REQUEST["id"],"ID_PROYECTO"=>$_REQUEST["id_proyecto"],"FECHA[<>]" => [$_REQUEST["fi"], $_REQUEST["ff"]]])){
        $reporte_visto = true;
    }
    $response["reporte_visto"] = $reporte_visto;
    print_r(json_encode($response));
}, $entidad."_reporte_semanal_visto_no_visto");

// ================ GET PROYECTOS BY TECNICO ORDER FECHA_CREACION =================
    $get_proyectos_by_tecnico = new GetDBOperation("TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS");
    $get_proyectos_by_tecnico->join = ["[><]TBL_CUSTOM_VINDGROUP_PROYECTOS" => ["ID_PROYECTO" => "ID"]];
    $get_proyectos_by_tecnico->columns = ["ID[Int]","NOMBRE(NOMBRE_PROYECTO)", "FECHA_INICIO", "FECHA_FIN", "ID_PROYECTO", "ID_TECNICO", "COMENTARIOS"];
    $get_proyectos_by_tecnico->where = ["TBL_CUSTOM_VINDGROUP_PROYECTOS.STATUS" => ["Activo", "Próximo a comenzar"], "ID_TECNICO" => $_REQUEST["usuario"], "ORDER" => ["FECHA_INICIO" => "DESC"]];
    $router->map('GET',"$entidad/proyectos_by_tecnico/", function() {
        global $get_proyectos_by_tecnico, $database, $INSTANCIA;
        if($database->has("TBL_CUSTOM_VINDGROUP_TECNICOS", ["ID" => $_REQUEST["usuario"], "ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => null])) {
            $response = ['response' => 'error', 'message' => 'Este usuario ya no existe'];
            print_r(json_encode($response));
            die();
        }
        $test =  $database->last();
        $response = $get_proyectos_by_tecnico->execute();
        $response['test'] = $test;
        print_r(json_encode($response));
    }, $entidad."_get_proyectos_by_tecnico");

// =================== GET PROYECTO BY ID =================== 
	$get_vindgroup_proyecto = new GetByDBOperation("TBL_CUSTOM_VINDGROUP_PROYECTOS");
	$get_vindgroup_proyecto->columns = ["ID[Int]", "NOMBRE"];
	$get_vindgroup_proyecto->where = ["ID" => $_REQUEST["proyecto"], "ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1];
	$router->map( 'GET', "$entidad/proyecto/", function() {
		global $get_vindgroup_proyecto;
		$response = $get_vindgroup_proyecto->execute();
		print_r(json_encode($response));
	}, $entidad."_get_vindgroup_proyecto");
    
// =================== GET ALL ACTIVIDADES BY PROYECTO-AEROGENERADOR =================== 
    $get_vindgroup_actividades_in_project_by_aerogenerador = new GetDBOperation("TBL_CUSTOM_VINDGROUP_ACTIVIDADES");
    $get_vindgroup_actividades_in_project_by_aerogenerador->columns = ["TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID[Int]","COMENTARIOS", "TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID_INSTANCIA", "ID_PROYECTO", "ACTIVIDAD", "FECHA", "HORA_INICIO", "HORA_FIN", "FINALIZADA_EN_TIEMPO", "HORA_INICIO_REAL", "HORA_FIN_REAL", "EVIDENCIA(REQUIERE_EVIDENCIA)[Int]", "ORDEN[Int]", "APROBADA_VND[Int]", "COMENTARIOS_PARA_TECNICO", "APROBADA_CLIENTE[Int]", "COMENTARIOS_DE_CLIENTE"];
    $router->map( 'GET', "$entidad/actividades_in_project_by_tecnico_aerogenerador/", function(){
        global $get_vindgroup_actividades_in_project_by_aerogenerador, $database, $INSTANCIA;
        $where = ["TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ACTIVO" => 1, "ID_PROYECTO" => $_REQUEST["proyecto"], "TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID_AEROGENERADOR" => $_REQUEST["aerogenerador"], "ORDER" => Medoo\Medoo::raw('-ORDEN DESC')];
        $aprobada_vnd = $_REQUEST['aprobada_vnd'];
        if($aprobada_vnd) {
            $where = array_merge($where, ["TBL_CUSTOM_VINDGROUP_ACTIVIDADES.APROBADA_VND" => 1]);
        }
        $get_vindgroup_actividades_in_project_by_aerogenerador->where = $where;
        $response = $get_vindgroup_actividades_in_project_by_aerogenerador->execute();
        if($response["response"] == "error") {
            print_r(json_encode($response));
            die();    
        }        
        $actividades = $response["data"];
        foreach ($actividades as $key => $actividad) {
            $actividades[$key]["EVIDENCIAS"] = $database->count("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_EVIDENCIAS", ["ID_INSTANCIA" => $INSTANCIA, "ID_ACTIVIDAD" => $actividad["ID"], "ARCHIVADO" => 0]);
        }
        $response["data"] = $actividades;
        print_r(json_encode($response));
    }, $entidad."_get_vindgroup_actividades_in_project_by_aerogenerador"); 

// =================== PATCH ACTIVIDADES BY ID =================== 
    $update_vindgroup_aerogenerador_actividad = new UpdateDBOperation("TBL_CUSTOM_VINDGROUP_ACTIVIDADES", ["APROBADA_CLIENTE", "COMENTARIOS_DE_CLIENTE"], "ID");
    $router->map( 'PATCH', "$entidad/aerogenerador/actividad/", function() {
        global $update_vindgroup_aerogenerador_actividad;
        $response = $update_vindgroup_aerogenerador_actividad->execute();
        print_r(json_encode($response));
    }, $entidad."_update_vindgroup_aerogenerador_actividad");

     /* // ===================UPDATE HORAS STAND BY PROYECTO ===================
	$router->map( 'POST', "$entidad/standbyProyecto/", function(){
		global $database, $INSTANCIA;
       // $id_tecnico= $_REQUEST["tecnico"];
		$response = ["response" => "success", "message" => "Dato(s) Actualizado(s)"];
        $json = file_get_contents("php://input"); 
        $actividad = json_decode($json);
       /*  $database->insert("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS", 
            [   
                //"FECHA" => $actividad->FECHA,
                "ID_PROYECTO" => $actividad->ID,
                "HORA_INICIO" => $actividad->HORA_INICIO,
                "HORA_FIN" => $actividad->HORA_FIN,
                "CONCEPTO" => $actividad->COMENTARIOS,
                "MOTIVO" => $actividad->MOTIVO,
                "FECHA" => date("Y-m-d"),
                //"ID_TECNICO" => $id_tecnico,
            ]
        ); 
        $database->update("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS", 
            [   
                //"FECHA" => $actividad->FECHA,
                "HORA_FIN" => $actividad->HORA_FIN,
                "CONCEPTO" => $actividad->COMENTARIOS,
                "MOTIVO" => $actividad->MOTIVO,
                //"ID_TECNICO" => $id_tecnico,
            ], 
            [ 
                "HORA_INICIO" => $actividad->HORA_INICIO,
                "ID_PROYECTO" => $actividad->ID_PROYECTO,
                "FECHA" => date("Y-m-d"),
            ]
        );
        
        if ($database->error()[1] > 0) {
			$response = ["response" => "error", "message" => "No se actualizaron registro(s)", "error" => $database->error()[2]];
		}
        $response["last"] = $actividad;	
		print_r(json_encode($response));
	}, $entidad."_insert_standby_Proyecto_edit"); */

// =================== GET ALL PREGUNTAS JOIN RESPUESTAS BY PROYECTO-TECNICO =================== 
    $get_vindgroup_preguntas_by_proyecto = new GetDBOperation("TBL_CUSTOM_VINDGROUP_PREGUNTAS");
    $get_vindgroup_preguntas_by_proyecto->columns = ["ID_PROYECTO[Int]", "TBL_CUSTOM_VINDGROUP_PREGUNTAS.ID(ID_PREGUNTA)[Int]", "TBL_CUSTOM_VINDGROUP_PREGUNTAS.PREGUNTA", "TBL_CUSTOM_VINDGROUP_PREGUNTAS.EVIDENCIA[Int]", "ORDEN[Int]"];
    $get_vindgroup_preguntas_by_proyecto->where = ["TBL_CUSTOM_VINDGROUP_PREGUNTAS.ID_INSTANCIA" => $INSTANCIA,"TBL_CUSTOM_VINDGROUP_PREGUNTAS.ID_PROYECTO" => $_REQUEST["proyecto"], "TBL_CUSTOM_VINDGROUP_PREGUNTAS.ACTIVO" => 1, "ORDER" => "ORDEN"];
    $router->map( 'GET', "$entidad/preguntas_by_proyecto_tecnico/", function(){
        global $get_vindgroup_preguntas_by_proyecto, $database, $INSTANCIA;
        $response = $get_vindgroup_preguntas_by_proyecto->execute();
        $preguntas = $response["response"] === "success" ? $response["data"] : [];
        foreach ($preguntas as $key => $p) {
            $respuesta = $database->get("TBL_CUSTOM_VINDGROUP_RESPUESTAS", ["ID(ID_RESPUESTA)[Int]", "RESPUESTA", "EVIDENCIA(EVIDENCIA_RESPUESTA)"], ["ID_INSTANCIA" => $INSTANCIA, "ID_PREGUNTA" => $p["ID_PREGUNTA"], "ID_TECNICO" => $_REQUEST["tecnico"]]);
            if($respuesta) {
                $preguntas[$key]["ID_RESPUESTA"] = $respuesta["ID_RESPUESTA"];
                $preguntas[$key]["RESPUESTA"] = $respuesta["RESPUESTA"];
                $preguntas[$key]["EVIDENCIA_RESPUESTA"] = $respuesta["EVIDENCIA_RESPUESTA"];
            }else {
                $preguntas[$key]["ID_RESPUESTA"] = null;
                $preguntas[$key]["RESPUESTA"] = '';
                $preguntas[$key]["EVIDENCIA_RESPUESTA"] = null;
            }
        }
        if (count($preguntas) > 0) $response["data"] = $preguntas;
        print_r(json_encode($response));
    }, $entidad."_get_vindgroup_preguntas_by_proyecto"); 


// ================ GET PROYECTO_AEROGENERADORES =================
    $get_proyectos_aerogeneradores = new GetDBOperation("TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES");
    $get_proyectos_aerogeneradores->columns = ["ID_PROYECTO[Int]","ID_AEROGENERADOR[Int]"];
    $get_proyectos_aerogeneradores->where = ["ID_PROYECTO" => [$_REQUEST["proyecto"]]];
    $router->map('GET',"$entidad/proyectos_aerogeneradores/", function() {
        global $get_proyectos_aerogeneradores;
        $response = $get_proyectos_aerogeneradores->execute();
        print_r(json_encode($response));
    }, $entidad."_get_proyectos_aerogeneradores");


// ================ GET AEROGENERADORES BY PROYECTO =================
    $get_aerogeneradores_by_proyecto = new GetDBOperation("TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES");
    $get_aerogeneradores_by_proyecto->join = ["[><]TBL_CUSTOM_VINDGROUP_AEROGENERADORES" => ["ID_AEROGENERADOR" => "ID"]];
    $get_aerogeneradores_by_proyecto->columns = ["TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES.ID_PROYECTO[Int]", "TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ID[Int]","TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ID_INSTANCIA[Int]","TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ID_PARQUE[Int]","NOMBRE", "FABRICANTE", "CONTRATISTA", "UBICACION", "USUARIOS_ELEVADOR[Int]", "NUMERO_SERIE", "ULTIMA_INSPECCION", "PROXIMA_INSPECCION"];
    $get_aerogeneradores_by_proyecto->where = ["TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES.ID_PROYECTO" => $_REQUEST["proyecto"], "TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ID_INSTANCIA" => $INSTANCIA];
    $router->map('GET',"$entidad/aerogeneradores_by_proyecto/", function() {
        global $get_aerogeneradores_by_proyecto;
        $response = $get_aerogeneradores_by_proyecto->execute();
        print_r(json_encode($response));
    }, $entidad."_get_aerogeneradores_by_proyecto");


// =================== GET ALL PARTES =================== 
    $get_vindgroup_partes = new GetDBOperation("TBL_CUSTOM_VINDGROUP_PARTES");
    $get_vindgroup_partes->columns = ["ID[Int]", "NOMBRE"];
    $get_vindgroup_partes->where = ["ID_INSTANCIA" => $INSTANCIA, "ORDER" => "NOMBRE"];
    $router->map( 'GET', "$entidad/partes/", function(){
        global $get_vindgroup_partes;
        $response = $get_vindgroup_partes->execute();
        print_r(json_encode($response));
    }, $entidad."_get_vindgroup_partes"); 


// =================== GET ALL DATA BY TECNICO ===========================================
    $router->map('GET', "$entidad/all_dataBy_tecnico/",function() {
        global $database, $INSTANCIA;
        $version = $_REQUEST["version"];
        if($version == null) $version = "Anterior a 1.0.16";
        $database->insert(
            "TBL_CUSTOM_VINDGROUP_VERSION",
            [
                "VERSION" => $version,
                "ID_TECNICO" => $_REQUEST["usuario"],
            ]
        );
        
        $response = ["response" => "success", "message" => "Dato(s) Obtenido(s)"];
        $id_tecnico = $_REQUEST['usuario'];
        $proyectos = $database -> select("TBL_CUSTOM_VINDGROUP_PROYECTOS", ["[><]TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS" => ["ID" => "ID_PROYECTO"],"[><]TBL_CUSTOM_VINDGROUP_PARQUES" => ["ID_PARQUE"=>"ID"],"[><]TBL_CUSTOM_VINDGROUP_SERVICIOS"=> ["ID_SERVICIO"=>"ID"]], ["TBL_CUSTOM_VINDGROUP_PROYECTOS.ID[Int]","TBL_CUSTOM_VINDGROUP_SERVICIOS.NOMBRE","TBL_CUSTOM_VINDGROUP_PROYECTOS.NOMBRE(NOMBRE_PROYECTO)","PARQUE","AEROGENERADORES[Int]","ID_PARQUE", "FECHA_INICIO", "FECHA_FIN", "ID_PROYECTO", "ID_TECNICO", "COMENTARIOS","SUPERVISOR_NOMBRE"], ["TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS.ID_TECNICO" => $id_tecnico,"TBL_CUSTOM_VINDGROUP_PROYECTOS.ACTIVO" => 1]);
        $partes = $database->select("TBL_CUSTOM_VINDGROUP_PARTES",["ID[Int]", "NOMBRE"],["ID_INSTANCIA" => $INSTANCIA, "ORDER" => "NOMBRE"]);
        $response["PARTES"]=$partes;
        $id_proyecto= array();
        $id_parque = array();
        $actividades_diarias = $database->select("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_DIARIAS","*",[ "ORDER"=> "ORDEN"]);
        foreach ($proyectos as $key => $value) {
            $proyectos[$key]["TLIDER"] = $database->get("TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS",["[><]TBL_CUSTOM_VINDGROUP_TECNICOS"=>["ID_TECNICO"=>"ID"]],"TBL_CUSTOM_VINDGROUP_TECNICOS.NOMBRE",["ID_PROYECTO"=>$value["ID_PROYECTO"]]);
            //var_dump($database->last());
            array_push($id_proyecto, $value['ID_PROYECTO']);
            array_push($id_parque, $value['ID_PARQUE']);
            $actividades_diarias_bitacora = $database->select("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_DIARIAS_BITACORA","*",["ID_PROYECTO"=>$value['ID_PROYECTO'],"FECHA"=> date("Y-m-d"), "ORDER"=> "ORDEN"]);
            if(count($actividades_diarias_bitacora)==0){
                foreach ($actividades_diarias as $key => $value2) {
                    $database->insert("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_DIARIAS_BITACORA", 
                    [   
                        "ID_INSTANCIA" => $INSTANCIA,
                        "FECHA" => date("Y-m-d"),
                        "ID_PROYECTO" => $value['ID_PROYECTO'],
                        "ACTIVIDAD" => $value2['ACTIVIDAD'],
                        "ORDEN" => $value2['ORDEN']
                    ]);
                // var_dump($database->last());
                }
            }
        } 
        $response["PROYECTOS_TECNICO"]=$proyectos;
        $actividades_diarias_bitacora = $database->select("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_DIARIAS_BITACORA",["ID[Int]","ID_INSTANCIA[Int]","ID_PROYECTO[Int]","ACTIVIDAD","FECHA","HORA_INICIO","HORA_FIN","COMENTARIOS","ORDEN[Int]","ID_TECNICO"],["ID_PROYECTO"=>$id_proyecto,"FECHA"=> date("Y-m-d"), "ORDER"=> "ORDEN"]);
        foreach ($actividades_diarias_bitacora as $key => $value) {
            if ($value["HORA_INICIO"] == null) {
            $actividades_diarias_bitacora[$key]['HORA_INICIO'] = "00:00";
            }
            if ($value["HORA_FIN"] == null) {
            $actividades_diarias_bitacora[$key]['HORA_FIN'] = "00:00";
            }
        }
        $response["ACTIVIDADES_DIARIAS_BITACORA"]=$actividades_diarias_bitacora;
        $proyectos_aerogeneradores = $database->select("TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES",["ID_PROYECTO[Int]","ID_AEROGENERADOR[Int]"],["ID_PROYECTO" => $id_proyecto]);
        $response["PROYECTO_AEROGENERADORES"]=$proyectos_aerogeneradores;
        $actividades_in_project_by_aerogenerador =$database->select("TBL_CUSTOM_VINDGROUP_ACTIVIDADES",["TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID[Int]", "TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID_INSTANCIA[Int]", "ID_PROYECTO[Int]","ID_AEROGENERADOR[Int]", "ACTIVIDAD", "FECHA", "HORA_INICIO", "HORA_FIN", "FINALIZADA_EN_TIEMPO", "HORA_INICIO_REAL", "HORA_FIN_REAL", "EVIDENCIA(REQUIERE_EVIDENCIA)[Int]", "ORDEN[Int]", "APROBADA_VND[Int]", "COMENTARIOS_PARA_TECNICO"],["TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ACTIVO" => 1, "ID_PROYECTO" => $id_proyecto, "ORDER" => Medoo\Medoo::raw('-ORDEN DESC')]);
        foreach ($actividades_in_project_by_aerogenerador as $key => $actividad) {
            $evidencias_subidas = $actividades_in_project_by_aerogenerador[$key]["EVIDENCIAS_SUBIDAS"] = $database->select("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_EVIDENCIAS", ["ID(ID_EVIDENCIA)[Int]","EVIDENCIA"], ["ID_INSTANCIA" => $INSTANCIA, "ID_ACTIVIDAD" => $actividad["ID"], "ARCHIVADO" => 0]);
            $actividades_in_project_by_aerogenerador[$key]["EVIDENCIAS"] = count($evidencias_subidas);
        }
        $response["ACTIVIDADES"]=$actividades_in_project_by_aerogenerador;
    
        $preguntas= $database->select("TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES",["TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.ID(ID_PREGUNTA_AEROGENERADOR)[Int]","ID_AEROGENERADOR[Int]","ID_PROYECTO[Int]","TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.PREGUNTA(PREGUNTA_AEROGENERADOR)", "TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.TIPO_PREGUNTA(TIPO_PREGUNTA_AEROGENERADOR)", "TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.EVIDENCIA(EVIDENCIA_AEROGENERADOR)[Int]", "APROBADA_VND[Int]", "COMENTARIOS_PARA_TECNICO", "ORDEN[Int]"],["TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.ID_INSTANCIA" => $INSTANCIA,"TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.ID_PROYECTO" => $id_proyecto,"ACTIVO" => 1, "ORDER" => "ORDEN"]);
        foreach ($preguntas as $key => $p) {
            $respuesta = $database->get("TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES", ["ID(ID_RESPUESTA_AEROGENERADOR)[Int]", "ID_PARTE[Int]", "RESPUESTA(RESPUESTA_AEROGENERADOR)", "COMENTARIOS(COMENTARIOS_AEROGENERADOR)","CORRECTIVOS"], ["ID_INSTANCIA" => $INSTANCIA, "ID_PREGUNTA" => $p["ID_PREGUNTA_AEROGENERADOR"]]);
            $preguntas[$key]["ID_PARTE"] = $respuesta["ID_PARTE"];
            $preguntas[$key]["COMENTARIOS_AEROGENERADOR"] = $respuesta["COMENTARIOS_AEROGENERADOR"];
            $preguntas[$key]["CORRECTIVOS_AEROGENERADOR"] = $respuesta["CORRECTIVOS"];
            $evidencias_subidas = $preguntas[$key]["EVIDENCIAS_SUBIDAS"] = $database->select("TBL_CUSTOM_VINDGROUP_RES_AEROGENERADORES_EVIDENCIAS", ["ID(ID_EVIDENCIA)[Int]","EVIDENCIA"], ["ID_INSTANCIA" => $INSTANCIA, "ID_RESPUESTA_AEROGENERADOR" => $respuesta["ID_RESPUESTA_AEROGENERADOR"], "ARCHIVADO" => 0 ]);
            $preguntas[$key]["EVIDENCIAS_CANTIDAD"] = count($evidencias_subidas);
            if($respuesta) {
                $preguntas[$key]["ID_RESPUESTA_AEROGENERADOR"] = $respuesta["ID_RESPUESTA_AEROGENERADOR"];
                $preguntas[$key]["RESPUESTA_AEROGENERADOR"] = $respuesta["RESPUESTA_AEROGENERADOR"];
            }else {
                $preguntas[$key]["ID_RESPUESTA_AEROGENERADOR"] = null;
                $preguntas[$key]["RESPUESTA_AEROGENERADOR"] = '';
            }
        }
        $response["PREGUNTAS_AEROGENERADORES"]=$preguntas;
        $proyecto = $database-> select("TBL_CUSTOM_VINDGROUP_PROYECTOS",["ID[Int]","NOMBRE(NOMBRE_PROYECTO)"],["ID" => $id_proyecto]);
        $response["PROYECTO"]=$proyecto;
        $aerogeneradores_by_proyecto = $database -> select("TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES", ["[><]TBL_CUSTOM_VINDGROUP_AEROGENERADORES" => ["ID_AEROGENERADOR" => "ID"]], ["TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES.ID_PROYECTO[Int]", "TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ID[Int]","TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ID_INSTANCIA[Int]","TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ID_PARQUE[Int]","@NOMBRE", "FABRICANTE", "CONTRATISTA", "UBICACION", "USUARIOS_ELEVADOR[Int]", "NUMERO_SERIE", "ULTIMA_INSPECCION", "PROXIMA_INSPECCION","DUMMY[Int]"],[
        "OR #Actually, this comment feature can be used on every AND and OR relativity condition" => [
            "AND #the first condition" => [
             "TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES.ID_PROYECTO" => $id_proyecto
            ],
            "AND #the second condition" => [
                "TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES.ID_PROYECTO[!]" => $id_proyecto,"ID_PARQUE" => $id_parque
            ]
            ]]);
        //var_dump($database->last());
        foreach ($aerogeneradores_by_proyecto as $key => $a) {
            $cadena = $a["NOMBRE"];
            $int = (int)filter_var($cadena, FILTER_SANITIZE_NUMBER_INT); 
            //var_dump($int);
            if($int != 0){
            $aerogeneradores_by_proyecto[$key]["NUMERO"] = strval($int);
            }else{
                $aerogeneradores_by_proyecto[$key]["NUMERO"] = $a["NOMBRE"];
            }
            
        }
        $response["AEROGENERADORES"]=$aerogeneradores_by_proyecto;
      /*   var_dump($database->last());
        var_dump($aerogeneradores_by_parque); */
        //$response["AEROGENERADORES"]=array_merge($aerogeneradores_by_parque,$aerogeneradores_by_proyecto);
        $preguntas_by_proyecto = $database->select("TBL_CUSTOM_VINDGROUP_PREGUNTAS",["ID_PROYECTO[Int]", "TBL_CUSTOM_VINDGROUP_PREGUNTAS.ID(ID_PREGUNTA)[Int]", "TBL_CUSTOM_VINDGROUP_PREGUNTAS.PREGUNTA", "TBL_CUSTOM_VINDGROUP_PREGUNTAS.EVIDENCIA[Int]", "ORDEN[Int]"],["TBL_CUSTOM_VINDGROUP_PREGUNTAS.ID_INSTANCIA" => $INSTANCIA,"TBL_CUSTOM_VINDGROUP_PREGUNTAS.ID_PROYECTO" => $id_proyecto, "TBL_CUSTOM_VINDGROUP_PREGUNTAS.ACTIVO" => 1, "ORDER" => "ORDEN"]);
        foreach ($preguntas_by_proyecto as $key => $p) {
            $respuesta = $database->get("TBL_CUSTOM_VINDGROUP_RESPUESTAS", ["ID(ID_RESPUESTA)[Int]", "RESPUESTA", "EVIDENCIA(EVIDENCIA_RESPUESTA)"], ["ID_INSTANCIA" => $INSTANCIA, "ID_PREGUNTA" => $p["ID_PREGUNTA"], "ID_TECNICO" =>$id_tecnico]);
            if($respuesta) {
                $preguntas_by_proyecto[$key]["ID_RESPUESTA"] = $respuesta["ID_RESPUESTA"];
                $preguntas_by_proyecto[$key]["RESPUESTA"] = $respuesta["RESPUESTA"];
                $preguntas_by_proyecto[$key]["EVIDENCIA_RESPUESTA"] = $respuesta["EVIDENCIA_RESPUESTA"];
            }else {
                $preguntas_by_proyecto[$key]["ID_RESPUESTA"] = null;
                $preguntas_by_proyecto[$key]["RESPUESTA"] = '';
                $preguntas_by_proyecto[$key]["EVIDENCIA_RESPUESTA"] = null;
            }
        }
        $response["PREGUNTAS_TECNICO"]=$preguntas_by_proyecto;
        $horas = $database->select("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS",["ID[Int]","ID_ACTIVIDAD[Int]","HORA_INICIO","HORA_FIN","CONCEPTO"], ["ID_ACTVIDAD[!]" => NULL]);
        $response["HORAS"]=$horas;
        // FECHA HOY

        $horas_proyecto = $database->select("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS",["ID[Int]","ID_PROYECTO[Int]","HORA_INICIO","HORA_FIN","CONCEPTO"], ["ID_PROYECTO" => $id_proyecto , "FECHA" => date("Y-m-d")]);
        $response["HORAS_PROYECTO"]=$horas_proyecto;
        //var_dump($horas_proyecto);
       // var_dump($database->last());
        print_r(json_encode($response));
    }, $entidad."_get_all_dataBy_tecnico");


// =================== GET ALL CHECKLIST BY WTG =================== 
    $router->map( 'GET', "$entidad/checklist_wtg/", function(){

        global $database, $INSTANCIA;

        $response = [];
        $data = [];

        $columns = ["TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES.ID (ID_RES)", "TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.PREGUNTA", "TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES.RESPUESTA", "TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES.COMENTARIOS", "TBL_CUSTOM_VINDGROUP_PARTES.NOMBRE (PARTE)", "TBL_CUSTOM_VINDGROUP_PARTES.ID (ID_PARTE)",
        "TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.ID(ID_PRE)[Int]","TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.APROBADA_VND[Int]", "TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.COMENTARIOS_PARA_TECNICO", "TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.APROBADA_CLIENTE[Int]", "TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.COMENTARIOS_DE_CLIENTE"
        ];
        $join = ["[>]TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES" => ["ID" => "ID_PREGUNTA"], "[>]TBL_CUSTOM_VINDGROUP_PARTES" => ["TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES.ID_PARTE" => "ID"]];
        $where = ["TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.ACTIVO" => 1, "TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.ARCHIVADO" => 0, "ID_AEROGENERADOR" => $_REQUEST["wtg"], "ORDER" => "ORDEN"];	
        // FILTROS
        $aprobada_vnd = $_REQUEST['aprobada_vnd'];
        if($aprobada_vnd) {
            $where = array_merge($where, ["TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.APROBADA_VND" => 1]);
        }
        $checklist = $database->select("TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES", $join, $columns, $where);
        foreach ($checklist as $key => $value) {
            $evidencias = $database->select("TBL_CUSTOM_VINDGROUP_RES_AEROGENERADORES_EVIDENCIAS", ["EVIDENCIA"], ["ID_RESPUESTA_AEROGENERADOR"=>$value["ID_RES"]]);
            $checklist[$key]["EVIDENCIAS"] = $evidencias;
        }

        $response["response"] = "success";
        $response["data"] = $checklist;
        print_r(json_encode($response));
    }, $entidad."_get_vindgroup_checklist_wtg");


// =================== PATCH PREGUNTA BY ID =================== 
        $update_vindgroup_aerogenerador_pregunta = new UpdateDBOperation("TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES", ["APROBADA_CLIENTE", "COMENTARIOS_DE_CLIENTE"], "ID");
        $router->map( 'PATCH', "$entidad/aerogenerador/pregunta/", function() {
            global $update_vindgroup_aerogenerador_pregunta;
            $response = $update_vindgroup_aerogenerador_pregunta->execute();
            print_r(json_encode($response));
        }, $entidad."_update_vindgroup_aerogenerador_pregunta");

// =================== GET ALL PROYECTOS =================== 
    $router->map( 'GET', "$entidad/proyectos/", function(){

        global $database, $INSTANCIA,$progresoa,$progresoc,$progresototalproyecto;

        $response = [];
        $data = [];
        $correo= $_REQUEST["correo"];
        $buscador = $_REQUEST["buscador"];
        $where_cat = [];

        $comprobar_email = $database->get(
            "TBL_CUSTOM_VINDGROUP_CLIENTES_USUARIOS", // FROM 
            ["ID_CLIENTE"], // SELECT
            ["EMAIL"=>$correo,"ID_INSTANCIA"=>$INSTANCIA] //WHERE
        );
        if($comprobar_email){
        if($buscador == ""){
            $where = ["TBL_CUSTOM_VINDGROUP_PROYECTOS.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_VINDGROUP_PROYECTOS.ACTIVO" => 1,"ID_CLIENTE"=>$comprobar_email];
        }else{
            $where = ["TBL_CUSTOM_VINDGROUP_PROYECTOS.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_VINDGROUP_PROYECTOS.ACTIVO" => 1,"ID_CLIENTE"=>$comprobar_email, "OR" => ["TBL_CUSTOM_VINDGROUP_PROYECTOS.NOMBRE[~]"=>$buscador, "TBL_CUSTOM_VINDGROUP_SERVICIOS.NOMBRE[~]"=>$buscador]];
        }
        $where = array_merge($where, $where_cat);
        $join = ["[><]TBL_CUSTOM_VINDGROUP_CLIENTES" => ["ID_CLIENTE" => "ID"], "[><]TBL_CUSTOM_VINDGROUP_PARQUES" => ["ID_PARQUE" => "ID"], "[><]TBL_CUSTOM_VINDGROUP_SERVICIOS" => ["ID_SERVICIO" => "ID"]];
        $columns = ["TBL_CUSTOM_VINDGROUP_PROYECTOS.ID", "ID_USUARIO_PUBLICO","TBL_CUSTOM_VINDGROUP_PROYECTOS.CODIGO", "TBL_CUSTOM_VINDGROUP_PROYECTOS.NOMBRE", "TBL_CUSTOM_VINDGROUP_CLIENTES.NOMBRE_CONTACTO (CLIENTE)", "ID_CLIENTE", "TBL_CUSTOM_VINDGROUP_PARQUES.PARQUE", "ID_PARQUE", "TBL_CUSTOM_VINDGROUP_SERVICIOS.NOMBRE (SERVICIO)", "ID_SERVICIO", "CATEGORIA", "TBL_CUSTOM_VINDGROUP_PROYECTOS.FECHA_CREACION", "FECHA_INICIO", "FECHA_FIN", "WTGS", "TBL_CUSTOM_VINDGROUP_PROYECTOS.STATUS", "ENCARGADO_NOMBRE", "ENCARGADO_TELEFONO", "ENCARGADO_CORREO", "ENCARGADO_PUESTO", "ETAPA"];
        $proyectos = $database->select("TBL_CUSTOM_VINDGROUP_PROYECTOS", $join, $columns, $where);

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
            $wtg_actuales = $database->query("SELECT COUNT(TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ID) as cantidad FROM TBL_CUSTOM_VINDGROUP_AEROGENERADORES INNER JOIN TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES ON TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ID = TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES.ID_AEROGENERADOR INNER JOIN TBL_CUSTOM_VINDGROUP_PROYECTOS ON TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES.ID_PROYECTO = TBL_CUSTOM_VINDGROUP_PROYECTOS.ID 
            WHERE TBL_CUSTOM_VINDGROUP_PROYECTOS.ID = ".$value['ID']." AND TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ID_INSTANCIA = 47 AND TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ACTIVO = 1 
            AND TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ID IN (SELECT DISTINCT ID_AEROGENERADOR FROM TBL_CUSTOM_VINDGROUP_ACTIVIDADES WHERE ID_PROYECTO = ".$value['ID']." AND FECHA IS NOT NULL AND ACTIVO = 1 AND ARCHIVADO = 0);")->fetchAll(\PDO::FETCH_ASSOC);

            $aeros_trabajados = intval($wtg_actuales[0]["cantidad"]);
            $aeros_total = intval($value["WTGS"]);
            $avance = ($aeros_trabajados * 100) / $aeros_total;
            $proyectos[$key]["PROGRESO"] = $avance;
        }    
        }else{

        if($buscador == ""){
            $where = ["TBL_CUSTOM_VINDGROUP_PROYECTOS.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_VINDGROUP_PROYECTOS.ACTIVO" => 1,"ENCARGADO_CORREO"=>$correo];
        }else{
            $where = ["TBL_CUSTOM_VINDGROUP_PROYECTOS.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_VINDGROUP_PROYECTOS.ACTIVO" => 1,"ENCARGADO_CORREO"=>$correo, "OR" => ["TBL_CUSTOM_VINDGROUP_PROYECTOS.NOMBRE[~]"=>$buscador, "TBL_CUSTOM_VINDGROUP_SERVICIOS.NOMBRE[~]"=>$buscador]];
        }
        $where = array_merge($where, $where_cat);
        $join = ["[><]TBL_CUSTOM_VINDGROUP_CLIENTES" => ["ID_CLIENTE" => "ID"], "[><]TBL_CUSTOM_VINDGROUP_PARQUES" => ["ID_PARQUE" => "ID"], "[><]TBL_CUSTOM_VINDGROUP_SERVICIOS" => ["ID_SERVICIO" => "ID"]];
        $columns = ["TBL_CUSTOM_VINDGROUP_PROYECTOS.ID", "ID_USUARIO_PUBLICO","TBL_CUSTOM_VINDGROUP_PROYECTOS.CODIGO", "TBL_CUSTOM_VINDGROUP_PROYECTOS.NOMBRE", "TBL_CUSTOM_VINDGROUP_CLIENTES.NOMBRE_CONTACTO (CLIENTE)", "ID_CLIENTE", "TBL_CUSTOM_VINDGROUP_PARQUES.PARQUE", "ID_PARQUE", "TBL_CUSTOM_VINDGROUP_SERVICIOS.NOMBRE (SERVICIO)", "ID_SERVICIO", "CATEGORIA", "TBL_CUSTOM_VINDGROUP_PROYECTOS.FECHA_CREACION", "FECHA_INICIO", "FECHA_FIN", "WTGS", "TBL_CUSTOM_VINDGROUP_PROYECTOS.STATUS", "ENCARGADO_NOMBRE", "ENCARGADO_TELEFONO", "ENCARGADO_CORREO", "ENCARGADO_PUESTO", "ETAPA"];
        $proyectos = $database->select("TBL_CUSTOM_VINDGROUP_PROYECTOS", $join, $columns, $where);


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
            $wtg_actuales = $database->query("SELECT COUNT(TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ID) as cantidad FROM TBL_CUSTOM_VINDGROUP_AEROGENERADORES INNER JOIN TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES ON TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ID = TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES.ID_AEROGENERADOR INNER JOIN TBL_CUSTOM_VINDGROUP_PROYECTOS ON TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES.ID_PROYECTO = TBL_CUSTOM_VINDGROUP_PROYECTOS.ID 
			WHERE TBL_CUSTOM_VINDGROUP_PROYECTOS.ID = ".$value['ID']." AND TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ID_INSTANCIA = 47 AND TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ACTIVO = 1 
			AND TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ID IN (SELECT DISTINCT ID_AEROGENERADOR FROM TBL_CUSTOM_VINDGROUP_ACTIVIDADES WHERE ID_PROYECTO = ".$value['ID']." AND FECHA IS NOT NULL AND ACTIVO = 1 AND ARCHIVADO = 0);")->fetchAll(\PDO::FETCH_ASSOC);

            $aeros_trabajados = intval($wtg_actuales[0]["cantidad"]);
            $aeros_total = intval($value["WTGS"]);
            $avance = ($aeros_trabajados * 100) / $aeros_total;
            $proyectos[$key]["PROGRESO"] = $avance;
        }        
        }
        $response["response"] = "success";
        $response["data"] = $proyectos;


        print_r(json_encode($response));

    }, $entidad."_get_vindgroup_proyectos");


// =================== GET DIAS PROYECTOS ==================================
    $router->map('GET', "$entidad/get/dias/firma/proyectos/", function(){
        global $database, $INSTANCIA;
        $response = [];
        $proyecto = $_REQUEST['id_proy'];
        $fechas = $database->select("TBL_CUSTOM_VINDGROUP_ACTIVIDADES",["FECHA"=>Medoo\Medoo::raw('DISTINCT FECHA')],["ID_PROYECTO" => $proyecto, "FECHA[!]" => NULL,"ORDER" => "FECHA"]);
        $fechasNoTr = $database->select("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS",["FECHA"=>Medoo\Medoo::raw('DISTINCT FECHA')],["ID_PROYECTO" => $proyecto, "FECHA[!]" => NULL,"ORDER" => "FECHA"]);
        $fechas = array_merge($fechas, $fechasNoTr);
        $fechasBitacora = $database->select("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_DIARIAS_BITACORA",["FECHA"=>Medoo\Medoo::raw('DISTINCT FECHA')],["ID_PROYECTO" => $proyecto, "FECHA[!]" => NULL, "HORA_INICIO[!]" => NULL, "HORA_FIN[!]" => NULL,"ORDER" => "FECHA"]);
        $fechas = array_merge($fechas, $fechasBitacora);
        $fechaArr = [];
        //Quitar elementos duplicados y ordenar por fecha
        foreach($fechas as $key){
            array_push($fechaArr, $key["FECHA"]);
        }
        $fechasUnique = array_unique($fechaArr);
        sort($fechasUnique);
        //Regresar a formato $i["FECHA"]
        $fechasOrd = [];
        foreach($fechasUnique as $key1 => $fecha){
            $fechasOrd[$key1] = array("FECHA" => $fecha);
        }
        //$response["last"] = $database->last();
        $response["response"] = "success";
        $response["data"] = $fechasOrd;

        print_r(json_encode($response));
    }, $entidad."get_dias_firma_proyectos");


// =================== GET AEROGENERADORES POR PROYECTO FILTRO BUSQUEDA ===========
    $router->map('GET',"$entidad/aerogeneradores_by_proyecto_filtro/", function() {
        global $get_aerogeneradores_by_proyecto_filtro, $database, $INSTANCIA;
        $where = ["TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES.ID_PROYECTO" => $_REQUEST["proyecto"], "TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ID_INSTANCIA" => $INSTANCIA];
        if($_REQUEST["filtro"] == 1){
            $where_filtro = ["TBL_CUSTOM_VINDGROUP_ACTIVIDADES.FECHA" => $_REQUEST["fecha"], "TBL_CUSTOM_VINDGROUP_ACTIVIDADES.FECHA[<>]" => [$_REQUEST["fechaI"], $_REQUEST["fechaF"]]];
            $where = array_merge($where, $where_filtro);
        }else if($_REQUEST["filtro"] == 2){
            $where_filtro = ["TBL_CUSTOM_VINDGROUP_ACTIVIDADES.FECHA[<>]" => [$_REQUEST["fechaI"], $_REQUEST["fechaF"]]];
            $where = array_merge($where, $where_filtro);
        }else if($_REQUEST["filtro"] == 3){
            $where_filtro = ["TBL_CUSTOM_VINDGROUP_ACTIVIDADES.FECHA" => $_REQUEST["fecha"]];
            $where = array_merge($where, $where_filtro);
        }
        $response = array_unique($database->select("TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES",["[><]TBL_CUSTOM_VINDGROUP_AEROGENERADORES" => ["ID_AEROGENERADOR" => "ID"], "[><]TBL_CUSTOM_VINDGROUP_ACTIVIDADES" => ["ID_AEROGENERADOR" => "ID_AEROGENERADOR"]],["TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES.ID_PROYECTO[Int]", "TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ID[Int]","TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ID_INSTANCIA[Int]","TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ID_PARQUE[Int]","NOMBRE", "FABRICANTE", "CONTRATISTA", "UBICACION", "USUARIOS_ELEVADOR[Int]", "NUMERO_SERIE", "ULTIMA_INSPECCION", "PROXIMA_INSPECCION"],$where));
        print_r(json_encode($response));
    }, $entidad."_get_aerogeneradores_by_proyecto_filtro");


// =================== GET PROYECTO BY ID PARA REPORTE =================== 
    $get_vindgroup_proyecto_p_reporte = new GetDBOperation("TBL_CUSTOM_VINDGROUP_PROYECTOS");
    $get_vindgroup_proyecto_p_reporte->columns = ["TBL_CUSTOM_VINDGROUP_PROYECTOS.ID", "TBL_CUSTOM_VINDGROUP_PROYECTOS.NOMBRE", "TBL_CUSTOM_VINDGROUP_PROYECTOS.CODIGO", "TBL_CUSTOM_VINDGROUP_CLIENTES.NOMBRE_CONTACTO (CLIENTE)", "ID_CLIENTE", "TBL_CUSTOM_VINDGROUP_PARQUES.PARQUE", "ID_PARQUE", "TBL_CUSTOM_VINDGROUP_SERVICIOS.NOMBRE (SERVICIO)", "ID_SERVICIO", "TBL_CUSTOM_VINDGROUP_SERVICIOS.ACRONIMO (ACROM_SERVICIO)", "TBL_CUSTOM_VINDGROUP_PARQUES.ACRONIMO (ACROM_PARQUE)", "FECHA_INICIO", "FECHA_FIN", "WTGS", "TBL_CUSTOM_VINDGROUP_PROYECTOS.STATUS", "ENCARGADO_NOMBRE", "ENCARGADO_TELEFONO", "ENCARGADO_CORREO", "ENCARGADO_PUESTO", "ETAPA", "CATEGORIA","TECNICO_NOMBRE","TECNICO_CORREO","TECNICO_TELEFONO","TBL_CUSTOM_VINDGROUP_PROYECTOS.FABRICANTE","CONTRATISTA","SUPERVISOR_NOMBRE","UBICACION"];
    $get_vindgroup_proyecto_p_reporte->join = ["[><]TBL_CUSTOM_VINDGROUP_CLIENTES" => ["ID_CLIENTE" => "ID"], "[><]TBL_CUSTOM_VINDGROUP_PARQUES" => ["ID_PARQUE" => "ID"], "[>]TBL_CUSTOM_VINDGROUP_SERVICIOS" => ["ID_SERVICIO" => "ID"]];
    $get_vindgroup_proyecto_p_reporte->where = ["TBL_CUSTOM_VINDGROUP_PROYECTOS.ID" => $_REQUEST["id"], "TBL_CUSTOM_VINDGROUP_PROYECTOS.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_VINDGROUP_PROYECTOS.ACTIVO" => 1];
    $router->map( 'GET', "$entidad/proyecto/para/reporte/", function(){
        global $get_vindgroup_proyecto_p_reporte, $database;
        $response = $get_vindgroup_proyecto_p_reporte->execute();
        $n_tecnicos = $database->count("TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS", ["ID_PROYECTO" => $_REQUEST["id"], "ARCHIVADO" => 0]);
        $tsupervisor = $database->get("TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS",["[><]TBL_CUSTOM_VINDGROUP_TECNICOS"=> ["ID_TECNICO"=> "ID"]], "*", ["ID_PROYECTO" => $_REQUEST["id"], "TLIDER" => 1, "TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS.ARCHIVADO" => 0]);
        $tacreditado= $database->get("TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS",["[><]TBL_CUSTOM_VINDGROUP_TECNICOS"=> ["ID_TECNICO"=> "ID"]], "*", ["ID_PROYECTO" => $_REQUEST["id"], "TLIDER" => 1, "TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS.ARCHIVADO" => 0]);
        $tecnicos = $database->select("TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS",["[><]TBL_CUSTOM_VINDGROUP_TECNICOS"=> ["ID_TECNICO"=> "ID"]],"NOMBRE", ["ID_PROYECTO" => $_REQUEST["id"], "TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS.ARCHIVADO" => 0]);
        $tlider= $database->get("TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS",["[><]TBL_CUSTOM_VINDGROUP_TECNICOS"=> ["ID_TECNICO"=> "ID"]], "*", ["ID_PROYECTO" => $_REQUEST["id"], "TLIDER" => 1, "TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS.ARCHIVADO" => 0]);
        $response['TECNICOS_N'] = $tecnicos;
        $response['TECNICOS'] = $n_tecnicos;
        $response['SUPERVISOR'] = $tsupervisor;
        $response['ACREDITADO'] = $tacreditado;
        $response['LIDER'] = $tlider;
        print_r(json_encode($response));
    }, $entidad."_get_vindgroup_proyecto_para_reporte");


// =================== GET TECNICOS DE UN PROYECTO P REPORTE ===================
    $get_vindgroup_tecnicos_proyecto_reporte = new GetDBOperation("TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS");
    $get_vindgroup_tecnicos_proyecto_reporte->columns = ["TBL_CUSTOM_VINDGROUP_TECNICOS.ID","TBL_CUSTOM_VINDGROUP_TECNICOS.NOMBRE","TBL_CUSTOM_VINDGROUP_TECNICOS.PUESTO"];
    $get_vindgroup_tecnicos_proyecto_reporte->join = ["[><]TBL_CUSTOM_VINDGROUP_TECNICOS" => ["ID_TECNICO" => "ID"]];
    $get_vindgroup_tecnicos_proyecto_reporte->where = ["TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS.ID_PROYECTO" => $_REQUEST["id"],"TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS.TLIDER[!]" => 1, "TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS.SUPERVISOR[!]" => 1];
$router->map('GET', "$entidad/get/tecnicos/proyecto/reporte/", function(){
    global $get_vindgroup_tecnicos_proyecto_reporte, $database;
    $response = $get_vindgroup_tecnicos_proyecto_reporte->execute();
    print_r(json_encode($response));
}, $entidad."get_tecnicos_proyecto_reporte");


// =================== GET ACTIVIDADES BY PROYECTO P REPORTE =================== 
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


// ================= INSERTAR FIRMA DE REPORTE ===========A==================
$router->map('POST', "$entidad/insertar/firma/reporte/", function(){
    global $database, $INSTANCIA;
    $response = ["response" => "success", "message" => "Reporte firmado correctamente"];
    if($database->has("TBL_CUSTOM_VINDGROUP_REPORTES_CHECK", ["ID_INSTANCIA" => $INSTANCIA, "ID_PROYECTO" => $_REQUEST["proyecto"], "FECHA_INICIO" => $_REQUEST["fIni"], "FECHA_FIN" => $_REQUEST["fFin"]])){
        $response = ["response" => "warning", "message" => "Este reporte ya ha sido firmado"];
    }else{
        $database->insert("TBL_CUSTOM_VINDGROUP_REPORTES_CHECK",
        [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID_PROYECTO" => $_REQUEST["proyecto"],
            "FECHA_INICIO" => $_REQUEST["fIni"],
            "FECHA_FIN" => $_REQUEST["fFin"],
            "CHECK" => 1
        ]);
        if ($database->error()[2] > 0) {
            $response = ["response" => "error", "message" => "No se insertó la firma"];
            return false;
        }
    }
    print_r(json_encode($response));
}, $entidad."insertar_firma_reporte");


// ================ GET REPORTES ESTAN FIRMADOS =============================
$router->map('GET', "$entidad/get/reportes/firmados/", function(){
    global $database, $INSTANCIA;
    $response = [];
    $reportesF = $database->select("TBL_CUSTOM_VINDGROUP_REPORTES_CHECK", ["FECHA_INICIO", "FECHA_FIN","CHECK"], ["ID_INSTANCIA" => $INSTANCIA, "ID_PROYECTO" => $_REQUEST["proyecto"]]);
    $response["response"] = "success";
    $response["data"] = $reportesF;
    print_r(json_encode($response));
}, $entidad."get_reportes_firmados");


// =================== GET PROGRESO PROYECTO=================== 
    $get_vindgroup_project_progress = new GetDBOperation("TBL_CUSTOM_VINDGROUP_AEROGENERADORES");
    $get_vindgroup_project_progress->columns = ["TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ID"];
    $get_vindgroup_project_progress->join = ["[><]TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES" => ["ID" => "ID_AEROGENERADOR"], "[><]TBL_CUSTOM_VINDGROUP_PROYECTOS" => ["TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES.ID_PROYECTO" => "ID"]];
    $get_vindgroup_project_progress->where = ["TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ACTIVO" => 1, "ID_PROYECTO" => $_REQUEST["proyecto"], "DUMMY" => 0];
    $router->map( 'GET', "$entidad/proyecto/progreso/", function(){
        global $get_vindgroup_project_progress,$database,$INSTANCIA,$progresoa,$progresoc,$progresototalproyecto;
        $response = $get_vindgroup_project_progress->execute();
        $i=0;
        foreach ($response["data"] as $key => $value) {
            $valor123 = ($database->count("TBL_CUSTOM_VINDGROUP_ACTIVIDADES", ["AND" => ["ID_AEROGENERADOR" => $value["ID"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0, "ID_PROYECTO" => $_REQUEST["proyecto"] ,"FECHA[!]"=> NULL]]))*100/($database->count("TBL_CUSTOM_VINDGROUP_ACTIVIDADES", ["AND" => ["ID_AEROGENERADOR" => $value["ID"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0, "ID_PROYECTO" => $_REQUEST["proyecto"]]]));
            $progresoa = round(floatval($valor123), 2);
            $progresototalproyecto = $progresototalproyecto + $progresoa;
            $i++;
   
        }
        $progresototalproyecto = $progresototalproyecto/$i;
        $response = $progresototalproyecto;
        print_r(json_encode($response));
    }, $entidad."_get_vindgroup_project_progress_"); 


// =================== GET ALL TECNICOS===================
    $router->map( 'GET', "$entidad/tecnico/", function(){
        global $email, $mailjet, $mailjet_resources, $global_clevercloudpath, $database, $email_result,$INSTANCIA;
        $response = $database->select("TBL_CUSTOM_VINDGROUP_TECNICOS","EMAIL",["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1 , "EMAIL[!]" => NULL]);
        $usuarios = [];
        foreach ($response as $key => $value) {
            $validar = $database->has("TBL_WEBSITE_USUARIOS_PUBLICOS",["EMAIL" => $value]);
            /* var_dump($database->last()); */
            if($validar == true){
                $get_usuario_publico = new GetByDBOperation("TBL_WEBSITE_USUARIOS_PUBLICOS");
                $get_usuario_publico->columns = ["TBL_WEBSITE_USUARIOS_PUBLICOS.NOMBRE","TBL_WEBSITE_USUARIOS_PUBLICOS.EMAIL","USUARIO","LINK_TOKEN","EMAIL_INSTANCIA","ID_TEMPLATE_MAILJET","TITULO","TBL_WEBSITE_USUARIOS_PUBLICOS.ID"];
                $get_usuario_publico->join = ["[><]TBL_SUPERADMIN_INSTANCIAS" => ["ID_INSTANCIA" => "ID"] ];
                $get_usuario_publico->where = ["TBL_WEBSITE_USUARIOS_PUBLICOS.ID_INSTANCIA" => $INSTANCIA, "TBL_WEBSITE_USUARIOS_PUBLICOS.EMAIL" => $value];
               // var_dump($get_usuario_publico->execute());
                $response = $get_usuario_publico->execute();
                $usuario = $response["data"];
                $data_personalizable=$database->get("TBL_SUPERADMIN_INSTANCIA_CONFIG",["KEY","VALUE"],["ID_INSTANCIA"=>$INSTANCIA, "KEY"=>"MailjetPersonalizado"]);		
                    $e = $value;
                    $link=$usuario["LINK_TOKEN"];
                    $einstancia=$usuario["EMAIL_INSTANCIA"];
                    $template=(int)$usuario["ID_TEMPLATE_MAILJET"];
                    $titulo_instancia=$usuario["TITULO"];
                    $tipo="APP";
                    $asunto=''.$titulo_instancia." - Asigna contraseña";
                    $email_token= md5($e.microtime());
                    $r_update = $database->update("TBL_WEBSITE_USUARIOS_PUBLICOS", ["TOKEN" => $email_token],["EMAIL" => $e,"ID_INSTANCIA" => $INSTANCIA]);
                    $nombre=$database->select("TBL_WEBSITE_USUARIOS_PUBLICOS", "NOMBRE", ["EMAIL"=>$e]);
            
                    if (!$r_update->rowCount()) {
                        $response["response"]	=	"error";
                        $response["message"]	=	"Usuario no encontrado";
                        print_r(json_encode($response));
                        die();
                    }
                    $email_token=$email_token."&tipo=app";
                    $additional_variables = [
                        "name"=>$nombre[0],
                        "link"=>''.$link.'&t='.$email_token
                    ];
                    
                $body = [
                    'Messages' => [
                    [
                        'From' => [
                        'Email' =>''.$einstancia,
                        'Name' => ''.$titulo_instancia
                        ],
                        'To' => [
                        [
                            'Email' => $e,
                            'Name' => 'Usuario'
                        ]
                        ],
                        'TemplateID' => $template,
                        'TemplateLanguage'=> true,
                        'Subject' => $asunto,
                        'Variables' => $additional_variables
                        
                    ]
                    ]
                ];
                $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
               // var_dump(json_encode($email_result->getData()));


            }
        }
       

		$response["response"] = "success";
		$response["message"] = "Correo enviado";
		print_r(json_encode($response));
    }, $entidad."_get_all_tecnico_");


// ====================== GET NOMBRE DE USUARIO PARA SITIO ==========================
$router->map('GET', "$entidad/get_nombre/usuario/sitio_bienvenida/", function(){
    global $database, $INSTANCIA;
    $nombreUsuario = $database->select("TBL_WEBSITE_USUARIOS_PUBLICOS",["ID","NOMBRE","USUARIO","EMAIL","TELEFONO","IMAGEN"],["ID_INSTANCIA" => $INSTANCIA, "EMAIL" => $_REQUEST["email"]]);
    $response["response"] = "success";
    $response["data"] = $nombreUsuario;
    print_r(json_encode($response));
}, $entidad."get_nombre_usuario_sitio_bienvenida");


// ================== UPDATE INFORMACION USUARIO SITIO ============================
$router->map('PUT', "$entidad/update/informacion_usuario/sitio/", function(){
    global $database, $INSTANCIA;

    $json = file_get_contents("php://input"); 
    $usuarioData = json_decode($json);	
    $response = [];
    $response["response"] = "success";

    $database->update("TBL_CUSTOM_VINDGROUP_PROYECTOS",
        [
            "ID_INSTANCIA" => $INSTANCIA,
            "ENCARGADO_NOMBRE" => $usuarioData->NOMBRE,
            "ENCARGADO_TELEFONO" => $usuarioData->TELEFONO
        ],
        [
            "ENCARGADO_CORREO" => $usuarioData->CORREO
        ]
    );
    if($usuarioData->FOTO_CAMBIO == "true"){
        $database->update("TBL_WEBSITE_USUARIOS_PUBLICOS",
        [
            "ID_INSTANCIA" => $INSTANCIA,
            "NOMBRE" => $usuarioData->NOMBRE,
            "TELEFONO" => $usuarioData->TELEFONO,
            "USUARIO" => $usuarioData->USUARIO,
            "IMAGEN" => $usuarioData->IMAGEN
        ],
        [
            "EMAIL" => $usuarioData->CORREO
        ]
        );
    }else{
        $database->update("TBL_WEBSITE_USUARIOS_PUBLICOS",
        [
            "ID_INSTANCIA" => $INSTANCIA,
            "NOMBRE" => $usuarioData->NOMBRE,
            "TELEFONO" => $usuarioData->TELEFONO,
            "USUARIO" => $usuarioData->USUARIO
        ],
        [
            "EMAIL" => $usuarioData->CORREO
        ]
        );
    }
    if ($database->error()[1] > 0) {
        $response = ["response"=>"error", "message"=>"No se insertaron registro(s)", "error"=>$database->error()[2]];
    }
    print_r(json_encode($response));
}, $entidad."update_informacion_usuario_sitio");


// =============== GET TOTALES HORAS BY PROYECTO PARA CHART =======================
$router->map('GET', "$entidad/get/totales_horas/proyecto/", function(){
    $id_proyecto = $_REQUEST["proyecto"];
    global $database, $INSTANCIA;

    $horasActividades = $database->select("TBL_CUSTOM_VINDGROUP_ACTIVIDADES",["[><]TBL_CUSTOM_VINDGROUP_AEROGENERADORES" => ["ID_AEROGENERADOR" => "ID"]],["TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID","HORA_INICIO","HORA_FIN", "FECHA"],["ID_PROYECTO" => $id_proyecto, "TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID_INSTANCIA" => $INSTANCIA, "FECHA[!]" => NULL, "TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ACTIVO" => 1, "TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ARCHIVADO" => 0, "TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ACTIVO" => 1, "HORA_INICIO[!]" => "00:00:00"]);
    $horasActividadesBitacora = $database->select("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_DIARIAS_BITACORA",["ID","HORA_INICIO","HORA_FIN", "FECHA"],["ID_PROYECTO" => $id_proyecto,"HORA_INICIO[!]" => NULL, "HORA_INICIO[!]" => "00:00:00", "ACTIVO" => 1]);
    $horasNoTrabajadas = $database->select("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS",["ID", "HORA_INICIO", "HORA_FIN", "FECHA", "MOTIVO"],["ID_PROYECTO" => $id_proyecto,"HORA_INICIO[!]" => "00:00:00", "ARCHIVADO"=>0, "ACTIVO" => 1]);
    $horas = [];
    foreach ($horasActividades as $key => $horaAct) {
        $horas_stand_by = $database->select("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS",["ID", "HORA_INICIO", "HORA_FIN", "FECHA", "MOTIVO"],  ["ID_ACTIVIDAD" => $horaAct["ID"],"HORA_INICIO[!]" => "00:00:00", "ARCHIVADO"=>0]);
        $horas = array_merge($horas, $horas_stand_by);
    }

    $horasNoTrabajadas = array_merge($horasNoTrabajadas, $horas);

    $response["data"]["ACTIVIDADES_HORAS"] = $horasActividades;
    $response["data"]["ACTIVIDADES_BITACORA_HORAS"] = $horasActividadesBitacora;
    $response["data"]["HORAS_NO_TRABAJADAS"] = $horasNoTrabajadas;
    print_r(json_encode($response));
}, $entidad."get_totales_horas_proyecto");


// =================== GET PROYECTO cotizacion BY ID =================== 	
    $router->map( 'GET', "$entidad/proyecto-cotizador/", function(){
        global $INSTANCIA, $database;
        $cotizacion = $database->select("TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION",["[><]TBL_CUSTOM_VINDGROUP_CLIENTES" => ["ID_CLIENTE" => "ID"], "[><]TBL_CUSTOM_VINDGROUP_PARQUES" => ["ID_PARQUE" => "ID"], "[>]TBL_CUSTOM_VINDGROUP_SERVICIOS" => ["ID_SERVICIO" => "ID"]], ["TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.ID", "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.NOMBRE", "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.CODIGO", "TBL_CUSTOM_VINDGROUP_CLIENTES.NOMBRE_CONTACTO (CLIENTE)", "ID_CLIENTE", "TBL_CUSTOM_VINDGROUP_PARQUES.PARQUE", "ID_PARQUE", "TBL_CUSTOM_VINDGROUP_SERVICIOS.NOMBRE (SERVICIO)", "ID_SERVICIO", "TBL_CUSTOM_VINDGROUP_SERVICIOS.ACRONIMO (ACROM_SERVICIO)", "TBL_CUSTOM_VINDGROUP_PARQUES.ACRONIMO (ACROM_PARQUE)", "WTGS", "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.STATUS", "ENCARGADO_NOMBRE", "ENCARGADO_TELEFONO", "ENCARGADO_CORREO", "ENCARGADO_PUESTO", "CATEGORIA","TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.FECHA_INICIO","TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.FECHA_FIN", "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.COTIZACION_INVERSA", "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.EMPRESA", "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.FOTO_PORTADA", "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.TEXTO_NOMBRE_REDACTOR (NOMBRE_REDACTOR)", "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.TEXTO_PUESTO_REDACTOR (PUESTO_REDACTOR)"
    ], ["TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.ID" => $_REQUEST["id"], "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.ACTIVO" => 1]);
        $response = ["response" => "success", "message"=> "Datos obtenidos"];
        $response["data"] = $cotizacion;        
        print_r(json_encode($response));
    }, $entidad."_get_vindgroup_proyecto-cotizador");


// ================= GET INFORMACION DE PROYECTO COTIZACION =======================
	$router->map('GET', "$entidad/get/informacion/proyecto_cotizacion/", function(){
        $id = $_REQUEST["id"];
        global $database;
        $informacion = $database->select("TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION",["ID","CODIGO","NOMBRE","WTGS","COTIZACION","COSTO_WTG","COSTO_HORA","SUBTOTAL","NUM_TECNICOS","MARGEN","EMPRESA","CURRENCY","JORNADA_HORAS","DIAS_LABORALES","MOBDEMOB_INCLUIDO","COSTO_MOBDEMOB"],["ID" => $id, "ACTIVO" => 1]);
        $response = ["response" => "success", "data" => $informacion];

        print_r(json_encode($response));
    }, $entidad."get_informacion_proyecto_cotizacion");


// ================= GET INFORMACION DE PROYECTO COTIZACION  =============
    $router->map('GET', "$entidad/informacion/proyecto_cotizacion_by_cliente/", function(){
    global $database, $INSTANCIA;
    $cotizaciones = $database->select("TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION",
    [
        "[><]TBL_CUSTOM_VINDGROUP_CLIENTES" => ["ID_CLIENTE" => "ID"], 
        "[><]TBL_CUSTOM_VINDGROUP_PARQUES" => ["ID_PARQUE" => "ID"], 
        "[>]TBL_CUSTOM_VINDGROUP_SERVICIOS" => ["ID_SERVICIO" => "ID"], 
        "[>]TBL_CUSTOM_VINDGROUP_ENCARGADOS" => ["ID_ENCARGADO" => "ID"],
        "[>]TBL_CUSTOM_VINDGROUP_CLIENTES_USUARIOS" => ["ID_SOLICITANTE" => "ID"]
    ],
    [
        "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.ID", 
        "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.NOMBRE", 
        "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.CODIGO", 
        "TBL_CUSTOM_VINDGROUP_CLIENTES.NOMBRE_CONTACTO (CLIENTE)", 
        "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.ID_CLIENTE", 
        "TBL_CUSTOM_VINDGROUP_PARQUES.PARQUE", 
        "ID_PARQUE", "TBL_CUSTOM_VINDGROUP_SERVICIOS.NOMBRE (SERVICIO)", 
        "ID_SERVICIO", "TBL_CUSTOM_VINDGROUP_SERVICIOS.ACRONIMO (ACROM_SERVICIO)", 
        "TBL_CUSTOM_VINDGROUP_PARQUES.ACRONIMO (ACROM_PARQUE)", 
        "WTGS", "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.STATUS", 
        "TBL_CUSTOM_VINDGROUP_ENCARGADOS.NOMBRE (ENCARGADO_NOMBRE)", 
        "TBL_CUSTOM_VINDGROUP_ENCARGADOS.PUESTO (ENCARGADO_PUESTO)", 
        "TBL_CUSTOM_VINDGROUP_ENCARGADOS.TELEFONO (ENCARGADO_TELEFONO)", 
        "TBL_CUSTOM_VINDGROUP_ENCARGADOS.EMAIL (ENCARGADO_CORREO)", 
        "CATEGORIA","TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.FECHA_INICIO",
        "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.FECHA_FIN", 
        "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.COTIZACION_INVERSA", 
        "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.ID_PROYECTO",
        "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.FECHA_CREACION",
    ],
    [
        "TBL_CUSTOM_VINDGROUP_CLIENTES_USUARIOS.EMAIL" => $_REQUEST["correo"], "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.ID_INSTANCIA" => $INSTANCIA,"TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.STATUS_EMAIL[!]"=> 0, "OR" =>["TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.NOMBRE[~]"=>$_REQUEST["buscador"]]
    ]);
    // Agregar los comentarios a cada cotizacion
    foreach ($cotizaciones as $key => $cotizacion) {
        $comentarios = $database->select("TBL_CUSTOM_VINDGROUP_COTIZACION_COMENTARIOS", 
        [
            "COMENTARIO",
            "FECHA",
            "USUARIO"
        ], ["ID_COTIZACION" => $cotizacion["ID"], ORDER =>["FECHA" => "ASC"]]);
        $cotizaciones[$key]["COMENTARIOS"] = $comentarios;
    }

    $response["data"] = $cotizaciones;
    print_r(json_encode($response));
}, $entidad."informacion_proyecto_cotizacion_by_cliente");

// =================== UPDATE STATUS DE COTIZACION ===================
$router->map( 'PUT', "$entidad/cotizacion/update_status/", function(){
    global $database, $INSTANCIA, $subject, $email, $text, $mailjet, $mailjet_resources, $email_result;
    $response = ["response" => "success", "message" => "Dato(s) Actualizado(s)"];
    $database->update("TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION", ["STATUS" => $_REQUEST["status"]], [ "ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA]);
    if ($database->error()[1] > 0) {
        $response = ["response" => "error", "message" => "No se actualizaron registro(s)", "error" => $database->error()[2]];
    }	
    $cotizacion = $database->get("TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION", 
    [
        "[><]TBL_CUSTOM_VINDGROUP_EMPRESAS" => ["ID_EMPRESA" => "ID"],
        "[><]TBL_CUSTOM_VINDGROUP_SERVICIOS" => ["ID_SERVICIO" => "ID"],
        
    ],
    [
        "TBL_CUSTOM_VINDGROUP_EMPRESAS.NOMBRE (EMPRESA)",
        "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.NOMBRE",
        "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.CODIGO",
        "TBL_CUSTOM_VINDGROUP_SERVICIOS.NOMBRE (SERVICIO)",
        "TBL_CUSTOM_VINDGROUP_SERVICIOS.CATEGORIA",
        "TBL_CUSTOM_VINDGROUP_EMPRESAS.LOGO (LOGO)",
        "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.TEXTO_NOMBRE_REDACTOR",
        "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.NOMBRE_DEL_CONTACTO",
        "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.USUARIO_CREACION"
    ], 
    [
        "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.ID" => $_REQUEST["id"]
    ]);
    // obtener datos de usuario
    $usuario = $database->get("TBL_SUPERADMIN_USUARIOS", 
    [
        "ID",
        "NOMBRE",
        "EMAIL",
    ], 
    [
        "ID" => $cotizacion["USUARIO_CREACION"]
    ]);
    if ($_REQUEST["status"] == "Aprobada") {
        $subject = "Cotización aprobada";
        $mensajefin= "ha sido aprobada. Esta es una excelente noticia para nuestra empresa, ya que demuestra la confianza que nuestros clientes tienen en nuestros servicios.";
    } else {
        $subject = "Cotización rechazada";
        $mensajefin= "ha sido rechazada. Nos gustaría saber las razones por las que no se aceptó nuestra propuesta, para poder mejorar nuestros servicios y ofrecerles una mejor experiencia.";
    }
    // obtener template 
    $template = $database->get("TBL_SUPERADMIN_INSTANCIA_CONFIG", 
    [
        "VALUE"
    ], [
        "KEY" => "NotifCotizaStatus"
    ]);
    $additional_variables = [
        'nombre' => $usuario["NOMBRE"],
        'mensajeinicio' => "Nos complace informarles que la cotización que enviamos a ",
        'nombreSolicitante' => $cotizacion["NOMBRE_DEL_CONTACTO"],
        'motivo' => $cotizacion["NOMBRE"],
        'mensajefin' => $mensajefin,
    ];
    $body = [
				'Messages' => [
				[
					'From' => [
					'Email' =>'no-responder@clevercloudapp.com',
					'Name' => 'Grupo Salvacon'
					],
					'To' => [
					[
						'Email' => $usuario["EMAIL"],
						'Name' => 'Usuario'
					]
					],
					'TemplateID' => intval($template["VALUE"]),
					'TemplateLanguage'=> true,
					'Subject' => $subject,
					'CustomID' => "AppGettingStartedTest",
					'Variables' => $additional_variables,
					//'TextPart' => 'Buen día se envían las cotizaciones del proyecto',
					//'HTMLPart' => '<a>Fecha límite: $fecha_limite</a><br/><a>$mensaje</a>'	        
				]
				]
			];		
			$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
    $response["data"] = $text;
    print_r(json_encode($email_result->getData()));
    //print_r(json_encode($response));
}, $entidad."_update_cotizacion_status");

// ================ INSERT COMENTARIO =================
$router->map('POST',"$entidad/cotizacion/comentario/", function() {
    global $database, $usuario, $INSTANCIA;
    $json = file_get_contents('php://input');
	$obj = json_decode($json);
    $database->insert("TBL_CUSTOM_VINDGROUP_COTIZACION_COMENTARIOS", [
        "ID_COTIZACION" => $obj->ID_COTIZACION,
        "COMENTARIO" => $obj->COMENTARIO,
        "USUARIO" => $obj->USUARIO,
        
    ]);
    $response = ["response" => "success", "message" => "Dato(s) Insertado(s)"];
    print_r(json_encode($response));
}, $entidad."_insert_comentario");

// =================== GET ALL COTIZACIONES =================== 
	$router->map( 'GET', "$entidad/obtener_total/", function(){
		global $database,$INSTANCIA;
		$where = ["TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.ACTIVO" => 1, "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.ID" => $_REQUEST["id"]];
		$join = ["[><]TBL_CUSTOM_VINDGROUP_CLIENTES" => ["ID_CLIENTE" => "ID"], "[><]TBL_CUSTOM_VINDGROUP_PARQUES" => ["ID_PARQUE" => "ID"], "[>]TBL_CUSTOM_VINDGROUP_SERVICIOS" => ["ID_SERVICIO" => "ID"]];
		$columns = ["COSTO_WTGS[Int]","TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.ID", "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.CODIGO", "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.NOMBRE", "TBL_CUSTOM_VINDGROUP_CLIENTES.NOMBRE_CONTACTO (CLIENTE)", "ID_CLIENTE", "TBL_CUSTOM_VINDGROUP_PARQUES.PARQUE", "ID_PARQUE", "TBL_CUSTOM_VINDGROUP_SERVICIOS.NOMBRE (SERVICIO)", "ID_SERVICIO", "CATEGORIA", "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.FECHA_CREACION", "WTGS", "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.STATUS", "ENCARGADO_NOMBRE", "ENCARGADO_TELEFONO", "ENCARGADO_CORREO", "ENCARGADO_PUESTO", "SUBTOTAL"];
		$proyectos = $database->select("TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION", $join, $columns, $where);
		//var_dump($database->last());
		foreach ($proyectos as $key => $value) {
			$costo = $database -> sum ("TBL_CUSTOM_VINDGROUP_COSTOS_PARTICULARES", "COSTO", ["ID_PROYECTO_COTIZACION" => $value["ID"], "ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1]);
			// SUMAR A COSTO DE PROYECTO
			//$proyectos[$key]["COSTO_WTGS"] = $proyectos[$key]["COSTO_WTGS"] + $costo * $value["WTGS"];
			$proyectos[$key]["COSTO_WTGS"] = $proyectos[$key]["SUBTOTAL"] + $costo;
		}
		$response = ["response"=>"success", "data"=>$proyectos];
		print_r(json_encode($response));
	}, $entidad."_get_vindgroup_total");


// =================== GET ALL COTIZACIONES =================== 
    $get_vindgrop_cotizador = new GetDBOperation("TBL_CUSTOM_VINDGROUP_COSTOS_PARTICULARES");
    $get_vindgrop_cotizador->columns = "*";
    $get_vindgrop_cotizador->where = ["ID_PROYECTO_COTIZACION" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1];
    $router->map( 'GET', "$entidad/obtener_cotizaciones/", function(){
        global $get_vindgrop_cotizador, $database;
        $response = $get_vindgrop_cotizador->execute();
        print_r(json_encode($response));
    }, $entidad."_get_vindgroup_cotizador");

    // =================== RELACIONAR EMPRESA CON SU ID (COTIZACION)=========================
	$router->map("GET","$entidad/relacionar_empresa_id/",function(){
		global $database;
		$response = ["response" => "success"];
		$proyectosCotizacion = $database->select("TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION",["ID","EMPRESA"]);
		foreach($proyectosCotizacion as $key => $cotizacion){
			if($cotizacion["EMPRESA"]==NULL){
				$database->update("TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION",
				[
					"ID_EMPRESA" => 1
				],
				[
					"ID" => $cotizacion["ID"]
				]);
				if ($database->error()[1] > 0) {
					$response = ["response"=>"error", "message"=>"No se actualizaron registro(s)", "error"=>$database->error()[2]];
				}
			}else
			{
				$idEmpresa = $database->get("TBL_CUSTOM_VINDGROUP_EMPRESAS",["ID"],["NOMBRE" => $cotizacion["EMPRESA"]]);
					$database->update("TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION",
					[
						"ID_EMPRESA" => $idEmpresa["ID"]
					],
					[
						"ID" => $cotizacion["ID"]
					]);
					if ($database->error()[1] > 0) {
						$response = ["response"=>"error", "message"=>"No se actualizaron registro(s)", "error"=>$database->error()[2]];
					}
					if($cotizacion["EMPRESA"]=="Salvación"){
						$database->update("TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION",
						[
							"ID_EMPRESA" => 4, 
							"EMPRESA" => "Salvacon"
						],
						[
							"ID" => $cotizacion["ID"]
						]);
						if ($database->error()[1] > 0) {
							$response = ["response"=>"error", "message"=>"No se actualizaron registro(s)", "error"=>$database->error()[2]];
						}
					}
			}
			
		}
		print_r(json_encode($response));
	},$entidad."relacionar_empresa_id_");

// =================== OBTENER IMAGEN EMPRESA =========================
	$router->map("GET","$entidad/obtener_imagen_empresa/",function(){
		global $database;
		$response = ["response" => "success"];
		$imagen = $database -> select("TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION",["[><]TBL_CUSTOM_VINDGROUP_EMPRESAS"=>["ID_EMPRESA"=>"ID"]],["TBL_CUSTOM_VINDGROUP_EMPRESAS.LOGO","TBL_CUSTOM_VINDGROUP_EMPRESAS.ID"],["TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.ID_PROYECTO"=>$_REQUEST["id"]]);
		if ($database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>"No se encontraron registro(s)", "error"=>$database->error()[2]];
		}
		$response["data"] = $imagen;
		print_r(json_encode($response));
	},$entidad."obtener_imagen_empresa_");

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

// =================== GET ALL AEROGENERADORES BY PROYECTO =================== 
$get_vindgroup_wtgs_in_project = new GetDBOperation("TBL_CUSTOM_VINDGROUP_AEROGENERADORES");
$get_vindgroup_wtgs_in_project->columns = ["TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ID", "TBL_CUSTOM_VINDGROUP_AEROGENERADORES.NOMBRE", "TBL_CUSTOM_VINDGROUP_PROYECTOS.CONTRATISTA","TBL_CUSTOM_VINDGROUP_PROYECTOS.FABRICANTE","TBL_CUSTOM_VINDGROUP_AEROGENERADORES.NUMERO_SERIE"];
$get_vindgroup_wtgs_in_project->join = ["[><]TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES" => ["ID" => "ID_AEROGENERADOR"], "[><]TBL_CUSTOM_VINDGROUP_PROYECTOS" => ["TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES.ID_PROYECTO" => "ID"]];
$get_vindgroup_wtgs_in_project->where = Medoo\Medoo::raw("WHERE TBL_CUSTOM_VINDGROUP_PROYECTOS.ID = ".$_REQUEST["proyecto"]." AND TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ID_INSTANCIA = ".$INSTANCIA. " AND TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ACTIVO = 1 AND TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ID IN (SELECT DISTINCT ID_AEROGENERADOR FROM TBL_CUSTOM_VINDGROUP_ACTIVIDADES WHERE ID_PROYECTO = ".$_REQUEST["proyecto"]." AND FECHA IS NOT NULL AND ACTIVO = 1 AND ARCHIVADO = 0)");
$router->map( 'GET', "$entidad/wtgs_in_project/", function(){
    global $get_vindgroup_wtgs_in_project,$database,$INSTANCIA;
    $response = $get_vindgroup_wtgs_in_project->execute();
    //$response["last"] = $database -> last();
    foreach ($response["data"] as $key => $value) {
        $aeros_activ_total = $database->count("TBL_CUSTOM_VINDGROUP_ACTIVIDADES", 
        ["TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1, "TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID_AEROGENERADOR" => $value["ID"], "ARCHIVADO" => 0]);

        $aeros_activ_completas = $database->get("TBL_CUSTOM_VINDGROUP_ACTIVIDADES", 
        ["[><]TBL_CUSTOM_VINDGROUP_REPORTES_FIRMA" => ["FECHA", "ID_PROYECTO"]], 
        [ "completas" => Medoo\Medoo::raw("COUNT(DISTINCT <TBL_CUSTOM_VINDGROUP_ACTIVIDADES.FECHA>, <TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ACTIVIDAD>)") ],
        ["TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1, "TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID_AEROGENERADOR" => $value["ID"], "HORA_INICIO[!]" => "00:00:00", "ARCHIVADO" => 0]);

        $valor123 = $aeros_activ_completas["completas"]*100/$aeros_activ_total;
        $response["data"][$key]["progreso"] = round(floatval($valor123), 2);
        $aux = ($database->count("TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES",["[><]TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES"=>["ID"=>"ID_PREGUNTA"]],"*", ["AND" => ["ID_AEROGENERADOR" => $value["ID"], "TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0, "ID_PROYECTO" => $_REQUEST["proyecto"]]]));
        if ($aux == 0) {
            $response["data"][$key]["progreso_a"] = 0;
        }else{
            $valor123 = ($database->count("TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES",["[><]TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES"=>["ID"=>"ID_PREGUNTA"]],"*", ["AND" => ["ID_AEROGENERADOR" => $value["ID"], "TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0, "ID_PROYECTO" => $_REQUEST["proyecto"]]]))*100/$database->count("TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES", ["AND" => ["ID_AEROGENERADOR" => $value["ID"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0, "ID_PROYECTO" => $_REQUEST["proyecto"]]]);
            $response["data"][$key]["progreso_a"] = round(floatval($valor123), 2);
        }

        $response["data"][$key]["last"]= $database->last(); 
    }
    print_r(json_encode($response));
}, $entidad."_get_vindgroup_wtgs_in_project"); 

// ================ GET ALL SECCIONES DE UNA COTIZACION ================= 
    $get_secciones_de_aticulo = new GetDBOperation("TBL_CUSTOM_VINDGROUP_COTIZACION_SECCIONES");
    $get_secciones_de_aticulo->columns = ["ID", "TIPO", "VALUE", "ORDEN"];
    $get_secciones_de_aticulo->where = ["AND" => ["ID_INSTANCIA" => $INSTANCIA, "ID_COTIZACION" => $_REQUEST["cotizacion"], "ACTIVO" => 1],
                                         "ORDER" => "ORDEN"];
    $router->map( 'GET', "$entidad/cotizacion/secciones/", function(){
        global $get_secciones_de_aticulo, $database, $INSTANCIA;        
        $response = $get_secciones_de_aticulo->execute();
        print_r(json_encode($response));
    }, $entidad."get_secciones_de_cotizacion");


// =================== GET ALL TECNICOS IN PROYECTO PRUEBA 2=================== 

$router->map( 'GET', "$entidad/tecnicos_in_project_con_actividad_dia2/", function(){
	global $database;		
	$tecnicos = $database->select("TBL_CUSTOM_VINDGROUP_PROYECTO_DIAS_TECNICOS", ["[><]TBL_CUSTOM_VINDGROUP_TECNICOS"=> ["ID_TECNICO"=>"ID"]],["ID_TECNICO","TBL_CUSTOM_VINDGROUP_TECNICOS.NOMBRE"],["ID_PROYECTO"=>$_REQUEST["proyecto"], "DISPONIBLE" => 0, "FECHA" => $_REQUEST["fecha"]]);
    // $response["last"] = $database->last();
	$response["data"]  = $tecnicos;
	print_r(json_encode($response));
}, $entidad."_get_vindgroup_tecnicos_in_project_con_actividad_dia2");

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
}, $entidad."GET_secciones_editables");
    // =================== GET PROYECTO cotizacion BY ID ===================
    $router->map( 'GET', "$entidad/proyecto-cotizador-reporte/", function(){
        global $INSTANCIA, $database;
        $id = $_REQUEST["id"];
        $proyecto = $database->get("TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION",[
            "[><]TBL_CUSTOM_VINDGROUP_CLIENTES" => ["ID_CLIENTE" => "ID"],
             "[><]TBL_CUSTOM_VINDGROUP_PARQUES" => ["ID_PARQUE" => "ID"],
              "[>]TBL_CUSTOM_VINDGROUP_SERVICIOS" => ["ID_SERVICIO" => "ID"],
               "[>]TBL_CUSTOM_VINDGROUP_EMPRESAS" => ["ID_EMPRESA" => "ID"],
               "[><]TBL_CUSTOM_VINDGROUP_CLIENTES_USUARIOS" => ["ID_SOLICITANTE" => "ID"],

        ],
        [
            "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.ID", 
            "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.NOMBRE",
            "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.ID_EMPRESA",
            "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.ID_ENCARGADO", 
            "TBL_CUSTOM_VINDGROUP_EMPRESAS.NOMBRE (EMPRESA)",
            "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.NOMBRE_DEL_CONTACTO",
            "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.TEXTO_PUESTO_REDACTOR",
            "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.TEXTO_NOMBRE_REDACTOR" ,
            "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.NUMERO_DEL_CONTACTO", 
            "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.CORREO_DEL_CONTACTO", 
            "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.CODIGO", 
            "TBL_CUSTOM_VINDGROUP_CLIENTES.NOMBRE_CONTACTO (CLIENTE)", 
            "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.ID_CLIENTE", 
            "TBL_CUSTOM_VINDGROUP_PARQUES.PARQUE", 
            "ID_PARQUE", 
            "TBL_CUSTOM_VINDGROUP_SERVICIOS.NOMBRE (SERVICIO)", 
            "ID_SERVICIO", 
            "TBL_CUSTOM_VINDGROUP_SERVICIOS.ACRONIMO (ACROM_SERVICIO)", 
            "TBL_CUSTOM_VINDGROUP_PARQUES.ACRONIMO (ACROM_PARQUE)", 
            "WTGS", 
            "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.STATUS", 
            "ENCARGADO_NOMBRE", 
            "ENCARGADO_TELEFONO", 
            "ENCARGADO_CORREO", 
            "ENCARGADO_PUESTO", 
            "CATEGORIA",
            "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.FECHA_INICIO",
            "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.FECHA_FIN", 
            "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.COTIZACION_INVERSA", 
            "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.STATUS_EMAIL", 
            "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.TEXTO_NOMBRE_REDACTOR (NOMBRE_REDACTOR)", 
            "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.TEXTO_PUESTO_REDACTOR (PUESTO_REDACTOR)",
            "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.CURRENCY",
            "TBL_CUSTOM_VINDGROUP_CLIENTES_USUARIOS.NOMBRE (SOLICITANTE_NOMBRE)",
            "TBL_CUSTOM_VINDGROUP_CLIENTES_USUARIOS.APELLIDOS(SOLICITANTE_APELLIDOS)",
            "TBL_CUSTOM_VINDGROUP_CLIENTES_USUARIOS.PUESTO (SOLICITANTE_PUESTO)",
        ],
        [
            "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.ID_INSTANCIA" => $INSTANCIA,
            "TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION.ID" => $id
        ]);
        $response["data"] = $proyecto;
        
        print_r(json_encode($response));
    }, $entidad."_get_vindgroup_proyecto-cotizador-reporte");
    // =================== GET OBTENER COMENTARIOS NUEVOS ===================
    $router->map( 'GET', "$entidad/obtener-comentarios-nuevos/", function(){
        global $INSTANCIA, $database;
        $id = $_REQUEST["id"];
        $comentarios = $database->select("TBL_CUSTOM_VINDGROUP_COTIZACION_COMENTARIOS",[
            "ID",
            "ID_COTIZACION",
            "COMENTARIO",
            "FECHA",
            "USUARIO",
        ],[
            "ID_COTIZACION" => $id
        ]);
        $response["last"] = $database->last();
        $response["data"] = $comentarios;
        
        print_r(json_encode($response));
    }, $entidad."_get_vindgroup_obtener-comentarios-nuevos");

    // =================== GET ALL CHECKLIST BY WTG =================== 
        $router->map('GET', "$entidad/checklist_wtg_with_filters/", function () {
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

            $columns = ["TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES.ID (ID_RES)", "TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES.ID (ID_PREG)", "TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.PREGUNTA", "TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES.RESPUESTA", "TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES.COMENTARIOS","TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES.FECHA_ACTUALIZACION", "TBL_CUSTOM_VINDGROUP_PARTES.NOMBRE (PARTE)", "TBL_CUSTOM_VINDGROUP_PARTES.ID (ID_PARTE)", "TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.ID(ID_PRE)[Int]", "TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.APROBADA_VND[Int]", "TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.COMENTARIOS_PARA_TECNICO", "TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.APROBADA_CALIDAD","TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.APROBADA_CLIENTE[Int]", "TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.COMENTARIOS_DE_CLIENTE"];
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
        }, $entidad . "_get_vindgroup_checklist_wtg_with_filters");

    // =================== GET PROYECTO BY ID =================== 
        // $get_vindgroup_proyecto_p_checkL = new GetDBOperation("TBL_CUSTOM_VINDGROUP_PROYECTOS");
        // $get_vindgroup_proyecto_p_checkL->columns = ["TBL_CUSTOM_VINDGROUP_PROYECTOS.ID", "TBL_CUSTOM_VINDGROUP_PROYECTOS.NOMBRE", "TBL_CUSTOM_VINDGROUP_PROYECTOS.CODIGO", "TBL_CUSTOM_VINDGROUP_CLIENTES.NOMBRE_CONTACTO (CLIENTE)", "ID_CLIENTE", "AEROGENERADORES[Int]", "TBL_CUSTOM_VINDGROUP_PARQUES.PARQUE", "ID_PARQUE", "TBL_CUSTOM_VINDGROUP_SERVICIOS.NOMBRE (SERVICIO)", "ID_SERVICIO", "TBL_CUSTOM_VINDGROUP_SERVICIOS.ACRONIMO (ACROM_SERVICIO)", "TBL_CUSTOM_VINDGROUP_PARQUES.ACRONIMO (ACROM_PARQUE)", "FECHA_INICIO", "FECHA_FIN", "WTGS", "TBL_CUSTOM_VINDGROUP_PROYECTOS.STATUS", "ENCARGADO_NOMBRE", "ENCARGADO_TELEFONO", "ENCARGADO_CORREO", "ENCARGADO_PUESTO", "ETAPA", "CATEGORIA", "TECNICO_NOMBRE", "TECNICO_CORREO", "TECNICO_TELEFONO", "TBL_CUSTOM_VINDGROUP_PROYECTOS.FABRICANTE", "CONTRATISTA", "TBL_CUSTOM_VINDGROUP_PARQUES.UBICACION", "SUPERVISOR_NOMBRE"];
        // $get_vindgroup_proyecto_p_checkL->join = ["[><]TBL_CUSTOM_VINDGROUP_CLIENTES" => ["ID_CLIENTE" => "ID"], "[><]TBL_CUSTOM_VINDGROUP_PARQUES" => ["ID_PARQUE" => "ID"], "[>]TBL_CUSTOM_VINDGROUP_SERVICIOS" => ["ID_SERVICIO" => "ID"]];
        // $get_vindgroup_proyecto_p_checkL->where = ["TBL_CUSTOM_VINDGROUP_PROYECTOS.ID" => $_REQUEST["id"], "TBL_CUSTOM_VINDGROUP_PROYECTOS.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_VINDGROUP_PROYECTOS.ACTIVO" => 1];
        // $router->map('GET', "$entidad/proyecto_to_checkL/", function () {
        //     global $get_vindgroup_proyecto_p_checkL, $database;
        //     $response = $get_vindgroup_proyecto_p_checkL->execute();
        //     $n_tecnicos = $database->count("TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS", ["[><]TBL_CUSTOM_VINDGROUP_TECNICOS" => ["ID_TECNICO" => "ID"]], "ID_TECNICO", ["ID_PROYECTO" => $_REQUEST["id"], "ARCHIVADO" => 0, "TBL_CUSTOM_VINDGROUP_TECNICOS.ACTIVO" => 1]);
        //     $tecnicos = $database->select("TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS", ["[><]TBL_CUSTOM_VINDGROUP_TECNICOS" => ["ID_TECNICO" => "ID"]], "NOMBRE", ["ID_PROYECTO" => $_REQUEST["id"], "ARCHIVADO" => 0, "TBL_CUSTOM_VINDGROUP_TECNICOS.ACTIVO" => 1]);
        //     $tsupervisor = $database->get("TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS", ["[><]TBL_CUSTOM_VINDGROUP_TECNICOS" => ["ID_TECNICO" => "ID"]], "*", ["ID_PROYECTO" => $_REQUEST["id"], "TLIDER" => 1]);
        //     $tacreditado = $database->get("TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS", ["[><]TBL_CUSTOM_VINDGROUP_TECNICOS" => ["ID_TECNICO" => "ID"]], "*", ["ID_PROYECTO" => $_REQUEST["id"], "TLIDER" => 1]);
        //     $tlider = $database->get("TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS", ["[><]TBL_CUSTOM_VINDGROUP_TECNICOS" => ["ID_TECNICO" => "ID"]], "*", ["ID_PROYECTO" => $_REQUEST["id"], "TLIDER" => 1]);
        //     $id_parquenum = $database->get("TBL_CUSTOM_VINDGROUP_PROYECTOS", ["TBL_CUSTOM_VINDGROUP_PROYECTOS.ID_PARQUE"], ["ID" => $_REQUEST["id"]]);
        //     $response["ID_PARQUE"] = $id_parquenum;
        //     $response["TECNICOS_N"] = $tecnicos;
        //     $response['TECNICOS'] = $n_tecnicos;
        //     $response['SUPERVISOR'] = $tsupervisor;
        //     $response['ACREDITADO'] = $tacreditado;
        //     $response['LIDER'] = $tlider;
        //     print_r(json_encode($response));
        // }, $entidad . "_get_vindgroup_proyecto_to_checkL");
        $get_vindgroup_proyecto = new GetDBOperation("TBL_CUSTOM_VINDGROUP_PROYECTOS");
        $get_vindgroup_proyecto->columns = ["TBL_CUSTOM_VINDGROUP_PROYECTOS.ID", "TBL_CUSTOM_VINDGROUP_PROYECTOS.NOMBRE", "TBL_CUSTOM_VINDGROUP_PROYECTOS.CODIGO", "TBL_CUSTOM_VINDGROUP_CLIENTES.NOMBRE_CONTACTO (CLIENTE)", "ID_CLIENTE", "AEROGENERADORES[Int]", "TBL_CUSTOM_VINDGROUP_PARQUES.PARQUE", "ID_PARQUE", "TBL_CUSTOM_VINDGROUP_SERVICIOS.NOMBRE (SERVICIO)", "ID_SERVICIO", "TBL_CUSTOM_VINDGROUP_SERVICIOS.ACRONIMO (ACROM_SERVICIO)", "TBL_CUSTOM_VINDGROUP_PARQUES.ACRONIMO (ACROM_PARQUE)", "FECHA_INICIO", "FECHA_FIN", "WTGS", "TBL_CUSTOM_VINDGROUP_PROYECTOS.STATUS", "ENCARGADO_NOMBRE", "ENCARGADO_TELEFONO", "ENCARGADO_CORREO", "ENCARGADO_PUESTO", "ETAPA", "CATEGORIA", "TECNICO_NOMBRE", "TECNICO_CORREO", "TECNICO_TELEFONO", "TBL_CUSTOM_VINDGROUP_PROYECTOS.FABRICANTE", "CONTRATISTA", "TBL_CUSTOM_VINDGROUP_PARQUES.UBICACION", "SUPERVISOR_NOMBRE"];
        $get_vindgroup_proyecto->join = ["[><]TBL_CUSTOM_VINDGROUP_CLIENTES" => ["ID_CLIENTE" => "ID"], "[><]TBL_CUSTOM_VINDGROUP_PARQUES" => ["ID_PARQUE" => "ID"], "[>]TBL_CUSTOM_VINDGROUP_SERVICIOS" => ["ID_SERVICIO" => "ID"]];
        $get_vindgroup_proyecto->where = ["TBL_CUSTOM_VINDGROUP_PROYECTOS.ID" => $_REQUEST["id"], "TBL_CUSTOM_VINDGROUP_PROYECTOS.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_VINDGROUP_PROYECTOS.ACTIVO" => 1];
        $router->map('GET', "$entidad/proyecto_to_checkL/", function () {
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
        }, $entidad . "_get_vindgroup_proyecto_to_checkL");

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

// =================== GET ALL PROYECTOS CONTROL DE CALIDAD =================== 
$router->map('GET', "$entidad/reparaciones/cliente/proyectos/", function () {

	global $database, $INSTANCIA, $USUARIO;

	$codigo_error = "";
    $mensaje_error = "";

    $correo = $_REQUEST["correo"];
	$id_proyectos = [];
	$proyectos = [];

	$cat = $_REQUEST["cat"];
	$status = $_REQUEST["status"];

    // Lectura de página actual
	$pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

	$where = "";

	if ($cat != "") {		
		$where .= "AND TBL_CUSTOM_VINDGROUP_SERVICIOS.CATEGORIA = '$cat'" ;
	}
	if ($status != "") {		
		$where .= "AND TBL_CUSTOM_VINDGROUP_PROYECTOS.STATUS = '$status'";
	}

    $limit = "";
	if($pagina &&  $registros_pagina && $pagina != 'null' && $registros_pagina != 'null' ) {
		$limit .= ("LIMIT ".(($pagina - 1) * $registros_pagina).", ".$registros_pagina);
	}

	$respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $INSTANCIA, &$id_proyectos,&$where, &$proyectos, $USUARIO, $limit, $correo)
    {	
        //validar si el usuario es un cliente
        $cliente = $database->get("TBL_CUSTOM_VINDGROUP_CLIENTES_USUARIOS", ["ID_CLIENTE"], ["EMAIL" => $correo]);
        $error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}

        if(!$cliente)
        {
            $cliente = $database->get("TBL_CUSTOM_VINDGROUP_CLIENTES", 
                                        [
                                            "TBL_CUSTOM_VINDGROUP_CLIENTES.ID (ID_CLIENTE)"
                                        ], 
                                        [
                                            "TBL_CUSTOM_VINDGROUP_CLIENTES.EMAIL_CONTACTO" => $correo
                                        ]
            );
            
            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            if($cliente)
            {
                $where .= "AND TBL_CUSTOM_VINDGROUP_PROYECTOS.ID_CLIENTE = ".$cliente["ID_CLIENTE"];
            }
            else
            {
                $encargado = $database->get("TBL_CUSTOM_VINDGROUP_ENCARGADOS", 
                                            [
                                                "ID"
                                            ], 
                                            [
                                                "EMAIL" => $correo
                                            ]
                );

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                if($encargado)
                {
                    $where .= "AND TBL_CUSTOM_VINDGROUP_PROYECTOS.ID_ENCARGADO = ".$encargado["ID"];
                }
                else
                {
                    $codigo_error = "VND-RPC-0001";
                    $mensaje_error = "No se encontró el cliente o el encargado";
                    return false;
                }
            }

        }
        else
        {
            $where .= "AND TBL_CUSTOM_VINDGROUP_PROYECTOS.ID_CLIENTE = ".$cliente["ID_CLIENTE"];
        }

        $proyectos = $database->select('TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS',
                                                    [
                                                        "[><]TBL_CUSTOM_VINDGROUP_PROYECTOS" => ["ID_PROYECTO" => "ID"],
                                                        "[><]TBL_CUSTOM_VINDGROUP_CLIENTES" => ["TBL_CUSTOM_VINDGROUP_PROYECTOS.ID_CLIENTE" => "ID"],
                                                        "[><]TBL_CUSTOM_VINDGROUP_PARQUES" => ["TBL_CUSTOM_VINDGROUP_PROYECTOS.ID_PARQUE" => "ID"],
                                                        "[>]TBL_CUSTOM_VINDGROUP_SERVICIOS" => ["TBL_CUSTOM_VINDGROUP_PROYECTOS.ID_SERVICIO" => "ID"]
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
                                                    Medoo\Medoo::raw('WHERE TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.ID_INSTANCIA = '.$INSTANCIA.'
                                                    AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.ARCHIVADO = 0 
                                                    AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.CONTROL_CALIDAD = 1 
                                                    AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.DANIO_COMPLETADO = 3 
                                                    AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.HERRAMIENTAS_COMPLETADO = 3 
                                                    AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.INSUMOS_COMPLETADO = 3 
                                                    AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.MATERIA_COMPLETADO = 3
                                                    AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.FIRMA_CALIDAD IS NOT NULL 
                                                    AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.FIRMA_TECNICO IS NOT NULL
                                                    '.$where.'
                                                    GROUP BY TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.ID_PROYECTO
                                                    ORDER BY TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.FECHA_ACTUALIZACION DESC
                                                    '.$limit.'')
                                                        
                                                    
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
                        "data" => $proyectos,
                        "registros" => count($proyectos),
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

}, $entidad . "_get_proyectos_cliente_reparaciones");

// ============== OBTENER AEROGNERADORES BY ID_PROYECTO ================
$router->map('GET', "$entidad/cliente/agravios/", function () {
	global $database, $INSTANCIA;
	$id_proyecto = $_REQUEST["id_proyecto"];
    $correo = $_REQUEST["correo"];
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

	$respuesta = $database->action(function($database) use ($id_proyecto, &$aerogeneradores, &$codigo_error, &$mensaje_error, $INSTANCIA, $where, $limit, $correo, &$proyecto_general)
	{
        //validar si el usuario es un cliente
        $cliente = $database->get("TBL_CUSTOM_VINDGROUP_CLIENTES_USUARIOS", ["ID_CLIENTE"], ["EMAIL" => $correo]);
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        if(!$cliente)
        {
            $cliente = $database->get("TBL_CUSTOM_VINDGROUP_CLIENTES", 
                                        [
                                            "TBL_CUSTOM_VINDGROUP_CLIENTES.ID (ID_CLIENTE)"
                                        ], 
                                        [
                                            "TBL_CUSTOM_VINDGROUP_CLIENTES.EMAIL_CONTACTO" => $correo
                                        ]
            );
            
            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            if($cliente)
            {
                $where .= "AND TBL_CUSTOM_VINDGROUP_PROYECTOS.ID_CLIENTE = ".$cliente["ID_CLIENTE"];
            }
            else
            {
                $encargado = $database->get("TBL_CUSTOM_VINDGROUP_ENCARGADOS", 
                                            [
                                                "ID"
                                            ], 
                                            [
                                                "EMAIL" => $correo
                                            ]
                );

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                if($encargado)
                {
                    $where .= "AND TBL_CUSTOM_VINDGROUP_PROYECTOS.ID_ENCARGADO = ".$encargado["ID"];
                }
                else
                {
                    $codigo_error = "VND-RPC-0001";
                    $mensaje_error = "No se encontró el cliente o el encargado";
                    return false;
                }
            }

        }
        else
        {
            $where .= "AND TBL_CUSTOM_VINDGROUP_PROYECTOS.ID_CLIENTE = ".$cliente["ID_CLIENTE"];
        }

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
                                            INNER JOIN TBL_CUSTOM_VINDGROUP_PROYECTOS ON TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.ID_PROYECTO = TBL_CUSTOM_VINDGROUP_PROYECTOS.ID
                                            INNER JOIN TBL_CUSTOM_VINDGROUP_AEROGENERADORES_COMPONENTES ON TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.ID_COMPONENTE_AEROGENERADOR = TBL_CUSTOM_VINDGROUP_AEROGENERADORES_COMPONENTES.ID
                                            INNER JOIN TBL_CUSTOM_VINDGROUP_COMPONENTES ON TBL_CUSTOM_VINDGROUP_AEROGENERADORES_COMPONENTES.ID_COMPONENTE = TBL_CUSTOM_VINDGROUP_COMPONENTES.ID
                                            INNER JOIN TBL_CUSTOM_VINDGROUP_AEROGENERADORES ON TBL_CUSTOM_VINDGROUP_AEROGENERADORES_COMPONENTES.ID_AEROGENERADOR = TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ID
                                            WHERE TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.ID_PROYECTO = ".$database->quote($id_proyecto)."
                                            AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.CONTROL_CALIDAD = 1 
                                            AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.DANIO_COMPLETADO = 3 
                                            AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.HERRAMIENTAS_COMPLETADO = 3 
                                            AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.INSUMOS_COMPLETADO = 3 
                                            AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.MATERIA_COMPLETADO = 3
                                            AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.FIRMA_CALIDAD IS NOT NULL 
                                            AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.FIRMA_TECNICO IS NOT NULL
                                            AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.ARCHIVADO = 0
                                            AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.ID_INSTANCIA = ".$INSTANCIA."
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
            $id_palas = explode(",", $aero["ID_PALAS"]);
            $nombre_palas = explode(",", $aero["NOMBRE_PALAS"]);
            //obtener el numero de reparaciones por aerogenerador
            $num_x_firmar = 0;
            
            $lista_palas = [];
            for($i = 0; $i < count($id_palas); $i++){
                // validar si existen reparaciones por firmar por el cliente, si existen agregar un campo status con valor 1 y si no agregar un campo status con valor 0
                $reparaciones = $database->count('TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS', 
                Medoo\Medoo::raw('WHERE TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.ID_COMPONENTE_AEROGENERADOR = '.$id_palas[$i].'
                AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.ID_INSTANCIA = '.$INSTANCIA.'
                AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.ARCHIVADO = 0 
                AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.CONTROL_CALIDAD = 1 
                AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.DANIO_COMPLETADO = 3 
                AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.HERRAMIENTAS_COMPLETADO = 3 
                AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.INSUMOS_COMPLETADO = 3 
                AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.MATERIA_COMPLETADO = 3
                AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.FIRMA_CALIDAD IS NOT NULL 
                AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.FIRMA_TECNICO IS NOT NULL
                AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.FIRMA_CLIENTE IS NULL
                ORDER BY TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.FECHA_ACTUALIZACION DESC')
            );
                // Obtener información del error
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
                //obtener el numero de reparaciones por cada pala
                $numero_reparaciones = $database->count('TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS',
            
                Medoo\Medoo::raw('WHERE TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.ID_COMPONENTE_AEROGENERADOR = '.$id_palas[$i].'
                                    AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.ID_INSTANCIA = '.$INSTANCIA.'
                                    AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.ARCHIVADO = 0 
                                    AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.CONTROL_CALIDAD = 1 
                                    AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.DANIO_COMPLETADO = 3 
                                    AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.HERRAMIENTAS_COMPLETADO = 3 
                                    AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.INSUMOS_COMPLETADO = 3 
                                    AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.MATERIA_COMPLETADO = 3
                                    AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.FIRMA_CALIDAD IS NOT NULL 
                                    AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.FIRMA_TECNICO IS NOT NULL
                                    ORDER BY TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.FECHA_ACTUALIZACION DESC')
                                );
                // Obtener información del error
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
                //agregar el numero de reparaciones y el status a la lista de palas
                if($reparaciones > 0){
                    $num_x_firmar+= $reparaciones;
                    $lista_palas[] = ["ID" => $id_palas[$i], "NOMBRE" => $nombre_palas[$i], "STATUS" => 1, "NUMERO_REPARACIONES" => $numero_reparaciones];
                }else{
                    $lista_palas[] = ["ID" => $id_palas[$i], "NOMBRE" => $nombre_palas[$i], "STATUS" => 0, "NUMERO_REPARACIONES" => $numero_reparaciones];
                }
            }
            $aerogeneradores[$key]["NUM_X_FIRMAR"] = $num_x_firmar;
            $aerogeneradores[$key]["PALAS"] = $lista_palas;
            unset($aerogeneradores[$key]["ID_PALAS"]);
            unset($aerogeneradores[$key]["NOMBRE_PALAS"]);
        }

        $proyecto_general = $database-> get("TBL_CUSTOM_VINDGROUP_PROYECTOS", ["NOMBRE"], ["ID" => $id_proyecto]);


	return true;	
	},true);

	if($respuesta)
	{	
		$response["response"] = "success";
		$response["data"] = $aerogeneradores;
        $response["registros"] = count($aerogeneradores);
        $response["proyecto_general"] = $proyecto_general;		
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
}, $entidad . "get_agravios_cliente");

//GET LISTA DE DAÑOS/AGRAVIOS EN UN COMPONENTE DE AEROGENERADOR EN DETERMINADO PROYECTO PARA EL CLIENTE
$router->map( 'GET', "$entidad/reparaciones/palas/all_agravios/cliente/", function(){
    global $database, $INSTANCIA;

    $id_componente_aerogenerador = $_REQUEST["ID_COMPONENTE_AEROGENERADOR"];
    $id_proyecto = $_REQUEST["ID_PROYECTO"];

	$codigo_error = "";
    $mensaje_error = "";
	$lista_agravios = null;
	$num_resultados = 0;

	$respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $INSTANCIA, &$lista_agravios, &$num_resultados, $id_componente_aerogenerador, $id_proyecto)
    {
		$lista_agravios = $database->select('TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS',
                                                [
                                                    "ID",
                                                    "ID_COMPONENTE_AEROGENERADOR",
                                                    "ID_PROYECTO",
                                                    "TIPO_REPARACION",
                                                    "CATEGORIZACION_DANIOS",
                                                    "ESTADO_FIRMA_CLIENTE" => Medoo\Medoo::raw("IF(FIRMA_CLIENTE IS NOT NULL, 'Firmado', 'Por firmar')"),
                                                ],
                                                    
                                                Medoo\Medoo::raw('WHERE TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.ID_COMPONENTE_AEROGENERADOR = '.$id_componente_aerogenerador.'
                                                                    AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.ID_PROYECTO = '.$id_proyecto.'
                                                                    AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.ID_INSTANCIA = '.$INSTANCIA.'
                                                                    AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.ARCHIVADO = 0 
                                                                    AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.CONTROL_CALIDAD = 1 
                                                                    AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.DANIO_COMPLETADO = 3 
                                                                    AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.HERRAMIENTAS_COMPLETADO = 3 
                                                                    AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.INSUMOS_COMPLETADO = 3 
                                                                    AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.MATERIA_COMPLETADO = 3
                                                                    AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.FIRMA_CALIDAD IS NOT NULL 
                                                                    AND TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.FIRMA_TECNICO IS NOT NULL
                                                                    ORDER BY (CASE WHEN TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.FIRMA_CLIENTE IS NOT NULL THEN 0 ELSE 1 END) DESC, TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS.FECHA_ACTUALIZACION DESC')
        );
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
                    ];
    }
    else
    {
        $response = [
                        "response"=>"error",
                        "title" => "¡No se pudieron obtener los datos!", 
                        "message"=>"No se pudo obtener la lista de daños en la pala.<br> Código de error: <strong>".
                                    $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                    " <br><strong>Intente recargar la página y si esto no soluciona el error, contacte con su administrador de servicios.</strong>",
                    ];
    }

    print_r(json_encode($response));

}, $entidad."_get_reparaciones_palas_all_agravios_control_calidad");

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

//UPDATE: FIRMAR COMPLETADO DANIO
$router->map( 'POST', "$entidad/reparaciones/firmar_completado/agravio/", function(){
    global $database, $INSTANCIA;

	$codigo_error = "";
    $mensaje_error = "";

	$id_danio = $_REQUEST["ID_DANIO"];
	$id_componente_aerogenerador = $_REQUEST["ID_COMPONENTE_AEROGENERADOR"];
	$id_proyecto = $_REQUEST["ID_PROYECTO"];
    $correo = $_REQUEST["CORREO"];


	$respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$id_danio, &$id_componente_aerogenerador, &$id_proyecto, $per_usuario, $INSTANCIA, $correo)
    {
        $USUARIO = $database->get("TBL_CUSTOM_VINDGROUP_PROYECTOS",
                                    [
                                        "[>]TBL_CUSTOM_VINDGROUP_CLIENTES_USUARIOS" => ["ID_CLIENTE" => "ID_CLIENTE"]
                                    ],
                                    [
                                        "TBL_CUSTOM_VINDGROUP_CLIENTES_USUARIOS.ID"
                                    ],
                                    [
                                        "TBL_CUSTOM_VINDGROUP_CLIENTES_USUARIOS.EMAIL" => $correo,
                                        "TBL_CUSTOM_VINDGROUP_PROYECTOS.ID" => $id_proyecto,
                                        "TBL_CUSTOM_VINDGROUP_PROYECTOS.ID_INSTANCIA" => $INSTANCIA
                                    ]);
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }
        if(!$USUARIO)
        {
            $codigo_error = "VND-RPC-0011";
            $mensaje_error = "El correo electrónico no se encuentra registrado en el sistema.";
            return false;
        }
		

		$firma = $database->update("TBL_CUSTOM_VINDGROUP_REPARACIONES_AGRAVIOS",
									[
										"FIRMA_CLIENTE" => $USUARIO["ID"]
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

?>