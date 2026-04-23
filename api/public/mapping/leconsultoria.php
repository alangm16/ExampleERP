<?php

// =============== RUTA DE SERVICIOS ==================

$entidad = "public/leconsultoria";

// ===============GET DATA CLIENTE=====================
    $router->map( 'GET', "$entidad/cliente_le/", function() {
        global $database,$INSTANCIA;
        $response["CLIENTE"] = $database->get("TBL_CUSTOM_LECONSULTORIA_CLIENTES", "*",["EMAIL"=>$_REQUEST["email"]]);
        $response["PROYECTOS"] = $database->select("TBL_CUSTOM_LECONSULTORIA_PROYECTOS", "*",["ID_CLIENTES"=>$response["CLIENTE"]["ID"], "ACTIVO" => 1, "ORDER" => ["ID" => "DESC"]]);
        foreach ($response["PROYECTOS"] as $key => $value) {
            $response["PROYECTOS"][$key]["ACTA"] = $database->has("TBL_CUSTOM_LECONSULTORIA_ACTA",["ID_PROYECTO"=>$value["ID"]]);
            $id_cuestionarios = $database->select("TBL_CUSTOM_LECONSULTORIA_CUESTIONARIOS", "ID",["ID_PROYECTO"=>$value["ID"]]);
            $secciones = $database->select("TBL_CUSTOM_LECONSULTORIA_SECCIONES", "ID",["ID_CUESTIONARIO"=>$id_cuestionarios]);
            $preguntas = $database->select("TBL_CUSTOM_LECONSULTORIA_PREGUNTAS", "ID",["ID_SECCIONES"=>$secciones]);
            $respuestas = $database->select("TBL_CUSTOM_LECONSULTORIA_RESPUESTAS", "ID",["ID_PREGUNTA"=>$preguntas]);
            /* var_dump(count($respuestas));
            var_dump(count($preguntas)); */
            /* porcentaje de avance */
            $response["PROYECTOS"][$key]["AVANCE"] = (count($respuestas)/count($preguntas))*100;
            // dos decimales
            $response["PROYECTOS"][$key]["AVANCE"] = number_format($response["PROYECTOS"][$key]["AVANCE"], 2, '.', '');
        }

        $response["last"]=$database->last();
        print_r(json_encode($response));
    },$entidad."_cliente_le");
// ==============GET PROYECTO=========================
    $router->map( 'GET', "$entidad/proyecto_le/", function() {
        global $database,$INSTANCIA;
        $response["PROYECTO"] = $database->get("TBL_CUSTOM_LECONSULTORIA_PROYECTOS", "*",["ID"=>$_REQUEST["id"]]);
       $response["ACTA"] = $database->select("TBL_CUSTOM_LECONSULTORIA_ACTA", "*",["ID_PROYECTO"=>$_REQUEST["id"]]);
       $response["CLIENTE"] = $database->get("TBL_CUSTOM_LECONSULTORIA_CLIENTES", "*",["ID"=>$response["PROYECTO"]["ID_CLIENTES"]]);
       $response["CLIENTE"]["CIUDAD"]= $database->get("TBL_SUPERADMIN_CODIGOS_POSTALES","CIUDAD",["CODIGO_POSTAL"=>$response["CLIENTE"]["CP"]]);
         $response["last"]=$database->last();
          print_r(json_encode($response));
    },$entidad."_proyecto_le");


$router->map('PUT', "$entidad/acta_le/", function()
{
    global $database, $INSTANCIA;

    $json = file_get_contents("php://input");
    $acta = json_decode($json);

    // Verifica que el ID esté presente
    if (!isset($_REQUEST["id"])) {
        http_response_code(400);
        echo json_encode([
            "response" => "error",
            "message" => "El parámetro 'id' es requerido."
        ]);
        return;
    }

    $updateResult = $database->update("TBL_CUSTOM_LECONSULTORIA_ACTA", [
        "FECHA" => date("Y-m-d"),
        "CC" => $acta->CC,
        "VIGENTE" => $acta->VIGENTE,
        "RESPONSABLE" => $acta->RESPONSABLE,
        "R_SUPLENTE"=> $acta->R_SUPLENTE,
        "COORDINADOR"=> $acta->COORDINADOR,
        "C_SUPLENTE"=> $acta->C_SUPLENTE,
        "JEFE_EDIFICIO"=> $acta->JEFE_EDIFICIO,
        "J_E_SUPLENTE"=> $acta->J_E_SUPLENTE,
        "JEFE_PISO" => $acta->JEFE_PISO,
        "J_P_SUPLENTE" => $acta->J_P_SUPLENTE,
        "JEFE_AUXILIOS" => $acta->JEFE_AUXILIOS,
        "J_A_SUPLENTE" => $acta->J_A_SUPLENTE,
        "JEFE_PREVENCION" => $acta->JEFE_PREVENCION,
        "PREVENCION_SUPLENTE" => $acta->PREVENCION_SUPLENTE,
        "JEFE_EVACUACION" => $acta->JEFE_EVACUACION,
        "EVACUACION_SUPLENTE" => $acta->EVACUACION_SUPLENTE,
        "JEFE_BUSQUEDA" => $acta->JEFE_BUSQUEDA,
        "J_B_SUPLENTE" => $acta->J_B_SUPLENTE,
        "JEFE_MULTI" => $acta->JEFE_MULTI,
        "J_M_SUPLENTE" => $acta->J_M_SUPLENTE
    ], [
        "ID" => $_REQUEST["id"]
    ]);


    if ($database->error()[0] != 0) {
        $response = [
            "response" => "error",
            "message" => $database->error()[2]
        ];
    } else {
        $response = [
            "response" => "success",
            "message" => "Acta constitutiva actualizada para el proyecto."
        ];
    }

    header('Content-Type: application/json');
    echo json_encode($response);
    exit();
}, $entidad."_putacta_le");


// ==============POST ACTA ===========================
    $router->map( 'POST', "$entidad/acta_le/", function() {
        global $database,$INSTANCIA;

        $json = file_get_contents("php://input"); 
		$acta = json_decode($json);

        $database->insert("TBL_CUSTOM_LECONSULTORIA_ACTA", [
            "ID_PROYECTO" => $_REQUEST["id"],
            "FECHA" =>  date("Y-m-d"),
            "CC" => $acta->CC,
            "VIGENTE" => $acta->VIGENTE,
            "RESPONSABLE"=> $acta->RESPONSABLE,
            "R_SUPLENTE"=> $acta->R_SUPLENTE,
            "COORDINADOR"=> $acta->COORDINADOR,
            "C_SUPLENTE"=> $acta->C_SUPLENTE,
            "JEFE_EDIFICIO"=> $acta->JEFE_EDIFICIO,
            "J_E_SUPLENTE"=> $acta->J_E_SUPLENTE,
            "JEFE_PISO" => $acta->JEFE_PISO,
            "J_P_SUPLENTE" => $acta->J_P_SUPLENTE,
            "JEFE_AUXILIOS" => $acta->JEFE_AUXILIOS,
            "J_A_SUPLENTE" => $acta->J_A_SUPLENTE,
            "JEFE_PREVENCION" => $acta->JEFE_PREVENCION,
            "PREVENCION_SUPLENTE" => $acta->PREVENCION_SUPLENTE,
            "JEFE_EVACUACION" => $acta->JEFE_EVACUACION,
            "EVACUACION_SUPLENTE" => $acta->EVACUACION_SUPLENTE,
            "JEFE_BUSQUEDA" => $acta->JEFE_BUSQUEDA,
            "J_B_SUPLENTE" => $acta->J_B_SUPLENTE,
            "JEFE_MULTI" => $acta->JEFE_MULTI,
            "J_M_SUPLENTE" => $acta->J_M_SUPLENTE
        ]);      
        if($database->error()[0] != 0){
            $response["response"] = "error";
            $response["message"] = $database->error()[2];
        }else{
            $response["response"] = "success";
            $response["message"] = "Acta constitutiva creada para el proyecto.";
        }  
        print_r(json_encode($response));
    },$entidad."_acta_le");

// ===================== GET ACTA ===========================
    $router->map( 'GET', "$entidad/acta_le/", function() {
        global $database,$INSTANCIA;
        $response["ACTA"] = $database->get("TBL_CUSTOM_LECONSULTORIA_ACTA", "*",["ID"=>$_REQUEST["id"]]);
        $response["last"]=$database->last();
        print_r(json_encode($response));
    },$entidad."_get_acta_le");
// ===================== GET CUESTIONARIO ===========================
$router->map( 'GET', "$entidad/formulario/", function() {
    global $database,$INSTANCIA;
    $id = $_REQUEST["id"];
    $response["data"] = $database->select("TBL_CUSTOM_LECONSULTORIA_CUESTIONARIOS",
     "*", ["ID_PROYECTO"=>$id]);
     foreach($response["data"] as $key => $value){
        $id_cuestionarios = $value["ID"];
        $secciones = $database->select("TBL_CUSTOM_LECONSULTORIA_SECCIONES", "ID",["ID_CUESTIONARIO"=>$id_cuestionarios]);
        $preguntas = $database->select("TBL_CUSTOM_LECONSULTORIA_PREGUNTAS", "ID",["ID_SECCIONES"=>$secciones]);
        $respuestas = $database->select("TBL_CUSTOM_LECONSULTORIA_RESPUESTAS", "ID",["ID_PREGUNTA"=>$preguntas]);
        $response["data"][$key]["AVANCE"] = (count($respuestas)/count($preguntas))*100;
        // dos decimales
        $response["data"][$key]["AVANCE"] = number_format($response["data"][$key]["AVANCE"], 2, '.', '');
        
     }
    $response["last"]=$database->last();
    print_r(json_encode($response));
},$entidad."_get_cuestionario");
// ==============POST CUESTIONARIO ===========================
$router->map( 'POST', "$entidad/cuestionario/", function() {
    global $database,$INSTANCIA;
    // $json = file_get_contents("php://input"); 
    // $acta = json_decode($json);
    // $response["ACTA"] = $database->insert("TBL_CUSTOM_LECONSULTORIA_KARDEX_CUESTIONARIO", [
    //     "ID_INSTANCIA" => $INSTANCIA,
    //     "NOMBRE_CUESTIONARIO" => "4.1   DIRECTORIO DE LA UNIDAD INTERNA DE PROTECCIÓN CIVIL",
    //     "ORDEN" => 2,
    //     "ACTIVO" => 1,
       
    // ]);
    $response["last"]=$database->last();
    print_r(json_encode($response));
},$entidad."_cuestionario");

// ===================== GET PROYECTO SECCIONES ===========================
$router->map( 'GET', "$entidad/proyecto/secciones/", function() {
    global $database,$INSTANCIA;
    $id_cuestionario = $_REQUEST["id"];
    $response["SECCIONES"] = $database->select("TBL_CUSTOM_LECONSULTORIA_SECCIONES",
     "*",["ID_CUESTIONARIO"=> $id_cuestionario]);
    $response["PROYECTO"] = $database->get("TBL_CUSTOM_LECONSULTORIA_CUESTIONARIOS","*",["ID" => $id_cuestionario]);
    foreach($response["SECCIONES"] as $key => $seccion){
        $aux = $database->query("SELECT DISTINCT `CONCEPTO` FROM `TBL_CUSTOM_LECONSULTORIA_PREGUNTAS` WHERE `ID_SECCIONES` = ".$seccion["ID"])->fetchAll();
        foreach($aux as $key2 => $value){
            $response["SECCIONES"][$key]["CATEGORIAS"][$key2] = $value["CONCEPTO"];
            $response["SECCIONES"][$key]["PREGUNTAS"][$key2] = $database->select("TBL_CUSTOM_LECONSULTORIA_PREGUNTAS","*",["ID_SECCIONES"=>$seccion["ID"],"CONCEPTO"=>$value["CONCEPTO"]]);
            foreach($response["SECCIONES"][$key]["PREGUNTAS"][$key2] as $key3 => $pregunta){
                $response["SECCIONES"][$key]["PREGUNTAS"][$key2][$key3]["RESPUESTA"] = $database->get("TBL_CUSTOM_LECONSULTORIA_RESPUESTAS","RESPUESTA",["ID_PREGUNTA"=>$pregunta["ID"]]);
                if($response["SECCIONES"][$key]["PREGUNTAS"][$key2][$key3]["RESPUESTA"] == false){
                    $response["SECCIONES"][$key]["PREGUNTAS"][$key2][$key3]["RESPUESTA"] = "";
                }
            }
        }
       // var_dump($database ->last());
    }
    $response["last"]=$database->last();
    print_r(json_encode($response));
},$entidad."_get_proyecto_secciones");

// ===================== GET PROYECTO PREGUNTAS ===========================
$router->map( 'GET', "$entidad/proyecto/preguntas/", function() {
    global $database,$INSTANCIA;
    $id_cuestionario = 1;
    $response["PREGUNTAS"] = $database->query("SELECT DISTINCT `CONCEPTO` FROM `TBL_CUSTOM_LECONSULTORIA_PREGUNTAS` WHERE `ID_SECCIONES` = $id_cuestionario")->fetchAll();
    $response["last"]=$database->last();
    print_r(json_encode($response));
},$entidad."_get_proyecto_preguntas");

// ===================== POS KARDEX NO SIRVE ===========================
$router->map( 'GET', "$entidad/agregar/kardex/", function() {
    global $database,$INSTANCIA;
    $preguntas = ['UNIDAD','CANTIDAD','OBSERVACIONES'];
    $id_seccion = 4;
    $Concepto = "Lámpara para casco o mano intrínseca";
    // for ($i=0; $i < 3; $i++) { 
    //     $num = $i +1;
    //     $database->insert("TBL_CUSTOM_LECONSULTORIA_KARDEX_PREGUNTAS", [
    //         "ID_KARDEX_SECCION" => $id_seccion,
    //         "CONCEPTO" => $Concepto,
    //         "PREGUNTAS" => $preguntas[$i],
    //         "ORDEN" => $num
    //     ]);
    //     //var_dump("ID_KARDEX_SECCION: ".$id_seccion." CONCEPTO: ".$Concepto." PREGUNTAS: ".$preguntas[$i]." ORDEN: ".$num);
    // }
    $response["last"]=$database->last();
    print_r(json_encode($response));
},$entidad."_pos_kardex");
// ============== POST CUESTIONARIOS PROYECTO ===========================
$router->map( 'POST', "$entidad/cuestionario/proyecto", function() {
    global $database,$INSTANCIA;
    //CUESTIONARIOS
    $preguntas["cuestionario"] = $database->select("TBL_CUSTOM_LECONSULTORIA_KARDEX_CUESTIONARIO","*",["ACTIVO"=> 1]);

   foreach ($preguntas["cuestionario"] as $value) {
    //INSERT CUESTIONARIOS
    $database->insert("TBL_CUSTOM_LECONSULTORIA_CUESTIONARIOS", [
        "ID_INSTANCIA" => $INSTANCIA,
        "ID_PROYECTO" => 7,
        "NOMBRE" => $value["NOMBRE_CUESTIONARIO"],
        "ORDEN" => $value["ORDEN"],
    ]);
    $id_cuestionario= $database->id();
    //SECCIONES
    $preguntas["secciones"] = $database->select("TBL_CUSTOM_LECONSULTORIA_KARDEX_SECCIONES","*",["ID_KARDEX_CUESTIONARIO"=> $value["ID"]]);
    
    foreach ($preguntas["secciones"] as $value) {
        $database->insert("TBL_CUSTOM_LECONSULTORIA_SECCIONES", [
            "ID_CUESTIONARIO" => $id_cuestionario,
            "NOMBRE" => $value["NOMBRE_SECCION"],
            "ORDEN" => $value["ORDEN"],
        ]);
        $id_seccion= $database->id();
        //PREGUNTAS
        $preguntas["preguntas"] = $database->select("TBL_CUSTOM_LECONSULTORIA_KARDEX_PREGUNTAS","*",["ID_KARDEX_SECCION"=> $value["ID"]]);
        foreach ($preguntas["preguntas"] as $value) {
            $database->insert("TBL_CUSTOM_LECONSULTORIA_PREGUNTAS", [
                "ID_SECCIONES" => $id_seccion,
                "CONCEPTO" => $value["CONCEPTO"],
                "PREGUNTA" => $value["PREGUNTAS"],
                "ORDEN" => $value["ORDEN"]
            ]);
        }
    }
   }

    $response["last"]=$database->last();
    //print_r(json_encode($preguntas));
},$entidad."post_agregar_cuestionarios");
// ============== POST RESPUESTAS CUESTIONARIOS PROYECTO ===========================
$router->map( 'POST', "$entidad/proyecto/respuestas/", function() {
    global $database,$INSTANCIA;
    $json = file_get_contents("php://input"); 
    $respuestas = json_decode($json);
    $id_proyecto = $respuestas->ID_PROYECTO;
    $preguntas = $respuestas->RESPUESTAS;
    foreach ($preguntas as $value) {
        //var_dump($value);
       $aux=$value->PREGUNTAS;
       foreach ($aux as $value2) {
        foreach ($value2 as $value3) {
           $id=$value3->ID;
            $respuesta=$value3->RESPUESTA;
            
            $validar=$database->has("TBL_CUSTOM_LECONSULTORIA_RESPUESTAS", [
                "ID_PREGUNTA" => $id,
            ]);
            if($validar){
                $database->update("TBL_CUSTOM_LECONSULTORIA_RESPUESTAS", [
                    "RESPUESTA" => $respuesta,
                ],[
                    "ID_PREGUNTA" => $id,
                ]);
            }else{
                if($respuesta != "" && $respuesta != null){
                    $database->insert("TBL_CUSTOM_LECONSULTORIA_RESPUESTAS", [
                        "ID_PREGUNTA" => $id,
                        "RESPUESTA" => $respuesta,
                    ]);
                }

            }

        }
       }
       //isset($value->RESPUESTA) ? $respuesta = $value->RESPUESTA : $respuesta = "";
    }
    if($database->error()[0] != 0){
        $response["error"] = $database->error()[2];
    }else{
        $response["success"] = "OK";
    }
    print_r(json_encode($response)); 
},$entidad."post_agregar_respuestas");

// ===================== GET PROYECTO SECCIONES ===========================
$router->map( 'GET', "$entidad/cuestionario/id/", function() {
    global $database,$INSTANCIA;
    $id_cuestionario = $_REQUEST["id"];
    $nombre_cuestionario = $_REQUEST["nombre"];
    if ($nombre_cuestionario == "1.1 ACTA CONSTITUTIVA de la UIPC" || $nombre_cuestionario == "1.1.1 ACTA CONSTITUTIVA de la UIPC (con brigada multifuncional)") {
        $response["SECCIONES"][0]["id"]= $id_cuestionario; 
        $response["CHECK"][0]["VALIDO"]= true;

    }else{
        
    $response["SECCIONES"] = $database->select("TBL_CUSTOM_LECONSULTORIA_SECCIONES","*",["ID_CUESTIONARIO"=> $id_cuestionario]);
    $response["CHECK"][0]["VALIDO"]= false;
    foreach($response["SECCIONES"] as $key => $seccion){
        $aux = $database->query("SELECT DISTINCT `CONCEPTO` FROM `TBL_CUSTOM_LECONSULTORIA_PREGUNTAS` WHERE `ID_SECCIONES` = ".$seccion["ID"])->fetchAll();
        foreach($aux as $key2 => $value){
            $response["SECCIONES"][$key]["CATEGORIAS"][$key2] = $value["CONCEPTO"];
            $response["SECCIONES"][$key]["PREGUNTAS"][$key2] = $database->select("TBL_CUSTOM_LECONSULTORIA_PREGUNTAS","*",["ID_SECCIONES"=>$seccion["ID"],"CONCEPTO"=>$value["CONCEPTO"]]);
            foreach($response["SECCIONES"][$key]["PREGUNTAS"][$key2] as $key3 => $pregunta){
                $response["SECCIONES"][$key]["PREGUNTAS"][$key2][$key3]["RESPUESTA"] = $database->get("TBL_CUSTOM_LECONSULTORIA_RESPUESTAS","RESPUESTA",["ID_PREGUNTA"=>$pregunta["ID"]]);
                if($response["SECCIONES"][$key]["PREGUNTAS"][$key2][$key3]["RESPUESTA"] == false){
                    $response["SECCIONES"][$key]["PREGUNTAS"][$key2][$key3]["RESPUESTA"] = "";
                }
            }
        }
    }
    $response["CHECK_MULTI"]= false;
    $cuestionario = $database->select("TBL_CUSTOM_LECONSULTORIA_CUESTIONARIOS","*",["ID_INSTANCIA"=> $INSTANCIA,"ID"=> $id_cuestionario]);
        foreach ($cuestionario as $value) {
            $id_proyecto = $value["ID_PROYECTO"];
            $proyecto = $database->select("TBL_CUSTOM_LECONSULTORIA_PROYECTOS","ID_TIPO_ACTA_CONSTITUTIVA",["ID"=>$id_proyecto]);
            foreach ($proyecto as $value2){
                $id_acta = $value2["ID_TIPO_ACTA_CONSTITUTIVA"];
                $tipo_acta = $database->select("TBL_CUSTOM_LECONSULTORIA_TIPO_ACTA",["TIPO_ACTA"],["ID"=>$id_acta]);
                foreach ($tipo_acta as $value3){
                    $tipo_acta = $value3["TIPO_ACTA"];                }
            }
        }
        // if ($tipo_acta == "1.1.1 ACTA CONSTITUTIVA de la UIPC (con brigada multifuncional)") {
        //     $categorias = $database->select("TBL_CUSTOM_LECONSULTORIA_SECCIONES","*",["ID_CUESTIONARIO"=> $id_cuestionario]);
        //     for ($i=0; $i < count($categorias); $i++) { 
        //         $aux1= $database->query("SELECT DISTINCT `CONCEPTO` FROM `TBL_CUSTOM_LECONSULTORIA_PREGUNTAS` WHERE `ID_SECCIONES` = ".$categorias[$i]["ID"])->fetchAll();
        //         foreach ($aux1 as $key => $value) {
        //             $new_data[$categorias[$i]["NOMBRE"]][$key]["NOMBRE"] = $value["CONCEPTO"];
        //             $response["FECHA_ACTUALIZACION1"] = $categorias[$i]["FECHA_ACTUALIZACION"];
        //             $new_data[$categorias[$i]["NOMBRE"]][$key]["PREGUNTAS"] = $database->select("TBL_CUSTOM_LECONSULTORIA_PREGUNTAS","*",["ID_SECCIONES"=>$categorias[$i]["ID"],"CONCEPTO"=>$value]);
        //             foreach ($new_data[$categorias[$i]["NOMBRE"]][$key]["PREGUNTAS"] as $key2 => $value2) {
        //                 $new_data[$categorias[$i]["NOMBRE"]][$key]["PREGUNTAS"][$key2]["RESPUESTA"] = $database->get("TBL_CUSTOM_LECONSULTORIA_RESPUESTAS","RESPUESTA",["ID_PREGUNTA"=>$value2["ID"]]);
        //                 if($new_data[$categorias[$i]["NOMBRE"]][$key]["PREGUNTAS"][$key2]["RESPUESTA"] == false){
        //                     $new_data[$categorias[$i]["NOMBRE"]][$key]["PREGUNTAS"][$key2]["RESPUESTA"] = "";
        //                 }
        //             }
        //         }
        //     }
        //     $response["CHECK_MULTI"]= true;
        //     $response["nuevo"]["categorias"]= $categorias;
        // }
    }
    
    print_r(json_encode($response));
},$entidad."_get_cuestionario_id_");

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

?>