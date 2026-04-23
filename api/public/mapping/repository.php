<?php

$entidad = "public/repository";


// =============== UPLOAD BÁSICO  ==================

$router->map('POST', "$entidad/upload/", function () {
    global $database, $TOKEN, $INSTANCIA, $global_repopath;

    $output_dir = $global_repopath . "/public";
    // print($output_dir);
    // print($_FILES["myFile"]);
    if (isset($_FILES["myFile"])) {
        $ret = array();

        $response = array();


        $error = $_FILES["myFile"]["error"];
        //You need to handle  both cases
        //If Any browser does not support serializing of multiple files using FormData() 
        if (!is_array($_FILES["myFile"]["name"])) //single file
        {
            set_time_limit(0);
            $ext = pathinfo($_FILES["myFile"]["name"], PATHINFO_EXTENSION);
            $fileName = date('YmdHis') . md5(date("YmdHisu") . uniqid()) . "." . $ext;
            $moved = move_uploaded_file($_FILES["myFile"]["tmp_name"], $output_dir . "/" . $fileName);
            if ($moved) {
                $response["response"] = "ok";
                $response["message"] = "El archivo se ha guardado correctamente";
                $response["filename"] = $fileName;
                $response["originName"] = $_FILES["myFile"]["name"];
                echo json_encode($response);
            } else {
                $response["response"] = "error";
                $response["message"] = "No se guardó el archivo";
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
}, $entidad . "_upload");


// =============== UPLOAD GALERIA ZONA EPI ==================

$router->map('POST', "$entidad/upload_zonaepi/", function () {
    global $database, $TOKEN, $INSTANCIA, $global_repopath;

    $output_dir = $global_repopath . "/public";
    // print($output_dir);
    // print($_FILES["myFile"]);
    if (isset($_FILES["myFile"])) {
        $ret = array();

        $response = array();


        $error = $_FILES["myFile"]["error"];
        //You need to handle  both cases
        //If Any browser does not support serializing of multiple files using FormData() 
        if (!is_array($_FILES["myFile"]["name"])) //single file
        {
            set_time_limit(0);
            $ext = pathinfo($_FILES["myFile"]["name"], PATHINFO_EXTENSION);
            $fileName = date('YmdHis') . md5(date("YmdHisu") . uniqid()) . "." . $ext;
            $moved = move_uploaded_file($_FILES["myFile"]["tmp_name"], $output_dir . "/" . $fileName);
            $orden_max = $database->max(
                "TBL_WEBSITE_GALERIA_FOTOS",
                "ORDEN",
                ["ID_INSTANCIA" => $INSTANCIA]
            );

            if ($moved) {
                print_r($_POST["padre"]);
                $insert_carpeta_archivo = new InsertDBOperation("TBL_CUSTOM_ZONAEPI_GALERIA_FOTOS", []);
                //$insert_carpeta_archivo->add_external_value("ID_SITIO", 2);
                $insert_carpeta_archivo->add_external_value("ID_INSTANCIA", $INSTANCIA);
                $insert_carpeta_archivo->add_external_value("NOMBRE_ORI", $_FILES["myFile"]["name"]);
                $insert_carpeta_archivo->add_external_value("TIPO", $ext);
                $insert_carpeta_archivo->add_external_value("PESO", $_FILES["myFile"]["size"]);
                $insert_carpeta_archivo->add_external_value("IMAGEN", $fileName);
                $insert_carpeta_archivo->add_external_value("ORDEN", $orden_max + 1);

                $response["insert"] = $insert_carpeta_archivo->execute();

                $response["response"] = "ok";
                $response["message"] = "El archivo se ha guardado correctamente";
                $response["filename"] = $fileName;
                echo json_encode($response);
            } else {
                $response["response"] = "error";
                $response["message"] = "No se guardó el archivo";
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
}, $entidad . "_upload_zonaepi");

// =============== UPLOAD GALERIA VINDGROUP CATALOGO EVIDENCIAS REPARACIONES ==================

$router->map('POST', "$entidad/upload_reparaciones_vindgroup/", function () {
    global $database, $TOKEN, $INSTANCIA, $global_repopath;

    $output_dir = $global_repopath . "/public";

    if (isset($_FILES["myFile"])) {
        $ret = array();

        $response = array();


        $error = $_FILES["myFile"]["error"];

        if (!is_array($_FILES["myFile"]["name"])) //single file
        {
            set_time_limit(0);
            $ext = pathinfo($_FILES["myFile"]["name"], PATHINFO_EXTENSION);
            $fileName = date('YmdHis') . md5(date("YmdHisu") . uniqid()) . "." . $ext;
            $moved = move_uploaded_file($_FILES["myFile"]["tmp_name"], $output_dir . "/" . $fileName);

            if ($moved) {
                print_r($_POST["padre"]);
                $insert_carpeta_archivo = new InsertDBOperation("TBL_CUSTOM_VINDGROUP_REPARACIONES_EVIDENCIA_FOTOGRAFICA", []);
                //$insert_carpeta_archivo->add_external_value("ID_SITIO", 2);
                $insert_carpeta_archivo->add_external_value("ID_INSTANCIA", $INSTANCIA);
                $insert_carpeta_archivo->add_external_value("ID_AGRAVIO", $_REQUEST["id_agravio"]);
                $insert_carpeta_archivo->add_external_value("ID_PROCESO", $_REQUEST["id_proceso"]);
                $insert_carpeta_archivo->add_external_value("ID_EVIDENCIA", $_REQUEST["id_evidencia"]);
                $insert_carpeta_archivo->add_external_value("IMAGEN", $fileName);
                $insert_carpeta_archivo->add_external_value("NOMBRE_ORIGINAL", $_FILES["myFile"]["name"]);
                $insert_carpeta_archivo->add_external_value("TIPO", $ext);
                $insert_carpeta_archivo->add_external_value("PESO", $_FILES["myFile"]["size"]);

                $response["insert"] = $insert_carpeta_archivo->execute();
                $response["last"] = $database->get("TBL_CUSTOM_VINDGROUP_REPARACIONES_EVIDENCIA_FOTOGRAFICA", "*", ["ID" => $response["insert"]["id"]]);
                $response["response"] = "success";
                $response["title"] = "¡Inserción correcta!";
                $response["message"] = "Las imagenes se han guardado correctamente";
                $response["filename"] = $fileName;
                echo json_encode($response);
            } else {
                $response["response"] = "error";
                $response["message"] = "No se guardó el archivo";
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
}, $entidad . "_upload_reparaciones_vindgroup");

// =============== DEPURAR ARCHIVOS  ==================

$router->map('GET', "$entidad/depurar/", function () {
    global $database, $TOKEN, $INSTANCIA, $global_repopath;

    $edtech_repo = "/var/www/html/demo/edtech/repo/evidencias";

    $archivos_edtech  = scandir($edtech_repo);

    $archivos_edtech_en_bd = array_unique($database->get("TBL_EDTECH_EVIDENCIA_APRENDIZ", "ARCVHIVO", ["ARCHVIVO[!]" => ""]));

    // var_dump($archivos_edtech);
    // for ($i=0; $i < count($archivos_edtech) ; $i++) { 
    // 	print_r($archivos_edtech[$i] . "\n");
    // }

    print_r(json_encode($archivos_edtech_en_bd));
}, $entidad . "_depurar");


// =============== RESUMEN ESPACIO EN DISCO ==================

$router->map('GET', "$entidad/espacio_en_disco/", function () {
    global $database, $TOKEN, $INSTANCIA, $global_repopath, $mailjet, $mailjet_resources;

    $disk_size = 60; //en GB

    // $edtech_repo = "/var/www/html/demo/edtech/repo/evidencias";

    $output = shell_exec("du -h --max-depth=0 /");

    $disk_used = intval(str_replace("G /", "", $output));

    $porcentaje = strval((($disk_used / $disk_size) * 100) + 5) . "%";

    $body = [
        'Messages' => [
            [
                'From' => [
                    'Email' => "noreplay@clevercloudapp.com",
                    'Name' => "Clever Cloud"
                ],
                'To' => [
                    [
                        'Email' => "hipolito.ruiz@clevertechnology.com.mx",
                        'Name' => "Hipólito Ruiz"
                    ],
                    [
                        'Email' => "daniel.corona@clevertechnology.com.mx",
                        'Name' => "Daniel Corona"
                    ],
                    [
                        'Email' => "marioruizgal@gmail.com",
                        'Name' => "Mario A. Ruiz"
                    ],
                ],
                'Subject' => "[Notificación] Espacio en disco Clever Cloud",
                "HTMLPart" => "<h3>El servidor cleverserver-dev está a un " . $porcentaje . " de su uso en disco</h3>"
            ]
        ]
    ];


    // print_r(json_encode($body));

    $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
    // print_r(json_encode($email_result->getData()));


    if ($email_result->getData()["Messages"][0]["Status"] == "success") {
        $messageid = $email_result->getData()["Messages"][0]["To"][0]["MessageID"];
        print_r("Se envió correo");
    }

    print_r($porcentaje);
}, $entidad . "_espacio_en_disco");

	/*
	* endpoint: POST /upload_proyecto/
	* Sube un archivo de proyecto al servidor.
	* input:   archivo multipart/form-data con nombre "myFile"
	* output:  objeto JSON con el resultado de la operación
	*/

	$router->map('POST', "$entidad/upload_proyecto/", function(){
		global $database, $TOKEN, $INSTANCIA, $global_repopath;

		$codigo_error = null;
		$mensaje_error = null;
		$tipo_error = null;

		$respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $global_repopath, &$other_returns)
		{
			if(!isset($_FILES["myFile"]))
			{
				$codigo_error = "ERR-000000000 | Archivo no encontrado";
				$mensaje_error = "No se ha enviado ningún archivo en la petición";
				$tipo_error = "VALIDACIÓN DE PARÁMETROS";
				return false;
			}

			if(is_array($_FILES["myFile"]["name"]))
			{
				$codigo_error = "ERR-000000000 | Múltiples archivos no permitidos";
				$mensaje_error = "No se aceptan múltiples archivos en una sola petición";
				$tipo_error = "VALIDACIÓN DE PARÁMETROS";
				return false;
			}

			$output_dir = rtrim($global_repopath, '/') . "/public/proyectos";

			if(!file_exists($output_dir))
			{
				if(!mkdir($output_dir, 0755, true))
				{
					$codigo_error = "ERR-000000000 | Error al crear directorio";
					$mensaje_error = "No se pudo crear el directorio de destino";
					$tipo_error = "OPERACIÓN DE ARCHIVO";
					return false;
				}
			}

			set_time_limit(0);
			$ext = pathinfo($_FILES["myFile"]["name"], PATHINFO_EXTENSION);
			$fileName = date('YmdHis') . md5(date("YmdHisu") . uniqid() . microtime(true) . rand(1000, 9999)) . "." . $ext;

			$moved = move_uploaded_file($_FILES["myFile"]["tmp_name"], "$output_dir/$fileName");

			if(!$moved)
			{
				$codigo_error = "ERR-000000000 | Error al mover archivo";
				$mensaje_error = "No se pudo guardar el archivo en el servidor";
				$tipo_error = "OPERACIÓN DE ARCHIVO";
				return false;
			}

			$other_returns["filename"] = $fileName;
			$other_returns["originName"] = $_FILES["myFile"]["name"];
			$other_returns["path"] = "/public/proyectos/$fileName";

			return true;
		}, true);

		if(!$mensaje_error)
		{
			$response = [
							"response" => "success",
							"title" => "¡Archivo subido correctamente!",
							"message" => "El archivo se ha guardado correctamente",
							"data" => $other_returns
						];
		}
		else
		{
			$respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA)
			{
				$database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
									[
										"ID_INSTANCIA" => $INSTANCIA,
										"TIPO" => $tipo_error,
										"CODIGO" => $codigo_error,
										"DESCRIPCION" => $mensaje_error,
										"RUTA_SERVICIO" => "POST::/upload_proyecto/",
										"UBICACION_ARCHIVO" => "repository.php",
										"USUARIO_INCIDENCIA" => "PUBLIC"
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
								"title" =>  "No se pudo subir el archivo",
								"message" => "No se pudo subir el archivo <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
							];
			}
			else
			{
				$response = [
								"response" => "error",
								"title" => "No se pudo subir el archivo",
								"message" => "No se pudo subir el archivo. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
							];
			}
		}

		print_r(json_encode($response));
	}, $entidad."_upload_proyecto");
