<?php
$entidad = "public/vindgroup";

// =================================== ÍNDICE ======================================
/*
 * [VND00] GENERALES
 * [VND01] AEROGENERADORES
 * [VND02] ACTIVIDADES
 * [VND03] ACTIVIDADES BITACORA
 * [VND04] HORAS STAND BY
 * [VND05] PREGUNTAS
 * [VND06] RESPUESTAS
 * [VND07] EVIDENCIAS
 * [VND99] OTRAS
 * 
 */


// =================================================================================
// ============================= [VND00] GENERALES =================================
// =================================================================================


// ============================ GET TECNICO BY EMAIL ===============================
    $get_tecnico_by_email = new GetByDBOperation("TBL_CUSTOM_VINDGROUP_TECNICOS");
    $get_tecnico_by_email->columns = ["ID"];
    $get_tecnico_by_email->where = ["EMAIL" => $_REQUEST["email"], "ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1];
    $router->map('GET',"$entidad/tecnico_by_email/", function() {
        global $get_tecnico_by_email;
        $response = $get_tecnico_by_email->execute();
        print_r(json_encode($response));
    }, $entidad."_get_tecnico_by_email");


// ======================== GET ALL DATA BY TECNICO v2 =============================
    $router->map('GET', "$entidad/all_dataBy_tecnico_2/",function() {
        global $database, $INSTANCIA;
        $bitacora = new VndOperationLog("GET /all_dataBy_tecnico_2/", $INSTANCIA, $_REQUEST["usuario"], false);
        $bitacora->execute(); //este GET si se queda

        $version = $_REQUEST["version"];
        $android = $_REQUEST["android"];
        $modelo = $_REQUEST["modelo"];
        if($version == null) $version = "Anterior a 1.0.16";
        if($android == null) $android = "";
        if($modelo == null) $modelo = "";
        
        $database->insert(
            "TBL_CUSTOM_VINDGROUP_VERSION",
            [
                "VERSION" => $version,
                "ID_TECNICO" => $_REQUEST["usuario"],
                "ANDROID" => $android,
                "MODELO" => $modelo,
            ]
        );
        
        $response = ["response" => "success", "message" => "Dato(s) Obtenido(s)"];
        $id_tecnico = $_REQUEST['usuario'];

        $response["PROYECTOS_TECNICO"] = $database -> select("TBL_CUSTOM_VINDGROUP_PROYECTOS", ["[><]TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS" => ["ID" => "ID_PROYECTO"],"[><]TBL_CUSTOM_VINDGROUP_PARQUES" => ["ID_PARQUE"=>"ID"],"[><]TBL_CUSTOM_VINDGROUP_SERVICIOS"=> ["ID_SERVICIO"=>"ID"]], ["TBL_CUSTOM_VINDGROUP_PROYECTOS.ID[Int]","TBL_CUSTOM_VINDGROUP_SERVICIOS.NOMBRE(SERVICIO)","TBL_CUSTOM_VINDGROUP_PROYECTOS.NOMBRE(NOMBRE_PROYECTO)","PARQUE","AEROGENERADORES[Int]","ID_PARQUE", "FECHA_INICIO", "FECHA_FIN", "ID_PROYECTO", "ID_TECNICO", "COMENTARIOS","SUPERVISOR_NOMBRE","PARQUE","TECNICO_NOMBRE","NUMEROS_AEROGENERADORES"], ["TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS.ID_TECNICO" => $id_tecnico,"TBL_CUSTOM_VINDGROUP_PROYECTOS.ACTIVO" => 1, "TBL_CUSTOM_VINDGROUP_PROYECTOS.STATUS" => "Activo"]);

        $response["PARTES"] = $database->select("TBL_CUSTOM_VINDGROUP_PARTES",["ID[Int]", "NOMBRE"],["ID_INSTANCIA" => $INSTANCIA, "ACTIVO"=> 1, "ORDER" => "NOMBRE"]);
        $id_proyecto= array();
        $id_parque = array();
        $actividades_diarias = $database->select("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_DIARIAS","*",[ "ORDER"=> "ORDEN"]);
        foreach ($response["PROYECTOS_TECNICO"] as $key => $value) {
            $response["PROYECTOS_TECNICO"][$key]["TLIDER"] = $database->get("TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS",["[><]TBL_CUSTOM_VINDGROUP_TECNICOS"=>["ID_TECNICO"=>"ID"]],"TBL_CUSTOM_VINDGROUP_TECNICOS.NOMBRE",["ID_PROYECTO"=>$value["ID_PROYECTO"]]);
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
        $response["ACTIVIDADES_DIARIAS_BITACORA"] = $database->select("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_DIARIAS_BITACORA",["ID[Int]","ID_INSTANCIA[Int]","ID_PROYECTO[Int]","ACTIVIDAD","FECHA","HORA_INICIO","HORA_FIN","COMENTARIOS","ORDEN[Int]","ID_TECNICO"],["ID_PROYECTO"=>$id_proyecto, "ACTIVO"=> 1, "ORDER"=> "ORDEN"]);
        foreach ($response["ACTIVIDADES_DIARIAS_BITACORA"] as $key => $value) {
            if ($value["HORA_INICIO"] == null || $value["HORA_INICIO"] == "00:00:00") {
                $response["ACTIVIDADES_DIARIAS_BITACORA"][$key]['HORA_INICIO'] = "00:00";
            }
            if ($value["HORA_FIN"] == null || $value["HORA_FIN"] == "00:00:00") {
                $response["ACTIVIDADES_DIARIAS_BITACORA"][$key]['HORA_FIN'] = "00:00";
            }
        }

        $response["PROYECTO_AEROGENERADORES"] = $database->select("TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES",["ID_PROYECTO[Int]","ID_AEROGENERADOR[Int]"],["ID_PROYECTO" => $id_proyecto]);

        $response["ACTIVIDADES"] =$database->select("TBL_CUSTOM_VINDGROUP_ACTIVIDADES",["TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID[Int]", "TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID_INSTANCIA[Int]", "ID_PROYECTO[Int]","ID_AEROGENERADOR[Int]", "ACTIVIDAD", "FECHA", "HORA_INICIO", "HORA_FIN", "FINALIZADA_EN_TIEMPO", "HORA_INICIO_REAL", "HORA_FIN_REAL", "EVIDENCIA(REQUIERE_EVIDENCIA)[Int]", "ORDEN[Int]", "APROBADA_VND[Int]", "COMENTARIOS_PARA_TECNICO"],["TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_VINDGROUP_ACTIVIDADES.ACTIVO" => 1, "ID_PROYECTO" => $id_proyecto, "ARCHIVADO" => 0,"ORDER" => Medoo\Medoo::raw('-ORDEN DESC')]);
        foreach ($response["ACTIVIDADES"] as $key => $actividad) {
            $evidencias_subidas = $response["ACTIVIDADES"][$key]["EVIDENCIAS_SUBIDAS"] = $database->select("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_EVIDENCIAS", ["ID(ID_EVIDENCIA)[Int]","EVIDENCIA"], ["ID_INSTANCIA" => $INSTANCIA, "ID_ACTIVIDAD" => $actividad["ID"],  "ACTIVO"=> 1, "ARCHIVADO" => 0]);
            $response["ACTIVIDADES"][$key]["EVIDENCIAS"] = count($evidencias_subidas);
        }

        $response["PREGUNTAS_AEROGENERADORES"] = $database->select("TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES",["TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.ID(ID_PREGUNTA_AEROGENERADOR)[Int]","ID_AEROGENERADOR[Int]","ID_PROYECTO[Int]","TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.PREGUNTA(PREGUNTA_AEROGENERADOR)", "TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.TIPO_PREGUNTA(TIPO_PREGUNTA_AEROGENERADOR)", "TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.EVIDENCIA(EVIDENCIA_AEROGENERADOR)[Int]", "APROBADA_VND[Int]", "COMENTARIOS_PARA_TECNICO", "ORDEN[Int]", "TIPO_EVIDENCIA"],["TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.ID_INSTANCIA" => $INSTANCIA,"TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.ID_PROYECTO" => $id_proyecto,"ACTIVO" => 1, "ORDER" => "ORDEN"]);
        foreach ($response["PREGUNTAS_AEROGENERADORES"] as $key => $p) {
            $respuesta = $database->get("TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES", ["ID(ID_RESPUESTA_AEROGENERADOR)[Int]", "ID_PARTE[Int]", "RESPUESTA(RESPUESTA_AEROGENERADOR)", "COMENTARIOS(COMENTARIOS_AEROGENERADOR)","CORRECTIVOS"], ["ID_INSTANCIA" => $INSTANCIA, "ID_PREGUNTA" => $p["ID_PREGUNTA_AEROGENERADOR"]]);
            $response["PREGUNTAS_AEROGENERADORES"][$key]["ID_PARTE"] = $respuesta["ID_PARTE"];
            $response["PREGUNTAS_AEROGENERADORES"][$key]["COMENTARIOS_AEROGENERADOR"] = $respuesta["COMENTARIOS_AEROGENERADOR"];
            $response["PREGUNTAS_AEROGENERADORES"][$key]["CORRECTIVOS_AEROGENERADOR"] = $respuesta["CORRECTIVOS"];
            $evidencias_subidas = $response["PREGUNTAS_AEROGENERADORES"][$key]["EVIDENCIAS_SUBIDAS"] = $database->select("TBL_CUSTOM_VINDGROUP_RES_AEROGENERADORES_EVIDENCIAS", ["ID(ID_EVIDENCIA)[Int]","EVIDENCIA"], ["ID_INSTANCIA" => $INSTANCIA, "ID_RESPUESTA_AEROGENERADOR" => $respuesta["ID_RESPUESTA_AEROGENERADOR"], "ARCHIVADO" => 0 ]);
            $response["PREGUNTAS_AEROGENERADORES"][$key]["EVIDENCIAS_CANTIDAD"] = count($evidencias_subidas);
            if($respuesta) {
                $response["PREGUNTAS_AEROGENERADORES"][$key]["ID_RESPUESTA_AEROGENERADOR"] = $respuesta["ID_RESPUESTA_AEROGENERADOR"];
                $response["PREGUNTAS_AEROGENERADORES"][$key]["RESPUESTA_AEROGENERADOR"] = $respuesta["RESPUESTA_AEROGENERADOR"];
            }else {
                $response["PREGUNTAS_AEROGENERADORES"][$key]["ID_RESPUESTA_AEROGENERADOR"] = null;
                $response["PREGUNTAS_AEROGENERADORES"][$key]["RESPUESTA_AEROGENERADOR"] = '';
            }
        }
        $response["PROYECTO"] = $database-> select("TBL_CUSTOM_VINDGROUP_PROYECTOS",["ID[Int]","NOMBRE(NOMBRE_PROYECTO)"],["ID" => $id_proyecto, "STATUS" => "Activo"]);
        $response["AEROGENERADORES"] = $database -> select("TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES", ["[><]TBL_CUSTOM_VINDGROUP_AEROGENERADORES" => ["ID_AEROGENERADOR" => "ID"]], ["TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES.ID_PROYECTO[Int]", "TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ID[Int]","TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ID_INSTANCIA[Int]","TBL_CUSTOM_VINDGROUP_AEROGENERADORES.ID_PARQUE[Int]","@NOMBRE", "FABRICANTE", "CONTRATISTA", "UBICACION", "USUARIOS_ELEVADOR[Int]", "NUMERO_SERIE", "ULTIMA_INSPECCION", "PROXIMA_INSPECCION","DUMMY[Int]"],[
        "OR #condicion OR 1" => [
            "AND #uno" => [
            "TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES.ID_PROYECTO" => $id_proyecto
            ],
            "AND #dos" => [
                "TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES.ID_PROYECTO[!]" => $id_proyecto,"ID_PARQUE" => $id_parque
            ]
            ]]);
        //var_dump($database->last());
        foreach ($response["AEROGENERADORES"] as $key => $a) {
            $cadena = $a["NOMBRE"];
            $int = (int)filter_var($cadena, FILTER_SANITIZE_NUMBER_INT); 
            //var_dump($int);
            if($int != 0){
                $response["AEROGENERADORES"][$key]["NUMERO"] = strval($int);
            }else{
                $response["AEROGENERADORES"][$key]["NUMERO"] = $a["NOMBRE"];
            }
            
        }
    /*   var_dump($database->last());
        var_dump($aerogeneradores_by_parque); */
        //$response["AEROGENERADORES"]=array_merge($aerogeneradores_by_parque,$aerogeneradores_by_proyecto);
        $response["PREGUNTAS_TECNICO"] = $database->select("TBL_CUSTOM_VINDGROUP_PREGUNTAS",["ID_PROYECTO[Int]", "TBL_CUSTOM_VINDGROUP_PREGUNTAS.ID(ID_PREGUNTA)[Int]", "TBL_CUSTOM_VINDGROUP_PREGUNTAS.PREGUNTA", "TBL_CUSTOM_VINDGROUP_PREGUNTAS.EVIDENCIA[Int]", "ORDEN[Int]"],["TBL_CUSTOM_VINDGROUP_PREGUNTAS.ID_INSTANCIA" => $INSTANCIA,"TBL_CUSTOM_VINDGROUP_PREGUNTAS.ID_PROYECTO" => $id_proyecto, "TBL_CUSTOM_VINDGROUP_PREGUNTAS.ACTIVO" => 1, "ORDER" => "ORDEN"]);
        foreach ($response["PREGUNTAS_TECNICO"] as $key => $p) {
            $respuesta = $database->get("TBL_CUSTOM_VINDGROUP_RESPUESTAS", ["ID(ID_RESPUESTA)[Int]", "RESPUESTA", "EVIDENCIA(EVIDENCIA_RESPUESTA)"], ["ID_INSTANCIA" => $INSTANCIA, "ID_PREGUNTA" => $p["ID_PREGUNTA"], "ID_TECNICO" =>$id_tecnico]);
            if($respuesta) {
                $response["PREGUNTAS_TECNICO"][$key]["ID_RESPUESTA"] = $respuesta["ID_RESPUESTA"];
                $response["PREGUNTAS_TECNICO"][$key]["RESPUESTA"] = $respuesta["RESPUESTA"];
                $response["PREGUNTAS_TECNICO"][$key]["EVIDENCIA_RESPUESTA"] = $respuesta["EVIDENCIA_RESPUESTA"];
            }else {
                $response["PREGUNTAS_TECNICO"][$key]["ID_RESPUESTA"] = null;
                $response["PREGUNTAS_TECNICO"][$key]["RESPUESTA"] = '';
                $response["PREGUNTAS_TECNICO"][$key]["EVIDENCIA_RESPUESTA"] = null;
            }
        }
        $response["HORAS"] = $database->select("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS",["ID[Int]","ID_ACTIVIDAD[Int]","HORA_INICIO","HORA_FIN","CONCEPTO","MOTIVO"], ["ID_ACTIVIDAD[!]" => NULL, "ARCHIVADO" => 0 , "ACTIVO"=> 1]);
        //var_dump($database->last());
        // FECHA HOY

        $response["HORAS_PROYECTO"] = $database->select("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS",["ID[Int]","ID_PROYECTO[Int]","HORA_INICIO","HORA_FIN","CONCEPTO","MOTIVO","FECHA"], ["ID_PROYECTO" => $id_proyecto,"HORA_INICIO[!]" => "00:00:00",  "ARCHIVADO" => 0 , "ACTIVO"=> 1]);
    /*  var_dump($horas_proyecto);
        var_dump($database->last()); */
        $response["TECNICOS"] = $database->select("TBL_CUSTOM_VINDGROUP_TECNICOS",["[><]TBL_CUSTOM_VINDGROUP_PROYECTO_TECNICOS" => ["ID" => "ID_TECNICO"]],["NOMBRE","ID_PROYECTO",],["ID_PROYECTO" => $id_proyecto]);
    
        $fechas1 = $database->select("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_DIARIAS_BITACORA",["FECHA","ID_PROYECTO"],["ID_PROYECTO" => $id_proyecto, "FECHA[!]" => NULL, "ACTIVIDAD" =>
        "Salida de parque","HORA_INICIO[!]" => NULL, "HORA_INICIO[!]" => "00:00:00", "ORDER" => "FECHA" , "FECHA[>=]" => '2022-05-23']);
        
        //var_dump($fechas1);
        $fechas2 = $database->select("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS",["FECHA","ID_PROYECTO"],["ID_PROYECTO" => $id_proyecto, "FECHA[!]" => NULL, "HORA_INICIO[!]" => NULL, "HORA_INICIO[!]" => "00:00:00", "ORDER" => "FECHA" , "FECHA[>=]" => '2022-05-23']);
        //MERGE ARRAYS
        $fechas = array_merge($fechas1,$fechas2);
        //array_unique
    
        $firmas = $database->select("TBL_CUSTOM_VINDGROUP_REPORTES_FIRMA",["FECHA","ID_PROYECTO"],["ID_PROYECTO" => $id_proyecto,"ARCHIVADO" => 0]);
        //array_unique
        $firmas = array_unique($firmas, SORT_REGULAR);
        
        //quitar las fechas que ya estan en la bitacora
        foreach ($fechas as $key => $f) {
            foreach ($firmas as $key2 => $f2) {
                if($f["FECHA"] == $f2["FECHA"] && $f["ID_PROYECTO"] == $f2["ID_PROYECTO"]) {
                    unset($fechas[$key]);
                }
            }
        }
        $response["FECHA_SIN_FIRMAS"] = [];
        foreach ($fechas as $key => $f) {
            // push
            array_push($response["FECHA_SIN_FIRMAS"], $f);
        }
        $fechas = array_unique($response["FECHA_SIN_FIRMAS"], SORT_REGULAR);       
    //var_dump($fechas);

        print_r(json_encode($response));
    }, $entidad."_get_all_dataBy_tecnico_2");


// =================================================================================
// ========================== [VND01] AEROGENERADORES ==============================
// =================================================================================


// ========================== GET SINGLE AEROGENERADOR =============================
    $get_aerogenerador = new GetByDBOperation("TBL_CUSTOM_VINDGROUP_AEROGENERADORES");
    $get_aerogenerador->columns = "*";
    $get_aerogenerador->where = ["ID_INSTANCIA" => $INSTANCIA, "ID" => $_REQUEST["aerogenerador"]];
    $router->map('GET',"$entidad/aerogenerador/", function() {
        global $get_aerogenerador;
        $response = $get_aerogenerador->execute();
        print_r(json_encode($response));
    }, $entidad."_get_aerogenerador");


// ============================== UPDATE AEROGENERADOR =============================
    $update_aerogenerador = new UpdateDBOperation("TBL_CUSTOM_VINDGROUP_AEROGENERADORES", ["NOMBRE", "USUARIOS_ELEVADOR", "NUMERO_SERIE", "ULTIMA_INSPECCION", "PROXIMA_INSPECCION","DUMMY"], "ID");
    $router->map('PUT',"$entidad/aerogenerador/", function() {
        global $update_aerogenerador, $INSTANCIA;
        $bitacora = new VndOperationLog("PUT /aerogenerador/", $INSTANCIA, $_REQUEST["tecnico"], false);
        $bitacora->execute();
        $response = $update_aerogenerador->execute();
        print_r(json_encode($response));
    }, $entidad."_update_aerogenerador");
    

// ======================== UPDATE AEROGENERADOR DUMMY =============================
    $router->map('PUT', "$entidad/aerogenerador/dummy/", function(){
        global $database, $INSTANCIA;
        $bitacora = new VndOperationLog("PUT /aerogenerador/dummy/", $INSTANCIA, $_REQUEST["tecnico"], false);
        $bitacora->execute();
        $response = ["response" => "success", "message" => "Aerogenerador actualizado correctamente"];
        $database->update("TBL_CUSTOM_VINDGROUP_AEROGENERADORES",
        [
            //"ID_AEROGENERADOR" => $_REQUEST["id"],
            "NOMBRE" => $_REQUEST["nombre"],
            "DUMMY" => 0
        ], ["ID" => $_REQUEST["id"]]);
    // $response["last"] = $database -> last();
        print_r(json_encode($response));
    }, $entidad."update_aerogenerador_dummy");


// =================== PUT CHANGE AEROGENERADOR ===========================================
    $router->map('PUT', "$entidad/changeAerogenerador/",function() {
        global $database, $INSTANCIA,$response, $seleccionado, $id_proyecto,$aerogenerador;
        $bitacora = new VndOperationLog("PUT /changeAerogenerador/", $INSTANCIA, $_REQUEST["tecnico"], false);
        $bitacora->execute();
        $json = file_get_contents("php://input"); 
        $proyecto = json_decode($json);
        $seleccionado = $_REQUEST["seleccionado"];
        $aerogenerador =$proyecto->ID;
        $id_proyecto = $proyecto->PROYECTO;
        $response = ["response" => "success", "message" => "aerogeneador cambiado"];
        /* $response["selecionado"]=$seleccionado;
        $response["aerogenerador"]=$aerogenerador;
        $response["id_proyecto"]=$id_proyecto; */
        $database->action(function($database) {
            global $response, $seleccionado, $id_proyecto,$aerogenerador;
            $database->update("TBL_CUSTOM_VINDGROUP_PROYECTO_AEROGENERADORES",["ID_AEROGENERADOR"=>$seleccionado],["ID_PROYECTO"=>$id_proyecto,"ID_AEROGENERADOR"=>$aerogenerador]);
            if ($database->error()[1] > 0) {
                $response = ["response" => "error", "message" => "No se actualizaron registro1(s)", "error" => $database->error()[2]];
                return false;
            }
            $database->update("TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES",["ID_AEROGENERADOR"=>$seleccionado],["ID_PROYECTO"=>$id_proyecto,"ID_AEROGENERADOR"=>$aerogenerador]);
            
            if ($database->error()[1] > 0) {
                $response = ["response" => "error", "message" => "No se actualizaron registro1(s)", "error" => $database->error()[2]];
                return false;
            }
            $database->update("TBL_CUSTOM_VINDGROUP_ACTIVIDADES",["ID_AEROGENERADOR"=>$seleccionado],["ID_PROYECTO"=>$id_proyecto,"ID_AEROGENERADOR"=>$aerogenerador]);
            if ($database->error()[1] > 0) {
                $response = ["response" => "error", "message" => "No se actualizaron registro1(s)", "error" => $database->error()[2]];
                return false;
            }
        });    

    
      print_r(json_encode($response));
    }, $entidad."_change_aerogenerador");



// =================================================================================
// ============================ [VND02] ACTIVIDADES ================================
// =================================================================================


// ===================== UPDATE ACTIVIDAD FINALIZADA_EN_TIEMPO =====================
	$router->map( 'PUT', "$entidad/actividad/finalizada_en_tiempo/", function(){
		global $database, $INSTANCIA;
        $bitacora = new VndOperationLog("PUT /actividad/finalizada_en_tiempo/", $INSTANCIA, $_REQUEST["tecnico"], false);
        $bitacora->execute();

		$response = ["response" => "success", "message" => "Dato(s) Actualizado(s)"];
        $database->update("TBL_CUSTOM_VINDGROUP_ACTIVIDADES", ["FINALIZADA_EN_TIEMPO" => "T"], [ "ID" => $_REQUEST["actividad"], "ID_INSTANCIA" => $INSTANCIA]);
        if ($database->error()[1] > 0) {
			$response = ["response" => "error", "message" => "No se actualizaron registro(s)", "error" => $database->error()[2]];
		}	
		print_r(json_encode($response));
	}, $entidad."_update_actividad_finalizada_en_tiempo");


// ================= UPDATE ACTIVIDAD DATOS NO FINALIZADA_EN_TIEMPO ================
	$router->map( 'PUT', "$entidad/actividad/", function(){
		global $database, $INSTANCIA;
        $bitacora = new VndOperationLog("PUT /actividad/", $INSTANCIA, $_REQUEST["tecnico"], false);
        $bitacora->execute();

        $id_tecnico= $_REQUEST["tecnico"];
		$response = ["response" => "success", "message" => "Dato(s) Actualizado(s)"];
        $json = file_get_contents("php://input"); 
        $actividad = json_decode($json);
        if($actividad->NUEVO == null or $actividad->NUEVO == 0) {
            // Coinciden fechas del json y el registro
            if($database->has("TBL_CUSTOM_VINDGROUP_ACTIVIDADES",["ID" => $actividad->ID, "ID_INSTANCIA" => $INSTANCIA, "FECHA" => $actividad->FECHA])){
                $database->update("TBL_CUSTOM_VINDGROUP_ACTIVIDADES", 
                    [   
                        "HORA_INICIO" => $actividad->HORA_INICIO,
                        "HORA_FIN" => $actividad->HORA_FIN,
                        "COMENTARIOS" => $actividad->COMENTARIOS,
                        "ID_TECNICO" => $id_tecnico,
                    ], 
                    [ 
                        "ID" => $actividad->ID,
                        "ID_INSTANCIA" => $INSTANCIA,
                        "FECHA" => $actividad->FECHA,
                    ]
                );
                $response["ID"]=0;
            } //no coinciden fechas, pero la hora de inicio es 00:00
            else if($database->has("TBL_CUSTOM_VINDGROUP_ACTIVIDADES",["ID" => $actividad->ID, "ID_INSTANCIA" => $INSTANCIA, "HORA_INICIO" => "00:00"])) {
                $database->update("TBL_CUSTOM_VINDGROUP_ACTIVIDADES", 
                    [   
                        "HORA_INICIO" => $actividad->HORA_INICIO,
                        "HORA_FIN" => $actividad->HORA_FIN,
                        "COMENTARIOS" => $actividad->COMENTARIOS,
                        "ID_TECNICO" => $id_tecnico,
                        "FECHA" => $actividad->FECHA,
                    ], 
                    [ 
                        "ID" => $actividad->ID,
                        "ID_INSTANCIA" => $INSTANCIA,
                    ]
                );
                $response["ID"]=0;
            } //la hora de inicio no es 00:00, inserta nuevo
            else {
                $database->insert("TBL_CUSTOM_VINDGROUP_ACTIVIDADES", 
                    [   
                        "FECHA" => $actividad->FECHA,
                        "HORA_INICIO" => $actividad->HORA_INICIO,
                        "HORA_FIN" => $actividad->HORA_FIN,
                        "COMENTARIOS" => $actividad->COMENTARIOS,
                        "ID_TECNICO" => $id_tecnico,
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_PROYECTO" => $actividad->ID_PROYECTO,
                        "ACTIVIDAD" => $actividad->ACTIVIDAD,
                        "ID_AEROGENERADOR" => $actividad->ID_AEROGENERADOR,
                        "ORDEN" => $actividad->ORDEN,
                        "EVIDENCIA" => $actividad->EVIDENCIA,
                    ]
                );
                $response["ID"]=$database->id();
            }
            
        } //insert
        else {
            $database->insert("TBL_CUSTOM_VINDGROUP_ACTIVIDADES", 
                [   
                    "FECHA" => $actividad->FECHA,
                    "HORA_INICIO" => $actividad->HORA_INICIO,
                    "HORA_FIN" => $actividad->HORA_FIN,
                    "COMENTARIOS" => $actividad->COMENTARIOS,
                    "ID_TECNICO" => $id_tecnico,
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_PROYECTO" => $actividad->ID_PROYECTO,
                    "ACTIVIDAD" => $actividad->ACTIVIDAD,
                    "ID_AEROGENERADOR" => $actividad->ID_AEROGENERADOR,
                    "ORDEN" => $actividad->ORDEN,
                    "EVIDENCIA" => $actividad->EVIDENCIA,
                    
                ]
            );
            $response["ID"]=$database->id();
        }

        if ($database->error()[1] > 0) {
			$response = ["response" => "error", "message" => "No se actualizaron registro(s)", "error" => $database->error()[2]];
		}	
        //$reponse["last"]= $database->last();
		print_r(json_encode($response));
	}, $entidad."_update_actividad_no_finalizada_en_tiempo");


// =================================================================================
// ======================= [VND03] ACTIVIDADES BITACORA ============================
// =================================================================================


// ========================== UPDATE ACTIVIDAD BITACORA=============================
	$router->map( 'PUT', "$entidad/actividad_bitacora/", function(){
		global $database, $INSTANCIA;
        $bitacora = new VndOperationLog("PUT /actividad_bitacora/", $INSTANCIA, $_REQUEST["tecnico"], false);
        $bitacora->execute();
        $id_tecnico= $_REQUEST["tecnico"];
		$response = ["response" => "success", "message" => "Dato(s) Actualizado(s)"];
        $json = file_get_contents("php://input"); 
        $actividad = json_decode($json);
        if($actividad->FECHA) {
            $fecha = $actividad->FECHA;
        } else {
            $fecha = date("Y-m-d");
        }
        if($actividad->NUEVO == 0){
        
        $database->update("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_DIARIAS_BITACORA", 
            [   
                "HORA_INICIO" => $actividad->HORA_INICIO,
                "HORA_FIN" => $actividad->HORA_FIN,
                "FECHA" => $fecha,
                "COMENTARIOS" => $actividad->COMENTARIOS,
                "ID_TECNICO" => $id_tecnico,
            ], 
            [ 
                "ID" => $actividad->ID,
                "ID_INSTANCIA" => $INSTANCIA
            ]
        );
        }else{
            $database->insert("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_DIARIAS_BITACORA", 
                [   
                    "HORA_INICIO" => $actividad->HORA_INICIO,
                    "HORA_FIN" => $actividad->HORA_FIN,
                    "ACTIVIDAD" => $actividad->ACTIVIDAD,
                    "ID_PROYECTO" => $actividad->ID_PROYECTO,
                    "FECHA" => $fecha,
                    "COMENTARIOS" => $actividad->COMENTARIOS,
                    "ID_TECNICO" => $id_tecnico,
                    "ID_INSTANCIA" => $INSTANCIA
                ]
            );
        }
        if ($database->error()[1] > 0) {
			$response = ["response" => "error", "message" => "No se actualizaron registro(s)", "error" => $database->error()[2]];
		}	
        $response["last"]= $database->last();
		print_r(json_encode($response));
	}, $entidad."_update_actividad_bitacora");


// =================================================================================
// =========================== [VND04] HORAS STAND BY ==============================
// =================================================================================


// ============================ INSERT HORAS STAND BY ==============================
	$router->map( 'POST', "$entidad/standby/", function(){
		global $database, $INSTANCIA;
        $bitacora = new VndOperationLog("POST /standby/", $INSTANCIA, $_REQUEST["tecnico"], false);
        $bitacora->execute();
       // $id_tecnico= $_REQUEST["tecnico"];
		$response = ["response" => "success", "message" => "Dato(s) Actualizado(s)"];
        $json = file_get_contents("php://input"); 
        $actividad = json_decode($json);
        if( $actividad-> ID_REAL  != null){
            $database-> update(
                "TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS",
                [
                    "ARCHIVADO" => 1, 
                ],
                [
                    "ID" => $actividad->ID_REAL,
                ]
            );
           
        }else{
            $actividad->ARCHIVADO == null  || $actividad->ARCHIVADO == 0 ? $archivado = 0 : $archivado = 1;
 
            $database->insert("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS", 
                [   
                    //"FECHA" => $actividad->FECHA,
                    "ID_ACTIVIDAD" => $actividad->ID,
                    "HORA_INICIO" => $actividad->HORA_INICIO,
                    "HORA_FIN" => $actividad->HORA_FIN,
                    "CONCEPTO" => $actividad->COMENTARIOS,
                    "MOTIVO" => $actividad->MOTIVO,
                    "ARCHIVADO" => $archivado,
                    //"ID_TECNICO" => $id_tecnico,
                ]
            );
        }
        
        if ($database->error()[1] > 0) {
			$response = ["response" => "error", "message" => "No se actualizaron registro(s)", "error" => $database->error()[2]];
		}
        $response["last"] = $database->last();	
		print_r(json_encode($response));
	}, $entidad."_insert_standby");


// ======================== INSERT HORAS STAND BY PROYECTO =========================
	$router->map( 'POST', "$entidad/standbyProyecto/", function(){
		global $database, $INSTANCIA;
        $bitacora = new VndOperationLog("POST /standbyProyecto/", $INSTANCIA, $_REQUEST["tecnico"], false);
        $bitacora->execute();
       // $id_tecnico= $_REQUEST["tecnico"];
		$response = ["response" => "success", "message" => "Dato(s) Actualizado(s)"];
        $json = file_get_contents("php://input"); 
        $actividad = json_decode($json);
       // var_dump($actividad);
       if($actividad->FECHA) {
        $fecha = $actividad->FECHA;
    } else {
        $fecha = date("Y-m-d");
    }
        if( $actividad-> ID_REAL  != null){
            $database-> update(
                "TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS",
                [
                    "ARCHIVADO" => 1, 
                ],
                [
                    "ID" => $actividad->ID_REAL,
                ]
            );
           
        }else{
            $actividad->ARCHIVADO == null  || $actividad->ARCHIVADO == 0 ? $archivado = 0 : $archivado = 1;
        $database->insert("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_HORAS_NO_TRABAJADAS", 
            [   
                //"FECHA" => $actividad->FECHA,
                "ID_PROYECTO" => $actividad->ID,
                "HORA_INICIO" => $actividad->HORA_INICIO,
                "HORA_FIN" => $actividad->HORA_FIN,
                "CONCEPTO" => $actividad->COMENTARIOS,
                "MOTIVO" => $actividad->MOTIVO,
                "FECHA" => $fecha ,
                "ARCHIVADO" => $archivado,
                //"ID_TECNICO" => $id_tecnico,
            ]
        );
    }
        
        if ($database->error()[1] > 0) {
			$response = ["response" => "error", "message" => "No se actualizaron registro(s)", "error" => $database->error()[2]];
		}
       
		print_r(json_encode($response));
	}, $entidad."_insert_standby_Proyecto");


// =================================================================================
// ============================== [VND05] PREGUNTAS ==================================
// =================================================================================


// ====== GET ALL PREGUNTAS-AEROGENERADOR JOIN RESPUESTAS BY PROYECTO-TECNICO ====== 
    $get_vindgroup_preguntas_by_aerogenerador_proyecto = new GetDBOperation("TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES");
    $get_vindgroup_preguntas_by_aerogenerador_proyecto->columns = ["TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.ID(ID_PREGUNTA_AEROGENERADOR)[Int]","ID_AEROGENERADOR[Int]","ID_PROYECTO[Int]","TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.PREGUNTA(PREGUNTA_AEROGENERADOR)", "TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.TIPO_PREGUNTA(TIPO_PREGUNTA_AEROGENERADOR)", "TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.EVIDENCIA(EVIDENCIA_AEROGENERADOR)[Int]", "ORDEN[Int]", "TIPO_EVIDENCIA"];
    $get_vindgroup_preguntas_by_aerogenerador_proyecto->where = ["TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.ID_INSTANCIA" => $INSTANCIA,"TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.ID_PROYECTO" => $_REQUEST["proyecto"], "TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES.ID_AEROGENERADOR" => $_REQUEST["aerogenerador"], "ACTIVO" => 1, "ORDER" => "ORDEN"];
    $router->map( 'GET', "$entidad/preguntas_by_proyecto_aeronerador/", function(){
        global $get_vindgroup_preguntas_by_aerogenerador_proyecto, $database, $INSTANCIA;
        $response = $get_vindgroup_preguntas_by_aerogenerador_proyecto->execute();
        $preguntas = $response["response"] === "success" ? $response["data"] : [];
        foreach ($preguntas as $key => $p) {
            $respuesta = $database->get("TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES", ["ID(ID_RESPUESTA_AEROGENERADOR)[Int]", "ID_PARTE[Int]", "RESPUESTA(RESPUESTA_AEROGENERADOR)", "COMENTARIOS(COMENTARIOS_AEROGENERADOR)"], ["ID_INSTANCIA" => $INSTANCIA, "ID_PREGUNTA" => $p["ID_PREGUNTA_AEROGENERADOR"]]);
            $preguntas[$key]["ID_PARTE"] = $respuesta["ID_PARTE"];
            $preguntas[$key]["COMENTARIOS_AEROGENERADOR"] = $respuesta["COMENTARIOS_AEROGENERADOR"];
            $preguntas[$key]["EVIDENCIAS_CANTIDAD"] = $database->count("TBL_CUSTOM_VINDGROUP_RES_AEROGENERADORES_EVIDENCIAS",  ["ID_INSTANCIA" => $INSTANCIA, "ID_RESPUESTA_AEROGENERADOR" => $respuesta["ID_RESPUESTA_AEROGENERADOR"] ]);
            if($respuesta) {
                $preguntas[$key]["ID_RESPUESTA_AEROGENERADOR"] = $respuesta["ID_RESPUESTA_AEROGENERADOR"];
                $preguntas[$key]["RESPUESTA_AEROGENERADOR"] = $respuesta["RESPUESTA_AEROGENERADOR"];
            }else {
                $preguntas[$key]["ID_RESPUESTA_AEROGENERADOR"] = null;
                $preguntas[$key]["RESPUESTA_AEROGENERADOR"] = '';
            }
        }
        if (count($preguntas) > 0) $response["data"] = $preguntas;
        print_r(json_encode($response));
    }, $entidad."_get_vindgroup_preguntas_by_aerogenerador_proyecto");


// =================================================================================
// ============================= [VND06] RESPUESTAS ================================
// =================================================================================


// ========================== INSERT/UPDATE RESPUESTAS ============================= 
    $router->map( 'POST', "$entidad/respuestas/", function() {
        global $database, $INSTANCIA, $response, $respuestas;
        $bitacora = new VndOperationLog("POST /respuestas/", $INSTANCIA, $_REQUEST["tecnico"], false);
        $bitacora->execute();
		$response = ["response" => "success", "message" => "Dato(s) Registrado(s)"];
        $json = file_get_contents("php://input"); 
        $respuestas = json_decode($json);
        $database->action(function($database) {
            global $INSTANCIA, $response, $respuestas;
            foreach ($respuestas as $key => $respuesta) {
                if(is_null($respuesta->ID_RESPUESTA)) {
                    $database->insert("TBL_CUSTOM_VINDGROUP_RESPUESTAS", 
                        [
                            "ID_INSTANCIA" => $INSTANCIA,
                            "ID_TECNICO" => $_REQUEST["tecnico"],
                            "ID_PREGUNTA" => $respuesta->ID_PREGUNTA,
                            "EVIDENCIA" => $respuesta->EVIDENCIA,
                            "RESPUESTA" => $respuesta->RESPUESTA
                        ]
                    );
                    if ($database->error()[1] > 0) {
                        $response = ["response" => "error", "message" => "No se actualizaron registro(s)", "error" => $database->error()[2]];
                        return false;
                    }
                }else if( is_numeric($respuesta->ID_RESPUESTA)) {
                    $database->update("TBL_CUSTOM_VINDGROUP_RESPUESTAS", 
                        [
                            "RESPUESTA" => $respuesta->RESPUESTA,
                            "EVIDENCIA" => $respuesta->EVIDENCIA ? $respuesta->EVIDENCIA : '',
                        ],
                        [
                            "ID" => $respuesta->ID_RESPUESTA,
                            "ID_TECNICO" => $_REQUEST["tecnico"],
                            "ID_PREGUNTA" => $respuesta->ID_PREGUNTA,
                            "ID_INSTANCIA" => $INSTANCIA,
                        ]
                    );
                    if ($database->error()[1] > 0) {
                        $response = ["response" => "error", "message" => "No se actualizaron registro(s)", "error" => $database->error()[2]];
                        return false;
                    }
                }
            }	
        });
        print_r(json_encode($response));
    }, $entidad."_insert_vindgroup_respuestas"); 


// ================================= UPDATE RESPUESTA ============================== 
    $update_vindgroup_respuesta = new UpdateDBOperation("TBL_CUSTOM_VINDGROUP_RESPUESTAS", ["EVIDENCIA"], "ID");
    $router->map( 'PUT', "$entidad/respuesta/", function(){
        global $update_vindgroup_respuesta, $INSTANCIA;
        $bitacora = new VndOperationLog("PUT /respuesta/", $INSTANCIA, $_REQUEST["tecnico"], false);
        $bitacora->execute();
        $response = $update_vindgroup_respuesta->execute();
        print_r(json_encode($response));
    }, $entidad."_update_vindgroup_respuesta");

// ==================== INSERT/UPDATE RESPUESTAS-AEROGENERADOR =====================
    $router->map( 'POST', "$entidad/respuestas/aerogenerador/", function() {
        global $database, $INSTANCIA, $response, $respuestas;
        $bitacora = new VndOperationLog("POST /respuestas/aerogenerador/", $INSTANCIA, $_REQUEST["tecnico"], false);
        $bitacora->execute();
        $response = ["response" => "success", "message" => "Dato(s) Registrado(s)"];
        $json = file_get_contents("php://input"); 
        $respuestas = json_decode($json);
        $database->action(function($database) {
            global $INSTANCIA, $response, $respuestas;
            foreach ($respuestas as $key => $respuesta) {
                $database->update("TBL_CUSTOM_VINDGROUP_PREGUNTAS_AEROGENERADORES", 
                    [
                        "TIPO_PREGUNTA" => $respuesta->TIPO_PREGUNTA,
                    ],
                    [
                        "ID" => $respuesta->ID_PREGUNTA_AEROGENERADOR,
                        "ID_INSTANCIA" => $INSTANCIA,
                    ]
                );
                if ($database->error()[1] > 0) {
                    $response = ["response" => "error", "message" => "No se actualizaron registro(s)", "error" => $database->error()[2]];
                    return false;
                }
                if($database->has("TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES",["ID_PREGUNTA" => $respuesta->ID_PREGUNTA_AEROGENERADOR])) {
                    $database->update("TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES", 
                        [
                            "ID_PARTE" => $respuesta->ID_PARTE,
                            "ID_TECNICO" => $_REQUEST["tecnico"],
                            "RESPUESTA" => $respuesta->RESPUESTA_AEROGENERADOR,
                            "COMENTARIOS" => $respuesta->COMENTARIOS,
                            "CORRECTIVOS" => $respuesta->CORRECTIVOS,
                        ],
                        [
                            "ID_PREGUNTA" => $respuesta->ID_PREGUNTA_AEROGENERADOR,
                            "ID_INSTANCIA" => $INSTANCIA,
                        ]
                    );
                    if ($database->error()[1] > 0) {
                        $response = ["response" => "error", "message" => "No se actualizaron registro(s)", "error" => $database->error()[2]];
                        return false;
                    }
                }
                else if(is_null($respuesta->ID_RESPUESTA_AEROGENERADOR)) {
                    $database->insert("TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES", 
                        [
                            "ID_INSTANCIA" => $INSTANCIA,
                            "ID_PARTE" => $respuesta->ID_PARTE,
                            "ID_PREGUNTA" => $respuesta->ID_PREGUNTA_AEROGENERADOR,
                            "ID_TECNICO" => $_REQUEST["tecnico"],
                            "RESPUESTA" => $respuesta->RESPUESTA_AEROGENERADOR,
                            "COMENTARIOS" => $respuesta->COMENTARIOS,
                            "CORRECTIVOS" => $respuesta->CORRECTIVOS,
                        ]
                    );
                    if ($database->error()[1] > 0) {
                        $response = ["response" => "error", "message" => "No se actualizaron registro(s)", "error" => $database->error()[2]];
                        return false;
                    }
                }else if( is_numeric($respuesta->ID_RESPUESTA_AEROGENERADOR)) {
                    $database->update("TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES", 
                        [
                            "ID_PARTE" => $respuesta->ID_PARTE,
                            "ID_TECNICO" => $_REQUEST["tecnico"],
                            "RESPUESTA" => $respuesta->RESPUESTA_AEROGENERADOR,
                            "COMENTARIOS" => $respuesta->COMENTARIOS,
                            "CORRECTIVOS" => $respuesta->CORRECTIVOS,
                        ],
                        [
                            "ID" => $respuesta->ID_RESPUESTA_AEROGENERADOR,
                            "ID_PREGUNTA" => $respuesta->ID_PREGUNTA_AEROGENERADOR,
                            "ID_INSTANCIA" => $INSTANCIA,
                        ]
                    );
                    if ($database->error()[1] > 0) {
                        $response = ["response" => "error", "message" => "No se actualizaron registro(s)", "error" => $database->error()[2]];
                        return false;
                    }
                }
            }	
        });
        print_r(json_encode($response));
    }, $entidad."_insert_vindgroup_respuestas_aerogenerador"); 


// ======================= UPDATE RESPUESTA-AEROGENERADOR ==========================
    $update_vindgroup_respuesta_aerogenerador = new UpdateDBOperation("TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES", ["EVIDENCIA"], "ID");
    $router->map( 'PUT', "$entidad/respuesta/aerogenerador/", function() {
        global $update_vindgroup_respuesta_aerogenerador, $INSTANCIA;
        $bitacora = new VndOperationLog("PUT /respuesta/aerogenerador/", $INSTANCIA, $_REQUEST["tecnico"], false);
        $bitacora->execute();
        $response = $update_vindgroup_respuesta_aerogenerador->execute();
        print_r(json_encode($response));
    }, $entidad."_update_vindgroup_respuesta_aerogenerador");


// =================================================================================
// ============================= [VND07] EVIDENCIAS ================================
// =================================================================================


// ========================= GET EVIDENCIAS BY ACTIVIDAD ===========================
$get_evidencias_by_actividad = new GetDBOperation("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_EVIDENCIAS");
$get_evidencias_by_actividad->columns = ["ID(ID_EVIDENCIA)[Int]","EVIDENCIA"];
$get_evidencias_by_actividad->where = ["ID_INSTANCIA" => $INSTANCIA, "ID_ACTIVIDAD" => $_REQUEST["actividad"], "ARCHIVADO" => 0, "ORDER" => ["ID" => "DESC"]];
$router->map('GET',"$entidad/evidencias_by_actividad/", function() {
    global $get_evidencias_by_actividad, $database;
    $response = $get_evidencias_by_actividad->execute();
    $response['last'] = $database->last();
    print_r(json_encode($response));
}, $entidad."_get_evidencias_by_actividad");


// ========================== GET EVIDENCIAS BY RESPUESTA ==========================
$router->map('GET',"$entidad/evidencias_by_respuesta/", function() {
    global $INSTANCIA, $database;
    $response= ["response" => "success", "message" => "Dato(s) obtenido(s)"];
    $id_respuesta = $database->get("TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES","ID", ["ID_INSTANCIA" => $INSTANCIA, "ID_PREGUNTA" => $_REQUEST['pregunta']]);
    $evidencias = $database->select("TBL_CUSTOM_VINDGROUP_RES_AEROGENERADORES_EVIDENCIAS",["ID(ID_EVIDENCIA)[Int]","EVIDENCIA"],["ID_INSTANCIA" => $INSTANCIA, "ID_RESPUESTA_AEROGENERADOR" => $id_respuesta, "ARCHIVADO" => 0]);
    $response['data'] = $evidencias;
    print_r(json_encode($response));
}, $entidad."_get_evidencias_by_respuesta");


// ======================= UPLOAD EVIDENCIAS DE UNA ACTIVIDAD =======================
$router->map( 'POST', "$entidad/actividad/evidencias/upload/", function(){
    global $database, $INSTANCIA, $global_repopath;

    $bitacora = new VndOperationLog("POST /actividad/evidencias/upload/", $INSTANCIA, $_REQUEST["tecnico"], false);
    $bitacora->execute();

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
                $insert_carpeta_archivo = new InsertDBOperation("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_EVIDENCIAS", []);
                $insert_carpeta_archivo->add_external_value("ID_ACTIVIDAD", $_POST["actividad"]);
                $insert_carpeta_archivo->add_external_value("ID_INSTANCIA", $INSTANCIA);
                $insert_carpeta_archivo->add_external_value("EVIDENCIA", $fileName);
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
}, $entidad."upload_vindgroup_actividad_evidencias_upload");


// ============================== DELETE EVIDENCIA =================================
$router->map('DELETE',"$entidad/evidencia/", function() {
    global $INSTANCIA, $database;
    $bitacora = new VndOperationLog("DELETE /evidencia/", $INSTANCIA, $_REQUEST["tecnico"], false);
    $bitacora->execute();
    $response= ["response" => "success", "message" => "Datos actualizados"];
    $database->update("TBL_CUSTOM_VINDGROUP_ACTIVIDADES_EVIDENCIAS", ["ARCHIVADO" => 1], ["ID_INSTANCIA" => $INSTANCIA, "ID" => $_REQUEST['evidencia']]);
    if ($database->error()[2]) { //error en db
        $response= ["response" => "error", "message" => "Error al actualizar los datos", "errors" => $database->error()[2]];
    }
    print_r(json_encode($response));
}, $entidad."_delete_vindgroup__evidencia");


// =============== UPLOAD EVIDENCIAS DE UNA RESPUESTA AEROGENERADOR  =============== 
$router->map( 'POST', "$entidad/respuesta_aerogenerador/evidencias/upload/", function(){
    global $database, $INSTANCIA, $global_repopath, $fileName, $response, $respuesta;
    $bitacora = new VndOperationLog("POST /respuesta_aerogenerador/evidencias/upload/", $INSTANCIA, $_REQUEST["tecnico"], false);
    $bitacora->execute();
    
    $json = file_get_contents("php://input"); 
    $respuesta = json_decode($json);

    $database->action(function($database) {
        global $INSTANCIA, $global_repopath, $fileName, $response, $respuesta;

        $idRespuesta = $respuesta->ID_RESPUESTA_AEROGENERADOR;
        $idRes = $database->get("TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES","ID",["ID_INSTANCIA" => $INSTANCIA,"ID_PREGUNTA" => $respuesta->ID_PREGUNTA_AEROGENERADOR]);
        if($idRespuesta == '' && $idRes) $idRespuesta = $idRes;
        if($idRespuesta == '') {
            $database->insert("TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES", 
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_PARTE" => $respuesta->ID_PARTE == 'null' ? null : $respuesta->ID_PARTEID_PARTE ,
                    "ID_TECNICO" => $respuesta->ID_TECNICO,
                    "ID_PREGUNTA" => $respuesta->ID_PREGUNTA_AEROGENERADOR,
                    "RESPUESTA" => $respuesta->RESPUESTA_AEROGENERADOR,
                    "COMENTARIOS" => $respuesta->COMENTARIOS_AEROGENERADOR
                ]
            );
            $idRespuesta = $database->id();
            if ($database->error()[1] > 0) {
                $response = ["response" => "error", "message" => "No se actualizaron registro1(s)", "error" => $database->error()[2]];
                return false;
            }
        }else {
            $database->update("TBL_CUSTOM_VINDGROUP_RESPUESTAS_AEROGENERADORES", 
                [
                    "ID_PARTE" => $respuesta->ID_PARTE == 'null' ? null : $respuesta->ID_PARTE,
                    "ID_TECNICO" => $respuesta->ID_TECNICO,
                    "RESPUESTA" => $respuesta->RESPUESTA_AEROGENERADOR,
                    "COMENTARIOS" => $respuesta->COMENTARIOS_AEROGENERADOR
                ],
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID" => $idRespuesta,
                    "ID_PREGUNTA" => $respuesta->ID_PREGUNTA_AEROGENERADOR,
                ]
            );
            if ($database->error()[1] > 0) {
                $response = ["response" => "error", "message" => "No se actualizaron registro1(s)", "error" => $database->error()[2]];
                return false;
            }
        }

        $error = false;
        foreach ($respuesta->EVIDENCIAS_A_INSERTAR as $key => $value) {
            $database->insert("TBL_CUSTOM_VINDGROUP_RES_AEROGENERADORES_EVIDENCIAS", 
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_RESPUESTA_AEROGENERADOR" => $idRespuesta,
                    "EVIDENCIA" => $value
                ]
            );
            if ($database->error()[1] > 0) {
                $response = ["response" => "error", "message" => "No se actualizaron registro2(s)", "error" => $database->error()[2]];
                $error = true;
            }
        }
        if($error) {
            return false;
        }

    });
    if($response["response"] == "error") {
        echo json_encode($response);
        die();
    }
    $response["response"] = "ok";
    $response["message"] = "El archivo se ha guardado correctamente";
    $response["filename"] = $fileName;
    echo json_encode($response);
           
}, $entidad."upload_vindgroup_respuesta_aerogenerador_evidencias_upload");


// =========================== DELETE EVIDENCIA RESPUESTA ==========================
$router->map('DELETE',"$entidad/respuesta/evidencia/", function() {
    global $INSTANCIA, $database;
    $bitacora = new VndOperationLog("DELETE /respuesta/evidencia/", $INSTANCIA, $_REQUEST["tecnico"], false);
    $bitacora->execute();
    $response= ["response" => "success", "message" => "Datos actualizados"];
    $database->update("TBL_CUSTOM_VINDGROUP_RES_AEROGENERADORES_EVIDENCIAS", ["ARCHIVADO" => 1], ["ID_INSTANCIA" => $INSTANCIA, "ID" => $_REQUEST['evidencia']]);
    if ($database->error()[2]) { //error en db
        $response= ["response" => "error", "message" => "Error al actualizar los datos", "errors" => $database->error()[2]];
    }
    print_r(json_encode($response));
}, $entidad."_delete_vindgroup_respuesta_evidencia");


// =================================================================================
// =============================== [VND99] OTRAS ===================================
// =================================================================================


// ================================ UPLOAD FIRMA ===================================
    $router->map( 'POST', "$entidad/actividad/firma/upload/", function(){
        global $database, $INSTANCIA, $global_repopath;
        $bitacora = new VndOperationLog("POST /actividad/firma/upload/", $INSTANCIA, $_REQUEST["tecnico"], false);
        $bitacora->execute();

        $output_dir = $global_repopath."/public";
        $id_proyecto = $_REQUEST["proyecto"];
        $usuario = $_REQUEST["usuario"];
        $response= array();
        $fecha = $_REQUEST["fecha"];
        $response["fecha"] = $fecha;
        if ($fecha == null || $fecha == "") {
            $fecha = date("Y-m-d");
            //$response["fecha"] = $fecha;
        }
        if(!empty($_FILES))
        {
            $ret = array();
        
                    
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
                    $database->insert("TBL_CUSTOM_VINDGROUP_REPORTES_FIRMA",
                    [
                        "ID_PROYECTO" => $id_proyecto,
                        "ARCHIVO" => $fileName,
                        "FECHA" => $fecha,
                        "ID_TECNICO"=> $usuario,
                    ]);
                    //$response["last"]=$database->last();
                    $response["response"] = "ok";
                    $response["message"] = "El archivo se ha guardado correctamente";
                    $response["filename"] = $fileName;
                    //$response["fecha"] = $fecha;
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
        else {
            print_r(json_encode(["response" => "error", "message" => "no se subieron archivos"]));
        } 
        

    }, $entidad."upload_vindgroup_upload");

?>